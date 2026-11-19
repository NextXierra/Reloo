<?php

namespace Tests\Feature;

use App\Models\User;
use App\Modules\Catalog\Models\Product;
use App\Modules\Order\Models\Order;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Http\Middleware\ValidateCsrfToken;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Testing\TestResponse;
use Tests\TestCase;

class M3AdminViewsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutMiddleware(ValidateCsrfToken::class);
        $this->seed(DatabaseSeeder::class);
    }

    private function assertUnslopGraphiteInvariants(TestResponse $response): void
    {
        $response->assertStatus(200);
        $response->assertDontSee('cdn.tailwindcss.com');
        $response->assertDontSee('animate-pulse');
        $response->assertDontSee('transition-all');
        $response->assertDontSee('tracking-wider');
        $response->assertDontSee('tracking-widest');
        $response->assertDontSee('ROLE:');
        $response->assertDontSee('Ringkasan Operasional & Analitik');
        $response->assertDontSee('bg-amber-100');
        $response->assertDontSee('bg-emerald-100');
        $response->assertDontSee('bg-rose-100');
        $response->assertDontSee('bg-blue-100');
        $response->assertDontSee('bg-purple-100');
        $response->assertDontSee('bg-indigo-50');
        $response->assertDontSee('bg-blue-50');
        $response->assertDontSee('bg-emerald-50');
        $response->assertDontSee('bg-rose-50');
        $response->assertDontSee('bg-amber-50');
        $response->assertDontSee('kurasi');
        $response->assertDontSee('Kurasi');
        $response->assertSee('Admin studio');
        $response->assertSee('Lihat toko publik');
    }

    public function test_screen_13_admin_dashboard_renders_kpis_charts_and_recent_orders(): void
    {
        $admin = User::where('role', 'admin')->firstOrFail();

        $response = $this->actingAs($admin)->get(route('admin.dashboard'));
        $this->assertUnslopGraphiteInvariants($response);
        $response->assertViewIs('admin::dashboard');
        $response->assertSee('Dashboard · ');
        $response->assertSee('Lihat toko');
        $response->assertSee('Tambah produk');
        $response->assertSee('Total omset');
        $response->assertSee('Total pesanan');
        $response->assertSee('Menunggu pembayaran');
        $response->assertSee('Produk aktif');
        $response->assertSee('Omset bulanan');
        $response->assertSee('Penjualan per kategori');
        $response->assertSee('Pesanan terbaru');
        $response->assertSee('Semua pesanan');
        $response->assertSee('bg-[#5B21E6]');
        $response->assertSee('u-status-dot');
    }

    public function test_screen_14_admin_categories_renders_inline_form_and_table(): void
    {
        $admin = User::where('role', 'admin')->firstOrFail();

        $response = $this->actingAs($admin)->get(route('admin.categories.index'));
        $this->assertUnslopGraphiteInvariants($response);
        $response->assertViewIs('admin::categories.index');
        $response->assertSee('Kategori produk');
        $response->assertSee('kategori aktif');
        $response->assertSee('Tambah kategori baru');
        $response->assertSee('Daftar kategori');
        $response->assertSee('name="name"', false);
        $response->assertSee('name="image_path"', false);
    }

    public function test_screen_15_admin_products_index_renders_search_grade_seal_and_graphite_pagination(): void
    {
        $admin = User::where('role', 'admin')->firstOrFail();

        $response = $this->actingAs($admin)->get(route('admin.products.index'));
        $this->assertUnslopGraphiteInvariants($response);
        $response->assertViewIs('admin::products.index');
        $response->assertSee('Inventaris katalog');
        $response->assertSee('Cari produk atau SKU');
        $response->assertSee('id="admin-product-search"', false);
        $response->assertSee('u-keycap');
        $response->assertSee('u-grade-seal');
        $response->assertSee('Tambah produk');
        $response->assertSee('Menampilkan');
        $response->assertSee('produk');
    }

    public function test_screen_16_and_17_admin_product_create_and_edit_forms(): void
    {
        $admin = User::where('role', 'admin')->firstOrFail();
        $product = Product::with('category')->firstOrFail();

        $createResp = $this->actingAs($admin)->get(route('admin.products.create'));
        $this->assertUnslopGraphiteInvariants($createResp);
        $createResp->assertViewIs('admin::products.create');
        $createResp->assertSee('Tambah produk');
        $createResp->assertSee('Detail produk baru');
        $createResp->assertSee('Grade S · Baru');
        $createResp->assertSee('Grade A · Seperti baru');
        $createResp->assertSee('Grade B+ · Bagus');
        $createResp->assertSee('Grade B · Cukup');
        $createResp->assertSee('Unggah foto utama');
        $createResp->assertSee('URL foto eksternal (opsional)');
        $createResp->assertSee('Deskripsi dan kelengkapan');
        $createResp->assertSee('Simpan produk');

        $editResp = $this->actingAs($admin)->get(route('admin.products.edit', $product->id));
        $this->assertUnslopGraphiteInvariants($editResp);
        $editResp->assertViewIs('admin::products.edit');
        $editResp->assertSee('Edit produk');
        $editResp->assertSee('Perbarui detail produk');
        $editResp->assertSee($product->sku);
        $editResp->assertSee($product->name);
        $editResp->assertSee('Tambah foto baru');
        $editResp->assertSee('Simpan perubahan');
    }

    public function test_screen_18_admin_orders_index_renders_segmented_tabs_and_status_dots(): void
    {
        $admin = User::where('role', 'admin')->firstOrFail();

        $response = $this->actingAs($admin)->get(route('admin.orders.index'));
        $this->assertUnslopGraphiteInvariants($response);
        $response->assertViewIs('admin::orders.index');
        $response->assertSee('Cari nomor invoice');
        $response->assertSee('id="admin-order-search"', false);
        $response->assertSee('Semua');
        $response->assertSee('Belum bayar');
        $response->assertSee('Sudah dibayar');
        $response->assertSee('Diproses');
        $response->assertSee('Dikirim');
        $response->assertSee('Selesai');
        $response->assertSee('Dibatalkan');
        $response->assertSee('Daftar pesanan');
        $response->assertSee('transaksi');
        $response->assertSee('u-status-dot');
        $response->assertSee('Kelola');
        $response->assertDontSee('SEMUA PESANAN');
        $response->assertDontSee('BELUM BAYAR');
    }

    public function test_screen_19_admin_order_show_renders_manifest_verification_shipment_and_cancel(): void
    {
        $admin = User::where('role', 'admin')->firstOrFail();
        $customer = User::where('role', 'customer')->firstOrFail();
        $product = Product::firstOrFail();

        $order = Order::create([
            'order_number' => 'INV/20261019/RLO-M319',
            'user_id' => $customer->id,
            'status' => 'pending_payment',
            'items_total' => 1250000,
            'shipping_cost' => 18000,
            'grand_total' => 1268000,
            'customer_note' => 'Tolong lapisi bubble wrap ganda.',
            'shipping_address' => [
                'recipient_name' => 'Siti Rahmawati',
                'phone_number' => '081234567899',
                'address_line' => 'Jl. Kemang Raya No. 18',
                'district_name' => 'Mampang Prapatan',
                'city_name' => 'Jakarta Selatan',
                'province_name' => 'DKI Jakarta',
                'postal_code' => '12730',
            ],
        ]);
        $order->items()->create([
            'product_id' => $product->id,
            'product_name' => $product->name,
            'price' => 1250000,
            'quantity' => 1,
            'weight_grams' => 950,
            'subtotal' => 1250000,
        ]);
        $order->payment()->create([
            'payment_gateway' => 'manual_transfer',
            'payment_status' => 'waiting_verification',
            'payment_proof' => 'https://images.unsplash.com/photo-1554224155-6726b3ff858f?w=600',
        ]);
        $order->shipment()->create([
            'courier_code' => 'jne',
            'courier_service' => 'REG',
            'shipping_status' => 'pending',
        ]);

        $response = $this->actingAs($admin)->get(route('admin.orders.show', $order->id));
        $this->assertUnslopGraphiteInvariants($response);
        $response->assertViewIs('admin::orders.show');
        $response->assertSee('Pesanan · INV/20261019/RLO-M319');
        $response->assertSee('Cetak invoice');
        $response->assertSee('Total tagihan');
        $response->assertSee('Manifes barang');
        $response->assertSee('1 item · 950 g');
        $response->assertSee('Alamat tujuan');
        $response->assertSee('Siti Rahmawati');
        $response->assertSee('Verifikasi pembayaran');
        $response->assertSee('Transfer manual');
        $response->assertSee('Menunggu verifikasi');
        $response->assertSee('Konfirmasi lunas');
        $response->assertSee('Pengiriman & resi');
        $response->assertSee('Nomor resi ekspedisi');
        $response->assertSee('Simpan resi & kirim');
        $response->assertSee('Batalkan pesanan');
        $response->assertDontSee('MANIFES PESANAN');
        $response->assertDontSee('DESTINASI KURIR');
        $response->assertDontSee('FOTO STRUK BUKTI TRANSFER:');
    }

    public function test_screen_20_shipping_admin_card_renders_both_states_and_preserves_tracking_hooks(): void
    {
        $customer = User::where('role', 'customer')->firstOrFail();

        $orderUnsubmitted = Order::create([
            'order_number' => 'INV/20261019/RLO-SH01',
            'user_id' => $customer->id,
            'status' => 'paid',
            'items_total' => 500000,
            'shipping_cost' => 15000,
            'grand_total' => 515000,
            'shipping_address' => ['recipient_name' => 'Budi'],
        ]);
        $orderUnsubmitted->shipment()->create([
            'courier_code' => 'jne',
            'courier_service' => 'REG',
            'shipping_status' => 'pending',
        ]);
        $orderUnsubmitted->load('shipment');

        $htmlStateA = view('shipping::admin-card', ['order' => $orderUnsubmitted])->render();
        $this->assertStringContainsString('Komerce Delivery', $htmlStateA);
        $this->assertStringContainsString('Belum disubmit', $htmlStateA);
        $this->assertStringContainsString('Submit ke Komerce Delivery', $htmlStateA);
        $this->assertStringContainsString('u-card-graphite', $htmlStateA);
        $this->assertStringContainsString('u-status-dot--tag', $htmlStateA);
        $this->assertStringNotContainsString('bg-indigo-50', $htmlStateA);
        $this->assertStringNotContainsString('bg-amber-50', $htmlStateA);
        $this->assertStringNotContainsString('tracking-wider', $htmlStateA);

        $orderCreated = Order::create([
            'order_number' => 'INV/20261019/RLO-SH02',
            'user_id' => $customer->id,
            'status' => 'processing',
            'items_total' => 850000,
            'shipping_cost' => 20000,
            'grand_total' => 870000,
            'shipping_address' => ['recipient_name' => 'Siti'],
        ]);
        $orderCreated->shipment()->create([
            'courier_code' => 'jne',
            'courier_service' => 'REG',
            'delivery_order_no' => 'KOM-20261019-9941',
            'tracking_number' => 'JNE9988776655',
            'shipping_status' => 'pending',
        ]);
        $orderCreated->load('shipment');

        $htmlStateB = view('shipping::admin-card', ['order' => $orderCreated])->render();
        $this->assertStringContainsString('Order dibuat', $htmlStateB);
        $this->assertStringContainsString('KOM-20261019-9941', $htmlStateB);
        $this->assertStringContainsString('JNE9988776655', $htmlStateB);
        $this->assertStringContainsString('Jadwalkan penjemputan', $htmlStateB);
        $this->assertStringContainsString('Konfirmasi request pickup', $htmlStateB);
        $this->assertStringContainsString('Label thermal', $htmlStateB);
        $this->assertStringContainsString('Lacak resi', $htmlStateB);
        $this->assertStringContainsString('id="trackingContainer"', $htmlStateB);
        $this->assertStringContainsString('id="trackingContent"', $htmlStateB);
        $this->assertStringContainsString('function loadLiveTracking', $htmlStateB);
        $this->assertStringContainsString('Batalkan delivery order Komerce', $htmlStateB);
        $this->assertStringNotContainsString('bg-indigo-50', $htmlStateB);
        $this->assertStringNotContainsString('bg-blue-50', $htmlStateB);
        $this->assertStringNotContainsString('bg-emerald-50', $htmlStateB);
        $this->assertStringNotContainsString('bg-rose-50', $htmlStateB);
        $this->assertStringNotContainsString('bg-amber-50', $htmlStateB);
    }
}
