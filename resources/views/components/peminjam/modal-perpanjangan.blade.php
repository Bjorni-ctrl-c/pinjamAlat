<!-- MODAL PERPANJANGAN WAKTU -->
<div x-show="showModalPerpanjangan" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4">
    <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-xl">
        <h3 class="text-lg font-bold text-gray-900 mb-1">Ajukan Perpanjangan Pinjaman</h3>
        <p class="text-xs text-gray-500 mb-4">
            Alat: <span class="font-bold text-gray-800" x-text="perpanjanganData.nama_alat"></span>
        </p>

        <form :action="'/peminjaman/' + perpanjanganData.id + '/perpanjangan'" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf

            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1">Tanggal Pengembalian Baru</label>
                <input type="date" name="tgl_pengajuan_kembali" required class="w-full text-xs sm:text-sm border-gray-300 rounded-xl shadow-sm focus:ring-blue-500 focus:border-blue-500">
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
                <button type="button" @click="showModalPerpanjangan = false" class="px-4 py-2 text-xs font-bold text-gray-600 bg-gray-100 hover:bg-gray-200 rounded-xl">
                    Batal
                </button>
                <button type="submit" class="px-4 py-2 text-xs font-bold text-white bg-blue-600 hover:bg-blue-700 rounded-xl shadow-sm">
                    Kirim Pengajuan Surat
                </button>
            </div>
        </form>
    </div>
</div>