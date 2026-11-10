<?php

namespace App\Http\Controllers;

// 1. SEMUA USE STATEMENT SEBELUM CLASS
use App\Models\Alat;
use App\Models\Peminjaman;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    // MENGARAHKAN USER BERDASARKAN ROLE UTAMA
    public function redirectDashboard()
    {
        $user = Auth::user();

        if ($user->isSuperAdmin()) {
            return redirect()->route('dashboard.superadmin');
        }

        if ($user->isAdminUkm()) {
            return redirect()->route('dashboard.admin');
        }

        return redirect()->route('dashboard.peminjam');
    }

    // DASHBOARD SUPER ADMIN KAMPUS
    public function superadmin()
    {
        if (!auth()->user()->isSuperAdmin()) {
            abort(403, 'Akses khusus Super Admin Kampus.');
        }

        $totalUkm = User::where('role', 'admin_ukm')->count();
        $totalMahasiswa = User::where('role', 'mahasiswa')->count();
        $totalAlat = Alat::count();
        $peminjamanAktif = Peminjaman::where('status', 'approved')->with(['user', 'alat.user'])->get();
        $daftarUkm = User::where('role', 'admin_ukm')->get();
        $semuaUser = User::where('role', '!=', 'super_admin')->latest()->get();

        return view('dashboard.superadmin', compact(
            'totalUkm',
            'totalMahasiswa',
            'totalAlat',
            'peminjamanAktif',
            'daftarUkm',
            'semuaUser'
        ));
    }

    // METHOD UNTUK UBAH ROLE & NAMA UKM
    public function updateRole(Request $request, $id)
    {
        if (!auth()->user()->isSuperAdmin()) {
            abort(403, 'Akses dilarang.');
        }

        $request->validate([
            'role' => 'required|in:mahasiswa,admin_ukm,super_admin',
            'nama_ukm' => 'nullable|string|max:255',
        ]);

        $user = User::findOrFail($id);
        $user->role = $request->role;

        if ($request->role === 'admin_ukm') {
            $user->nama_ukm = $request->nama_ukm ?? 'UKM ' . $user->name;
        } elseif ($request->role === 'mahasiswa') {
            $user->nama_ukm = null;
        }

        $user->save();

        return back()->with('success', 'Role user ' . $user->name . ' berhasil diperbarui!');
    }

    // DASHBOARD ADMIN UKM
    public function index()
    {
        $user = auth()->user();

        // KETAT: Jika bukan Admin UKM (misal Super Admin / Mahasiswa), lempar ke dashboard masing-masing
        if (!$user->isAdminUkm()) {
            return redirect()->route($user->isSuperAdmin() ? 'dashboard.superadmin' : 'dashboard.peminjam');
        }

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

    // DASHBOARD PEMINJAM / MAHASISWA
    public function peminjam()
    {
        $user = auth()->user();

        // KETAT: Jika bukan Mahasiswa, lempar ke dashboard masing-masing
        if (!$user->isMahasiswa()) {
            return redirect()->route($user->isSuperAdmin() ? 'dashboard.superadmin' : 'dashboard.admin');
        }

        $katalogAlats = Alat::with(['user', 'peminjamans'])->latest()->get();
        $pinjamanSaya = Peminjaman::with(['alat.user'])
            ->where('user_id', $user->id)
            ->latest()
            ->get();

        return view('dashboard.peminjam', compact('katalogAlats', 'pinjamanSaya'));
    }
}
