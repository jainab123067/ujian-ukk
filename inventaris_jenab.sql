-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Feb 27, 2026 at 11:35 PM
-- Server version: 8.0.30
-- PHP Version: 8.1.10

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `inventaris_jenab`
--

-- --------------------------------------------------------

--
-- Table structure for table `barang`
--

CREATE TABLE `barang` (
  `id` int NOT NULL,
  `nama_barang` varchar(100) NOT NULL,
  `id_kategori` int NOT NULL,
  `stok` int DEFAULT '0',
  `stok_minimal` int NOT NULL DEFAULT '0',
  `status` enum('aktif','nonaktif') NOT NULL DEFAULT 'aktif',
  `harga` decimal(12,2) DEFAULT '0.00',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `barang`
--

INSERT INTO `barang` (`id`, `nama_barang`, `id_kategori`, `stok`, `stok_minimal`, `status`, `harga`, `created_at`, `updated_at`) VALUES
(3, 'Laptop Lenovo ThinkPad', 3, 12, 0, 'aktif', '300000.00', '2026-01-20 03:39:48', '2026-02-25 02:06:24'),
(4, 'Keyboard Mechanical', 1, 7, 0, 'aktif', '450000.00', '2026-01-20 03:43:41', '2026-02-25 02:05:26'),
(5, 'Mouse Wireless', 3, 6, 0, 'aktif', '145000.00', '2026-01-21 01:50:49', '2026-02-25 02:05:17'),
(13, 'gantungan tas', 4, 17, 20, 'aktif', '20000.00', '2026-01-24 01:22:45', '2026-02-25 02:06:01'),
(14, 'air kelimutu', 5, 7, 15, 'aktif', '22000.00', '2026-01-24 01:28:00', '2026-01-24 01:46:14'),
(15, 'Mie Goreng', 5, 15, 20, 'aktif', '123000.00', '2026-02-02 00:03:09', '2026-02-04 05:00:12'),
(17, 'cincin', 4, 3, 0, 'aktif', '12000.00', '2026-02-25 03:12:45', '2026-02-25 03:12:45'),
(18, 'mikako', 5, 5, 0, 'aktif', '2000.00', '2026-02-25 03:16:33', '2026-02-25 03:16:33');

-- --------------------------------------------------------

--
-- Table structure for table `kategori`
--

CREATE TABLE `kategori` (
  `id` int NOT NULL,
  `nama_kategori` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `kategori`
--

INSERT INTO `kategori` (`id`, `nama_kategori`) VALUES
(1, 'Elektronik'),
(2, 'ATK'),
(3, 'Peralatan Kantor'),
(4, 'Aksesoris'),
(5, 'Konsumsi');

-- --------------------------------------------------------

--
-- Table structure for table `transaksi`
--

CREATE TABLE `transaksi` (
  `id` int NOT NULL,
  `id_barang` int NOT NULL,
  `jenis_transaksi` enum('masuk','keluar') NOT NULL,
  `jumlah` int NOT NULL,
  `tanggal_transaksi` datetime DEFAULT CURRENT_TIMESTAMP,
  `keterangan` text
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `transaksi`
--

INSERT INTO `transaksi` (`id`, `id_barang`, `jenis_transaksi`, `jumlah`, `tanggal_transaksi`, `keterangan`) VALUES
(2, 4, 'masuk', 2, '2026-01-20 11:44:21', 'Pengadaan lab komputer'),
(4, 13, 'masuk', 5, '2026-01-24 09:36:24', 'pembaharuan'),
(5, 14, 'keluar', 3, '2026-01-24 09:46:14', 'hbi'),
(6, 13, 'keluar', 4, '2026-02-02 08:03:43', 'pengiriman ke customer'),
(7, 3, 'masuk', 4, '2026-02-03 14:12:44', 'Di Pinjam'),
(8, 15, 'masuk', 3, '2026-02-04 13:00:12', 'baru'),
(9, 13, 'masuk', 4, '2026-02-25 10:06:01', 'barang baru'),
(10, 3, 'keluar', 3, '2026-02-25 10:06:24', 'di pakai');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `created_at`) VALUES
(1, 'jenab', '$2y$10$Z1Ch9s2bRmHUquAB761B0OXvRgU25xDb9l4pUF67GZpLvIdgSw/z2', '2026-01-20 02:15:00');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `barang`
--
ALTER TABLE `barang`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_barang_kategori` (`id_kategori`);

--
-- Indexes for table `kategori`
--
ALTER TABLE `kategori`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `transaksi`
--
ALTER TABLE `transaksi`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_barang` (`id_barang`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `barang`
--
ALTER TABLE `barang`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `kategori`
--
ALTER TABLE `kategori`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `transaksi`
--
ALTER TABLE `transaksi`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `barang`
--
ALTER TABLE `barang`
  ADD CONSTRAINT `fk_barang_kategori` FOREIGN KEY (`id_kategori`) REFERENCES `kategori` (`id`);

--
-- Constraints for table `transaksi`
--
ALTER TABLE `transaksi`
  ADD CONSTRAINT `transaksi_ibfk_1` FOREIGN KEY (`id_barang`) REFERENCES `barang` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
