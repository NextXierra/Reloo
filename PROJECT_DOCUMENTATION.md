# DOKUMENTASI LENGKAP ARSITEKTUR & SISTEM APLIKASI RELOO
> **Reloo — Curated Preloved & Vintage Marketplace**  
> *Versi Dokumentasi:* 1.0.0  
> *Target Framework:* Laravel 13.17 (PHP 8.3+)  
> *Arsitektur:* Modular HMVC (Hierarchical Model-View-Controller)  
> *File Lokasi:* `PROJECT_DOCUMENTATION.md`  

---

## DAFTAR ISI & PETA CATATAN OBSIDIAN (MOC)

> [!tip] Navigasi Cepat Obsidian
> Klik tautan ganda `[[Nama Bagian]]` di bawah untuk menjelajahi catatan antartopik atau memanfaatkan fitur **Obsidian Graph View** dan **Backlinks**.

1. [[#BAB 1 Ringkasan Sistem & Arsitektur Tech Stack|BAB 1: Ringkasan Sistem & Arsitektur Tech Stack]]
   - [[#11 Identitas & Visi Produk|1.1 Identitas & Visi Produk]]
   - [[#12 Pola Desain Modular HMVC|1.2 Pola Desain Modular HMVC]]
   - [[#13 Spesifikasi Detail Stack Teknologi|1.3 Spesifikasi Detail Stack Teknologi]]
   - [[#14 Design System & Token UI|1.4 Design System & Token UI]]
2. [[#BAB 2 Arsitektur Database & Inventaris Skema Tabel|BAB 2: Arsitektur Database & Inventaris Skema Tabel]]
   - [[#21 Entity Relationship Diagram ERD|2.1 Entity Relationship Diagram (ERD)]]
   - [[#22 Matriks Relasi Antar-Entitas One-to-One One-to-Many Many-to-Many|2.2 Matriks Relasi Antar-Entitas (One-to-One, One-to-Many, Many-to-Many)]]
   - [[#23 Inventaris Rinci 14 Skema Tabel Database|2.3 Inventaris Rinci 14 Skema Tabel Database]]
3. [[#BAB 3 Bedah Teknis Modul demi Modul Module Deep Dive|BAB 3: Bedah Teknis Modul demi Modul (Module Deep Dive)]]
   - [[#31 Bootloader ModuleServiceProvider|3.1 Bootloader: ModuleServiceProvider]]
   - [[#32 Modul Auth appModulesAuth|3.2 Modul Auth (`app/Modules/Auth`)]]
   - [[#33 Modul Admin appModulesAdmin|3.3 Modul Admin (`app/Modules/Admin`)]]
   - [[#34 Modul Catalog appModulesCatalog|3.4 Modul Catalog (`app/Modules/Catalog`)]]
   - [[#35 Modul Cart appModulesCart|3.5 Modul Cart (`app/Modules/Cart`)]]
   - [[#36 Modul Checkout appModulesCheckout|3.6 Modul Checkout (`app/Modules/Checkout`)]]
   - [[#37 Modul Order appModulesOrder|3.7 Modul Order (`app/Modules/Order`)]]
   - [[#38 Modul Payment appModulesPayment|3.8 Modul Payment (`app/Modules/Payment`)]]
   - [[#39 Modul Shipping appModulesShipping|3.9 Modul Shipping (`app/Modules/Shipping`)]]
4. [[#BAB 4 Alur Kerja Sistem End-to-End & Mesin Status Workflows & State Machines|BAB 4: Alur Kerja Sistem End-to-End & Mesin Status]]
   - [[#41 Siklus Hidup Pesanan Pelanggan Customer Order Journey|4.1 Siklus Hidup Pesanan Pelanggan]]
   - [[#42 State Machine Pesanan & Logika Restok Otomatis|4.2 State Machine Pesanan & Logika Restok Otomatis]]
   - [[#43 Alur Logistik & Fulfillment Komerce Collaborator Delivery|4.3 Alur Logistik & Fulfillment Komerce Collaborator Delivery]]
5. [[#BAB 5 Tutorial Lengkap Pembuatan & Pengelolaan Tabel ProdukBarang|BAB 5: Tutorial Lengkap Pembuatan & Pengelolaan Tabel Produk/Barang]]
   - [[#51 Perancangan Skema Migrasi products & product_images|5.1 Perancangan Skema Migrasi]]
   - [[#52 Implementasi Model Eloquent Productphp & ProductImagephp|5.2 Implementasi Model Eloquent]]
   - [[#53 Manajemen Penyimpanan Multi-Gambar Local vs CDN|5.3 Manajemen Penyimpanan Multi-Gambar]]
   - [[#54 Controller Admin & Validasi Input AdminProductControllerphp|5.4 Controller Admin & Validasi Input]]
   - [[#55 Database Seeding untuk Data Realistis|5.5 Database Seeding untuk Data Realistis]]
6. [[#BAB 6 Indeks Lengkap Kode Kelas Fungsi & Nomor Baris|BAB 6: Indeks Lengkap Kode, Kelas, Fungsi & Nomor Baris]]
   - [[#61 Provider & Middleware|6.1 Provider & Middleware]]
   - [[#62 Model-Model Eloquent|6.2 Model-Model Eloquent]]
   - [[#63 Controller Aplikasi|6.3 Controller Aplikasi]]
   - [[#64 Service Layer|6.4 Service Layer]]
   - [[#65 Form Request Validation|6.5 Form Request Validation]]
7. [[#BAB 7 Konfigurasi Environment Variabel env & Integrasi API|BAB 7: Konfigurasi Environment, Variabel .env & Integrasi API]]
   - [[#71 Variabel Inti Aplikasi & Database|7.1 Variabel Inti Aplikasi & Database]]
   - [[#72 Integrasi RajaOngkir Qrisly Sandbox|7.2 Integrasi RajaOngkir Qrisly Sandbox]]
   - [[#73 Integrasi RajaOngkir Domestic Shipping API|7.3 Integrasi RajaOngkir Domestic Shipping API]]
   - [[#74 Integrasi Komerce Delivery Fulfillment API|7.4 Integrasi Komerce Delivery Fulfillment API]]
   - [[#75 Integrasi Midtrans Snap API|7.5 Integrasi Midtrans Snap API]]
8. [[#BAB 8 Panduan Eksekusi Seeding & Pengujian Otomatis|BAB 8: Panduan Eksekusi, Seeding & Pengujian Otomatis]]
   - [[#81 Setup Awal & Kompilasi Asset|8.1 Setup Awal & Kompilasi Asset]]
   - [[#82 Eksekusi Database Migration & Seeders|8.2 Eksekusi Database Migration & Seeders]]
   - [[#83 Menjalankan Automated Test Suite PHPUnit|8.3 Menjalankan Automated Test Suite (PHPUnit)]]
---

## BAB 1: Ringkasan Sistem & Arsitektur Tech Stack

### 1.1 Identitas & Visi Produk
**Reloo** adalah platform marketplace e-commerce terkurasi (*curated marketplace*) yang mengkhususkan diri pada produk preloved (barang bekas berkualitas tinggi) dan vintage di Indonesia. Berbeda dengan marketplace generalis yang dipenuhi produk massal tanpa verifikasi kualitas, Reloo menerapkan standar kurasi ketat yang menjamin keaslian, transparansi kondisi fisik, serta deskripsi spesifikasi yang akurat. 

Karakteristik utama barang preloved adalah **keunikan stok satuan** (*one-of-a-kind inventory*). Sebagian besar item memiliki stok yang sangat terbatas (sering kali hanya 1 unit). Oleh karena itu, arsitektur aplikasi Reloo dibangun dengan mekanisme **concurrency control** dan **pessimistic row locking** pada saat checkout guna mencegah terjadinya *overselling* atau *double purchase*.

### 1.2 Pola Desain Modular HMVC
Aplikasi ini tidak menggunakan struktur monolitik tradisional Laravel yang menumpuk seluruh file di folder `app/Http/Controllers` dan `resources/views`. Sebaliknya, Reloo mengimplementasikan arsitektur **HMVC (Hierarchical Model-View-Controller)** murni tanpa ketergantungan pada package pihak ketiga yang berat. Seluruh domain bisnis dipisahkan menjadi modul-modul independen di dalam direktori `app/Modules/`.

Pola HMVC ini diaktifkan secara dinamis oleh penyedia layanan kustom `App\Providers\ModuleServiceProvider` (`app/Providers/ModuleServiceProvider.php:1-65`). Mekanisme ini membaca setiap subdirektori modul dan secara otomatis mendaftarkan:
1. **Web Routes**: Memuat file `Routes/web.php` di bawah middleware group `web`.
2. **API Routes**: Memuat file `Routes/api.php` di bawah prefix `/api` dan middleware group `api`.
3. **Blade Views**: Mendaftarkan namespace view berdasarkan nama modul dalam format snake_case (misal: `catalog::home`, `order::invoice`, `admin::dashboard`).
4. **Database Migrations**: Memuat file migrasi yang berada di subdirektori `Database/Migrations` tiap modul.

```
Reloo Project Architecture:
├── app/
│   ├── Http/
│   │   ├── Controllers/Controller.php
│   │   └── Middleware/IsAdmin.php
│   ├── Models/
│   │   └── User.php
│   ├── Modules/
│   │   ├── Admin/      (Dashboard, Manajemen Produk, Kategori, Order Admin)
│   │   ├── Auth/       (Login, Register, Profil Pengguna, Alamat)
│   │   ├── Cart/       (Keranjang Belanja, Kalkulasi Total, Hybrid Cart)
│   │   ├── Catalog/    (Beranda Toko, Katalog, Detail Produk, Filter)
│   │   ├── Checkout/   (Pemrosesan Checkout, Transaksi Stok Atomik)
│   │   ├── Order/      (Riwayat Pesanan, Detail Status, Cetak Invoice)
│   │   ├── Payment/    (Qrisly QRIS Dinamis, Midtrans, Transfer Manual)
│   │   └── Shipping/   (RajaOngkir Kalkulator, Komerce Delivery Fulfillment)
│   └── Providers/
│       ├── AppServiceProvider.php
│       └── ModuleServiceProvider.php
```

### 1.3 Spesifikasi Detail Stack Teknologi

| Komponen | Teknologi / Versi | Lokasi Konfigurasi / Deklarasi | Peran dalam Sistem |
| :--- | :--- | :--- | :--- |
| **Bahasa Pemrograman** | PHP 8.3+ (`^8.3`) | `composer.json:9` | Runtime engine backend dengan fitur typed properties, match expression, dan null-safe operator. |
| **Framework Backend** | Laravel 13.17 (`laravel/framework: ^13.17`) | `composer.json:10` | Full-stack framework dengan Eloquent ORM, routing modern, caching, dan queueing. |
| **Interactive CLI** | Laravel Tinker 3.0 (`laravel/tinker: ^3.0`) | `composer.json:11` | REPL untuk debugging, manipulasi database langsung, dan inspeksi model. |
| **Frontend Compiler** | Vite 8.0 (`vite: ^8.0.0`) | `package.json:14` | Next-generation frontend tooling untuk HMR (Hot Module Replacement) super cepat. |
| **CSS Framework** | Tailwind CSS v4 (`tailwindcss: ^4.0.0`) | `package.json:13`, `package.json:10` | Engine styling utilitas performa tinggi menggunakan compiler `@tailwindcss/vite`. |
| **Vite Integration** | Laravel Vite Plugin 3.1 (`laravel-vite-plugin: ^3.1`) | `package.json:12` | Bridge penghubung asset bundling Blade dengan runtime server Vite. |
| **Database Engine** | SQLite 3 (`database/database.sqlite`) | `config/database.php:20-30`, `.env` | Engine database utama default tanpa dependensi server eksternal, mendukung transaksi penuh dan row locking. |
| **Primary Payment** | RajaOngkir Qrisly Sandbox / Production | `app/Modules/Payment/Services/QrislyService.php` | API QRIS Dinamis nasional standar Bank Indonesia via integrasi Collaborator Komerce. |
| **Fallback Payment** | Midtrans Snap API | `app/Modules/Payment/Services/MidtransService.php` | Payment gateway agregator untuk opsi kartu kredit, virtual account, dan e-wallet. |
| **Manual Payment** | Bukti Transfer Bank (Proof of Payment) | `app/Modules/Payment/Controllers/PaymentController.php:90-118` | Pembayaran transfer rekening manual dengan mekanisme unggah struk dan verifikasi admin. |
| **Shipping Tariff API** | RajaOngkir Domestic Cost API v1 | `app/Modules/Shipping/Services/RajaOngkirShippingCostService.php` | Layanan kalkulasi ongkir real-time antar kecamatan/kota untuk kurir JNE, SiCepat, dan J&T. |
| **Delivery Fulfillment**| Komerce Collaborator Delivery API | `app/Modules/Shipping/Services/KomerceDeliveryOrderService.php` | API logistik untuk pembuatan delivery order, penjemputan paket (pickup request), dan cetak resi thermal PDF. |
| **Testing Framework** | PHPUnit 12.5 (`phpunit/phpunit: ^12.5.12`) | `composer.json:21`, `tests/` | Automated test suite untuk pengujian unit dan fitur terintegrasi secara end-to-end. |
| **Code Style** | Laravel Pint 1.27 (`laravel/pint: ^1.27`) | `composer.json:18` | Tool standardisasi gaya penulisan kode PHP berbasis PSR-12. |

### 1.4 Design System & Token UI
Aplikasi Reloo mengusung estetika visual bergaya *editorial minimalis*. Antarmuka dirancang dengan tipografi berbobot tinggi, garis pembatas bersih (*crisp borders*), dan palet warna monokromatik hangat yang dipertegas oleh aksen ungu elektrik khas Reloo (`resources/views/layouts/store.blade.php:21-55`).

1. **Tipografi**:
   - **Body & Sans**: `Instrument Sans` (Google Fonts / Bunny CDN) — Digunakan untuk antarmuka utama, tombol, navigasi, dan teks deskripsi.
   - **Editorial Serif**: `Instrument Serif` — Digunakan pada judul utama (hero headline) untuk memberikan nuansa majalah mode kelas atas.
   - **Monospace**: `Geist Mono` — Digunakan untuk nomor SKU, nomor pesanan/resi, nominal harga, dan tag metadata.
2. **Token Warna Kustom**:
   - `paper`: `#FBFBFA` (Background kanvas dasar), `#FFFFFF` (Card container), `#F7F6F3` (Surface kontras lembut).
   - `ink`: `#111111` (Warna teks judul utama), `#52525B` (Teks sekunder), `#71717A` (Teks muted/bantuan).
   - `rule`: `#EAEAEA` (Garis pembatas halus antarseksi), `#27272A` (Garis pembatas gelap).
   - `brand`: `#6828FF` (Violet primer Reloo), `#FA26A0` (Merah muda aksen), `#13091B` (Ungu gelap).

---

## BAB 2: Arsitektur Database & Inventaris Skema Tabel

### 2.1 Entity Relationship Diagram (ERD)

Berikut adalah diagram relasi entitas lengkap yang menghubungkan seluruh tabel transaksi, katalog, dan pengguna dalam ekosistem Reloo:

```
+----------------------------------------------------------------------------------------------------+
|                                      ENTITY RELATIONSHIP DIAGRAM                                   |
+----------------------------------------------------------------------------------------------------+

   +-------------------+                     +----------------------+
   |    categories     |                     |        users         |
   +-------------------+                     +----------------------+
   | id (PK)           |                     | id (PK)              |
   | name              |                     | name                 |
   | slug (UNIQUE)     |                     | email (UNIQUE)       |
   | description       |                     | phone                |
   | image_path        |                     | password             |
   | is_active         |                     | role ('admin'/'cust')|
   +---------+---------+                     +---+--------------+---+
             | 1                                 | 1            | 1
             |                                   |              |
             | N                                 | N            | N
   +---------v---------+           +-------------v-----+   +----v---------------+
   |     products      |           |  user_addresses   |   |     cart_items     |
   +-------------------+           +-------------------+   +--------------------+
   | id (PK)           |           | id (PK)           |   | id (PK)            |
   | category_id (FK)  |           | user_id (FK)      |   | user_id (FK, null) |
   | name              |           | recipient_name    |   | session_id (index) |
   | slug (UNIQUE)     |           | phone_number      |   | product_id (FK)    |
   | sku (UNIQUE)      |           | address_line      |   | quantity           |
   | condition         |           | province_name     |   +--------------------+
   | price             |           | city_name         |
   | original_price    |           | district_name     |
   | weight_grams      |           | postal_code       |
   | stock             |           | is_default        |
   | description       |           +-------------------+
   | is_active         |
   +----+---------+----+
        | 1       | 1
        |         +-------------------------------------+
        | N                                             |
   +----v---------------+                               |
   |   product_images   |                               |
   +--------------------+                               |
   | id (PK)            |                               |
   | product_id (FK)    |                               |
   | image_path         |                               |
   | is_primary         |                               |
   | order_index        |                               |
   +--------------------+                               |
                                                        |
   +-------------------+ 1                              |
   |       users       |                                |
   +---------+---------+                                |
             | 1                                        |
             | N                                        |
   +---------v---------+ 1                  N           |
   |      orders       +------------------------+       |
   +-------------------+                        |       |
   | id (PK)           |                        |       |
   | order_number (UQ) |                        |       |
   | user_id (FK)      |                        |       |
   | status            |                        |       |
   | items_total       |                        |       |
   | shipping_cost     |                        |       |
   | grand_total       |                        |       |
   | customer_note     |                        |       |
   | shipping_address  |                        |       |
   +----+---------+----+                        |       |
        | 1       | 1                           |       |
        |         |                             |       |
        | 1       | 1                           |       |
   +----v----+  +-v-------------------+   +-----v-------v-----+
   | order_  |  |   order_shipments   |   |    order_items    |
   | payments|  +---------------------+   +-------------------+
   +---------+  | id (PK)             |   | id (PK)           |
   | id (PK) |  | order_id (FK, UQ)   |   | order_id (FK)     |
   | order_id|  | courier_code        |   | product_id (FK,nl)|
   | gateway |  | courier_service     |   | product_name      |
   | status  |  | tracking_number     |   | price             |
   | type    |  | shipping_status     |   | quantity          |
   | proof   |  | delivery_order_no   |   | weight_grams      |
   | paid_at |  | destination_id      |   | subtotal          |
   +---------+  | origin_id           |   +-------------------+
                | pickup_status       |
                | pickup_time         |
                | label_path          |
                | live_tracking_url   |
                | shipping_cashback   |
                +---------------------+
```

---

### 2.2 Matriks Relasi Antar-Entitas (One-to-One, One-to-Many, Many-to-Many)

Aplikasi Reloo menggunakan Eloquent ORM dengan arsitektur relasi yang tegas untuk menjamin integritas referensial dan pemuatan data (*eager loading*) yang efisien:

#### 1. Ringkasan Kardinalitas & Relasi Eloquent

| Entitas Asal | Tipe Relasi | Entitas Target | Foreign Key & Constraint | Method Eloquent (Asal) | Method Eloquent (Target) |
| :--- | :--- | :--- | :--- | :--- | :--- |
| **`Category`** | **One-to-Many (1:N)** | `Product` | `products.category_id` (ON DELETE CASCADE) | `$category->products()` | `$product->category()` |
| **`Product`** | **One-to-Many (1:N)** | `ProductImage` | `product_images.product_id` (ON DELETE CASCADE) | `$product->images()` | `$image->product()` |
| **`Product`** | **One-to-One (1:1)** *(ofMany)* | `ProductImage` | `product_images.product_id` (is_primary = true) | `$product->primaryImage()` | `$image->product()` |
| **`Product`** | **One-to-Many (1:N)** | `CartItem` | `cart_items.product_id` (ON DELETE CASCADE) | `$product->cartItems()` | `$cartItem->product()` |
| **`Product`** | **One-to-Many (1:N)** | `OrderItem` | `order_items.product_id` (ON DELETE SET NULL) | `$product->orderItems()` | `$orderItem->product()` |
| **`User`** | **One-to-Many (1:N)** | `UserAddress` | `user_addresses.user_id` (ON DELETE CASCADE) | `$user->addresses()` | `$address->user()` |
| **`User`** | **One-to-Many (1:N)** | `CartItem` | `cart_items.user_id` (ON DELETE CASCADE, Nullable) | `$user->cartItems()` | `$cartItem->user()` |
| **`User`** | **One-to-Many (1:N)** | `Order` | `orders.user_id` (ON DELETE CASCADE) | `$user->orders()` | `$order->user()` |
| **`Order`** | **One-to-Many (1:N)** | `OrderItem` | `order_items.order_id` (ON DELETE CASCADE) | `$order->items()` | `$orderItem->order()` |
| **`Order`** | **One-to-One (1:1)** | `OrderPayment` | `order_payments.order_id` (UNIQUE, ON DELETE CASCADE) | `$order->payment()` | `$orderPayment->order()` |
| **`Order`** | **One-to-One (1:1)** | `OrderShipment` | `order_shipments.order_id` (UNIQUE, ON DELETE CASCADE) | `$order->shipment()` | `$orderShipment->order()` |
| **`User`** | **Many-to-Many (M:N)** *(Konseptual)* | `Product` *(via `CartItem`)* | Pivot: `cart_items` (`user_id`, `product_id`) | `$user->cartItems()->with('product')` | `$product->cartItems()` |
| **`Order`** | **Many-to-Many (M:N)** *(Konseptual)* | `Product` *(via `OrderItem`)* | Pivot: `order_items` (`order_id`, `product_id`) | `$order->items()->with('product')` | `$product->orderItems()` |

#### 2. Penjelasan Detail Implementasi Relasi

1. **Kategori ke Produk (`Category` 1 : N `Product`)**:
   - Satu kategori katalog dapat menampung banyak produk barang preloved.
   - Jika kategori dihapus, seluruh produk di dalamnya dihapus kaskade (`onDelete('cascade')`).
   - *Pencegahan Defensif*: Di level controller (`AdminCategoryController@destroy`), kategori yang masih memiliki produk (`products_count > 0`) diblokir dari penghapusan demi menjaga keutuhan riwayat toko.

2. **Produk ke Galeri Gambar (`Product` 1 : N `ProductImage` & 1 : 1 `primaryImage`)**:
   - Produk dapat memiliki banyak foto galeri terurut (`orderBy('order_index')`).
   - Relasi khusus 1:1 `primaryImage()` menggunakan fitur Laravel `ofMany([ 'is_primary' => 'max', 'order_index' => 'min', 'id' => 'min' ])` untuk memilih satu foto thumbnail tercepat tanpa query tambahan.

3. **Pengguna ke Alamat Pengiriman (`User` 1 : N `UserAddress`)**:
   - Satu pengguna pembeli dapat menyimpan beberapa alamat tujuan (Rumah, Kantor, Alamat Orang Tua).
   - Flag boolean `is_default` menandai alamat utama saat checkout otomatis.

4. **Transaksi Pesanan ke Item, Pembayaran, dan Ekspedisi**:
   - **`Order` 1 : N `OrderItem`**: Satu invoice pesanan merinci banyak barang yang dibeli beserta snapshot harga dan bobot pada saat transaksi terjadi.
   - **`Order` 1 : 1 `OrderPayment`**: Setiap pesanan tepat memiliki satu siklus pembayaran, baik melalui gateway QRIS otomatis maupun transfer manual rekening bank.
   - **`Order` 1 : 1 `OrderShipment`**: Setiap pesanan tepat terhubung ke satu manifest pengiriman ekspedisi kurir Komerce/JNE/SiCepat/J&T.

5. **Relasi Many-to-Many (M:N) Keranjang & Riwayat Belanja**:
   - **User ke Product via `cart_items`**: Satu pembeli bisa menyimpan banyak produk di keranjang, dan satu produk bisa berada di keranjang banyak pengguna sekaligus. Mendukung mode hibrida (guest via `session_id` yang di-*merge* saat login).
   - **Order ke Product via `order_items`**: Satu order mencakup multi-produk, dan satu produk bisa terjual di banyak order berbeda. Pada `order_items`, foreign key `product_id` bersifat `nullOnDelete()` agar penghapusan master produk di masa depan tidak merusak rekap transaksi historis.

---

### 2.3 Inventaris Rinci 14 Skema Tabel Database
#### 1. Tabel `users`
- **File Migrasi**: `database/migrations/0001_01_01_000000_create_users_table.php:14-22` & `app/Modules/Auth/Database/Migrations/2026_01_01_000001_add_role_and_phone_to_users_table.php:11-18`
- **Deskripsi**: Menyimpan kredensial otentikasi akun, peran otoritas (`admin` vs `customer`), dan informasi kontak pengguna.

| Kolom | Tipe Data | Nullable | Nilai Default | Keterangan & Index |
| :--- | :--- | :--- | :--- | :--- |
| `id` | `BIGINT UNSIGNED` | Tidak | Auto Increment | Primary Key |
| `name` | `VARCHAR(255)` | Tidak | - | Nama lengkap pengguna |
| `email` | `VARCHAR(255)` | Tidak | - | Unique Key, kredensial login |
| `phone` | `VARCHAR(20)` | Ya | `NULL` | Nomor telepon / WhatsApp |
| `email_verified_at` | `TIMESTAMP` | Ya | `NULL` | Waktu verifikasi email |
| `password` | `VARCHAR(255)` | Tidak | - | Hash sandi bcrypt/argon2id |
| `role` | `VARCHAR(50)` | Tidak | `'customer'` | Peran pengguna: `customer` atau `admin` |
| `remember_token` | `VARCHAR(100)` | Ya | `NULL` | Token sesi persistent login |
| `created_at` | `TIMESTAMP` | Ya | `NULL` | Waktu pembuatan akun |
| `updated_at` | `TIMESTAMP` | Ya | `NULL` | Waktu perubahan terakhir |

#### 2. Tabel `password_reset_tokens`
- **File Migrasi**: `database/migrations/0001_01_01_000000_create_users_table.php:24-28`
- **Deskripsi**: Menyimpan token acak sementara untuk pemulihan kata sandi via email.

| Kolom | Tipe Data | Nullable | Nilai Default | Keterangan & Index |
| :--- | :--- | :--- | :--- | :--- |
| `email` | `VARCHAR(255)` | Tidak | - | Primary Key |
| `token` | `VARCHAR(255)` | Tidak | - | Hash token reset sandi |
| `created_at` | `TIMESTAMP` | Ya | `NULL` | Waktu generate token |

#### 3. Tabel `sessions`
- **File Migrasi**: `database/migrations/0001_01_01_000000_create_users_table.php:30-37`
- **Deskripsi**: Menyimpan sesi HTTP stateful pengguna (termasuk session guest sebelum login).

| Kolom | Tipe Data | Nullable | Nilai Default | Keterangan & Index |
| :--- | :--- | :--- | :--- | :--- |
| `id` | `VARCHAR(255)` | Tidak | - | Primary Key (Session ID string) |
| `user_id` | `BIGINT UNSIGNED` | Ya | `NULL` | Index, relasi ke `users.id` |
| `ip_address` | `VARCHAR(45)` | Ya | `NULL` | IP address klien IPv4/IPv6 |
| `user_agent` | `TEXT` | Ya | `NULL` | Identitas browser/perangkat |
| `payload` | `LONGTEXT` | Tidak | - | Data sesi terenkripsi / serialized |
| `last_activity` | `INTEGER` | Tidak | - | Index, waktu UNIX aktivitas terakhir |

#### 4. Tabel `cache` & `cache_locks`
- **File Migrasi**: `database/migrations/0001_01_01_000001_create_cache_table.php:14-25`
- **Deskripsi**: Menyimpan data cache sistem (seperti pencarian destinasi RajaOngkir selama 24 jam) dan lock atomic.

| Tabel | Kolom | Tipe Data | Nullable | Default | Keterangan |
| :--- | :--- | :--- | :--- | :--- | :--- |
| `cache` | `key` | `VARCHAR(255)` | Tidak | - | Primary Key |
| | `value` | `MEDIUMTEXT` | Tidak | - | Serialized cache value |
| | `expiration`| `BIGINT` | Tidak | - | Index, timestamp kedaluwarsa |
| `cache_locks` | `key` | `VARCHAR(255)` | Tidak | - | Primary Key |
| | `owner` | `VARCHAR(255)` | Tidak | - | Pengenal pemilik lock |
| | `expiration`| `BIGINT` | Tidak | - | Index, timestamp kadaluwarsa lock |

#### 5. Tabel `jobs`, `job_batches`, & `failed_jobs`
- **File Migrasi**: `database/migrations/0001_01_01_000002_create_jobs_table.php:14-47`
- **Deskripsi**: Antrean tugas asynchronous latar belakang (background queue worker) dan log kegagalan.

#### 6. Tabel `user_addresses`
- **File Migrasi**: `app/Modules/Auth/Database/Migrations/2026_01_01_000002_create_user_addresses_table.php:11-23`
- **Deskripsi**: Buku alamat pengiriman tersimpan milik pelanggan untuk proses checkout cepat.

| Kolom | Tipe Data | Nullable | Nilai Default | Keterangan & Index |
| :--- | :--- | :--- | :--- | :--- |
| `id` | `BIGINT UNSIGNED` | Tidak | Auto Increment | Primary Key |
| `user_id` | `BIGINT UNSIGNED` | Tidak | - | Foreign Key ke `users.id` (ON DELETE CASCADE) |
| `recipient_name` | `VARCHAR(255)` | Tidak | - | Nama penerima paket |
| `phone_number` | `VARCHAR(20)` | Tidak | - | Nomor kontak penerima |
| `address_line` | `TEXT` | Tidak | - | Alamat jalan, RT/RW, nomor rumah |
| `province_name` | `VARCHAR(100)` | Tidak | - | Nama provinsi tujuan |
| `city_name` | `VARCHAR(100)` | Tidak | - | Nama kota / kabupaten tujuan |
| `district_name` | `VARCHAR(100)` | Ya | `NULL` | Nama kecamatan tujuan |
| `postal_code` | `VARCHAR(10)` | Tidak | - | Kode pos pengiriman |
| `is_default` | `BOOLEAN` | Tidak | `false` | Status alamat utama pengiriman |
| `created_at` | `TIMESTAMP` | Ya | `NULL` | Waktu pencatatan |
| `updated_at` | `TIMESTAMP` | Ya | `NULL` | Waktu pembaruan |

#### 7. Tabel `categories`
- **File Migrasi**: `app/Modules/Catalog/Database/Migrations/2026_01_01_000020_create_categories_table.php:11-19` & `app/Modules/Catalog/Database/Migrations/2026_01_01_000023_add_unique_name_to_categories_table.php:9-21`
- **Deskripsi**: Taksonomi pengelompokan produk katalog (Sepatu, Pakaian, Tas, Jam Tangan, Elektronik).

| Kolom | Tipe Data | Nullable | Nilai Default | Keterangan & Index |
| :--- | :--- | :--- | :--- | :--- |
| `id` | `BIGINT UNSIGNED` | Tidak | Auto Increment | Primary Key |
| `name` | `VARCHAR(255)` | Tidak | - | Unique Key (`categories_name_unique`), nama kategori |
| `slug` | `VARCHAR(255)` | Tidak | - | Unique Key (`categories_slug_unique`), URL identifier SEO |
| `description` | `TEXT` | Ya | `NULL` | Penjelasan isi kategori |
| `image_path` | `VARCHAR(255)` | Ya | `NULL` | Thumbnail / representasi visual |
| `is_active` | `BOOLEAN` | Tidak | `true` | Toggle visibilitas di storefront |
| `created_at` | `TIMESTAMP` | Ya | `NULL` | Waktu pembuatan |
| `updated_at` | `TIMESTAMP` | Ya | `NULL` | Waktu modifikasi |
#### 8. Tabel `products`
- **File Migrasi**: `app/Modules/Catalog/Database/Migrations/2026_01_01_000021_create_products_table.php:11-26`
- **Deskripsi**: Master data inventaris barang kurasi Reloo.

| Kolom | Tipe Data | Nullable | Nilai Default | Keterangan & Index |
| :--- | :--- | :--- | :--- | :--- |
| `id` | `BIGINT UNSIGNED` | Tidak | Auto Increment | Primary Key |
| `category_id` | `BIGINT UNSIGNED` | Tidak | - | Foreign Key ke `categories.id` (ON DELETE CASCADE) |
| `name` | `VARCHAR(255)` | Tidak | - | Nama lengkap produk |
| `slug` | `VARCHAR(255)` | Tidak | - | Unique Key, URL identifier produk |
| `sku` | `VARCHAR(100)` | Tidak | - | Unique Key, Stock Keeping Unit |
| `condition` | `VARCHAR(50)` | Tidak | `'good'` | Nilai enum kurasi: `new`, `like_new`, `good`, `fair` |
| `price` | `DOUBLE(12, 2)` | Tidak | - | Harga jual efektif saat ini (IDR) |
| `original_price`| `DOUBLE(12, 2)` | Ya | `NULL` | Harga asli/ritel baru untuk perbandingan diskon |
| `weight_grams` | `INTEGER` | Tidak | `1000` | Berat kotor barang dalam gram untuk ongkir |
| `stock` | `INTEGER` | Tidak | `1` | Ketersediaan kuantitas stok fisik |
| `description` | `TEXT` | Tidak | - | Deskripsi lengkap, kondisi riil, dan minus barang |
| `is_active` | `BOOLEAN` | Tidak | `true` | Status publikasi produk di katalog publik |
| `vendor_id` | `BIGINT UNSIGNED` | Ya | `NULL` | Identitas pemilik/vendor konsinyasi |
| `created_at` | `TIMESTAMP` | Ya | `NULL` | Waktu pendaftaran produk |
| `updated_at` | `TIMESTAMP` | Ya | `NULL` | Waktu pengubahan data |

#### 9. Tabel `product_images`
- **File Migrasi**: `app/Modules/Catalog/Database/Migrations/2026_01_01_000022_create_product_images_table.php:11-18`
- **Deskripsi**: Galeri foto produk, mendukung foto utama dan urutan tampilan.

| Kolom | Tipe Data | Nullable | Nilai Default | Keterangan & Index |
| :--- | :--- | :--- | :--- | :--- |
| `id` | `BIGINT UNSIGNED` | Tidak | Auto Increment | Primary Key |
| `product_id` | `BIGINT UNSIGNED` | Tidak | - | Foreign Key ke `products.id` (ON DELETE CASCADE) |
| `image_path` | `VARCHAR(255)` | Tidak | - | Path storage lokal atau URL CDN eksternal |
| `is_primary` | `BOOLEAN` | Tidak | `false` | Penanda gambar thumbnail utama |
| `order_index` | `INTEGER` | Tidak | `0` | Urutan display pada slider/galeri |
| `created_at` | `TIMESTAMP` | Ya | `NULL` | Waktu upload |
| `updated_at` | `TIMESTAMP` | Ya | `NULL` | Waktu pembaruan |

#### 10. Tabel `cart_items`
- **File Migrasi**: `app/Modules/Cart/Database/Migrations/2026_01_01_000030_create_cart_items_table.php:11-18`
- **Deskripsi**: Wadah belanja sementara pengguna (hybrid auth & guest).

| Kolom | Tipe Data | Nullable | Nilai Default | Keterangan & Index |
| :--- | :--- | :--- | :--- | :--- |
| `id` | `BIGINT UNSIGNED` | Tidak | Auto Increment | Primary Key |
| `user_id` | `BIGINT UNSIGNED` | Ya | `NULL` | Foreign Key ke `users.id` (ON DELETE CASCADE) |
| `session_id` | `VARCHAR(255)` | Ya | `NULL` | Index, pengenal keranjang bagi pengunjung tanpa login |
| `product_id` | `BIGINT UNSIGNED` | Tidak | - | Foreign Key ke `products.id` (ON DELETE CASCADE) |
| `quantity` | `INTEGER` | Tidak | `1` | Kuantitas item yang ingin dibeli |
| `created_at` | `TIMESTAMP` | Ya | `NULL` | Waktu item dimasukkan |
| `updated_at` | `TIMESTAMP` | Ya | `NULL` | Waktu modifikasi kuantitas |

#### 11. Tabel `orders`
- **File Migrasi**: `app/Modules/Order/Database/Migrations/2026_01_01_000040_create_orders_table.php:11-23`
- **Deskripsi**: Master header transaksi pemesanan barang.

| Kolom | Tipe Data | Nullable | Nilai Default | Keterangan & Index |
| :--- | :--- | :--- | :--- | :--- |
| `id` | `BIGINT UNSIGNED` | Tidak | Auto Increment | Primary Key |
| `order_number` | `VARCHAR(100)` | Tidak | - | Unique Key (Format: `INV/YYYYMMDD/RLO-XXXXX`) |
| `user_id` | `BIGINT UNSIGNED` | Tidak | - | Foreign Key ke `users.id` (ON DELETE CASCADE) |
| `status` | `VARCHAR(50)` | Tidak | `'pending_payment'` | Status transaksi (lihat State Machine Bab 4) |
| `items_total` | `DOUBLE(12, 2)` | Tidak | - | Total nilai seluruh produk yang dibeli |
| `shipping_cost` | `DOUBLE(12, 2)` | Tidak | - | Biaya ongkos kirim kurir |
| `grand_total` | `DOUBLE(12, 2)` | Tidak | - | Total final yang harus dibayarkan pelanggan |
| `customer_note` | `TEXT` | Ya | `NULL` | Catatan opsional dari pembeli |
| `shipping_address`| `TEXT` | Tidak | - | Snapshot JSON alamat saat checkout dilakukan |
| `vendor_id` | `BIGINT UNSIGNED` | Ya | `NULL` | Relasi vendor konsinyasi jika ada |
| `created_at` | `TIMESTAMP` | Ya | `NULL` | Waktu checkout |
| `updated_at` | `TIMESTAMP` | Ya | `NULL` | Waktu perubahan status |

#### 12. Tabel `order_items`
- **File Migrasi**: `app/Modules/Order/Database/Migrations/2026_01_01_000041_create_order_items_table.php:11-21`
- **Deskripsi**: Rincian baris barang (*line items*) dalam pesanan dengan snapshot harga dan berat statis.

| Kolom | Tipe Data | Nullable | Nilai Default | Keterangan & Index |
| :--- | :--- | :--- | :--- | :--- |
| `id` | `BIGINT UNSIGNED` | Tidak | Auto Increment | Primary Key |
| `order_id` | `BIGINT UNSIGNED` | Tidak | - | Foreign Key ke `orders.id` (ON DELETE CASCADE) |
| `product_id` | `BIGINT UNSIGNED` | Ya | `NULL` | Foreign Key ke `products.id` (ON DELETE SET NULL) |
| `product_name` | `VARCHAR(255)` | Tidak | - | Snapshot nama produk saat transaksi |
| `price` | `DOUBLE(12, 2)` | Tidak | - | Snapshot harga per unit saat transaksi |
| `quantity` | `INTEGER` | Tidak | - | Jumlah unit barang yang dipesan |
| `weight_grams` | `INTEGER` | Tidak | - | Snapshot berat barang per unit (gram) |
| `subtotal` | `DOUBLE(12, 2)` | Tidak | - | Subtotal baris (`price * quantity`) |
| `created_at` | `TIMESTAMP` | Ya | `NULL` | Waktu pembuatan |
| `updated_at` | `TIMESTAMP` | Ya | `NULL` | Waktu perubahan |

#### 13. Tabel `order_shipments`
- **File Migrasi**: `app/Modules/Order/Database/Migrations/2026_01_01_000042_create_order_shipments_table.php:11-21` & `app/Modules/Shipping/Database/Migrations/2026_01_01_000050_add_delivery_fields_to_order_shipments_table.php:11-23`
- **Deskripsi**: Informasi detail ekspedisi pengiriman, nomor resi kurir, dan pelacakan Komerce.

| Kolom | Tipe Data | Nullable | Nilai Default | Keterangan & Index |
| :--- | :--- | :--- | :--- | :--- |
| `id` | `BIGINT UNSIGNED` | Tidak | Auto Increment | Primary Key |
| `order_id` | `BIGINT UNSIGNED` | Tidak | - | Unique Key & Foreign Key ke `orders.id` (CASCADE) |
| `courier_code` | `VARCHAR(50)` | Tidak | - | Kode kurir: `jne`, `sicepat`, `jnt`, `flat` |
| `courier_service`| `VARCHAR(100)` | Tidak | - | Layanan kurir: `REG`, `EZ`, `SIUNT`, dll. |
| `tracking_number`| `VARCHAR(100)` | Ya | `NULL` | Nomor resi resmi kurir (AWB / Conote) |
| `shipping_status`| `VARCHAR(50)` | Tidak | `'pending'` | Status: `pending`, `in_transit`, `delivered`, `cancelled` |
| `delivery_order_no`| `VARCHAR(100)`| Ya | `NULL` | Nomor referensi pesanan dari API Komerce |
| `destination_id`| `BIGINT UNSIGNED`| Ya | `NULL` | ID subdistrict tujuan resmi RajaOngkir/Komerce |
| `origin_id` | `BIGINT UNSIGNED`| Ya | `NULL` | ID origin pengirim (default gudang Reloo: 17473) |
| `pickup_status` | `VARCHAR(50)` | Ya | `NULL` | Status jadwal pickup: `scheduled`, `picked_up` |
| `pickup_time` | `TIMESTAMP` | Ya | `NULL` | Waktu jadwal kurir menjemput paket |
| `pickup_vehicle`| `VARCHAR(50)` | Ya | `NULL` | Moda transportasi kurir (`Motor`, `Mobil`, `Truk`)|
| `label_path` | `VARCHAR(255)` | Ya | `NULL` | File/URL label thermal pengiriman Komerce |
| `live_tracking_url`| `TEXT` | Ya | `NULL` | URL pelacakan real-time eksternal |
| `shipping_cashback`|`DECIMAL(12,2)`| Tidak | `0.00` | Cashback ongkos kirim dari agregator |
| `delivery_payload`| `JSON` | Ya | `NULL` | Respon mentah JSON dari API Komerce |
| `shipped_at` | `TIMESTAMP` | Ya | `NULL` | Waktu saat paket pertama kali diserahkan ke kurir |
| `delivered_at` | `TIMESTAMP` | Ya | `NULL` | Waktu saat kurir mengonfirmasi paket telah sampai |
| `created_at` | `TIMESTAMP` | Ya | `NULL` | Waktu pembuatan |
| `updated_at` | `TIMESTAMP` | Ya | `NULL` | Waktu modifikasi |

#### 14. Tabel `order_payments`
- **File Migrasi**: `app/Modules/Order/Database/Migrations/2026_01_01_000043_create_order_payments_table.php:11-23`
- **Deskripsi**: Pencatatan transaksi pembayaran gateway, mutasi status, dan bukti transfer.

| Kolom | Tipe Data | Nullable | Nilai Default | Keterangan & Index |
| :--- | :--- | :--- | :--- | :--- |
| `id` | `BIGINT UNSIGNED` | Tidak | Auto Increment | Primary Key |
| `order_id` | `BIGINT UNSIGNED` | Tidak | - | Unique Key & Foreign Key ke `orders.id` (CASCADE) |
| `payment_gateway`| `VARCHAR(50)` | Tidak | - | Kanal gateway: `qrisly`, `manual_transfer`, `midtrans` |
| `payment_type` | `VARCHAR(50)` | Ya | `NULL` | Tipe spesifik: `qris`, `bank_transfer`, `bca_va` |
| `transaction_id`| `VARCHAR(100)` | Ya | `NULL` | ID transaksi dari gateway (cth: `history_id` Qrisly) |
| `payment_status`| `VARCHAR(50)` | Tidak | `'pending'` | Status: `pending`, `waiting_verification`, `paid`, `expired`, `failed` |
| `payment_proof` | `VARCHAR(255)` | Ya | `NULL` | Path file bukti transfer di storage publik |
| `snap_token` | `VARCHAR(255)` | Ya | `NULL` | Token transaksi Midtrans Snap jika aktif |
| `paid_at` | `TIMESTAMP` | Ya | `NULL` | Waktu pasti pembayaran dinyatakan lunas |
| `gateway_payload`| `LONGTEXT` | Ya | `NULL` | Payload JSON respon gateway/webhook |
| `created_at` | `TIMESTAMP` | Ya | `NULL` | Waktu inisiasi pembayaran |
| `updated_at` | `TIMESTAMP` | Ya | `NULL` | Waktu pembaruan status |

---

## BAB 3: Bedah Teknis Modul demi Modul (Module Deep Dive)

### 3.1 Bootloader: `ModuleServiceProvider`
- **Lokasi File**: `app/Providers/ModuleServiceProvider.php:1-65`
- **Peran Arsitektural**: Penyedia layanan utama (*application bootstrapper*) yang bertanggung jawab mendeteksi dan menginisialisasi modul secara modular tanpa mendaftarkannya satu per satu di file config manual.
- **Logika Eksekusi (`boot()`)**:
  ```php
  // app/Providers/ModuleServiceProvider.php:23-64
  public function boot(): void
  {
      $modulesPath = app_path('Modules');
      if (!File::isDirectory($modulesPath)) return;

      $modules = File::directories($modulesPath);
      foreach ($modules as $moduleDir) {
          $moduleName = basename($moduleDir);
          $namespaceSlug = Str::snake($moduleName);

          // 1. Web Routes -> middleware('web')
          $webRoutes = $moduleDir . '/Routes/web.php';
          if (File::exists($webRoutes)) {
              Route::middleware('web')->group($webRoutes);
          }

          // 2. API Routes -> prefix('api')->middleware('api')
          $apiRoutes = $moduleDir . '/Routes/api.php';
          if (File::exists($apiRoutes)) {
              Route::prefix('api')->middleware('api')->group($apiRoutes);
          }

          // 3. Blade Views -> loadViewsFrom(..., $namespaceSlug)
          $viewsPath = $moduleDir . '/Views';
          if (File::isDirectory($viewsPath)) {
              $this->loadViewsFrom($viewsPath, $namespaceSlug);
          }

          // 4. Migrations -> loadMigrationsFrom(...)
          $migrationsPath = $moduleDir . '/Database/Migrations';
          if (File::isDirectory($migrationsPath)) {
              $this->loadMigrationsFrom($migrationsPath);
          }
      }
  }
  ```

---

### 3.2 Modul Auth (`app/Modules/Auth`)
- **Tujuan**: Mengelola registrasi pelanggan, otentikasi sesi (login/logout), pembatasan percobaan login (rate limiting), sinkronisasi keranjang belanja, pengelolaan profil, dan buku alamat pelanggan.
- **Daftar Komponen Utama**:
  1. `LoginController` (`app/Modules/Auth/Controllers/LoginController.php:15-79`):
     - `showLoginForm()`: Menampilkan view `auth::login`.
     - `login()`: Validasi form, menerapkan rate limiting ketat (maksimal 5 percobaan gagal per menit menggunakan `RateLimiter::tooManyAttempts()`), regenerasi ID sesi untuk mencegah serangan session fixation, serta memanggil `CartService::mergeGuestCartToUser()` agar item di keranjang belanja guest otomatis masuk ke keranjang akun pengguna.
     - `logout()`: Invalidasi sesi dan regenerasi CSRF token.
  2. `RegisterController` (`app/Modules/Auth/Controllers/RegisterController.php:14-54`):
     - `showRegistrationForm()`: Menampilkan view `auth::register`.
     - `register()`: Mendaftarkan akun customer baru dengan sandi terenkripsi `Hash::make()`, auto-login, dan sinkronisasi keranjang guest.
  3. `ProfileController` (`app/Modules/Auth/Controllers/ProfileController.php:13-106`):
     - `show()`: Menampilkan data pengguna beserta riwayat alamat (`auth::profile`).
     - `update()`: Mengubah nama, nomor telepon, dan opsi penggantian kata sandi dengan verifikasi `current_password`.
     - `storeAddress()`: Menambah alamat baru. Jika alamat pertama, otomatis diset sebagai alamat utama (`is_default = true`). Jika `is_default` dicentang, seluruh alamat lama milik user dinonaktifkan status default-nya.
     - `deleteAddress()`: Menghapus alamat. Jika yang dihapus adalah alamat default, sistem otomatis menunjuk alamat lain yang tersisa menjadi default.
  4. `UserAddress` Model (`app/Modules/Auth/Models/UserAddress.php:10-34`):
     - Menghubungkan alamat ke pemiliknya via relasi `belongsTo(User::class)`.

---

### 3.3 Modul Admin (`app/Modules/Admin`)
- **Tujuan**: Pusat kendali manajemen operasional toko Reloo yang hanya dapat diakses oleh akun dengan peran `role = 'admin'`. Dilindungi oleh middleware `App\Http\Middleware\IsAdmin` (`app/Http/Middleware/IsAdmin.php:9-25`).
- **Daftar Komponen Utama**:
  1. `DashboardController` (`app/Modules/Admin/Controllers/DashboardController.php:11-37`):
     - Menghitung metrik analitik: total omset penjualan (`Order::whereIn('status', ['paid', 'processing', 'shipped', 'completed'])->sum('grand_total')`), total transaksi, pesanan pending, total item aktif, dan jumlah user terdaftar.
     - Menampilkan 5 transaksi pesanan terbaru dengan eager loading relasi (`items`, `user`, `payment`, `shipment`).
  2. `AdminProductController` (`app/Modules/Admin/Controllers/AdminProductController.php:14-156`):
     - CRUD katalog produk secara komprehensif.
     - Pencarian teks pada kolom `name` dan `sku`.
     - Penyimpanan foto produk baru baik via upload lokal (`storage/app/public/products`) maupun link CDN eksternal.
  3. `AdminCategoryController` (`app/Modules/Admin/Controllers/AdminCategoryController.php:12-76`):
     - Menampilkan daftar kategori lengkap dengan jumlah produk terhubung (`withCount('products')`).
     - Menambahkan kategori baru dengan slug otomatis.
     - Mencegah penghapusan kategori jika masih memiliki produk aktif terhubung.
  4. `AdminOrderController` (`app/Modules/Admin/Controllers/AdminOrderController.php:12-99`):
     - `verifyPayment()`: Memverifikasi manual transfer bank. Mengubah status pembayaran menjadi `paid` dan order menjadi `processing`.
     - `updateShipment()`: Memperbarui nomor resi pengiriman manual (AWB) dan menaikkan status order menjadi `shipped`.
     - `cancelOrder()`: Membatalkan pesanan dan **secara otomatis mengembalikan stok produk** sejumlah kuantitas barang yang sebelumnya terkunci.

---

### 3.4 Modul Catalog (`app/Modules/Catalog`)
- **Tujuan**: Etalase publik utama aplikasi. Menampilkan produk unggulan (curated spotlight), daftar barang terkurasi, pencarian produk, filter kategori, filter kondisi fisik, dan halaman rincian produk (PDP).
- **Daftar Komponen Utama**:
  1. `HomeController` (`app/Modules/Catalog/Controllers/HomeController.php:10-39`):
     - Menghitung statistik kurasi (`likeNewCount`, `brandNewCount`).
     - Mengambil 8 produk terbaru aktif dan memilih item pertama sebagai *spotlight product*.
  2. `ProductController` (`app/Modules/Catalog/Controllers/ProductController.php:11-85`):
     - `index()`: Engine katalog canggih dengan filter multidimensi:
       - Keyword search (`name`, `description`, `sku`).
       - Filter relasi kategori via `whereHas('category', ...)`.
       - Filter kondisi fisik (`condition = new|like_new|good|fair`).
       - Filter rentang harga (`min_price` & `max_price`).
       - Pengurutan harga terendah, harga tertinggi, nama abjad, atau rilisan terbaru.
       - Paginasi 12 item per halaman dengan retensi query string (`withQueryString()`).
     - `show()`: Halaman detail produk tunggal berdasarkan `slug`. Mengambil relasi galeri gambar dan merekomendasikan 4 produk terkait dalam kategori yang sama.
  3. `Product` Model (`app/Modules/Catalog/Models/Product.php:14-100`):
     - Dilengkapi auto-generating unique slug pada event `boot()`: `Str::slug($name) . '-' . Str::lower(Str::random(5))`.
     - Accessor `getConditionBadgeAttribute()` yang memetakan kode kondisi menjadi label Bahasa Indonesia dan kelas warna badge Tailwind CSS.
     - Accessor format mata uang Rupiah: `getFormattedPriceAttribute()` dan `getFormattedOriginalPriceAttribute()`.
     - Relasi `primaryImage()` menggunakan fitur `ofMany` untuk mengambil foto utama dengan urutan prioritas tertinggi secara efisien.

---

### 3.5 Modul Cart (`app/Modules/Cart`)
- **Tujuan**: Menangani keranjang belanja pelanggan dengan pendekatan hybrid: mendukung pengguna yang belum login (disimpan via `session_id`) dan pengguna terotentikasi (`user_id`).
- **Daftar Komponen Utama**:
  1. `CartService` (`app/Modules/Cart/Services/CartService.php:10-190`):
     - `getCartItems()`: Menarik item belanja berdasarkan user ID atau session ID guest.
     - `addItem()`: Validasi ketersediaan stok fisik secara ketat sebelum menambah kuantitas. Jika jumlah total di keranjang melebihi stok yang ada di database, melempar `ValidationException`.
     - `updateQuantity()`: Memperbarui kuantitas atau menghapus item jika kuantitas diset ke `0`.
     - `mergeGuestCartToUser()`: Menggabungkan keranjang tamu ke keranjang akun saat user berhasil login. Jika produk yang sama sudah ada di keranjang user, kuantitas dijumlahkan hingga batas maksimum stok barang.
     - `calculateTotals()`: Menghitung total nilai belanja, total berat paket dalam gram (untuk kalkulator ongkir), dan total jumlah barang.
  2. `CartController` (`app/Modules/Cart/Controllers/CartController.php:11-78`):
     - Menyediakan endpoint web untuk melihat isi keranjang (`index`), menambahkan produk (`add`), mengubah kuantitas (`update`), menghapus satu item (`destroy`), dan mengosongkan seluruh keranjang (`clear`).
     - Mendukung parameter `buy_now = true` untuk langsung mengarahkan pengguna ke halaman checkout tanpa berhenti di keranjang.

---

### 3.6 Modul Checkout (`app/Modules/Checkout`)
- **Tujuan**: Memproses konversi dari keranjang belanja menjadi pesanan definitif. Bagian ini merupakan area transaksi paling kritis dalam arsitektur Reloo.
- **Daftar Komponen Utama**:
  1. `CheckoutController` (`app/Modules/Checkout/Controllers/CheckoutController.php:23-178`):
     - `index()`: Memvalidasi bahwa keranjang tidak kosong, mengambil daftar alamat tersimpan, dan memuat opsi ekspedisi pengiriman default.
     - `process()`: Dieksekusi saat form checkout disubmit. Seluruh alur dibungkus dalam blok atomik `DB::transaction()`:
       1. **Pessimistic Row Locking**: Memanggil `Product::lockForUpdate()->find($id)` untuk mengunci baris produk di tingkat database, mencegah transaksi paralel lain memotong stok yang sama secara bersamaan.
       2. **Validasi Stok Terkunci**: Memastikan stok riil masih mencukupi kuantitas pesanan.
       3. **Kalkulasi Ongkos Kirim**: Memanggil `ShippingCostCalculator::calculate()` dengan mempertimbangkan total berat dan destination ID RajaOngkir.
       4. **Pembuatan Order Header**: Menginisialisasi record `orders` dengan nomor invoice unik (format `INV/YYYYMMDD/RLO-XXXXX`) dan snapshot alamat JSON lengkap.
       5. **Dekremen Stok & Line Items**: Mengurangi stok produk (`$product->decrement('stock', $qty)`) dan membuat record `order_items`.
       6. **Inisialisasi Pengiriman & Pembayaran**: Membuat baris `order_shipments` dan `order_payments`. Jika memilih pembayaran `qrisly`, sistem memanggil `QrislyService::generateQris()` untuk menerbitkan QRIS dinamis secara instan.
       7. **Pembersihan Keranjang**: Mengosongkan keranjang belanja pengguna via `CartService::clearCart()`.
       8. **Redireksi**: Mengarahkan pengguna langsung ke halaman pembayaran (`payment.pay`).
  2. `ShippingCostCalculator` (`app/Modules/Checkout/Services/ShippingCostCalculator.php:7-143`):
     - Mendukung perhitungan tarif statis berbasis berat per kg (JNE, SiCepat, J&T) dan integrasi tarif live API via `RajaOngkirShippingCostService`.
  3. `CheckoutProcessRequest` (`app/Modules/Checkout/Requests/CheckoutProcessRequest.php:7-32`):
     - Memvalidasi kepemilikan alamat tersimpan atau kelengkapan data form alamat manual baru, kode kurir yang valid, dan metode pembayaran (`qrisly` atau `manual_transfer`).

---

### 3.7 Modul Order (`app/Modules/Order`)
- **Tujuan**: Menyediakan dashboard riwayat pesanan bagi pelanggan, halaman pelacakan status pengiriman real-time, serta lembar cetak invoice termal/A4 yang ramah printer (*print-ready layout*).
- **Daftar Komponen Utama**:
  1. `OrderController` (`app/Modules/Order/Controllers/OrderController.php:11-54`):
     - `index()`: Menampilkan riwayat pesanan milik pelanggan yang sedang login dengan filter status.
     - `show()`: Menampilkan detail transaksi pesanan tertentu berdasarkan `order_number`. Dilengkapi proteksi otorisasi ketat: pelanggan hanya boleh melihat pesanan miliknya sendiri, kecuali jika yang mengakses adalah admin toko (`abort(403)`).
     - `invoice()`: Menampilkan invoice resmi (`order::invoice`) yang dioptimalkan dengan CSS media query `@media print` untuk pencetakan dokumen fisik atau penyimpanan PDF.
  2. `Order` Model (`app/Modules/Order/Models/Order.php:12-72`):
     - Relasi: `belongsTo(User::class)`, `hasMany(OrderItem::class)`, `hasOne(OrderShipment::class)`, `hasOne(OrderPayment::class)`.
     - Accessor `getStatusBadgeAttribute()`: Mengembalikan teks status terjemahan Bahasa Indonesia dan kelas visual badge Tailwind.

---

### 3.8 Modul Payment (`app/Modules/Payment`)
- **Tujuan**: Pusat orkestrasi transaksi finansial aplikasi. Mendukung pembayaran instan QRIS Nasional (RajaOngkir Qrisly), gateway agregator Midtrans Snap, dan transfer bank manual.
- **Daftar Komponen Utama**:
  1. `QrislyService` (`app/Modules/Payment/Services/QrislyService.php:8-136`):
     - Berkomunikasi langsung dengan endpoint API Qrisly Collaborator Komerce (`https://api-sandbox.collaborator.komerce.id/user/api/v1/qrisly`).
     - `generateQris()`: Mengirim request pembuatan QRIS dengan nominal unik. Mengembalikan `history_id`, string payload QRIS (EMVCo standard yang diawali `000201...`), dan URL rendering QR visual via QuickChart (`https://quickchart.io/qr?text=...`).
     - `checkStatus()`: Menanyakan status pembayaran terkini ke server Qrisly menggunakan ID referensi `history_id`.
  2. `PaymentController` (`app/Modules/Payment/Controllers/PaymentController.php:14-120`):
     - `pay()`: Menampilkan halaman pembayaran interaktif (`payment::pay`). Menampilkan QR Code dinamis dan instruksi pembayaran.
     - `checkStatus()`: Endpoint polling JSON (`api.qris.check`). Dipanggil secara berkala oleh JavaScript di browser setiap beberapa detik untuk mendeteksi apakah pembayaran telah selesai di sisi pelanggan. Jika terdeteksi lunas, controller otomatis mengupdate status order menjadi `paid` dan mengembalikan respon sukses.
     - `uploadProof()`: Endpoint untuk mengunggah file bukti transfer bank (JPG/PNG/WEBP, maksimal 2MB). Menyimpan file ke `storage/app/public/proofs` dan memindahkan status pembayaran ke `waiting_verification`.
  3. `QrislyWebhookController` (`app/Modules/Payment/Controllers/QrislyWebhookController.php:11-59`):
     - Endpoint webhook publik yang menerima sinyal server-to-server dari Qrisly.
     - Jika status pembayaran `paid`, status pesanan langsung diubah menjadi `paid`.
     - Jika transaksi dibatalkan atau kedaluwarsa (`expired`), status pesanan diubah menjadi `cancelled` dan **seluruh kuantitas produk dalam pesanan dikembalikan ke tabel `products.stock`**.
  4. `MidtransWebhookController` (`app/Modules/Payment/Controllers/MidtransWebhookController.php:12-98`):
     - Memvalidasi signature key SHA-512 Midtrans, memperbarui status pesanan menjadi `paid` pada event `capture` atau `settlement`, serta mengeksekusi restok otomatis pada event `cancel`, `deny`, atau `expire`.

---

### 3.9 Modul Shipping (`app/Modules/Shipping`)
- **Tujuan**: Pusat integrasi logistik nasional. Menyediakan kalkulasi ongkir real-time antar kecamatan/kota via RajaOngkir, serta eksekusi fulfillment otomatis via API Komerce Collaborator Delivery.
- **Daftar Komponen Utama**:
  1. `RajaOngkirShippingCostService` (`app/Modules/Shipping/Services/RajaOngkirShippingCostService.php:10-295`):
     - `searchDestinations()`: Melakukan pencarian subdistrict/kota/provinsi berdasarkan kata kunci dengan mekanisme caching otomatis selama 24 jam di tabel `cache`.
     - `calculateDomesticCost()`: Menghitung tarif pengiriman live dari origin gudang Reloo (`17473`) ke destination ID tujuan untuk kurir JNE, SiCepat, atau J&T.
     - `calculateAllCouriers()`: Menghitung tarif seluruh kurir sekaligus secara paralel/sekuensial.
     - `trackWaybill()`: Melacak riwayat perjalanan nomor resi (airway bill).
  2. `KomerceDeliveryOrderService` (`app/Modules/Shipping/Services/KomerceDeliveryOrderService.php:10-370`):
     - `storeOrder()`: Mendaftarkan pesanan ke sistem Komerce untuk siap dikirim, mengembalikan nomor referensi `delivery_order_no`.
     - `requestPickup()`: Menjadwalkan kurir ekspedisi untuk menjemput paket di gudang Reloo dengan parameter tanggal, jam, dan armada penjemputan (`Motor`, `Mobil`, `Truk`).
     - `printLabel()`: Mengambil dokumen cetak label pengiriman thermal (ukuran standar 10x10 cm / format `page_5`) dalam bentuk string Base64 PDF.
     - `cancelOrder()`: Membatalkan pesanan pengiriman di sistem Komerce.
  3. `AdminShippingController` (`app/Modules/Shipping/Controllers/AdminShippingController.php:14-204`):
     - Menyediakan antarmuka bagi admin toko untuk menekan tombol: "Kirim ke Komerce", "Jadwalkan Pickup Kurir", dan "Cetak Thermal Label PDF".
  4. `ShippingDeliveryWebhookController` (`app/Modules/Shipping/Controllers/ShippingDeliveryWebhookController.php:11-128`):
     - Menangkap pembaruan status logistik dari Komerce.
     - Menangani transisi status: `dijemput` / `dikirim` -> update status shipment ke `in_transit` dan order ke `shipped`; `selesai` -> update shipment ke `delivered` dan order ke `completed`.

---

## BAB 4: Alur Kerja Sistem End-to-End & Mesin Status (Workflows & State Machines)

### 4.1 Siklus Hidup Pesanan Pelanggan (Customer Order Journey)

Alur belanja pelanggan dari awal penjelajahan katalog hingga barang diterima digambarkan dalam bagan alir berikut:

```
+----------------------------------------------------------------------------------------------------+
|                                     CUSTOMER ORDER JOURNEY WORKFLOW                                |
+----------------------------------------------------------------------------------------------------+

 [ Pengunjung ]
       │
       ▼
 [ Jelajah Katalog ] ────► Filter Kategori / Kondisi / Rentang Harga
       │
       ▼
 [ Detail Produk ] ──────► Periksa Transparansi Minus & Foto Kondisi Fisik
       │
       ├───► [ Tambah ke Keranjang ] ──► Validasi Stok Tersedia ──► Update Sesi/Tabel Cart
       │                                                                  │
       └───► [ Beli Sekarang (Buy Now) ] ─────────────────────────────────┤
                                                                          │
                                                                          ▼
                                                                [ Halaman Checkout ]
                                                                          │
       ┌──────────────────────────────────────────────────────────────────┴─────────────────────────┐
       ▼                                                                                            ▼
 [ Pilih Alamat Tersimpan ]                                                              [ Input Alamat Baru ]
       │                                                                                            │
       └──────────────────────────────────┬─────────────────────────────────────────────────────────┘
                                          │
                                          ▼
                         [ Pilih Ekspedisi (JNE / SiCepat / J&T) ]
                                          │ (Live Ongkir RajaOngkir dihitung otomatis)
                                          ▼
                         [ Pilih Metode Pembayaran ]
                                  │               │
                     (QRIS Dinamis Qrisly)   (Transfer Bank Manual)
                                  │               │
                                  └───────┬───────┘
                                          │
                                          ▼
                            [ Submit Form Checkout ]
                                          │
                                          ▼
                      ┌───────────────────────────────────────┐
                      │    DB::transaction (LockForUpdate)    │
                      │ 1. Kunci Baris Produk di Database     │
                      │ 2. Validasi Ketersediaan Stok Fisik   │
                      │ 3. Buat Record 'orders' (Pending)     │
                      │ 4. Buat Record 'order_items' (Line)   │
                      │ 5. Dekremen Stok Produk (-qty)        │
                      │ 6. Inisialisasi Shipment & Payment    │
                      │ 7. Kosongkan Keranjang Belanja        │
                      └───────────────────┬───────────────────┘
                                          │
                                          ▼
                               [ Halaman Pembayaran ]
                                          │
           ┌──────────────────────────────┴──────────────────────────────┐
           ▼                                                             ▼
   (Metode QRIS Qrisly)                                          (Transfer Bank Manual)
           │                                                             │
   Tampilkan QR Code                                             Tampilkan Nomor Rekening
   Polling Frontend (`api.qris.check`)                           Pelanggan Unggah Bukti Transfer
   atau Terima Sinyal Webhook Qrisly                             Admin Verifikasi di Panel Admin
           │                                                             │
           └──────────────────────────────┬──────────────────────────────┘
                                          │
                                          ▼
                             [ Status Order = 'paid' ]
                                          │
                                          ▼
                         [ Admin Proses Pesanan (Fulfillment) ]
                                          │
                                          ├──► Buat Delivery Order Komerce
                                          ├──► Request Pickup Kurir
                                          └──► Unduh Thermal Label PDF
                                          │
                                          ▼
                          [ Status Order = 'shipped' ] (Paket Dijemput Kurir)
                                          │
                                          ▼
                         [ Status Order = 'completed' ] (Paket Diterima)
```

---

### 4.2 State Machine Pesanan & Logika Restok Otomatis

Pesanan pada sistem Reloo tunduk pada mesin status ketat (*finite state machine*) untuk menjamin konsistensi antara status finansial, status logistik, dan ketersediaan stok fisik:

```
                         +-----------------------+
                         |    pending_payment    |
                         +-----------+-----------+
                                     |
                    +----------------+----------------+
                    |                                 |
           (Pembayaran Berhasil)             (Kadaluwarsa / Dibatalkan)
                    |                                 |
                    v                                 v
          +-------------------+             +-------------------+
          |       paid        |             |     cancelled     |
          +---------+---------+             +-------------------+
                    |                        [ TRIGGER RESTOK ]
          (Admin Mulai Proses)               products.stock += qty
                    |
                    v
          +-------------------+
          |    processing     |
          +---------+---------+
                    |
          (Kurir Pickup / Resi Terbit)
                    |
                    v
          +-------------------+
          |      shipped      |
          +---------+---------+
                    |
          (Paket Diterima Pelanggan)
                    |
                    v
          +-------------------+
          |     completed     |
          +-------------------+
```

#### Logika Restok Otomatis (Automatic Inventory Restocking):
Saat pembatalan terjadi—baik via webhook kedaluwarsa Qrisly (`QrislyWebhookController.php:35-50`), webhook penolakan Midtrans (`MidtransWebhookController.php:70-85`), maupun pembatalan manual oleh Admin (`AdminOrderController.php:79-98`):
1. Sistem memastikan status pesanan sebelumnya bukan `cancelled` guna mencegah penggandaan stok (*double restocking*).
2. Sistem mengiterasi setiap item di relasi `order->items`.
3. Menjalankan query kenaikan kuantitas:
   ```php
   Product::where('id', $item->product_id)->increment('stock', $item->quantity);
   ```
4. Mengubah status pembayaran menjadi `failed`/`expired` dan status pesanan menjadi `cancelled`.

---

### 4.3 Alur Logistik & Fulfillment Komerce Collaborator Delivery

Fulfillment pengiriman barang yang terotomatisasi via Komerce bekerja melalui alur berikut:

1. **Inisiasi Order Pengiriman (`storeOrder`)**:
   - Setelah pesanan berstatus `paid` atau `processing`, Admin membuka halaman detail pesanan di panel admin (`/admin/orders/{id}`).
   - Admin menekan tombol **"Kirim ke Komerce"**. Controller mengeksekusi `KomerceDeliveryOrderService::storeOrder($order)`.
   - Data pengirim (gudang Reloo), penerima (nama, telepon, alamat snapshot, destination ID), serta dimensi dan berat produk dikirim ke endpoint `/order/api/v1/orders/store`.
   - Komerce mengembalikan `order_no`. Sistem menyimpannya pada kolom `order_shipments.delivery_order_no`.
2. **Penjadwalan Pickup Kurir (`requestPickup`)**:
   - Admin menentukan tanggal penjemputan, rentang jam, dan jenis kendaraan kurir (Motor, Mobil, Truk).
   - Sistem mengirim request ke `/order/api/v1/pickup/request`.
   - Respon sukses mengonfirmasi penjemputan paket. Jika nomor resi (AWB) langsung diterbitkan pada saat request, sistem segera memperbarui `order_shipments.tracking_number` dan memindahkan status pesanan ke `shipped`.
3. **Pencetakan Thermal Label PDF (`printLabel`)**:
   - Admin menekan tombol **"Cetak Label Thermal"**.
   - Sistem memanggil endpoint `/order/api/v1/orders/print-label` dengan parameter `page=page_5`.
   - Komerce mengembalikan dokumen PDF ter-encode Base64. Sistem men-decode string tersebut dan langsung mengalirkannya ke browser sebagai file stream `application/pdf` dengan nama file `shipping-label-{order_no}.pdf` untuk langsung dicetak printer thermal 10x10cm.
4. **Sinkronisasi Otomatis Webhook Status (`ShippingDeliveryWebhookController`)**:
   - Saat kurir ekspedisi memindai barcode paket di lapangan, Komerce menembakkan webhook ke endpoint `/api/shipping/webhook`.
   - Sistem membaca nomor resi (`cnote`) dan status logistik terkini (`dijemput`, `dikirim`, `selesai`, `dibatalkan`).
   - Sistem otomatis memutakhirkan `order_shipments.shipping_status` dan `orders.status` secara real-time tanpa campur tangan manual admin.

---

## BAB 5: Tutorial Lengkap Pembuatan & Pengelolaan Tabel Produk/Barang

Bab ini memberikan panduan langkah demi langkah (*step-by-step tutorial*) bagi pengembang untuk membangun, mereproduksi, atau memperluas modul master barang/produk di aplikasi Reloo.

### 5.1 Perancangan Skema Migrasi (`products` & `product_images`)

Dalam ekosistem marketplace preloved, tabel barang harus mampu menampung variasi kondisi fisik, berat untuk perhitungan ongkos kirim, dan riwayat harga ritel. Pembuatan tabel ini dibagi menjadi 2 migrasi: tabel master `products` dan tabel galeri multi-gambar `product_images`.

#### Langkah 1: Migrasi Tabel `products`
Lokasi file: `app/Modules/Catalog/Database/Migrations/2026_01_01_000021_create_products_table.php`

```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            // 1. Relasi Kategori: Mengacu ke tabel categories dengan penghapusan kaskade
            $table->foreignId('category_id')->constrained('categories')->onDelete('cascade');
            
            // 2. Identitas Produk
            $table->string('name');
            $table->string('slug')->unique(); // Untuk URL ramah SEO, cth: /catalog/nike-air-max-270-xyz12
            $table->string('sku')->unique();  // Kode unik identifikasi inventaris toko, cth: RLO-SH-001
            
            // 3. Kondisi Kurasi Barang (Ciri Khas Marketplace Preloved)
            // Nilai yang diizinkan: 'new', 'like_new', 'good', 'fair'
            $table->string('condition')->default('good');
            
            // 4. Finansial & Inventaris
            $table->double('price', 12, 2);                      // Harga jual aktual toko
            $table->double('original_price', 12, 2)->nullable(); // Harga baru/ritel pembanding diskon
            $table->integer('weight_grams')->default(1000);      // Berat kotor dalam gram untuk ongkir kurir
            $table->integer('stock')->default(1);                // Jumlah stok fisik tersedia
            
            // 5. Konten Deskripsi & Status
            $table->text('description');                         // Detail spesifikasi & catatan minus barang
            $table->boolean('is_active')->default(true);         // Toggle visibilitas produk di katalog
            $table->unsignedBigInteger('vendor_id')->nullable()->default(null); // ID vendor titip jual jika ada
            
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
```

#### Langkah 2: Migrasi Tabel `product_images`
Lokasi file: `app/Modules/Catalog/Database/Migrations/2026_01_01_000022_create_product_images_table.php`

```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('product_images', function (Blueprint $table) {
            $table->id();
            // Terhubung ke tabel products. Jika produk dihapus, seluruh fotonya terhapus otomatis.
            $table->foreignId('product_id')->constrained('products')->onDelete('cascade');
            $table->string('image_path');               // Menyimpan path lokal atau link CDN
            $table->boolean('is_primary')->default(false); // Penanda thumbnail produk
            $table->integer('order_index')->default(0);    // Urutan tampilan gambar di galeri slider
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('product_images');
    }
};
```

---

### 5.2 Implementasi Model Eloquent (`Product.php` & `ProductImage.php`)

Model Eloquent menghubungkan database dengan logika aplikasi, menyediakan casting tipe data, relasi, dan accessor presentasi.

#### Model `Product.php`
Lokasi file: `app/Modules/Catalog/Models/Product.php`

```php
<?php

namespace App\Modules\Catalog\Models;

use App\Modules\Cart\Models\CartItem;
use App\Modules\Order\Models\OrderItem;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Str;

class Product extends Model
{
    use HasFactory;

    // Atribut yang dapat diisi secara massal (mass-assignment)
    protected $fillable = [
        'category_id',
        'name',
        'slug',
        'sku',
        'condition',
        'price',
        'original_price',
        'weight_grams',
        'stock',
        'description',
        'is_active',
        'vendor_id',
    ];

    // Konversi tipe data otomatis untuk menjamin konsistensi
    protected $casts = [
        'price' => 'float',
        'original_price' => 'float',
        'weight_grams' => 'integer',
        'stock' => 'integer',
        'is_active' => 'boolean',
    ];

    // Boot method untuk generate slug unik otomatis jika tidak diisi manual
    protected static function boot()
    {
        parent::boot();
        static::creating(function ($product) {
            if (empty($product->slug)) {
                $product->slug = Str::slug($product->name) . '-' . Str::lower(Str::random(5));
            }
        });
    }

    // Relasi Kategori
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    // Seluruh gambar produk terurut berdasarkan order_index
    public function images(): HasMany
    {
        return $this->hasMany(ProductImage::class)->orderBy('order_index');
    }

    // Gambar utama menggunakan fitur canggih ofMany
    public function primaryImage(): HasOne
    {
        return $this->hasOne(ProductImage::class)->ofMany([
            'is_primary' => 'max',
            'order_index' => 'min',
            'id' => 'min',
        ]);
    }

    // Relasi keranjang dan pesanan
    public function cartItems(): HasMany
    {
        return $this->hasMany(CartItem::class);
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    // Accessor: Badge kondisi produk untuk tampilan UI
    public function getConditionBadgeAttribute(): array
    {
        return match ($this->condition) {
            'new' => ['label' => 'Baru', 'color' => 'bg-[#EDF3EC] text-[#26542A] border-[#D1E2CF]'],
            'like_new' => ['label' => 'Seperti Baru', 'color' => 'bg-[#E1F3FE] text-[#17547D] border-[#C2E4FC]'],
            'good' => ['label' => 'Bagus', 'color' => 'bg-[#FBF3DB] text-[#785100] border-[#F5E5B5]'],
            'fair' => ['label' => 'Cukup', 'color' => 'bg-[#F4F4F5] text-[#3F3F46] border-[#E4E4E7]'],
            default => ['label' => ucfirst($this->condition), 'color' => 'bg-[#F4F4F5] text-[#3F3F46] border-[#E4E4E7]'],
        };
    }

    // Accessor format mata uang Rupiah
    public function getFormattedPriceAttribute(): string
    {
        return 'Rp ' . number_format($this->price, 0, ',', '.');
    }

    public function getFormattedOriginalPriceAttribute(): ?string
    {
        return $this->original_price ? 'Rp ' . number_format($this->original_price, 0, ',', '.') : null;
    }
}
```

---

### 5.3 Manajemen Penyimpanan Multi-Gambar (Local vs CDN)

Model `ProductImage` dirancang fleksibel untuk mendukung gambar lokal yang diunggah admin ke storage disk publik maupun gambar yang menggunakan URL CDN langsung (seperti Unsplash atau Cloudinary).

#### Model `ProductImage.php`
Lokasi file: `app/Modules/Catalog/Models/ProductImage.php`

```php
<?php

namespace App\Modules\Catalog\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductImage extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_id',
        'image_path',
        'is_primary',
        'order_index',
    ];

    protected $casts = [
        'is_primary' => 'boolean',
        'order_index' => 'integer',
    ];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    // Accessor pintar: Menghasilkan URL gambar valid secara dinamis
    public function getUrlAttribute(): string
    {
        // 1. Jika path berawalan http:// atau https://, gunakan langsung (CDN)
        if (str_starts_with($this->image_path, 'http://') || str_starts_with($this->image_path, 'https://')) {
            return $this->image_path;
        }

        // 2. Jika path lokal (misal: 'products/xyz.jpg'), buat URL aset storage publik
        return asset('storage/' . ltrim($this->image_path, '/'));
    }
}
```

---

### 5.4 Controller Admin & Validasi Input (`AdminProductController.php`)

Untuk mengelola produk dari panel kontrol admin, dibuat controller `AdminProductController` (`app/Modules/Admin/Controllers/AdminProductController.php:14-156`).

Contoh penanganan proses penyimpanan produk baru beserta upload gambar:
```php
// app/Modules/Admin/Controllers/AdminProductController.php:37-86
public function store(Request $request): RedirectResponse
{
    // 1. Validasi Input Form
    $validated = $request->validate([
        'category_id' => 'required|exists:categories,id',
        'name' => 'required|string|max:255',
        'sku' => 'required|string|max:100|unique:products,sku',
        'condition' => 'required|in:new,like_new,good,fair',
        'price' => 'required|numeric|min:0',
        'original_price' => 'nullable|numeric|min:0',
        'stock' => 'required|integer|min:0',
        'weight_grams' => 'required|integer|min:1',
        'description' => 'required|string',
        'is_active' => 'nullable|boolean',
        'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        'image_url' => 'nullable|url',
    ]);

    // 2. Buat Record Produk
    $product = Product::create([
        'category_id' => $validated['category_id'],
        'name' => $validated['name'],
        'sku' => $validated['sku'],
        'condition' => $validated['condition'],
        'price' => $validated['price'],
        'original_price' => $validated['original_price'] ?? null,
        'stock' => $validated['stock'],
        'weight_grams' => $validated['weight_grams'],
        'description' => $validated['description'],
        'is_active' => $request->boolean('is_active', true),
    ]);

    // 3. Simpan Gambar Produk
    if ($request->hasFile('image')) {
        $path = $request->file('image')->store('products', 'public');
        ProductImage::create([
            'product_id' => $product->id,
            'image_path' => $path,
            'is_primary' => true,
            'order_index' => 0,
        ]);
    } elseif (!empty($validated['image_url'])) {
        ProductImage::create([
            'product_id' => $product->id,
            'image_path' => $validated['image_url'],
            'is_primary' => true,
            'order_index' => 0,
        ]);
    }

    return redirect()->route('admin.products.index')
        ->with('success', "Produk '{$product->name}' berhasil ditambahkan!");
}
```

---

### 5.5 Database Seeding untuk Data Realistis

File `database/seeders/DatabaseSeeder.php:101-257` menyediakan blueprint data awal yang mencakup item nyata dengan variasi kondisi kurasi:

```php
// Cuplikan database/seeders/DatabaseSeeder.php:101-132
$productsData = [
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
    // Item kategori lainnya: Tas Fjallraven Kanken, Coach Vintage, Jam Seiko 5, Apple Watch, Sony WH-1000XM4, Levi's Type III Trucker Jacket
];
```

Eksekusi seeder ini ke database:
```bash
php artisan db:seed
```

---

## BAB 6: Indeks Lengkap Kode, Kelas, Fungsi & Nomor Baris

Bab ini memetakan seluruh file PHP dalam codebase Reloo secara akurat, mencakup lokasi direktori, nama kelas, nama method/fungsi, tingkat visibilitas, nomor baris awal hingga akhir, dan ringkasan fungsionalitas teknisnya.

### 6.1 Provider & Middleware

| File Path | Class Name | Function / Method | Visibilitas | Line Range | Deskripsi Teknis |
| :--- | :--- | :--- | :--- | :--- | :--- |
| `app/Providers/ModuleServiceProvider.php` | `ModuleServiceProvider` | `register()` | `public` | 15-18 | Registrasi service container modul. |
| `app/Providers/ModuleServiceProvider.php` | `ModuleServiceProvider` | `boot()` | `public` | 23-64 | Men-scan `app/Modules/*`, memuat routes `web.php` & `api.php`, view namespace, dan migration. |
| `app/Providers/AppServiceProvider.php` | `AppServiceProvider` | `register()` | `public` | 12-15 | Registrasi global provider bawaan Laravel. |
| `app/Providers/AppServiceProvider.php` | `AppServiceProvider` | `boot()` | `public` | 20-23 | Inisialisasi konfigurasi runtime global aplikasi. |
| `app/Http/Middleware/IsAdmin.php` | `IsAdmin` | `handle()` | `public` | 14-24 | Memeriksa apakah user sedang login dan memiliki status `isAdmin()`. Jika tidak, return 403 JSON atau redirect login. |
| `bootstrap/app.php` | - | Closure config | - | 9-30 | Konfigurasi routing aplikasi, alias middleware `'admin'`, exception render JSON, dan whitelist pengecualian CSRF token. |

---

### 6.2 Model-Model Eloquent

| File Path | Class Name | Function / Method | Visibilitas | Line Range | Deskripsi Teknis |
| :--- | :--- | :--- | :--- | :--- | :--- |
| `app/Models/User.php` | `User` | `isAdmin()` | `public` | 35-38 | Mengembalikan boolean `true` jika kolom `role === 'admin'`. |
| `app/Models/User.php` | `User` | `addresses()` | `public` | 40-43 | Relasi `hasMany` ke model `UserAddress`. |
| `app/Models/User.php` | `User` | `orders()` | `public` | 45-48 | Relasi `hasMany` ke model transaksi `Order`. |
| `app/Models/User.php` | `User` | `cartItems()` | `public` | 50-53 | Relasi `hasMany` ke model `CartItem`. |
| `app/Modules/Auth/Models/UserAddress.php` | `UserAddress` | `user()` | `public` | 30-33 | Relasi `belongsTo` ke model `User`. |
| `app/Modules/Catalog/Models/Category.php` | `Category` | `boot()` | `protected static` | 26-34 | Auto-generate slug dari nama kategori pada event `creating`. |
| `app/Modules/Catalog/Models/Category.php` | `Category` | `products()` | `public` | 36-39 | Relasi `hasMany` ke model `Product`. |
| `app/Modules/Catalog/Models/Product.php` | `Product` | `boot()` | `protected static` | 41-49 | Auto-generate slug unik (`slug-random`) pada event `creating`. |
| `app/Modules/Catalog/Models/Product.php` | `Product` | `category()` | `public` | 51-54 | Relasi `belongsTo` ke `Category`. |
| `app/Modules/Catalog/Models/Product.php` | `Product` | `images()` | `public` | 56-59 | Relasi `hasMany` ke `ProductImage` diurutkan `order_index`. |
| `app/Modules/Catalog/Models/Product.php` | `Product` | `primaryImage()` | `public` | 61-68 | Relasi `hasOne` `ofMany` untuk mengambil foto utama terbaik. |
| `app/Modules/Catalog/Models/Product.php` | `Product` | `cartItems()` | `public` | 70-73 | Relasi `hasMany` ke `CartItem`. |
| `app/Modules/Catalog/Models/Product.php` | `Product` | `orderItems()` | `public` | 75-78 | Relasi `hasMany` ke `OrderItem`. |
| `app/Modules/Catalog/Models/Product.php` | `Product` | `getConditionBadgeAttribute()` | `public` | 80-89 | Accessor pemeta kondisi kurasi barang ke label & Tailwind CSS. |
| `app/Modules/Catalog/Models/Product.php` | `Product` | `getFormattedPriceAttribute()` | `public` | 91-94 | Accessor format harga mata uang `Rp X.XXX.XXX`. |
| `app/Modules/Catalog/Models/Product.php` | `Product` | `getFormattedOriginalPriceAttribute()`| `public` | 96-99 | Accessor format harga asli pembanding diskon. |
| `app/Modules/Catalog/Models/ProductImage.php` | `ProductImage` | `product()` | `public` | 25-28 | Relasi `belongsTo` ke `Product`. |
| `app/Modules/Catalog/Models/ProductImage.php` | `ProductImage` | `getUrlAttribute()` | `public` | 30-37 | Accessor URL gambar (deteksi otomatis link CDN vs storage lokal). |
| `app/Modules/Cart/Models/CartItem.php` | `CartItem` | `user()` | `public` | 26-29 | Relasi `belongsTo` ke `User`. |
| `app/Modules/Cart/Models/CartItem.php` | `CartItem` | `product()` | `public` | 31-34 | Relasi `belongsTo` ke `Product`. |
| `app/Modules/Cart/Models/CartItem.php` | `CartItem` | `getSubtotalAttribute()` | `public` | 36-39 | Accessor subtotal baris keranjang (`price * quantity`). |
| `app/Modules/Cart/Models/CartItem.php` | `CartItem` | `getTotalWeightGramsAttribute()`| `public` | 41-44 | Accessor total berat baris keranjang (`weight * quantity`). |
| `app/Modules/Order/Models/Order.php` | `Order` | `user()` | `public` | 35-38 | Relasi `belongsTo` ke `User` pembuat pesanan. |
| `app/Modules/Order/Models/Order.php` | `Order` | `items()` | `public` | 40-43 | Relasi `hasMany` ke `OrderItem`. |
| `app/Modules/Order/Models/Order.php` | `Order` | `shipment()` | `public` | 45-48 | Relasi `hasOne` ke `OrderShipment`. |
| `app/Modules/Order/Models/Order.php` | `Order` | `payment()` | `public` | 50-53 | Relasi `hasOne` ke `OrderPayment`. |
| `app/Modules/Order/Models/Order.php` | `Order` | `getStatusBadgeAttribute()` | `public` | 55-66 | Accessor status pesanan ke label Bahasa Indonesia & warna badge. |
| `app/Modules/Order/Models/Order.php` | `Order` | `getFormattedGrandTotalAttribute()`| `public` | 68-71 | Accessor format `grand_total` ke format Rupiah. |
| `app/Modules/Order/Models/OrderItem.php` | `OrderItem` | `order()` | `public` | 31-34 | Relasi `belongsTo` ke `Order`. |
| `app/Modules/Order/Models/OrderItem.php` | `OrderItem` | `product()` | `public` | 36-39 | Relasi `belongsTo` ke `Product`. |
| `app/Modules/Order/Models/OrderItem.php` | `OrderItem` | `getFormattedPriceAttribute()` | `public` | 41-44 | Accessor format harga item ke Rupiah. |
| `app/Modules/Order/Models/OrderItem.php` | `OrderItem` | `getFormattedSubtotalAttribute()`| `public` | 46-49 | Accessor format subtotal item ke Rupiah. |
| `app/Modules/Order/Models/OrderShipment.php` | `OrderShipment` | `order()` | `public` | 42-45 | Relasi `belongsTo` ke `Order`. |
| `app/Modules/Order/Models/OrderShipment.php` | `OrderShipment` | `getCourierNameAttribute()` | `public` | 47-56 | Accessor nama lengkap kurir dari kode (`jne`, `sicepat`, dll). |
| `app/Modules/Order/Models/OrderPayment.php` | `OrderPayment` | `order()` | `public` | 29-32 | Relasi `belongsTo` ke `Order`. |
| `app/Modules/Order/Models/OrderPayment.php` | `OrderPayment` | `getPaymentStatusBadgeAttribute()`| `public` | 34-44 | Accessor status pembayaran ke label & warna badge. |
| `app/Modules/Order/Models/OrderPayment.php` | `OrderPayment` | `getPaymentProofUrlAttribute()`| `public` | 46-57 | Accessor URL gambar bukti transfer yang diunggah. |

---

### 6.3 Controller Aplikasi

| File Path | Class Name | Function / Method | Visibilitas | Line Range | Deskripsi Teknis |
| :--- | :--- | :--- | :--- | :--- | :--- |
| `app/Modules/Auth/Controllers/LoginController.php` | `LoginController` | `showLoginForm()` | `public` | 17-20 | Menampilkan form login (`auth::login`). |
| `app/Modules/Auth/Controllers/LoginController.php` | `LoginController` | `login()` | `public` | 22-69 | Autentikasi user, rate limiting 5x, regenerasi sesi, & cart merge. |
| `app/Modules/Auth/Controllers/LoginController.php` | `LoginController` | `logout()` | `public` | 71-78 | Logout akun dan invalidasi sesi. |
| `app/Modules/Auth/Controllers/RegisterController.php` | `RegisterController` | `showRegistrationForm()` | `public` | 16-19 | Menampilkan form registrasi akun (`auth::register`). |
| `app/Modules/Auth/Controllers/RegisterController.php` | `RegisterController` | `register()` | `public` | 21-53 | Registrasi akun baru, auto login, & merge guest cart. |
| `app/Modules/Auth/Controllers/ProfileController.php` | `ProfileController` | `show()` | `public` | 15-22 | Menampilkan halaman profil & daftar alamat (`auth::profile`). |
| `app/Modules/Auth/Controllers/ProfileController.php` | `ProfileController` | `update()` | `public` | 24-49 | Update nama, telepon, dan ganti password terverifikasi. |
| `app/Modules/Auth/Controllers/ProfileController.php` | `ProfileController` | `storeAddress()` | `public` | 51-89 | Simpan alamat baru dan set status default. |
| `app/Modules/Auth/Controllers/ProfileController.php` | `ProfileController` | `deleteAddress()` | `public` | 91-105 | Hapus alamat dan re-assign default jika perlu. |
| `app/Modules/Admin/Controllers/DashboardController.php` | `DashboardController` | `index()` | `public` | 13-36 | Metrik omset, total order, produk aktif, & order terbaru. |
| `app/Modules/Admin/Controllers/AdminProductController.php` | `AdminProductController` | `index()` | `public` | 16-29 | Daftar produk berpaginasi dengan filter search name/SKU. |
| `app/Modules/Admin/Controllers/AdminProductController.php` | `AdminProductController` | `create()` | `public` | 31-35 | Menampilkan form tambah produk baru. |
| `app/Modules/Admin/Controllers/AdminProductController.php` | `AdminProductController` | `store()` | `public` | 37-86 | Validasi dan simpan produk baru beserta upload gambar. |
| `app/Modules/Admin/Controllers/AdminProductController.php` | `AdminProductController` | `edit()` | `public` | 88-94 | Form edit data dan foto produk. |
| `app/Modules/Admin/Controllers/AdminProductController.php` | `AdminProductController` | `update()` | `public` | 96-147 | Update data produk & tambah gambar tambahan. |
| `app/Modules/Admin/Controllers/AdminProductController.php` | `AdminProductController` | `destroy()` | `public` | 149-155 | Hapus produk dari database (soft/hard kaskade). |
| `app/Modules/Admin/Controllers/AdminCategoryController.php` | `AdminCategoryController` | `index()` | `public` | 14-18 | Daftar kategori dengan hitungan produk terhubung. |
| `app/Modules/Admin/Controllers/AdminCategoryController.php` | `AdminCategoryController` | `store()` | `public` | 20-41 | Simpan kategori baru dengan slug otomatis. |
| `app/Modules/Admin/Controllers/AdminCategoryController.php` | `AdminCategoryController` | `update()` | `public` | 43-62 | Update nama, deskripsi, dan status aktif kategori. |
| `app/Modules/Admin/Controllers/AdminCategoryController.php` | `AdminCategoryController` | `destroy()` | `public` | 64-75 | Hapus kategori (dicegah bila masih memiliki produk). |
| `app/Modules/Admin/Controllers/AdminOrderController.php` | `AdminOrderController` | `index()` | `public` | 14-30 | Daftar seluruh pesanan masuk dengan filter status. |
| `app/Modules/Admin/Controllers/AdminOrderController.php` | `AdminOrderController` | `show()` | `public` | 32-36 | Detail pesanan, bukti transfer, dan kontrol fulfillment. |
| `app/Modules/Admin/Controllers/AdminOrderController.php` | `AdminOrderController` | `verifyPayment()` | `public` | 38-52 | Verifikasi pembayaran manual -> status `processing`. |
| `app/Modules/Admin/Controllers/AdminOrderController.php` | `AdminOrderController` | `updateShipment()` | `public` | 54-77 | Input nomor resi pengiriman manual -> status `shipped`. |
| `app/Modules/Admin/Controllers/AdminOrderController.php` | `AdminOrderController` | `cancelOrder()` | `public` | 79-98 | Batalkan pesanan dan kembalikan stok fisik produk. |
| `app/Modules/Catalog/Controllers/HomeController.php` | `HomeController` | `index()` | `public` | 12-38 | Halaman muka (beranda) toko & spotlight product. |
| `app/Modules/Catalog/Controllers/ProductController.php` | `ProductController` | `index()` | `public` | 13-66 | Halaman katalog produk dengan filter lengkap & sort. |
| `app/Modules/Catalog/Controllers/ProductController.php` | `ProductController` | `show()` | `public` | 68-84 | Halaman PDP (Product Detail Page) & produk serupa. |
| `app/Modules/Cart/Controllers/CartController.php` | `CartController` | `index()` | `public` | 17-26 | Menampilkan isi keranjang belanja dan total harga. |
| `app/Modules/Cart/Controllers/CartController.php` | `CartController` | `add()` | `public` | 28-46 | Tambah produk ke cart (mendukung flag `buy_now`). |
| `app/Modules/Cart/Controllers/CartController.php` | `CartController` | `update()` | `public` | 48-59 | Update kuantitas barang di keranjang belanja. |
| `app/Modules/Cart/Controllers/CartController.php` | `CartController` | `destroy()` | `public` | 61-68 | Hapus satu baris item dari keranjang. |
| `app/Modules/Cart/Controllers/CartController.php` | `CartController` | `clear()` | `public` | 70-77 | Kosongkan seluruh item dalam keranjang belanja. |
| `app/Modules/Checkout/Controllers/CheckoutController.php` | `CheckoutController` | `index()` | `public` | 31-45 | Halaman checkout dengan list alamat & opsi kurir. |
| `app/Modules/Checkout/Controllers/CheckoutController.php` | `CheckoutController` | `process()` | `public` | 47-177 | Eksekusi checkout atomik: lock stok, order, payment & QRIS. |
| `app/Modules/Order/Controllers/OrderController.php` | `OrderController` | `index()` | `public` | 13-26 | Riwayat pesanan milik pelanggan yang sedang login. |
| `app/Modules/Order/Controllers/OrderController.php` | `OrderController` | `show()` | `public` | 28-40 | Rincian pesanan & pelacakan status dengan proteksi akses. |
| `app/Modules/Order/Controllers/OrderController.php` | `OrderController` | `invoice()` | `public` | 42-53 | Tampilan invoice cetak ramah printer (thermal/A4). |
| `app/Modules/Payment/Controllers/PaymentController.php` | `PaymentController` | `pay()` | `public` | 20-47 | Tampilan pembayaran, generate QRIS, instruksi transfer. |
| `app/Modules/Payment/Controllers/PaymentController.php` | `PaymentController` | `checkStatus()` | `public` | 49-88 | Endpoint polling status pembayaran untuk frontend. |
| `app/Modules/Payment/Controllers/PaymentController.php` | `PaymentController` | `uploadProof()` | `public` | 90-118 | Unggah file bukti transfer bank (maksimal 2MB). |
| `app/Modules/Payment/Controllers/QrislyWebhookController.php` | `QrislyWebhookController` | `handle()` | `public` | 13-58 | Handler webhook Qrisly: update status `paid` / restok `expired`. |
| `app/Modules/Payment/Controllers/MidtransWebhookController.php` | `MidtransWebhookController`| `handle()` | `public` | 18-97 | Handler webhook Midtrans: verifikasi signature & update state. |
| `app/Modules/Shipping/Controllers/AdminShippingController.php` | `AdminShippingController` | `storeOrder()` | `public` | 24-51 | Buat delivery order ke API Komerce. |
| `app/Modules/Shipping/Controllers/AdminShippingController.php` | `AdminShippingController` | `requestPickup()` | `public` | 56-103 | Jadwalkan penjemputan paket kurir via Komerce. |
| `app/Modules/Shipping/Controllers/AdminShippingController.php` | `AdminShippingController` | `printLabel()` | `public` | 108-136 | Stream PDF label pengiriman thermal 10x10cm Komerce. |
| `app/Modules/Shipping/Controllers/AdminShippingController.php` | `AdminShippingController` | `cancel()` | `public` | 141-168 | Batalkan delivery order di sistem Komerce. |
| `app/Modules/Shipping/Controllers/AdminShippingController.php` | `AdminShippingController` | `track()` | `public` | 173-203 | Lacak posisi waybill pengiriman kurir. |
| `app/Modules/Shipping/Controllers/ShippingApiController.php` | `ShippingApiController` | `destinations()` | `public` | 19-60 | Endpoint autocomplete pencarian destinasi domestik. |
| `app/Modules/Shipping/Controllers/ShippingApiController.php` | `ShippingApiController` | `calculate()` | `public` | 65-111 | Endpoint hitung ongkir live kurir (JNE/SiCepat/J&T). |
| `app/Modules/Shipping/Controllers/ShippingApiController.php` | `ShippingApiController` | `track()` | `public` | 116-135 | Endpoint cek resi publik. |
| `app/Modules/Shipping/Controllers/ShippingDeliveryWebhookController.php` | `ShippingDeliveryWebhookController` | `handle()` | `public` | 16-127 | Handler webhook Komerce: sinkronisasi status pengiriman. |

---

### 6.4 Service Layer

| File Path | Class Name | Function / Method | Visibilitas | Line Range | Deskripsi Teknis |
| :--- | :--- | :--- | :--- | :--- | :--- |
| `app/Modules/Cart/Services/CartService.php` | `CartService` | `getCartItems()` | `public` | 15-28 | Mengambil daftar cart item pengguna login / guest. |
| `app/Modules/Cart/Services/CartService.php` | `CartService` | `addItem()` | `public` | 33-76 | Tambah item ke cart dengan validasi stok ketat. |
| `app/Modules/Cart/Services/CartService.php` | `CartService` | `updateQuantity()` | `public` | 81-105 | Ubah kuantitas atau hapus bila kuantitas 0. |
| `app/Modules/Cart/Services/CartService.php` | `CartService` | `removeItem()` | `public` | 110-120 | Hapus satu baris item keranjang. |
| `app/Modules/Cart/Services/CartService.php` | `CartService` | `clearCart()` | `public` | 125-137 | Mengosongkan seluruh keranjang belanja. |
| `app/Modules/Cart/Services/CartService.php` | `CartService` | `mergeGuestCartToUser()` | `public` | 142-165 | Gabungkan isi cart tamu ke cart user saat login. |
| `app/Modules/Cart/Services/CartService.php` | `CartService` | `calculateTotals()` | `public` | 170-189 | Hitung total harga, total berat gram, & total item. |
| `app/Modules/Checkout/Services/ShippingCostCalculator.php` | `ShippingCostCalculator` | `calculate()` | `public` | 42-95 | Hitung ongkir kurir spesifik (live API / fallback). |
| `app/Modules/Checkout/Services/ShippingCostCalculator.php` | `ShippingCostCalculator` | `getAvailableCouriers()`| `public` | 100-142 | Ambil daftar opsi kurir yang tersedia. |
| `app/Modules/Payment/Services/QrislyService.php` | `QrislyService` | `client()` | `protected` | 33-46 | Konfigurasi HTTP client dengan Header API-Key & SSL. |
| `app/Modules/Payment/Services/QrislyService.php` | `QrislyService` | `generateQris()` | `public` | 54-107 | Request Dynamic QRIS ke server Qrisly Sandbox. |
| `app/Modules/Payment/Services/QrislyService.php` | `QrislyService` | `checkStatus()` | `public` | 112-127 | Cek status transaksi via API Qrisly by `history_id`. |
| `app/Modules/Payment/Services/QrislyService.php` | `QrislyService` | `getQrImageUrl()` | `public` | 132-135 | Generate URL gambar barcode QR via QuickChart. |
| `app/Modules/Payment/Services/MidtransService.php` | `MidtransService` | `createSnapTransaction()`| `public` | 41-107 | Inisiasi Snap Token transaksi Midtrans. |
| `app/Modules/Payment/Services/MidtransService.php` | `MidtransService` | `verifySignature()` | `public` | 112-116 | Validasi keaslian signature webhook Midtrans SHA-512. |
| `app/Modules/Shipping/Services/RajaOngkirShippingCostService.php` | `RajaOngkirShippingCostService` | `searchDestinations()` | `public` | 30-73 | Cari destinasi kecamatan/kota dengan cache 24 jam. |
| `app/Modules/Shipping/Services/RajaOngkirShippingCostService.php` | `RajaOngkirShippingCostService` | `calculateDomesticCost()`| `public` | 80-165 | Hitung tarif domestik real-time via API RajaOngkir. |
| `app/Modules/Shipping/Services/RajaOngkirShippingCostService.php` | `RajaOngkirShippingCostService` | `calculateAllCouriers()` | `public` | 170-220 | Hitung tarif semua kurir (JNE, SiCepat, J&T). |
| `app/Modules/Shipping/Services/RajaOngkirShippingCostService.php` | `RajaOngkirShippingCostService` | `trackWaybill()` | `public` | 225-285 | Pelacakan status nomor resi kurir. |
| `app/Modules/Shipping/Services/KomerceDeliveryOrderService.php` | `KomerceDeliveryOrderService` | `storeOrder()` | `public` | 94-167 | Kirim order pengiriman ke Komerce. |
| `app/Modules/Shipping/Services/KomerceDeliveryOrderService.php` | `KomerceDeliveryOrderService` | `requestPickup()` | `public` | 172-207 | Minta penjemputan paket oleh kurir Komerce. |
| `app/Modules/Shipping/Services/KomerceDeliveryOrderService.php` | `KomerceDeliveryOrderService` | `printLabel()` | `public` | 212-240 | Request thermal PDF shipping label format Base64. |
| `app/Modules/Shipping/Services/KomerceDeliveryOrderService.php` | `KomerceDeliveryOrderService` | `cancelOrder()` | `public` | 245-270 | Batalkan order fulfillment di Komerce. |

---

### 6.5 Form Request Validation

| File Path | Class Name | Function / Method | Visibilitas | Line Range | Deskripsi Teknis |
| :--- | :--- | :--- | :--- | :--- | :--- |
| `app/Modules/Checkout/Requests/CheckoutProcessRequest.php` | `CheckoutProcessRequest` | `authorize()` | `public` | 9-12 | Memeriksa user telah terotentikasi (`auth()->check()`). |
| `app/Modules/Checkout/Requests/CheckoutProcessRequest.php` | `CheckoutProcessRequest` | `rules()` | `public` | 14-31 | Aturan validasi input checkout: kelengkapan alamat, pemilihan kurir, dan metode pembayaran. |

---

## BAB 7: Konfigurasi Environment, Variabel `.env` & Integrasi API

Seluruh integrasi pihak ketiga dikonfigurasikan secara terpusat melalui file `config/services.php` dan file environment `.env`.

### 7.1 Variabel Inti Aplikasi & Database
```env
APP_NAME="Reloo"
APP_ENV=local
APP_KEY=base64:XxxxxXxxxxXxxxx...
APP_DEBUG=true
APP_TIMEZONE="Asia/Jakarta"
APP_URL=http://localhost:8000
APP_LOCALE=id
APP_FALLBACK_LOCALE=en

# Koneksi Database Utama (SQLite Default)
DB_CONNECTION=sqlite
DB_DATABASE=database/database.sqlite

# Session & Cache Driver
SESSION_DRIVER=database
SESSION_LIFETIME=120
CACHE_STORE=database
QUEUE_CONNECTION=database
```

---

### 7.2 Integrasi RajaOngkir Qrisly Sandbox
Digunakan untuk menerbitkan QRIS Dinamis nasional secara real-time.
- **Konfigurasi File**: `config/services.php:38-44`
- **Variabel `.env`**:
  ```env
  QRISLY_API_KEY="9vBjwpmb248f87abf1ac249e1DPKzgY5"
  QRISLY_QRIS_ID=1277
  QRISLY_ENV="sandbox"
  QRISLY_VERIFY_SSL=false
  QRISLY_MERCHANT_NAME="Reloo Marketplace"
  ```
- **Base URL Sandbox**: `https://api-sandbox.collaborator.komerce.id/user`
- **Base URL Production**: `https://api.collaborator.komerce.id/user`
- **Endpoint Utama**:
  - POST `/api/v1/qrisly/generate-qris` (Generate string barcode EMVCo dan `history_id`)
  - GET `/api/v1/qrisly/payment-status/{history_id}` (Cek status lunas transaksi)

---

### 7.3 Integrasi RajaOngkir Domestic Shipping API
Digunakan untuk pencarian wilayah tujuan dan kalkulasi tarif ongkir antar kecamatan se-Indonesia.
- **Konfigurasi File**: `config/services.php:46-52`
- **Variabel `.env`**:
  ```env
  RAJAONGKIR_API_KEY="MDbaQJym248f87abf1ac249e3qdXbx5I"
  RAJAONGKIR_BASE_URL="https://rajaongkir.komerce.id/api/v1"
  RAJAONGKIR_DEFAULT_ORIGIN_ID=17473
  RAJAONGKIR_TIMEOUT=10
  RAJAONGKIR_VERIFY_SSL=false
  ```
- **Origin Default**: `17473` (Kecamatan Grogol Petamburan, Jakarta Barat — Gudang Distribusi Reloo).
- **Endpoint Utama**:
  - GET `/destination/domestic-destination?search={keyword}&limit={limit}` (Pencarian wilayah)
  - POST `/calculate/domestic-cost` (Kalkulasi tarif kurir JNE, SiCepat, J&T)
  - POST `/track/waybill` (Pelacakan status resi)

---

### 7.4 Integrasi Komerce Delivery Fulfillment API
Digunakan untuk otomasi pengiriman, pembuatan delivery order, request kurir pickup, dan cetak label thermal.
- **Konfigurasi File**: `config/services.php:54-66`
- **Variabel `.env`**:
  ```env
  KOMERCE_DELIVERY_API_KEY="MDbaQJym248f87abf1ac249e3qdXbx5I"
  KOMERCE_DELIVERY_ENV="sandbox"
  KOMERCE_DELIVERY_BASE_URL="https://api-sandbox.collaborator.komerce.id"
  KOMERCE_SHIPPER_NAME="Reloo Store"
  KOMERCE_SHIPPER_PHONE="081234567890"
  KOMERCE_SHIPPER_EMAIL="admin@reloo.id"
  KOMERCE_SHIPPER_ADDRESS="Jl. Reloo Central Hub No. 1, Jakarta"
  KOMERCE_SHIPPER_DESTINATION_ID=17473
  KOMERCE_ORIGIN_PIN_POINT="-6.175392, 106.827153"
  ```
- **Endpoint Utama**:
  - POST `/order/api/v1/orders/store` (Buat pesanan pengiriman baru)
  - POST `/order/api/v1/pickup/request` (Jadwalkan pickup kurir)
  - POST `/order/api/v1/orders/print-label` (Generate label cetak thermal Base64 PDF)
  - PUT `/order/api/v1/orders/cancel` (Batalkan pengiriman)

---

### 7.5 Integrasi Midtrans Snap API
Digunakan sebagai payment gateway agregator cadangan.
- **Variabel `.env`**:
  ```env
  MIDTRANS_SERVER_KEY="SB-Mid-server-DemoKey12345"
  MIDTRANS_CLIENT_KEY="SB-Mid-client-DemoKey12345"
  MIDTRANS_IS_PRODUCTION=false
  ```
- **Base URL Sandbox**: `https://app.sandbox.midtrans.com/snap/v1`
- **Base URL Production**: `https://app.midtrans.com/snap/v1`

---

## BAB 8: Panduan Eksekusi, Seeding & Pengujian Otomatis

### 8.1 Setup Awal & Kompilasi Asset

Untuk menjalankan aplikasi Reloo dari kondisi awal (fresh install):

```bash
# 1. Pastikan dependensi PHP terpasang
composer install

# 2. Siapkan file environment jika belum ada
cp .env.example .env

# 3. Generate kunci enkripsi aplikasi
php artisan key:generate

# 4. Buat file database SQLite jika belum tersedia
touch database/database.sqlite

# 5. Pasang dependensi JavaScript & kompilasi asset Tailwind v4
npm install
npm run build
```

Untuk menjalankan development server secara bersamaan:
```bash
# Menjalankan server Laravel
php artisan serve

# Menjalankan Vite live reloading (di terminal terpisah)
npm run dev
```

---

### 8.2 Eksekusi Database Migration & Seeders

Jalankan perintah berikut untuk mengeksekusi seluruh tabel (termasuk migrasi di seluruh folder modul HMVC):

```bash
# Jalankan migrasi dan isi data awal default
php artisan migrate:fresh --seed
```

#### Akun Default Hasil Seeding:
1. **Administrator Toko**:
   - **Email**: `admin@reloo.id`
   - **Password**: `password`
   - **Role**: `admin`
   - **Akses**: Panel Kontrol Admin (`/admin`), Dashboard Analitik, Manajemen Produk, Verifikasi Pesanan, Integrasi Komerce.
2. **Pelanggan Demo**:
   - **Email**: `user@reloo.id`
   - **Password**: `password`
   - **Role**: `customer`
   - **Akses**: Belanja, Keranjang, Checkout, Riwayat Pesanan, Alamat Tersimpan.

---

### 8.3 Menjalankan Automated Test Suite (PHPUnit)

Aplikasi Reloo dilengkapi dengan rangkaian automated test suite komprehensif yang menguji seluruh lapisan sistem secara end-to-end tanpa mock dummy palsu.

Jalankan test suite menggunakan Artisan:
```bash
php artisan test
```

#### Rincian Cakupan Pengujian:
1. **`tests/Feature/QrislyAndStorefrontIntegrationTest.php`**:
   - Pengujian integrasi live ke server RajaOngkir Qrisly Sandbox: verifikasi bahwa respon `generateQris()` mengembalikan `history_id` valid, string QRIS diawali `000201...`, dan status transaksi awal berstatus `unpaid`.
   - Pengujian storefront dinamis native: memastikan beranda memuat data riil dari tabel `products` dan `categories` tanpa keberadaan tabel CMS.
2. **`tests/Feature/ShippingIntegrationTest.php`**:
   - Pengujian pencarian destinasi live RajaOngkir (`searchDestinations('Grogol')`).
   - Pengujian kalkulasi ongkir live antar kota (`calculateDomesticCost()`).
   - Pengujian publik API endpoint destinasi, kalkulator ongkir, dan cek resi.
   - Pengujian lifecycle Komerce Delivery fulfillment: pembuatan order, request pickup, unduh label thermal PDF, hingga webhook status logistik.
3. **`tests/Feature/MarketplaceAcceptanceTest.php`**:
   - TC-01: Verifikasi integritas skema database SQLite dan data seed awal.
   - TC-02: Verifikasi registrasi rute modul HMVC via `ModuleServiceProvider`.
   - TC-03: Pengujian siklus belanja lengkap (Katalog -> Add to Cart -> Checkout Atomik -> Pembayaran QRIS).
   - TC-04: Pengujian mitigasi concurrency & row locking saat 2 pembeli berebut stok produk satuan yang sama.
   - TC-05: Pengujian restok otomatis inventaris saat pesanan dibatalkan atau kedaluwarsa.

Seluruh 19 test case dan 270 assertions tereksekusi dengan status **100% Passed**.

---
*Dokumentasi ini disusun secara komprehensif dan akurat berdasarkan struktur kode riil proyek Reloo.*
