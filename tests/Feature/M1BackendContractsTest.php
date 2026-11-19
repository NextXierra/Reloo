<?php

namespace Tests\Feature;

use App\Models\User;
use App\Modules\Catalog\Models\Category;
use App\Modules\Catalog\Models\Product;
use App\Modules\Order\Models\Order;
use App\Modules\Order\Models\OrderItem;
use App\Modules\Order\Models\OrderPayment;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Blade;
use Tests\TestCase;

class M1BackendContractsTest extends TestCase
{
    use RefreshDatabase;

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    public function test_product_grade_meta_and_condition_badge_contracts(): void
    {
        $expected = [
            'new' => ['S', '10/10', 'Grade S · 10/10', 'Baru', '#15803D'],
            'like_new' => ['A', '9.5/10', 'Grade A · 9.5/10', 'Seperti baru', '#5B21E6'],
            'good' => ['B+', '8.7/10', 'Grade B+ · 8.7/10', 'Bagus', '#A16207'],
            'fair' => ['B', '7.8/10', 'Grade B · 7.8/10', 'Cukup', '#7B7266'],
        ];

        foreach ($expected as $condition => [$grade, $score, $label, $condLabel, $dot]) {
            $meta = Product::gradeMetaFor($condition);
            $this->assertSame($grade, $meta['grade']);
            $this->assertSame($score, $meta['score']);
            $this->assertSame($label, $meta['label']);
            $this->assertSame($condLabel, $meta['condition_label']);
            $this->assertSame($dot, $meta['dot']);
            $this->assertNotEmpty($meta['note']);

            $product = new Product(['condition' => $condition]);
            $this->assertSame($meta, $product->grade_meta);

            $badge = $product->condition_badge;
            $this->assertSame($condLabel, $badge['label']);
            $this->assertSame($label, $badge['grade_label']);
            $this->assertSame($dot, $badge['dot']);
            $this->assertStringContainsString('bg-[#FDFBF7]', $badge['color']);
        }

        $fallback = Product::gradeMetaFor(null);
        $this->assertSame('Terverifikasi', $fallback['label']);
        $this->assertSame('#7B7266', $fallback['dot']);

        $whitespaceFallback = Product::gradeMetaFor('   ');
        $this->assertSame('Terverifikasi', $whitespaceFallback['label']);
        $this->assertSame('Terverifikasi', $whitespaceFallback['condition_label']);
        $this->assertSame('#7B7266', $whitespaceFallback['dot']);
    }

    public function test_order_and_payment_status_dot_contracts_are_distinct_and_free_of_pastel_pills(): void
    {
        $orderStatuses = [
            'pending_payment' => ['Menunggu pembayaran', '#B45309'],
            'paid' => ['Sudah dibayar', '#16A34A'],
            'processing' => ['Diproses', '#525252'],
            'shipped' => ['Dalam pengiriman', '#5B21E6'],
            'completed' => ['Selesai', '#16A34A'],
            'cancelled' => ['Dibatalkan', '#DC2626'],
        ];

        foreach ($orderStatuses as $status => [$label, $dot]) {
            $order = new Order(['status' => $status]);
            $statusDot = $order->status_dot;

            $this->assertSame($label, $statusDot['label']);
            $this->assertSame($dot, $statusDot['dot']);
            $this->assertSame($statusDot, $order->status_badge);
            $this->assertDoesNotMatchRegularExpression('/bg-\w+-100/', $statusDot['color']);
        }

        $orderWhitespace = Order::statusDotFor('   ');
        $this->assertSame('-', $orderWhitespace['label']);
        $this->assertSame('#737373', $orderWhitespace['dot']);

        $paymentStatuses = [
            'pending' => ['Belum dibayar', '#B45309'],
            'waiting_verification' => ['Menunggu verifikasi', '#5B21E6'],
            'paid' => ['Lunas', '#16A34A'],
            'expired' => ['Kedaluwarsa', '#DC2626'],
            'failed' => ['Gagal', '#DC2626'],
        ];

        foreach ($paymentStatuses as $status => [$label, $dot]) {
            $payment = new OrderPayment(['payment_status' => $status]);
            $paymentDot = $payment->payment_status_dot;

            $this->assertSame($label, $paymentDot['label']);
            $this->assertSame($dot, $paymentDot['dot']);
            $this->assertSame($paymentDot, $payment->payment_status_badge);
            $this->assertDoesNotMatchRegularExpression('/bg-\w+-100/', $paymentDot['color']);
        }

        $paymentWhitespace = OrderPayment::paymentStatusDotFor('   ');
        $this->assertSame('-', $paymentWhitespace['label']);
        $this->assertSame('#737373', $paymentWhitespace['dot']);
    }

    public function test_dashboard_controller_handles_empty_database_without_division_by_zero(): void
    {
        Carbon::setTestNow(Carbon::create(2026, 10, 15, 10, 0, 0));

        $admin = User::factory()->create(['role' => 'admin']);

        $response = $this->actingAs($admin)->get('/admin');

        $response->assertStatus(200);
        $response->assertViewHas('stats', function (array $stats) {
            return $stats['total_sales'] === 0.0
                && $stats['total_orders'] === 0
                && $stats['pending_orders'] === 0
                && $stats['active_categories_count'] === 0
                && $stats['current_month_label'] === 'Oktober 2026'
                && $stats['sales_delta_label'] === 'Belum ada omset bulan ini';
        });

        $response->assertViewHas('monthlyRevenue', function (array $series) {
            return count($series) === 6
                && $series[0]['label'] === 'Mei'
                && $series[5]['label'] === 'Okt'
                && $series[5]['is_current'] === true
                && $series[5]['pct'] === 0.0;
        });

        $response->assertViewHas('categorySales', fn ($cats) => count($cats) === 0);
    }

    public function test_dashboard_controller_aggregates_six_month_revenue_and_category_sales_on_sqlite(): void
    {
        Carbon::setTestNow(Carbon::create(2026, 10, 20, 14, 0, 0));

        $admin = User::factory()->create(['role' => 'admin']);
        $customer = User::factory()->create(['role' => 'customer']);

        $catElec = Category::create(['name' => 'Elektronik', 'slug' => 'elektronik', 'is_active' => true]);
        $catWatch = Category::create(['name' => 'Jam Tangan', 'slug' => 'jam-tangan', 'is_active' => true]);
        Category::create(['name' => 'Arsip Nonaktif', 'slug' => 'arsip-nonaktif', 'is_active' => false]);

        $prodElec = Product::create([
            'category_id' => $catElec->id,
            'name' => 'Sony WH-1000XM5',
            'slug' => 'sony-xm5',
            'sku' => 'EL-001',
            'condition' => 'like_new',
            'price' => 3_500_000,
            'weight_grams' => 500,
            'stock' => 2,
            'description' => 'Headphone ANC kondisi terkurasi',
            'is_active' => true,
        ]);

        $prodWatch = Product::create([
            'category_id' => $catWatch->id,
            'name' => 'Seiko 5 Sports',
            'slug' => 'seiko-5',
            'sku' => 'JT-001',
            'condition' => 'new',
            'price' => 2_000_000,
            'weight_grams' => 300,
            'stock' => 1,
            'description' => 'Jam tangan otomatis BNIB',
            'is_active' => true,
        ]);

        // September paid order (previous month)
        $sepOrder = Order::create([
            'order_number' => 'INV/202609/001',
            'user_id' => $customer->id,
            'status' => 'completed',
            'items_total' => 2_000_000,
            'shipping_cost' => 25_000,
            'grand_total' => 2_025_000,
            'shipping_address' => ['recipient_name' => 'Budi'],
        ]);
        $sepOrder->forceFill([
            'created_at' => Carbon::create(2026, 9, 12, 9, 0, 0),
            'updated_at' => Carbon::create(2026, 9, 12, 9, 0, 0),
        ])->saveQuietly();
        OrderItem::create([
            'order_id' => $sepOrder->id,
            'product_id' => $prodWatch->id,
            'product_name' => $prodWatch->name,
            'price' => 2_000_000,
            'quantity' => 1,
            'weight_grams' => $prodWatch->weight_grams,
            'subtotal' => 2_000_000,
        ]);

        // October paid order (current month)
        $octOrder = Order::create([
            'order_number' => 'INV/202610/001',
            'user_id' => $customer->id,
            'status' => 'paid',
            'items_total' => 3_500_000,
            'shipping_cost' => 50_000,
            'grand_total' => 3_550_000,
            'shipping_address' => ['recipient_name' => 'Siti'],
        ]);
        OrderItem::create([
            'order_id' => $octOrder->id,
            'product_id' => $prodElec->id,
            'product_name' => $prodElec->name,
            'price' => 3_500_000,
            'quantity' => 1,
            'weight_grams' => $prodElec->weight_grams,
            'subtotal' => 3_500_000,
        ]);

        // Pending & cancelled orders should be excluded from paid revenue
        Order::create([
            'order_number' => 'INV/202610/002',
            'user_id' => $customer->id,
            'status' => 'pending_payment',
            'items_total' => 1_000_000,
            'shipping_cost' => 20_000,
            'grand_total' => 1_020_000,
            'shipping_address' => ['recipient_name' => 'Adi'],
        ]);

        $response = $this->actingAs($admin)->get('/admin');
        $response->assertStatus(200);

        $response->assertViewHas('stats', function (array $stats) {
            return (float) $stats['total_sales'] === 5_575_000.0
                && $stats['total_orders'] === 3
                && $stats['pending_orders'] === 1
                && $stats['active_categories_count'] === 2
                && $stats['sales_delta_label'] === '+75% vs September'
                && $stats['sales_delta_positive'] === true
                && $stats['orders_delta_label'] === '+1 pesanan vs September';
        });

        $response->assertViewHas('monthlyRevenue', function (array $series) {
            $sep = $series[4];
            $oct = $series[5];

            return count($series) === 6
                && $sep['key'] === '2026-09'
                && $sep['total'] === 2_025_000.0
                && $oct['key'] === '2026-10'
                && $oct['total'] === 3_550_000.0
                && $oct['formatted_short'] === 'Rp 3,55 jt'
                && $oct['is_current'] === true
                && $oct['pct'] > 0;
        });

        $response->assertViewHas('categorySales', function ($cats) {
            $first = $cats->first();
            $second = $cats->get(1);

            return $cats->count() === 2
                && $first['name'] === 'Elektronik'
                && $first['total'] === 3_500_000.0
                && $first['pct'] === 100.0
                && $second['name'] === 'Jam Tangan'
                && $second['total'] === 2_000_000.0
                && $second['pct'] === 57.1;
        });
    }

    public function test_unslop_blade_primitives_and_hero_asset_render_cleanly(): void
    {
        $this->assertFileExists(public_path('images/unslop_hero_scene.png'));
        $this->assertGreaterThan(100_000, filesize(public_path('images/unslop_hero_scene.png')));

        $iconHtml = Blade::render('<x-unslop-icon name="shield_check" />');
        $this->assertStringContainsString('<svg', $iconHtml);
        $this->assertStringContainsString('stroke-width="1.5"', $iconHtml);

        $sealHtml = Blade::render('<x-grade-seal condition="like_new" sku="RL-101" :on-photo="true" />');
        $this->assertStringContainsString('Grade A · 9.5/10', $sealHtml);
        $this->assertStringContainsString('RL-101', $sealHtml);
        $this->assertStringContainsString('u-grade-seal--photo', $sealHtml);

        $nullSealHtml = Blade::render('<x-grade-seal :condition="null" />');
        $this->assertStringContainsString('Terverifikasi', $nullSealHtml);
        $this->assertStringContainsString('#7B7266', $nullSealHtml);
        $this->assertStringNotContainsString('Grade B+', $nullSealHtml);

        $order = new Order(['status' => 'paid']);
        $dotHtml = Blade::render('<x-status-dot :meta="$meta" :tag="true" />', ['meta' => $order->status_dot]);
        $this->assertStringContainsString('Sudah dibayar', $dotHtml);
        $this->assertStringContainsString('#16A34A', $dotHtml);
        $this->assertStringContainsString('u-status-dot--tag', $dotHtml);
    }

    public function test_store_and_admin_layouts_omit_tailwind_cdn_and_legacy_chrome(): void
    {
        $storeResponse = $this->get('/');
        $storeResponse->assertStatus(200);
        $storeResponse->assertDontSee('cdn.tailwindcss.com');
        $storeResponse->assertDontSee('ALL RIGHTS RESERVED');
        $storeResponse->assertDontSee('⌘K');
        $storeResponse->assertSee('Cari produk');

        $admin = User::factory()->create(['role' => 'admin']);
        $adminResponse = $this->actingAs($admin)->get('/admin');
        $adminResponse->assertStatus(200);
        $adminResponse->assertDontSee('cdn.tailwindcss.com');
        $adminResponse->assertDontSee('>STUDIO ADMIN<', false);
        $adminResponse->assertDontSee('ROLE: ADMINISTRATOR');
        $adminResponse->assertDontSee('@yield');
        $adminResponse->assertDontSee('@hasSection');
        $adminResponse->assertSee('Dashboard Analitik');
        $adminResponse->assertSee('Admin studio');
        $adminResponse->assertSee('Lihat toko publik');
    }
}
