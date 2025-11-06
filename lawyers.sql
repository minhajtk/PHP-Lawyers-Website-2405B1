-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 27, 2024 at 11:17 PM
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
-- Database: `lawyers`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `name` varchar(50) NOT NULL,
  `email` varchar(50) NOT NULL,
  `password` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`name`, `email`, `password`) VALUES
('shahnoor', 'shahnoor@gmail.com', 'shahnoor1248'),
('ghanyan', 'ghanyan@gmail.com', 'ghanyan1248'),
('shahnoor', 'shahnoor@gmail.com', 'shahnoor1248'),
('ghanyan', 'ghanyan@gmail.com', 'ghanyan1248');

-- --------------------------------------------------------

--
-- Table structure for table `appointment_slots`
--

CREATE TABLE `appointment_slots` (
  `id` int(11) NOT NULL,
  `date` date NOT NULL,
  `time` time NOT NULL,
  `duration` int(11) NOT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'available',
  `L_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `appointment_slots`
--

INSERT INTO `appointment_slots` (`id`, `date`, `time`, `duration`, `status`, `L_id`) VALUES
(16, '2024-10-16', '14:31:00', 69, 'booked', 3),
(17, '2024-10-16', '14:31:00', 69, 'booked', 3),
(26, '2024-10-28', '14:18:00', 67, 'Pending', NULL),
(27, '2024-10-28', '02:22:00', 50, 'Rejected', 4),
(28, '2024-10-28', '02:22:00', 50, 'Accepted', 4),
(29, '2024-10-28', '14:52:00', 50, 'Pending', 5),
(30, '2024-10-12', '14:52:00', 69, 'Pending', 7),
(31, '2024-10-31', '02:00:00', 69, 'Pending', 8);

-- --------------------------------------------------------

--
-- Table structure for table `customers`
--

CREATE TABLE `customers` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `password` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `customers`
--

INSERT INTO `customers` (`id`, `name`, `email`, `status`, `created_at`, `updated_at`, `password`) VALUES
(15, 'moin kela', 'moin@example.com', 'active', '2024-10-27 14:17:29', '2024-10-27 18:51:19', '$2y$10$q8fPaOX5t9CvWFPFGtN1ZulktRmGnwbSsYSolQKyCnE.XEU5b.GeK'),
(17, 'samikela', 'sami@example.com', 'active', '2024-10-27 14:17:57', '2024-10-27 14:17:57', '$2y$10$mkC.hDdJFYAJvEU1xW.pQ.JNIuy7ilvntcJAGgHu83PshCyH.fYGO'),
(18, 'ghanyan', 'ghanyan@example.com', 'active', '2024-10-27 15:57:15', '2024-10-27 15:57:15', '$2y$10$UoWpim9BtCgeS6Qk.lAmvO2q0JQ20j1euUpN4hXr8IMZdTLLRS0AG'),
(22, 'shahnoor', 'shahnoor@gmail.com', 'active', '2024-10-27 22:02:54', '2024-10-27 22:02:54', '$2y$10$cjVYWXrEJ5.tYWWlGNkgE.KSukxxqCy3c5UdOu2rWSP6PDNDgodCS');

-- --------------------------------------------------------

--
-- Table structure for table `lawyers`
--

CREATE TABLE `lawyers` (
  `L_id` int(20) NOT NULL,
  `L_desc` varchar(100) NOT NULL,
  `L_loct` varchar(100) NOT NULL,
  `L_spec` varchar(100) NOT NULL,
  `L_img` blob NOT NULL,
  `L_name` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `lawyers`
--

INSERT INTO `lawyers` (`L_id`, `L_desc`, `L_loct`, `L_spec`, `L_img`, `L_name`, `email`) VALUES
(4, 'Experienced Criminal Defence Authority With a strong in a court room', 'Los Angeles', 'Criminal Lawyer', 0x312e706e67, 'Henry Miller', 'henry@gmail.com'),
(5, 'Skilled in various  aspects of criminal law, focusing on violent crimes', 'Los Angles', 'Criminal Lawyer', 0x322e706e67, 'Jon Anderson', 'jonanderson@gmail.com'),
(7, 'Focused on divorce and custody cases', 'Karachi', 'family Lawyer', 0x672e31206a70672e6a7067, 'Amna Manahil', 'amna@gmail.com'),
(8, 'Focuses in domestic violence cases and legal acid', 'Lahore', 'family Lawyer', 0x672e33206a70672e6a7067, 'Sajida Malik', 'sajida@gmail.com'),
(9, 'Experinced in commercial real state and leasing', 'Karachi', 'Real-Estate Lawyer', 0x696d672e386a70672e6a706567, 'Hasan Butt', 'hasan@gmail.com'),
(10, 'Specializes in property transaction and zoning laws', 'Lahore', 'Real-Estate Lawyer', 0x696d672e37206a70672e6a706567, 'Nidahil hussain', 'nidahil@gmail.com'),
(11, 'Focuses in real estate disputes and illegations', 'Lahore', 'Real-Estate Lawyer', 0x696d672e39206a70672e6a7067, 'Moiz Khan', 'moiz@gmail.com'),
(14, 'Best in Adoption and guardianship cases', 'karachi', 'Family Lawyer', 0x696d672e3130206a70672e6a706567, 'Mujtaba Khan', 'mujtaba@gmail.com\r\n'),
(24, 'very good in criminal cases', 'Los Angeles', 'criminal lawyer', 0x332e706e67, 'jake naked', ''),
(25, 'good in everything', 'wazirabad', 'real-estate lawyer', 0x363731656238306431363531335f696d672e3132206a70672e6a706567, 'ghanyan', 'ghanyan@example.com'),
(26, 'good', 'wazirabad', 'criminal lawyer', 0x363731656238356531376563365f696d672e32206a70672e706e67, 'ghanyan', 'ghanyan@example.com');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `appointment_slots`
--
ALTER TABLE `appointment_slots`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `customers`
--
ALTER TABLE `customers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `lawyers`
--
ALTER TABLE `lawyers`
  ADD PRIMARY KEY (`L_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `appointment_slots`
--
ALTER TABLE `appointment_slots`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32;

--
-- AUTO_INCREMENT for table `customers`
--
ALTER TABLE `customers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `lawyers`
--
ALTER TABLE `lawyers`
  MODIFY `L_id` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
