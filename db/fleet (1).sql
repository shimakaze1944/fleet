-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Jul 05, 2026 at 12:03 AM
-- Server version: 10.4.28-MariaDB
-- PHP Version: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `fleet`
--

-- --------------------------------------------------------

--
-- Table structure for table `claim_bbm`
--

CREATE TABLE `claim_bbm` (
  `id` int(11) NOT NULL,
  `tanggal_claim` date NOT NULL,
  `nama_pengguna` varchar(100) NOT NULL,
  `departemen_pengguna` varchar(50) NOT NULL,
  `kota` varchar(30) NOT NULL,
  `tipe_kendaraan` enum('R2','R4') NOT NULL,
  `nomor_polisi` varchar(20) NOT NULL,
  `jenis_bbm` varchar(20) NOT NULL,
  `nominal` decimal(10,2) NOT NULL,
  `jumlah_liter` decimal(10,2) NOT NULL,
  `foto_km` varchar(255) NOT NULL,
  `foto_struk` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `kendaraan_id` int(11) DEFAULT NULL,
  `transaksi_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `kendaraan`
--

CREATE TABLE `kendaraan` (
  `id` int(11) NOT NULL,
  `merk` varchar(100) NOT NULL,
  `tipe` enum('R2','R4') NOT NULL,
  `nomor_polisi` varchar(20) NOT NULL,
  `kota` varchar(30) NOT NULL,
  `status` enum('AVAILABLE','OUT') NOT NULL DEFAULT 'AVAILABLE',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `kendaraan`
--

INSERT INTO `kendaraan` (`id`, `merk`, `tipe`, `nomor_polisi`, `kota`, `status`, `created_at`) VALUES
(1, 'HONDA REVO', 'R2', 'B 6763 VNM', 'Bekasi', 'AVAILABLE', '2026-07-04 20:39:54'),
(2, 'HONDA REVO', 'R2', 'B 6469 VKN', 'Jakarta', 'AVAILABLE', '2026-07-04 20:39:54'),
(3, 'HONDA REVO', 'R2', 'B 6270 VXV', 'Jakarta', 'AVAILABLE', '2026-07-04 20:39:54'),
(4, 'HONDA REVO', 'R2', 'B 6177 VMA', 'Jakarta', 'AVAILABLE', '2026-07-04 20:39:54'),
(5, 'HONDA REVO', 'R2', 'B 6828 VGG', 'Jakarta', 'AVAILABLE', '2026-07-04 20:39:54'),
(6, 'HONDA REVO', 'R2', 'L 2148 IA', 'Surabaya', 'AVAILABLE', '2026-07-04 20:39:54'),
(7, 'HONDA REVO', 'R2', 'L 2150 IA', 'Surabaya', 'AVAILABLE', '2026-07-04 20:39:54'),
(8, 'HONDA REVO', 'R2', 'L 2235 BBG', 'Surabaya', 'AVAILABLE', '2026-07-04 20:39:54'),
(9, 'HONDA REVO', 'R2', 'L 3358 PS', 'Surabaya', 'AVAILABLE', '2026-07-04 20:39:54'),
(10, 'HONDA BEAT', 'R2', 'L 5988 BBG', 'Surabaya', 'AVAILABLE', '2026-07-04 20:39:54'),
(11, 'XENIA', 'R4', 'L 1893 BAG', 'Bekasi', 'AVAILABLE', '2026-07-04 20:39:54'),
(12, 'XENIA SPORT', 'R4', 'L 1880 BAW', 'Jakarta', 'AVAILABLE', '2026-07-04 20:39:54'),
(13, 'KIJANG INNOVA', 'R4', 'L 1337 GV', 'Jakarta', 'AVAILABLE', '2026-07-04 20:39:54'),
(14, 'XENIA', 'R4', 'L 1163 IO', 'Jakarta', 'AVAILABLE', '2026-07-04 20:39:54'),
(15, 'DAIHATSU', 'R4', 'L 1191 AT', 'Jakarta', 'AVAILABLE', '2026-07-04 20:39:54'),
(16, 'DAIHATSU XENIA', 'R4', 'L 1670 SD', 'Surabaya', 'AVAILABLE', '2026-07-04 20:39:54'),
(17, 'MITSUBISHI PICK UP BOX', 'R4', 'L 9389 GL', 'Surabaya', 'AVAILABLE', '2026-07-04 20:39:54'),
(18, 'MITSUBISHI PICK UP BOX', 'R4', 'L 8614 GD', 'Surabaya', 'AVAILABLE', '2026-07-04 20:39:54');

-- --------------------------------------------------------

--
-- Table structure for table `transaksi_kendaraan`
--

CREATE TABLE `transaksi_kendaraan` (
  `id` int(11) NOT NULL,
  `tanggal` date NOT NULL,
  `nama` varchar(100) NOT NULL,
  `departemen` varchar(50) NOT NULL,
  `kota` varchar(30) NOT NULL,
  `tipe_kendaraan` enum('R2','R4') NOT NULL,
  `kendaraan_id` int(11) NOT NULL,
  `nomor_polisi` varchar(20) NOT NULL,
  `tujuan` text DEFAULT NULL,
  `km_awal` int(11) NOT NULL,
  `km_akhir` int(11) DEFAULT NULL,
  `foto_awal` varchar(255) NOT NULL,
  `foto_akhir` varchar(255) DEFAULT NULL,
  `status_kendaraan` enum('OUT','IN') NOT NULL DEFAULT 'OUT',
  `parent_id` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `claim_bbm`
--
ALTER TABLE `claim_bbm`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_claim_kendaraan` (`kendaraan_id`);

--
-- Indexes for table `kendaraan`
--
ALTER TABLE `kendaraan`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nomor_polisi` (`nomor_polisi`);

--
-- Indexes for table `transaksi_kendaraan`
--
ALTER TABLE `transaksi_kendaraan`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_transaksi_kendaraan` (`kendaraan_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `claim_bbm`
--
ALTER TABLE `claim_bbm`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `kendaraan`
--
ALTER TABLE `kendaraan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `transaksi_kendaraan`
--
ALTER TABLE `transaksi_kendaraan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `claim_bbm`
--
ALTER TABLE `claim_bbm`
  ADD CONSTRAINT `fk_claim_kendaraan` FOREIGN KEY (`kendaraan_id`) REFERENCES `kendaraan` (`id`) ON UPDATE CASCADE;

--
-- Constraints for table `transaksi_kendaraan`
--
ALTER TABLE `transaksi_kendaraan`
  ADD CONSTRAINT `fk_transaksi_kendaraan` FOREIGN KEY (`kendaraan_id`) REFERENCES `kendaraan` (`id`) ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
