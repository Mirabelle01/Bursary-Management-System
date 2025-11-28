-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 19, 2025 at 07:15 PM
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
-- Database: `machakos_bursary`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `admin_id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `firstname` varchar(100) NOT NULL,
  `role` enum('admin') NOT NULL DEFAULT 'admin'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`admin_id`, `username`, `password`, `firstname`, `role`) VALUES
(1, 'admin1', '$2y$10$5GuiiQTRYCno9ao.7SBFV.f0L04Nn7f6yVloFEe57mvEgRyXt3B6.', 'John', 'admin'),
(2, 'newadmin', '$2y$10$0Q7Z6Z8Z8Z8Z8Z8Z8Z8Z8u.', 'Admin Name', 'admin'),
(3, 'admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Admin', 'admin');

-- --------------------------------------------------------

--
-- Table structure for table `applications`
--

CREATE TABLE `applications` (
  `application_id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `bursary_name` varchar(255) NOT NULL,
  `constituency` enum('Machakos Town','Mavoko','Masinga','Yatta','Kangundo','Kathiani','Matungulu','Mwala') NOT NULL,
  `status` enum('Pending','Accepted','Rejected') DEFAULT 'Pending',
  `amount` decimal(10,2) DEFAULT 0.00,
  `school_id_file` varchar(255) NOT NULL,
  `fee_structure_file` varchar(255) NOT NULL,
  `gender` enum('Male','Female','Other') NOT NULL,
  `is_physically_challenged` enum('Yes','No') NOT NULL DEFAULT 'No',
  `requested_amount` decimal(10,2) NOT NULL,
  `guardian_name` varchar(100) NOT NULL,
  `guardian_phone` varchar(15) NOT NULL,
  `guardian_relationship` varchar(50) NOT NULL,
  `chief_letter_file` varchar(255) DEFAULT NULL,
  `application_date` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `applications`
--

INSERT INTO `applications` (`application_id`, `student_id`, `bursary_name`, `constituency`, `status`, `amount`, `school_id_file`, `fee_structure_file`, `gender`, `is_physically_challenged`, `requested_amount`, `guardian_name`, `guardian_phone`, `guardian_relationship`, `chief_letter_file`, `application_date`) VALUES
(1, 1, 'Machakos County Education Fund', 'Yatta', 'Accepted', 5000.00, '', '', 'Male', 'Yes', 0.00, '', '', '', NULL, '2025-07-06 20:26:16'),
(2, 2, 'CDF', 'Machakos Town', 'Pending', 0.00, '', '', 'Male', 'Yes', 0.00, '', '', '', NULL, '2025-07-06 20:26:16'),
(3, 2, 'CDF', 'Machakos Town', 'Pending', 0.00, 'Uploads/school_id_2_1751750968.jpeg', 'Uploads/fee_structure_2_1751750968.jpeg', 'Female', 'Yes', 20000.00, 'Charity Simiyu', '0723605378', 'Mother', 'Uploads/chief_letter_2_1751750968.jpeg', '2025-07-06 20:26:16'),
(4, 4, 'CDF', 'Machakos Town', 'Accepted', 35000.00, 'Uploads/school_id_4_1751759580.jpeg', 'Uploads/fee_structure_4_1751759580.jpeg', 'Female', '', 40000.00, 'Michael Wanyama', '0722614597', 'Father', 'Uploads/chief_letter_4_1751759580.png', '2025-07-06 20:26:16'),
(5, 5, 'CDF', 'Mwala', 'Pending', 0.00, 'Uploads/school_id_5_1751761061.jpeg', 'Uploads/fee_structure_5_1751761061.jpeg', 'Female', '', 40000.00, 'Vallerie Mwende', '0772341213', 'Aunt', 'Uploads/chief_letter_5_1751761061.jpeg', '2025-07-06 20:26:16'),
(6, 6, 'CDF', 'Matungulu', 'Rejected', 0.00, 'Uploads/school_id_6_1751761282.pdf', 'Uploads/fee_structure_6_1751761282.png', 'Female', '', 50000.00, 'Karen Kimotho', '0791213465', 'Mother', 'Uploads/chief_letter_6_1751761282.pdf', '2025-07-06 20:26:16'),
(7, 7, 'Machakos Development Fund', 'Yatta', 'Pending', 0.00, 'Uploads/school_id_7_1751838440.png', 'Uploads/fee_structure_7_1751838440.png', 'Female', '', 40000.00, 'Achoki Adala', '0798321251', 'Mother', 'Uploads/chief_letter_7_1751838440.png', '2025-07-07 00:47:20'),
(8, 8, 'CDF', 'Masinga', 'Pending', 0.00, 'Uploads/school_id_8_1751838746.png', 'Uploads/fee_structure_8_1751838746.pdf', 'Female', '', 40000.00, 'Victor Musau', '0711453211', 'Father', 'Uploads/chief_letter_8_1751838746.pdf', '2025-07-07 00:52:26'),
(9, 9, 'Machakos Development Fund', 'Matungulu', 'Pending', 0.00, 'Uploads/school_id_9_1751838933.pdf', 'Uploads/fee_structure_9_1751838933.pdf', 'Male', '', 30000.00, 'Kisinga Kasau', '0785678841', 'Father', 'Uploads/chief_letter_9_1751838933.pdf', '2025-07-07 00:55:33'),
(10, 10, 'CDF', 'Kathiani', 'Pending', 0.00, 'Uploads/school_id_10_1751839796.pdf', 'Uploads/fee_structure_10_1751839796.pdf', 'Male', '', 40000.00, 'Liam Kairo', '0765412322', 'Father', 'Uploads/chief_letter_10_1751839796.pdf', '2025-07-07 01:09:56'),
(11, 11, 'Machakos Development Fund', 'Mwala', 'Pending', 0.00, 'Uploads/school_id_11_1751839991.png', 'Uploads/fee_structure_11_1751839991.png', 'Male', '', 20000.00, 'Patrick Kimeu', '0790612317', 'Uncle', 'Uploads/chief_letter_11_1751839991.pdf', '2025-07-07 01:13:11'),
(12, 13, 'Machakos Development Fund', 'Kathiani', 'Accepted', 30000.00, 'Uploads/school_id_13_1751841146.png', 'Uploads/fee_structure_13_1751841146.jpeg', 'Female', '', 40000.00, 'Damaris Kyalo', '0724867907', 'Mother', 'Uploads/chief_letter_13_1751841146.jpeg', '2025-07-07 01:32:26'),
(13, 14, 'CDF', 'Masinga', 'Pending', 0.00, 'Uploads/school_id_14_1751841796.jpeg', 'Uploads/fee_structure_14_1751841796.jpeg', 'Male', '', 40000.00, 'Florence Mweu', '0761234122', 'Mother', 'Uploads/chief_letter_14_1751841796.jpeg', '2025-07-07 01:43:16'),
(14, 15, 'CDF', 'Mwala', 'Pending', 0.00, 'Uploads/school_id_15_1751842247.jpeg', 'Uploads/fee_structure_15_1751842247.jpeg', 'Male', '', 50000.00, 'Joel Musau', '0723451211', 'Uncle', 'Uploads/chief_letter_15_1751842247.jpeg', '2025-07-07 01:50:47'),
(15, 16, 'Machakos Development Fund', 'Machakos Town', 'Pending', 0.00, 'Uploads/school_id_16_1751842434.jpeg', 'Uploads/fee_structure_16_1751842434.jpeg', 'Male', '', 42000.00, 'Veronicah Kisilu', '0722354711', 'Mother', 'Uploads/chief_letter_16_1751842434.jpeg', '2025-07-07 01:53:55'),
(16, 17, 'CDF', 'Yatta', 'Pending', 0.00, 'Uploads/school_id_17_1751842652.jpeg', 'Uploads/fee_structure_17_1751842652.jpeg', 'Female', '', 30000.00, 'Mary Matheka', '0724889447', 'Sister', 'Uploads/chief_letter_17_1751842652.jpeg', '2025-07-07 01:57:32'),
(17, 18, 'CDF', 'Masinga', 'Accepted', 30000.00, 'Uploads/school_id_18_1751843246.jpeg', 'Uploads/fee_structure_18_1751843246.jpeg', 'Female', '', 30000.00, 'Violet Ntinyari', '0757891211', 'Cousin', 'Uploads/chief_letter_18_1751843246.jpeg', '2025-07-07 02:07:26'),
(18, 19, 'Machakos Development Fund', 'Matungulu', 'Pending', 0.00, 'Uploads/school_id_19_1751843504.jpeg', 'Uploads/fee_structure_19_1751843504.jpeg', 'Female', '', 10000.00, 'Geoffrey Nzilani', '0113459872', 'Grandfather', 'Uploads/chief_letter_19_1751843504.jpeg', '2025-07-07 02:11:44'),
(19, 20, 'CDF', 'Mwala', 'Pending', 0.00, 'Uploads/school_id_20_1751843751.jpeg', 'Uploads/fee_structure_20_1751843751.jpeg', 'Female', '', 45000.00, 'Joska Mutie', '0712651239', 'Mother', 'Uploads/chief_letter_20_1751843751.jpeg', '2025-07-07 02:15:51'),
(20, 21, 'CDF', 'Machakos Town', 'Pending', 0.00, 'Uploads/school_id_21_1751843974.jpeg', 'Uploads/fee_structure_21_1751843974.jpeg', 'Female', '', 35000.00, 'Winfred Kitili', '0732471211', 'Sister', 'Uploads/chief_letter_21_1751843974.jpeg', '2025-07-07 02:19:34'),
(21, 22, 'CDF', 'Mwala', 'Pending', 0.00, 'Uploads/school_id_22_1751884164.jpeg', 'Uploads/fee_structure_22_1751884164.jpeg', 'Male', '', 50000.00, 'Brian Kyeti', '0732411596', 'Father', 'Uploads/chief_letter_22_1751884164.jpeg', '2025-07-07 13:29:24'),
(22, 23, 'CDF', 'Machakos Town', 'Rejected', 0.00, 'Uploads/school_id_23_1752233836.jpeg', 'Uploads/fee_structure_23_1752233836.jpeg', 'Female', '', 40000.00, 'Walter K', '0789075431', 'Uncle', 'Uploads/chief_letter_23_1752233836.jpeg', '2025-07-11 14:37:16'),
(23, 24, 'Machakos Development Fund', 'Masinga', 'Pending', 0.00, 'Uploads/school_id_24_1753682148.jpeg', 'Uploads/fee_structure_24_1753682148.jpeg', 'Male', '', 40000.00, 'Gerald Kimuyu', '0783214581', 'Father', 'Uploads/chief_letter_24_1753682148.jpeg', '2025-07-28 08:55:48'),
(24, 25, 'CDF', 'Machakos Town', 'Accepted', 30000.00, 'Uploads/school_id_25_1753689532.jpeg', 'Uploads/fee_structure_25_1753689532.jpeg', 'Female', '', 50000.00, 'Philip Kioko', '0792145321', 'Uncle', 'Uploads/chief_letter_25_1753689532.jpeg', '2025-07-28 10:58:52');

-- --------------------------------------------------------

--
-- Table structure for table `bankslips`
--

CREATE TABLE `bankslips` (
  `bankslip_id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `bankslip_file` varchar(255) NOT NULL,
  `application_id` int(11) NOT NULL,
  `file_path` varchar(255) NOT NULL,
  `upload_date` datetime NOT NULL,
  `uploaded_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `bankslips`
--

INSERT INTO `bankslips` (`bankslip_id`, `student_id`, `bankslip_file`, `application_id`, `file_path`, `upload_date`, `uploaded_at`) VALUES
(1, 4, 'Uploads/bankslip_4_1752234613.jpeg', 4, '', '0000-00-00 00:00:00', '2025-07-11 14:50:13'),
(2, 13, 'Uploads/bankslip_13_1752238756.jpeg', 12, '', '0000-00-00 00:00:00', '2025-07-11 15:59:16'),
(3, 13, 'Uploads/bankslip_13_1753680995.jpeg', 12, '', '0000-00-00 00:00:00', '2025-07-28 08:36:35');

-- --------------------------------------------------------

--
-- Table structure for table `messages`
--

CREATE TABLE `messages` (
  `message_id` int(11) NOT NULL,
  `sender_id` int(11) NOT NULL,
  `recipient_id` int(11) NOT NULL,
  `message` text NOT NULL,
  `sent_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `messages`
--

INSERT INTO `messages` (`message_id`, `sender_id`, `recipient_id`, `message`, `sent_at`) VALUES
(1, 1, 1, 'Your application has been approved!', '2025-07-05 23:34:27');

-- --------------------------------------------------------

--
-- Table structure for table `students`
--

CREATE TABLE `students` (
  `student_id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `firstname` varchar(100) NOT NULL,
  `lastname` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `constituency` enum('Machakos Town','Mavoko','Masinga','Yatta','Kangundo','Kathiani','Matungulu','Mwala') NOT NULL,
  `schoolidfile` varchar(255) DEFAULT NULL,
  `role` enum('student') NOT NULL DEFAULT 'student',
  `reset_token` varchar(64) DEFAULT NULL,
  `reset_expires` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `students`
--

INSERT INTO `students` (`student_id`, `username`, `password`, `firstname`, `lastname`, `email`, `constituency`, `schoolidfile`, `role`, `reset_token`, `reset_expires`) VALUES
(1, 'student1', '$2y$10$0Q7Z6Z8Z8Z8Z8Z8Z8Z8Z8u.', 'Jane', 'Doe', 'jane@example.com', 'Yatta', NULL, 'student', NULL, NULL),
(2, 'Shirlene', '$2y$10$w7S1QPXHKWH3RkAS./f6mefpzOoRRJI3.RuYlemlAQh0FUkiTedBy', 'Shirlene', 'Wafula', 'shirlenewafula@gmail.com', 'Machakos Town', NULL, 'student', NULL, NULL),
(3, 'JohnWambua', '$2y$10$IIyWraaQtZRlW9FW.HP4POgO/B0pwbm7pV9ik9cQWyFtKNXM06FJa', 'John', 'Wambua', 'wambua@gmail.com', 'Yatta', NULL, 'student', NULL, NULL),
(4, 'Ebbie Debbie', '$2y$10$.buIQcm7nbCC3kqONhm10uP2nq99G55c9WoOxuL6Bu/3xfBAr5oUm', 'Ebenezer', 'Deborah', 'ebbie@gmail.com', 'Machakos Town', NULL, 'student', NULL, NULL),
(5, 'Lelia Ngusye', '$2y$10$cR/gPnvWYi3BpzYqq/nq9eS5RvQjzeHbL31PZ4VlEk3L7Bzai0wpa', 'Whitney', 'Ngusye', 'ngusye@gmail.com', 'Masinga', NULL, 'student', NULL, NULL),
(6, 'Roseanne01', '$2y$10$cvi.BaYa4j/m7bqvljlTPuvWSbs7c103qJPwZHYFn.kZywUIy5GIS', 'Roseanne', 'Wambui', 'wambui@gmail.com', 'Matungulu', NULL, 'student', NULL, NULL),
(7, 'Elsie002', '$2y$10$Uro6x7KhRBCEiEGYF9uqge4QTpsq3XRQ.KdU4Nr13EW5ikUfoqNo.', 'Nicole', 'Elsie', 'elsie@gmail.com', 'Yatta', NULL, 'student', NULL, NULL),
(8, 'Luluqueen', '$2y$10$MOIo5NjzGOQHlSWwOq8aA.7hDxRLFXXehYMi2U0OXBvz/1qO32DtK', 'Queen', 'Lulu', 'lulu@gmail.com', 'Masinga', NULL, 'student', NULL, NULL),
(9, 'Kasaumwaka', '$2y$10$.v5Jy.lb27FelV7QTXS0a.hTjF9gA2aKmYAtui/21VW.MIE9wtkeO', 'Mwaka', 'Kasau', 'mwaka@gmail.com', 'Matungulu', NULL, 'student', NULL, NULL),
(10, 'Allanalex', '$2y$10$BzAYwCVoVhXqjLDTGEpe8.H1Wvmn0ruvqM7haJVoROcIP4ag8ZZIi', 'Allan', 'Alex', 'alex@gmail.com', 'Kathiani', NULL, 'student', NULL, NULL),
(11, 'Joshuabaraka', '$2y$10$lwHWi885zLjmoBXUp6P.mOLkRxJGwCRe8Q0ziz5nALndi9LLyuEbC', 'Joshua', 'Baraka', 'baraka01@gmail.com', 'Mwala', NULL, 'student', NULL, NULL),
(13, 'Puritykyalo', '$2y$10$3MA1B1F4srlIpznipOubde3jqz.oOoRbpCFk30oWovFvVU8igNqvW', 'Purity', 'Kyalo', 'purity003@gmail.com', 'Kathiani', NULL, 'student', NULL, NULL),
(14, 'Dennismweu', '$2y$10$9UsiG7DI0VhlImGr79p55OC6pjJElAQpkwVbIw5h/.NGmhDJJIX6W', 'Dennis', 'Mweu', 'denmweu@gmail.com', 'Masinga', NULL, 'student', NULL, NULL),
(15, 'Ericmusau', '$2y$10$imYhgQFsPRw5g8D7nhPTJO.WV13VQjrwDNW09LLQs3vHmpaIuz/c2', 'Eric', 'Musau', 'musaue@gmail.com', 'Mwala', NULL, 'student', NULL, NULL),
(16, 'Kisiludylan', '$2y$10$bYrgGgxfOUF.qDUIxbgduu.YSFgxXvdQZGJIUNUt4AozVJ5E3ifYu', 'Dylan', 'Kisilu', 'dylank@gmail.com', 'Machakos Town', NULL, 'student', NULL, NULL),
(17, 'Luciamukai', '$2y$10$qTcjwKH.hkAFjdcirs5JUuoxkn1pMLVFTw1AlubeD/pveKnXhella', 'Lucia', 'Mukai', 'mukail@gmail.com', 'Masinga', NULL, 'student', NULL, NULL),
(18, 'Makenamaureen', '$2y$10$KhQbv6pyNUbuGvp9dkFU3OjAnTKqO5WA/sQnz.vcSQQ0bO69fD.hW', 'Maureen', 'Makena', 'maureenm@gmail.com', 'Masinga', NULL, 'student', NULL, NULL),
(19, 'Sharonmuema', '$2y$10$o.U6UuUoTz68ABgYm0e7reu8TgKwobi6vlB4rFsj1ANAmySgD4f9O', 'Sharon', 'Muema', 'sharonm@gmail.com', 'Matungulu', NULL, 'student', NULL, NULL),
(20, 'Lukabrenda', '$2y$10$KjY1g/9GxqURHivbFDaBO.7YLUEUp2U.sQD8g3s8zxXm1Ih7RpmBW', 'Brenda', 'Luka', 'brendal@yahoo.com', 'Mwala', NULL, 'student', NULL, NULL),
(21, 'Wayuwayua', '$2y$10$4qmocNoCTqYHsU/ZOYoe/Oc93JqzhulhorQ0c/N6hPuxWdOkq8Jt.', 'Joyce', 'Wayua', 'joycew@gmail.com', 'Machakos Town', NULL, 'student', NULL, NULL),
(22, 'Edwinmwendwa', '$2y$10$wI/hvMfrf54O38hw3JOaPO0e.ssmb2viA/UzgZr00HBpyW2nrIXym', 'Edwin', 'Mwendwa', 'mwendwae@yahoo.com', 'Mwala', NULL, 'student', NULL, NULL),
(23, 'Muenirita', '$2y$10$rcXp65TuJmC2zZ3eaWJW2uQQi22xaI4nABw/J4kj.vbRJjVzZsYJq', 'Rita', 'Mueni', 'ritamu@gmail.com', 'Machakos Town', NULL, 'student', NULL, NULL),
(24, 'Joelmutua01', '$2y$10$x1tDn4KFQHqPRp4aGzwktefYxfoIGtntf2Bp/UEPnjSCBORMJvrTe', 'Joel', 'Mutua', 'mutuajo@yahoo.com', 'Masinga', NULL, 'student', NULL, NULL),
(25, 'Wayuafiona', '$2y$10$ga34ybzlhGocYgh8yp.9yufJgmoapk.BLWoaEmj0ud6oB2FEhB/Yi', 'Fiona', 'Wayua', 'fiwayua@yahoo.com', 'Machakos Town', NULL, 'student', NULL, NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`admin_id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `applications`
--
ALTER TABLE `applications`
  ADD PRIMARY KEY (`application_id`),
  ADD KEY `student_id` (`student_id`);

--
-- Indexes for table `bankslips`
--
ALTER TABLE `bankslips`
  ADD PRIMARY KEY (`bankslip_id`),
  ADD KEY `application_id` (`application_id`),
  ADD KEY `fk_student` (`student_id`);

--
-- Indexes for table `messages`
--
ALTER TABLE `messages`
  ADD PRIMARY KEY (`message_id`),
  ADD KEY `sender_id` (`sender_id`),
  ADD KEY `recipient_id` (`recipient_id`);

--
-- Indexes for table `students`
--
ALTER TABLE `students`
  ADD PRIMARY KEY (`student_id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `admin_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `applications`
--
ALTER TABLE `applications`
  MODIFY `application_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `bankslips`
--
ALTER TABLE `bankslips`
  MODIFY `bankslip_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `messages`
--
ALTER TABLE `messages`
  MODIFY `message_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `students`
--
ALTER TABLE `students`
  MODIFY `student_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `applications`
--
ALTER TABLE `applications`
  ADD CONSTRAINT `applications_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `students` (`student_id`) ON DELETE CASCADE;

--
-- Constraints for table `bankslips`
--
ALTER TABLE `bankslips`
  ADD CONSTRAINT `bankslips_ibfk_1` FOREIGN KEY (`application_id`) REFERENCES `applications` (`application_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_student` FOREIGN KEY (`student_id`) REFERENCES `students` (`student_id`);

--
-- Constraints for table `messages`
--
ALTER TABLE `messages`
  ADD CONSTRAINT `messages_ibfk_1` FOREIGN KEY (`sender_id`) REFERENCES `admins` (`admin_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `messages_ibfk_2` FOREIGN KEY (`recipient_id`) REFERENCES `students` (`student_id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
