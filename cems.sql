-- CEMS seed data (SANITIZED for public release)
-- All personal names, emails and phone numbers replaced with demo values.
-- Every demo account password: Demo@1234
--
-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 14, 2026 at 02:04 PM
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
-- Database: `cems`
--

-- --------------------------------------------------------

--
-- Table structure for table `events`
--

CREATE TABLE `events` (
  `event_id` int(11) NOT NULL,
  `event_name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `category_id` int(10) UNSIGNED DEFAULT NULL,
  `venue` varchar(255) DEFAULT NULL,
  `event_date` date DEFAULT NULL,
  `participant_limit` int(11) DEFAULT NULL,
  `visibility` enum('Public','Private') DEFAULT 'Public',
  `organizer` varchar(255) DEFAULT NULL,
  `mode` enum('Physical','Online','Hybrid') DEFAULT NULL,
  `remarks` text DEFAULT NULL,
  `poster_path` varchar(100) DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `events`
--

INSERT INTO `events` (`event_id`, `event_name`, `description`, `category_id`, `venue`, `event_date`, `participant_limit`, `visibility`, `organizer`, `mode`, `remarks`, `poster_path`, `created_by`, `created_at`) VALUES
(1, 'DO YOU KNOW HOW TO DRAW?', 'Teknik', 2, 'Fakulti Seni', '2025-10-29', NULL, 'Public', '', 'Physical', 'Bawa alat sendiri', 'art.jpg', NULL, '2025-10-09 17:01:39'),
(2, 'Photography Course', 'workshop', 6, 'Perpustakaan', '2025-10-29', NULL, 'Public', '', 'Physical', 'Kamera', 'kamera.jpg', NULL, '2025-10-09 17:04:28'),
(3, 'Beach Cleaning Day', 'Ocean Day', 4, 'ODEC', '2025-10-30', NULL, 'Public', '', 'Physical', 'Sampah', 'beach.jpg', NULL, '2025-10-09 17:08:30'),
(5, 'Hiking Challenge', 'UMS Peak', 5, 'Dewan Canselor', '2025-10-31', NULL, 'Public', '', 'Physical', 'Sport Attire', '1760413331_hiking.jpg', NULL, '2025-10-13 19:42:11'),
(27, 'Digital Commerce In 2030', 'Digital Commerce In 2030', 2, 'DKP 18', '2026-01-13', NULL, 'Public', 'Moonlits', 'Physical', '', '1768217417_WhatsApp Image 2025-12-10 at 09.31.48_c0f2b847.jpg', 3, '2026-01-12 11:30:17'),
(28, 'Seminar Keusahawanan Mahasiswa: Jom Jumpa PROTÉGÉ Edisi Sabah Tahun 2025', 'Mahasiswa UMS dah bersedia?\r\n\r\nKami bawakan Dialog Khas KUSKOP @ UMS dengan tema Mahasiswa Pemacu Keusahawanan Belia dengan jemputan khas YB Datuk Ewon Benedick, Menteri Pembangunan Usahawan dan Koperasi akan diadakan pada jam 2.30 hingga 5.00 petang.\r\n\r\nPelbagai aktiviti dan perkhidmatan disediakan untuk anda. Antaranya: \r\nPameran Korporat KUSKOP dan Agensi\r\nJualan Usahawan\r\nJualan MADANI Koperasi dan Usahawan (JMKU)\r\nTemu Duga Terbuka\r\nJualan Trak Makanan\r\nMalam Kebudayaan\r\n Cabutan Bertuah\r\n\r\nJangan lepaskan peluang, kenali PROTÉGÉ dengan lebih dekat! \r\n\r\nDaftar cepat di pautan ini: https://forms.office.com/r/803YU7RMCD \r\n\r\nJom sama-sama hadir memeriahkan Jom Jumpa PROTÉGÉ!\r\nJumpa PROTÉGÉ di sana!\r\nKementerian Pembangunan Usahawan dan Koperasi\r\nInstitut Keusahawanan Negara\r\nUniversiti Malaysia Sabah', 2, 'DKP 1', '2025-11-04', NULL, 'Private', 'MPPUMS', 'Physical', '', '1768379826_photo_2026-01-14_16-35-36.jpg', 3, '2026-01-14 08:37:06'),
(29, 'Swimming Class', 'Learn how to swim', 6, 'Kompleks Sukan, UMS', '2025-11-13', NULL, 'Public', 'Kelab Berenang', 'Physical', '', '1768385195_event3.jpg', 3, '2026-01-14 10:06:35'),
(30, 'BICARA KEMERDEKAAN “MENGHAYATI ERTI MERDEKA DI ERA DIGITAL” SEMPENA PROGRAM SEMARAK MALAYSIAKU MADANI', 'Assalamualaikum w.b.t dan Salam Sejahtera dan Salam Warga NR\r\n\r\nPendaftaran Bicara Kemerdekaan : Menghayati Erti Merdeka Di Era Digital” sempena Program Semarak Malaysiaku Madani pada ketetapan berikut: \r\n\r\nMasa: 2 petang hingga 4 petang \r\nPenceramah: Cik Norti bin Hj Sirin (Pengarah Bahagian Perkhidmatan Akademik, Universiti Malaysia Sabah)\r\n\r\nPautan Pendaftaran: https://forms.gle/73mFa2V6gg8eY49t9 \r\n\r\nSebarang pertanyaan boleh hubungi:\r\nChristian: https://wa.me/60000000000\r\nJessie: https://wa.me/60000000000\r\n\r\n“MALAYSIA MADANI, RAKYAT DISANTUNI”', 2, 'Microsoft Teams (Secara atas talian)', '2025-11-12', NULL, 'Public', 'JAKMAS NR', 'Online', '', '1768385451_photo_2026-01-14_18-08-44.jpg', 3, '2026-01-14 10:10:51'),
(31, 'Annual Tech Symposium 2025', 'Tech Symposium', 2, 'Library', '2026-01-30', NULL, 'Public', NULL, NULL, NULL, '1768395014_event5.jpg', 5, '2026-01-14 12:50:14'),
(32, 'FKI FC Tryouts', 'Looking for teammates for FKI Football Team', 3, 'Padang TPAR', '2026-01-03', 100, 'Public', NULL, NULL, NULL, '1768395825_event1.jpg', 3, '2026-01-14 13:03:45');

-- --------------------------------------------------------

--
-- Table structure for table `event_category`
--

CREATE TABLE `event_category` (
  `category_id` int(10) UNSIGNED NOT NULL,
  `categoryName` varchar(100) NOT NULL,
  `categoryDesc` varchar(100) NOT NULL,
  `createDate` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `event_category`
--

INSERT INTO `event_category` (`category_id`, `categoryName`, `categoryDesc`, `createDate`) VALUES
(1, 'Workshop', 'F2F/Online course or hands-on as workshop', '2025-10-14 23:08:40'),
(2, 'Seminar', 'F2F/Online seminar, presentation, etc.', '2025-10-14 23:09:33'),
(3, 'Competition', 'Competition event', '2025-10-14 23:09:33'),
(4, 'Festival', 'All festival event', '2025-10-14 23:09:33'),
(5, 'Sport', 'All types of sport events', '2025-10-14 23:09:33'),
(6, 'Course', 'All types of educational course events', '2025-10-14 23:09:33');

-- --------------------------------------------------------

--
-- Table structure for table `event_feedback`
--

CREATE TABLE `event_feedback` (
  `feedback_id` int(11) NOT NULL,
  `event_id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `rating` tinyint(1) NOT NULL DEFAULT 5,
  `q_content` text DEFAULT NULL,
  `q_venue` text DEFAULT NULL,
  `suggestions` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `event_feedback`
--

INSERT INTO `event_feedback` (`feedback_id`, `event_id`, `user_id`, `rating`, `q_content`, `q_venue`, `suggestions`, `created_at`) VALUES
(1, 2, 3, 5, 'Amazing', 'Amazing', '', '2026-01-13 09:07:38'),
(2, 27, 2, 4, 'Good', 'Clean', '', '2026-01-13 09:16:17'),
(3, 27, 5, 5, 'Very good', 'Very nice', '', '2026-01-14 10:25:18'),
(4, 1, 2, 5, 'Good', 'Good', '', '2026-01-14 12:47:10'),
(5, 2, 2, 5, 'Good', 'Good', '', '2026-01-14 12:47:32'),
(6, 3, 2, 4, 'Good', 'Good', '', '2026-01-14 12:47:52'),
(7, 1, 3, 5, 'Nice', 'Very nice', '', '2026-01-14 12:58:27'),
(8, 27, 6, 5, 'Fantastic', 'Nice seats', '', '2026-01-14 12:59:39'),
(9, 29, 6, 2, 'No lifeguard', 'Nice', '', '2026-01-14 13:00:13');

-- --------------------------------------------------------

--
-- Table structure for table `event_registrations`
--

CREATE TABLE `event_registrations` (
  `registration_id` int(11) NOT NULL,
  `event_id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(50) DEFAULT NULL,
  `status` enum('Pending','Approved','Rejected') NOT NULL DEFAULT 'Pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `event_registrations`
--

INSERT INTO `event_registrations` (`registration_id`, `event_id`, `user_id`, `name`, `email`, `phone`, `status`, `created_at`) VALUES
(7, 27, 2, 'Demo Student A', 'student.a@example.com', '012-000 0002', 'Approved', '2026-01-12 11:30:48'),
(19, 3, 5, 'Demo Student B', 'student.b@example.com', '012-000 0005', 'Approved', '2026-01-14 09:12:03'),
(20, 28, 5, 'Demo Student B', 'student.b@example.com', '012-000 0005', 'Approved', '2026-01-14 09:19:17'),
(22, 27, 5, 'Demo Student B', 'student.b@example.com', '012-000 0005', 'Approved', '2026-01-14 09:26:36'),
(23, 1, 3, 'Demo Staff', 'staff@example.com', '012-000 0003', 'Approved', '2026-01-14 10:16:14'),
(24, 1, 2, 'Demo Student A', 'student.a@example.com', '012-000 0002', 'Approved', '2026-01-14 12:46:49'),
(25, 2, 2, 'Demo Student A', 'student.a@example.com', '012-000 0002', 'Approved', '2026-01-14 12:47:18'),
(26, 3, 2, 'Demo Student A', 'student.a@example.com', '012-000 0002', 'Approved', '2026-01-14 12:47:38'),
(27, 27, 6, 'Demo Student C', 'student.c@example.com', '012-000 0006', 'Approved', '2026-01-14 12:59:21'),
(28, 29, 6, 'Demo Student C', 'student.c@example.com', '012-000 0006', 'Approved', '2026-01-14 12:59:50');

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--

CREATE TABLE `notifications` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `message` varchar(255) NOT NULL,
  `is_read` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `notifications`
--

INSERT INTO `notifications` (`id`, `user_id`, `message`, `is_read`, `created_at`) VALUES
(1, 2, 'Your registration for event <strong>Lukisan</strong> has been received.<br><strong>Date:</strong> October 29, 2025<br><strong>Registration ID:</strong> 2', 1, '2026-01-12 10:48:34'),
(2, 2, 'Your registration for event <strong>Photography</strong> has been received.<br><strong>Date:</strong> October 29, 2025<br><strong>Registration ID:</strong> 3', 1, '2026-01-12 10:57:03'),
(3, 2, 'Your registration for event <strong>Beach Cleaning</strong> has been received.<br><strong>Date:</strong> October 30, 2025<br><strong>Registration ID:</strong> 4', 1, '2026-01-12 11:06:33'),
(7, 2, 'Your registration for event <strong>Digital Commerce In 2030</strong> has been received.<br><strong>Date:</strong> January 13, 2026<br><strong>Registration ID:</strong> 7', 1, '2026-01-12 11:30:48'),
(11, 4, 'Hi <strong>Super Admin</strong>,<br><br>Thank you for joining the Campus Event Management System.<br>Your account has been successfully created. You can now login and browse upcoming events.', 1, '2026-01-13 08:51:15'),
(14, 2, '<strong>Anouncement (IMPORTANT)</strong><br><span style=\'font-size:0.9rem; color:#666;\'>Event: Digital Commerce In 2030</span><br><br>Test #2', 1, '2026-01-13 09:52:43'),
(19, 2, '<strong>Test #2</strong><br><span style=\'font-size:0.9rem; color:#666;\'>Event: Digital Commerce In 2030</span><br><br>Yo yo yo yo yo yo', 1, '2026-01-14 08:07:17'),
(32, 5, '<strong>Unregistered</strong><br>You have successfully cancelled your registration for: <strong>Digital Commerce In 2030</strong>.', 0, '2026-01-14 09:26:25'),
(33, 5, '<strong>Registration Confirmed!</strong><br>You have successfully joined: <strong>Digital Commerce In 2030</strong>.<br>Date: 13 Jan 2026', 0, '2026-01-14 09:26:36'),
(37, 2, '<strong>Registration Confirmed!</strong><br>You have successfully joined: <strong>DO YOU KNOW HOW TO DRAW?</strong>.<br>Date: 29 Oct 2025', 0, '2026-01-14 12:46:49'),
(38, 2, '<strong>Registration Confirmed!</strong><br>You have successfully joined: <strong>Photography Course</strong>.<br>Date: 29 Oct 2025', 0, '2026-01-14 12:47:18'),
(39, 2, '<strong>Registration Confirmed!</strong><br>You have successfully joined: <strong>Beach Cleaning Day</strong>.<br>Date: 30 Oct 2025', 0, '2026-01-14 12:47:38'),
(40, 6, 'Hi <strong>Demo Student C</strong>,<br><br>Thank you for joining the UMS Event Management System.<br>Your account has been successfully created. You can now login and browse upcoming events.', 0, '2026-01-14 12:59:08'),
(41, 6, '<strong>Registration Confirmed!</strong><br>You have successfully joined: <strong>Digital Commerce In 2030</strong>.<br>Date: 13 Jan 2026', 0, '2026-01-14 12:59:21'),
(42, 3, '<strong>New Participant!</strong><br><strong>Demo Student C</strong> has registered for your event: <strong>Digital Commerce In 2030</strong>.', 0, '2026-01-14 12:59:23'),
(43, 6, '<strong>Registration Confirmed!</strong><br>You have successfully joined: <strong>Swimming Class</strong>.<br>Date: 13 Nov 2025', 0, '2026-01-14 12:59:50'),
(44, 3, '<strong>New Participant!</strong><br><strong>Demo Student C</strong> has registered for your event: <strong>Swimming Class</strong>.', 0, '2026-01-14 12:59:52');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `category` enum('Staff','Student','Public') NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('Admin','User') DEFAULT 'User',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `category`, `name`, `email`, `phone`, `password`, `role`, `created_at`) VALUES
(2, 'Student', 'Demo Student A', 'student.a@example.com', '012-000 0002', '$2y$10$xr3sVPC0mI/XEoz25GnP0OA/LCJiDB.8GcR6cZs9GHd3TRfCvemkq', 'User', '2026-01-12 06:27:55'),
(3, 'Staff', 'Demo Staff', 'staff@example.com', '012-000 0003', '$2y$10$xr3sVPC0mI/XEoz25GnP0OA/LCJiDB.8GcR6cZs9GHd3TRfCvemkq', 'User', '2026-01-12 11:15:51'),
(4, 'Staff', 'Super Admin', 'admin@example.com', '0', '$2y$10$xr3sVPC0mI/XEoz25GnP0OA/LCJiDB.8GcR6cZs9GHd3TRfCvemkq', 'Admin', '2026-01-13 08:51:15'),
(5, 'Student', 'Demo Student B', 'student.b@example.com', '012-000 0005', '$2y$10$xr3sVPC0mI/XEoz25GnP0OA/LCJiDB.8GcR6cZs9GHd3TRfCvemkq', 'User', '2026-01-14 07:54:43'),
(6, 'Student', 'Demo Student C', 'student.c@example.com', '012-000 0006', '$2y$10$xr3sVPC0mI/XEoz25GnP0OA/LCJiDB.8GcR6cZs9GHd3TRfCvemkq', 'User', '2026-01-14 12:59:08');

-- --------------------------------------------------------

--
-- Table structure for table `user_event_recommend`
--

CREATE TABLE `user_event_recommend` (
  `user_id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `events`
--
ALTER TABLE `events`
  ADD PRIMARY KEY (`event_id`),
  ADD KEY `category_id` (`category_id`),
  ADD KEY `fk_events_createdby` (`created_by`);

--
-- Indexes for table `event_category`
--
ALTER TABLE `event_category`
  ADD PRIMARY KEY (`category_id`);

--
-- Indexes for table `event_feedback`
--
ALTER TABLE `event_feedback`
  ADD PRIMARY KEY (`feedback_id`),
  ADD KEY `event_id` (`event_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `event_registrations`
--
ALTER TABLE `event_registrations`
  ADD PRIMARY KEY (`registration_id`),
  ADD KEY `event_id` (`event_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `user_event_recommend`
--
ALTER TABLE `user_event_recommend`
  ADD PRIMARY KEY (`user_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `events`
--
ALTER TABLE `events`
  MODIFY `event_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=33;

--
-- AUTO_INCREMENT for table `event_category`
--
ALTER TABLE `event_category`
  MODIFY `category_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `event_feedback`
--
ALTER TABLE `event_feedback`
  MODIFY `feedback_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `event_registrations`
--
ALTER TABLE `event_registrations`
  MODIFY `registration_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT for table `notifications`
--
ALTER TABLE `notifications`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=45;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `events`
--
ALTER TABLE `events`
  ADD CONSTRAINT `events_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `event_category` (`category_id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_events_createdby` FOREIGN KEY (`created_by`) REFERENCES `users` (`user_id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `notifications`
--
ALTER TABLE `notifications`
  ADD CONSTRAINT `notifications_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;

--
-- Constraints for table `user_event_recommend`
--
ALTER TABLE `user_event_recommend`
  ADD CONSTRAINT `user_event_recommend_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
