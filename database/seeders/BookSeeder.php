<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\Category;
use Illuminate\Database\Seeder;

class BookSeeder extends Seeder
{
    public function run(): void
    {
        foreach (Category::all() as $category) {
            $prefix = $category->lokasi_rak;
            $maxRak = in_array($prefix, ['Lt. 1 B', 'Lt. 1 C', 'Lt. 2 C']) ? 2 : 3;

            for ($i = 1; $i <= 3; $i++) {
                $nomorRak = (($i - 1) % $maxRak) + 1;
                Book::factory()->create([
                    'category_id' => $category->id,
                    'kode_rak' => "{$prefix}-{$nomorRak}",
                ]);
            }
        }
    }
}