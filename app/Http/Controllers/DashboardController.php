<?php

namespace App\Http\Controllers;

use App\Models\Alat;
use App\Models\Peminjaman;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    // FUNGSI UTAMA UNTUK MENGARAHKAN USER SETELAH LOGIN
    public function redirectDashboard()
    {
        $user = Auth::user();

        // Jika user punya nama_ukm (Admin Organisasi), arahkan ke dashboard admin
        // Jika tidak punya (Mahasiswa/Peminjam biasa), arahkan ke dashboard peminjam
        if (!empty($user->nama_ukm)) {
            return redirect()->route('dashboard.admin');
        } else {
            return redirect()->route('dashboard.peminjam');
        }
    }

    public function index()
    {
        $user = auth()->user();

        $alats = Alat::where('user_id', $user->id)->latest()->get();

        $pengajuanMasuk = Peminjaman::with(['user', 'alat'])
            ->whereHas('alat', function ($query) use ($user) {
                $query->where('user_id', $user->id);
            })
            ->latest()
            ->get();

        $katalogAlats = Alat::with(['user', 'peminjamans'])
            ->where('user_id', '!=', $user->id)
            ->latest()
            ->get();

        $riwayats = Peminjaman::with(['user', 'alat'])
            ->whereHas('alat', function ($query) use ($user) {
                $query->where('user_id', $user->id);
            })
            ->whereIn('status', ['approved', 'rejected', 'selesai'])
            ->latest()
            ->get();

        $pinjamanSaya = Peminjaman::with(['alat.user'])
            ->where('user_id', $user->id)
            ->latest()
            ->get();

        return view('dashboard.admin', compact('alats', 'pengajuanMasuk', 'katalogAlats', 'riwayats', 'pinjamanSaya'));
    }

    public function peminjam()
    {
        $user = auth()->user();

        $katalogAlats = Alat::with(['user', 'peminjamans'])->latest()->get();
        $pinjamanSaya = Peminjaman::with(['alat.user'])
            ->where('user_id', $user->id)
            ->latest()
            ->get();

        return view('dashboard.peminjam', compact('katalogAlats', 'pinjamanSaya'));
    }
}
