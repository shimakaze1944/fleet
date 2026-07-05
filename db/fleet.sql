-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Jul 04, 2026 at 08:06 PM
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
  `nomor_polisi` varchar(20) NOT NULL,
  `tipe` enum('R2','R4') NOT NULL,
  `kota` varchar(30) NOT NULL,
  `status` enum('AVAILABLE','OUT') DEFAULT 'AVAILABLE',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `kendaraan`
--

INSERT INTO `kendaraan` (`id`, `nomor_polisi`, `tipe`, `kota`, `status`, `created_at`) VALUES
(1, 'B 6763 VNM', 'R2', 'Bekasi', 'AVAILABLE', '2026-07-04 17:35:52'),
(2, 'L 1893 BAG', 'R4', 'Bekasi', 'AVAILABLE', '2026-07-04 17:35:52'),
(3, 'B 6469 VKN', 'R2', 'Jakarta', 'AVAILABLE', '2026-07-04 17:35:52'),
(4, 'B 6270 VXV', 'R2', 'Jakarta', 'AVAILABLE', '2026-07-04 17:35:52'),
(5, 'B 6177 VMA', 'R2', 'Jakarta', 'AVAILABLE', '2026-07-04 17:35:52'),
(6, 'B 6828 VGG', 'R2', 'Jakarta', 'AVAILABLE', '2026-07-04 17:35:52'),
(7, 'L 1880 BAW', 'R4', 'Jakarta', 'AVAILABLE', '2026-07-04 17:35:52'),
(8, 'L 1337 GV', 'R4', 'Jakarta', 'AVAILABLE', '2026-07-04 17:35:52'),
(9, 'L 1163 IO', 'R4', 'Jakarta', 'AVAILABLE', '2026-07-04 17:35:52'),
(10, 'L 1191 AT', 'R4', 'Jakarta', 'AVAILABLE', '2026-07-04 17:35:52'),
(11, 'L 2148 IA', 'R2', 'Surabaya', 'AVAILABLE', '2026-07-04 17:35:52'),
(12, 'L 2150 IA', 'R2', 'Surabaya', 'AVAILABLE', '2026-07-04 17:35:52'),
(13, 'L 2235 BBG', 'R2', 'Surabaya', 'AVAILABLE', '2026-07-04 17:35:52'),
(14, 'L 3358 PS', 'R2', 'Surabaya', 'AVAILABLE', '2026-07-04 17:35:52'),
(15, 'L 5988 BBG', 'R2', 'Surabaya', 'AVAILABLE', '2026-07-04 17:35:52'),
(16, 'L 1670 SD', 'R4', 'Surabaya', 'AVAILABLE', '2026-07-04 17:35:52');

-- --------------------------------------------------------

--
-- Table structure for table `transaksi_kendaraan`
--

CREATE TABLE `transaksi_kendaraan` (
  `id` int(11) NOT NULL,
  `keperluan` enum('PINJAM','KEMBALI') NOT NULL,
  `tanggal` date NOT NULL,
  `nama` varchar(100) NOT NULL,
  `departemen` varchar(50) NOT NULL,
  `kota` varchar(30) NOT NULL,
  `tipe_kendaraan` enum('MOTOR','MOBIL') NOT NULL,
  `nomor_polisi` varchar(20) NOT NULL,
  `tujuan` text DEFAULT NULL,
  `foto_spedometer` varchar(255) NOT NULL,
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
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `kendaraan`
--
ALTER TABLE `kendaraan`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `transaksi_kendaraan`
--
ALTER TABLE `transaksi_kendaraan`
  ADD PRIMARY KEY (`id`);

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
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `transaksi_kendaraan`
--
ALTER TABLE `transaksi_kendaraan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
