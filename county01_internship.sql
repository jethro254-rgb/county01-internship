-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 22, 2026 at 05:56 AM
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
-- Database: `county01_internship`
--

-- --------------------------------------------------------

--
-- Table structure for table `applicants`
--

CREATE TABLE `applicants` (
  `id` int(11) NOT NULL,
  `fullname` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `verification_code` varchar(6) DEFAULT NULL,
  `verified` tinyint(4) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `applicants`
--

INSERT INTO `applicants` (`id`, `fullname`, `email`, `password`, `verification_code`, `verified`, `created_at`) VALUES
(1, 'jethro', 'jethromaeke3568@gmail.com', '$2y$10$B1dcQG.hNQOOwfBCKUvPW.j8wi2IDb77i0ztzgbdIdbm8le3H5JDe', '671640', 1, '2026-01-21 12:35:17'),
(7, 'yvonne', 'yvonne@gmail.com', '$2y$10$pLfURdJOBjnhv1oH0DpBq.Ufr6seXw2GMFGh9x/mnu067eRRMm4OS', '363941', 1, '2026-01-21 12:53:42'),
(17, 'brian', 'brian@gmail.com', '$2y$10$WJJnfuTtLN1ezJ0ndzMEzOMq/DkjvM.742Bf8QEiCWtQV7HehkIdS', '775097', 0, '2026-01-21 14:10:09');

-- --------------------------------------------------------

--
-- Table structure for table `applications`
--

CREATE TABLE `applications` (
  `id` int(11) NOT NULL,
  `applicant_id` int(11) DEFAULT NULL,
  `course` varchar(100) DEFAULT NULL,
  `institution` varchar(100) DEFAULT NULL,
  `cv` varchar(255) DEFAULT NULL,
  `id_copy` varchar(255) DEFAULT NULL,
  `status` varchar(20) DEFAULT 'Pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `applications`
--

INSERT INTO `applications` (`id`, `applicant_id`, `course`, `institution`, `cv`, `id_copy`, `status`) VALUES
(1, 1, 'software engineering', 'kemu', 'uploads/documents/1768999087Certificate.pdf', 'uploads/documents/1768999087birth.jpeg', 'Pending'),
(2, 1, 'software engineering', 'kemu', 'uploads/documents/1768999270Certificate.pdf', 'uploads/documents/1768999270birth.jpeg', 'Pending'),
(3, 7, 'software engineering', 'kemu', 'uploads/documents/1769000298clmsCertificate.pdf', 'uploads/documents/1769000298Certificate.pdf', 'Pending'),
(4, 7, 'software engineering', 'kemu', 'uploads/documents/1769000410clmsCertificate.pdf', 'uploads/documents/1769000410Certificate.pdf', 'Pending'),
(5, 7, 'software engineering', 'kemu', 'uploads/documents/1769000601clmsCertificate.pdf', 'uploads/documents/1769000601Certificate.pdf', 'Pending');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `applicants`
--
ALTER TABLE `applicants`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `applications`
--
ALTER TABLE `applications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `applicant_id` (`applicant_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `applicants`
--
ALTER TABLE `applicants`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `applications`
--
ALTER TABLE `applications`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `applications`
--
ALTER TABLE `applications`
  ADD CONSTRAINT `applications_ibfk_1` FOREIGN KEY (`applicant_id`) REFERENCES `applicants` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
