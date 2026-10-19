<?php

namespace App\Http\Controllers;

use App\Models\Alat;
use App\Models\Peminjaman;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        // JIKA USER ADALAH ADMIN UKM
        if ($user->role === 'admin') {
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

            return view('dashboard.admin', compact('alats', 'pengajuanMasuk', 'katalogAlats'));
        }

        // JIKA USER ADALAH PEMINJAM (MAHASISWA)
        $katalogAlats = Alat::with(['user', 'peminjamans'])->latest()->get();
        $pinjamanSaya = Peminjaman::with(['alat.user'])
            ->where('user_id', $user->id)
            ->latest()
            ->get();

        return view('dashboard.peminjam', compact('katalogAlats', 'pinjamanSaya'));
    }
}