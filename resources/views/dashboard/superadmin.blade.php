<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard Super Admin - {{ config('app.name', 'PinjamAlat') }}</title>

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

<body x-data="{ activeTab: 'users', showModal: false, showModalLogout: false, selectedUser: {} }" class="bg-[#F8FAFC] text-gray-900 font-sans antialiased min-h-screen flex flex-col justify-between">

    <!-- NAVBAR HEADER -->
    <header class="w-full bg-white border-b border-gray-200 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
            <a href="{{ url('/') }}" class="flex items-center gap-2.5">
                <div class="w-7 h-7 bg-blue-600 rounded-md flex items-center justify-center text-white font-bold text-sm">
                    <span class="w-3 h-3 bg-white rounded-sm inline-block"></span>
                </div>
                <div class="flex items-center gap-2">
                    <span class="text-xl font-bold text-gray-900 tracking-tight">PinjamAlat</span>
                    <span class="hidden sm:inline-block px-2 py-0.5 bg-blue-50 text-blue-600 border border-blue-200 text-[10px] font-bold rounded-full">
                        Super Admin Kampus
                    </span>
                </div>
            </a>

            <div class="flex items-center gap-4">
                <div class="text-right hidden sm:block">
                    <p class="text-xs font-bold text-gray-900 leading-tight">{{ auth()->user()->name }}</p>
                    <p class="text-[11px] text-gray-500 leading-tight">Administrator Sistem</p>
                </div>

                <button type="button" @click="showModalLogout = true"
                    class="px-3.5 py-2 bg-gray-100 hover:bg-blue-50 hover:text-blue-600 text-gray-700 text-xs font-semibold rounded-lg transition">
                    Keluar
                </button>
            </div>
        </div>
    </header>

    <!-- MAIN CONTENT -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 w-full flex-1">

        @if (session('success'))
        <div class="mb-6 p-4 bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-semibold rounded-xl flex items-center justify-between">
            <span>{{ session('success') }}</span>
        </div>
        @endif

        <!-- STATISTIK RINGKASAN GLOBAL -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-5 mb-8">
            <div class="bg-white p-6 rounded-2xl border border-gray-200 shadow-sm flex items-center justify-between">
                <div>
                    <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Total UKM Terdaftar</p>
                    <h3 class="text-3xl font-extrabold text-gray-900 mt-1">{{ $totalUkm }}</h3>
                </div>
                <div class="w-10 h-10 bg-blue-50 text-blue-600 font-bold rounded-xl flex items-center justify-center text-sm">UKM</div>
            </div>

            <div class="bg-white p-6 rounded-2xl border border-gray-200 shadow-sm flex items-center justify-between">
                <div>
                    <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Total Barang Inventaris</p>
                    <h3 class="text-3xl font-extrabold text-gray-900 mt-1">{{ $totalAlat }}</h3>
                </div>
                <div class="w-10 h-10 bg-blue-50 text-blue-600 font-bold rounded-xl flex items-center justify-center text-sm">UNIT</div>
            </div>

            <div class="bg-white p-6 rounded-2xl border border-gray-200 shadow-sm flex items-center justify-between">
                <div>
                    <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Peminjaman Aktif</p>
                    <h3 class="text-3xl font-extrabold text-gray-900 mt-1">{{ $peminjamanAktif->count() }}</h3>
                </div>
                <div class="w-10 h-10 bg-emerald-50 text-emerald-600 font-bold rounded-xl flex items-center justify-center text-sm">AKTIF</div>
            </div>
        </div>

        <!-- TAB NAVIGATION -->
        <div class="flex border-b border-gray-200 mb-6 gap-8 text-sm font-medium overflow-x-auto">
            <button @click="activeTab = 'users'"
                :class="activeTab === 'users' ? 'border-blue-600 text-blue-600 font-bold' : 'border-transparent text-gray-500 hover:text-gray-700'"
                class="pb-3 border-b-2 transition whitespace-nowrap">
                Kelola Pengguna & Role
            </button>
            <button @click="activeTab = 'monitoring'"
                :class="activeTab === 'monitoring' ? 'border-blue-600 text-blue-600 font-bold' : 'border-transparent text-gray-500 hover:text-gray-700'"
                class="pb-3 border-b-2 transition whitespace-nowrap">
                Monitoring Peminjaman
            </button>
            <button @click="activeTab = 'ukm'"
                :class="activeTab === 'ukm' ? 'border-blue-600 text-blue-600 font-bold' : 'border-transparent text-gray-500 hover:text-gray-700'"
                class="pb-3 border-b-2 transition whitespace-nowrap">
                Daftar UKM
            </button>
            <button @click="activeTab = 'logs'"
                :class="activeTab === 'logs' ? 'border-blue-600 text-blue-600 font-bold' : 'border-transparent text-gray-500 hover:text-gray-700'"
                class="pb-3 border-b-2 transition whitespace-nowrap">
                Audit Log System
            </button>
        </div>

        <!-- TAB 1: KELOLA PENGGUNA & ROLE -->
        <div x-show="activeTab === 'users'" class="space-y-6">
            <section class="bg-white border border-gray-200 rounded-2xl shadow-sm overflow-hidden">
                <div class="p-5 border-b border-gray-100 flex items-center justify-between">
                    <div>
                        <h2 class="text-base font-bold text-gray-900">Daftar Seluruh User Kampus</h2>
                        <p class="text-xs text-gray-500 mt-0.5">Ubah role Mahasiswa menjadi Admin UKM atau sebaliknya.</p>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-gray-50 border-b border-gray-200 text-xs font-semibold text-gray-500 uppercase tracking-wider">
                                <th class="py-3.5 px-5">Nama User</th>
                                <th class="py-3.5 px-5">Email</th>
                                <th class="py-3.5 px-5">Role Saat Ini</th>
                                <th class="py-3.5 px-5">Organisasi / UKM</th>
                                <th class="py-3.5 px-5 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 text-sm">
                            @forelse ($semuaUser as $u)
                            <tr class="hover:bg-gray-50/50 transition">
                                <td class="py-4 px-5 font-bold text-gray-900">{{ $u->name }}</td>
                                <td class="py-4 px-5 text-gray-500 text-xs">{{ $u->email }}</td>
                                <td class="py-4 px-5 text-xs">
                                    @if ($u->role === 'admin_ukm')
                                    <span class="px-2.5 py-1 bg-blue-50 text-blue-700 border border-blue-200 font-semibold rounded-lg">Admin UKM</span>
                                    @else
                                    <span class="px-2.5 py-1 bg-gray-100 text-gray-700 border border-gray-200 font-semibold rounded-lg">Mahasiswa</span>
                                    @endif
                                </td>
                                <td class="py-4 px-5 text-xs font-semibold text-gray-700">
                                    {{ $u->nama_ukm ?? '-' }}
                                </td>
                                <td class="py-4 px-5 text-right">
                                    <button @click="selectedUser = { id: {{ $u->id }}, name: '{{ $u->name }}', role: '{{ $u->role }}', nama_ukm: '{{ $u->nama_ukm ?? '' }}' }; showModal = true"
                                        class="px-3 py-1.5 bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold rounded-lg transition">
                                        Ubah Role
                                    </button>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="py-10 text-center text-sm text-gray-400">Belum ada user terdaftar.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>
        </div>

        <!-- TAB 2: MONITORING PEMINJAMAN -->
        <div x-show="activeTab === 'monitoring'" class="space-y-6" x-cloak>
            <section class="bg-white border border-gray-200 rounded-2xl shadow-sm overflow-hidden">
                <div class="p-5 border-b border-gray-100">
                    <h2 class="text-base font-bold text-gray-900">Monitoring Peminjaman Aktif Kampus</h2>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-gray-50 border-b border-gray-200 text-xs font-semibold text-gray-500 uppercase tracking-wider">
                                <th class="py-3.5 px-5">Peminjam</th>
                                <th class="py-3.5 px-5">Alat & UKM Pemilik</th>
                                <th class="py-3.5 px-5">Periode Pinjam</th>
                                <th class="py-3.5 px-5">Status Perpanjangan</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 text-sm">
                            @forelse ($peminjamanAktif as $item)
                            <tr class="hover:bg-gray-50/50 transition">
                                <td class="py-4 px-5">
                                    <div class="font-bold text-gray-900">{{ $item->user->name }}</div>
                                    <div class="text-xs text-gray-500">{{ $item->user->email }}</div>
                                </td>
                                <td class="py-4 px-5">
                                    <div class="font-semibold text-gray-800">{{ $item->alat->nama_alat ?? '-' }}</div>
                                    <div class="text-xs text-blue-600 font-medium">UKM: {{ $item->alat->user->nama_ukm ?? $item->alat->user->name }}</div>
                                </td>
                                <td class="py-4 px-5 text-gray-700 text-xs font-medium">
                                    {{ \Carbon\Carbon::parse($item->tgl_pinjam)->format('d M Y') }} - {{ \Carbon\Carbon::parse($item->tgl_kembali)->format('d M Y') }}
                                </td>
                                <td class="py-4 px-5 text-xs">
                                    @if ($item->status_perpanjangan === 'pending')
                                    <span class="px-2.5 py-1 bg-amber-50 text-amber-700 border border-amber-200 font-semibold rounded-lg">Menunggu ACC</span>
                                    @elseif ($item->status_perpanjangan === 'approved')
                                    <span class="px-2.5 py-1 bg-emerald-50 text-emerald-700 border border-emerald-200 font-semibold rounded-lg">Disetujui</span>
                                    @else
                                    <span class="text-gray-400">Tidak Ada</span>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="py-10 text-center text-sm text-gray-400">Tidak ada transaksi peminjaman aktif.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>
        </div>

        <!-- TAB 3: DAFTAR UKM -->
        <div x-show="activeTab === 'ukm'" class="space-y-6" x-cloak>
            <section class="bg-white border border-gray-200 rounded-2xl shadow-sm overflow-hidden">
                <div class="p-5 border-b border-gray-100">
                    <h2 class="text-base font-bold text-gray-900">Daftar UKM Terdaftar</h2>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-gray-50 border-b border-gray-200 text-xs font-semibold text-gray-500 uppercase tracking-wider">
                                <th class="py-3.5 px-5">Nama UKM</th>
                                <th class="py-3.5 px-5">Penanggung Jawab</th>
                                <th class="py-3.5 px-5">Email Kontak</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 text-sm">
                            @forelse ($daftarUkm as $ukm)
                            <tr class="hover:bg-gray-50/50 transition">
                                <td class="py-4 px-5 font-bold text-gray-900">{{ $ukm->nama_ukm ?? $ukm->name }}</td>
                                <td class="py-4 px-5 text-gray-700">{{ $ukm->name }}</td>
                                <td class="py-4 px-5 text-gray-500 text-xs">{{ $ukm->email }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="3" class="py-10 text-center text-sm text-gray-400">Belum ada Admin UKM terdaftar.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>
        </div>

        <!-- TAB 4: AUDIT LOG SYSTEM -->
        <div x-show="activeTab === 'logs'" class="space-y-6" x-cloak>
            <section class="bg-white border border-gray-200 rounded-2xl shadow-sm overflow-hidden">
                <div class="p-5 border-b border-gray-100 flex items-center justify-between">
                    <div>
                        <h2 class="text-base font-bold text-gray-900">Audit Log & Riwayat Aktivitas Sistem</h2>
                        <p class="text-xs text-gray-500 mt-0.5">Catatan audit riwayat transaksi, perubahan akun, dan IP address pengguna.</p>
                    </div>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-gray-50 border-b border-gray-200 text-xs font-semibold text-gray-500 uppercase tracking-wider">
                                <th class="py-3.5 px-5">Waktu Kejadian</th>
                                <th class="py-3.5 px-5">Pengguna / Pelaku</th>
                                <th class="py-3.5 px-5">Aktivitas</th>
                                <th class="py-3.5 px-5">IP Address</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 text-sm">
                            @forelse ($logs ?? [] as $log)
                            <tr class="hover:bg-gray-50/50 transition">
                                <td class="py-4 px-5 text-xs text-gray-500 whitespace-nowrap">
                                    {{ $log->created_at ? $log->created_at->format('d M Y, H:i') : '-' }}
                                </td>
                                <td class="py-4 px-5 whitespace-nowrap">
                                    <div class="font-bold text-gray-900 text-xs">{{ $log->user->name ?? 'Sistem / Guest' }}</div>
                                    <div class="text-[11px] text-gray-500">{{ $log->user->email ?? '-' }}</div>
                                </td>
                                <td class="py-4 px-5 text-xs font-semibold text-gray-800">
                                    {{ $log->aktivitas }}
                                </td>
                                <td class="py-4 px-5 text-xs text-gray-500 font-mono whitespace-nowrap">
                                    {{ $log->ip_address ?? '127.0.0.1' }}
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="py-10 text-center text-sm text-gray-400">Belum ada riwayat aktivitas tercatat dalam sistem.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>
        </div>

        <!-- MODAL UBAH ROLE (ALPINE JS) -->
        <div x-show="showModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black/40 p-4" x-cloak>
            <div @click.away="showModal = false" class="bg-white rounded-2xl shadow-xl max-w-md w-full p-6 space-y-5">
                <div class="flex items-center justify-between border-b border-gray-100 pb-3">
                    <h3 class="font-bold text-gray-900 text-base">Ubah Role Pengguna</h3>
                    <button @click="showModal = false" class="text-gray-400 hover:text-gray-600 font-bold">&times;</button>
                </div>

                <form :action="'/superadmin/user/' + selectedUser.id + '/role'" method="POST" class="space-y-4">
                    @csrf
                    @method('PATCH')

                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">Nama User</label>
                        <input type="text" :value="selectedUser.name" readonly class="w-full text-sm bg-gray-50 border border-gray-200 rounded-lg p-2.5 text-gray-600 font-medium">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">Pilih Role Baru</label>
                        <select name="role" x-model="selectedUser.role" class="w-full text-sm border border-gray-200 rounded-lg p-2.5 focus:ring-2 focus:ring-blue-500 font-medium">
                            <option value="mahasiswa">Mahasiswa (Peminjam biasa)</option>
                            <option value="admin_ukm">Admin UKM (Kelola Alat)</option>
                        </select>
                    </div>

                    <div x-show="selectedUser.role === 'admin_ukm'">
                        <label class="block text-xs font-semibold text-gray-600 mb-1">Nama UKM / Organisasi</label>
                        <input type="text" name="nama_ukm" x-model="selectedUser.nama_ukm" placeholder="Contoh: UKM Musik, UKM Sinema, BEM" class="w-full text-sm border border-gray-200 rounded-lg p-2.5 focus:ring-2 focus:ring-blue-500">
                    </div>

                    <div class="flex items-center justify-end gap-3 pt-3 border-t border-gray-100">
                        <button type="button" @click="showModal = false" class="px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 text-xs font-semibold rounded-lg transition">
                            Batal
                        </button>
                        <button type="submit" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold rounded-lg transition">
                            Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- ==================== MODAL KONFIRMASI LOGOUT ==================== -->
        <div x-show="showModalLogout" x-cloak x-transition class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4">
            <div @click.away="showModalLogout = false" class="bg-white rounded-2xl max-w-sm w-full p-6 shadow-xl border border-gray-200 text-center">
                <div class="w-12 h-12 bg-blue-50 text-blue-600 rounded-full flex items-center justify-center mx-auto mb-3">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                    </svg>
                </div>

                <h3 class="text-base font-bold text-gray-900 mb-1">Keluar dari Akun Super Admin?</h3>
                <p class="text-xs text-gray-500 mb-5">Sesi pengelolaan sistem akan diakhiri dan Anda harus login kembali untuk mengakses dashboard.</p>

                <div class="flex justify-center gap-2">
                    <button type="button" @click="showModalLogout = false"
                        class="w-1/2 py-2.5 text-xs font-semibold text-gray-700 bg-gray-100 hover:bg-gray-200 rounded-xl transition">
                        Tidak
                    </button>

                    <form method="POST" action="{{ route('logout') }}" class="w-1/2">
                        @csrf
                        <button type="submit"
                            class="w-full py-2.5 text-xs font-semibold text-white bg-blue-600 hover:bg-blue-700 rounded-xl shadow-sm transition">
                            Ya, Keluar
                        </button>
                    </form>
                </div>
            </div>
        </div>

    </main>

    <footer class="w-full bg-white border-t border-gray-200 py-4 mt-auto text-center text-xs text-gray-500">
        © {{ date('Y') }} PinjamAlat. Hak cipta dilindungi.
    </footer>

</body>

</html>