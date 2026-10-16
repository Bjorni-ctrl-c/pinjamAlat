<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ config('app.name', 'PinjamAlat') }} - Katalog Stok Alat Kampus</title>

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
                <a href="#katalog" class="hover:text-blue-600 transition">Katalog Lintas UKM</a>
            </nav>

            <!-- Tombol Aksi Kanan -->
            <div class="flex items-center gap-3">
                <a href="#" class="inline-flex items-center gap-1.5 px-3.5 py-1.5 border border-blue-400 bg-white hover:bg-blue-50 text-blue-600 text-sm font-medium rounded-lg transition shadow-sm">
                    🤖 Tanya AI
                </a>

                @if (Route::has('login'))
                    @auth
                        <a href="{{ url('/dashboard') }}" class="px-4 py-1.5 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-lg transition shadow-sm">
                            Dashboard
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="px-4 py-1.5 text-gray-800 hover:text-gray-900 text-sm font-medium border border-gray-300 rounded-lg bg-white hover:bg-gray-50 transition">
                            Masuk
                        </a>

                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="px-4 py-1.5 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-lg transition shadow-sm">
                                Daftar
                            </a>
                        @endif
                    @endauth
                @endif
            </div>
        </div>
    </header>

    <!-- HERO SECTION -->
    <section class="py-16 md:py-20 px-4 max-w-4xl mx-auto text-center">
        <h1 class="text-3xl md:text-5xl font-extrabold text-gray-900 tracking-tight mb-4 leading-tight">
            Informasi Stok Inventaris Alat Lintas UKM Kampus
        </h1>
        <p class="text-gray-500 text-base md:text-lg mb-8 max-w-2xl mx-auto leading-relaxed">
            Cek ketersediaan alat dari berbagai UKM kampus secara real-time, ajukan peminjaman, dan pantau statusnya dalam satu tempat.
        </p>
        <div class="flex items-center justify-center gap-4">
            <a href="#katalog" class="px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold rounded-lg shadow-sm transition">
                Jelajahi Katalog
            </a>
            <a href="#" class="px-6 py-3 bg-white hover:bg-blue-50 text-blue-600 border border-blue-400 text-sm font-semibold rounded-lg shadow-sm transition">
                Tanya AI Assistant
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

    <!-- MAIN KATALOG SECTION -->
    <main id="katalog" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 pb-20 w-full border-t border-gray-200">
        <!-- Section Header + Dropdown Filter -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8">
            <h2 class="text-2xl font-bold text-gray-900">Katalog Alat Lintas UKM</h2>
            
            <div class="w-full sm:w-60">
                <select class="w-full bg-white border border-gray-300 text-gray-600 text-sm rounded-lg px-3.5 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 shadow-sm">
                    <option value="">Semua UKM</option>
                    <option value="1">UKM Fotografi</option>
                    <option value="2">BEM</option>
                    <option value="3">UKM Sinema</option>
                    <option value="4">UKM Musik</option>
                </select>
            </div>
        </div>

        <!-- Grid Cards Katalog -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">

            <!-- Card 1 -->
            <div class="bg-white border border-gray-200 rounded-2xl overflow-hidden shadow-sm flex flex-col justify-between">
                <div>
                    <!-- Container Foto Placeholder Silang -->
                    <div class="bg-[#E5E7EB] h-48 w-full flex items-center justify-center text-gray-500 font-normal relative border-b border-gray-100">
                        <svg class="absolute inset-0 w-full h-full stroke-gray-300" stroke-width="1">
                            <line x1="0" y1="0" x2="100%" y2="100%" />
                            <line x1="100%" y1="0" x2="0" y2="100%" />
                        </svg>
                        <span class="text-sm z-10 text-gray-600">Foto Alat</span>
                    </div>

                    <!-- Detail Content -->
                    <div class="p-5">
                        <h3 class="font-bold text-gray-900 text-base mb-3 leading-snug">
                            Kamera Mirrorless Sony A6000
                        </h3>
                        <div class="mb-3">
                            <span class="inline-block px-3 py-1 bg-blue-50 text-blue-600 text-xs font-medium rounded-full border border-blue-100">
                                UKM Fotografi
                            </span>
                        </div>
                        <div class="mb-4">
                            <span class="inline-block px-4 py-1.5 bg-[#00B050] text-white text-xs font-semibold rounded-full">
                                Tersedia
                            </span>
                        </div>
                        <p class="text-xs text-gray-500 flex items-center gap-1.5">
                            <span class="text-red-500">📍</span>
                            <span>Sekre UKM Foto, Gedung B Lt.2</span>
                        </p>
                    </div>
                </div>

                <div class="p-5 pt-0">
                    <a href="{{ route('login') }}" class="block w-full text-center py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-semibold text-sm rounded-xl transition shadow-sm">
                        Ajukan Pinjam
                    </a>
                </div>
            </div>

            <!-- Card 2 -->
            <div class="bg-white border border-gray-200 rounded-2xl overflow-hidden shadow-sm flex flex-col justify-between">
                <div>
                    <div class="bg-[#E5E7EB] h-48 w-full flex items-center justify-center text-gray-500 font-normal relative border-b border-gray-100">
                        <svg class="absolute inset-0 w-full h-full stroke-gray-300" stroke-width="1">
                            <line x1="0" y1="0" x2="100%" y2="100%" />
                            <line x1="100%" y1="0" x2="0" y2="100%" />
                        </svg>
                        <span class="text-sm z-10 text-gray-600">Foto Alat</span>
                    </div>

                    <div class="p-5">
                        <h3 class="font-bold text-gray-900 text-base mb-3 leading-snug">
                            Sound System Portable
                        </h3>
                        <div class="mb-3">
                            <span class="inline-block px-3 py-1 bg-blue-50 text-blue-600 text-xs font-medium rounded-full border border-blue-100">
                                BEM
                            </span>
                        </div>
                        <div class="mb-4">
                            <span class="inline-block px-4 py-1.5 bg-[#D97706] text-white text-xs font-semibold rounded-full">
                                Dipakai s/d 20 Okt
                            </span>
                        </div>
                        <p class="text-xs text-gray-500 flex items-center gap-1.5">
                            <span class="text-red-500">📍</span>
                            <span>Sekre BEM, Gedung A Lt.1</span>
                        </p>
                    </div>
                </div>

                <div class="p-5 pt-0">
                    <a href="{{ route('login') }}" class="block w-full text-center py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-semibold text-sm rounded-xl transition shadow-sm">
                        Ajukan Pinjam
                    </a>
                </div>
            </div>

            <!-- Card 3 -->
            <div class="bg-white border border-gray-200 rounded-2xl overflow-hidden shadow-sm flex flex-col justify-between">
                <div>
                    <div class="bg-[#E5E7EB] h-48 w-full flex items-center justify-center text-gray-500 font-normal relative border-b border-gray-100">
                        <svg class="absolute inset-0 w-full h-full stroke-gray-300" stroke-width="1">
                            <line x1="0" y1="0" x2="100%" y2="100%" />
                            <line x1="100%" y1="0" x2="0" y2="100%" />
                        </svg>
                        <span class="text-sm z-10 text-gray-600">Foto Alat</span>
                    </div>

                    <div class="p-5">
                        <h3 class="font-bold text-gray-900 text-base mb-3 leading-snug">
                            Proyektor Epson EB-X500
                        </h3>
                        <div class="mb-3">
                            <span class="inline-block px-3 py-1 bg-blue-50 text-blue-600 text-xs font-medium rounded-full border border-blue-100">
                                UKM Sinema
                            </span>
                        </div>
                        <div class="mb-4">
                            <span class="inline-block px-4 py-1.5 bg-[#00B050] text-white text-xs font-semibold rounded-full">
                                Tersedia
                            </span>
                        </div>
                        <p class="text-xs text-gray-500 flex items-center gap-1.5">
                            <span class="text-red-500">📍</span>
                            <span>Sekre UKM Sinema, Gedung B Lt.3</span>
                        </p>
                    </div>
                </div>

                <div class="p-5 pt-0">
                    <a href="{{ route('login') }}" class="block w-full text-center py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-semibold text-sm rounded-xl transition shadow-sm">
                        Ajukan Pinjam
                    </a>
                </div>
            </div>

            <!-- Card 4 -->
            <div class="bg-white border border-gray-200 rounded-2xl overflow-hidden shadow-sm flex flex-col justify-between">
                <div>
                    <div class="bg-[#E5E7EB] h-48 w-full flex items-center justify-center text-gray-500 font-normal relative border-b border-gray-100">
                        <svg class="absolute inset-0 w-full h-full stroke-gray-300" stroke-width="1">
                            <line x1="0" y1="0" x2="100%" y2="100%" />
                            <line x1="100%" y1="0" x2="0" y2="100%" />
                        </svg>
                        <span class="text-sm z-10 text-gray-600">Foto Alat</span>
                    </div>

                    <div class="p-5">
                        <h3 class="font-bold text-gray-900 text-base mb-3 leading-snug">
                            Gitar Akustik Yamaha
                        </h3>
                        <div class="mb-3">
                            <span class="inline-block px-3 py-1 bg-blue-50 text-blue-600 text-xs font-medium rounded-full border border-blue-100">
                                UKM Musik
                            </span>
                        </div>
                        <div class="mb-4">
                            <span class="inline-block px-4 py-1.5 bg-[#D97706] text-white text-xs font-semibold rounded-full">
                                Dipakai s/d 20 Okt
                            </span>
                        </div>
                        <p class="text-xs text-gray-500 flex items-center gap-1.5">
                            <span class="text-red-500">📍</span>
                            <span>Sekre UKM Musik, Gedung C Lt.1</span>
                        </p>
                    </div>
                </div>

                <div class="p-5 pt-0">
                    <a href="{{ route('login') }}" class="block w-full text-center py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-semibold text-sm rounded-xl transition shadow-sm">
                        Ajukan Pinjam
                    </a>
                </div>
            </div>

        </div>
    </main>

    <!-- FOOTER -->
    <footer class="w-full bg-white border-t border-gray-200 py-6 mt-auto">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-gray-500">
            <p>© {{ date('Y') }} PinjamAlat. Hak cipta dilindungi.</p>
            <div class="flex items-center gap-1.5">
                <a href="#fitur" class="hover:text-gray-700 transition">Fitur</a>
                <span>|</span>
                <a href="#katalog" class="hover:text-gray-700 transition">Katalog</a>
                <span>|</span>
                <a href="#" class="hover:text-gray-700 transition">Tanya AI</a>
                <span>|</span>
                <a href="{{ route('login') }}" class="hover:text-gray-700 transition">Masuk</a>
            </div>
        </div>
    </footer>

</body>
</html>