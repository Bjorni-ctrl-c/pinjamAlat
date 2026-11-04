<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Peminjaman extends Model
{
    use HasFactory;

    protected $table = 'peminjaman';

    // Tambahkan 'tgl_pinjam' ke dalam array $fillable
    protected $fillable = [
        'user_id',
        'alat_id',
        'alasan_pinjam',
        'tgl_pinjam',
        'tgl_kembali',
        'status',
        'catatan_penolakan',
        'tgl_pengajuan_kembali',
        'alasan_perpanjangan',
        'surat_perpanjangan',
        'status_perpanjangan',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function alat()
    {
        return $this->belongsTo(Alat::class);
    }
}
