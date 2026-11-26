<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Alat extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'nama_alat',
        'kategori',
        'stok_total',
        'stok_tersedia',
        'deskripsi',
        'foto_path',
        'status',

    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function peminjamans()
    {
        return $this->hasMany(Peminjaman::class);
    }
    public function peminjamansAktif()
    {
        return $this->hasMany(Peminjaman::class)
            ->where('status', 'approved')
            ->orderBy('tgl_kembali', 'asc');
    }
}
