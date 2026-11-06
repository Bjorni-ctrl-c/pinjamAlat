<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Super Admin Kampus
        User::create([
            'name' => 'Super Admin Kampus',
            'email' => 'superadmin@gmail.com',
            'password' => Hash::make('password123'),
            'role' => 'super_admin',
            'no_hp' => '081122334455',
        ]);

        // 2. Admin UKM Musik
        User::create([
            'name' => 'Admin UKM Musik',
            'nama_ukm' => 'UKM Musik',
            'email' => 'musik@gmail.com',
            'password' => Hash::make('password123'),
            'role' => 'admin_ukm',
            'no_hp' => '081234567890',
        ]);

        // 3. Admin BEM
        User::create([
            'name' => 'Admin BEM',
            'nama_ukm' => 'BEM Fakultas',
            'email' => 'bem@gmail.com',
            'password' => Hash::make('password123'),
            'role' => 'admin_ukm',
            'no_hp' => '089876543210',
        ]);

        // 4. Admin UKM Sinema
        User::create([
            'name' => 'Admin UKM Sinema',
            'nama_ukm' => 'UKM Sinema',
            'email' => 'sinema@gmail.com',
            'password' => Hash::make('password123'),
            'role' => 'admin_ukm',
            'no_hp' => '082111222333',
        ]);

        // 5. Mahasiswa / Peminjam 1
        User::create([
            'name' => 'Rina Putri',
            'email' => 'rina@kampus.ac.id',
            'password' => Hash::make('password123'),
            'role' => 'mahasiswa',
            'no_hp' => '085712345678',
        ]);

        // 6. Mahasiswa / Peminjam 2
        User::create([
            'name' => 'Budi Santoso',
            'email' => 'budi@kampus.ac.id',
            'password' => Hash::make('password123'),
            'role' => 'mahasiswa',
            'no_hp' => '088899990000',
        ]);
    }
}