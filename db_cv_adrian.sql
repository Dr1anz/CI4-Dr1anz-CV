-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Nov 15, 2025 at 04:04 PM
-- Server version: 11.4.5-MariaDB-log
-- PHP Version: 8.1.0

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_cv_adrian`
--

-- --------------------------------------------------------

--
-- Table structure for table `biodata`
--

CREATE TABLE `biodata` (
  `user_id` int(11) NOT NULL,
  `nama_lengkap` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `telepon` varchar(20) DEFAULT NULL,
  `alamat` text DEFAULT NULL,
  `linkedin_url` varchar(255) DEFAULT NULL,
  `website_url` varchar(255) DEFAULT NULL,
  `ringkasan_profesional` text DEFAULT NULL,
  `foto_profil` varchar(255) DEFAULT 'default.jpg'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `biodata`
--

INSERT INTO `biodata` (`user_id`, `nama_lengkap`, `email`, `telepon`, `alamat`, `linkedin_url`, `website_url`, `ringkasan_profesional`, `foto_profil`) VALUES
(1, 'Adriana Syahban', 'adrianasyahban@gmail.com', '085871116841', 'Sukabumi, Indonesia', 'https://www.linkedin.com/in/adriana-syahban/', 'https://github.com/Dr1anz', 'Mahasiswa Teknik Informatika sekaligus freelancer video editor, mampu mengolah visual dengan sentuhan kreatif.', 'foto.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `keahlian`
--

CREATE TABLE `keahlian` (
  `keahlian_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `nama_keahlian` varchar(100) NOT NULL,
  `level_persentase` int(3) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `keahlian`
--

INSERT INTO `keahlian` (`keahlian_id`, `user_id`, `nama_keahlian`, `level_persentase`) VALUES
(1, 1, 'Video Editing', 95),
(2, 1, 'Photo Editing', 80),
(3, 1, 'PHP', 80),
(4, 1, 'JavaScript', 80),
(5, 1, 'MySQL', 80),
(6, 1, 'HTML & CSS', 90),
(7, 1, 'Mobile Programming', 80),
(8, 1, 'Kotlin', 80),
(9, 1, 'Java', 80);

-- --------------------------------------------------------

--
-- Table structure for table `pendidikan`
--

CREATE TABLE `pendidikan` (
  `pendidikan_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `nama_institusi` varchar(255) NOT NULL,
  `jenjang` varchar(50) NOT NULL,
  `jurusan` varchar(255) DEFAULT NULL,
  `tahun_mulai` year(4) DEFAULT NULL,
  `tahun_selesai` year(4) DEFAULT NULL,
  `ipk` decimal(3,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pendidikan`
--

INSERT INTO `pendidikan` (`pendidikan_id`, `user_id`, `nama_institusi`, `jenjang`, `jurusan`, `tahun_mulai`, `tahun_selesai`, `ipk`) VALUES
(1, 1, 'Universitas Muhammadiyah Sukabumi', 'S1', 'Teknik Informatika', '2023', '2027', NULL),
(2, 1, 'SMA Negeri 3 Kota Sukabumi', 'SMA', 'IPA', '2020', '2023', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `pengalaman`
--

CREATE TABLE `pengalaman` (
  `pengalaman_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `posisi` varchar(255) NOT NULL,
  `nama_perusahaan` varchar(255) NOT NULL,
  `tanggal_mulai` date DEFAULT NULL,
  `tanggal_selesai` date DEFAULT NULL,
  `deskripsi_pekerjaan` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pengalaman`
--

INSERT INTO `pengalaman` (`pengalaman_id`, `user_id`, `posisi`, `nama_perusahaan`, `tanggal_mulai`, `tanggal_selesai`, `deskripsi_pekerjaan`) VALUES
(1, 1, 'Anggota Divisi INFOKOM', 'Himpunan Mahasiswa Informatika', '2025-01-17', '2025-09-21', 'Membuat serta mengedit konten foto dan video untuk kebutuhan publikasi dan sosial media HMIF.'),
(2, 1, 'Editor', 'Freelancer', '2025-10-07', NULL, 'Mengedit video untuk konten YouTube termasuk pemotongan, efek visual, mixing audio, dan peningkatan kualitas visual.');

-- --------------------------------------------------------

--
-- Table structure for table `portofolio`
--

CREATE TABLE `portofolio` (
  `portofolio_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `nama_proyek` varchar(255) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `url_proyek` varchar(255) DEFAULT NULL,
  `tanggal_pengerjaan` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `portofolio`
--

INSERT INTO `portofolio` (`portofolio_id`, `user_id`, `nama_proyek`, `deskripsi`, `url_proyek`, `tanggal_pengerjaan`) VALUES
(1, 1, 'Meditation App', 'Aplikasi', 'https://www.figma.com/design/4TXDjx4dUUrEx3Bg2A7Nfm/Meditation-app-UI--Community-?node-id=0-1&t=DUC6VJjvoZQox6yC-1', NULL),
(2, 1, 'Vocabulary Informatics Engineering EN-ID', 'Website', 'https://dr1anz.github.io/', NULL),
(3, 1, 'Atelier, Fasilitas (Admin)', 'Design UI/UX', 'https://www.figma.com/design/aWrhXpglMEwZ5fpC6r00mA/Fasilitas--Admin--oleh-Adrian-3A-TI?node-id=0-1&p=f&t=7qZeWki7pMBDsb2R-0', NULL),
(4, 1, 'Pengelolaan Media Sosial HMIF', 'Photo/Video Editing', 'https://www.instagram.com/hmif_ummi/', NULL),
(5, 1, 'Editor Short Movie', 'Video Editing', 'https://youtu.be/PUdd4j0vQ7c?si=xRLriEbJBiWzmeW3', NULL),
(6, 1, 'Editor Freelance', 'Video Editing', 'https://www.youtube.com/@GemainGame', NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `biodata`
--
ALTER TABLE `biodata`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `keahlian`
--
ALTER TABLE `keahlian`
  ADD PRIMARY KEY (`keahlian_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `pendidikan`
--
ALTER TABLE `pendidikan`
  ADD PRIMARY KEY (`pendidikan_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `pengalaman`
--
ALTER TABLE `pengalaman`
  ADD PRIMARY KEY (`pengalaman_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `portofolio`
--
ALTER TABLE `portofolio`
  ADD PRIMARY KEY (`portofolio_id`),
  ADD KEY `user_id` (`user_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `biodata`
--
ALTER TABLE `biodata`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `keahlian`
--
ALTER TABLE `keahlian`
  MODIFY `keahlian_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `pendidikan`
--
ALTER TABLE `pendidikan`
  MODIFY `pendidikan_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `pengalaman`
--
ALTER TABLE `pengalaman`
  MODIFY `pengalaman_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `portofolio`
--
ALTER TABLE `portofolio`
  MODIFY `portofolio_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `keahlian`
--
ALTER TABLE `keahlian`
  ADD CONSTRAINT `keahlian_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `biodata` (`user_id`) ON DELETE CASCADE;

--
-- Constraints for table `pendidikan`
--
ALTER TABLE `pendidikan`
  ADD CONSTRAINT `pendidikan_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `biodata` (`user_id`) ON DELETE CASCADE;

--
-- Constraints for table `pengalaman`
--
ALTER TABLE `pengalaman`
  ADD CONSTRAINT `pengalaman_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `biodata` (`user_id`) ON DELETE CASCADE;

--
-- Constraints for table `portofolio`
--
ALTER TABLE `portofolio`
  ADD CONSTRAINT `portofolio_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `biodata` (`user_id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
