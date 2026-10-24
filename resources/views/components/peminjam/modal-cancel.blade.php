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