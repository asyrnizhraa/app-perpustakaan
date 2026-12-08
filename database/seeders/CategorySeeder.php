<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            // LANTAI 1
            ['nama_kategori' => 'Karya Umum dan Ilmiah', 'lokasi_rak' => 'Lt. 1 A', 'deskripsi' => 'Lantai 1 • Rak A (1-3)'],
            ['nama_kategori' => 'Agama', 'lokasi_rak' => 'Lt. 1 B', 'deskripsi' => 'Lantai 1 • Rak B (1-2)'],
            ['nama_kategori' => 'Filsafat', 'lokasi_rak' => 'Lt. 1 C', 'deskripsi' => 'Lantai 1 • Rak C (1-2)'],
            ['nama_kategori' => 'Ilmu Sosial', 'lokasi_rak' => 'Lt. 1 D', 'deskripsi' => 'Lantai 1 • Rak D (1-3)'],
            ['nama_kategori' => 'Sains dan Matematika', 'lokasi_rak' => 'Lt. 1 E', 'deskripsi' => 'Lantai 1 • Rak E (1-3)'],
            ['nama_kategori' => 'Teknologi', 'lokasi_rak' => 'Lt. 1 F', 'deskripsi' => 'Lantai 1 • Rak F (1-3)'],
            ['nama_kategori' => 'Sejarah dan Geografi', 'lokasi_rak' => 'Lt. 1 G', 'deskripsi' => 'Lantai 1 • Rak G (1-3)'],

            // LANTAI 2
            ['nama_kategori' => 'Bahasa', 'lokasi_rak' => 'Lt. 2 A', 'deskripsi' => 'Lantai 2 • Rak A (1-3)'],
            ['nama_kategori' => 'Novel', 'lokasi_rak' => 'Lt. 2 B', 'deskripsi' => 'Lantai 2 • Rak B (1-3)'],
            ['nama_kategori' => 'Komik', 'lokasi_rak' => 'Lt. 2 C', 'deskripsi' => 'Lantai 2 • Rak C (1-2)'],
            ['nama_kategori' => 'Seni dan Rekreasi', 'lokasi_rak' => 'Lt. 2 D', 'deskripsi' => 'Lantai 2 • Rak D (1-3) — Seni Rupa, Musik, Olahraga'],
            ['nama_kategori' => 'Sastra Lain', 'lokasi_rak' => 'Lt. 2 E', 'deskripsi' => 'Lantai 2 • Rak E (1-3)'],
        ];

        foreach ($categories as $category) {
            Category::updateOrCreate(
                ['nama_kategori' => $category['nama_kategori']],
                $category
            );
        }
    }
}