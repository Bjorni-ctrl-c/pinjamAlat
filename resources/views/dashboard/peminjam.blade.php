<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Dashboard Peminjam - {{ config('app.name', 'PinjamAlat') }}</title>

    <!-- Styles & Scripts -->
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
    <script src="https://cdn.tailwindcss.com"></script>
    @endif
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        [x-cloak] {
            display: none !important;
        }
    </style>
</head>

<body x-data="{
    activeTab: 'katalog',
    searchQuery: '',
    showModalDetail: false,
    showModalPinjam: false,
    showModalCancel: false,
    showModalPerpanjangan: false,
    showModalProfile: false,
    showModalLogout: false,
    selectedAlat: null,
    pinjamData: { id: '', nama_alat: '', nama_organisasi: '', stok_tersedia: 1 },
    cancelData: { id: '', nama_alat: '' },
    perpanjanganData: { id: '', nama_alat: '', tgl_kembali: '' },

    // STATE & FUNGSI GEMINI AI
    aiPrompt: '',
    aiLoading: false,
    aiError: '',
    aiResult: null,
    async tanyaAi() {
        if (!this.aiPrompt.trim() || this.aiLoading) return;
        this.aiLoading = true;
        this.aiError = '';
        this.aiResult = null;

        try {
            const res = await fetch('{{ route('ai.rekomendasi') }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content
                },
                body: JSON.stringify({ kebutuhan: this.aiPrompt })
            });
            const data = await res.json();
            if (!res.ok) {
                this.aiError = data.message || 'Gagal mendapatkan rekomendasi AI.';
            } else {
                this.aiResult = data;
            }
        } catch (err) {
            this.aiError = 'Koneksi terputus saat menghubungi server.';
        } finally {
            this.aiLoading = false;
        }
    }
}" class="bg-[#F8FAFC] text-gray-900 font-sans antialiased min-h-screen flex flex-col justify-between">

    <!-- NAVBAR HEADER -->
    <header class="w-full bg-white border-b border-gray-200 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
            <!-- Logo Brand -->
            <a href="{{ url('/') }}" class="flex items-center gap-2.5">
                <div class="w-7 h-7 bg-blue-600 rounded-md flex items-center justify-center text-white font-bold text-sm">
                    <span class="w-3 h-3 bg-white rounded-sm inline-block"></span>
                </div>
                <div class="flex items-center gap-2">
                    <span class="text-xl font-bold text-gray-900 tracking-tight">PinjamAlat</span>
                    <span class="hidden sm:inline-block px-2 py-0.5 bg-blue-50 text-blue-600 border border-blue-200 text-[10px] font-bold rounded-full">
                        Portal Mahasiswa
                    </span>
                </div>
            </a>

            <!-- User Info, Edit Profil & Logout Modal Trigger -->
            <div class="flex items-center gap-3">
                <div class="text-right hidden sm:block mr-1">
                    <p class="text-xs font-bold text-gray-900 leading-tight">{{ auth()->user()->name }}</p>
                    <p class="text-[11px] text-gray-500 leading-tight">{{ auth()->user()->email }}</p>
                </div>

                <button type="button" @click="showModalProfile = true"
                    class="inline-flex items-center gap-1.5 px-3.5 py-2 bg-blue-50 hover:bg-blue-100 text-blue-700 border border-blue-200 text-xs font-semibold rounded-lg transition">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                    </svg>
                    Edit Profil
                </button>

                <button type="button" @click="showModalLogout = true"
                    class="px-3.5 py-2 bg-gray-100 hover:bg-red-50 hover:text-red-600 text-gray-700 text-xs font-semibold rounded-lg transition">
                    Keluar
                </button>
            </div>
        </div>
    </header>

    <!-- MAIN CONTENT -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 w-full flex-1">

        <!-- Flash Message Success & Error -->
        @if (session('success'))
        <div class="mb-6 p-4 bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs sm:text-sm font-semibold rounded-xl flex items-center justify-between shadow-sm">
            <span>{{ session('success') }}</span>
        </div>
        @endif

        @if (session('error'))
        <div class="mb-6 p-4 bg-red-50 border border-red-200 text-red-800 text-xs sm:text-sm font-semibold rounded-xl flex items-center justify-between shadow-sm">
            <span>{{ session('error') }}</span>
        </div>
        @endif

        <!-- TAB NAVIGATION -->
        <div class="flex border-b border-gray-200 mb-8 gap-8 text-sm font-medium">
            <button @click="activeTab = 'katalog'"
                :class="activeTab === 'katalog' ? 'border-blue-600 text-blue-600 font-bold' : 'border-transparent text-gray-500 hover:text-gray-700'"
                class="pb-3 border-b-2 transition flex items-center gap-2">
                Katalog Alat UKM
            </button>

            <button @click="activeTab = 'pinjaman'"
                :class="activeTab === 'pinjaman' ? 'border-blue-600 text-blue-600 font-bold' : 'border-transparent text-gray-500 hover:text-gray-700'"
                class="pb-3 border-b-2 transition flex items-center gap-2">
                Status Pinjaman Saya
                <span class="px-2 py-0.5 bg-blue-50 text-blue-600 border border-blue-200 text-xs font-bold rounded-full">
                    {{ $pinjamanSaya->count() }}
                </span>
            </button>
        </div>

        <!-- ==================== TAB 1: KATALOG ALAT ==================== -->
        <div x-show="activeTab === 'katalog'" class="space-y-6">
            <!-- Filter & Searching Container -->
            <div class="bg-white p-6 rounded-2xl border border-gray-200 shadow-sm flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <h2 class="text-lg font-bold text-gray-900">Katalog Inventaris UKM</h2>
                    <p class="text-xs text-gray-500 mt-0.5">Cek ketersediaan stok dan ajukan peminjaman sarana prasarana UKM kampus.</p>
                </div>
                <div class="w-full sm:w-80">
                    <input type="text" x-model="searchQuery" placeholder="Cari nama barang, kategori, atau UKM..."
                        class="w-full px-4 py-2 border border-gray-300 rounded-xl text-xs sm:text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 shadow-sm transition">
                </div>
            </div>

            <!-- ==================== ASISTEN PAKET ALAT GEMINI AI ==================== -->
            <div class="bg-gradient-to-r from-blue-50 via-indigo-50 to-white p-6 rounded-2xl border border-blue-200 shadow-sm">
                <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                    <div class="max-w-xl">
                        <div class="inline-flex items-center gap-1.5 px-2.5 py-0.5 bg-blue-600 text-white text-[10px] font-bold uppercase tracking-wider rounded-full mb-2">
                            ✨ Asisten AI PinjamAlat
                        </div>
                        <h3 class="text-base font-bold text-gray-900">Bingung Butuh Alat Apa Saja untuk Acaramu?</h3>
                        <p class="text-xs text-gray-600 mt-0.5">Jelaskan konsep kegiatanmu, AI akan mencarikan paket alat yang tersedia dari inventaris UKM.</p>

                        <!-- Contoh Cepat -->
                        <div class="flex flex-wrap items-center gap-1.5 mt-2.5">
                            <span class="text-[11px] text-gray-400 font-medium">Coba:</span>
                            <button type="button" @click="aiPrompt = 'Seminar kampus di aula butuh sound system dan dokumentasi'; tanyaAi()"
                                class="px-2.5 py-1 bg-white hover:bg-blue-50 text-blue-700 border border-blue-200 rounded-full text-[11px] font-medium transition">
                                Seminar & Dokumentasi
                            </button>
                            <button type="button" @click="aiPrompt = 'Turnamen futsal antar mahasiswa di lapangan'; tanyaAi()"
                                class="px-2.5 py-1 bg-white hover:bg-blue-50 text-blue-700 border border-blue-200 rounded-full text-[11px] font-medium transition">
                                Turnamen Olahraga
                            </button>
                            <button type="button" @click="aiPrompt = 'Pentas seni musik akustik malam hari'; tanyaAi()"
                                class="px-2.5 py-1 bg-white hover:bg-blue-50 text-blue-700 border border-blue-200 rounded-full text-[11px] font-medium transition">
                                Pentas Seni / Musik
                            </button>
                        </div>
                    </div>

                    <form @submit.prevent="tanyaAi()" class="flex flex-col sm:flex-row gap-2 w-full lg:w-auto lg:min-w-[430px]">
                        <input type="text" x-model="aiPrompt" placeholder="Tulis deskripsi kegiatan kamu..."
                            class="flex-1 px-4 py-2.5 bg-white border border-blue-200 rounded-xl text-xs sm:text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 shadow-sm">
                        <button type="submit" :disabled="aiLoading || !aiPrompt.trim()"
                            class="px-4 py-2.5 bg-blue-600 hover:bg-blue-700 disabled:bg-blue-300 text-white text-xs font-semibold rounded-xl transition shadow-sm whitespace-nowrap">
                            <span x-show="!aiLoading">Rekomendasikan</span>
                            <span x-show="aiLoading" x-cloak>Menganalisis...</span>
                        </button>
                    </form>
                </div>

                <!-- Pesan Error AI -->
                <template x-if="aiError">
                    <div class="mt-4 p-3 bg-red-50 border border-red-200 text-red-700 text-xs font-semibold rounded-xl" x-text="aiError"></div>
                </template>

                <!-- Hasil Rekomendasi AI -->
                <template x-if="aiResult">
                    <div class="mt-5 pt-5 border-t border-blue-200/70 space-y-4">
                        <div class="flex items-start justify-between gap-4">
                            <p class="text-xs sm:text-sm text-gray-800 font-medium bg-white/80 p-3.5 rounded-xl border border-blue-100 flex-1" x-text="aiResult.ringkasan"></p>
                            <button type="button" @click="aiResult = null; aiPrompt = ''" class="text-xs text-gray-400 hover:text-gray-600 font-semibold">Tutup</button>
                        </div>

                        <template x-if="aiResult.rekomendasi && aiResult.rekomendasi.length > 0">
                            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                                <template x-for="item in aiResult.rekomendasi" :key="item.id">
                                    <div class="bg-white p-4 rounded-xl border border-blue-100 shadow-sm flex flex-col justify-between gap-3">
                                        <div>
                                            <div class="flex items-center justify-between gap-2 mb-1.5">
                                                <span class="px-2 py-0.5 bg-blue-50 text-blue-600 text-[10px] font-semibold rounded-full" x-text="item.kategori"></span>
                                                <span x-show="(item.stok_tersedia ?? 1) > 0" class="text-[10px] font-bold text-emerald-600">
                                                    Tersedia (<span x-text="item.stok_tersedia ?? 1"></span> unit)
                                                </span>
                                                <span x-show="(item.stok_tersedia ?? 1) <= 0" class="text-[10px] font-bold text-amber-600">Habis Dipinjam</span>
                                            </div>
                                            <h4 class="font-bold text-gray-900 text-sm" x-text="item.nama_alat"></h4>
                                            <p class="text-[11px] text-gray-500 mb-2">UKM: <strong class="text-gray-700" x-text="item.nama_organisasi"></strong></p>
                                            <p class="text-xs text-gray-600 bg-gray-50 p-2.5 rounded-lg border border-gray-100" x-text="item.alasan"></p>
                                        </div>

                                        <div>
                                            <template x-if="(item.stok_tersedia ?? 1) > 0">
                                                <button type="button"
                                                    @click="pinjamData = { id: item.id, nama_alat: item.nama_alat, nama_organisasi: item.nama_organisasi, stok_tersedia: item.stok_tersedia ?? 1 }; showModalPinjam = true"
                                                    class="w-full py-2 bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold rounded-lg transition shadow-sm">
                                                    Pinjam Alat Ini &rarr;
                                                </button>
                                            </template>
                                            <template x-if="(item.stok_tersedia ?? 1) <= 0">
                                                <button type="button" disabled class="w-full py-2 bg-gray-100 text-gray-400 text-xs font-semibold rounded-lg cursor-not-allowed">
                                                    Tidak Tersedia
                                                </button>
                                            </template>
                                        </div>
                                    </div>
                                </template>
                            </div>
                        </template>

                        <template x-if="!aiResult.rekomendasi || aiResult.rekomendasi.length === 0">
                            <p class="text-xs text-gray-500 italic">Belum ada alat di inventaris UKM yang cocok dengan deskripsi kegiatan tersebut.</p>
                        </template>
                    </div>
                </template>
            </div>

            <!-- Grid Items Katalog -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                @forelse ($katalogAlats as $katalog)
                @php
                $stokTotal = $katalog->stok_total ?? 1;
                $stokTersedia = $katalog->stok_tersedia ?? ($katalog->status === 'tersedia' ? 1 : 0);
                $isTersedia = $stokTersedia > 0;
                $namaUkm = $katalog->user->nama_ukm ?? $katalog->user->name ?? '';
                @endphp
                <div x-show="searchQuery === '' || '{{ strtolower(addslashes($katalog->nama_alat)) }}'.includes(searchQuery.toLowerCase()) || '{{ strtolower(addslashes($katalog->kategori ?? '')) }}'.includes(searchQuery.toLowerCase()) || '{{ strtolower(addslashes($namaUkm)) }}'.includes(searchQuery.toLowerCase())"
                    class="bg-white border border-gray-200 rounded-2xl p-5 shadow-sm hover:shadow-md transition flex flex-col justify-between">
                    <div>
                        <!-- Foto Produk -->
                        <div class="w-full h-40 bg-gray-50 rounded-xl mb-4 overflow-hidden border border-gray-100 flex items-center justify-center relative">
                            @if($katalog->foto_path)
                            <img src="{{ asset('storage/' . $katalog->foto_path) }}" alt="{{ $katalog->nama_alat }}" class="w-full h-full object-cover">
                            @else
                            <div class="text-center p-2 text-gray-400">
                                <span class="text-xs font-medium">Foto Tidak Tersedia</span>
                            </div>
                            @endif
                        </div>

                        <div class="flex items-center justify-between gap-2 mb-2">
                            <span class="px-2.5 py-0.5 bg-blue-50 text-blue-600 border border-blue-100 text-[11px] font-semibold rounded-full">
                                {{ $katalog->kategori ?? 'Umum' }}
                            </span>

                            @if ($isTersedia)
                            <span class="text-[11px] text-emerald-600 font-semibold">
                                Tersedia ({{ $stokTersedia }}/{{ $stokTotal }} unit)
                            </span>
                            @else
                            <span class="text-[11px] text-amber-600 font-semibold">
                                Habis (0/{{ $stokTotal }} unit)
                            </span>
                            @endif
                        </div>

                        <h3 class="font-bold text-gray-900 text-base mb-1 leading-snug">{{ $katalog->nama_alat }}</h3>
                        <p class="text-xs text-gray-500 font-medium mb-3">
                            Pemilik: <span class="text-gray-800 font-semibold">{{ $namaUkm }}</span>
                        </p>

                        <!-- TRACKING SEMUA PEMINJAM AKTIF -->
                        @if ($katalog->peminjamansAktif && $katalog->peminjamansAktif->count() > 0)
                        <div class="mb-4 p-2.5 bg-amber-50 border border-amber-200 rounded-xl text-[11px] text-amber-900 space-y-1.5">
                            @foreach ($katalog->peminjamansAktif as $aktif)
                            <div class="{{ !$loop->last ? 'pb-1.5 border-b border-amber-200/70' : '' }}">
                                <p>Dipinjam: <span class="font-bold">{{ $aktif->user->name ?? 'Mahasiswa' }}</span> ({{ $aktif->jumlah ?? 1 }} unit)</p>
                                <p class="text-amber-700">Kembali: <span class="font-semibold">{{ \Carbon\Carbon::parse($aktif->tgl_kembali)->format('d M Y') }}</span></p>
                            </div>
                            @endforeach
                        </div>
                        @endif
                    </div>

                    <!-- Tombol Aksi Katalog: Detail & Pinjam -->
                    <div class="flex items-center gap-2 pt-3 border-t border-gray-100">
                        <button type="button"
                            @click="selectedAlat = {{ Js::from($katalog) }}; showModalDetail = true"
                            class="w-1/2 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 text-xs font-semibold rounded-xl transition text-center">
                            Detail
                        </button>

                        @if ($isTersedia)
                        <button type="button"
                            @click="pinjamData = { id: '{{ $katalog->id }}', nama_alat: '{{ addslashes($katalog->nama_alat) }}', nama_organisasi: '{{ addslashes($namaUkm) }}', stok_tersedia: {{ $stokTersedia }} }; showModalPinjam = true"
                            class="w-1/2 py-2 bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold rounded-xl transition text-center shadow-sm">
                            Pinjam
                        </button>
                        @else
                        <button type="button" disabled
                            class="w-1/2 py-2 bg-gray-200 text-gray-400 text-xs font-semibold rounded-xl cursor-not-allowed text-center">
                            Tidak Tersedia
                        </button>
                        @endif
                    </div>
                </div>
                @empty
                <div class="col-span-full bg-white p-12 rounded-2xl border border-gray-200 text-center text-sm text-gray-400">
                    Belum ada alat dari UKM/Organisasi yang terdaftar saat ini.
                </div>
                @endforelse
            </div>
        </div>

        <!-- ==================== TAB 2: STATUS PINJAMAN SAYA ==================== -->
        <div x-show="activeTab === 'pinjaman'" class="space-y-6" x-cloak>
            <section class="bg-white border border-gray-200 rounded-2xl shadow-sm overflow-hidden">
                <div class="p-5 border-b border-gray-100">
                    <h2 class="text-base font-bold text-gray-900">Riwayat & Tracking Pinjaman</h2>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-gray-50 border-b border-gray-200 text-xs font-semibold text-gray-500 uppercase tracking-wider">
                                <th class="py-3.5 px-5">Nama Alat & UKM</th>
                                <th class="py-3.5 px-5">Keperluan Kegiatan</th>
                                <th class="py-3.5 px-5">Periode Pinjam</th>
                                <th class="py-3.5 px-5">Status & Akses</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 text-sm">
                            @forelse ($pinjamanSaya as $pinjam)
                            <tr class="hover:bg-gray-50/50 transition">
                                <td class="py-4 px-5">
                                    <div class="font-bold text-gray-900 flex items-center gap-2">
                                        <span>{{ $pinjam->alat->nama_alat ?? '-' }}</span>
                                        <span class="px-2 py-0.5 bg-blue-50 text-blue-700 border border-blue-100 text-[11px] font-semibold rounded-md">
                                            {{ $pinjam->jumlah ?? 1 }} unit
                                        </span>
                                    </div>
                                    <div class="text-xs text-gray-500 font-medium mt-0.5">
                                        UKM: {{ $pinjam->alat->user->nama_ukm ?? $pinjam->alat->user->name ?? 'Organisasi' }}
                                    </div>
                                </td>
                                <td class="py-4 px-5 text-gray-600 max-w-xs truncate">
                                    {{ $pinjam->alasan_pinjam ?? '-' }}
                                </td>
                                <td class="py-4 px-5 text-gray-800 font-medium text-xs whitespace-nowrap">
                                    {{ $pinjam->tgl_pinjam ? \Carbon\Carbon::parse($pinjam->tgl_pinjam)->format('d M Y') : '-' }}
                                    <span class="text-gray-400 mx-1">s/d</span>
                                    {{ $pinjam->tgl_kembali ? \Carbon\Carbon::parse($pinjam->tgl_kembali)->format('d M Y') : '-' }}
                                </td>
                                <td class="py-4 px-5">
                                    @if ($pinjam->status === 'pending')
                                    <div class="flex items-center gap-3">
                                        <span class="px-3 py-1 bg-amber-50 text-amber-700 border border-amber-200 text-xs font-semibold rounded-full">
                                            Menunggu ACC Admin
                                        </span>
                                        <button type="button" @click="cancelData = { id: '{{ $pinjam->id }}', nama_alat: '{{ addslashes($pinjam->alat->nama_alat ?? '') }}' }; showModalCancel = true"
                                            class="text-xs font-semibold text-red-600 hover:text-red-800 underline">
                                            Batalkan
                                        </button>
                                    </div>

                                    @elseif ($pinjam->status === 'approved')
                                    <div class="flex flex-col gap-2">
                                        <span class="px-3 py-1 bg-emerald-50 text-emerald-700 border border-emerald-200 text-xs font-semibold rounded-full w-fit">
                                            Disetujui
                                        </span>

                                        <!-- Chat WhatsApp Admin UKM -->
                                        @php
                                        $noHp = $pinjam->alat->user->no_hp ?? null;
                                        $waNumber = $noHp ? preg_replace('/^0/', '62', preg_replace('/[^0-9]/', '', $noHp)) : null;
                                        $pesan = 'Halo Admin ' . ($pinjam->alat->user->nama_ukm ?? $pinjam->alat->user->name) . ', pengajuan peminjaman ' . ($pinjam->alat->nama_alat ?? 'alat') . ' (' . ($pinjam->jumlah ?? 1) . ' unit) saya sudah disetujui. Saya mau koordinasi untuk pengambilan barang.';
                                        @endphp

                                        @if($waNumber)
                                        <a href="https://wa.me/{{ $waNumber }}?text={{ urlencode($pesan) }}"
                                            target="_blank"
                                            class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold rounded-lg transition shadow-sm w-fit">
                                            Hubungi WA Admin
                                        </a>
                                        @else
                                        <span class="text-[11px] text-gray-400 font-medium">No. WA Tidak Tersedia</span>
                                        @endif

                                        <!-- Aksi & Status Perpanjangan Waktu -->
                                        @if ($pinjam->status_perpanjangan === 'pending')
                                        <span class="px-2.5 py-1 bg-amber-50 text-amber-700 border border-amber-200 text-xs font-semibold rounded-lg w-fit">
                                            Perpanjangan Menunggu ACC
                                        </span>
                                        @elseif ($pinjam->status_perpanjangan === 'approved')
                                        <span class="px-2.5 py-1 bg-emerald-50 text-emerald-700 border border-emerald-200 text-xs font-semibold rounded-lg w-fit">
                                            Perpanjangan Disetujui
                                        </span>
                                        @else
                                        <button type="button"
                                            @click="perpanjanganData = { id: '{{ $pinjam->id }}', nama_alat: '{{ addslashes($pinjam->alat->nama_alat ?? 'Alat') }}', tgl_kembali: '{{ $pinjam->tgl_kembali }}' }; showModalPerpanjangan = true"
                                            class="inline-flex items-center gap-1 px-3 py-1.5 bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold rounded-lg transition shadow-sm w-fit">
                                            Ajukan Perpanjangan
                                        </button>
                                        @endif
                                    </div>

                                    @elseif ($pinjam->status === 'rejected')
                                    <div>
                                        <span class="px-3 py-1 bg-red-50 text-red-700 border border-red-200 text-xs font-semibold rounded-full">
                                            Ditolak
                                        </span>
                                        @if ($pinjam->catatan_penolakan)
                                        <p class="text-[11px] text-red-600 mt-1 italic">"{{ $pinjam->catatan_penolakan }}"</p>
                                        @endif
                                    </div>

                                    @elseif ($pinjam->status === 'canceled')
                                    <span class="px-3 py-1 bg-gray-100 text-gray-600 border border-gray-200 text-xs font-semibold rounded-full">
                                        Dibatalkan
                                    </span>

                                    @else
                                    <span class="px-3 py-1 bg-gray-100 text-gray-700 border border-gray-200 text-xs font-semibold rounded-full">
                                        Selesai
                                    </span>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="py-10 text-center text-sm text-gray-400">
                                    Belum ada data peminjaman alat yang diajukan.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>
        </div>

        <!-- ==================== MODAL DETAIL INVENTARIS ALAT ==================== -->
        <div x-show="showModalDetail" class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4" x-cloak x-transition>
            <div @click.away="showModalDetail = false" class="bg-white rounded-2xl max-w-md w-full p-6 shadow-xl border border-gray-200">
                <div class="flex justify-between items-center pb-3 border-b border-gray-100 mb-4">
                    <h3 class="text-base font-bold text-gray-900">Detail Inventaris Alat</h3>
                    <button type="button" @click="showModalDetail = false" class="text-gray-400 hover:text-gray-600 font-bold text-lg leading-none">&times;</button>
                </div>

                <template x-if="selectedAlat">
                    <div>
                        <!-- Foto Produk -->
                        <div class="w-full h-48 bg-gray-50 rounded-xl mb-4 overflow-hidden border border-gray-200 flex items-center justify-center">
                            <template x-if="selectedAlat.foto_path">
                                <img :src="'/storage/' + selectedAlat.foto_path" :alt="selectedAlat.nama_alat" class="w-full h-full object-cover">
                            </template>
                            <template x-if="!selectedAlat.foto_path">
                                <span class="text-xs font-medium text-gray-400">Foto Tidak Tersedia</span>
                            </template>
                        </div>

                        <!-- Judul & UKM Pengelola -->
                        <div class="mb-4">
                            <span class="px-2.5 py-0.5 bg-blue-50 text-blue-600 border border-blue-100 text-[11px] font-semibold rounded-full" x-text="selectedAlat.kategori || 'Umum'"></span>
                            <h2 class="text-lg font-extrabold text-gray-900 mt-2" x-text="selectedAlat.nama_alat"></h2>
                            <p class="text-xs text-gray-500 font-medium mt-0.5">
                                UKM Pengelola: <span class="text-blue-600 font-semibold" x-text="selectedAlat.user ? (selectedAlat.user.nama_ukm || selectedAlat.user.name) : 'Kampus'"></span>
                            </p>
                        </div>

                        <!-- Spesifikasi & Status -->
                        <div class="bg-gray-50 rounded-xl p-3.5 space-y-2 text-xs mb-4 border border-gray-100">
                            <div class="flex justify-between">
                                <span class="text-gray-500">Kode Inventaris</span>
                                <span class="font-mono font-bold text-gray-800" x-text="'ALT-' + String(selectedAlat.id).padStart(3, '0')"></span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-500">Ketersediaan Stok</span>
                                <span class="font-bold text-gray-800" x-text="(selectedAlat.stok_tersedia ?? 1) + ' / ' + (selectedAlat.stok_total ?? 1) + ' unit'"></span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-500">Kondisi Alat</span>
                                <span class="font-semibold text-emerald-600">Baik / Layak Pakai</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-500">Status</span>
                                <template x-if="(selectedAlat.stok_tersedia ?? 1) > 0">
                                    <span class="font-bold text-emerald-600">Tersedia</span>
                                </template>
                                <template x-if="(selectedAlat.stok_tersedia ?? 1) <= 0">
                                    <span class="font-bold text-amber-600">Habis Dipinjam</span>
                                </template>
                            </div>
                        </div>

                        <!-- TRACKING SEMUA PEMINJAM AKTIF -->
                        <template x-if="selectedAlat.peminjamans_aktif && selectedAlat.peminjamans_aktif.length > 0">
                            <div class="bg-amber-50 border border-amber-200 rounded-xl p-3.5 mb-4 text-xs space-y-2.5 max-h-40 overflow-y-auto">
                                <span class="block text-[10px] font-bold uppercase tracking-wider text-amber-700">
                                    Informasi Peminjam Saat Ini (<span x-text="selectedAlat.peminjamans_aktif.length"></span> Transaksi)
                                </span>
                                <template x-for="aktif in selectedAlat.peminjamans_aktif" :key="aktif.id">
                                    <div class="pt-2 border-t border-amber-200/70 first:pt-0 first:border-t-0 space-y-0.5">
                                        <div class="flex justify-between text-amber-950">
                                            <span>Dipinjam oleh:</span>
                                            <strong>
                                                <span x-text="aktif.user ? aktif.user.name : 'Mahasiswa'"></span>
                                                (<span x-text="aktif.jumlah ?? 1"></span> unit)
                                            </strong>
                                        </div>
                                        <div class="flex justify-between text-amber-950">
                                            <span>Estimasi Kembali:</span>
                                            <strong x-text="new Date(aktif.tgl_kembali).toLocaleDateString('id-ID', { day: '2-digit', month: 'short', year: 'numeric' })"></strong>
                                        </div>
                                    </div>
                                </template>
                            </div>
                        </template>

                        <!-- Tombol Aksi Modal -->
                        <div class="flex gap-2 pt-2 border-t border-gray-100">
                            <button type="button" @click="showModalDetail = false" class="w-1/2 py-2.5 border border-gray-300 text-gray-700 rounded-xl text-xs font-semibold hover:bg-gray-50 transition">
                                Tutup
                            </button>

                            <template x-if="(selectedAlat.stok_tersedia ?? 1) > 0">
                                <button type="button"
                                    @click="showModalDetail = false; pinjamData = { id: selectedAlat.id, nama_alat: selectedAlat.nama_alat, nama_organisasi: selectedAlat.user ? (selectedAlat.user.nama_ukm || selectedAlat.user.name) : 'Kampus', stok_tersedia: selectedAlat.stok_tersedia ?? 1 }; showModalPinjam = true"
                                    class="w-1/2 py-2.5 bg-blue-600 hover:bg-blue-700 text-white rounded-xl text-xs font-semibold transition shadow-sm">
                                    Ajukan Pinjam
                                </button>
                            </template>

                            <template x-if="(selectedAlat.stok_tersedia ?? 1) <= 0">
                                <button type="button" disabled class="w-1/2 py-2.5 bg-gray-200 text-gray-400 rounded-xl text-xs font-semibold cursor-not-allowed">
                                    Tidak Tersedia
                                </button>
                            </template>
                        </div>
                    </div>
                </template>
            </div>
        </div>

        <!-- ==================== MODAL FORM PEMINJAMAN BARU ==================== -->
        <div x-show="showModalPinjam" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4">
            <div @click.away="showModalPinjam = false" class="bg-white rounded-2xl max-w-md w-full p-6 shadow-xl">
                <h3 class="text-lg font-bold text-gray-900 mb-1">Form Pengajuan Peminjaman</h3>
                <p class="text-xs text-gray-500 mb-4">
                    Alat: <span class="font-bold text-gray-800" x-text="pinjamData.nama_alat"></span> (<span x-text="pinjamData.nama_organisasi"></span>)
                </p>

                <form action="{{ route('peminjaman.store') }}" method="POST" class="space-y-4">
                    @csrf
                    <input type="hidden" name="alat_id" :value="pinjamData.id">

                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-1">
                            Jumlah Unit (Tersedia: <span class="text-blue-600" x-text="pinjamData.stok_tersedia"></span> unit)
                        </label>
                        <input type="number" name="jumlah" value="1" min="1" :max="pinjamData.stok_tersedia" required
                            class="w-full text-xs sm:text-sm border-gray-300 rounded-xl shadow-sm focus:ring-blue-500 focus:border-blue-500">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-1">Keperluan Kegiatan</label>
                        <textarea name="alasan_pinjam" rows="3" required placeholder="Jelaskan alasan dan nama kegiatan..." class="w-full text-xs sm:text-sm border-gray-300 rounded-xl shadow-sm focus:ring-blue-500 focus:border-blue-500"></textarea>
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-bold text-gray-700 mb-1">Tgl Pinjam</label>
                            <input type="date" name="tgl_pinjam" min="{{ date('Y-m-d') }}" required class="w-full text-xs sm:text-sm border-gray-300 rounded-xl shadow-sm focus:ring-blue-500 focus:border-blue-500">
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-gray-700 mb-1">Tgl Kembali</label>
                            <input type="date" name="tgl_kembali" min="{{ date('Y-m-d') }}" required class="w-full text-xs sm:text-sm border-gray-300 rounded-xl shadow-sm focus:ring-blue-500 focus:border-blue-500">
                        </div>
                    </div>

                    <div class="flex justify-end gap-2 pt-3 border-t border-gray-100">
                        <button type="button" @click="showModalPinjam = false" class="px-4 py-2 text-xs font-semibold text-gray-600 bg-gray-100 hover:bg-gray-200 rounded-xl">
                            Batal
                        </button>
                        <button type="submit" class="px-4 py-2 text-xs font-semibold text-white bg-blue-600 hover:bg-blue-700 rounded-xl shadow-sm">
                            Kirim Pengajuan
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- ==================== MODAL BATALKAN PEMINJAMAN ==================== -->
        <div x-show="showModalCancel" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4">
            <div @click.away="showModalCancel = false" class="bg-white rounded-2xl max-w-sm w-full p-6 shadow-xl text-center">
                <h3 class="text-base font-bold text-gray-900 mb-1">Batalkan Pengajuan?</h3>
                <p class="text-xs text-gray-500 mb-5">Apakah Anda yakin ingin membatalkan pengajuan peminjaman <strong x-text="cancelData.nama_alat"></strong>?</p>

                <form :action="'/peminjaman/' + cancelData.id + '/cancel'" method="POST" class="flex justify-center gap-2">
                    @csrf
                    @method('PATCH')
                    <button type="button" @click="showModalCancel = false" class="px-4 py-2 text-xs font-semibold text-gray-600 bg-gray-100 hover:bg-gray-200 rounded-xl">
                        Tidak
                    </button>
                    <button type="submit" class="px-4 py-2 text-xs font-semibold text-white bg-red-600 hover:bg-red-700 rounded-xl shadow-sm">
                        Ya, Batalkan
                    </button>
                </form>
            </div>
        </div>

        <!-- ==================== MODAL PERPANJANGAN WAKTU ==================== -->
        <div x-show="showModalPerpanjangan" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4">
            <div @click.away="showModalPerpanjangan = false" class="bg-white rounded-2xl max-w-md w-full p-6 shadow-xl">
                <h3 class="text-lg font-bold text-gray-900 mb-1">Ajukan Perpanjangan Pinjaman</h3>
                <p class="text-xs text-gray-500 mb-4">
                    Alat: <span class="font-bold text-gray-800" x-text="perpanjanganData.nama_alat"></span>
                </p>

                <form :action="'/peminjaman/' + perpanjanganData.id + '/perpanjangan'" method="POST" enctype="multipart/form-data" class="space-y-4">
                    @csrf

                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-1">Tanggal Pengembalian Baru</label>
                        <input type="date" name="tgl_pengajuan_kembali" :min="perpanjanganData.tgl_kembali" required class="w-full text-xs sm:text-sm border-gray-300 rounded-xl shadow-sm focus:ring-blue-500 focus:border-blue-500">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-1">Alasan Perpanjangan</label>
                        <textarea name="alasan_perpanjangan" rows="3" required placeholder="Jelaskan alasan memerlukan perpanjangan waktu..." class="w-full text-xs sm:text-sm border-gray-300 rounded-xl shadow-sm focus:ring-blue-500 focus:border-blue-500"></textarea>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-1">Upload Foto Surat Pengajuan (JPG/PNG, Max 2MB)</label>
                        <input type="file" name="surat_perpanjangan" accept="image/*" required class="w-full text-xs border border-gray-300 rounded-xl p-2 bg-gray-50">
                    </div>

                    <div class="flex justify-end gap-2 pt-3 border-t border-gray-100">
                        <button type="button" @click="showModalPerpanjangan = false" class="px-4 py-2 text-xs font-semibold text-gray-600 bg-gray-100 hover:bg-gray-200 rounded-xl">
                            Batal
                        </button>
                        <button type="submit" class="px-4 py-2 text-xs font-semibold text-white bg-blue-600 hover:bg-blue-700 rounded-xl shadow-sm">
                            Kirim Surat Pengajuan
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- ==================== MODAL EDIT PROFIL ==================== -->
        <div x-show="showModalProfile" x-cloak x-transition class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4">
            <div @click.away="showModalProfile = false" class="bg-white rounded-2xl max-w-md w-full p-6 shadow-xl border border-gray-200">
                <div class="flex justify-between items-center pb-3 border-b border-gray-100 mb-4">
                    <h3 class="text-base font-bold text-gray-900">Edit Profil Akun</h3>
                    <button type="button" @click="showModalProfile = false" class="text-gray-400 hover:text-gray-600 font-bold text-lg leading-none">&times;</button>
                </div>

                <form method="POST" action="{{ route('profile.update') }}" class="space-y-4">
                    @csrf
                    @method('PATCH')

                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-1">Nama Lengkap</label>
                        <input type="text" name="name" value="{{ auth()->user()->name }}" required
                            class="w-full text-xs sm:text-sm border-gray-300 rounded-xl shadow-sm focus:ring-blue-500 focus:border-blue-500">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-1">Alamat Email</label>
                        <input type="email" name="email" value="{{ auth()->user()->email }}" required
                            class="w-full text-xs sm:text-sm border-gray-300 rounded-xl shadow-sm focus:ring-blue-500 focus:border-blue-500">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-1">No. WhatsApp (Opsional)</label>
                        <input type="text" name="no_hp" value="{{ auth()->user()->no_hp ?? '' }}" placeholder="Contoh: 081234567890"
                            class="w-full text-xs sm:text-sm border-gray-300 rounded-xl shadow-sm focus:ring-blue-500 focus:border-blue-500">
                    </div>

                    <div class="flex justify-end gap-2 pt-3 border-t border-gray-100">
                        <button type="button" @click="showModalProfile = false"
                            class="px-4 py-2 text-xs font-semibold text-gray-600 bg-gray-100 hover:bg-gray-200 rounded-xl transition">
                            Batal
                        </button>
                        <button type="submit"
                            class="px-4 py-2 text-xs font-semibold text-white bg-blue-600 hover:bg-blue-700 rounded-xl shadow-sm transition">
                            Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- ==================== MODAL KONFIRMASI LOGOUT ==================== -->
        <div x-show="showModalLogout" x-cloak x-transition class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4">
            <div @click.away="showModalLogout = false" class="bg-white rounded-2xl max-w-sm w-full p-6 shadow-xl border border-gray-200 text-center">
                <div class="w-12 h-12 bg-red-50 text-red-600 rounded-full flex items-center justify-center mx-auto mb-3">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                    </svg>
                </div>

                <h3 class="text-base font-bold text-gray-900 mb-1">Keluar dari Akun?</h3>
                <p class="text-xs text-gray-500 mb-5">Sesi Anda akan diakhiri dan Anda harus login kembali untuk mengakses portal.</p>

                <div class="flex justify-center gap-2">
                    <button type="button" @click="showModalLogout = false"
                        class="w-1/2 py-2.5 text-xs font-semibold text-gray-700 bg-gray-100 hover:bg-gray-200 rounded-xl transition">
                        Tidak
                    </button>

                    <form method="POST" action="{{ route('logout') }}" class="w-1/2">
                        @csrf
                        <button type="submit"
                            class="w-full py-2.5 text-xs font-semibold text-white bg-red-600 hover:bg-red-700 rounded-xl shadow-sm transition">
                            Ya, Keluar
                        </button>
                    </form>
                </div>
            </div>
        </div>

    </main>

    <!-- FOOTER -->
    <footer class="w-full bg-white border-t border-gray-200 py-4 mt-auto text-center text-xs text-gray-500">
        © {{ date('Y') }} PinjamAlat. Hak cipta dilindungi.
    </footer>

</body>

</html>