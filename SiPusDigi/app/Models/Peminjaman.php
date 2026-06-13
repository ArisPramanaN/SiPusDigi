<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

class Peminjaman extends Model
{
    protected $table = 'peminjaman';

    protected $fillable = [
        'user_id',
        'book_id',
        'tanggal_pinjam',
        'tanggal_kembali',
        'tanggal_dikembalikan',
        'status',
        'catatan',
        'kondisi_buku',
        'denda',
    ];

    protected $casts = [
        'tanggal_pinjam'        => 'date',
        'tanggal_kembali'       => 'date',
        'tanggal_dikembalikan'  => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function book()
    {
        return $this->belongsTo(Book::class);
    }

    public function isTerlambat(): bool
    {
        return $this->status === 'dipinjam'
            && Carbon::today()->greaterThan($this->tanggal_kembali);
    }

    public function sisaHari(): int
    {
        return (int) Carbon::today()->diffInDays($this->tanggal_kembali, false);
    }

    public function hitungDenda(): int
    {
        $sisa = $this->sisaHari();
        return $sisa < 0 ? abs($sisa) * 1000 : 0;
    }
}
