-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Nov 24, 2025 at 05:39 AM
-- Server version: 9.1.0
-- PHP Version: 8.3.14

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `projecthub`
--

-- --------------------------------------------------------

--
-- Table structure for table `activity_log`
--

DROP TABLE IF EXISTS `activity_log`;
CREATE TABLE IF NOT EXISTS `activity_log` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `project_id` int NOT NULL,
  `action` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `details` text COLLATE utf8mb4_general_ci,
  `timestamp` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  KEY `project_id` (`project_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `collaborators`
--

DROP TABLE IF EXISTS `collaborators`;
CREATE TABLE IF NOT EXISTS `collaborators` (
  `id` int NOT NULL AUTO_INCREMENT,
  `project_id` int NOT NULL,
  `owner_id` int NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `status` enum('pending','accepted') COLLATE utf8mb4_general_ci DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `user_id` int DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=25 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `collaborators`
--

INSERT INTO `collaborators` (`id`, `project_id`, `owner_id`, `email`, `status`, `created_at`, `user_id`) VALUES
(1, 9, 1, 'ayushvyas172@gmail.com', '', '2025-11-23 07:48:45', 1),
(2, 7, 1, 'ayushvyas172@gmail.com', 'accepted', '2025-11-23 08:45:47', 1),
(3, 7, 1, 'ayushvyas172@gmail.com', '', '2025-11-23 08:07:19', 1),
(4, 7, 1, 'ayushvyas172@gmail.com', '', '2025-11-23 08:17:20', 1),
(5, 7, 1, 'ayushvyas172@gmail.com', 'pending', '2025-11-23 08:37:16', 1),
(6, 7, 1, 'ayushvyas172@gmail.com', 'pending', '2025-11-23 08:44:54', 1),
(7, 9, 1, 'ayushvyas172@gmail.com', 'pending', '2025-11-23 08:46:11', 1),
(8, 9, 0, '', 'accepted', '2025-11-23 08:46:15', 1),
(9, 6, 1, 'ayushvyas172@gmail.com', '', '2025-11-23 08:46:39', 1),
(10, 6, 1, 'ayushvyas172@gmail.com', 'pending', '2025-11-23 08:47:58', 1),
(11, 6, 0, '', 'accepted', '2025-11-23 08:48:03', 1),
(13, 10, 0, '', 'accepted', '2025-11-23 11:15:41', 2),
(16, 6, 0, '', 'accepted', '2025-11-23 11:17:46', 1),
(21, 6, 1, 'aarchipatel2602@gmail.com', 'accepted', '2025-11-23 11:36:44', 2);

-- --------------------------------------------------------

--
-- Table structure for table `collab_history`
--

DROP TABLE IF EXISTS `collab_history`;
CREATE TABLE IF NOT EXISTS `collab_history` (
  `id` int NOT NULL AUTO_INCREMENT,
  `project_id` int NOT NULL,
  `action` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `sender_id` int DEFAULT NULL,
  `receiver_id` int DEFAULT NULL,
  `message` text COLLATE utf8mb4_general_ci,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `project_id` (`project_id`)
) ENGINE=InnoDB AUTO_INCREMENT=30 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `collab_history`
--

INSERT INTO `collab_history` (`id`, `project_id`, `action`, `sender_id`, `receiver_id`, `message`, `created_at`) VALUES
(1, 7, 'request_sent', 1, 1, 'hi', '2025-11-23 13:37:19'),
(2, 7, 'request_accepted', 1, 1, 'Request accepted', '2025-11-23 13:37:23'),
(3, 7, 'request_sent', 1, 1, 'Please', '2025-11-23 13:47:20'),
(4, 7, 'request_rejected', 1, 1, 'Rejected via UI', '2025-11-23 13:47:30'),
(5, 7, 'request_sent', 1, 1, 'HI', '2025-11-23 14:07:16'),
(6, 7, 'request_sent', 1, 1, '', '2025-11-23 14:14:54'),
(7, 9, 'request_sent', 1, 1, '', '2025-11-23 14:16:11'),
(8, 9, 'request_accepted', NULL, NULL, 'Accepted collaboration request from User ID 1', '2025-11-23 14:16:15'),
(9, 6, 'request_sent', 1, 1, '', '2025-11-23 14:16:39'),
(10, 6, 'request_rejected', 1, 1, 'Rejected via UI', '2025-11-23 14:16:44'),
(11, 6, 'request_sent', 1, 1, '', '2025-11-23 14:17:58'),
(12, 6, 'request_accepted', NULL, NULL, 'Accepted collaboration request from User ID 1', '2025-11-23 14:18:03'),
(13, 10, 'request_sent', 2, 1, 'Ayushiii', '2025-11-23 16:45:33'),
(14, 10, 'request_accepted', NULL, NULL, 'Accepted collaboration request from User ID 2', '2025-11-23 16:45:41'),
(15, 6, 'request_sent', 1, 2, 'Aarchiiiii', '2025-11-23 16:47:12'),
(16, 6, 'request_rejected', 1, 2, 'Rejected via UI', '2025-11-23 16:47:21'),
(17, 6, 'request_sent', 1, 2, 'hi', '2025-11-23 16:47:40'),
(18, 6, 'request_accepted', NULL, NULL, 'Accepted collaboration request from User ID 1', '2025-11-23 16:47:46'),
(19, 5, 'request_sent', 1, 2, 'HI', '2025-11-23 17:03:32'),
(20, 5, 'request_accepted', 1, 2, 'Accepted via UI', '2025-11-23 17:03:42'),
(21, 7, 'request_sent', 1, 2, 'HI', '2025-11-23 17:03:54'),
(22, 7, 'request_rejected', 1, 2, 'Rejected via UI', '2025-11-23 17:04:00'),
(23, 6, 'request_sent', 1, 2, 'HI JI', '2025-11-23 17:06:19'),
(24, 6, 'request_accepted', 1, 2, 'Accepted via UI', '2025-11-23 17:06:44'),
(25, 5, 'request_sent', 1, 2, 'hi', '2025-11-23 17:07:03'),
(26, 5, 'request_rejected', 1, 2, 'Rejected via UI', '2025-11-23 17:07:11'),
(27, 10, 'request_sent', 2, 1, 'h', '2025-11-23 17:07:21'),
(28, 10, 'request_accepted', 2, 1, 'Accepted via UI', '2025-11-23 17:07:28'),
(29, 10, 'collab_left', 1, NULL, 'Collaborator left the project', '2025-11-23 20:43:54');

-- --------------------------------------------------------

--
-- Table structure for table `collab_requests`
--

DROP TABLE IF EXISTS `collab_requests`;
CREATE TABLE IF NOT EXISTS `collab_requests` (
  `id` int NOT NULL AUTO_INCREMENT,
  `project_id` int NOT NULL,
  `sender_id` int NOT NULL,
  `receiver_id` int NOT NULL,
  `status` enum('pending','accepted','rejected') COLLATE utf8mb4_general_ci DEFAULT 'pending',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `project_id` (`project_id`),
  KEY `sender_id` (`sender_id`),
  KEY `receiver_id` (`receiver_id`)
) ENGINE=InnoDB AUTO_INCREMENT=18 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `collab_requests`
--

INSERT INTO `collab_requests` (`id`, `project_id`, `sender_id`, `receiver_id`, `status`, `created_at`) VALUES
(1, 9, 1, 1, 'rejected', '2025-11-23 13:18:45'),
(2, 7, 1, 1, 'accepted', '2025-11-23 13:19:14'),
(3, 7, 1, 1, 'accepted', '2025-11-23 13:37:19'),
(4, 7, 1, 1, 'rejected', '2025-11-23 13:47:20'),
(5, 7, 1, 1, 'accepted', '2025-11-23 14:07:16'),
(6, 7, 1, 1, 'accepted', '2025-11-23 14:14:54'),
(7, 9, 1, 1, 'accepted', '2025-11-23 14:16:11'),
(8, 6, 1, 1, 'rejected', '2025-11-23 14:16:39'),
(9, 6, 1, 1, 'accepted', '2025-11-23 14:17:58'),
(10, 10, 2, 1, 'accepted', '2025-11-23 16:45:33'),
(11, 6, 1, 2, 'rejected', '2025-11-23 16:47:12'),
(12, 6, 1, 2, 'accepted', '2025-11-23 16:47:40'),
(13, 5, 1, 2, 'accepted', '2025-11-23 17:03:32'),
(14, 7, 1, 2, 'rejected', '2025-11-23 17:03:54'),
(15, 6, 1, 2, 'accepted', '2025-11-23 17:06:19'),
(16, 5, 1, 2, 'rejected', '2025-11-23 17:07:03'),
(17, 10, 2, 1, 'accepted', '2025-11-23 17:07:21');

-- --------------------------------------------------------

--
-- Table structure for table `projects`
--

DROP TABLE IF EXISTS `projects`;
CREATE TABLE IF NOT EXISTS `projects` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `name` varchar(191) COLLATE utf8mb4_general_ci NOT NULL,
  `folder_name` varchar(191) COLLATE utf8mb4_general_ci NOT NULL,
  `main_file` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `folder_name` (`folder_name`),
  KEY `user_id` (`user_id`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `projects`
--

INSERT INTO `projects` (`id`, `user_id`, `name`, `folder_name`, `main_file`, `created_at`) VALUES
(5, 1, 'AH', 'project_1763794579', NULL, '2025-11-22 12:26:19'),
(6, 1, 'Test Project', 'project_1763794876', NULL, '2025-11-22 12:31:16'),
(7, 1, 'T1', 'project_1763797024_T1', NULL, '2025-11-22 13:07:04'),
(9, 1, 'Ayush', 'project_1763825709_Ayush', NULL, '2025-11-22 21:05:09'),
(10, 2, 'Aarchi', 'project_1763896515_1184', NULL, '2025-11-23 16:45:15');

-- --------------------------------------------------------

--
-- Table structure for table `project_files`
--

DROP TABLE IF EXISTS `project_files`;
CREATE TABLE IF NOT EXISTS `project_files` (
  `id` int NOT NULL AUTO_INCREMENT,
  `project_id` int NOT NULL,
  `file_name` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `file_path` text COLLATE utf8mb4_general_ci NOT NULL,
  `content` longtext COLLATE utf8mb4_general_ci,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `project_id` (`project_id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `project_files`
--

INSERT INTO `project_files` (`id`, `project_id`, `file_name`, `file_path`, `content`, `created_at`, `updated_at`) VALUES
(1, 7, 'about.html', 'projects/project_1763797024_T1/about.html', NULL, '2025-11-22 13:07:14', '2025-11-22 13:07:14'),
(2, 7, 'auth_login.php', 'projects/project_1763797024_T1/auth_login.php', NULL, '2025-11-22 13:07:55', '2025-11-22 13:07:55'),
(3, 9, 'index.php', 'projects/project_1763825709_Ayush/index.php', NULL, '2025-11-22 21:05:29', '2025-11-22 21:05:29');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
CREATE TABLE IF NOT EXISTS `users` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `email` varchar(191) COLLATE utf8mb4_general_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `created_at`) VALUES
(1, 'Ayush Vyas', 'ayushvyas172@gmail.com', '$2y$10$UY4rA5tscg4vHDLU5Al8jO753FEVIuypQJ74G6AVwqBn7AiH686j.', '2025-11-21 15:29:51'),
(2, 'Aarchi Patel', 'aarchipatel2602@gmail.com', '$2y$10$iaRIeh50KgYFivNYptBUNOF92JGqwCllEZF6puf/73mBDVTneoKl6', '2025-11-23 16:44:55');

--
-- Constraints for dumped tables
--

--
-- Constraints for table `activity_log`
--
ALTER TABLE `activity_log`
  ADD CONSTRAINT `activity_log_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `activity_log_ibfk_2` FOREIGN KEY (`project_id`) REFERENCES `projects` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `collab_history`
--
ALTER TABLE `collab_history`
  ADD CONSTRAINT `collab_history_ibfk_1` FOREIGN KEY (`project_id`) REFERENCES `projects` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `collab_requests`
--
ALTER TABLE `collab_requests`
  ADD CONSTRAINT `collab_requests_ibfk_1` FOREIGN KEY (`project_id`) REFERENCES `projects` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `collab_requests_ibfk_2` FOREIGN KEY (`sender_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `collab_requests_ibfk_3` FOREIGN KEY (`receiver_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `projects`
--
ALTER TABLE `projects`
  ADD CONSTRAINT `projects_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `project_files`
--
ALTER TABLE `project_files`
  ADD CONSTRAINT `project_files_ibfk_1` FOREIGN KEY (`project_id`) REFERENCES `projects` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
