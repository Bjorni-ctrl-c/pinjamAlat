<div x-data="{
    aiPrompt: '',
    aiLoading: false,
    aiError: '',
    aiResult: null,
    async tanyaAi() {
        if (!this.aiPrompt.trim() || this.aiLoading) return;
        this.aiLoading = true;
        this.aiError = '';
        this.aiResult = null;

        try {
            const res = await fetch('{{ route('ai.rekomendasi') }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || ''
                },
                body: JSON.stringify({ kebutuhan: this.aiPrompt })
            });
            const raw = await res.text();
            let data = {};
            try {
                data = raw ? JSON.parse(raw) : {};
            } catch (e) {
                data = {};
            }
            if (!res.ok) {
                this.aiError = data.message || `Gagal mendapatkan rekomendasi AI (HTTP ${res.status}).`;
            } else if (!data.ringkasan && !Array.isArray(data.rekomendasi)) {
                this.aiError = 'Respons AI tidak valid. Silakan coba lagi.';
            } else {
                this.aiResult = data;
            }
        } catch (err) {
            this.aiError = 'Koneksi terputus saat menghubungi server.';
        } finally {
            this.aiLoading = false;
        }
    }
}" class="bg-gradient-to-r from-blue-50 via-indigo-50 to-white p-6 rounded-2xl border border-blue-200 shadow-sm">
    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
        <div class="max-w-xl">
            <div class="inline-flex items-center gap-1.5 px-2.5 py-0.5 bg-blue-600 text-white text-[10px] font-bold uppercase tracking-wider rounded-full mb-2">
                ✨ Asisten AI PinjamAlat
            </div>
            <h3 class="text-base font-bold text-gray-900">Bingung Butuh Alat Apa Saja untuk Acaramu?</h3>
            <p class="text-xs text-gray-600 mt-0.5">Jelaskan konsep kegiatanmu, AI akan mencarikan paket alat yang tersedia dari inventaris UKM.</p>

            <!-- Contoh Cepat -->
            <div class="flex flex-wrap items-center gap-1.5 mt-2.5">
                <span class="text-[11px] text-gray-400 font-medium">Coba:</span>
                <button type="button" @click="aiPrompt = 'Seminar kampus di aula butuh sound system dan dokumentasi'; tanyaAi()"
                    class="px-2.5 py-1 bg-white hover:bg-blue-50 text-blue-700 border border-blue-200 rounded-full text-[11px] font-medium transition">
                    Seminar & Dokumentasi
                </button>
                <button type="button" @click="aiPrompt = 'Turnamen futsal antar mahasiswa di lapangan'; tanyaAi()"
                    class="px-2.5 py-1 bg-white hover:bg-blue-50 text-blue-700 border border-blue-200 rounded-full text-[11px] font-medium transition">
                    Turnamen Olahraga
                </button>
                <button type="button" @click="aiPrompt = 'Pentas seni musik akustik malam hari'; tanyaAi()"
                    class="px-2.5 py-1 bg-white hover:bg-blue-50 text-blue-700 border border-blue-200 rounded-full text-[11px] font-medium transition">
                    Pentas Seni / Musik
                </button>
            </div>
        </div>

        <form @submit.prevent="tanyaAi()" class="flex flex-col sm:flex-row gap-2 w-full lg:w-auto lg:min-w-[430px]">
            <input type="text" x-model="aiPrompt" placeholder="Tulis deskripsi kegiatan kamu..."
                class="flex-1 px-4 py-2.5 bg-white border border-blue-200 rounded-xl text-xs sm:text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 shadow-sm">
            <button type="submit" :disabled="aiLoading || !aiPrompt.trim()"
                class="px-4 py-2.5 bg-blue-600 hover:bg-blue-700 disabled:bg-blue-300 text-white text-xs font-semibold rounded-xl transition shadow-sm whitespace-nowrap">
                <span x-show="!aiLoading">Rekomendasikan</span>
                <span x-show="aiLoading" x-cloak>Menganalisis...</span>
            </button>
        </form>
    </div>

    <!-- Pesan Error AI -->
    <template x-if="aiError">
        <div class="mt-4 p-3 bg-red-50 border border-red-200 text-red-700 text-xs font-semibold rounded-xl" x-text="aiError"></div>
    </template>

    <!-- Hasil Rekomendasi AI -->
    <template x-if="aiResult">
        <div class="mt-5 pt-5 border-t border-blue-200/70 space-y-4">
            <div class="flex items-start justify-between gap-4">
                <p class="text-xs sm:text-sm text-gray-800 font-medium bg-white/80 p-3.5 rounded-xl border border-blue-100 flex-1" x-text="aiResult.ringkasan"></p>
                <button type="button" @click="aiResult = null; aiPrompt = ''" class="text-xs text-gray-400 hover:text-gray-600 font-semibold">Tutup</button>
            </div>

            <template x-if="aiResult.rekomendasi && aiResult.rekomendasi.length > 0">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                    <template x-for="item in aiResult.rekomendasi" :key="item.id">
                        <div class="bg-white p-4 rounded-xl border border-blue-100 shadow-sm flex flex-col justify-between gap-3">
                            <div>
                                <div class="flex items-center justify-between gap-2 mb-1.5">
                                    <span class="px-2 py-0.5 bg-blue-50 text-blue-600 text-[10px] font-semibold rounded-full" x-text="item.kategori"></span>
                                    <span x-show="(item.stok_tersedia ?? 1) > 0" class="text-[10px] font-bold text-emerald-600">
                                        Tersedia (<span x-text="item.stok_tersedia ?? 1"></span> unit)
                                    </span>
                                    <span x-show="(item.stok_tersedia ?? 1) <= 0" class="text-[10px] font-bold text-amber-600">Habis Dipinjam</span>
                                </div>
                                <h4 class="font-bold text-gray-900 text-sm" x-text="item.nama_alat"></h4>
                                <p class="text-[11px] text-gray-500 mb-2">UKM: <strong class="text-gray-700" x-text="item.nama_organisasi"></strong></p>
                                <p class="text-xs text-gray-600 bg-gray-50 p-2.5 rounded-lg border border-gray-100" x-text="item.alasan"></p>
                            </div>

                            <div>
                                <template x-if="(item.stok_tersedia ?? 1) > 0">
                                    <button type="button"
                                        @click="pinjamData = { id: item.id, nama_alat: item.nama_alat, nama_organisasi: item.nama_organisasi, stok_tersedia: item.stok_tersedia ?? 1 }; showModalPinjam = true"
                                        class="w-full py-2 bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold rounded-lg transition shadow-sm">
                                        Pinjam Alat Ini &rarr;
                                    </button>
                                </template>
                                <template x-if="(item.stok_tersedia ?? 1) <= 0">
                                    <button type="button" disabled class="w-full py-2 bg-gray-100 text-gray-400 text-xs font-semibold rounded-lg cursor-not-allowed">
                                        Tidak Tersedia
                                    </button>
                                </template>
                            </div>
                        </div>
                    </template>
                </div>
            </template>

            <template x-if="!aiResult.rekomendasi || aiResult.rekomendasi.length === 0">
                <p class="text-xs text-gray-500 italic">Belum ada alat di inventaris UKM yang cocok dengan deskripsi kegiatan tersebut.</p>
            </template>
        </div>
    </template>
</div>
