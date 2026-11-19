<?php

namespace Database\Seeders;

use App\Models\User;
use App\Modules\Auth\Models\UserAddress;
use App\Modules\Catalog\Models\Category;
use App\Modules\Catalog\Models\Product;
use App\Modules\Catalog\Models\ProductImage;
use App\Modules\Order\Models\Order;
use App\Modules\Order\Models\OrderPayment;
use App\Modules\Order\Models\OrderShipment;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Seed Default Users
        $admin = User::firstOrCreate(
            ['email' => 'admin@reloo.id'],
            [
                'name' => 'Admin Reloo',
                'phone' => '081234567890',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'email_verified_at' => now(),
            ]
        );

        $customer = User::firstOrCreate(
            ['email' => 'user@reloo.id'],
            [
                'name' => 'Budi Santoso',
                'phone' => '089876543210',
                'password' => Hash::make('password'),
                'role' => 'customer',
                'email_verified_at' => now(),
            ]
        );

        $customer2 = User::firstOrCreate(
            ['email' => 'siti@reloo.id'],
            [
                'name' => 'Siti Rahmawati',
                'phone' => '081398765432',
                'password' => Hash::make('password'),
                'role' => 'customer',
                'email_verified_at' => now(),
            ]
        );

        // Seed Customer Default Addresses
        $budiAddress = UserAddress::firstOrCreate(
            ['user_id' => $customer->id, 'recipient_name' => 'Budi Santoso'],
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
            ['user_id' => $customer2->id, 'recipient_name' => 'Siti Rahmawati'],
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

        // 2. Seed Categories
        $categoriesData = [
            [
                'name' => 'Sepatu',
                'slug' => 'sepatu',
                'description' => 'Sneakers, boots, dan sepatu formal pilihan berkualitas baru & preloved terkurasi.',
                'image_path' => 'https://images.unsplash.com/photo-1542291026-7eec264c27ff?auto=format&fit=crop&w=600&q=80',
            ],
            [
                'name' => 'Tas',
                'slug' => 'tas',
                'description' => 'Backpack, tote bag, sling bag, dan tas kulit branded bergaransi original.',
                'image_path' => 'https://images.unsplash.com/photo-1584917865442-de89df76afd3?auto=format&fit=crop&w=600&q=80',
            ],
            [
                'name' => 'Jam Tangan',
                'slug' => 'jam-tangan',
                'description' => 'Jam tangan mewah, analog klasik, dan smartwatch koleksi terbaik.',
                'image_path' => 'https://images.unsplash.com/photo-1522335789203-aabd1fc54bc9?auto=format&fit=crop&w=600&q=80',
            ],
            [
                'name' => 'Elektronik',
                'slug' => 'elektronik',
                'description' => 'Gadget, audio, kamera retro, dan perangkat elektronik fungsional teruji.',
                'image_path' => 'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?auto=format&fit=crop&w=600&q=80',
            ],
            [
                'name' => 'Pakaian',
                'slug' => 'pakaian',
                'description' => 'Jaket kulit, denim vintage, hoodie, dan outfit santai kurasi eksklusif.',
                'image_path' => 'https://images.unsplash.com/photo-1551028719-00167b16eac5?auto=format&fit=crop&w=600&q=80',
            ],
        ];

        $categories = [];
        foreach ($categoriesData as $catData) {
            $categories[$catData['slug']] = Category::firstOrCreate(
                ['slug' => $catData['slug']],
                $catData
            );
        }

        // 3. Seed Products (25 Items: 5 Per Kategori)
        $productsData = [
            // --- KATEGORI: SEPATU ---
            [
                'category_slug' => 'sepatu',
                'name' => 'Nike Air Max 270 Black White',
                'slug' => 'nike-air-max-270-black-white',
                'sku' => 'RLO-SH-001',
                'condition' => 'like_new',
                'price' => 1250000,
                'original_price' => 2200000,
                'weight_grams' => 1100,
                'stock' => 3,
                'description' => "Sepatu sneakers Nike Air Max 270 Black White original preloved.\n\nKondisi 9.5/10 (Seperti Baru). Outsole masih tebal, insole original empuk, no minus sobek, siap pakai langsung gaya.",
                'images' => [
                    'https://images.unsplash.com/photo-1542291026-7eec264c27ff?auto=format&fit=crop&w=800&q=80',
                    'https://images.unsplash.com/photo-1608231387042-66d1773070a5?auto=format&fit=crop&w=800&q=80',
                ],
            ],
            [
                'category_slug' => 'sepatu',
                'name' => 'Adidas Ultraboost Light Core Black',
                'slug' => 'adidas-ultraboost-light-core-black',
                'sku' => 'RLO-SH-002',
                'condition' => 'new',
                'price' => 2400000,
                'original_price' => 3100000,
                'weight_grams' => 950,
                'stock' => 5,
                'description' => "Brand New In Box (BNIB) Adidas Ultraboost Light.\n\nKondisi 10/10 (Baru). Sepatu lari premium dengan bantalan Boost ternyaman, lengkap tag dan struk pembelian resmi.",
                'images' => [
                    'https://images.unsplash.com/photo-1584735935682-2f2b69dff9d2?auto=format&fit=crop&w=800&q=80',
                ],
            ],
            [
                'category_slug' => 'sepatu',
                'name' => 'New Balance 990v5 Made in USA Grey',
                'slug' => 'new-balance-990v5-made-in-usa-grey',
                'sku' => 'RLO-SH-003',
                'condition' => 'like_new',
                'price' => 2150000,
                'original_price' => 3999000,
                'weight_grams' => 1150,
                'stock' => 2,
                'description' => "Sneakers legendaris New Balance 990v5 abu-abu ikonik buatan Amerika Serikat.\n\nKondisi 9.3/10 (Seperti Baru). Suede pigskin bersih terawat, midsole ENCAP kokoh, tapak karet sangat minim abrasi, lengkap kotak pengganti.",
                'images' => [
                    'https://images.unsplash.com/photo-1539185441755-769473a23570?auto=format&fit=crop&w=800&q=80',
                ],
            ],
            [
                'category_slug' => 'sepatu',
                'name' => 'Red Wing Heritage Iron Ranger 8111 Boots',
                'slug' => 'red-wing-heritage-iron-ranger-8111-boots',
                'sku' => 'RLO-SH-004',
                'condition' => 'good',
                'price' => 3200000,
                'original_price' => 5800000,
                'weight_grams' => 1800,
                'stock' => 1,
                'description' => "Boots kerja klasik Red Wing 8111 Amber Harness leather buatan Minnesota USA.\n\nKondisi 8.7/10 (Bagus). Kulit tebal berpatina ganteng natural, sol Vibram 430 Mini-Lug masih tebal, konstruksi Goodyear Welt abadi.",
                'images' => [
                    'https://images.unsplash.com/photo-1520639888713-7851133b1ed0?auto=format&fit=crop&w=800&q=80',
                ],
            ],
            [
                'category_slug' => 'sepatu',
                'name' => 'Dr. Martens 1461 Smooth Leather 3-Eye Shoe',
                'slug' => 'dr-martens-1461-smooth-leather-3-eye-shoe',
                'sku' => 'RLO-SH-005',
                'condition' => 'fair',
                'price' => 980000,
                'original_price' => 2399000,
                'weight_grams' => 1300,
                'stock' => 2,
                'description' => "Sepatu oxford kasual Dr. Martens 1461 Black Smooth original.\n\nKondisi 7.8/10 (Cukup). Ada lipatan alami di vamp depan khas kulit Dr. Martens, jahitan welt kuning masih kuat, sol AirWair tahan minyak.",
                'images' => [
                    'https://images.unsplash.com/photo-1514989940723-e8e51635b782?auto=format&fit=crop&w=800&q=80',
                ],
            ],

            // --- KATEGORI: TAS ---
            [
                'category_slug' => 'tas',
                'name' => 'Fjallraven Kanken Classic Backpack Ochre',
                'slug' => 'fjallraven-kanken-classic-backpack-ochre',
                'sku' => 'RLO-BG-001',
                'condition' => 'good',
                'price' => 680000,
                'original_price' => 1350000,
                'weight_grams' => 600,
                'stock' => 2,
                'description' => "Tas punggung Fjallraven Kanken warna Ochre Yellow original.\n\nKondisi 8.5/10 (Bagus). Bahan Vinylon F awet tahan air, retsleting YKK mulus, ada pemakaian wajar di bagian bawah, tanpa robek.",
                'images' => [
                    'https://images.unsplash.com/photo-1584917865442-de89df76afd3?auto=format&fit=crop&w=800&q=80',
                ],
            ],
            [
                'category_slug' => 'tas',
                'name' => 'Coach Vintage Leather Duffle Bag',
                'slug' => 'coach-vintage-leather-duffle-bag',
                'sku' => 'RLO-BG-002',
                'condition' => 'fair',
                'price' => 1850000,
                'original_price' => 5500000,
                'weight_grams' => 1400,
                'stock' => 1,
                'description' => "Tas kulit asli Coach Vintage Duffle koleksi antik.\n\nKondisi 7.5/10 (Cukup). Kulit tebal berpatina alami vintage yang estetik, tali selempang kokoh, hardware kuningan sedikit pudar alami.",
                'images' => [
                    'https://images.unsplash.com/photo-1548036328-c9fa89d128fa?auto=format&fit=crop&w=800&q=80',
                ],
            ],
            [
                'category_slug' => 'tas',
                'name' => 'Porter Yoshida & Co Tanker 2-Way Helmet Bag Black',
                'slug' => 'porter-yoshida-tanker-2-way-helmet-bag-black',
                'sku' => 'RLO-BG-003',
                'condition' => 'like_new',
                'price' => 2650000,
                'original_price' => 4200000,
                'weight_grams' => 850,
                'stock' => 2,
                'description' => "Tas jinjing & selempang ikonik Porter Tokyo Tanker series nilon MA-1 militer.\n\nKondisi 9.4/10 (Seperti Baru). Bahan nilon satin empuk khas Porter, lining oranye cerah bersih tanpa noda tinta, kancing snap kencang sempurna.",
                'images' => [
                    'https://images.unsplash.com/photo-1553062407-98eeb64c6a62?auto=format&fit=crop&w=800&q=80',
                ],
            ],
            [
                'category_slug' => 'tas',
                'name' => 'Freitag F11 Lassie Messenger Bag Recycled Tarp',
                'slug' => 'freitag-f11-lassie-messenger-bag',
                'sku' => 'RLO-BG-004',
                'condition' => 'good',
                'price' => 1750000,
                'original_price' => 2900000,
                'weight_grams' => 750,
                'stock' => 1,
                'description' => "Tas kurir ramah lingkungan dari terpal truk daur ulang asal Zurich Swiss.\n\nKondisi 8.6/10 (Bagus). Desain motif unik 1-of-1 di dunia, velcro merekat sangat kuat, sabuk pengaman mobil sebagai strap super kuat.",
                'images' => [
                    'https://images.unsplash.com/photo-1622560480605-d83c853bc5c3?auto=format&fit=crop&w=800&q=80',
                ],
            ],
            [
                'category_slug' => 'tas',
                'name' => 'Bellroy Classic Backpack Plus 24L Charcoal',
                'slug' => 'bellroy-classic-backpack-plus-24l-charcoal',
                'sku' => 'RLO-BG-005',
                'condition' => 'new',
                'price' => 1850000,
                'original_price' => 2490000,
                'weight_grams' => 950,
                'stock' => 3,
                'description' => "Backpack modern urban komuter Bellroy kapasitas 24 Liter warna Charcoal.\n\nKondisi 10/10 (Baru dengan tag). Kompartemen laptop terpisah busa tebal hingga 16 inci, saku akses cepat tersembunyi, kain tahan cipratan air.",
                'images' => [
                    'https://images.unsplash.com/photo-1577733966973-d680bffd2e80?auto=format&fit=crop&w=800&q=80',
                ],
            ],

            // --- KATEGORI: JAM TANGAN ---
            [
                'category_slug' => 'jam-tangan',
                'name' => 'Seiko 5 Sports Automatic SRPD55K1',
                'slug' => 'seiko-5-sports-automatic-srpd55k1',
                'sku' => 'RLO-WT-001',
                'condition' => 'like_new',
                'price' => 2850000,
                'original_price' => 4100000,
                'weight_grams' => 450,
                'stock' => 2,
                'description' => "Jam tangan mekanik otomatis Seiko 5 Sports dial hitam klasik.\n\nKondisi 9.5/10 (Seperti Baru). Kaliber 4R36 power reserve 41 jam, bezel rotating lancar, kaca hardlex mulus tanpa baret, fullset box dan kartu garansi.",
                'images' => [
                    'https://images.unsplash.com/photo-1522335789203-aabd1fc54bc9?auto=format&fit=crop&w=800&q=80',
                ],
            ],
            [
                'category_slug' => 'jam-tangan',
                'name' => 'Apple Watch Series 8 GPS 45mm Midnight',
                'slug' => 'apple-watch-series-8-gps-45mm-midnight',
                'sku' => 'RLO-WT-002',
                'condition' => 'good',
                'price' => 4300000,
                'original_price' => 6999000,
                'weight_grams' => 350,
                'stock' => 3,
                'description' => "Smartwatch Apple Watch Series 8 Aluminium Midnight.\n\nKondisi 9/10 (Bagus). Battery Health 94%, fungsi sensor ECG dan detak jantung 100% normal, kelengkapan kabel charger magnetik original.",
                'images' => [
                    'https://images.unsplash.com/photo-1508685096489-7aacd43bd3b1?auto=format&fit=crop&w=800&q=80',
                ],
            ],
            [
                'category_slug' => 'jam-tangan',
                'name' => 'Hamilton Khaki Field Mechanical 38mm White Dial',
                'slug' => 'hamilton-khaki-field-mechanical-38mm-white-dial',
                'sku' => 'RLO-WT-003',
                'condition' => 'like_new',
                'price' => 6200000,
                'original_price' => 8900000,
                'weight_grams' => 350,
                'stock' => 1,
                'description' => "Jam tangan militer mekanik putar tangan Swiss Hamilton Khaki Field.\n\nKondisi 9.6/10 (Seperti Baru). Kaliber H-50 dengan power reserve 80 jam, case stainless sandblasted matte bebas silau, kaca safir jernih tanpa cacat.",
                'images' => [
                    'https://images.unsplash.com/photo-1524805444758-089113d48a6d?auto=format&fit=crop&w=800&q=80',
                ],
            ],
            [
                'category_slug' => 'jam-tangan',
                'name' => 'Casio G-Shock DW-5600BB All Black Series',
                'slug' => 'casio-g-shock-dw-5600bb-all-black',
                'sku' => 'RLO-WT-004',
                'condition' => 'good',
                'price' => 650000,
                'original_price' => 1299000,
                'weight_grams' => 250,
                'stock' => 4,
                'description' => "G-Shock kotak klasik seri DW-5600BB matte stealth black.\n\nKondisi 8.9/10 (Bagus). Bezel dan strap resin bersih, tombol-tombol empuk, ketahanan air 200m teruji aman untuk berenang dan outdoor.",
                'images' => [
                    'https://images.unsplash.com/photo-1523275335684-37898b6baf30?auto=format&fit=crop&w=800&q=80',
                ],
            ],
            [
                'category_slug' => 'jam-tangan',
                'name' => 'Tissot PRX Powermatic 80 Blue Dial Automatic',
                'slug' => 'tissot-prx-powermatic-80-blue-dial',
                'sku' => 'RLO-WT-005',
                'condition' => 'new',
                'price' => 8750000,
                'original_price' => 11200000,
                'weight_grams' => 500,
                'stock' => 2,
                'description' => "Jam tangan sporty terintegrasi Tissot PRX Powermatic 80 dial waffle biru.\n\nKondisi 10/10 (Baru Bergaransi Resmi). Mesin otomatis Powermatic 80 berpepatah Nivachron anti-magnetik, rantai terintegrasi satin finish mewah.",
                'images' => [
                    'https://images.unsplash.com/photo-1533139502658-0198f920d8e8?auto=format&fit=crop&w=800&q=80',
                ],
            ],

            // --- KATEGORI: ELEKTRONIK ---
            [
                'category_slug' => 'elektronik',
                'name' => 'Sony WH-1000XM4 Noise Canceling Headphones',
                'slug' => 'sony-wh-1000xm4-noise-canceling-headphones',
                'sku' => 'RLO-EL-001',
                'condition' => 'like_new',
                'price' => 2950000,
                'original_price' => 4500000,
                'weight_grams' => 800,
                'stock' => 4,
                'description' => "Headphone nirkabel terbaik kelas dunia Sony WH-1000XM4 warna Hitam.\n\nKondisi 9.5/10 (Seperti Baru). ANC kedap suara luar biasa, baterai tahan 30 jam, earpad empuk bebas ngelupas, lengkap hardcase dan kabel.",
                'images' => [
                    'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?auto=format&fit=crop&w=800&q=80',
                ],
            ],
            [
                'category_slug' => 'elektronik',
                'name' => 'Fujifilm X-T30 Mirrorless Camera + XC 15-45mm Kit',
                'slug' => 'fujifilm-x-t30-mirrorless-camera-kit',
                'sku' => 'RLO-EL-002',
                'condition' => 'like_new',
                'price' => 9850000,
                'original_price' => 14500000,
                'weight_grams' => 1200,
                'stock' => 1,
                'description' => "Kamera mirrorless retro Fujifilm X-T30 Charcoal Silver dengan simulasi film khas Fuji.\n\nKondisi 9.4/10 (Seperti Baru). Shutter count rendah di bawah 3.000 jepretan, sensor X-Trans CMOS 4 bersih kinclong, lensa bebas jamur dan debu.",
                'images' => [
                    'https://images.unsplash.com/photo-1516035069371-29a1b244cc32?auto=format&fit=crop&w=800&q=80',
                ],
            ],
            [
                'category_slug' => 'elektronik',
                'name' => 'Marshall Acton II Bluetooth Speaker Classic Black',
                'slug' => 'marshall-acton-ii-bluetooth-speaker-black',
                'sku' => 'RLO-EL-003',
                'condition' => 'good',
                'price' => 2450000,
                'original_price' => 3999000,
                'weight_grams' => 2850,
                'stock' => 2,
                'description' => "Speaker home audio legendaris Marshall Acton II berkarakter suara hangat dan nendang.\n\nKondisi 8.8/10 (Bagus). Knob bass, treble, dan volume berputar halus, vinyl body mulus tanpa robek, suara bass mantap bebas cempreng.",
                'images' => [
                    'https://images.unsplash.com/photo-1545454675-3531b543be5d?auto=format&fit=crop&w=800&q=80',
                ],
            ],
            [
                'category_slug' => 'elektronik',
                'name' => 'Keychron Q1 V2 QMK Custom Mechanical Keyboard',
                'slug' => 'keychron-q1-v2-qmk-custom-mechanical-keyboard',
                'sku' => 'RLO-EL-004',
                'condition' => 'like_new',
                'price' => 2100000,
                'original_price' => 2890000,
                'weight_grams' => 1950,
                'stock' => 3,
                'description' => "Keyboard mekanikal premium bodi aluminium solid CNC layout 75% hot-swappable.\n\nKondisi 9.5/10 (Seperti Baru). Gateron G Pro Red switches linear halus, double-gasket mount empuk, keycaps PBT tahan kilap, kabel braided Type-C original.",
                'images' => [
                    'https://images.unsplash.com/photo-1587829741301-dc798b83add3?auto=format&fit=crop&w=800&q=80',
                ],
            ],
            [
                'category_slug' => 'elektronik',
                'name' => 'Nintendo Switch OLED Model White Console',
                'slug' => 'nintendo-switch-oled-model-white-console',
                'sku' => 'RLO-EL-005',
                'condition' => 'fair',
                'price' => 2850000,
                'original_price' => 4699000,
                'weight_grams' => 1400,
                'stock' => 2,
                'description' => "Konsol game genggam Nintendo Switch varian layar OLED 7 inci warna Putih.\n\nKondisi 7.9/10 (Cukup). Ada lecet halus pemakaian di dock, layar terlindungi tempered glass bebas baret, Joy-Con normal tanpa drift.",
                'images' => [
                    'https://images.unsplash.com/photo-1578303512597-81e6cc155b3e?auto=format&fit=crop&w=800&q=80',
                ],
            ],

            // --- KATEGORI: PAKAIAN ---
            [
                'category_slug' => 'pakaian',
                'name' => 'Levi\'s Vintage Denim Trucker Jacket Type III',
                'slug' => 'levis-vintage-denim-trucker-jacket-type-iii',
                'sku' => 'RLO-CL-001',
                'condition' => 'good',
                'price' => 750000,
                'original_price' => 1599000,
                'weight_grams' => 900,
                'stock' => 1,
                'description' => "Jaket jeans denim Levi's original Type III Trucker Jacket warna Medium Indigo.\n\nKondisi 8.8/10 (Bagus). Bahan rigid denim tebal, fading alami keren khas jaket vintage, kancing kuningan utuh semua.",
                'images' => [
                    'https://images.unsplash.com/photo-1551028719-00167b16eac5?auto=format&fit=crop&w=800&q=80',
                ],
            ],
            [
                'category_slug' => 'pakaian',
                'name' => 'Carhartt Detroit Jacket J97 Blanket Lined Vintage',
                'slug' => 'carhartt-detroit-jacket-j97-blanket-lined',
                'sku' => 'RLO-CL-002',
                'condition' => 'fair',
                'price' => 1950000,
                'original_price' => 3800000,
                'weight_grams' => 1350,
                'stock' => 1,
                'description' => "Jaket kerja vintage Carhartt Detroit J97 warna Carhartt Brown lining selimut hangat.\n\nKondisi 7.7/10 (Cukup - Authentic Distressed). Kerah korduroi cokelat tua, ritsleting dada lancar, fading alami khas workwear Amerika.",
                'images' => [
                    'https://images.unsplash.com/photo-1544441893-675973e31985?auto=format&fit=crop&w=800&q=80',
                ],
            ],
            [
                'category_slug' => 'pakaian',
                'name' => 'Barbour Classic Bedale Waxed Cotton Jacket Olive',
                'slug' => 'barbour-classic-bedale-waxed-cotton-jacket-olive',
                'sku' => 'RLO-CL-003',
                'condition' => 'good',
                'price' => 3650000,
                'original_price' => 6500000,
                'weight_grams' => 1500,
                'stock' => 1,
                'description' => "Jaket katun berlapis lilin (waxed) asal Inggris Barbour Classic Bedale warna Olive Green.\n\nKondisi 8.6/10 (Bagus). Lapisan lilin baru di-rewax terawat wangi, lining katun tartan Barbour bersih, kancing storm flap lengkap.",
                'images' => [
                    'https://images.unsplash.com/photo-1576995853123-5a10305d93c0?auto=format&fit=crop&w=800&q=80',
                ],
            ],
            [
                'category_slug' => 'pakaian',
                'name' => 'Ralph Lauren Custom Fit Oxford Cotton Shirt White',
                'slug' => 'ralph-lauren-custom-fit-oxford-cotton-shirt-white',
                'sku' => 'RLO-CL-004',
                'condition' => 'like_new',
                'price' => 620000,
                'original_price' => 1850000,
                'weight_grams' => 400,
                'stock' => 4,
                'description' => "Kemeja formal & kasual Ralph Lauren bahan katun Oxford tebal berserat lembut.\n\nKondisi 9.4/10 (Seperti Baru). Bordir pony logo multi-warna presisi, kerah kancing tegak rapi, warna putih bersih bebas noda kuning kerah.",
                'images' => [
                    'https://images.unsplash.com/photo-1596755094514-f87e34085b2c?auto=format&fit=crop&w=800&q=80',
                ],
            ],
            [
                'category_slug' => 'pakaian',
                'name' => 'Stussy 8 Ball Heavyweight Fleece Hoodie Ash Grey',
                'slug' => 'stussy-8-ball-heavyweight-fleece-hoodie-ash-grey',
                'sku' => 'RLO-CL-005',
                'condition' => 'new',
                'price' => 1450000,
                'original_price' => 2200000,
                'weight_grams' => 950,
                'stock' => 3,
                'description' => "Hoodie fleece streetwear Stussy motif ikonik bola 8 (8 Ball) di bagian punggung.\n\nKondisi 10/10 (Baru dengan tag plastik). Bahan katun fleece gramasi tebal 350gsm, sablon grafis tebal mulus tanpa retak.",
                'images' => [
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

            $product = Product::firstOrCreate(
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
                ]
            );

            // Add images
            foreach ($item['images'] as $idx => $imgUrl) {
                ProductImage::firstOrCreate(
                    ['product_id' => $product->id, 'image_path' => $imgUrl],
                    [
                        'is_primary' => ($idx === 0),
                        'order_index' => $idx,
                    ]
                );
            }

            $seededProducts[$item['sku']] = $product;
        }

        // 4. Seed Orders with Diverse Realistic Statuses
        // Statuses covered: completed (sampai), shipped (dalam pengiriman), processing (diproses), paid (verifikasi manual), pending_payment (belum bayar), cancelled (gagal/dibatalkan)
        $ordersBlueprint = [
            // Order 1: Selesai / Sampai (Completed & Delivered)
            [
                'order_number' => 'INV/20261010/RLO-6891',
                'user_id' => $customer->id,
                'status' => 'completed',
                'created_at' => now()->subDays(10),
                'shipping_address' => [
                    'recipient_name' => $budiAddress->recipient_name,
                    'phone_number' => $budiAddress->phone_number,
                    'address_line' => $budiAddress->address_line,
                    'city_name' => $budiAddress->city_name,
                    'province_name' => $budiAddress->province_name,
                    'postal_code' => $budiAddress->postal_code,
                ],
                'items' => [
                    ['sku' => 'RLO-WT-001', 'qty' => 1],
                ],
                'shipping' => [
                    'courier_code' => 'jne',
                    'courier_service' => 'REG',
                    'shipping_cost' => 18000,
                    'tracking_number' => 'JNE9823471029',
                    'shipping_status' => 'delivered',
                    'shipped_at' => now()->subDays(8),
                    'delivered_at' => now()->subDays(6),
                ],
                'payment' => [
                    'payment_gateway' => 'qrisly',
                    'payment_type' => 'qris',
                    'transaction_id' => 'QRIS-TXN-68910',
                    'payment_status' => 'paid',
                    'paid_at' => now()->subDays(10),
                ],
                'customer_note' => 'Mohon bubble wrap tebal untuk kotak jam tangan.',
            ],

            // Order 2: Dalam Pengiriman / Sedang Jalan (Shipped & In Transit)
            [
                'order_number' => 'INV/20261015/RLO-7102',
                'user_id' => $customer2->id,
                'status' => 'shipped',
                'created_at' => now()->subDays(3),
                'shipping_address' => [
                    'recipient_name' => $sitiAddress->recipient_name,
                    'phone_number' => $sitiAddress->phone_number,
                    'address_line' => $sitiAddress->address_line,
                    'city_name' => $sitiAddress->city_name,
                    'province_name' => $sitiAddress->province_name,
                    'postal_code' => $sitiAddress->postal_code,
                ],
                'items' => [
                    ['sku' => 'RLO-SH-001', 'qty' => 1],
                    ['sku' => 'RLO-BG-001', 'qty' => 1],
                ],
                'shipping' => [
                    'courier_code' => 'sicepat',
                    'courier_service' => 'BEST',
                    'shipping_cost' => 24000,
                    'tracking_number' => '004289102941',
                    'shipping_status' => 'in_transit',
                    'shipped_at' => now()->subDays(2),
                    'delivered_at' => null,
                ],
                'payment' => [
                    'payment_gateway' => 'qrisly',
                    'payment_type' => 'qris',
                    'transaction_id' => 'QRIS-TXN-71023',
                    'payment_status' => 'paid',
                    'paid_at' => now()->subDays(3),
                ],
                'customer_note' => 'Kirim saat jam kerja kantor ya min.',
            ],

            // Order 3: Sudah Lunas / Sedang Diproses Toko (Processing)
            [
                'order_number' => 'INV/20261018/RLO-7531',
                'user_id' => $customer->id,
                'status' => 'processing',
                'created_at' => now()->subDay(),
                'shipping_address' => [
                    'recipient_name' => $budiAddress->recipient_name,
                    'phone_number' => $budiAddress->phone_number,
                    'address_line' => $budiAddress->address_line,
                    'city_name' => $budiAddress->city_name,
                    'province_name' => $budiAddress->province_name,
                    'postal_code' => $budiAddress->postal_code,
                ],
                'items' => [
                    ['sku' => 'RLO-EL-001', 'qty' => 1],
                ],
                'shipping' => [
                    'courier_code' => 'jnt',
                    'courier_service' => 'EZ',
                    'shipping_cost' => 15000,
                    'tracking_number' => null,
                    'shipping_status' => 'pending',
                    'shipped_at' => null,
                    'delivered_at' => null,
                ],
                'payment' => [
                    'payment_gateway' => 'manual_transfer',
                    'payment_type' => 'bca_transfer',
                    'transaction_id' => 'TF-BCA-753101',
                    'payment_status' => 'paid',
                    'paid_at' => now()->subDay(),
                ],
                'customer_note' => 'Tolong dicek fungsi ANC sebelum dipacking.',
            ],

            // Order 4: Menunggu Verifikasi Pembayaran Manual (Paid / Waiting Verification)
            [
                'order_number' => 'INV/20261019/RLO-7840',
                'user_id' => $customer2->id,
                'status' => 'paid',
                'created_at' => now()->subHours(18),
                'shipping_address' => [
                    'recipient_name' => $sitiAddress->recipient_name,
                    'phone_number' => $sitiAddress->phone_number,
                    'address_line' => $sitiAddress->address_line,
                    'city_name' => $sitiAddress->city_name,
                    'province_name' => $sitiAddress->province_name,
                    'postal_code' => $sitiAddress->postal_code,
                ],
                'items' => [
                    ['sku' => 'RLO-CL-001', 'qty' => 1],
                ],
                'shipping' => [
                    'courier_code' => 'jne',
                    'courier_service' => 'REG',
                    'shipping_cost' => 14000,
                    'tracking_number' => null,
                    'shipping_status' => 'pending',
                    'shipped_at' => null,
                    'delivered_at' => null,
                ],
                'payment' => [
                    'payment_gateway' => 'manual_transfer',
                    'payment_type' => 'mandiri_transfer',
                    'transaction_id' => null,
                    'payment_status' => 'waiting_verification',
                    'payment_proof' => 'https://images.unsplash.com/photo-1554415707-9e49017a1420?auto=format&fit=crop&w=600&q=80',
                    'paid_at' => null,
                ],
                'customer_note' => 'Sudah ditransfer dari rekening an Siti Rahmawati.',
            ],

            // Order 5: Belum Bayar (Pending Payment)
            [
                'order_number' => 'INV/20261020/RLO-8012',
                'user_id' => $customer->id,
                'status' => 'pending_payment',
                'created_at' => now()->subHours(4),
                'shipping_address' => [
                    'recipient_name' => $budiAddress->recipient_name,
                    'phone_number' => $budiAddress->phone_number,
                    'address_line' => $budiAddress->address_line,
                    'city_name' => $budiAddress->city_name,
                    'province_name' => $budiAddress->province_name,
                    'postal_code' => $budiAddress->postal_code,
                ],
                'items' => [
                    ['sku' => 'RLO-SH-002', 'qty' => 1],
                ],
                'shipping' => [
                    'courier_code' => 'sicepat',
                    'courier_service' => 'GOKIL',
                    'shipping_cost' => 20000,
                    'tracking_number' => null,
                    'shipping_status' => 'pending',
                    'shipped_at' => null,
                    'delivered_at' => null,
                ],
                'payment' => [
                    'payment_gateway' => 'qrisly',
                    'payment_type' => 'qris',
                    'transaction_id' => 'QRIS-TXN-80129',
                    'payment_status' => 'pending',
                    'paid_at' => null,
                ],
                'customer_note' => null,
            ],

            // Order 6: Gagal / Kedaluwarsa (Cancelled & Expired)
            [
                'order_number' => 'INV/20261012/RLO-6290',
                'user_id' => $customer2->id,
                'status' => 'cancelled',
                'created_at' => now()->subDays(7),
                'shipping_address' => [
                    'recipient_name' => $sitiAddress->recipient_name,
                    'phone_number' => $sitiAddress->phone_number,
                    'address_line' => $sitiAddress->address_line,
                    'city_name' => $sitiAddress->city_name,
                    'province_name' => $sitiAddress->province_name,
                    'postal_code' => $sitiAddress->postal_code,
                ],
                'items' => [
                    ['sku' => 'RLO-BG-002', 'qty' => 1],
                ],
                'shipping' => [
                    'courier_code' => 'jne',
                    'courier_service' => 'YES',
                    'shipping_cost' => 28000,
                    'tracking_number' => null,
                    'shipping_status' => 'pending',
                    'shipped_at' => null,
                    'delivered_at' => null,
                ],
                'payment' => [
                    'payment_gateway' => 'qrisly',
                    'payment_type' => 'qris',
                    'transaction_id' => 'QRIS-TXN-62904',
                    'payment_status' => 'expired',
                    'paid_at' => null,
                ],
                'customer_note' => 'Batas waktu pembayaran 1x24 jam telah berakhir.',
            ],
        ];

        foreach ($ordersBlueprint as $orderData) {
            $existingOrder = Order::where('order_number', $orderData['order_number'])->first();
            if ($existingOrder) {
                continue;
            }

            // Calculate items total
            $itemsTotal = 0;
            $orderItemsToCreate = [];

            foreach ($orderData['items'] as $itemRef) {
                $product = $seededProducts[$itemRef['sku']] ?? Product::where('sku', $itemRef['sku'])->first();
                if (! $product) {
                    continue;
                }

                $subtotal = $product->price * $itemRef['qty'];
                $itemsTotal += $subtotal;

                $orderItemsToCreate[] = [
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'price' => $product->price,
                    'quantity' => $itemRef['qty'],
                    'weight_grams' => $product->weight_grams * $itemRef['qty'],
                    'subtotal' => $subtotal,
                ];
            }

            $shippingCost = $orderData['shipping']['shipping_cost'] ?? 15000;
            $grandTotal = $itemsTotal + $shippingCost;

            $order = Order::create([
                'order_number' => $orderData['order_number'],
                'user_id' => $orderData['user_id'],
                'status' => $orderData['status'],
                'items_total' => $itemsTotal,
                'shipping_cost' => $shippingCost,
                'grand_total' => $grandTotal,
                'customer_note' => $orderData['customer_note'] ?? null,
                'shipping_address' => $orderData['shipping_address'],
                'created_at' => $orderData['created_at'],
                'updated_at' => $orderData['created_at'],
            ]);

            // Create items
            foreach ($orderItemsToCreate as $itemAttrs) {
                $order->items()->create($itemAttrs);
            }

            // Create shipment
            $shipmentData = $orderData['shipping'];
            OrderShipment::create([
                'order_id' => $order->id,
                'courier_code' => $shipmentData['courier_code'],
                'courier_service' => $shipmentData['courier_service'],
                'tracking_number' => $shipmentData['tracking_number'],
                'shipping_status' => $shipmentData['shipping_status'],
                'shipped_at' => $shipmentData['shipped_at'],
                'delivered_at' => $shipmentData['delivered_at'],
            ]);

            // Create payment
            $paymentData = $orderData['payment'];
            OrderPayment::create([
                'order_id' => $order->id,
                'payment_gateway' => $paymentData['payment_gateway'],
                'payment_type' => $paymentData['payment_type'],
                'transaction_id' => $paymentData['transaction_id'],
                'payment_status' => $paymentData['payment_status'],
                'payment_proof' => $paymentData['payment_proof'] ?? null,
                'paid_at' => $paymentData['paid_at'],
            ]);
        }
    }
}
