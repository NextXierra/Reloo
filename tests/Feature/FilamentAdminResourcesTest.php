<?php

namespace Tests\Feature;

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Enums\ProductCondition;
use App\Enums\ShippingStatus;
use App\Filament\Resources\Categories\Pages\CreateCategory;
use App\Filament\Resources\Categories\Pages\EditCategory;
use App\Filament\Resources\Categories\Pages\ListCategories;
use App\Filament\Resources\Orders\Pages\ListOrders;
use App\Filament\Resources\Orders\Pages\ViewOrder;
use App\Filament\Resources\Products\Pages\CreateProduct;
use App\Filament\Resources\Products\Pages\EditProduct;
use App\Filament\Resources\Products\Pages\ListProducts;
use App\Filament\Resources\Users\Pages\CreateUser;
use App\Filament\Resources\Users\Pages\EditUser;
use App\Filament\Resources\Users\Pages\ListUsers;
use App\Filament\Widgets\MonthlyRevenueChart;
use App\Filament\Widgets\RecentOrdersWidget;
use App\Filament\Widgets\SalesByCategoryChart;
use App\Filament\Widgets\StatsOverviewWidget;
use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\OrderPayment;
use App\Models\OrderShipment;
use App\Models\Product;
use App\Models\User;
use Filament\Actions\DeleteAction;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class FilamentAdminResourcesTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    private User $customer;

    private User $otherCustomer;

    private Role $adminRole;

    private Role $customerRole;

    protected function setUp(): void
    {
        parent::setUp();

        $this->adminRole = Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        $this->customerRole = Role::firstOrCreate(['name' => 'customer', 'guard_name' => 'web']);

        $this->admin = User::factory()->create(['name' => 'Admin Reloo']);
        $this->admin->assignRole($this->adminRole);

        $this->customer = User::factory()->create(['name' => 'Budi Santoso']);
        $this->customer->assignRole($this->customerRole);

        $this->otherCustomer = User::factory()->create(['name' => 'Siti Rahmawati']);
        $this->otherCustomer->assignRole($this->customerRole);

        Filament::setCurrentPanel('admin');
        $this->actingAs($this->admin);
    }

    public function test_category_resource_crud(): void
    {
        $existing = Category::create([
            'name' => 'Sepatu',
            'slug' => 'sepatu',
            'description' => 'Koleksi sepatu pilihan.',
        ]);

        Livewire::test(ListCategories::class)
            ->assertCanSeeTableRecords([$existing]);

        Livewire::test(CreateCategory::class)
            ->fillForm([
                'name' => 'Aksesoris',
                'slug' => 'aksesoris',
                'description' => 'Aksesoris preloved terkurasi.',
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $created = Category::where('slug', 'aksesoris')->firstOrFail();

        Livewire::test(EditCategory::class, ['record' => $created->getRouteKey()])
            ->fillForm([
                'name' => 'Aksesoris Pilihan',
                'slug' => 'aksesoris-pilihan',
            ])
            ->call('save')
            ->assertHasNoFormErrors();

        $this->assertSame('Aksesoris Pilihan', $created->fresh()->name);

        Livewire::test(EditCategory::class, ['record' => $created->getRouteKey()])
            ->callAction(DeleteAction::class);

        $this->assertNull(Category::find($created->id));
    }

    public function test_product_resource_crud(): void
    {
        $category = Category::create([
            'name' => 'Tas',
            'slug' => 'tas',
        ]);

        $existing = Product::create([
            'category_id' => $category->id,
            'name' => 'Bellroy Classic',
            'slug' => 'bellroy-classic',
            'sku' => 'RLO-FIL-001',
            'condition' => ProductCondition::New,
            'price' => 1850000,
            'original_price' => 2490000,
            'weight_grams' => 950,
            'stock' => 3,
            'description' => 'Tas harian baru.',
            'is_active' => true,
        ]);

        Livewire::test(ListProducts::class)
            ->assertCanSeeTableRecords([$existing]);

        Livewire::test(CreateProduct::class)
            ->fillForm([
                'category_id' => $category->id,
                'condition' => ProductCondition::LikeNew->value,
                'name' => 'Porter Tanker Bag',
                'slug' => 'porter-tanker-bag',
                'sku' => 'RLO-FIL-002',
                'is_active' => true,
                'description' => 'Tas Porter mulus terkurasi.',
                'price' => 2650000,
                'original_price' => 4200000,
                'weight_grams' => 850,
                'stock' => 2,
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $created = Product::where('sku', 'RLO-FIL-002')->firstOrFail();

        Livewire::test(EditProduct::class, ['record' => $created->getRouteKey()])
            ->fillForm([
                'name' => 'Porter Tanker Helmet Bag',
                'price' => 2500000,
                'stock' => 5,
            ])
            ->call('save')
            ->assertHasNoFormErrors();

        $this->assertSame('Porter Tanker Helmet Bag', $created->fresh()->name);
        $this->assertSame(5, $created->fresh()->stock);

        Livewire::test(EditProduct::class, ['record' => $created->getRouteKey()])
            ->callAction(DeleteAction::class);

        $this->assertNull(Product::find($created->id));
    }

    public function test_user_resource_crud_with_role_assignment(): void
    {
        Livewire::test(ListUsers::class)
            ->assertCanSeeTableRecords([$this->admin, $this->customer]);

        Livewire::test(CreateUser::class)
            ->fillForm([
                'name' => 'Staff Kurator',
                'email' => 'kurator@reloo.id',
                'phone' => '081200009999',
                'password' => 'secret1234',
                'roles' => [$this->adminRole->id],
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $created = User::where('email', 'kurator@reloo.id')->firstOrFail();
        $this->assertTrue($created->hasRole('admin'));

        Livewire::test(EditUser::class, ['record' => $created->getRouteKey()])
            ->fillForm([
                'name' => 'Pelanggan Biasa',
                'roles' => [$this->customerRole->id],
            ])
            ->call('save')
            ->assertHasNoFormErrors();

        $created->refresh();
        $this->assertSame('Pelanggan Biasa', $created->name);
        $this->assertFalse($created->hasRole('admin'));
        $this->assertTrue($created->hasRole('customer'));

        Livewire::test(EditUser::class, ['record' => $created->getRouteKey()])
            ->callAction(DeleteAction::class);

        $this->assertNull(User::find($created->id));
    }

    public function test_order_resource_workflow_actions_and_cancel_restock(): void
    {
        $category = Category::create([
            'name' => 'Elektronik',
            'slug' => 'elektronik',
        ]);

        $product = Product::create([
            'category_id' => $category->id,
            'name' => 'Sony WH-1000XM4',
            'slug' => 'sony-wh-1000xm4',
            'sku' => 'RLO-ORD-001',
            'condition' => ProductCondition::LikeNew,
            'price' => 2950000,
            'original_price' => 4500000,
            'weight_grams' => 800,
            'stock' => 2,
            'description' => 'Headphone ANC.',
            'is_active' => true,
        ]);

        // Order 1: WaitingVerification -> Verify Payment -> Generate Waybill -> Advance Tracking until Delivered/Completed
        $order = $this->createOrderWithItem($this->customer, $product, OrderStatus::Paid, PaymentStatus::WaitingVerification);

        Livewire::test(ListOrders::class)
            ->assertCanSeeTableRecords([$order]);

        $viewTest = Livewire::test(ViewOrder::class, ['record' => $order->getRouteKey()]);

        $viewTest->callAction('verify_payment');
        $order->refresh();
        $this->assertSame(OrderStatus::Processing, $order->status);
        $this->assertSame(PaymentStatus::Paid, $order->payment->status);

        $viewTest->callAction('generate_waybill');
        $order->refresh();
        $this->assertSame(OrderStatus::Shipped, $order->status);
        $this->assertSame(ShippingStatus::PickedUp, $order->shipment->status);
        $this->assertNotEmpty($order->shipment->tracking_number);

        // Advance from PickedUp -> InTransit
        $viewTest->callAction('advance_tracking');
        $order->refresh();
        $this->assertSame(ShippingStatus::InTransit, $order->shipment->status);
        $this->assertSame(OrderStatus::Shipped, $order->status);

        // Advance from InTransit -> OutForDelivery
        $viewTest->callAction('advance_tracking');
        $order->refresh();
        $this->assertSame(ShippingStatus::OutForDelivery, $order->shipment->status);
        $this->assertSame(OrderStatus::Shipped, $order->status);

        // Advance from OutForDelivery -> Delivered & Order Completed
        $viewTest->callAction('advance_tracking');
        $order->refresh();
        $this->assertSame(ShippingStatus::Delivered, $order->shipment->status);
        $this->assertSame(OrderStatus::Completed, $order->status);
        $this->assertNotNull($order->shipment->delivered_at);

        // Order 2: Batalkan & Restock action restores stock
        $stockBeforeCancel = $product->fresh()->stock;
        $orderToCancel = $this->createOrderWithItem($this->customer, $product, OrderStatus::Processing, PaymentStatus::Paid);

        Livewire::test(ViewOrder::class, ['record' => $orderToCancel->getRouteKey()])
            ->callAction('cancel_and_restock');

        $orderToCancel->refresh();
        $this->assertSame(OrderStatus::Cancelled, $orderToCancel->status);
        $this->assertSame(PaymentStatus::Failed, $orderToCancel->payment->status);
        $this->assertSame($stockBeforeCancel + 1, $product->fresh()->stock);
    }

    public function test_dashboard_widgets_render_cleanly(): void
    {
        $category = Category::create([
            'name' => 'Pakaian',
            'slug' => 'pakaian',
        ]);

        $product = Product::create([
            'category_id' => $category->id,
            'name' => 'Jaket Denim Vintage',
            'slug' => 'jaket-denim-vintage',
            'sku' => 'RLO-WDG-001',
            'condition' => ProductCondition::Good,
            'price' => 750000,
            'original_price' => 1500000,
            'weight_grams' => 900,
            'stock' => 1,
            'description' => 'Jaket denim.',
            'is_active' => true,
        ]);

        $order = $this->createOrderWithItem($this->customer, $product, OrderStatus::Completed, PaymentStatus::Paid);

        Livewire::test(StatsOverviewWidget::class)
            ->assertOk()
            ->assertSee('Total omset')
            ->assertSee('Total pesanan')
            ->assertSee('Menunggu pembayaran')
            ->assertSee('Produk aktif');

        Livewire::test(MonthlyRevenueChart::class)
            ->assertOk()
            ->assertSee('Omset bulanan');

        Livewire::test(SalesByCategoryChart::class)
            ->assertOk()
            ->assertSee('Penjualan per kategori');

        Livewire::test(RecentOrdersWidget::class)
            ->assertOk()
            ->assertSee('Pesanan terbaru')
            ->assertSee($order->order_number);

        $this->actingAs($this->admin)
            ->get('/admin')
            ->assertOk()
            ->assertSee('Dashboard ·')
            ->assertSee('Tambah produk');
    }

    public function test_invoice_pdf_route_authorization_and_content_type(): void
    {
        $category = Category::create([
            'name' => 'Sepatu',
            'slug' => 'sepatu',
        ]);

        $product = Product::create([
            'category_id' => $category->id,
            'name' => 'Adidas Ultraboost',
            'slug' => 'adidas-ultraboost',
            'sku' => 'RLO-INV-001',
            'condition' => ProductCondition::New,
            'price' => 2400000,
            'original_price' => 3100000,
            'weight_grams' => 950,
            'stock' => 3,
            'description' => 'BNIB.',
            'is_active' => true,
        ]);

        $order = $this->createOrderWithItem($this->customer, $product, OrderStatus::Processing, PaymentStatus::Paid);

        $ownerResponse = $this->actingAs($this->customer)
            ->get(route('orders.invoice', $order));
        $ownerResponse->assertOk();
        $this->assertStringContainsString('application/pdf', (string) $ownerResponse->headers->get('content-type'));

        $adminResponse = $this->actingAs($this->admin)
            ->get(route('orders.invoice', $order));
        $adminResponse->assertOk();
        $this->assertStringContainsString('application/pdf', (string) $adminResponse->headers->get('content-type'));

        $this->actingAs($this->otherCustomer)
            ->get(route('orders.invoice', $order))
            ->assertForbidden();
    }

    private function createOrderWithItem(
        User $user,
        Product $product,
        OrderStatus $orderStatus,
        PaymentStatus $paymentStatus
    ): Order {
        $order = Order::create([
            'order_number' => 'INV/'.now()->format('Ymd').'/RLO-'.strtoupper(substr(md5((string) microtime(true).$user->id), 0, 4)),
            'user_id' => $user->id,
            'status' => $orderStatus,
            'subtotal' => $product->price,
            'shipping_cost' => 12000,
            'total_amount' => $product->price + 12000,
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
            'product_id' => $product->id,
            'product_name' => $product->name,
            'product_sku' => $product->sku,
            'price' => $product->price,
            'quantity' => 1,
            'weight_grams' => $product->weight_grams,
            'subtotal' => $product->price,
        ]);

        OrderPayment::create([
            'order_id' => $order->id,
            'gateway' => 'mock',
            'payment_method' => 'mock_bank_transfer',
            'transaction_id' => 'MOCK-PAY-'.$order->id,
            'status' => $paymentStatus,
            'amount' => $order->total_amount,
            'paid_at' => $paymentStatus === PaymentStatus::Paid ? now() : null,
        ]);

        OrderShipment::create([
            'order_id' => $order->id,
            'courier_code' => 'jne',
            'courier_service' => 'REG',
            'shipping_cost' => 12000,
            'status' => ShippingStatus::Pending,
            'mock_tracking_history' => [
                [
                    'status' => ShippingStatus::Pending->value,
                    'label' => ShippingStatus::Pending->getLabel(),
                    'note' => 'Pesanan dibuat',
                    'at' => now()->toIso8601String(),
                ],
            ],
        ]);

        return $order;
    }
}
