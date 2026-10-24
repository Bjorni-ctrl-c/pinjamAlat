<div class="bg-white p-2 rounded-2xl border border-gray-200 shadow-sm flex flex-wrap items-center justify-between gap-3">
    <div class="flex items-center gap-2">
        <button @click="activeTab = 'katalog'"
            :class="activeTab === 'katalog' ? 'bg-blue-600 text-white font-bold shadow-sm' : 'text-gray-600 hover:bg-gray-100'"
            class="px-5 py-2.5 rounded-xl text-xs sm:text-sm transition flex items-center gap-2">
            📦 Katalog Alat Tersedia
        </button>
        <button @click="activeTab = 'status'"
            :class="activeTab === 'status' ? 'bg-blue-600 text-white font-bold shadow-sm' : 'text-gray-600 hover:bg-gray-100'"
            class="px-5 py-2.5 rounded-xl text-xs sm:text-sm transition flex items-center gap-2">
            📋 Status Pengajuan Saya
            <span class="px-2 py-0.5 text-[10px] rounded-full font-bold"
                :class="activeTab === 'status' ? 'bg-white text-blue-600' : 'bg-blue-100 text-blue-700'">
                {{ $pinjamanSaya->count() }}
            </span>
        </button>
    </div>

    <button type="button" @click="showModalProfile = true" class="px-3.5 py-2 bg-gray-50 hover:bg-gray-100 text-gray-700 border border-gray-200 rounded-xl text-xs font-bold transition flex items-center gap-1.5">
        📱 Edit No. WhatsApp
    </button>
</div>