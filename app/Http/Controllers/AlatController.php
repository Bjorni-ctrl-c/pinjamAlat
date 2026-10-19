<?php

namespace App\Http\Controllers;

use App\Models\Alat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AlatController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'nama_alat' => 'required|string|max:255',
            'kategori'  => 'required|string|max:255',
            'foto'      => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $fotoPath = null;
        if ($request->hasFile('foto')) {
            $fotoPath = $request->file('foto')->store('alat-images', 'public');
        }

        Alat::create([
            'user_id'   => auth()->id(),
            'nama_alat' => $request->nama_alat,
            'kategori'  => $request->kategori,
            'status'    => 'tersedia',
            'foto_path' => $fotoPath,
        ]);

        return back()->with('success', 'Alat berhasil ditambahkan ke inventaris!');
    }

    public function update(Request $request, $id)
    {
        $alat = Alat::where('user_id', auth()->id())->findOrFail($id);

        $request->validate([
            'nama_alat' => 'required|string|max:255',
            'kategori'  => 'required|string|max:255',
            'foto'      => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if ($request->hasFile('foto')) {
            if ($alat->foto_path && Storage::disk('public')->exists($alat->foto_path)) {
                Storage::disk('public')->delete($alat->foto_path);
            }
            $alat->foto_path = $request->file('foto')->store('alat-images', 'public');
        }

        $alat->update([
            'nama_alat' => $request->nama_alat,
            'kategori'  => $request->kategori,
        ]);

        return back()->with('success', 'Data alat berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $alat = Alat::where('user_id', auth()->id())->findOrFail($id);

        if ($alat->foto_path && Storage::disk('public')->exists($alat->foto_path)) {
            Storage::disk('public')->delete($alat->foto_path);
        }

        $alat->delete();

        return back()->with('success', 'Alat berhasil dihapus!');
    }

    public function toggle($id)
    {
        $alat = Alat::where('user_id', auth()->id())->findOrFail($id);
        $alat->status = $alat->status === 'tersedia' ? 'dipakai' : 'tersedia';
        $alat->save();

        return back()->with('success', 'Status alat berhasil diperbarui!');
    }
}