-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 29, 2026 at 07:10 AM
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
-- Database: `yii2advanced`
--

-- --------------------------------------------------------

--
-- Table structure for table `dosen`
--

CREATE TABLE `dosen` (
  `nid` varchar(10) NOT NULL,
  `nama` varchar(64) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `dosen`
--

INSERT INTO `dosen` (`nid`, `nama`) VALUES
('1', 'TOMY HENDARMAN., ST., M.KOM '),
('2', 'NAFISAH YULIANI, S.Pt., M.M '),
('3', 'M. ANNO SUWARNO., S.KOM., M.KOM '),
('4', 'DR. SULARSO BUDI LAKSONO, M.KOM.'),
('5', 'DRS. AHMAD ROSADI., M.KOM '),
('6', 'IR. MAGIT FITRONI, M.KOM ');

-- --------------------------------------------------------

--
-- Table structure for table `forms`
--

CREATE TABLE `forms` (
  `kode_kelas` char(3) NOT NULL,
  `nim` char(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `forms`
--

INSERT INTO `forms` (`kode_kelas`, `nim`) VALUES
('001', '2444190003'),
('001', '2444190004'),
('001', '2444190005'),
('001', '2444190006'),
('001', '2444190007'),
('001', '2444190008'),
('001', '2444190009'),
('001', '2444190010'),
('001', '2444190011'),
('001', '2444190012'),
('001', '2444190013'),
('001', '2444190014'),
('002', '2444190003'),
('002', '2444190004'),
('002', '2444190005'),
('002', '2444190006'),
('002', '2444190007'),
('002', '2444190008'),
('002', '2444190009'),
('002', '2444190010'),
('002', '2444190011'),
('002', '2444190012'),
('002', '2444190013'),
('002', '2444190014'),
('003', '2444190003'),
('003', '2444190004'),
('003', '2444190005'),
('003', '2444190006'),
('003', '2444190007'),
('003', '2444190008'),
('003', '2444190009'),
('003', '2444190010'),
('003', '2444190011'),
('003', '2444190012'),
('003', '2444190013'),
('003', '2444190014'),
('004', '2444190003'),
('004', '2444190004'),
('004', '2444190005'),
('004', '2444190006'),
('004', '2444190007'),
('004', '2444190008'),
('004', '2444190009'),
('004', '2444190010'),
('004', '2444190011'),
('004', '2444190012'),
('004', '2444190013'),
('004', '2444190014'),
('005', '2444190003'),
('005', '2444190004'),
('005', '2444190005'),
('005', '2444190006'),
('005', '2444190007'),
('005', '2444190008'),
('005', '2444190009'),
('005', '2444190010'),
('005', '2444190011'),
('005', '2444190012'),
('005', '2444190013'),
('005', '2444190014'),
('006', '2444190003'),
('006', '2444190004'),
('006', '2444190005'),
('006', '2444190006'),
('006', '2444190007'),
('006', '2444190008'),
('006', '2444190009'),
('006', '2444190010'),
('006', '2444190011'),
('006', '2444190012'),
('006', '2444190013'),
('006', '2444190014'),
('007', '2444190003'),
('007', '2444190004'),
('007', '2444190005'),
('007', '2444190006'),
('007', '2444190007'),
('007', '2444190008'),
('007', '2444190009'),
('007', '2444190010'),
('007', '2444190011'),
('007', '2444190012'),
('007', '2444190013'),
('007', '2444190014');

-- --------------------------------------------------------

--
-- Table structure for table `jadwal`
--

CREATE TABLE `jadwal` (
  `kode` char(3) NOT NULL,
  `hari` varchar(10) DEFAULT NULL,
  `kode_kelas` char(3) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `jadwal`
--

INSERT INTO `jadwal` (`kode`, `hari`, `kode_kelas`) VALUES
('J1', 'SENIN', '001'),
('J2', 'SENIN', '002'),
('J3', 'SELASA', '003'),
('J4', 'SELASA', '004'),
('J5', 'KAMIS', '005'),
('J6', 'KAMIS', '006'),
('J7', 'JUMAT', '007');

-- --------------------------------------------------------

--
-- Table structure for table `kelas`
--

CREATE TABLE `kelas` (
  `kode` char(3) NOT NULL,
  `nama` varchar(64) NOT NULL,
  `ruang` varchar(32) NOT NULL,
  `jam` varchar(20) NOT NULL,
  `nid` varchar(10) NOT NULL,
  `kode_mk` char(3) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `kelas`
--

INSERT INTO `kelas` (`kode`, `nama`, `ruang`, `jam`, `nid`, `kode_mk`) VALUES
('001', 'K1', 'LAB KOM 1', '10:20 - 12:50', '1', '284'),
('002', 'K2', 'LAB KOM 1', '12:50 - 15:20', '1', '205'),
('003', 'K3', '8101', '08:40 - 10:20', '2', '281'),
('004', 'K4', 'LAB KOM 1', '10:20 - 12:50', '3', '217'),
('005', 'K5', 'LAB KOM  1', '10:20 - 12:50', '4', '191'),
('006', 'K6', 'LAB KOM 1', '12:50 - 15:20', '5', '173'),
('007', 'K7', '8102', '09:30 - 12:00', '6', '244');

-- --------------------------------------------------------

--
-- Table structure for table `mahasiswa`
--

CREATE TABLE `mahasiswa` (
  `nim` char(10) NOT NULL,
  `nama` varchar(64) DEFAULT NULL,
  `program_studi` char(3) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `mahasiswa`
--

INSERT INTO `mahasiswa` (`nim`, `nama`, `program_studi`) VALUES
('2444190003', 'Casandra Jane ', 'IF4'),
('2444190004', 'Luthfi Maulana', 'IF4'),
('2444190005', 'Andhika Hendra ', 'IF4'),
('2444190006', 'Hang Fathih', 'IF4'),
('2444190007', 'Rafael Jeverly', 'IF4'),
('2444190008', 'Fransiska Buka ', 'IF4'),
('2444190009', 'Michael Hafizh', 'IF4'),
('2444190010', 'Gerry Abiquel', 'IF4'),
('2444190011', 'Hanif Fauzan', 'IF4'),
('2444190012', 'Muhammad Raihan', 'IF4'),
('2444190013', 'Lutfi Syardi', 'IF4'),
('2444190014', 'Putra Tegar', 'IF4');

-- --------------------------------------------------------

--
-- Table structure for table `mata_kuliah`
--

CREATE TABLE `mata_kuliah` (
  `kode` char(3) NOT NULL,
  `nama` varchar(64) NOT NULL,
  `sks` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `mata_kuliah`
--

INSERT INTO `mata_kuliah` (`kode`, `nama`, `sks`) VALUES
('173', 'Pemrograman Visual', 3),
('191', 'Rekayasa Perangkat Lunak', 3),
('205', 'Teknologi Multimedia', 3),
('217', 'Pemrograman Framework', 3),
('244', 'Pengolahan Citra', 3),
('281', 'Metodologi Penelitian dan Penulisan Ilmiah', 2),
('284', 'UI / UX Desain', 3);

-- --------------------------------------------------------

--
-- Table structure for table `migration`
--

CREATE TABLE `migration` (
  `version` varchar(180) NOT NULL,
  `apply_time` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `migration`
--

INSERT INTO `migration` (`version`, `apply_time`) VALUES
('m000000_000000_base', 1790056685),
('m130524_201442_init', 1790056690),
('m190124_110200_add_verification_token_column_to_user_table', 1790056690);

-- --------------------------------------------------------

--
-- Table structure for table `program_studi`
--

CREATE TABLE `program_studi` (
  `kode` char(3) NOT NULL,
  `nama` varchar(32) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `program_studi`
--

INSERT INTO `program_studi` (`kode`, `nama`) VALUES
('IF4', 'Teknik Informatika');

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `id` int(11) NOT NULL,
  `username` varchar(255) NOT NULL,
  `auth_key` varchar(32) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `password_reset_token` varchar(255) DEFAULT NULL,
  `email` varchar(255) NOT NULL,
  `status` smallint(6) NOT NULL DEFAULT 10,
  `created_at` int(11) NOT NULL,
  `updated_at` int(11) NOT NULL,
  `verification_token` varchar(255) DEFAULT NULL,
  `nim` char(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `password_changed` tinyint(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`id`, `username`, `auth_key`, `password_hash`, `password_reset_token`, `email`, `status`, `created_at`, `updated_at`, `verification_token`, `nim`, `password_changed`) VALUES
(1, 'nive', '9UgZfDEm6IGjgxPAyhmMh9WkQv1wl409', '$2y$13$npv3CXWuCLPoylExs5nwXe356B8JHQSMqgCqQqW9TqZ5yYoBiFMji', NULL, 'hanffauzan321@gmail.com', 10, 1790056769, 1790056769, '9W6Ra_i3oetmPoJme1D-ZJBfc7bg30Vm_1790056769', NULL, 0),
(2, 'Hanif', 'L7iCEpLD2yFUQ5xaeOUTTOhi73tQYwST', '$2y$13$9GB2fhtvOixQFXmWzuDtT.lP7BseZSWpPWGEVR3CTMT.4fJXHUqsa', NULL, 'anivfauzan@gmail.com', 9, 1790057071, 1790057071, 'SL0DOpHUBBw6tnBYiwNKPLZiNVh329UM_1790057071', NULL, 0);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `dosen`
--
ALTER TABLE `dosen`
  ADD PRIMARY KEY (`nid`);

--
-- Indexes for table `forms`
--
ALTER TABLE `forms`
  ADD PRIMARY KEY (`kode_kelas`,`nim`),
  ADD KEY `nim` (`nim`);

--
-- Indexes for table `jadwal`
--
ALTER TABLE `jadwal`
  ADD PRIMARY KEY (`kode`),
  ADD KEY `kode_kelas` (`kode_kelas`);

--
-- Indexes for table `kelas`
--
ALTER TABLE `kelas`
  ADD PRIMARY KEY (`kode`),
  ADD KEY `nid` (`nid`),
  ADD KEY `kode_mk` (`kode_mk`);

--
-- Indexes for table `mahasiswa`
--
ALTER TABLE `mahasiswa`
  ADD PRIMARY KEY (`nim`),
  ADD KEY `fk_mahasiswa_program_studi` (`program_studi`);

--
-- Indexes for table `mata_kuliah`
--
ALTER TABLE `mata_kuliah`
  ADD PRIMARY KEY (`kode`);

--
-- Indexes for table `migration`
--
ALTER TABLE `migration`
  ADD PRIMARY KEY (`version`);

--
-- Indexes for table `program_studi`
--
ALTER TABLE `program_studi`
  ADD PRIMARY KEY (`kode`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `password_reset_token` (`password_reset_token`),
  ADD UNIQUE KEY `nim` (`nim`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `forms`
--
ALTER TABLE `forms`
  ADD CONSTRAINT `forms_ibfk_1` FOREIGN KEY (`kode_kelas`) REFERENCES `kelas` (`kode`),
  ADD CONSTRAINT `forms_ibfk_2` FOREIGN KEY (`nim`) REFERENCES `mahasiswa` (`nim`);

--
-- Constraints for table `jadwal`
--
ALTER TABLE `jadwal`
  ADD CONSTRAINT `jadwal_ibfk_1` FOREIGN KEY (`kode_kelas`) REFERENCES `kelas` (`kode`);

--
-- Constraints for table `kelas`
--
ALTER TABLE `kelas`
  ADD CONSTRAINT `kelas_ibfk_1` FOREIGN KEY (`nid`) REFERENCES `dosen` (`nid`),
  ADD CONSTRAINT `kelas_ibfk_2` FOREIGN KEY (`kode_mk`) REFERENCES `mata_kuliah` (`kode`);

--
-- Constraints for table `mahasiswa`
--
ALTER TABLE `mahasiswa`
  ADD CONSTRAINT `fk_mahasiswa_program_studi` FOREIGN KEY (`program_studi`) REFERENCES `program_studi` (`kode`);

--
-- Constraints for table `user`
--
ALTER TABLE `user`
  ADD CONSTRAINT `fk_user_mahasiswa` FOREIGN KEY (`nim`) REFERENCES `mahasiswa` (`nim`) ON DELETE SET NULL ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
