
# 📦 PinjamAlat
### Sistem Informasi Inventaris Terpusat dan Peminjaman Alat Lintas Organisasi Kampus

PinjamAlat adalah aplikasi web untuk mengelola inventaris dan memfasilitasi peminjaman alat antarorganisasi kemahasiswaan di lingkungan kampus. Sistem ini membantu mahasiswa mengetahui ketersediaan alat, mengajukan peminjaman, dan memantau status pengajuan secara terpusat.

---

## 📌 Latar Belakang dan Identifikasi Masalah

Kegiatan organisasi kemahasiswaan, seperti Unit Kegiatan Mahasiswa (UKM), Himpunan Mahasiswa (HIMA), dan Badan Eksekutif Mahasiswa (BEM), membutuhkan berbagai sarana pendukung, seperti kamera, sound system, proyektor, dan perlengkapan kegiatan lainnya.

Namun, pengelolaan inventaris yang masih dilakukan secara terpisah dan manual menimbulkan beberapa permasalahan:

1. **Keterbatasan Informasi Ketersediaan Alat**  
   Mahasiswa kesulitan mengetahui keberadaan dan ketersediaan alat milik organisasi lain.

2. **Bentrok Jadwal Peminjaman**  
   Pencatatan jadwal peminjaman dan pengembalian yang belum terpusat meningkatkan risiko bentrok penggunaan alat.

3. **Proses Persetujuan yang Lambat**  
   Komunikasi antara peminjam dan penanggung jawab inventaris sering kali memerlukan waktu karena belum terintegrasi dalam satu sistem.

4. **Pengelolaan Inventaris yang Tidak Terpusat**  
   Data inventaris dan riwayat peminjaman sulit dipantau apabila setiap organisasi menggunakan metode pencatatan yang berbeda.

### Solusi

PinjamAlat dikembangkan sebagai platform web terpusat untuk mengelola inventaris, menampilkan informasi ketersediaan alat, serta menyederhanakan proses pengajuan, persetujuan, dan pengembalian alat antarorganisasi kampus.

---

## 🎯 Tujuan Pengembangan

- Mempermudah pencarian alat yang dibutuhkan untuk kegiatan organisasi.
- Menyediakan informasi inventaris dan status ketersediaan alat dalam satu platform.
- Menyederhanakan proses pengajuan dan persetujuan peminjaman.
- Membantu pengelola inventaris memantau transaksi peminjaman.
- Mengurangi risiko bentrok jadwal dan kesalahan pencatatan.

---

## 🔥 Fitur Utama

### 1. Admin UKM / Pengelola Inventaris

- **Pembatasan Akses Data Organisasi**  
  Setiap admin hanya dapat mengelola inventaris dan pengajuan peminjaman yang menjadi tanggung jawab organisasinya.

- **Manajemen Inventaris Multi-Unit (CRUD)**  
  Menambahkan, melihat, mengubah, dan menghapus data alat lengkap dengan `stok_total`, `stok_tersedia`, deskripsi, dan foto alat.

- **Pengelolaan Status Alat**  
  Mengubah status ketersediaan alat (`tersedia` / `dipakai`) secara manual melalui dashboard (terkunci otomatis saat ada peminjaman aktif).

- **Persetujuan, Penolakan & Penolakan Antrean Otomatis**  
  Menyetujui atau menolak pengajuan peminjaman yang masuk dengan catatan alasan. Saat disetujui, stok berkurang otomatis dan antrean `pending` lain yang melebihi sisa stok otomatis ditolak sistem.

- **Proses Perpanjangan Waktu & Pengembalian**  
  Meninjau surat pengajuan perpanjangan waktu (ACC/Tolak) dan menandai transaksi selesai saat alat dikembalikan sehingga stok bertambah kembali.

- **Peminjaman Lintas UKM & Asisten AI**  
  Admin UKM juga dapat meminjam alat milik UKM lain serta menggunakan **Asisten AI PinjamAlat** untuk rekomendasi paket alat.

### 2. Peminjam / Mahasiswa

- **Katalog Inventaris Lintas Organisasi & Pelacakan Stok Real-Time**  
  Melihat daftar alat dari seluruh UKM kampus beserta rasio stok tersedia, detail alat, dan daftar peminjam aktif.

- **Asisten AI PinjamAlat (Google Gemini API)**  
  Merekomendasikan paket alat yang tersedia dari katalog kampus berdasarkan deskripsi kebutuhan acara.

- **Pencarian Real-Time**  
  Mencari alat berdasarkan nama barang, kategori, atau nama UKM menggunakan Alpine.js.

- **Pengajuan Peminjaman, Tambah Unit & Anti-Spam**  
  Mengajukan peminjaman dengan jumlah unit, keperluan, dan periode tanggal. Peminjam aktif (`approved`) dapat langsung menambah unit melalui tombol **+ Tambah Unit** jika stok masih tersedia, dilindungi anti-spam 3 lapis.

- **Perpanjangan Waktu & Upload Surat**  
  Mengajukan perpanjangan tanggal kembali dengan melampirkan foto/scan surat pengajuan.

- **Pembatalan Pengajuan & Integrasi WhatsApp**  
  Membatalkan pengajuan `pending` serta menghubungi Admin UKM melalui tautan WhatsApp otomatis.

### 3. Super Admin Kampus

- **Kelola Pengguna & Role**  
  Mengubah role akun (`mahasiswa`, `admin_ukm`, `super_admin`) serta menetapkan nama UKM.

- **Monitoring Peminjaman & Daftar UKM**  
  Memantau seluruh peminjaman aktif lintas UKM beserta status perpanjangannya dan melihat daftar UKM terdaftar.

- **Audit Log System**  
  Memantau 50 catatan aktivitas terbaru sistem secara real-time.

---

## 🛠️ Teknologi yang Digunakan

| Komponen | Teknologi |
|---|---|
| Backend Framework | Laravel 13 |
| Bahasa Pemrograman Backend | PHP 8.3+ |
| Arsitektur Aplikasi | Model-View-Controller (MVC) |
| Database | MySQL |
| Template Engine | Laravel Blade |
| CSS Framework | Tailwind CSS |
| JavaScript Interactivity | Alpine.js |
| Kecerdasan Buatan (AI) | Google Gemini API (`gemini-2.5-flash`) |
| Autentikasi | Laravel Breeze |
| Build Tool | Vite |
| Version Control | Git |

### Arsitektur Aplikasi

PinjamAlat menggunakan arsitektur MVC untuk memisahkan tanggung jawab pengelolaan data, proses bisnis, dan tampilan antarmuka.

- **Model:** Mengelola data dan relasi database menggunakan Eloquent ORM.
- **View:** Menampilkan antarmuka aplikasi menggunakan Blade, Tailwind CSS, dan Alpine.js.
- **Controller:** Menangani permintaan pengguna, validasi, serta alur bisnis peminjaman.

Sistem menerapkan otorisasi berbasis peran untuk membedakan hak akses admin dan peminjam.

---

## 🗄️ Rancangan Basis Data

PinjamAlat menggunakan empat tabel utama yang saling terhubung melalui relasi database dan Eloquent ORM.

### Diagram Relasi Tabel

```text
┌──────────────────┐         ┌──────────────────┐
│      users       │ 1:N     │  activity_logs   │
├──────────────────┼────────►├──────────────────┤
│ id (PK)          │         │ id (PK)          │
│ name             │         │ user_id (FK)     │
│ email            │         │ description      │
│ role             │         │ timestamps       │
│ nama_ukm         │         └──────────────────┘
│ no_hp            │
│ timestamps       │
└────────┬─────────┘
         │
         │ 1:N
         ▼
┌──────────────────┐
│      alats       │
├──────────────────┤
│ id (PK)          │
│ user_id (FK)     │
│ nama_alat        │
│ kategori         │
│ stok_total       │
│ stok_tersedia    │
│ deskripsi        │
│ foto_path        │
│ status           │
│ timestamps       │
└────────┬─────────┘
         │
         │ 1:N
         ▼
┌──────────────────────┐
│      peminjaman      │
├──────────────────────┤
│ id (PK)              │
│ user_id (FK)         │
│ alat_id (FK)         │
│ jumlah               │
│ alasan_pinjam        │
│ tgl_pinjam           │
│ tgl_kembali          │
│ status               │
│ catatan_penolakan    │
│ tgl_pengajuan_kembali│
│ alasan_perpanjangan  │
│ surat_perpanjangan   │
│ status_perpanjangan  │
│ timestamps           │
└──────────────────────┘
```

**Keterangan relasi:**

- `users` ke `alats`: satu pengguna pengelola (`admin_ukm`) dapat memiliki banyak data alat.
- `alats` ke `peminjaman`: satu alat dapat memiliki banyak catatan transaksi peminjaman sepanjang waktu.
- `users` ke `peminjaman`: pengguna dapat mengajukan beberapa transaksi peminjaman.
- `users` ke `activity_logs`: mencatat aktivitas penting pengguna untuk keperluan audit.

> **Catatan:** Struktur diagram di atas merupakan gambaran konseptual berdasarkan kolom yang dicantumkan. Pastikan kembali nama kolom dan foreign key sesuai dengan migration aktual proyek.

### Status Peminjaman

| Status | Keterangan |
|---|---|
| `pending` | Pengajuan baru dan menunggu keputusan admin pemilik alat. |
| `approved` | Pengajuan telah disetujui. |
| `rejected` | Pengajuan ditolak oleh admin disertai alasan penolakan. |
| `canceled` | Pengajuan dibatalkan oleh peminjam. |
| `selesai` | Peminjaman telah berakhir dan alat sudah dikembalikan. |

### Status Alat

Status alat digunakan untuk menunjukkan kondisi atau ketersediaannya dalam sistem. Status yang digunakan harus disesuaikan dengan implementasi aktual aplikasi, misalnya `tersedia` dan `dipakai`.

---

## 🔄 Alur Kerja Sistem

```text
┌─────────────────┐
│    Peminjam     │
└────────┬────────┘
         │
         ▼
┌────────────────────────┐
│ Pilih alat dan ajukan  │
│ peminjaman             │
└───────────┬────────────┘
            │
            ▼
┌────────────────────────┐
│ Sistem menyimpan       │
│ pengajuan: pending     │
└───────────┬────────────┘
            │
            ▼
┌────────────────────────┐
│ Admin UKM memeriksa    │
│ pengajuan              │
└───────────┬────────────┘
            │
            ▼
       ┌───────────┐
       │ Keputusan │
       └─────┬─────┘
             │
       ┌─────┴──────┐
       ▼            ▼
┌────────────┐ ┌────────────┐
│  Approved  │ │  Rejected  │
└─────┬──────┘ └────────────┘
      │
      ▼
┌────────────────────────┐
│ Alat digunakan dan     │
│ menunggu pengembalian  │
└───────────┬────────────┘
            │
            ▼
┌────────────────────────┐
│ Admin menandai alat    │
│ telah dikembalikan     │
└───────────┬────────────┘
            │
            ▼
┌────────────────────────┐
│ Status peminjaman      │
│ menjadi selesai        │
└────────────────────────┘
```

**Alur alternatif:**
- Peminjam dapat membatalkan pengajuan selama statusnya masih `pending`.
- Admin dapat menolak pengajuan dengan memberikan catatan penolakan.
- Pengembalian alat diproses melalui tindakan penyelesaian peminjaman oleh admin.

---

## 🚀 Panduan Instalasi Lokal

Panduan ini digunakan untuk menjalankan aplikasi di lingkungan pengembangan lokal, seperti Laragon atau XAMPP.

### Prasyarat

Pastikan perangkat telah memiliki:

- PHP 8.3 atau versi yang kompatibel dengan proyek.
- Composer.
- Node.js dan npm.
- MySQL atau MariaDB yang kompatibel.
- Git.

### 1. Clone Repositori

Ganti URL berikut dengan URL repositori yang sebenarnya.

```bash
git clone https://github.com/username/pinjamalat.git
cd pinjamalat
```

### 2. Instal Dependensi

Instal dependensi PHP dan JavaScript.

```bash
composer install
npm install
```

### 3. Konfigurasi Environment

Salin file `.env.example` menjadi `.env`.

```bash
cp .env.example .env
```

Pada Windows, file `.env.example` juga dapat disalin melalui File Explorer dengan nama `.env`.

Buka file `.env`, kemudian sesuaikan konfigurasi database:

```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=db_pinjamalat
DB_USERNAME=root
DB_PASSWORD=

GEMINI_API_KEY=your_gemini_api_key_here
```

Buat database bernama `db_pinjamalat` melalui phpMyAdmin atau MySQL sebelum menjalankan migration, dan isi `GEMINI_API_KEY` untuk mengaktifkan fitur Asisten AI PinjamAlat.

### 4. Generate Application Key & Storage Link

```bash
php artisan key:generate
php artisan storage:link
```

### 5. Jalankan Migration dan Seeder

```bash
php artisan migrate --seed
```

Perintah tersebut membuat tabel database dan menjalankan seeder yang tersedia.

> **Peringatan:** Gunakan `php artisan migrate:fresh --seed` hanya jika memang ingin menghapus seluruh tabel yang dikelola migration lalu membuatnya kembali. Perintah tersebut dapat menghapus data yang sudah ada.

### 6. Jalankan Aplikasi

Buka dua terminal pada direktori proyek.

**Terminal 1 — Frontend Vite**

```bash
npm run dev
```

**Terminal 2 — Laravel Development Server**

```bash
php artisan serve
```

### 7. Akses Aplikasi

Buka alamat berikut di browser:

http://127.0.0.1:8000

Gunakan akun yang tersedia dari seeder apabila proyek telah menyediakan akun demo.

---

## 🔐 Keamanan dan Pembatasan Akses

PinjamAlat dirancang dengan memperhatikan pembatasan akses berdasarkan peran dan kepemilikan data.

- **Role-Based Authorization:** membedakan hak akses `super_admin`, `admin_ukm`, dan `mahasiswa`.
- **Data Scoping:** membatasi pengelolaan inventaris berdasarkan organisasi yang menjadi tanggung jawab admin serta mencegah admin meminjam alat milik UKM sendiri.
- **Anti-Spam 3 Lapis:** rate limit 3 pengajuan per 60 detik (`RateLimiter`), maksimal 1 pengajuan `pending` per alat, dan maksimal 5 pengajuan `pending` aktif per user.
- **Integritas Transaksi & Stok:** menggunakan `DB::transaction` dan `lockForUpdate()` saat persetujuan dan pengembalian untuk mencegah race condition.
- **Audit Log:** mencatat aktivitas penting sistem ke tabel `activity_logs`.

Implementasi keamanan harus tetap diverifikasi melalui middleware, policy, controller, dan validasi pada kode aplikasi.

---

## 🔮 Roadmap Pengembangan

- [x] Manajemen inventaris (CRUD).
- [x] Pembatasan akses inventaris berdasarkan organisasi.
- [x] Pengajuan dan persetujuan peminjaman.
- [x] Penolakan pengajuan dengan catatan.
- [x] Pembatalan pengajuan oleh peminjam.
- [x] Integrasi komunikasi melalui WhatsApp.
- [x] **Integrasi Google Gemini API:** asisten AI untuk membantu pencarian alat menggunakan bahasa alami (tersedia di Portal Mahasiswa & Dashboard Admin UKM).
- [x] **Manajemen Stok Multi-Unit & Tambah Unit:** pelacakan stok tersedia otomatis dan opsi tambah unit pada pinjaman aktif.
- [x] **Perpanjangan Waktu Peminjaman:** pengajuan perpanjangan disertai unggah surat dan persetujuan Admin UKM.
- [x] **Super Admin Kampus & Audit Log:** pengelolaan role pengguna, monitoring global, dan log aktivitas.
- [ ] **QR Code Verification:** tiket QR Code untuk mendukung proses serah terima alat.
- [ ] **Kalender Ketersediaan:** visualisasi jadwal peminjaman untuk membantu mengidentifikasi bentrok jadwal.
- [ ] **Notifikasi Terintegrasi:** pemberitahuan perubahan status pengajuan kepada pihak terkait.

> Status roadmap menunjukkan rencana pengembangan yang perlu disesuaikan dengan kondisi implementasi terbaru.

---

## 📝 Informasi Akademis

Proyek ini dikembangkan untuk memenuhi penugasan *Problem-Based Project* pada mata kuliah Pemrograman Framework.

| Informasi | Keterangan |
|---|---|
| Nama Mahasiswa | Bony Setiawan Sefudin |
| Mata Kuliah | Pemrograman Framework |
| Program Studi | S1 Informatika |
| Fakultas | Teknik dan Ilmu Komputer |
| Perguruan Tinggi | Universitas Pancasakti Tegal |
| Dosen Pengampu | Gunawan Raharjo, S.Kom., M.Kom. |

---

## 📄 Lisensi dan Hak Cipta

© 2026 **PinjamAlat**. Hak cipta dilindungi.

Ketentuan penggunaan, distribusi, dan modifikasi kode mengikuti lisensi yang ditetapkan oleh pemilik repositori.
