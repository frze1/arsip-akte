# Flowmap Sistem SIP-AKTA (Sistem Informasi Pelayanan & Arsip Akta Cerai)

Dokumen ini menggambarkan alur bisnis utama pada aplikasi Laravel **SIP-AKTA** mulai dari autentikasi petugas, registrasi arsip akta cerai, pencarian lokasi rak fisik, verifikasi penyerahan dengan foto wajah & KTP, hingga pencetakan Berita Acara & Tanda Terima.

```mermaid
flowchart TD
    subgraph W["Warga / Pemohon"]
        W1(["Mulai: Datang ke Loket Meja III"])
        W2["Menyerahkan Identitas / Info Perkara"]
        W3["Menerima Informasi Status Berkas"]
        W4["Melakukan Foto Wajah & Menunjukkan KTP / Surat Kuasa"]
        W5["Menerima Akta Cerai Fisik & Tanda Terima"]
        W6(["Selesai"])
    end

    subgraph P["Petugas Loket Meja III"]
        P1(["Mulai: Buka Aplikasi SIP-AKTA"])
        P2["Login Petugas (/login)"]
        P3["Input / Import Arsip Akta Cerai Baru (/arsip/create, /arsip/import)"]
        P4["Cari Arsip & Lokasi Rak Fisik (/arsip)"]
        P5["Informasikan Berkas Tidak Tersedia / Sudah Diambil"]
        P6["Ambil Berkas Fisik dari Rak & Buka Form Verifikasi"]
        P7["Input Data Pengambil, NIK 16 Digit, Foto Wajah & Foto KTP/Kuasa"]
        P8["Cetak & Serahkan Berita Acara / Tanda Terima"]
    end

    subgraph S["Sistem SIP-AKTA"]
        S1{"Autentikasi Valid?"}
        S2["Tampilkan Dashboard Statistik (/dashboard)"]
        S3["Simpan Data Arsip, Lokasi Rak & PDF (Status: Tersedia)"]
        S4["Tampilkan Hasil Pencarian & Lokasi Rak Fisik"]
        S5{"Status Berkas Tersedia?"}
        S6{"Validasi Input & Foto Lengkap?"}
        S7["Simpan Foto (ImageOptimizerService), Catat Pengambilan & Ubah Status: Sudah Diambil"]
        S8[/"Dokumen Berita Acara & Tanda Terima (/arsip/{id}/tanda-terima)"/]
    end

    %% Alur Login & Registrasi Arsip
    P1 --> P2 --> S1
    S1 -- "Tidak" --> P2
    S1 -- "Ya" --> S2
    S2 --> P3 --> S3

    %% Alur Permohonan & Pencarian
    W1 --> W2 --> P4 --> S4 --> S5
    S5 -- "Tidak / Sudah Diambil" --> P5 --> W3 --> W6
    S5 -- "Ya (Tersedia)" --> P6 --> W4 --> P7 --> S6

    %% Alur Verifikasi & Cetak Tanda Terima
    S6 -- "Tidak" --> P7
    S6 -- "Ya" --> S7 --> S8 --> P8 --> W5 --> W6
```
