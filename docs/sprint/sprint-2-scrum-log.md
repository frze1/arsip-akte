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

---

## Bagian C — Impediment Log

| Hambatan | Dampak | Pemilik Tindak Lanjut | Rencana Penyelesaian | Status |
| :--- | :--- | :--- | :--- | :--- |
| **Error kamera / webcam pada fitur foto verifikasi pengambilan akte** | Proses pengambilan foto bukti pada halaman verifikasi pengambilan akte tidak berjalan semestinya sehingga menguji alur verifikasi menjadi terhambat. | Yogi Saputra & Al Farizie (Developer), dipantau oleh Diky Ardiyansyah (Scrum Master) | Melakukan debugging integrasi akses webcam browser dan penanganan capture foto pada form verifikasi pengambilan, lalu menguji ulang alur verifikasi. | **Resolved (Done)** — Diperbaiki pada commit `5ec7b96` |
| **Perubahan warna UI (tampilan masih coklat, di Figma sudah hijau tetapi belum diimplementasikan)** | Tampilan antarmuka aplikasi saat ini masih menggunakan nuansa coklat lama dan belum selaras dengan pembaruan desain berwarna hijau di Figma. | Diky Ardiyansyah (desain Figma) & Tim Developer (implementasi CSS/Blade) | Memfinalkan token/palet warna hijau di Figma agar siap dirujuk Developer, lalu menjadwalkan implementasi perubahan warna pada komponen Blade/CSS di iterasi berikutnya. | **In Progress / Open** — Desain hijau di Figma sudah selesai, menunggu implementasi penuh ke kode |

---

## Bagian D — Bukti Kontribusi Git

1. **Tautan Repositori GitHub:**
   https://github.com/frze1/arsip-akte
2. **Branch Kontribusi:**
   `docs/sprint-2-scrum-log` (dibuat dari `main`)
3. **Daftar Commit (Minimal 2 Commit dengan Pesan Jelas):**
   - `docs: tambah sprint planning sheet dan daily stand-up log sprint 2` — menyusun Sprint Planning Sheet (Sprint Goal, kapasitas, backlog, task individu, estimasi, dependensi, risiko, DoD) dan Daily Stand-up Log selama 4 hari pada periode 10–23 Desember 2026.
   - `docs: lengkapi impediment log, bukti git, dan refleksi aik sprint 2` — menambahkan Impediment Log (error kamera & perubahan warna UI), bukti kontribusi Git, dan Refleksi AIK Berkemajuan.
4. **Pull Request:**
   Pengajuan Pull Request dari branch `docs/sprint-2-scrum-log` ke branch `main` pada repositori `frze1/arsip-akte`.
5. **Ringkasan Kontribusi Individu (Scrum Master):**
   Sebagai Scrum Master, kontribusi saya berfokus pada fasilitasi proses Scrum selama Sprint 2: memandu Sprint Planning dan Daily Stand-up, memantau progres tim pada Scrum Board dan riwayat commit Git, mencatat serta mengawal penyelesaian hambatan (*error* kamera webcam dan perubahan warna UI), membantu penyesuaian desain antarmuka berwarna hijau di Figma, serta menyusun dan mengunggah dokumentasi Sprint 2 ini melalui Git workflow (branch, commit bertahap, dan Pull Request).

---

## Bagian E — Refleksi AIK Berkemajuan

Dalam peran sebagai Scrum Master pada Sprint 2, saya menerapkan nilai **Sidiq & Amanah** dengan melaporkan progres tim dan kontribusi pribadi secara jujur sesuai fakta. Saya tidak mengklaim pekerjaan pemrograman milik Developer, melainkan mencatat kontribusi nyata berupa fasilitasi Sprint Planning, Daily Stand-up, pemantauan Git, serta bantuan desain UI di Figma. Ketika perubahan warna hijau di Figma belum terimplementasi penuh ke kode, kondisi tersebut juga saya laporkan apa adanya tanpa melebih-lebihkan.

Nilai **Tabligh & Fathonah** saya wujudkan dengan menyampaikan setiap hambatan secara terbuka dan terstruktur saat Daily Stand-up, khususnya terkait *error* kamera webcam pada verifikasi pengambilan akte dan rencana perubahan warna antarmuka. Bersama tim, kami memilah prioritas secara cermat dengan menuntaskan perbaikan kamera terlebih dahulu agar alur utama tetap berjalan, sambil menyiapkan panduan desain hijau di Figma.

Melalui nilai **Al-Ma’un**, kami memastikan sistem digitalisasi arsip dan verifikasi akte cerai ini benar-benar membantu petugas Pengadilan Agama Sumber mempercepat pencarian berkas dan meningkatkan ketertiban layanan bagi masyarakat. Sementara itu, nilai **Tajdid** diterapkan dengan memanfaatkan Figma untuk pembaruan desain UI serta GitHub (branch, commit, dan Pull Request) untuk menjaga transparansi kolaborasi tim.
