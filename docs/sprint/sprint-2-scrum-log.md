# Tugas Mandiri 9: Sprint Planning & Daily Stand-up Log — Sprint 2

| Identitas | Keterangan |
| :--- | :--- |
| **Nama** | Diky Ardiyansyah |
| **NIM** | 230511021 |
| **Kelas** | TI23A |
| **Peran** | Scrum Master |
| **Mata Kuliah** | Proyek PL / Capstone Project (TIF-731) |
| **Judul Proyek** | Digitalisasi Layanan Pengambilan dan Verifikasi Akte Cerai Pada Pengadilan Agama Sumber |
| **Repositori GitHub** | https://github.com/frze1/arsip-akte |

---

## Bagian A — Sprint Planning Sheet

| Komponen | Isi |
| :--- | :--- |
| **Nama Proyek** | Digitalisasi Layanan Pengambilan dan Verifikasi Akte Cerai Pada Pengadilan Agama Sumber |
| **Tim** | • **Diky Ardiyansyah** (Scrum Master)<br>• **Naufal Havied Fernando** (Product Owner)<br>• **Yogi Saputra** (Developer)<br>• **Al Farizie** (Developer) |
| **Sprint ke-** | 2 |
| **Periode Sprint** | 10–23 Desember 2026 |
| **Sprint Goal** | Menyelesaikan implementasi 4 menu utama (Dashboard, Pencarian & Arsip, Detail Berkas, Verifikasi Pengambilan), menstabilkan fitur foto webcam saat verifikasi pengambilan akte, serta menyelaraskan desain UI di Figma dan dokumentasi alur sistem. |
| **Kapasitas Anggota** | Total kapasitas tim ±96 jam efektif selama 2 minggu (4 anggota × ±12 jam/minggu, sudah dikurangi jadwal kuliah, praktikum, dan rapat koordinasi):<br>• Diky Ardiyansyah (Scrum Master): ~20 jam (fasilitasi Scrum, monitoring, desain UI Figma)<br>• Naufal Havied Fernando (Product Owner): ~20 jam (validasi kebutuhan, review backlog, UAT)<br>• Yogi Saputra (Developer): ~28 jam (implementasi fitur backend/frontend & testing)<br>• Al Farizie (Developer): ~28 jam (pengembangan komponen UI, fitur webcam, & testing) |
| **Sprint Backlog** | 1. Implementasi & finalisasi 4 menu navigasi utama (Dashboard, Pencarian & Arsip, Detail Berkas, Verifikasi Pengambilan).<br>2. Perbaikan error kamera/webcam pada fitur foto verifikasi pengambilan akte.<br>3. Pembaruan desain UI di Figma (perubahan palet warna dari coklat menjadi hijau) sebagai acuan implementasi.<br>4. Penyusunan dokumentasi alur sistem (flowmap) dan operasional.<br>5. Pengujian otomatis (`php artisan test`) dan verifikasi alur pengambilan akte. |
| **Task Individu Saya (Scrum Master)** | 1. Memandu rapat Sprint Planning Sprint 2 (menetapkan Sprint Goal, kapasitas, backlog, dan DoD).<br>2. Memandu Daily Stand-up minimal 3 kali selama Sprint 2 dan memantau progres pada Scrum Board & Git.<br>3. Mencatat, memantau, dan membantu eskalasi tindak lanjut hambatan di Impediment Log (error kamera webcam & perubahan warna UI).<br>4. Membantu perancangan serta revisi desain UI di Figma (transisi tema warna dari coklat ke hijau).<br>5. Menyusun dokumen Sprint Planning & Daily Stand-up Log dan mengunggahnya melalui Git (branch & Pull Request). |
| **Estimasi** | • Memandu Sprint Planning & penyusunan Sprint Sheet: 3 jam (2 SP)<br>• Fasilitasi Daily Stand-up & monitoring progres/Git: 5 jam (3 SP)<br>• Pengelolaan Impediment Log & koordinasi tindak lanjut: 4 jam (2 SP)<br>• Bantu desain & revisi palet warna UI di Figma (coklat → hijau): 5 jam (3 SP)<br>• Dokumentasi Sprint 2 & pembuatan Pull Request di GitHub: 3 jam (2 SP)<br>**Total Estimasi Individu:** 20 jam (12 Story Points) |
| **Dependensi** | • Finalisasi palet warna hijau pada desain Figma menjadi acuan bagi Developer sebelum mengubah stylesheet aplikasi.<br>• Ketersediaan perangkat webcam dan izin akses kamera browser untuk menguji perbaikan fitur foto verifikasi pengambilan akte.<br>• Sinkronisasi commit dan branch pada repositori GitHub (`frze1/arsip-akte`). |
| **Risiko** | • Perubahan warna UI di Figma dari coklat ke hijau berisiko tertunda implementasinya ke kode jika fokus tim terserap pada bug fungsional.<br>• Error kamera webcam saat verifikasi pengambilan akte dapat menghambat alur utama pengujian.<br>• Bentrok jadwal kuliah/tugas akhir semester anggota tim dapat mengurangi jam efektif harian. |
| **Definition of Done (DoD)** | • Kode atau dokumen telah di-commit ke branch fitur dengan pesan yang jelas.<br>• Diajukan melalui Pull Request dan direview oleh rekan tim sebelum merge ke `main`.<br>• Fitur fungsional lulus pengujian otomatis (`php artisan test`) serta verifikasi manual.<br>• Hambatan kritis tercatat dan memiliki tindak lanjut yang jelas pada Impediment Log.<br>• Dokumentasi proyek (README, flowmap, dan log Sprint 2) diperbarui. |

---

## Bagian B — Daily Stand-up Log

| Hari / Tanggal | Kemarin | Hari Ini | Hambatan | Tindak Lanjut | Bukti Git |
| :--- | :--- | :--- | :--- | :--- | :--- |
| **Hari 1**<br>Jumat, 11 Desember 2026 | Memandu Sprint Planning Sprint 2, menyepakati Sprint Goal, dan memantau inisialisasi 4 menu navigasi oleh tim Developer. | Memandu Daily Stand-up hari pertama, memeriksa progres integrasi UI awal, dan mulai membantu penyesuaian desain UI di Figma. | Ditemukan kebutuhan perubahan palet warna UI (dari coklat di tampilan awal menjadi hijau di Figma) serta laporan awal kendala akses kamera webcam saat verifikasi pengambilan. | Mencatat kedua kendala ke Impediment Log, menyepakati revisi warna dikerjakan di Figma terlebih dahulu sambil Developer fokus pada stabilitas alur verifikasi. | Referensi commit tim: `7b1a0d2` (implementasi 4 menu navigasi) |
| **Hari 2**<br>Selasa, 15 Desember 2026 | Menyelesaikan penyesuaian warna hijau pada desain UI di Figma dan memantau penyelesaian modal detail serta interaksi verifikasi. | Memandu Daily Stand-up, mengecek progres perbaikan error kamera webcam bersama Developer, dan memantau dokumentasi alur sistem. | Fitur foto webcam pada halaman verifikasi pengambilan akte masih mengalami error saat pengambilan gambar; perubahan warna hijau di Figma belum sempat diimplementasikan ke kode. | Menjadwalkan sesi debugging khusus untuk fitur kamera bersama Yogi & Al Farizie, serta menandai implementasi warna hijau sebagai task lanjutan setelah kamera stabil. | Referensi commit tim: `9de3857` (dashboard detail modal & verifikasi), `a56c2bf` (dokumentasi flowmap) |
| **Hari 3**<br>Sabtu, 19 Desember 2026 | Memantau proses debugging fitur foto webcam dan memastikan dokumentasi flowmap sistem telah masuk ke repositori. | Memandu Daily Stand-up, memverifikasi hasil perbaikan fitur kamera webcam, serta memeriksa kesiapan implementasi warna hijau dari Figma. | Error kamera webcam sudah berhasil diperbaiki, namun perubahan warna dari coklat ke hijau yang sudah selesai di Figma masih belum diimplementasikan penuh di tampilan aplikasi. | Memperbarui status hambatan kamera menjadi *Resolved* di Impediment Log dan menjadwalkan penyesuaian warna hijau bersama tim Developer. | Referensi commit tim: `5ec7b96` (perbaikan fitur kamera & penyesuaian warna awal) |
| **Hari 4**<br>Selasa, 22 Desember 2026 | Melakukan review progres Sprint 2 terhadap Sprint Goal dan memeriksa hasil pengujian sistem (`php artisan test`). | Memandu sinkronisasi akhir Sprint 2, menyusun rekap Sprint Planning, Daily Stand-up Log, Impediment Log, dan menyiapkan Pull Request dokumentasi. | Implementasi penuh warna hijau dari Figma masih menunggu penjadwalan lanjutan agar tidak mengganggu stabilitas rilis Sprint 2. | Mendokumentasikan status akhir seluruh hambatan secara transparan dan mengajukan Pull Request ke branch `main`. | Branch `docs/sprint-2-scrum-log` |
