<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ config('app.name', 'PinjamAlat') }} - Peminjaman Alat UKM Kampus</title>

    <!-- Styles / Scripts -->
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
    <script src="https://cdn.tailwindcss.com"></script>
    @endif
</head>

<body class="bg-[#F8FAFC] text-gray-900 font-sans antialiased min-h-screen flex flex-col justify-between">

    <!-- NAVBAR HEADER -->
    <header class="w-full bg-white border-b border-gray-200 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
            <!-- Logo Brand -->
            <a href="{{ url('/') }}" class="flex items-center gap-2.5">
                <div class="w-7 h-7 bg-blue-600 rounded-md flex items-center justify-center text-white font-bold text-sm">
                    <span class="w-3 h-3 bg-white rounded-sm inline-block"></span>
                </div>
                <span class="text-xl font-bold text-gray-900 tracking-tight">PinjamAlat</span>
            </a>

            <!-- Navigasi Tengah -->
            <nav class="hidden md:flex items-center gap-8 text-sm font-medium text-gray-600">
                <a href="#fitur" class="hover:text-blue-600 transition">Fitur</a>
                <a href="#cara-pakai" class="hover:text-blue-600 transition">Cara Pakai</a>
            </nav>

            <!-- Tombol Aksi Kanan -->
            <div class="flex items-center gap-3">
                @if (Route::has('login'))
                @auth
                <a href="{{ url('/dashboard') }}" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold rounded-lg transition shadow-sm">
                    Dashboard
                </a>
                @else
                <a href="{{ route('login') }}" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold rounded-lg transition shadow-sm">
                    Mau Pinjam
                </a>
                @endauth
                @endif
            </div>
        </div>
    </header>

    <!-- HERO SECTION -->
    <section class="py-16 md:py-24 px-4 max-w-4xl mx-auto text-center">
        <span class="inline-block px-3.5 py-1.5 bg-blue-50 text-blue-600 border border-blue-200 text-xs font-bold rounded-full mb-6">
            Sistem Peminjaman Inventaris UKM
        </span>

        <h1 class="text-3xl md:text-5xl font-extrabold text-gray-900 tracking-tight mb-4 leading-tight">
            Pinjam Alat Inventaris UKM Kampus <br class="hidden md:block"> Jadi Lebih Praktis & Terintegrasi
        </h1>
        <p class="text-gray-500 text-base md:text-lg mb-8 max-w-2xl mx-auto leading-relaxed">
            Cek ketersediaan alat, ajukan peminjaman secara digital, dan pantau statusnya secara real-time langsung dari akun mahasiswa kamu.
        </p>
        <div class="flex items-center justify-center gap-4">
            <a href="{{ auth()->check() ? url('/dashboard') : route('login') }}" class="px-7 py-3.5 bg-blue-600 hover:bg-blue-700 text-white text-sm font-bold rounded-xl shadow-md hover:shadow-blue-500/20 transition transform hover:-translate-y-0.5">
                Mau Pinjam Sekarang &rarr;
            </a>
            <a href="#cara-pakai" class="px-6 py-3.5 bg-white hover:bg-gray-50 text-gray-700 border border-gray-300 text-sm font-semibold rounded-xl shadow-sm transition">
                Lihat Alur Pinjam
            </a>
        </div>
    </section>

    <!-- FITUR SECTION -->
    <section id="fitur" class="py-12 md:py-16 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full border-t border-gray-200">
        <div class="text-center max-w-2xl mx-auto mb-12">
            <h2 class="text-2xl md:text-3xl font-bold text-gray-900 mb-3">
                Fitur Unggulan PinjamAlat
            </h2>
            <p class="text-gray-500 text-sm md:text-base">
                Solusi praktis untuk efisiensi pengelolaan dan peminjaman sarana prasarana antar UKM di kampus.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <!-- Card Fitur 1 -->
            <div class="bg-white p-6 rounded-2xl border border-gray-200 shadow-sm hover:shadow-md transition">
                <div class="w-12 h-12 bg-blue-50 text-blue-600 rounded-xl flex items-center justify-center text-xl mb-4 font-bold">
                    📦
                </div>
                <h3 class="font-bold text-gray-900 text-base mb-2">Katalog Terpusat</h3>
                <p class="text-xs text-gray-500 leading-relaxed">
                    Cari dan cek stok alat dari seluruh UKM kampus dalam satu halaman tanpa perlu datang langsung ke sekretariat.
                </p>
            </div>

            <!-- Card Fitur 2 -->
            <div class="bg-white p-6 rounded-2xl border border-gray-200 shadow-sm hover:shadow-md transition">
                <div class="w-12 h-12 bg-blue-50 text-blue-600 rounded-xl flex items-center justify-center text-xl mb-4 font-bold">
                    ⚡
                </div>
                <h3 class="font-bold text-gray-900 text-base mb-2">Pengajuan Online</h3>
                <p class="text-xs text-gray-500 leading-relaxed">
                    Proses peminjaman alat ringkas dan cepat secara digital, langsung terhubung ke pengurus UKM terkait.
                </p>
            </div>

            <!-- Card Fitur 3 -->
            <div class="bg-white p-6 rounded-2xl border border-gray-200 shadow-sm hover:shadow-md transition">
                <div class="w-12 h-12 bg-blue-50 text-blue-600 rounded-xl flex items-center justify-center text-xl mb-4 font-bold">
                    🤖
                </div>
                <h3 class="font-bold text-gray-900 text-base mb-2">AI Assistant</h3>
                <p class="text-xs text-gray-500 leading-relaxed">
                    Tanyakan rekomendasi alat kegiatan atau cek jadwal ketersediaan barang secara otomatis lewat asisten AI.
                </p>
            </div>

            <!-- Card Fitur 4 -->
            <div class="bg-white p-6 rounded-2xl border border-gray-200 shadow-sm hover:shadow-md transition">
                <div class="w-12 h-12 bg-blue-50 text-blue-600 rounded-xl flex items-center justify-center text-xl mb-4 font-bold">
                    📊
                </div>
                <h3 class="font-bold text-gray-900 text-base mb-2">Tracking Status</h3>
                <p class="text-xs text-gray-500 leading-relaxed">
                    Pantau status barang apakah sedang tersedia atau dipakai, beserta tanggal pasti pengembaliannya secara cermat.
                </p>
            </div>
        </div>
    </section>

    <!-- CARA PAKAI SECTION (PENGGANTI KATALOG PUBLIC) -->
    <section id="cara-pakai" class="py-12 md:py-20 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full border-t border-gray-200">
        <div class="text-center max-w-2xl mx-auto mb-12">
            <h2 class="text-2xl md:text-3xl font-bold text-gray-900 mb-3">
                Cara Pakai / Alur Peminjaman
            </h2>
            <p class="text-gray-500 text-sm md:text-base">
                4 langkah mudah untuk mulai meminjam barang dan perlengkapan UKM kampus.
            </p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            <!-- Langkah 1 -->
            <div class="bg-white p-6 rounded-2xl border border-gray-200 shadow-sm relative">
                <div class="w-10 h-10 bg-blue-100 text-blue-600 font-bold rounded-xl flex items-center justify-center mb-4 text-sm">
                    01
                </div>
                <h3 class="font-bold text-gray-900 text-base mb-1">Login Akun</h3>
                <p class="text-xs text-gray-500 leading-relaxed">
                    Masuk menggunakan akun mahasiswa atau akun Admin UKM yang terdaftar.
                </p>
            </div>

            <!-- Langkah 2 -->
            <div class="bg-white p-6 rounded-2xl border border-gray-200 shadow-sm relative">
                <div class="w-10 h-10 bg-blue-100 text-blue-600 font-bold rounded-xl flex items-center justify-center mb-4 text-sm">
                    02
                </div>
                <h3 class="font-bold text-gray-900 text-base mb-1">Pilih Alat</h3>
                <p class="text-xs text-gray-500 leading-relaxed">
                    Buka katalog di dashboard dan pilih alat yang berstatus **Tersedia**.
                </p>
            </div>

            <!-- Langkah 3 -->
            <div class="bg-white p-6 rounded-2xl border border-gray-200 shadow-sm relative">
                <div class="w-10 h-10 bg-blue-100 text-blue-600 font-bold rounded-xl flex items-center justify-center mb-4 text-sm">
                    03
                </div>
                <h3 class="font-bold text-gray-900 text-base mb-1">Ajukan Pinjam</h3>
                <p class="text-xs text-gray-500 leading-relaxed">
                    Isi deskripsi keperluan kegiatan dan tentukan tanggal pengembaliannya.
                </p>
            </div>

            <!-- Langkah 4 -->
            <div class="bg-white p-6 rounded-2xl border border-gray-200 shadow-sm relative">
                <div class="w-10 h-10 bg-blue-100 text-blue-600 font-bold rounded-xl flex items-center justify-center mb-4 text-sm">
                    04
                </div>
                <h3 class="font-bold text-gray-900 text-base mb-1">Ambil Alat</h3>
                <p class="text-xs text-gray-500 leading-relaxed">
                    Setelah disetujui Admin UKM, ambil alat langsung di sekretariat terkait.
                </p>
            </div>
        </div>

        <!-- Banner Aksi Bawah -->
        <div class="mt-12 bg-blue-600 rounded-2xl p-8 text-center text-white shadow-lg">
            <h3 class="text-xl font-bold mb-2">Siap untuk mengajukan peminjaman alat?</h3>
            <p class="text-blue-100 text-xs sm:text-sm mb-6">Masuk ke sistem untuk melihat seluruh katalog inventaris aktif.</p>
            <a href="{{ auth()->check() ? url('/dashboard') : route('login') }}" class="inline-block px-6 py-3 bg-white text-blue-600 hover:bg-blue-50 font-bold text-xs sm:text-sm rounded-xl transition shadow-sm">
                Masuk ke Dashboard Katalog
            </a>
        </div>
    </section>

    <!-- FOOTER -->
    <footer class="w-full bg-white border-t border-gray-200 py-6 mt-auto">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-gray-500">
            <p>© {{ date('Y') }} PinjamAlat. Hak cipta dilindungi.</p>
            <div class="flex items-center gap-2">
                <a href="#fitur" class="hover:text-gray-700 transition">Fitur</a>
                <span>|</span>
                <a href="#cara-pakai" class="hover:text-gray-700 transition">Cara Pakai</a>
                <span>|</span>
                <a href="{{ route('login') }}" class="hover:text-gray-700 transition">Masuk</a>
            </div>
        </div>
    </footer>

</body>

</html>