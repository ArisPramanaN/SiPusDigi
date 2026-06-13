<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'member_id',
        'membership_type',
        'status',
        'tanggal_lahir',
        'jenis_kelamin',
        'telepon',
        'institusi',
        'jurusan',
        'nomor_identitas_akademik',
        'kelas',
        'jenjang',
        'semester',
        'mata_kuliah',
        'alamat',
        'kelurahan',
        'kecamatan',
        'kota',
        'provinsi',
        'kode_pos',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password'          => 'hashed',
        ];
    }

    public function peminjaman()
    {
        return $this->hasMany(Peminjaman::class);
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    // ── Helper role ──
    public function isAdmin(): bool  { return $this->role === 'admin'; }
    public function isMember(): bool { return $this->role === 'member'; }
}