<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PinjamAlat - Dashboard Peminjam</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        [x-cloak] {
            display: none !important;
        }
    </style>
</head>

<body class="bg-[#F8FAFC] text-gray-900 font-sans min-h-screen flex flex-col justify-between overflow-y-scroll" x-data="{
    activeTab: 'katalog',
    searchQuery: '',
    statusFilter: 'semua',
    statusPeminjamFilter: 'semua',
    showModalPinjam: false,
    showModalCancel: false,
    showModalProfile: false,
    showModalDetail: false,

    katalogList: @js($katalogAlats),
    selectedAlat: null,

    openDetailById(id) {
        this.selectedAlat = this.katalogList.find(item => item.id == id);
        this.showModalDetail = true;
    },

    formPinjam: { id: '', nama: '', ukm: '' },
    cancelData: { id: '', nama: '' },

    openModalPinjam(id, nama, ukm) {
        this.formPinjam = { id, nama, ukm };
        this.showModalPinjam = true;
    },

    openCancel(id, nama) {
        this.cancelData = { id, nama };
        this.showModalCancel = true;
    }
}">

    <!-- PANGGIL HEADER KOMPONEN -->
    <x-peminjam.header />

    <main class="max-w-7xl w-full mx-auto px-6 py-8 flex-1 space-y-6 min-h-[500px]">

        <!-- ALERTS NOTIFIKASI -->
        @if(session('success'))
        <div class="p-4 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-2xl text-xs font-semibold flex items-center gap-2 shadow-sm">
            ✅ {{ session('success') }}
        </div>
        @endif
        @if(session('error'))
        <div class="p-4 bg-rose-50 border border-rose-200 text-rose-800 rounded-2xl text-xs font-semibold flex items-center gap-2 shadow-sm">
            ⚠️ {{ session('error') }}
        </div>
        @endif

        <!-- PANGGIL KOMPONEN NAV TAB -->
        <x-peminjam.nav-tab :pinjamanSaya="$pinjamanSaya" />

        <!-- TAB 1: KATALOG ALAT TERSEDIA -->
        <div x-show="activeTab === 'katalog'" class="space-y-4" x-transition>
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <h2 class="text-xl font-bold text-gray-900">Katalog Alat Lintas Organisasi</h2>
                    <p class="text-xs text-gray-500 mt-0.5">Cari dan ajukan peminjaman alat dari berbagai UKM kampus.</p>
                </div>

                <div class="flex flex-wrap items-center gap-2">
                    <div class="flex items-center bg-gray-100 p-1 rounded-xl border border-gray-200">
                        <button @click="statusFilter = 'semua'"
                            :class="statusFilter === 'semua' ? 'bg-white text-gray-900 font-bold shadow-sm' : 'text-gray-500 hover:text-gray-900'"
                            class="px-3 py-1.5 rounded-lg text-xs transition">
                            Semua
                        </button>
                        <button @click="statusFilter = 'tersedia'"
                            :class="statusFilter === 'tersedia' ? 'bg-[#00B050] text-white font-bold shadow-sm' : 'text-gray-500 hover:text-gray-900'"
                            class="px-3 py-1.5 rounded-lg text-xs transition">
                            🟢 Tersedia
                        </button>
                        <button @click="statusFilter = 'dipakai'"
                            :class="statusFilter === 'dipakai' ? 'bg-[#D97706] text-white font-bold shadow-sm' : 'text-gray-500 hover:text-gray-900'"
                            class="px-3 py-1.5 rounded-lg text-xs transition">
                            🟠 Dipinjam
                        </button>
                    </div>

                    <div class="w-full sm:w-60">
                        <input type="text" x-model="searchQuery" placeholder="🔍 Cari nama barang..." class="w-full px-3.5 py-2 border border-gray-300 rounded-xl text-xs focus:ring-2 focus:ring-blue-500 shadow-sm">
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-2xl border border-gray-200 overflow-hidden shadow-sm">
                <table class="w-full text-left border-collapse table-fixed">
                    <thead>
                        <tr class="bg-gray-50/80 border-b border-gray-200 text-xs font-semibold text-gray-500 uppercase tracking-wider">
                            <th class="py-3.5 px-5 w-20">Foto</th>
                            <th class="py-3.5 px-5 w-auto">Nama Barang</th>
                            <th class="py-3.5 px-5 w-32">Kategori</th>
                            <th class="py-3.5 px-5 w-44">Pemilik UKM</th>
                            <th class="py-3.5 px-5 w-44 text-center">Status Current</th>
                            <th class="py-3.5 px-5 w-40 text-center">Aksi Peminjaman</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 text-sm">
                        @forelse ($katalogAlats as $katalog)
                        <tr x-show="(statusFilter === 'semua' || (statusFilter === 'tersedia' && '{{ $katalog->status }}' === 'tersedia') || (statusFilter === 'dipakai' && ('{{ $katalog->status }}' === 'dipakai' || '{{ $katalog->status }}' === 'dipinjam'))) && (searchQuery === '' || '{{ strtolower($katalog->nama_alat) }}'.includes(searchQuery.toLowerCase()) || '{{ strtolower($katalog->kategori) }}'.includes(searchQuery.toLowerCase()))"
                            class="hover:bg-gray-50/50 transition">

                            <!-- FOTO ALAT -->
                            <td class="py-3.5 px-5 cursor-pointer" @click="openDetailById({{ $katalog->id }})">
                                @if($katalog->foto_path)
                                <img src="{{ asset('storage/' . $katalog->foto_path) }}" alt="{{ $katalog->nama_alat }}" class="w-11 h-11 object-cover rounded-xl border border-gray-200 hover:opacity-80 transition">
                                @else
                                <div class="w-11 h-11 bg-gray-100 border border-gray-200 rounded-xl flex items-center justify-center text-gray-400 text-lg hover:bg-gray-200 transition">
                                    📷
                                </div>
                                @endif
                            </td>

                            <!-- NAMA BARANG -->
                            <td class="py-4 px-5 font-bold text-gray-900 truncate cursor-pointer hover:text-blue-600 transition" @click="openDetailById({{ $katalog->id }})">
                                {{ $katalog->nama_alat }}
                            </td>

                            <td class="py-4 px-5 truncate">
                                <span class="px-2.5 py-1 bg-gray-100 text-gray-600 text-xs font-semibold rounded-full whitespace-nowrap">
                                    {{ $katalog->kategori ?? 'Umum' }}
                                </span>
                            </td>

                            <td class="py-4 px-5 font-semibold text-blue-600 truncate">
                                🏢 {{ $katalog->user->nama_ukm ?? $katalog->user->name }}
                            </td>

                            <!-- STATUS CURRENT -->
                            <td class="py-4 px-5 text-center">
                                @if ($katalog->status === 'dipakai' || $katalog->status === 'dipinjam')
                                @php
                                $pinjamAktif = $katalog->peminjamans
                                    ?->where('status', 'approved')
                                    ->sortByDesc('tgl_kembali')
                                    ->first();
                                @endphp
                                <span class="inline-block px-3 py-1 bg-[#D97706] text-white text-xs font-bold rounded-full shadow-sm whitespace-nowrap">
                                    @if($pinjamAktif && $pinjamAktif->tgl_kembali)
                                    Dipakai s/d {{ \Carbon\Carbon::parse($pinjamAktif->tgl_kembali)->format('d M') }}
                                    @else
                                    Sedang Dipakai
                                    @endif
                                </span>
                                @else
                                <span class="inline-block px-3 py-1 bg-[#00B050] text-white text-xs font-bold rounded-full shadow-sm whitespace-nowrap">
                                    Tersedia
                                </span>
                                @endif
                            </td>

                            <!-- AKSI PEMINJAMAN -->
                            <td class="py-4 px-5 text-center">
                                @if ($katalog->status === 'tersedia')
                                <button type="button" @click="openModalPinjam({{ $katalog->id }}, '{{ $katalog->nama_alat }}', '{{ $katalog->user->nama_ukm ?? $katalog->user->name }}')" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold rounded-xl transition shadow-sm whitespace-nowrap">
                                    + Pinjam Alat
                                </button>
                                @else
                                <button type="button" disabled class="px-4 py-2 bg-gray-200 text-gray-400 text-xs font-bold rounded-xl cursor-not-allowed whitespace-nowrap">
                                    Sedang Dipinjam
                                </button>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="py-10 text-center text-sm text-gray-400">
                                Belum ada alat dari organisasi lain yang tersedia saat ini.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- TAB 2: STATUS PENGAJUAN SAYA -->
        <div x-show="activeTab === 'status'" class="space-y-4" x-cloak x-transition>
            <div>
                <h2 class="text-xl font-bold text-gray-900">Status Pengajuan Peminjaman Saya</h2>
                <p class="text-xs text-gray-500 mt-0.5">Pantau status persetujuan dari UKM pemilik alat secara real-time.</p>
            </div>

            <div class="bg-white rounded-2xl border border-gray-200 overflow-hidden shadow-sm">
                <table class="w-full text-left border-collapse">
                    <thead class="bg-gray-50/80 border-b border-gray-200 text-xs font-semibold text-gray-500 uppercase tracking-wider">
                        <tr>
                            <th class="py-3.5 px-5">Nama Alat</th>
                            <th class="py-3.5 px-5">Organisasi / UKM</th>
                            <th class="py-3.5 px-5">Alasan Peminjaman</th>
                            <th class="py-3.5 px-5">Tgl Pinjam & Kembali</th>
                            <th class="py-3.5 px-5 text-center">Status</th>
                            <th class="py-3.5 px-5 text-center">Aksi / Kontak</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 text-sm">
                        @forelse($pinjamanSaya as $pinjam)
                        <tr class="hover:bg-gray-50/50 transition">

                            <!-- NAMA ALAT -->
                            <td class="py-4 px-5 font-bold text-gray-900 cursor-pointer hover:text-blue-600 transition"
                                @click="openDetailById({{ $pinjam->alat_id }})">
                                <div class="inline-flex items-center gap-2 whitespace-nowrap">
                                    <span>{{ $pinjam->alat->nama_alat ?? 'Alat Dihapus' }}</span>
                                    <span class="shrink-0 text-[10px] bg-gray-100 text-gray-600 px-2 py-0.5 rounded-lg border border-gray-200 hover:bg-gray-200 transition font-semibold">
                                        🔍 Detail
                                    </span>
                                </div>
                            </td>

                            <td class="py-4 px-5 text-blue-600 font-semibold">
                                🏢 {{ $pinjam->alat->user->nama_ukm ?? $pinjam->alat->user->name ?? '-' }}
                            </td>
                            <td class="py-4 px-5 text-gray-600 max-w-xs truncate">
                                {{ $pinjam->alasan_pinjam }}
                            </td>
                            <td class="py-4 px-5 text-xs text-gray-600 font-medium">
                                {{ $pinjam->tgl_pinjam }} s/d {{ $pinjam->tgl_kembali }}
                            </td>

                            <!-- STATUS PENGAJUAN -->
                            <td class="py-4 px-5 text-center">
                                @if($pinjam->status === 'pending')
                                <span class="inline-block px-3 py-1 bg-amber-500 text-white text-xs font-bold rounded-full">
                                    Menunggu Persetujuan
                                </span>
                                @elseif($pinjam->status === 'approved')
                                <span class="inline-block px-3 py-1 bg-[#00B050] text-white text-xs font-bold rounded-full">
                                    Disetujui
                                </span>
                                <div class="text-[11px] text-emerald-700 font-medium mt-1">
                                    Silakan hubungi kontak UKM untuk pengambilan alat.
                                </div>
                                @elseif($pinjam->status === 'canceled')
                                <span class="inline-block px-3 py-1 bg-gray-400 text-white text-xs font-bold rounded-full">
                                    Dibatalkan
                                </span>
                                @elseif($pinjam->status === 'selesai')
                                <span class="inline-block px-3 py-1 bg-blue-600 text-white text-xs font-bold rounded-full">
                                    Selesai
                                </span>
                                @else
                                <span class="inline-block px-3 py-1 bg-rose-600 text-white text-xs font-bold rounded-full">
                                    Ditolak
                                </span>
                                @endif
                            </td>

                            <!-- AKSI / KONTAK PENGAMBILAN -->
                            <td class="py-4 px-5 text-center">
                                @if($pinjam->status === 'pending')
                                <button type="button" @click="openCancel({{ $pinjam->id }}, '{{ $pinjam->alat->nama_alat ?? '' }}')" class="px-4 py-1.5 bg-rose-600 hover:bg-rose-700 text-white text-xs font-bold rounded-xl transition shadow-sm">
                                    Batalkan
                                </button>
                                @elseif($pinjam->status === 'approved')
                                @php
                                $noHp = $pinjam->alat->user->no_hp ?? null;
                                $waNumber = $noHp ? preg_replace('/^0/', '62', preg_replace('/[^0-9]/', '', $noHp)) : null;
                                $pesan = 'Halo Admin ' . ($pinjam->alat->user->nama_ukm ?? $pinjam->alat->user->name) . ', pengajuan peminjaman ' . ($pinjam->alat->nama_alat ?? 'alat') . ' saya sudah disetujui. Saya mau koordinasi untuk pengambilan barang.';
                                @endphp

                                @if($waNumber)
                                <a href="https://wa.me/{{ $waNumber }}?text={{ urlencode($pesan) }}"
                                   target="_blank"
                                   class="inline-flex items-center gap-1.5 px-3.5 py-2 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold rounded-xl transition shadow-sm">
                                    💬 Hubungi WA Admin
                                </a>
                                @else
                                <span class="text-xs text-gray-400 font-medium">No. WA Tidak Tersedia</span>
                                @endif
                                @else
                                <span class="text-xs text-gray-400 font-medium">-</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="py-8 text-center text-sm text-gray-400">
                                Belum ada pengajuan peminjaman alat saat ini.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </main>

    <!-- KUMPULAN MODAL KOMPONEN -->
    <x-peminjam.modal-detail />
    <x-peminjam.modal-pinjam />
    <x-peminjam.modal-cancel />
    <x-peminjam.modal-profile />

</body>

</html>