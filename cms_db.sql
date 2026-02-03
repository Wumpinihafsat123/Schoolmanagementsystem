-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 10, 2025 at 02:34 PM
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
-- Database: `cms_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `full_name` varchar(255) NOT NULL,
  `role` enum('admin','client') NOT NULL DEFAULT 'client',
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `contact` varchar(255) NOT NULL,
  `identification_number` varchar(255) NOT NULL,
  `dob` date NOT NULL,
  `image` varchar(255) NOT NULL,
  `created_at` date NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `full_name`, `role`, `email`, `password`, `contact`, `identification_number`, `dob`, `image`, `created_at`) VALUES
(1, 'Abdul-Malik', 'admin', 'mklive073@gmail.com', '25d55ad283aa400af464c76d713c07ad', '0598119955', 'GHA-724344907-0', '2015-11-12', 'uploads/1762721039_bg1.jpg', '2025-11-04'),
(2, 'asdfghggf', 'client', 'abdulmalikalhassan55@gmail.com', '25d55ad283aa400af464c76d713c07ad', '874512', '1589', '2016-01-05', 'sdfg', '2025-11-05'),
(3, 'asdfghggf', 'admin', 'www.hazardboy88@gmail.com', '25d55ad283aa400af464c76d713c07ad', '874512', '1589', '2012-02-29', 'sdfg', '2025-11-05'),
(8, 'asdfghggf', 'admin', 'abdulmalikalhassan5544@gmail.com', '25f9e794323b453885f5181f1b624d0b', '874512', '1589', '2025-10-29', 'sdfgjhgf', '2025-11-07'),
(9, 'Ali', 'client', 'ali@yahoo.com', '25d55ad283aa400af464c76d713c07ad', '874512', '1589', '2021-02-07', 'sdfg', '2025-11-07'),
(10, 'Abdul-Malik Alhassan', 'admin', 'mowardbglobal@gmail.com', '25d55ad283aa400af464c76d713c07ad', '0598119955', 'GHA-724344907-6', '1999-10-10', 'uploads/1762717847_bg.jpg', '2025-11-09');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
