<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Akun Admin
        User::create([
            'name' => 'Admin UKM',
            'email' => 'admin@gmail.com',
            'password' => Hash::make('password123'),
            'role' => 'admin',
        ]);

        // 2. Akun Peminjam (Mahasiswa)
        User::create([
            'name' => 'Budi Peminjam',
            'email' => 'peminjam@gmail.com',
            'password' => Hash::make('password123'),
            'role' => 'peminjam',
        ]);
    }
}
