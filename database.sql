-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Feb 03, 2026 at 06:27 AM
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
-- Database: `student_management`
--

-- --------------------------------------------------------

--
-- Table structure for table `grades`
--

CREATE TABLE `grades` (
  `id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `subject` varchar(100) NOT NULL,
  `marks` decimal(5,2) NOT NULL,
  `grade` varchar(2) NOT NULL,
  `semester` int(11) NOT NULL,
  `academic_year` varchar(9) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `grades`
--

INSERT INTO `grades` (`id`, `student_id`, `subject`, `marks`, `grade`, `semester`, `academic_year`, `created_at`, `updated_at`) VALUES
(1, 5, 'Medico', 20.00, 'F', 2, '2026', '2026-02-02 17:59:19', '2026-02-02 17:59:19'),
(2, 1, 'Engineering', 20.00, 'D', 7, '2026', '2026-02-02 18:01:06', '2026-02-02 18:01:06'),
(3, 1, 'Computer Science', 70.00, 'B+', 7, '2026', '2026-02-02 18:01:38', '2026-02-02 18:01:38'),
(5, 15, 'Engineering', 77.00, 'B+', 1, '2026', '2026-02-02 19:20:32', '2026-02-02 19:20:32'),
(6, 17, 'Computer Science', 100.00, 'A+', 8, '2026', '2026-02-02 19:21:46', '2026-02-02 19:21:46');

-- --------------------------------------------------------

--
-- Table structure for table `students`
--

CREATE TABLE `students` (
  `id` int(11) NOT NULL,
  `student_id` varchar(20) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(15) DEFAULT NULL,
  `course` varchar(100) DEFAULT NULL,
  `year` int(11) DEFAULT NULL,
  `grade` varchar(2) DEFAULT NULL,
  `enrollment_date` date DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `students`
--

INSERT INTO `students` (`id`, `student_id`, `name`, `email`, `phone`, `course`, `year`, `grade`, `enrollment_date`, `created_at`) VALUES
(1, 'S001', 'John Doe', 'john@school.edu', '1234567890', 'Computer Science', 3, 'A', '2022-09-01', '2026-02-02 15:31:54'),
(2, 'S002', 'Jane Smith', 'jane@school.edu', '0987654321', 'Mathematics', 2, 'B+', '2023-01-15', '2026-02-02 15:31:54'),
(3, 'S003', 'Bob Johnson', 'bob@school.edu', '1122334455', 'Physics', 4, 'A-', '2021-09-01', '2026-02-02 15:31:54'),
(5, 'STU101', 'Pranish', 'pranish@gmail.com', '9841236547', 'Mathematics', 1, 'C', '2026-02-01', '2026-02-02 17:44:35'),
(6, 'STU005', 'Anil Kumar', 'anil@school.edu', '9841236547', 'Computer Science', 2, '', '2026-02-02', '2026-02-02 18:28:51'),
(7, 'STU007', 'Shreya Pandey', 'pandey@school.edu', '9841414152', 'Mathematics', 3, NULL, '2026-02-02', '2026-02-02 18:30:05'),
(8, 'STU2244', 'Manisha Koirala', 'manisha@school.edu', '9856563252', 'Arts', 3, 'A+', '2026-02-02', '2026-02-02 18:32:02'),
(12, '12', 'Suman Gurung', 'gurung@school.edu', '9745214521', 'Chemistry', 3, 'F', '2026-01-30', '2026-02-02 18:55:31'),
(15, 'STU009', 'nisha deshar', 'nisha@school.edu', '9818889897', 'Arts', 3, 'A', '2026-02-02', '2026-02-02 19:08:25'),
(17, '4455', 'Aayush Maharjan', 'aayushmhzn555@gmail.com', '9841236547', 'Mathematics', 3, NULL, '2026-02-02', '2026-02-02 19:13:29'),
(20, '123456', 'Haku Chhabi', 'nischit@gmail.com', '9745214521', 'Mathematics', 1, NULL, '2026-02-03', '2026-02-03 03:40:39'),
(21, '9646', 'Haku Chhabi', 'testuser@example.com', '9745214521', 'Physics', 1, NULL, '2026-02-03', '2026-02-03 05:15:13'),
(22, '976', 'chhabi', 'chhabi@school.edu', '9745214521', 'Physics', 1, NULL, '2026-02-03', '2026-02-03 05:15:59'),
(23, '1233', 'krishnaman', 'krishnaman@gmail.com', '9818889897', 'Mathematics', 1, NULL, '2026-02-03', '2026-02-03 05:16:40'),
(24, '2345', 'babu', 'babu@school.edu', '9818889897', 'Mathematics', 1, NULL, '2026-02-03', '2026-02-03 05:17:20'),
(25, 'student403', 'samvid', 'samvid@gmail.com', '9800400500', 'Arts', 3, NULL, '2026-02-03', '2026-02-03 05:21:35');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','student') DEFAULT 'student',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `password`, `role`, `created_at`) VALUES
(1, 'admin', 'admin@school.edu', '$2y$10$YourHashedPasswordHere', 'admin', '2026-02-02 15:31:54'),
(2, 'john001', 'john@school.edu', '$2y$10$YourHashedPasswordHere', 'student', '2026-02-02 15:31:54'),
(3, 'STU4455', 'dhakal@school.edu', '$2y$10$ZWzNLkwTJXYIr4b9hFB6U.nhcQmD4oMrUxDbYyHvf3WUiW3p6UiD6', 'student', '2026-02-02 18:32:02'),
(4, '12', 'gurung@school.edu', '$2y$10$sYzWN.Ei4yy5MqG5RA3h7uw/P9phcKLPRJpKxiAVvHJWvwipfMAYe', 'student', '2026-02-02 18:55:31'),
(5, 'STU0029', 'hari@school.edu', '$2y$10$GqWdYf9/ZlSak.Roue01XeBJnxET5UNMXJLCR8YRwhvGWfi3zgu5K', 'student', '2026-02-02 19:00:02'),
(6, 'STU006', 'karki@school.edu', '$2y$10$HNTTXrt4bMqsxIaAni.Wze40z3vRfoq4.m5UMdi1qITCYiJJkIzeq', 'student', '2026-02-02 19:02:22'),
(7, 'STU009', 'nisha@school.edu', '$2y$10$twrhzRCrd49j6ufAwxaN.uxN9swaZay9ATo2ez6XTzw4Yb9IJIgki', 'student', '2026-02-02 19:08:25'),
(8, 'STU010', 'alisha@scholl.edu', '$2y$10$Qv4PGEw47iBHyOgN9SHXcOG39moB1rxdm655Wet0nbaZJ/4SY7kxG', 'student', '2026-02-02 19:12:38'),
(9, '4455', 'aayushmhzn555@gmail.com', '$2y$10$FpsbxpXNE0B6pFE1OZ4uxepy.Q.ezCINQOxLLrXYqTbTMfYy.eieq', 'student', '2026-02-02 19:13:29'),
(10, '4433', 'girip78823@benznoi.com', '$2y$10$n3j2r3BshQQwb9Op1zfhj.jc8CYzI23BWrDnP0ro4WoD4UV0jEZgS', 'student', '2026-02-02 19:15:10'),
(11, '25454', 'anisha@school.edu', '$2y$10$A0OLumaPty3IFQkrSy.P6OeDEpBE8boT2jTNkbyia7QSLjpE3Gd4W', 'student', '2026-02-03 03:36:24'),
(12, '123456', 'nischit@gmail.com', '$2y$10$3M9hMuJ867jrPNRviRMl9uYCTSMAUp/QyqMfzgQAnPBaiF9PlH0HW', 'student', '2026-02-03 03:40:39'),
(13, '9646', 'testuser@example.com', '$2y$10$.Cfpl4gI8ODKAED658q29uzDv7G/X38s4LYvn.tq5JdGeW1rapeB6', 'student', '2026-02-03 05:15:13'),
(14, '976', 'chhabi@school.edu', '$2y$10$WfzuWYeUE2UZ0fk0QY6kourXWdXaPqtfMndn3zcpRmp7jiGcLQGHC', 'student', '2026-02-03 05:15:59'),
(15, '1233', 'krishnaman@gmail.com', '$2y$10$Os/3YvBtT9mA2abAgh.Jp.KohANa3tPMOzfWjB3tRNZqVcthgmPZm', 'student', '2026-02-03 05:16:40'),
(16, '2345', 'babu@school.edu', '$2y$10$F5FPRQNC1Fi7lSwJZznn2eXS5SP9wAf2HXvzwhLH.Xd85NAD6nxya', 'student', '2026-02-03 05:17:20'),
(17, 'student403', 'samvid@gmail.com', '$2y$10$BiZKv9yZi5E7oextLUfEQuqGFTeNH6tYrDWiW8YtyiDzQ/Eitrj52', 'student', '2026-02-03 05:21:35');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `grades`
--
ALTER TABLE `grades`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_student_id` (`student_id`),
  ADD KEY `idx_academic_year` (`academic_year`);

--
-- Indexes for table `students`
--
ALTER TABLE `students`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `student_id` (`student_id`),
  ADD UNIQUE KEY `email` (`email`);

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
-- AUTO_INCREMENT for table `grades`
--
ALTER TABLE `grades`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `students`
--
ALTER TABLE `students`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `grades`
--
ALTER TABLE `grades`
  ADD CONSTRAINT `grades_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
