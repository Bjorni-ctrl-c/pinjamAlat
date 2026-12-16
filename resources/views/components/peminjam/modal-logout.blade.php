<div x-show="showModalLogout" x-cloak x-transition class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4">
    <div @click.away="showModalLogout = false" class="bg-white rounded-2xl max-w-sm w-full p-6 shadow-xl border border-gray-200 text-center">
        <div class="w-12 h-12 bg-blue-50 text-blue-600 rounded-full flex items-center justify-center mx-auto mb-3">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
            </svg>
        </div>

        <h3 class="text-base font-bold text-gray-900 mb-1">Keluar dari Akun?</h3>
        <p class="text-xs text-gray-500 mb-5">Sesi Anda akan diakhiri dan Anda harus login kembali untuk mengakses portal.</p>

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