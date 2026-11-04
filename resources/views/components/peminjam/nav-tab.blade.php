@props(['pinjamanSaya'])

<div class="flex border-b border-gray-200 mb-6 gap-6">
    <button @click="activeTab = 'katalog'"
        :class="activeTab === 'katalog' ? 'border-blue-600 text-blue-600 font-bold' : 'border-transparent text-gray-500 hover:text-gray-700 font-medium'"
        class="pb-3 px-1 border-b-2 text-sm transition flex items-center gap-2">
        📦 Katalog Alat Lintas Organisasi
    </button>

    <button @click="activeTab = 'pinjaman'"
        :class="activeTab === 'pinjaman' ? 'border-blue-600 text-blue-600 font-bold' : 'border-transparent text-gray-500 hover:text-gray-700 font-medium'"
        class="pb-3 px-1 border-b-2 text-sm transition flex items-center gap-2">
        📤 Status Pinjaman Saya
        <span class="px-2 py-0.5 bg-blue-100 text-blue-700 text-xs font-bold rounded-full">
            {{ $pinjamanSaya->count() }}
        </span>
    </button>
</div>