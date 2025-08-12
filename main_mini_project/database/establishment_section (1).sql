-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 24, 2023 at 08:48 PM
-- Server version: 10.4.28-MariaDB
-- PHP Version: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `establishment_section`
--

-- --------------------------------------------------------

--
-- Table structure for table `leaves`
--

CREATE TABLE `leaves` (
  `id` int(11) NOT NULL,
  `eid` int(11) NOT NULL COMMENT 'Employee ID',
  `ename` varchar(255) NOT NULL COMMENT 'Employee''s Username',
  `descr` varchar(255) NOT NULL COMMENT 'Leave Reason',
  `fromdate` date NOT NULL,
  `todate` date NOT NULL,
  `status` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `leaves`
--

INSERT INTO `leaves` (`id`, `eid`, `ename`, `descr`, `fromdate`, `todate`, `status`) VALUES
(1, 2, 'williams', 'Other : Demo Test', '2021-07-01', '2021-07-02', 'Rejected'),
(2, 2, 'williams', 'Sabbatical : Testing after setting up dates', '2021-07-25', '2021-07-27', 'Pending'),
(3, 4, 'elissa', 'Sick : Won\'t be able to join as I am not feeling well enough! Need to take some rest.', '2021-07-25', '2021-07-27', 'Pending'),
(4, 2, 'williams', 'Vacation : test after setting up interval days', '2021-07-25', '2021-08-04', 'Pending'),
(5, 5, 'gordon', 'Casual : need to spend some time with my family!', '2021-07-26', '2021-07-28', 'Pending'),
(6, 6, 'edith', 'Sick : I need to Quarantine myself!', '2021-07-26', '2021-08-09', 'Accepted'),
(7, 5, 'gordon', 'Maternity / Paternity : Need to take care of my newborn', '2021-07-26', '2021-08-02', 'Accepted'),
(8, 2, 'williams', 'Casual : going on a vacation', '2021-07-27', '2021-08-03', 'Rejected');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `fullname` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `type` varchar(150) NOT NULL,
  `email` varchar(255) NOT NULL,
  `gender` varchar(150) NOT NULL,
  `city` varchar(255) NOT NULL,
  `department` varchar(255) NOT NULL,
  `phone` varchar(150) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `fullname`, `name`, `password`, `type`, `email`, `gender`, `city`, `department`, `phone`) VALUES
(1, 'Liam Moore', 'liam', '$2y$10$7rLSvRVyTQORapkDOqmkhetjF6H9lJHngr4hJMSM2lHObJbW5EQh6', 'admin', 'liamoore@gmail.com', 'Male', 'Seattle', 'HR', '7458965000'),
(2, 'Will Williams', 'williams', '$2y$10$NjAyZjNlNTlkOTMyMmIyYejMwaXLwOFJCppILaR0.AmyrNlmO0JS2', 'employee', 'williams@gmail.com', 'Male', 'Boston', 'IT Support', '7412589650'),
(3, 'John Smith', 'johnsmith', '$2y$10$ZTY1NzVmMDJjNDdjYTU5YOCU.DCwg6aozzlER9OJQZOr.ElTfDiEm', 'employee', 'johnns@gmail.com', 'Male', 'Seattle', 'Marketing and Sales', '7458965555'),
(4, 'Elissa Parker', 'elissa', '$2y$10$ZjU1MWNhNzEzYzE1NDFlNe16xtxBPvyzUvoCDarzc8.0Iy2LuAHcO', 'employee', 'eparker@gmail.com', 'Female', 'Boston', 'Marketing and Sales', '7890000010'),
(5, 'Joshua Gordon', 'gordon', '$2y$10$ODRmZWRiMDVjMjU4MmE4O.o4gd1xaga.DkOqBAkNs8gobYFOD8JNO', 'employee', 'gordonj@gmail.com', 'Male', 'Atlanta', 'Customer Support', '7458960000'),
(6, 'Edith Graham', 'edith', '$2y$10$OTUyYTFlNDg1NTlhMjEwO.Lj4vqVaPWUVdrPZQ8nj2YZ1otkAAI.O', 'employee', 'edith@gmail.com', 'Female', 'Seattle', 'Test Team', '7410256001');

-- --------------------------------------------------------

--
-- Table structure for table `user_form`
--

CREATE TABLE `user_form` (
  `name` varchar(40) NOT NULL,
  `id` int(255) NOT NULL,
  `email` varchar(40) NOT NULL,
  `password` varchar(10) NOT NULL,
  `user_type` enum('admin','staff','HOD','Principal') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user_form`
--

INSERT INTO `user_form` (`name`, `id`, `email`, `password`, `user_type`) VALUES
('aaditya', 0, 'aadityakolhapure28@gmail.com', 'e10adc3949', ''),
('aakash', 0, 'kolhapureaaditya25@gmail.com', '81dc9bdb52', ''),
('smita', 0, 'adi123@gmail.com', '202cb962ac', ''),
('aadityakol', 0, 'aadityakolhapure28@gmail.com', '698d51a19d', ''),
('rohan', 0, 'rohan@gmail.com', '202cb962ac', 'staff'),
('gaurav', 0, 'gaurav@gmail.com', '202cb962ac', 'Principal'),
('prem', 0, 'prem@gmail.com', '202cb962ac', 'Principal'),
('rushi', 0, 'moterushikesh39@gmail.com', '202cb962ac', 'HOD'),
('ROHAN', 0, 'ram@gmail.com', '202cb962ac', 'HOD');

-- --------------------------------------------------------

--
-- Table structure for table `user_login`
--

CREATE TABLE `user_login` (
  `username` varchar(255) NOT NULL,
  `eid` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(200) NOT NULL,
  `user_type` enum('principal','hod','admin','staff') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user_login`
--

INSERT INTO `user_login` (`username`, `eid`, `email`, `password`, `user_type`) VALUES
('aaditya', '789456123', 'aaditya28@gmail.com', '$2y$10$Ko3a6kVFh8EqitewrU7Ar.QmxpYVyWTgd1rnYva4mC/DgU6.2mljK', 'staff'),
('ram', '', 'ram@gmail.com', '$2y$10$SqGB6.e3RdB2wmOmnOVCZeYI4JeCgkge8ES0OpAxRkwBQLBXbwoc6', 'admin'),
('8983081348', '', 'sham@gmail.com', '$2y$10$XMq5Lm5wj1ft3Ul0EyOTge..FEjNAQX7RbPs2TxjFK4h6sHgCM95.', 'staff'),
('smita', '123456789', 'smita@gmail.com', '$2y$10$sRJcFJiXRF8AomBUrt9iFuz0p186ga0evIyP/663iXMh/wnr5g2J.', 'hod');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `leaves`
--
ALTER TABLE `leaves`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `user_login`
--
ALTER TABLE `user_login`
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `leaves`
--
ALTER TABLE `leaves`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=124;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
