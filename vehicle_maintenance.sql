-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Mar 16, 2026 at 07:02 AM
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
-- Database: `vehicle_maintenance`
--

-- --------------------------------------------------------

--
-- Table structure for table `maintenance_records`
--

CREATE TABLE `maintenance_records` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `vehicle_name` varchar(100) NOT NULL,
  `service_date` date NOT NULL,
  `description` text DEFAULT NULL,
  `cost` decimal(10,2) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `maintenance_records`
--

INSERT INTO `maintenance_records` (`id`, `user_id`, `vehicle_name`, `service_date`, `description`, `cost`, `created_at`) VALUES
(1, 2, 'Honda', '2026-02-13', 'change oil', 1800.00, '2026-03-14 14:58:40'),
(3, 2, 'Nissan', '2026-01-15', 'Tire Replacement', 4000.00, '2026-03-15 15:48:43'),
(4, 2, 'Mitsubishi', '2025-09-15', 'Brake Pad Replacement', 5000.00, '2026-03-15 15:51:06'),
(5, 2, 'Hyundai', '2025-06-15', 'Fuel system cleaning', 4500.00, '2026-03-15 15:54:36'),
(6, 2, 'Toyota', '2025-10-15', 'Battery/Check replacement', 3000.00, '2026-03-15 15:57:35'),
(7, 2, 'Suzuki', '2025-12-16', 'Air filter replacement', 4500.00, '2026-03-16 05:35:46');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','user') DEFAULT 'user',
  `remember_token` varchar(255) DEFAULT NULL,
  `last_login` timestamp NULL DEFAULT NULL,
  `craeted_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `password`, `role`, `remember_token`, `last_login`, `craeted_at`) VALUES
(1, 'Joshua', 'Josh@gmail.com', '$2y$10$xohafX49vcv6CWoGsP4UtOx0hbTzjgM8w/k1WkNxZjgYXvW5rShV2', 'user', 'd42fab73a1c083926e17ff373e3b01cc76c2c56e493c6a6aa5395a602bafa3f4', '2026-03-12 03:42:48', '2026-03-10 16:50:44'),
(2, 'Cherry', 'cherryP@gmail.com', '$2y$10$aHvq0JC7/j7f021QX5PE2OklQ7550hfq4RtnGXhx02XPK1180OqW6', 'user', 'fa4cacedeb470c7e0f4b4969f3f5c7a0944cec9e98e29b9efbba349c9f41b8e3', '2026-03-16 05:32:33', '2026-03-14 03:41:53');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `maintenance_records`
--
ALTER TABLE `maintenance_records`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `maintenance_records`
--
ALTER TABLE `maintenance_records`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `maintenance_records`
--
ALTER TABLE `maintenance_records`
  ADD CONSTRAINT `maintenance_records_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
