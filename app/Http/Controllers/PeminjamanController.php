<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PeminjamanController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'alat_id'       => 'required|exists:alats,id',
            'alasan_pinjam' => 'required|string',
            'tgl_pinjam'    => 'required|date',
            'tgl_kembali'   => 'required|date|after_or_equal:tgl_pinjam',
        ]);

        // VALIDASI ANTI-SPAM (OPSI 1):
        // Cek jika user masih memiliki pengajuan 'pending' atau sedang meminjam ('approved') alat yang sama
        $adaPeminjamanAktif = Peminjaman::where('user_id', auth()->id())
            ->where('alat_id', $request->alat_id)
            ->whereIn('status', ['pending', 'approved'])
            ->exists();

        if ($adaPeminjamanAktif) {
            return back()->with('error', '⚠️ Anda masih memiliki pengajuan pending atau sedang meminjam alat yang sama!');
        }

        Peminjaman::create([
            'user_id'       => auth()->id(),
            'alat_id'       => $request->alat_id,
            'alasan_pinjam' => $request->alasan_pinjam,
            'tgl_pinjam'    => $request->tgl_pinjam,
            'tgl_kembali'   => $request->tgl_kembali,
            'status'        => 'pending',
        ]);

        return back()->with('success', 'Pengajuan peminjaman berhasil dikirim!');
    }

    public function approve($id)
    {
        $peminjaman = Peminjaman::findOrFail($id);
        $peminjaman->update(['status' => 'approved']);

        // Set status alat jadi dipakai
        $peminjaman->alat->update(['status' => 'dipakai']);

        return back()->with('success', 'Pengajuan peminjaman berhasil disetujui!');
    }

    public function reject(Request $request, $id)
    {
        $peminjaman = Peminjaman::findOrFail($id);
        $peminjaman->update([
            'status' => 'rejected',
            'catatan_penolakan' => $request->catatan_penolakan ?? 'Pengajuan ditolak oleh admin.',
        ]);

        return back()->with('success', 'Pengajuan peminjaman telah ditolak.');
    }

    public function cancel(Request $request, $id)
    {
        $peminjaman = Peminjaman::where('user_id', auth()->id())->findOrFail($id);
        $peminjaman->update(['status' => 'canceled']);

        return back()->with('success', 'Pengajuan peminjaman berhasil dibatalkan.');
    }

    public function selesai($id)
    {
        $peminjaman = Peminjaman::findOrFail($id);
        $peminjaman->update(['status' => 'selesai']);

        // Otomatis kembalikan status alat jadi 'tersedia'
        $peminjaman->alat->update(['status' => 'tersedia']);

        return back()->with('success', 'Peminjaman telah selesai dan alat kembali tersedia!');
    }

    // ==================== FITUR PERPANJANGAN PEMINJAMAN ====================

    // 1. PEMINJAM: Upload Surat & Ajukan Tanggal Pengembalian Baru
    public function ajukanPerpanjangan(Request $request, $id)
    {
        $request->validate([
            'tgl_pengajuan_kembali' => 'required|date|after:tgl_kembali',
            'alasan_perpanjangan'   => 'required|string|max:500',
            'surat_perpanjangan'    => 'required|image|mimes:jpeg,png,jpg|max:2048', // Foto surat maks 2MB
        ]);

        $peminjaman = Peminjaman::where('id', $id)
            ->where('user_id', auth()->id())
            ->where('status', 'approved')
            ->firstOrFail();

        // Simpan foto surat perpanjangan ke storage/app/public/surat_perpanjangan
        $pathSurat = $request->file('surat_perpanjangan')->store('surat_perpanjangan', 'public');

        $peminjaman->update([
            'tgl_pengajuan_kembali' => $request->tgl_pengajuan_kembali,
            'alasan_perpanjangan'   => $request->alasan_perpanjangan,
            'surat_perpanjangan'    => $pathSurat,
            'status_perpanjangan'   => 'pending',
        ]);

        return back()->with('success', '✅ Surat perpanjangan berhasil diunggah dan dikirim ke Admin!');
    }

    // 2. ADMIN: ACC Perpanjangan Peminjaman
    public function approvePerpanjangan($id)
    {
        $peminjaman = Peminjaman::findOrFail($id);

        if ($peminjaman->tgl_pengajuan_kembali) {
            $peminjaman->update([
                'tgl_kembali'         => $peminjaman->tgl_pengajuan_kembali,
                'status_perpanjangan' => 'approved',
            ]);
        }

        return back()->with('success', '✅ Pengajuan perpanjangan waktu berhasil disetujui!');
    }

    // 3. ADMIN: Tolak Perpanjangan Peminjaman
    public function rejectPerpanjangan($id)
    {
        $peminjaman = Peminjaman::findOrFail($id);
        $peminjaman->update([
            'status_perpanjangan' => 'rejected',
        ]);

        return back()->with('success', '❌ Pengajuan perpanjangan waktu ditolak.');
    }
}
