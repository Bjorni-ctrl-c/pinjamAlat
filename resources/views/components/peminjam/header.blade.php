<header class="bg-white border-b border-gray-200 sticky top-0 z-30">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-3.5 flex items-center justify-between">
        
        <!-- LOGO & BRANDING KONSISTEN -->
        <div class="flex items-center gap-3">
            <a href="{{ route('dashboard') }}" class="flex items-center gap-2.5">
                <div class="w-9 h-9 bg-blue-600 text-white rounded-xl flex items-center justify-center font-black text-lg shadow-sm">
                    P
                </div>
                <div>
                    <h1 class="font-extrabold text-gray-900 text-base leading-tight tracking-tight">PinjamAlat</h1>
                    <p class="text-[11px] text-gray-500 font-medium">Portal Peminjaman Alat Mahasiswa</p>
                </div>
            </a>
        </div>

        <!-- PROFILE & LOGOUT -->
        <div class="flex items-center gap-4">
            <div class="text-right hidden sm:block border-r border-gray-200 pr-4">
                <p class="text-xs font-bold text-gray-900">{{ auth()->user()->name }}</p>
                <p class="text-[11px] text-gray-500">{{ auth()->user()->email }}</p>
            </div>
            
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="px-3.5 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 text-xs font-bold rounded-xl transition flex items-center gap-1.5">
                    <span>Logout</span> 🚪
                </button>
            </form>
        </div>
    </div>
</header>