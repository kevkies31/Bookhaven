-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 03, 2025 at 05:38 PM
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
-- Database: `enrollment_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `fullname` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `profile_image` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `fullname`, `email`, `profile_image`) VALUES
(21, 'admin', '$2y$10$1hNHqb0w2Dq00WyWuL8UyueHk04mj55iuhNIrobDk0Ocog5jKWepG', '', '', NULL),
(23, 'clint', '$2y$10$j.6BB0ZT9fgJF08jwrFPsuvceh/Z/Y2B3OsuThpsGrS/2wIBHji.a', 'Curt Kevin Cubian', 'sungjinwoo095@gmail.com', NULL),
(24, 'yrenetzy', '$2y$10$aOrz2wDkbTQU2qRed10M9ezj93mMkUqpm7ifiedHevLGgBRj2mhei', 'Yrene Bawang', 'bawangyrene@gmail.com', NULL),
(27, 'Curt', '$2y$10$oqyl1l6Zi9kkUWOS/iXx2OQkP87HVNkceIG9noutuh4vCs519.3N6', 'Curt Kevin Crumb', 'niggas@gmail.com', NULL),
(28, 'Mandee', '$2y$10$8/4ASkl4gOv2lUUpjDJnS.sBAvhpd85tjJHYLlGBJSE4KNbukjUei', 'Mandee Legasan', 'pleasedontbe@gmail.com', NULL),
(29, 'Biboy', '$2y$10$SBhEmsoZsPwmgBwWMrkvUus4THHnShGnSJtKKzkV.jWRJvAfWkMUq', 'Kimoy Cubian', 'clintcrumb@gmail.com', NULL),
(30, 'jofrance', '$2y$10$pFLKCuEeIe9nLF3dMkgLJOscQ7rAI3wo3/gqDCm1L1YwzLVBN6kMe', 'Jofrance', 'abnoysijofrance@gmail.com', 'uploads/profile_692d3b10022d96.04761548.png');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
