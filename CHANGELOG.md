# Catatan Perubahan (Changelog)

Ringkasan perbaikan dan penambahan fitur yang telah diterapkan:

1. **Validasi & Alert Stok Pesanan**
   - [app/Services/OrderService.php](app/Services/OrderService.php): Mengganti `abort_unless` dengan `ValidationException::withMessages` saat stok tidak mencukupi, disertai informasi sisa stok (`Stok {nama_menu} tidak mencukupi. Sisa stok: {sisa_stok}.`).
   - [resources/views/customer/menu.blade.php](resources/views/customer/menu.blade.php): Menambahkan alert error responsif (desktop & mobile) dengan tombol tutup untuk menampilkan pesan gagal checkout.

2. **Input Jumlah Pesanan Langsung (Customer Menu)**
   - [resources/views/customer/menu.blade.php](resources/views/customer/menu.blade.php): Mengubah tampilan jumlah pesanan (`qty`) di popup tambah menu serta keranjang desktop & mobile menjadi `<input type="number" min="1">` yang hanya menerima angka dan tidak boleh minus.

3. **Perbaikan Pembayaran PostgreSQL (`lockForUpdate`)**
   - [app/Services/OrderService.php](app/Services/OrderService.php): Mengubah `->lockForUpdate()->count()` menjadi `->lockForUpdate()->pluck('id')->count()` pada `markPaid()` agar kompatibel dengan PostgreSQL (Supabase).

4. **Tampilan Customer Menu**
   - [resources/views/customer/menu.blade.php](resources/views/customer/menu.blade.php): Menghapus link **Profile**, tombol **Logout** di sidebar customer, serta banner *"Selamat Datang di PesanAja"*.

5. **Perbaikan Kelola Menu & Dashboard Manajer**
   - [resources/views/manajer/menus.blade.php](resources/views/manajer/menus.blade.php): Menambahkan `items-start` pada grid daftar menu agar hanya kartu yang sedang diedit yang memanjang.
   - [app/Http/Controllers/Manajer/DashboardController.php](app/Http/Controllers/Manajer/DashboardController.php): Mengelompokkan pesanan per jam (10–22) berdasarkan timezone aplikasi (`config('app.timezone')`).
   - [resources/views/manajer/dashboard.blade.php](resources/views/manajer/dashboard.blade.php): Menambahkan nama hari pada tanggal di pojok kanan atas (`l, d M Y`).

6. **Fallback Upload Gambar Menu (Hosting / Serverless)**
   - [app/Http/Controllers/Manajer/MenuController.php](app/Http/Controllers/Manajer/MenuController.php): Menambahkan fallback penyimpanan gambar ke format base64 (`data:image/...;base64,...`) jika disk `storage/app/public` tidak dapat ditulis.
   - [database/migrations/2026_11_27_000001_change_image_url_to_text_in_menus_table.php](database/migrations/2026_11_27_000001_change_image_url_to_text_in_menus_table.php): Mengubah kolom `menus.image_url` menjadi `TEXT` agar dapat menampung data URI base64.
