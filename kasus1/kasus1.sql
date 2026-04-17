-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 17, 2026 at 09:53 AM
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
-- Database: `pt_ski`
--

-- --------------------------------------------------------

--
-- Table structure for table `pekerja`
--

CREATE TABLE `pekerja` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) DEFAULT NULL,
  `kota` varchar(50) DEFAULT NULL,
  `pekerjaan` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pekerja`
--

INSERT INTO `pekerja` (`id`, `nama`, `kota`, `pekerjaan`) VALUES
(1, 'Jane Doe', 'Madrid', 'Programmer'),
(2, 'Adam Smith', 'London', 'UI/UX Designer'),
(3, 'Steven Berk', 'Madrid', 'System Analyst'),
(4, 'John Drink Water', 'Jakarta', 'Programmer'),
(5, 'Alphonse Calman', 'Paris', 'UI/UX Designer'),
(6, 'Paulo Verbose', 'Jakarta', 'System Analyst'),
(7, 'Rebecca Bernardo', 'Paris', 'Programmer'),
(8, 'Luis Petrucci', 'London', 'System Analyst'),
(9, 'Frank Bethoveen', 'Madrid', 'UI/UX Designer'),
(10, 'Calumn Sweet', 'Jakarta', 'UI/UX Designer'),
(11, 'Edward Campbell', 'Lisbon', 'Programmer'),
(12, 'Harry Potter', 'Jakarta', 'UI/UX Designer'),
(13, 'Gilberto', 'Lisbon', 'System Analyst'),
(14, 'Luka Smitic', 'Madrid', 'Programmer');

-- --------------------------------------------------------

--
-- Stand-in structure for view `view_jumlah_kota`
-- (See below for the actual view)
--
CREATE TABLE `view_jumlah_kota` (
`kota` varchar(50)
,`jumlah` bigint(21)
);

-- --------------------------------------------------------

--
-- Stand-in structure for view `view_jumlah_pekerjaan`
-- (See below for the actual view)
--
CREATE TABLE `view_jumlah_pekerjaan` (
`pekerjaan` varchar(50)
,`jumlah` bigint(21)
);

-- --------------------------------------------------------

--
-- Structure for view `view_jumlah_kota`
--
DROP TABLE IF EXISTS `view_jumlah_kota`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `view_jumlah_kota`  AS SELECT `pekerja`.`kota` AS `kota`, count(0) AS `jumlah` FROM `pekerja` GROUP BY `pekerja`.`kota` ;

-- --------------------------------------------------------

--
-- Structure for view `view_jumlah_pekerjaan`
--
DROP TABLE IF EXISTS `view_jumlah_pekerjaan`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `view_jumlah_pekerjaan`  AS SELECT `pekerja`.`pekerjaan` AS `pekerjaan`, count(0) AS `jumlah` FROM `pekerja` GROUP BY `pekerja`.`pekerjaan` ;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `pekerja`
--
ALTER TABLE `pekerja`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `pekerja`
--
ALTER TABLE `pekerja`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
