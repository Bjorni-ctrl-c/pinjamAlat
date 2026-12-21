<?php

namespace App\Http\Controllers;

use App\Models\Alat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class AiRekomendasiController extends Controller
{
    public function recommend(Request $request)
    {
        $request->validate([
            'kebutuhan' => 'required|string|min:5|max:500',
        ], [
            'kebutuhan.required' => 'Ceritakan dulu kegiatan atau kebutuhan acara kamu.',
            'kebutuhan.min'      => 'Deskripsi kegiatan terlalu singkat, jelaskan sedikit lebih detail.',
        ]);

        $apiKey = config('services.gemini.api_key');
        if (empty($apiKey)) {
            return response()->json([
                'message' => 'API Key Gemini belum diatur di file .env.',
            ], 500);
        }

        // Ambil inventaris UKM (kecualikan milik sendiri jika Admin UKM)
        $daftarAlat = Alat::with('user:id,name,nama_ukm')
            ->when(auth()->user()?->isAdminUkm(), fn ($q) => $q->where('user_id', '!=', auth()->id()))
            ->get();

        if ($daftarAlat->isEmpty()) {
            return response()->json([
                'message' => 'Belum ada data alat di katalog kampus saat ini.',
            ], 404);
        }

        // Format data inventaris jadi ringkas untuk dibaca Gemini
        $katalogRingkas = $daftarAlat->map(function ($alat) {
            return [
                'id'        => $alat->id,
                'nama_alat' => $alat->nama_alat,
                'kategori'  => $alat->kategori ?? 'Umum',
                'deskripsi' => $alat->deskripsi ?? '-',
                'status'    => strtolower(trim($alat->status)) === 'tersedia' ? 'tersedia' : 'sedang_dipinjam',
                'ukm'       => $alat->user->nama_ukm ?? $alat->user->name ?? 'Kampus',
            ];
        })->values()->toJson();

        $prompt = <<<PROMPT
Kamu adalah asisten peminjaman inventaris sarana prasarana kampus (PinjamAlat).
Tugasmu memilih paket alat yang paling relevan dari daftar inventaris kampus berdasarkan deskripsi kegiatan mahasiswa.

Aturan wajib:
1. HANYA pilih alat yang ada di JSON inventaris di bawah. Jangan pernah mengarang alat baru.
2. Prioritaskan alat dengan status "tersedia". Jika alat yang sangat dibutuhkan berstatus "sedang_dipinjam", boleh tetap dimasukkan tapi sebutkan di alasan bahwa barang sedang dipakai.
3. Pilih maksimal 5 alat yang paling relevan. Jika tidak ada satu pun yang cocok, kosongkan array rekomendasi.
4. Balas HANYA dengan format JSON valid sesuai skema berikut:
{
  "ringkasan": "Penjelasan singkat 1-2 kalimat mengenai paket alat yang disarankan untuk acara tersebut",
  "rekomendasi": [
    {
      "alat_id": 1,
      "alasan": "Alasan singkat kenapa alat ini dibutuhkan untuk kegiatan tersebut"
    }
  ]
}

Daftar Inventaris Kampus:
{$katalogRingkas}

Deskripsi Kegiatan Mahasiswa:
"{$request->kebutuhan}"
PROMPT;

        try {
            $response = Http::timeout(20)->post(
                "https://generativelanguage.googleapis.com/v1beta/models/gemini-2.5-flash:generateContent?key={$apiKey}",
                [
                    'contents' => [
                        [
                            'parts' => [
                                ['text' => $prompt],
                            ],
                        ],
                    ],
                    'generationConfig' => [
                        'responseMimeType' => 'application/json',
                        'temperature'      => 0.3,
                    ],
                ]
            );

            if ($response->failed()) {
                return response()->json([
                    'message' => 'Gagal menghubungi layanan Gemini AI. Coba beberapa saat lagi.',
                ], 502);
            }

            $rawText = data_get($response->json(), 'candidates.0.content.parts.0.text', '{}');
            $cleanJson = preg_replace('/^```(?:json)?\s*|\s*```$/m', '', trim($rawText));
            $aiData  = json_decode($cleanJson, true);

            // Cocokkan ulang ID dari AI dengan data Eloquent asli agar data UI 100% akurat
            $alatById = $daftarAlat->keyBy('id');
            $hasilRekomendasi = collect($aiData['rekomendasi'] ?? [])
                ->map(function ($item) use ($alatById) {
                    $alat = $alatById->get($item['alat_id'] ?? null);
                    if (!$alat) {
                        return null;
                    }

                    return [
                        'id'              => $alat->id,
                        'nama_alat'       => $alat->nama_alat,
                        'kategori'        => $alat->kategori ?? 'Umum',
                        'status'          => strtolower(trim($alat->status)) === 'tersedia' ? 'tersedia' : 'dipakai',
                        'stok_tersedia'   => $alat->stok_tersedia ?? (strtolower(trim($alat->status)) === 'tersedia' ? 1 : 0),
                        'nama_organisasi' => $alat->user->nama_ukm ?? $alat->user->name ?? 'Kampus',
                        'foto_path'       => $alat->foto_path,
                        'alasan'          => $item['alasan'] ?? 'Direkomendasikan untuk kegiatan ini.',
                    ];
                })
                ->filter()
                ->values();

            return response()->json([
                'ringkasan'   => $aiData['ringkasan'] ?? 'Berikut rekomendasi alat yang sesuai dengan kebutuhan kegiatan kamu.',
                'rekomendasi' => $hasilRekomendasi,
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'message' => 'Terjadi gangguan koneksi saat memproses AI.',
            ], 500);
        }
    }
}