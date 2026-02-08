-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Feb 08, 2026 at 09:38 AM
-- Server version: 8.0.30
-- PHP Version: 8.2.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_peminjaman`
--

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int UNSIGNED NOT NULL,
  `nama_kategori` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `prefix` varchar(10) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `deskripsi` text COLLATE utf8mb4_general_ci,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `nama_kategori`, `prefix`, `deskripsi`, `created_at`, `updated_at`) VALUES
(1, 'Elektronik', NULL, 'INI ELEKTRONIK', '2026-02-07 16:16:05', '2026-02-07 16:16:05'),
(2, 'MEKANIKA', NULL, '', '2026-02-07 16:41:43', '2026-02-07 16:41:43');

-- --------------------------------------------------------

--
-- Table structure for table `items`
--

CREATE TABLE `items` (
  `id` int UNSIGNED NOT NULL,
  `category_id` int UNSIGNED NOT NULL,
  `nama_barang` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `kode_barang` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  `stok` int NOT NULL DEFAULT '1',
  `foto` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `status` enum('Tersedia','Dipinjam','Rusak') COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'Tersedia',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `items`
--

INSERT INTO `items` (`id`, `category_id`, `nama_barang`, `kode_barang`, `stok`, `foto`, `status`, `created_at`, `updated_at`) VALUES
(7, 1, 'Proyektor', '727093735084', 9, '1770525745_4e716f61158f1c3e0cf6.jpeg', 'Dipinjam', '2026-02-08 04:42:25', '2026-02-08 06:31:01'),
(8, 2, 'Makanan', '123516830649', 1, '1770538840_e58db8a6e03a147716da.jpg', 'Tersedia', '2026-02-08 08:20:40', '2026-02-08 08:20:40'),
(9, 2, 'el maja', '291517271509', 2, '1770541659_c5d115a2d1b2b65ed5e2.jpg', 'Dipinjam', '2026-02-08 09:07:39', '2026-02-08 09:07:39');

-- --------------------------------------------------------

--
-- Table structure for table `loans`
--

CREATE TABLE `loans` (
  `id` int NOT NULL,
  `user_id` int NOT NULL,
  `item_id` int NOT NULL,
  `peminjam_name` varchar(100) NOT NULL,
  `peminjam_kelas` varchar(20) NOT NULL,
  `keperluan` text,
  `jam_mulai` datetime NOT NULL,
  `jam_selesai` datetime NOT NULL,
  `status_peminjaman` enum('Pending','Dipinjam','Menunggu Pengembalian','Selesai','Ditolak') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'Pending',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `loans`
--

INSERT INTO `loans` (`id`, `user_id`, `item_id`, `peminjam_name`, `peminjam_kelas`, `keperluan`, `jam_mulai`, `jam_selesai`, `status_peminjaman`, `created_at`, `updated_at`) VALUES
(1, 2, 4, 'Ajmil', 'XII RPL 2', NULL, '2026-02-08 15:20:00', '2026-02-09 05:20:00', 'Menunggu Pengembalian', '2026-02-07 12:20:59', '2026-02-08 04:57:22'),
(2, 3, 7, 'RIziki Putra', 'XII IPA 2', NULL, '2026-02-08 11:43:00', '2026-02-08 11:46:00', 'Selesai', '2026-02-07 21:44:50', '2026-02-07 22:38:55'),
(3, 3, 7, 'Malika', 'XII IPS 1', NULL, '2026-02-08 12:39:00', '2026-02-08 12:41:00', 'Selesai', '2026-02-07 22:40:03', '2026-02-07 22:49:09'),
(5, 3, 7, 'Ajmil', 'XII IPA 1', NULL, '2026-02-08 13:30:00', '2026-02-08 13:33:00', 'Menunggu Pengembalian', '2026-02-07 23:30:37', '2026-02-08 00:20:04'),
(6, 2, 9, 'mil', '12 IPA', NULL, '2026-02-08 16:09:00', '2026-03-11 16:09:00', 'Pending', '2026-02-08 02:09:11', '2026-02-08 02:09:11');

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` bigint UNSIGNED NOT NULL,
  `version` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `class` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `group` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `namespace` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `time` int NOT NULL,
  `batch` int UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `version`, `class`, `group`, `namespace`, `time`, `batch`) VALUES
(1, '2026-02-07-140553', 'App\\Database\\Migrations\\CreateCategoriesTable', 'default', 'App', 1770479082, 1),
(2, '2026-02-07-140729', 'App\\Database\\Migrations\\CreateItemsTable', 'default', 'App', 1770479082, 1),
(3, '2026-02-07-162818', 'App\\Database\\Migrations\\AddPrefixToCategories', 'default', 'App', 1770481724, 2),
(4, '2026-02-07-183705', 'App\\Database\\Migrations\\CreateUsersTable', 'default', 'App', 1770489715, 3);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int UNSIGNED NOT NULL,
  `name` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `email` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `role` enum('admin','user') COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'user',
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `role`, `created_at`, `updated_at`) VALUES
(1, 'Admin Sekolah', 'admin@sekolah.com', '$2y$10$hMBH2M.F.c58nte60aaXH.kSCJX9VspDGEHY9yz1SCbzJdT2DPasC', 'admin', NULL, NULL),
(2, 'Siswa User', 'siswa@sekolah.com', '$2y$10$1d5G/elXQEimnH1P1N5.C.4Xgw4tIh.a0hixMmWCzHOccuPSVJQ/m', 'user', NULL, NULL),
(3, 'XII RPL 2', 'RPL2@sekolah.com', '$2y$10$SVQniJRTSHkLCspJff3V0e3Crqfl3MFRBOOcdpiaDvMOWGatTR2SC', 'user', NULL, NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `items`
--
ALTER TABLE `items`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `kode_barang` (`kode_barang`),
  ADD KEY `items_category_id_foreign` (`category_id`);

--
-- Indexes for table `loans`
--
ALTER TABLE `loans`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `items`
--
ALTER TABLE `items`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `loans`
--
ALTER TABLE `loans`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `items`
--
ALTER TABLE `items`
  ADD CONSTRAINT `items_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
