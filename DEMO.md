# Skenario Demo Aplikasi — Perpustakaan Digital Kampus

## Persiapan Sebelum Demo
1. Pastikan dua terminal berjalan bersamaan:
   - Terminal 1: `php artisan serve --port=8000`
   - Terminal 2: `php artisan serve --port=8011`
2. Pastikan database dalam kondisi bersih dengan data seeder (`php artisan migrate:fresh --seed`).
3. Siapkan browser (`http://127.0.0.1:8000/login`) dan Postman (collection `app-perpustakaan`).

## Urutan Langkah Demo
1. **Login Admin / Petugas**
   - Buka `/login`, masuk dengan akun admin (`admin@puscata.ac.id` / `password`).
   - Tunjukkan redirect otomatis ke halaman Dashboard serta nama dan role user pada navbar.
2. **Dashboard Statistik**
   - Tunjukkan 3 kartu statistik (Total Buku, Total Anggota, Peminjaman Aktif) yang diambil melalui `Http::get()` ke `GET /api/stats`.
3. **Tambah Kategori Baru**
   - Buka `/categories`, tambahkan 1 kategori baru, lalu tunjukkan data tersimpan beserta pesan sukses.
4. **Tambah Buku dengan Kategori**
   - Buka `/books`, tambahkan 1 buku baru menggunakan kategori yang baru dibuat, lalu tunjukkan nama kategori tampil pada tabel (hasil relasi Eloquent).
5. **Tambah Anggota Baru**
   - Buka `/members`, tambahkan 1 anggota baru dan tunjukkan validasi unik (`nim`/`email`) berfungsi.
6. **Buat Transaksi Peminjaman**
   - Buka `/loans/create`, buat 1 transaksi peminjaman baru memilih anggota dan buku. Tunjukkan petugas pencatat terisi otomatis dari akun yang sedang login (`auth()->id()`).
7. **Lihat Daftar Peminjaman Aktif**
   - Buka `/loans`, tunjukkan transaksi baru tampil dengan status `Dipinjam` lengkap dengan nama anggota, petugas, dan daftar buku (hasil eager loading).
8. **Proses Pengembalian Buku**
   - Klik tombol **Kembalikan** pada transaksi peminjaman aktif di `/loans` (atau jalankan `PUT /api/loans/{id}/kembalikan` di Postman), lalu tunjukkan status berubah menjadi `Dikembalikan`.
9. **Halaman Laporan Peminjaman**
   - Buka `/loans/report`, tunjukkan seluruh data transaksi termasuk yang baru diproses diambil dari endpoint `GET /api/loans`.
10. **Demo REST API di Postman**
    - Jalankan `GET http://127.0.0.1:8000/api/books` dan `GET http://127.0.0.1:8000/api/stats` dengan header `Accept: application/json`, tunjukkan struktur JSON dari API Resource dan pagination.