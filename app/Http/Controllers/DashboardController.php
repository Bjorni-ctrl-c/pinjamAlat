<?php

namespace App\Http\Controllers;

use App\Models\Alat;
use App\Models\Peminjaman;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DashboardController extends Controller
{
    public function index()
    {
        $userRole = auth()->user()->role;

        if ($userRole === 'admin') {
            // 1. Pengajuan Masuk ke Organisasi Ini
            $pengajuans = Peminjaman::with(['user', 'alat'])
                ->whereHas('alat', function ($query) {
                    $query->where('user_id', auth()->id());
                })
                ->where('status', 'pending')
                ->latest()
                ->get();

            // 2. Riwayat Peminjaman Masuk
            $riwayats = Peminjaman::with(['user', 'alat'])
                ->whereHas('alat', function ($query) {
                    $query->where('user_id', auth()->id());
                })
                ->where('status', '!=', 'pending')
                ->latest()
                ->get();

            // 3. Stok Alat Milik Organisasi Ini
            $alats = Alat::where('user_id', auth()->id())->latest()->get();

            // 4. Katalog Alat Tersedia dari Organisasi Lain
            $katalogAlats = Alat::with('user')
                ->where('user_id', '!=', auth()->id())
                ->where('status', 'tersedia')
                ->latest()
                ->get();

            // 5. Status Ajuan Pinjaman Saya ke Organisasi Lain
            $pinjamanSaya = Peminjaman::with(['alat.user'])
                ->where('user_id', auth()->id())
                ->latest()
                ->get();

            return view('dashboard.admin', compact('pengajuans', 'riwayats', 'alats', 'katalogAlats', 'pinjamanSaya'));
        }

        // --- DASHBOARD PEMINJAM (MAHASISWA UMUM) ---
        $katalogAlats = Alat::with('user')
            ->where('status', 'tersedia')
            ->latest()
            ->get();

        $pinjamanSaya = Peminjaman::with(['alat.user'])
            ->where('user_id', auth()->id())
            ->latest()
            ->get();

        return view('dashboard.peminjam', compact('katalogAlats', 'pinjamanSaya'));
    }

    // Ajukan Peminjaman Alat
    public function storePeminjaman(Request $request)
    {
        $request->validate([
            'alat_id' => 'required|exists:alats,id',
            'alasan_pinjam' => 'required|string|max:500',
            'tgl_pinjam' => 'required|date|after_or_equal:today',
            'tgl_kembali' => 'required|date|after_or_equal:tgl_pinjam',
        ]);

        $alat = Alat::findOrFail($request->alat_id);

        // Cegah meminjam barang milik sendiri
        if ($alat->user_id === auth()->id()) {
            return redirect()->back()->with('error', 'Kamu tidak bisa meminjam alat milik organisasimu sendiri.');
        }

        Peminjaman::create([
            'user_id' => auth()->id(),
            'alat_id' => $request->alat_id,
            'alasan_pinjam' => $request->alasan_pinjam,
            'tgl_pinjam' => $request->tgl_pinjam,
            'tgl_kembali' => $request->tgl_kembali,
            'status' => 'pending',
        ]);

        return redirect()->back()->with('success', 'Pengajuan peminjaman berhasil dikirim!');
    }

    // ACC Pengajuan Peminjaman Masuk (Aman dari hijack Admin lain)
    public function approvePeminjaman($id)
    {
        $peminjaman = Peminjaman::where('id', $id)
            ->whereHas('alat', function ($q) {
                $q->where('user_id', auth()->id());
            })->firstOrFail();

        $peminjaman->update(['status' => 'approved']);

        if ($peminjaman->alat) {
            $peminjaman->alat->update(['status' => 'dipakai']);
        }

        return redirect()->back()->with('success', 'Pengajuan berhasil disetujui!');
    }

    // Tolak Pengajuan Masuk
    public function rejectPeminjaman(Request $request, $id)
    {
        $request->validate([
            'catatan_penolakan' => 'required|string|max:255',
        ]);

        $peminjaman = Peminjaman::where('id', $id)
            ->whereHas('alat', function ($q) {
                $q->where('user_id', auth()->id());
            })->firstOrFail();

        $peminjaman->update([
            'status' => 'rejected',
            'catatan_penolakan' => $request->catatan_penolakan,
        ]);

        return redirect()->back()->with('success', 'Pengajuan berhasil ditolak beserta catatannya.');
    }

    // Tandai Peminjaman Selesai
    public function selesaikanPeminjaman($id)
    {
        $peminjaman = Peminjaman::where('id', $id)
            ->whereHas('alat', function ($q) {
                $q->where('user_id', auth()->id());
            })->firstOrFail();

        $peminjaman->update(['status' => 'selesai']);

        if ($peminjaman->alat) {
            $peminjaman->alat->update(['status' => 'tersedia']);
        }

        return redirect()->back()->with('success', 'Peminjaman telah selesai dan alat kembali tersedia!');
    }

    // Toggle Status Alat Manual (Tersedia <-> Dipakai)
    public function toggleStatusAlat($id)
    {
        $alat = Alat::where('id', $id)->where('user_id', auth()->id())->firstOrFail();
        $statusBaru = $alat->status === 'tersedia' ? 'dipakai' : 'tersedia';
        $alat->update(['status' => $statusBaru]);

        return redirect()->back()->with('success', 'Status alat berhasil diubah!');
    }

    // Tambah Alat Inventaris Baru +// Tambah Alat Baru dengan Upload Foto
    public function storeAlat(Request $request)
    {
        $request->validate([
            'nama_alat' => 'required|string|max:255',
            'kategori'  => 'required|string|max:255',
            'foto'      => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048', // maks 2MB
        ]);

        $fotoPath = null;
        if ($request->hasFile('foto')) {
            $fotoPath = $request->file('foto')->store('alats', 'public');
        }

        Alat::create([
            'user_id'   => auth()->id(),
            'nama_alat' => $request->nama_alat,
            'kategori'  => $request->kategori,
            'foto_path' => $fotoPath,
            'status'    => 'tersedia',
        ]);

        return redirect()->back()->with('success', 'Alat baru berhasil ditambahkan!');
    }

    // Update Data Alat Milik Sendiri +Update Alat dengan Edit Foto & Kategori
    public function updateAlat(Request $request, $id)
    {
        $request->validate([
            'nama_alat' => 'required|string|max:255',
            'kategori'  => 'required|string|max:255',
            'foto'      => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $alat = Alat::where('id', $id)->where('user_id', auth()->id())->firstOrFail();

        $dataUpdate = [
            'nama_alat' => $request->nama_alat,
            'kategori'  => $request->kategori,
        ];

        if ($request->hasFile('foto')) {
            // Hapus foto lama jika ada
            if ($alat->foto_path && Storage::disk('public')->exists($alat->foto_path)) {
                Storage::disk('public')->delete($alat->foto_path);
            }
            $dataUpdate['foto_path'] = $request->file('foto')->store('alats', 'public');
        }

        $alat->update($dataUpdate);

        return redirect()->back()->with('success', 'Data alat berhasil diperbarui!');
    }
    // Hapus Alat Inventaris Milik Sendiri
    public function destroyAlat($id)
    {
        $alat = Alat::where('id', $id)->where('user_id', auth()->id())->firstOrFail();
        $alat->delete();

        return redirect()->back()->with('success', 'Alat berhasil dihapus!');
    }
    // Membatalkan pengajuan peminjaman dengan menyimpan alasan pembatalan
    public function cancelPeminjaman(Request $request, $id)
    {
        $request->validate([
            'alasan_batal' => 'required|string|max:255',
        ]);

        $peminjaman = Peminjaman::where('id', $id)
            ->where('user_id', auth()->id())
            ->where('status', 'pending')
            ->first();

        if (!$peminjaman) {
            return redirect()->back()->with('error', 'Pengajuan tidak ditemukan atau sudah tidak bisa dibatalkan.');
        }

        $peminjaman->update([
            'status' => 'canceled',
            'catatan_penolakan' => 'Dibatalkan Pemohon: ' . $request->alasan_batal,
        ]);

        return redirect()->back()->with('success', 'Pengajuan peminjaman berhasil dibatalkan!');
    }
}
