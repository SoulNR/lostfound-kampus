# Lost & Found Kampus

**Digitalisasi Sistem Pengelolaan Barang Hilang dan Ditemukan di Lingkungan Kampus Berbasis Web**

Aplikasi web responsif dan Progressive Web App (PWA) untuk mempermudah pelaporan, pencarian, pengajuan klaim kepemilikan secara privat, verifikasi petugas, pencatatan serah terima, dan cetak rekapitulasi laporan barang temuan di lingkungan kampus.

---

## Identitas Proyek

- **Mata Kuliah:** Rekayasa Perangkat Lunak (RPL) — Universitas Indraprasta PGRI (UNINDRA)
- **Dosen Pengampu:** Yuli Haryanto, M.Kom.
- **Kelas / Kelompok:** S7C — Kelompok 5
- **Anggota:**
  - Soul Nurrahman (`202343500432`) — GitHub: [@SoulNR](https://github.com/SoulNR)
  - Samsil Griff Fredly (`202343500491`) — GitHub: [@samsilgriff7-svg](https://github.com/samsilgriff7-svg)

---

## Teknologi yang Digunakan

- **Backend:** Laravel 13 (PHP 8.3)
- **Database:** MySQL 8.4 (`db_lostfound`)
- **Frontend:** Blade Templates, Bootstrap 5, Bootstrap Icons, Mode Terang / Mode Gelap
- **Mobile Support:** Progressive Web App (`public/manifest.json` & `public/sw.js`)
- **Pengujian:** PHPUnit (`tests/Feature/LostFoundFlowTest.php`)

---

## Fitur Utama

### Mahasiswa
- Registrasi & Login menggunakan Email atau NPM/NIP (dilengkapi *rate limiting* `throttle:6,1`)
- Dashboard ringkasan laporan, klaim, dan barang temuan terbaru (Mode Terang & Mode Gelap)
- Lapor barang temuan lengkap dengan foto, kategori, lokasi, dan waktu temuan
- Cari & filter barang temuan berstatus `Tersedia`
- Ajukan klaim kepemilikan dengan unggah bukti privat (proteksi *race condition* `DB::transaction()` + `lockForUpdate()`, larangan mengklaim barang sendiri)
- Riwayat laporan, status klaim, dan pengelolaan profil/foto profil

### Admin / Petugas
- Dashboard statistik & antrean verifikasi
- Verifikasi laporan barang temuan (setujui menjadi `Tersedia` atau tolak)
- Verifikasi klaim kepemilikan & akses berkas bukti privat (terlindungi otorisasi IDOR HTTP `403`)
- Pencatatan serah terima barang hingga status `Selesai` & cetak Berita Acara
- Kelola Data Master (kategori & pengguna)
- Rekapitulasi laporan barang (filter periode tanggal & status, siap cetak/simpan PDF)

---

## Instalasi Lokal

1. **Clone repository:**
   ```bash
   git clone https://github.com/SoulNR/lostfound-kampus.git
   cd lostfound-kampus
   ```

2. **Install dependensi PHP:**
   ```bash
   composer install
   ```

3. **Salin konfigurasi environment & buat application key:**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Konfigurasi database MySQL di `.env`:**
   ```env
   DB_CONNECTION=mysql
   DB_PORT=3306
   DB_DATABASE=db_lostfound
   ```

5. **Jalankan migrasi, seeder, dan storage link:**
   ```bash
   php artisan migrate --seed
   php artisan storage:link
   ```

6. **Jalankan server pengembangan:**
   ```bash
   php artisan serve
   ```
   Akses aplikasi di `http://127.0.0.1:8000`.

---

## Pengujian Otomatis

```bash
php artisan test --filter LostFoundFlowTest
```

Hasil pengujian memverifikasi alur lengkap pelaporan → verifikasi laporan → pencarian → pengajuan klaim → verifikasi klaim → serah terima, proteksi akses silang *role* (HTTP `403`), larangan mengklaim barang sendiri, serta proteksi IDOR pada rute `/klaim/{id}/bukti`.
