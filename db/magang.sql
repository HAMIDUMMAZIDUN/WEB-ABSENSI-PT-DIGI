-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 13 Agu 2025 pada 12.02
-- Versi server: 10.4.32-MariaDB
-- Versi PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `magang`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `absensi`
--

CREATE TABLE `absensi` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `karyawan_id` bigint(20) UNSIGNED NOT NULL,
  `tanggal` date NOT NULL,
  `jam_masuk` datetime DEFAULT NULL,
  `jam_pulang` datetime DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `absensi`
--

INSERT INTO `absensi` (`id`, `karyawan_id`, `tanggal`, `jam_masuk`, `jam_pulang`, `created_at`, `updated_at`) VALUES
(1, 1, '2025-08-13', '2025-08-13 04:52:43', '2025-08-13 05:05:20', '2025-08-12 21:52:43', '2025-08-12 22:05:20'),
(2, 5, '2025-08-13', '2025-08-13 04:52:48', NULL, '2025-08-12 21:52:48', '2025-08-12 21:52:48'),
(3, 4, '2025-08-13', '2025-08-13 05:05:15', NULL, '2025-08-12 22:05:15', '2025-08-12 22:05:15'),
(4, 2, '2025-08-13', '2025-08-13 06:10:10', NULL, '2025-08-12 23:10:10', '2025-08-12 23:10:10');

-- --------------------------------------------------------

--
-- Struktur dari tabel `attendances`
--

CREATE TABLE `attendances` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `employee_id` bigint(20) UNSIGNED NOT NULL,
  `scan_time` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `status` enum('Masuk','Pulang') NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `employees`
--

CREATE TABLE `employees` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nip` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `position` varchar(255) NOT NULL,
  `department` varchar(255) NOT NULL,
  `rfid_uid` varchar(255) NOT NULL,
  `photo_path` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) UNSIGNED NOT NULL,
  `reserved_at` int(10) UNSIGNED DEFAULT NULL,
  `available_at` int(10) UNSIGNED NOT NULL,
  `created_at` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `master_karyawan`
--

CREATE TABLE `master_karyawan` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `foto` varchar(255) DEFAULT NULL,
  `nik` varchar(255) NOT NULL,
  `nama_karyawan` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `bagian` varchar(255) NOT NULL,
  `role` enum('admin','karyawan','manager','hrd') NOT NULL,
  `status` enum('aktif','tidak_aktif','cuti','resign') NOT NULL,
  `tanggal_bergabung` date NOT NULL,
  `alamat` text DEFAULT NULL,
  `kontak` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `master_karyawan`
--

INSERT INTO `master_karyawan` (`id`, `foto`, `nik`, `nama_karyawan`, `email`, `bagian`, `role`, `status`, `tanggal_bergabung`, `alamat`, `kontak`, `created_at`, `updated_at`) VALUES
(1, 'photos/karyawan/default.png', '3204123456780001', 'Budi Santoso', 'budi.santoso@example.com', 'Engineering', '', 'aktif', '2023-01-15', 'Jl. Merdeka No. 10, Bandung', '081234567801', NULL, NULL),
(2, 'photos/karyawan/default.png', '3204123456780002', 'Siti Aminah', 'siti.aminah@example.com', 'Marketing', '', 'aktif', '2022-11-20', 'Jl. Sudirman No. 25, Jakarta', '081234567802', NULL, NULL),
(3, 'photos/karyawan/default.png', '3204123456780003', 'Agus Wijaya', 'agus.wijaya@example.com', 'Finance', 'manager', 'aktif', '2021-05-10', 'Jl. Diponegoro No. 5, Surabaya', '081234567803', NULL, NULL),
(4, 'photos/karyawan/default.png', '3204123456780004', 'Dewi Lestari', 'dewi.lestari@example.com', 'Human Resources', '', 'aktif', '2023-03-22', 'Jl. Gatot Subroto No. 15, Bandung', '081234567804', NULL, NULL),
(5, 'photos/karyawan/default.png', '3204123456780005', 'Eko Prasetyo', 'eko.prasetyo@example.com', 'Operations', '', 'aktif', '2022-08-30', 'Jl. Ahmad Yani No. 101, Jakarta', '081234567805', NULL, NULL),
(6, 'photos/karyawan/default.png', '3204123456780006', 'Rina Marlina', 'rina.marlina@example.com', 'Sales', '', 'aktif', '2024-02-18', 'Jl. Pahlawan No. 33, Surabaya', '081234567806', NULL, NULL),
(7, 'photos/karyawan/default.png', '3204123456780007', 'Dedi Hartono', 'dedi.hartono@example.com', 'IT Support', '', 'aktif', '2023-09-05', 'Jl. Cihampelas No. 200, Bandung', '081234567807', NULL, NULL),
(8, 'photos/karyawan/default.png', '3204123456780008', 'Wulan Sari', 'wulan.sari@example.com', 'Marketing', '', 'aktif', '2022-01-12', 'Jl. Thamrin No. 8, Jakarta', '081234567808', NULL, NULL),
(9, 'photos/karyawan/default.png', '3204123456780009', 'Hadi Nugroho', 'hadi.nugroho@example.com', 'Engineering', '', 'aktif', '2021-12-01', 'Jl. Kenjeran No. 50, Surabaya', '081234567809', NULL, NULL),
(10, 'photos/karyawan/default.png', '3204123456780010', 'Fitriani Putri', 'fitriani.putri@example.com', 'Finance', '', 'aktif', '2023-06-25', 'Jl. Pasteur No. 1, Bandung', '081234567810', NULL, NULL),
(11, 'photos/karyawan/default.png', '3204123456780011', 'Joko Susilo', 'joko.susilo@example.com', 'Operations', '', 'aktif', '2020-07-14', 'Jl. Gajah Mada No. 12, Jakarta', '081234567811', NULL, NULL),
(12, 'photos/karyawan/default.png', '3204123456780012', 'Linda Handayani', 'linda.handayani@example.com', 'Sales', 'manager', 'aktif', '2019-10-09', 'Jl. Tunjungan No. 70, Surabaya', '081234567812', NULL, NULL),
(13, 'photos/karyawan/default.png', '3204123456780013', 'Ahmad Zulkifli', 'ahmad.zulkifli@example.com', 'IT Support', '', 'aktif', '2022-04-11', 'Jl. Setiabudi No. 45, Bandung', '081234567813', NULL, NULL),
(14, 'photos/karyawan/default.png', '3204123456780014', 'Ratna Juwita', 'ratna.juwita@example.com', 'Human Resources', '', 'aktif', '2021-08-19', 'Jl. Medan Merdeka No. 2, Jakarta', '081234567814', NULL, NULL),
(15, 'photos/karyawan/default.png', '3204123456780015', 'Teguh Prakoso', 'teguh.prakoso@example.com', 'Engineering', 'manager', 'aktif', '2018-11-23', 'Jl. Darmo No. 88, Surabaya', '081234567815', NULL, NULL),
(16, 'photos/karyawan/default.png', '3204123456780016', 'Yulia Puspita', 'yulia.puspita@example.com', 'Marketing', '', 'aktif', '2024-01-02', 'Jl. Dago No. 123, Bandung', '081234567816', NULL, NULL),
(17, 'photos/karyawan/default.png', '3204123456780017', 'Rizky Maulana', 'rizky.maulana@example.com', 'Finance', '', 'aktif', '2023-10-17', 'Jl. Casablanca No. 99, Jakarta', '081234567817', NULL, NULL),
(18, 'photos/karyawan/default.png', '3204123456780018', 'Maya Anggraini', 'maya.anggraini@example.com', 'Operations', '', 'aktif', '2022-06-08', 'Jl. Basuki Rahmat No. 1, Surabaya', '081234567818', NULL, NULL),
(19, 'photos/karyawan/default.png', '3204123456780019', 'Fajar Sidik', 'fajar.sidik@example.com', 'Sales', '', 'aktif', '2021-03-29', 'Jl. Riau No. 77, Bandung', '081234567819', NULL, NULL),
(20, 'photos/karyawan/default.png', '3204123456780020', 'Indah Permata', 'indah.permata@example.com', 'IT Support', '', 'aktif', '2020-02-03', 'Jl. Rasuna Said No. 10, Jakarta', '081234567820', NULL, NULL),
(21, 'photos/karyawan/default.png', '3204123456780021', 'Bayu Aji', 'bayu.aji@example.com', 'Engineering', '', 'aktif', '2023-05-16', 'Jl. Manyar Kertoarjo No. 5, Surabaya', '081234567821', NULL, NULL),
(22, 'photos/karyawan/default.png', '3204123456780022', 'Cindy Claudia', 'cindy.claudia@example.com', 'Marketing', 'manager', 'aktif', '2019-04-21', 'Jl. Braga No. 99, Bandung', '081234567822', NULL, NULL),
(23, 'photos/karyawan/default.png', '3204123456780023', 'Gilang Ramadhan', 'gilang.ramadhan@example.com', 'Finance', '', 'aktif', '2021-11-11', 'Jl. Jendral Sudirman Kav. 52-53, Jakarta', '081234567823', NULL, NULL),
(24, 'photos/karyawan/default.png', '3204123456780024', 'Nadia Fitriana', 'nadia.fitriana@example.com', 'Human Resources', 'manager', 'aktif', '2018-01-15', 'Jl. Mayjend Sungkono No. 3, Surabaya', '081234567824', NULL, NULL),
(25, 'photos/karyawan/default.png', '3204123456780025', 'Pandu Wibowo', 'pandu.wibowo@example.com', 'Operations', 'manager', 'aktif', '2017-09-01', 'Jl. Asia Afrika No. 1, Bandung', '081234567825', NULL, NULL),
(26, 'photos/karyawan/default.png', '3204123456780026', 'Kirana Larasati', 'kirana.larasati@example.com', 'Sales', '', 'aktif', '2024-03-01', 'Jl. Prof. Dr. Satrio, Jakarta', '081234567826', NULL, NULL),
(27, 'photos/karyawan/default.png', '3204123456780027', 'Reza Pahlevi', 'reza.pahlevi@example.com', 'IT Support', 'manager', 'aktif', '2019-08-17', 'Jl. Raya Darmo Permai, Surabaya', '081234567827', NULL, NULL),
(28, 'photos/karyawan/default.png', '3204123456780028', 'Shella Monica', 'shella.monica@example.com', 'Engineering', '', 'aktif', '2023-07-20', 'Jl. Sukajadi No. 137, Bandung', '081234567828', NULL, NULL),
(29, 'photos/karyawan/default.png', '3204123456780029', 'Vino Bastian', 'vino.bastian@example.com', 'Marketing', '', 'aktif', '2022-09-14', 'Jl. Gatot Subroto Kav. 38, Jakarta', '081234567829', NULL, NULL),
(30, 'photos/karyawan/default.png', '3204123456780030', 'Zaskia Adya', 'zaskia.adya@example.com', 'Finance', '', 'aktif', '2023-12-28', 'Jl. HR Muhammad, Surabaya', '081234567830', NULL, NULL),
(31, 'photos/karyawan/default.png', '3204123456780031', 'Doni Alamsyah', 'doni.alamsyah@example.com', 'Human Resources', '', 'aktif', '2022-02-22', 'Jl. Ir. H. Juanda No. 10, Bandung', '081234567831', NULL, NULL),
(32, 'photos/karyawan/default.png', '3204123456780032', 'Chandra Liow', 'chandra.liow@example.com', 'Operations', '', 'aktif', '2021-06-18', 'Jl. Kemang Raya, Jakarta', '081234567832', NULL, NULL),
(33, 'photos/karyawan/default.png', '3204123456780033', 'Tara Basro', 'tara.basro@example.com', 'Sales', '', 'aktif', '2020-10-25', 'Jl. Ngagel Jaya Selatan, Surabaya', '081234567833', NULL, NULL),
(34, 'photos/karyawan/default.png', '3204123456780034', 'Iko Uwais', 'iko.uwais@example.com', 'IT Support', '', 'aktif', '2019-01-30', 'Jl. Cipaganti No. 55, Bandung', '081234567834', NULL, NULL),
(35, 'photos/karyawan/default.png', '3204123456780035', 'Pevita Pearce', 'pevita.pearce@example.com', 'Engineering', '', 'aktif', '2018-05-05', 'Jl. Panglima Polim, Jakarta', '081234567835', NULL, NULL),
(36, 'photos/karyawan/default.png', '3204123456780036', 'Joe Taslim', 'joe.taslim@example.com', 'Marketing', '', 'aktif', '2022-10-10', 'Jl. Kertajaya Indah, Surabaya', '081234567836', NULL, NULL),
(37, 'photos/karyawan/default.png', '3204123456780037', 'Julie Estelle', 'julie.estelle@example.com', 'Finance', 'manager', 'aktif', '2017-03-12', 'Jl. Ciumbuleuit No. 101, Bandung', '081234567837', NULL, NULL),
(38, 'photos/karyawan/default.png', '3204123456780038', 'Arifin Putra', 'arifin.putra@example.com', 'Human Resources', '', 'aktif', '2023-08-08', 'Jl. SCBD, Jakarta', '081234567838', NULL, NULL),
(39, 'photos/karyawan/default.png', '3204123456780039', 'Dian Sastro', 'dian.sastro@example.com', 'Operations', '', 'aktif', '2022-05-20', 'Jl. Adityawarman, Surabaya', '081234567839', NULL, NULL),
(40, 'photos/karyawan/default.png', '3204123456780040', 'Nicholas Saputra', 'nicholas.saputra@example.com', 'Sales', 'manager', 'aktif', '2016-02-14', 'Jl. Lembang No. 20, Bandung', '081234567840', NULL, NULL),
(41, 'photos/karyawan/default.png', '3204123456780041', 'Adipati Dolken', 'adipati.dolken@example.com', 'IT Support', '', 'aktif', '2024-04-01', 'Jl. Barito, Jakarta', '081234567841', NULL, NULL),
(42, 'photos/karyawan/default.png', '3204123456780042', 'Maudy Ayunda', 'maudy.ayunda@example.com', 'Engineering', '', 'aktif', '2023-11-25', 'Jl. Manyar, Surabaya', '081234567842', NULL, NULL),
(43, 'photos/karyawan/default.png', '3204123456780043', 'Reza Rahadian', 'reza.rahadian@example.com', 'Marketing', '', 'aktif', '2020-09-09', 'Jl. Karang Tinggal No. 3, Bandung', '081234567843', NULL, NULL),
(44, 'photos/karyawan/default.png', '3204123456780044', 'Chelsea Islan', 'chelsea.islan@example.com', 'Finance', '', 'aktif', '2022-07-07', 'Jl. Senopati, Jakarta', '081234567844', NULL, NULL),
(45, 'photos/karyawan/default.png', '3204123456780045', 'Herjunot Ali', 'herjunot.ali@example.com', 'Human Resources', '', 'aktif', '2021-04-14', 'Jl. Pucang Anom, Surabaya', '081234567845', NULL, NULL),
(46, 'photos/karyawan/default.png', '3204123456780046', 'Acha Septriasa', 'acha.septriasa@example.com', 'Operations', '', 'aktif', '2019-12-12', 'Jl. Sersan Bajuri, Bandung', '081234567846', NULL, NULL),
(47, 'photos/karyawan/default.png', '3204123456780047', 'Fedi Nuril', 'fedi.nuril@example.com', 'Sales', '', 'aktif', '2023-02-02', 'Jl. Wolter Monginsidi, Jakarta', '081234567847', NULL, NULL),
(48, 'photos/karyawan/default.png', '3204123456780048', 'Rianti Cartwright', 'rianti.cartwright@example.com', 'IT Support', 'manager', 'aktif', '2018-08-08', 'Jl. Diponegoro, Surabaya', '081234567848', NULL, NULL),
(49, 'photos/karyawan/default.png', '3204123456780049', 'Lukman Sardi', 'lukman.sardi@example.com', 'Engineering', 'manager', 'aktif', '2017-07-07', 'Jl. Ganesha No. 10, Bandung', '081234567849', NULL, NULL),
(50, 'photos/karyawan/default.png', '3204123456780050', 'Winky Wiryawan', 'winky.wiryawan@example.com', 'Marketing', 'manager', 'aktif', '2016-06-06', 'Jl. Gunawarman, Jakarta', '081234567850', NULL, NULL),
(51, 'photos/karyawan/default.png', '3204123456780051', 'Rudi Hartono', 'rudi.hartono@example.com', 'Finance', '', 'aktif', '2023-04-04', 'Jl. Kertajaya, Surabaya', '081234567851', NULL, NULL),
(52, 'photos/karyawan/default.png', '3204123456780052', 'Susi Susanti', 'susi.susanti@example.com', 'Human Resources', 'manager', 'aktif', '2015-05-05', 'Jl. Cihideung, Bandung', '081234567852', NULL, NULL),
(53, 'photos/karyawan/default.png', '3204123456780053', 'Taufik Hidayat', 'taufik.hidayat@example.com', 'Operations', 'manager', 'aktif', '2014-04-04', 'Jl. Tendean, Jakarta', '081234567853', NULL, NULL),
(54, 'photos/karyawan/default.png', '3204123456780054', 'Christian Hadinata', 'christian.hadinata@example.com', 'Sales', '', 'aktif', '2022-08-15', 'Jl. Indragiri, Surabaya', '081234567854', NULL, NULL),
(55, 'photos/karyawan/default.png', '3204123456780055', 'Liem Swie King', 'liem.swie.king@example.com', 'IT Support', '', 'aktif', '2023-01-20', 'Jl. Trunojoyo, Bandung', '081234567855', NULL, NULL),
(56, 'photos/karyawan/default.png', '3204123456780056', 'Alan Budikusuma', 'alan.budikusuma@example.com', 'Engineering', '', 'aktif', '2021-09-30', 'Jl. Wijaya, Jakarta', '081234567856', NULL, NULL),
(57, 'photos/karyawan/default.png', '3204123456780057', 'Verawaty Fajrin', 'verawaty.fajrin@example.com', 'Marketing', '', 'aktif', '2020-03-10', 'Jl. Jemursari, Surabaya', '081234567857', NULL, NULL),
(58, 'photos/karyawan/default.png', '3204123456780058', 'Icuk Sugiarto', 'icuk.sugiarto@example.com', 'Finance', '', 'aktif', '2019-07-22', 'Jl. Wastukencana, Bandung', '081234567858', NULL, NULL),
(59, 'photos/karyawan/default.png', '3204123456780059', 'Ivanna Lie', 'ivanna.lie@example.com', 'Human Resources', '', 'aktif', '2018-10-18', 'Jl. Melawai, Jakarta', '081234567859', NULL, NULL),
(60, 'photos/karyawan/default.png', '3204123456780060', 'Ardy Wiranata', 'ardy.wiranata@example.com', 'Operations', '', 'aktif', '2023-11-01', 'Jl. Bubutan, Surabaya', '081234567860', NULL, NULL),
(61, 'photos/karyawan/default.png', '3204123456780061', 'Ricky Subagja', 'ricky.subagja@example.com', 'Sales', '', 'aktif', '2017-01-25', 'Jl. Sumatra, Bandung', '081234567861', NULL, NULL),
(62, 'photos/karyawan/default.png', '3204123456780062', 'Rexy Mainaky', 'rexy.mainaky@example.com', 'IT Support', '', 'aktif', '2016-09-12', 'Jl. Bangka, Jakarta', '081234567862', NULL, NULL),
(63, 'photos/karyawan/default.png', '3204123456780063', 'Candra Wijaya', 'candra.wijaya@example.com', 'Engineering', '', 'aktif', '2015-08-17', 'Jl. Kedungdoro, Surabaya', '081234567863', NULL, NULL),
(64, 'photos/karyawan/default.png', '3204123456780064', 'Tony Gunawan', 'tony.gunawan@example.com', 'Marketing', '', 'aktif', '2014-06-20', 'Jl. Aceh, Bandung', '081234567864', NULL, NULL),
(65, 'photos/karyawan/default.png', '3204123456780065', 'Sigit Budiarto', 'sigit.budiarto@example.com', 'Finance', '', 'aktif', '2013-05-15', 'Jl. Fatmawati, Jakarta', '081234567865', NULL, NULL),
(66, 'photos/karyawan/default.png', '3204123456780066', 'Halim Haryanto', 'halim.haryanto@example.com', 'Human Resources', '', 'aktif', '2012-04-10', 'Jl. Blauran, Surabaya', '081234567866', NULL, NULL),
(67, 'photos/karyawan/default.png', '3204123456780067', 'Tri Kusharjanto', 'tri.kusharjanto@example.com', 'Operations', '', 'aktif', '2011-03-05', 'Jl. Lombok, Bandung', '081234567867', NULL, NULL),
(68, 'photos/karyawan/default.png', '3204123456780068', 'Minarti Timur', 'minarti.timur@example.com', 'Sales', 'manager', 'aktif', '2010-02-01', 'Jl. Dharmawangsa, Jakarta', '081234567868', NULL, NULL),
(69, 'photos/karyawan/default.png', '3204123456780069', 'Hariyanto Arbi', 'hariyanto.arbi@example.com', 'IT Support', '', 'aktif', '2023-09-19', 'Jl. Tidar, Surabaya', '081234567869', NULL, NULL),
(70, 'photos/karyawan/default.png', '3204123456780070', 'Joko Suprianto', 'joko.suprianto@example.com', 'Engineering', '', 'aktif', '2022-03-23', 'Jl. Jawa, Bandung', '081234567870', NULL, NULL),
(71, 'photos/karyawan/default.png', '3204123456780071', 'Hendrawan', 'hendrawan@example.com', 'Marketing', '', 'aktif', '2021-07-17', 'Jl. Cipete, Jakarta', '081234567871', NULL, NULL),
(72, 'photos/karyawan/default.png', '3204123456780072', 'Marleve Mainaky', 'marleve.mainaky@example.com', 'Finance', '', 'aktif', '2020-11-11', 'Jl. Kranggan, Surabaya', '081234567872', NULL, NULL),
(73, 'photos/karyawan/default.png', '3204123456780073', 'Luluk Hadiyanto', 'luluk.hadiyanto@example.com', 'Human Resources', '', 'aktif', '2019-02-28', 'Jl. Flores, Bandung', '081234567873', NULL, NULL),
(74, 'photos/karyawan/default.png', '3204123456780074', 'Alvent Yulianto', 'alvent.yulianto@example.com', 'Operations', '', 'aktif', '2018-06-26', 'Jl. Pondok Indah, Jakarta', '081234567874', NULL, NULL),
(75, 'photos/karyawan/default.png', '3204123456780075', 'Markis Kido', 'markis.kido@example.com', 'Sales', '', 'aktif', '2017-10-30', 'Jl. Kapas Krampung, Surabaya', '081234567875', NULL, NULL),
(76, 'photos/karyawan/default.png', '3204123456780076', 'Hendra Setiawan', 'hendra.setiawan@example.com', 'IT Support', '', 'aktif', '2016-12-25', 'Jl. Bali, Bandung', '081234567876', NULL, NULL),
(77, 'photos/karyawan/default.png', '3204123456780077', 'Mohammad Ahsan', 'mohammad.ahsan@example.com', 'Engineering', '', 'aktif', '2015-11-20', 'Jl. Pluit, Jakarta', '081234567877', NULL, NULL),
(78, 'photos/karyawan/default.png', '3204123456780078', 'Liliyana Natsir', 'liliyana.natsir@example.com', 'Marketing', 'manager', 'aktif', '2014-10-15', 'Jl. Kenjeran, Surabaya', '081234567878', NULL, NULL),
(79, 'photos/karyawan/default.png', '3204123456780079', 'Tontowi Ahmad', 'tontowi.ahmad@example.com', 'Finance', 'manager', 'aktif', '2013-09-10', 'Jl. Timor, Bandung', '081234567879', NULL, NULL),
(80, 'photos/karyawan/default.png', '3204123456780080', 'Debby Susanto', 'debby.susanto@example.com', 'Human Resources', '', 'aktif', '2012-08-05', 'Jl. Kelapa Gading, Jakarta', '081234567880', NULL, NULL),
(81, 'photos/karyawan/default.png', '3204123456780081', 'Praveen Jordan', 'praveen.jordan@example.com', 'Operations', '', 'aktif', '2018-02-13', 'Jl. Rungkut, Surabaya', '081234567881', NULL, NULL),
(82, 'photos/karyawan/default.png', '3204123456780082', 'Melati Daeva', 'melati.daeva@example.com', 'Sales', '', 'aktif', '2019-03-14', 'Jl. Ambon, Bandung', '081234567882', NULL, NULL),
(83, 'photos/karyawan/default.png', '3204123456780083', 'Kevin Sanjaya', 'kevin.sanjaya@example.com', 'IT Support', '', 'aktif', '2017-05-18', 'Jl. Puri Indah, Jakarta', '081234567883', NULL, NULL),
(84, 'photos/karyawan/default.png', '3204123456780084', 'Marcus Gideon', 'marcus.gideon@example.com', 'Engineering', 'manager', 'aktif', '2016-06-19', 'Jl. Wiyung, Surabaya', '081234567884', NULL, NULL),
(85, 'photos/karyawan/default.png', '3204123456780085', 'Fajar Alfian', 'fajar.alfian@example.com', 'Marketing', '', 'aktif', '2020-08-21', 'Jl. Bangka, Bandung', '081234567885', NULL, NULL),
(86, 'photos/karyawan/default.png', '3204123456780086', 'Rian Ardianto', 'rian.ardianto@example.com', 'Finance', '', 'aktif', '2021-09-22', 'Jl. Cilandak, Jakarta', '081234567886', NULL, NULL),
(87, 'photos/karyawan/default.png', '3204123456780087', 'Apriyani Rahayu', 'apriyani.rahayu@example.com', 'Human Resources', '', 'aktif', '2022-10-23', 'Jl. Lontar, Surabaya', '081234567887', NULL, NULL),
(88, 'photos/karyawan/default.png', '3204123456780088', 'Greysia Polii', 'greysia.polii@example.com', 'Operations', 'manager', 'aktif', '2010-01-01', 'Jl. Belitung, Bandung', '081234567888', NULL, NULL),
(89, 'photos/karyawan/default.png', '3204123456780089', 'Jonatan Christie', 'jonatan.christie@example.com', 'Sales', '', 'aktif', '2018-12-01', 'Jl. PIK, Jakarta', '081234567889', NULL, NULL),
(90, 'photos/karyawan/default.png', '3204123456780090', 'Anthony Ginting', 'anthony.ginting@example.com', 'IT Support', 'manager', 'aktif', '2017-11-02', 'Jl. Citraland, Surabaya', '081234567890', NULL, NULL),
(91, 'photos/karyawan/default.png', '3204123456780091', 'Shesar Hiren', 'shesar.hiren@example.com', 'Engineering', '', 'aktif', '2023-08-10', 'Jl. Banda, Bandung', '081234567891', NULL, NULL),
(92, 'photos/karyawan/default.png', '3204123456780092', 'Gregoria Mariska', 'gregoria.mariska@example.com', 'Marketing', '', 'aktif', '2022-07-15', 'Jl. BSD, Tangerang', '081234567892', NULL, NULL),
(93, 'photos/karyawan/default.png', '3204123456780093', 'Fitriani', 'fitriani@example.com', 'Finance', '', 'aktif', '2021-06-20', 'Jl. Graha Famili, Surabaya', '081234567893', NULL, NULL),
(94, 'photos/karyawan/default.png', '3204123456780094', 'Ruselli Hartawan', 'ruselli.hartawan@example.com', 'Human Resources', '', 'aktif', '2020-05-25', 'Jl. Seram, Bandung', '081234567894', NULL, NULL),
(95, 'photos/karyawan/default.png', '3204123456780095', 'Gloria Widjaja', 'gloria.widjaja@example.com', 'Operations', '', 'aktif', '2019-04-30', 'Jl. Alam Sutera, Tangerang', '081234567895', NULL, NULL),
(96, 'photos/karyawan/default.png', '3204123456780096', 'Hafiz Faizal', 'hafiz.faizal@example.com', 'Sales', '', 'aktif', '2018-03-25', 'Jl. Pakuwon, Surabaya', '081234567896', NULL, NULL),
(97, 'photos/karyawan/default.png', '3204123456780097', 'Rinov Rivaldy', 'rinov.rivaldy@example.com', 'IT Support', '', 'aktif', '2023-10-05', 'Jl. Sumbawa, Bandung', '081234567897', NULL, NULL),
(98, 'photos/karyawan/default.png', '3204123456780098', 'Pitha Mentari', 'pitha.mentari@example.com', 'Engineering', '', 'aktif', '2022-11-10', 'Jl. Gading Serpong, Tangerang', '081234567898', NULL, NULL),
(99, 'photos/karyawan/default.png', '3204123456780099', 'Leo Rolly', 'leo.rolly@example.com', 'Marketing', '', 'aktif', '2021-12-15', 'Jl. Dharmahusada, Surabaya', '081234567899', NULL, NULL),
(100, 'photos/karyawan/default.png', '3204123456780100', 'Daniel Marthin', 'daniel.marthin@example.com', 'Finance', '', 'aktif', '2020-01-20', 'Jl. Dipatiukur, Bandung', '081234567900', NULL, NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2025_07_21_132746_create_nama_tabel', 1),
(5, '2025_07_21_133009_create_attendances_table', 1),
(6, '2025_07_21_143207_add_username_and_role_to_users_table', 1),
(7, '2025_07_25_155504_add_photo_to_master_karyawan_table', 1),
(8, '2025_08_11_143714_create_personal_access_tokens_table', 1),
(9, '2025_08_12_135909_add_settings_to_users_table', 1);

-- --------------------------------------------------------

--
-- Struktur dari tabel `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) NOT NULL,
  `tokenable_id` bigint(20) UNSIGNED NOT NULL,
  `name` text NOT NULL,
  `token` varchar(64) NOT NULL,
  `abilities` text DEFAULT NULL,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('4KKASHmXrbDinFRf9uIu6HRC7qMeu2Y5cIlhg3Rk', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiTEd0OGQxTUc0aGFXa1VBNzY0d0Q5WWxEWHBvcmMzQ2NTQjY2SDRpUCI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6NDI6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9rZXRlcmFuZ2FuLWtlaGFkaXJhbiI7fXM6NTA6ImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjtpOjE7fQ==', 1755077280);

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `settings` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`settings`)),
  `username` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `role` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `settings`, `username`, `email_verified_at`, `password`, `role`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'admin', 'hamidabdulaziz36@gmail.com', NULL, 'Admin', NULL, '$2y$12$xL181ZwKMZzsUMMcvVD9e.bOsVwpECNkkACN0sONv4rIqpB9ISK2O', 'admin', 'xpxXvAuhaYGDQvlJk31BhJbbHk8LFipwDvBS2Ix2XwBlqxDrpkR4SlRh5sw1', '2025-08-12 21:02:02', '2025-08-12 21:02:02');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `absensi`
--
ALTER TABLE `absensi`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `attendances`
--
ALTER TABLE `attendances`
  ADD PRIMARY KEY (`id`),
  ADD KEY `attendances_employee_id_foreign` (`employee_id`);

--
-- Indeks untuk tabel `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`);

--
-- Indeks untuk tabel `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`);

--
-- Indeks untuk tabel `employees`
--
ALTER TABLE `employees`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `employees_nip_unique` (`nip`),
  ADD UNIQUE KEY `employees_rfid_uid_unique` (`rfid_uid`);

--
-- Indeks untuk tabel `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indeks untuk tabel `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indeks untuk tabel `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `master_karyawan`
--
ALTER TABLE `master_karyawan`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `master_karyawan_nik_unique` (`nik`),
  ADD UNIQUE KEY `master_karyawan_email_unique` (`email`);

--
-- Indeks untuk tabel `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indeks untuk tabel `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`),
  ADD KEY `personal_access_tokens_expires_at_index` (`expires_at`);

--
-- Indeks untuk tabel `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`),
  ADD UNIQUE KEY `users_username_unique` (`username`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `absensi`
--
ALTER TABLE `absensi`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT untuk tabel `attendances`
--
ALTER TABLE `attendances`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `employees`
--
ALTER TABLE `employees`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `master_karyawan`
--
ALTER TABLE `master_karyawan`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=101;

--
-- AUTO_INCREMENT untuk tabel `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT untuk tabel `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `attendances`
--
ALTER TABLE `attendances`
  ADD CONSTRAINT `attendances_employee_id_foreign` FOREIGN KEY (`employee_id`) REFERENCES `employees` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
