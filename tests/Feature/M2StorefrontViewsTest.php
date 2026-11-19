<?php

namespace Tests\Feature;

use App\Models\User;
use App\Modules\Auth\Models\UserAddress;
use App\Modules\Cart\Services\CartService;
use App\Modules\Catalog\Models\Product;
use App\Modules\Order\Models\Order;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Http\Middleware\ValidateCsrfToken;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Testing\TestResponse;
use Tests\TestCase;

class M2StorefrontViewsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutMiddleware(ValidateCsrfToken::class);
        $this->seed(DatabaseSeeder::class);
    }

    private function assertUnslopWarmInvariants(TestResponse $response): void
    {
        $response->assertStatus(200);
        $response->assertDontSee('cdn.tailwindcss.com');
        $response->assertDontSee('animate-pulse');
        $response->assertDontSee('transition-all');
        $response->assertDontSee('group-hover:scale-105');
        $response->assertDontSee('tracking-wider');
        $response->assertDontSee('tracking-widest');
        $response->assertDontSee('Selamat Datang');
        $response->assertDontSee('ROLE: ');
        $response->assertDontSee('bg-amber-100');
        $response->assertDontSee('bg-emerald-100');
        $response->assertDontSee('bg-rose-100');
        $response->assertDontSee('bg-blue-100');
        $response->assertDontSee('bg-purple-100');
    }

    public function test_screen_01_home_renders_unslop_hero_categories_and_grade_seals(): void
    {
        $lowStock = Product::where('is_active', true)->orderBy('id')->first();
        $lowStock->update(['stock' => 2]);

        $response = $this->get('/');
        $this->assertUnslopWarmInvariants($response);
        $response->assertViewIs('catalog::home');
        $response->assertSee('images/unslop_hero_scene.png');
        $response->assertSee('Kurasi fisik 10 titik');
        $response->assertSee('Barang pilihan yang teruji keasliannya');
        $response->assertSee('Jelajahi katalog');
        $response->assertSee('Cara kurasi');
        $response->assertSee('Koleksi terbaru di etalase');
        $response->assertSee('Lihat rincian');
        $response->assertSee('Tersisa 2');
        $response->assertDontSee('Sisa 2!');
        $response->assertDontSee('hero-carousel');
    }

    public function test_screen_02_catalog_index_renders_filters_and_warm_pagination(): void
    {
        $response = $this->get('/catalog');
        $this->assertUnslopWarmInvariants($response);
        $response->assertViewIs('catalog::index');
        $response->assertSee('item tersedia');
        $response->assertSee('Semua kategori');
        $response->assertSee('Semua kondisi');
        $response->assertSee('Grade S · Baru');
        $response->assertSee('Terapkan filter');
        $response->assertSee('Menampilkan');

        $filtered = $this->get('/catalog?condition=like_new&category=sepatu');
        $this->assertUnslopWarmInvariants($filtered);
        $filtered->assertSee('Reset filter');
    }

    public function test_screen_03_product_show_renders_gallery_specs_stepper_and_related(): void
    {
        $product = Product::where('is_active', true)->firstOrFail();

        $response = $this->get(route('catalog.show', $product->slug));
        $this->assertUnslopWarmInvariants($response);
        $response->assertViewIs('catalog::show');
        $response->assertSee($product->name);
        $response->assertSee($product->sku);
        $response->assertSee($product->grade_meta['label']);
        $response->assertSee('Harga nett · termasuk pajak dan inspeksi fisik 10 titik');
        $response->assertSee('Kondisi fisik');
        $response->assertSee('Beli sekarang');
        $response->assertSee('Tambah ke keranjang');
        $response->assertSee('Catatan kurasi dan deskripsi');
        $response->assertSee('id="qty-minus-btn"', false);
        $response->assertSee('id="qty-plus-btn"', false);
    }

    public function test_screen_04_cart_index_renders_empty_and_populated_states(): void
    {
        $customer = User::where('role', 'customer')->firstOrFail();
        $cartService = app(CartService::class);
        $cartService->clearCart($customer->id);

        $emptyResp = $this->actingAs($customer)->get('/cart');
        $this->assertUnslopWarmInvariants($emptyResp);
        $emptyResp->assertViewIs('cart::index');
        $emptyResp->assertSee('Keranjang belanja masih kosong');

        $product = Product::where('is_active', true)->where('stock', '>', 1)->firstOrFail();
        $cartService->addItem($product->id, 1, $customer->id);

        $popResp = $this->actingAs($customer)->get('/cart');
        $this->assertUnslopWarmInvariants($popResp);
        $popResp->assertViewIs('cart::index');
        $popResp->assertSee('Daftar item');
        $popResp->assertSee('Kosongkan');
        $popResp->assertSee('Ringkasan belanja');
        $popResp->assertSee('Subtotal produk');
        $popResp->assertSee('Lanjut ke checkout');
        $popResp->assertSee($product->grade_meta['label']);
    }

    public function test_screen_05_checkout_index_preserves_js_hooks_and_warm_tokens(): void
    {
        $customer = User::where('role', 'customer')->firstOrFail();
        $product = Product::where('is_active', true)->where('stock', '>', 1)->firstOrFail();
        $cartService = app(CartService::class);
        $cartService->clearCart($customer->id);
        $cartService->addItem($product->id, 1, $customer->id);

        UserAddress::firstOrCreate(
            ['user_id' => $customer->id, 'is_default' => true],
            [
                'recipient_name' => 'Budi Santoso',
                'phone_number' => '089876543210',
                'address_line' => 'Jl. Sudirman Kav. 52',
                'province_name' => 'DKI Jakarta',
                'city_name' => 'Jakarta Selatan',
                'district_name' => 'Kebayoran Baru',
                'postal_code' => '12190',
            ]
        );

        $response = $this->actingAs($customer)->get('/checkout');
        $this->assertUnslopWarmInvariants($response);
        $response->assertViewIs('checkout::index');
        $response->assertSee('Checkout pesanan');
        $response->assertSee('Alamat pengiriman');
        $response->assertSee('Layanan kurir');
        $response->assertSee('Pembayaran');
        $response->assertSee('Rincian tagihan');
        $response->assertSee('Konfirmasi dan bayar');

        // Verify JS DOM hooks
        $response->assertSee('id="address-book"', false);
        $response->assertSee('id="manual-address-fields"', false);
        $response->assertSee('id="destination_id"', false);
        $response->assertSee('id="destination-search-input"', false);
        $response->assertSee('id="destination-dropdown"', false);
        $response->assertSee('id="courier-grid"', false);
        $response->assertSee('id="summary-shipping"', false);
        $response->assertSee('id="summary-grand-total"', false);
        $response->assertSee('border-[#5B21E6]');
    }

    public function test_screen_06_payment_pay_renders_qris_and_manual_upload(): void
    {
        $customer = User::where('role', 'customer')->firstOrFail();

        $qrisOrder = Order::create([
            'order_number' => 'INV/20261020/RLO-M201',
            'user_id' => $customer->id,
            'status' => 'pending_payment',
            'items_total' => 500000,
            'shipping_cost' => 20000,
            'grand_total' => 520000,
            'shipping_address' => ['recipient_name' => 'Budi'],
        ]);
        $qrisOrder->payment()->create([
            'payment_gateway' => 'qrisly',
            'payment_status' => 'pending',
            'transaction_id' => 'QRIS-M2-001',
            'gateway_payload' => json_encode([
                'history_id' => 'QRIS-M2-001',
                'amount' => 520000,
                'qris_string' => '000201010212',
                'qr_image_url' => 'https://quickchart.io/qr?text=000201010212&size=320',
                'expiry_time' => '20 Okt 2026, 23:59 WIB',
            ]),
        ]);

        $qrisResp = $this->actingAs($customer)->get(route('payment.pay', $qrisOrder->order_number));
        $this->assertUnslopWarmInvariants($qrisResp);
        $qrisResp->assertViewIs('payment::pay');
        $qrisResp->assertSee('Selesaikan pembayaran');
        $qrisResp->assertSee('Pindai kode QRIS');
        $qrisResp->assertSee('id="polling-status"', false);
        $qrisResp->assertSee('Periksa status pembayaran');
        $qrisResp->assertSee('quickchart.io/qr');
        $qrisResp->assertSee('RajaOngkir Qrisly');

        $manualOrder = Order::create([
            'order_number' => 'INV/20261020/RLO-M202',
            'user_id' => $customer->id,
            'status' => 'pending_payment',
            'items_total' => 300000,
            'shipping_cost' => 15000,
            'grand_total' => 315000,
            'shipping_address' => ['recipient_name' => 'Budi'],
        ]);
        $manualOrder->payment()->create([
            'payment_gateway' => 'manual_transfer',
            'payment_status' => 'pending',
        ]);

        $manualResp = $this->actingAs($customer)->get(route('payment.pay', $manualOrder->order_number));
        $this->assertUnslopWarmInvariants($manualResp);
        $manualResp->assertSee('Unggah bukti transfer');
        $manualResp->assertSee('Kirim bukti pembayaran');
    }

    public function test_screens_07_08_09_orders_detail_and_invoice(): void
    {
        $customer = User::where('role', 'customer')->firstOrFail();

        $indexResp = $this->actingAs($customer)->get('/orders');
        $this->assertUnslopWarmInvariants($indexResp);
        $indexResp->assertViewIs('order::index');
        $indexResp->assertSee('Riwayat pesanan');
        $indexResp->assertSee('Belum bayar');
        $indexResp->assertSee('Sudah dibayar');

        $order = Order::where('user_id', $customer->id)->firstOrFail();
        $order->shipment()->updateOrCreate(
            ['order_id' => $order->id],
            [
                'courier_code' => 'jne',
                'courier_name' => 'JNE Express',
                'courier_service' => 'REG',
                'tracking_number' => 'JNE-M2-778899',
                'shipping_cost' => 15000,
                'shipping_status' => 'in_transit',
            ]
        );

        $showResp = $this->actingAs($customer)->get(route('order.show', $order->order_number));
        $this->assertUnslopWarmInvariants($showResp);
        $showResp->assertViewIs('order::show');
        $showResp->assertSee('Detail pesanan');
        $showResp->assertSee('Cetak invoice');
        $showResp->assertSee('JNE-M2-778899');
        $showResp->assertSee('id="customerTrackingBox"', false);
        $showResp->assertSee('id="customerTrackingTimeline"', false);
        $showResp->assertSee('trackCustomerAwb');
        $showResp->assertDontSee('alert(');

        // Note: Order/Routes/web.php registers /orders/{order_number} (where .*) before
        // /orders/{order_number}/invoice, so HTTP routing to order.invoice is shadowed by order.show
        // (flagged in handoff.md; out of M2 route write scope). Render order::invoice directly to verify Blade output.
        $order->load(['items', 'payment', 'shipment', 'user']);
        $invoiceHtml = view('order::invoice', compact('order'))->render();
        $this->assertStringContainsString('Invoice resmi', $invoiceHtml);
        $this->assertStringContainsString('PT Reloo Marketplace Indonesia', $invoiceHtml);
        $this->assertStringContainsString('Dokumen resmi terverifikasi', $invoiceHtml);
        $this->assertStringNotContainsString('id="store-search-input"', $invoiceHtml);
        $this->assertStringNotContainsString('cdn.tailwindcss.com', $invoiceHtml);
        $this->assertStringNotContainsString('#6828FF', $invoiceHtml);
    }

    public function test_screens_10_11_12_auth_and_profile_views(): void
    {
        $loginResp = $this->get('/login');
        $this->assertUnslopWarmInvariants($loginResp);
        $loginResp->assertViewIs('auth::login');
        $loginResp->assertSee('Masuk ke Reloo');
        $loginResp->assertSee('Alamat email');
        $loginResp->assertSee('Ingat sesi saya');
        $loginResp->assertDontSee('Selamat Datang Kembali');

        $regResp = $this->get('/register');
        $this->assertUnslopWarmInvariants($regResp);
        $regResp->assertViewIs('auth::register');
        $regResp->assertSee('Buat akun Reloo');
        $regResp->assertSee('Nomor WhatsApp');
        $regResp->assertSee('Kata sandi (minimal 6 karakter)');

        $customer = User::where('role', 'customer')->firstOrFail();
        $profResp = $this->actingAs($customer)->get('/profile');
        $this->assertUnslopWarmInvariants($profResp);
        $profResp->assertViewIs('auth::profile');
        $profResp->assertSee('Profil dan alamat');
        $profResp->assertSee('Daftar alamat pengiriman');
        $profResp->assertSee('Tambah alamat baru');
        $profResp->assertSee('Simpan perubahan');
        $profResp->assertDontSee('ROLE: customer');
        $profResp->assertDontSee('PENGATURAN PENGGUNA');
    }
}
