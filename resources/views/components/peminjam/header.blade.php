<header class="w-full bg-white border-b border-gray-200 px-8 py-4 flex items-center justify-between sticky top-0 z-40 shadow-sm">
    <div class="flex items-center gap-3">
        <a href="{{ url('/') }}" class="text-2xl font-black text-blue-600 tracking-tight flex items-center gap-2">
            <span class="w-8 h-8 bg-blue-600 rounded-xl flex items-center justify-center text-white text-sm shadow-sm">📦</span>
            PinjamAlat
        </a>
    </div>

    <div class="flex items-center gap-3">
        <button type="button" @click="showModalProfile = true" class="px-4 py-2 bg-blue-50 hover:bg-blue-100 text-blue-700 border border-blue-200 rounded-full text-xs font-bold transition flex items-center gap-2">
            👤 {{ auth()->user()->name }} (Mahasiswa)
        </button>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="px-4 py-2 bg-white border border-gray-300 hover:bg-gray-50 text-gray-700 rounded-xl text-xs font-bold transition">
                Keluar
            </button>
        </form>
    </div>
</header>