<?php

namespace Tests\Feature;

use App\Contracts\PaymentGateway;
use App\Contracts\ShippingProvider;
use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Enums\ProductCondition;
use App\Enums\ShippingStatus;
use App\Livewire\AddressBookPage;
use App\Livewire\CheckoutPage;
use App\Livewire\MockControlPage;
use App\Livewire\PaymentPage;
use App\Models\CartItem;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\Models\UserAddress;
use App\Services\CheckoutService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class CheckoutAndMockFlowTest extends TestCase
{
    use RefreshDatabase;

    private User $customer;

    private User $otherCustomer;

    private User $admin;

    private Product $product;

    protected function setUp(): void
    {
        parent::setUp();

        Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        Role::firstOrCreate(['name' => 'customer', 'guard_name' => 'web']);

        $this->customer = User::factory()->create(['phone' => '081234567890']);
        $this->customer->assignRole('customer');

        $this->otherCustomer = User::factory()->create();
        $this->otherCustomer->assignRole('customer');

        $this->admin = User::factory()->create();
        $this->admin->assignRole('admin');

        $category = Category::create([
            'name' => 'Jam Tangan',
            'slug' => 'jam-tangan',
        ]);

        $this->product = Product::create([
            'category_id' => $category->id,
            'name' => 'Seiko 5 Sports SRPD55K1',
            'slug' => 'seiko-5-sports-srpd55k1',
            'sku' => 'RLO-CHK-001',
            'condition' => ProductCondition::LikeNew,
            'price' => 2850000,
            'original_price' => 4100000,
            'weight_grams' => 500,
            'stock' => 4,
            'description' => 'Jam otomatis klasik mulus.',
            'is_active' => true,
        ]);
    }

    public function test_address_book_page_crud_and_default_toggle(): void
    {
        $this->actingAs($this->customer)
            ->get(route('profile'))
            ->assertOk()
            ->assertSee('Profil dan alamat');

        $this->actingAs($this->customer)
            ->get(route('settings.addresses'))
            ->assertOk();

        Livewire::actingAs($this->customer)
            ->test(AddressBookPage::class)
            ->set('profileName', 'Budi Updated')
            ->set('profilePhone', '081299998888')
            ->call('updateProfile')
            ->assertHasNoErrors();

        $this->assertSame('Budi Updated', $this->customer->fresh()->name);
        $this->assertSame('081299998888', $this->customer->fresh()->phone);

        // Create first address (auto-set as default Utama)
        Livewire::actingAs($this->customer)
            ->test(AddressBookPage::class)
            ->call('openCreateForm')
            ->set('recipientName', 'Budi Rumah')
            ->set('phoneNumber', '081211112222')
            ->set('addressLine', 'Jl. Sudirman No. 10')
            ->set('districtName', 'Kebayoran Baru')
            ->set('cityName', 'Jakarta Selatan')
            ->set('provinceName', 'DKI Jakarta')
            ->set('postalCode', '12190')
            ->set('isDefault', true)
            ->call('saveAddress')
            ->assertHasNoErrors();

        $firstAddress = UserAddress::where('user_id', $this->customer->id)->firstOrFail();
        $this->assertTrue($firstAddress->is_default);

        // Create second non-default address, then toggle Utama to second address
        Livewire::actingAs($this->customer)
            ->test(AddressBookPage::class)
            ->call('openCreateForm')
            ->set('recipientName', 'Budi Kantor')
            ->set('phoneNumber', '081233334444')
            ->set('addressLine', 'Jl. Gatot Subroto Kav. 21')
            ->set('districtName', 'Setiabudi')
            ->set('cityName', 'Jakarta Selatan')
            ->set('provinceName', 'DKI Jakarta')
            ->set('postalCode', '12930')
            ->set('isDefault', false)
            ->call('saveAddress')
            ->assertHasNoErrors();

        $secondAddress = UserAddress::where('user_id', $this->customer->id)
            ->whereKeyNot($firstAddress->id)
            ->firstOrFail();

        $this->assertFalse($secondAddress->is_default);

        Livewire::actingAs($this->customer)
            ->test(AddressBookPage::class)
            ->call('setDefault', $secondAddress->id);

        $this->assertFalse($firstAddress->fresh()->is_default);
        $this->assertTrue($secondAddress->fresh()->is_default);

        // Edit first address
        Livewire::actingAs($this->customer)
            ->test(AddressBookPage::class)
            ->call('editAddress', $firstAddress->id)
            ->set('recipientName', 'Budi Rumah Baru')
            ->call('saveAddress')
            ->assertHasNoErrors();

        $this->assertSame('Budi Rumah Baru', $firstAddress->fresh()->recipient_name);

        // Delete default second address -> first address becomes default fallback
        Livewire::actingAs($this->customer)
            ->test(AddressBookPage::class)
            ->call('deleteAddress', $secondAddress->id);

        $this->assertNull(UserAddress::find($secondAddress->id));
        $this->assertTrue($firstAddress->fresh()->is_default);
    }

    public function test_shipping_provider_returns_four_deterministic_fallback_services_without_mock_labels(): void
    {
        $provider = app(ShippingProvider::class);

        $javaRatesFirst = $provider->getRates(1500, 'Jakarta Selatan');
        $javaRatesSecond = $provider->getRates(1500, 'Jakarta Selatan');

        $this->assertCount(4, $javaRatesFirst);
        $this->assertSame($javaRatesFirst, $javaRatesSecond);
        $this->assertSame(['jne', 'sicepat', 'jnt', 'anteraja'], array_column($javaRatesFirst, 'courier_code'));
        $this->assertSame([24000, 36000, 28000, 26000], array_column($javaRatesFirst, 'cost'));
        foreach ($javaRatesFirst as $rate) {
            $this->assertStringNotContainsStringIgnoringCase('mock', $rate['label']);
        }

        // Non-Java city adds Rp 4.000/kg surcharge (2 kg = +8.000) for standard couriers
        $outsideJavaRates = $provider->getRates(1500, 'Medan');
        $this->assertCount(4, $outsideJavaRates);
        $this->assertSame([32000, 44000, 36000, 34000], array_column($outsideJavaRates, 'cost'));
    }

    public function test_shipping_provider_uses_live_rajaongkir_rates_when_configured_and_falls_back_cleanly(): void
    {
        Cache::flush();
        config()->set('services.rajaongkir.api_key', 'test-rajaongkir-key');
        config()->set('services.rajaongkir.base_url', 'https://rajaongkir.komerce.id/api/v1');
        config()->set('services.rajaongkir.origin_id', 17473);

        Http::fake([
            'https://rajaongkir.komerce.id/api/v1/destination/domestic-destination*' => Http::response([
                'data' => [
                    ['id' => 17500, 'label' => 'Kebayoran Baru, Jakarta Selatan'],
                ],
            ], 200),
            'https://rajaongkir.komerce.id/api/v1/calculate/domestic-cost' => Http::sequence()
                ->push([
                    'data' => [
                        ['name' => 'Jalur Nugraha Ekakurir (JNE)', 'service' => 'REG', 'cost' => 11000, 'etd' => '1-2 day'],
                        ['name' => 'Jalur Nugraha Ekakurir (JNE)', 'service' => 'YES', 'cost' => 24000, 'etd' => '1 day'],
                    ],
                ], 200)
                ->push([
                    'data' => [
                        ['name' => 'SiCepat Ekspres', 'service' => 'SIUNT', 'cost' => 12500, 'etd' => '1-2'],
                    ],
                ], 200)
                ->push([
                    'data' => [
                        ['name' => 'J&T Express', 'service' => 'EZ', 'cost' => 13000, 'etd' => '2-3 day'],
                    ],
                ], 200),
        ]);

        $provider = app(ShippingProvider::class);
        $rates = $provider->getRates(1000, 'Jakarta Selatan', '12190', 'Kebayoran Baru');

        $this->assertNotEmpty($rates);
        $this->assertSame('JNE REG', $rates[0]['label']);
        $this->assertSame(11000, $rates[0]['cost']);
        $this->assertSame('1–2 hari', $rates[0]['etd']);
        $this->assertTrue($rates[0]['is_live']);

        // Second call uses cache (no extra HTTP requests)
        $cachedRates = $provider->getRates(1000, 'Jakarta Selatan', '12190', 'Kebayoran Baru');
        $this->assertSame($rates, $cachedRates);
        Http::assertSentCount(4);

        // API offline / 500 falls back cleanly to calibrated rates
        Cache::flush();
        Http::fake([
            'https://rajaongkir.komerce.id/api/v1/*' => Http::response([], 500),
        ]);

        $fallbackProvider = app(ShippingProvider::class);
        $fallbackRates = $fallbackProvider->getRates(1000, 'Medan', '20111', 'Medan Barat');
        $this->assertCount(4, $fallbackRates);
        $this->assertSame(16000, $fallbackRates[0]['cost']);
    }

    public function test_checkout_places_order_decrements_stock_clears_cart_and_generates_realistic_qris_and_va(): void
    {
        $address = UserAddress::create([
            'user_id' => $this->customer->id,
            'recipient_name' => 'Budi Santoso',
            'phone_number' => '081234567890',
            'address_line' => 'Jl. Sudirman Kav. 52',
            'district_name' => 'Kebayoran Baru',
            'city_name' => 'Jakarta Selatan',
            'province_name' => 'DKI Jakarta',
            'postal_code' => '12190',
            'is_default' => true,
        ]);

        // Empty cart redirects back to /cart
        $this->actingAs($this->customer)
            ->get(route('checkout'))
            ->assertRedirect(route('cart'));

        CartItem::create([
            'user_id' => $this->customer->id,
            'product_id' => $this->product->id,
            'quantity' => 2,
        ]);

        Livewire::actingAs($this->customer)
            ->test(CheckoutPage::class)
            ->set('selectedAddressId', $address->id)
            ->set('selectedShippingKey', 'jne:REG')
            ->set('paymentMethod', 'qris')
            ->set('customerNote', 'Mohon bubble wrap')
            ->call('placeOrder')
            ->assertDispatched('cart-updated');

        $order = Order::where('user_id', $this->customer->id)->firstOrFail();

        $this->assertSame(OrderStatus::PendingPayment, $order->status);
        $this->assertSame(5700000, $order->subtotal);
        $this->assertSame(12000, $order->shipping_cost);
        $this->assertSame(5712000, $order->total_amount);
        $this->assertSame('Mohon bubble wrap', $order->customer_note);
        $this->assertSame(PaymentStatus::Pending, $order->payment->status);
        $this->assertSame('qris', $order->payment->payment_method);
        $this->assertSame('reloo_pay', $order->payment->gateway);
        $this->assertStringStartsWith('PAY-', $order->payment->transaction_id);
        $this->assertStringNotContainsStringIgnoringCase('mock', $order->payment->transaction_id);
        $this->assertStringNotContainsStringIgnoringCase('mock', (string) ($order->payment->payload['qr_string'] ?? ''));
        $this->assertSame(ShippingStatus::Pending, $order->shipment->status);
        $this->assertSame(2, $this->product->fresh()->stock);
        $this->assertSame(0, CartItem::where('user_id', $this->customer->id)->count());

        // Second checkout with BRI Virtual Account (BRIVA)
        CartItem::create([
            'user_id' => $this->customer->id,
            'product_id' => $this->product->id,
            'quantity' => 1,
        ]);

        Livewire::actingAs($this->customer)
            ->test(CheckoutPage::class)
            ->set('selectedAddressId', $address->id)
            ->set('selectedShippingKey', 'jne:REG')
            ->set('paymentMethod', 'va_briva')
            ->call('placeOrder')
            ->assertDispatched('cart-updated');

        $brivaOrder = Order::where('user_id', $this->customer->id)->latest('id')->firstOrFail();
        $this->assertSame('va_briva', $brivaOrder->payment->payment_method);
        $this->assertMatchesRegularExpression('/^77777\d{11}$/', (string) $brivaOrder->payment->vaNumber());
        $this->assertSame('BRI', $brivaOrder->payment->bankCode());
    }

    public function test_checkout_fails_cleanly_on_insufficient_stock_without_negative_stock(): void
    {
        $address = UserAddress::create([
            'user_id' => $this->customer->id,
            'recipient_name' => 'Budi Santoso',
            'phone_number' => '081234567890',
            'address_line' => 'Jl. Sudirman Kav. 52',
            'district_name' => 'Kebayoran Baru',
            'city_name' => 'Jakarta Selatan',
            'province_name' => 'DKI Jakarta',
            'postal_code' => '12190',
            'is_default' => true,
        ]);

        $this->product->update(['stock' => 2]);

        CartItem::create([
            'user_id' => $this->customer->id,
            'product_id' => $this->product->id,
            'quantity' => 5,
        ]);

        Livewire::actingAs($this->customer)
            ->test(CheckoutPage::class)
            ->set('selectedAddressId', $address->id)
            ->set('selectedShippingKey', 'jne:REG')
            ->set('paymentMethod', 'qris')
            ->call('placeOrder')
            ->assertSet('errorMessage', "Stok {$this->product->name} tidak mencukupi");

        $this->assertSame(0, Order::count());
        $this->assertSame(2, $this->product->fresh()->stock);
        $this->assertSame(1, CartItem::where('user_id', $this->customer->id)->count());
    }

    public function test_payment_page_enforces_owner_or_admin_and_renders_qris_va_without_mock_copy(): void
    {
        Storage::fake('public');

        $address = UserAddress::create([
            'user_id' => $this->customer->id,
            'recipient_name' => 'Budi Santoso',
            'phone_number' => '081234567890',
            'address_line' => 'Jl. Sudirman Kav. 52',
            'district_name' => 'Kebayoran Baru',
            'city_name' => 'Jakarta Selatan',
            'province_name' => 'DKI Jakarta',
            'postal_code' => '12190',
            'is_default' => true,
        ]);

        $checkout = app(CheckoutService::class);

        // Order 1: QRIS
        CartItem::create([
            'user_id' => $this->customer->id,
            'product_id' => $this->product->id,
            'quantity' => 1,
        ]);

        $qrisOrder = $checkout->placeOrder(
            $this->customer,
            $address,
            ['courier_code' => 'jne', 'courier_service' => 'REG', 'cost' => 12000],
            'qris'
        );

        $this->actingAs($this->otherCustomer)
            ->get(route('payment.show', $qrisOrder))
            ->assertForbidden();

        $this->actingAs($this->customer)
            ->get(route('payment.show', $qrisOrder))
            ->assertOk()
            ->assertSee('Pindai kode QRIS')
            ->assertSee('Cek status pembayaran')
            ->assertDontSee('Mock', false)
            ->assertDontSee('Simulasikan', false)
            ->assertDontSee('palsu', false);

        $this->actingAs($this->admin)
            ->get(route('payment.show', $qrisOrder))
            ->assertOk();

        // Check status while pending, then after paid via gateway
        $page = Livewire::actingAs($this->customer)
            ->test(PaymentPage::class, ['order' => $qrisOrder])
            ->call('checkStatus')
            ->assertSet('feedback', 'Pembayaran belum terdeteksi. Jika Anda baru saja melakukan pembayaran, tunggu beberapa saat lalu cek kembali');

        app(PaymentGateway::class)->simulateSuccess($qrisOrder);

        $page->call('checkStatus')
            ->assertSet('feedback', 'Pembayaran telah terkonfirmasi dan pesanan sedang dikemas');

        // Order 2: BCA Virtual Account
        CartItem::create([
            'user_id' => $this->customer->id,
            'product_id' => $this->product->id,
            'quantity' => 1,
        ]);

        $vaOrder = $checkout->placeOrder(
            $this->customer,
            $address,
            ['courier_code' => 'jne', 'courier_service' => 'REG', 'cost' => 12000],
            'va_bca'
        );

        $this->actingAs($this->customer)
            ->get(route('payment.show', $vaOrder))
            ->assertOk()
            ->assertSee('BCA Virtual Account')
            ->assertSee($vaOrder->payment->formattedVaNumber())
            ->assertDontSee('Mock', false)
            ->assertDontSee('Simulasikan', false);

        // Order 3: Legacy manual bank transfer proof upload
        CartItem::create([
            'user_id' => $this->customer->id,
            'product_id' => $this->product->id,
            'quantity' => 1,
        ]);

        $orderForUpload = $checkout->placeOrder(
            $this->customer,
            $address,
            ['courier_code' => 'jne', 'courier_service' => 'REG', 'cost' => 12000],
            'mock_bank_transfer'
        );

        Livewire::actingAs($this->customer)
            ->test(PaymentPage::class, ['order' => $orderForUpload])
            ->set('proof', UploadedFile::fake()->image('proof.jpg'))
            ->call('uploadProof')
            ->assertHasNoErrors();

        $orderForUpload->refresh();
        $this->assertSame(OrderStatus::Processing, $orderForUpload->status);
        $this->assertSame(PaymentStatus::WaitingVerification, $orderForUpload->payment->status);
        $this->assertNotNull($orderForUpload->payment->getFirstMedia('proof'));
        $this->assertNotEmpty($orderForUpload->payment->proofUrl());
    }

    public function test_mock_control_page_controls_payment_and_shipping_lifecycle(): void
    {
        $address = UserAddress::create([
            'user_id' => $this->customer->id,
            'recipient_name' => 'Budi Santoso',
            'phone_number' => '081234567890',
            'address_line' => 'Jl. Sudirman Kav. 52',
            'district_name' => 'Kebayoran Baru',
            'city_name' => 'Jakarta Selatan',
            'province_name' => 'DKI Jakarta',
            'postal_code' => '12190',
            'is_default' => true,
        ]);

        // Access control when disabled
        config()->set('services.mock_control.enabled', false);
        $this->get(route('mock.control'))->assertNotFound();
        $this->actingAs($this->customer)->get(route('mock.control'))->assertNotFound();
        $this->actingAs($this->admin)->get(route('mock.control'))->assertOk();

        // Enabled for local / test control
        config()->set('services.mock_control.enabled', true);
        $this->get(route('mock.control'))->assertOk()->assertSee('Kontrol Pembayaran');

        $checkout = app(CheckoutService::class);

        CartItem::create([
            'user_id' => $this->customer->id,
            'product_id' => $this->product->id,
            'quantity' => 1,
        ]);

        $order = $checkout->placeOrder(
            $this->customer,
            $address,
            ['courier_code' => 'jne', 'courier_service' => 'REG', 'cost' => 12000],
            'va_bca'
        );

        $control = Livewire::test(MockControlPage::class);

        // Cannot ship before payment is settled
        $control->call('setShippingStatus', $order->id, ShippingStatus::PickedUp->value)
            ->assertSet('feedbackType', 'error');

        // Mark payment paid -> Processing + Packing
        $control->call('markPaymentPaid', $order->id)
            ->assertSet('feedbackType', 'success');

        $order->refresh();
        $this->assertSame(PaymentStatus::Paid, $order->payment->status);
        $this->assertSame(OrderStatus::Processing, $order->status);
        $this->assertSame(ShippingStatus::Packing, $order->shipment->status);

        // PickedUp -> realistic AWB without MOCK-
        $control->call('setShippingStatus', $order->id, ShippingStatus::PickedUp->value);
        $order->refresh();
        $this->assertSame(OrderStatus::Shipped, $order->status);
        $this->assertSame(ShippingStatus::PickedUp, $order->shipment->status);
        $this->assertMatchesRegularExpression('/^JNE\d{14}$/', (string) $order->shipment->tracking_number);

        // InTransit -> OutForDelivery -> Delivered
        $control->call('setShippingStatus', $order->id, ShippingStatus::InTransit->value);
        $this->assertSame(ShippingStatus::InTransit, $order->fresh()->shipment->status);

        $control->call('setShippingStatus', $order->id, ShippingStatus::OutForDelivery->value);
        $this->assertSame(ShippingStatus::OutForDelivery, $order->fresh()->shipment->status);

        // Custom tracking checkpoint
        $control->set("customNotes.{$order->id}", 'Kurir sudah tiba di depan gerbang')
            ->call('addTrackingNote', $order->id);

        $history = $order->fresh()->shipment->mock_tracking_history;
        $this->assertSame('Kurir sudah tiba di depan gerbang', end($history)['note']);

        // Delivered -> Order Completed
        $control->call('setShippingStatus', $order->id, ShippingStatus::Delivered->value);
        $order->refresh();
        $this->assertSame(ShippingStatus::Delivered, $order->shipment->status);
        $this->assertSame(OrderStatus::Completed, $order->status);
        $this->assertNotNull($order->shipment->delivered_at);

        // Second order: Expired restores stock
        $stockBefore = $this->product->fresh()->stock;
        CartItem::create([
            'user_id' => $this->customer->id,
            'product_id' => $this->product->id,
            'quantity' => 2,
        ]);

        $expiredOrder = $checkout->placeOrder(
            $this->customer,
            $address,
            ['courier_code' => 'jnt', 'courier_service' => 'EZ', 'cost' => 14000],
            'qris'
        );

        $this->assertSame($stockBefore - 2, $this->product->fresh()->stock);

        $control->call('markPaymentExpired', $expiredOrder->id);
        $expiredOrder->refresh();
        $this->assertSame(OrderStatus::Cancelled, $expiredOrder->status);
        $this->assertSame(PaymentStatus::Expired, $expiredOrder->payment->status);
        $this->assertSame($stockBefore, $this->product->fresh()->stock);
    }
}
