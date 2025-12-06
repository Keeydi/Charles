-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Nov 06, 2025 at 07:53 AM
-- Server version: 10.6.20-MariaDB-log
-- PHP Version: 8.3.16

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `capstone-church`
--

-- --------------------------------------------------------

--
-- Table structure for table `announcements`
--

CREATE TABLE `announcements` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `content` text NOT NULL,
  `excerpt` text DEFAULT NULL,
  `category` enum('urgent','mass_schedule','events','general','ministry','sacraments') NOT NULL DEFAULT 'general',
  `priority` enum('high','medium','low') NOT NULL DEFAULT 'medium',
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `is_featured` tinyint(1) NOT NULL DEFAULT 0,
  `author` varchar(255) DEFAULT NULL,
  `announcement_date` date DEFAULT NULL,
  `expires_at` date DEFAULT NULL,
  `tags` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`tags`)),
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `announcements`
--

INSERT INTO `announcements` (`id`, `title`, `content`, `excerpt`, `category`, `priority`, `is_active`, `is_featured`, `author`, `announcement_date`, `expires_at`, `tags`, `sort_order`, `created_at`, `updated_at`) VALUES
(1, 'Sunday Mass Schedule Update', '<p>Dear parishioners, we are pleased to announce an updated Sunday Mass schedule effective next month. The new timings are designed to better accommodate our growing community.</p><p><strong>New Sunday Mass Times:</strong></p><ul><li>6:00 AM - Early Morning Mass</li><li>8:00 AM - Family Mass</li><li>10:00 AM - Main Celebration</li><li>12:00 PM - Youth Mass</li><li>6:00 PM - Evening Mass</li></ul><p>We look forward to seeing you at these celebrations.</p>', 'New Sunday Mass schedule will take effect next month with five convenient time slots to better serve our parish community.', 'mass_schedule', 'high', 1, 1, 'Father Michael Rodriguez', '2025-09-22', NULL, '[\"mass\",\"schedule\",\"sunday\",\"worship\"]', 1, '2025-09-23 18:21:13', '2025-09-23 18:21:13'),
(2, 'Christmas Celebration Planning', '<p>The Christmas season is approaching, and we are excited to celebrate the birth of our Lord Jesus Christ with our parish family.</p><p><strong>Special Christmas Events:</strong></p><ul><li>December 24th - Christmas Eve Mass at 6:00 PM and 11:00 PM</li><li>December 25th - Christmas Day Mass at 8:00 AM and 10:00 AM</li><li>December 24th - Children\'s Christmas Play at 4:00 PM</li><li>December 25th - Community Christmas Lunch at 12:30 PM</li></ul><p>Please mark your calendars and join us for these blessed celebrations. Volunteers are needed for decorating and event organization.</p>', 'Join us for special Christmas celebrations including Christmas Eve and Day Masses, children\'s play, and community lunch.', 'events', 'high', 1, 1, 'Parish Events Committee', '2025-09-23', '2025-11-08', '[\"christmas\",\"celebration\",\"mass\",\"community\"]', 2, '2025-09-23 18:21:13', '2025-09-23 18:21:13'),
(3, 'Youth Ministry Registration Open', '<p>Our Youth Ministry program is now accepting registrations for the new session starting in January. This program is designed for young people aged 13-18 and focuses on faith formation, community service, and fellowship.</p><p><strong>Program Highlights:</strong></p><ul><li>Weekly Bible study and discussion</li><li>Monthly community service projects</li><li>Quarterly retreats and spiritual activities</li><li>Annual youth pilgrimage</li></ul><p>Registration forms are available at the parish office or can be downloaded from our website. Early bird discount applies for registrations completed before December 15th.</p>', 'Youth Ministry registration is now open for teens aged 13-18. Join us for faith formation, community service, and fellowship activities.', 'ministry', 'medium', 1, 0, 'Sister Mary Catherine', '2025-09-21', '2025-10-24', '[\"youth\",\"ministry\",\"registration\",\"teens\"]', 3, '2025-09-23 18:21:13', '2025-09-23 18:21:13'),
(4, 'Baptism Preparation Classes', '<p>Parents planning to have their children baptized are required to attend our baptism preparation classes. These sessions help families understand the significance of baptism and prepare for this sacred sacrament.</p><p><strong>Class Schedule:</strong></p><ul><li>Session 1: Understanding Baptism - January 15th at 2:00 PM</li><li>Session 2: Parental Responsibilities - January 22nd at 2:00 PM</li><li>Session 3: Godparent Role and Ceremony Preparation - January 29th at 2:00 PM</li></ul><p>Both parents and godparents are encouraged to attend all three sessions. Registration is required at the parish office.</p>', 'Baptism preparation classes scheduled for January. All parents and godparents must attend these essential sessions.', 'sacraments', 'medium', 1, 0, 'Deacon James Thompson', '2025-09-19', '2025-11-23', '[\"baptism\",\"preparation\",\"sacrament\",\"parents\"]', 4, '2025-09-23 18:21:13', '2025-09-23 18:21:13'),
(5, 'Parish Food Drive Campaign', '<p>Our Lady of Perpetual Help Parish is organizing a food drive to support local families in need during the upcoming winter months. We invite all parishioners to contribute non-perishable food items.</p><p><strong>Most Needed Items:</strong></p><ul><li>Canned goods (vegetables, soups, fruits)</li><li>Rice, pasta, and cereal</li><li>Peanut butter and cooking oil</li><li>Baby food and formula</li><li>Personal hygiene items</li></ul><p>Drop-off boxes are located at the main entrance and parish hall. The drive will run until the end of this month. Thank you for your generosity!</p>', 'Join our parish food drive to help local families in need. Drop off non-perishable items at designated collection boxes.', 'general', 'medium', 1, 0, 'Social Action Committee', '2025-09-17', '2025-10-14', '[\"food drive\",\"charity\",\"community\",\"help\"]', 5, '2025-09-23 18:21:13', '2025-09-23 18:21:13'),
(6, 'Church Building Maintenance Notice', '<p>Please be advised that routine maintenance work will be conducted on the church building next week. This may cause some temporary inconvenience, but we will ensure minimal disruption to our regular activities.</p><p><strong>Maintenance Schedule:</strong></p><ul><li>Monday-Tuesday: Roof inspection and minor repairs</li><li>Wednesday-Thursday: HVAC system servicing</li><li>Friday: Electrical system maintenance</li></ul><p>All Masses and regular activities will proceed as scheduled. We appreciate your patience and understanding during this necessary maintenance period.</p>', 'Church building maintenance scheduled for next week. All Masses and activities will continue as planned with minimal disruption.', 'general', 'low', 1, 0, 'Facilities Management', '2025-09-14', '2025-10-01', '[\"maintenance\",\"building\",\"notice\",\"facilities\"]', 6, '2025-09-23 18:21:13', '2025-09-23 18:21:13'),
(7, 'URGENT: Emergency Contact Information Update', '<p><strong>IMPORTANT NOTICE:</strong> Due to recent changes in our communication systems, we need all parishioners to update their emergency contact information immediately.</p><p>This information is crucial for:</p><ul><li>Emergency notifications</li><li>Weather-related service changes</li><li>Important parish communications</li><li>Health and safety alerts</li></ul><p>Please visit the parish office during business hours (Monday-Friday, 9:00 AM - 4:00 PM) or call us at (555) 123-4567 to update your contact details. This is an urgent matter that requires immediate attention.</p>', 'All parishioners must immediately update their emergency contact information at the parish office for important communications.', 'urgent', 'high', 1, 1, 'Parish Administrator', '2025-09-24', '2025-10-08', '[\"urgent\",\"contact\",\"emergency\",\"information\"]', 0, '2025-09-23 18:21:13', '2025-09-23 18:21:13'),
(8, 'Aperiam laboriosam voluptatum impedit natus recusandae Omnis nulla', '<p>Quia delectus, nulla.</p>', 'Aut sed id iste ips', 'general', 'medium', 1, 0, 'Consequatur Eos consequatur culpa consequatur A', '2025-10-11', '2025-10-19', '[\"Dolore eu quia eum t\"]', 20, '2025-10-11 09:18:36', '2025-10-11 09:18:36');

-- --------------------------------------------------------

--
-- Table structure for table `bookings`
--

CREATE TABLE `bookings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `parishioner_id` bigint(20) UNSIGNED NOT NULL,
  `sacrament_config_id` bigint(20) UNSIGNED DEFAULT NULL,
  `sacrament_type` enum('binyag','first_communion','confirmation','confession','wedding','pagpapahid_ng_langis','house_blessing','car_blessing','funeral') NOT NULL,
  `requested_date` date NOT NULL,
  `time_slot` varchar(255) DEFAULT NULL,
  `number_of_people` int(11) NOT NULL DEFAULT 1,
  `requirements_uploaded` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`requirements_uploaded`)),
  `sponsors` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`sponsors`)),
  `sacrament_specific_data` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`sacrament_specific_data`)),
  `status` enum('pending','accepted','rejected','cancelled','rescheduled') NOT NULL DEFAULT 'pending',
  `payment_status` enum('unpaid','paid_on_site') NOT NULL DEFAULT 'unpaid',
  `payment_date` timestamp NULL DEFAULT NULL,
  `payment_method` varchar(255) DEFAULT NULL,
  `payment_reference` varchar(255) DEFAULT NULL,
  `onsite_receipt_number` varchar(255) DEFAULT NULL,
  `amount` decimal(10,2) DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `rejection_reason` text DEFAULT NULL,
  `cancellation_reason` text DEFAULT NULL,
  `cancellation_status` enum('pending','approved','rejected') DEFAULT NULL,
  `cancellation_request_reason` text DEFAULT NULL,
  `cancellation_requested_at` timestamp NULL DEFAULT NULL,
  `cancellation_requested_by` bigint(20) UNSIGNED DEFAULT NULL,
  `cancellation_approved_at` timestamp NULL DEFAULT NULL,
  `cancellation_approved_by` bigint(20) UNSIGNED DEFAULT NULL,
  `cancellation_approval_reason` text DEFAULT NULL,
  `request_date` timestamp NULL DEFAULT NULL,
  `processed_at` timestamp NULL DEFAULT NULL,
  `processed_by` bigint(20) UNSIGNED DEFAULT NULL,
  `archived_at` timestamp NULL DEFAULT NULL,
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `updated_by` bigint(20) UNSIGNED DEFAULT NULL,
  `archived_by` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `bookings`
--

INSERT INTO `bookings` (`id`, `parishioner_id`, `sacrament_config_id`, `sacrament_type`, `requested_date`, `time_slot`, `number_of_people`, `requirements_uploaded`, `sponsors`, `sacrament_specific_data`, `status`, `payment_status`, `payment_date`, `payment_method`, `payment_reference`, `onsite_receipt_number`, `amount`, `notes`, `rejection_reason`, `cancellation_reason`, `cancellation_status`, `cancellation_request_reason`, `cancellation_requested_at`, `cancellation_requested_by`, `cancellation_approved_at`, `cancellation_approved_by`, `cancellation_approval_reason`, `request_date`, `processed_at`, `processed_by`, `archived_at`, `created_by`, `updated_by`, `archived_by`, `created_at`, `updated_at`) VALUES
(1, 1, 2, 'first_communion', '2025-09-28', '9:00 AM', 1, '[]', '[]', NULL, 'cancelled', 'unpaid', NULL, NULL, NULL, NULL, NULL, 'test', NULL, 'Your cancellation request will be reviewed by the administrator. They may approve or reject your request based on the booking policies.\n\n', 'approved', 'Your cancellation request will be reviewed by the administrator. They may approve or reject your request based on the booking policies.\n\n', '2025-10-26 11:30:36', 1, '2025-10-26 12:03:59', 1, 'test', NULL, '2025-09-25 05:00:18', 1, NULL, 1, NULL, NULL, '2025-09-24 19:08:21', '2025-10-26 12:03:59'),
(2, 1, 1, 'binyag', '2025-11-22', '10:00', 5, '[]', '[]', NULL, 'accepted', 'unpaid', NULL, NULL, NULL, NULL, NULL, 'test', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-09-24 20:23:00', 1, NULL, 1, NULL, NULL, '2025-09-24 20:21:26', '2025-10-23 08:26:03'),
(3, 4, 3, 'confirmation', '2025-10-31', '12:26', 15, '[]', '[]', NULL, 'accepted', 'paid_on_site', NULL, NULL, NULL, NULL, 200.00, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-23 08:26:50', '2025-10-23 08:26:50'),
(4, 1, 5, 'wedding', '2025-11-02', 'morning', 1, NULL, NULL, '\"{\\\"bride_name\\\":\\\"es\\\",\\\"groom_name\\\":\\\"asdsa\\\"}\"', 'pending', 'unpaid', NULL, NULL, NULL, NULL, 3000.00, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, NULL, '2025-10-26 07:15:37', '2025-10-26 07:15:37'),
(5, 1, 6, 'pagpapahid_ng_langis', '2025-10-30', '14:00', 1, NULL, NULL, '\"[]\"', 'pending', 'unpaid', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, NULL, '2025-10-26 10:38:01', '2025-10-26 10:38:01'),
(8, 1, 5, 'wedding', '2025-11-30', 'afternoon', 109, '[]', NULL, '{\"bride_name\":\"Ryder Pugh\",\"bride_taga_langkaan\":true,\"groom_name\":\"Gwendolyn Hughes\",\"groom_taga_langkaan\":false}', 'pending', 'unpaid', NULL, NULL, NULL, NULL, 4000.00, 'Suscipit quia labore duis laboriosam aliquam dolor ipsa', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-29 21:23:14', '2025-10-29 21:23:14'),
(9, 1, 5, 'wedding', '2025-11-30', 'morning', 109, '[]', NULL, '{\"bride_name\":\"Ryder Pugh\",\"bride_taga_langkaan\":true,\"groom_name\":\"Gwendolyn Hughes\",\"groom_taga_langkaan\":false}', 'pending', 'unpaid', NULL, NULL, NULL, NULL, 4000.00, 'Suscipit quia labore duis laboriosam aliquam dolor ipsa', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-29 21:25:14', '2025-10-29 21:25:14'),
(10, 5, 1, 'binyag', '2025-12-30', '10:30', 1, NULL, NULL, '\"[]\"', 'accepted', 'unpaid', NULL, NULL, NULL, NULL, NULL, 'nbbbbv', NULL, NULL, 'pending', 'Your cancellation request will be reviewed by the administrator. They may approve or reject your request based on the booking policies.', '2025-11-02 15:38:19', 5, NULL, NULL, NULL, NULL, '2025-11-02 15:22:31', 1, NULL, NULL, NULL, NULL, '2025-10-31 01:06:02', '2025-11-02 15:38:19'),
(11, 5, 1, 'binyag', '2025-12-23', '10:30', 1, NULL, NULL, '\"[]\"', 'cancelled', 'unpaid', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'approved', 'Your cancellation request will be reviewed by the administrator. They may approve or reject your request based on the booking policies.\n\n', '2025-11-02 16:45:36', 5, '2025-11-02 16:47:30', 1, NULL, NULL, '2025-11-02 15:22:21', 1, NULL, NULL, NULL, NULL, '2025-10-31 01:06:12', '2025-11-02 16:47:30'),
(12, 5, 1, 'binyag', '2025-12-30', '10:30', 1, NULL, NULL, '\"[]\"', 'cancelled', 'unpaid', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Your cancellation request will be reviewed by the administrator. They may approve or reject your request based on the booking policies.\n\n', 'approved', 'Your cancellation request will be reviewed by the administrator. They may approve or reject your request based on the booking policies.\n\n', '2025-11-02 15:22:48', 5, '2025-11-02 16:46:17', 1, 'testasdas', NULL, '2025-10-31 22:41:34', 1, NULL, NULL, NULL, NULL, '2025-10-31 04:27:12', '2025-11-02 16:46:17'),
(13, 5, 1, 'binyag', '2025-12-16', '10:30', 1, NULL, NULL, '\"[]\"', 'pending', 'unpaid', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-31 04:27:39', '2025-10-31 04:27:39'),
(14, 5, 6, 'pagpapahid_ng_langis', '2025-12-30', '09:00', 1, '[]', NULL, '{\"child_name\":null,\"birth_date\":null,\"godparents\":null}', 'accepted', 'paid_on_site', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'rejected', 'Your cancellation request will be reviewed by the administrator. They may approve or reject your request based on the booking policies.', '2025-11-01 16:56:14', 5, '2025-11-02 16:40:20', 1, 'Mali mo sahhh', NULL, '2025-10-31 18:33:14', 1, NULL, NULL, NULL, NULL, '2025-10-31 06:31:38', '2025-11-02 16:40:20'),
(15, 5, 5, 'wedding', '2025-11-11', '10:30', 1, NULL, NULL, '\"[]\"', 'pending', 'unpaid', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-11-01 14:49:49', '2025-11-01 14:49:49'),
(16, 5, NULL, 'binyag', '2025-12-30', '10:30', 1, NULL, NULL, '\"[]\"', 'pending', 'unpaid', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-11-01 16:00:24', '2025-11-01 16:00:24'),
(17, 6, 6, 'binyag', '2026-03-01', 'morning', 41, NULL, NULL, NULL, 'accepted', 'unpaid', NULL, NULL, NULL, NULL, 4020.00, 'Hic aspernatur dicta at.', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-11-01 21:41:36', '2025-11-01 21:41:36'),
(18, 6, 4, 'wedding', '2026-04-25', 'morning', 38, NULL, NULL, NULL, 'accepted', 'unpaid', NULL, NULL, NULL, NULL, 3087.00, 'Nemo dolorum molestias labore consequatur dolor perferendis.', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-11-01 21:41:36', '2025-11-01 21:41:36'),
(19, 7, 1, 'binyag', '2025-11-26', NULL, 43, NULL, NULL, NULL, 'accepted', 'unpaid', NULL, NULL, NULL, NULL, 1595.00, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-11-01 21:42:11', '2025-11-01 21:42:11'),
(20, 7, 5, 'wedding', '2026-01-31', 'afternoon', 22, NULL, NULL, NULL, 'accepted', 'unpaid', NULL, NULL, NULL, NULL, 4500.00, 'Voluptas ut error eaque assumenda id sapiente.', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-11-01 21:42:11', '2025-11-01 21:42:11'),
(21, 5, NULL, 'binyag', '2025-11-24', '08:00', 1, NULL, NULL, '\"[]\"', 'pending', 'unpaid', NULL, NULL, NULL, NULL, 0.00, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-11-02 06:32:10', '2025-11-02 06:32:10'),
(22, 5, 4, 'confession', '2025-11-14', '10:00', 1, NULL, NULL, '\"[]\"', 'pending', 'unpaid', NULL, NULL, NULL, NULL, 0.00, 'FADASASDADA', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-11-02 13:48:28', '2025-11-02 13:48:28'),
(23, 5, 5, 'wedding', '2025-11-22', 'morning', 1, NULL, NULL, '\"{\\\"bride_name\\\":\\\"es\\\",\\\"groom_name\\\":\\\"asdada\\\",\\\"bride_taga_langkaan\\\":false,\\\"groom_taga_langkaan\\\":false}\"', 'accepted', 'unpaid', NULL, NULL, NULL, NULL, 5000.00, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-11-02 16:02:57', 1, NULL, NULL, NULL, NULL, '2025-11-02 16:02:31', '2025-11-02 16:02:57'),
(24, 5, 13, 'house_blessing', '2025-11-11', '10:30', 1, NULL, NULL, '\"[]\"', 'pending', 'unpaid', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-11-02 17:38:58', '2025-11-02 17:38:58'),
(39, 5, 13, 'house_blessing', '2025-11-11', '10:30', 1, NULL, NULL, '\"[]\"', 'pending', 'unpaid', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-11-03 01:45:13', '2025-11-03 01:45:13'),
(40, 5, 13, 'house_blessing', '2025-11-25', '10:30', 1, NULL, NULL, '\"[]\"', 'pending', 'unpaid', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-11-03 01:48:04', '2025-11-03 01:48:04'),
(41, 5, 13, 'house_blessing', '2025-11-11', '10:30', 1, NULL, NULL, '\"[]\"', 'pending', 'unpaid', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-11-03 01:48:20', '2025-11-03 01:48:20'),
(42, 5, 13, 'house_blessing', '2025-11-11', '10:30', 1, NULL, NULL, '\"[]\"', 'pending', 'unpaid', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-11-03 01:48:33', '2025-11-03 01:48:33'),
(43, 5, 13, 'house_blessing', '2025-11-11', '10:30', 1, NULL, NULL, '\"[]\"', 'pending', 'unpaid', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-11-03 01:57:32', '2025-11-03 01:57:32'),
(44, 5, 14, 'funeral', '2025-11-11', '10:30', 1, NULL, NULL, '\"[]\"', 'pending', 'unpaid', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-11-03 02:20:52', '2025-11-03 02:20:52'),
(45, 5, 13, 'house_blessing', '2025-11-11', '10:30', 1, NULL, NULL, '\"[]\"', 'pending', 'unpaid', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-11-03 03:20:00', '2025-11-03 03:20:00');

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `cache`
--

INSERT INTO `cache` (`key`, `value`, `expiration`) VALUES
('saint-paul-catholic-church-cache-settings_', 'a:8:{s:7:\"general\";a:5:{s:8:\"app_name\";s:24:\"Saint Paul Parish Church\";s:7:\"app_url\";s:28:\"https://capstone-church.dev/\";s:15:\"app_description\";s:40:\"A comprehensive church management system\";s:16:\"maintenance_mode\";b:0;s:12:\"banner_image\";s:38:\"banners/01K8T7ZB1WFGM1VZSZEZRM6J3V.png\";}s:6:\"church\";a:6:{s:4:\"name\";s:24:\"Saint Paul Parish Church\";s:7:\"address\";s:45:\"123 Main Street, Langkaan, Dasmarinas, Cavite\";s:5:\"phone\";s:15:\"+63 46 123 4567\";s:5:\"email\";s:27:\"info@saintpaulparish.church\";s:6:\"priest\";s:12:\"Fr. John Doe\";s:7:\"mission\";s:64:\"To serve God and the community through faith, love, and service.\";}s:10:\"sacraments\";a:5:{s:20:\"booking_advance_days\";i:7;s:18:\"max_booking_months\";i:12;s:15:\"require_payment\";b:1;s:21:\"auto_approve_bookings\";b:0;s:19:\"default_booking_fee\";i:500;}s:5:\"email\";a:5:{s:17:\"mail_from_address\";s:17:\"hello@example.com\";s:14:\"mail_from_name\";s:7:\"Laravel\";s:26:\"send_booking_confirmations\";b:1;s:22:\"send_booking_reminders\";b:1;s:20:\"reminder_days_before\";i:3;}s:10:\"appearance\";a:2:{s:11:\"theme_color\";s:5:\"amber\";s:17:\"dark_mode_enabled\";b:0;}s:5:\"about\";a:16:{s:10:\"hero_title\";s:10:\"About Sayo\";s:13:\"hero_subtitle\";s:133:\"Discover our history, mission, and the vibrant faith community that makes Our Lady of Perpetual Help Parish a spiritual home for all.\";s:12:\"founded_year\";i:1985;s:13:\"members_count\";i:1200;s:16:\"years_of_service\";i:39;s:11:\"story_title\";s:9:\"Our Story\";s:13:\"story_content\";s:276:\"Our Lady of Perpetual Help Parish was established in 1985 with a simple yet profound mission: to create a welcoming community where faith, hope, and love flourish. What began as a small gathering of faithful families has grown into a vibrant parish serving over 1,200 members.\";s:13:\"mission_title\";s:11:\"Our Mission\";s:15:\"mission_content\";s:206:\"To proclaim the Gospel of Jesus Christ through worship, education, and service, fostering a community where all people can experience God\'s love, grow in faith, and serve others with compassion and justice.\";s:12:\"vision_title\";s:10:\"Our Vision\";s:14:\"vision_content\";s:202:\"To be a beacon of hope and transformation in our community, where every person experiences the joy of belonging to God\'s family and is empowered to live out their faith through acts of love and service.\";s:13:\"story_image_1\";s:43:\"about-images/01K5W34MH2R1ZP7VCHCCA5FG91.jpg\";s:13:\"story_image_2\";s:44:\"about-images/01K5W34MH7H1QBZDJXMYFXZXHD.webp\";s:13:\"priests_title\";s:11:\"Our Priests\";s:16:\"priests_subtitle\";s:67:\"Dedicated servants called to guide and support our parish community\";s:7:\"priests\";a:1:{i:0;a:4:{s:4:\"name\";s:6:\"asdada\";s:5:\"title\";s:13:\"Parish Priest\";s:5:\"image\";s:38:\"priests/01K5W309ABH4NGGRY42F2G6T9T.jpg\";s:3:\"bio\";s:67:\"Dedicated servants called to guide and support our parish community\";}}}s:7:\"contact\";a:15:{s:10:\"hero_title\";s:10:\"Contact Us\";s:13:\"hero_subtitle\";s:67:\"We\'d love to hear from you. Get in touch with our parish community.\";s:20:\"office_hours_weekday\";s:17:\"8:00 AM - 5:00 PM\";s:21:\"office_hours_saturday\";s:18:\"8:00 AM - 12:00 PM\";s:19:\"office_hours_sunday\";s:18:\"7:00 AM - 12:00 PM\";s:15:\"emergency_title\";s:17:\"Emergency Contact\";s:21:\"emergency_description\";s:61:\"For urgent pastoral care or emergencies outside office hours:\";s:15:\"emergency_phone\";s:16:\"+63 917 123 4567\";s:15:\"emergency_email\";s:28:\"emergency@saintpaulparish.ph\";s:16:\"directions_title\";s:14:\"How to Find Us\";s:17:\"directions_by_car\";s:168:\"From Manila: Take CAVITEX to Dasmariñas Exit. Follow Aguinaldo Highway south for 5km. Turn right at Juanito R. Remulla Senior Rd. The church is 1km ahead on your left.\";s:27:\"directions_public_transport\";s:192:\"Take a bus to Dasmariñas from Baclaran or Lawton. Alight at Dasmariñas Public Market. Take a jeepney or tricycle to Juanito R. Remulla Senior Rd. The church is a 5-minute walk from the road.\";s:20:\"directions_landmarks\";s:141:\"Near De La Salle University Dasmariñas, SM City Dasmariñas, and Dasmariñas City Hall. Look for the distinctive bell tower and large cross.\";s:12:\"facebook_url\";s:36:\"https://facebook.com/saintpaulparish\";s:11:\"youtube_url\";s:36:\"https://youtube.com/@saintpaulparish\";}s:8:\"regional\";a:4:{s:8:\"timezone\";s:14:\"Asia/Hong_Kong\";s:11:\"date_format\";s:6:\"F j, Y\";s:11:\"time_format\";s:5:\"g:i A\";s:15:\"datetime_format\";s:12:\"F j, Y g:i A\";}}', 2077523815);

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `church_info`
--

CREATE TABLE `church_info` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL DEFAULT 'Our Church',
  `address` text NOT NULL DEFAULT 'Juanito R. Remulla Senior Rd, Dasmariñas, 4114 Cavite',
  `phone` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `priest_name` varchar(255) DEFAULT NULL,
  `priest_bio` text DEFAULT NULL,
  `carousel_images` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`carousel_images`)),
  `about_us` text DEFAULT NULL,
  `contact_info` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `church_info`
--

INSERT INTO `church_info` (`id`, `name`, `address`, `phone`, `email`, `priest_name`, `priest_bio`, `carousel_images`, `about_us`, `contact_info`, `created_at`, `updated_at`) VALUES
(1, 'Our Lady of Perpetual Help Parish', 'Juanito R. Remulla Senior Rd, Dasmariñas, 4114 Cavite', '+63 46 416 2345', 'contact@ourladyofperpetualhelp.ph', 'Fr. Juan dela Cruz', 'Fr. Juan has been serving our parish community for over 15 years. He is dedicated to pastoral care and community outreach programs. He holds a Master\'s degree in Theology from the University of Santo Tomas.', '\"[{\\\"url\\\":\\\"\\\\\\/images\\\\\\/church-exterior.jpg\\\",\\\"caption\\\":\\\"Our Beautiful Church Exterior\\\",\\\"alt\\\":\\\"Church building with bell tower\\\"},{\\\"url\\\":\\\"\\\\\\/images\\\\\\/church-interior.jpg\\\",\\\"caption\\\":\\\"Sacred Interior Space\\\",\\\"alt\\\":\\\"Church altar and pews\\\"},{\\\"url\\\":\\\"\\\\\\/images\\\\\\/community-gathering.jpg\\\",\\\"caption\\\":\\\"Community Fellowship\\\",\\\"alt\\\":\\\"Parish community gathering\\\"}]\"', 'Our Lady of Perpetual Help Parish has been serving the faithful community of Dasmariñas, Cavite since 1985. We are committed to spreading God\'s love through worship, fellowship, and service to our neighbors. Our parish offers various sacraments, religious education programs, and community outreach initiatives.', '\"{\\\"office_hours\\\":{\\\"Monday to Friday\\\":\\\"8:00 AM - 5:00 PM\\\",\\\"Saturday\\\":\\\"8:00 AM - 12:00 PM\\\",\\\"Sunday\\\":\\\"After Mass until 12:00 PM\\\"},\\\"emergency_contact\\\":\\\"+63 917 123 4567\\\",\\\"social_media\\\":{\\\"facebook\\\":\\\"OurLadyPerpetualHelpDasmarinas\\\",\\\"instagram\\\":\\\"@olphdasmarinas\\\"}}\"', '2025-09-23 00:33:40', '2025-09-23 00:33:40');

-- --------------------------------------------------------

--
-- Table structure for table `contacts`
--

CREATE TABLE `contacts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `first_name` varchar(255) NOT NULL,
  `last_name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `subject` enum('general','sacraments','ministries','events','donations','support','other') NOT NULL,
  `message` text NOT NULL,
  `is_read` tinyint(1) NOT NULL DEFAULT 0,
  `admin_reply` text DEFAULT NULL,
  `replied_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `contacts`
--

INSERT INTO `contacts` (`id`, `first_name`, `last_name`, `email`, `phone`, `subject`, `message`, `is_read`, `admin_reply`, `replied_at`, `created_at`, `updated_at`) VALUES
(1, 'Adria', 'Reed', 'setuga@mailinator.com', '+1 (517) 191-3397', 'events', 'Ipsum placeat temp', 0, NULL, NULL, '2025-10-25 10:57:37', '2025-10-25 10:57:37'),
(2, 'Allistair', 'Richard', 'hady@mailinator.com', '+1 (631) 108-9027', 'events', 'Molestias irure veni', 0, NULL, NULL, '2025-10-25 10:58:16', '2025-10-25 10:58:16');

-- --------------------------------------------------------

--
-- Table structure for table `events`
--

CREATE TABLE `events` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `category` enum('liturgical','community','youth_ministry','special_events') NOT NULL,
  `event_date` date NOT NULL,
  `event_time` time NOT NULL,
  `location` varchar(255) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `is_featured` tinyint(1) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `max_participants` int(11) DEFAULT NULL,
  `registration_fee` decimal(8,2) DEFAULT NULL,
  `requires_registration` tinyint(1) NOT NULL DEFAULT 0,
  `additional_info` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `events`
--

INSERT INTO `events` (`id`, `title`, `description`, `category`, `event_date`, `event_time`, `location`, `image`, `is_featured`, `is_active`, `max_participants`, `registration_fee`, `requires_registration`, `additional_info`, `created_at`, `updated_at`) VALUES
(1, 'Christmas Eve Mass', 'Join us for our annual Christmas Eve celebration with special carols, candlelight service, and the joy of Christ\'s birth.', 'liturgical', '2025-12-05', '23:00:00', 'Main Church', NULL, 1, 1, NULL, NULL, 0, NULL, '2025-09-23 12:26:53', '2025-10-23 01:25:05'),
(2, 'Youth Bible Study', 'Weekly Bible study sessions for young adults aged 18-35. Explore faith through discussion and fellowship.', 'youth_ministry', '2025-10-30', '19:00:00', 'Youth Center', NULL, 0, 1, 30, NULL, 1, NULL, '2025-09-23 12:26:53', '2025-10-23 01:27:42'),
(3, 'Community Outreach', 'Join our monthly community service program to help local families in need.', 'community', '2025-01-15', '09:00:00', 'Parish Hall', NULL, 0, 1, 50, NULL, 1, NULL, '2025-09-23 12:26:53', '2025-09-23 12:26:53'),
(4, 'Marriage Enrichment', 'A special retreat for married couples to strengthen their relationship and faith.', 'youth_ministry', '2025-12-20', '10:00:00', 'Retreat Center', NULL, 0, 1, 20, 500.00, 1, NULL, '2025-09-23 12:26:53', '2025-10-23 01:25:53'),
(5, 'Ash Wednesday Mass', 'Begin the Lenten season with our special Ash Wednesday service and blessing.', 'liturgical', '2025-11-15', '18:00:00', 'Main Church', 'events/01K888Z628M0PMTJQST8G0RF95.gif', 1, 1, NULL, NULL, 0, NULL, '2025-09-23 12:26:53', '2025-10-23 02:15:21'),
(6, 'Christmas Concert 2023', 'A beautiful evening of Christmas carols and festive music performed by our parish choir.', 'special_events', '2025-12-21', '19:00:00', 'Main Church', NULL, 0, 1, NULL, NULL, 0, NULL, '2025-09-23 12:26:53', '2025-10-23 01:27:33'),
(7, 'Parish Anniversary', 'Celebrating our parish\'s founding with special Mass and community celebration.', 'special_events', '2025-11-23', '10:00:00', 'Main Church', 'events/01K888Y740QVF75K7MPWB8HVDE.gif', 1, 1, NULL, NULL, 0, NULL, '2025-09-23 12:26:53', '2025-10-23 02:13:25'),
(8, 'Youth Camp 2023', 'Three-day spiritual retreat for young people with activities, prayers, and fellowship.', 'youth_ministry', '2025-10-25', '08:00:00', 'Camp Retreat Center', 'events/01K5WDZZDWBD711DD32ATN10EM.png', 0, 1, 40, 1200.00, 1, NULL, '2025-09-23 12:26:53', '2025-10-23 01:27:07'),
(9, 'Charity Drive', 'Community-wide charity collection for families affected by recent typhoon.', 'community', '2023-09-10', '08:00:00', 'Parish Grounds', 'events/01K5WDYAX453PYVMHPV5T0ZYK3.png', 0, 1, NULL, NULL, 0, NULL, '2025-09-23 12:26:53', '2025-09-23 15:18:35'),
(10, 'Excepturi ab nulla ex ullamco aliquid dolore ut in sint officia laboris quaerat a', 'Amet sunt maiores d', 'liturgical', '2025-11-30', '08:00:00', 'Exercitationem Nam iste consectetur sed possimus ipsam sint mollit eveniet consequatur quasi vel mollit neque qui voluptas', 'events/01K5W6TECEJRQBH7R0ZBPCEN88.jpg', 1, 1, NULL, NULL, 0, 'Est fuga Veritatis ', '2025-09-23 13:14:08', '2025-10-23 01:26:43'),
(11, 'Voluptas reiciendis aut non rem aut consequatur saepe veniam', 'Duis delectus volup', 'community', '2025-10-23', '03:00:00', 'Tempore consequatur fugiat omnis eius voluptate ratione et distinctio Ullam', 'events/01K8850GAXRJ2SJ4JGCHT4JR9H.jpg', 1, 1, NULL, NULL, 0, 'Ea corporis minus pr', '2025-10-23 01:04:46', '2025-10-23 01:04:46');

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `galleries`
--

CREATE TABLE `galleries` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `image_path` varchar(255) NOT NULL,
  `category` enum('masses_liturgy','events_celebrations','community_service','church_facilities','sacraments','youth_ministry') NOT NULL,
  `is_featured` tinyint(1) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `photo_date` date DEFAULT NULL,
  `photographer` varchar(255) DEFAULT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `galleries`
--

INSERT INTO `galleries` (`id`, `title`, `description`, `image_path`, `category`, `is_featured`, `is_active`, `photo_date`, `photographer`, `sort_order`, `created_at`, `updated_at`) VALUES
(1, 'Christmas Eve Mass 2023', 'A beautiful candlelight celebration with our parish family during the holy season of Christmas.', 'gallery/01K7A48Q2MDD5BF4MVQ3Y7S25Z.webp', 'masses_liturgy', 1, 1, '2023-12-24', 'Parish Photography Team', 1, '2025-09-23 13:50:25', '2025-10-11 09:14:33'),
(2, 'Youth Ministry Retreat', 'Young parishioners gathering for spiritual growth and fellowship.', 'gallery/01K5WA5HPCP3PKNJPGAVSRY43W.png', 'youth_ministry', 1, 1, '2023-11-15', 'Sr. Maria Santos', 2, '2025-09-23 13:50:25', '2025-09-23 14:12:37'),
(11, 'Christmas Eve Mass 2023', NULL, 'gallery/01K912P8WHP61ED8QS7QCA6ZV2.png', 'sacraments', 1, 1, '2025-11-02', NULL, 0, '2025-11-01 17:25:14', '2025-11-01 17:26:54'),
(12, 'ADASDAA', NULL, 'gallery/01K912PREQK2H1P9TZYRCQEAQJ.png', 'community_service', 1, 1, '2025-11-02', NULL, 0, '2025-11-01 17:25:30', '2025-11-01 17:28:38'),
(13, 'fghfsfsfda', NULL, 'gallery/01K912QBSDPKQDP1ZT1GDQP3E4.png', 'masses_liturgy', 1, 1, '2025-11-02', NULL, 0, '2025-11-01 17:25:50', '2025-11-01 17:26:44'),
(14, 'Laudantium magna ', 'Voluptas et reicienddicta aut occaecat voluptates consequat Dolor dolor qui blanditiis ullamco anim sit veniam nesciunt accusamus amet aspernatur officia', 'gallery/01K913HB52Y18GGW2WH8SBTB3E.png', 'events_celebrations', 0, 1, '2025-11-02', 'Iusto excepteur sapiente sed error irure quis enim illum aliqua Perspiciatis natus omnis nemo quia id ab repudiandae magna', 97, '2025-11-01 17:40:01', '2025-11-01 17:40:01'),
(15, 'Aut harum omnis nostrud culpa id', 'Dolorem minima cupid', 'gallery/01K913J3RPT535TAWJD3DGB3SX.png', 'events_celebrations', 0, 1, '2025-11-02', 'Dolor dolores error unde asperiores maiores ratione sed', 70, '2025-11-01 17:40:27', '2025-11-01 17:40:27'),
(16, 'Officia qui ut ex quaerat et recusandae', 'Et anim distinctio ', 'gallery/01K913JY5RRZKPA4KQ028C28Y5.png', 'events_celebrations', 0, 1, '2025-11-02', 'Voluptatum tempore harum non aperiam eos nisi id mollitia vitae voluptas excepteur ex soluta voluptatem', 81, '2025-11-01 17:40:54', '2025-11-01 17:40:54'),
(17, 'Deserunt similique', 'Fuga Inventore vero aliquam laboriosam sint tempor consequatur Ex vel quo est consequat Possimus culpa velit temporibus in', 'gallery/01K913KE4W9R7AGD8XN1B8F3AH.png', 'church_facilities', 0, 1, '2025-11-02', 'Ducimus voluptatibus saepe itaque voluptas fugiat molestias porro et magna voluptate optio consequatur optio', 73, '2025-11-01 17:41:10', '2025-11-01 17:41:10');

-- --------------------------------------------------------

--
-- Table structure for table `inventory`
--

CREATE TABLE `inventory` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `sku` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `stock` int(11) NOT NULL DEFAULT 0,
  `low_stock_threshold` int(11) NOT NULL DEFAULT 10,
  `images` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`images`)),
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `archived_at` timestamp NULL DEFAULT NULL,
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `updated_by` bigint(20) UNSIGNED DEFAULT NULL,
  `archived_by` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `inventory`
--

INSERT INTO `inventory` (`id`, `name`, `sku`, `description`, `price`, `stock`, `low_stock_threshold`, `images`, `is_active`, `archived_at`, `created_by`, `updated_by`, `archived_by`, `created_at`, `updated_at`) VALUES
(1, 'Holy Bible (Tagalog)', 'BIBLE-TAG-001', 'Complete Tagalog translation of the Holy Bible with leather cover.', 450.00, 25, 5, '\"inventory-images\\/01K8V5QRVRQ0CYVCFAK4VVRRVN.jpg\"', 1, NULL, NULL, NULL, NULL, '2025-09-23 00:33:40', '2025-10-30 10:23:03'),
(2, 'Rosary Beads (Wood)', 'ROSARY-WOOD-001', 'Traditional wooden rosary beads with silver crucifix.', 150.00, 50, 10, NULL, 1, NULL, NULL, NULL, NULL, '2025-09-23 00:33:40', '2025-09-23 00:33:40'),
(3, 'Prayer Book Set', 'PRAYER-SET-001', 'Collection of common Catholic prayers in English and Tagalog.', 120.00, 30, 8, NULL, 1, NULL, NULL, NULL, NULL, '2025-09-23 00:33:40', '2025-09-23 00:33:40'),
(4, 'Blessed Candles (Set of 12)', 'CANDLE-SET-012', 'Set of 12 blessed white candles for home devotions.', 200.00, 40, 8, NULL, 1, NULL, NULL, NULL, NULL, '2025-09-23 00:33:40', '2025-09-23 00:33:40'),
(5, 'Scapular Medal', 'SCAPULAR-001', 'Brown scapular medal with cord, blessed by the priest.', 80.00, 60, 15, NULL, 1, NULL, NULL, NULL, NULL, '2025-09-23 00:33:40', '2025-09-23 00:33:40'),
(6, 'Religious Picture Frame', 'FRAME-REL-001', 'Beautiful wooden frame with religious artwork.', 350.00, 15, 3, NULL, 1, NULL, NULL, NULL, NULL, '2025-09-23 00:33:40', '2025-09-23 00:33:40'),
(7, 'Holy Water Bottle', 'WATER-BOTTLE-001', 'Small glass bottle for holy water with cork stopper.', 50.00, 80, 20, NULL, 1, NULL, NULL, NULL, NULL, '2025-09-23 00:33:40', '2025-09-23 00:33:40'),
(8, 'Catholic Catechism Book', 'CATECHISM-001', 'Official Catechism of the Catholic Church in English.', 380.00, 20, 5, NULL, 1, NULL, NULL, NULL, NULL, '2025-09-23 00:33:40', '2025-09-23 00:33:40'),
(9, 'Miraculous Medal', 'MEDAL-MIRAC-001', 'Sterling silver miraculous medal with chain.', 250.00, 35, 8, NULL, 1, NULL, NULL, NULL, NULL, '2025-09-23 00:33:40', '2025-09-23 00:33:40'),
(10, 'Mass Intentions Book', 'MASS-BOOK-001', 'Personal book for recording mass intentions and prayers.', 95.00, 45, 10, NULL, 1, NULL, NULL, NULL, NULL, '2025-09-23 00:33:40', '2025-09-23 00:33:40');

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) UNSIGNED NOT NULL,
  `reserved_at` int(10) UNSIGNED DEFAULT NULL,
  `available_at` int(10) UNSIGNED NOT NULL,
  `created_at` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `mass_schedules`
--

CREATE TABLE `mass_schedules` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `day_of_week` varchar(255) NOT NULL,
  `time` time NOT NULL,
  `type` varchar(255) NOT NULL DEFAULT 'Regular',
  `description` text DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `mass_schedules`
--

INSERT INTO `mass_schedules` (`id`, `day_of_week`, `time`, `type`, `description`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'Tuesday', '16:45:00', 'Regular', 'Evening Mass', 1, '2025-10-26 07:01:02', '2025-10-26 07:01:02'),
(2, 'Wednesday', '16:45:00', 'Regular', 'Evening Mass', 1, '2025-10-26 07:01:02', '2025-10-26 07:01:02'),
(3, 'Thursday', '16:45:00', 'Regular', 'Evening Mass', 1, '2025-10-26 07:01:02', '2025-10-26 07:01:02'),
(4, 'Friday', '16:45:00', 'Regular', 'Evening Mass', 1, '2025-10-26 07:01:02', '2025-10-26 07:01:02'),
(5, 'Saturday', '08:00:00', 'First Sunday', 'First Saturday Mass', 1, '2025-10-26 07:01:02', '2025-10-26 07:01:02'),
(6, 'Sunday', '06:00:00', 'Regular', 'Sunday Mass', 1, '2025-10-26 07:01:02', '2025-10-26 07:01:02'),
(7, 'Sunday', '08:00:00', 'Regular', 'Sunday Mass', 1, '2025-10-26 07:01:02', '2025-10-26 07:01:02'),
(8, 'Sunday', '09:30:00', 'Regular', 'Sunday Mass', 1, '2025-10-26 07:01:02', '2025-10-26 07:01:02'),
(9, 'Sunday', '16:30:00', 'Regular', 'Sunday Mass', 1, '2025-10-26 07:01:02', '2025-10-26 07:01:02'),
(10, 'Sunday', '18:00:00', 'Regular', 'Sunday Mass', 1, '2025-10-26 07:01:02', '2025-10-26 07:01:02');

-- --------------------------------------------------------

--
-- Table structure for table `media`
--

CREATE TABLE `media` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `model_type` varchar(255) NOT NULL,
  `model_id` bigint(20) UNSIGNED NOT NULL,
  `uuid` char(36) DEFAULT NULL,
  `collection_name` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `file_name` varchar(255) NOT NULL,
  `mime_type` varchar(255) DEFAULT NULL,
  `disk` varchar(255) NOT NULL,
  `conversions_disk` varchar(255) DEFAULT NULL,
  `size` bigint(20) UNSIGNED NOT NULL,
  `manipulations` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`manipulations`)),
  `custom_properties` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`custom_properties`)),
  `generated_conversions` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`generated_conversions`)),
  `responsive_images` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`responsive_images`)),
  `order_column` int(10) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2025_09_21_042647_create_church_info_table', 1),
(5, '2025_09_21_042648_create_mass_schedules_table', 1),
(6, '2025_09_21_042649_create_parishioners_table', 1),
(7, '2025_09_21_042650_create_bookings_table', 1),
(8, '2025_09_21_042650_create_inventory_table', 1),
(9, '2025_09_21_042651_create_stock_movements_table', 1),
(10, '2025_09_21_042718_create_permission_tables', 1),
(11, '2025_09_21_042720_create_media_table', 1),
(12, '2025_09_21_042844_create_sacrament_configs_table', 1),
(13, '2025_09_21_062129_add_payment_date_to_bookings_table', 1),
(14, '2025_09_23_041641_create_page_settings_table', 1),
(15, '2025_09_23_075259_create_settings_table', 1),
(16, '2025_09_23_202340_create_events_table', 2),
(17, '2025_09_23_214031_create_galleries_table', 3),
(18, '2025_09_23_233839_create_announcements_table', 4),
(19, '2025_09_24_073123_add_available_times_to_sacrament_configs_table', 5),
(20, '2025_09_24_080622_add_allowed_days_to_sacrament_configs_table', 6),
(21, '2025_10_12_080915_add_sacrament_specific_data_to_bookings_table', 7),
(22, '2025_10_22_133013_add_middle_name_to_parishioners_table', 8),
(23, '2025_10_22_142104_create_contacts_table', 9),
(24, '2025_10_23_092202_change_sacrament_type_to_varchar', 10),
(25, '2025_10_25_195251_add_roles_column_to_users_table', 11),
(26, '2025_10_26_182429_change_sacrament_config_text_fields', 12),
(27, '2025_10_26_184116_add_cancellation_request_fields_to_bookings_table', 13),
(28, '2025_10_31_083609_add_sacrament_config_id_to_bookings_table', 14),
(29, '2025_10_31_124306_fix_remaining_bookings_without_sacrament_config_id', 15),
(30, '2025_10_31_134816_add_display_name_to_sacrament_configs_table', 16),
(31, '2025_11_03_012928_add_house_blessing_and_car_blessing_to_sacrament_type_enum', 17),
(32, '2025_11_03_100945_add_funeral_to_sacrament_type_enum', 18);

-- --------------------------------------------------------

--
-- Table structure for table `model_has_permissions`
--

CREATE TABLE `model_has_permissions` (
  `permission_id` bigint(20) UNSIGNED NOT NULL,
  `model_type` varchar(255) NOT NULL,
  `model_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `model_has_roles`
--

CREATE TABLE `model_has_roles` (
  `role_id` bigint(20) UNSIGNED NOT NULL,
  `model_type` varchar(255) NOT NULL,
  `model_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `model_has_roles`
--

INSERT INTO `model_has_roles` (`role_id`, `model_type`, `model_id`) VALUES
(1, 'App\\Models\\User', 1),
(1, 'App\\Models\\User', 3),
(2, 'App\\Models\\User', 4),
(3, 'App\\Models\\User', 2);

-- --------------------------------------------------------

--
-- Table structure for table `page_settings`
--

CREATE TABLE `page_settings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `page` varchar(255) NOT NULL,
  `section` varchar(255) DEFAULT NULL,
  `key` varchar(255) NOT NULL,
  `value` text DEFAULT NULL,
  `type` varchar(255) NOT NULL DEFAULT 'text',
  `description` text DEFAULT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `parishioners`
--

CREATE TABLE `parishioners` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `first_name` varchar(255) NOT NULL,
  `middle_name` varchar(255) DEFAULT NULL,
  `last_name` varchar(255) NOT NULL,
  `email` varchar(255) DEFAULT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `phone` varchar(255) NOT NULL,
  `phone_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `date_of_birth` date DEFAULT NULL,
  `gender` enum('male','female','other') DEFAULT NULL,
  `address` text DEFAULT NULL,
  `occupation` varchar(255) DEFAULT NULL,
  `is_taga_langkaan` tinyint(1) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `archived_at` timestamp NULL DEFAULT NULL,
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `updated_by` bigint(20) UNSIGNED DEFAULT NULL,
  `archived_by` bigint(20) UNSIGNED DEFAULT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `parishioners`
--

INSERT INTO `parishioners` (`id`, `first_name`, `middle_name`, `last_name`, `email`, `email_verified_at`, `phone`, `phone_verified_at`, `password`, `date_of_birth`, `gender`, `address`, `occupation`, `is_taga_langkaan`, `is_active`, `archived_at`, `created_by`, `updated_by`, `archived_by`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Baker', NULL, 'Ramosx', 'walesoleme@mailinator.com', NULL, '+1 (343) 773-3045', NULL, '$2y$12$L/suZPzYs2OxPY2o75U2Q.GPd8wMuMOsk7oeeVoCQp0iKiFdjcAKe', '1987-04-29', NULL, 'Enim iusto beatae qu', NULL, 1, 1, NULL, NULL, NULL, NULL, NULL, '2025-09-23 18:59:19', '2025-10-10 05:00:35'),
(3, 'John Lester', NULL, 'Legaspi', 'johnlester.mychannelnow@gmail.com', NULL, '09664078081', NULL, '$2y$12$n.liHCg7iZziAspRaYuXFOtHpDug0aOcqscsNiE5nKmLE8EGtE8q6', NULL, NULL, '#15 Bogainvilla St. Minahan Malanday Marikina City\n#15 Bogainvilla St. Minahan Malanday Marikina City', 'Omnis eligendi culpa odio id qui ut enim mollit iusto magnam sit enim quod perferendis', 1, 1, NULL, NULL, NULL, NULL, NULL, '2025-10-11 10:52:05', '2025-10-11 11:08:43'),
(4, 'Lacy', NULL, 'Finley', 'tebud@mailinator.com', NULL, '+1 (592) 849-1049', NULL, '$2y$12$x47iQOEY1RuBZkmioqmjGOYX91RNufrrWtb4Qu7xW3.qVCSRK4x3y', '2024-04-28', NULL, 'Eum nisi deleniti sa', NULL, 1, 1, NULL, NULL, NULL, NULL, NULL, '2025-10-11 11:10:33', '2025-10-11 11:10:33'),
(5, 'Aretha', NULL, 'Velazquez', 'savay57961@fogdiver.com', NULL, '+1 (101) 813-4184', NULL, '$2y$12$2A/W9fyvRH7.iQMBvUvATuBTTn/RyeGBg/bBL48qTf53BTiGxkDOK', '1998-05-24', NULL, 'Excepteur hic deseru', NULL, 1, 1, NULL, NULL, NULL, NULL, NULL, '2025-10-23 18:01:28', '2025-10-23 18:01:28'),
(6, 'Molly', 'Walsh', 'Eichmann', 'ernest84@example.net', '2025-11-01 21:41:36', '341-754-9133', NULL, '$2y$12$b3OTguSDVvwXo.dFFle3OeMkE5l1YcMM6TigTM.V2q8EHDqNEffSC', '1984-08-09', 'female', '43312 Witting Spring Apt. 122\nWest Loy, IA 11686-9665', 'Electrical Power-Line Installer', 0, 1, NULL, NULL, NULL, NULL, NULL, '2025-11-01 21:41:36', '2025-11-01 21:41:36'),
(7, 'Monique', NULL, 'Gaylord', 'shayna84@example.net', '2025-11-01 21:42:10', '843-443-5214', NULL, '$2y$12$euHnmfjlQQexoxJoqKezT.NiutXuZkcDDnL8S1aXV5jBx3YaNlI/m', '1991-12-18', 'other', '5980 Watsica Place\nClayhaven, KS 58384', 'Plastic Molding Machine Operator', 1, 1, NULL, NULL, NULL, NULL, NULL, '2025-11-01 21:42:11', '2025-11-01 21:42:11');

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `password_reset_tokens`
--

INSERT INTO `password_reset_tokens` (`email`, `token`, `created_at`) VALUES
('savay57961@fogdiver.com', '$2y$12$EpXCqD9K6JDIpE8r/iiBtOkFV6BNTDmdmOQxuR/9FbBlk3Ma3Y9cC', '2025-10-23 18:07:11');

-- --------------------------------------------------------

--
-- Table structure for table `permissions`
--

CREATE TABLE `permissions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `guard_name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `permissions`
--

INSERT INTO `permissions` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES
(1, 'view_bookings', 'web', '2025-09-23 00:33:39', '2025-09-23 00:33:39'),
(2, 'create_bookings', 'web', '2025-09-23 00:33:39', '2025-09-23 00:33:39'),
(3, 'update_own_bookings', 'web', '2025-09-23 00:33:39', '2025-09-23 00:33:39'),
(4, 'cancel_own_bookings', 'web', '2025-09-23 00:33:39', '2025-09-23 00:33:39'),
(5, 'view_inventory', 'web', '2025-09-23 00:33:39', '2025-09-23 00:33:39'),
(6, 'view_mass_schedules', 'web', '2025-09-23 00:33:39', '2025-09-23 00:33:39'),
(7, 'view_church_info', 'web', '2025-09-23 00:33:39', '2025-09-23 00:33:39'),
(8, 'manage_bookings', 'web', '2025-09-23 00:33:39', '2025-09-23 00:33:39'),
(9, 'accept_bookings', 'web', '2025-09-23 00:33:39', '2025-09-23 00:33:39'),
(10, 'reject_bookings', 'web', '2025-09-23 00:33:39', '2025-09-23 00:33:39'),
(11, 'reschedule_bookings', 'web', '2025-09-23 00:33:39', '2025-09-23 00:33:39'),
(12, 'view_all_bookings', 'web', '2025-09-23 00:33:39', '2025-09-23 00:33:39'),
(13, 'manage_inventory', 'web', '2025-09-23 00:33:39', '2025-09-23 00:33:39'),
(14, 'update_inventory_stock', 'web', '2025-09-23 00:33:39', '2025-09-23 00:33:39'),
(15, 'view_inventory_reports', 'web', '2025-09-23 00:33:39', '2025-09-23 00:33:39'),
(16, 'record_payments', 'web', '2025-09-23 00:33:39', '2025-09-23 00:33:39'),
(17, 'generate_receipts', 'web', '2025-09-23 00:33:39', '2025-09-23 00:33:39'),
(18, 'manage_parishioners', 'web', '2025-09-23 00:33:39', '2025-09-23 00:33:39'),
(19, 'archive_parishioners', 'web', '2025-09-23 00:33:39', '2025-09-23 00:33:39'),
(20, 'restore_parishioners', 'web', '2025-09-23 00:33:39', '2025-09-23 00:33:39'),
(21, 'manage_church_info', 'web', '2025-09-23 00:33:39', '2025-09-23 00:33:39'),
(22, 'manage_mass_schedules', 'web', '2025-09-23 00:33:39', '2025-09-23 00:33:39'),
(23, 'manage_sacrament_configs', 'web', '2025-09-23 00:33:39', '2025-09-23 00:33:39'),
(24, 'view_financial_reports', 'web', '2025-09-23 00:33:39', '2025-09-23 00:33:39'),
(25, 'export_reports', 'web', '2025-09-23 00:33:39', '2025-09-23 00:33:39'),
(26, 'manage_roles', 'web', '2025-09-23 00:33:39', '2025-09-23 00:33:39'),
(27, 'full_system_access', 'web', '2025-09-23 00:33:39', '2025-09-23 00:33:39'),
(28, 'manage_system_settings', 'web', '2025-09-23 00:33:39', '2025-09-23 00:33:39'),
(29, 'manage_users', 'web', '2025-09-23 00:33:39', '2025-09-23 00:33:39'),
(30, 'view_audit_logs', 'web', '2025-09-23 00:33:39', '2025-09-23 00:33:39'),
(31, 'backup_system', 'web', '2025-09-23 00:33:39', '2025-09-23 00:33:39'),
(32, 'restore_system', 'web', '2025-09-23 00:33:39', '2025-09-23 00:33:39');

-- --------------------------------------------------------

--
-- Table structure for table `roles`
--

CREATE TABLE `roles` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `guard_name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `roles`
--

INSERT INTO `roles` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES
(1, 'super_admin', 'web', '2025-09-23 00:33:39', '2025-09-23 00:33:39'),
(2, 'admin', 'web', '2025-09-23 00:33:39', '2025-09-23 00:33:39'),
(3, 'staff', 'web', '2025-09-23 00:33:39', '2025-09-23 00:33:39'),
(4, 'parishioner', 'web', '2025-09-23 00:33:40', '2025-09-23 00:33:40');

-- --------------------------------------------------------

--
-- Table structure for table `role_has_permissions`
--

CREATE TABLE `role_has_permissions` (
  `permission_id` bigint(20) UNSIGNED NOT NULL,
  `role_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `role_has_permissions`
--

INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES
(1, 1),
(1, 2),
(1, 3),
(1, 4),
(2, 1),
(2, 2),
(2, 4),
(3, 1),
(3, 2),
(3, 4),
(4, 1),
(4, 2),
(4, 4),
(5, 1),
(5, 2),
(5, 3),
(5, 4),
(6, 1),
(6, 2),
(6, 3),
(6, 4),
(7, 1),
(7, 2),
(7, 3),
(7, 4),
(8, 1),
(8, 2),
(8, 3),
(9, 1),
(9, 2),
(9, 3),
(10, 1),
(10, 2),
(10, 3),
(11, 1),
(11, 2),
(11, 3),
(12, 1),
(12, 2),
(12, 3),
(13, 1),
(13, 2),
(13, 3),
(14, 1),
(14, 2),
(14, 3),
(15, 1),
(15, 2),
(15, 3),
(16, 1),
(16, 2),
(16, 3),
(17, 1),
(17, 2),
(17, 3),
(18, 1),
(18, 2),
(19, 1),
(19, 2),
(20, 1),
(20, 2),
(21, 1),
(21, 2),
(22, 1),
(22, 2),
(23, 1),
(23, 2),
(24, 1),
(24, 2),
(25, 1),
(25, 2),
(26, 1),
(26, 2),
(27, 1),
(28, 1),
(29, 1),
(30, 1),
(31, 1),
(32, 1);

-- --------------------------------------------------------

--
-- Table structure for table `sacrament_configs`
--

CREATE TABLE `sacrament_configs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `sacrament_type` varchar(255) NOT NULL,
  `display_name` varchar(255) NOT NULL,
  `pricing` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`pricing`)),
  `required_documents` longtext DEFAULT NULL,
  `description` text DEFAULT NULL,
  `booking_policies` text DEFAULT NULL,
  `available_times` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`available_times`)),
  `allowed_days` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`allowed_days`)),
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sacrament_configs`
--

INSERT INTO `sacrament_configs` (`id`, `sacrament_type`, `display_name`, `pricing`, `required_documents`, `description`, `booking_policies`, `available_times`, `allowed_days`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'binyag', 'Binyag (Baptism)', '{\"standard\":500,\"saturday\":500}', '<h4><strong>Required Documents</strong></h4><ul><li>Baptismal Certificate</li><li>1 pair of godparents (Ninong at Ninang)</li></ul>', 'Baptism is the first sacrament of initiation into the Catholic Church.', 'Advance booking recommended. Schedule at least 1 week in advance. Minimum 30 days notice for cancellation.', '[{\"time\":\"08:00\",\"label\":\"Morning Service\",\"is_available\":true},{\"time\":\"10:00\",\"label\":\"Late Morning Service\",\"is_available\":true},{\"time\":\"13:00\",\"label\":\"Afternoon Service\",\"is_available\":true},{\"time\":\"15:00\",\"label\":\"Late Afternoon Service\",\"is_available\":true}]', '[0,6]', 1, '2025-09-23 00:33:40', '2025-10-26 10:31:13'),
(2, 'first_communion', 'First Communion', '{\"standard\":0}', '<h4><strong>Required Documents</strong></h4><ul><li>Baptismal Certificate</li></ul>', 'First Holy Communion is a Catholic ceremony where children receive the Eucharist for the first time.', 'Schedule by church calendar. Contact the parish office for available dates.', '[{\"time\":\"09:00\",\"label\":\"Morning Service\",\"is_available\":true},{\"time\":\"11:00\",\"label\":\"Late Morning Service\",\"is_available\":true},{\"time\":\"14:00\",\"label\":\"Afternoon Service\",\"is_available\":true}]', '[0,1,2,3,4,5,6]', 1, '2025-09-23 00:33:40', '2025-10-26 10:31:13'),
(3, 'confirmation', 'Confirmation', '{\"standard\":200}', '<h4><strong>Required Documents</strong></h4><ul><li>Baptismal Certificate</li><li>First Communion Certificate</li></ul>', 'Confirmation is a sacrament that completes the process of initiation into the Catholic Church.', 'Confirmation schedule varies. Classes required before sacrament. Contact parish for enrollment.', '[{\"time\":\"09:00\",\"label\":\"Morning Service\",\"is_available\":true},{\"time\":\"11:00\",\"label\":\"Late Morning Service\",\"is_available\":true},{\"time\":\"14:00\",\"label\":\"Afternoon Service\",\"is_available\":true}]', '[0,1,2,3,4,5,6]', 1, '2025-09-23 00:33:40', '2025-10-26 10:31:13'),
(4, 'confession', 'Confession', '{\"standard\":0}', '', 'Confession is the sacrament of reconciliation with God.', 'Available for walk-in and by appointment. Please inquire at the rectory for confession times.', '[{\"time\":\"08:00\",\"label\":\"Morning Session\",\"is_available\":true},{\"time\":\"10:00\",\"label\":\"Late Morning Session\",\"is_available\":true},{\"time\":\"14:00\",\"label\":\"Afternoon Session\",\"is_available\":true},{\"time\":\"16:00\",\"label\":\"Evening Session\",\"is_available\":true}]', '[0,1,2,3,4,5,6]', 1, '2025-09-23 00:33:40', '2025-10-26 10:31:13'),
(5, 'wedding', 'Wedding', '{\"both_taga_langkaan\":3000,\"one_taga_langkaan\":4000,\"both_not_taga_langkaan\":5000}', '<h4><strong>Required Documents</strong></h4><ul><li>Baptismal Certificate</li><li>Confirmation Certificate</li><li>Birth Certificate</li><li>Cenomar (Certificate of No Marriage)</li><li>Marriage License</li><li>Wedding Sponsors List</li></ul>', 'Wedding is the sacrament of matrimony between two baptized persons.', 'Advance booking required: minimum 60 days (2 months) before desired date. Pre-marital counseling mandatory. Limited to 2 wedding slots per day. Cancellation requires 60 days advance notice.', '[\"morning\",\"afternoon\"]', '[0,6]', 1, '2025-09-23 00:33:40', '2025-10-26 10:31:13'),
(6, 'pagpapahid_ng_langis', 'Pagpapahid ng Langis', '1', '<p></p>', 'Anointing of the Sick is a sacrament for those who are seriously ill or dying.', 'Available on-call for hospital, home, or parish visits. Contact the rectory immediately when needed.', '[{\"time\":\"09:00\",\"label\":\"Morning Service\",\"is_available\":true},{\"time\":\"11:00\",\"label\":\"Late Morning Service\",\"is_available\":true},{\"time\":\"14:00\",\"label\":\"Afternoon Service\",\"is_available\":true},{\"time\":\"16:00\",\"label\":\"Evening Service\",\"is_available\":true}]', '[0,4]', 1, '2025-09-23 00:33:40', '2025-10-26 10:35:14'),
(12, 'car_blessing', 'Car Blessing', '1090', '<p></p>', NULL, 'Available by appointment. Vehicle registration required at time of blessing.', '[{\"time\":\"09:00\",\"label\":\"Morning\",\"is_available\":true},{\"time\":\"14:00\",\"label\":\"Afternoon\",\"is_available\":true}]', '[3,4,\"5\"]', 1, '2025-10-26 07:01:20', '2025-10-26 10:36:07'),
(13, 'house_blessing', 'House Blessing', '100', '<p>Bahay syempre</p>', 'House Blessing', NULL, '[{\"time\":\"10:30\",\"label\":\"Morning\",\"is_available\":true}]', '[\"0\",\"1\",\"2\"]', 1, '2025-10-31 00:25:37', '2025-10-31 00:33:08'),
(14, 'funeral', 'House Blessing', '100', '<p>Bahay syempre</p>', 'House Blessing', NULL, '[{\"time\":\"10:30\",\"label\":\"Morning\",\"is_available\":true}]', '[\"0\",\"1\",\"2\"]', 1, '2025-11-03 02:00:51', '2025-11-03 02:00:51');

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('99ptikFsYFUms1rB7RXFVR7iJPJW8TtrMFCUYrdu', 5, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoieEExUk04TVBCbVdQTmdlc25IQUpXVDJENmdGMGNOMm5TU1E4bmZaNCI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6Mzc6Imh0dHBzOi8vY2Fwc3RvbmUtY2h1cmNoLmRldi9kYXNoYm9hcmQiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX1zOjU4OiJsb2dpbl9wYXJpc2hpb25lcl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjtpOjU7fQ==', 1762300570);

-- --------------------------------------------------------

--
-- Table structure for table `settings`
--

CREATE TABLE `settings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `key` varchar(255) NOT NULL,
  `value` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`value`)),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `settings`
--

INSERT INTO `settings` (`id`, `key`, `value`, `created_at`, `updated_at`) VALUES
(1, 'general.app_name', '\"Saint Paul Parish Church\"', '2025-09-23 00:34:23', '2025-10-11 12:24:04'),
(2, 'general.app_url', '\"https:\\/\\/capstone-church.dev\\/\"', '2025-09-23 00:34:23', '2025-09-23 00:34:23'),
(3, 'general.app_description', '\"A comprehensive church management system\"', '2025-09-23 00:34:23', '2025-09-23 00:34:23'),
(4, 'general.maintenance_mode', 'false', '2025-09-23 00:34:23', '2025-09-23 00:34:23'),
(5, 'church.name', '\"Saint Paul Parish Church\"', '2025-09-23 00:34:23', '2025-10-11 12:24:04'),
(6, 'church.address', '\"123 Main Street, Langkaan, Dasmarinas, Cavite\"', '2025-09-23 00:34:23', '2025-09-23 00:34:23'),
(7, 'church.phone', '\"+63 46 123 4567\"', '2025-09-23 00:34:23', '2025-09-23 00:34:23'),
(8, 'church.email', '\"info@saintpaulparish.church\"', '2025-09-23 00:34:23', '2025-10-11 12:24:15'),
(9, 'church.priest', '\"Fr. John Doe\"', '2025-09-23 00:34:23', '2025-09-23 00:34:23'),
(10, 'church.mission', '\"To serve God and the community through faith, love, and service.\"', '2025-09-23 00:34:23', '2025-09-23 00:34:23'),
(11, 'sacraments.booking_advance_days', '7', '2025-09-23 00:34:23', '2025-09-23 00:34:23'),
(12, 'sacraments.max_booking_months', '12', '2025-09-23 00:34:23', '2025-09-23 00:34:23'),
(13, 'sacraments.require_payment', 'true', '2025-09-23 00:34:23', '2025-09-23 00:34:23'),
(14, 'sacraments.auto_approve_bookings', 'false', '2025-09-23 00:34:23', '2025-09-23 00:34:23'),
(15, 'sacraments.default_booking_fee', '500', '2025-09-23 00:34:23', '2025-09-23 00:34:23'),
(16, 'email.mail_from_address', '\"hello@example.com\"', '2025-09-23 00:34:23', '2025-09-23 00:34:23'),
(17, 'email.mail_from_name', '\"Laravel\"', '2025-09-23 00:34:23', '2025-09-23 00:34:23'),
(18, 'email.send_booking_confirmations', 'true', '2025-09-23 00:34:23', '2025-09-23 00:34:23'),
(19, 'email.send_booking_reminders', 'true', '2025-09-23 00:34:23', '2025-09-23 00:34:23'),
(20, 'email.reminder_days_before', '3', '2025-09-23 00:34:23', '2025-09-23 00:34:23'),
(21, 'appearance.theme_color', '\"amber\"', '2025-09-23 00:34:23', '2025-09-23 10:21:21'),
(22, 'appearance.dark_mode_enabled', 'false', '2025-09-23 00:34:23', '2025-09-23 10:21:21'),
(23, 'about.hero_title', '\"About Sayo\"', '2025-09-23 10:21:21', '2025-09-25 05:05:25'),
(24, 'about.hero_subtitle', '\"Discover our history, mission, and the vibrant faith community that makes Our Lady of Perpetual Help Parish a spiritual home for all.\"', '2025-09-23 10:21:21', '2025-09-23 10:21:21'),
(25, 'about.founded_year', '1985', '2025-09-23 10:21:21', '2025-09-23 10:21:21'),
(26, 'about.members_count', '1200', '2025-09-23 10:21:21', '2025-09-23 10:21:21'),
(27, 'about.years_of_service', '39', '2025-09-23 10:21:21', '2025-09-23 10:21:21'),
(28, 'about.story_title', '\"Our Story\"', '2025-09-23 10:21:21', '2025-09-23 10:21:21'),
(29, 'about.story_content', '\"Our Lady of Perpetual Help Parish was established in 1985 with a simple yet profound mission: to create a welcoming community where faith, hope, and love flourish. What began as a small gathering of faithful families has grown into a vibrant parish serving over 1,200 members.\"', '2025-09-23 10:21:21', '2025-09-23 10:21:21'),
(30, 'about.mission_title', '\"Our Mission\"', '2025-09-23 10:21:21', '2025-09-23 10:21:21'),
(31, 'about.mission_content', '\"To proclaim the Gospel of Jesus Christ through worship, education, and service, fostering a community where all people can experience God\'s love, grow in faith, and serve others with compassion and justice.\"', '2025-09-23 10:21:21', '2025-09-23 10:21:21'),
(32, 'about.vision_title', '\"Our Vision\"', '2025-09-23 10:21:21', '2025-09-23 10:21:21'),
(33, 'about.vision_content', '\"To be a beacon of hope and transformation in our community, where every person experiences the joy of belonging to God\'s family and is empowered to live out their faith through acts of love and service.\"', '2025-09-23 10:21:21', '2025-09-23 10:21:21'),
(34, 'contact.hero_title', '\"Contact Us\"', '2025-09-23 10:27:09', '2025-09-23 10:27:09'),
(35, 'contact.hero_subtitle', '\"We\'d love to hear from you. Get in touch with our parish community.\"', '2025-09-23 10:27:09', '2025-09-23 10:27:09'),
(36, 'contact.office_hours_weekday', '\"8:00 AM - 5:00 PM\"', '2025-09-23 10:27:09', '2025-09-23 10:27:09'),
(37, 'contact.office_hours_saturday', '\"8:00 AM - 12:00 PM\"', '2025-09-23 10:27:09', '2025-09-23 10:27:09'),
(38, 'contact.office_hours_sunday', '\"7:00 AM - 12:00 PM\"', '2025-09-23 10:27:09', '2025-09-23 10:27:09'),
(39, 'contact.emergency_title', '\"Emergency Contact\"', '2025-09-23 10:27:09', '2025-09-23 10:27:09'),
(40, 'contact.emergency_description', '\"For urgent pastoral care or emergencies outside office hours:\"', '2025-09-23 10:27:09', '2025-09-23 10:27:09'),
(41, 'contact.emergency_phone', '\"+63 917 123 4567\"', '2025-09-23 10:27:09', '2025-09-23 10:27:09'),
(42, 'contact.emergency_email', '\"emergency@saintpaulparish.ph\"', '2025-09-23 10:27:09', '2025-10-11 12:30:05'),
(43, 'contact.directions_title', '\"How to Find Us\"', '2025-09-23 10:27:09', '2025-09-23 10:27:09'),
(44, 'contact.directions_by_car', '\"From Manila: Take CAVITEX to Dasmari\\u00f1as Exit. Follow Aguinaldo Highway south for 5km. Turn right at Juanito R. Remulla Senior Rd. The church is 1km ahead on your left.\"', '2025-09-23 10:27:09', '2025-09-23 10:27:09'),
(45, 'contact.directions_public_transport', '\"Take a bus to Dasmari\\u00f1as from Baclaran or Lawton. Alight at Dasmari\\u00f1as Public Market. Take a jeepney or tricycle to Juanito R. Remulla Senior Rd. The church is a 5-minute walk from the road.\"', '2025-09-23 10:27:09', '2025-09-23 10:27:09'),
(46, 'contact.directions_landmarks', '\"Near De La Salle University Dasmari\\u00f1as, SM City Dasmari\\u00f1as, and Dasmari\\u00f1as City Hall. Look for the distinctive bell tower and large cross.\"', '2025-09-23 10:27:09', '2025-09-23 10:27:09'),
(47, 'contact.facebook_url', '\"https:\\/\\/facebook.com\\/saintpaulparish\"', '2025-09-23 10:27:09', '2025-10-11 12:30:05'),
(48, 'contact.youtube_url', '\"https:\\/\\/youtube.com\\/@saintpaulparish\"', '2025-09-23 10:27:09', '2025-10-11 12:30:05'),
(49, 'about.story_image_1', '\"about-images\\/01K5W34MH2R1ZP7VCHCCA5FG91.jpg\"', '2025-09-23 10:44:57', '2025-09-23 12:09:47'),
(50, 'about.story_image_2', '\"about-images\\/01K5W34MH7H1QBZDJXMYFXZXHD.webp\"', '2025-09-23 10:44:57', '2025-09-23 12:09:47'),
(51, 'about.priests_title', '\"Our Priests\"', '2025-09-23 10:44:57', '2025-09-23 10:44:57'),
(52, 'about.priests_subtitle', '\"Dedicated servants called to guide and support our parish community\"', '2025-09-23 10:44:57', '2025-09-23 10:44:57'),
(98, 'about.priests', '[]', '2025-09-23 12:02:07', '2025-09-23 12:02:07'),
(103, 'about.priests.0.name', '\"asdada\"', '2025-09-23 12:03:31', '2025-09-23 12:03:31'),
(104, 'about.priests.0.title', '\"Parish Priest\"', '2025-09-23 12:03:31', '2025-09-23 12:03:31'),
(105, 'about.priests.0.image', '\"priests\\/01K5W309ABH4NGGRY42F2G6T9T.jpg\"', '2025-09-23 12:03:31', '2025-09-23 12:07:25'),
(106, 'about.priests.0.bio', '\"Dedicated servants called to guide and support our parish community\"', '2025-09-23 12:03:31', '2025-09-23 12:03:31'),
(107, 'general.banner_image', '\"banners\\/01K8T7ZB1WFGM1VZSZEZRM6J3V.png\"', '2025-10-30 01:42:53', '2025-10-30 01:42:53'),
(108, 'regional.timezone', '\"Asia\\/Hong_Kong\"', '2025-10-30 01:42:53', '2025-10-30 01:42:53'),
(109, 'regional.date_format', '\"F j, Y\"', '2025-10-30 01:42:53', '2025-10-30 01:42:53'),
(110, 'regional.time_format', '\"g:i A\"', '2025-10-30 01:42:53', '2025-10-30 01:42:53'),
(111, 'regional.datetime_format', '\"F j, Y g:i A\"', '2025-10-30 01:42:53', '2025-10-30 01:42:53');

-- --------------------------------------------------------

--
-- Table structure for table `stock_movements`
--

CREATE TABLE `stock_movements` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `inventory_id` bigint(20) UNSIGNED NOT NULL,
  `type` enum('in','out','adjustment') NOT NULL,
  `quantity` int(11) NOT NULL,
  `old_stock` int(11) NOT NULL,
  `new_stock` int(11) NOT NULL,
  `unit_price` decimal(10,2) DEFAULT NULL,
  `total_amount` decimal(10,2) DEFAULT NULL,
  `reference_type` varchar(255) DEFAULT NULL,
  `reference_id` bigint(20) UNSIGNED DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `role` enum('SuperAdmin','Admin','Parishioner') NOT NULL DEFAULT 'Parishioner',
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `role`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'System Administrator', 'admin@ourladyofperpetualhelp.ph', 'SuperAdmin', '2025-09-23 00:33:40', '$2y$12$8PJERwNJ0Yj91fWO0vCFuOFpyM9sfW0kjH5OjbHjfxO8tdSk2Nip6', '5wrwws6ysg', '2025-09-23 00:33:40', '2025-09-23 00:33:40'),
(2, 'Parish Staff', 'staff@ourladyofperpetualhelp.ph', 'Parishioner', '2025-09-23 00:33:40', '$2y$12$8PJERwNJ0Yj91fWO0vCFuOFpyM9sfW0kjH5OjbHjfxO8tdSk2Nip6', 'gnjA02s5yi', '2025-09-23 00:33:40', '2025-09-23 00:33:40'),
(3, 'Arthur Mckee', 'baka@mailinator.com', 'Parishioner', NULL, '$2y$12$FYCZpURcQNC03bhwjZ9z/O/mR4Lo.QaUmC6JurVAosIlNi03Dsr7O', NULL, '2025-10-25 11:44:44', '2025-10-25 11:44:44'),
(4, 'Arthur Mckee', 'walesoleme@mailinator.com', 'Parishioner', NULL, '$2y$12$c/9QftOJUUi9zOkHOqwVF.R915G5p2UehnXC6rBFHgnjEItrIuBwO', NULL, '2025-10-25 11:45:35', '2025-10-25 11:45:35');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `announcements`
--
ALTER TABLE `announcements`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `bookings`
--
ALTER TABLE `bookings`
  ADD PRIMARY KEY (`id`),
  ADD KEY `bookings_processed_by_foreign` (`processed_by`),
  ADD KEY `bookings_created_by_foreign` (`created_by`),
  ADD KEY `bookings_updated_by_foreign` (`updated_by`),
  ADD KEY `bookings_archived_by_foreign` (`archived_by`),
  ADD KEY `bookings_parishioner_id_status_index` (`parishioner_id`,`status`),
  ADD KEY `bookings_sacrament_type_status_index` (`sacrament_type`,`status`),
  ADD KEY `bookings_requested_date_status_index` (`requested_date`,`status`),
  ADD KEY `bookings_payment_status_index` (`payment_status`),
  ADD KEY `bookings_archived_at_index` (`archived_at`),
  ADD KEY `bookings_cancellation_requested_by_foreign` (`cancellation_requested_by`),
  ADD KEY `bookings_cancellation_approved_by_foreign` (`cancellation_approved_by`),
  ADD KEY `bookings_sacrament_config_id_foreign` (`sacrament_config_id`);

--
-- Indexes for table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `church_info`
--
ALTER TABLE `church_info`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `contacts`
--
ALTER TABLE `contacts`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `events`
--
ALTER TABLE `events`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `galleries`
--
ALTER TABLE `galleries`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `inventory`
--
ALTER TABLE `inventory`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `inventory_sku_unique` (`sku`),
  ADD KEY `inventory_created_by_foreign` (`created_by`),
  ADD KEY `inventory_updated_by_foreign` (`updated_by`),
  ADD KEY `inventory_archived_by_foreign` (`archived_by`),
  ADD KEY `inventory_name_is_active_index` (`name`,`is_active`),
  ADD KEY `inventory_sku_is_active_index` (`sku`,`is_active`),
  ADD KEY `inventory_stock_index` (`stock`),
  ADD KEY `inventory_archived_at_index` (`archived_at`);

--
-- Indexes for table `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indexes for table `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `mass_schedules`
--
ALTER TABLE `mass_schedules`
  ADD PRIMARY KEY (`id`),
  ADD KEY `mass_schedules_day_of_week_is_active_index` (`day_of_week`,`is_active`);

--
-- Indexes for table `media`
--
ALTER TABLE `media`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `media_uuid_unique` (`uuid`),
  ADD KEY `media_model_type_model_id_index` (`model_type`,`model_id`),
  ADD KEY `media_order_column_index` (`order_column`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `model_has_permissions`
--
ALTER TABLE `model_has_permissions`
  ADD PRIMARY KEY (`permission_id`,`model_id`,`model_type`),
  ADD KEY `model_has_permissions_model_id_model_type_index` (`model_id`,`model_type`);

--
-- Indexes for table `model_has_roles`
--
ALTER TABLE `model_has_roles`
  ADD PRIMARY KEY (`role_id`,`model_id`,`model_type`),
  ADD KEY `model_has_roles_model_id_model_type_index` (`model_id`,`model_type`);

--
-- Indexes for table `page_settings`
--
ALTER TABLE `page_settings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `page_settings_page_unique` (`page`),
  ADD UNIQUE KEY `page_settings_page_section_key_unique` (`page`,`section`,`key`),
  ADD KEY `page_settings_page_is_active_index` (`page`,`is_active`);

--
-- Indexes for table `parishioners`
--
ALTER TABLE `parishioners`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `parishioners_email_unique` (`email`),
  ADD KEY `parishioners_created_by_foreign` (`created_by`),
  ADD KEY `parishioners_updated_by_foreign` (`updated_by`),
  ADD KEY `parishioners_archived_by_foreign` (`archived_by`),
  ADD KEY `parishioners_email_is_active_index` (`email`,`is_active`),
  ADD KEY `parishioners_phone_is_active_index` (`phone`,`is_active`),
  ADD KEY `parishioners_last_name_first_name_index` (`last_name`,`first_name`),
  ADD KEY `parishioners_is_taga_langkaan_index` (`is_taga_langkaan`),
  ADD KEY `parishioners_archived_at_index` (`archived_at`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `permissions`
--
ALTER TABLE `permissions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `permissions_name_guard_name_unique` (`name`,`guard_name`);

--
-- Indexes for table `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `roles_name_guard_name_unique` (`name`,`guard_name`);

--
-- Indexes for table `role_has_permissions`
--
ALTER TABLE `role_has_permissions`
  ADD PRIMARY KEY (`permission_id`,`role_id`),
  ADD KEY `role_has_permissions_role_id_foreign` (`role_id`);

--
-- Indexes for table `sacrament_configs`
--
ALTER TABLE `sacrament_configs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `sacrament_configs_sacrament_type_unique` (`sacrament_type`),
  ADD KEY `sacrament_configs_sacrament_type_index` (`sacrament_type`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `settings`
--
ALTER TABLE `settings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `settings_key_unique` (`key`);

--
-- Indexes for table `stock_movements`
--
ALTER TABLE `stock_movements`
  ADD PRIMARY KEY (`id`),
  ADD KEY `stock_movements_created_by_foreign` (`created_by`),
  ADD KEY `stock_movements_inventory_id_type_index` (`inventory_id`,`type`),
  ADD KEY `stock_movements_reference_type_reference_id_index` (`reference_type`,`reference_id`),
  ADD KEY `stock_movements_created_at_index` (`created_at`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `announcements`
--
ALTER TABLE `announcements`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `bookings`
--
ALTER TABLE `bookings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=46;

--
-- AUTO_INCREMENT for table `church_info`
--
ALTER TABLE `church_info`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `contacts`
--
ALTER TABLE `contacts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `events`
--
ALTER TABLE `events`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `galleries`
--
ALTER TABLE `galleries`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `inventory`
--
ALTER TABLE `inventory`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `mass_schedules`
--
ALTER TABLE `mass_schedules`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `media`
--
ALTER TABLE `media`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=33;

--
-- AUTO_INCREMENT for table `page_settings`
--
ALTER TABLE `page_settings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `parishioners`
--
ALTER TABLE `parishioners`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `permissions`
--
ALTER TABLE `permissions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=33;

--
-- AUTO_INCREMENT for table `roles`
--
ALTER TABLE `roles`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `sacrament_configs`
--
ALTER TABLE `sacrament_configs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `settings`
--
ALTER TABLE `settings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=112;

--
-- AUTO_INCREMENT for table `stock_movements`
--
ALTER TABLE `stock_movements`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `bookings`
--
ALTER TABLE `bookings`
  ADD CONSTRAINT `bookings_archived_by_foreign` FOREIGN KEY (`archived_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `bookings_cancellation_approved_by_foreign` FOREIGN KEY (`cancellation_approved_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `bookings_cancellation_requested_by_foreign` FOREIGN KEY (`cancellation_requested_by`) REFERENCES `parishioners` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `bookings_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `bookings_parishioner_id_foreign` FOREIGN KEY (`parishioner_id`) REFERENCES `parishioners` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `bookings_processed_by_foreign` FOREIGN KEY (`processed_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `bookings_sacrament_config_id_foreign` FOREIGN KEY (`sacrament_config_id`) REFERENCES `sacrament_configs` (`id`),
  ADD CONSTRAINT `bookings_updated_by_foreign` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `inventory`
--
ALTER TABLE `inventory`
  ADD CONSTRAINT `inventory_archived_by_foreign` FOREIGN KEY (`archived_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `inventory_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `inventory_updated_by_foreign` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `model_has_permissions`
--
ALTER TABLE `model_has_permissions`
  ADD CONSTRAINT `model_has_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `model_has_roles`
--
ALTER TABLE `model_has_roles`
  ADD CONSTRAINT `model_has_roles_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `parishioners`
--
ALTER TABLE `parishioners`
  ADD CONSTRAINT `parishioners_archived_by_foreign` FOREIGN KEY (`archived_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `parishioners_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `parishioners_updated_by_foreign` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `role_has_permissions`
--
ALTER TABLE `role_has_permissions`
  ADD CONSTRAINT `role_has_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `role_has_permissions_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `stock_movements`
--
ALTER TABLE `stock_movements`
  ADD CONSTRAINT `stock_movements_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `stock_movements_inventory_id_foreign` FOREIGN KEY (`inventory_id`) REFERENCES `inventory` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
