# STOKIN — Aplikasi Manajemen Katalog & Inventaris Produk (Laravel CRUD)

**STOKIN** adalah aplikasi web full-stack manajemen katalog & inventaris produk untuk brand everyday-carry **PAKEIN**, dibangun dengan **Laravel 12**, **Laravel Breeze (Blade + Alpine.js)**, **Tailwind CSS**, dan **`@alpinejs/mask`** sebagai bagian dari Tes Kemampuan Web Developer — Funtasya Academy.

## Fitur Utama
- **Autentikasi Lengkap (Laravel Breeze):** Login, Register, Profile, Logout, dilengkapi tombol cepat **Isi Akun Demo** di halaman Login.
- **Ringkasan KPI Inventaris:** Total SKU Produk, Total Unit Stok, Estimasi Nilai Katalog (`Rp`), dan indikator Stok Menipis (`<= 5`) dengan angka `tabular-nums`.
- **Katalog Produk (Read + Pagination + Filter):** Grid responsif 3 kolom, pencarian real-time (`q`), filter kategori, pengurutan (Terbaru / Termurah / Termahal / Stok), dan pagination.
- **Tambah Produk (Create + Upload Foto + Live Preview):** Layout 2 kolom dengan validasi server-side, input harga otomatis terformat Rupiah (`@alpinejs/mask`), dan pratinjau kartu produk real-time via Alpine.js.
- **Edit Produk (Update + Pembersihan Foto Lama):** Route Model Binding, ganti foto opsional dengan penghapusan otomatis foto lama di `storage/app/public`.
- **Hapus Produk (Delete + Modal Konfirmasi):** Modal konfirmasi sebelum hapus beserta proteksi file bawaan (`noimage.svg` / gambar seeder).
- **Notifikasi Alert Interaktif:** Dismissible alert menggunakan Alpine.js.

## Akun Demo (Hasil Seeder)
- **Email:** `admin@stokin.id`
- **Password:** `password`

## Cara Menjalankan di Lokal
```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan storage:link
php artisan migrate --seed
npm install
npm run build
php artisan serve
```
Buka `http://127.0.0.1:8000` di browser, lalu klik **Isi Akun Demo** dan **Masuk**.

## Menjalankan Pengujian Otomatis
```bash
php artisan test --filter=ProductCrudTest
```
