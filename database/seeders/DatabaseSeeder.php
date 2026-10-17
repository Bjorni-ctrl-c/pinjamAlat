<?php

namespace Database\Seeders;

use App\Models\Alat;
use App\Models\Peminjaman;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Akun Admin Berbagai Organisasi
        $adminMusik = User::create([
            'name' => 'Admin UKM Musik',
            'nama_ukm' => 'UKM Musik',
            'email' => 'musik@gmail.com',
            'no_hp' => '081234567890',
            'password' => Hash::make('password123'),
            'role' => 'admin',
        ]);

        $adminBem = User::create([
            'name' => 'Admin BEM',
            'nama_ukm' => 'BEM Fakultas',
            'email' => 'bem@gmail.com',
            'no_hp' => '089876543210',
            'password' => Hash::make('password123'),
            'role' => 'admin',
        ]);

        $adminSinema = User::create([
            'name' => 'Admin UKM Sinema',
            'nama_ukm' => 'UKM Sinema',
            'email' => 'sinema@gmail.com',
            'no_hp' => '082111222333',
            'password' => Hash::make('password123'),
            'role' => 'admin',
        ]);

        // 2. Akun Peminjam (Mahasiswa Umum)
        $peminjam1 = User::create([
            'name' => 'Rina Putri',
            'email' => 'rina@kampus.ac.id',
            'no_hp' => '085712345678',
            'password' => Hash::make('password123'),
            'role' => 'peminjam',
        ]);

        $peminjam2 = User::create([
            'name' => 'Budi Santoso',
            'email' => 'budi@kampus.ac.id',
            'no_hp' => '088899990000',
            'password' => Hash::make('password123'),
            'role' => 'peminjam',
        ]);

        // 3. Inventaris Milik UKM Musik
        Alat::create([
            'user_id' => $adminMusik->id,
            'nama_alat' => 'Gitar Akustik Yamaha',
            'kategori' => 'Musik',
            'status' => 'dipakai',
        ]);

        $keyboard = Alat::create([
            'user_id' => $adminMusik->id,
            'nama_alat' => 'Keyboard Roland',
            'kategori' => 'Musik',
            'status' => 'tersedia',
        ]);

        // 4. Inventaris Milik BEM Fakultas
        $proyektor = Alat::create([
            'user_id' => $adminBem->id,
            'nama_alat' => 'Proyektor Epson HD',
            'kategori' => 'Elektronik',
            'status' => 'tersedia',
        ]);

        Alat::create([
            'user_id' => $adminBem->id,
            'nama_alat' => 'Tenda Komando 4x6M',
            'kategori' => 'Outdoor',
            'status' => 'tersedia',
        ]);

        // 5. Inventaris Milik UKM Sinema
        Alat::create([
            'user_id' => $adminSinema->id,
            'nama_alat' => 'Kamera Sony A6400',
            'kategori' => 'Fotografi',
            'status' => 'tersedia',
        ]);

        // 6. Data Pengajuan Peminjaman Sample
        // - Mahasiswa pinjam ke UKM Musik
        Peminjaman::create([
            'user_id' => $peminjam1->id,
            'alat_id' => $keyboard->id,
            'alasan_pinjam' => 'Open Mic Himpunan',
            'tgl_pinjam' => now()->toDateString(),
            'tgl_kembali' => now()->addDays(5)->toDateString(),
            'status' => 'pending',
        ]);

        // - Admin UKM Musik pinjam Proyektor milik BEM
        Peminjaman::create([
            'user_id' => $adminMusik->id,
            'alat_id' => $proyektor->id,
            'alasan_pinjam' => 'Malam Keakraban Anggota Baru',
            'tgl_pinjam' => now()->addDays(1)->toDateString(),
            'tgl_kembali' => now()->addDays(3)->toDateString(),
            'status' => 'pending',
        ]);
    }
}
