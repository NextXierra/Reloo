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

        // 4. Categories (5)
        $categoriesData = [
            [
                'name' => 'Sepatu',
                'slug' => 'sepatu',
                'description' => 'Sneakers, boots, dan sepatu formal baru & preloved.',
                'fallback_image_url' => 'https://images.unsplash.com/photo-1542291026-7eec264c27ff?auto=format&fit=crop&w=600&q=80',
            ],
            [
                'name' => 'Tas',
                'slug' => 'tas',
                'description' => 'Backpack, tote bag, sling bag, dan tas kulit branded bergaransi original.',
                'fallback_image_url' => 'https://images.unsplash.com/photo-1584917865442-de89df76afd3?auto=format&fit=crop&w=600&q=80',
            ],
            [
                'name' => 'Jam Tangan',
                'slug' => 'jam-tangan',
                'description' => 'Jam tangan mewah, analog klasik, dan smartwatch koleksi terbaik.',
                'fallback_image_url' => 'https://images.unsplash.com/photo-1524805444758-089113d48a6d?auto=format&fit=crop&w=600&q=80',
            ],
            [
                'name' => 'Elektronik',
                'slug' => 'elektronik',
                'description' => 'Gadget, audio, kamera retro, dan perangkat elektronik fungsional teruji.',
                'fallback_image_url' => 'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?auto=format&fit=crop&w=600&q=80',
            ],
            [
                'name' => 'Pakaian',
                'slug' => 'pakaian',
                'description' => 'Jaket kulit, denim vintage, hoodie, dan pakaian preloved pilihan.',
                'fallback_image_url' => 'https://images.unsplash.com/photo-1551028719-00167b16eac5?auto=format&fit=crop&w=600&q=80',
            ],
        ];

        $categories = [];
        foreach ($categoriesData as $catData) {
            $categories[$catData['slug']] = Category::firstOrCreate(
                ['slug' => $catData['slug']],
                $catData
            );
        }

        // 5. Products (25 items: 5 per category)
        $productsData = [
            // --- SEPATU ---
            [
                'category_slug' => 'sepatu',
                'name' => 'Nike Air Max 270 Black White',
                'slug' => 'nike-air-max-270-black-white',
                'sku' => 'RLO-SH-001',
                'condition' => ProductCondition::LikeNew,
                'price' => 1250000,
                'original_price' => 2200000,
                'weight_grams' => 1100,
                'stock' => 3,
                'description' => "Sepatu sneakers Nike Air Max 270 Black White original preloved.\n\nKondisi 9.5/10 (Seperti Baru). Outsole masih tebal, insole original empuk, no minus sobek, siap pakai langsung gaya.",
                'fallback_image_urls' => [
                    'https://images.unsplash.com/photo-1542291026-7eec264c27ff?auto=format&fit=crop&w=800&q=80',
                    'https://images.unsplash.com/photo-1608231387042-66d1773070a5?auto=format&fit=crop&w=800&q=80',
                ],
            ],
            [
                'category_slug' => 'sepatu',
                'name' => 'Adidas Ultraboost Light Core Black',
                'slug' => 'adidas-ultraboost-light-core-black',
                'sku' => 'RLO-SH-002',
                'condition' => ProductCondition::New,
                'price' => 2400000,
                'original_price' => 3100000,
                'weight_grams' => 950,
                'stock' => 5,
                'description' => "Brand New In Box (BNIB) Adidas Ultraboost Light.\n\nKondisi 10/10 (Baru). Sepatu lari premium dengan bantalan Boost ternyaman, lengkap tag dan struk pembelian resmi.",
                'fallback_image_urls' => [
                    'https://images.unsplash.com/photo-1584735935682-2f2b69dff9d2?auto=format&fit=crop&w=800&q=80',
                ],
            ],
            [
                'category_slug' => 'sepatu',
                'name' => 'New Balance 990v5 Made in USA Grey',
                'slug' => 'new-balance-990v5-made-in-usa-grey',
                'sku' => 'RLO-SH-003',
                'condition' => ProductCondition::LikeNew,
                'price' => 2150000,
                'original_price' => 3999000,
                'weight_grams' => 1150,
                'stock' => 2,
                'description' => "Sneakers legendaris New Balance 990v5 abu-abu ikonik buatan Amerika Serikat.\n\nKondisi 9.3/10 (Seperti Baru). Suede pigskin bersih terawat, midsole ENCAP kokoh, tapak karet sangat minim abrasi, lengkap kotak pengganti.",
                'fallback_image_urls' => [
                    'https://images.unsplash.com/photo-1539185441755-769473a23570?auto=format&fit=crop&w=800&q=80',
                ],
            ],
            [
                'category_slug' => 'sepatu',
                'name' => 'Red Wing Heritage Iron Ranger 8111 Boots',
                'slug' => 'red-wing-heritage-iron-ranger-8111-boots',
                'sku' => 'RLO-SH-004',
                'condition' => ProductCondition::Good,
                'price' => 3200000,
                'original_price' => 5800000,
                'weight_grams' => 1800,
                'stock' => 1,
                'description' => "Boots kerja klasik Red Wing 8111 Amber Harness leather buatan Minnesota USA.\n\nKondisi 8.7/10 (Bagus). Kulit tebal berpatina ganteng natural, sol Vibram 430 Mini-Lug masih tebal, konstruksi Goodyear Welt abadi.",
                'fallback_image_urls' => [
                    'https://images.unsplash.com/photo-1520639888713-7851133b1ed0?auto=format&fit=crop&w=800&q=80',
                ],
            ],
            [
                'category_slug' => 'sepatu',
                'name' => 'Dr. Martens 1461 Smooth Leather 3-Eye Shoe',
                'slug' => 'dr-martens-1461-smooth-leather-3-eye-shoe',
                'sku' => 'RLO-SH-005',
                'condition' => ProductCondition::Fair,
                'price' => 980000,
                'original_price' => 2399000,
                'weight_grams' => 1300,
                'stock' => 2,
                'description' => "Sepatu oxford kasual Dr. Martens 1461 Black Smooth original.\n\nKondisi 7.8/10 (Cukup). Ada lipatan alami di vamp depan khas kulit Dr. Martens, jahitan welt kuning masih kuat, sol AirWair tahan minyak.",
                'fallback_image_urls' => [
                    'https://images.unsplash.com/photo-1514989940723-e8e51635b782?auto=format&fit=crop&w=800&q=80',
                ],
            ],

            // --- TAS ---
            [
                'category_slug' => 'tas',
                'name' => 'Fjallraven Kanken Classic Backpack Ochre',
                'slug' => 'fjallraven-kanken-classic-backpack-ochre',
                'sku' => 'RLO-BG-001',
                'condition' => ProductCondition::Good,
                'price' => 680000,
                'original_price' => 1350000,
                'weight_grams' => 600,
                'stock' => 2,
                'description' => "Tas punggung Fjallraven Kanken warna Ochre Yellow original.\n\nKondisi 8.5/10 (Bagus). Bahan Vinylon F awet tahan air, retsleting YKK mulus, ada pemakaian wajar di bagian bawah, tanpa robek.",
                'fallback_image_urls' => [
                    'https://images.unsplash.com/photo-1584917865442-de89df76afd3?auto=format&fit=crop&w=800&q=80',
                ],
            ],
            [
                'category_slug' => 'tas',
                'name' => 'Coach Vintage Leather Duffle Bag',
                'slug' => 'coach-vintage-leather-duffle-bag',
                'sku' => 'RLO-BG-002',
                'condition' => ProductCondition::Fair,
                'price' => 1850000,
                'original_price' => 5500000,
                'weight_grams' => 1400,
                'stock' => 1,
                'description' => "Tas kulit asli Coach Vintage Duffle koleksi antik.\n\nKondisi 7.5/10 (Cukup). Kulit tebal berpatina alami vintage yang estetik, tali selempang kokoh, hardware kuningan sedikit pudar alami.",
                'fallback_image_urls' => [
                    'https://images.unsplash.com/photo-1548036328-c9fa89d128fa?auto=format&fit=crop&w=800&q=80',
                ],
            ],
            [
                'category_slug' => 'tas',
                'name' => 'Porter Yoshida & Co Tanker 2-Way Helmet Bag Black',
                'slug' => 'porter-yoshida-tanker-2-way-helmet-bag-black',
                'sku' => 'RLO-BG-003',
                'condition' => ProductCondition::LikeNew,
                'price' => 2650000,
                'original_price' => 4200000,
                'weight_grams' => 850,
                'stock' => 2,
                'description' => "Tas jinjing & selempang ikonik Porter Tokyo Tanker series nilon MA-1 militer.\n\nKondisi 9.4/10 (Seperti Baru). Bahan nilon satin empuk khas Porter, lining oranye cerah bersih tanpa noda tinta, kancing snap kencang sempurna.",
                'fallback_image_urls' => [
                    'https://images.unsplash.com/photo-1553062407-98eeb64c6a62?auto=format&fit=crop&w=800&q=80',
                ],
            ],
            [
                'category_slug' => 'tas',
                'name' => 'Freitag F11 Lassie Messenger Bag Recycled Tarp',
                'slug' => 'freitag-f11-lassie-messenger-bag',
                'sku' => 'RLO-BG-004',
                'condition' => ProductCondition::Good,
                'price' => 1750000,
                'original_price' => 2900000,
                'weight_grams' => 750,
                'stock' => 1,
                'description' => "Tas kurir ramah lingkungan dari terpal truk daur ulang asal Zurich Swiss.\n\nKondisi 8.6/10 (Bagus). Desain motif unik 1-of-1 di dunia, velcro merekat sangat kuat, sabuk pengaman mobil sebagai strap super kuat.",
                'fallback_image_urls' => [
                    'https://images.unsplash.com/photo-1622560480605-d83c853bc5c3?auto=format&fit=crop&w=800&q=80',
                ],
            ],
            [
                'category_slug' => 'tas',
                'name' => 'Bellroy Classic Backpack Plus 24L Charcoal',
                'slug' => 'bellroy-classic-backpack-plus-24l-charcoal',
                'sku' => 'RLO-BG-005',
                'condition' => ProductCondition::New,
                'price' => 1850000,
                'original_price' => 2490000,
                'weight_grams' => 950,
                'stock' => 3,
                'description' => "Backpack modern urban komuter Bellroy kapasitas 24 Liter warna Charcoal.\n\nKondisi 10/10 (Baru dengan tag). Kompartemen laptop terpisah busa tebal hingga 16 inci, saku akses cepat tersembunyi, kain tahan cipratan air.",
                'fallback_image_urls' => [
                    'https://images.unsplash.com/photo-1577733966973-d680bffd2e80?auto=format&fit=crop&w=800&q=80',
                ],
            ],

            // --- JAM TANGAN ---
            [
                'category_slug' => 'jam-tangan',
                'name' => 'Seiko 5 Sports Automatic SRPD55K1',
                'slug' => 'seiko-5-sports-automatic-srpd55k1',
                'sku' => 'RLO-WT-001',
                'condition' => ProductCondition::LikeNew,
                'price' => 2850000,
                'original_price' => 4100000,
                'weight_grams' => 450,
                'stock' => 2,
                'description' => "Jam tangan mekanik otomatis Seiko 5 Sports dial hitam klasik.\n\nKondisi 9.5/10 (Seperti Baru). Kaliber 4R36 power reserve 41 jam, bezel rotating lancar, kaca hardlex mulus tanpa baret, fullset box dan kartu garansi.",
                'fallback_image_urls' => [
                    'https://images.unsplash.com/photo-1524805444758-089113d48a6d?auto=format&fit=crop&w=800&q=80',
                ],
            ],
            [
                'category_slug' => 'jam-tangan',
                'name' => 'Apple Watch Series 8 GPS 45mm Midnight',
                'slug' => 'apple-watch-series-8-gps-45mm-midnight',
                'sku' => 'RLO-WT-002',
                'condition' => ProductCondition::Good,
                'price' => 4300000,
                'original_price' => 6999000,
                'weight_grams' => 350,
                'stock' => 3,
                'description' => "Smartwatch Apple Watch Series 8 Aluminium Midnight.\n\nKondisi 9/10 (Bagus). Battery Health 94%, fungsi sensor ECG dan detak jantung 100% normal, kelengkapan kabel charger magnetik original.",
                'fallback_image_urls' => [
                    'https://images.unsplash.com/photo-1508685096489-7aacd43bd3b1?auto=format&fit=crop&w=800&q=80',
                ],
            ],
            [
                'category_slug' => 'jam-tangan',
                'name' => 'Hamilton Khaki Field Mechanical 38mm White Dial',
                'slug' => 'hamilton-khaki-field-mechanical-38mm-white-dial',
                'sku' => 'RLO-WT-003',
                'condition' => ProductCondition::LikeNew,
                'price' => 6200000,
                'original_price' => 8900000,
                'weight_grams' => 350,
                'stock' => 1,
                'description' => "Jam tangan militer mekanik putar tangan Swiss Hamilton Khaki Field.\n\nKondisi 9.6/10 (Seperti Baru). Kaliber H-50 dengan power reserve 80 jam, case stainless sandblasted matte bebas silau, kaca safir jernih tanpa cacat.",
                'fallback_image_urls' => [
                    'https://images.unsplash.com/photo-1524805444758-089113d48a6d?auto=format&fit=crop&w=800&q=80',
                ],
            ],
            [
                'category_slug' => 'jam-tangan',
                'name' => 'Casio G-Shock DW-5600BB All Black Series',
                'slug' => 'casio-g-shock-dw-5600bb-all-black',
                'sku' => 'RLO-WT-004',
                'condition' => ProductCondition::Good,
                'price' => 650000,
                'original_price' => 1299000,
                'weight_grams' => 250,
                'stock' => 4,
                'description' => "G-Shock kotak klasik seri DW-5600BB matte stealth black.\n\nKondisi 8.9/10 (Bagus). Bezel dan strap resin bersih, tombol-tombol empuk, ketahanan air 200m teruji aman untuk berenang dan outdoor.",
                'fallback_image_urls' => [
                    'https://images.unsplash.com/photo-1523275335684-37898b6baf30?auto=format&fit=crop&w=800&q=80',
                ],
            ],
            [
                'category_slug' => 'jam-tangan',
                'name' => 'Tissot PRX Powermatic 80 Blue Dial Automatic',
                'slug' => 'tissot-prx-powermatic-80-blue-dial',
                'sku' => 'RLO-WT-005',
                'condition' => ProductCondition::New,
                'price' => 8750000,
                'original_price' => 11200000,
                'weight_grams' => 500,
                'stock' => 2,
                'description' => "Jam tangan sporty terintegrasi Tissot PRX Powermatic 80 dial waffle biru.\n\nKondisi 10/10 (Baru Bergaransi Resmi). Mesin otomatis Powermatic 80 berpepatah Nivachron anti-magnetik, rantai terintegrasi satin finish mewah.",
                'fallback_image_urls' => [
                    'https://images.unsplash.com/photo-1533139502658-0198f920d8e8?auto=format&fit=crop&w=800&q=80',
                ],
            ],

            // --- ELEKTRONIK ---
            [
                'category_slug' => 'elektronik',
                'name' => 'Sony WH-1000XM4 Noise Canceling Headphones',
                'slug' => 'sony-wh-1000xm4-noise-canceling-headphones',
                'sku' => 'RLO-EL-001',
                'condition' => ProductCondition::LikeNew,
                'price' => 2950000,
                'original_price' => 4500000,
                'weight_grams' => 800,
                'stock' => 4,
                'description' => "Headphone nirkabel terbaik kelas dunia Sony WH-1000XM4 warna Hitam.\n\nKondisi 9.5/10 (Seperti Baru). ANC kedap suara luar biasa, baterai tahan 30 jam, earpad empuk bebas ngelupas, lengkap hardcase dan kabel.",
                'fallback_image_urls' => [
                    'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?auto=format&fit=crop&w=800&q=80',
                ],
            ],
            [
                'category_slug' => 'elektronik',
                'name' => 'Fujifilm X-T30 Mirrorless Camera + XC 15-45mm Kit',
                'slug' => 'fujifilm-x-t30-mirrorless-camera-kit',
                'sku' => 'RLO-EL-002',
                'condition' => ProductCondition::LikeNew,
                'price' => 9850000,
                'original_price' => 14500000,
                'weight_grams' => 1200,
                'stock' => 1,
                'description' => "Kamera mirrorless retro Fujifilm X-T30 Charcoal Silver dengan simulasi film khas Fuji.\n\nKondisi 9.4/10 (Seperti Baru). Shutter count rendah di bawah 3.000 jepretan, sensor X-Trans CMOS 4 bersih kinclong, lensa bebas jamur dan debu.",
                'fallback_image_urls' => [
                    'https://images.unsplash.com/photo-1516035069371-29a1b244cc32?auto=format&fit=crop&w=800&q=80',
                ],
            ],
            [
                'category_slug' => 'elektronik',
                'name' => 'Marshall Acton II Bluetooth Speaker Classic Black',
                'slug' => 'marshall-acton-ii-bluetooth-speaker-black',
                'sku' => 'RLO-EL-003',
                'condition' => ProductCondition::Good,
                'price' => 2450000,
                'original_price' => 3999000,
                'weight_grams' => 2850,
                'stock' => 2,
                'description' => "Speaker home audio legendaris Marshall Acton II berkarakter suara hangat dan nendang.\n\nKondisi 8.8/10 (Bagus). Knob bass, treble, dan volume berputar halus, vinyl body mulus tanpa robek, suara bass mantap bebas cempreng.",
                'fallback_image_urls' => [
                    'https://images.unsplash.com/photo-1545454675-3531b543be5d?auto=format&fit=crop&w=800&q=80',
                ],
            ],
            [
                'category_slug' => 'elektronik',
                'name' => 'Keychron Q1 V2 QMK Custom Mechanical Keyboard',
                'slug' => 'keychron-q1-v2-qmk-custom-mechanical-keyboard',
                'sku' => 'RLO-EL-004',
                'condition' => ProductCondition::LikeNew,
                'price' => 2100000,
                'original_price' => 2890000,
                'weight_grams' => 1950,
                'stock' => 3,
                'description' => "Keyboard mekanikal premium bodi aluminium solid CNC layout 75% hot-swappable.\n\nKondisi 9.5/10 (Seperti Baru). Gateron G Pro Red switches linear halus, double-gasket mount empuk, keycaps PBT tahan kilap, kabel braided Type-C original.",
                'fallback_image_urls' => [
                    'https://images.unsplash.com/photo-1587829741301-dc798b83add3?auto=format&fit=crop&w=800&q=80',
                ],
            ],
            [
                'category_slug' => 'elektronik',
                'name' => 'Nintendo Switch OLED Model White Console',
                'slug' => 'nintendo-switch-oled-model-white-console',
                'sku' => 'RLO-EL-005',
                'condition' => ProductCondition::Fair,
                'price' => 2850000,
                'original_price' => 4699000,
                'weight_grams' => 1400,
                'stock' => 2,
                'description' => "Konsol game genggam Nintendo Switch varian layar OLED 7 inci warna Putih.\n\nKondisi 7.9/10 (Cukup). Ada lecet halus pemakaian di dock, layar terlindungi tempered glass bebas baret, Joy-Con normal tanpa drift.",
                'fallback_image_urls' => [
                    'https://images.unsplash.com/photo-1578303512597-81e6cc155b3e?auto=format&fit=crop&w=800&q=80',
                ],
            ],

            // --- PAKAIAN ---
            [
                'category_slug' => 'pakaian',
                'name' => 'Levi\'s Vintage Denim Trucker Jacket Type III',
                'slug' => 'levis-vintage-denim-trucker-jacket-type-iii',
                'sku' => 'RLO-CL-001',
                'condition' => ProductCondition::Good,
                'price' => 750000,
                'original_price' => 1599000,
                'weight_grams' => 900,
                'stock' => 1,
                'description' => "Jaket jeans denim Levi's original Type III Trucker Jacket warna Medium Indigo.\n\nKondisi 8.8/10 (Bagus). Bahan rigid denim tebal, fading alami keren khas jaket vintage, kancing kuningan utuh semua.",
                'fallback_image_urls' => [
                    'https://images.unsplash.com/photo-1551028719-00167b16eac5?auto=format&fit=crop&w=800&q=80',
                ],
            ],
            [
                'category_slug' => 'pakaian',
                'name' => 'Carhartt Detroit Jacket J97 Blanket Lined Vintage',
                'slug' => 'carhartt-detroit-jacket-j97-blanket-lined',
                'sku' => 'RLO-CL-002',
                'condition' => ProductCondition::Fair,
                'price' => 1950000,
                'original_price' => 3800000,
                'weight_grams' => 1350,
                'stock' => 1,
                'description' => "Jaket kerja vintage Carhartt Detroit J97 warna Carhartt Brown lining selimut hangat.\n\nKondisi 7.7/10 (Cukup - Authentic Distressed). Kerah korduroi cokelat tua, ritsleting dada lancar, fading alami khas workwear Amerika.",
                'fallback_image_urls' => [
                    'https://images.unsplash.com/photo-1544441893-675973e31985?auto=format&fit=crop&w=800&q=80',
                ],
            ],
            [
                'category_slug' => 'pakaian',
                'name' => 'Barbour Classic Bedale Waxed Cotton Jacket Olive',
                'slug' => 'barbour-classic-bedale-waxed-cotton-jacket-olive',
                'sku' => 'RLO-CL-003',
                'condition' => ProductCondition::Good,
                'price' => 3650000,
                'original_price' => 6500000,
                'weight_grams' => 1500,
                'stock' => 1,
                'description' => "Jaket katun berlapis lilin (waxed) asal Inggris Barbour Classic Bedale warna Olive Green.\n\nKondisi 8.6/10 (Bagus). Lapisan lilin baru di-rewax terawat wangi, lining katun tartan Barbour bersih, kancing storm flap lengkap.",
                'fallback_image_urls' => [
                    'https://images.unsplash.com/photo-1576995853123-5a10305d93c0?auto=format&fit=crop&w=800&q=80',
                ],
            ],
            [
                'category_slug' => 'pakaian',
                'name' => 'Ralph Lauren Custom Fit Oxford Cotton Shirt White',
                'slug' => 'ralph-lauren-custom-fit-oxford-cotton-shirt-white',
                'sku' => 'RLO-CL-004',
                'condition' => ProductCondition::LikeNew,
                'price' => 620000,
                'original_price' => 1850000,
                'weight_grams' => 400,
                'stock' => 4,
                'description' => "Kemeja formal & kasual Ralph Lauren bahan katun Oxford tebal berserat lembut.\n\nKondisi 9.4/10 (Seperti Baru). Bordir pony logo multi-warna presisi, kerah kancing tegak rapi, warna putih bersih bebas noda kuning kerah.",
                'fallback_image_urls' => [
                    'https://images.unsplash.com/photo-1596755094514-f87e34085b2c?auto=format&fit=crop&w=800&q=80',
                ],
            ],
            [
                'category_slug' => 'pakaian',
                'name' => 'Stussy 8 Ball Heavyweight Fleece Hoodie Ash Grey',
                'slug' => 'stussy-8-ball-heavyweight-fleece-hoodie-ash-grey',
                'sku' => 'RLO-CL-005',
                'condition' => ProductCondition::New,
                'price' => 1450000,
                'original_price' => 2200000,
                'weight_grams' => 950,
                'stock' => 3,
                'description' => "Hoodie fleece streetwear Stussy motif ikonik bola 8 (8 Ball) di bagian punggung.\n\nKondisi 10/10 (Baru dengan tag plastik). Bahan katun fleece gramasi tebal 350gsm, sablon grafis tebal mulus tanpa retak.",
                'fallback_image_urls' => [
                    'https://images.unsplash.com/photo-1556905055-8f358a7a47b2?auto=format&fit=crop&w=800&q=80',
                ],
            ],
        ];

        $seededProducts = [];
        foreach ($productsData as $item) {
            $category = $categories[$item['category_slug']] ?? null;
            if (! $category) {
                continue;
            }

            $seededProducts[$item['sku']] = Product::firstOrCreate(
                ['sku' => $item['sku']],
                [
                    'category_id' => $category->id,
                    'name' => $item['name'],
                    'slug' => $item['slug'],
                    'condition' => $item['condition'],
                    'price' => $item['price'],
                    'original_price' => $item['original_price'],
                    'weight_grams' => $item['weight_grams'],
                    'stock' => $item['stock'],
                    'description' => $item['description'],
                    'is_active' => true,
                    'fallback_image_urls' => $item['fallback_image_urls'],
                ]
            );
        }

        // 6. Sample Orders (6 orders covering all OrderStatus cases)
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
                    ['sku' => 'RLO-WT-001', 'qty' => 1],
                ],
                'shipment' => [
                    'courier_code' => 'jne',
                    'courier_service' => 'REG',
                    'shipping_cost' => 12000,
                    'tracking_number' => 'MOCK-JNE-20261011-6891',
                    'status' => ShippingStatus::Delivered,
                    'shipped_at' => now()->subDays(8),
                    'delivered_at' => now()->subDays(6),
                    'mock_tracking_history' => [
                        ['status' => 'pending', 'label' => 'Menunggu pickup', 'note' => 'Pesanan dibuat, menunggu pickup kurir', 'at' => now()->subDays(9)->toIso8601String()],
                        ['status' => 'picked_up', 'label' => 'Dijemput kurir', 'note' => 'Paket dijemput kurir JNE REG', 'at' => now()->subDays(8)->toIso8601String()],
                        ['status' => 'in_transit', 'label' => 'Dalam perjalanan', 'note' => 'Paket menuju hub Jakarta Selatan', 'at' => now()->subDays(7)->toIso8601String()],
                        ['status' => 'delivered', 'label' => 'Terkirim', 'note' => 'Diterima oleh Budi Santoso', 'at' => now()->subDays(6)->toIso8601String()],
                    ],
                ],
                'payment' => [
                    'gateway' => 'mock',
                    'payment_method' => 'mock_qris',
                    'transaction_id' => 'MOCK-PAY-68910001',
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
                    ['sku' => 'RLO-SH-001', 'qty' => 1],
                    ['sku' => 'RLO-BG-001', 'qty' => 1],
                ],
                'shipment' => [
                    'courier_code' => 'sicepat',
                    'courier_service' => 'BEST',
                    'shipping_cost' => 36000,
                    'tracking_number' => 'MOCK-SICEPAT-20261016-7102',
                    'status' => ShippingStatus::InTransit,
                    'shipped_at' => now()->subDays(2),
                    'delivered_at' => null,
                    'mock_tracking_history' => [
                        ['status' => 'pending', 'label' => 'Menunggu pickup', 'note' => 'Pesanan siap dipickup', 'at' => now()->subDays(3)->toIso8601String()],
                        ['status' => 'picked_up', 'label' => 'Dijemput kurir', 'note' => 'Paket dijemput kurir SiCepat BEST', 'at' => now()->subDays(2)->toIso8601String()],
                        ['status' => 'in_transit', 'label' => 'Dalam perjalanan', 'note' => 'Paket sedang menuju hub Kota Bandung', 'at' => now()->subDay()->toIso8601String()],
                    ],
                ],
                'payment' => [
                    'gateway' => 'mock',
                    'payment_method' => 'mock_qris',
                    'transaction_id' => 'MOCK-PAY-71020002',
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
                    ['sku' => 'RLO-EL-001', 'qty' => 1],
                ],
                'shipment' => [
                    'courier_code' => 'jnt',
                    'courier_service' => 'EZ',
                    'shipping_cost' => 14000,
                    'tracking_number' => null,
                    'status' => ShippingStatus::Pending,
                    'shipped_at' => null,
                    'delivered_at' => null,
                    'mock_tracking_history' => [
                        ['status' => 'pending', 'label' => 'Menunggu pickup', 'note' => 'Pembayaran terkonfirmasi, pesanan sedang dikemas', 'at' => now()->subDay()->toIso8601String()],
                    ],
                ],
                'payment' => [
                    'gateway' => 'mock',
                    'payment_method' => 'mock_bank_transfer',
                    'transaction_id' => 'MOCK-PAY-75310003',
                    'status' => PaymentStatus::Paid,
                    'paid_at' => now()->subDay(),
                ],
                'customer_note' => 'Tolong dicek fungsi ANC sebelum dipacking.',
            ],

            // Order 4: Paid / Waiting Manual Verification (with demo proof fallback image)
            [
                'order_number' => 'INV/20261019/RLO-7840',
                'user_id' => $siti->id,
                'status' => OrderStatus::Paid,
                'created_at' => now()->subHours(18),
                'shipping_address' => $sitiAddrPayload,
                'items' => [
                    ['sku' => 'RLO-CL-001', 'qty' => 1],
                ],
                'shipment' => [
                    'courier_code' => 'jne',
                    'courier_service' => 'REG',
                    'shipping_cost' => 12000,
                    'tracking_number' => null,
                    'status' => ShippingStatus::Pending,
                    'shipped_at' => null,
                    'delivered_at' => null,
                    'mock_tracking_history' => [
                        ['status' => 'pending', 'label' => 'Menunggu pickup', 'note' => 'Menunggu verifikasi pembayaran manual', 'at' => now()->subHours(18)->toIso8601String()],
                    ],
                ],
                'payment' => [
                    'gateway' => 'mock',
                    'payment_method' => 'mock_bank_transfer',
                    'transaction_id' => 'MOCK-PAY-78400004',
                    'status' => PaymentStatus::WaitingVerification,
                    'proof_fallback_url' => '/images/demo/payment-proof-rlo-7840.png',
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
                    ['sku' => 'RLO-SH-002', 'qty' => 1],
                ],
                'shipment' => [
                    'courier_code' => 'sicepat',
                    'courier_service' => 'BEST',
                    'shipping_cost' => 18000,
                    'tracking_number' => null,
                    'status' => ShippingStatus::Pending,
                    'shipped_at' => null,
                    'delivered_at' => null,
                    'mock_tracking_history' => [
                        ['status' => 'pending', 'label' => 'Menunggu pickup', 'note' => 'Pesanan dibuat, menunggu pembayaran', 'at' => now()->subHours(4)->toIso8601String()],
                    ],
                ],
                'payment' => [
                    'gateway' => 'mock',
                    'payment_method' => 'mock_qris',
                    'transaction_id' => 'MOCK-PAY-80120005',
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
                    ['sku' => 'RLO-BG-002', 'qty' => 1],
                ],
                'shipment' => [
                    'courier_code' => 'jne',
                    'courier_service' => 'REG',
                    'shipping_cost' => 24000,
                    'tracking_number' => null,
                    'status' => ShippingStatus::Pending,
                    'shipped_at' => null,
                    'delivered_at' => null,
                    'mock_tracking_history' => [
                        ['status' => 'pending', 'label' => 'Menunggu pickup', 'note' => 'Pesanan dibatalkan karena melewati batas waktu pembayaran', 'at' => now()->subDays(6)->toIso8601String()],
                    ],
                ],
                'payment' => [
                    'gateway' => 'mock',
                    'payment_method' => 'mock_qris',
                    'transaction_id' => 'MOCK-PAY-62900006',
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
                $product = $seededProducts[$itemRef['sku']] ?? Product::where('sku', $itemRef['sku'])->first();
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
