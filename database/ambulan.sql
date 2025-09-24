-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jul 19, 2025 at 05:42 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `ambulan`
--

-- --------------------------------------------------------

--
-- Table structure for table `data_ambulans`
--

CREATE TABLE `data_ambulans` (
  `id_ambulans` int(11) NOT NULL,
  `mobil` varchar(100) NOT NULL,
  `plat` varchar(100) NOT NULL,
  `status` enum('tersedia','tidak tersedia') NOT NULL DEFAULT 'tersedia',
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `data_ambulans`
--

INSERT INTO `data_ambulans` (`id_ambulans`, `mobil`, `plat`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Audi R8', 'A 12 PDG', 'tersedia', '2025-07-18 00:07:47', '2025-07-19 15:02:27'),
(2, 'BMW M4 Competition', 'D 12 XD', 'tidak tersedia', '2025-07-18 00:08:25', '2025-07-19 15:02:50'),
(3, 'APV', 'B 4131 LWH', 'tidak tersedia', '2025-07-19 16:17:22', '2025-07-19 15:02:25'),
(4, 'X-Pander', 'A 1771 RLH', 'tersedia', '2025-07-19 16:24:44', '2025-07-19 09:24:44'),
(5, 'Xenia', 'T 313 BSR', 'tidak tersedia', '2025-07-19 22:36:49', '2025-07-19 15:37:59');

-- --------------------------------------------------------

--
-- Table structure for table `data_operational`
--

CREATE TABLE `data_operational` (
  `id_operational` int(11) NOT NULL,
  `id_ambulans` int(11) NOT NULL,
  `id_user` int(11) NOT NULL,
  `kegiatan` varchar(100) NOT NULL,
  `nominal` varchar(100) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `data_operational`
--

INSERT INTO `data_operational` (`id_operational`, `id_ambulans`, `id_user`, `kegiatan`, `nominal`, `created_at`, `updated_at`) VALUES
(1, 1, 2, 'Ganti Ban', '500000', '2025-07-18 21:39:45', '2025-07-18 14:40:11'),
(2, 2, 2, 'Isi Bensin', '700000', '2025-07-18 21:41:24', '2025-07-18 14:41:24'),
(3, 1, 3, 'cat mobil', '5000000', '2025-07-19 16:01:59', '2025-07-19 09:01:59'),
(4, 4, 5, 'servis bulanan', '10000000', '2025-07-19 16:59:29', '2025-07-19 09:59:29'),
(5, 5, 7, 'nabrak', '600000', '2025-07-19 22:38:35', '2025-07-19 15:38:35');

-- --------------------------------------------------------

--
-- Table structure for table `data_penyewaan`
--

CREATE TABLE `data_penyewaan` (
  `id_penyewaan` int(11) NOT NULL,
  `id_user` int(11) NOT NULL,
  `id_ambulans` int(11) NOT NULL,
  `nominal` varchar(100) NOT NULL,
  `nama_penyewa` varchar(100) NOT NULL,
  `jarak` varchar(100) NOT NULL,
  `bukti` varchar(255) NOT NULL,
  `rute` varchar(100) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `data_penyewaan`
--

INSERT INTO `data_penyewaan` (`id_penyewaan`, `id_user`, `id_ambulans`, `nominal`, `nama_penyewa`, `jarak`, `bukti`, `rute`, `created_at`, `updated_at`) VALUES
(1, 2, 2, '350000', 'Rusdi', '50', 'uploads/bukti/687a529b25157.png', 'Meruya - Pluit', '2025-07-18 20:56:43', '2025-07-18 14:00:48'),
(2, 5, 1, '294000', 'Pico', '42', 'uploads/bukti/687a53066683b.png', 'Sentul - Serpong', '2025-07-18 20:58:30', '2025-07-18 14:00:48'),
(3, 5, 2, '111111', 'Pico', '12', 'uploads/bukti/687a54416f7f3.png', 'Kedoya utara - kedoya barat', '2025-07-18 21:03:45', '2025-07-18 14:04:40'),
(4, 5, 1, '1111111', 'stepi', '16', 'uploads/bukti/687a54b41c508.png', 'Gotham - San Siro', '2025-07-18 21:05:40', '2025-07-18 14:05:40'),
(5, 7, 5, '900000', 'Gibran', '14', 'uploads/bukti/687bbbd7cd782.jpg', 'Sentul - Serpong', '2025-07-19 22:37:59', '2025-07-19 15:37:59');

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `reset_token` varchar(255) DEFAULT NULL,
  `reset_expires` datetime DEFAULT NULL,
  `role` tinyint(1) NOT NULL DEFAULT 0,
  `update_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`id`, `nama`, `email`, `password`, `created_at`, `reset_token`, `reset_expires`, `role`, `update_at`) VALUES
(1, 'Ketua Yayasan', 'irfansyahsw@gmail.com', 'ketua1234', '2025-07-13 19:56:33', NULL, NULL, 1, '2025-07-16 14:51:50'),
(2, 'irfan', 'admin@gmail.com', '12345678', '2025-07-13 19:56:33', NULL, NULL, 0, '2025-07-15 14:30:59'),
(3, 'Arifin', 'arifin@gmail.com', '12345678', '2025-07-16 00:49:19', NULL, NULL, 0, '2025-07-15 17:49:19'),
(5, 'Padang Ganteng', 'padang@gmail.com', '12345677', '2025-07-17 23:11:45', NULL, NULL, 0, '2025-07-17 16:11:45'),
(6, 'Asu', 'asu@gmail.com', '12345678', '2025-07-19 22:33:04', NULL, NULL, 0, '2025-07-19 15:33:04'),
(7, 'Jokowi', 'jokowi@gmail.com', '87456321', '2025-07-19 22:34:19', NULL, NULL, 0, '2025-07-19 15:39:49');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `data_ambulans`
--
ALTER TABLE `data_ambulans`
  ADD PRIMARY KEY (`id_ambulans`);

--
-- Indexes for table `data_operational`
--
ALTER TABLE `data_operational`
  ADD PRIMARY KEY (`id_operational`),
  ADD KEY `fk_operational_user` (`id_user`),
  ADD KEY `fk_operational_ambulans` (`id_ambulans`);

--
-- Indexes for table `data_penyewaan`
--
ALTER TABLE `data_penyewaan`
  ADD PRIMARY KEY (`id_penyewaan`),
  ADD KEY `fk_penyewaan_user` (`id_user`),
  ADD KEY `fk_penyewaan_ambulans` (`id_ambulans`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `data_ambulans`
--
ALTER TABLE `data_ambulans`
  MODIFY `id_ambulans` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `data_operational`
--
ALTER TABLE `data_operational`
  MODIFY `id_operational` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `data_penyewaan`
--
ALTER TABLE `data_penyewaan`
  MODIFY `id_penyewaan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `data_operational`
--
ALTER TABLE `data_operational`
  ADD CONSTRAINT `fk_operational_ambulans` FOREIGN KEY (`id_ambulans`) REFERENCES `data_ambulans` (`id_ambulans`),
  ADD CONSTRAINT `fk_operational_user` FOREIGN KEY (`id_user`) REFERENCES `user` (`id`);

--
-- Constraints for table `data_penyewaan`
--
ALTER TABLE `data_penyewaan`
  ADD CONSTRAINT `fk_penyewaan_ambulans` FOREIGN KEY (`id_ambulans`) REFERENCES `data_ambulans` (`id_ambulans`),
  ADD CONSTRAINT `fk_penyewaan_user` FOREIGN KEY (`id_user`) REFERENCES `user` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
