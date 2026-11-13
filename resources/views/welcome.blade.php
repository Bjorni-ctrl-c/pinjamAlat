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
                <a href="#fitur" class="hover:text-blue-600 transition">Fitur Utama</a>
                <a href="#cara-pakai" class="hover:text-blue-600 transition">Alur Peminjaman</a>
            </nav>

            <!-- Tombol Aksi Kanan -->
            <div class="flex items-center gap-3">
                @if (Route::has('login'))
                @auth
                <a href="{{ url('/dashboard') }}" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold rounded-lg transition shadow-sm">
                    Ke Dashboard
                </a>
                @else
                <a href="{{ route('login') }}" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold rounded-lg transition shadow-sm">
                    Masuk Akun
                </a>
                @endauth
                @endif
            </div>
        </div>
    </header>

    <!-- HERO SECTION -->
    <section class="py-16 md:py-24 px-4 max-w-4xl mx-auto text-center">
        <span class="inline-block px-3.5 py-1.5 bg-blue-50 text-blue-600 border border-blue-200 text-xs font-bold rounded-full mb-6">
            Sistem Peminjaman Inventaris UKM Kampus
        </span>

        <h1 class="text-3xl md:text-5xl font-extrabold text-gray-900 tracking-tight mb-4 leading-tight">
            Pinjam Alat Inventaris UKM Kampus <br class="hidden md:block"> Lebih Praktis & Terintegrasi
        </h1>
        <p class="text-gray-500 text-base md:text-lg mb-8 max-w-2xl mx-auto leading-relaxed">
            Cek ketersediaan barang, ajukan peminjaman secara digital, dan pantau status persetujuan secara real-time langsung dari portal mahasiswa.
        </p>
        <div class="flex items-center justify-center gap-4">
            <a href="{{ auth()->check() ? url('/dashboard') : route('login') }}" class="px-7 py-3.5 bg-blue-600 hover:bg-blue-700 text-white text-sm font-bold rounded-xl shadow-md transition transform hover:-translate-y-0.5">
                Pinjam Alat Sekarang &rarr;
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
                Efisiensi pengelolaan dan peminjaman sarana prasarana antar UKM dalam satu platform kampus.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <!-- Card Fitur 1 -->
            <div class="bg-white p-6 rounded-2xl border border-gray-200 shadow-sm hover:border-blue-200 transition">
                <div class="w-10 h-10 bg-blue-50 text-blue-600 rounded-xl flex items-center justify-center mb-4">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                    </svg>
                </div>
                <h3 class="font-bold text-gray-900 text-base mb-2">Katalog Terpusat</h3>
                <p class="text-xs text-gray-500 leading-relaxed">
                    Cek stok barang dari seluruh UKM kampus dalam satu portal tanpa perlu konfirmasi manual ke sekretariat.
                </p>
            </div>

            <!-- Card Fitur 2 -->
            <div class="bg-white p-6 rounded-2xl border border-gray-200 shadow-sm hover:border-blue-200 transition">
                <div class="w-10 h-10 bg-blue-50 text-blue-600 rounded-xl flex items-center justify-center mb-4">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                    </svg>
                </div>
                <h3 class="font-bold text-gray-900 text-base mb-2">Pengajuan Online</h3>
                <p class="text-xs text-gray-500 leading-relaxed">
                    Form peminjaman digital yang langsung terhubung dan dinotifikasikan ke pengurus Admin UKM pemilik alat.
                </p>
            </div>

            <!-- Card Fitur 3 -->
            <div class="bg-white p-6 rounded-2xl border border-gray-200 shadow-sm hover:border-blue-200 transition">
                <div class="w-10 h-10 bg-blue-50 text-blue-600 rounded-xl flex items-center justify-center mb-4">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z" />
                    </svg>
                </div>
                <h3 class="font-bold text-gray-900 text-base mb-2">Asisten Cerdas</h3>
                <p class="text-xs text-gray-500 leading-relaxed">
                    Dapatkan saran rekomendasi peralatan kegiatan serta bantuan verifikasi surat perpanjangan pinjaman.
                </p>
            </div>

            <!-- Card Fitur 4 -->
            <div class="bg-white p-6 rounded-2xl border border-gray-200 shadow-sm hover:border-blue-200 transition">
                <div class="w-10 h-10 bg-blue-50 text-blue-600 rounded-xl flex items-center justify-center mb-4">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                    </svg>
                </div>
                <h3 class="font-bold text-gray-900 text-base mb-2">Tracking Status</h3>
                <p class="text-xs text-gray-500 leading-relaxed">
                    Pantau posisi status pengajuan (Pending, Approved, Dipakai, Selesai) beserta tenggat pengembaliannya.
                </p>
            </div>
        </div>
    </section>

    <!-- CARA PAKAI SECTION -->
    <section id="cara-pakai" class="py-12 md:py-20 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full border-t border-gray-200">
        <div class="text-center max-w-2xl mx-auto mb-12">
            <h2 class="text-2xl md:text-3xl font-bold text-gray-900 mb-3">
                Alur Peminjaman Alat
            </h2>
            <p class="text-gray-500 text-sm md:text-base">
                4 langkah mudah dari pengajuan hingga pengambilan barang di kampus.
            </p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            <!-- Langkah 1 -->
            <div class="bg-white p-6 rounded-2xl border border-gray-200 shadow-sm relative">
                <div class="w-9 h-9 bg-blue-100 text-blue-600 font-bold rounded-xl flex items-center justify-center mb-4 text-xs">
                    01
                </div>
                <h3 class="font-bold text-gray-900 text-base mb-1">Login Akun</h3>
                <p class="text-xs text-gray-500 leading-relaxed">
                    Masuk menggunakan akun mahasiswa terdaftar atau akun pengurus Admin UKM.
                </p>
            </div>

            <!-- Langkah 2 -->
            <div class="bg-white p-6 rounded-2xl border border-gray-200 shadow-sm relative">
                <div class="w-9 h-9 bg-blue-100 text-blue-600 font-bold rounded-xl flex items-center justify-center mb-4 text-xs">
                    02
                </div>
                <h3 class="font-bold text-gray-900 text-base mb-1">Pilih Barang</h3>
                <p class="text-xs text-gray-500 leading-relaxed">
                    Pilih barang pada katalog yang berstatus <span class="font-bold text-emerald-600">Tersedia</span>.
                </p>
            </div>

            <!-- Langkah 3 -->
            <div class="bg-white p-6 rounded-2xl border border-gray-200 shadow-sm relative">
                <div class="w-9 h-9 bg-blue-100 text-blue-600 font-bold rounded-xl flex items-center justify-center mb-4 text-xs">
                    03
                </div>
                <h3 class="font-bold text-gray-900 text-base mb-1">Isi Pengajuan</h3>
                <p class="text-xs text-gray-500 leading-relaxed">
                    Tentukan tanggal pinjam-kembali serta detail deskripsi keperluan kegiatan.
                </p>
            </div>

            <!-- Langkah 4 -->
            <div class="bg-white p-6 rounded-2xl border border-gray-200 shadow-sm relative">
                <div class="w-9 h-9 bg-blue-100 text-blue-600 font-bold rounded-xl flex items-center justify-center mb-4 text-xs">
                    04
                </div>
                <h3 class="font-bold text-gray-900 text-base mb-1">Ambil Alat</h3>
                <p class="text-xs text-gray-500 leading-relaxed">
                    Setelah pengajuan disetujui, hubungi WhatsApp admin dan ambil alat di lokasi.
                </p>
            </div>
        </div>

        <!-- Banner Aksi Bawah -->
        <div class="mt-12 bg-blue-600 rounded-2xl p-8 text-center text-white shadow-md">
            <h3 class="text-xl font-bold mb-2">Siap Mengajukan Peminjaman Alat?</h3>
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
            <div class="flex items-center gap-4">
                <a href="#fitur" class="hover:text-gray-700 transition">Fitur</a>
                <span>•</span>
                <a href="#cara-pakai" class="hover:text-gray-700 transition">Alur Peminjaman</a>
                <span>•</span>
                <a href="{{ route('login') }}" class="hover:text-gray-700 transition">Masuk</a>
            </div>
        </div>
    </footer>

</body>

</html>