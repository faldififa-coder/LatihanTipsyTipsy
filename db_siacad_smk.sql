-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 27, 2026 at 02:36 PM
-- Server version: 10.4.6-MariaDB
-- PHP Version: 7.3.10

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_siacad_smk`
--

-- --------------------------------------------------------

--
-- Table structure for table `guru`
--

CREATE TABLE `guru` (
  `id` int(11) NOT NULL,
  `nip` varchar(20) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `jenis_kelamin` enum('L','P') NOT NULL,
  `user_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `guru`
--

INSERT INTO `guru` (`id`, `nip`, `nama`, `jenis_kelamin`, `user_id`) VALUES
(13, '7', 'Gervonta Tank', 'L', 33),
(14, '765432', 'Mike Wazowski C', 'L', 35),
(15, '282822', 'Gloo', 'L', 38);

-- --------------------------------------------------------

--
-- Table structure for table `mapel`
--

CREATE TABLE `mapel` (
  `id` int(11) NOT NULL,
  `kode_mapel` varchar(10) NOT NULL,
  `nama_mapel` varchar(100) NOT NULL,
  `guru_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `mapel`
--

INSERT INTO `mapel` (`id`, `kode_mapel`, `nama_mapel`, `guru_id`) VALUES
(4, '40', 'CHEMICAL REACTION', 13),
(8, '70', 'Tataboga', 15),
(9, 'PBP1', 'PABP', 14);

-- --------------------------------------------------------

--
-- Table structure for table `mengajar`
--

CREATE TABLE `mengajar` (
  `id` int(11) NOT NULL,
  `mapel_id` int(11) NOT NULL,
  `siswa_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `mengajar`
--

INSERT INTO `mengajar` (`id`, `mapel_id`, `siswa_id`) VALUES
(111, 30, 1),
(120, 4, 1),
(121, 4, 2),
(122, 4, 3),
(123, 30, 2),
(124, 30, 17),
(125, 30, 18),
(126, 30, 19),
(127, 30, 20),
(128, 30, 21),
(129, 4, 17),
(130, 4, 18),
(131, 4, 19),
(132, 4, 20),
(133, 4, 21),
(140, 8, 1),
(141, 8, 2),
(142, 8, 17),
(143, 8, 18),
(144, 8, 19),
(145, 8, 20),
(146, 8, 21),
(147, 8, 27),
(148, 8, 28),
(149, 8, 29),
(150, 9, 27),
(151, 9, 28),
(152, 9, 29);

-- --------------------------------------------------------

--
-- Table structure for table `nilai_rapor`
--

CREATE TABLE `nilai_rapor` (
  `id` int(11) NOT NULL,
  `siswa_id` int(11) NOT NULL,
  `mapel_id` int(11) NOT NULL,
  `nilai_kkm` int(11) NOT NULL,
  `nilai_pengetahuan` int(11) NOT NULL,
  `nilai_keterampilan` int(11) NOT NULL,
  `keterangan` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `nilai_rapor`
--

INSERT INTO `nilai_rapor` (`id`, `siswa_id`, `mapel_id`, `nilai_kkm`, `nilai_pengetahuan`, `nilai_keterampilan`, `keterangan`) VALUES
(1, 1, 1, 100, 100, 100, 'LULUS'),
(2, 2, 2, 80, 78, 87, 'LULUS'),
(3, 3, 3, 65, 54, 12, 'GAGAL'),
(4, 4, 4, 80, 76, 65, 'LULUS'),
(5, 5, 5, 199, 12, 24, 'LULUS BERSYARAT'),
(6, 15, 8, 65, 90, 90, 'LULUS'),
(7, 17, 8, 65, 69, 75, 'LULUS'),
(8, 19, 8, 65, 13, 12, 'GAGAL'),
(9, 28, 9, 65, 69, 58, 'GAGAL'),
(10, 28, 8, 65, 69, 65, 'LULUS');

-- --------------------------------------------------------

--
-- Table structure for table `siswa`
--

CREATE TABLE `siswa` (
  `id` int(11) NOT NULL,
  `nis` varchar(10) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `kelas` varchar(10) NOT NULL,
  `jenis_kelamin` enum('L','P') NOT NULL,
  `user_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `siswa`
--

INSERT INTO `siswa` (`id`, `nis`, `nama`, `kelas`, `jenis_kelamin`, `user_id`) VALUES
(1, '101010', 'Faldi', 'XI RPL 1', 'L', 1),
(15, '405060', 'Gaiya', 'X RPL 1', 'L', 34),
(17, '287272', 'Ahtong Nila Ikan', 'XI RPL 1', 'L', 37),
(18, '826262', 'Messi', 'XI RPL 1', 'L', 39),
(19, '8272727', 'Agus', 'XI RPL 1', 'L', 40),
(20, '8272728', 'Atik', 'XI RPL 1', 'L', 41),
(21, '27626281', 'Jidan', 'XI RPL 1', 'L', 42),
(22, '383377', 'Torres', 'XI RPL 2', 'L', 43),
(23, '3727282', 'David Raya', 'XI RPL 2', 'L', 44),
(24, '3738282', 'Eric Cantona', 'XI RPL 2', 'L', 45),
(25, '3838272', 'Gianluigi Buffon', 'XI RPL 2', 'L', 46),
(26, '3828283', 'Fabio Cannavaro', 'XI RPL 2', 'L', 47),
(27, '4747382', 'Gibran', 'X RPL V', 'L', 48),
(28, '4838382', 'Owo', 'X RPL V', 'L', 49),
(29, '593928', 'Owi', 'X RPL V', 'L', 50);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','guru','siswa') NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `role`, `created_at`) VALUES
(1, 'faldi', '123', 'siswa', '2026-08-24 04:38:20'),
(31, 'admin', '123', 'admin', '2026-10-05 06:25:56'),
(33, 'tank', '123', 'guru', '2026-09-29 01:30:44'),
(34, 'gaiya', '123', 'siswa', '2026-09-29 01:30:55'),
(35, 'wazo', '123', 'guru', '2026-10-05 05:45:19'),
(37, 'ahtong', '123', 'siswa', '2026-09-30 07:14:26'),
(38, 'gloo', '123', 'guru', '2026-10-12 06:30:03'),
(39, 'messi', '123', 'siswa', '2026-10-13 00:34:08'),
(40, 'agus', '123', 'siswa', '2026-10-13 00:41:20'),
(41, 'Atik', '123', 'siswa', '2026-10-13 00:43:42'),
(42, 'jidan', '123', 'siswa', '2026-10-13 00:45:52'),
(43, 'torres', '123', 'siswa', '2026-10-13 01:38:19'),
(44, 'david', '123', 'siswa', '2026-10-13 01:38:11'),
(45, 'cantona', '123', 'siswa', '2026-10-13 01:38:02'),
(46, 'buffon', '123', 'siswa', '2026-10-13 01:37:54'),
(47, 'fabio', '123', 'siswa', '2026-10-13 01:37:43'),
(48, 'gibran', '123', 'siswa', '2026-10-20 01:00:09'),
(49, 'owo', '123', 'siswa', '2026-10-20 01:01:24'),
(50, 'owi', '123', 'siswa', '2026-10-20 01:01:18');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `guru`
--
ALTER TABLE `guru`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `mapel`
--
ALTER TABLE `mapel`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `mengajar`
--
ALTER TABLE `mengajar`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `nilai_rapor`
--
ALTER TABLE `nilai_rapor`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `siswa`
--
ALTER TABLE `siswa`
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
-- AUTO_INCREMENT for table `guru`
--
ALTER TABLE `guru`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `mapel`
--
ALTER TABLE `mapel`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `mengajar`
--
ALTER TABLE `mengajar`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=153;

--
-- AUTO_INCREMENT for table `nilai_rapor`
--
ALTER TABLE `nilai_rapor`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `siswa`
--
ALTER TABLE `siswa`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=51;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
