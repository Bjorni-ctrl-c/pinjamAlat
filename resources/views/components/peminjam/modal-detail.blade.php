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
                        <span class="text-gray-500">Kondisi Alat</span>
                        <span class="font-semibold text-emerald-600">Baik / Layak Pakai</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500">Status Ketersediaan</span>
                        <template x-if="selectedAlat.status === 'tersedia'">
                            <span class="font-bold text-emerald-600">Tersedia</span>
                        </template>
                        <template x-if="selectedAlat.status !== 'tersedia'">
                            <span class="font-bold text-amber-600">Sedang Dipinjam</span>
                        </template>
                    </div>
                </div>

                <!-- TRACKING PEMINJAM AKTIF (MUNCUL JIKA BARANG SEDANG DIPAKAI) -->
                <template x-if="selectedAlat.status !== 'tersedia' && selectedAlat.peminjaman_aktif">
                    <div class="bg-amber-50 border border-amber-200 rounded-xl p-3.5 mb-4 text-xs space-y-1">
                        <span class="block text-[10px] font-bold uppercase tracking-wider text-amber-700">Informasi Peminjam Saat Ini</span>
                        <div class="flex justify-between text-amber-950">
                            <span>Dipinjam oleh:</span>
                            <strong x-text="selectedAlat.peminjaman_aktif.user ? selectedAlat.peminjaman_aktif.user.name : 'Mahasiswa'"></strong>
                        </div>
                        <div class="flex justify-between text-amber-950">
                            <span>Estimasi Kembali:</span>
                            <strong x-text="selectedAlat.peminjaman_aktif.tgl_kembali"></strong>
                        </div>
                    </div>
                </template>

                <!-- Tombol Aksi Modal -->
                <div class="flex gap-2 pt-2 border-t border-gray-100">
                    <button type="button" @click="showModalDetail = false" class="w-1/2 py-2.5 border border-gray-300 text-gray-700 rounded-xl text-xs font-semibold hover:bg-gray-50 transition">
                        Tutup
                    </button>

                    <template x-if="selectedAlat.status === 'tersedia'">
                        <button type="button"
                            @click="showModalDetail = false; pinjamData = { id: selectedAlat.id, nama_alat: selectedAlat.nama_alat, nama_organisasi: selectedAlat.user ? (selectedAlat.user.nama_ukm || selectedAlat.user.name) : 'Kampus' }; showModalPinjam = true"
                            class="w-1/2 py-2.5 bg-blue-600 hover:bg-blue-700 text-white rounded-xl text-xs font-semibold transition shadow-sm">
                            Ajukan Pinjam
                        </button>
                    </template>

                    <template x-if="selectedAlat.status !== 'tersedia'">
                        <button type="button" disabled class="w-1/2 py-2.5 bg-gray-200 text-gray-400 rounded-xl text-xs font-semibold cursor-not-allowed">
                            Tidak Tersedia
                        </button>
                    </template>
                </div>
            </div>
        </template>
    </div>
</div>