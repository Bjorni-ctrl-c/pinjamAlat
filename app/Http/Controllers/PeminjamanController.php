<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Alat;
use App\Models\Peminjaman;
use Illuminate\Http\Request;

class PeminjamanController extends Controller
{
    public function store(Request $request)
    {
        $alat = Alat::findOrFail($request->alat_id);
        $stokTersedia = $alat->stok_tersedia ?? (strtolower(trim($alat->status ?? '')) === 'tersedia' ? 1 : 0);

        $request->validate([
            'alat_id'       => 'required|exists:alats,id',
            'jumlah'        => 'required|integer|min:1|max:' . max(1, $stokTersedia),
            'alasan_pinjam' => 'required|string|max:500',
            'tgl_pinjam'    => 'required|date|after_or_equal:today',
            'tgl_kembali'   => 'required|date|after_or_equal:tgl_pinjam',
        ], [
            'jumlah.max' => 'Jumlah pinjam melebihi sisa stok yang tersedia (' . $stokTersedia . ' unit).',
        ]);

        // Cegah peminjaman alat milik UKM sendiri
        if ($alat->user_id === auth()->id()) {
            return back()->with('error', 'Anda tidak dapat meminjam alat milik UKM sendiri.');
        }

        // Validasi ketersediaan stok di sisi server
        if ($stokTersedia < $request->jumlah) {
            return back()->with('error', 'Stok alat ini tidak mencukupi atau sedang tidak tersedia.');
        }

        // Validasi anti-spam: cek pengajuan pending/approved pada alat yang sama
        $adaPeminjamanAktif = Peminjaman::where('user_id', auth()->id())
            ->where('alat_id', $alat->id)
            ->whereIn('status', ['pending', 'approved'])
            ->exists();

        if ($adaPeminjamanAktif) {
            return back()->with('error', 'Anda masih memiliki pengajuan pending atau sedang meminjam alat yang sama.');
        }

        $peminjaman = Peminjaman::create([
            'user_id'       => auth()->id(),
            'alat_id'       => $alat->id,
            'jumlah'        => $request->jumlah,
            'alasan_pinjam' => $request->alasan_pinjam,
            'tgl_pinjam'    => $request->tgl_pinjam,
            'tgl_kembali'   => $request->tgl_kembali,
            'status'        => 'pending',
        ]);

        ActivityLog::record("Mengajukan peminjaman alat: {$alat->nama_alat} ({$request->jumlah} unit, ID Peminjaman #{$peminjaman->id})");

        return back()->with('success', 'Pengajuan peminjaman berhasil dikirim!');
    }

    public function approve($id)
    {
        $peminjaman = Peminjaman::with(['alat', 'user'])->findOrFail($id);
        $alat = $peminjaman->alat;

        if ($alat->user_id !== auth()->id()) {
            abort(403, 'Anda tidak berhak menyetujui peminjaman alat milik UKM lain.');
        }

        if ($peminjaman->status !== 'pending') {
            return back()->with('error', 'Pengajuan ini sudah diproses sebelumnya.');
        }

        $jumlahDipinjam = $peminjaman->jumlah ?? 1;
        $stokTersedia = $alat->stok_tersedia ?? (strtolower(trim($alat->status ?? '')) === 'tersedia' ? 1 : 0);

        if ($stokTersedia < $jumlahDipinjam) {
            return back()->with('error', "Gagal menyetujui. Sisa stok tersedia hanya {$stokTersedia} unit.");
        }

        $sisaStok = max(0, $stokTersedia - $jumlahDipinjam);

        $peminjaman->update(['status' => 'approved']);
        $alat->update([
            'stok_tersedia' => $sisaStok,
            'status'        => $sisaStok <= 0 ? 'dipakai' : 'tersedia',
        ]);

        // Tolak otomatis antrean pending lain yang jumlah permintaannya melebihi sisa stok saat ini
        Peminjaman::where('alat_id', $peminjaman->alat_id)
            ->where('id', '!=', $peminjaman->id)
            ->where('status', 'pending')
            ->where('jumlah', '>', $sisaStok)
            ->update([
                'status'            => 'rejected',
                'catatan_penolakan' => 'Sisa stok alat sudah tidak mencukupi karena telah disetujui untuk peminjam lain.',
            ]);

        ActivityLog::record("Menyetujui peminjaman ID #{$peminjaman->id} ({$alat->nama_alat} - {$jumlahDipinjam} unit) untuk {$peminjaman->user->name}");

        return back()->with('success', "Pengajuan peminjaman ({$jumlahDipinjam} unit) berhasil disetujui!");
    }

    public function reject(Request $request, $id)
    {
        $peminjaman = Peminjaman::with(['alat', 'user'])->findOrFail($id);

        if ($peminjaman->alat->user_id !== auth()->id()) {
            abort(403, 'Anda tidak berhak menolak peminjaman alat milik UKM lain.');
        }

        $peminjaman->update([
            'status'            => 'rejected',
            'catatan_penolakan' => $request->catatan_penolakan ?? 'Pengajuan ditolak oleh admin.',
        ]);

        ActivityLog::record("Menolak peminjaman ID #{$peminjaman->id} ({$peminjaman->alat->nama_alat}) dari {$peminjaman->user->name}");

        return back()->with('success', 'Pengajuan peminjaman telah ditolak.');
    }

    public function cancel($id)
    {
        $peminjaman = Peminjaman::with('alat')
            ->where('user_id', auth()->id())
            ->findOrFail($id);

        if ($peminjaman->status !== 'pending') {
            return back()->with('error', 'Hanya pengajuan berstatus pending yang dapat dibatalkan.');
        }

        $peminjaman->update(['status' => 'canceled']);

        ActivityLog::record("Membatalkan pengajuan peminjaman ID #{$peminjaman->id} ({$peminjaman->alat->nama_alat})");

        return back()->with('success', 'Pengajuan peminjaman berhasil dibatalkan.');
    }

    public function selesai($id)
    {
        $peminjaman = Peminjaman::with(['alat', 'user'])->findOrFail($id);
        $alat = $peminjaman->alat;

        if ($alat->user_id !== auth()->id()) {
            abort(403, 'Anda tidak berhak menyelesaikan peminjaman alat milik UKM lain.');
        }

        $peminjaman->update(['status' => 'selesai']);

        if ($alat) {
            $jumlahKembali = $peminjaman->jumlah ?? 1;
            $stokBaru = min($alat->stok_total ?? 1, ($alat->stok_tersedia ?? 0) + $jumlahKembali);

            $alat->update([
                'stok_tersedia' => $stokBaru,
                'status'        => $stokBaru > 0 ? 'tersedia' : 'dipakai',
            ]);
        }

        ActivityLog::record("Menyelesaikan peminjaman ID #{$peminjaman->id} ({$alat->nama_alat}) dari {$peminjaman->user->name}");

        return back()->with('success', 'Barang telah dikembalikan. Stok alat berhasil diperbarui.');
    }

    // ==================== FITUR PERPANJANGAN PEMINJAMAN ====================

    // 1. PEMINJAM: Upload Surat & Ajukan Tanggal Pengembalian Baru
    public function ajukanPerpanjangan(Request $request, $id)
    {
        $peminjaman = Peminjaman::with('alat')
            ->where('id', $id)
            ->where('user_id', auth()->id())
            ->where('status', 'approved')
            ->firstOrFail();

        $request->validate([
            'tgl_pengajuan_kembali' => 'required|date|after:' . $peminjaman->tgl_kembali,
            'alasan_perpanjangan'   => 'required|string|max:500',
            'surat_perpanjangan'    => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ], [
            'tgl_pengajuan_kembali.after' => 'Tanggal pengembalian baru harus setelah tanggal kembali sebelumnya (' . \Carbon\Carbon::parse($peminjaman->tgl_kembali)->format('d M Y') . ').',
        ]);

        $pathSurat = $request->file('surat_perpanjangan')->store('surat_perpanjangan', 'public');

        $peminjaman->update([
            'tgl_pengajuan_kembali' => $request->tgl_pengajuan_kembali,
            'alasan_perpanjangan'   => $request->alasan_perpanjangan,
            'surat_perpanjangan'    => $pathSurat,
            'status_perpanjangan'   => 'pending',
        ]);

        ActivityLog::record("Mengajukan perpanjangan peminjaman ID #{$peminjaman->id} ({$peminjaman->alat->nama_alat}) hingga {$request->tgl_pengajuan_kembali}");

        return back()->with('success', 'Surat perpanjangan berhasil diunggah dan dikirim ke Admin!');
    }

    // 2. ADMIN: ACC Perpanjangan Peminjaman
    public function approvePerpanjangan($id)
    {
        $peminjaman = Peminjaman::with(['alat', 'user'])->findOrFail($id);

        if ($peminjaman->alat->user_id !== auth()->id()) {
            abort(403, 'Anda tidak berhak memproses perpanjangan alat milik UKM lain.');
        }

        if ($peminjaman->tgl_pengajuan_kembali) {
            $peminjaman->update([
                'tgl_kembali'         => $peminjaman->tgl_pengajuan_kembali,
                'status_perpanjangan' => 'approved',
            ]);

            ActivityLog::record("Menyetujui perpanjangan peminjaman ID #{$peminjaman->id} ({$peminjaman->alat->nama_alat}) untuk {$peminjaman->user->name}");
        }

        return back()->with('success', 'Pengajuan perpanjangan waktu berhasil disetujui!');
    }

    // 3. ADMIN: Tolak Perpanjangan Peminjaman
    public function rejectPerpanjangan($id)
    {
        $peminjaman = Peminjaman::with(['alat', 'user'])->findOrFail($id);

        if ($peminjaman->alat->user_id !== auth()->id()) {
            abort(403, 'Anda tidak berhak memproses perpanjangan alat milik UKM lain.');
        }

        $peminjaman->update([
            'status_perpanjangan' => 'rejected',
        ]);

        ActivityLog::record("Menolak perpanjangan peminjaman ID #{$peminjaman->id} ({$peminjaman->alat->nama_alat}) dari {$peminjaman->user->name}");

        return back()->with('success', 'Pengajuan perpanjangan waktu ditolak.');
    }
}