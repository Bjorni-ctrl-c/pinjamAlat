<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Katalog Inventaris Kampus') }}
            </h2>
            <span class="text-xs text-gray-500">Cari alat dan cek ketersediaan sebelum mengajukan peminjaman.</span>
        </div>
    </x-slot>

    <div class="py-6" x-data="{
        activeNav: 'katalog',
        searchQuery: '',
        selectedKategori: 'Semua',
        selectedStatusTag: 'Semua',
        showModalPinjam: false,
        showModalCancel: false,
        showChatbot: false,
        
        // State Alat yang Dipilih di Detail Panel Kanan
        selectedAlat: @js($katalogAlats->first() ?? null),

        // State Modal Pinjam
        formPinjam: { id: '', nama: '', ukm: '' },
        cancelData: { id: '', nama: '' },

        openModalPinjam(alat) {
            this.formPinjam = {
                id: alat.id,
                nama: alat.nama_alat,
                ukm: alat.user ? (alat.user.nama_ukm || alat.user.name) : 'UKM Kampus'
            };
            this.showModalPinjam = true;
        },

        openCancel(id, nama) {
            this.cancelData = { id, nama };
            this.showModalCancel = true;
        }
    }">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <!-- NOTIFIKASI ALERTS -->
            @if(session('success'))
            <div class="mb-4 p-4 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-xl text-sm font-medium flex items-center gap-2">
                ✅ {{ session('success') }}
            </div>
            @endif
            @if(session('error'))
            <div class="mb-4 p-4 bg-rose-50 border border-rose-200 text-rose-800 rounded-xl text-sm font-medium flex items-center gap-2">
                ⚠️ {{ session('error') }}
            </div>
            @endif

            <!-- TOP SUB-HEADER BAR (Katalog, Status Saya, & Button CS AI) -->
            <div class="bg-white rounded-2xl p-3 border border-gray-200 shadow-sm mb-6 flex flex-wrap items-center justify-between gap-3">
                <div class="flex items-center gap-2">
                    <button @click="activeNav = 'katalog'"
                        :class="activeNav === 'katalog' ? 'bg-blue-50 text-blue-600 font-bold border-blue-200' : 'text-gray-600 hover:bg-gray-50 border-transparent'"
                        class="px-4 py-2 text-xs sm:text-sm rounded-xl border transition">
                        📦 Katalog
                    </button>
                    <button @click="activeNav = 'status'"
                        :class="activeNav === 'status' ? 'bg-blue-50 text-blue-600 font-bold border-blue-200' : 'text-gray-600 hover:bg-gray-50 border-transparent'"
                        class="px-4 py-2 text-xs sm:text-sm rounded-xl border transition flex items-center gap-1.5">
                        📋 Status Saya
                        <span class="px-2 py-0.5 text-[10px] bg-blue-100 text-blue-700 rounded-full font-bold">{{ $pinjamanSaya->count() }}</span>
                    </button>
                </div>

                <!-- TOMBOL AI CHATBOT (GEMINI API) -->
                <button type="button" @click="showChatbot = true" class="px-3.5 py-1.5 bg-emerald-100 hover:bg-emerald-200 text-emerald-800 border border-emerald-300 rounded-full text-xs font-bold transition flex items-center gap-2 shadow-sm">
                    <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                    🟢 CS AI
                </button>
            </div>

            <!-- VIEW 1: KATALOG UTAMA (SPLIT LAYOUT) -->
            <div x-show="activeNav === 'katalog'">

                <!-- FILTER BAR (SEARCH, KATEGORI, STATUS TAG) -->
                <div class="bg-white p-4 rounded-2xl border border-gray-200 shadow-sm mb-6 flex flex-wrap items-center justify-between gap-4">
                    <div class="flex flex-wrap items-center gap-3 w-full lg:w-auto">
                        <input type="text" x-model="searchQuery" placeholder="Cari nama atau kode alat..." class="px-3.5 py-2 border border-gray-300 rounded-xl text-xs sm:text-sm w-full sm:w-64 focus:ring-2 focus:ring-blue-500">

                        <select x-model="selectedKategori" class="px-3.5 py-2 border border-gray-300 rounded-xl text-xs sm:text-sm focus:ring-2 focus:ring-blue-500">
                            <option value="Semua">Kategori: Semua</option>
                            <option value="Kamera">Kamera</option>
                            <option value="Audio">Audio</option>
                            <option value="Proyektor">Proyektor</option>
                            <option value="Lainnya">Lainnya</option>
                        </select>
                    </div>

                    <!-- BADGE STATUS FILTER -->
                    <div class="flex items-center gap-1.5 overflow-x-auto w-full lg:w-auto pb-1 lg:pb-0">
                        <button @click="selectedStatusTag = 'Semua'" :class="selectedStatusTag === 'Semua' ? 'bg-blue-600 text-white font-bold' : 'bg-gray-100 text-gray-600 hover:bg-gray-200'" class="px-3 py-1.5 rounded-xl text-xs transition">Semua</button>
                        <button @click="selectedStatusTag = 'tersedia'" :class="selectedStatusTag === 'tersedia' ? 'bg-blue-600 text-white font-bold' : 'bg-gray-100 text-gray-600 hover:bg-gray-200'" class="px-3 py-1.5 rounded-xl text-xs transition">Tersedia</button>
                        <button @click="selectedStatusTag = 'dipakai'" :class="selectedStatusTag === 'dipakai' ? 'bg-blue-600 text-white font-bold' : 'bg-gray-100 text-gray-600 hover:bg-gray-200'" class="px-3 py-1.5 rounded-xl text-xs transition">Dipinjam</button>
                    </div>
                </div>

                <!-- MAIN SPLIT GRID -->
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

                    <!-- TABEL KATALOG (KIRI - 2 KOLOM) -->
                    <div class="lg:col-span-2 bg-white rounded-2xl border border-gray-200 overflow-hidden shadow-sm">
                        <div class="overflow-x-auto">
                            <table class="w-full text-left border-collapse">
                                <thead class="bg-gray-50/80 border-b border-gray-200 text-[11px] text-gray-500 uppercase tracking-wider">
                                    <tr>
                                        <th class="p-3.5">Kode</th>
                                        <th class="p-3.5">Nama Alat</th>
                                        <th class="p-3.5">Kategori</th>
                                        <th class="p-3.5">Kondisi</th>
                                        <th class="p-3.5">Status</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-100 text-xs">
                                    @forelse($katalogAlats as $index => $alat)
                                    <tr @click="selectedAlat = @js($alat)"
                                        :class="selectedAlat && selectedAlat.id === {{ $alat->id }} ? 'bg-blue-50/60 font-semibold' : 'hover:bg-gray-50'"
                                        class="cursor-pointer transition">
                                        <td class="p-3.5 text-gray-500 font-mono">ALT-00{{ $alat->id }}</td>
                                        <td class="p-3.5 font-bold text-gray-900">{{ $alat->nama_alat }}</td>
                                        <td class="p-3.5 text-gray-600">{{ $alat->kategori ?? 'Umum' }}</td>
                                        <td class="p-3.5 text-gray-600">Baik</td>
                                        <td class="p-3.5">
                                            @if($alat->status === 'tersedia')
                                            <span class="px-2.5 py-1 bg-emerald-100 text-emerald-800 rounded-full text-[10px] font-bold">🟢 READY</span>
                                            @else
                                            <span class="px-2.5 py-1 bg-rose-100 text-rose-800 rounded-full text-[10px] font-bold">🔴 DIPINJAM</span>
                                            @endif
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="5" class="p-8 text-center text-gray-500">
                                            Belum ada alat dalam inventaris.
                                        </td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- DETAIL PANEL (KANAN - 1 KOLOM) -->
                    <div class="bg-white rounded-2xl border border-gray-200 p-5 shadow-sm h-fit sticky top-24">
                        <template x-if="selectedAlat">
                            <div>
                                <div class="w-full h-40 bg-gray-100 rounded-xl mb-4 flex items-center justify-center text-gray-400 font-bold border border-gray-200">
                                    <span x-text="'📷 [Foto ' + (selectedAlat ? selectedAlat.nama_alat : '') + ']' "></span>
                                </div>

                                <h3 class="text-lg font-bold text-gray-900" x-text="selectedAlat.nama_alat"></h3>
                                <p class="text-xs text-gray-400 font-mono mb-2" x-text="'Kode: ALT-00' + selectedAlat.id"></p>

                                <div class="mb-4">
                                    <template x-if="selectedAlat.status === 'tersedia'">
                                        <span class="px-2.5 py-1 bg-emerald-100 text-emerald-800 rounded-full text-xs font-bold">🟢 READY / TERSEDIA</span>
                                    </template>
                                    <template x-if="selectedAlat.status !== 'tersedia'">
                                        <span class="px-2.5 py-1 bg-rose-100 text-rose-800 rounded-full text-xs font-bold">🔴 SEDANG DIPAKAI</span>
                                    </template>
                                </div>

                                <div class="space-y-2.5 border-t border-b border-gray-100 py-3 text-xs mb-5">
                                    <div class="flex justify-between">
                                        <span class="text-gray-500">Kategori</span>
                                        <span class="font-semibold text-gray-800" x-text="selectedAlat.kategori || 'Umum'"></span>
                                    </div>
                                    <div class="flex justify-between">
                                        <span class="text-gray-500">Kondisi</span>
                                        <span class="font-semibold text-emerald-700">Baik</span>
                                    </div>
                                    <div class="flex justify-between">
                                        <span class="text-gray-500">Lokasi Sekre</span>
                                        <span class="font-semibold text-gray-800" x-text="'Sekre ' + (selectedAlat.user ? (selectedAlat.user.nama_ukm || selectedAlat.user.name) : 'Kampus')"></span>
                                    </div>
                                    <div class="flex justify-between">
                                        <span class="text-gray-500">Unit Pengelola</span>
                                        <span class="font-semibold text-blue-600" x-text="selectedAlat.user ? (selectedAlat.user.nama_ukm || selectedAlat.user.name) : 'Kampus'"></span>
                                    </div>
                                </div>

                                <template x-if="selectedAlat.status === 'tersedia'">
                                    <button type="button" @click="openModalPinjam(selectedAlat)" class="w-full py-2.5 bg-blue-600 hover:bg-blue-700 text-white rounded-xl text-xs font-bold shadow-sm transition">
                                        Pinjam Alat Ini
                                    </button>
                                </template>
                                <template x-if="selectedAlat.status !== 'tersedia'">
                                    <button type="button" disabled class="w-full py-2.5 bg-gray-100 text-gray-400 rounded-xl text-xs font-bold cursor-not-allowed">
                                        Alat Sedang Dipinjam
                                    </button>
                                </template>
                                <p class="text-[10px] text-center text-gray-400 mt-2">Sertakan KTM aktif saat verifikasi fisik di Sekre.</p>
                            </div>
                        </template>

                        <template x-if="!selectedAlat">
                            <div class="p-6 text-center text-gray-400 text-xs">Pilih salah satu alat di tabel untuk melihat detail.</div>
                        </template>
                    </div>

                </div>
            </div>

            <!-- VIEW 2: TABEL STATUS PEMINJAMAN SAYA -->
            <div x-show="activeNav === 'status'" x-cloak>
                <div class="bg-white rounded-2xl border border-gray-200 overflow-hidden shadow-sm">
                    <table class="w-full text-left border-collapse">
                        <thead class="bg-gray-50 border-b border-gray-200 text-xs text-gray-500 uppercase">
                            <tr>
                                <th class="p-4">Alat & Organisasi</th>
                                <th class="p-4">Tanggal Pinjam</th>
                                <th class="p-4">Alasan</th>
                                <th class="p-4">Status</th>
                                <th class="p-4 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 text-xs">
                            @forelse($pinjamanSaya as $pinjam)
                            <tr class="hover:bg-gray-50">
                                <td class="p-4 font-semibold text-gray-900">
                                    {{ $pinjam->alat->nama_alat ?? 'Alat Dihapus' }}
                                    <div class="text-[10px] font-normal text-gray-500">{{ $pinjam->alat->user->nama_ukm ?? '-' }}</div>
                                </td>
                                <td class="p-4 text-gray-600">
                                    {{ $pinjam->tgl_pinjam }} s/d {{ $pinjam->tgl_kembali }}
                                </td>
                                <td class="p-4 text-gray-600 max-w-xs truncate">
                                    {{ $pinjam->alasan_pinjam }}
                                </td>
                                <td class="p-4">
                                    <span class="px-2.5 py-1 text-[10px] font-bold rounded-full 
                                            @if($pinjam->status === 'pending') bg-amber-100 text-amber-800
                                            @elseif($pinjam->status === 'approved') bg-emerald-100 text-emerald-800
                                            @elseif($pinjam->status === 'canceled') bg-gray-100 text-gray-600
                                            @else bg-rose-100 text-rose-800 @endif">
                                        {{ strtoupper($pinjam->status) }}
                                    </span>
                                </td>
                                <td class="p-4 text-right">
                                    @if($pinjam->status === 'pending')
                                    <button type="button" @click="openCancel({{ $pinjam->id }}, '{{ $pinjam->alat->nama_alat ?? '' }}')" class="px-3 py-1.5 bg-rose-50 hover:bg-rose-100 text-rose-700 rounded-lg text-xs font-bold border border-rose-200 transition">
                                        Batalkan
                                    </button>
                                    @else
                                    <span class="text-gray-400">-</span>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="p-6 text-center text-gray-500">Belum ada riwayat pengajuan peminjaman.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>

        <!-- MODAL 1: FORM PINJAM ALAT -->
        <div x-show="showModalPinjam" class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4" x-cloak x-transition>
            <div @click.away="showModalPinjam = false" class="bg-white rounded-2xl max-w-md w-full p-6 shadow-xl border border-gray-200">
                <h3 class="text-base font-bold text-gray-900 mb-4 border-b pb-3">📋 Ajukan Peminjaman</h3>

                <form method="POST" action="{{ route('peminjaman.store') }}">
                    @csrf
                    <input type="hidden" name="alat_id" :value="formPinjam.id">

                    <div class="mb-3 p-3 bg-blue-50/80 rounded-xl text-xs text-blue-900 border border-blue-100">
                        Meminjam: <strong x-text="formPinjam.nama"></strong> (<span x-text="formPinjam.ukm"></span>)
                    </div>

                    <div class="mb-3">
                        <label class="block text-xs font-semibold text-gray-700 mb-1">Alasan Peminjaman</label>
                        <textarea name="alasan_pinjam" rows="3" required placeholder="Jelaskan keperluan acara/kegiatan..." class="w-full px-3 py-2 border border-gray-300 rounded-lg text-xs focus:ring-2 focus:ring-blue-500"></textarea>
                    </div>

                    <div class="grid grid-cols-2 gap-3 mb-5">
                        <div>
                            <label class="block text-xs font-semibold text-gray-700 mb-1">Tgl Pinjam</label>
                            <input type="date" name="tgl_pinjam" required class="w-full px-3 py-2 border border-gray-300 rounded-lg text-xs focus:ring-2 focus:ring-blue-500">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-700 mb-1">Tgl Kembali</label>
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
                        <textarea name="alasan_batal" rows="3" required placeholder="Alasan membatalkan..." class="w-full px-3 py-2 border border-gray-300 rounded-lg text-xs focus:ring-2 focus:ring-blue-500"></textarea>
                    </div>

                    <div class="flex justify-end gap-2">
                        <button type="button" @click="showModalCancel = false" class="px-4 py-2 border border-gray-300 rounded-xl text-xs font-semibold text-gray-700 hover:bg-gray-50">Tutup</button>
                        <button type="submit" class="px-4 py-2 bg-rose-600 hover:bg-rose-700 text-white text-xs font-semibold rounded-xl shadow-sm">Ya, Batalkan</button>
                    </div>
                </form>
            </div>
        </div>

    </div>
</x-app-layout>