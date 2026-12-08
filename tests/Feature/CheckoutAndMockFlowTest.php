<?php

namespace Tests\Feature;

use App\Contracts\ShippingProvider;
use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Enums\ProductCondition;
use App\Enums\ShippingStatus;
use App\Livewire\AddressBookPage;
use App\Livewire\CheckoutPage;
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

    public function test_shipping_provider_returns_four_deterministic_mock_services(): void
    {
        $provider = app(ShippingProvider::class);

        $javaRatesFirst = $provider->getRates(1500, 'Jakarta Selatan');
        $javaRatesSecond = $provider->getRates(1500, 'Jakarta Selatan');

        $this->assertCount(4, $javaRatesFirst);
        $this->assertSame($javaRatesFirst, $javaRatesSecond);
        $this->assertSame(['jne', 'sicepat', 'jnt', 'reloo'], array_column($javaRatesFirst, 'courier_code'));
        $this->assertSame([24000, 36000, 28000, 28000], array_column($javaRatesFirst, 'cost'));

        // Non-Java city adds Rp 4.000/kg surcharge (2 kg = +8.000) for standard couriers
        $outsideJavaRates = $provider->getRates(1500, 'Medan');
        $this->assertCount(4, $outsideJavaRates);
        $this->assertSame([32000, 44000, 36000, 28000], array_column($outsideJavaRates, 'cost'));
    }

    public function test_checkout_places_order_decrements_stock_and_clears_cart(): void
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
            ->set('paymentMethod', 'mock_qris')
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
        $this->assertSame(ShippingStatus::Pending, $order->shipment->status);
        $this->assertSame(2, $this->product->fresh()->stock);
        $this->assertSame(0, CartItem::where('user_id', $this->customer->id)->count());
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
            ->set('paymentMethod', 'mock_qris')
            ->call('placeOrder')
            ->assertSet('errorMessage', "Stok {$this->product->name} tidak mencukupi");

        $this->assertSame(0, Order::count());
        $this->assertSame(2, $this->product->fresh()->stock);
        $this->assertSame(1, CartItem::where('user_id', $this->customer->id)->count());
    }

    public function test_payment_page_enforces_owner_or_admin_and_simulates_success_failure_and_proof_upload(): void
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

        // Order 1: simulate success
        CartItem::create([
            'user_id' => $this->customer->id,
            'product_id' => $this->product->id,
            'quantity' => 1,
        ]);

        $orderForSuccess = $checkout->placeOrder(
            $this->customer,
            $address,
            ['courier_code' => 'jne', 'courier_service' => 'REG', 'cost' => 12000],
            'mock_qris'
        );

        // Access checks: other customer gets 403; owner & admin get 200
        $this->actingAs($this->otherCustomer)
            ->get(route('payment.show', $orderForSuccess))
            ->assertForbidden();

        $this->actingAs($this->customer)
            ->get(route('payment.show', $orderForSuccess))
            ->assertOk();

        $this->actingAs($this->admin)
            ->get(route('payment.show', $orderForSuccess))
            ->assertOk();

        // Simulate Success -> payment paid & order processing
        Livewire::actingAs($this->customer)
            ->test(PaymentPage::class, ['order' => $orderForSuccess])
            ->call('simulateSuccess')
            ->assertSet('feedback', 'Pembayaran berhasil disimulasikan dan pesanan sedang diproses');

        $orderForSuccess->refresh();
        $this->assertSame(OrderStatus::Processing, $orderForSuccess->status);
        $this->assertSame(PaymentStatus::Paid, $orderForSuccess->payment->status);
        $this->assertNotNull($orderForSuccess->payment->paid_at);

        // Order 2: simulate failure -> cancelled & stock restored (idempotent)
        $stockBeforeOrder2 = $this->product->fresh()->stock; // 3
        CartItem::create([
            'user_id' => $this->customer->id,
            'product_id' => $this->product->id,
            'quantity' => 2,
        ]);

        $orderForFailure = $checkout->placeOrder(
            $this->customer,
            $address,
            ['courier_code' => 'jne', 'courier_service' => 'REG', 'cost' => 12000],
            'mock_qris'
        );

        $this->assertSame($stockBeforeOrder2 - 2, $this->product->fresh()->stock);

        Livewire::actingAs($this->customer)
            ->test(PaymentPage::class, ['order' => $orderForFailure])
            ->call('simulateFailure');

        $orderForFailure->refresh();
        $this->assertSame(OrderStatus::Cancelled, $orderForFailure->status);
        $this->assertSame(PaymentStatus::Expired, $orderForFailure->payment->status);
        $this->assertSame($stockBeforeOrder2, $this->product->fresh()->stock);

        // Idempotent repeat cancelAndRestock must not double-restock
        $checkout->cancelAndRestock($orderForFailure, 'Ulang pembatalan');
        $this->assertSame($stockBeforeOrder2, $this->product->fresh()->stock);

        // Order 3: upload bukti transfer -> waiting_verification + proof attached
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
        $this->assertSame(OrderStatus::Paid, $orderForUpload->status);
        $this->assertSame(PaymentStatus::WaitingVerification, $orderForUpload->payment->status);
        $this->assertNotNull($orderForUpload->payment->getFirstMedia('proof'));
        $this->assertNotEmpty($orderForUpload->payment->proofUrl());
    }
}
