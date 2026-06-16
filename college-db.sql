-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 29, 2026 at 12:31 PM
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
-- Database: `college-db`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `id` int(11) NOT NULL,
  `admin_id` varchar(20) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `admin_id`, `full_name`, `email`, `password`) VALUES
(1, 'AM122', 'momna', 'momnatahir@gmail.com', '$2y$10$/5k4g8zh9uk8JrWLPMJCDOTUaagDBsZ5Jn6SmCzi1tWT2BV/aDGEe'),
(2, 'ASS124', 'Author', 'author@gamil.com', '$2y$10$a5qosaQ8UqknQpTE7cvV/eBICuiHPG03hNJnu3.OLdpojzfVM1OYG'),
(3, 'ADM1234', 'Hina', 'hina@gamil.com', '$2y$10$wxhZRabVF5Ju6Tg0AJJ9yOpu0yRPlFvGtNNHODftrPk9D405GVHaW'),
(4, 'ADM2345', 'ALI', 'ali@gamil.com', '$2y$10$D2qkhe2gQpzwMipLC.7fLubR6EvPTYx4fjojwp.YPGwSUa7Gj1JPi'),
(18, 'ADM_2223', 'tofi', 'tofi@gamil.com', '$2y$10$al.0BfZfBvxOzH7xjWE9gujy5ak8oqjgMKQta6xRfcA22whRR9Uke');

-- --------------------------------------------------------

--
-- Table structure for table `attendance`
--

CREATE TABLE `attendance` (
  `id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `teacher_id` int(11) NOT NULL,
  `attendance_date` date NOT NULL,
  `status` enum('Present','Absent') NOT NULL,
  `class_name` varchar(50) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `attendance`
--

INSERT INTO `attendance` (`id`, `student_id`, `teacher_id`, `attendance_date`, `status`, `class_name`, `created_at`) VALUES
(1, 1, 3, '2026-04-25', 'Present', 'BS-CS', '2026-04-25 12:22:45'),
(2, 1, 3, '2026-04-25', 'Present', 'BS-CS', '2026-04-25 12:25:25');

-- --------------------------------------------------------

--
-- Table structure for table `examiners`
--

CREATE TABLE `examiners` (
  `id` int(11) NOT NULL,
  `examiner_id` varchar(20) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `examiners`
--

INSERT INTO `examiners` (`id`, `examiner_id`, `full_name`, `email`, `password`) VALUES
(1, 'EXM222', 'Momna Tahir', 'momna@gamil.com', '$2y$10$KI.QWf0gAfPX.vxiJ..xQOEAK.u8PI1JCCKoy7rTIeBZSqHOhtSPW'),
(3, 'EXM678', 'MomINA', 'momina@gamil.com', '$2y$10$tVDUuo5J4dYCR1azrqMO.eGVVDL4pLWZFvAsXzfFqQNQ4O.uqx1Vi'),
(4, 'EXM_124', 'joli', 'joli@gamil.com', '$2y$10$f9uUGFcS1xVPmE8uIa2Ff.KiMeQgOPib41izlVbBBzOrYtC.fvMBq');

-- --------------------------------------------------------

--
-- Table structure for table `marks`
--

CREATE TABLE `marks` (
  `id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `teacher_id` int(11) NOT NULL,
  `subject_name` varchar(100) NOT NULL,
  `exam_type` varchar(50) NOT NULL,
  `marks_obtained` int(11) NOT NULL,
  `total_marks` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `marks`
--

INSERT INTO `marks` (`id`, `student_id`, `teacher_id`, `subject_name`, `exam_type`, `marks_obtained`, `total_marks`, `created_at`) VALUES
(1, 1, 3, 'english', 'Final-term', 69, 100, '2026-04-25 12:40:46');

-- --------------------------------------------------------

--
-- Table structure for table `notices`
--

CREATE TABLE `notices` (
  `id` int(11) NOT NULL,
  `title` varchar(255) DEFAULT NULL,
  `message` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `notices`
--

INSERT INTO `notices` (`id`, `title`, `message`, `created_at`) VALUES
(1, 'today is  off.', 'today is off , because u are all boring , soo i cant face u today , so stay home , ', '2026-04-26 07:10:47'),
(2, 'yyyy', 'yuufyfhfgd', '2026-04-27 10:37:37');

-- --------------------------------------------------------

--
-- Table structure for table `parents`
--

CREATE TABLE `parents` (
  `id` int(11) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `student_roll_no` varchar(20) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `parents`
--

INSERT INTO `parents` (`id`, `full_name`, `student_roll_no`, `email`, `phone`, `password`) VALUES
(2, 'Momna Tahir', '12345', 'momna@gamil.com', '357286973', '$2y$10$u0xz4/hoYOI94tsqJ7vtYOSQ4ntUYSSOEh4o6iG0V7w4eqw6FolSi'),
(3, 'alia', '45678', 'alia@gamil.com', '09877665436', '$2y$10$c4o8.BPIRz.OB7wB5AGImuYTNz2auFgj3gQzr7g75cfPM7jXnnI1S');

-- --------------------------------------------------------

--
-- Table structure for table `students`
--

CREATE TABLE `students` (
  `id` int(11) NOT NULL,
  `student_id` varchar(20) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `roll_no` varchar(20) NOT NULL,
  `email` varchar(100) NOT NULL,
  `class_name` varchar(50) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `students`
--

INSERT INTO `students` (`id`, `student_id`, `full_name`, `roll_no`, `email`, `class_name`, `password`, `created_at`) VALUES
(1, 'SS112', 'momna', '23948', 'momna@gamil.com', 'BSCS', '$2y$10$bAwn/dZeFVTKPcUd7fqgyejlih1SPzjYyOsRa2RWBp9K/SSZS9JvC', '2026-04-25 02:09:46'),
(17, 'STU_22', 'meli', 'CS-1224', 'meli@gmail.com', 'BSCS', '$2y$10$.u/0ObztlFwOKbLW1whr2ehsnwdzoJwsyZuYmtRrhQqzZck2Odydu', '2026-04-27 10:55:47'),
(18, '987', 'guly laila', 'ics-43', 'gulylaila@gmail.com', 'ics', '$2y$10$qYk/0ercEbrmfV25qCM5junFXaAgbJjysvsCvWgucC9DGXUN7NvSC', '2026-04-27 11:00:11');

-- --------------------------------------------------------

--
-- Table structure for table `teachers`
--

CREATE TABLE `teachers` (
  `id` int(11) NOT NULL,
  `teacher_id` varchar(20) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `department` varchar(50) DEFAULT NULL,
  `qualification` varchar(100) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `teachers`
--

INSERT INTO `teachers` (`id`, `teacher_id`, `full_name`, `email`, `department`, `qualification`, `password`, `created_at`) VALUES
(1, 'TEA111', 'momna', 'momnatahir76@gmail.com', 'computer science ', 'MSCS', '$2y$10$6jSbbYZOTfRj2x4qF4qs6us2/Ih8hvn21HoqN2pWCYi7da9H6rf/q', '2026-04-25 02:11:06'),
(2, 'TEA22', 'jun', 'jun@gamil.com', 'computer science ', 'MSCS', '$2y$10$es4tQnhuCVvrip5LBfBsNuz3Dg.y5Pkz/c/cR6T6TFjvjDDtWZih6', '2026-04-25 02:52:16'),
(3, 'TEA110', 'swim', 'swim@gamil.com', 'English ', 'BS', '$2y$10$B4pDd8v4DFsLNZWjmR19I.Jq0Egv1PbT4B5JL67S/pyufcjTnClju', '2026-04-25 12:03:31'),
(4, 'TEA88', 'Rain', 'rain@gamil.com', 'physics ', 'BS', '$2y$10$ZeIN/KGZiK8pO7u0GKnaLuVKjB4e4.IzWgCNi1ioXOHXy7wX/hzvW', '2026-04-26 07:14:13'),
(6, 'TEA_133', 'jojo', 'jojo@gamil.com', 'English ', 'BS', '$2y$10$/Q2CaEHamVrX3C3xPsTzJ.2w9PBGfBFdltzN9dXfgyjseN6Mm8hpW', '2026-04-27 17:54:33');

-- --------------------------------------------------------

--
-- Table structure for table `teacher_subjects`
--

CREATE TABLE `teacher_subjects` (
  `id` int(11) NOT NULL,
  `teacher_id` int(11) NOT NULL,
  `subject_name` varchar(100) NOT NULL,
  `class_name` varchar(50) NOT NULL,
  `semester` varchar(20) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `teacher_subjects`
--

INSERT INTO `teacher_subjects` (`id`, `teacher_id`, `subject_name`, `class_name`, `semester`, `created_at`) VALUES
(1, 5, 'english', 'bs-3rd', NULL, '2026-04-26 18:41:54'),
(2, 6, 'physics ', 'bs-3rd', NULL, '2026-04-27 18:16:17'),
(3, 6, 'physics ', 'bs-4th', NULL, '2026-04-27 18:19:09');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `role` enum('Student','Teacher') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `admin_id` (`admin_id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `attendance`
--
ALTER TABLE `attendance`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `examiners`
--
ALTER TABLE `examiners`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `examiner_id` (`examiner_id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `marks`
--
ALTER TABLE `marks`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `notices`
--
ALTER TABLE `notices`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `parents`
--
ALTER TABLE `parents`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `students`
--
ALTER TABLE `students`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `student_id` (`student_id`),
  ADD UNIQUE KEY `roll_no` (`roll_no`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `teachers`
--
ALTER TABLE `teachers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `teacher_id` (`teacher_id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `teacher_subjects`
--
ALTER TABLE `teacher_subjects`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `attendance`
--
ALTER TABLE `attendance`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `examiners`
--
ALTER TABLE `examiners`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `marks`
--
ALTER TABLE `marks`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `notices`
--
ALTER TABLE `notices`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `parents`
--
ALTER TABLE `parents`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `students`
--
ALTER TABLE `students`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `teachers`
--
ALTER TABLE `teachers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `teacher_subjects`
--
ALTER TABLE `teacher_subjects`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
