# Panduan Presentasi Project: Sistem Manajemen Restoran & Kasir (PesanAja)

Dokumen ini disusun sebagai bahan belajar sebelum presentasi. Isinya mencakup **alur penjelasan presentasi dari awal sampai akhir**, **cara kerja logic tampilan (Routing → Middleware → Controller → View)**, serta **lokasi kode untuk aspek keamanan (SQL Injection, XSS, CSRF, Auth/Role, Session)**.

---

## 1. Mulai dari Mana Saat Presentasi? (Alur Bicara)

Agar audiens/penguji langsung paham, gunakan urutan berikut:

1. **Perkenalan & Masalah yang Diselesaikan (1 menit)**
   - Aplikasi ini adalah **Sistem Manajemen Restoran & Kasir (PesanAja)** berbasis **Laravel (MVC)**.
   - Tujuannya menghubungkan 3 aktor dalam satu alur real-time:
     - **Customer (Pelanggan)**: Pesan menu langsung tanpa login, pilih level pedas/suhu, checkout, melakukan pembayaran, dan pantau status pesanan.
     - **Kasir**: Kelola antrean pesanan masuk, terima pembayaran tunai, buat pesanan langsung di POS (*Point of Sale*), dan cetak struk.
     - **Manajer**: Kelola kategori, menu, akun kasir, pantau dashboard, dan export laporan ke Excel.

2. **Arsitektur Singkat (1 menit)**
   - Menggunakan pola **MVC (Model–View–Controller)** bawaan Laravel:
     - **Routes** (`routes/web.php`) → menentukan URL mana diarahkan ke Controller mana.
     - **Middleware** (`app/Http/Middleware/EnsureRole.php`) → mengecek apakah user sudah login & punya role yang sesuai.
     - **Controller** (`app/Http/Controllers/...`) → memproses request, validasi input, memanggil Model/Service, lalu mengirim data ke View.
     - **Model & Service** (`app/Models/...`, `app/Services/...`) → berinteraksi dengan database via Eloquent ORM.
     - **View** (`resources/views/...`) → merender tampilan HTML menggunakan **Blade** + **Tailwind CSS** + **Alpine.js** (untuk interaktivitas seperti keranjang belanja, modal, dan pencarian).

3. **Demo Aplikasi Berdasarkan Alur Nyata (3–5 menit)**
   - **Langkah 1 (Customer)**: Buka halaman utama (`/`) → pilih kategori / cari menu → masukkan ke keranjang → checkout → simulasi pembayaran → lihat status pesanan.
   - **Langkah 2 (Kasir)**: Login sebagai kasir (`/login`) → lihat antrean masuk (`/kasir`) → ubah status pesanan / terima pembayaran tunai → coba fitur POS (`/kasir/pos`) → cetak struk.
   - **Langkah 3 (Manajer)**: Login sebagai manajer → buka dashboard (`/manajer`) → kelola menu/kategori/kasir → lihat laporan & export Excel (`/manajer/reports`).

4. **Penutup: Keamanan & Kualitas Kode (1–2 menit)**
   - Jelaskan bagaimana aplikasi ini sudah terlindungi dari **SQL Injection**, **XSS**, **CSRF**, **Session Hijacking**, dan **Akses Ilegal (Role-based Access Control)**.

---

## 2. Bagaimana Logic Tampilan Bisa Berfungsi? (Dari URL sampai Muncul di Layar)

Saat user membuka sebuah halaman (misalnya halaman menu `/` atau `/menu`), alurnya berjalan seperti ini:

1. **Routing (`routes/web.php`)**
   - Baris `21`:
     ```php
     Route::get('/', [MenuController::class, 'index'])->name('home');
     ```
   - Artinya: jika ada request `GET /`, Laravel mengarahkannya ke method `index()` di `App\Http\Controllers\Customer\MenuController`.

2. **Middleware (Khusus Halaman Terproteksi)**
   - Untuk halaman Kasir (baris `54`):
     ```php
     Route::middleware(['auth', 'role:kasir'])->prefix('kasir')->name('kasir.')->group(function () { ... });
     ```
   - Untuk halaman Manajer (baris `64`):
     ```php
     Route::middleware(['auth', 'role:manajer'])->prefix('manajer')->name('manajer.')->group(function () { ... });
     ```
   - Jika belum login (`auth`) atau role-nya tidak cocok (`EnsureRole.php`), akses langsung ditolak (`403` atau redirect ke `/login`).

3. **Controller (`app/Http/Controllers/Customer/MenuController.php`)**
   - Method `index(Request $request)` mengambil data dari database:
     - `$categories = Category::orderBy('name')->get();`
     - `$menus = Menu::with('category')->when(...)->get();`
   - Lalu mengembalikan view:
     ```php
     return view('customer.menu', compact('categories', 'menus'));
     ```

4. **View (`resources/views/customer/menu.blade.php`)**
   - Blade menerima variabel `$categories` dan `$menus` dari Controller, lalu menampilkannya dalam HTML.
   - Interaktivitas di sisi client (seperti `cart`, `openMenu(menu)`, `addToCart()`, `sheetOpen`) ditangani oleh **Alpine.js** (`x-data`, `x-show`, `@click`) tanpa perlu reload halaman.

---

## 3. Lokasi Kode untuk Keamanan (SQL Injection, XSS, CSRF, Auth)

Jika penguji bertanya *"Di mana letak pencegahan SQL Injection, XSS, dan keamanan lainnya?"*, kamu bisa langsung menunjuk file dan baris berikut:

### A. Pencegahan SQL Injection
- **Cara kerja**: Aplikasi tidak pernah menggabungkan input user langsung ke string SQL mentah. Semua query menggunakan **Eloquent ORM** yang otomatis memakai **PDO Prepared Statements (Parameter Binding)**.
- **Contoh di kode**:
  - `app/Http/Controllers/Customer/MenuController.php` (baris `17–22`):
    ```php
    $menus = Menu::with('category')
        ->when($request->filled('category'), fn ($q) => $q->where('category_id', $request->integer('category')))
        ->when($request->filled('search'), fn ($q) => $q->where('name', 'like', '%'.$request->string('search').'%'))
    ```
  - Meskipun `$request->string('search')` berasal dari input user, Laravel mengirimkannya sebagai **parameter terpisah** ke database, bukan bagian dari sintaks SQL. Jadi input seperti `' OR 1=1 --` hanya dianggap sebagai teks biasa.

### B. Pencegahan XSS (*Cross-Site Scripting*)
- **Cara kerja**: Di Blade template (`*.blade.php`), setiap output yang dicetak dengan kurung kurawal ganda `{{ ... }}` otomatis di-escape menggunakan `htmlspecialchars()` oleh Laravel. Karakter `<script>` akan diubah menjadi `&lt;script&gt;` sehingga tidak dieksekusi browser.
- **Contoh di kode**:
  - `resources/views/customer/menu.blade.php` (baris `15`, `18`, `34`):
    ```blade
    <li class="break-words">{{ session('error') }}</li>
    <li class="break-words">{{ $error }}</li>
    search: '{{ request('search', '') }}',
    ```

### C. Pencegahan CSRF (*Cross-Site Request Forgery*)
- **Cara kerja**: Setiap method `POST`, `PUT`, `PATCH`, atau `DELETE` di Blade menyertakan token `@csrf`. Laravel memverifikasi token ini di server sebelum memproses request, sehingga request palsu dari situs luar akan ditolak (`419 Page Expired`).

### D. Autentikasi, Session Fixation, & Role-Based Access Control (RBAC)
- **Validasi Input & Login**: `app/Http/Controllers/Auth/AuthController.php` (baris `21–37`):
  - Input divalidasi dengan `$request->validate([...])`.
  - `$request->session()->regenerate();` (baris `34`) mencegah serangan **Session Fixation** setelah user berhasil login.
- **Otorisasi Role**: `app/Http/Middleware/EnsureRole.php` (baris `11–20`):
  - Mengecek `$user->role->value` apakah sesuai dengan role yang diizinkan (`kasir` atau `manajer`), jika tidak langsung `abort(403)`.

---

## 4. Tips Singkat Menjawab Pertanyaan Penguji

- **"Kenapa pakai Laravel + Blade + Alpine.js?"**
  Karena arsitektur MVC-nya rapi, keamanan dasar (SQLi, XSS, CSRF) sudah ditangani secara native oleh framework, dan Alpine.js membuat tampilan interaktif (seperti keranjang kasir/customer) tetap ringan tanpa perlu setup SPA terpisah.
- **"Bagaimana kalau ada 2 kasir/customer memesan menu yang sama bersamaan?"**
  Di sisi backend, proses pembuatan pesanan dan pembayaran dipisahkan ke dalam Service (`app/Services/OrderService.php` dan `app/Services/PaymentService.php`) agar logika bisnis tetap terpusat dan konsisten.
- **"Apakah user biasa bisa mengakses halaman `/manajer`?"**
  Tidak bisa. Route `/manajer` dilindungi oleh middleware `auth` dan `role:manajer` di `routes/web.php` baris `64`, yang diperiksa oleh `EnsureRole.php`.
- **"Apa perbedaan alur Customer, Kasir, dan Manajer?"**
  - **Customer**: Tidak perlu login, langsung pesan dari `/`, checkout, dan pantau status.
  - **Kasir**: Harus login (`role:kasir`), mengelola antrean pesanan masuk (`/kasir`), input pesanan langsung di POS (`/kasir/pos`), dan cetak struk.
  - **Manajer**: Harus login (`role:manajer`), mengelola master data (kategori, menu, akun kasir) dan melihat dashboard serta laporan Excel (`/manajer/reports`).
- **Tips Sikap Saat Ditanya**:
  1. Jika ditanya *"mana kodenya?"*, langsung buka file yang relevan (misal `routes/web.php` untuk alur, `MenuController.php` untuk query/SQLi, `menu.blade.php` untuk XSS).
  2. Jika ada pertanyaan yang belum sempat diimplementasikan, jawab jujur dan jelaskan bagaimana arsitektur saat ini sudah siap untuk dikembangkan ke arah tersebut.

---

## 5. Pemetaan File Kode terhadap Modul 1–7 PBWL

Berikut pemetaan materi umum **PBWL (Pemrograman Berbasis Web Lanjut - Laravel)** Modul 1–7 ke file-file yang sudah ada di project ini *(sesuaikan jika urutan modul di silabus kampusmu sedikit berbeda)*:

| Modul | Topik PBWL | File Kode yang Memenuhi di Project Ini |
| :--- | :--- | :--- |
| **Modul 1** | **Routing & Struktur Dasar Laravel** | `routes/web.php` (routing Customer, Kasir, Manajer, Auth), `bootstrap/app.php` |
| **Modul 2** | **View, Blade Templating & Layouting** | `resources/views/customer/menu.blade.php`, `resources/views/welcome.blade.php`, dan folder `resources/views/` (menggunakan Blade `{{ }}`, `@if`, `@foreach`, komponen `<x-app-layout>`) |
| **Modul 3** | **Controller & Request Handling** | `app/Http/Controllers/Customer/MenuController.php`, `CheckoutController.php`, `app/Http/Controllers/Kasir/PosController.php`, `QueueController.php` |
| **Modul 4** | **Database, Migration & Seeder** | `database/migrations/` (tabel `users`, `categories`, `menus`, `orders`, `order_items`, `payments`), `database/seeders/DatabaseSeeder.php` |
| **Modul 5** | **Model & Eloquent ORM (Relasi)** | `app/Models/User.php`, `Category.php`, `Menu.php`, `Order.php`, `OrderItem.php`, `Payment.php` |
| **Modul 6** | **CRUD & Validasi Input** | `app/Http/Controllers/Manajer/CategoryController.php`, `MenuController.php`, `KasirController.php` (Create, Read, Update, Delete + `$request->validate(...)`) |
| **Modul 7** | **Authentication, Middleware & Keamanan (SQLi, XSS, CSRF)** | `app/Http/Controllers/Auth/AuthController.php`, `PasswordResetController.php`, `app/Http/Middleware/EnsureRole.php`, proteksi `@csrf` & `{{ }}` di Blade |
