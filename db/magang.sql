-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 11 Agu 2025 pada 16.46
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
(4, 'https://i.pravatar.cc/150?u=nyoman.narpati@example.com', '5256145213790738', 'Hafshah Queen Aryani S.IP', 'nyoman.narpati@example.com', 'IT', 'manager', 'cuti', '2023-03-24', 'Kpg. Bakau No. 201, Padangpanjang 98455, Sumsel', '(+62) 675 3345 1128', '2025-08-08 00:05:13', '2025-08-08 00:05:13'),
(5, 'https://i.pravatar.cc/150?u=panji06@example.net', '5300882618524809', 'Genta Hariyah', 'panji06@example.net', 'Finance', 'manager', 'cuti', '2025-06-04', 'Jr. Bakaru No. 278, Medan 12916, Gorontalo', '(+62) 816 9408 3116', '2025-08-08 00:05:13', '2025-08-08 00:05:13'),
(6, 'https://i.pravatar.cc/150?u=hendri.permata@example.net', '0965734493563709', 'Kusuma Nashiruddin', 'hendri.permata@example.net', 'Finance', 'manager', 'aktif', '2020-12-01', 'Gg. Sutoyo No. 368, Bau-Bau 12553, Kalteng', '0927 5562 702', '2025-08-08 00:05:13', '2025-08-08 00:05:13'),
(7, 'https://i.pravatar.cc/150?u=rina.utama@example.com', '7341446465591734', 'Reza Siregar', 'rina.utama@example.com', 'Finance', 'karyawan', 'cuti', '2022-01-19', 'Psr. Elang No. 736, Sukabumi 19143, Kaltim', '(+62) 533 3761 3966', '2025-08-08 00:05:13', '2025-08-08 00:05:13'),
(8, 'https://i.pravatar.cc/150?u=dprasetya@example.org', '5214475953369524', 'Citra Laksita', 'dprasetya@example.org', 'Finance', 'manager', 'cuti', '2022-10-28', 'Jr. Achmad No. 861, Sukabumi 34467, NTT', '(+62) 358 8317 0764', '2025-08-08 00:05:13', '2025-08-08 00:05:13'),
(9, 'https://i.pravatar.cc/150?u=dongoran.sari@example.net', '6964834235855937', 'Putri Usamah', 'dongoran.sari@example.net', 'HRD', 'karyawan', 'aktif', '2023-01-13', 'Psr. Sentot Alibasa No. 381, Prabumulih 36430, Sumsel', '(+62) 456 8836 778', '2025-08-08 00:05:13', '2025-08-08 00:05:13'),
(10, 'https://i.pravatar.cc/150?u=uwais.fitriani@example.net', '3074259035055745', 'Silvia Zulaika', 'uwais.fitriani@example.net', 'HRD', 'karyawan', 'aktif', '2021-11-23', 'Gg. Taman No. 306, Pangkal Pinang 11464, Kaltim', '0470 9753 4272', '2025-08-08 00:05:13', '2025-08-08 00:05:13'),
(11, 'https://i.pravatar.cc/150?u=jatmiko.nasyiah@example.org', '9079581946900500', 'Safina Permata', 'jatmiko.nasyiah@example.org', 'HRD', 'hrd', 'aktif', '2024-04-26', 'Psr. Abdullah No. 677, Kendari 70229, Papua', '0800 7089 8904', '2025-08-08 00:05:13', '2025-08-08 00:05:13'),
(12, 'https://i.pravatar.cc/150?u=napitupulu.agnes@example.net', '5000593498578596', 'Maman Damu Putra S.E.', 'napitupulu.agnes@example.net', 'HRD', 'manager', 'aktif', '2023-04-09', 'Psr. Sukabumi No. 330, Administrasi Jakarta Selatan 26480, Aceh', '0815 144 037', '2025-08-08 00:05:13', '2025-08-08 00:05:13'),
(13, 'https://i.pravatar.cc/150?u=zulkarnain.febi@example.org', '1377858605415038', 'Adika Saputra', 'zulkarnain.febi@example.org', 'Marketing', 'hrd', 'aktif', '2024-02-11', 'Dk. Ki Hajar Dewantara No. 939, Payakumbuh 44337, Gorontalo', '0805 434 379', '2025-08-08 00:05:13', '2025-08-08 00:05:13'),
(14, 'https://i.pravatar.cc/150?u=intan63@example.net', '3647794051129475', 'Nrima Pangestu', 'intan63@example.net', 'Marketing', 'karyawan', 'aktif', '2025-02-02', 'Ki. Lada No. 250, Makassar 62263, Gorontalo', '(+62) 972 2229 0858', '2025-08-08 00:05:13', '2025-08-08 00:05:13'),
(15, 'https://i.pravatar.cc/150?u=heru45@example.org', '7688602464727607', 'Okta Daru Kuswoyo', 'heru45@example.org', 'Marketing', 'hrd', 'cuti', '2022-01-16', 'Jr. Cokroaminoto No. 496, Banda Aceh 16868, Sulbar', '0880 8442 576', '2025-08-08 00:05:13', '2025-08-08 00:05:13'),
(16, 'https://i.pravatar.cc/150?u=rahmawati.karta@example.org', '8401365450144214', 'Digdaya Waskita', 'rahmawati.karta@example.org', 'Marketing', 'karyawan', 'tidak_aktif', '2022-03-22', 'Dk. M.T. Haryono No. 587, Depok 37216, Aceh', '0267 1723 3604', '2025-08-08 00:05:13', '2025-08-08 00:05:13'),
(17, 'https://i.pravatar.cc/150?u=irawan.vicky@example.net', '7926314007674138', 'Amelia Nuraini S.I.Kom', 'irawan.vicky@example.net', 'Sales', 'hrd', 'tidak_aktif', '2020-12-25', 'Gg. Reksoninten No. 125, Tanjungbalai 17833, Sumsel', '(+62) 791 1152 734', '2025-08-08 00:05:13', '2025-08-08 00:05:13'),
(18, 'https://i.pravatar.cc/150?u=vhalim@example.org', '2476744642140251', 'Saadat Haryanto', 'vhalim@example.org', 'Sales', 'manager', 'tidak_aktif', '2021-07-30', 'Jr. Diponegoro No. 894, Pekanbaru 39804, Sulut', '0865 0006 078', '2025-08-08 00:05:13', '2025-08-08 00:05:13'),
(19, 'https://i.pravatar.cc/150?u=budi88@example.org', '1887985313825859', 'Karya Lazuardi', 'budi88@example.org', 'Sales', 'karyawan', 'tidak_aktif', '2025-05-23', 'Jr. Baranangsiang No. 422, Blitar 87231, Sultra', '0533 8978 2896', '2025-08-08 00:05:13', '2025-08-08 00:05:13'),
(20, 'https://i.pravatar.cc/150?u=habibi.cecep@example.com', '4073375093685945', 'Queen Kuswandari', 'habibi.cecep@example.com', 'Sales', 'hrd', 'aktif', '2021-12-27', 'Jln. Sam Ratulangi No. 804, Pariaman 57479, NTB', '0721 2710 582', '2025-08-08 00:05:13', '2025-08-08 00:05:13'),
(21, 'https://i.pravatar.cc/150?u=jyuliarti@example.net', '3327899992503768', 'Harja Kenes Mandala S.Pt', 'jyuliarti@example.net', 'Engineer', 'karyawan', 'cuti', '2021-02-25', 'Jln. Arifin No. 297, Surakarta 68655, Banten', '0447 9340 252', '2025-08-08 00:05:13', '2025-08-08 00:05:13'),
(22, 'https://i.pravatar.cc/150?u=suryono.irma@example.com', '8099185412971804', 'Belinda Yunita Lestari', 'suryono.irma@example.com', 'Engineer', 'manager', 'cuti', '2021-07-11', 'Jr. Bappenas No. 929, Subulussalam 77087, Kaltim', '0524 5791 674', '2025-08-08 00:05:13', '2025-08-08 00:05:13'),
(23, 'https://i.pravatar.cc/150?u=vivi.sihombing@example.net', '1015473397636914', 'Asman Kenzie Widodo', 'vivi.sihombing@example.net', 'Engineer', 'karyawan', 'cuti', '2022-11-23', 'Ki. Mahakam No. 277, Administrasi Jakarta Selatan 43094, Sulbar', '(+62) 506 7457 8781', '2025-08-08 00:05:13', '2025-08-08 00:05:13'),
(24, 'https://i.pravatar.cc/150?u=wage.purwanti@example.com', '5393761303292151', 'Shania Handayani S.Kom', 'wage.purwanti@example.com', 'Engineer', 'manager', 'aktif', '2023-01-11', 'Ds. B.Agam Dlm No. 376, Bogor 94832, Sumbar', '(+62) 994 6689 766', '2025-08-08 00:05:13', '2025-08-08 00:05:13'),
(25, 'https://i.pravatar.cc/150?u=xsafitri@example.org', '8731870416425296', 'Cakrawangsa Sinaga', 'xsafitri@example.org', 'Engineer', 'karyawan', 'tidak_aktif', '2022-03-18', 'Kpg. Sadang Serang No. 118, Gunungsitoli 96576, Malut', '(+62) 397 7979 003', '2025-08-08 00:05:13', '2025-08-08 00:05:13'),
(26, 'https://i.pravatar.cc/150?u=laksana.nababan@example.net', '3214533096978913', 'Ciaobella Nova Puspasari', 'laksana.nababan@example.net', 'Product', 'hrd', 'tidak_aktif', '2022-02-01', 'Ds. Cemara No. 363, Pekanbaru 64073, NTT', '(+62) 897 641 092', '2025-08-08 00:05:13', '2025-08-08 00:05:13'),
(27, 'https://i.pravatar.cc/150?u=among39@example.org', '8541128984765411', 'Gina Vanesa Wastuti', 'among39@example.org', 'Product', 'karyawan', 'tidak_aktif', '2023-01-10', 'Dk. Hayam Wuruk No. 848, Tasikmalaya 75117, Riau', '0277 9633 196', '2025-08-08 00:05:13', '2025-08-08 00:05:13'),
(28, 'https://i.pravatar.cc/150?u=pangestu.gunarto@example.org', '1993039809684257', 'Rahmi Haryanti', 'pangestu.gunarto@example.org', 'Product', 'manager', 'cuti', '2024-05-30', 'Jln. Baya Kali Bungur No. 893, Pariaman 59240, Riau', '0219 8542 4906', '2025-08-08 00:05:13', '2025-08-08 00:05:13'),
(29, 'https://i.pravatar.cc/150?u=raden.aryani@example.org', '9783585022624660', 'Artawan Putra', 'raden.aryani@example.org', 'Product', 'manager', 'aktif', '2021-12-05', 'Dk. Bagonwoto  No. 453, Surabaya 24489, Sultra', '0505 2494 2106', '2025-08-08 00:05:13', '2025-08-08 00:05:13'),
(30, 'https://i.pravatar.cc/150?u=hsihotang@example.org', '7784263121755996', 'Devi Handayani', 'hsihotang@example.org', 'Product', 'karyawan', 'cuti', '2025-05-27', 'Psr. Eka No. 430, Binjai 56858, NTB', '0694 6249 5271', '2025-08-08 00:05:13', '2025-08-08 00:05:13');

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
(8, '2025_08_08_042534_create_personal_access_tokens_table', 1);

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
('xKZyCrUSd9EyutCZEtLGjx3k83UfezE3sw3VGKPv', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', 'YTo1OntzOjY6Il90b2tlbiI7czo0MDoiVEQyMTc1Mjg4MTRzS3pCclZJWXN2amVhY0JxOFUwY0p4RlhjcEZvOCI7czozOiJ1cmwiO2E6MDp7fXM6OToiX3ByZXZpb3VzIjthOjE6e3M6MzoidXJsIjtzOjQ2OiJodHRwOi8vMTI3LjAuMC4xOjgwMDAva2V0ZXJhbmdhbi1rZWhhZGlyYW4vcGRmIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo1MDoibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiO2k6MTt9', 1754641112);

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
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

INSERT INTO `users` (`id`, `name`, `email`, `username`, `email_verified_at`, `password`, `role`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'admin', 'admin@example.com', 'admin', NULL, '$2y$12$Es7iici55pAznEs3IeC1EegYlCHsbxOqQZ2Psx0jg5ypcCROo04s6', 'admin', NULL, '2025-08-08 00:05:13', '2025-08-08 00:05:13');

--
-- Indexes for dumped tables
--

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
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT untuk tabel `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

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
