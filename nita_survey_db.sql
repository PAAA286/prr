-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 26, 2026 at 04:27 PM
-- Server version: 8.0.46
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `nita_survey_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `survey_responses`
--

CREATE TABLE `survey_responses` (
  `id` int NOT NULL,
  `submitted_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `mda` varchar(150) NOT NULL,
  `department` varchar(100) NOT NULL,
  `role_level` varchar(100) NOT NULL,
  `years_of_service` varchar(50) DEFAULT NULL,
  `uses_computer` varchar(50) NOT NULL,
  `b1_device_use` tinyint DEFAULT NULL,
  `b2_internet_search` tinyint DEFAULT NULL,
  `b3_online_forms` tinyint DEFAULT NULL,
  `b4_email_comm` tinyint DEFAULT NULL,
  `b5_govt_systems` tinyint DEFAULT NULL,
  `b6_learn_software` tinyint DEFAULT NULL,
  `b7_help_others` tinyint DEFAULT NULL,
  `c1_easier_access` tinyint DEFAULT NULL,
  `c2_comfort_level` tinyint DEFAULT NULL,
  `c3_service_improve` tinyint DEFAULT NULL,
  `c4_job_worry` tinyint DEFAULT NULL,
  `c5_informed_level` tinyint DEFAULT NULL,
  `c6_leadership_commit` tinyint DEFAULT NULL,
  `c7_training_need` tinyint DEFAULT NULL,
  `d1_biggest_concern` text,
  `d2_support_needed` text,
  `d3_training_preferences` text,
  `d4_training_timing` varchar(100) DEFAULT NULL,
  `d5_readiness_score` tinyint DEFAULT NULL,
  `e_other_comments` text
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `survey_responses`
--

INSERT INTO `survey_responses` (`id`, `submitted_at`, `mda`, `department`, `role_level`, `years_of_service`, `uses_computer`, `b1_device_use`, `b2_internet_search`, `b3_online_forms`, `b4_email_comm`, `b5_govt_systems`, `b6_learn_software`, `b7_help_others`, `c1_easier_access`, `c2_comfort_level`, `c3_service_improve`, `c4_job_worry`, `c5_informed_level`, `c6_leadership_commit`, `c7_training_need`, `d1_biggest_concern`, `d2_support_needed`, `d3_training_preferences`, `d4_training_timing`, `d5_readiness_score`, `e_other_comments`) VALUES
(1, '2026-08-26 14:01:10', 'Ghana Revenue Authority (GRA)', 'Finance and Accounts', 'Director / Deputy Director', '1 - 3 years', 'Yes, every day', 4, 4, 4, 3, 3, 2, 2, 3, 2, 3, 3, 3, 3, 3, 'gfdsdklk', 'lllhrrdfcvcd', 'Classroom (in-person group training)', 'As soon as possible (before any changes are made)', 3, '');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `survey_responses`
--
ALTER TABLE `survey_responses`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `survey_responses`
--
ALTER TABLE `survey_responses`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
