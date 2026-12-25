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
| **Periode Sprint** | 10–23 Desember 2026 *(penyelesaian perbaikan kamera, dokumentasi, dan PR berlanjut hingga 25–26 Desember 2026)* |
| **Sprint Goal** | Menindaklanjuti perbaikan fitur foto kamera/webcam saat verifikasi pengambilan akte, menyelaraskan desain UI di Figma (perubahan warna coklat ke hijau), melengkapi dokumentasi flowmap sistem, serta memverifikasi kelayakan aplikasi melalui migrasi dan pengujian otomatis. |
| **Kapasitas Anggota** | Total kapasitas tim ±64 jam efektif selama Sprint 2 (disesuaikan dengan jadwal kuliah dan tugas akhir semester):<br>• Diky Ardiyansyah (Scrum Master): ~12 jam (fasilitasi Scrum, monitoring progres, bantuan desain UI di Figma, dokumentasi Sprint 2)<br>• Naufal Havied Fernando (Product Owner): ~12 jam (koordinasi kebutuhan & review hasil)<br>• Yogi Saputra (Developer): ~20 jam (pengembangan & pengujian fitur)<br>• Al Farizie (Developer): ~20 jam (perbaikan fitur kamera, penyesuaian warna tampilan, & flowmap) |
| **Sprint Backlog** | 1. Perbaikan error kamera/webcam pada fitur foto verifikasi pengambilan akte.<br>2. Pembaruan desain UI di Figma (perubahan palet warna dari coklat ke hijau) dan penyesuaian tampilan pada view Blade.<br>3. Penyusunan dokumentasi flowmap sistem (`docs/flowmap-sistem.md`, `.drawio`).<br>4. Verifikasi instalasi lokal (`migrate --seed`, `npm run build`, dan pengujian PHPUnit).<br>5. Dokumentasi Sprint 2 & pengiriman melalui branch dan Pull Request. |
| **Task Individu Saya (Scrum Master)** | 1. Memandu Sprint Planning dan menyinkronkan target Sprint 2 bersama tim.<br>2. Memandu Daily Stand-up dan memantau progres serta riwayat commit pada repositori `frze1/arsip-akte`.<br>3. Mencatat dan memantau hambatan di Impediment Log (error kamera webcam & perubahan warna UI).<br>4. Membantu penyesuaian desain UI di Figma (perubahan warna dari coklat ke hijau).<br>5. Melakukan verifikasi setup lokal (`migrate --seed` & pengujian) serta menyusun dokumen Sprint 2 Log dan mengirimkannya melalui Git branch & Pull Request. |
| **Estimasi** | • Memandu Sprint Planning & sinkronisasi tim: 2 jam (1 SP)<br>• Daily Stand-up, monitoring Git, & pengelolaan Impediment Log: 3 jam (2 SP)<br>• Bantu desain & perubahan warna UI di Figma (coklat → hijau): 4 jam (3 SP)<br>• Verifikasi setup lokal, penyusunan log Sprint 2, & Git PR: 3 jam (2 SP)<br>**Total Estimasi Individu:** 12 jam (8 Story Points) |
| **Dependensi** | • Desain warna hijau di Figma sebagai acuan bagi Developer untuk penyesuaian view Blade.<br>• Ketersediaan perangkat webcam dan izin browser untuk menguji perbaikan fitur foto verifikasi.<br>• Akses kolaborator pada repositori GitHub `frze1/arsip-akte` untuk push branch dan membuka Pull Request. |
| **Risiko** | • Penyesuaian warna dari Figma ke kode berisiko belum merata di semua halaman jika belum diverifikasi bersama Developer.<br>• Error kamera webcam sempat menghambat alur verifikasi hingga akhirnya selesai diperbaiki pada 25 Desember 2026.<br>• Keterbatasan izin akses push GitHub dapat menunda pembukaan Pull Request. |
| **Definition of Done (DoD)** | • Dokumen/kode di-commit pada branch fitur (`docs/sprint-2-scrum-log`) dengan pesan commit yang jelas.<br>• Diajukan melalui Pull Request ke branch `main` untuk direview rekan tim.<br>• Setup lokal (`php artisan migrate --seed`, `npm run build`) dan pengujian PHPUnit (`php -d extension=pdo_sqlite -d extension=zip vendor/bin/phpunit` — 19 tests, 57 assertions) lulus.<br>• Seluruh catatan progres dan hambatan ditulis jujur sesuai tanggal dan bukti Git yang sebenarnya. |

---

## Bagian B — Daily Stand-up Log

| Hari / Tanggal | Kemarin | Hari Ini | Hambatan | Tindak Lanjut | Bukti Git |
| :--- | :--- | :--- | :--- | :--- | :--- |
| **Hari 1**<br>Selasa, 15 Desember 2026 | Memandu Sprint Planning Sprint 2 dan mengecek baseline kode dari hasil Sprint 1 (`432d028`–`a56c2bf` tertanggal 6 November 2026). | Memandu koordinasi awal Sprint 2, mencatat keluhan fitur kamera webcam, dan mulai membantu penyesuaian desain UI di Figma dari warna coklat ke hijau. | Fitur foto webcam saat verifikasi pengambilan akte mengalami error, dan tampilan warna aplikasi masih coklat belum selaras dengan kebutuhan desain baru. | Mencatat kedua hambatan ke Impediment Log dan menyepakati pembagian fokus: desain warna hijau dikerjakan di Figma, sementara Developer melakukan debugging kamera. | Belum ada commit baru di `main` (masih pengerjaan desain Figma & debugging lokal). |
| **Hari 2**<br>Jumat, 25 Desember 2026 | Memfinalkan perubahan warna hijau pada desain UI di Figma dan memantau progres perbaikan lokal dari tim Developer. | Memantau hasil push Developer (`Al Farizie` / `Mrvn19`) terkait perbaikan fitur kamera, penyesuaian warna tampilan, dan penambahan dokumentasi flowmap. | Perubahan warna baru disentuh di beberapa file view (`arsip/index`, `arsip/show`, `tanda_terima`); belum dipastikan apakah seluruh halaman sudah sesuai desain hijau di Figma. | Memperbarui status hambatan kamera menjadi *Resolved* sesuai tanggal commit (25 Desember 2026) dan menanyakan ke Developer sejauh mana implementasi warna hijau sudah dilakukan. | Commit `594e545` dan `5ec7b96` (`fix: penyesuaian warna tampilan dan perbaikan fitur kamera`, 25 Desember 2026). |
| **Hari 3**<br>Sabtu, 26 Desember 2026 | Meninjau ulang hasil commit `5ec7b96` (25 Desember 2026) serta menyiapkan environment lokal Laragon/MySQL. | Menjalankan verifikasi lokal (`migrate --seed`, `npm run build`, PHPUnit 19 tests lulus), menyelaraskan dokumen Sprint 2 dengan fakta Git, serta menyiapkan branch & Pull Request. | `php artisan test` langsung gagal karena `pdo_sqlite` dan `zip` belum aktif di `php.ini` (berhasil via `vendor/bin/phpunit` dengan flag `-d extension`); `git push` sempat ditolak HTTP 403 karena akun `kyyouu` belum punya akses tulis ke `frze1/arsip-akte`. | Mencatat hasil pengujian apa adanya, meminta akses kolaborator / menggunakan fork untuk push branch `docs/sprint-2-scrum-log` dan membuka Pull Request. | Branch `docs/sprint-2-scrum-log` (commit `ee82cd6`, `3d6ed12`, dan pembaruan hari ini 26 Desember 2026). |

---

## Bagian C — Impediment Log

| Hambatan | Dampak | Pemilik Tindak Lanjut | Rencana Penyelesaian | Status |
| :--- | :--- | :--- | :--- | :--- |
| **Error kamera / webcam pada fitur foto verifikasi pengambilan akte** | Pengambilan foto bukti pada proses verifikasi pengambilan akte tidak berjalan semestinya sehingga menguji alur verifikasi terhambat. | Al Farizie (`Mrvn19`) & Yogi Saputra (Developer), dipantau oleh Diky Ardiyansyah (Scrum Master) | Debugging layanan pengolahan gambar dan integrasi capture webcam pada alur verifikasi pengambilan akte. | **Resolved (Done)** — Selesai pada **25 Desember 2026** melalui commit `5ec7b96` (`app/Services/ImageOptimizerService.php` & view terkait). |
| **Perubahan warna UI (desain Figma sudah hijau, tampilan awal coklat)** | Tampilan antarhalaman berisiko tidak seragam jika penyesuaian warna hijau dari Figma belum diterapkan menyeluruh di kode Blade/CSS. | Diky Ardiyansyah (desain Figma) & Tim Developer (implementasi & konfirmasi kode) | Mengonfirmasi ke Developer cakupan perubahan warna pada commit `5ec7b96` (`arsip/index`, `arsip/show`, `tanda_terima`) dan menjadwalkan penyesuaian halaman yang masih tersisa sesuai palet hijau Figma. | **In Progress / Perlu Konfirmasi Developer** — Desain hijau di Figma sudah selesai; sebagian view disentuh di `5ec7b96` (25 Desember 2026), menunggu konfirmasi kelengkapan implementasi. |
| **Akses push GitHub (`403 Permission denied to kyyouu`)** | Branch `docs/sprint-2-scrum-log` dan Pull Request belum dapat langsung di-push ke `frze1/arsip-akte` dari akun lokal `kyyouu`. | Diky Ardiyansyah & Pemilik Repo (`frze1`) | Meminta undangan kolaborator untuk akun `kyyouu` di `frze1/arsip-akte` atau melakukan fork & cross-repo Pull Request. | **Open / Menunggu Akses Push** (26 Desember 2026). |

---

## Bagian D — Bukti Kontribusi Git

1. **Tautan Repositori GitHub:**
   https://github.com/frze1/arsip-akte
2. **Branch Kontribusi:**
   `docs/sprint-2-scrum-log` (dibuat dari `main` pada 26 Desember 2026)
3. **Daftar Commit di Branch `docs/sprint-2-scrum-log`:**
   - `ee82cd6` (`2026-12-26`) — `docs: tambah sprint planning sheet dan daily stand-up log sprint 2`
   - `3d6ed12` (`2026-12-26`) — `docs: lengkapi impediment log, bukti git, dan refleksi aik sprint 2`
   - Commit pembaruan fakta (`2026-12-26`) — `docs: selaraskan tanggal stand-up, status hambatan, dan refleksi dengan fakta git`
4. **Pull Request:**
   Mengajukan Pull Request dari branch `docs/sprint-2-scrum-log` ke branch `main` pada repositori `frze1/arsip-akte` setelah izin push tersedia.
5. **Ringkasan Kontribusi Individu (Scrum Master):**
   Sebagai Scrum Master, kontribusi saya berfokus pada fasilitasi Scrum selama Sprint 2: memandu planning dan stand-up, memantau riwayat commit tim di GitHub, mencatat hambatan error kamera (selesai 25 Desember 2026 di `5ec7b96`) dan perubahan warna UI, membantu desain warna hijau di Figma, memverifikasi migrasi & pengujian lokal (`19 tests, 57 assertions` lulus via `vendor/bin/phpunit`), serta menyusun dan mengirim dokumentasi Sprint 2 ini melalui Git branch dan Pull Request.

---

## Bagian E — Refleksi AIK Berkemajuan

Dalam peran sebagai Scrum Master pada Sprint 2, saya menerapkan nilai **Sidiq & Amanah** dengan memperbaiki dan melaporkan progres secara jujur sesuai fakta di repositori. Ketika ditemukan ketidaksesuaian tanggal—seperti mengaitkan commit 6 November (`7b1a0d2`, `9de3857`, `a56c2bf`) ke periode Desember atau menulis perbaikan kamera selesai tanggal 19 padahal commit `5ec7b96` baru masuk pada 25 Desember—saya langsung meluruskannya sesuai kenyataan. Saya juga tidak mengklaim pekerjaan koding milik Developer, serta mengakui secara terbuka bahwa implementasi warna hijau masih perlu dikonfirmasi ke Developer dan proses push GitHub masih menunggu izin akses.

Nilai **Tabligh & Fathonah** saya wujudkan dengan mengomunikasikan hambatan error kamera dan perubahan warna secara jelas kepada tim, serta memprioritaskan verifikasi teknis di lingkungan lokal hingga migrasi dan 19 pengujian PHPUnit terbukti berjalan. Melalui nilai **Al-Ma’un**, kami berupaya agar sistem arsip dan verifikasi akte cerai ini benar-benar membantu petugas Pengadilan Agama Sumber melayani masyarakat lebih cepat dan tertib. Sementara itu, nilai **Tajdid** diterapkan dengan memanfaatkan Figma untuk pembaruan desain antarmuka serta GitHub (branch, commit bertahap, dan Pull Request) untuk menjaga transparansi dan akuntabilitas kerja tim.
