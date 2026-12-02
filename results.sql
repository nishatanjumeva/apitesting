-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 31, 2026 at 08:39 AM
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
-- Database: `result_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `results`
--

CREATE TABLE `results` (
  `id` int(11) NOT NULL,
  `student_name` varchar(100) NOT NULL,
  `student_reg` varchar(30) DEFAULT NULL,
  `subject` varchar(100) NOT NULL,
  `marks` int(11) NOT NULL,
  `grade` varchar(5) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `results`
--

INSERT INTO `results` (`id`, `student_name`, `student_reg`, `subject`, `marks`, `grade`, `created_at`) VALUES
(1, 'Rahim Ahmed', '2023001', 'CSE', 95, 'A+', '2026-10-31 07:38:39'),
(2, 'Karim Hasan khan', '2023002', 'Mathematics', 80, 'A-', '2026-10-31 07:38:39'),
(3, 'Nishat Anjum eva', '2023003', 'Database', 95, 'A+', '2026-10-31 07:38:39'),
(4, 'Nishat Anjum Eva', '2023004', 'English', 78, 'B+', '2026-10-31 07:38:39'),
(5, 'Tanvir Hossain', '2023005', 'CSE', 65, 'C+', '2026-10-31 07:38:39'),
(6, 'Mim Akter', '2023006', 'Mathematics', 88, 'A', '2026-10-31 07:38:39'),
(7, 'Fahim Rahman', '2023007', 'Database', 55, 'C', '2026-10-31 07:38:39'),
(8, 'Sumaiya Khan', '2023008', 'English', 95, 'A+', '2026-10-31 07:38:39'),
(9, 'Sakib Ahmed', '2023009', 'CSE', 81, 'A-', '2026-10-31 07:38:39'),
(11, 'Arif Hossain', '2023011', 'Software Engineering', 87, 'A', '2026-10-31 07:38:39'),
(12, 'Arif Hossain', '2023011', 'Software Engineering', 87, 'A', '2026-10-31 07:38:39');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `results`
--
ALTER TABLE `results`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `results`
--
ALTER TABLE `results`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
