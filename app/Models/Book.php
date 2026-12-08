<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Book extends Model
{
    use HasFactory;

    protected $fillable = [
        'judul', 'penulis', 'penerbit', 'tahun_terbit',
        'isbn', 'stok', 'category_id', 'kode_rak', 'sampul',
    ];

    protected static function booted(): void
    {
        static::creating(function (Book $book) {
            if (empty($book->kode_rak) && $book->category_id) {
                $prefix = Category::find($book->category_id)?->lokasi_rak ?? 'Lt. 1 A';
                $book->kode_rak = $prefix . '-1';
            }
        });
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function loanItems(): HasMany
    {
        return $this->hasMany(LoanItem::class);
    }
}