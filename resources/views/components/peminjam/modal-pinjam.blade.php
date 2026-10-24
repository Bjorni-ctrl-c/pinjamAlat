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