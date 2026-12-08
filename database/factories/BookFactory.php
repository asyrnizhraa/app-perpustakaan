<?php

namespace Database\Factories;

use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;

class BookFactory extends Factory
{
    protected array $judulPerKategori = [
        'Karya Umum dan Ilmiah' => ['Ensiklopedia Ilmu Pengetahuan', 'Metodologi Penelitian Ilmiah', 'Penulisan Karya Tulis Akademik', 'Pengantar Literasi Informasi'],
        'Agama' => ['Sejarah Peradaban Islam', 'Fikih Muamalah Kontemporer', 'Tafsir Al-Misbah Ringkas', 'Etika dan Akhlak Mulia'],
        'Filsafat' => ['Dunia Sophie', 'Filosofi Teras', 'Pengantar Logika dan Penalaran', 'Sejarah Filsafat Barat'],
        'Ilmu Sosial' => ['Sosiologi Masyarakat Modern', 'Pengantar Ilmu Politik', 'Antropologi Budaya Nusantara', 'Ekonomi Mikro dan Makro'],
        'Sains dan Matematika' => ['Kalkulus Dasar', 'Fisika Universitas', 'Kimia Organik', 'Biologi Sel dan Molekuler'],
        'Teknologi' => ['Pemrograman Web dengan Laravel', 'Algoritma dan Struktur Data', 'Basis Data Relasional', 'Jaringan Komputer Modern'],
        'Sejarah dan Geografi' => ['Sejarah Indonesia Modern', 'Jejak Kerajaan Nusantara', 'Geografi Regional Indonesia', 'Atlas Sejarah Dunia'],
        'Bahasa' => ['Tata Bahasa Baku Bahasa Indonesia', 'Kamus Besar Bahasa Jepang N5', 'English Grammar in Use', 'Linguistik Umum'],
        'Novel' => ['Laskar Pelangi', 'Bumi Manusia', 'Negeri 5 Menara', 'Gadis Kretek', 'Perahu Kertas', 'Pulang'],
        'Komik' => ['Si Juki: Kuliah Kerja Nyata', 'Garudayana', 'Petualangan Panji', 'Nusantaranger'],
        'Seni dan Rekreasi' => ['Sejarah Seni Rupa Modern', 'Teori Dasar Musik dan Harmoni', 'Panduan Teknik Dasar Renang', 'Desain Grafis dan Tipografi'],
        'Sastra Lain' => ['Hujan Bulan Juni (Antologi Puisi)', 'Catatan Seorang Demonstran', 'Kumpulan Cerpen Pilihan Kompas', 'Drama dan Teater Nusantara'],
    ];

    protected array $penerbit = [
        'Gramedia Pustaka Utama', 'Mizan', 'Bentang Pustaka', 'Kepustakaan Populer Gramedia',
        'Balai Pustaka', 'Erlangga', 'Andi Publisher', 'Informatika Bandung',
    ];

    public function definition(): array
    {
        $category = Category::inRandomOrder()->first();
        $namaKategori = $category?->nama_kategori ?? 'Novel';
        $prefix = $category?->lokasi_rak ?? 'Lt. 2 B';
        $maxRak = in_array($prefix, ['Lt. 1 B', 'Lt. 1 C', 'Lt. 2 C']) ? 2 : 3;
        $pool = $this->judulPerKategori[$namaKategori] ?? $this->judulPerKategori['Novel'];

        return [
            'judul' => fake()->randomElement($pool),
            'penulis' => fake()->name(),
            'penerbit' => fake()->randomElement($this->penerbit),
            'tahun_terbit' => fake()->numberBetween(2005, (int) date('Y')),
            'isbn' => fake()->unique()->isbn13(),
            'stok' => fake()->numberBetween(1, 10),
            'category_id' => $category?->id,
            'kode_rak' => $prefix . '-' . fake()->numberBetween(1, $maxRak),
        ];
    }
}