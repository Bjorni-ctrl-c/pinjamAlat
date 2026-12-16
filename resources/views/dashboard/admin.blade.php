<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Dashboard Admin UKM - {{ config('app.name', 'PinjamAlat') }}</title>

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
    activeTab: 'persetujuan',
    searchQuery: '',
    showModalCreate: false, 
    showModalEdit: false, 
    showModalPinjam: false,
    showModalLogout: false,
    showModalReject: false,
    showModalCancel: false,
    showModalProfile: false,
    showModalTambahAlat: false,
    showModalEditAlat: false,
    editData: { id: '', nama_alat: '', kategori: '', stok_total: 1, deskripsi: '' },
    pinjamData: { id: '', nama_alat: '', nama_organisasi: '', stok_tersedia: 1 },
    rejectData: { id: '', nama_alat: '' },
    cancelData: { id: '', nama_alat: '' },
    profileData: { 
        name: '{{ addslashes(auth()->user()->name) }}', 
        nama_ukm: '{{ addslashes(auth()->user()->nama_ukm ?? '') }}', 
        no_hp: '{{ addslashes(auth()->user()->no_hp ?? '') }}' 
    }
}" class="bg-[#F8FAFC] text-gray-900 font-sans antialiased min-h-screen flex flex-col justify-between">

    <!-- NAVBAR HEADER -->
    <x-admin.header />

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
        @if ($errors->any())
        <div class="mb-6 p-4 bg-red-50 border border-red-200 text-red-800 text-xs sm:text-sm font-semibold rounded-xl shadow-sm">
            <p class="font-bold mb-1">Gagal menyimpan data:</p>
            <ul class="list-disc list-inside space-y-0.5 text-xs">
                @foreach ($errors->all() as $err)
                <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <!-- RINGKASAN METRIK GLOBAL -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-5 mb-8">
            <div class="bg-white p-5 rounded-2xl border border-gray-200 shadow-sm flex items-center justify-between">
                <div>
                    <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Pengajuan Masuk</p>
                    <h3 class="text-2xl font-extrabold text-gray-900 mt-1">{{ $pengajuanMasuk->count() }} <span class="text-xs font-medium text-gray-400">pending</span></h3>
                </div>
                <div class="w-10 h-10 bg-red-50 text-red-600 font-bold rounded-xl flex items-center justify-center text-xs">BARU</div>
            </div>

            <div class="bg-white p-5 rounded-2xl border border-gray-200 shadow-sm flex items-center justify-between">
                <div>
                    <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Inventaris UKM</p>
                    <h3 class="text-2xl font-extrabold text-gray-900 mt-1">
                        {{ $alats->count() }} <span class="text-xs font-medium text-gray-400">jenis ({{ $alats->sum(fn($a) => $a->stok_total ?? 1) }} unit)</span>
                    </h3>
                </div>
                <div class="w-10 h-10 bg-blue-50 text-blue-600 font-bold rounded-xl flex items-center justify-center text-xs">UNIT</div>
            </div>

            <div class="bg-white p-5 rounded-2xl border border-gray-200 shadow-sm flex items-center justify-between">
                <div>
                    <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Sedang Dipinjam</p>
                    <h3 class="text-2xl font-extrabold text-gray-900 mt-1">
                        {{ $alats->sum(fn($a) => max(0, ($a->stok_total ?? 1) - ($a->stok_tersedia ?? ($a->status === 'tersedia' ? 1 : 0)))) }}
                        <span class="text-xs font-medium text-gray-400">unit aktif</span>
                    </h3>
                </div>
                <div class="w-10 h-10 bg-amber-50 text-amber-600 font-bold rounded-xl flex items-center justify-center text-xs">AKTIF</div>
            </div>
        </div>

        <!-- NAVIGASI TAB TERLINDUNGI & TERPADU -->
        <div class="flex border-b border-gray-200 mb-8 gap-8 text-sm font-medium overflow-x-auto">
            <button @click="activeTab = 'persetujuan'"
                :class="activeTab === 'persetujuan' ? 'border-blue-600 text-blue-600 font-bold' : 'border-transparent text-gray-500 hover:text-gray-700'"
                class="pb-3 border-b-2 transition flex items-center gap-2 whitespace-nowrap">
                Persetujuan & Peminjaman Masuk
                @if($pengajuanMasuk->count() > 0)
                <span class="px-2 py-0.5 bg-red-100 text-red-700 text-xs font-bold rounded-full">
                    {{ $pengajuanMasuk->count() }}
                </span>
                @endif
            </button>

            <button @click="activeTab = 'inventaris'"
                :class="activeTab === 'inventaris' ? 'border-blue-600 text-blue-600 font-bold' : 'border-transparent text-gray-500 hover:text-gray-700'"
                class="pb-3 border-b-2 transition flex items-center gap-2 whitespace-nowrap">
                Kelola Inventaris Saya
                <span class="px-2 py-0.5 bg-gray-100 text-gray-600 text-xs font-bold rounded-full">
                    {{ $alats->count() }}
                </span>
            </button>

            <button @click="activeTab = 'katalog'"
                :class="activeTab === 'katalog' ? 'border-blue-600 text-blue-600 font-bold' : 'border-transparent text-gray-500 hover:text-gray-700'"
                class="pb-3 border-b-2 transition flex items-center gap-2 whitespace-nowrap">
                Katalog Lintas UKM & Pinjaman Saya
            </button>
        </div>

        <!-- ==================== TAB 1: PERSETUJUAN & PEMINJAMAN MASUK ==================== -->
        <div x-show="activeTab === 'persetujuan'" class="space-y-8">

            <!-- BAGIAN 1A: PENGAJUAN BARU (MEMERLUKAN TINDAKAN) -->
            <section class="bg-white border border-gray-200 rounded-2xl shadow-sm overflow-hidden">
                <div class="p-5 border-b border-gray-100 flex items-center justify-between">
                    <div>
                        <h2 class="text-base font-bold text-gray-900">Pengajuan Masuk Menunggu ACC</h2>
                        <p class="text-xs text-gray-500 mt-0.5">Daftar mahasiswa yang mengajukan peminjaman alat milik UKM Anda.</p>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-gray-50 border-b border-gray-200 text-xs font-semibold text-gray-500 uppercase tracking-wider">
                                <th class="py-3.5 px-5">Peminjam</th>
                                <th class="py-3.5 px-5">Nama Alat & Jumlah</th>
                                <th class="py-3.5 px-5">Keperluan Kegiatan</th>
                                <th class="py-3.5 px-5">Periode Pinjam</th>
                                <th class="py-3.5 px-5 text-center">Aksi Persetujuan</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 text-sm">
                            @forelse ($pengajuanMasuk as $item)
                            <tr class="hover:bg-gray-50/50 transition">
                                <td class="py-4 px-5">
                                    <div class="font-bold text-gray-900">{{ $item->user->name }}</div>
                                    <div class="text-xs text-gray-500">{{ $item->user->email }}</div>
                                    @if ($item->user->no_hp)
                                    <a href="https://wa.me/{{ preg_replace('/^0/', '62', preg_replace('/[^0-9]/', '', $item->user->no_hp)) }}?text=Halo%20{{ urlencode($item->user->name) }},%20mengenai%20pengajuan%20pinjam%20alat%20{{ urlencode($item->alat->nama_alat ?? '') }}..."
                                        target="_blank"
                                        class="inline-block mt-1 text-[11px] font-semibold text-emerald-600 hover:text-emerald-700 underline">
                                        Chat WA ({{ $item->user->no_hp }})
                                    </a>
                                    @endif
                                </td>
                                <td class="py-4 px-5 font-semibold text-gray-800">
                                    <span>{{ $item->alat->nama_alat ?? '-' }}</span>
                                    <span class="ml-1.5 px-2 py-0.5 bg-blue-50 text-blue-700 border border-blue-100 text-xs font-bold rounded-md">
                                        {{ $item->jumlah ?? 1 }} unit
                                    </span>
                                </td>
                                <td class="py-4 px-5 text-gray-600 max-w-xs truncate">{{ $item->alasan_pinjam ?? '-' }}</td>
                                <td class="py-4 px-5 text-gray-800 font-medium text-xs whitespace-nowrap">
                                    {{ $item->tgl_pinjam ? \Carbon\Carbon::parse($item->tgl_pinjam)->format('d M') : '-' }}
                                    s/d
                                    {{ $item->tgl_kembali ? \Carbon\Carbon::parse($item->tgl_kembali)->format('d M Y') : '-' }}
                                </td>
                                <td class="py-4 px-5 text-center">
                                    <div class="flex items-center justify-center gap-2">
                                        <form method="POST" action="{{ route('peminjaman.approve', $item->id) }}">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="px-3.5 py-1.5 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold rounded-lg transition shadow-sm">
                                                Setujui
                                            </button>
                                        </form>

                                        <button @click="rejectData = { id: '{{ $item->id }}', nama_alat: '{{ addslashes($item->alat->nama_alat ?? '') }}' }; showModalReject = true"
                                            class="px-3.5 py-1.5 bg-red-600 hover:bg-red-700 text-white text-xs font-semibold rounded-lg transition shadow-sm">
                                            Tolak
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="py-10 text-center text-sm text-gray-400">
                                    Tidak ada pengajuan peminjaman baru saat ini.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>

            <!-- BAGIAN 1B: RIWAYAT & PEMINJAMAN AKTIF UKM SAYA -->
            <section class="bg-white border border-gray-200 rounded-2xl shadow-sm overflow-hidden">
                <div class="p-5 border-b border-gray-100 flex items-center justify-between">
                    <div>
                        <h2 class="text-base font-bold text-gray-900">Riwayat & Status Alat Dipinjam</h2>
                        <p class="text-xs text-gray-500 mt-0.5">Monitoring barang UKM yang sedang dibawa peminjam atau sudah selesai.</p>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-gray-50 border-b border-gray-200 text-xs font-semibold text-gray-500 uppercase tracking-wider">
                                <th class="py-3.5 px-5">Peminjam</th>
                                <th class="py-3.5 px-5">Nama Alat & Jumlah</th>
                                <th class="py-3.5 px-5">Status</th>
                                <th class="py-3.5 px-5">Perpanjangan Waktu</th>
                                <th class="py-3.5 px-5">Periode Pinjam</th>
                                <th class="py-3.5 px-5 text-center">Pengembalian</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 text-sm">
                            @forelse ($riwayats as $riwayat)
                            <tr class="hover:bg-gray-50/50 transition">
                                <td class="py-4 px-5 font-semibold text-gray-900">
                                    {{ $riwayat->user->name }}
                                    @if ($riwayat->user->no_hp)
                                    <a href="https://wa.me/{{ preg_replace('/^0/', '62', preg_replace('/[^0-9]/', '', $riwayat->user->no_hp)) }}" target="_blank" class="block text-[11px] text-emerald-600 font-semibold hover:underline">
                                        WA Peminjam
                                    </a>
                                    @endif
                                </td>
                                <td class="py-4 px-5 text-gray-800 font-medium">
                                    <span>{{ $riwayat->alat->nama_alat ?? '-' }}</span>
                                    <span class="ml-1.5 px-2 py-0.5 bg-gray-100 text-gray-700 text-xs font-semibold rounded-md">
                                        {{ $riwayat->jumlah ?? 1 }} unit
                                    </span>
                                </td>
                                <td class="py-4 px-5">
                                    @if ($riwayat->status === 'approved')
                                    <span class="px-2.5 py-1 bg-blue-50 text-blue-700 border border-blue-200 text-xs font-semibold rounded-full">Dipinjam</span>
                                    @elseif ($riwayat->status === 'rejected')
                                    <span class="px-2.5 py-1 bg-red-50 text-red-700 border border-red-200 text-xs font-semibold rounded-full">Ditolak</span>
                                    @else
                                    <span class="px-2.5 py-1 bg-gray-100 text-gray-700 border border-gray-200 text-xs font-semibold rounded-full">Selesai</span>
                                    @endif
                                </td>

                                <td class="py-4 px-5 text-xs text-gray-600 max-w-xs">
                                    @if ($riwayat->status_perpanjangan === 'pending')
                                    <div class="p-3 bg-amber-50 border border-amber-200 rounded-xl space-y-2">
                                        <div class="flex items-center justify-between">
                                            <span class="text-xs font-bold text-amber-800">Permohonan Perpanjangan</span>
                                            <span class="text-[10px] px-2 py-0.5 bg-amber-200 text-amber-900 rounded-full font-bold">Menunggu ACC</span>
                                        </div>

                                        <div class="text-[11px] text-gray-700 space-y-0.5">
                                            <p><strong>Tgl Baru:</strong> <span class="text-blue-700 font-bold">{{ \Carbon\Carbon::parse($riwayat->tgl_pengajuan_kembali)->format('d M Y') }}</span></p>
                                            <p><strong>Alasan:</strong> {{ $riwayat->alasan_perpanjangan }}</p>
                                        </div>

                                        @if ($riwayat->surat_perpanjangan)
                                        <a href="{{ asset('storage/' . $riwayat->surat_perpanjangan) }}"
                                            target="_blank"
                                            class="inline-block text-[11px] font-bold text-blue-600 hover:text-blue-800 underline">
                                            Lihat Surat Pengajuan
                                        </a>
                                        @endif

                                        <div class="flex items-center gap-2 pt-2 border-t border-amber-200">
                                            <form action="{{ route('peminjaman.perpanjangan.approve', $riwayat->id) }}" method="POST">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit"
                                                    onclick="return confirm('Apakah Anda yakin menyetujui perpanjangan waktu ini?')"
                                                    class="px-2.5 py-1 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold rounded-lg transition">
                                                    ACC
                                                </button>
                                            </form>

                                            <form action="{{ route('peminjaman.perpanjangan.reject', $riwayat->id) }}" method="POST">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit"
                                                    onclick="return confirm('Yakin ingin menolak pengajuan perpanjangan ini?')"
                                                    class="px-2.5 py-1 bg-red-600 hover:bg-red-700 text-white text-xs font-semibold rounded-lg transition">
                                                    Tolak
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                    @elseif ($riwayat->status_perpanjangan === 'approved')
                                    <span class="px-2.5 py-1 bg-emerald-50 text-emerald-700 border border-emerald-200 text-xs font-semibold rounded-lg">
                                        Perpanjangan Disetujui (s/d {{ \Carbon\Carbon::parse($riwayat->tgl_kembali)->format('d M Y') }})
                                    </span>
                                    @elseif ($riwayat->status_perpanjangan === 'rejected')
                                    <span class="px-2.5 py-1 bg-red-50 text-red-700 border border-red-200 text-xs font-semibold rounded-lg">
                                        Perpanjangan Ditolak
                                    </span>
                                    @else
                                    <span class="text-gray-400">-</span>
                                    @endif
                                </td>

                                <td class="py-4 px-5 text-gray-600 text-xs whitespace-nowrap">
                                    {{ $riwayat->tgl_pinjam ? \Carbon\Carbon::parse($riwayat->tgl_pinjam)->format('d M') : '-' }}
                                    s/d
                                    {{ $riwayat->tgl_kembali ? \Carbon\Carbon::parse($riwayat->tgl_kembali)->format('d M Y') : '-' }}
                                </td>
                                <td class="py-4 px-5 text-center">
                                    @if ($riwayat->status === 'approved')
                                    <form method="POST" action="{{ route('peminjaman.selesai', $riwayat->id) }}">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="px-3 py-1.5 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold rounded-lg transition shadow-sm whitespace-nowrap">
                                            Tandai Selesai
                                        </button>
                                    </form>
                                    @else
                                    <span class="text-xs text-gray-400">-</span>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="py-10 text-center text-sm text-gray-400">
                                    Belum ada riwayat transaksi peminjaman.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>
        </div>

        <!-- ==================== TAB 2: KELOLA INVENTARIS SAYA ==================== -->
        <div x-show="activeTab === 'inventaris'" class="space-y-6" x-cloak>
            <section class="bg-white border border-gray-200 rounded-2xl shadow-sm overflow-hidden">
                <div class="p-5 border-b border-gray-100 flex items-center justify-between">
                    <div>
                        <h2 class="text-base font-bold text-gray-900">Daftar Inventaris Alat UKM</h2>
                        <p class="text-xs text-gray-500 mt-0.5">Kelola barang, stok unit tersedia, atau tambah unit baru.</p>
                    </div>
                    <button @click="showModalTambahAlat = true" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold rounded-xl transition shadow-sm">
                        + Tambah Alat Baru
                    </button>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-gray-50 border-b border-gray-200 text-xs font-semibold text-gray-500 uppercase tracking-wider">
                                <th class="py-3.5 px-5">Foto</th>
                                <th class="py-3.5 px-5">Nama Barang</th>
                                <th class="py-3.5 px-5">Kategori</th>
                                <th class="py-3.5 px-5">Stok Unit</th>
                                <th class="py-3.5 px-5">Status Ketersediaan</th>
                                <th class="py-3.5 px-5 text-center">Aksi Manajemen</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 text-sm">
                            @forelse ($alats as $alat)
                            @php
                            $stokTotal = $alat->stok_total ?? 1;
                            $stokTersedia = $alat->stok_tersedia ?? ($alat->status === 'tersedia' ? 1 : 0);
                            @endphp
                            <tr class="hover:bg-gray-50/50 transition">
                                <td class="py-3.5 px-5">
                                    @if($alat->foto_path)
                                    <img src="{{ asset('storage/' . $alat->foto_path) }}" alt="{{ $alat->nama_alat }}" class="w-10 h-10 object-cover rounded-lg border border-gray-200">
                                    @else
                                    <div class="w-10 h-10 bg-gray-100 border border-gray-200 rounded-lg flex items-center justify-center text-gray-400 text-xs font-semibold">
                                        No Image
                                    </div>
                                    @endif
                                </td>

                                <td class="py-4 px-5 font-bold text-gray-900">{{ $alat->nama_alat }}</td>
                                <td class="py-4 px-5">
                                    <span class="px-2.5 py-1 bg-gray-100 text-gray-600 text-xs font-medium rounded-full">
                                        {{ $alat->kategori ?? 'Umum' }}
                                    </span>
                                </td>
                                <td class="py-4 px-5">
                                    <span class="font-bold text-gray-900">{{ $stokTersedia }}</span>
                                    <span class="text-xs text-gray-500">/ {{ $stokTotal }} unit</span>
                                </td>
                                <td class="py-4 px-5">
                                    @if ($stokTersedia <= 0)
                                        <span class="inline-block px-3 py-1 bg-amber-500 text-white text-xs font-semibold rounded-full">
                                        Habis Dipakai
                                        </span>
                                        @else
                                        <span class="inline-block px-3 py-1 bg-emerald-600 text-white text-xs font-semibold rounded-full">
                                            Tersedia
                                        </span>
                                        @endif
                                </td>
                                <td class="py-4 px-5 text-center">
                                    <div class="flex items-center justify-center gap-2">
                                        <form method="POST" action="{{ route('alat.toggle', $alat->id) }}">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="px-3 py-1.5 border border-gray-300 rounded-lg text-xs font-semibold text-gray-700 hover:bg-gray-100 transition">
                                                Switch ke {{ $alat->status === 'tersedia' ? 'Dipakai' : 'Tersedia' }}
                                            </button>
                                        </form>

                                        <button @click="editData = { id: '{{ $alat->id }}', nama_alat: '{{ addslashes($alat->nama_alat) }}', kategori: '{{ addslashes($alat->kategori) }}', stok_total: {{ $stokTotal }}, deskripsi: '{{ addslashes($alat->deskripsi ?? '') }}' }; showModalEditAlat = true" class="px-3 py-1.5 bg-amber-500 hover:bg-amber-600 text-white text-xs font-semibold rounded-lg transition shadow-sm">
                                            Edit
                                        </button>

                                        <form method="POST" action="{{ route('alat.destroy', $alat->id) }}" onsubmit="return confirm('Yakin ingin menghapus alat ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="px-3 py-1.5 bg-red-600 hover:bg-red-700 text-white text-xs font-semibold rounded-lg transition shadow-sm">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="py-10 text-center text-sm text-gray-400">
                                    Belum ada alat inventaris yang didaftarkan.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>
        </div>

        <!-- ==================== TAB 3: KATALOG LINTAS UKM & PINJAMAN SAYA ==================== -->
        <div x-show="activeTab === 'katalog'" class="space-y-8" x-cloak>
            <!-- CONTAINER SEARCH & CATALOG GRID -->
            <div class="space-y-6">
                <div class="bg-white p-6 rounded-2xl border border-gray-200 shadow-sm flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div>
                        <h2 class="text-lg font-bold text-gray-900">Katalog Alat Lintas Organisasi</h2>
                        <p class="text-xs text-gray-500 mt-0.5">Cari alat milik UKM lain yang tersedia untuk dipinjam.</p>
                    </div>
                    <div class="w-full sm:w-80">
                        <input type="text" x-model="searchQuery" placeholder="Cari nama barang atau kategori..." class="w-full px-4 py-2 border border-gray-300 rounded-xl text-xs sm:text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 shadow-sm">
                    </div>
                </div>

                <x-ai-rekomendasi />

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-5">
                    @forelse ($katalogAlats as $katalog)
                    @php
                    $katalogStokTotal = $katalog->stok_total ?? 1;
                    $katalogStokTersedia = $katalog->stok_tersedia ?? (strtolower($katalog->status) === 'tersedia' ? 1 : 0);
                    $katalogTersedia = $katalogStokTersedia > 0 && strtolower($katalog->status) === 'tersedia';
                    $katalogNamaUkm = $katalog->user->nama_ukm ?? $katalog->user->name ?? '';
                    @endphp
                    <div x-show="searchQuery === '' || '{{ strtolower(addslashes($katalog->nama_alat)) }}'.includes(searchQuery.toLowerCase()) || '{{ strtolower(addslashes($katalog->kategori ?? '')) }}'.includes(searchQuery.toLowerCase()) || '{{ strtolower(addslashes($katalogNamaUkm)) }}'.includes(searchQuery.toLowerCase())"
                        class="bg-white border border-gray-200 rounded-2xl p-5 shadow-sm hover:shadow-md transition flex flex-col justify-between">
                        <div>
                            <div class="w-full h-36 bg-gray-50 rounded-xl mb-3 overflow-hidden border border-gray-100 flex items-center justify-center relative">
                                @if($katalog->foto_path)
                                <img src="{{ asset('storage/' . $katalog->foto_path) }}" alt="{{ $katalog->nama_alat }}" class="w-full h-full object-cover">
                                @else
                                <div class="text-center p-2 text-gray-400">
                                    <span class="text-xs font-medium">Foto Tidak Tersedia</span>
                                </div>
                                @endif
                            </div>

                            <div class="flex items-center justify-between gap-2 mb-2">
                                <span class="px-2.5 py-0.5 bg-blue-50 text-blue-600 text-[11px] font-semibold rounded-full border border-blue-100">
                                    {{ $katalog->kategori ?? 'Umum' }}
                                </span>

                                @if ($katalogTersedia)
                                <span class="text-[11px] text-emerald-600 font-semibold">
                                    Tersedia ({{ $katalogStokTersedia }}/{{ $katalogStokTotal }})
                                </span>
                                @else
                                <span class="text-[11px] text-amber-600 font-semibold">
                                    Habis (0/{{ $katalogStokTotal }})
                                </span>
                                @endif
                            </div>

                            <h3 class="font-bold text-gray-900 text-base mb-1 leading-snug">{{ $katalog->nama_alat }}</h3>
                            <p class="text-xs text-blue-600 font-semibold mb-2">
                                UKM Pemilik: {{ $katalog->user->nama_ukm ?? $katalog->user->name }}
                            </p>

                            @if ($katalog->user->no_hp)
                            <a href="https://wa.me/{{ preg_replace('/^0/', '62', preg_replace('/[^0-9]/', '', $katalog->user->no_hp)) }}?text=Halo%20Admin%20{{ urlencode($katalog->user->nama_ukm ?? $katalog->user->name) }},%20saya%20tertarik%20meminjam%20{{ urlencode($katalog->nama_alat) }}..."
                                target="_blank"
                                class="inline-block text-[11px] font-semibold text-emerald-600 hover:text-emerald-700 underline mb-3">
                                Hubungi Admin WA
                            </a>
                            @endif

                            <!-- TRACKING SEMUA PEMINJAM AKTIF -->
                            @if ($katalog->peminjamansAktif && $katalog->peminjamansAktif->count() > 0)
                            <div class="mb-3 p-2.5 bg-amber-50 border border-amber-200 rounded-xl text-[11px] text-amber-900 space-y-1.5">
                                @foreach ($katalog->peminjamansAktif as $aktif)
                                <div class="{{ !$loop->last ? 'pb-1.5 border-b border-amber-200/70' : '' }}">
                                    <p>Dipinjam: <span class="font-bold">{{ $aktif->user->name ?? 'Mahasiswa' }}</span> ({{ $aktif->jumlah ?? 1 }} unit)</p>
                                    <p class="text-amber-700">Kembali: <span class="font-semibold">{{ \Carbon\Carbon::parse($aktif->tgl_kembali)->format('d M Y') }}</span></p>
                                </div>
                                @endforeach
                            </div>
                            @endif
                        </div>

                        @if ($katalogTersedia)
                        <button type="button"
                            @click="pinjamData = { id: '{{ $katalog->id }}', nama_alat: '{{ addslashes($katalog->nama_alat) }}', nama_organisasi: '{{ addslashes($katalog->user->nama_ukm ?? $katalog->user->name) }}', stok_tersedia: {{ $katalogStokTersedia }} }; showModalPinjam = true"
                            class="w-full py-2 bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold rounded-xl transition shadow-sm text-center">
                            Ajukan Pinjam &rarr;
                        </button>
                        @else
                        <button type="button" disabled
                            class="w-full py-2 bg-gray-200 text-gray-400 text-xs font-semibold rounded-xl cursor-not-allowed text-center">
                            Tidak Tersedia
                        </button>
                        @endif
                    </div>
                    @empty
                    <div class="col-span-full bg-white p-12 rounded-2xl border border-gray-200 text-center text-sm text-gray-400">
                        Belum ada alat dari organisasi lain yang tersedia untuk dipinjam saat ini.
                    </div>
                    @endforelse
                </div>
            </div>





            <!-- TABEL STATUS PINJAMAN SAYA KE UKM LAIN -->
            <section class="bg-white border border-gray-200 rounded-2xl shadow-sm overflow-hidden">
                <div class="p-5 border-b border-gray-100">
                    <h2 class="text-base font-bold text-gray-900">Status Pinjaman Saya ke Organisasi Lain</h2>
                    <p class="text-xs text-gray-500 mt-0.5">Tracking permohonan pinjam alat yang diajukan UKM Anda ke UKM lain.</p>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-gray-50 border-b border-gray-200 text-xs font-semibold text-gray-500 uppercase tracking-wider">
                                <th class="py-3.5 px-5">Nama Alat & Jumlah</th>
                                <th class="py-3.5 px-5">Keperluan Pinjam</th>
                                <th class="py-3.5 px-5">Rencana Periode Pinjam</th>
                                <th class="py-3.5 px-5">Status Pengajuan</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 text-sm">
                            @forelse ($pinjamanSaya as $pinjaman)
                            <tr class="hover:bg-gray-50/50 transition">
                                <td class="py-4 px-5 font-bold text-gray-900">
                                    <span>{{ $pinjaman->alat->nama_alat ?? '-' }}</span>
                                    <span class="ml-1.5 px-2 py-0.5 bg-blue-50 text-blue-700 text-xs font-semibold rounded-md">
                                        {{ $pinjaman->jumlah ?? 1 }} unit
                                    </span>
                                </td>
                                <td class="py-4 px-5 text-gray-600">{{ $pinjaman->alasan_pinjam ?? '-' }}</td>
                                <td class="py-4 px-5 text-gray-800 font-medium text-xs whitespace-nowrap">
                                    {{ $pinjaman->tgl_pinjam ? \Carbon\Carbon::parse($pinjaman->tgl_pinjam)->format('d M') : '-' }}
                                    s/d
                                    {{ $pinjaman->tgl_kembali ? \Carbon\Carbon::parse($pinjaman->tgl_kembali)->format('d M Y') : '-' }}
                                </td>
                                <td class="py-4 px-5">
                                    @if ($pinjaman->status === 'pending')
                                    <div class="flex items-center gap-3">
                                        <span class="px-3 py-1 bg-amber-50 text-amber-700 border border-amber-200 text-xs font-semibold rounded-full">Menunggu ACC</span>
                                        <button @click="cancelData = { id: '{{ $pinjaman->id }}', nama_alat: '{{ addslashes($pinjaman->alat->nama_alat ?? '') }}' }; showModalCancel = true"
                                            class="text-xs font-semibold text-red-600 hover:text-red-800 underline">
                                            Batalkan
                                        </button>
                                    </div>
                                    @elseif ($pinjaman->status === 'approved')
                                    <div class="flex flex-col gap-2">
                                        <span class="px-3 py-1 bg-emerald-50 text-emerald-700 border border-emerald-200 text-xs font-semibold rounded-full w-fit">Disetujui</span>
                                        @if ($pinjaman->alat && ($pinjaman->alat->stok_tersedia ?? 0) > 0)
                                        <button type="button"
                                            @click="pinjamData = { id: '{{ $pinjaman->alat->id }}', nama_alat: '{{ addslashes($pinjaman->alat->nama_alat) }}', nama_organisasi: '{{ addslashes($pinjaman->alat->user->nama_ukm ?? $pinjaman->alat->user->name ?? '') }}', stok_tersedia: {{ $pinjaman->alat->stok_tersedia }} }; showModalPinjam = true"
                                            class="inline-flex items-center gap-1 px-3 py-1.5 bg-blue-50 hover:bg-blue-100 text-blue-700 border border-blue-200 text-xs font-semibold rounded-lg transition w-fit">
                                            + Tambah Unit (Sisa {{ $pinjaman->alat->stok_tersedia }})
                                        </button>
                                        @endif
                                    </div>
                                    @elseif ($pinjaman->status === 'rejected')
                                    <div>
                                        <span class="px-3 py-1 bg-red-50 text-red-700 border border-red-200 text-xs font-semibold rounded-full">Ditolak</span>
                                        @if ($pinjaman->catatan_penolakan)
                                        <p class="text-[11px] text-red-600 mt-1 italic">"{{ $pinjaman->catatan_penolakan }}"</p>
                                        @endif
                                    </div>
                                    @elseif ($pinjaman->status === 'canceled')
                                    <span class="px-3 py-1 bg-gray-100 text-gray-600 border border-gray-200 text-xs font-semibold rounded-full">Dibatalkan</span>
                                    @else
                                    <span class="px-3 py-1 bg-gray-100 text-gray-700 border border-gray-200 text-xs font-semibold rounded-full">Selesai</span>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="py-10 text-center text-sm text-gray-400">
                                    Anda belum pernah mengajukan peminjaman ke organisasi lain.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>
        </div>

        <!-- MODAL DARI KOMPONEN ADMIN -->
        <x-admin.modal />

    </main>

    <!-- FOOTER -->
    <footer class="w-full bg-white border-t border-gray-200 py-4 mt-auto text-center text-xs text-gray-500">
        © {{ date('Y') }} PinjamAlat. Hak cipta dilindungi.
    </footer>

</body>

</html>