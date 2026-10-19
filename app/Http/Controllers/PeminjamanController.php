<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use Illuminate\Http\Request;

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
}
