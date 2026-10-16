<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // auth()->user() mengambil data baris akun yang sedang login di tabel users
        $userRole = auth()->user()->role; 

        if ($userRole === 'admin') {
            // Jika kolom role berisi 'admin', buka view admin
            return view('dashboard.admin'); 
        }

        // Jika kolom role berisi 'peminjam', buka view peminjam
        return view('dashboard.peminjam'); 
    }
}