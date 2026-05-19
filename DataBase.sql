-- phpMyAdmin SQL Dump
-- version 5.0.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jul 27, 2021 at 08:25 AM
-- Server version: 10.4.14-MariaDB
-- PHP Version: 7.4.11

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `dbms`
--

-- --------------------------------------------------------

--
-- Table structure for table `agents`
--

CREATE TABLE `agents` (
  `Type` varchar(50) DEFAULT NULL,
  `Pseudo_Name` varchar(100) DEFAULT NULL,
  `Agent_Key` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `agents`
--

INSERT INTO `agents` (`Type`, `Pseudo_Name`, `Agent_Key`) VALUES
('Senior Security Officer', 'Brain Fort', 'JOB-1016-ADM'),
('Junior Officer', 'Chandra Shekhar', 'BIC-1039-JUO'),
('Senior Security Officer', 'Logan Todd', 'MIL-1002-ADM'),
('Senior Officer', 'Donald Duck', 'KAT-1059-SEO'),
('Junior Officer', 'Olivia Isabella', 'LA0-1074-JUO'),
('Bomb Disposal Officer', 'Amor Akbor Anthoni', 'MTI-1159-BDO'),
('Senior Officer', 'Oliver Jenifa', 'SI0-1013-SEO'),
('Anti Terrorism Officer', 'Adam Noah', 'ST0-1033-ATO'),
('Senior Officer', 'Abu Osman', 'AA0-1012-SEO'),
('Security Officer', 'Cinderella', 'FZN-1034-SE');

-- --------------------------------------------------------

--
-- Table structure for table `agents_ranking`
--

CREATE TABLE `agents_ranking` (
  `Pseudo_Name` varchar(100) DEFAULT NULL,
  `Rank` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `agents_ranking`
--

INSERT INTO `agents_ranking` (`Pseudo_Name`, `Rank`) VALUES
('Brain Fort', 'Senior Security Officer'),
('Chandra Shekhar', 'Junior Officer'),
('Logan Todd', 'Senior Security Officer'),
('Donald Duck', 'Senior Officer'),
('Olivia Isabella', 'Junior Officer'),
('Amor Akbor Anthoni', 'Bomb Disposal Officer'),
('Oliver Jenifa', 'Senior Officer'),
('Adam Noah', 'Anti Terrorism Officer'),
('Abu Osman', 'Senior Officer'),
('Cinderella', 'Security Officer');

-- --------------------------------------------------------

--
-- Table structure for table `agent_details`
--

CREATE TABLE `agent_details` (
  `Agent_Key` varchar(50) NOT NULL,
  `Name` varchar(100) DEFAULT NULL,
  `Date_Of_Birth` varchar(50) DEFAULT NULL,
  `Image` varchar(500) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `agent_details`
--

INSERT INTO `agent_details` (`Agent_Key`, `Name`, `Date_Of_Birth`, `Image`) VALUES
('AA0-1012-SEO', 'Ali Akbor', '1986-07-20', 'Images/agentALi.png'),
('BIC-1039-JUO', 'Bickrom Kumar', '01-03-1991', 'Images/agentBickrom.png'),
('FZN-1034-SE', 'Fatema-Tuz-Zohora Nabila', '1999-11-16', 'Images/agentFatema.png'),
('JOB-1016-ADM', 'Jobair Ahammed Tusher', '01-01-1990', 'Images/agentJobair.png'),
('KAT-1059-SEO', 'Katha Chowdhury', '1993-10-12', 'Images/agentKatha.png'),
('LA0-1074-JUO', 'Laboni Akter', '1995-06-17', 'Images/agentLaboni.png'),
('MIL-1002-ADM', 'Mukhlesur Rahman', '1995-07-05', 'Images/agentMillon.png'),
('MTI-1159-BDO', 'Mohammad Torikul Islam', '1994-06-25', 'Images/agentTorikul.png'),
('SI0-1013-SEO', 'Shahroo Islam', '1989-03-22', 'Images/agentShahroo.png'),
('ST0-1033-ATO', 'Sayan Tusher', '1999-06-08', 'Images/agentTusher.png');

-- --------------------------------------------------------

--
-- Table structure for table `criminal`
--

CREATE TABLE `criminal` (
  `Criminal_Id` varchar(50) NOT NULL,
  `Name` varchar(100) DEFAULT NULL,
  `Special_Identification` varchar(1000) DEFAULT NULL,
  `image` varchar(1000) DEFAULT NULL,
  `Activiti` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `criminal`
--

INSERT INTO `criminal` (`Criminal_Id`, `Name`, `Special_Identification`, `image`, `Activiti`) VALUES
('AAF-019', 'Alif Ahmed Fahad', 'বরিশ্যাইল্লা ', 'Images/criminalFahad.jpg', 'Drug Dealer'),
('AR-24', 'Arpon Rudra', 'Dashing', 'Images/criminalArpon.jpg', 'Illigal Hacker'),
('FK-046', 'Fahim Kamal', 'Very Ugly :)', 'Images/criminalFahim.jpg', 'Drug Dealer'),
('FK-0462', 'Fahim Khan', 'Unknown', 'Images/criminalKhan.png', 'Terrorism'),
('FM0-006', 'Firoz Mollah', '6 fingures', 'Images/criminalFiroz.jpg', 'Illegal Weapon Dealer '),
('JFJ-040', 'Jannatul Jerin', 'Extra Cute', 'Images/criminalJerin.jpg', 'Twister'),
('PB0-054', 'Prema Barua', 'Nice Face', 'Images/criminalPrema.jpg', 'Cheating'),
('SNN-03', 'Sifat Nur Nupur', 'Very Beautiful', 'Images/criminalNupur.png', 'Lady Gang Star'),
('SSP-011', 'Sajia Sultana Puspo', 'Very Decent', 'Images/criminalPuspo.jpeg', 'Baby Traficant '),
('TA-53', 'Tanvir Ahmed', 'Very Polite', 'Images/criminalTanvir.jpg', 'Girls Traffiking');

-- --------------------------------------------------------

--
-- Table structure for table `logininfo`
--

CREATE TABLE `logininfo` (
  `UnserName` varchar(50) DEFAULT NULL,
  `PASSWORD` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `logininfo`
--

INSERT INTO `logininfo` (`UnserName`, `PASSWORD`) VALUES
('JOB-1016-ADM', '1914551016'),
('BIC-1039-JUO', '1814551039'),
('MIL-1002-ADM', '1914551002'),
('KAT-1059-SEO', '1914551059'),
('LA0-1074-JUO', '1914551074'),
('MTI-1159-BDO', '1914551159'),
('SI0-1013-SEO', '1914551013'),
('ST0-1033-ATO', '1914551033'),
('AA0-1012-SEO', '1914551012'),
('FZN-1034-SE', '1914551034');

-- --------------------------------------------------------

--
-- Table structure for table `mission_details`
--

CREATE TABLE `mission_details` (
  `Mission_Code` varchar(50) NOT NULL,
  `Name` varchar(50) DEFAULT NULL,
  `Start_Date` varchar(20) DEFAULT NULL,
  `Closing_Date` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `mission_details`
--

INSERT INTO `mission_details` (`Mission_Code`, `Name`, `Start_Date`, `Closing_Date`) VALUES
('BD-459', 'Clear Gang Star', '01.01.2021', '30.06.2021'),
('CAN-001', 'Hack the Hacker', '2021-07-01', '2021-08-31'),
('IND-550', 'Kill The Twister', '2021-01-25', '2021-07-25'),
('UAE-021', 'Anti Girls Trafficing', '2014-01-01', '2020-12-31'),
('USA-555', 'Stop Drug Traffiking ', '2021-07-04', '2021-07-05');

-- --------------------------------------------------------

--
-- Table structure for table `mission_feed_back`
--

CREATE TABLE `mission_feed_back` (
  `Mission_Code` varchar(50) NOT NULL,
  `Mission_Name` varchar(50) DEFAULT NULL,
  `Team_Name` varchar(50) DEFAULT NULL,
  `Main_Criminal` varchar(50) DEFAULT NULL,
  `Remarks` varchar(1000) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `mission_feed_back`
--

INSERT INTO `mission_feed_back` (`Mission_Code`, `Mission_Name`, `Team_Name`, `Main_Criminal`, `Remarks`) VALUES
('BD-459', 'Cleat Gang Star', 'Team Heroic', 'Sifat Nur Nupur', 'Agent Bickrom is Martyred'),
('CAN-001', 'Hack the Hacker', 'Team Rebel', 'Arpon Rudra', 'Arpon Was Arrested'),
('IND-550', 'Kill The Twister', 'Team Rebel', 'Jannatul Jerin', 'Criminal Was Killed...'),
('UAE-021', 'Anti Girls Trafficing', 'Hazardous Force', 'Tanvir Ahmed', 'All Girls Were Returned Home'),
('USA-555', 'Stop Drug Traffiking ', 'Talkative Group', 'Fahim Kamal', 'Katha Was Martyred :)');

-- --------------------------------------------------------

--
-- Table structure for table `teams`
--

CREATE TABLE `teams` (
  `Team_Name` varchar(100) NOT NULL,
  `Agent_Key` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `teams`
--

INSERT INTO `teams` (`Team_Name`, `Agent_Key`) VALUES
('Team Heroic', 'BIC-1039-JUO'),
('Team Rebel', 'JOB-1016-ADM'),
('Talkative Group', 'KAT-1059-SEO'),
('Hazardous Force', 'LA0-1074-JUO'),
('Lazy Hub', 'MIL-1002-ADM');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `agents`
--
ALTER TABLE `agents`
  ADD UNIQUE KEY `Pseudo_Name` (`Pseudo_Name`),
  ADD KEY `Agent_Key` (`Agent_Key`);

--
-- Indexes for table `agents_ranking`
--
ALTER TABLE `agents_ranking`
  ADD KEY `Pseudo_Name` (`Pseudo_Name`);

--
-- Indexes for table `agent_details`
--
ALTER TABLE `agent_details`
  ADD PRIMARY KEY (`Agent_Key`),
  ADD UNIQUE KEY `Agent_Key` (`Agent_Key`);

--
-- Indexes for table `criminal`
--
ALTER TABLE `criminal`
  ADD PRIMARY KEY (`Criminal_Id`),
  ADD UNIQUE KEY `Criminal_Id` (`Criminal_Id`);

--
-- Indexes for table `mission_details`
--
ALTER TABLE `mission_details`
  ADD PRIMARY KEY (`Mission_Code`),
  ADD UNIQUE KEY `Mission_Code` (`Mission_Code`);

--
-- Indexes for table `mission_feed_back`
--
ALTER TABLE `mission_feed_back`
  ADD PRIMARY KEY (`Mission_Code`);

--
-- Indexes for table `teams`
--
ALTER TABLE `teams`
  ADD PRIMARY KEY (`Team_Name`),
  ADD UNIQUE KEY `Team_Name` (`Team_Name`),
  ADD KEY `Agent_Key` (`Agent_Key`);

--
-- Constraints for dumped tables
--

--
-- Constraints for table `agents`
--
ALTER TABLE `agents`
  ADD CONSTRAINT `agents_ibfk_1` FOREIGN KEY (`Agent_Key`) REFERENCES `agent_details` (`Agent_Key`);

--
-- Constraints for table `agents_ranking`
--
ALTER TABLE `agents_ranking`
  ADD CONSTRAINT `agents_ranking_ibfk_1` FOREIGN KEY (`Pseudo_Name`) REFERENCES `agents` (`Pseudo_Name`);

--
-- Constraints for table `mission_feed_back`
--
ALTER TABLE `mission_feed_back`
  ADD CONSTRAINT `mission_feed_back_ibfk_1` FOREIGN KEY (`Mission_Code`) REFERENCES `mission_details` (`Mission_Code`);

--
-- Constraints for table `teams`
--
ALTER TABLE `teams`
  ADD CONSTRAINT `teams_ibfk_1` FOREIGN KEY (`Agent_Key`) REFERENCES `agent_details` (`Agent_Key`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
