<?php

namespace Database\Seeders;

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Enums\ProductCondition;
use App\Enums\ShippingStatus;
use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\OrderPayment;
use App\Models\OrderShipment;
use App\Models\Product;
use App\Models\User;
use App\Models\UserAddress;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Roles
        $adminRole = Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        $customerRole = Role::firstOrCreate(['name' => 'customer', 'guard_name' => 'web']);

        // 2. Users
        $admin = User::firstOrCreate(
            ['email' => 'admin@reloo.id'],
            [
                'name' => 'Admin Reloo',
                'phone' => '081234567890',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ]
        );
        $admin->syncRoles([$adminRole]);

        $budi = User::firstOrCreate(
            ['email' => 'user@reloo.id'],
            [
                'name' => 'Budi Santoso',
                'phone' => '089876543210',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ]
        );
        $budi->syncRoles([$customerRole]);

        $siti = User::firstOrCreate(
            ['email' => 'siti@reloo.id'],
            [
                'name' => 'Siti Rahmawati',
                'phone' => '081398765432',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ]
        );
        $siti->syncRoles([$customerRole]);

        // 3. Default Addresses
        $budiAddress = UserAddress::firstOrCreate(
            ['user_id' => $budi->id, 'recipient_name' => 'Budi Santoso'],
            [
                'phone_number' => '089876543210',
                'address_line' => 'Jl. Sudirman Kav. 52-53, Senayan',
                'province_name' => 'DKI Jakarta',
                'city_name' => 'Jakarta Selatan',
                'district_name' => 'Kebayoran Baru',
                'postal_code' => '12190',
                'is_default' => true,
            ]
        );

        $sitiAddress = UserAddress::firstOrCreate(
            ['user_id' => $siti->id, 'recipient_name' => 'Siti Rahmawati'],
            [
                'phone_number' => '081398765432',
                'address_line' => 'Jl. Dago Asri No. 18, Coblong',
                'province_name' => 'Jawa Barat',
                'city_name' => 'Kota Bandung',
                'district_name' => 'Coblong',
                'postal_code' => '40135',
                'is_default' => true,
            ]
        );

        // 4. Categories & Products from Scraped OLX Dataset
        $payload = json_decode(File::get(database_path('data/olx_products.json')), true, 512, JSON_THROW_ON_ERROR);

        $categories = [];
        foreach ($payload['categories'] ?? [] as $categoryData) {
            $categories[$categoryData['slug']] = Category::updateOrCreate(
                ['slug' => $categoryData['slug']],
                [
                    'name' => $categoryData['name'],
                    'description' => $categoryData['description'] ?? null,
                    'fallback_image_url' => $categoryData['image_path'] ?? null,
                ]
            );
        }

        foreach ($payload['products'] ?? [] as $item) {
            $category = $categories[$item['category_slug']] ?? null;
            if (! $category) {
                continue;
            }

            Product::updateOrCreate(
                ['sku' => $item['sku']],
                [
                    'category_id' => $category->id,
                    'name' => $item['name'],
                    'slug' => $item['slug'],
                    'condition' => ProductCondition::from($item['condition']),
                    'price' => (int) $item['price'],
                    'original_price' => isset($item['original_price']) ? (int) $item['original_price'] : null,
                    'weight_grams' => (int) $item['weight_grams'],
                    'stock' => (int) $item['stock'],
                    'description' => $item['description'],
                    'is_active' => true,
                    'fallback_image_urls' => array_values(array_unique($item['images'] ?? [])),
                ]
            );
        }

        $productsByCategory = Product::with('category')
            ->orderBy('id')
            ->get()
            ->groupBy(fn (Product $product): string => $product->category->slug);

        $pickProduct = fn (string $categorySlug, int $index = 0): ?Product => $productsByCategory->get($categorySlug)?->get($index);

        // 5. Sample Orders (6 orders covering all OrderStatus cases)
        $budiAddrPayload = [
            'recipient_name' => $budiAddress->recipient_name,
            'phone_number' => $budiAddress->phone_number,
            'address_line' => $budiAddress->address_line,
            'district_name' => $budiAddress->district_name,
            'city_name' => $budiAddress->city_name,
            'province_name' => $budiAddress->province_name,
            'postal_code' => $budiAddress->postal_code,
        ];

        $sitiAddrPayload = [
            'recipient_name' => $sitiAddress->recipient_name,
            'phone_number' => $sitiAddress->phone_number,
            'address_line' => $sitiAddress->address_line,
            'district_name' => $sitiAddress->district_name,
            'city_name' => $sitiAddress->city_name,
            'province_name' => $sitiAddress->province_name,
            'postal_code' => $sitiAddress->postal_code,
        ];

        $ordersBlueprint = [
            // Order 1: Completed & Delivered
            [
                'order_number' => 'INV/20261010/RLO-6891',
                'user_id' => $budi->id,
                'status' => OrderStatus::Completed,
                'created_at' => now()->subDays(10),
                'shipping_address' => $budiAddrPayload,
                'items' => [
                    ['product' => $pickProduct('jam-tangan', 0), 'qty' => 1],
                ],
                'shipment' => [
                    'courier_code' => 'jne',
                    'courier_service' => 'REG',
                    'shipping_cost' => 18000,
                    'tracking_number' => 'JNE26101148291034',
                    'status' => ShippingStatus::Delivered,
                    'shipped_at' => now()->subDays(8),
                    'delivered_at' => now()->subDays(6),
                    'mock_tracking_history' => [
                        ['status' => 'pending', 'label' => 'Menunggu pengemasan', 'note' => 'Pesanan dibuat, menunggu pickup kurir', 'at' => now()->subDays(9)->toIso8601String()],
                        ['status' => 'picked_up', 'label' => 'Dijemput kurir', 'note' => 'Paket dijemput kurir JNE REG', 'at' => now()->subDays(8)->toIso8601String()],
                        ['status' => 'in_transit', 'label' => 'Dalam perjalanan', 'note' => 'Paket menuju hub Jakarta Selatan', 'at' => now()->subDays(7)->toIso8601String()],
                        ['status' => 'delivered', 'label' => 'Terkirim', 'note' => 'Diterima oleh Budi Santoso', 'at' => now()->subDays(6)->toIso8601String()],
                    ],
                ],
                'payment' => [
                    'gateway' => 'reloo_pay',
                    'payment_method' => 'qris',
                    'transaction_id' => 'PAY-20261010-6891AB',
                    'status' => PaymentStatus::Paid,
                    'paid_at' => now()->subDays(10),
                ],
                'customer_note' => 'Mohon bubble wrap tebal untuk kotak jam tangan.',
            ],

            // Order 2: Shipped & In Transit
            [
                'order_number' => 'INV/20261015/RLO-7102',
                'user_id' => $siti->id,
                'status' => OrderStatus::Shipped,
                'created_at' => now()->subDays(3),
                'shipping_address' => $sitiAddrPayload,
                'items' => [
                    ['product' => $pickProduct('sepatu', 0), 'qty' => 1],
                    ['product' => $pickProduct('tas', 0), 'qty' => 1],
                ],
                'shipment' => [
                    'courier_code' => 'sicepat',
                    'courier_service' => 'BEST',
                    'shipping_cost' => 24000,
                    'tracking_number' => '004829173645',
                    'status' => ShippingStatus::InTransit,
                    'shipped_at' => now()->subDays(2),
                    'delivered_at' => null,
                    'mock_tracking_history' => [
                        ['status' => 'pending', 'label' => 'Menunggu pengemasan', 'note' => 'Pesanan siap dipickup', 'at' => now()->subDays(3)->toIso8601String()],
                        ['status' => 'picked_up', 'label' => 'Dijemput kurir', 'note' => 'Paket dijemput kurir SiCepat BEST', 'at' => now()->subDays(2)->toIso8601String()],
                        ['status' => 'in_transit', 'label' => 'Dalam perjalanan', 'note' => 'Paket sedang menuju hub Kota Bandung', 'at' => now()->subDay()->toIso8601String()],
                    ],
                ],
                'payment' => [
                    'gateway' => 'reloo_pay',
                    'payment_method' => 'qris',
                    'transaction_id' => 'PAY-20261015-7102CD',
                    'status' => PaymentStatus::Paid,
                    'paid_at' => now()->subDays(3),
                ],
                'customer_note' => 'Kirim saat jam kerja kantor ya min.',
            ],

            // Order 3: Processing
            [
                'order_number' => 'INV/20261018/RLO-7531',
                'user_id' => $budi->id,
                'status' => OrderStatus::Processing,
                'created_at' => now()->subDay(),
                'shipping_address' => $budiAddrPayload,
                'items' => [
                    ['product' => $pickProduct('elektronik', 0), 'qty' => 1],
                ],
                'shipment' => [
                    'courier_code' => 'jnt',
                    'courier_service' => 'EZ',
                    'shipping_cost' => 15000,
                    'tracking_number' => null,
                    'status' => ShippingStatus::Packing,
                    'shipped_at' => null,
                    'delivered_at' => null,
                    'mock_tracking_history' => [
                        ['status' => 'packing', 'label' => 'Sedang dikemas', 'note' => 'Pembayaran terkonfirmasi, pesanan sedang dikemas', 'at' => now()->subDay()->toIso8601String()],
                    ],
                ],
                'payment' => [
                    'gateway' => 'reloo_pay',
                    'payment_method' => 'va_bca',
                    'transaction_id' => 'PAY-20261018-7531EF',
                    'payload' => [
                        'type' => 'va',
                        'bank_code' => 'BCA',
                        'bank_name' => 'BCA Virtual Account',
                        'va_number' => '3901081234567890',
                        'account_name' => 'PT Reloo Marketplace Indonesia',
                    ],
                    'status' => PaymentStatus::Paid,
                    'paid_at' => now()->subDay(),
                ],
                'customer_note' => 'Tolong dicek fungsi sebelum dipacking.',
            ],

            // Order 4: Paid / Waiting Manual Verification (with demo proof fallback image)
            [
                'order_number' => 'INV/20261019/RLO-7840',
                'user_id' => $siti->id,
                'status' => OrderStatus::Paid,
                'created_at' => now()->subHours(18),
                'shipping_address' => $sitiAddrPayload,
                'items' => [
                    ['product' => $pickProduct('pakaian', 0), 'qty' => 1],
                ],
                'shipment' => [
                    'courier_code' => 'jne',
                    'courier_service' => 'REG',
                    'shipping_cost' => 14000,
                    'tracking_number' => null,
                    'status' => ShippingStatus::Pending,
                    'shipped_at' => null,
                    'delivered_at' => null,
                    'mock_tracking_history' => [
                        ['status' => 'pending', 'label' => 'Menunggu pickup', 'note' => 'Menunggu verifikasi pembayaran manual', 'at' => now()->subHours(18)->toIso8601String()],
                    ],
                ],
                'payment' => [
                    'gateway' => 'reloo_pay',
                    'payment_method' => 'va_briva',
                    'transaction_id' => 'PAY-20261019-7840GH',
                    'status' => PaymentStatus::WaitingVerification,
                    'proof_fallback_url' => '/images/demo/payment-proof-rlo-7840.png',
                    'payload' => [
                        'type' => 'va',
                        'bank_code' => 'BRI',
                        'bank_name' => 'BRI Virtual Account (BRIVA)',
                        'va_number' => '7777708912345678',
                        'account_name' => 'PT Reloo Marketplace Indonesia',
                    ],
                    'paid_at' => null,
                ],
                'customer_note' => 'Sudah ditransfer dari rekening an Siti Rahmawati.',
            ],

            // Order 5: Pending Payment
            [
                'order_number' => 'INV/20261020/RLO-8012',
                'user_id' => $budi->id,
                'status' => OrderStatus::PendingPayment,
                'created_at' => now()->subHours(4),
                'shipping_address' => $budiAddrPayload,
                'items' => [
                    ['product' => $pickProduct('sepatu', 1), 'qty' => 1],
                ],
                'shipment' => [
                    'courier_code' => 'sicepat',
                    'courier_service' => 'BEST',
                    'shipping_cost' => 20000,
                    'tracking_number' => null,
                    'status' => ShippingStatus::Pending,
                    'shipped_at' => null,
                    'delivered_at' => null,
                    'mock_tracking_history' => [
                        ['status' => 'pending', 'label' => 'Menunggu pickup', 'note' => 'Pesanan dibuat, menunggu pembayaran', 'at' => now()->subHours(4)->toIso8601String()],
                    ],
                ],
                'payment' => [
                    'gateway' => 'reloo_pay',
                    'payment_method' => 'qris',
                    'transaction_id' => 'PAY-20261020-8012JK',
                    'status' => PaymentStatus::Pending,
                    'expires_at' => now()->addHours(20),
                    'paid_at' => null,
                ],
                'customer_note' => null,
            ],

            // Order 6: Cancelled & Expired
            [
                'order_number' => 'INV/20261012/RLO-6290',
                'user_id' => $siti->id,
                'status' => OrderStatus::Cancelled,
                'created_at' => now()->subDays(7),
                'shipping_address' => $sitiAddrPayload,
                'items' => [
                    ['product' => $pickProduct('tas', 1), 'qty' => 1],
                ],
                'shipment' => [
                    'courier_code' => 'jne',
                    'courier_service' => 'REG',
                    'shipping_cost' => 28000,
                    'tracking_number' => null,
                    'status' => ShippingStatus::Pending,
                    'shipped_at' => null,
                    'delivered_at' => null,
                    'mock_tracking_history' => [
                        ['status' => 'pending', 'label' => 'Menunggu pickup', 'note' => 'Pesanan dibatalkan karena melewati batas waktu pembayaran', 'at' => now()->subDays(6)->toIso8601String()],
                    ],
                ],
                'payment' => [
                    'gateway' => 'reloo_pay',
                    'payment_method' => 'qris',
                    'transaction_id' => 'PAY-20261012-6290LM',
                    'status' => PaymentStatus::Expired,
                    'expires_at' => now()->subDays(6),
                    'paid_at' => null,
                ],
                'customer_note' => 'Batas waktu pembayaran 1x24 jam telah berakhir.',
            ],
        ];

        foreach ($ordersBlueprint as $orderData) {
            if (Order::where('order_number', $orderData['order_number'])->exists()) {
                continue;
            }

            $subtotal = 0;
            $orderItemsPayload = [];

            foreach ($orderData['items'] as $itemRef) {
                $product = $itemRef['product'] ?? null;
                if (! $product) {
                    continue;
                }

                $lineSubtotal = $product->price * $itemRef['qty'];
                $subtotal += $lineSubtotal;

                $orderItemsPayload[] = [
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'product_sku' => $product->sku,
                    'price' => $product->price,
                    'quantity' => $itemRef['qty'],
                    'weight_grams' => $product->weight_grams * $itemRef['qty'],
                    'subtotal' => $lineSubtotal,
                ];
            }

            $shippingCost = $orderData['shipment']['shipping_cost'];
            $totalAmount = $subtotal + $shippingCost;

            $order = new Order([
                'order_number' => $orderData['order_number'],
                'user_id' => $orderData['user_id'],
                'status' => $orderData['status'],
                'subtotal' => $subtotal,
                'shipping_cost' => $shippingCost,
                'total_amount' => $totalAmount,
                'shipping_address' => $orderData['shipping_address'],
                'customer_note' => $orderData['customer_note'],
            ]);
            $order->created_at = $orderData['created_at'];
            $order->updated_at = $orderData['created_at'];
            $order->save();

            foreach ($orderItemsPayload as $itemPayload) {
                OrderItem::create([
                    'order_id' => $order->id,
                    ...$itemPayload,
                ]);
            }

            OrderShipment::create([
                'order_id' => $order->id,
                ...$orderData['shipment'],
            ]);

            OrderPayment::create([
                'order_id' => $order->id,
                'amount' => $totalAmount,
                ...$orderData['payment'],
            ]);
        }
    }
}
