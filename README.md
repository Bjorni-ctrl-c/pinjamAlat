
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

- **Manajemen Inventaris (CRUD)**  
  Menambahkan, melihat, mengubah, dan menghapus data alat milik organisasi.

- **Pengelolaan Status Alat**  
  Mengubah status ketersediaan alat melalui dashboard.

- **Persetujuan dan Penolakan Pengajuan**  
  Menyetujui atau menolak pengajuan peminjaman yang masuk. Penolakan dilengkapi dengan catatan alasan.

- **Penyelesaian Peminjaman**  
  Menandai transaksi sebagai selesai setelah alat dikembalikan. Sistem kemudian memperbarui status alat sesuai aturan aplikasi.

### 2. Peminjam / Mahasiswa

- **Katalog Inventaris Lintas Organisasi**  
  Melihat daftar alat dari berbagai organisasi kampus beserta informasi ketersediaannya.

- **Pencarian dan Filter Alat**  
  Mencari alat berdasarkan nama atau kategori menggunakan Alpine.js.

- **Pengajuan Peminjaman**  
  Mengajukan peminjaman melalui modal dengan mengisi keperluan kegiatan, tanggal pinjam, dan tanggal pengembalian.

- **Pembatalan Pengajuan**  
  Membatalkan pengajuan yang masih berstatus `pending` dengan menyertakan alasan pembatalan.

- **Integrasi WhatsApp**  
  Menghubungi pengelola inventaris melalui tautan WhatsApp dengan pesan yang telah disiapkan secara otomatis.

---

## 🛠️ Teknologi yang Digunakan

| Komponen | Teknologi |
|---|---|
| Backend Framework | Laravel 11 |
| Bahasa Pemrograman Backend | PHP 8.2+ |
| Arsitektur Aplikasi | Model-View-Controller (MVC) |
| Database | MySQL |
| Template Engine | Laravel Blade |
| CSS Framework | Tailwind CSS |
| JavaScript Interactivity | Alpine.js |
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

PinjamAlat menggunakan tiga tabel utama yang saling terhubung melalui relasi database dan Eloquent ORM.

### Diagram Relasi Tabel

```text
┌──────────────────┐
│      users       │
├──────────────────┤
│ id (PK)          │
│ name             │
│ email            │
│ role             │
│ nama_ukm         │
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
│ status           │
│ timestamps       │
└────────┬─────────┘
         │
         │ 1:N
         ▼
┌──────────────────┐
│   peminjamans    │
├──────────────────┤
│ id (PK)          │
│ user_id (FK)     │
│ alat_id (FK)     │
│ alasan_pinjam    │
│ tgl_pinjam       │
│ tgl_kembali      │
│ status           │
│ catatan_penolakan│
│ timestamps       │
└──────────────────┘
```

**Keterangan relasi:**

- `users` ke `alats`: satu pengguna pengelola dapat memiliki banyak data alat.
- `alats` ke `peminjamans`: satu alat dapat memiliki banyak catatan transaksi peminjaman sepanjang waktu.
- `users` ke `peminjamans`: pengguna dapat mengajukan beberapa transaksi peminjaman.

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

- PHP 8.2 atau versi yang kompatibel dengan proyek.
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
```

Buat database bernama `db_pinjamalat` melalui phpMyAdmin atau MySQL sebelum menjalankan migration.

### 4. Generate Application Key

```bash
php artisan key:generate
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

- **Role-Based Authorization:** membedakan hak akses admin dan peminjam.
- **Data Scoping:** membatasi pengelolaan inventaris berdasarkan organisasi yang menjadi tanggung jawab admin.
- **Validasi Input:** memastikan data pengajuan dan inventaris sesuai aturan aplikasi.
- **Kontrol Status Transaksi:** membatasi perubahan status sesuai alur peminjaman.

Implementasi keamanan harus tetap diverifikasi melalui middleware, policy, controller, dan validasi pada kode aplikasi.

---

## 🔮 Roadmap Pengembangan

- [x] Manajemen inventaris (CRUD).
- [x] Pembatasan akses inventaris berdasarkan organisasi.
- [x] Pengajuan dan persetujuan peminjaman.
- [x] Penolakan pengajuan dengan catatan.
- [x] Pembatalan pengajuan oleh peminjam.
- [x] Integrasi komunikasi melalui WhatsApp.
- [ ] **Integrasi Google Gemini API:** asisten AI untuk membantu pencarian alat menggunakan bahasa alami.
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
