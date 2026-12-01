# Sistem Perpustakaan Digital Kampus (`app-perpustakaan`)

Aplikasi web berbasis Laravel 12 untuk mengelola data buku, data anggota, serta transaksi peminjaman dan pengembalian buku pada perpustakaan kampus.

## Cara Menjalankan Project Secara Lokal
1. Clone repository: `git clone https://github.com/asyrnizhraa/app-perpustakaan.git`
2. Masuk ke folder project: `cd app-perpustakaan`
3. Instal dependency: `composer install`
4. Salin `.env.example` menjadi `.env`, sesuaikan koneksi MySQL (`db_perpustakaan`), dan jalankan `php artisan key:generate`
5. Jalankan server lokal dengan perintah `php artisan serve` lalu buka `http://127.0.0.1:8000`

## Perbedaan Model, View, dan Controller (MVC)
- **Model** berperan mengelola data dan aturan bisnis yang berinteraksi langsung dengan tabel di database.
- **View** bertugas menampilkan antarmuka halaman web (HTML) kepada pengguna tanpa mencampur logika pemrosesan data di dalamnya.
- **Controller** berfungsi sebagai penghubung yang menerima permintaan dari pengguna, meminta atau mengubah data lewat Model, lalu mengirimkannya ke View untuk ditampilkan.