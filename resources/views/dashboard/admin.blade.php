<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard Admin - {{ config('app.name', 'PinjamAlat') }}</title>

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
    activeTab: 'manajemen',
    searchQuery: '',
    showModalCreate: false, 
    showModalEdit: false, 
    showModalPinjam: false,
    showModalReject: false,
    showModalCancel: false,
    showModalProfile: false,
    showModalTambahAlat: false,
    showModalEditAlat: false,
    editData: { id: '', nama_alat: '', kategori: '' },
    pinjamData: { id: '', nama_alat: '', nama_organisasi: '' },
    rejectData: { id: '', nama_alat: '' },
    cancelData: { id: '', nama_alat: '' },
    profileData: { 
        name: '{{ auth()->user()->name }}', 
        nama_ukm: '{{ auth()->user()->nama_ukm ?? '' }}', 
        no_hp: '{{ auth()->user()->no_hp ?? '' }}' 
    }
}" class="bg-[#F8FAFC] text-gray-900 font-sans antialiased min-h-screen flex flex-col justify-between">

    <!-- NAVBAR HEADER (KOMPONEN) -->
    <x-admin.header />

    <!-- MAIN CONTENT -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 w-full flex-1">

        <!-- Flash Message Success & Error -->
        @if (session('success'))
        <div class="mb-6 p-4 bg-green-50 border border-green-200 text-green-800 text-sm font-semibold rounded-2xl flex items-center gap-2 shadow-sm">
            <span>✅</span>
            <span>{{ session('success') }}</span>
        </div>
        @endif

        @if (session('error'))
        <div class="mb-6 p-4 bg-red-50 border border-red-200 text-red-800 text-sm font-semibold rounded-2xl flex items-center gap-2 shadow-sm">
            <span>⚠️</span>
            <span>{{ session('error') }}</span>
        </div>
        @endif

        <!-- NAVIGASI TAB UTAMA (KOMPONEN) -->
        <x-admin.nav-tab :pengajuanMasuk="$pengajuanMasuk" />

        <!-- ==================== TAB 1: KELOLA ORGANISASI SAYA ==================== -->
        <div x-show="activeTab === 'manajemen'" class="space-y-8">

            <!-- SUMMARY STAT CARDS -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div class="bg-white p-5 rounded-2xl border border-gray-200 shadow-sm flex items-center gap-4">
                    <div class="w-12 h-12 bg-red-50 text-red-600 rounded-xl flex items-center justify-center text-xl font-bold">
                        🔔
                    </div>
                    <div>
                        <p class="text-xs font-semibold text-gray-500">Pengajuan Masuk</p>
                        <h3 class="text-2xl font-extrabold text-gray-900">{{ $pengajuanMasuk->count() }} <span class="text-xs font-normal text-gray-400">pending</span></h3>
                    </div>
                </div>

                <div class="bg-white p-5 rounded-2xl border border-gray-200 shadow-sm flex items-center gap-4">
                    <div class="w-12 h-12 bg-blue-50 text-blue-600 rounded-xl flex items-center justify-center text-xl font-bold">
                        📦
                    </div>
                    <div>
                        <p class="text-xs font-semibold text-gray-500">Total Stok Inventaris</p>
                        <h3 class="text-2xl font-extrabold text-gray-900">{{ $alats->count() }} <span class="text-xs font-normal text-gray-400">item</span></h3>
                    </div>
                </div>

                <div class="bg-white p-5 rounded-2xl border border-gray-200 shadow-sm flex items-center gap-4">
                    <div class="w-12 h-12 bg-amber-50 text-amber-600 rounded-xl flex items-center justify-center text-xl font-bold">
                        🔄
                    </div>
                    <div>
                        <p class="text-xs font-semibold text-gray-500">Sedang Dipinjam</p>
                        <h3 class="text-2xl font-extrabold text-gray-900">{{ $alats->where('status', 'dipakai')->count() }} <span class="text-xs font-normal text-gray-400">barang</span></h3>
                    </div>
                </div>
            </div>

            <!-- SECTION 1: PENGAJUAN MASUK (PENDING BARU) -->
            <section class="bg-white border border-gray-200 rounded-2xl shadow-sm overflow-hidden">
                <div class="p-5 border-b border-gray-100 flex items-center justify-between">
                    <div class="flex items-center gap-2">
                        <h2 class="text-base font-bold text-gray-900">🔔 Notifikasi Pengajuan Masuk</h2>
                        <span class="px-2.5 py-0.5 bg-red-100 text-red-700 text-xs font-bold rounded-full">
                            {{ $pengajuanMasuk->count() }} Baru
                        </span>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-gray-50/80 border-b border-gray-200 text-xs font-semibold text-gray-500 uppercase tracking-wider">
                                <th class="py-3.5 px-5">Peminjam</th>
                                <th class="py-3.5 px-5">Nama Alat</th>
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
                                    <div class="text-xs text-gray-400">{{ $item->user->email }}</div>
                                    @if ($item->user->no_hp)
                                    <a href="https://wa.me/{{ preg_replace('/^0/', '62', $item->user->no_hp) }}?text=Halo%20{{ urlencode($item->user->name) }},%20mengenai%20pengajuan%20pinjam%20alat%20{{ urlencode($item->alat->nama_alat ?? '') }}..."
                                        target="_blank"
                                        class="inline-flex items-center gap-1 mt-1 text-[11px] font-bold text-green-600 hover:text-green-700">
                                        💬 Chat WA ({{ $item->user->no_hp }})
                                    </a>
                                    @endif
                                </td>
                                <td class="py-4 px-5 font-medium text-gray-800">{{ $item->alat->nama_alat ?? '-' }}</td>
                                <td class="py-4 px-5 text-gray-600 max-w-xs truncate">{{ $item->alasan_pinjam ?? '-' }}</td>
                                <td class="py-4 px-5 text-gray-800 font-medium text-xs">
                                    {{ $item->tgl_pinjam ? \Carbon\Carbon::parse($item->tgl_pinjam)->format('d M') : '-' }}
                                    s/d
                                    {{ $item->tgl_kembali ? \Carbon\Carbon::parse($item->tgl_kembali)->format('d M Y') : '-' }}
                                </td>
                                <td class="py-4 px-5 text-center">
                                    <div class="flex items-center justify-center gap-2">
                                        <form method="POST" action="{{ route('peminjaman.approve', $item->id) }}">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="px-3.5 py-1.5 bg-[#00B050] hover:bg-green-700 text-white text-xs font-bold rounded-lg transition shadow-sm">
                                                Approve
                                            </button>
                                        </form>

                                        <button @click="rejectData = { id: '{{ $item->id }}', nama_alat: '{{ $item->alat->nama_alat ?? '' }}' }; showModalReject = true"
                                            class="px-3.5 py-1.5 bg-[#DC2626] hover:bg-red-700 text-white text-xs font-bold rounded-lg transition shadow-sm">
                                            Reject
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="py-10 text-center text-sm text-gray-400">
                                    ✨ Belum ada pengajuan peminjaman baru saat ini.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>

            <!-- SECTION 2: KELOLA INVENTARIS ORGANISASI SAYA -->
            <section class="bg-white border border-gray-200 rounded-2xl shadow-sm overflow-hidden">
                <div class="p-5 border-b border-gray-100 flex items-center justify-between">
                    <h2 class="text-base font-bold text-gray-900">📦 Kelola Inventaris Organisasi Saya</h2>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-gray-50/80 border-b border-gray-200 text-xs font-semibold text-gray-500 uppercase tracking-wider">
                                <th class="py-3.5 px-5">Foto</th>
                                <th class="py-3.5 px-5">Nama Barang</th>
                                <th class="py-3.5 px-5">Kategori</th>
                                <th class="py-3.5 px-5">Status Current</th>
                                <th class="py-3.5 px-5 text-center">Aksi Manajemen</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 text-sm">
                            @forelse ($alats as $alat)
                            <tr class="hover:bg-gray-50/50 transition">
                                <td class="py-3.5 px-5">
                                    @if($alat->foto_path)
                                    <img src="{{ asset('storage/' . $alat->foto_path) }}" alt="{{ $alat->nama_alat }}" class="w-10 h-10 object-cover rounded-lg border border-gray-200">
                                    @else
                                    <div class="w-10 h-10 bg-gray-100 border border-gray-200 rounded-lg flex items-center justify-center text-gray-400 text-base">
                                        📷
                                    </div>
                                    @endif
                                </td>

                                <td class="py-4 px-5 font-semibold text-gray-900">{{ $alat->nama_alat }}</td>
                                <td class="py-4 px-5">
                                    <span class="px-2.5 py-1 bg-gray-100 text-gray-600 text-xs font-medium rounded-full">
                                        {{ $alat->kategori ?? 'Umum' }}
                                    </span>
                                </td>
                                <td class="py-4 px-5">
                                    @if ($alat->status === 'dipakai')
                                    <span class="inline-block px-3 py-1 bg-[#D97706] text-white text-xs font-semibold rounded-full">
                                        Dipakai
                                    </span>
                                    @else
                                    <span class="inline-block px-3 py-1 bg-[#00B050] text-white text-xs font-semibold rounded-full">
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

                                        <button @click="editData = { id: '{{ $alat->id }}', nama_alat: '{{ $alat->nama_alat }}', kategori: '{{ $alat->kategori }}' }; showModalEdit = true" class="px-3 py-1.5 bg-amber-500 hover:bg-amber-600 text-white text-xs font-semibold rounded-lg transition shadow-sm">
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
                                <td colspan="5" class="py-10 text-center text-sm text-gray-400">
                                    Belum ada alat inventaris yang didaftarkan.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>

            <!-- SECTION 3: RIWAYAT & BARANG SEDANG DIPINJAM (TERMASUK KONFIRMASI PERPANJANGAN) -->
            <section class="bg-white border border-gray-200 rounded-2xl shadow-sm overflow-hidden">
                <div class="p-5 border-b border-gray-100 flex items-center justify-between">
                    <h2 class="text-base font-bold text-gray-900">📜 Riwayat & Peminjaman Aktif</h2>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-gray-50/80 border-b border-gray-200 text-xs font-semibold text-gray-500 uppercase tracking-wider">
                                <th class="py-3.5 px-5">Peminjam</th>
                                <th class="py-3.5 px-5">Nama Alat</th>
                                <th class="py-3.5 px-5">Status Utama</th>
                                <th class="py-3.5 px-5">Detail Keperluan & Perpanjangan</th>
                                <th class="py-3.5 px-5">Periode Pinjam</th>
                                <th class="py-3.5 px-5 text-center">Aksi Pengembalian</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 text-sm">
                            @forelse ($riwayats as $riwayat)
                            <tr class="hover:bg-gray-50/50 transition">
                                <td class="py-4 px-5 font-semibold text-gray-900">
                                    {{ $riwayat->user->name }}
                                    @if ($riwayat->user->no_hp)
                                    <a href="https://wa.me/{{ preg_replace('/^0/', '62', $riwayat->user->no_hp) }}" target="_blank" class="block text-[11px] text-green-600 font-bold hover:underline">
                                        💬 WA Peminjam
                                    </a>
                                    @endif
                                </td>
                                <td class="py-4 px-5 text-gray-800">{{ $riwayat->alat->nama_alat ?? '-' }}</td>
                                <td class="py-4 px-5">
                                    @if ($riwayat->status === 'approved')
                                    <span class="px-3 py-1 bg-blue-100 text-blue-700 text-xs font-bold rounded-full">Dipinjam</span>
                                    @elseif ($riwayat->status === 'rejected')
                                    <span class="px-3 py-1 bg-red-100 text-red-700 text-xs font-bold rounded-full">Ditolak</span>
                                    @else
                                    <span class="px-3 py-1 bg-gray-100 text-gray-700 text-xs font-bold rounded-full">Selesai</span>
                                    @endif
                                </td>

                                <!-- DETAIL KEPERLUAN + KONFIRMASI PERPANJANGAN DI SISI ADMIN -->
                                <td class="py-4 px-5 text-xs text-gray-600 max-w-xs">
                                    <div class="font-medium text-gray-800">
                                        📌 <span class="font-semibold">Keperluan:</span> {{ $riwayat->alasan_pinjam ?? '-' }}
                                    </div>
                                    @if ($riwayat->status === 'rejected' && $riwayat->catatan_penolakan)
                                    <div class="text-red-600 italic mt-1 bg-red-50 p-1.5 rounded-lg border border-red-100">
                                        ❌ <span class="font-semibold">Alasan Ditolak:</span> "{{ $riwayat->catatan_penolakan }}"
                                    </div>
                                    @endif

                                    <!-- KOTAK NOTIFIKASI & AKSI ADMIN UNTUK PERPANJANGAN WAKTU -->
                                    @if ($riwayat->status_perpanjangan === 'pending')
                                    <div class="mt-2 p-3 bg-amber-50 border border-amber-200 rounded-xl space-y-2">
                                        <div class="flex items-center justify-between">
                                            <span class="text-xs font-bold text-amber-800 flex items-center gap-1">
                                                📩 Permohonan Perpanjangan
                                            </span>
                                            <span class="text-[10px] px-2 py-0.5 bg-amber-200 text-amber-900 rounded-full font-bold">
                                                Menunggu ACC
                                            </span>
                                        </div>

                                        <div class="text-xs text-gray-700 space-y-1">
                                            <p><strong>Tgl Baru:</strong> <span class="text-indigo-600 font-bold">{{ \Carbon\Carbon::parse($riwayat->tgl_pengajuan_kembali)->format('d M Y') }}</span></p>
                                            <p><strong>Alasan:</strong> {{ $riwayat->alasan_perpanjangan }}</p>
                                        </div>

                                        @if ($riwayat->surat_perpanjangan)
                                        <a href="{{ asset('storage/' . $riwayat->surat_perpanjangan) }}"
                                            target="_blank"
                                            class="inline-flex items-center gap-1 text-xs font-bold text-indigo-600 hover:text-indigo-800 underline">
                                            🖼️ Lihat Foto Surat Pengajuan
                                        </a>
                                        @endif

                                        <div class="flex items-center gap-2 pt-2 border-t border-amber-200/60">
                                            <form action="{{ route('peminjaman.perpanjangan.approve', $riwayat->id) }}" method="POST">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit"
                                                    onclick="return confirm('Apakah Anda yakin menyetujui perpanjangan waktu ini?')"
                                                    class="px-2.5 py-1 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold rounded-lg transition shadow-sm">
                                                    ✅ ACC Perpanjangan
                                                </button>
                                            </form>

                                            <form action="{{ route('peminjaman.perpanjangan.reject', $riwayat->id) }}" method="POST">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit"
                                                    onclick="return confirm('Yakin ingin menolak pengajuan perpanjangan ini?')"
                                                    class="px-2.5 py-1 bg-rose-600 hover:bg-rose-700 text-white text-xs font-bold rounded-lg transition shadow-sm">
                                                    ❌ Tolak
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                    @elseif ($riwayat->status_perpanjangan === 'approved')
                                    <div class="mt-1.5 text-[11px] font-semibold text-emerald-700 bg-emerald-50 px-2.5 py-1 rounded-md border border-emerald-200 w-fit">
                                        🎉 Perpanjangan Di-ACC (Batas: {{ \Carbon\Carbon::parse($riwayat->tgl_kembali)->format('d M Y') }})
                                    </div>
                                    @elseif ($riwayat->status_perpanjangan === 'rejected')
                                    <div class="mt-1.5 text-[11px] font-semibold text-rose-700 bg-rose-50 px-2.5 py-1 rounded-md border border-rose-200 w-fit">
                                        ❌ Perpanjangan Ditolak
                                    </div>
                                    @endif
                                </td>

                                <td class="py-4 px-5 text-gray-600 text-xs">
                                    {{ $riwayat->tgl_pinjam ? \Carbon\Carbon::parse($riwayat->tgl_pinjam)->format('d M') : '-' }}
                                    s/d
                                    {{ $riwayat->tgl_kembali ? \Carbon\Carbon::parse($riwayat->tgl_kembali)->format('d M Y') : '-' }}
                                </td>
                                <td class="py-4 px-5 text-center">
                                    @if ($riwayat->status === 'approved')
                                    <form method="POST" action="{{ route('peminjaman.selesai', $riwayat->id) }}">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="px-3.5 py-1.5 bg-green-600 hover:bg-green-700 text-white text-xs font-semibold rounded-lg transition shadow-sm">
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
                                    Belum ada data riwayat peminjaman.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>

            <!-- SECTION 4: TRACKING PINJAMAN SAYA (KE ORGANISASI LAIN) -->
            <section class="bg-white border border-gray-200 rounded-2xl shadow-sm overflow-hidden">
                <div class="p-5 border-b border-gray-100">
                    <h2 class="text-base font-bold text-gray-900">📤 Status Pinjaman Saya ke Organisasi Lain</h2>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-gray-50/80 border-b border-gray-200 text-xs font-semibold text-gray-500 uppercase tracking-wider">
                                <th class="py-3.5 px-5">Nama Alat</th>
                                <th class="py-3.5 px-5">Keperluan Pinjam</th>
                                <th class="py-3.5 px-5">Rencana Periode Pinjam</th>
                                <th class="py-3.5 px-5">Status Pengajuan</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 text-sm">
                            @forelse ($pinjamanSaya as $pinjaman)
                            <tr class="hover:bg-gray-50/50 transition">
                                <td class="py-4 px-5 font-bold text-gray-900">{{ $pinjaman->alat->nama_alat ?? '-' }}</td>
                                <td class="py-4 px-5 text-gray-600">{{ $pinjaman->alasan_pinjam ?? '-' }}</td>
                                <td class="py-4 px-5 text-gray-800 font-medium text-xs">
                                    {{ $pinjaman->tgl_pinjam ? \Carbon\Carbon::parse($pinjaman->tgl_pinjam)->format('d M') : '-' }}
                                    s/d
                                    {{ $pinjaman->tgl_kembali ? \Carbon\Carbon::parse($pinjaman->tgl_kembali)->format('d M Y') : '-' }}
                                </td>
                                <td class="py-4 px-5">
                                    @if ($pinjaman->status === 'pending')
                                    <div class="flex items-center gap-3">
                                        <span class="px-3 py-1 bg-amber-100 text-amber-700 text-xs font-bold rounded-full">⏳ Menunggu ACC</span>
                                        <button @click="cancelData = { id: '{{ $pinjaman->id }}', nama_alat: '{{ $pinjaman->alat->nama_alat ?? '' }}' }; showModalCancel = true"
                                            class="text-xs font-bold text-red-600 hover:text-red-800 underline">
                                            Batalkan
                                        </button>
                                    </div>
                                    @elseif ($pinjaman->status === 'approved')
                                    <div class="flex flex-col gap-1">
                                        <span class="px-3 py-1 bg-green-100 text-green-700 text-xs font-bold rounded-full w-fit">✅ Disetujui</span>
                                        @if ($pinjaman->status_perpanjangan === 'pending')
                                        <span class="px-2.5 py-0.5 bg-amber-100 text-amber-700 text-[11px] font-bold rounded-md w-fit">⏳ Perpanjangan Menunggu ACC</span>
                                        @elseif ($pinjaman->status_perpanjangan === 'approved')
                                        <span class="px-2.5 py-0.5 bg-emerald-100 text-emerald-700 text-[11px] font-bold rounded-md w-fit">🎉 Perpanjangan Disetujui</span>
                                        @endif
                                    </div>
                                    @elseif ($pinjaman->status === 'rejected')
                                    <div>
                                        <span class="px-3 py-1 bg-red-100 text-red-700 text-xs font-bold rounded-full">❌ Ditolak</span>
                                        @if ($pinjaman->catatan_penolakan)
                                        <p class="text-[11px] text-red-600 mt-1 italic">"{{ $pinjaman->catatan_penolakan }}"</p>
                                        @endif
                                    </div>
                                    @elseif ($pinjaman->status === 'canceled')
                                    <div>
                                        <span class="px-3 py-1 bg-gray-200 text-gray-700 text-xs font-bold rounded-full">🚫 Dibatalkan</span>
                                        @if ($pinjaman->catatan_penolakan)
                                        <p class="text-[11px] text-gray-500 mt-1 italic">"{{ $pinjaman->catatan_penolakan }}"</p>
                                        @endif
                                    </div>
                                    @else
                                    <span class="px-3 py-1 bg-gray-100 text-gray-700 text-xs font-bold rounded-full">Selesai</span>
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

        <!-- ==================== TAB 2: KATALOG PINJAM ORGANISASI LAIN ==================== -->
        <div x-show="activeTab === 'katalog'" class="space-y-6" x-cloak>

            <!-- HEADER KATALOG + SEARCH FILTER -->
            <div class="bg-white p-6 rounded-2xl border border-gray-200 shadow-sm flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <h2 class="text-lg font-bold text-gray-900">Katalog Alat Lintas Organisasi</h2>
                    <p class="text-xs text-gray-500 mt-0.5">Temukan sarana prasarana yang tersedia untuk dipinjam kegiatan organisasi kamu.</p>
                </div>
                <div class="w-full sm:w-80">
                    <input type="text" x-model="searchQuery" placeholder="🔍 Cari nama barang atau kategori..." class="w-full px-4 py-2.5 border border-gray-300 rounded-xl text-xs sm:text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 shadow-sm">
                </div>
            </div>

            <!-- GRID KATALOG BARANG RESPONSIVE -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-5">
                @forelse ($katalogAlats as $katalog)
                <div x-show="searchQuery === '' || '{{ strtolower($katalog->nama_alat) }}'.includes(searchQuery.toLowerCase()) || '{{ strtolower($katalog->kategori) }}'.includes(searchQuery.toLowerCase())"
                    class="bg-white border border-gray-200 rounded-2xl p-5 shadow-sm hover:shadow-md transition flex flex-col justify-between">
                    <div>
                        <!-- CONTAINER FOTO PRODUK -->
                        <div class="w-full h-36 bg-gray-100 rounded-xl mb-3 overflow-hidden border border-gray-200 flex items-center justify-center relative">
                            @if($katalog->foto_path)
                            <img src="{{ asset('storage/' . $katalog->foto_path) }}" alt="{{ $katalog->nama_alat }}" class="w-full h-full object-cover">
                            @else
                            <div class="text-center p-2">
                                <span class="text-2xl block mb-1">📷</span>
                                <span class="text-[10px] text-gray-400 font-semibold">Tidak ada foto</span>
                            </div>
                            @endif
                        </div>

                        <div class="flex items-center justify-between mb-2">
                            <span class="px-2.5 py-1 bg-blue-50 text-blue-600 text-[11px] font-bold rounded-full border border-blue-100">
                                {{ $katalog->kategori ?? 'Umum' }}
                            </span>
                            <span class="text-[11px] text-green-600 font-bold flex items-center gap-1">
                                ● Tersedia
                            </span>
                        </div>

                        <h3 class="font-bold text-gray-900 text-base mb-1 leading-snug">{{ $katalog->nama_alat }}</h3>
                        <p class="text-xs text-blue-600 font-semibold mb-2">
                            🏢 Pemilik: {{ $katalog->user->nama_ukm ?? $katalog->user->name }}
                        </p>

                        @if ($katalog->user->no_hp)
                        <a href="https://wa.me/{{ preg_replace('/^0/', '62', $katalog->user->no_hp) }}?text=Halo%20Admin%20{{ urlencode($katalog->user->nama_ukm ?? $katalog->user->name) }},%20saya%20tertarik%20meminjam%20{{ urlencode($katalog->nama_alat) }}..."
                            target="_blank"
                            class="inline-flex items-center gap-1 text-[11px] font-bold text-green-600 hover:text-green-700 mb-4">
                            💬 Hubungi Admin WA
                        </a>
                        @endif
                    </div>

                    <button @click="pinjamData = { id: '{{ $katalog->id }}', nama_alat: '{{ $katalog->nama_alat }}', nama_organisasi: '{{ $katalog->user->nama_ukm ?? $katalog->user->name }}' }; showModalPinjam = true"
                        class="w-full py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold rounded-xl transition shadow-sm flex items-center justify-center gap-1 mt-2">
                        <span>Ajukan Pinjam</span> &rarr;
                    </button>
                </div>
                @empty
                <div class="col-span-full bg-white p-12 rounded-2xl border border-gray-200 text-center text-sm text-gray-400">
                    📦 Belum ada alat dari organisasi lain yang tersedia untuk dipinjam saat ini.
                </div>
                @endforelse
            </div>

        </div>

        <!-- PANGGIL KOMPONEN MODAL ADMIN (1 FILE) -->
        <x-admin.modal />

    </main>

    <!-- FOOTER -->
    <footer class="w-full bg-white border-t border-gray-200 py-4 mt-auto text-center text-xs text-gray-400">
        © {{ date('Y') }} PinjamAlat. Hak cipta dilindungi.
    </footer>

</body>

</html>