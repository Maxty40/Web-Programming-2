-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 10, 2026 at 07:03 AM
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
-- Database: `dbPortofolio`
--

-- --------------------------------------------------------

--
-- Table structure for table `Level`
--

CREATE TABLE `Level` (
  `ID_Level` int(11) PRIMARY KEY NOT NULL,
  `Level_Name` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `Level`
--

INSERT INTO `Level` (`ID_Level`, `Level_Name`) VALUES
(1, 'TK');

-- --------------------------------------------------------

--
-- Table structure for table `Studies`
--

CREATE TABLE `Studies` (
  `ID_Studies` int(11) PRIMARY KEY AUTO_INCREMENT,
  `Studies_Name` varchar(100) NOT NULL,
  `ID_Level` INT(11) NOT NULL,
  `Information`,
  `Graduation_Year` VARCHAR(10),
  `School_Image` VARCHAR(255),
  Foreign Key (ID_Level) REFERENCES Level(ID_Level)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `Studies`
--

INSERT INTO `Studies` (`ID_Studies`, `Studies_Name`, `ID_Level`, `Information`, `Graduation_Year`, `School_Image`) VALUES
(1, 'TK Pelangi', '1', 'Masa Kecil', 2011, 'img/tk_pelangi.png');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `Level`
--
ALTER TABLE `Level`
  ADD PRIMARY KEY (`ID_Level`),
  ADD UNIQUE KEY `Level_Name` (`Level_Name`);

--
-- Indexes for table `Studies`
--
ALTER TABLE `Studies`
  ADD PRIMARY KEY (`ID_Studies`),
  ADD UNIQUE KEY `Studies_Name` (`Studies_Name`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `Level`
--
ALTER TABLE `Level`
  MODIFY `ID_Level` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `Studies`
--
ALTER TABLE `Studies`
  MODIFY `ID_Studies` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;