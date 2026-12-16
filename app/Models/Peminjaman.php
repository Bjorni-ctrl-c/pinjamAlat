<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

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

        $alat = Alat::find($this->alat_id);
        if (!$alat) {
            return;
        }

        $stokTotal = $alat->stok_total ?? 1;
        $totalDipinjam = (int) self::where('alat_id', $this->alat_id)
            ->where('status', 'approved')
            ->sum(DB::raw('COALESCE(jumlah, 1)'));

        $stokTersedia = max(0, $stokTotal - $totalDipinjam);

        $alat->update([
            'stok_tersedia' => $stokTersedia,
            'status'        => $stokTersedia <= 0 ? 'dipakai' : 'tersedia',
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