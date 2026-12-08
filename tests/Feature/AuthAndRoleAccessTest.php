<?php

namespace Tests\Feature;

use App\Enums\ProductCondition;
use App\Livewire\ProductDetailPage;
use App\Models\CartItem;
use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use App\Services\CartService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Livewire\Volt\Volt as LivewireVolt;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class AuthAndRoleAccessTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        Role::firstOrCreate(['name' => 'customer', 'guard_name' => 'web']);
    }

    public function test_user_can_register_and_authenticate(): void
    {
        $response = LivewireVolt::test('auth.register')
            ->set('name', 'Pelanggan Baru')
            ->set('email', 'pelanggan.baru@reloo.id')
            ->set('password', 'password')
            ->set('password_confirmation', 'password')
            ->call('register');

        $response
            ->assertHasNoErrors()
            ->assertRedirect(route('dashboard', absolute: false));

        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', [
            'email' => 'pelanggan.baru@reloo.id',
            'name' => 'Pelanggan Baru',
        ]);
    }

    public function test_user_can_login_with_valid_credentials(): void
    {
        $user = User::factory()->create();
        $user->assignRole('customer');

        $response = LivewireVolt::test('auth.login')
            ->set('email', $user->email)
            ->set('password', 'password')
            ->call('login');

        $response
            ->assertHasNoErrors()
            ->assertRedirect(route('dashboard', absolute: false));

        $this->assertAuthenticatedAs($user);
    }

    public function test_guest_cart_items_auto_merge_into_user_cart_on_login(): void
    {
        $category = Category::create([
            'name' => 'Sepatu',
            'slug' => 'sepatu',
        ]);

        $productA = Product::create([
            'category_id' => $category->id,
            'name' => 'Sneakers Vintage',
            'slug' => 'sneakers-vintage',
            'sku' => 'RLO-AUTH-001',
            'condition' => ProductCondition::LikeNew,
            'price' => 950000,
            'original_price' => 1800000,
            'weight_grams' => 900,
            'stock' => 3,
            'description' => 'Sepatu preloved mulus terkurasi.',
            'is_active' => true,
        ]);

        $productB = Product::create([
            'category_id' => $category->id,
            'name' => 'Loafers Kulit',
            'slug' => 'loafers-kulit',
            'sku' => 'RLO-AUTH-002',
            'condition' => ProductCondition::Good,
            'price' => 750000,
            'original_price' => 1400000,
            'weight_grams' => 850,
            'stock' => 4,
            'description' => 'Loafers kulit terawat.',
            'is_active' => true,
        ]);

        $user = User::factory()->create();
        $user->assignRole('customer');

        // Existing cart item on user account so we also verify stock capping during merge
        CartItem::create([
            'user_id' => $user->id,
            'product_id' => $productA->id,
            'quantity' => 2,
        ]);

        // Add guest cart items via storefront Livewire component while unauthenticated
        Livewire::test(ProductDetailPage::class, ['product' => $productA])
            ->call('incrementQty')
            ->call('addToCart')
            ->assertDispatched('cart-updated');

        Livewire::test(ProductDetailPage::class, ['product' => $productB])
            ->call('addToCart')
            ->assertDispatched('cart-updated');

        $guestCartId = session(CartService::SESSION_KEY);
        $this->assertNotEmpty($guestCartId);
        $this->assertDatabaseHas('cart_items', [
            'user_id' => null,
            'session_id' => $guestCartId,
            'product_id' => $productA->id,
            'quantity' => 2,
        ]);

        LivewireVolt::test('auth.login')
            ->set('email', $user->email)
            ->set('password', 'password')
            ->call('login')
            ->assertHasNoErrors();

        $this->assertAuthenticatedAs($user);
        $this->assertNull(session(CartService::SESSION_KEY));

        // Product A capped at stock=3 (2 existing + 2 guest -> 3); Product B transferred to user
        $this->assertDatabaseHas('cart_items', [
            'user_id' => $user->id,
            'session_id' => null,
            'product_id' => $productA->id,
            'quantity' => 3,
        ]);
        $this->assertDatabaseHas('cart_items', [
            'user_id' => $user->id,
            'session_id' => null,
            'product_id' => $productB->id,
            'quantity' => 1,
        ]);
        $this->assertSame(0, CartItem::query()->whereNull('user_id')->count());
    }

    public function test_customer_role_gets_403_on_admin_panel(): void
    {
        $customer = User::factory()->create();
        $customer->assignRole('customer');

        $this->actingAs($customer)
            ->get('/admin')
            ->assertForbidden();
    }

    public function test_admin_role_gets_200_on_admin_panel(): void
    {
        $admin = User::factory()->create();
        $admin->assignRole('admin');

        $this->actingAs($admin)
            ->get('/admin')
            ->assertOk();
    }
}
