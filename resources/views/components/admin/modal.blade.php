<!-- resources/views/components/admin/modal.blade.php -->

<!-- MODAL 1: TAMBAH ALAT -->
<div x-show="showModalTambahAlat" class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4" x-cloak x-transition>
    <div @click.away="showModalTambahAlat = false" class="bg-white rounded-2xl max-w-md w-full p-6 shadow-xl border border-gray-200">
        <h3 class="text-base font-bold text-gray-900 mb-4 border-b pb-3">➕ Tambah Inventaris Alat Baru</h3>

        <form method="POST" action="{{ route('alat.store') }}" enctype="multipart/form-data">
            @csrf

            <div class="mb-3">
                <label class="block text-xs font-semibold text-gray-700 mb-1">Nama Alat</label>
                <input type="text" name="nama_alat" required placeholder="Contoh: Sony A6400" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-xs focus:ring-2 focus:ring-blue-500">
            </div>

            <div class="grid grid-cols-2 gap-3 mb-3">
                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1">Kategori Alat</label>
                    <select name="kategori" required class="w-full px-3 py-2 border border-gray-300 rounded-lg text-xs focus:ring-2 focus:ring-blue-500">
                        <option value="" disabled selected>-- Pilih Kategori --</option>
                        <option value="Kamera">Kamera</option>
                        <option value="Audio">Audio</option>
                        <option value="Proyektor">Proyektor</option>
                        <option value="Lainnya">Lainnya</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1">Jumlah Stok (Unit)</label>
                    <input type="number" name="stok_total" value="1" min="1" required class="w-full px-3 py-2 border border-gray-300 rounded-lg text-xs focus:ring-2 focus:ring-blue-500">
                </div>
            </div>

            <div class="mb-3">
                <label class="block text-xs font-semibold text-gray-700 mb-1">Deskripsi Alat (Opsional)</label>
                <textarea name="deskripsi" rows="2" placeholder="Spesifikasi singkat, kondisi, atau kelengkapan alat..." class="w-full px-3 py-2 border border-gray-300 rounded-lg text-xs focus:ring-2 focus:ring-blue-500"></textarea>
            </div>

            <div class="mb-5">
                <label class="block text-xs font-semibold text-gray-700 mb-1">Foto Alat (Opsional)</label>
                <input type="file" name="foto" accept="image/*" class="w-full text-xs text-gray-500 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                <p class="text-[10px] text-gray-400 mt-1">Format: JPG, JPEG, PNG, GIF (Maks 2MB)</p>
            </div>

            <div class="flex justify-end gap-2">
                <button type="button" @click="showModalTambahAlat = false" class="px-4 py-2 border border-gray-300 rounded-xl text-xs font-semibold text-gray-700 hover:bg-gray-50">Batal</button>
                <button type="submit" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold rounded-xl shadow-sm">Simpan Alat</button>
            </div>
        </form>
    </div>
</div>

<!-- MODAL 2: EDIT ALAT -->
<div x-show="showModalEditAlat" class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4" x-cloak x-transition>
    <div @click.away="showModalEditAlat = false" class="bg-white rounded-2xl max-w-md w-full p-6 shadow-xl border border-gray-200">
        <div class="flex justify-between items-center mb-4 border-b pb-3">
            <h3 class="text-base font-bold text-gray-900">✏️ Edit Data Alat</h3>
            <button type="button" @click="showModalEditAlat = false" class="text-gray-400 hover:text-gray-600 font-bold text-lg">&times;</button>
        </div>

        <form method="POST" :action="'/alat/' + editData.id" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="block text-xs font-semibold text-gray-700 mb-1">Nama Alat</label>
                <input type="text" name="nama_alat" x-model="editData.nama_alat" required class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500">
            </div>

            <div class="grid grid-cols-2 gap-3 mb-3">
                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1">Kategori</label>
                    <select name="kategori" x-model="editData.kategori" required class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500">
                        <option value="Kamera">Kamera</option>
                        <option value="Audio">Audio</option>
                        <option value="Proyektor">Proyektor</option>
                        <option value="Lainnya">Lainnya</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1">Jumlah Stok Total</label>
                    <input type="number" name="stok_total" x-model="editData.stok_total" min="1" required class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500">
                </div>
            </div>

            <div class="mb-3">
                <label class="block text-xs font-semibold text-gray-700 mb-1">Deskripsi Alat (Opsional)</label>
                <textarea name="deskripsi" x-model="editData.deskripsi" rows="2" placeholder="Spesifikasi singkat, kondisi, atau kelengkapan alat..." class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500"></textarea>
            </div>

            <div class="mb-5">
                <label class="block text-xs font-semibold text-gray-700 mb-1">Ganti Foto Alat (Opsional)</label>
                <input type="file" name="foto" accept="image/*" class="w-full text-xs text-gray-500 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
            </div>

            <div class="flex justify-end gap-2">
                <button type="button" @click="showModalEditAlat = false" class="px-4 py-2 border border-gray-300 rounded-xl text-xs font-semibold text-gray-700 hover:bg-gray-50">Batal</button>
                <button type="submit" class="px-4 py-2 bg-amber-500 hover:bg-amber-600 text-white text-xs font-semibold rounded-xl shadow-sm">Update Alat</button>
            </div>
        </form>
    </div>
</div>

<!-- MODAL 3: FORM PINJAM ALAT -->
<div x-show="showModalPinjam" class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4" x-cloak x-transition>
    <div @click.away="showModalPinjam = false" class="bg-white rounded-2xl max-w-md w-full p-6 shadow-xl border border-gray-200">
        <div class="flex justify-between items-center mb-4 border-b pb-3">
            <h3 class="text-base font-bold text-gray-900">Ajukan Peminjaman Alat</h3>
            <button type="button" @click="showModalPinjam = false" class="text-gray-400 hover:text-gray-600 font-bold text-lg">&times;</button>
        </div>

        <form method="POST" action="{{ route('peminjaman.store') }}">
            @csrf
            <input type="hidden" name="alat_id" :value="pinjamData.id">

            <div class="mb-3">
                <label class="block text-xs font-semibold text-gray-700 mb-1">Nama Alat & Organisasi Pemilik</label>
                <input type="text" :value="pinjamData.nama_alat + ' (' + pinjamData.nama_organisasi + ')'" readonly class="w-full px-3 py-2 bg-gray-100 border border-gray-300 rounded-lg text-sm font-bold text-gray-800">
            </div>

            <div class="mb-3">
                <label class="block text-xs font-semibold text-gray-700 mb-1">
                    Jumlah Unit (Tersedia: <span class="text-blue-600 font-bold" x-text="pinjamData.stok_tersedia"></span> unit)
                </label>
                <input type="number" name="jumlah" value="1" min="1" :max="pinjamData.stok_tersedia" required class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500">
            </div>

            <div class="mb-3">
                <label class="block text-xs font-semibold text-gray-700 mb-1">Alasan / Keperluan Pinjam</label>
                <textarea name="alasan_pinjam" placeholder="Contoh: Gladi bersih acara festival seni" required rows="3" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500"></textarea>
            </div>

            <div class="grid grid-cols-2 gap-3 mb-6">
                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1">Tgl Ambil / Mulai</label>
                    <input type="date" name="tgl_pinjam" min="{{ date('Y-m-d') }}" required class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1">Tgl Pengembalian</label>
                    <input type="date" name="tgl_kembali" min="{{ date('Y-m-d') }}" required class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500">
                </div>
            </div>

            <div class="flex justify-end gap-2">
                <button type="button" @click="showModalPinjam = false" class="px-4 py-2 border border-gray-300 rounded-xl text-xs font-semibold text-gray-700 hover:bg-gray-50">Batal</button>
                <button type="submit" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold rounded-xl shadow-sm">Kirim Pengajuan</button>
            </div>
        </form>
    </div>
</div>

<!-- MODAL 4: REJECT PENGAJUAN -->
<div x-show="showModalReject" class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4" x-cloak x-transition>
    <div @click.away="showModalReject = false" class="bg-white rounded-2xl max-w-md w-full p-6 shadow-xl border border-gray-200">
        <div class="flex justify-between items-center mb-4 border-b pb-3">
            <h3 class="text-base font-bold text-red-600">Tolak Pengajuan Peminjaman</h3>
            <button type="button" @click="showModalReject = false" class="text-gray-400 hover:text-gray-600 font-bold text-lg">&times;</button>
        </div>

        <form method="POST" :action="'/peminjaman/' + rejectData.id + '/reject'">
            @csrf
            @method('PATCH')

            <div class="mb-4">
                <label class="block text-xs font-semibold text-gray-700 mb-1">Barang yang Ditolak</label>
                <input type="text" :value="rejectData.nama_alat" readonly class="w-full px-3 py-2 bg-gray-100 border border-gray-300 rounded-lg text-sm font-bold text-gray-800">
            </div>

            <div class="mb-6">
                <label class="block text-xs font-semibold text-gray-700 mb-1">Alasan Penolakan</label>
                <textarea name="catatan_penolakan" placeholder="Contoh: Alat sedang dipakai untuk kegiatan internal UKM." required rows="3" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-red-500"></textarea>
            </div>

            <div class="flex justify-end gap-2">
                <button type="button" @click="showModalReject = false" class="px-4 py-2 border border-gray-300 rounded-xl text-xs font-semibold text-gray-700 hover:bg-gray-50">Batal</button>
                <button type="submit" class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white text-xs font-semibold rounded-xl shadow-sm">Konfirmasi Tolak</button>
            </div>
        </form>
    </div>
</div>

<!-- MODAL 5: CANCEL PENGAJUAN -->
<div x-show="showModalCancel" class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4" x-cloak x-transition>
    <div @click.away="showModalCancel = false" class="bg-white rounded-2xl max-w-md w-full p-6 shadow-xl border border-gray-200">
        <div class="flex justify-between items-center mb-4 border-b pb-3">
            <h3 class="text-base font-bold text-gray-900">Batalkan Pengajuan Peminjaman</h3>
            <button type="button" @click="showModalCancel = false" class="text-gray-400 hover:text-gray-600 font-bold text-lg">&times;</button>
        </div>

        <form method="POST" :action="'/peminjaman/' + cancelData.id + '/cancel'">
            @csrf
            @method('PATCH')

            <div class="mb-4">
                <label class="block text-xs font-semibold text-gray-700 mb-1">Barang yang Dibatal Pinjam</label>
                <input type="text" :value="cancelData.nama_alat" readonly class="w-full px-3 py-2 bg-gray-100 border border-gray-300 rounded-lg text-sm font-bold text-gray-800">
            </div>

            <div class="mb-6">
                <label class="block text-xs font-semibold text-gray-700 mb-1">Alasan Pembatalan</label>
                <textarea name="alasan_batal" placeholder="Contoh: Acara diundur" required rows="3" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-red-500"></textarea>
            </div>

            <div class="flex justify-end gap-2">
                <button type="button" @click="showModalCancel = false" class="px-4 py-2 border border-gray-300 rounded-xl text-xs font-semibold text-gray-700 hover:bg-gray-50">Batal</button>
                <button type="submit" class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white text-xs font-semibold rounded-xl shadow-sm">Konfirmasi Batalkan</button>
            </div>
        </form>
    </div>
</div>

<!-- MODAL 6: EDIT PROFIL ADMIN -->
<div x-show="showModalProfile" class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4" x-cloak x-transition>
    <div @click.away="showModalProfile = false" class="bg-white rounded-2xl max-w-md w-full p-6 shadow-xl border border-gray-200">
        <div class="flex justify-between items-center mb-4 border-b pb-3">
            <h3 class="text-base font-bold text-gray-900">✏️ Edit Profil Admin Organisasi</h3>
            <button type="button" @click="showModalProfile = false" class="text-gray-400 hover:text-gray-600 font-bold text-lg">&times;</button>
        </div>

        <form method="POST" action="{{ route('profile.update') }}">
            @csrf
            @method('PATCH')
            <input type="hidden" name="email" value="{{ auth()->user()->email }}">

            <div class="mb-3">
                <label class="block text-xs font-semibold text-gray-700 mb-1">Nama Penanggung Jawab</label>
                <input type="text" name="name" x-model="profileData.name" required class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500">
            </div>

            <div class="mb-3">
                <label class="block text-xs font-semibold text-gray-700 mb-1">Nama UKM / Organisasi</label>
                <input type="text" name="nama_ukm" x-model="profileData.nama_ukm" placeholder="Contoh: UKM Musik / BEM" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500">
            </div>

            <div class="mb-5">
                <label class="block text-xs font-semibold text-gray-700 mb-1">Nomor WhatsApp (Aktif)</label>
                <input type="text" name="no_hp" x-model="profileData.no_hp" placeholder="Contoh: 081234567890" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500">
            </div>

            <div class="flex justify-end gap-2">
                <button type="button" @click="showModalProfile = false" class="px-4 py-2 border border-gray-300 rounded-xl text-xs font-semibold text-gray-700 hover:bg-gray-50">Batal</button>
                <button type="submit" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold rounded-xl shadow-sm">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>

<!-- ==================== MODAL KONFIRMASI LOGOUT ==================== -->
<div x-show="showModalLogout" x-cloak x-transition class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4">
    <div @click.away="showModalLogout = false" class="bg-white rounded-2xl max-w-sm w-full p-6 shadow-xl border border-gray-200 text-center">
        <!-- Ubah bg-red-50 text-red-600 menjadi bg-blue-50 text-blue-600 -->
        <div class="w-12 h-12 bg-blue-50 text-blue-600 rounded-full flex items-center justify-center mx-auto mb-3">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
            </svg>
        </div>

        <h3 class="text-base font-bold text-gray-900 mb-1">Keluar dari Akun Admin?</h3>
        <p class="text-xs text-gray-500 mb-5">Sesi pengelolaan inventaris UKM akan diakhiri dan Anda harus login kembali untuk mengakses dashboard.</p>

        <div class="flex justify-center gap-2">
            <button type="button" @click="showModalLogout = false"
                class="w-1/2 py-2.5 text-xs font-semibold text-gray-700 bg-gray-100 hover:bg-gray-200 rounded-xl transition">
                Tidak
            </button>

            <form method="POST" action="{{ route('logout') }}" class="w-1/2">
                @csrf
                <!-- Ubah bg-red-600 hover:bg-red-700 menjadi bg-blue-600 hover:bg-blue-700 -->
                <button type="submit"
                    class="w-full py-2.5 text-xs font-semibold text-white bg-blue-600 hover:bg-blue-700 rounded-xl shadow-sm transition">
                    Ya, Keluar
                </button>
            </form>
        </div>
    </div>
</div>