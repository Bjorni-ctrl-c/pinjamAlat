<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Alat;
use App\Models\Peminjaman;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    // SINKRONISASI OTOMATIS STOK & STATUS ALAT BERDASARKAN PEMINJAMAN AKTIF ('approved')
    private function syncStatusAlat(): void
    {
        $totalDipinjamPerAlat = Peminjaman::where('status', 'approved')
            ->select('alat_id', DB::raw('SUM(COALESCE(jumlah, 1)) as total_dipinjam'))
            ->groupBy('alat_id')
            ->pluck('total_dipinjam', 'alat_id');

        Alat::all()->each(function ($alat) use ($totalDipinjamPerAlat) {
            $stokTotal = $alat->stok_total ?? 1;
            $dipinjam = (int) ($totalDipinjamPerAlat[$alat->id] ?? 0);
            $stokTersedia = max(0, $stokTotal - $dipinjam);
            $statusSeharusnya = $stokTersedia <= 0 ? 'dipakai' : 'tersedia';

            if (
                $alat->stok_total !== $stokTotal ||
                $alat->stok_tersedia !== $stokTersedia ||
                $alat->status !== $statusSeharusnya
            ) {
                $alat->update([
                    'stok_total'    => $stokTotal,
                    'stok_tersedia' => $stokTersedia,
                    'status'        => $statusSeharusnya,
                ]);
            }
        });
    }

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

        $this->syncStatusAlat();

        $totalUkm = User::where('role', 'admin_ukm')->count();
        $totalMahasiswa = User::where('role', 'mahasiswa')->count();
        $totalAlat = Alat::count();
        $peminjamanAktif = Peminjaman::where('status', 'approved')->with(['user', 'alat.user'])->get();
        $daftarUkm = User::where('role', 'admin_ukm')->get();
        $semuaUser = User::where('role', '!=', 'super_admin')->latest()->get();

        // Ambil 50 data log aktivitas terbaru
        $logs = ActivityLog::with('user')->latest()->take(50)->get();

        return view('dashboard.superadmin', compact(
            'totalUkm',
            'totalMahasiswa',
            'totalAlat',
            'peminjamanAktif',
            'daftarUkm',
            'semuaUser',
            'logs'
        ));
    }

    // METHOD UNTUK UBAH ROLE & NAMA UKM
    public function updateRole(Request $request, $id)
    {
        if (!auth()->user()->isSuperAdmin()) {
            abort(403, 'Akses dilarang.');
        }

        $request->validate([
            'role'     => 'required|in:mahasiswa,admin_ukm,super_admin',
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
        ActivityLog::record("Super Admin mengubah role {$user->name} menjadi {$request->role}" . ($request->nama_ukm ? " ({$request->nama_ukm})" : ""));
        return back()->with('success', 'Role user ' . $user->name . ' berhasil diperbarui!');
    }

    // DASHBOARD ADMIN UKM
    public function index()
    {
        $user = auth()->user();

        if (!$user->isAdminUkm()) {
            return redirect()->route($user->isSuperAdmin() ? 'dashboard.superadmin' : 'dashboard.peminjam');
        }

        $this->syncStatusAlat();

        $alats = Alat::with('peminjamansAktif.user')
            ->where('user_id', $user->id)
            ->latest()
            ->get();

        // Filter khusus status 'pending' agar item yang sudah di-ACC/Tolak hilang dari daftar tunggu
        $pengajuanMasuk = Peminjaman::with(['user', 'alat'])
            ->whereHas('alat', function ($query) use ($user) {
                $query->where('user_id', $user->id);
            })
            ->where('status', 'pending')
            ->latest()
            ->get();

        $katalogAlats = Alat::with(['user', 'peminjamansAktif.user'])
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

        if (!$user->isMahasiswa()) {
            return redirect()->route($user->isSuperAdmin() ? 'dashboard.superadmin' : 'dashboard.admin');
        }

        $this->syncStatusAlat();

        $katalogAlats = Alat::with(['user', 'peminjamansAktif.user'])->latest()->get();
        $pinjamanSaya = Peminjaman::with(['alat.user'])
            ->where('user_id', $user->id)
            ->latest()
            ->get();

        return view('dashboard.peminjam', compact('katalogAlats', 'pinjamanSaya'));
    }
}