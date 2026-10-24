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