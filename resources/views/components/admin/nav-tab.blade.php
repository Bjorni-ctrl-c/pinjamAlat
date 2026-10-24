@props(['pengajuanMasuk'])

<div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 mb-8">
    <div class="flex bg-gray-200/70 p-1.5 rounded-2xl border border-gray-200 max-w-md w-full">
        <button @click="activeTab = 'manajemen'"
            :class="activeTab === 'manajemen' ? 'bg-white text-blue-600 font-bold shadow-sm' : 'text-gray-600 hover:text-gray-900 font-medium'"
            class="flex-1 py-2.5 text-xs sm:text-sm rounded-xl transition-all duration-200 flex items-center justify-center gap-2">
            ⚙️ Kelola Organisasi Saya
            @if ($pengajuanMasuk->count() > 0)
            <span class="w-2 h-2 rounded-full bg-red-500 inline-block"></span>
            @endif
        </button>

        <button @click="activeTab = 'katalog'"
            :class="activeTab === 'katalog' ? 'bg-white text-blue-600 font-bold shadow-sm' : 'text-gray-600 hover:text-gray-900 font-medium'"
            class="flex-1 py-2.5 text-xs sm:text-sm rounded-xl transition-all duration-200 flex items-center justify-center gap-2">
            🛒 Katalog Organisasi Lain
        </button>
    </div>

    <button type="button" @click="showModalTambahAlat = true" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold rounded-xl shadow-sm transition flex items-center gap-1.5">
        ➕ Tambah Alat
    </button>
</div>