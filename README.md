# KaryaLoka — Panel Operator Katalog & Inventaris Produk (Laravel CRUD)

**KaryaLoka** adalah aplikasi web full-stack manajemen katalog & inventaris produk lokal berbasis **Laravel 12**, **Laravel Breeze (Blade + Alpine.js)**, **Tailwind CSS**, dan **`@alpinejs/mask`** untuk Tes Kemampuan Web Developer — Funtasya Academy.

## Fitur Utama
- **Sidebar Navigasi Lengkap + Badge Kategori:** Navigasi terkelompok (*Ringkasan Dasbor*, *Semua Produk*, *Tambah Produk*, *Stok Menipis*, serta filter cepat per kategori dengan badge jumlah SKU real-time) & responsif di mobile.
- **Ringkasan Dasbor & Visualisasi:** 4 kartu KPI berwarna lembut (*Total SKU*, *Total Unit Stok*, *Stok Menipis*, *Estimasi Nilai Katalog*), grafik batang distribusi stok per kategori, daftar prioritas restock, dan strip produk terbaru.
- **Autentikasi Split-Screen (Laravel Breeze):** Login, Register, Profile, Logout + tombol cepat **Isi Akun Demo**.
- **CRUD Produk Lengkap (8 Materi Wajib):** Read + Search + Filter Kategori + Sort + Pagination, Create + Validasi + Upload Foto + Live Preview Alpine.js + **Input Masking Rupiah (`@alpinejs/mask`)**, Edit + Pembersihan Foto Lama, dan Delete + Modal Konfirmasi + Proteksi File Bawaan.

## Akun Demo (Hasil Seeder)
- **Email:** `admin@karyaloka.id`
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
Buka `http://127.0.0.1:8000` di browser, klik **Isi Akun Demo**, lalu klik **Masuk ke Dasbor**.
