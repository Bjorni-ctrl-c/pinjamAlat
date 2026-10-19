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

    <!-- HEADER TOPBAR -->
    <header class="w-full bg-white border-b border-gray-200 px-8 py-4 flex items-center justify-between sticky top-0 z-40 shadow-sm">
        <div class="flex items-center gap-3">
            <a href="{{ url('/') }}" class="text-2xl font-black text-blue-600 tracking-tight flex items-center gap-2">
                <span class="w-8 h-8 bg-blue-600 rounded-xl flex items-center justify-center text-white text-sm shadow-sm">📦</span>
                PinjamAlat
            </a>
        </div>

        <div class="flex items-center gap-3">
            <button type="button" @click="showModalProfile = true" class="px-4 py-2 bg-blue-50 hover:bg-blue-100 text-blue-700 border border-blue-200 rounded-full text-xs font-bold transition flex items-center gap-2">
                👤 {{ auth()->user()->name }} (Mahasiswa)
            </button>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="px-4 py-2 bg-white border border-gray-300 hover:bg-gray-50 text-gray-700 rounded-xl text-xs font-bold transition">
                    Keluar
                </button>
            </form>
        </div>
    </header>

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

        <!-- NAVBAR TAB SWITCHER -->
        <div class="bg-white p-2 rounded-2xl border border-gray-200 shadow-sm flex flex-wrap items-center justify-between gap-3">
            <div class="flex items-center gap-2">
                <button @click="activeTab = 'katalog'"
                    :class="activeTab === 'katalog' ? 'bg-blue-600 text-white font-bold shadow-sm' : 'text-gray-600 hover:bg-gray-100'"
                    class="px-5 py-2.5 rounded-xl text-xs sm:text-sm transition flex items-center gap-2">
                    📦 Katalog Alat Tersedia
                </button>
                <button @click="activeTab = 'status'"
                    :class="activeTab === 'status' ? 'bg-blue-600 text-white font-bold shadow-sm' : 'text-gray-600 hover:bg-gray-100'"
                    class="px-5 py-2.5 rounded-xl text-xs sm:text-sm transition flex items-center gap-2">
                    📋 Status Pengajuan Saya
                    <span class="px-2 py-0.5 text-[10px] rounded-full font-bold"
                        :class="activeTab === 'status' ? 'bg-white text-blue-600' : 'bg-blue-100 text-blue-700'">
                        {{ $pinjamanSaya->count() }}
                    </span>
                </button>
            </div>

            <button type="button" @click="showModalProfile = true" class="px-3.5 py-2 bg-gray-50 hover:bg-gray-100 text-gray-700 border border-gray-200 rounded-xl text-xs font-bold transition flex items-center gap-1.5">
                📱 Edit No. WhatsApp
            </button>
        </div>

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

                            <!-- FOTO ALAT (BISA DIKLIK) -->
                            <td class="py-3.5 px-5 cursor-pointer" @click="openDetailById({{ $katalog->id }})">
                                @if($katalog->foto_path)
                                <img src="{{ asset('storage/' . $katalog->foto_path) }}" alt="{{ $katalog->nama_alat }}" class="w-11 h-11 object-cover rounded-xl border border-gray-200 hover:opacity-80 transition">
                                @else
                                <div class="w-11 h-11 bg-gray-100 border border-gray-200 rounded-xl flex items-center justify-center text-gray-400 text-lg hover:bg-gray-200 transition">
                                    📷
                                </div>
                                @endif
                            </td>

                            <!-- NAMA BARANG (BISA DIKLIK) -->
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

                            <!-- NAMA ALAT (FIX BADGE WRAP) -->
                            <!-- NAMA ALAT (TETAP SEJAJAR TERKUNCI HORIZONTAL) -->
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
        <!-- MODAL 1: FORM AJUKAN PEMINJAMAN ALAT -->
        <div x-show="showModalPinjam" class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4" x-cloak x-transition>
            <div @click.away="showModalPinjam = false" class="bg-white rounded-2xl max-w-md w-full p-6 shadow-xl border border-gray-200">
                <h3 class="text-base font-bold text-gray-900 mb-4 border-b pb-3">📋 Ajukan Peminjaman Alat</h3>

                <form method="POST" action="{{ route('peminjaman.store') }}">
                    @csrf
                    <input type="hidden" name="alat_id" :value="formPinjam.id">

                    <div class="mb-3 p-3 bg-blue-50 rounded-xl text-xs text-blue-900 border border-blue-100">
                        Barang: <strong x-text="formPinjam.nama"></strong> (<span x-text="formPinjam.ukm"></span>)
                    </div>

                    <div class="mb-3">
                        <label class="block text-xs font-semibold text-gray-700 mb-1">Alasan / Deskripsi Keperluan</label>
                        <textarea name="alasan_pinjam" rows="3" required placeholder="Contoh: Kegiatan Open Mic Himpunan..." class="w-full px-3 py-2 border border-gray-300 rounded-lg text-xs focus:ring-2 focus:ring-blue-500"></textarea>
                    </div>

                    <div class="grid grid-cols-2 gap-3 mb-5">
                        <div>
                            <label class="block text-xs font-semibold text-gray-700 mb-1">Tgl Pinjam</label>
                            <input type="date" name="tgl_pinjam" required class="w-full px-3 py-2 border border-gray-300 rounded-lg text-xs focus:ring-2 focus:ring-blue-500">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-700 mb-1">Rencana Tgl Kembali</label>
                            <input type="date" name="tgl_kembali" required class="w-full px-3 py-2 border border-gray-300 rounded-lg text-xs focus:ring-2 focus:ring-blue-500">
                        </div>
                    </div>

                    <div class="flex justify-end gap-2">
                        <button type="button" @click="showModalPinjam = false" class="px-4 py-2 border border-gray-300 rounded-xl text-xs font-semibold text-gray-700 hover:bg-gray-50">Batal</button>
                        <button type="submit" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold rounded-xl shadow-sm">Kirim Pengajuan</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- MODAL 2: BATALKAN PEMINJAMAN -->
        <div x-show="showModalCancel" class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4" x-cloak x-transition>
            <div @click.away="showModalCancel = false" class="bg-white rounded-2xl max-w-md w-full p-6 shadow-xl border border-gray-200">
                <h3 class="text-base font-bold text-gray-900 mb-4 border-b pb-3">❌ Batalkan Pengajuan</h3>

                <form :action="'/peminjaman/' + cancelData.id + '/cancel'" method="POST">
                    @csrf
                    @method('PATCH')

                    <div class="mb-4">
                        <label class="block text-xs font-semibold text-gray-700 mb-1">Alasan Pembatalan</label>
                        <textarea name="alasan_batal" rows="3" required placeholder="Alasan membatalkan pengajuan..." class="w-full px-3 py-2 border border-gray-300 rounded-lg text-xs focus:ring-2 focus:ring-blue-500"></textarea>
                    </div>

                    <div class="flex justify-end gap-2">
                        <button type="button" @click="showModalCancel = false" class="px-4 py-2 border border-gray-300 rounded-xl text-xs font-semibold text-gray-700 hover:bg-gray-50">Tutup</button>
                        <button type="submit" class="px-4 py-2 bg-rose-600 hover:bg-rose-700 text-white text-xs font-semibold rounded-xl shadow-sm">Ya, Batalkan</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- MODAL 3: EDIT PROFIL & NO. WHATSAPP -->
        <div x-show="showModalProfile" class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4" x-cloak x-transition>
            <div @click.away="showModalProfile = false" class="bg-white rounded-2xl max-w-md w-full p-6 shadow-xl border border-gray-200">
                <h3 class="text-base font-bold text-gray-900 mb-4 border-b pb-3">📱 Edit Profil & No. WhatsApp</h3>

                <form method="POST" action="{{ route('profile.update') }}">
                    @csrf
                    @method('PATCH')

                    <div class="mb-3">
                        <label class="block text-xs font-semibold text-gray-700 mb-1">Nama Lengkap</label>
                        <input type="text" name="name" value="{{ auth()->user()->name }}" required class="w-full px-3 py-2 border border-gray-300 rounded-lg text-xs focus:ring-2 focus:ring-blue-500">
                    </div>

                    <div class="mb-3">
                        <label class="block text-xs font-semibold text-gray-700 mb-1">Email</label>
                        <input type="email" name="email" value="{{ auth()->user()->email }}" required class="w-full px-3 py-2 border border-gray-300 rounded-lg text-xs focus:ring-2 focus:ring-blue-500">
                    </div>

                    <div class="mb-5">
                        <label class="block text-xs font-semibold text-gray-700 mb-1">No. WhatsApp Aktif</label>
                        <input type="text" name="no_hp" value="{{ auth()->user()->no_hp }}" placeholder="Contoh: 081234567890" required class="w-full px-3 py-2 border border-gray-300 rounded-lg text-xs focus:ring-2 focus:ring-blue-500">
                    </div>

                    <div class="flex justify-end gap-2">
                        <button type="button" @click="showModalProfile = false" class="px-4 py-2 border border-gray-300 rounded-xl text-xs font-semibold text-gray-700 hover:bg-gray-50">Batal</button>
                        <button type="submit" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold rounded-xl shadow-sm">Simpan</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- MODAL 4: DETAIL ALAT (POP-UP) -->
        <div x-show="showModalDetail" class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4" x-cloak x-transition>
            <div @click.away="showModalDetail = false" class="bg-white rounded-2xl max-w-md w-full p-6 shadow-xl border border-gray-200">
                <div class="flex justify-between items-center pb-3 border-b border-gray-100 mb-4">
                    <h3 class="text-base font-bold text-gray-900">🔍 Detail Inventaris Alat</h3>
                    <button @click="showModalDetail = false" class="text-gray-400 hover:text-gray-600 font-bold text-sm">✕</button>
                </div>

                <template x-if="selectedAlat">
                    <div>
                        <div class="w-full h-52 bg-gray-100 rounded-2xl mb-4 overflow-hidden border border-gray-200 flex items-center justify-center">
                            <template x-if="selectedAlat.foto_path">
                                <img :src="'/storage/' + selectedAlat.foto_path" :alt="selectedAlat.nama_alat" class="w-full h-full object-cover">
                            </template>
                            <template x-if="!selectedAlat.foto_path">
                                <div class="text-center p-4">
                                    <div class="text-4xl mb-1">📷</div>
                                    <div class="text-xs font-semibold text-gray-400">Tidak ada foto produk</div>
                                </div>
                            </template>
                        </div>

                        <div class="mb-4">
                            <span class="px-2.5 py-1 bg-blue-50 text-blue-700 border border-blue-100 text-xs font-semibold rounded-full" x-text="selectedAlat.kategori || 'Umum'"></span>
                            <h2 class="text-xl font-extrabold text-gray-900 mt-2" x-text="selectedAlat.nama_alat"></h2>
                            <p class="text-xs text-blue-600 font-bold mt-1 flex items-center gap-1">
                                🏢 UKM Pengelola: <span x-text="selectedAlat.user ? (selectedAlat.user.nama_ukm || selectedAlat.user.name) : 'Kampus'"></span>
                            </p>
                        </div>

                        <div class="bg-gray-50 rounded-xl p-3.5 space-y-2 text-xs mb-5 border border-gray-100">
                            <div class="flex justify-between">
                                <span class="text-gray-500">Kode Inventaris</span>
                                <span class="font-mono font-bold text-gray-800" x-text="'ALT-00' + selectedAlat.id"></span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-500">Kondisi Alat</span>
                                <span class="font-semibold text-emerald-600">Baik / Layak Pakai</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-500">Status Ketersediaan</span>
                                <template x-if="selectedAlat.status === 'tersedia'">
                                    <span class="font-bold text-emerald-600">🟢 Tersedia</span>
                                </template>
                                <template x-if="selectedAlat.status !== 'tersedia'">
                                    <span class="font-bold text-amber-600">🟠 Sedang Dipinjam</span>
                                </template>
                            </div>
                        </div>

                        <div class="flex gap-2">
                            <button type="button" @click="showModalDetail = false" class="w-1/2 py-2.5 border border-gray-300 text-gray-700 rounded-xl text-xs font-bold hover:bg-gray-50 transition">
                                Tutup
                            </button>

                            <template x-if="selectedAlat.status === 'tersedia'">
                                <button type="button" @click="showModalDetail = false; openModalPinjam(selectedAlat.id, selectedAlat.nama_alat, selectedAlat.user ? (selectedAlat.user.nama_ukm || selectedAlat.user.name) : 'Kampus')" class="w-1/2 py-2.5 bg-blue-600 hover:bg-blue-700 text-white rounded-xl text-xs font-bold transition shadow-sm">
                                    + Pinjam Alat
                                </button>
                            </template>
                            <template x-if="selectedAlat.status !== 'tersedia'">
                                <button type="button" disabled class="w-1/2 py-2.5 bg-gray-200 text-gray-400 rounded-xl text-xs font-bold cursor-not-allowed">
                                    Sedang Dipinjam
                                </button>
                            </template>
                        </div>
                    </div>
                </template>
            </div>
        </div>

</body>

</html>