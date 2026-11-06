# Sistem Informasi Pelacakan & Verifikasi Pengambilan Akte Cerai (SIP-Akte)
### Pengadilan Agama Sumber Kelas 1A

Aplikasi berbasis web responsif untuk pengelolaan, pelacakan lokasi fisik rak arsip, pratinjau digital, dan verifikasi penyerahan Akte Cerai kepada warga pencari keadilan di Pengadilan Agama Sumber.

---

## 🚀 Fitur Utama Sesuai Dokumen PRD

1. **Omni-Search Instan (Pencarian Global Terindeks):**
   - Pencarian instan berdasarkan Nama Suami/Istri, Nomor Perkara, Nomor Akte Cerai, NIK, atau Penunjuk Lokasi Rak.
   - Database MySQL dioptimasi dengan indexing pada kolom-kolom vital untuk memastikan pencarian data puluhan ribu arsip selesai dalam hitungan milidetik.
   - Filter cepat berdasarkan Tahun Perkara, Jenis Perkara (*Cerai Gugat* / *Cerai Talak*), dan Status (*Tersedia* / *Sudah Diambil*).

2. **Penunjuk Lokasi Rak Fisik:**
   - Menampilkan penunjuk lokasi fisik secara menonjol (**Nomor Rak**, **Tingkat Baris**, **Nomor Box / Odner**) sehingga petugas loket dapat langsung mengambil fisik dokumen secara akurat tanpa mencari manual.

3. **Pratinjau PDF Dokumen (*Inline Viewer*):**
   - Pratinjau digital dokumen akte cerai langsung di halaman web tanpa memicu unduhan otomatis ke perangkat petugas.

4. **Verifikasi Penyerahan & Integrasi Kamera (*Webcam / Mobile*):**
   - Validasi ketat NIK pengambil tepat 16 digit angka.
   - Fitur jepretan kamera langsung (*Webcam*) di PC/Laptop dengan preview instan dan opsi foto ulang.
   - Dukungan unggah foto/galeri dan kamera HP jika dibuka di tablet / smartphone.
   - Unggah foto berkas identitas pendukung (KTP / Surat Kuasa).

5. **Kompresi Gambar Otomatis (&le; 2 MB):**
   - Pemrosesan gambar di backend menggunakan `intervention/image` dengan penskalaan resolusi proporsional dan kompresi adaptif untuk menjamin ukuran setiap file foto yang diunggah selalu &le; 2 MB.

6. **Impor Data Massal Excel/CSV (Migrasi Data Lama):**
   - Impor ribuan baris data arsip dengan performa tinggi menggunakan `maatwebsite/excel` (chunk reading dan batch inserts 500 baris).
   - Tombol unduh Template Excel resmi untuk kemudahan persiapan data.

7. **Manajemen Arsip Mandiri (CRUD):**
   - Tambah, ubah, hapus arsip secara mandiri satu per satu disertai unggah berkas PDF.

8. **Cetak Berita Acara & Tanda Terima Resmi:**
   - Tanda terima resmi penyerahan Akte Cerai berformat A4 siap cetak dengan kop resmi PA Sumber, dokumentasi foto wajah pengambil terlampir, dan kolom tanda tangan petugas & penerima.

---

## 🔐 Hak Akses & Kredensial Bawaan (Single Role)

Sistem menggunakan arsitektur peran tunggal (*Single Role*) untuk **Petugas Loket Arsip**:

* **Email:** `petugas@pasumber.go.id`
* **Kata Sandi:** `password`
* **Nama:** Bambang Hidayat, S.H. (Petugas Loket Arsip)

---

## 🛠️ Tech Stack & Konfigurasi

* **Framework:** Laravel 12 (PHP 8.2+)
* **Database:** MySQL 8.0 (`arsip_akte_sumber`)
* **Frontend:** Tailwind CSS v4 + Alpine.js + Vite
* **Library Eksternal:**
  * `maatwebsite/excel` (Impor & Ekspor Excel/CSV)
  * `intervention/image` (Kompresi & Optimasi Foto)

---

## 💻 Panduan Menjalankan Aplikasi

1. **Jalankan Laragon / MySQL Service** (Port 3306).
2. **Setup File Environment (.env):**
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=arsip_akte_sumber
   DB_USERNAME=root
   DB_PASSWORD=
   ```
3. **Migrasi & Seeder Database:**
   ```bash
   php artisan migrate --seed
   ```
4. **Hubungkan Storage Publik:**
   ```bash
   php artisan storage:link
   ```
5. **Kompilasi Aset Frontend:**
   ```bash
   npm run build
   ```
6. **Jalankan Server Lokal:**
   ```bash
   php artisan serve
   ```
   Buka di peramban: `http://localhost:8000`

7. **Menjalankan Pengujian Otomatis (Automated Tests):**
   ```bash
   php artisan test
   ```
