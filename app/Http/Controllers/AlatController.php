<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Alat;
use App\Models\Peminjaman;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

class AlatController extends Controller
{
    public function store(Request $request)
    {
        if (!auth()->user()->isAdminUkm()) {
            abort(403, 'Akses khusus Admin UKM.');
        }

        $request->validate([
            'nama_alat'  => 'required|string|max:255',
            'kategori'   => 'nullable|string|max:100',
            'stok_total' => 'required|integer|min:1',
            'deskripsi'  => 'nullable|string|max:1000',
            'foto'       => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $fotoPath = null;
        if ($request->hasFile('foto')) {
            $fotoPath = $request->file('foto')->store('alat-images', 'public');
        }

        $data = [
            'user_id'       => auth()->id(),
            'nama_alat'     => $request->nama_alat,
            'kategori'      => $request->kategori,
            'stok_total'    => $request->stok_total,
            'stok_tersedia' => $request->stok_total,
            'status'        => 'tersedia',
            'foto_path'     => $fotoPath,
        ];

        // Simpan deskripsi jika kolom tersedia di tabel alats
        if (Schema::hasColumn('alats', 'deskripsi')) {
            $data['deskripsi'] = $request->deskripsi;
        }

        $alat = Alat::create($data);

        ActivityLog::record("Menambahkan alat baru: {$alat->nama_alat} ({$alat->stok_total} unit, ID #{$alat->id})");

        return back()->with('success', 'Alat berhasil ditambahkan ke inventaris!');
    }

    public function update(Request $request, $id)
    {
        $alat = Alat::where('user_id', auth()->id())->findOrFail($id);

        $request->validate([
            'nama_alat'  => 'required|string|max:255',
            'kategori'   => 'required|string|max:255',
            'stok_total' => 'required|integer|min:1',
            'deskripsi'  => 'nullable|string|max:1000',
            'foto'       => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if ($request->hasFile('foto')) {
            if ($alat->foto_path && Storage::disk('public')->exists($alat->foto_path)) {
                Storage::disk('public')->delete($alat->foto_path);
            }
            $alat->foto_path = $request->file('foto')->store('alat-images', 'public');
        }

        // Hitung selisih stok jika admin menambah atau mengurangi stok total
        $selisihStok = $request->stok_total - ($alat->stok_total ?? 1);
        $stokTersediaBaru = max(0, ($alat->stok_tersedia ?? 1) + $selisihStok);

        $updateData = [
            'nama_alat'     => $request->nama_alat,
            'kategori'      => $request->kategori,
            'stok_total'    => $request->stok_total,
            'stok_tersedia' => $stokTersediaBaru,
            'status'        => $stokTersediaBaru > 0 ? 'tersedia' : 'dipakai',
            'foto_path'     => $alat->foto_path,
        ];

        if (Schema::hasColumn('alats', 'deskripsi')) {
            $updateData['deskripsi'] = $request->deskripsi;
        }

        $alat->update($updateData);

        ActivityLog::record("Memperbarui data alat: {$alat->nama_alat} (ID #{$alat->id})");

        return back()->with('success', 'Data alat berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $alat = Alat::where('user_id', auth()->id())->findOrFail($id);

        // Cegah penghapusan jika alat masih berstatus pending atau sedang dipinjam
        $sedangDiproses = Peminjaman::where('alat_id', $alat->id)
            ->whereIn('status', ['pending', 'approved'])
            ->exists();

        if ($sedangDiproses) {
            return back()->with('error', 'Alat tidak dapat dihapus karena masih memiliki pengajuan pending atau sedang dipinjam.');
        }

        if ($alat->foto_path && Storage::disk('public')->exists($alat->foto_path)) {
            Storage::disk('public')->delete($alat->foto_path);
        }

        $namaAlat = $alat->nama_alat;
        $alat->delete();

        ActivityLog::record("Menghapus alat inventaris: {$namaAlat}");

        return back()->with('success', 'Alat berhasil dihapus!');
    }

    public function toggle($id)
    {
        $alat = Alat::where('user_id', auth()->id())->findOrFail($id);

        // Kunci perubahan manual jika sedang ada peminjaman aktif ('approved')
        $sedangDipinjam = Peminjaman::where('alat_id', $alat->id)
            ->where('status', 'approved')
            ->exists();

        if ($sedangDipinjam) {
            return back()->with('error', 'Alat sedang dipinjam mahasiswa. Gunakan tombol Tandai Selesai di tab pengajuan untuk mengembalikan statusnya.');
        }

        if ($alat->status === 'tersedia') {
            $alat->status = 'dipakai';
            $alat->stok_tersedia = 0;
        } else {
            $alat->status = 'tersedia';
            $alat->stok_tersedia = $alat->stok_total ?? 1;
        }

        $alat->save();

        ActivityLog::record("Mengubah status alat {$alat->nama_alat} menjadi {$alat->status}");

        return back()->with('success', 'Status alat berhasil diperbarui!');
    }
}