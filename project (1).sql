-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jul 09, 2025 at 09:46 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.10

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `project`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id` int(11) NOT NULL,
  `username` varchar(50) DEFAULT NULL,
  `password` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id`, `username`, `password`) VALUES
(4, 'admin', '202cb962ac59075b964b07152d234b70');

-- --------------------------------------------------------

--
-- Table structure for table `booking`
--

CREATE TABLE `booking` (
  `id` int(11) NOT NULL,
  `tanggal_booking` date DEFAULT NULL,
  `id_pelanggan` int(11) NOT NULL,
  `tanggal` date NOT NULL,
  `jam` time NOT NULL,
  `mesin` varchar(50) NOT NULL,
  `waktu_pesan` datetime NOT NULL,
  `bukti_pembayaran` varchar(255) DEFAULT NULL,
  `status_pembayaran` enum('belum','sudah') DEFAULT 'belum',
  `status_verifikasi` enum('pending','diterima','ditolak') DEFAULT 'pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `booking`
--

INSERT INTO `booking` (`id`, `tanggal_booking`, `id_pelanggan`, `tanggal`, `jam`, `mesin`, `waktu_pesan`, `bukti_pembayaran`, `status_pembayaran`, `status_verifikasi`) VALUES
(35, '2025-07-16', 14, '2025-07-08', '08:00:00', 'Mesin 1', '2025-07-07 11:24:55', 'bukti_1751880301.png', 'sudah', 'diterima'),
(36, '2025-07-01', 15, '2025-07-09', '22:00:00', 'Mesin 1', '2025-07-08 07:17:01', 'bukti_1751951830.png', NULL, 'diterima'),
(37, '2025-07-09', 14, '2025-07-09', '10:00:00', 'Mesin 1', '2025-07-08 07:53:49', 'bukti_1751954037.png', 'sudah', 'diterima'),
(38, '2025-07-08', 14, '2025-07-08', '02:00:00', 'Mesin 2', '2025-07-08 08:51:39', NULL, 'belum', 'pending'),
(39, '2025-07-08', 14, '2025-07-08', '08:00:00', 'Mesin 2', '2025-07-08 08:51:48', 'bukti_1751957514.png', 'sudah', 'diterima'),
(40, '2025-07-09', 14, '2025-07-09', '00:00:00', 'Mesin 5', '2025-07-09 08:46:35', NULL, 'belum', 'pending'),
(41, '2025-07-09', 14, '2025-07-09', '08:00:00', 'Mesin 5', '2025-07-09 08:46:51', 'bukti_1752043619.png', 'sudah', 'diterima'),
(42, '2025-07-09', 15, '2025-07-08', '00:00:00', 'Mesin 5', '2025-07-09 08:47:51', NULL, 'belum', 'pending'),
(43, '2025-07-09', 15, '2025-07-08', '08:00:00', 'Mesin 5', '2025-07-09 08:48:00', 'bukti_1752043687.png', 'sudah', 'diterima'),
(44, '2025-07-09', 14, '2025-07-09', '00:00:00', 'Mesin 5', '2025-07-09 08:56:38', NULL, 'belum', 'pending'),
(45, '2025-07-09', 14, '2025-07-09', '00:00:00', 'Mesin 5', '2025-07-09 09:41:23', 'bukti_1752046976.png', 'sudah', 'pending');

-- --------------------------------------------------------

--
-- Table structure for table `jadwalmesin`
--

CREATE TABLE `jadwalmesin` (
  `id` int(11) NOT NULL,
  `waktu` datetime NOT NULL,
  `mesin` varchar(50) NOT NULL,
  `status` enum('Ready','Rusak','Pemeliharaan') DEFAULT 'Ready'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `jadwalmesin`
--

INSERT INTO `jadwalmesin` (`id`, `waktu`, `mesin`, `status`) VALUES
(25, '2025-07-09 08:45:49', 'Mesin 5', 'Ready'),
(26, '2025-07-09 08:44:58', 'Mesin 2', 'Pemeliharaan'),
(28, '2025-07-08 07:53:19', 'Mesin 3', 'Pemeliharaan'),
(29, '2025-07-08 07:21:34', 'Mesin 4', 'Pemeliharaan'),
(30, '2025-07-09 09:30:17', 'Mesin 6', 'Ready');

-- --------------------------------------------------------

--
-- Table structure for table `pelanggan`
--

CREATE TABLE `pelanggan` (
  `id_pelanggan` int(11) NOT NULL,
  `nama` varchar(100) DEFAULT NULL,
  `no_hp` varchar(20) DEFAULT NULL,
  `alamat` text DEFAULT NULL,
  `password` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pelanggan`
--

INSERT INTO `pelanggan` (`id_pelanggan`, `nama`, `no_hp`, `alamat`, `password`) VALUES
(14, 'rafi', '081365782010', 'Bukit Sari 9a', '202cb962ac59075b964b07152d234b70'),
(15, 'lukman', '081365782010', 'Bukit Sari ', '202cb962ac59075b964b07152d234b70');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `booking`
--
ALTER TABLE `booking`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_pelanggan` (`id_pelanggan`);

--
-- Indexes for table `jadwalmesin`
--
ALTER TABLE `jadwalmesin`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `pelanggan`
--
ALTER TABLE `pelanggan`
  ADD PRIMARY KEY (`id_pelanggan`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `booking`
--
ALTER TABLE `booking`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=46;

--
-- AUTO_INCREMENT for table `jadwalmesin`
--
ALTER TABLE `jadwalmesin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT for table `pelanggan`
--
ALTER TABLE `pelanggan`
  MODIFY `id_pelanggan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `booking`
--
ALTER TABLE `booking`
  ADD CONSTRAINT `booking_ibfk_1` FOREIGN KEY (`id_pelanggan`) REFERENCES `pelanggan` (`id_pelanggan`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
