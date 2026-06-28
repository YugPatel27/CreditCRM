-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: 2026-05-15
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('Admin','Sales','Logistics','Viewer') NOT NULL DEFAULT 'Viewer',
  `status` tinyint(4) NOT NULL DEFAULT 1,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `users` (`user_id`, `name`, `email`, `password`, `role`, `status`, `created_at`) VALUES
(1, 'Admin User', 'admin@creditcrm.com', '$2y$10$nZ4k4CI0ac2oaYydIIX4p.LVlHu0wWxtlbzahtEGuuprQq3K7sLJi', 'Admin', 1, '2026-05-15 00:00:00'),
(2, 'Yug Patel', 'yug@creditcrm.com', '$2y$10$1HJ1Ieb0jI8h1tbOkoANRuTbRK6u3zVGIxvC1dgfHbb7hlC0d5xN.', 'Sales', 1, '2026-05-15 00:00:00'),
(3, 'Viewer User', 'viewer@creditcrm.com', '$2y$10$EH4MHWvoAhowqHMGoNwmceRzTtZEy0j7XbVBixhy5zTRr/K3Chlwa', 'Viewer', 1, '2026-05-15 00:00:00');

CREATE TABLE `contact_messages` (
  `message_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `message` text NOT NULL,
  `status` enum('New','Read','Closed') NOT NULL DEFAULT 'New',
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `contact_messages` (`message_id`, `name`, `email`, `message`, `status`, `created_at`) VALUES
(1, 'Demo Visitor', 'visitor@example.com', 'Interested in the CRM deployment and login flow.', 'New', '2026-05-15 00:00:00');

CREATE TABLE `credit_score_entries` (
  `entry_id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `score_date` date NOT NULL,
  `credit_score` int(11) NOT NULL,
  `payment_history_months` int(11) NOT NULL DEFAULT 0,
  `utilization_rate` decimal(5,2) NOT NULL DEFAULT 0.00,
  `notes` varchar(255) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `credit_score_entries` (`entry_id`, `user_id`, `score_date`, `credit_score`, `payment_history_months`, `utilization_rate`, `notes`, `created_at`) VALUES
(1, 2, '2026-05-01', 742, 24, 28.50, 'Stable score with low utilization.', '2026-05-15 00:00:00'),
(2, 2, '2026-04-01', 731, 23, 32.00, 'Slight dip due to increased balance.', '2026-05-15 00:00:00');

CREATE TABLE `credit_disputes` (
  `dispute_id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `report_type` varchar(100) NOT NULL,
  `institution` varchar(150) NOT NULL,
  `issue_title` varchar(150) NOT NULL,
  `issue_description` text NOT NULL,
  `status` enum('Open','In Review','Resolved') NOT NULL DEFAULT 'Open',
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `credit_disputes` (`dispute_id`, `user_id`, `report_type`, `institution`, `issue_title`, `issue_description`, `status`, `created_at`, `updated_at`) VALUES
(1, 2, 'Credit Bureau', 'TransUnion', 'Duplicate inquiry', 'A duplicate hard inquiry is showing on the report and should be removed.', 'In Review', '2026-05-15 00:00:00', '2026-05-15 00:00:00');

ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `email` (`email`);

ALTER TABLE `contact_messages`
  ADD PRIMARY KEY (`message_id`);

ALTER TABLE `credit_score_entries`
  ADD PRIMARY KEY (`entry_id`),
  ADD KEY `user_id` (`user_id`);

ALTER TABLE `credit_disputes`
  ADD PRIMARY KEY (`dispute_id`),
  ADD KEY `user_id` (`user_id`);

ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

ALTER TABLE `contact_messages`
  MODIFY `message_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

ALTER TABLE `credit_score_entries`
  MODIFY `entry_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

ALTER TABLE `credit_disputes`
  MODIFY `dispute_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
