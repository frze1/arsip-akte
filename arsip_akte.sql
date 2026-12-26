-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 26, 2026 at 07:31 AM
-- Server version: 8.4.3
-- PHP Version: 8.3.16

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `arsip_akte_sumber`
--

-- --------------------------------------------------------

--
-- Table structure for table `arsip_akte`
--

CREATE TABLE `arsip_akte` (
  `id` bigint UNSIGNED NOT NULL,
  `nomor_perkara` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nomor_akta_cerai` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jenis_perkara` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Cerai Gugat',
  `nama_suami` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nik_suami` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nama_istri` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nik_istri` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tanggal_putusan` date DEFAULT NULL,
  `tanggal_akta_cerai` date DEFAULT NULL,
  `tahun_perkara` smallint UNSIGNED NOT NULL,
  `lokasi_rak` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `lokasi_baris` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `lokasi_box` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `catatan_fisik` text COLLATE utf8mb4_unicode_ci,
  `file_akta_pdf` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` enum('Tersedia','Sudah Diambil') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Tersedia',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `arsip_akte`
--

INSERT INTO `arsip_akte` (`id`, `nomor_perkara`, `nomor_akta_cerai`, `jenis_perkara`, `nama_suami`, `nik_suami`, `nama_istri`, `nik_istri`, `tanggal_putusan`, `tanggal_akta_cerai`, `tahun_perkara`, `lokasi_rak`, `lokasi_baris`, `lokasi_box`, `catatan_fisik`, `file_akta_pdf`, `status`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, '1425/Pdt.G/2023/PA.Sbr', '0812/AC/2023/PA.Sbr', 'Cerai Gugat', 'Ahmad Fauzi', '3209121508850001', 'Siti Aminah', '3209125403880002', '2023-08-15', '2023-09-01', 2023, 'Rak A-01', 'Baris 2', 'Box 12', 'Kondisi berkas baik, bundle lengkap.', 'akta_pdf/sample_akta_cerai.pdf', 'Sudah Diambil', '2026-11-06 00:17:43', '2026-11-06 00:17:43', NULL),
(2, '1980/Pdt.G/2024/PA.Sbr', '1102/AC/2024/PA.Sbr', 'Cerai Talak', 'Budi Santoso', '3209141005870003', 'Dewi Lestari', '3209145209890004', '2024-02-20', '2024-03-05', 2024, 'Rak B-03', 'Baris 1', 'Box 04', 'Tersimpan dalam map biru arsip talak.', 'akta_pdf/sample_akta_cerai.pdf', 'Sudah Diambil', '2026-11-06 00:17:43', '2026-12-25 22:45:49', NULL),
(3, '0514/Pdt.G/2024/PA.Sbr', '0320/AC/2024/PA.Sbr', 'Cerai Gugat', 'Hendra Wijaya', '3209181207860005', 'Rina Marlina', '3209184511900006', '2024-04-12', '2024-04-28', 2024, 'Rak B-01', 'Baris 3', 'Box 18', 'Akte cerai asli + salinan putusan tersimpan rapi.', 'akta_pdf/sample_akta_cerai.pdf', 'Sudah Diambil', '2026-11-06 00:17:43', '2026-11-29 23:47:06', NULL),
(4, '2105/Pdt.G/2023/PA.Sbr', '1340/AC/2023/PA.Sbr', 'Cerai Gugat', 'Dedi Suryadi', '3209110403840007', 'Nurhayati', '3209116308870008', '2023-11-10', '2023-11-25', 2023, 'Rak A-04', 'Baris 2', 'Box 09', 'Tersimpan di rak A sisi barat.', NULL, 'Tersedia', '2026-11-06 00:17:43', '2026-11-06 00:17:43', NULL),
(5, '0890/Pdt.G/2025/PA.Sbr', '0544/AC/2025/PA.Sbr', 'Cerai Talak', 'Muhammad Rizky', '3209101112920009', 'Nabila Putri', '3209104804950010', '2025-05-18', '2025-06-02', 2025, 'Rak C-02', 'Baris 1', 'Box 02', 'Dokumen baru, segel utuh.', 'akta_pdf/sample_akta_cerai.pdf', 'Sudah Diambil', '2026-11-06 00:17:43', '2026-11-06 00:17:43', NULL),
(6, '0122/Pdt.G/2026/PA.Sbr', '0085/AC/2026/PA.Sbr', 'Cerai Gugat', 'Eko Prasetyo', '3209210906910011', 'Fitri Handayani', '3209215102940012', '2026-01-14', '2026-01-29', 2026, 'Rak C-05', 'Baris 2', 'Box 01', 'Berkas tahun berjalan 2026.', 'akta_pdf/sample_akta_cerai.pdf', 'Sudah Diambil', '2026-11-06 00:17:43', '2026-12-25 22:55:06', NULL),
(7, '3310/Pdt.G/2022/PA.Sbr', '2190/AC/2022/PA.Sbr', 'Cerai Gugat', 'Agus Setiawan', '3209051402800013', 'Sri Wahyuni', '3209056208830014', '2022-10-05', '2022-10-21', 2022, 'Rak D-01', 'Baris 4', 'Box 33', 'Arsip inaktif/lama.', NULL, 'Tersedia', '2026-11-06 00:17:43', '2026-11-06 00:17:43', NULL),
(8, '0745/Pdt.G/2025/PA.Sbr', '0490/AC/2025/PA.Sbr', 'Cerai Talak', 'Yusuf Maulana', '3209072301880015', 'Maya Anggraeni', '3209074409900016', '2025-04-10', '2025-04-26', 2025, 'Rak B-02', 'Baris 2', 'Box 11', 'Tersimpan rapi.', 'akta_pdf/sample_akta_cerai.pdf', 'Tersedia', '2026-11-06 00:17:43', '2026-11-06 00:17:43', NULL),
(9, '1425/Pdt.G/2023/PA.Sbr', '0812/AC/2023/PA.Sbr', 'Cerai Gugat', 'Ahmad Fauzi', '3209121508850001', 'Siti Aminah', '3209125403880002', '2023-08-15', '2023-09-01', 2023, 'Rak A-01', 'Baris 2', 'Box 12', 'Dokumen fisik dalam kondisi baik', NULL, 'Tersedia', '2026-12-25 23:35:24', '2026-12-26 00:30:53', '2026-12-26 00:30:53'),
(10, '1980/Pdt.G/2024/PA.Sbr', '1102/AC/2024/PA.Sbr', 'Cerai Talak', 'Budi Santoso', '3209141005870003', 'Dewi Lestari', '3209145209890004', '2024-02-20', '2024-03-05', 2024, 'Rak B-03', 'Baris 1', 'Box 04', 'Lengkap dengan salinan putusan', NULL, 'Tersedia', '2026-12-25 23:35:24', '2026-12-25 23:35:24', NULL),
(11, '1426/Pdt.G/2023/PA.Sbr', '1291/AC/2023/PA.Sbr', 'Cerai Gugat', 'Eko Maulana', '3209261906850005', 'Putri Melati', '3209195608770006', '2023-09-17', '2023-10-08', 2023, 'Rak A-03', 'Baris 4', 'Box 03', 'Dokumen fisik dalam kondisi baik', NULL, 'Tersedia', '2026-12-25 23:35:24', '2026-12-25 23:35:24', NULL),
(12, '717/Pdt.G/2025/PA.Sbr', '1269/AC/2025/PA.Sbr', 'Cerai Talak', 'Wahyu Kurniawan', '3209132311860007', 'Ani Safitri', '3209065210780008', '2025-06-17', '2025-07-12', 2025, 'Rak B-01', 'Baris 2', 'Box 10', 'Lengkap dengan salinan putusan', NULL, 'Tersedia', '2026-12-25 23:35:24', '2026-12-25 23:35:24', NULL),
(13, '1717/Pdt.G/2025/PA.Sbr', '1408/AC/2025/PA.Sbr', 'Cerai Gugat', 'Taufik Hidayat', '3209150607920009', 'Indah Handayani', '3209146709830010', '2025-05-16', '2025-06-06', 2025, 'Rak C-04', 'Baris 3', 'Box 13', 'Lengkap dengan salinan putusan', NULL, 'Tersedia', '2026-12-25 23:35:24', '2026-12-25 23:35:24', NULL),
(14, '2766/Pdt.G/2023/PA.Sbr', '0484/AC/2023/PA.Sbr', 'Cerai Gugat', 'Asep Nugraha', '3209160110800011', 'Indah Anggraeni', '3209054107920012', '2023-02-21', '2023-03-10', 2023, 'Rak B-05', 'Baris 3', 'Box 05', 'Berkas lengkap', NULL, 'Tersedia', '2026-12-25 23:35:24', '2026-12-25 23:35:24', NULL),
(15, '297/Pdt.G/2025/PA.Sbr', '0862/AC/2025/PA.Sbr', 'Cerai Talak', 'Fajar Firmansyah', '3209131302900013', 'Euis Rahayu', '3209034704890014', '2025-02-06', '2025-02-28', 2025, 'Rak A-01', 'Baris 3', 'Box 20', 'Dokumen fisik dalam kondisi baik', NULL, 'Tersedia', '2026-12-25 23:35:24', '2026-12-25 23:35:24', NULL),
(16, '396/Pdt.G/2023/PA.Sbr', '0299/AC/2023/PA.Sbr', 'Cerai Gugat', 'Hendra Permana', '3209012002810015', 'Euis Handayani', '3209096106940016', '2023-01-10', '2023-02-03', 2023, 'Rak B-04', 'Baris 1', 'Box 04', 'Kertas mulai menguning', NULL, 'Tersedia', '2026-12-25 23:35:24', '2026-12-25 23:35:24', NULL),
(17, '2294/Pdt.G/2024/PA.Sbr', '1221/AC/2024/PA.Sbr', 'Cerai Gugat', 'Eko Setiawan', '3209240406980017', 'Indah Safitri', '3209236703910018', '2024-09-11', '2024-10-03', 2024, 'Rak A-02', 'Baris 3', 'Box 05', 'Berkas lengkap', NULL, 'Tersedia', '2026-12-25 23:35:24', '2026-12-26 00:26:03', NULL),
(18, '485/Pdt.G/2023/PA.Sbr', '1558/AC/2023/PA.Sbr', 'Cerai Gugat', 'Yusuf Maulana', '3209301203860019', 'Sari Kartika', '3209255809850020', '2023-10-07', '2023-10-26', 2023, 'Rak C-02', 'Baris 2', 'Box 08', 'Kertas mulai menguning', NULL, 'Tersedia', '2026-12-25 23:35:24', '2026-12-25 23:35:24', NULL),
(19, '1597/Pdt.G/2025/PA.Sbr', '0228/AC/2025/PA.Sbr', 'Cerai Talak', 'Taufik Permana', '3209012401830021', 'Diah Anggraeni', '3209234710860022', '2025-05-06', '2025-05-24', 2025, 'Rak B-03', 'Baris 3', 'Box 03', 'Lengkap dengan salinan putusan', NULL, 'Tersedia', '2026-12-25 23:35:24', '2026-12-25 23:35:24', NULL),
(20, '2487/Pdt.G/2023/PA.Sbr', '1255/AC/2023/PA.Sbr', 'Cerai Gugat', 'Andi Nugraha', '3209201610750023', 'Diah Wulandari', '3209216602960024', '2023-05-06', '2023-05-28', 2023, 'Rak A-04', 'Baris 2', 'Box 16', 'Lengkap dengan salinan putusan', NULL, 'Tersedia', '2026-12-25 23:35:24', '2026-12-25 23:35:24', NULL),
(21, '337/Pdt.G/2024/PA.Sbr', '0222/AC/2024/PA.Sbr', 'Cerai Gugat', 'Wahyu Firmansyah', '3209032412800025', 'Yuni Handayani', '3209054110890026', '2024-06-28', '2024-07-14', 2024, 'Rak C-02', 'Baris 4', 'Box 12', 'Lengkap dengan salinan putusan', NULL, 'Tersedia', '2026-12-25 23:35:24', '2026-12-25 23:35:24', NULL),
(22, '2178/Pdt.G/2025/PA.Sbr', '1367/AC/2025/PA.Sbr', 'Cerai Gugat', 'Agus Hidayat', '3209241703880027', 'Lina Permatasari', '3209094104840028', '2025-10-17', '2025-11-03', 2025, 'Rak C-02', 'Baris 3', 'Box 09', 'Berkas lengkap', NULL, 'Tersedia', '2026-12-25 23:35:24', '2026-12-25 23:35:24', NULL),
(23, '979/Pdt.G/2024/PA.Sbr', '0521/AC/2024/PA.Sbr', 'Cerai Gugat', 'Wahyu Wijaya', '3209292709880029', 'Fitri Kartika', '3209174509750030', '2024-03-17', '2024-04-01', 2024, 'Rak B-02', 'Baris 1', 'Box 05', 'Lengkap dengan salinan putusan', NULL, 'Tersedia', '2026-12-25 23:35:24', '2026-12-25 23:35:24', NULL),
(24, '253/Pdt.G/2023/PA.Sbr', '1116/AC/2023/PA.Sbr', 'Cerai Gugat', 'Dedi Permana', '3209172209920031', 'Diah Lestari', '3209025804810032', '2023-09-09', '2023-10-03', 2023, 'Rak B-01', 'Baris 1', 'Box 17', 'Kertas mulai menguning', NULL, 'Tersedia', '2026-12-25 23:35:24', '2026-12-25 23:35:24', NULL),
(25, '452/Pdt.G/2025/PA.Sbr', '1493/AC/2025/PA.Sbr', 'Cerai Talak', 'Andi Wijaya', '3209201709810033', 'Diah Kartika', '3209234809830034', '2025-01-24', '2025-02-09', 2025, 'Rak C-02', 'Baris 4', 'Box 05', 'Kertas mulai menguning', NULL, 'Tersedia', '2026-12-25 23:35:24', '2026-12-25 23:35:24', NULL),
(26, '1876/Pdt.G/2023/PA.Sbr', '1188/AC/2023/PA.Sbr', 'Cerai Gugat', 'Eko Nugraha', '3209031404960035', 'Ratna Lestari', '3209056512950036', '2023-07-29', '2023-08-20', 2023, 'Rak C-03', 'Baris 2', 'Box 09', 'Lengkap dengan salinan putusan', NULL, 'Tersedia', '2026-12-25 23:35:24', '2026-12-25 23:35:24', NULL),
(27, '1812/Pdt.G/2024/PA.Sbr', '0975/AC/2024/PA.Sbr', 'Cerai Gugat', 'Taufik Setiawan', '3209272204800037', 'Tuti Kartika', '3209115307810038', '2024-05-01', '2024-05-17', 2024, 'Rak B-03', 'Baris 1', 'Box 12', 'Dokumen fisik dalam kondisi baik', NULL, 'Tersedia', '2026-12-25 23:35:24', '2026-12-25 23:35:24', NULL),
(28, '386/Pdt.G/2024/PA.Sbr', '1691/AC/2024/PA.Sbr', 'Cerai Talak', 'Agus Firmansyah', '3209171110840039', 'Wulan Lestari', '3209086602770040', '2024-10-19', '2024-11-10', 2024, 'Rak B-03', 'Baris 1', 'Box 06', 'Sampul sedikit rusak', NULL, 'Tersedia', '2026-12-25 23:35:24', '2026-12-25 23:35:24', NULL),
(29, '1085/Pdt.G/2023/PA.Sbr', '0743/AC/2023/PA.Sbr', 'Cerai Gugat', 'Fajar Setiawan', '3209301809930041', 'Wulan Anggraeni', '3209264212800042', '2023-08-14', '2023-09-08', 2023, 'Rak B-01', 'Baris 3', 'Box 01', 'Dokumen fisik dalam kondisi baik', NULL, 'Tersedia', '2026-12-25 23:35:24', '2026-12-25 23:35:24', NULL),
(30, '471/Pdt.G/2024/PA.Sbr', '1053/AC/2024/PA.Sbr', 'Cerai Gugat', 'Eko Kurniawan', '3209042808750043', 'Maya Kartika', '3209305405940044', '2024-02-21', '2024-03-16', 2024, 'Rak A-01', 'Baris 2', 'Box 04', 'Lengkap dengan salinan putusan', NULL, 'Tersedia', '2026-12-25 23:35:24', '2026-12-25 23:35:24', NULL),
(31, '2357/Pdt.G/2024/PA.Sbr', '1299/AC/2024/PA.Sbr', 'Cerai Gugat', 'Rizki Kurniawan', '3209251704840045', 'Novi Kartika', '3209066205860046', '2024-02-04', '2024-02-21', 2024, 'Rak A-03', 'Baris 1', 'Box 01', 'Dokumen fisik dalam kondisi baik', NULL, 'Tersedia', '2026-12-25 23:35:24', '2026-12-25 23:35:24', NULL),
(32, '1838/Pdt.G/2025/PA.Sbr', '1028/AC/2025/PA.Sbr', 'Cerai Gugat', 'Taufik Nugraha', '3209041511950047', 'Tuti Safitri', '3209275807910048', '2025-09-25', '2025-10-18', 2025, 'Rak B-02', 'Baris 2', 'Box 11', 'Lengkap dengan salinan putusan', NULL, 'Tersedia', '2026-12-25 23:35:24', '2026-12-25 23:35:24', NULL),
(33, '342/Pdt.G/2025/PA.Sbr', '0840/AC/2025/PA.Sbr', 'Cerai Gugat', 'Dedi Setiawan', '3209030111980049', 'Indah Puspita', '3209024602960050', '2025-03-22', '2025-04-12', 2025, 'Rak B-05', 'Baris 3', 'Box 20', 'Lengkap dengan salinan putusan', NULL, 'Tersedia', '2026-12-25 23:35:24', '2026-12-25 23:35:24', NULL),
(34, '2416/Pdt.G/2025/PA.Sbr', '0713/AC/2025/PA.Sbr', 'Cerai Talak', 'Joko Setiawan', '3209150901830051', 'Putri Wulandari', '3209115804760052', '2025-06-09', '2025-06-24', 2025, 'Rak B-02', 'Baris 3', 'Box 06', 'Dokumen fisik dalam kondisi baik', NULL, 'Tersedia', '2026-12-25 23:35:24', '2026-12-25 23:35:24', NULL),
(35, '607/Pdt.G/2024/PA.Sbr', '0608/AC/2024/PA.Sbr', 'Cerai Talak', 'Rudi Nugraha', '3209251701770053', 'Indah Lestari', '3209134510760054', '2024-07-23', '2024-08-08', 2024, 'Rak B-01', 'Baris 3', 'Box 10', 'Lengkap dengan salinan putusan', NULL, 'Tersedia', '2026-12-25 23:35:24', '2026-12-25 23:35:24', NULL),
(36, '1014/Pdt.G/2023/PA.Sbr', '1726/AC/2023/PA.Sbr', 'Cerai Gugat', 'Fajar Permana', '3209162403840055', 'Fitri Rahayu', '3209276712910056', '2023-11-05', '2023-11-28', 2023, 'Rak C-04', 'Baris 2', 'Box 17', 'Berkas lengkap', NULL, 'Tersedia', '2026-12-25 23:35:24', '2026-12-25 23:35:24', NULL),
(37, '2683/Pdt.G/2025/PA.Sbr', '0468/AC/2025/PA.Sbr', 'Cerai Talak', 'Asep Hidayat', '3209020103950057', 'Putri Lestari', '3209275308920058', '2025-01-18', '2025-02-12', 2025, 'Rak A-01', 'Baris 2', 'Box 16', 'Sampul sedikit rusak', NULL, 'Tersedia', '2026-12-25 23:35:24', '2026-12-25 23:35:24', NULL),
(38, '2669/Pdt.G/2023/PA.Sbr', '1531/AC/2023/PA.Sbr', 'Cerai Talak', 'Eko Ramadhan', '3209260902830059', 'Sari Permatasari', '3209244811890060', '2023-08-31', '2023-09-16', 2023, 'Rak B-04', 'Baris 1', 'Box 16', 'Sampul sedikit rusak', NULL, 'Tersedia', '2026-12-25 23:35:24', '2026-12-25 23:35:24', NULL),
(39, '353/Pdt.G/2023/PA.Sbr', '1697/AC/2023/PA.Sbr', 'Cerai Gugat', 'Eko Wijaya', '3209110505950061', 'Ratna Melati', '3209055901900062', '2023-11-21', '2023-12-16', 2023, 'Rak A-04', 'Baris 3', 'Box 04', 'Lengkap dengan salinan putusan', NULL, 'Tersedia', '2026-12-25 23:35:24', '2026-12-25 23:35:24', NULL),
(40, '2463/Pdt.G/2025/PA.Sbr', '0599/AC/2025/PA.Sbr', 'Cerai Talak', 'Rizki Ramadhan', '3209151502920063', 'Lina Anggraeni', '3209304308750064', '2025-09-17', '2025-10-06', 2025, 'Rak B-04', 'Baris 1', 'Box 17', 'Kertas mulai menguning', NULL, 'Tersedia', '2026-12-25 23:35:24', '2026-12-25 23:35:24', NULL),
(41, '2498/Pdt.G/2024/PA.Sbr', '0267/AC/2024/PA.Sbr', 'Cerai Gugat', 'Yusuf Permana', '3209200511910065', 'Putri Permatasari', '3209295608870066', '2024-07-26', '2024-08-13', 2024, 'Rak A-02', 'Baris 1', 'Box 16', 'Kertas mulai menguning', NULL, 'Tersedia', '2026-12-25 23:35:24', '2026-12-25 23:35:24', NULL),
(42, '1724/Pdt.G/2024/PA.Sbr', '1276/AC/2024/PA.Sbr', 'Cerai Gugat', 'Bayu Firmansyah', '3209041106750067', 'Maya Wulandari', '3209136702810068', '2024-06-12', '2024-06-29', 2024, 'Rak C-01', 'Baris 3', 'Box 09', 'Sampul sedikit rusak', NULL, 'Tersedia', '2026-12-25 23:35:24', '2026-12-25 23:35:24', NULL),
(43, '303/Pdt.G/2023/PA.Sbr', '0714/AC/2023/PA.Sbr', 'Cerai Talak', 'Eko Permana', '3209251405760069', 'Rina Anggraeni', '3209306103820070', '2023-07-30', '2023-08-20', 2023, 'Rak B-04', 'Baris 3', 'Box 07', 'Sampul sedikit rusak', NULL, 'Tersedia', '2026-12-25 23:35:24', '2026-12-25 23:35:24', NULL),
(44, '1005/Pdt.G/2024/PA.Sbr', '1175/AC/2024/PA.Sbr', 'Cerai Gugat', 'Rudi Hidayat', '3209300212880071', 'Novi Melati', '3209056511840072', '2024-01-24', '2024-02-18', 2024, 'Rak B-01', 'Baris 2', 'Box 06', 'Kertas mulai menguning', NULL, 'Tersedia', '2026-12-25 23:35:24', '2026-12-25 23:35:24', NULL),
(45, '290/Pdt.G/2024/PA.Sbr', '1113/AC/2024/PA.Sbr', 'Cerai Gugat', 'Yusuf Kurniawan', '3209211304840073', 'Euis Lestari', '3209214603770074', '2024-07-03', '2024-07-22', 2024, 'Rak A-05', 'Baris 4', 'Box 18', 'Lengkap dengan salinan putusan', NULL, 'Tersedia', '2026-12-25 23:35:24', '2026-12-25 23:35:24', NULL),
(46, '2380/Pdt.G/2024/PA.Sbr', '1892/AC/2024/PA.Sbr', 'Cerai Gugat', 'Irfan Maulana', '3209080702800075', 'Wulan Wulandari', '3209124805930076', '2024-06-28', '2024-07-20', 2024, 'Rak A-01', 'Baris 4', 'Box 13', 'Kertas mulai menguning', NULL, 'Tersedia', '2026-12-25 23:35:24', '2026-12-25 23:35:24', NULL),
(47, '645/Pdt.G/2025/PA.Sbr', '0803/AC/2025/PA.Sbr', 'Cerai Gugat', 'Dedi Ramadhan', '3209190906790077', 'Lina Lestari', '3209294904870078', '2025-10-05', '2025-10-23', 2025, 'Rak B-04', 'Baris 4', 'Box 10', 'Dokumen fisik dalam kondisi baik', NULL, 'Tersedia', '2026-12-25 23:35:24', '2026-12-25 23:35:24', NULL),
(48, '1286/Pdt.G/2023/PA.Sbr', '1593/AC/2023/PA.Sbr', 'Cerai Talak', 'Taufik Saputra', '3209130309890079', 'Novi Permatasari', '3209046604790080', '2023-01-26', '2023-02-16', 2023, 'Rak A-05', 'Baris 1', 'Box 15', 'Dokumen fisik dalam kondisi baik', NULL, 'Tersedia', '2026-12-25 23:35:24', '2026-12-25 23:35:24', NULL),
(49, '1816/Pdt.G/2025/PA.Sbr', '1019/AC/2025/PA.Sbr', 'Cerai Gugat', 'Asep Wijaya', '3209210212840081', 'Fitri Anggraeni', '3209215707970082', '2025-01-30', '2025-02-14', 2025, 'Rak A-01', 'Baris 1', 'Box 10', 'Berkas lengkap', NULL, 'Tersedia', '2026-12-25 23:35:24', '2026-12-25 23:35:24', NULL),
(50, '690/Pdt.G/2025/PA.Sbr', '0689/AC/2025/PA.Sbr', 'Cerai Gugat', 'Agus Saputra', '3209101808830083', 'Maya Permatasari', '3209175604920084', '2025-04-18', '2025-05-09', 2025, 'Rak A-01', 'Baris 4', 'Box 10', 'Dokumen fisik dalam kondisi baik', NULL, 'Tersedia', '2026-12-25 23:35:24', '2026-12-25 23:35:24', NULL),
(51, '2314/Pdt.G/2023/PA.Sbr', '1347/AC/2023/PA.Sbr', 'Cerai Gugat', 'Asep Firmansyah', '3209081208760085', 'Maya Puspita', '3209225207810086', '2023-04-19', '2023-05-11', 2023, 'Rak A-03', 'Baris 1', 'Box 07', 'Kertas mulai menguning', NULL, 'Tersedia', '2026-12-25 23:35:24', '2026-12-25 23:35:24', NULL),
(52, '582/Pdt.G/2023/PA.Sbr', '0249/AC/2023/PA.Sbr', 'Cerai Gugat', 'Wahyu Nugraha', '3209250905780087', 'Diah Melati', '3209294604900088', '2023-06-18', '2023-07-06', 2023, 'Rak B-01', 'Baris 2', 'Box 13', 'Dokumen fisik dalam kondisi baik', NULL, 'Tersedia', '2026-12-25 23:35:24', '2026-12-25 23:35:24', NULL),
(53, '2438/Pdt.G/2023/PA.Sbr', '0341/AC/2023/PA.Sbr', 'Cerai Gugat', 'Gilang Saputra', '3209022303870089', 'Novi Wulandari', '3209046402800090', '2023-01-22', '2023-02-15', 2023, 'Rak B-02', 'Baris 2', 'Box 17', 'Kertas mulai menguning', NULL, 'Tersedia', '2026-12-25 23:35:24', '2026-12-25 23:35:24', NULL),
(54, '1363/Pdt.G/2023/PA.Sbr', '1148/AC/2023/PA.Sbr', 'Cerai Gugat', 'Bayu Permana', '3209061502750091', 'Tuti Lestari', '3209255804870092', '2023-06-18', '2023-07-13', 2023, 'Rak B-03', 'Baris 4', 'Box 03', 'Dokumen fisik dalam kondisi baik', NULL, 'Tersedia', '2026-12-25 23:35:24', '2026-12-25 23:35:24', NULL),
(55, '2394/Pdt.G/2025/PA.Sbr', '0956/AC/2025/PA.Sbr', 'Cerai Gugat', 'Andi Permana', '3209292408750093', 'Tuti Permatasari', '3209216607760094', '2025-09-09', '2025-09-27', 2025, 'Rak B-01', 'Baris 4', 'Box 03', 'Dokumen fisik dalam kondisi baik', NULL, 'Tersedia', '2026-12-25 23:35:24', '2026-12-25 23:35:24', NULL),
(56, '2893/Pdt.G/2024/PA.Sbr', '0437/AC/2024/PA.Sbr', 'Cerai Talak', 'Dedi Kurniawan', '3209232412850095', 'Ani Melati', '3209216602750096', '2024-04-18', '2024-05-04', 2024, 'Rak A-01', 'Baris 4', 'Box 15', 'Kertas mulai menguning', NULL, 'Tersedia', '2026-12-25 23:35:24', '2026-12-25 23:35:24', NULL),
(57, '840/Pdt.G/2024/PA.Sbr', '1650/AC/2024/PA.Sbr', 'Cerai Gugat', 'Agus Kurniawan', '3209232703940097', 'Sari Wulandari', '3209116808860098', '2024-08-17', '2024-09-08', 2024, 'Rak C-01', 'Baris 2', 'Box 13', 'Lengkap dengan salinan putusan', NULL, 'Tersedia', '2026-12-25 23:35:24', '2026-12-25 23:35:24', NULL),
(58, '522/Pdt.G/2023/PA.Sbr', '0800/AC/2023/PA.Sbr', 'Cerai Gugat', 'Taufik Maulana', '3209111803880099', 'Nur Lestari', '3209204902810100', '2023-08-06', '2023-08-22', 2023, 'Rak A-04', 'Baris 4', 'Box 15', 'Lengkap dengan salinan putusan', NULL, 'Tersedia', '2026-12-25 23:35:24', '2026-12-25 23:35:24', NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `arsip_akte`
--
ALTER TABLE `arsip_akte`
  ADD PRIMARY KEY (`id`),
  ADD KEY `arsip_akte_status_tahun_perkara_index` (`status`,`tahun_perkara`),
  ADD KEY `arsip_akte_nama_suami_nama_istri_index` (`nama_suami`,`nama_istri`),
  ADD KEY `arsip_akte_nomor_perkara_index` (`nomor_perkara`),
  ADD KEY `arsip_akte_nomor_akta_cerai_index` (`nomor_akta_cerai`),
  ADD KEY `arsip_akte_nama_suami_index` (`nama_suami`),
  ADD KEY `arsip_akte_nik_suami_index` (`nik_suami`),
  ADD KEY `arsip_akte_nama_istri_index` (`nama_istri`),
  ADD KEY `arsip_akte_nik_istri_index` (`nik_istri`),
  ADD KEY `arsip_akte_tahun_perkara_index` (`tahun_perkara`),
  ADD KEY `arsip_akte_lokasi_rak_index` (`lokasi_rak`),
  ADD KEY `arsip_akte_status_index` (`status`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `arsip_akte`
--
ALTER TABLE `arsip_akte`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=60;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
