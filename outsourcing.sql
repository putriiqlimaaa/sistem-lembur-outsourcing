-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 27, 2026 at 03:24 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `outsourcing`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id_admin` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(100) NOT NULL,
  `flag` varchar(5) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id_admin`, `name`, `email`, `password`, `flag`) VALUES
(1, 'admin', 'admin@gmail.com', '12345678', '1'),
(2, 'admin 2', 'admin2@gmail.com', '12345678', '');

-- --------------------------------------------------------

--
-- Table structure for table `lembur`
--

CREATE TABLE `lembur` (
  `no_lembur` int(11) NOT NULL,
  `nama_pegawai` varchar(100) NOT NULL,
  `username` varchar(20) NOT NULL,
  `bagian` varchar(20) NOT NULL,
  `lokasi_kerja` varchar(50) NOT NULL,
  `upah_perbulan` decimal(15,0) NOT NULL,
  `tarif_lembur` decimal(15,0) NOT NULL,
  `hari_lembur` varchar(20) NOT NULL,
  `tgl_lembur` date NOT NULL,
  `jam_mulai_lembur` time NOT NULL,
  `jam_selesai_lembur` time NOT NULL,
  `durasi_lembur` varchar(5) NOT NULL,
  `jam_mulai_aktual` time NOT NULL,
  `jam_selesai_aktual` time NOT NULL,
  `alasan` text NOT NULL,
  `jam_real` int(11) NOT NULL,
  `jam_ke1` decimal(5,1) NOT NULL,
  `jam_ke2_3` decimal(5,1) NOT NULL,
  `jam_ke1_8` decimal(5,1) NOT NULL,
  `total_jam_lembur` decimal(5,1) NOT NULL,
  `upah_lembur` decimal(15,0) NOT NULL,
  `flag` enum('Menunggu','Setuju','Tolak') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `lembur`
--

INSERT INTO `lembur` (`no_lembur`, `nama_pegawai`, `username`, `bagian`, `lokasi_kerja`, `upah_perbulan`, `tarif_lembur`, `hari_lembur`, `tgl_lembur`, `jam_mulai_lembur`, `jam_selesai_lembur`, `durasi_lembur`, `jam_mulai_aktual`, `jam_selesai_aktual`, `alasan`, `jam_real`, `jam_ke1`, `jam_ke2_3`, `jam_ke1_8`, `total_jam_lembur`, `upah_lembur`, `flag`) VALUES
(3, 'Dewi Anggraini', '202303007', 'Kasir', 'RSP. Brandan', 50000, 25000, 'Selasa', '2026-12-29', '17:20:00', '18:20:00', '01.00', '00:00:00', '00:00:00', 'data', 1, 2.0, 0.0, 0.0, 2.0, 50000, 'Setuju'),
(4, 'Nadia Safitri', '202303009', 'Keuangan', 'RSP. Brandan', 0, 0, 'Senin', '2026-12-28', '17:30:00', '20:00:00', '', '00:00:00', '00:00:00', 'Pemberkasan', 0, 0.0, 0.0, 0.0, 0.0, 0, 'Menunggu');

-- --------------------------------------------------------

--
-- Table structure for table `pegawai`
--

CREATE TABLE `pegawai` (
  `no_pegawai` varchar(20) NOT NULL,
  `username` varchar(20) NOT NULL,
  `password` varchar(50) NOT NULL,
  `nama_pegawai` varchar(100) NOT NULL,
  `jenis_kelamin` enum('Pria','Wanita') NOT NULL,
  `bagian` varchar(20) NOT NULL,
  `lokasi_kerja` varchar(20) NOT NULL,
  `status` enum('Lajang','Menikah') NOT NULL,
  `jumlah_anak` int(11) NOT NULL,
  `gol_darah` enum('A','B','AB','O') NOT NULL,
  `nama_ibu_kandung` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `tempat_lahir` varchar(50) NOT NULL,
  `tgl_lahir` date NOT NULL,
  `umur` int(11) NOT NULL,
  `alamat_sekarang` varchar(100) NOT NULL,
  `no_telp` char(20) NOT NULL,
  `no_ktp` int(11) NOT NULL,
  `no_npwp` char(50) NOT NULL,
  `no_bpjs_kesehatan` int(11) NOT NULL,
  `no_bpjs_ketenagakerjaan` int(11) NOT NULL,
  `flag_blokir` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pegawai`
--

INSERT INTO `pegawai` (`no_pegawai`, `username`, `password`, `nama_pegawai`, `jenis_kelamin`, `bagian`, `lokasi_kerja`, `status`, `jumlah_anak`, `gol_darah`, `nama_ibu_kandung`, `email`, `tempat_lahir`, `tgl_lahir`, `umur`, `alamat_sekarang`, `no_telp`, `no_ktp`, `no_npwp`, `no_bpjs_kesehatan`, `no_bpjs_ketenagakerjaan`, `flag_blokir`) VALUES
('202303006', '202303006', 'qwerty006', 'Rizky Pratama', 'Pria', 'IT', 'RSP. Brandan', 'Lajang', 0, 'B', 'Siti Aminah', 'rizky.pratama@example.com', 'P. Brandan', '1998-04-12', 28, 'Jl. Merapi', '081265001122', 2147483647, '45.112.445.8-119.000', 2147483647, 2147483647, 'Tidak Aktif'),
('202303007', '202303007', 'qwerty007', 'Dewi Anggraini', 'Wanita', 'Kasir', 'RSP. Brandan', 'Menikah', 2, 'AB', 'Rohani', 'dewi.anggraini@example.com', 'Stabat', '1992-09-21', 34, 'Jl. Sutomo', '085276112233', 2147483647, '52.881.902.1-119.000', 2147483647, 2147483647, 'Aktif'),
('202303008', '202303008', 'qwerty008', 'Budi Santoso', 'Pria', 'SDM', 'RSP. Brandan', 'Menikah', 1, 'O', 'Mariyam', 'budi.santoso@example.com', 'Binjai', '1989-01-05', 37, 'Jl. Imambonjol', '081397445566', 2147483647, '61.209.334.7-122.000', 2147483647, 2147483647, 'Aktif'),
('202303009', '202303009', 'qwerty009', 'Nadia Safitri', 'Wanita', 'Keuangan', 'RSP. Brandan', 'Lajang', 0, 'A', 'Zuraida', 'nadia.safitri@example.com', 'Medan', '1999-11-18', 27, 'Jl. Jawa', '082160778899', 2147483647, '74.550.118.3-121.000', 2147483647, 2147483647, 'Aktif'),
('202303010', '202303010', 'qwerty010', 'Hendra Wijaya', 'Pria', 'Operasional', 'RSP. Brandan', 'Menikah', 3, 'O', 'Salmah', 'hendra.wijaya@example.com', 'P. Brandan', '1985-06-30', 41, 'Jl. Pelabuhan ', '085361229900', 2147483647, '38.994.712.6-119.000', 2147483647, 2147483647, 'Aktif');

-- --------------------------------------------------------

--
-- Table structure for table `perhitungan`
--

CREATE TABLE `perhitungan` (
  `no_perhitungan` int(11) NOT NULL,
  `bagi_upah` int(11) NOT NULL,
  `kali_jam1` decimal(10,1) NOT NULL,
  `kali_jam2_3` decimal(10,1) NOT NULL,
  `kali_jam1_8` decimal(10,1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `perhitungan`
--

INSERT INTO `perhitungan` (`no_perhitungan`, `bagi_upah`, `kali_jam1`, `kali_jam2_3`, `kali_jam1_8`) VALUES
(1, 2, 2.0, 2.0, 3.0);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id_admin`);

--
-- Indexes for table `lembur`
--
ALTER TABLE `lembur`
  ADD PRIMARY KEY (`no_lembur`),
  ADD KEY `fk_user` (`username`);

--
-- Indexes for table `pegawai`
--
ALTER TABLE `pegawai`
  ADD PRIMARY KEY (`no_pegawai`);

--
-- Indexes for table `perhitungan`
--
ALTER TABLE `perhitungan`
  ADD PRIMARY KEY (`no_perhitungan`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id_admin` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `lembur`
--
ALTER TABLE `lembur`
  MODIFY `no_lembur` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `perhitungan`
--
ALTER TABLE `perhitungan`
  MODIFY `no_perhitungan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `lembur`
--
ALTER TABLE `lembur`
  ADD CONSTRAINT `fk_user` FOREIGN KEY (`username`) REFERENCES `pegawai` (`no_pegawai`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
