# Laporan Alur Kerja Operasional & Arsitektur Sistem
## Sistem Informasi Pelacakan & Verifikasi Pengambilan Akte Cerai
**Pengadilan Agama Sumber Kelas 1A**

---

> **Catatan Penting:**
> Dokumen ini memuat dokumentasi alur kerja menyeluruh (*end-to-end workflow*), diagram proses bisnis (*Mermaid Flowchart*, *Sequence Diagram*, dan *State Diagram*), pemetaan antarmuka 4 menu utama, serta spesifikasi teknis penyerahan fisik blanko Akte Cerai di Meja III Pengadilan Agama Sumber.

---

## 1. Ringkasan Eksekutif & Karakteristik Sistem

* **Nama Sistem:** Sistem Informasi Pelacakan & Verifikasi Pengambilan Akte Cerai
* **Satuan Kerja:** Meja III / Loket Layanan Akta & Bagian Pengelolaan Arsip Perkara PA Sumber Kelas 1A
* **Tech Stack:** Laravel (PHP 8.2+), MySQL 8.0 (Port 3307 pada Laragon), Tailwind CSS & Stitch Theme Engine
* **Library Utama:** `intervention/image` (Kompresi foto <= 2 MB), `maatwebsite/excel` (Migrasi data massal register perkara)
* **Hak Akses:** *Single Role System* (Khusus Petugas Loket Arsip: `petugas` / `petugas123`)

---

## 2. Diagram Alir Sistem (System Flowcharts)

### A. Diagram Alur Operasional Layanan (Service Workflow)

```mermaid
flowchart TD
    subgraph F1["Fase 1: Inisiasi & Migrasi Arsip"]
        A1["Petugas / Arsiparis"] -->|1a. Upload File Excel Massal| A2["Menu 2: Impor Data Arsip"]
        A1 -->|1b. Tambah Satuan Perkara Baru| A3["Menu 2: Form Input Mandiri"]
        A2 & A3 -->|Validasi & Catat Koordinat Rak / Baris / Boks| A4[("Tabel Database: arsip_akte")]
    end

    subgraph F2["Fase 2: Kedatangan Pemohon di Meja III"]
        B1["Pemohon Tiba di Loket Meja III<br/>(Prinsipal / Advokat / Kuasa)"] -->|Sebutkan Nama / No. Perkara / KTP| B2["Petugas Membuka Sistem"]
        B2 -->|Input Kata Kunci pada Omni-Search| B3["Menu 1: Dashboard / Menu 2: Pencarian"]
        B3 -->|Query Cepat < 3 Detik dengan Indexing| B4{"Cek Status Arsip"}
    end

    subgraph F3["Fase 3: Validasi Berkas & Pengambilan Fisik"]
        B4 -->|"Status: Sudah Diambil"| C1["Tampilkan Info Pengambil Sebelumnya<br/>& Tombol Cetak Salinan Tanda Terima"]
        B4 -->|"Status: Tersedia"| C2["Sistem Tampilkan Lokasi Rak Fisik<br/>Contoh: RAK-B2, Baris-03, Boks-08"]
        C2 -->|Periksa Salinan Digital PDF| C3["Menu 3: Detail Berkas / Preview PDF"]
        C3 -->|Petugas Menuju Ruang Lemari Arsip| C4["Ambil Blanko Fisik Akte Cerai Asli"]
    end

    subgraph F4["Fase 4: Verifikasi & Serah Terima"]
        C4 -->|Klik Tombol 'Proses Pengambilan'| D1["Menu 4: Verifikasi Pengambilan"]
        D1 -->|Input Data Verifikasi| D2["1. Pilih Kapasitas: Prinsipal / Kuasa<br/>2. Input NIK Pengambil (Wajib 16 Digit)<br/>3. Tangkap Foto Wajah via Webcam / Kamera HP<br/>4. Unggah Foto KTP-el / Surat Kuasa"]
        D2 -->|Petugas Klik 'Simpan & Selesaikan'| D3["Validasi & Kirim ke Backend Laravel"]
    end

    subgraph F5["Fase 5: Eksekusi Backend & Bukti Sah"]
        D3 --> E1["Intervention Image Optimizer<br/>(Kompresi Wajah & Berkas <= 2 MB)"]
        E1 --> E2["Ubah Status Dokumen Menjadi 'Sudah Diambil'"]
        E2 --> E3["Catat Log Timestamp & Petugas Penyerah"]
        E3 --> E4["Buka Cetak Otomatis Tanda Terima Resmi A4<br/>(Berita Acara Penyerahan Meja III)"]
    end

    subgraph F6["Fase 6: Monitoring & Laporan Realtime"]
        E4 --> M1["Menu 1: Dashboard Terupdate Otomatis"]
        M1 --> M2["Grafik Tren Layanan & Metrik Bertambah"]
        M1 --> M3["Tercatat di Tabel Riwayat Penyerahan Terkini"]
    end

    A4 -.-> B4
```

---

### B. Diagram Interaksi & Transaksi (Sequence Diagram)

```mermaid
sequenceDiagram
    autonumber
    actor W as Pemohon / Kuasa
    actor P as Petugas Meja III
    participant UI as Browser / Antarmuka Stitch
    participant BE as Laravel Controller & Service
    participant DB as MySQL Database
    participant V as Vault Lemari Arsip Fisik

    W->>P: Datang & menyerahkan KTP / Surat Kuasa
    P->>UI: Ketik No. Perkara / Nama di Omni-Search
    UI->>BE: GET /arsip?q={keyword}
    BE->>DB: Query tabel arsip_akte (Indexed Search)
    DB-->>BE: Return data berkas & lokasi fisik
    BE-->>UI: Render hasil pencarian & Lokasi Rak

    P->>UI: Buka Menu 3 (Detail Berkas / PDF Preview)
    UI-->>P: Pratinjau PDF akta cerai tanpa download

    P->>V: Petugas mengambil blanko akta fisik di rak/boks
    V-->>P: Blanko fisik akta cerai diambil

    P->>UI: Klik 'Proses Pengambilan' (Menu 4)
    P->>UI: Isi NIK 16 digit & pilih kapasitas
    P->>UI: Tangkap foto wajah via Webcam / Kamera HP
    P->>UI: Unggah foto KTP-el & Surat Kuasa
    P->>UI: Klik 'Simpan & Selesaikan Pengambilan'

    UI->>BE: POST /verifikasi-pengambilan
    BE->>BE: Intervention Image kompresi foto (<= 2MB)
    BE->>DB: Update status 'Sudah Diambil'
    BE->>DB: Insert tabel pengambilan_akte (audit log)
    DB-->>BE: Transaksi berhasil disimpan
    BE-->>UI: Redirect ke Lembar Tanda Terima A4

    UI->>P: Tampilan cetak Berita Acara A4 siap print
    P->>W: Serahkan blanko akta fisik & Tanda Terima
```

---

### C. Diagram Siklus Hidup Dokumen (State Machine Diagram)

```mermaid
stateDiagram-v2
    [*] --> BelumTerdaftar: Blanko Akte Terbit di Panitera Muda Hukum
    
    BelumTerdaftar --> Tersedia: Input Mandiri / Impor Excel Massal
    note right of Tersedia
        Status: "Tersedia"
        Lokasi Rak, Baris, dan Boks tercatat di sistem.
        Dokumen PDF tersimpan dan siap dipratinjau.
    end note

    Tersedia --> DalamVerifikasi: Pemohon datang & Petugas klik "Proses Pengambilan"
    note right of DalamVerifikasi
        Petugas mencocokkan data para pihak.
        Input NIK 16 digit & ambil foto wajah pemohon.
    end note

    DalamVerifikasi --> Tersedia: Pembatalan transaksi loket
    DalamVerifikasi --> SudahDiambil: Submit Verifikasi Berhasil
    note right of SudahDiambil
        Status: "Sudah Diambil"
        Foto terkompresi otomatis <= 2 MB.
        Terkunci dari penyerahan ganda.
        Tercatat permanen di Berita Acara & Riwayat Dashboard.
    end note

    SudahDiambil --> [*]
```

---

## 3. Rincian 6 Fase Operasional Lapangan

### Fase 1: Inisiasi Data & Manajemen Fisik Arsip
1. **Migrasi Data Lama (Bulk Import):**
   - Mendukung pembacaan berkas Excel/CSV format `.xlsx` / `.csv` dengan kapasitas ribuan baris data perkara lama.
   - Menggunakan chunking batch per 500 baris untuk efisiensi CPU dan RAM server.
2. **Input Mandiri (CRUD):**
   - Petugas loket dapat menambah akte cerai baru setiap hari, memperbarui status, atau menghapus data arsip yang salah input.
3. **Pencatatan Fisik:**
   - Setiap berkas wajib memuat kode lokasi fisik: `Nomor Rak`, `Nomor Baris`, dan `Nomor Boks` agar petugas arsip tidak membuang waktu saat mencari fisik akte.

### Fase 2: Kedatangan Pemohon di Meja III
1. Warga/pemohon datang ke loket Meja III Pengadilan Agama Sumber membawa KTP asli dan/atau Surat Kuasa Khusus.
2. Petugas mengaktifkan **Omni-Search Bar** yang berada di *Menu 1: Dashboard* atau *Menu 2: Pencarian & Arsip*.
3. Sistem secara instan mencocokkan kata kunci multi-parameter:
   - Nomor Perkara (contoh: `1425/Pdt.G/2024/PA.Sbr`)
   - Nomor Seri Blanko Akte Cerai (contoh: `0842/AC/2024/PA.Sbr`)
   - Nama Pihak Suami atau Pihak Istri
   - Nomor Induk Kependudukan (NIK)
   - Tahun Perkara / Putusan

### Fase 3: Validasi Ketersediaan & Penelusuran Fisik
1. **Pengecekan Status Sistem:**
   - **Tersedia (Badge Hijau):** Dokumen fisik masih ada di lemari arsip. Sistem menampilkan kode koordinat rak fisik (contoh: `RAK-B2 / BARIS-03 / BOKS-08`).
   - **Sudah Diambil (Badge Abu-abu):** Sistem mengunci tombol serah terima agar tidak terjadi penyerahan ganda, serta menampilkan riwayat siapa yang mengambil sebelumnya.
2. **Pratinjau PDF (PDF Inline Viewer):**
   - Petugas mengklik tombol pratinjau untuk melihat salinan digital PDF akta cerai langsung di dalam browser tanpa harus mengunduh file ke harddisk komputer.
3. **Pengambilan Fisik:**
   - Petugas berjalan ke ruang arsip (*vault*) dan mengambil blanko asli sesuai kode rak dan nomor boks yang tertera.

### Fase 4: Verifikasi & Serah Terima (Menu 4)
1. Petugas mengklik tombol **"Proses Pengambilan"** pada berkas yang dituju.
2. Sistem menampilkan formulir serah terima terintegrasi:
   - **Kapasitas Pengambil:** Memilih apakah diambil langsung oleh Prinsipal (Suami/Istri), Kuasa Hukum (Advokat), atau Keluarga Penerima Kuasa.
   - **Nama Pengambil:** Nama lengkap pihak yang hadir di loket.
   - **NIK Pengambil:** Validasi ketat tepat 16 digit angka.
   - **Foto Wajah Pengambil:**
     - *Pada PC/Laptop:* Tombol interaktif langsung menyalakan **Webcam**, menampilkan video langsung, dan menangkap gambar secara real-time.
     - *Pada Smartphone/Tablet:* Membuka kamera bawaan smartphone untuk memotret wajah pemohon di loket.
   - **Foto Bukti Berkas:** Mengunggah foto KTP-el asli pemohon dan foto Surat Kuasa (jika dikuasakan).

### Fase 5: Eksekusi Backend & Bukti Sah
1. **Optimasi Media Otomatis (`Intervention Image`):**
   - Backend memproses foto wajah dan berkas secara otomatis: mengubah resolusi ke ukuran optimal dan menerapkan kompresi bertahap sehingga ukuran akhir selalu **<= 2 MB**.
2. **Pembaruan Status Database:**
   - Status akte cerai berubah menjadi **"Sudah Diambil"**.
   - Sistem mencatat waktu presisi penyerahan (*timestamp*) serta akun petugas yang bertugas melayani.
3. **Penerbitan Tanda Terima Resmi A4:**
   - Sistem membuka lembar **Berita Acara Penyerahan & Tanda Terima Dokumen** berformat A4 resmi Pengadilan Agama Sumber yang siap langsung dicetak (*print-ready*).

### Fase 6: Monitoring & Audit Trail
1. Dashboard utama secara real-time memperbarui grafik tren harian/mingguan dan kartu statistik:
   - Total Arsip Terdaftar
   - Sisa Akta Siap Diambil
   - Total Akta Diserahkan Bulan Ini
2. Setiap transaksi serah terima tercatat pada tabel *Riwayat Penyerahan Dokumen Terkini* dan dapat ditinjau ulang sewaktu-waktu melalui tombol modal rincian.

---

## 4. Pemetaan 4 Menu Utama Aplikasi (Stitch UI Engine)

| No | Menu Utama | Rute URL | Tampilan & Fitur Operasional |
|:--:|:---|:---|:---|
| **1** | **Dashboard** | `/dashboard` | Menampilkan metrik utama arsip, grafik tren penyerahan dokumen, kartu panduan SOP layanan loket, serta tabel 5 serah terima fisik terbaru dilengkapi modal rincian berita acara interaktif. |
| **2** | **Pencarian & Arsip** | `/arsip` | Halaman inventaris berkas: *Omni-Search Bar* instan, filter tahun/status/posisi rak, tombol tambah arsip mandiri (CRUD), modal impor Excel massal, serta tombol unduh template register. |
| **3** | **Detail Berkas** | `/detail-berkas/{id}` | Dossier lengkap perkara: *Kartu 01 (Ringkasan Perkara)*, *Kartu 02 (Data Para Pihak)*, *Kartu 03 (Lokasi Fisik Ruang Arsip)*, *PDF Inline Viewer*, serta *Kartu 04 (Riwayat Status Penyerahan)*. |
| **4** | **Verifikasi Pengambilan** | `/verifikasi-pengambilan/{id}` | Formulir serah terima resmi: pemilihan kapasitas pemohon, validasi NIK 16 digit, tangkapan foto wajah langsung via Webcam/Kamera HP, upload foto KTP-el, dan cetak Tanda Terima A4. |

---

## 5. Ringkasan Kredensial & Akses Server

* **URL Aplikasi:** `http://127.0.0.1:8000`
* **Port MySQL Laragon:** `3307` (Database: `arsip_akte_sumber`)
* **Akun Petugas Meja III:**
  * **Username:** `petugas`
  * **Email Alternatif:** `petugas@pasumber.go.id`
  * **Password:** `petugas123`

---
*Laporan ini disusun secara resmi untuk operasional Meja III Pengadilan Agama Sumber Kelas 1A.*
