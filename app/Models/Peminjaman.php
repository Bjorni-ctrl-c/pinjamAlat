<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Peminjaman extends Model
{
    use HasFactory;

    protected $table = 'peminjaman';

    protected $fillable = [
        'user_id',
        'alat_id',
        'jumlah',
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

    protected static function booted(): void
    {
        static::saved(function (Peminjaman $peminjaman) {
            $peminjaman->syncStatusAlat();
        });

        static::deleted(function (Peminjaman $peminjaman) {
            $peminjaman->syncStatusAlat();
        });
    }

    public function syncStatusAlat(): void
    {
        if (!$this->alat_id) {
            return;
        }

        // Cek apakah masih ada transaksi berstatus 'approved' untuk alat ini
        $sedangDipakai = self::where('alat_id', $this->alat_id)
            ->where('status', 'approved')
            ->exists();

        // Otomatis sinkronkan kolom status di tabel alats
        Alat::where('id', $this->alat_id)->update([
            'status' => $sedangDipakai ? 'dipakai' : 'tersedia',
        ]);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function alat()
    {
        return $this->belongsTo(Alat::class);
    }
}