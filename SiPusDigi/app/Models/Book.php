<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    protected $fillable = [
        'judul',
        'pengarang',
        'penerbit',
        'isbn',
        'tahun_terbit',
        'kategori',
        'stok',
        'cover',
        'deskripsi',
    ];

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    public function peminjaman()
    {
        return $this->hasMany(Peminjaman::class);
    }

    public function getRatingRataAttribute(): float
    {
        return round($this->reviews()->avg('rating') ?? 0, 1);
    }

    public function isAvailable(): bool
    {
        return $this->stok > $this->peminjaman()->where('status', 'dipinjam')->count();
    }
}