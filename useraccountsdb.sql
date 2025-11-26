-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 28, 2025 at 03:26 PM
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
-- Database: `useraccountsdb`
--

-- --------------------------------------------------------

--
-- Table structure for table `accounts`
--

CREATE TABLE `accounts` (
  `id` int(10) NOT NULL,
  `username` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `failed_attempts` int(11) DEFAULT 0,
  `lockout_time` datetime DEFAULT NULL,
  `FirstName` varchar(50) NOT NULL,
  `LastName` varchar(50) NOT NULL,
  `phone` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `accounts`
--

INSERT INTO `accounts` (`id`, `username`, `email`, `password`, `failed_attempts`, `lockout_time`, `FirstName`, `LastName`, `phone`) VALUES
(1, 'jonathan', 'jonathan@gmail.com', '$2y$10$Te4pRK98ZrgYAo//JbhehOlgwVcDyulBzKvWjx40lbqR6G9t5.qre', 0, NULL, '', '', ''),
(2, 'nat', 'nat@gmail.com', '$2y$10$tCUad9xWLRV8aIoZAregI.TsmRpYnd0ZkNZo1QfWQ3QwI64qAlRRi', 0, NULL, '', '', ''),
(3, 'manaloto', 'manaloto@gmail.com', '$2y$10$fqCBi6dUvExPlltEa6YZIurOqOaqgtr4bjxxPjvkOh2t/P1udsjcC', 0, NULL, '', '', ''),
(4, 'manaloto2', 'manaloto2@gmail.com', '$2y$10$CW2G2uTH.AlyqEIk5MA7.u3zjW7RqiBtq/iEHh/76Hd5cqyNbyv/q', 0, NULL, '', '', ''),
(5, 'nat2', 'jonathannatnat29@gmail.com', '$2y$10$NUaPBnwC3kjyttaQ1ONK4OxPo6tZ4MBISWbMbOjLJoPCX9JR9pwfK', 0, NULL, 'jonathan', 'nat', '09198843279');

-- --------------------------------------------------------

--
-- Table structure for table `password_resets`
--

CREATE TABLE `password_resets` (
  `id` int(11) NOT NULL,
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `code` varchar(10) NOT NULL,
  `expires_at` datetime NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `password_resets`
--

INSERT INTO `password_resets` (`id`, `email`, `token`, `code`, `expires_at`, `created_at`) VALUES
(3, 'jonathannatnat29@gmail.com', 'ecb156dc899265523af6048b42bc224da82317638d4276240229804cc18bb304', '3232', '2025-05-27 18:25:23', '2025-05-27 16:15:23');

-- --------------------------------------------------------

--
-- Table structure for table `trip_schedules`
--

CREATE TABLE `trip_schedules` (
  `id` int(10) NOT NULL,
  `user_id` int(10) NOT NULL,
  `username` varchar(255) NOT NULL,
  `destination_country` varchar(100) NOT NULL,
  `destination_city` varchar(100) NOT NULL,
  `activities` text DEFAULT NULL,
  `information_needed` text DEFAULT NULL,
  `trip_date` date NOT NULL,
  `trip_time` time NOT NULL,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `trip_schedules`
--

INSERT INTO `trip_schedules` (`id`, `user_id`, `username`, `destination_country`, `destination_city`, `activities`, `information_needed`, `trip_date`, `trip_time`, `notes`, `created_at`, `updated_at`) VALUES
(1, 1, 'jonathan', 'Australia', 'Brisbane', 'Kayaking', 'Weather', '0000-00-00', '00:00:00', '', '2025-05-27 17:24:57', '2025-05-27 17:24:57'),
(2, 1, 'jonathan', 'Australia', 'Brisbane', 'Kayaking', 'Weather', '0000-00-00', '00:00:00', '', '2025-05-27 17:25:02', '2025-05-27 17:25:02'),
(3, 1, 'jonathan', 'Finland', 'Tampere', 'Kayaking', 'Transportation', '2025-05-29', '13:36:00', '', '2025-05-27 17:34:13', '2025-05-27 17:34:13');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `accounts`
--
ALTER TABLE `accounts`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `password_resets`
--
ALTER TABLE `password_resets`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `trip_schedules`
--
ALTER TABLE `trip_schedules`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `accounts`
--
ALTER TABLE `accounts`
  MODIFY `id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `password_resets`
--
ALTER TABLE `password_resets`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `trip_schedules`
--
ALTER TABLE `trip_schedules`
  MODIFY `id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `trip_schedules`
--
ALTER TABLE `trip_schedules`
  ADD CONSTRAINT `trip_schedules_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `accounts` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
