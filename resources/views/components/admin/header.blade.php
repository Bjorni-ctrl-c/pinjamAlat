<header class="w-full bg-white border-b border-gray-200 px-4 sm:px-8 py-3.5 flex items-center justify-between sticky top-0 z-50 shadow-sm">
    <a href="{{ url('/') }}" class="flex items-center gap-2.5">
        <div class="w-8 h-8 bg-blue-600 rounded-lg flex items-center justify-center text-white font-bold text-sm shadow-sm">
            <span class="w-3.5 h-3.5 bg-white rounded-sm inline-block"></span>
        </div>
        <span class="text-xl font-bold text-gray-900 tracking-tight">PinjamAlat</span>
    </a>

    <div class="flex items-center gap-3">
        <div class="px-3.5 py-1.5 border border-blue-200 text-blue-700 text-xs sm:text-sm font-semibold rounded-full bg-blue-50/70 flex items-center gap-1.5">
            <span class="w-2 h-2 rounded-full bg-blue-600"></span>
            Admin {{ Auth::user()->nama_ukm ?? Auth::user()->name }}
        </div>

        <button type="button" @click="showModalProfile = true" class="px-3 py-1.5 border border-blue-300 bg-blue-50 hover:bg-blue-100 text-blue-700 rounded-xl text-xs sm:text-sm font-semibold transition shadow-sm flex items-center gap-1">
            ✏️ Edit Profil
        </button>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="px-4 py-1.5 border border-gray-300 rounded-xl text-xs sm:text-sm font-semibold text-gray-700 bg-white hover:bg-gray-50 transition shadow-sm">
                Keluar
            </button>
        </form>
    </div>
</header>