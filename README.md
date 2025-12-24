# Sistem Manajemen UMKM & Produk Lokal

Sistem berbasis web yang dibangun menggunakan Laravel 12 untuk membantu pendataan dan promosi UMKM serta produk lokal. Sistem ini memfasilitasi pengelolaan data UMKM, produk, kategori, dan menyediakan akses terpisah untuk Admin dan Pemilik UMKM.

## Fitur Utama

### 1. Public (Pengunjung)
- **Halaman Utama**: Menampilkan produk terbaru dan kategori.
- **Katalog Produk**: Pencarian produk berdasarkan nama, kategori, atau nama UMKM.
- **Detail Produk**: Informasi lengkap produk, galeri foto, dan tombol chat WhatsApp ke pemilik UMKM.

### 2. Admin (Superuser)
- **Dashboard**: Statistik jumlah UMKM, produk, dan kategori.
- **Manajemen Kategori**: CRUD kategori produk.
- **Manajemen UMKM**: Mendaftarkan pemilik UMKM, mengelola data usaha, dan status aktif.
- **Manajemen Produk**: Akses penuh untuk mengelola semua produk dalam sistem.

### 3. Pemilik UMKM
- **Dashboard**: Ringkasan produk sendiri.
- **Manajemen Produk**: Menambah, mengedit, dan menghapus produk sendiri.
- **Upload Foto**: Mendukung multiple upload foto produk.

## Instalasi

1.  **Clone repository ini (jika ada) atau pastikan berada di direktori project:**
    ```bash
    cd d:\UMKM1
    ```

2.  **Install dependensi PHP via Composer:**
    ```bash
    composer install
    ```

3.  **Install dependensi Frontend via NPM:**
    ```bash
    npm install
    npm run build
    ```

4.  **Konfigurasi Database:**
    - Pastikan file `.env` sudah sesuai dengan konfigurasi database local Anda.
    - Default database: `laravel` (sqlite/mysql)

5.  **Jalankan Migrasi dan Seeder:**
    ```bash
    php artisan migrate:fresh --seed
    ```

6.  **Buat Symlink Storage (untuk gambar):**
    ```bash
    php artisan storage:link
    ```

7.  **Jalankan Server Lokal:**
    ```bash
    php artisan serve
    ```
    Akses aplikasi di `http://localhost:8000`

## Akun Demo

### Administrator
- **Email**: `admin@example.com`
- **Password**: `password`

### Pemilik UMKM
- **Email**: `owner@example.com`
- **Password**: `password`

## Teknologi
- **Backend**: Laravel 12
- **Frontend**: Blade, Tailwind CSS
- **Database**: MySQL / SQLite
