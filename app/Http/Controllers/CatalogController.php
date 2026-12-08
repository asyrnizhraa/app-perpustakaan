<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Category;
use Illuminate\Http\Request;

class CatalogController extends Controller
{
    public function index(Request $request)
    {
        $categories = Category::all();

        $query = Book::with('category');

        if ($request->filled('q')) {
            $keyword = $request->query('q');
            $query->where(function ($q) use ($keyword) {
                $q->where('judul', 'like', "%{$keyword}%")
                  ->orWhere('penulis', 'like', "%{$keyword}%")
                  ->orWhere('isbn', 'like', "%{$keyword}%")
                  ->orWhere('kode_rak', 'like', "%{$keyword}%");
            });
        }

        if ($request->filled('lantai')) {
            $lantai = $request->query('lantai'); // 'Lt. 1' atau 'Lt. 2'
            $query->where('kode_rak', 'like', "{$lantai}%");
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->query('category_id'));
        }

        $books = $query->orderBy('kode_rak')->orderBy('judul')->paginate(12)->withQueryString();

        // Default tahap pertama adalah 'denah', otomatis berpindah ke 'cari' saat menekan Next atau melakukan pencarian
        $hasFilter = $request->filled('q') || $request->filled('lantai') || $request->filled('category_id') || $request->has('page');
        $step = $request->query('step', $hasFilter ? 'cari' : 'denah');

        return view('katalog.index', compact('books', 'categories', 'step'));
    }
}