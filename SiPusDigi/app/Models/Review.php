<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    protected $fillable = [
        'user_id',
        'book_id',
        'rating',
        'ulasan',
        'is_anonim',
    ];

    protected $casts = [
        'is_anonim' => 'boolean',
    ];

    // Relasi ke User
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relasi ke Book
    public function book()
    {
        return $this->belongsTo(Book::class);
    }

    // Nama yang ditampilkan (anonim atau nama asli)
    public function getNamaDisplayAttribute(): string
    {
        return $this->is_anonim ? 'Anonim' : $this->user->name;
    }
}