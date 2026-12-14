<?php

namespace Tests\Feature;

use App\Enums\ProductCondition;
use App\Models\CartItem;
use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use App\Services\Shipping\LocationSuggestionService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class LocationSuggestionTest extends TestCase
{
    use RefreshDatabase;

    private User $customer;

    protected function setUp(): void
    {
        parent::setUp();

        Role::firstOrCreate(['name' => 'customer', 'guard_name' => 'web']);
        $this->customer = User::factory()->create();
        $this->customer->assignRole('customer');
    }

    public function test_indonesia_regions_dataset_is_valid_and_complete(): void
    {
        $path = database_path('data/indonesia_regions.json');
        $this->assertFileExists($path);

        $regions = json_decode((string) file_get_contents($path), true);
        $this->assertIsArray($regions);
        $this->assertCount(38, $regions);

        $totalCities = 0;
        foreach ($regions as $province) {
            $this->assertNotEmpty($province['code']);
            $this->assertNotEmpty($province['name']);
            $this->assertSame(trim($province['name']), $province['name']);
            $this->assertIsArray($province['cities']);
            $this->assertNotEmpty($province['cities']);

            foreach ($province['cities'] as $city) {
                $this->assertMatchesRegularExpression('/^\d{2}\.\d{2}$/', $city['code']);
                $this->assertNotEmpty($city['name']);
                $this->assertSame(trim($city['name']), $city['name']);
                $totalCities++;
            }
        }

        $this->assertSame(514, $totalCities);
    }

    public function test_location_suggestion_endpoints_require_authentication(): void
    {
        $this->getJson(route('api.locations.search', ['search' => 'jak']))->assertUnauthorized();
        $this->getJson(route('api.locations.districts', ['city_code' => '31.74']))->assertUnauthorized();
        $this->getJson(route('api.locations.postal-codes', ['district' => 'Tebet']))->assertUnauthorized();
    }

    public function test_search_returns_instant_local_suggestions_from_one_to_three_characters_even_when_offline(): void
    {
        config()->set('services.rajaongkir.api_key', '');

        $oneChar = $this->actingAs($this->customer)
            ->getJson(route('api.locations.search', ['search' => 'j']))
            ->assertOk()
            ->json('data');

        $this->assertNotEmpty($oneChar);
        $this->assertStringStartsWith('J', $oneChar[0]['city_name']);

        $twoChars = $this->actingAs($this->customer)
            ->getJson(route('api.locations.search', ['search' => 'ba']))
            ->assertOk()
            ->json('data');

        $this->assertNotEmpty($twoChars);
        $cityNames = array_column($twoChars, 'city_name');
        $this->assertContains('Kota Bandung', $cityNames);

        $threeChars = $this->actingAs($this->customer)
            ->getJson(route('api.locations.search', ['search' => 'jak']))
            ->assertOk()
            ->json('data');

        $this->assertNotEmpty($threeChars);
        $this->assertStringContainsString('Jakarta', $threeChars[0]['city_name']);

        $aliasMatch = $this->actingAs($this->customer)
            ->getJson(route('api.locations.search', ['search' => 'jog']))
            ->assertOk()
            ->json('data');

        $this->assertNotEmpty($aliasMatch);
        $this->assertSame('DI Yogyakarta', $aliasMatch[0]['province_name']);
    }

    public function test_search_merges_formatted_rajaongkir_results_for_three_plus_chars_and_survives_api_429(): void
    {
        Cache::flush();
        config()->set('services.rajaongkir.api_key', 'test-key');
        config()->set('services.rajaongkir.base_url', 'https://rajaongkir.komerce.id/api/v1');

        Http::fake([
            'https://rajaongkir.komerce.id/api/v1/destination/domestic-destination*' => Http::response([
                'data' => [
                    [
                        'id' => 17549,
                        'label' => 'KEBAYORAN LAMA SELATAN, KEBAYORAN LAMA, JAKARTA SELATAN, DKI JAKARTA, 12240',
                        'province_name' => 'DKI JAKARTA',
                        'city_name' => 'JAKARTA SELATAN',
                        'district_name' => 'KEBAYORAN LAMA',
                        'subdistrict_name' => 'KEBAYORAN LAMA SELATAN',
                        'zip_code' => '12240',
                    ],
                ],
            ], 200),
        ]);

        $results = $this->actingAs($this->customer)
            ->getJson(route('api.locations.search', ['search' => 'kebayoran']))
            ->assertOk()
            ->json('data');

        $this->assertNotEmpty($results);
        $this->assertSame('destination', $results[0]['type']);
        $this->assertSame('DKI Jakarta', $results[0]['province_name']);
        $this->assertSame('Jakarta Selatan', $results[0]['city_name']);
        $this->assertSame('Kebayoran Lama', $results[0]['district_name']);
        $this->assertSame('12240', $results[0]['postal_code']);
        $this->assertSame('31.74', $results[0]['city_code']);

        // Graceful fallback when RajaOngkir returns 429
        Cache::flush();
        Http::fake([
            'https://rajaongkir.komerce.id/api/v1/*' => Http::response(['meta' => ['code' => 429]], 429),
        ]);

        $fallback = $this->actingAs($this->customer)
            ->getJson(route('api.locations.search', ['search' => 'bandung']))
            ->assertOk()
            ->json('data');

        $this->assertNotEmpty($fallback);
        $this->assertSame('Kota Bandung', $fallback[0]['city_name']);
    }

    public function test_districts_endpoint_fetches_and_caches_wilayah_districts(): void
    {
        Cache::flush();

        Http::fake([
            'https://wilayah.id/api/districts/31.74.json' => Http::response([
                'data' => [
                    ['code' => '31.74.01', 'name' => 'Tebet'],
                    ['code' => '31.74.07', 'name' => 'Kebayoran Baru'],
                ],
            ], 200),
        ]);

        $first = $this->actingAs($this->customer)
            ->getJson(route('api.locations.districts', ['city_code' => '31.74']))
            ->assertOk()
            ->json('data');

        $this->assertCount(2, $first);
        $this->assertSame('Kebayoran Baru', $first[0]['name']);
        $this->assertSame('Tebet', $first[1]['name']);

        // Lookup by city name resolves city_code from bundled regions and hits cache
        $second = $this->actingAs($this->customer)
            ->getJson(route('api.locations.districts', ['city' => 'Jakarta Selatan', 'province' => 'DKI Jakarta']))
            ->assertOk()
            ->json('data');

        $this->assertSame($first, $second);
        Http::assertSentCount(1);
    }

    public function test_postal_codes_endpoint_returns_unique_postal_codes_and_falls_back_gracefully(): void
    {
        Cache::flush();
        config()->set('services.rajaongkir.api_key', 'test-key');
        config()->set('services.rajaongkir.base_url', 'https://rajaongkir.komerce.id/api/v1');

        Http::fake([
            'https://rajaongkir.komerce.id/api/v1/destination/domestic-destination*' => Http::response([
                'data' => [
                    ['subdistrict_name' => 'TEBET BARAT', 'district_name' => 'TEBET', 'zip_code' => '12810'],
                    ['subdistrict_name' => 'TEBET TIMUR', 'district_name' => 'TEBET', 'zip_code' => '12820'],
                    ['subdistrict_name' => 'MENTENG DALAM', 'district_name' => 'TEBET', 'zip_code' => '12820'],
                ],
            ], 200),
        ]);

        $codes = $this->actingAs($this->customer)
            ->getJson(route('api.locations.postal-codes', ['district' => 'Tebet', 'city' => 'Jakarta Selatan']))
            ->assertOk()
            ->json('data');

        $this->assertCount(2, $codes);
        $this->assertSame('12810', $codes[0]['postal_code']);
        $this->assertSame('Tebet Barat', $codes[0]['subdistrict_name']);

        // Empty gracefully on 429
        Cache::flush();
        Http::fake([
            'https://rajaongkir.komerce.id/api/v1/*' => Http::response([], 429),
        ]);

        $this->actingAs($this->customer)
            ->getJson(route('api.locations.postal-codes', ['district' => 'Tebet', 'city' => 'Jakarta Selatan']))
            ->assertOk()
            ->assertJson(['data' => []]);
    }

    public function test_profile_and_checkout_pages_render_location_picker(): void
    {
        $this->actingAs($this->customer)
            ->get(route('profile'))
            ->assertOk()
            ->assertSee('relooLocationPicker', false)
            ->assertSee('Cari lokasi');

        $category = Category::create(['name' => 'Tas', 'slug' => 'tas']);
        $product = Product::create([
            'category_id' => $category->id,
            'name' => 'Tas Ransel',
            'slug' => 'tas-ransel',
            'sku' => 'RLO-LOC-001',
            'condition' => ProductCondition::LikeNew,
            'price' => 350000,
            'weight_grams' => 500,
            'stock' => 2,
            'description' => 'Tas bagus.',
            'is_active' => true,
        ]);

        CartItem::create([
            'user_id' => $this->customer->id,
            'product_id' => $product->id,
            'quantity' => 1,
        ]);

        $this->actingAs($this->customer)
            ->get(route('checkout'))
            ->assertOk()
            ->assertSee('relooLocationPicker', false)
            ->assertSee('Cari lokasi');

        $this->assertSame('DKI Jakarta', LocationSuggestionService::formatName('DKI JAKARTA'));
        $this->assertSame('Nusa Tenggara Barat (NTB)', LocationSuggestionService::formatName('NUSA TENGGARA BARAT (NTB)'));
    }
}
