-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Jul 09, 2026 at 10:15 PM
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
  `nopol_custom` varchar(20) DEFAULT NULL,
  `transaksi_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `claim_bbm`
--

INSERT INTO `claim_bbm` (`id`, `tanggal_claim`, `nama_pengguna`, `departemen_pengguna`, `kota`, `tipe_kendaraan`, `nomor_polisi`, `jenis_bbm`, `nominal`, `jumlah_liter`, `foto_km`, `foto_struk`, `created_at`, `kendaraan_id`, `nopol_custom`, `transaksi_id`) VALUES
(1, '2026-07-05', 'abc', 'Marketing', 'Surabaya', 'R2', 'L 5988 BBG', 'Pertalite', 10000.00, 1.00, '1783275379_km_6a4a9f73cc3ec.jpeg', '1783275379_struk_6a4a9f73cc56e.jpeg', '2026-07-05 18:16:19', 10, NULL, 5),
(2, '2026-07-05', 'abc', 'Operation', 'Surabaya', 'R2', 'L 5988 BBG', 'Pertalite', 20000.00, 2.00, '1783275467_km_6a4a9fcb38671.jpeg', '1783275467_struk_6a4a9fcb3898c.jpeg', '2026-07-05 18:17:47', 10, NULL, 5),
(3, '2026-07-09', 'Dini', 'HRD', 'Surabaya', 'R2', 'L1234ABC', 'Pertalite', 20000.00, 2.00, '1783613946_km_6a4fc9fa563f7.jpeg', '1783613946_struk_6a4fc9fa56564.jpeg', '2026-07-09 16:19:06', NULL, 'L1234ABC', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `jurnal_driver`
--

CREATE TABLE `jurnal_driver` (
  `id` int(11) NOT NULL,
  `tanggal` date NOT NULL,
  `nama_driver` varchar(100) NOT NULL,
  `kendaraan_id` int(11) NOT NULL,
  `nomor_polisi` varchar(20) NOT NULL,
  `km_awal` int(11) NOT NULL,
  `foto_km_awal` varchar(255) NOT NULL,
  `km_akhir` int(11) DEFAULT NULL,
  `foto_km_akhir` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `jurnal_driver`
--

INSERT INTO `jurnal_driver` (`id`, `tanggal`, `nama_driver`, `kendaraan_id`, `nomor_polisi`, `km_awal`, `foto_km_awal`, `km_akhir`, `foto_km_akhir`, `created_at`) VALUES
(1, '2026-07-05', 'Andi', 18, 'L 8614 GD', 0, '1783276766_awal_6a4aa4de356c3.jpeg', 0, '1783276766_akhir_6a4aa4de35c8c.jpeg', '2026-07-05 18:39:26'),
(2, '2026-07-06', 'abc', 18, 'L 8614 GD', 12345, '1783289798_awal_6a4ad7c6b24df.jpeg', 0, '1783289798_akhir_6a4ad7c6b2855.jpeg', '2026-07-05 22:16:38'),
(3, '2026-07-06', 'zxc', 17, 'L 9389 GL', 1234567890, '1783289904_awal_6a4ad8303780b.jpeg', 0, '1783289904_akhir_6a4ad83037c15.jpeg', '2026-07-05 22:18:24'),
(4, '2026-07-06', 'Driver', 17, 'L 9389 GL', 9876564, '1783290092_awal_6a4ad8ec30d2d.jpeg', 987658, '1783290092_akhir_6a4ad8ec31293.jpeg', '2026-07-05 22:21:32'),
(5, '2026-07-09', 'Driver 1', 18, 'L 8614 GD', 58772, '1783620003_awal_6a4fe1a34108a.jpeg', 608391, '1783620003_akhir_6a4fe1a341569.jpeg', '2026-07-09 18:00:03');

-- --------------------------------------------------------

--
-- Table structure for table `jurnal_driver_detail`
--

CREATE TABLE `jurnal_driver_detail` (
  `id` int(11) NOT NULL,
  `jurnal_id` int(11) NOT NULL,
  `urutan` int(11) NOT NULL,
  `tujuan` varchar(255) NOT NULL,
  `jam_datang` time NOT NULL,
  `jam_pulang` time NOT NULL,
  `foto_tujuan` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `latitude` decimal(10,8) DEFAULT NULL,
  `longitude` decimal(11,8) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `jurnal_driver_detail`
--

INSERT INTO `jurnal_driver_detail` (`id`, `jurnal_id`, `urutan`, `tujuan`, `jam_datang`, `jam_pulang`, `foto_tujuan`, `created_at`, `latitude`, `longitude`) VALUES
(1, 2, 1, 'abc123', '05:19:00', '08:15:00', '1783289798_tujuan_0_6a4ad7c6b56e8.jpeg', '2026-07-05 22:16:38', NULL, NULL),
(2, 2, 2, 'qwe8971', '11:20:00', '13:19:00', '1783289798_tujuan_1_6a4ad7c6b5f11.jpeg', '2026-07-05 22:16:38', NULL, NULL),
(3, 3, 1, 'qwerty12345!@#', '07:18:00', '08:22:00', '1783289904_tujuan_0_6a4ad83039066.jpeg', '2026-07-05 22:18:24', NULL, NULL),
(4, 4, 1, '098765qwer!@#$', '10:28:00', '13:24:00', '1783290092_tujuan_0_6a4ad8ec3218a.jpeg', '2026-07-05 22:21:32', NULL, NULL),
(5, 5, 1, 'N5Corner', '18:16:00', '03:25:00', '1783620003_tujuan_0_6a4fe1a342a2f.jpeg', '2026-07-09 18:00:03', -7.31164313, 112.71701812);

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
(10, 'HONDA BEAT', 'R2', 'L 5988 BBG', 'Surabaya', 'OUT', '2026-07-04 20:39:54'),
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
-- Table structure for table `tbl_user`
--

CREATE TABLE `tbl_user` (
  `usr_id` int(11) NOT NULL,
  `usr_username` varchar(50) NOT NULL,
  `usr_pass` varchar(255) NOT NULL,
  `usr_status` enum('admin','driver','user') NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_user`
--

INSERT INTO `tbl_user` (`usr_id`, `usr_username`, `usr_pass`, `usr_status`, `created_at`) VALUES
(1, 'Dini', '$2y$10$/PDZGzDYek4GC0076XHyz.0ojaoX1gqgOABO3Cy2Evle.ZScxWrvW', 'admin', '2026-07-07 13:46:58'),
(2, 'Carfin', '$2y$10$/PDZGzDYek4GC0076XHyz.0ojaoX1gqgOABO3Cy2Evle.ZScxWrvW', 'admin', '2026-07-07 13:46:58'),
(3, 'Roji', '$2y$10$/PDZGzDYek4GC0076XHyz.0ojaoX1gqgOABO3Cy2Evle.ZScxWrvW', 'driver', '2026-07-07 13:46:58'),
(4, 'Udin', '$2y$10$/PDZGzDYek4GC0076XHyz.0ojaoX1gqgOABO3Cy2Evle.ZScxWrvW', 'driver', '2026-07-07 13:46:58'),
(5, 'Alfian', '$2y$10$/PDZGzDYek4GC0076XHyz.0ojaoX1gqgOABO3Cy2Evle.ZScxWrvW', 'user', '2026-07-07 13:46:58');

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
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `transaksi_kendaraan`
--

INSERT INTO `transaksi_kendaraan` (`id`, `tanggal`, `nama`, `departemen`, `kota`, `tipe_kendaraan`, `kendaraan_id`, `nomor_polisi`, `tujuan`, `km_awal`, `km_akhir`, `foto_awal`, `foto_akhir`, `status_kendaraan`, `created_at`) VALUES
(1, '2026-07-05', 'test', 'Legal & GA', 'Jakarta', 'R2', 4, 'B 6177 VMA', 'abc', 123456, 123478, '1783204327_6a4989e73e9fe.jpeg', '1783204350_6a4989fe3cd8b.jpeg', 'IN', '2026-07-04 22:32:07'),
(2, '2026-07-05', 'abc', 'Operation', 'Surabaya', 'R4', 18, 'L 8614 GD', 'abcd', 1234567, 1234580, '1783204783_6a498baf25bd9.jpeg', '1783204829_6a498bdd39e6d.jpeg', 'IN', '2026-07-04 22:39:43'),
(3, '2026-07-05', 'qwert', 'HRD', 'Jakarta', 'R4', 13, 'L 1337 GV', 'abcde', 98765, 98765, '1783205249_6a498d81a9599.jpeg', '1783205267_6a498d93ab5ce.jpeg', 'IN', '2026-07-04 22:47:29'),
(4, '2026-07-05', 'zxcv', 'Finance', 'Surabaya', 'R2', 10, 'L 5988 BBG', 'asdfg', 12345, 12347, '1783205350_6a498de6d180e.jpeg', '1783205380_6a498e04460cc.jpeg', 'IN', '2026-07-04 22:49:10'),
(5, '2026-07-05', 'abc', 'Operation', 'Surabaya', 'R2', 10, 'L 5988 BBG', 'abc', 1234567, NULL, '1783208492_6a499a2cb4a03.jpeg', NULL, 'OUT', '2026-07-04 23:41:32');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `claim_bbm`
--
ALTER TABLE `claim_bbm`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_claim_kendaraan` (`kendaraan_id`),
  ADD KEY `fk_claim_transaksi` (`transaksi_id`);

--
-- Indexes for table `jurnal_driver`
--
ALTER TABLE `jurnal_driver`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_jurnal_kendaraan` (`kendaraan_id`);

--
-- Indexes for table `jurnal_driver_detail`
--
ALTER TABLE `jurnal_driver_detail`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_jurnal_detail` (`jurnal_id`);

--
-- Indexes for table `kendaraan`
--
ALTER TABLE `kendaraan`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nomor_polisi` (`nomor_polisi`);

--
-- Indexes for table `tbl_user`
--
ALTER TABLE `tbl_user`
  ADD PRIMARY KEY (`usr_id`),
  ADD UNIQUE KEY `usr_username` (`usr_username`);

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
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `jurnal_driver`
--
ALTER TABLE `jurnal_driver`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `jurnal_driver_detail`
--
ALTER TABLE `jurnal_driver_detail`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `kendaraan`
--
ALTER TABLE `kendaraan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `tbl_user`
--
ALTER TABLE `tbl_user`
  MODIFY `usr_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `transaksi_kendaraan`
--
ALTER TABLE `transaksi_kendaraan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `claim_bbm`
--
ALTER TABLE `claim_bbm`
  ADD CONSTRAINT `fk_claim_kendaraan` FOREIGN KEY (`kendaraan_id`) REFERENCES `kendaraan` (`id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_claim_transaksi` FOREIGN KEY (`transaksi_id`) REFERENCES `transaksi_kendaraan` (`id`) ON UPDATE CASCADE;

--
-- Constraints for table `jurnal_driver`
--
ALTER TABLE `jurnal_driver`
  ADD CONSTRAINT `fk_jurnal_kendaraan` FOREIGN KEY (`kendaraan_id`) REFERENCES `kendaraan` (`id`) ON UPDATE CASCADE;

--
-- Constraints for table `jurnal_driver_detail`
--
ALTER TABLE `jurnal_driver_detail`
  ADD CONSTRAINT `fk_jurnal_detail` FOREIGN KEY (`jurnal_id`) REFERENCES `jurnal_driver` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `transaksi_kendaraan`
--
ALTER TABLE `transaksi_kendaraan`
  ADD CONSTRAINT `fk_transaksi_kendaraan` FOREIGN KEY (`kendaraan_id`) REFERENCES `kendaraan` (`id`) ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
