-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 19, 2024 at 11:21 AM
-- Server version: 10.4.27-MariaDB
-- PHP Version: 8.2.0

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `retrosprint`
--

-- --------------------------------------------------------

--
-- Table structure for table `gebruikers`
--

CREATE TABLE `gebruikers` (
  `id` int(11) NOT NULL,
  `voornaam` varchar(100) NOT NULL,
  `achternaam` varchar(100) NOT NULL,
  `studentennummer` int(11) DEFAULT NULL,
  `emailadres` varchar(100) NOT NULL,
  `wachtwoord` varchar(100) NOT NULL,
  `permissies` enum('student','docent') NOT NULL DEFAULT 'student',
  `profielfoto` mediumblob DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `retrospectives`
--

CREATE TABLE `retrospectives` (
  `id` int NOT NULL,
  `naam` varchar(100) NOT NULL,
  `deadline` datetime DEFAULT NULL,
  `toegevoegdOp` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `aangemaaktDoor` int NOT NULL,
  `status` enum('Actief','Gearchiveerd','Deadline verstreken') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `retrospectives data`
--

CREATE TABLE `retrospectives_data` (
  `id` int NOT NULL,
  `retrospectiveID` int NOT NULL,
  `gebruikerID` int NOT NULL,
  `teamID` varchar(255) NOT NULL,
  `status` varchar(8) NOT NULL DEFAULT 'Afgerond',
  `beoordeling` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `teams`
--

CREATE TABLE `teams` (
  `id` int(11) NOT NULL,
  `teamID` varchar(255) NOT NULL,
  `gebruikerID` int(11) NOT NULL,
  `toegevoegd_op` datetime DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `retrospective_vragen`
--

CREATE TABLE `retrospective_vragen` (
  `id` int(11) NOT NULL,
  `vraag` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `gebruikers`
--
ALTER TABLE `gebruikers`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `retrospectives`
--
ALTER TABLE `retrospectives`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `retrospectives data`
--
ALTER TABLE `retrospectives_data`
  ADD PRIMARY KEY (`id`),
  ADD KEY `retrospectiveID` (`retrospectiveID`,`gebruikerID`),
  ADD KEY `gebruikerID` (`gebruikerID`);

--
-- Indexes for table `teams`
--
ALTER TABLE `teams`
  ADD PRIMARY KEY (`id`),
  ADD KEY `gebruikerID` (`gebruikerID`);

--
-- Indexes for table `retrospective_vragen`
--
ALTER TABLE `retrospective_vragen`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `gebruikers`
--
ALTER TABLE `gebruikers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `retrospectives`
--
ALTER TABLE `retrospectives`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `retrospectives data`
--
ALTER TABLE `retrospectives_data`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `teams`
--
ALTER TABLE `teams`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `retrospectives data`
--
ALTER TABLE `retrospectives_data`
  ADD CONSTRAINT `retrospectives data_ibfk_1` FOREIGN KEY (`retrospectiveID`) REFERENCES `retrospectives` (`id`),
  ADD CONSTRAINT `retrospectives data_ibfk_2` FOREIGN KEY (`gebruikerID`) REFERENCES `teams` (`id`);

--
-- Constraints for table `teams`
--
ALTER TABLE `teams`
  ADD CONSTRAINT `teams_ibfk_1` FOREIGN KEY (`gebruikerID`) REFERENCES `gebruikers` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
