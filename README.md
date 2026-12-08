# Sistem Perpustakaan CandaTawa (`app-perpustakaan`)

Aplikasi web berbasis Laravel 12 untuk pencarian buku, mengelola data buku, data anggota, serta transaksi peminjaman dan pengembalian buku pada perpustakaan kampus serta tersedia denah perpustakaan.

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

# Sistem Perpustakaan CandaTawa (`app-perpustakaan`)

Aplikasi manajemen perpustakaan berbasis **Laravel 12** yang mencakup pengelolaan data buku, kategori, anggota, sirkulasi peminjaman/pengembalian, autentikasi berbasis session dengan pembagian hak akses (`admin` & `petugas`), REST API, serta konsumsi API internal untuk Dashboard dan Laporan.

## Akun Default (Seeder)
| Role | Nama | Email | Password |
|---|---|---|---|
| Admin | Asyarani | `admin@puscata.ac.id` | `password` |
| Petugas | Eryll | `petugas1@puscata.ac.id` | `password` |
| Petugas | Zuyaa | `petugas2@puscata.ac.id` | `password` |

## Cara Instalasi & Menjalankan Project

1. **Clone repository & masuk ke direktori project**
   ```bash
   git clone <url-repository-anda>
   cd app-perpustakaan
