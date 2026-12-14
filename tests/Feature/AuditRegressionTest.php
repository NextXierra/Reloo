<?php

namespace Tests\Feature;

use App\Contracts\PaymentGateway;
use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Enums\ProductCondition;
use App\Enums\ShippingStatus;
use App\Filament\Resources\Orders\Pages\ViewOrder;
use App\Filament\Resources\Products\Pages\EditProduct;
use App\Filament\Widgets\SalesByCategoryChart;
use App\Livewire\CartPage;
use App\Livewire\PaymentPage;
use App\Livewire\ProductDetailPage;
use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\OrderPayment;
use App\Models\OrderShipment;
use App\Models\Product;
use App\Models\User;
use App\Services\CartService;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Livewire\Volt\Volt;
use RuntimeException;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class AuditRegressionTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    private User $customer;

    private Category $category;

    private Product $product;

    protected function setUp(): void
    {
        parent::setUp();

        Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        Role::firstOrCreate(['name' => 'customer', 'guard_name' => 'web']);

        $this->admin = User::factory()->create(['name' => 'Admin Reloo']);
        $this->admin->assignRole('admin');

        $this->customer = User::factory()->create(['name' => 'Budi Santoso']);
        $this->customer->assignRole('customer');

        $this->category = Category::create([
            'name' => 'Sepatu',
            'slug' => 'sepatu',
        ]);

        $this->product = Product::create([
            'category_id' => $this->category->id,
            'name' => 'Nike Air Max 97',
            'slug' => 'nike-air-max-97',
            'sku' => 'RLO-AUD-001',
            'condition' => ProductCondition::LikeNew,
            'price' => 1500000,
            'original_price' => 2500000,
            'weight_grams' => 1000,
            'stock' => 5,
            'description' => 'Sepatu terkurasi.',
            'is_active' => true,
            'fallback_image_urls' => [
                'https://example.com/img-1.jpg',
                'https://example.com/img-2.jpg',
                'https://example.com/img-3.jpg',
            ],
        ]);
    }

    public function test_deleting_user_preserves_orders_with_null_user_id(): void
    {
        $order = $this->makeOrder($this->customer, OrderStatus::Completed, PaymentStatus::Paid);
        $this->customer->delete();

        $freshOrder = Order::find($order->id);
        $this->assertNotNull($freshOrder);
        $this->assertNull($freshOrder->user_id);
        $this->assertSame(1512000, $freshOrder->total_amount);

        $this->actingAs($this->admin)
            ->get('/admin/orders/'.$order->id)
            ->assertOk()
            ->assertSee('Pelanggan dihapus');
    }

    public function test_editing_product_in_filament_preserves_secondary_fallback_images(): void
    {
        Filament::setCurrentPanel('admin');
        $this->actingAs($this->admin);

        Livewire::test(EditProduct::class, ['record' => $this->product->getRouteKey()])
            ->fillForm([
                'name' => 'Nike Air Max 97 Updated',
                'stock' => 4,
            ])
            ->call('save')
            ->assertHasNoFormErrors();

        $this->assertSame([
            'https://example.com/img-1.jpg',
            'https://example.com/img-2.jpg',
            'https://example.com/img-3.jpg',
        ], $this->product->fresh()->fallback_image_urls);
    }

    public function test_cancelled_order_cannot_be_paid_verified_or_shipped(): void
    {
        Storage::fake('public');

        $cancelledOrder = $this->makeOrder($this->customer, OrderStatus::Cancelled, PaymentStatus::Expired);
        $gateway = app(PaymentGateway::class);

        $this->expectException(RuntimeException::class);
        $gateway->simulateSuccess($cancelledOrder);
    }

    public function test_uploading_proof_and_shipping_pending_or_cancelled_orders_are_blocked(): void
    {
        Storage::fake('public');

        $cancelledOrder = $this->makeOrder($this->customer, OrderStatus::Cancelled, PaymentStatus::Expired);

        Livewire::actingAs($this->customer)
            ->test(PaymentPage::class, ['order' => $cancelledOrder])
            ->set('proof', UploadedFile::fake()->image('proof.jpg'))
            ->call('uploadProof')
            ->assertHasErrors(['proof']);

        $this->assertSame(OrderStatus::Cancelled, $cancelledOrder->fresh()->status);
        $this->assertSame(PaymentStatus::Expired, $cancelledOrder->fresh()->payment->status);

        $pendingOrder = $this->makeOrder($this->customer, OrderStatus::PendingPayment, PaymentStatus::Pending);

        Filament::setCurrentPanel('admin');
        $this->actingAs($this->admin);

        Livewire::test(ViewOrder::class, ['record' => $pendingOrder->getRouteKey()])
            ->set('manualTrackingNumber', 'JNE1234567890')
            ->call('saveTrackingAndShip');

        $pendingOrder->refresh();
        $this->assertSame(OrderStatus::PendingPayment, $pendingOrder->status);
        $this->assertNull($pendingOrder->shipment->tracking_number);
    }

    public function test_expire_unpaid_command_cancels_overdue_orders_and_restocks(): void
    {
        $this->product->update(['stock' => 3]);

        $expiredOrder = $this->makeOrder($this->customer, OrderStatus::PendingPayment, PaymentStatus::Pending, now()->subMinutes(5), 2);
        $activeOrder = $this->makeOrder($this->customer, OrderStatus::PendingPayment, PaymentStatus::Pending, now()->addMinutes(30), 1);

        $this->artisan('orders:expire-unpaid')
            ->assertSuccessful();

        $this->assertSame(OrderStatus::Cancelled, $expiredOrder->fresh()->status);
        $this->assertSame(PaymentStatus::Expired, $expiredOrder->fresh()->payment->status);
        $this->assertSame(OrderStatus::PendingPayment, $activeOrder->fresh()->status);
        $this->assertSame(5, $this->product->fresh()->stock);
    }

    public function test_view_order_displays_correct_total_weight_for_multi_quantity_items(): void
    {
        $order = $this->makeOrder($this->customer, OrderStatus::Processing, PaymentStatus::Paid, null, 3);

        Filament::setCurrentPanel('admin');
        $this->actingAs($this->admin)
            ->get('/admin/orders/'.$order->id)
            ->assertOk()
            ->assertSee('1 item · 3000 g')
            ->assertDontSee('9000 g');
    }

    public function test_cart_decrement_and_deleted_product_add_to_cart_do_not_crash(): void
    {
        $cart = app(CartService::class);
        $cartItem = $cart->add($this->product, 4);

        // Simulate stock dropping below cart quantity before user clicks decrement
        $this->product->update(['stock' => 2]);

        Livewire::test(CartPage::class)
            ->call('decrement', $cartItem->id)
            ->assertOk();

        $this->assertSame(2, $cartItem->fresh()->quantity);

        $component = Livewire::test(ProductDetailPage::class, ['product' => $this->product]);
        $this->product->update(['is_active' => false]);

        $component->call('addToCart')
            ->assertSet('errorMessage', 'Produk sedang tidak tersedia');

        $activeProduct = Product::create([
            'category_id' => $this->category->id,
            'name' => 'Temp Product',
            'slug' => 'temp-product',
            'sku' => 'RLO-TMP-001',
            'condition' => ProductCondition::Good,
            'price' => 100000,
            'weight_grams' => 500,
            'stock' => 2,
            'description' => 'Temp',
            'is_active' => true,
        ]);

        $deletedComponent = Livewire::test(ProductDetailPage::class, ['product' => $activeProduct]);
        $activeProduct->delete();

        $deletedComponent->call('addToCart')
            ->assertNotFound();
    }

    public function test_registration_assigns_customer_role_and_sitemap_and_forgot_password_render(): void
    {
        $this->get('/forgot-password')
            ->assertOk()
            ->assertSee('Lupa kata sandi')
            ->assertSee('<title>Lupa Kata Sandi · Reloo</title>', false)
            ->assertDontSee('Forgot password')
            ->assertDontSee('Reloo · Akun · Reloo');

        Volt::test('auth.register')
            ->set('name', 'Rina Kusuma')
            ->set('email', 'rina@reloo.id')
            ->set('password', 'password123')
            ->set('password_confirmation', 'password123')
            ->call('register')
            ->assertHasNoErrors();

        $registered = User::where('email', 'rina@reloo.id')->firstOrFail();
        $this->assertTrue($registered->hasRole('customer'));

        $inactiveProduct = Product::create([
            'category_id' => $this->category->id,
            'name' => 'Inactive Item',
            'slug' => 'inactive-item',
            'sku' => 'RLO-INACT-1',
            'condition' => ProductCondition::Fair,
            'price' => 100000,
            'weight_grams' => 500,
            'stock' => 1,
            'description' => 'Hidden',
            'is_active' => false,
        ]);

        $sitemap = $this->get('/sitemap.xml');
        $sitemap->assertOk();
        $this->assertStringContainsString('application/xml', (string) $sitemap->headers->get('content-type'));
        $sitemap->assertSee(route('products.show', $this->product->slug), false);
        $sitemap->assertDontSee($inactiveProduct->slug, false);
    }

    public function test_sales_by_category_chart_filters_to_current_month(): void
    {
        $currentOrder = $this->makeOrder($this->customer, OrderStatus::Completed, PaymentStatus::Paid);
        $lastMonthOrder = $this->makeOrder($this->customer, OrderStatus::Completed, PaymentStatus::Paid);
        $lastMonthOrder->forceFill(['created_at' => now()->subMonths(2)])->save();

        Filament::setCurrentPanel('admin');
        $this->actingAs($this->admin);

        Livewire::test(SalesByCategoryChart::class)
            ->assertOk()
            ->assertSee('Rp 1.500.000')
            ->assertDontSee('Rp 3.000.000');
    }

    public function test_auth_indonesian_messages_and_redirects_match_qa_cases(): void
    {
        // Duplicate email shows expected Indonesian validation message
        Volt::test('auth.register')
            ->set('name', 'Budi Duplikat')
            ->set('email', $this->customer->email)
            ->set('password', 'password123')
            ->set('password_confirmation', 'password123')
            ->call('register')
            ->assertHasErrors(['email'])
            ->assertSee('Email ini sudah terdaftar. Silakan gunakan email lain atau masuk ke akun Anda.');

        // Admin login redirects to /admin
        Volt::test('auth.login')
            ->set('email', $this->admin->email)
            ->set('password', 'password')
            ->call('login')
            ->assertHasNoErrors()
            ->assertRedirect('/admin');

        auth()->logout();

        // Wrong password attempts 1-5 show Indonesian failed message, attempt 6 triggers Indonesian throttle
        for ($attempt = 1; $attempt <= 5; $attempt++) {
            Volt::test('auth.login')
                ->set('email', $this->customer->email)
                ->set('password', 'salah123')
                ->call('login')
                ->assertHasErrors(['email'])
                ->assertSee('Email atau kata sandi yang Anda masukkan salah.');
        }

        Volt::test('auth.login')
            ->set('email', $this->customer->email)
            ->set('password', 'salah123')
            ->call('login')
            ->assertHasErrors(['email'])
            ->assertSee('Terlalu banyak percobaan login.');
    }

    private function makeOrder(
        User $user,
        OrderStatus $orderStatus,
        PaymentStatus $paymentStatus,
        $expiresAt = null,
        int $qty = 1
    ): Order {
        $subtotal = $this->product->price * $qty;

        $order = Order::create([
            'order_number' => 'INV/'.now()->format('Ymd').'/RLO-'.strtoupper(substr(md5((string) microtime(true).mt_rand()), 0, 4)),
            'user_id' => $user->id,
            'status' => $orderStatus,
            'subtotal' => $subtotal,
            'shipping_cost' => 12000,
            'total_amount' => $subtotal + 12000,
            'shipping_address' => [
                'recipient_name' => $user->name,
                'phone_number' => '081234567890',
                'address_line' => 'Jl. Sudirman Kav. 52',
                'district_name' => 'Kebayoran Baru',
                'city_name' => 'Jakarta Selatan',
                'province_name' => 'DKI Jakarta',
                'postal_code' => '12190',
            ],
        ]);

        OrderItem::create([
            'order_id' => $order->id,
            'product_id' => $this->product->id,
            'product_name' => $this->product->name,
            'product_sku' => $this->product->sku,
            'price' => $this->product->price,
            'quantity' => $qty,
            'weight_grams' => $this->product->weight_grams * $qty,
            'subtotal' => $subtotal,
        ]);

        OrderPayment::create([
            'order_id' => $order->id,
            'gateway' => 'reloo_pay',
            'payment_method' => 'qris',
            'transaction_id' => 'PAY-'.$order->id,
            'status' => $paymentStatus,
            'amount' => $order->total_amount,
            'expires_at' => $expiresAt,
            'paid_at' => $paymentStatus === PaymentStatus::Paid ? now() : null,
        ]);

        OrderShipment::create([
            'order_id' => $order->id,
            'courier_code' => 'jne',
            'courier_service' => 'REG',
            'shipping_cost' => 12000,
            'status' => ShippingStatus::Pending,
            'mock_tracking_history' => [],
        ]);

        return $order;
    }
}
