-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Jun 24, 2026 at 06:23 AM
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
-- Database: `bihar_repo_registration_system`
--

-- --------------------------------------------------------

--
-- Table structure for table `aadhaar_otps`
--

CREATE TABLE `aadhaar_otps` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `ref_id` varchar(255) NOT NULL,
  `aadhaar_number` text NOT NULL,
  `mobile_number` varchar(255) DEFAULT NULL,
  `otp` varchar(255) NOT NULL,
  `expires_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `academies`
--

CREATE TABLE `academies` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `logo` varchar(255) DEFAULT NULL,
  `state_id` bigint(20) UNSIGNED NOT NULL,
  `district` varchar(255) NOT NULL,
  `sports_list` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`sports_list`)),
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `unique_id` varchar(255) NOT NULL,
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `academies`
--

INSERT INTO `academies` (`id`, `name`, `phone`, `logo`, `state_id`, `district`, `sports_list`, `email`, `email_verified_at`, `password`, `unique_id`, `status`, `created_at`, `updated_at`) VALUES
(1, 'All India Chess Federation', '9898989898', 'uploads/academies/logos/R38IKclU325GAin86uo1V3qwC6nhWtBzPF60oKUp.jpg', 4, 'Arwal', '[\"football\",\"basketball\",\"volleyball\",\"hockey\",\"chess\",\"archery\"]', 'admin@biharsports.in', NULL, '$2y$12$LEK91wuv7tT2JcnDMOG.DuuZRdE8kxNNYWaCajHlg7vlSGsw4zJL2', 'ACA000001', 'active', '2025-12-07 12:56:16', '2026-01-21 11:46:41'),
(11, 'All India Chess Federation', '9507409899', NULL, 4, 'Aurangabad', '[\"football\"]', 'test@gmail.com', NULL, '$2y$12$tZVAv3VbUTBYoHt5MBVn7uWvLuyagxUL3b83dSKUQeNFpeGTaOuzG', 'ACA000011', 'active', '2025-12-10 00:52:09', '2025-12-10 00:52:09'),
(12, 'Bihar Sports Academy', '+919123456780', NULL, 4, 'Nalanda', '[\"football\",\"cricket\",\"volleyball\",\"hockey\"]', 'contact@biharsportsacademy.in', NULL, '$2y$12$JXrhotGJQMJT8g6sVWERAeHatywmGyHwE4/GNTxKbtvLsHKyOwFtC', 'ACD000001', 'active', '2026-01-14 07:04:30', '2026-01-15 06:20:39'),
(13, 'Patna Cricket Academy', '+919123456781', NULL, 1, 'Patna', '[\"cricket\"]', 'info@patnacricket.in', NULL, '$2y$12$FfGJcBApD21HtDniUyHXB.jbxQkf1SrpkfMCYIJUpwozw/.dT2hPy', 'ACD000002', 'active', '2026-01-14 07:04:31', '2026-01-14 07:04:31'),
(14, 'Gaya Football Academy', '+919123456782', NULL, 1, 'Gaya', '[\"football\"]', 'contact@gayafootball.in', NULL, '$2y$12$xkQBOXx9WLLNC5puHyLfauKZjGOQzjMSxtYtkTS4fCaKK3uKpXmk.', 'ACD000003', 'active', '2026-01-14 07:04:31', '2026-01-14 07:04:31'),
(15, 'Muzaffarpur Sports Center', '+919123456783', NULL, 4, 'Muzaffarpur', '[\"football\",\"basketball\",\"volleyball\",\"badminton\",\"hockey\",\"athletics\",\"table_tennis\"]', 'info@muzaffarpursports.in', NULL, '$2y$12$gNKw.k88k6IVDqcRFv.vSOPpLntvONal.dGdL7L8I2vJ2jzd6jxX.', 'ACD000004', 'active', '2026-01-14 07:04:32', '2026-01-14 09:19:50'),
(16, 'Bhagalpur Hockey Academy', '+919123456784', NULL, 1, 'Bhagalpur', '[\"hockey\"]', 'contact@bhagalpurhockey.in', NULL, '$2y$12$lnJk0CuUL4fvo233t99rNubMVcmyc2qxw4zeYUs1COq0B9ZLCoAni', 'ACD000005', 'active', '2026-01-14 07:04:32', '2026-01-14 07:04:32'),
(18, 'Academy Name', '9507409896', NULL, 4, 'Khagaria', '[\"football\",\"volleyball\"]', 'sandeep@gmail.com', NULL, '$2y$12$2Gc6UVZ3QFKr7ZGSg8UpQ.xZYtRhkACAIe2v8agzHMdOJPDM.IrQ.', 'ACA000017', 'active', '2026-01-20 12:00:14', '2026-01-23 05:41:20');

-- --------------------------------------------------------

--
-- Table structure for table `academy_athletes`
--

CREATE TABLE `academy_athletes` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `academy_id` bigint(20) UNSIGNED NOT NULL,
  `transferred_from_academy_id` bigint(20) UNSIGNED DEFAULT NULL,
  `unique_id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `discipline` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`discipline`)),
  `gender` enum('male','female','other') NOT NULL,
  `mobile` varchar(255) NOT NULL,
  `state_id` bigint(20) UNSIGNED NOT NULL,
  `doj` date NOT NULL,
  `period_upto` date NOT NULL,
  `academy_type` enum('residential','non-residential') NOT NULL,
  `location_category` enum('urban','rural','others') NOT NULL,
  `status` enum('active','inactive','suspended') NOT NULL DEFAULT 'active',
  `source` varchar(255) DEFAULT NULL COMMENT 'mashal or open_trial',
  `mashal_id` varchar(255) DEFAULT NULL,
  `transferred_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `academy_athletes`
--

INSERT INTO `academy_athletes` (`id`, `academy_id`, `transferred_from_academy_id`, `unique_id`, `name`, `discipline`, `gender`, `mobile`, `state_id`, `doj`, `period_upto`, `academy_type`, `location_category`, `status`, `source`, `mashal_id`, `transferred_at`, `created_at`, `updated_at`) VALUES
(3, 1, NULL, 'BSR2026000010', 'Sandeep Kumar Goswami', '[\"0\",\"2\"]', 'male', '+919507409896', 4, '2025-12-08', '2025-12-19', 'residential', 'urban', 'active', 'open_trial', NULL, NULL, '2025-12-08 03:46:01', '2026-01-16 07:58:33'),
(4, 1, NULL, 'ATH000003', 'Amit Kumar Yadav', '[\"0\",\"1\"]', 'male', '+91-9876543203', 10, '2026-01-15', '2026-01-21', 'residential', 'rural', 'active', NULL, NULL, NULL, '2026-01-16 07:02:24', '2026-01-16 07:36:01'),
(5, 1, NULL, 'BSR000008', 'Mohan Lal Sharma', '[\"1\",\"2\",\"3\"]', 'male', '+918798789879', 4, '2026-01-14', '2026-01-20', 'residential', 'rural', 'active', 'mashal', 'MSL000003', NULL, '2026-01-16 07:37:27', '2026-01-16 10:23:27'),
(6, 1, NULL, 'ATH000004', 'Sunita Devi', '[\"1\",\"2\"]', 'female', '+91-9876543204', 10, '2026-01-17', '2026-01-23', 'residential', 'urban', 'active', 'mashal', 'MSL000006', NULL, '2026-01-16 07:48:59', '2026-01-16 07:48:59');

-- --------------------------------------------------------

--
-- Table structure for table `academy_coaches`
--

CREATE TABLE `academy_coaches` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `academy_id` bigint(20) UNSIGNED NOT NULL,
  `transferred_from_academy_id` bigint(20) UNSIGNED DEFAULT NULL,
  `unique_id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `discipline` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`discipline`)),
  `gender` enum('male','female','other') NOT NULL,
  `mobile` varchar(255) NOT NULL,
  `state_id` bigint(20) UNSIGNED NOT NULL,
  `doj` date NOT NULL,
  `period_upto` date NOT NULL,
  `academy_type` enum('residential','non-residential') NOT NULL,
  `location_category` enum('urban','rural','others') NOT NULL,
  `status` enum('active','inactive','suspended') NOT NULL DEFAULT 'active',
  `transferred_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `academy_coaches`
--

INSERT INTO `academy_coaches` (`id`, `academy_id`, `transferred_from_academy_id`, `unique_id`, `name`, `discipline`, `gender`, `mobile`, `state_id`, `doj`, `period_upto`, `academy_type`, `location_category`, `status`, `transferred_at`, `created_at`, `updated_at`) VALUES
(1, 1, NULL, 'ATH000002', 'Priya Sharma', '[\"0\",\"1\",\"2\"]', 'female', '+91-9876543202', 10, '2026-01-16', '2026-01-23', 'residential', 'urban', 'active', NULL, '2026-01-16 11:15:01', '2026-01-16 11:15:01');

-- --------------------------------------------------------

--
-- Table structure for table `academy_scientists`
--

CREATE TABLE `academy_scientists` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `academy_id` bigint(20) UNSIGNED NOT NULL,
  `transferred_from_academy_id` bigint(20) UNSIGNED DEFAULT NULL,
  `unique_id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `discipline` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`discipline`)),
  `category` varchar(255) DEFAULT NULL,
  `gender` enum('male','female','other') NOT NULL,
  `mobile` varchar(255) NOT NULL,
  `state_id` bigint(20) UNSIGNED NOT NULL,
  `doj` date NOT NULL,
  `period_upto` date NOT NULL,
  `academy_type` enum('residential','non-residential') NOT NULL,
  `location_category` enum('urban','rural','others') NOT NULL,
  `status` enum('active','inactive','suspended') NOT NULL DEFAULT 'active',
  `transferred_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `academy_scientists`
--

INSERT INTO `academy_scientists` (`id`, `academy_id`, `transferred_from_academy_id`, `unique_id`, `name`, `discipline`, `category`, `gender`, `mobile`, `state_id`, `doj`, `period_upto`, `academy_type`, `location_category`, `status`, `transferred_at`, `created_at`, `updated_at`) VALUES
(1, 1, NULL, 'ATH000005', 'Vikash Kumar', '[\"0\",\"1\",\"2\",\"3\"]', 'Anthropometry', 'male', '+91-9876543205', 10, '2026-01-24', '2026-01-16', 'residential', 'urban', 'active', NULL, '2026-01-16 11:37:53', '2026-01-16 11:37:53');

-- --------------------------------------------------------

--
-- Table structure for table `athletes`
--

CREATE TABLE `athletes` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `state_admin_id` bigint(20) UNSIGNED DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `email_changed_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `password_changed_at` timestamp NULL DEFAULT NULL,
  `google_id` varchar(255) DEFAULT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `unique_id` varchar(255) DEFAULT NULL,
  `role` enum('athlete','state-admin','super-admin') NOT NULL DEFAULT 'athlete',
  `user_role` enum('athlete','coach','scientist','manager') DEFAULT 'athlete',
  `state_id` bigint(20) UNSIGNED DEFAULT NULL,
  `dob` date DEFAULT NULL,
  `father_name` varchar(255) DEFAULT NULL,
  `gender` enum('male','female','other') DEFAULT NULL,
  `blood_group` varchar(255) DEFAULT NULL,
  `bio` text DEFAULT NULL,
  `photo` varchar(255) DEFAULT NULL,
  `address` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`address`)),
  `documents` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`documents`)),
  `aadhaar_number` text DEFAULT NULL,
  `aadhaar_ref` varchar(255) DEFAULT NULL,
  `aadhaar_status` enum('pending','otp_generated','verified','failed','submitted_for_approval') NOT NULL DEFAULT 'pending',
  `aadhaar_data` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`aadhaar_data`)),
  `aadhaar_photo` text DEFAULT NULL,
  `final_submission_status` enum('pending','submitted','approved','rejected') NOT NULL DEFAULT 'pending',
  `submitted_for_approval_at` timestamp NULL DEFAULT NULL,
  `first_reminder_sent_at` timestamp NULL DEFAULT NULL,
  `second_reminder_sent_at` timestamp NULL DEFAULT NULL,
  `is_approved` tinyint(1) NOT NULL DEFAULT 0,
  `is_rejected` tinyint(1) NOT NULL DEFAULT 0,
  `approved_by` bigint(20) UNSIGNED DEFAULT NULL,
  `approved_at` timestamp NULL DEFAULT NULL,
  `rejected_at` timestamp NULL DEFAULT NULL,
  `status` enum('active','inactive','suspended') NOT NULL DEFAULT 'active',
  `is_suspended` tinyint(1) NOT NULL DEFAULT 0,
  `source` enum('manual','google','excel') NOT NULL DEFAULT 'manual',
  `imported_at` timestamp NULL DEFAULT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `height` decimal(5,2) DEFAULT NULL COMMENT 'Height in cm',
  `weight` decimal(5,2) DEFAULT NULL COMMENT 'Weight in kg',
  `education` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL COMMENT 'Education qualifications' CHECK (json_valid(`education`)),
  `medical_history` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL COMMENT 'Medical conditions and history' CHECK (json_valid(`medical_history`)),
  `kit_details` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL COMMENT 'Sports kit and equipment details' CHECK (json_valid(`kit_details`)),
  `bank_info` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL COMMENT 'Bank account details' CHECK (json_valid(`bank_info`)),
  `languages` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL COMMENT 'Known languages' CHECK (json_valid(`languages`)),
  `success_story` text DEFAULT NULL COMMENT 'Athlete success story',
  `achievements` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL COMMENT 'Sports achievements and awards' CHECK (json_valid(`achievements`)),
  `academy_id` bigint(20) UNSIGNED DEFAULT NULL,
  `coach_id` bigint(20) UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `athletes`
--

INSERT INTO `athletes` (`id`, `state_admin_id`, `name`, `email`, `email_verified_at`, `email_changed_at`, `password`, `password_changed_at`, `google_id`, `phone`, `unique_id`, `role`, `user_role`, `state_id`, `dob`, `father_name`, `gender`, `blood_group`, `bio`, `photo`, `address`, `documents`, `aadhaar_number`, `aadhaar_ref`, `aadhaar_status`, `aadhaar_data`, `aadhaar_photo`, `final_submission_status`, `submitted_for_approval_at`, `first_reminder_sent_at`, `second_reminder_sent_at`, `is_approved`, `is_rejected`, `approved_by`, `approved_at`, `rejected_at`, `status`, `is_suspended`, `source`, `imported_at`, `remember_token`, `created_at`, `updated_at`, `height`, `weight`, `education`, `medical_history`, `kit_details`, `bank_info`, `languages`, `success_story`, `achievements`, `academy_id`, `coach_id`) VALUES
(11, NULL, 'Rajesh Kumar Singh', 'rajesh.kumar@biharsports.in', '2026-01-13 03:37:46', NULL, '$2y$12$SjsjM4sGsotp3yGrn8tD2eJEnHrAyabXjHkxMxFH11mSwQdk0JSzG', NULL, NULL, '+91-9876543201', 'ATH000001', 'athlete', 'coach', 10, '1995-05-15', 'Ram Kumar Singh', 'male', 'B+', 'Professional cricket player from Bihar with 5 years of experience.', NULL, '{\"street\":\"Gandhi Maidan Road\",\"city\":\"Patna\",\"state\":\"Bihar\",\"pincode\":\"800001\",\"country\":\"India\"}', NULL, NULL, NULL, 'verified', NULL, NULL, 'pending', NULL, NULL, NULL, 1, 0, NULL, '2026-01-13 03:37:46', NULL, 'active', 0, 'manual', NULL, NULL, '2026-01-13 03:37:46', '2026-01-13 03:39:12', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(12, NULL, 'Priya Sharma', 'priya.sharma@biharsports.in', '2026-01-13 03:37:46', NULL, '$2y$12$0RWN3xdzAjHnuVjUSMDE../NbsH.zsgtQIprIN3wej4/nvs1.FTX6', NULL, NULL, '+91-9876543202', 'ATH000002', 'athlete', 'coach', 10, '1998-08-22', 'Suresh Sharma', 'female', 'A+', 'National level badminton player representing Bihar state.', NULL, '{\"street\":\"Boring Road\",\"city\":\"Patna\",\"state\":\"Bihar\",\"pincode\":\"800013\",\"country\":\"India\"}', NULL, NULL, NULL, 'verified', NULL, NULL, 'pending', NULL, NULL, NULL, 1, 0, NULL, '2026-01-13 03:37:46', NULL, 'active', 0, 'manual', NULL, NULL, '2026-01-13 03:37:46', '2026-01-13 03:39:18', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(13, NULL, 'Amit Kumar Yadav', 'amit.yadav@biharsports.in', '2026-01-13 03:37:46', NULL, '$2y$12$5QpETr0Dm6BYFWMb4sQxQ.RlimvEy4I.UJhxxJJgW9RUyPeTvfMjO', '2026-01-13 03:54:56', NULL, '+91-9876543203', 'ATH000003', 'athlete', 'athlete', 10, '1996-12-10', 'Vinod Kumar Yadav', 'male', 'O+', 'State champion in wrestling, representing Bihar in national competitions.', NULL, '{\"street\":\"Kankarbagh Colony\",\"city\":\"Patna\",\"state\":\"Bihar\",\"pincode\":\"800020\",\"country\":\"India\"}', NULL, NULL, NULL, 'verified', NULL, NULL, 'pending', NULL, NULL, NULL, 1, 0, NULL, '2026-01-13 03:37:46', NULL, 'active', 0, 'manual', NULL, NULL, '2026-01-13 03:37:46', '2026-01-23 05:28:30', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 12),
(14, NULL, 'Sunita Devi', 'sunita.devi@biharsports.in', '2026-01-13 03:37:46', NULL, '$2y$12$vM/dbl/Qpd0U3RqmiXeL5.NwlrcGviKoJFPu7C5CDjJxJGbOdq45G', '2026-01-21 09:31:24', NULL, '+919876543204', 'ATH000004', 'athlete', 'athlete', 10, '1997-03-18', 'Ramesh Prasad Singh', 'female', 'AB+', 'Long distance runner specializing in marathon events.', 'uploads/athletes/photos/D2fxPUCseNkrKlL0Def0Dngy4TJoEhk9hWrsrcod.jpg', '{\"street\":\"Danapur Cantonment\",\"city\":\"Danapur\",\"state\":\"Bihar\",\"pincode\":\"801503\",\"country\":\"India\"}', '[\"uploads\\/athletes\\/documents\\/ec5pmHU52v1LeOUrY8ngCN65dKdOdebSWO3fV34W.pdf\",\"uploads\\/athletes\\/documents\\/X58dQRzMHEO0yVapJfPMykpr4cbBbg3vDrwzjNx6.pdf\",\"uploads\\/athletes\\/documents\\/pe2w0NqmGmF31skS50yp8ioTt4b9bw8JmRPJBBRg.pdf\"]', NULL, NULL, 'verified', NULL, NULL, 'pending', NULL, NULL, NULL, 1, 0, NULL, '2026-01-13 03:37:46', NULL, 'active', 0, 'manual', NULL, NULL, '2026-01-13 03:37:46', '2026-01-22 07:51:59', 156.00, 58.00, '[{\"degree\":\"12th\",\"institution\":\"bssc\",\"year\":\"2012\"}]', NULL, '[{\"item\":\"Tshirt\",\"size\":\"M\",\"brand\":\"Nike\",\"notes\":\"Blue\"},{\"item\":\"Shoes\",\"size\":\"7\",\"brand\":\"Adidas\",\"notes\":\"Black\"}]', NULL, '[{\"name\":\"Hindi\",\"proficiency\":\"native\",\"can_read\":\"1\",\"can_write\":\"1\",\"can_speak\":\"1\"},{\"name\":\"English\",\"proficiency\":\"advanced\",\"can_read\":\"1\",\"can_write\":\"1\",\"can_speak\":\"1\"}]', 'Your Success Story', '[{\"title\":\"Silver\",\"event\":\"100m Sprint\",\"position\":\"1st\",\"year\":\"2024\"}]', 1, 17),
(15, NULL, 'Vikash Kumar', 'vikash.kumar@biharsports.in', '2026-01-13 03:37:46', NULL, '$2y$12$0VmZXfjEuOx713rtTopFw..RhQ4dUp7A8pMhkyRNKvtjycT6h96eq', NULL, NULL, '+91-9876543205', 'ATH000005', 'athlete', 'scientist', 10, '1999-07-25', 'Manoj Kumar', 'male', 'B-', 'Professional footballer playing as midfielder for Bihar state team.', NULL, '{\"street\":\"Rajendra Nagar\",\"city\":\"Patna\",\"state\":\"Bihar\",\"pincode\":\"800016\",\"country\":\"India\"}', NULL, NULL, NULL, 'verified', NULL, NULL, 'pending', NULL, NULL, NULL, 1, 0, NULL, '2026-01-13 03:37:46', NULL, 'active', 0, 'manual', NULL, NULL, '2026-01-13 03:37:46', '2026-01-16 11:36:53', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(17, NULL, 'Ramesh Pandey', 'ramesh.pandey@coach.in', NULL, NULL, '$2y$12$A9fVPzhdAER35vqO3jEK/.MMsqKkrbUOx867A.dCdDx2T3cYfgOrW', NULL, NULL, '+919988776655', NULL, 'athlete', 'coach', 1, NULL, NULL, 'male', NULL, 'Experienced cricket coach with 15 years of coaching experience. Specialized in batting techniques.', NULL, NULL, NULL, NULL, NULL, 'verified', NULL, NULL, 'pending', NULL, NULL, NULL, 1, 0, NULL, NULL, NULL, 'active', 0, 'manual', NULL, NULL, '2026-01-14 07:04:39', '2026-01-14 07:04:39', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL),
(21, NULL, 'Mohan Lal Sharma', 'mohan@gmail.com', '2026-01-15 05:27:53', NULL, '$2y$12$/nwSa9i6KMbtJMCa/N.Wrub/GBSQGzB1OxDyvGvKp.RDR.rcc9dQ.', '2026-01-19 12:17:23', NULL, '+918798789879', 'BSR000008', 'athlete', 'athlete', 4, '2008-02-15', 'Sohan Lal Sharma', 'male', 'B+', 'Testing Bio For mohan lal sharma', 'uploads/athletes/photos/HLTnWFcHqkazWx5BZePfqnGWXnltLOiR1Mj2dmnn.jpg', NULL, '[\"uploads\\/athletes\\/documents\\/H7b14pBNXvYkq3rcl5XAFopAxCWSq44c2FQxmzzo.pdf\"]', NULL, NULL, 'verified', NULL, NULL, 'pending', NULL, NULL, NULL, 1, 0, 1, '2026-01-15 05:28:45', NULL, 'active', 0, 'manual', NULL, NULL, '2026-01-15 05:27:53', '2026-01-22 07:30:43', 168.00, 62.00, '[{\"degree\":\"matric\",\"institution\":\"bssc\",\"year\":\"2010\"}]', NULL, '[{\"item\":\"Tshirt\",\"size\":\"M\",\"brand\":\"Nike\",\"notes\":\"Blue\"}]', NULL, '[{\"name\":\"english\",\"proficiency\":\"advanced\",\"can_read\":\"1\",\"can_write\":\"1\",\"can_speak\":\"1\"}]', 'Testing Success Story', '[{\"title\":\"Sports Achievements\",\"event\":null,\"position\":\"1st\",\"year\":\"2025\"}]', 1, 17),
(24, NULL, 'Sandeep Kumar Goswami', 'mesandeepk92@gmail.com', '2026-01-24 07:57:00', NULL, '$2y$12$KbIatcia69MhLz7ziJCd6eU2B8il0rdumKvR/nrIk9ZoevG/ziy06', NULL, '112821391280596894078', '+919898787678', 'BSR2026000024', 'athlete', 'athlete', 4, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '[\"uploads\\/athletes\\/documents\\/1769241634_0_Table Tennis Individual Entry Format.pdf\"]', 'eyJpdiI6InRHSVgyQkV3N1U2QTVaQTB1VnNlQWc9PSIsInZhbHVlIjoiRkdLSDViaTJlMEVOWEhjamJjTTRobWRBcktSbFdDQU1NbEw1aUYvVmxqYz0iLCJtYWMiOiI0ZGZhMDVmNzY1ZDI4N2FmMmNiZWQ3Njc3Mjk3YWFmZTE4Y2I5MWRhNWNmZjY0Y2U4MmQ5MzIwY2IxZjg1ZWE3IiwidGFnIjoiIn0=', '70109621', 'verified', '{\"name\":\"Sandeep Kumar Goswami\",\"dob\":\"15-05-1992\",\"gender\":\"M\",\"care_of\":\"S\\/O: Dular Chand Goswami\",\"address\":\"ward no 8, jatiyahi, Jokiyari, Raxaul, East Champaran, JakiYari, Bihar, India, 845305\",\"split_address\":{\"country\":\"India\",\"dist\":\"East Champaran\",\"house\":\"\",\"landmark\":\"ward no 8\",\"pincode\":\"845305\",\"po\":\"Jokiyari\",\"state\":\"Bihar\",\"street\":\"\",\"subdist\":\"Raxaul\",\"vtc\":\"JakiYari\",\"locality\":\"jatiyahi\",\"pc\":\"845305\"},\"year_of_birth\":\"1992\",\"aadhaar_number\":\"634672109886\"}', 'data:image/jpeg;base64,/9j/4AAQSkZJRgABAgAAAQABAAD/2wBDAAgGBgcGBQgHBwcJCQgKDBQNDAsLDBkSEw8UHRofHh0aHBwgJC4nICIsIxwcKDcpLDAxNDQ0Hyc5PTgyPC4zNDL/2wBDAQkJCQwLDBgNDRgyIRwhMjIyMjIyMjIyMjIyMjIyMjIyMjIyMjIyMjIyMjIyMjIyMjIyMjIyMjIyMjIyMjIyMjL/wAARCADIAKADASIAAhEBAxEB/8QAHwAAAQUBAQEBAQEAAAAAAAAAAAECAwQFBgcICQoL/8QAtRAAAgEDAwIEAwUFBAQAAAF9AQIDAAQRBRIhMUEGE1FhByJxFDKBkaEII0KxwRVS0fAkM2JyggkKFhcYGRolJicoKSo0NTY3ODk6Q0RFRkdISUpTVFVWV1hZWmNkZWZnaGlqc3R1dnd4eXqDhIWGh4iJipKTlJWWl5iZmqKjpKWmp6ipqrKztLW2t7i5usLDxMXGx8jJytLT1NXW19jZ2uHi4+Tl5ufo6erx8vP09fb3+Pn6/8QAHwEAAwEBAQEBAQEBAQAAAAAAAAECAwQFBgcICQoL/8QAtREAAgECBAQDBAcFBAQAAQJ3AAECAxEEBSExBhJBUQdhcRMiMoEIFEKRobHBCSMzUvAVYnLRChYkNOEl8RcYGRomJygpKjU2Nzg5OkNERUZHSElKU1RVVldYWVpjZGVmZ2hpanN0dXZ3eHl6goOEhYaHiImKkpOUlZaXmJmaoqOkpaanqKmqsrO0tba3uLm6wsPExcbHyMnK0tPU1dbX2Nna4uPk5ebn6Onq8vP09fb3+Pn6/9oADAMBAAIRAxEAPwDaI4qJxVgjiomWvEOArkUmPankUdBUlDMUYpaXFACYpMUp44qm+pW4Yr5igggYJx1oSbAu4pccGs1tZgS6EO4Y3AZPbIz0+vB+tLJrljFvMlzGuH2qM5z/AJwarlkI0wMGm9zVBdZspWAhmDANg/lmrBvYMkCVCQMnBHA9fpScX1ET0lME8ZcpuG8AEg/59qcjh1DL0IqQJk5Aqyo6VXQdKtJVIljttKBx0p2KMUyRAOaMUuKUUAQVG68VLTWHFM0KrCm45qZlpmKkYzFLjFO4Bqq93C0jxJMhdeGVTyD707XGc/rev/Yrt4IFLyAD5hyEPPX9a4G91eZ7kyZ24woA4xj/APVW9ra+XdXzu37wuDkDtgAfpxXKyiM53EZJyDXoUaaSuaxSI7nULyS4Nw0jKxO7IOOfWomu5XjVWLbuSTnrTnO7I68daZG0cjnIAVeCa35EWJHdzRtkSMMH1qcaxdlgTKeBgfSq7xqGGWBBPFKbOTIIAIPPBocELRmpa+J9QinWR5i7Z5Ld/r/Ku/8AC+szahD84G1T8xJxknPT6AdK8p8vackV3PhS9gsrHJkDO5xsjzu69Pfr+Fc1emuW6RnOKselxfSrka8ZxWXYyefyXHDEFevf/P6VsRADGK4UtTBi7aNvPGafijFMkZt5pQuDTqXrSAqBeKQipBQRntTNCu44zUR4qw64zUB6n2pDRlavdGOzlWKQpIy8MM5HrjHfGa86m12bSWa3jXCDtGQua6Lxheok/kiQ79p3bG+76A/zxXnE7u8hyS468iu6hSTjd9TWMdC3qGsTXhEh3h8YJJJyKzmDYDHkZ5FO82MQlSGBI7GoleRl2YLDoM11JKJol2F88J0z6AmqwmKhverAs5X5AIp/9mn1/ChzSLUWVPPYsCecDipPtkhG0MQO/NSvYccGoWsnWhTQco5pg6gD05PrVyzuHtcOMMO4YA/zqgkRUHJxVlHwmN2CeABxQ7Mho9K8I+I1nnS3eTZ6Bn4J/r/nivSYJNwzgD3zXzlb3ElrMrY2kHINeweCPEA1W2NtKf30Q5Pcjn8/xrhrUre8jmqQtqdpijFKKUVzGQ0A0YxTwOfajFAiqBS44pQKcB7UjUideKqTlUR3c4VVJPHatArkVj+IpDb6DeyDIIjxn68f1qkruwI8m1q7a9uJJXYbSfl+lc5MWzhFJBPGa1ryZFLb+g7Vf0HSP7VvBM8eIl59sdq9VWijtjG+hnaZoE90oklBCnnBrVOkRw8BRmuvkhjgTaigAelZVyAMgnp6VhNs6YxSMFrMLxtpv2ZT1GK0WXcelQPGQfu8VlcqxSNqg9KheyU1bf5OeKgacjtTTJaM+axGCMVSaHyWBAzitvzN/UVFNCJB05rSMmjKUUZDuRjDAgjkGtrwlqn9m+IbOdpBFGJAkjFuAhOCT64HP4Vj3kJiQkDvzUNtKCTuA6d61+NHPOPQ+nVHABpwGDXKeAfEL65o3k3GDc2m2Njnl1x8rfofxBrre+K82UeV2ZxNWdhMd6MU7FHSpJKwFKfpmlC4xTsUWNWJjjjmsHxdKIPDV22PvAL+ZrfIxXNeOD/xT7A9PMXjHWtIK8kOO6PFrmGS9v44FP8ArJAPpXq+m2UNjYJDGuABye5rz6wtM+KrVV+bc4Nd9rGoJp0HPLHgLXoSPRgtLjbhC5IBrMnt1xy+Ce1YN14kuGOEU5PQCqDatfSv8+FFRKm2aKpFG7Jb7W4P61G8PNMsnluCCWByM81eS0kknK449awcbaGimmZEgRHAbuapzXVvH1xXQaho7EIw+8eorNbw3cTyABFUY6mrjGL3ZnKT6GQ15E2duPwpqXRYgdq6FfBAZctMoPfYKo3Php7TBDl1z6c1XuLqZ2m+hnXMH2iEkdxWEiMjHA5Ga6iOA28wjLb0YcN7+hrO1OzEUrMoIVuc1VN62ImtDd+HGsSWHihIdw8m6Uxurdzglf1479a9zxmvmjR5mtdXtp0ba8UyMDnGCCDX0xFzEpx1APNYYlapnDWWtxKCM8U/HFIMGuYxIO1LijHGaGIxVWNBjtiuY8a4l8PuCBkODz2ro3OK5zxahfQpyDjGD+tVD4kVDc4LQED+K7THOyNiT9BXTHTU1i/kurlT5SkhFz2rnPDC7vE2Qc/6O4H5iumv5Jra1EMKksxG7HHHeu2pJp6HqU1dalaWLTrZyp8oEdu4qhLLpRfbhAfeMj+lVdbtjLpDMbho7zduFuiMqAemcYJ981jWiHSZvtEsct0JLfHlzKEKOcdOTkDHB4yD0HSojT6tjlPokaFzqVvZ3iRW4U57joK07jVWsPLfAKsueK5fR9Gur++8xvulsknsK2fEcaLKkachRjFTKKWxcdUaA1WO5KHdyx6VLc3ciMsVvGZZDwFXnP0A61xLJIuJImIIq1aXN0J1niuZUmX/AGulKMYic30Nm68TXWm3MltMqho+GCrnB9DzVtNaaa2SW6g2JKxVXK7RkcEd+eKx5bdr+W5nujIZZ0COwjU5wQc9sH5RzUjRzNYxWJkkNtCfkiGFX64HU+5qpRp8pKc76l26t4pk82LGRzwOorJ1eIGx3/3Tnir9vcGFfLkP51W1EiWynC9dpI/Ks4NxYqlmrnL7FyTjr29q+jPDepHVvDdhenG+SEbsZ+8OD156g18724MsStnjuTXtvw3Hl+E4/vf61ic+vHT2wBWuJjeNzzq2x1xPFJjAPrSbqVWB4z+FcRzFffgUxmqNn4qJpKo1sOkYHmsvVoPtOm3MZz88ZH6VeZskU1huUj1oKWh5V4YkEPiW3BYkSxugOPx/pXdShHnOcYAwK5+70ePTfF2kGH5UlaXaAOBhG/xFdTJbKkO5hya7JPmSaPSoO8Tnb21VmO4k/U1nHTEmO3AArTu8+Yec1GkioPcnrWV3c6eVGhZ2KW1ptiQAkYFc34hhY3P3e3WuqWb7PCk1yyhQAVTP6mkEVtemSaddy4+UA8USa6CS7nmhUwZY9O9T2uyYEqMMK27260Ga4e2eeKF+gLZC5+vSqo0j+zmEnmLJDKBhlOR9Qam76kcuuhJA/QED65qV/m+4D+NNEDD5gRg+lTIpAJzipZpYoPauzAsajnj2W0uf7h/lWlljncAaimTcrDHBGKE2mY1Focbp8LPCFBPXGK968PWX9kaLbWzACQIDJzn5sDP65ryvRbe1CwWzRlLmSVQWPYE4H869aMmePzrSvUvoefXjZItm4GetPWfms7PPNPDkHrXMc/KKWNJk96Sj64+taWLFzmlpmcnOMc07p/8ArpAYWqzJLq2nx+Wd8U5cNg8ZRh1/Gr8jBkxnNVdXKJcwOFJfkZxSCYbeWxn0reDtGx6GGXuGddxKWPUN6CqggwM81oTlWk4I56ntWZcXWCUj5J9Kajc6eaxU1BItRhWC+i3Ih4O4jiltZ4NOhFvaoFh5AQGoprWZ1Dv06gk1nML1ZT5MBkyeNpp8qsS5XEubkQSZMEEiryFkTOKqzavcXhSOTbHFH92OMYFWp9M1CX5niVf9luKqHS5l+V1x9KOVEuTNCzuxjaT+daseHGePpXNfZprf5sEgGtvTZjIu1uKzlHqXCd3Zk8qc8ACqrcE5q5KOSeetUZeWzj8RULcmrsQWYH9pJdSMq+U6qq7sYUHqa9RHT+dcHpmgte+XOqsAzks3bGcH8a70Y3Hr0qZu7ODENOwh5YfQ04ADAGKb1HOc0vvUnMO7UMODxwQRz9KBSmtbFDM9cdvSn8Adaj6HrxTxzSsBV1GBZbdm6MgyOK593KMB2rqHXzI2Qn7wxXK3Aw5BGGHGD2q4vQ7MLLdCSvmJ2BOCKyJL9YV+SNmOcDAzWorAxkGq8MaxfP1I9q2i11OqV76GXINRn3SNA20dNxptvdzwuC1vyvcNW29+SpTIGe9UglngmSQ59F5NO/YcUupSvNWvnBCRIB3y2f6Vmvqd2OTCGPsa6POn7Cm2Xf8A3sZqlNbQgkqM+5FDkyWk9jPh1Bp4issGz0yc1csflckdCag8hXfOOhq3brtf2rOTTQopp6ll8ncApx9apyrgZ59zV9sbT6d6qsjO4VBuZzhQOpNZIqotDsfDqbNCtlPox/Nia0znI+v9KhtIvs9nFCP4EC1KSah7nkS1YuKP4eKQHmkLALSEP3UZ96jDUua1KAn5xnrSqcnFNzSA9aQEua5/XLV4pDdIMxt9/A+6fX6H/PWtwGmXEsSQu8pGwDJB7imty6c3CV0ccsvoRSk5BA/KqSOLprma3AVVlIEfbHGP60R3WwncMfWtuRp2Z6dyZ4T1wMfWohndtRAW6dKDd+dkAAds9KswlI1IOMkZzT2FcgkS4jTIXGPaoDeuylHUAjjgVdNwXlw5ULg1XuEiGWbAOaHcSZRMp3ZHAqeFxnOapSOCfl456mlDMy4Xp3NQ4hzamg04TJB4960PDBtrrU5S7/voVDxpjrnIJ/D6dxXOu/QZqjb3k1prguYW2vFjZ6HjnOOxyQaI076E1m5Rsj2It70hP8qqWN/DqFstxbvuQ8EHggjqD6Gp93PPTHFc7VtDzLWJM5GRTcAZz0FIGwPrS5x1+tFgGBzSh+P6VBu/QUgJJz3rRFWLG8AfhTfM9O9VrieC2iMk8qRoByztgVlWXijSr83AiuRGIGwxl+UEHoQT1B/P2os2NQk1dI3fN2kgmuX17WTJE6R5EKsFLY6k9/5fnVi+1eKa2zbOxjPV8YDD0Gef/wBVYMm2SzeFvvSgsM+v+RXXQpfaZ10aPL70lqQ6FkTXkZPOE4z7tVyeLfn19R1Fczpd89vrIR26rtOe+K67Ak+Yd+9TVdpHTFcyMWfzomznvnI709LiduAeSODmr80OBk8iqht1yTyp9aXNclwaHOtxJlu/Q4qOSOXfmWQlcVYgUE43Zps+Bldo+tFxcpS2gsAAAvc0FhjCjn1FI+SwAqxFFgbjUSkOMSswCrknnrWLbP59xJJ0Xd19a1dVnW3s5ZM4wDj61kWAJSFTjp0H8zWtBXbYqmmhv6fqVzpF6s9uC8bj95GfusPT2Poe2fQkHvdP1mx1JUFvcJ5rAkwsQHHrx7evSvPnZo8KO4qndxniSMlZVIZWDYII54/Gqq0FLVbnPOmpHroP0pScmvMNF8e3dnF5N6hvU4CyF8SL9Tj5vx5962bzx/B+4Nhbs5LnzUn+U7R6YJ5Pr2x0rkdORj7Cd7I1bzxRo9iD5l7G7Afdj+b+XFctqXxGdw0Wl2+H7Oy7j+XT+dcpHpERYNPM7+3rVsCG2Q7EVF9q2UYrzPSp4JLVr7yteX2tazIDezvt/wBrAA/AYFS2Fost2lnb/wC9LIecDvVG5vnc4Xp6V0mkQfYdNSRuJrr53PXC/wAI/Ln8a2hG7szT3aatE32CGzCRqAq4UD2qtehWQRnggDafQ1YhH7gD1qpqJ3K7ocPEp3DPXArqRlLucZNNs1JbkcAOc89jXc6fc74Vyc8Vwk6Bhll/MV0Xhy4LwCNj80Zx9R2rjrxvqRQlrY6rCsuDVaS2BHy9anj5XrUqjLdK5Oax0tXM5I3Q8ceoxQ9uZPmOPp6VsrbowO4Uj2yqCRj8KftCOQwRAFfipHUhcA1bMBLk4z+FUdVvIdPtzLIcYHAzyaV22VZI5fxLcruS1Ujj5n/oKfoUZkTzGGAOlc/PcPe3UkrfxHJrsNLgMdkrEAAKAOPavQowsrHJKXNIfOcvkdqjfHlksWyOmKkIBlPtVC/uDnaDxWr01EzL1SFUkE8YO1jzn1rPzvbIOGHIINbQjE8LRsPlYdcdDWNFGwkZW4KnBrCS6lwd9DeHWql8T5fSiiskepL4SHStO+2XirJkIPmb6DvXV6gSNhAx2H0oorop7NnFUVrI1LYhoE3HjHOKzdYbZHNg43D7wPJ9qKK2WxjU2Oa2Bo+q5x9CfamWl2dOvklJIib5W9qKKymk0c8G1LQ7ywnEyA5ByO1aCL81FFeVLRnorYuKmDjNSvGNpzRRUJjMnVL63023MkzBeOBmvLNW1ObU7xmdiQT8q+goorsw8VuYVm7WH2VmWZUx8zMFGfU1206NEsdssewL1PqKKK9CGxzRKEw2sSOnrWTKDLIMdc80UVM9ymTgeUgAAz71n3ODeb9uCy8+5FFFZyKp/Ef/2Q==', 'submitted', '2026-01-24 08:00:39', NULL, NULL, 1, 0, 1, '2026-01-24 08:01:41', NULL, 'active', 0, 'google', NULL, NULL, '2026-01-24 07:57:01', '2026-01-24 08:01:41', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(27, NULL, 'sandeep', 'mesandeepk030696@gmail.com', '2026-01-24 12:21:43', NULL, '$2y$12$RrE7YCaDLT4l9Fd232u15.sJV4yZbLyDDVyPBtV1emLUynQUkZI7u', NULL, '110396061125933085165', NULL, NULL, 'athlete', 'athlete', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'pending', NULL, NULL, 'pending', NULL, NULL, NULL, 0, 0, NULL, NULL, NULL, 'active', 0, 'google', NULL, NULL, '2026-01-24 12:21:43', '2026-01-24 12:21:43', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `athlete_logs`
--

CREATE TABLE `athlete_logs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `action` varchar(255) NOT NULL,
  `entity_type` varchar(255) NOT NULL DEFAULT 'athlete',
  `entity_id` bigint(20) UNSIGNED DEFAULT NULL,
  `entity_name` varchar(255) DEFAULT NULL,
  `target_entity` varchar(255) DEFAULT NULL,
  `target_id` bigint(20) UNSIGNED DEFAULT NULL,
  `description` text DEFAULT NULL,
  `reason` text DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'completed',
  `details` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`details`)),
  `old_values` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`old_values`)),
  `new_values` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`new_values`)),
  `ip_address` varchar(255) DEFAULT NULL,
  `user_agent` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `athlete_logs`
--

INSERT INTO `athlete_logs` (`id`, `user_id`, `action`, `entity_type`, `entity_id`, `entity_name`, `target_entity`, `target_id`, `description`, `reason`, `status`, `details`, `old_values`, `new_values`, `ip_address`, `user_agent`, `created_at`, `updated_at`) VALUES
(1, 2, 'verify_kyc', 'athlete', NULL, NULL, 'athlete', 2, 'Completed KYC verification', NULL, 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-12-08 01:15:44', '2025-12-08 01:15:44'),
(2, 2, 'save_state_documents', 'athlete', NULL, NULL, 'athlete', 2, 'Saved state selection and documents', NULL, 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-12-08 01:20:19', '2025-12-08 01:20:19'),
(3, 2, 'submit_for_approval', 'athlete', NULL, NULL, 'athlete', 2, 'Submitted registration for admin approval', NULL, 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-12-08 01:20:36', '2025-12-08 01:20:36'),
(4, 2, 'logout', 'athlete', NULL, NULL, NULL, NULL, 'Athlete logged out successfully', NULL, 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-12-08 01:26:09', '2025-12-08 01:26:09'),
(5, 2, 'login', 'athlete', NULL, NULL, NULL, NULL, 'Athlete logged in successfully', NULL, 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-12-12 05:18:01', '2025-12-12 05:18:01'),
(6, 2, 'logout', 'athlete', NULL, NULL, NULL, NULL, 'Athlete logged out successfully', NULL, 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-12-12 05:18:10', '2025-12-12 05:18:10'),
(7, 9, 'verify_kyc', 'athlete', NULL, NULL, 'athlete', 9, 'Completed KYC verification', NULL, 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-12-23 00:05:26', '2025-12-23 00:05:26'),
(8, 9, 'save_state_documents', 'athlete', NULL, NULL, 'athlete', 9, 'Saved state selection and documents', NULL, 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-12-23 00:05:56', '2025-12-23 00:05:56'),
(9, 9, 'submit_for_approval', 'athlete', NULL, NULL, 'athlete', 9, 'Submitted registration for admin approval', NULL, 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-12-23 00:06:06', '2025-12-23 00:06:06'),
(10, 9, 'send_first_reminder', 'athlete', NULL, NULL, 'athlete', 9, 'Sent first approval reminder', NULL, 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-12-23 00:16:09', '2025-12-23 00:16:09'),
(11, 10, 'verify_kyc', 'athlete', NULL, NULL, 'athlete', 10, 'Completed KYC verification', NULL, 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-12-23 00:18:27', '2025-12-23 00:18:27'),
(12, 10, 'login', 'athlete', NULL, NULL, NULL, NULL, 'Athlete logged in successfully', NULL, 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-13 00:43:31', '2026-01-13 00:43:31'),
(13, 10, 'logout', 'athlete', NULL, NULL, NULL, NULL, 'Athlete logged out successfully', NULL, 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-13 03:38:45', '2026-01-13 03:38:45'),
(14, 10, 'login', 'athlete', NULL, NULL, NULL, NULL, 'Athlete logged in successfully', NULL, 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-13 03:41:05', '2026-01-13 03:41:05'),
(15, 10, 'logout', 'athlete', NULL, NULL, NULL, NULL, 'Athlete logged out successfully', NULL, 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-13 03:54:02', '2026-01-13 03:54:02'),
(16, 13, 'login', 'athlete', NULL, NULL, NULL, NULL, 'Athlete logged in successfully', NULL, 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-13 03:54:41', '2026-01-13 03:54:41'),
(17, 13, 'profile_update_request', 'athlete', NULL, NULL, 'athlete', 13, 'Submitted new profile update request with 1 field(s)', NULL, 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-13 04:17:12', '2026-01-13 04:17:12'),
(18, 13, 'logout', 'athlete', NULL, NULL, NULL, NULL, 'Athlete logged out successfully', NULL, 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-13 06:05:20', '2026-01-13 06:05:20'),
(19, 10, 'login', 'athlete', NULL, NULL, NULL, NULL, 'Athlete logged in successfully', NULL, 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-13 06:05:28', '2026-01-13 06:05:28'),
(20, 10, 'profile_update_request', 'athlete', NULL, NULL, 'athlete', 10, 'Submitted new profile update request with 10 field(s)', NULL, 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Linux; Android 8.0.0; SM-G955U Build/R16NW) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Mobile Safari/537.36', '2026-01-14 00:06:24', '2026-01-14 00:06:24'),
(21, 10, 'logout', 'athlete', NULL, NULL, NULL, NULL, 'Athlete logged out successfully', NULL, 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-14 00:07:24', '2026-01-14 00:07:24'),
(22, 10, 'login', 'athlete', NULL, NULL, NULL, NULL, 'Athlete logged in successfully', NULL, 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-14 00:26:52', '2026-01-14 00:26:52'),
(23, 10, 'login', 'athlete', NULL, NULL, NULL, NULL, 'Athlete logged in successfully', NULL, 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-14 00:29:17', '2026-01-14 00:29:17'),
(24, 10, 'profile_update_request', 'athlete', NULL, NULL, 'athlete', 10, 'Submitted new profile update request with 2 field(s)', NULL, 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-14 00:42:39', '2026-01-14 00:42:39'),
(25, 10, 'logout', 'athlete', NULL, NULL, NULL, NULL, 'Athlete logged out successfully', NULL, 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-14 00:52:52', '2026-01-14 00:52:52'),
(26, 10, 'login', 'athlete', NULL, NULL, NULL, NULL, 'Athlete logged in successfully', NULL, 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-14 00:55:26', '2026-01-14 00:55:26'),
(27, 13, 'login', 'athlete', NULL, NULL, NULL, NULL, 'Athlete logged in successfully', NULL, 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-14 09:39:35', '2026-01-14 09:39:35'),
(28, 13, 'logout', 'athlete', NULL, NULL, NULL, NULL, 'Athlete logged out successfully', NULL, 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-14 09:41:37', '2026-01-14 09:41:37'),
(29, 10, 'login', 'athlete', NULL, NULL, NULL, NULL, 'Athlete logged in successfully', NULL, 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-14 09:41:47', '2026-01-14 09:41:47'),
(30, 10, 'logout', 'athlete', NULL, NULL, NULL, NULL, 'Athlete logged out successfully', NULL, 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-14 11:31:34', '2026-01-14 11:31:34'),
(31, 10, 'login', 'athlete', NULL, NULL, NULL, NULL, 'Athlete logged in successfully', NULL, 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-15 05:09:59', '2026-01-15 05:09:59'),
(32, 10, 'logout', 'athlete', NULL, NULL, NULL, NULL, 'Athlete logged out successfully', NULL, 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-15 05:14:27', '2026-01-15 05:14:27'),
(33, 10, 'login', 'athlete', NULL, NULL, NULL, NULL, 'Athlete logged in successfully', NULL, 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-15 05:20:54', '2026-01-15 05:20:54'),
(34, 10, 'logout', 'athlete', NULL, NULL, NULL, NULL, 'Athlete logged out successfully', NULL, 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-15 05:22:33', '2026-01-15 05:22:33'),
(35, 10, 'login', 'athlete', NULL, NULL, NULL, NULL, 'Athlete logged in successfully', NULL, 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-15 06:27:08', '2026-01-15 06:27:08'),
(36, 10, 'profile_update_request', 'athlete', NULL, NULL, 'athlete', 10, 'Updated existing profile update request with 4 field(s)', NULL, 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-15 06:30:19', '2026-01-15 06:30:19'),
(37, 10, 'logout', 'athlete', NULL, NULL, NULL, NULL, 'Athlete logged out successfully', NULL, 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-15 06:31:26', '2026-01-15 06:31:26'),
(38, 10, 'login', 'athlete', NULL, NULL, NULL, NULL, 'Athlete logged in successfully', NULL, 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-15 06:32:34', '2026-01-15 06:32:34'),
(39, 10, 'logout', 'athlete', NULL, NULL, NULL, NULL, 'Athlete logged out successfully', NULL, 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-15 06:33:22', '2026-01-15 06:33:22'),
(40, 10, 'login', 'athlete', NULL, NULL, NULL, NULL, 'Athlete logged in successfully', NULL, 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-16 05:06:14', '2026-01-16 05:06:14'),
(41, 10, 'login', 'athlete', NULL, NULL, NULL, NULL, 'Athlete logged in successfully', NULL, 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-16 05:14:21', '2026-01-16 05:14:21'),
(42, 10, 'logout', 'athlete', NULL, NULL, NULL, NULL, 'Athlete logged out successfully', NULL, 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-16 05:21:21', '2026-01-16 05:21:21'),
(43, 10, 'login', 'athlete', NULL, NULL, NULL, NULL, 'Athlete logged in successfully', NULL, 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-16 05:48:10', '2026-01-16 05:48:10'),
(44, 10, 'profile_update_request', 'athlete', NULL, NULL, 'athlete', 10, 'Submitted new profile update request with 1 field(s)', NULL, 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-16 08:47:01', '2026-01-16 08:47:01'),
(45, 10, 'logout', 'athlete', NULL, NULL, NULL, NULL, 'Athlete logged out successfully', NULL, 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-16 08:47:23', '2026-01-16 08:47:23'),
(46, 10, 'login', 'athlete', NULL, NULL, NULL, NULL, 'Athlete logged in successfully', NULL, 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-16 08:48:55', '2026-01-16 08:48:55'),
(47, 10, 'profile_update_request', 'athlete', NULL, NULL, 'athlete', 10, 'Submitted new profile update request with 3 field(s)', NULL, 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-16 08:53:10', '2026-01-16 08:53:10'),
(48, 10, 'logout', 'athlete', NULL, NULL, NULL, NULL, 'Athlete logged out successfully', NULL, 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-16 08:53:21', '2026-01-16 08:53:21'),
(49, 10, 'login', 'athlete', NULL, NULL, NULL, NULL, 'Athlete logged in successfully', NULL, 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-16 08:54:30', '2026-01-16 08:54:30'),
(50, 10, 'logout', 'athlete', NULL, NULL, NULL, NULL, 'Athlete logged out successfully', NULL, 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-16 10:19:56', '2026-01-16 10:19:56'),
(51, 10, 'login', 'athlete', NULL, NULL, NULL, NULL, 'Athlete logged in successfully', NULL, 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-16 10:32:57', '2026-01-16 10:32:57'),
(52, 10, 'profile_update_request', 'athlete', NULL, NULL, 'athlete', 10, 'Submitted new profile update request with 1 field(s)', NULL, 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-16 10:46:12', '2026-01-16 10:46:12'),
(53, 10, 'login', 'athlete', NULL, NULL, NULL, NULL, 'Athlete logged in successfully', NULL, 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-19 04:21:16', '2026-01-19 04:21:16'),
(54, 10, 'logout', 'athlete', NULL, NULL, NULL, NULL, 'Athlete logged out successfully', NULL, 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-19 04:23:02', '2026-01-19 04:23:02'),
(55, 10, 'login', 'athlete', NULL, NULL, NULL, NULL, 'Athlete logged in successfully', NULL, 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-19 04:26:45', '2026-01-19 04:26:45'),
(56, 10, 'logout', 'athlete', NULL, NULL, NULL, NULL, 'Athlete logged out successfully', NULL, 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-19 05:13:04', '2026-01-19 05:13:04'),
(57, 10, 'login', 'athlete', NULL, NULL, NULL, NULL, 'Athlete logged in successfully', NULL, 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-19 07:43:16', '2026-01-19 07:43:16'),
(58, 10, 'profile_update_request', 'athlete', NULL, NULL, 'athlete', 10, 'Submitted new profile update request with 2 field(s)', NULL, 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-19 07:49:39', '2026-01-19 07:49:39'),
(59, 10, 'profile_update_request', 'athlete', NULL, NULL, 'athlete', 10, 'Submitted new profile update request with 2 field(s)', NULL, 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-19 11:34:07', '2026-01-19 11:34:07'),
(60, 10, 'logout', 'athlete', NULL, NULL, NULL, NULL, 'Athlete logged out successfully', NULL, 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-19 11:55:03', '2026-01-19 11:55:03'),
(61, 10, 'login', 'athlete', NULL, NULL, NULL, NULL, 'Athlete logged in successfully', NULL, 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-19 11:55:15', '2026-01-19 11:55:15'),
(62, 10, 'profile_update_request', 'athlete', NULL, NULL, 'athlete', 10, 'Updated existing profile update request with 1 field(s)', NULL, 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-19 12:03:38', '2026-01-19 12:03:38'),
(63, 10, 'profile_update_request', 'athlete', NULL, NULL, 'athlete', 10, 'Updated existing profile update request with 1 field(s)', NULL, 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-19 12:04:07', '2026-01-19 12:04:07'),
(64, 10, 'profile_update_request', 'athlete', NULL, NULL, 'athlete', 10, 'Updated existing profile update request with 1 field(s)', NULL, 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-19 12:04:20', '2026-01-19 12:04:20'),
(65, 10, 'profile_update_request', 'athlete', NULL, NULL, 'athlete', 10, 'Updated existing profile update request with 1 field(s)', NULL, 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-19 12:04:35', '2026-01-19 12:04:35'),
(66, 10, 'profile_update_request', 'athlete', NULL, NULL, 'athlete', 10, 'Updated existing profile update request with 1 field(s)', NULL, 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-19 12:04:52', '2026-01-19 12:04:52'),
(67, 10, 'profile_update_request', 'athlete', NULL, NULL, 'athlete', 10, 'Updated existing profile update request with 2 field(s)', NULL, 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-19 12:08:33', '2026-01-19 12:08:33'),
(68, 10, 'profile_update_request', 'athlete', NULL, NULL, 'athlete', 10, 'Updated existing profile update request with 2 field(s)', NULL, 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-19 12:08:51', '2026-01-19 12:08:51'),
(69, 10, 'logout', 'athlete', NULL, NULL, NULL, NULL, 'Athlete logged out successfully', NULL, 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-19 12:14:54', '2026-01-19 12:14:54'),
(70, 10, 'login', 'athlete', NULL, NULL, NULL, NULL, 'Athlete logged in successfully', NULL, 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-19 12:15:04', '2026-01-19 12:15:04'),
(71, 21, 'login', 'athlete', NULL, NULL, NULL, NULL, 'Athlete logged in successfully', NULL, 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-19 12:17:04', '2026-01-19 12:17:04'),
(72, 22, 'logout', 'athlete', NULL, NULL, NULL, NULL, 'Athlete logged out successfully', NULL, 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-20 12:13:43', '2026-01-20 12:13:43'),
(73, 23, 'logout', 'athlete', NULL, NULL, NULL, NULL, 'Athlete logged out successfully', NULL, 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-20 12:25:55', '2026-01-20 12:25:55'),
(74, 23, 'login', 'athlete', NULL, NULL, NULL, NULL, 'Athlete logged in successfully', NULL, 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-21 05:46:18', '2026-01-21 05:46:18'),
(75, 23, 'profile_update_request', 'athlete', NULL, NULL, 'athlete', 23, 'Submitted new profile update request with 4 field(s)', NULL, 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-21 05:50:13', '2026-01-21 05:50:13'),
(76, 23, 'logout', 'athlete', NULL, NULL, NULL, NULL, 'Athlete logged out successfully', NULL, 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-21 05:50:32', '2026-01-21 05:50:32'),
(77, 23, 'login', 'athlete', NULL, NULL, NULL, NULL, 'Athlete logged in successfully', NULL, 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-21 05:52:06', '2026-01-21 05:52:06'),
(78, 23, 'profile_update_request', 'athlete', NULL, NULL, 'athlete', 23, 'Submitted new profile update request with 1 field(s)', NULL, 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-21 06:00:56', '2026-01-21 06:00:56'),
(79, 23, 'profile_update_request', 'athlete', NULL, NULL, 'athlete', 23, 'Submitted new profile update request with 2 field(s)', NULL, 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-21 06:01:54', '2026-01-21 06:01:54'),
(80, 23, 'profile_update_request', 'athlete', NULL, NULL, 'athlete', 23, 'Updated existing profile update request with 1 field(s)', NULL, 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-21 06:07:43', '2026-01-21 06:07:43'),
(81, 23, 'profile_update_request', 'athlete', NULL, NULL, 'athlete', 23, 'Updated existing profile update request with 2 field(s)', NULL, 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-21 06:17:46', '2026-01-21 06:17:46'),
(82, 23, 'profile_update_request', 'athlete', NULL, NULL, 'athlete', 23, 'Updated existing profile update request with 2 field(s)', NULL, 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-21 06:18:56', '2026-01-21 06:18:56'),
(83, 23, 'profile_update_request', 'athlete', NULL, NULL, 'athlete', 23, 'Submitted new profile update request with 2 field(s)', NULL, 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-21 06:20:08', '2026-01-21 06:20:08'),
(84, 21, 'login', 'athlete', NULL, NULL, NULL, NULL, 'Athlete logged in successfully', NULL, 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-21 06:23:43', '2026-01-21 06:23:43'),
(85, 21, 'profile_update_request', 'athlete', NULL, NULL, 'athlete', 21, 'Submitted new profile update request with 4 field(s)', NULL, 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-21 06:24:16', '2026-01-21 06:24:16'),
(86, 21, 'profile_update_request', 'athlete', NULL, NULL, 'athlete', 21, 'Updated existing profile update request with 5 field(s)', NULL, 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-21 06:24:33', '2026-01-21 06:24:33'),
(87, 21, 'profile_update_request', 'athlete', NULL, NULL, 'athlete', 21, 'Updated existing profile update request with 5 field(s)', NULL, 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-21 06:25:14', '2026-01-21 06:25:14'),
(88, 21, 'profile_update_request', 'athlete', NULL, NULL, 'athlete', 21, 'Updated existing profile update request with 4 field(s)', NULL, 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-21 06:33:06', '2026-01-21 06:33:06'),
(89, 21, 'profile_update_request', 'athlete', NULL, NULL, 'athlete', 21, 'Submitted new profile update request with 5 field(s)', NULL, 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-21 06:34:58', '2026-01-21 06:34:58'),
(90, 21, 'profile_update_request', 'athlete', NULL, NULL, 'athlete', 21, 'Submitted new profile update request with 3 field(s)', NULL, 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-21 06:42:28', '2026-01-21 06:42:28'),
(91, 21, 'profile_update_request', 'athlete', NULL, NULL, 'athlete', 21, 'Updated existing profile update request with 2 field(s)', NULL, 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-21 06:43:58', '2026-01-21 06:43:58'),
(92, 21, 'profile_update_request', 'athlete', NULL, NULL, 'athlete', 21, 'Submitted new profile update request with 2 field(s)', NULL, 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-21 06:49:09', '2026-01-21 06:49:09'),
(93, 21, 'profile_update_request', 'athlete', NULL, NULL, 'athlete', 21, 'Updated existing profile update request with 2 field(s)', NULL, 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-21 06:50:13', '2026-01-21 06:50:13'),
(94, 21, 'profile_update_request', 'athlete', NULL, NULL, 'athlete', 21, 'Updated existing profile update request with 2 field(s)', NULL, 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-21 06:51:50', '2026-01-21 06:51:50'),
(95, 21, 'profile_update_request', 'athlete', NULL, NULL, 'athlete', 21, 'Submitted new profile update request with 1 field(s)', NULL, 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-21 06:53:00', '2026-01-21 06:53:00'),
(96, 21, 'profile_update_request', 'athlete', NULL, NULL, 'athlete', 21, 'Updated existing profile update request with 2 field(s)', NULL, 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-21 06:53:27', '2026-01-21 06:53:27'),
(97, 21, 'login', 'athlete', NULL, NULL, NULL, NULL, 'Athlete logged in successfully', NULL, 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-21 08:40:00', '2026-01-21 08:40:00'),
(98, 21, 'profile_update_request', 'athlete', NULL, NULL, 'athlete', 21, 'Submitted new profile update request with 1 field(s)', NULL, 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-21 08:40:23', '2026-01-21 08:40:23'),
(99, 21, 'logout', 'athlete', NULL, NULL, NULL, NULL, 'Athlete logged out successfully', NULL, 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-21 08:40:46', '2026-01-21 08:40:46'),
(100, 21, 'login', 'athlete', NULL, NULL, NULL, NULL, 'Athlete logged in successfully', NULL, 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-21 08:42:34', '2026-01-21 08:42:34'),
(101, 21, 'logout', 'athlete', NULL, NULL, NULL, NULL, 'Athlete logged out successfully', NULL, 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-21 09:30:06', '2026-01-21 09:30:06'),
(102, 14, 'login', 'athlete', NULL, NULL, NULL, NULL, 'Athlete logged in successfully', NULL, 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-21 09:31:01', '2026-01-21 09:31:01'),
(103, 14, 'profile_update_request', 'athlete', NULL, NULL, 'athlete', 14, 'Submitted new profile update request with 3 field(s)', NULL, 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-21 09:32:08', '2026-01-21 09:32:08'),
(104, 14, 'logout', 'athlete', NULL, NULL, NULL, NULL, 'Athlete logged out successfully', NULL, 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-21 09:32:54', '2026-01-21 09:32:54'),
(105, 14, 'login', 'athlete', NULL, NULL, NULL, NULL, 'Athlete logged in successfully', NULL, 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-21 09:33:50', '2026-01-21 09:33:50'),
(106, 14, 'profile_update_request', 'athlete', NULL, NULL, 'athlete', 14, 'Updated existing profile update request with 3 field(s)', NULL, 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-21 09:34:04', '2026-01-21 09:34:04'),
(107, 14, 'profile_update_request', 'athlete', NULL, NULL, 'athlete', 14, 'Updated existing profile update request with 5 field(s)', NULL, 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-21 09:34:43', '2026-01-21 09:34:43'),
(108, 14, 'logout', 'athlete', NULL, NULL, NULL, NULL, 'Athlete logged out successfully', NULL, 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-21 09:35:18', '2026-01-21 09:35:18'),
(109, 14, 'login', 'athlete', NULL, NULL, NULL, NULL, 'Athlete logged in successfully', NULL, 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-21 09:36:27', '2026-01-21 09:36:27'),
(110, 14, 'logout', 'athlete', NULL, NULL, NULL, NULL, 'Athlete logged out successfully', NULL, 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-21 09:36:45', '2026-01-21 09:36:45'),
(111, 14, 'login', 'athlete', NULL, NULL, NULL, NULL, 'Athlete logged in successfully', NULL, 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-21 09:37:56', '2026-01-21 09:37:56'),
(112, 14, 'profile_update_request', 'athlete', NULL, NULL, 'athlete', 14, 'Submitted new profile update request with 1 field(s)', NULL, 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-21 10:23:06', '2026-01-21 10:23:06'),
(113, 14, 'logout', 'athlete', NULL, NULL, NULL, NULL, 'Athlete logged out successfully', NULL, 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-21 10:23:21', '2026-01-21 10:23:21'),
(114, 14, 'login', 'athlete', NULL, NULL, NULL, NULL, 'Athlete logged in successfully', NULL, 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-21 10:24:09', '2026-01-21 10:24:09'),
(115, 14, 'profile_update_request', 'athlete', NULL, NULL, 'athlete', 14, 'Submitted new profile update request with 1 field(s)', NULL, 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-21 10:38:31', '2026-01-21 10:38:31'),
(116, 14, 'logout', 'athlete', NULL, NULL, NULL, NULL, 'Athlete logged out successfully', NULL, 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-21 10:38:33', '2026-01-21 10:38:33'),
(117, 14, 'login', 'athlete', NULL, NULL, NULL, NULL, 'Athlete logged in successfully', NULL, 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-21 10:52:33', '2026-01-21 10:52:33'),
(118, 14, 'profile_update_request', 'athlete', NULL, NULL, 'athlete', 14, 'Submitted new profile update request with 3 field(s)', NULL, 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-21 10:53:07', '2026-01-21 10:53:07'),
(119, 14, 'logout', 'athlete', NULL, NULL, NULL, NULL, 'Athlete logged out successfully', NULL, 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-21 10:53:49', '2026-01-21 10:53:49'),
(120, 14, 'login', 'athlete', NULL, NULL, NULL, NULL, 'Athlete logged in successfully', NULL, 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-21 10:55:05', '2026-01-21 10:55:05'),
(121, 14, 'profile_update_request', 'athlete', NULL, NULL, 'athlete', 14, 'Updated existing profile update request with 3 field(s)', NULL, 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-21 10:55:40', '2026-01-21 10:55:40'),
(122, 14, 'logout', 'athlete', NULL, NULL, NULL, NULL, 'Athlete logged out successfully', NULL, 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-21 10:55:56', '2026-01-21 10:55:56'),
(123, 14, 'login', 'athlete', NULL, NULL, NULL, NULL, 'Athlete logged in successfully', NULL, 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-21 10:57:44', '2026-01-21 10:57:44'),
(124, 14, 'profile_update_request', 'athlete', NULL, NULL, 'athlete', 14, 'Updated existing profile update request with 2 field(s)', NULL, 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-21 10:59:51', '2026-01-21 10:59:51'),
(125, 14, 'logout', 'athlete', NULL, NULL, NULL, NULL, 'Athlete logged out successfully', NULL, 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-21 11:02:34', '2026-01-21 11:02:34'),
(126, 14, 'login', 'athlete', NULL, NULL, NULL, NULL, 'Athlete logged in successfully', NULL, 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-21 11:05:06', '2026-01-21 11:05:06'),
(127, 14, 'profile_update_request', 'athlete', NULL, NULL, 'athlete', 14, 'Updated existing profile update request with 4 field(s)', NULL, 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-21 11:06:55', '2026-01-21 11:06:55'),
(128, 14, 'logout', 'athlete', NULL, NULL, NULL, NULL, 'Athlete logged out successfully', NULL, 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-21 11:09:47', '2026-01-21 11:09:47'),
(129, 14, 'login', 'athlete', NULL, NULL, NULL, NULL, 'Athlete logged in successfully', NULL, 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-21 11:15:31', '2026-01-21 11:15:31'),
(130, 14, 'logout', 'athlete', NULL, NULL, NULL, NULL, 'Athlete logged out successfully', NULL, 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-21 11:15:53', '2026-01-21 11:15:53'),
(131, 14, 'login', 'athlete', NULL, NULL, NULL, NULL, 'Athlete logged in successfully', NULL, 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-21 11:16:30', '2026-01-21 11:16:30'),
(132, 14, 'profile_update_request', 'athlete', NULL, NULL, 'athlete', 14, 'Submitted new profile update request with 5 field(s)', NULL, 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-21 11:17:36', '2026-01-21 11:17:36'),
(133, 14, 'logout', 'athlete', NULL, NULL, NULL, NULL, 'Athlete logged out successfully', NULL, 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-21 11:17:54', '2026-01-21 11:17:54'),
(134, 14, 'login', 'athlete', NULL, NULL, NULL, NULL, 'Athlete logged in successfully', NULL, 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-21 11:19:07', '2026-01-21 11:19:07'),
(135, 14, 'profile_update_request', 'athlete', NULL, NULL, 'athlete', 14, 'Submitted new profile update request with 5 field(s)', NULL, 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-21 11:19:49', '2026-01-21 11:19:49'),
(136, 14, 'logout', 'athlete', NULL, NULL, NULL, NULL, 'Athlete logged out successfully', NULL, 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-21 11:20:50', '2026-01-21 11:20:50'),
(137, 14, 'login', 'athlete', NULL, NULL, NULL, NULL, 'Athlete logged in successfully', NULL, 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-21 11:23:10', '2026-01-21 11:23:10'),
(138, 14, 'profile_update_request', 'athlete', NULL, NULL, 'athlete', 14, 'Updated existing profile update request with 1 field(s)', NULL, 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-21 11:24:10', '2026-01-21 11:24:10'),
(139, 14, 'logout', 'athlete', NULL, NULL, NULL, NULL, 'Athlete logged out successfully', NULL, 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-21 11:24:16', '2026-01-21 11:24:16'),
(140, 14, 'login', 'athlete', NULL, NULL, NULL, NULL, 'Athlete logged in successfully', NULL, 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-21 11:26:27', '2026-01-21 11:26:27'),
(141, 14, 'profile_update_request', 'athlete', NULL, NULL, 'athlete', 14, 'Submitted new profile update request with 3 field(s)', NULL, 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-21 11:27:07', '2026-01-21 11:27:07'),
(142, 14, 'logout', 'athlete', NULL, NULL, NULL, NULL, 'Athlete logged out successfully', NULL, 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-21 11:27:28', '2026-01-21 11:27:28'),
(143, 14, 'login', 'athlete', NULL, NULL, NULL, NULL, 'Athlete logged in successfully', NULL, 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-21 11:29:09', '2026-01-21 11:29:09'),
(144, 14, 'profile_update_request', 'athlete', NULL, NULL, 'athlete', 14, 'Updated existing profile update request with 1 field(s)', NULL, 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-21 11:29:25', '2026-01-21 11:29:25'),
(145, 14, 'logout', 'athlete', NULL, NULL, NULL, NULL, 'Athlete logged out successfully', NULL, 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-21 11:41:00', '2026-01-21 11:41:00'),
(146, 14, 'login', 'athlete', NULL, NULL, NULL, NULL, 'Athlete logged in successfully', NULL, 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-21 11:55:01', '2026-01-21 11:55:01'),
(147, 14, 'logout', 'athlete', NULL, NULL, NULL, NULL, 'Athlete logged out successfully', NULL, 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-21 12:23:47', '2026-01-21 12:23:47'),
(148, 14, 'login', 'athlete', NULL, NULL, NULL, NULL, 'Athlete logged in successfully', NULL, 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-21 12:24:23', '2026-01-21 12:24:23'),
(149, 14, 'login', 'athlete', NULL, NULL, NULL, NULL, 'Athlete logged in successfully', NULL, 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-22 04:11:12', '2026-01-22 04:11:12'),
(150, 14, 'profile_update_request', 'athlete', NULL, NULL, 'athlete', 14, 'Submitted new profile update request with 3 field(s)', NULL, 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-22 04:23:55', '2026-01-22 04:23:55'),
(151, 14, 'profile_update_request', 'athlete', NULL, NULL, 'athlete', 14, 'Updated existing profile update request with 3 field(s)', NULL, 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-22 04:24:29', '2026-01-22 04:24:29'),
(152, 14, 'logout', 'athlete', NULL, NULL, NULL, NULL, 'Athlete logged out successfully', NULL, 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-22 04:24:43', '2026-01-22 04:24:43'),
(153, 14, 'login', 'athlete', NULL, NULL, NULL, NULL, 'Athlete logged in successfully', NULL, 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-22 04:30:20', '2026-01-22 04:30:20'),
(154, 14, 'profile_update_request', 'athlete', NULL, NULL, 'athlete', 14, 'Updated existing profile update request with 2 field(s)', NULL, 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-22 04:30:43', '2026-01-22 04:30:43'),
(155, 14, 'logout', 'athlete', NULL, NULL, NULL, NULL, 'Athlete logged out successfully', NULL, 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-22 04:30:48', '2026-01-22 04:30:48'),
(156, 14, 'login', 'athlete', NULL, NULL, NULL, NULL, 'Athlete logged in successfully', NULL, 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-22 04:31:43', '2026-01-22 04:31:43'),
(157, 14, 'contact_change_request', 'athlete', NULL, NULL, 'athlete', 14, 'Contact Change Request: email change from \'sunita.devi@biharsports.in\' to \'me@gmail.com\' | IP: 127.0.0.1 | User: Sunita Devi (ID: 14)', NULL, 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-22 05:27:15', '2026-01-22 05:27:15'),
(158, 14, 'profile_update_request', 'athlete', NULL, NULL, 'athlete', 14, 'Submitted new profile update request with 3 field(s)', NULL, 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-22 05:40:54', '2026-01-22 05:40:54'),
(159, 14, 'logout', 'athlete', NULL, NULL, NULL, NULL, 'Athlete logged out successfully', NULL, 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-22 05:41:04', '2026-01-22 05:41:04'),
(160, 14, 'login', 'athlete', NULL, NULL, NULL, NULL, 'Athlete logged in successfully', NULL, 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-22 06:05:41', '2026-01-22 06:05:41'),
(161, 14, 'logout', 'athlete', NULL, NULL, NULL, NULL, 'Athlete logged out successfully', NULL, 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-22 07:18:15', '2026-01-22 07:18:15'),
(162, 14, 'login', 'athlete', NULL, NULL, NULL, NULL, 'Athlete logged in successfully', NULL, 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-22 07:23:29', '2026-01-22 07:23:29'),
(163, 14, 'logout', 'athlete', NULL, NULL, NULL, NULL, 'Athlete logged out successfully', NULL, 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-22 07:26:31', '2026-01-22 07:26:31');
INSERT INTO `athlete_logs` (`id`, `user_id`, `action`, `entity_type`, `entity_id`, `entity_name`, `target_entity`, `target_id`, `description`, `reason`, `status`, `details`, `old_values`, `new_values`, `ip_address`, `user_agent`, `created_at`, `updated_at`) VALUES
(164, 14, 'login', 'athlete', NULL, NULL, NULL, NULL, 'Athlete logged in successfully', NULL, 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-22 07:34:47', '2026-01-22 07:34:47'),
(165, 14, 'logout', 'athlete', NULL, NULL, NULL, NULL, 'Athlete logged out successfully', NULL, 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-22 07:37:01', '2026-01-22 07:37:01'),
(166, 14, 'login', 'athlete', NULL, NULL, NULL, NULL, 'Athlete logged in successfully', NULL, 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-22 07:43:00', '2026-01-22 07:43:00'),
(167, 14, 'logout', 'athlete', NULL, NULL, NULL, NULL, 'Athlete logged out successfully', NULL, 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-22 07:46:35', '2026-01-22 07:46:35'),
(168, 14, 'login', 'athlete', NULL, NULL, NULL, NULL, 'Athlete logged in successfully', NULL, 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-22 07:52:20', '2026-01-22 07:52:20'),
(169, 14, 'logout', 'athlete', NULL, NULL, NULL, NULL, 'Athlete logged out successfully', NULL, 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-22 08:02:11', '2026-01-22 08:02:11'),
(170, 14, 'login', 'athlete', NULL, NULL, NULL, NULL, 'Athlete logged in successfully', NULL, 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-22 10:13:13', '2026-01-22 10:13:13'),
(171, 14, 'logout', 'athlete', NULL, NULL, NULL, NULL, 'Athlete logged out successfully', NULL, 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-22 10:15:19', '2026-01-22 10:15:19'),
(172, 14, 'login', 'athlete', NULL, NULL, NULL, NULL, 'Athlete logged in successfully', NULL, 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-22 10:25:40', '2026-01-22 10:25:40'),
(173, 14, 'logout', 'athlete', NULL, NULL, NULL, NULL, 'Athlete logged out successfully', NULL, 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-22 10:43:32', '2026-01-22 10:43:32'),
(174, 14, 'login', 'athlete', NULL, NULL, NULL, NULL, 'Athlete logged in successfully', NULL, 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-22 10:52:58', '2026-01-22 10:52:58'),
(175, 14, 'logout', 'athlete', NULL, NULL, NULL, NULL, 'Athlete logged out successfully', NULL, 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-22 11:03:16', '2026-01-22 11:03:16'),
(176, 14, 'login', 'athlete', NULL, NULL, NULL, NULL, 'Athlete logged in successfully', NULL, 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-22 12:18:12', '2026-01-22 12:18:12'),
(177, 14, 'logout', 'athlete', NULL, NULL, NULL, NULL, 'Athlete logged out successfully', NULL, 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-22 12:18:49', '2026-01-22 12:18:49'),
(178, 14, 'login', 'athlete', NULL, NULL, NULL, NULL, 'Athlete logged in successfully', NULL, 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-24 05:19:48', '2026-01-24 05:19:48'),
(179, 14, 'logout', 'athlete', NULL, NULL, NULL, NULL, 'Athlete logged out successfully', NULL, 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-24 05:19:51', '2026-01-24 05:19:51'),
(180, 24, 'verify_kyc', 'athlete', NULL, NULL, 'athlete', 24, 'Completed KYC verification', NULL, 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-24 07:58:40', '2026-01-24 07:58:40'),
(181, 24, 'save_state_documents', 'athlete', NULL, NULL, 'athlete', 24, 'Saved state selection and documents', NULL, 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-24 08:00:34', '2026-01-24 08:00:34'),
(182, 24, 'submit_for_approval', 'athlete', NULL, NULL, 'athlete', 24, 'Submitted registration for admin approval', NULL, 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-24 08:00:45', '2026-01-24 08:00:45'),
(183, 24, 'logout', 'athlete', NULL, NULL, NULL, NULL, 'Athlete logged out successfully', NULL, 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-24 08:01:19', '2026-01-24 08:01:19'),
(184, 25, 'logout', 'athlete', NULL, NULL, NULL, NULL, 'Athlete logged out successfully', NULL, 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-24 12:04:28', '2026-01-24 12:04:28');

-- --------------------------------------------------------

--
-- Table structure for table `athlete_profile_updates`
--

CREATE TABLE `athlete_profile_updates` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `athlete_id` bigint(20) UNSIGNED NOT NULL,
  `pending_changes` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`pending_changes`)),
  `status` enum('pending','approved','rejected','partial') NOT NULL DEFAULT 'pending',
  `approved_fields` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`approved_fields`)),
  `rejected_fields` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`rejected_fields`)),
  `approved_by` bigint(20) UNSIGNED DEFAULT NULL,
  `approved_by_type` varchar(255) DEFAULT NULL,
  `approved_at` timestamp NULL DEFAULT NULL,
  `rejection_reason` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `athlete_profile_updates`
--

INSERT INTO `athlete_profile_updates` (`id`, `athlete_id`, `pending_changes`, `status`, `approved_fields`, `rejected_fields`, `approved_by`, `approved_by_type`, `approved_at`, `rejection_reason`, `created_at`, `updated_at`) VALUES
(17, 21, '{\"blood_group\":{\"old\":\"B+\",\"new\":\"AB+\"},\"languages\":{\"old\":[{\"name\":\"english\",\"proficiency\":\"native\",\"can_read\":\"1\",\"can_write\":\"1\",\"can_speak\":\"1\"}],\"new\":[{\"name\":\"english\",\"proficiency\":\"basic\",\"can_read\":\"1\",\"can_write\":\"1\",\"can_speak\":\"1\"}]}}', 'approved', '{\"languages\":[{\"name\":\"english\",\"proficiency\":\"basic\",\"can_read\":\"1\",\"can_write\":\"1\",\"can_speak\":\"1\"}],\"blood_group\":\"AB+\"}', '[]', 1, 'App\\Models\\SuperAdmin', '2026-01-21 06:52:47', NULL, '2026-01-21 06:49:09', '2026-01-21 06:52:47'),
(18, 21, '{\"blood_group\":{\"old\":\"AB+\",\"new\":\"B+\"},\"languages\":{\"old\":[{\"name\":\"english\",\"proficiency\":\"basic\",\"can_read\":\"1\",\"can_write\":\"1\",\"can_speak\":\"1\"}],\"new\":[{\"name\":\"english\",\"proficiency\":\"advanced\",\"can_read\":\"1\",\"can_write\":\"1\",\"can_speak\":\"1\"}]}}', 'approved', '{\"blood_group\":\"B+\",\"languages\":[{\"name\":\"english\",\"proficiency\":\"advanced\",\"can_read\":\"1\",\"can_write\":\"1\",\"can_speak\":\"1\"}]}', '[]', 1, 'App\\Models\\SuperAdmin', '2026-01-21 06:54:43', NULL, '2026-01-21 06:53:00', '2026-01-21 06:54:43'),
(21, 14, '{\"photo\":{\"old\":null,\"new\":\"uploads\\/athletes\\/photos\\/D2fxPUCseNkrKlL0Def0Dngy4TJoEhk9hWrsrcod.jpg\"}}', 'approved', '{\"photo\":\"uploads\\/athletes\\/photos\\/D2fxPUCseNkrKlL0Def0Dngy4TJoEhk9hWrsrcod.jpg\"}', '[]', 1, 'App\\Models\\SuperAdmin', '2026-01-21 10:23:42', NULL, '2026-01-21 10:23:06', '2026-01-21 10:23:42'),
(24, 14, '{\"blood_group\":{\"old\":\"O+\",\"new\":\"A+\"},\"weight\":{\"old\":\"56.00\",\"new\":\"57.00\"},\"achievements\":{\"old\":[],\"new\":[{\"title\":\"Silver\",\"event\":\"100m Sprint\",\"position\":\"1st\",\"year\":\"2025\"}]},\"success_story\":{\"old\":null,\"new\":\"Your Success Story\"},\"kit_details\":{\"old\":[],\"new\":[{\"item\":\"Tshirt\",\"size\":\"M\",\"brand\":\"Nike\",\"notes\":\"Blue\"}]}}', 'approved', '{\"blood_group\":\"A+\",\"weight\":\"57.00\",\"achievements\":[{\"title\":\"Silver\",\"event\":\"100m Sprint\",\"position\":\"1st\",\"year\":\"2025\"}],\"success_story\":\"Your Success Story\",\"kit_details\":[{\"item\":\"Tshirt\",\"size\":\"M\",\"brand\":\"Nike\",\"notes\":\"Blue\"}]}', '[]', 1, 'App\\Models\\SuperAdmin', '2026-01-21 11:18:12', NULL, '2026-01-21 11:17:36', '2026-01-21 11:18:12'),
(25, 14, '{\"blood_group\":{\"old\":\"A+\",\"new\":\"AB+\"},\"academy_id\":{\"old\":null,\"new\":\"11\"},\"coach_id\":{\"old\":null,\"new\":\"12\"},\"languages\":{\"old\":[{\"name\":\"Hindi\",\"proficiency\":\"native\",\"can_read\":\"1\",\"can_write\":\"1\",\"can_speak\":\"1\"}],\"new\":[{\"name\":\"Hindi\",\"proficiency\":\"advanced\",\"can_read\":\"1\",\"can_write\":\"1\",\"can_speak\":\"1\"}]},\"kit_details\":{\"old\":[{\"item\":\"Tshirt\",\"size\":\"M\",\"brand\":\"Nike\",\"notes\":\"Blue\"}],\"new\":[{\"item\":\"Tshirt\",\"size\":\"M\",\"brand\":\"Nike\",\"notes\":\"Black\"}]}}', 'approved', '{\"blood_group\":\"AB+\",\"academy_id\":\"11\",\"coach_id\":\"12\",\"languages\":[{\"name\":\"Hindi\",\"proficiency\":\"advanced\",\"can_read\":\"1\",\"can_write\":\"1\",\"can_speak\":\"1\"}],\"kit_details\":[{\"item\":\"Tshirt\",\"size\":\"M\",\"brand\":\"Nike\",\"notes\":\"Black\"}]}', '[]', 1, 'App\\Models\\SuperAdmin', '2026-01-21 11:24:38', NULL, '2026-01-21 11:19:49', '2026-01-21 11:24:38'),
(27, 14, '{\"weight\":{\"old\":\"57.00\",\"new\":\"58.00\"},\"academy_id\":{\"old\":11,\"new\":\"1\"},\"coach_id\":{\"old\":12,\"new\":\"17\"},\"languages\":{\"old\":[{\"name\":\"Hindi\",\"proficiency\":\"advanced\",\"can_read\":\"1\",\"can_write\":\"1\",\"can_speak\":\"1\"}],\"new\":[{\"name\":\"Hindi\",\"proficiency\":\"native\",\"can_read\":\"1\",\"can_write\":\"1\",\"can_speak\":\"1\"}]},\"kit_details\":{\"old\":[{\"item\":\"Tshirt\",\"size\":\"M\",\"brand\":\"Nike\",\"notes\":\"Black\"}],\"new\":[{\"item\":\"Tshirt\",\"size\":\"M\",\"brand\":\"Nike\",\"notes\":\"Blue\"}]}}', 'approved', '{\"weight\":\"58.00\",\"academy_id\":\"1\",\"coach_id\":\"17\",\"languages\":[{\"name\":\"Hindi\",\"proficiency\":\"native\",\"can_read\":\"1\",\"can_write\":\"1\",\"can_speak\":\"1\"}],\"kit_details\":[{\"item\":\"Tshirt\",\"size\":\"M\",\"brand\":\"Nike\",\"notes\":\"Blue\"}]}', '[]', 1, 'App\\Models\\SuperAdmin', '2026-01-22 04:31:17', NULL, '2026-01-22 04:23:55', '2026-01-22 04:31:17'),
(28, 14, '{\"education\":{\"old\":[],\"new\":[{\"degree\":\"12th\",\"institution\":\"bssc\",\"year\":\"2012\"}]},\"languages\":{\"old\":[{\"name\":\"Hindi\",\"proficiency\":\"native\",\"can_read\":\"1\",\"can_write\":\"1\",\"can_speak\":\"1\"}],\"new\":[{\"name\":\"Hindi\",\"proficiency\":\"native\",\"can_read\":\"1\",\"can_write\":\"1\",\"can_speak\":\"1\"},{\"name\":\"English\",\"proficiency\":\"advanced\",\"can_read\":\"1\",\"can_write\":\"1\",\"can_speak\":\"1\"}]},\"kit_details\":{\"old\":[{\"item\":\"Tshirt\",\"size\":\"M\",\"brand\":\"Nike\",\"notes\":\"Blue\"}],\"new\":[{\"item\":\"Tshirt\",\"size\":\"M\",\"brand\":\"Nike\",\"notes\":\"Blue\"},{\"item\":\"Shoes\",\"size\":\"7\",\"brand\":\"Adidas\",\"notes\":\"Black\"}]}}', 'approved', '{\"education\":[{\"degree\":\"12th\",\"institution\":\"bssc\",\"year\":\"2012\"}],\"languages\":[{\"name\":\"Hindi\",\"proficiency\":\"native\",\"can_read\":\"1\",\"can_write\":\"1\",\"can_speak\":\"1\"},{\"name\":\"English\",\"proficiency\":\"advanced\",\"can_read\":\"1\",\"can_write\":\"1\",\"can_speak\":\"1\"}],\"kit_details\":[{\"item\":\"Tshirt\",\"size\":\"M\",\"brand\":\"Nike\",\"notes\":\"Blue\"},{\"item\":\"Shoes\",\"size\":\"7\",\"brand\":\"Adidas\",\"notes\":\"Black\"}]}', '[]', 1, 'App\\Models\\SuperAdmin', '2026-01-22 05:41:23', NULL, '2026-01-22 05:40:54', '2026-01-22 05:41:23');

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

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
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `unique_id` varchar(255) NOT NULL,
  `age_category_id` varchar(255) DEFAULT NULL,
  `state_admin_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `unique_id`, `age_category_id`, `state_admin_id`, `name`, `created_at`, `updated_at`) VALUES
(3, 'CAT000003', 'Senior', 1, 'Below 21', '2025-12-09 00:14:54', '2025-12-09 00:14:54'),
(4, 'CAT000004', 'Senior', 1, 'Above 21', '2025-12-09 00:15:06', '2025-12-09 01:46:32'),
(5, 'CAT000005', 'Senior', 1, 'above 16', '2025-12-13 03:20:09', '2025-12-13 03:22:18'),
(6, 'CAT000006', 'Youth', 7, 'above 15', '2026-01-16 04:39:14', '2026-01-16 04:39:14');

-- --------------------------------------------------------

--
-- Table structure for table `contact_change_requests`
--

CREATE TABLE `contact_change_requests` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_type` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `field_type` enum('email','phone') NOT NULL,
  `old_value` varchar(255) DEFAULT NULL,
  `new_value` varchar(255) NOT NULL,
  `otp` varchar(6) NOT NULL,
  `otp_expires_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `otp_verified` tinyint(1) NOT NULL DEFAULT 0,
  `status` enum('pending','verified','expired','cancelled') NOT NULL DEFAULT 'pending',
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `verified_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `contact_change_requests`
--

INSERT INTO `contact_change_requests` (`id`, `user_type`, `user_id`, `field_type`, `old_value`, `new_value`, `otp`, `otp_expires_at`, `otp_verified`, `status`, `ip_address`, `user_agent`, `verified_at`, `created_at`, `updated_at`) VALUES
(1, 'athlete', 14, 'email', 'sunita.devi@biharsports.in', 'me@gmail.com', '054096', '2026-01-22 05:37:09', 0, 'pending', '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', NULL, '2026-01-22 05:27:09', '2026-01-22 05:27:09');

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
-- Table structure for table `federations`
--

CREATE TABLE `federations` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `code` varchar(20) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `federations`
--

INSERT INTO `federations` (`id`, `name`, `code`, `created_at`, `updated_at`) VALUES
(1, 'All India Chess Federation', 'AICF', '2025-12-07 12:43:14', '2025-12-07 12:43:14'),
(2, 'All India Football Federation', 'AIFF', '2025-12-07 12:43:14', '2025-12-07 12:43:14'),
(3, 'All India Sports Council of the Deaf', 'AISCD', '2025-12-07 12:43:14', '2025-12-07 12:43:14'),
(4, 'All India Tennis Association', 'AITA', '2025-12-07 12:43:14', '2025-12-07 12:43:14'),
(5, 'Amateur Baseball Federation of India', 'ABFI', '2025-12-07 12:43:14', '2025-12-07 12:43:14'),
(6, 'Amateur Kabaddi Federation of India', 'AKFI', '2025-12-07 12:43:14', '2025-12-07 12:43:14'),
(7, 'Amateur Soft Tennis Federation of India', 'ASTFI', '2025-12-07 12:43:14', '2025-12-07 12:43:14'),
(8, 'Athletic Federation of India', 'AFI', '2025-12-07 12:43:14', '2025-12-07 12:43:14'),
(9, 'AtyaPatya Federation of India', 'APFI', '2025-12-07 12:43:14', '2025-12-07 12:43:14'),
(10, 'Badminton Association of India', 'BAI', '2025-12-07 12:43:14', '2025-12-07 12:43:14'),
(11, 'Ball Badminton Federation of India', 'BBFI', '2025-12-07 12:43:14', '2025-12-07 12:43:14'),
(12, 'Basketball Federation of India', 'BFI', '2025-12-07 12:43:14', '2025-12-07 12:43:14'),
(13, 'Boxing Federation of India', 'BXI', '2025-12-07 12:43:14', '2025-12-07 12:43:14'),
(14, 'Bridge Federation of India', 'BRFI', '2025-12-07 12:43:14', '2025-12-07 12:43:14'),
(15, 'Cycle Polo Association of India', 'CPAI', '2025-12-07 12:43:14', '2025-12-07 12:43:14'),
(16, 'Cycling Federation of India', 'CFI', '2025-12-07 12:43:14', '2025-12-07 12:43:14'),
(17, 'Equestrian Federation of India', 'EFI', '2025-12-07 12:43:14', '2025-12-07 12:43:14'),
(18, 'Fencing Association of India', 'FAI', '2025-12-07 12:43:14', '2025-12-07 12:43:14'),
(19, 'Federation of Motor Sports Clubs of India', 'FMSCI', '2025-12-07 12:43:14', '2025-12-07 12:43:14'),
(20, 'Handball Federation of India', 'HFI', '2025-12-07 12:43:14', '2025-12-07 12:43:14'),
(21, 'Hockey India', 'HI', '2025-12-07 12:43:14', '2025-12-07 12:43:14'),
(22, 'Indian Body Builders Federation', 'IBBF', '2025-12-07 12:43:14', '2025-12-07 12:43:14'),
(23, 'Indian Kayaking & Canoeing Association', 'IKCA', '2025-12-07 12:43:14', '2025-12-07 12:43:14'),
(24, 'Indian PencakSilat Federation', 'IPSF', '2025-12-07 12:43:14', '2025-12-07 12:43:14'),
(25, 'Indian Rugby Football Union', 'IRFU', '2025-12-07 12:43:14', '2025-12-07 12:43:14'),
(26, 'Judo Federation of India', 'JFI', '2025-12-07 12:43:14', '2025-12-07 12:43:14'),
(27, 'Karate Association of India', 'KAI', '2025-12-07 12:43:14', '2025-12-07 12:43:14'),
(28, 'Kho-Kho Federation of India', 'KKFI', '2025-12-07 12:43:14', '2025-12-07 12:43:14'),
(29, 'Kudo International Federation India', 'KIFI', '2025-12-07 12:43:14', '2025-12-07 12:43:14'),
(30, 'Mallakhamb Federation of India', 'MFI', '2025-12-07 12:43:14', '2025-12-07 12:43:14'),
(31, 'Netball Federation of India', 'NFI', '2025-12-07 12:43:14', '2025-12-07 12:43:14'),
(32, 'Paralympic Committee of India', 'PCI', '2025-12-07 12:43:14', '2025-12-07 12:43:14'),
(33, 'Indian Polo Association', 'IPA', '2025-12-07 12:43:14', '2025-12-07 12:43:14'),
(34, 'Roll Ball Federation of India', 'RBFI', '2025-12-07 12:43:14', '2025-12-07 12:43:14'),
(35, 'Roller Skating Federation of India', 'RSFI', '2025-12-07 12:43:14', '2025-12-07 12:43:14'),
(36, 'Rowing Federation of India', 'RFI', '2025-12-07 12:43:14', '2025-12-07 12:43:14'),
(37, 'School Games Federation of India', 'SGFI', '2025-12-07 12:43:14', '2025-12-07 12:43:14'),
(38, 'Sepaktakraw Federation of India', 'SFI', '2025-12-07 12:43:14', '2025-12-07 12:43:14'),
(39, 'Shootingball Federation of India', 'SBFI', '2025-12-07 12:43:14', '2025-12-07 12:43:14'),
(40, 'Softball Association of India', 'SAI', '2025-12-07 12:43:14', '2025-12-07 12:43:14'),
(41, 'Special Olympic Bharat', 'SOB', '2025-12-07 12:43:14', '2025-12-07 12:43:14'),
(42, 'Squash Racket Federation of India', 'SRFI', '2025-12-07 12:43:14', '2025-12-07 12:43:14'),
(43, 'Swimming Federation of India', 'SWFI', '2025-12-07 12:43:14', '2025-12-07 12:43:14'),
(44, 'Table Tennis Federation of India', 'TTFI', '2025-12-07 12:43:14', '2025-12-07 12:43:14'),
(45, 'Tennikoit Federation of India', 'TFI', '2025-12-07 12:43:14', '2025-12-07 12:43:14'),
(46, 'Tennis Ball Cricket Federation of India', 'TBCFI', '2025-12-07 12:43:14', '2025-12-07 12:43:14'),
(47, 'Ten-Pin Bowling Federation of India', 'TPBFI', '2025-12-07 12:43:14', '2025-12-07 12:43:14'),
(48, 'Billiards and Snooker Federation of India', 'BSFI', '2025-12-07 12:43:14', '2025-12-07 12:43:14'),
(49, 'National Rifle Association of India', 'NRAI', '2025-12-07 12:43:14', '2025-12-07 12:43:14'),
(50, 'Indian Triathlon Federation', 'ITF', '2025-12-07 12:43:14', '2025-12-07 12:43:14'),
(51, 'Tug-of-War Federation of India', 'TWFI', '2025-12-07 12:43:14', '2025-12-07 12:43:14'),
(52, 'Volleyball Federation of India', 'VFI', '2025-12-07 12:43:14', '2025-12-07 12:43:14'),
(53, 'Indian Weightlifting Federation', 'IWLF', '2025-12-07 12:43:14', '2025-12-07 12:43:14'),
(54, 'Wrestling Federation of India', 'WFI', '2025-12-07 12:43:14', '2025-12-07 12:43:14'),
(55, 'Wushu Association of India', 'WAI', '2025-12-07 12:43:14', '2025-12-07 12:43:14'),
(56, 'Yachting Association of India', 'YAI', '2025-12-07 12:43:14', '2025-12-07 12:43:14');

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
(1, '2025_01_02_000002_create_rejected_athletes_table', 1),
(2, '2025_01_17_000002_create_password_resets_table', 1),
(3, '2025_01_17_000003_create_comprehensive_logging_tables', 1),
(4, '2025_01_21_000001_create_states_table', 1),
(5, '2025_10_08_055449_create_super_admins_table', 1),
(6, '2025_10_08_055505_create_state_admins_table', 1),
(7, '2025_10_08_055522_create_athletes_table', 1),
(8, '2025_10_08_055544_create_roles_table', 1),
(9, '2025_10_08_055603_create_cache_jobs_tables', 1),
(10, '2025_10_08_060419_create_sessions_table', 1),
(11, '2025_10_08_061220_create_permissions_table', 1),
(12, '2025_10_09_044745_add_permissions_to_state_admins_table', 1),
(13, '2025_10_09_051905_add_guard_name_to_roles_table', 1),
(14, '2025_10_09_053102_add_module_to_permissions_table', 1),
(15, '2025_10_10_051703_make_unique_id_nullable_in_athletes_table', 1),
(16, '2025_10_10_055329_add_password_changed_at_to_athletes_table', 1),
(17, '2025_10_10_091621_create_state_admin_logs_table', 1),
(18, '2025_10_10_102654_create_athlete_logs_table', 1),
(19, '2025_10_10_113119_create_super_admin_logs_table', 1),
(20, '2025_10_10_113233_update_state_admin_logs_table_for_comprehensive_logging', 1),
(21, '2025_10_10_113259_update_athlete_logs_table_for_comprehensive_logging', 1),
(22, '2025_10_10_120222_add_missing_columns_to_athlete_logs', 1),
(23, '2025_10_10_121238_create_system_activity_logs_table', 1),
(24, '2025_10_13_060953_create_otp_verifications_table', 1),
(25, '2025_10_15_100951_create_athlete_profile_updates_table', 1),
(26, '2025_10_15_111218_add_field_level_approval_to_athlete_profile_updates_table', 1),
(27, '2025_10_15_111910_update_athlete_profile_updates_status_enum', 1),
(28, '2025_10_24_072759_fix_approved_by_foreign_key_constraint', 1),
(29, '2025_10_28_044355_create_aadhaar_otps_table', 1),
(30, '2025_10_29_084651_update_aadhaar_status_column_in_athletes_table', 1),
(31, '2025_10_31_064556_add_submitted_for_approval_at_to_athletes_table', 1),
(32, '2025_10_31_072440_add_email_tracking_to_athletes_table', 1),
(33, '2025_11_04_060103_add_final_submission_status_to_athletes_table', 1),
(34, '2025_11_04_072804_encrypt_existing_aadhaar_numbers', 1),
(35, '2025_11_04_072852_modify_aadhaar_number_column_size', 1),
(36, '2025_11_04_073029_fix_aadhaar_number_encryption', 1),
(37, '2025_11_04_074804_remove_aadhaar_uid_column', 1),
(38, '2025_11_04_121615_add_role_id_to_super_admins_table', 1),
(39, '2025_11_07_111654_add_email_changed_at_to_athletes_table', 1),
(40, '2025_11_10_060800_fix_source_column_default', 1),
(41, '2025_11_11_075006_add_reason_to_log_tables', 1),
(42, '2025_12_01_000001_add_aadhaar_data_to_athletes_table', 1),
(43, '2025_12_02_000000_add_is_rejected_to_athletes_table', 1),
(44, '2025_12_02_000003_add_is_suspended_to_athletes_table', 1),
(45, '2025_12_02_000005_add_is_suspended_to_state_admins_table', 1),
(46, '2025_12_02_000006_update_athletes_state_id_to_integer', 1),
(47, '2025_12_02_000007_remove_sports_column_from_athletes_table', 1),
(48, '2025_12_02_000009_improve_athlete_status_management', 1),
(49, '2025_12_02_000010_optimize_athlete_performance', 1),
(50, '2025_12_03_000001_create_state_admin_documents_table', 1),
(51, '2025_12_03_000002_create_contact_change_requests_table', 1),
(52, '2025_12_04_000001_update_file_paths_to_organized_structure', 1),
(53, '2025_12_05_175233_create_academies_table', 1),
(54, '2025_12_05_175234_create_academy_athletes_table', 1),
(55, '2025_12_06_000001_add_user_role_to_athletes_table', 1),
(56, '2025_12_07_000001_add_role_id_to_state_admins_table', 1),
(57, '2025_12_07_000003_create_federations_table', 1),
(58, '2025_12_05_175235_create_academy_coaches_table', 2),
(59, '2025_12_05_175236_create_academy_scientists_table', 2),
(60, '2025_12_05_175237_add_transferred_from_to_academy_athletes_table', 2),
(61, '2025_12_08_172434_create_officers_table', 3),
(62, '2025_12_09_035924_create_age_categories_table', 4),
(63, '2025_12_09_042527_create_categories_table', 5),
(64, '2025_12_09_064533_add_sports_mapping_to_state_admins_table', 6),
(65, '2025_12_09_073229_create_tournaments_table', 7),
(66, '2025_12_09_080102_change_age_category_to_json_in_tournaments_table', 8),
(67, '2025_12_09_084623_create_t_events_table', 9),
(68, '2025_12_09_092034_create_proposals_table', 10),
(69, '2025_12_09_141935_update_proposals_table_and_add_related_tables', 11),
(70, '2025_12_09_180100_make_proposals_columns_nullable', 12),
(71, '2025_12_10_093231_create_officer_proposals_table', 13),
(72, '2025_12_09_190000_add_login_fields_to_officers_table', 14),
(73, '2025_12_11_064655_add_tournament_brochure_and_scheme_fields', 15),
(74, '2025_12_11_000000_add_return_fields_to_proposals_table', 16),
(75, '2025_12_11_000001_add_admin_session_content_to_officer_proposals_table', 17),
(76, '2025_12_11_000002_add_return_step_to_proposals_table', 18),
(77, '2025_12_11_000003_add_budget_comments_to_proposals_table', 19),
(78, '2025_01_02_000001_create_proposal_return_comments_table', 20),
(79, '2025_12_20_000001_add_step_comments_to_proposals_table', 21),
(80, '2025_12_15_052306_update_user_role_enum_add_manager', 22),
(81, '2025_12_22_000001_add_section_fields_to_proposal_budget_details_table', 23),
(82, '2025_12_23_000001_add_extended_profile_fields_to_athletes_table', 24),
(83, '2025_01_15_000001_add_kit_details_and_venue_to_tournaments_table', 25),
(84, '2026_01_16_123859_add_source_and_mashal_id_to_academy_athletes_table', 26),
(85, '2025_12_12_000001_add_federation_admin_id_to_officers_table', 27),
(86, '2025_01_02_000001_drop_id_proof_column_from_athletes_table', 28),
(87, '2025_12_09_073230_add_kit_details_and_venue_to_tournaments_table', 29),
(88, '2026_01_22_153501_add_unique_constraints_to_phone_columns', 30);

-- --------------------------------------------------------

--
-- Table structure for table `officers`
--

CREATE TABLE `officers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `federation_admin_id` bigint(20) UNSIGNED DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `sports` varchar(255) NOT NULL,
  `photo` varchar(255) DEFAULT NULL,
  `email` varchar(255) NOT NULL,
  `designation` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `status` enum('active','inactive','suspended') NOT NULL DEFAULT 'active',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `officers`
--

INSERT INTO `officers` (`id`, `federation_admin_id`, `name`, `phone`, `sports`, `photo`, `email`, `designation`, `password`, `email_verified_at`, `remember_token`, `status`, `created_at`, `updated_at`) VALUES
(2, 1, 'Bihar Academy Officer', '9898989898', 'chess', NULL, 'admin@biharsports.in', 'Sports Administration', '$2y$12$y6JeHaDubLvmrISecf0M/eyAxqV6WUe8bIVIUOFxggeZW/DJZzbTC', NULL, NULL, 'active', '2025-12-08 12:12:36', '2026-01-23 07:47:33'),
(6, 1, 'Sandeep', '8798789870', 'chess', NULL, 'sandeepk92@gmail.com', 'Sports Administration', '$2y$12$UBr6woqz0bdh7s.gcywVIejeQHz5CQggyowKxJrXl7TrtQ0hzVsYi', NULL, NULL, 'active', '2026-01-20 12:08:22', '2026-01-24 07:56:49');

-- --------------------------------------------------------

--
-- Table structure for table `officer_proposals`
--

CREATE TABLE `officer_proposals` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `officer_proposal_id` varchar(255) NOT NULL,
  `original_proposal_id` bigint(20) UNSIGNED NOT NULL,
  `officer_id` bigint(20) UNSIGNED NOT NULL,
  `proposal_head_name` varchar(255) NOT NULL,
  `category` varchar(255) DEFAULT NULL,
  `start_date` date DEFAULT NULL,
  `end_date` date DEFAULT NULL,
  `proposed_budget` decimal(15,2) NOT NULL,
  `tournament_name` varchar(255) DEFAULT NULL,
  `sport` varchar(255) DEFAULT NULL,
  `status` enum('pending','in_progress','approved','rejected') NOT NULL DEFAULT 'pending',
  `current_role` varchar(255) DEFAULT NULL,
  `tournament_id` bigint(20) UNSIGNED DEFAULT NULL,
  `stakeholders_data` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`stakeholders_data`)),
  `budget_details_data` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`budget_details_data`)),
  `officer_remarks` text DEFAULT NULL,
  `admin_session_content` longtext DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `officer_proposals`
--

INSERT INTO `officer_proposals` (`id`, `officer_proposal_id`, `original_proposal_id`, `officer_id`, `proposal_head_name`, `category`, `start_date`, `end_date`, `proposed_budget`, `tournament_name`, `sport`, `status`, `current_role`, `tournament_id`, `stakeholders_data`, `budget_details_data`, `officer_remarks`, `admin_session_content`, `created_at`, `updated_at`) VALUES
(52, 'OPR000001', 85, 6, 'Foriegn Tournament', 'Senior', '2026-01-24', '2026-01-31', 2.10, 'All India Chess', 'chess', 'pending', NULL, 1, '[{\"type\":\"athlete\",\"athlete_id\":21,\"scheme\":\"cost_to_government\"},{\"type\":\"coach\",\"athlete_id\":12,\"scheme\":\"cost_to_government\"}]', '[{\"section\":\"athlete\",\"stakeholder_type\":\"athlete\",\"unique_id\":\"athlete_1\",\"budget_head\":\"Lodging-(Single)\",\"total_players\":1,\"total_days\":1,\"currency\":\"INR\",\"rate_per_day\":0,\"conversion_rate\":1,\"total_amount\":0},{\"section\":\"athlete\",\"stakeholder_type\":\"athlete\",\"unique_id\":\"athlete_2\",\"budget_head\":\"Insurance\",\"total_players\":1,\"total_days\":1,\"currency\":\"INR\",\"rate_per_day\":0,\"conversion_rate\":1,\"total_amount\":0},{\"section\":\"athlete\",\"stakeholder_type\":\"athlete\",\"unique_id\":\"athlete_3\",\"budget_head\":\"Boarding\\/Diet\",\"total_players\":1,\"total_days\":1,\"currency\":\"INR\",\"rate_per_day\":0,\"conversion_rate\":1,\"total_amount\":0},{\"section\":\"athlete\",\"stakeholder_type\":\"athlete\",\"unique_id\":\"athlete_4\",\"budget_head\":\"Additional Diet\",\"total_players\":1,\"total_days\":1,\"currency\":\"INR\",\"rate_per_day\":0,\"conversion_rate\":1,\"total_amount\":0},{\"section\":\"athlete\",\"stakeholder_type\":\"athlete\",\"unique_id\":\"athlete_5\",\"budget_head\":\"Travel Details\",\"total_players\":1,\"total_days\":1,\"currency\":\"INR\",\"rate_per_day\":0,\"conversion_rate\":1,\"total_amount\":0},{\"section\":\"athlete\",\"stakeholder_type\":\"athlete\",\"unique_id\":\"athlete_6\",\"budget_head\":\"Sports Kit\",\"total_players\":1,\"total_days\":1,\"currency\":\"INR\",\"rate_per_day\":0,\"conversion_rate\":1,\"total_amount\":0},{\"section\":\"athlete\",\"stakeholder_type\":\"athlete\",\"unique_id\":\"athlete_7\",\"budget_head\":\"Lodging-(Triple)\",\"total_players\":1,\"total_days\":1,\"currency\":\"INR\",\"rate_per_day\":0,\"conversion_rate\":1,\"total_amount\":0},{\"section\":\"athlete\",\"stakeholder_type\":\"athlete\",\"unique_id\":\"athlete_8\",\"budget_head\":\"OPA\",\"total_players\":1,\"total_days\":1,\"currency\":\"INR\",\"rate_per_day\":0,\"conversion_rate\":1,\"total_amount\":0},{\"section\":\"athlete\",\"stakeholder_type\":\"athlete\",\"unique_id\":\"athlete_9\",\"budget_head\":\"Local Transport (Abroad)\",\"total_players\":1,\"total_days\":1,\"currency\":\"INR\",\"rate_per_day\":0,\"conversion_rate\":1,\"total_amount\":0},{\"section\":\"athlete\",\"stakeholder_type\":\"athlete\",\"unique_id\":\"athlete_10\",\"budget_head\":\"Equipment\\/Consumable\",\"total_players\":1,\"total_days\":1,\"currency\":\"INR\",\"rate_per_day\":0,\"conversion_rate\":1,\"total_amount\":0},{\"section\":\"athlete\",\"stakeholder_type\":\"athlete\",\"unique_id\":\"athlete_11\",\"budget_head\":\"Insurance - Personal Accident\",\"total_players\":1,\"total_days\":1,\"currency\":\"INR\",\"rate_per_day\":0,\"conversion_rate\":1,\"total_amount\":0},{\"section\":\"athlete\",\"stakeholder_type\":\"athlete\",\"unique_id\":\"athlete_12\",\"budget_head\":\"Entry Fee For Event\",\"total_players\":1,\"total_days\":1,\"currency\":\"INR\",\"rate_per_day\":0,\"conversion_rate\":1,\"total_amount\":0},{\"section\":\"athlete\",\"stakeholder_type\":\"athlete\",\"unique_id\":\"athlete_13\",\"budget_head\":\"Visa Fee\",\"total_players\":1,\"total_days\":1,\"currency\":\"INR\",\"rate_per_day\":0,\"conversion_rate\":1,\"total_amount\":0},{\"section\":\"athlete\",\"stakeholder_type\":\"athlete\",\"unique_id\":\"athlete_14\",\"budget_head\":\"Extra Baggage\",\"total_players\":1,\"total_days\":1,\"currency\":\"INR\",\"rate_per_day\":0,\"conversion_rate\":1,\"total_amount\":0},{\"section\":\"athlete\",\"stakeholder_type\":\"athlete\",\"unique_id\":\"athlete_15\",\"budget_head\":\"Lodging-(Double)\",\"total_players\":1,\"total_days\":1,\"currency\":\"INR\",\"rate_per_day\":30,\"conversion_rate\":1,\"total_amount\":0.3},{\"section\":\"athlete\",\"stakeholder_type\":\"athlete\",\"unique_id\":\"athlete_16\",\"budget_head\":\"Filed of Play\",\"total_players\":1,\"total_days\":1,\"currency\":\"INR\",\"rate_per_day\":20,\"conversion_rate\":1,\"total_amount\":0.2},{\"section\":\"athlete\",\"stakeholder_type\":\"athlete\",\"unique_id\":\"athlete_17\",\"budget_head\":\"Local Transport (Domestic)\",\"total_players\":1,\"total_days\":1,\"currency\":\"INR\",\"rate_per_day\":10,\"conversion_rate\":1,\"total_amount\":0.1},{\"section\":\"coach_manager\",\"stakeholder_type\":\"coach_manager\",\"unique_id\":\"coach_manager_1\",\"budget_head\":\"Lodging-(Single)\",\"total_players\":1,\"total_days\":1,\"currency\":\"INR\",\"rate_per_day\":0,\"conversion_rate\":1,\"total_amount\":0},{\"section\":\"coach_manager\",\"stakeholder_type\":\"coach_manager\",\"unique_id\":\"coach_manager_2\",\"budget_head\":\"Insurance\",\"total_players\":1,\"total_days\":1,\"currency\":\"INR\",\"rate_per_day\":0,\"conversion_rate\":1,\"total_amount\":0},{\"section\":\"coach_manager\",\"stakeholder_type\":\"coach_manager\",\"unique_id\":\"coach_manager_3\",\"budget_head\":\"Boarding\\/Diet\",\"total_players\":1,\"total_days\":1,\"currency\":\"INR\",\"rate_per_day\":0,\"conversion_rate\":1,\"total_amount\":0},{\"section\":\"coach_manager\",\"stakeholder_type\":\"coach_manager\",\"unique_id\":\"coach_manager_4\",\"budget_head\":\"Additional Diet\",\"total_players\":1,\"total_days\":1,\"currency\":\"INR\",\"rate_per_day\":0,\"conversion_rate\":1,\"total_amount\":0},{\"section\":\"coach_manager\",\"stakeholder_type\":\"coach_manager\",\"unique_id\":\"coach_manager_5\",\"budget_head\":\"Travel Details\",\"total_players\":1,\"total_days\":1,\"currency\":\"INR\",\"rate_per_day\":0,\"conversion_rate\":1,\"total_amount\":0},{\"section\":\"coach_manager\",\"stakeholder_type\":\"coach_manager\",\"unique_id\":\"coach_manager_6\",\"budget_head\":\"Sports Kit\",\"total_players\":1,\"total_days\":1,\"currency\":\"INR\",\"rate_per_day\":0,\"conversion_rate\":1,\"total_amount\":0},{\"section\":\"coach_manager\",\"stakeholder_type\":\"coach_manager\",\"unique_id\":\"coach_manager_7\",\"budget_head\":\"Lodging-(Triple)\",\"total_players\":1,\"total_days\":1,\"currency\":\"INR\",\"rate_per_day\":0,\"conversion_rate\":1,\"total_amount\":0},{\"section\":\"coach_manager\",\"stakeholder_type\":\"coach_manager\",\"unique_id\":\"coach_manager_8\",\"budget_head\":\"OPA\",\"total_players\":1,\"total_days\":1,\"currency\":\"INR\",\"rate_per_day\":0,\"conversion_rate\":1,\"total_amount\":0},{\"section\":\"coach_manager\",\"stakeholder_type\":\"coach_manager\",\"unique_id\":\"coach_manager_9\",\"budget_head\":\"Local Transport (Abroad)\",\"total_players\":1,\"total_days\":1,\"currency\":\"INR\",\"rate_per_day\":0,\"conversion_rate\":1,\"total_amount\":0},{\"section\":\"coach_manager\",\"stakeholder_type\":\"coach_manager\",\"unique_id\":\"coach_manager_10\",\"budget_head\":\"Equipment\\/Consumable\",\"total_players\":1,\"total_days\":1,\"currency\":\"INR\",\"rate_per_day\":0,\"conversion_rate\":1,\"total_amount\":0},{\"section\":\"coach_manager\",\"stakeholder_type\":\"coach_manager\",\"unique_id\":\"coach_manager_11\",\"budget_head\":\"Insurance - Personal Accident\",\"total_players\":1,\"total_days\":1,\"currency\":\"INR\",\"rate_per_day\":0,\"conversion_rate\":1,\"total_amount\":0},{\"section\":\"coach_manager\",\"stakeholder_type\":\"coach_manager\",\"unique_id\":\"coach_manager_12\",\"budget_head\":\"Entry Fee For Event\",\"total_players\":1,\"total_days\":1,\"currency\":\"INR\",\"rate_per_day\":0,\"conversion_rate\":1,\"total_amount\":0},{\"section\":\"coach_manager\",\"stakeholder_type\":\"coach_manager\",\"unique_id\":\"coach_manager_13\",\"budget_head\":\"Visa Fee\",\"total_players\":1,\"total_days\":1,\"currency\":\"INR\",\"rate_per_day\":0,\"conversion_rate\":1,\"total_amount\":0},{\"section\":\"coach_manager\",\"stakeholder_type\":\"coach_manager\",\"unique_id\":\"coach_manager_14\",\"budget_head\":\"Extra Baggage\",\"total_players\":1,\"total_days\":1,\"currency\":\"INR\",\"rate_per_day\":0,\"conversion_rate\":1,\"total_amount\":0},{\"section\":\"coach_manager\",\"stakeholder_type\":\"coach_manager\",\"unique_id\":\"coach_manager_15\",\"budget_head\":\"Lodging-(Double)\",\"total_players\":1,\"total_days\":1,\"currency\":\"INR\",\"rate_per_day\":60,\"conversion_rate\":1,\"total_amount\":0.6},{\"section\":\"coach_manager\",\"stakeholder_type\":\"coach_manager\",\"unique_id\":\"coach_manager_16\",\"budget_head\":\"Filed of Play\",\"total_players\":1,\"total_days\":1,\"currency\":\"INR\",\"rate_per_day\":50,\"conversion_rate\":1,\"total_amount\":0.5},{\"section\":\"coach_manager\",\"stakeholder_type\":\"coach_manager\",\"unique_id\":\"coach_manager_17\",\"budget_head\":\"Local Transport (Domestic)\",\"total_players\":1,\"total_days\":1,\"currency\":\"INR\",\"rate_per_day\":40,\"conversion_rate\":1,\"total_amount\":0.4}]', 'Step 4: accepted your porposals', '<p><img alt=\"Logo\" src=\"http://127.0.0.1:8000/images/bssalogo73.png\" style=\"height:60px; width:60px\" /></p>\r\n\r\n<p>&nbsp;</p>\r\n\r\n<p>Step 1: Basic Information</p>\r\n\r\n<table border=\"1\" cellspacing=\"0\" style=\"border-collapse:collapse; width:100%\">\r\n	<thead>\r\n		<tr>\r\n			<th style=\"background-color:#f8f9fa; text-align:center; width:40%\">Field</th>\r\n			<th style=\"background-color:#f8f9fa; text-align:center\">Value</th>\r\n		</tr>\r\n	</thead>\r\n	<tbody>\r\n		<tr>\r\n			<td style=\"background-color:#f8f9fa; border-color:#000000; border-style:solid; border-width:1px; text-align:left\">Proposal ID:</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">GEN0120260001</td>\r\n		</tr>\r\n		<tr>\r\n			<td style=\"background-color:#f8f9fa; border-color:#000000; border-style:solid; border-width:1px; text-align:left\">Proposal Head:</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">Foriegn Tournament</td>\r\n		</tr>\r\n		<tr>\r\n			<td style=\"background-color:#f8f9fa; border-color:#000000; border-style:solid; border-width:1px; text-align:left\">Tournament:</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">All India Chess</td>\r\n		</tr>\r\n		<tr>\r\n			<td style=\"background-color:#f8f9fa; border-color:#000000; border-style:solid; border-width:1px; text-align:left\">Sport:</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">chess</td>\r\n		</tr>\r\n		<tr>\r\n			<td style=\"background-color:#f8f9fa; border-color:#000000; border-style:solid; border-width:1px; text-align:left\">Category:</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">Senior</td>\r\n		</tr>\r\n		<tr>\r\n			<td style=\"background-color:#f8f9fa; border-color:#000000; border-style:solid; border-width:1px; text-align:left\">Venue:</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">Muzaffarpur National Statidum</td>\r\n		</tr>\r\n		<tr>\r\n			<td style=\"background-color:#f8f9fa; border-color:#000000; border-style:solid; border-width:1px; text-align:left\">Status:</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">pending</td>\r\n		</tr>\r\n	</tbody>\r\n</table>\r\n\r\n<p>Kit &amp; Equipment Details</p>\r\n\r\n<table border=\"1\" cellspacing=\"0\" style=\"border-collapse:collapse; width:100%\">\r\n	<thead>\r\n		<tr>\r\n			<th style=\"text-align:center\">Item</th>\r\n			<th style=\"text-align:center\">Size</th>\r\n			<th style=\"text-align:center\">Brand</th>\r\n			<th style=\"text-align:center\">Notes</th>\r\n		</tr>\r\n	</thead>\r\n	<tbody>\r\n		<tr>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">Tshirt</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">medium</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">nike</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">Blue</td>\r\n		</tr>\r\n	</tbody>\r\n</table>\r\n\r\n<p>&nbsp;</p>\r\n\r\n<p>Step 2: Stakeholders Information</p>\r\n\r\n<p>Officer Approved Stakeholders</p>\r\n\r\n<table border=\"1\" cellspacing=\"0\" style=\"border-collapse:collapse; width:100%\">\r\n	<thead>\r\n		<tr>\r\n			<th style=\"background-color:#cce7ff; text-align:center\">Type</th>\r\n			<th style=\"background-color:#cce7ff; text-align:center\">Name</th>\r\n			<th style=\"background-color:#cce7ff; text-align:center\">Unique ID</th>\r\n			<th style=\"background-color:#cce7ff; text-align:center\">Email</th>\r\n			<th style=\"background-color:#cce7ff; text-align:center\">Phone</th>\r\n			<th style=\"background-color:#cce7ff; text-align:center\">Scheme</th>\r\n		</tr>\r\n	</thead>\r\n	<tbody>\r\n		<tr>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">athlete</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">Mohan Lal Sharma</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\"><strong>BSR000008</strong></td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">N/A</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">N/A</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">Cost to Government</td>\r\n		</tr>\r\n		<tr>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">coach</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">Priya Sharma</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\"><strong>ATH000002</strong></td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">N/A</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">N/A</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">Cost to Government</td>\r\n		</tr>\r\n	</tbody>\r\n</table>\r\n\r\n<p>&nbsp;</p>\r\n\r\n<p>Step 3: Budget Details</p>\r\n<!-- Athlete Budget Section -->\r\n\r\n<p>Athlete Budget</p>\r\n<!-- Original Proposed Athlete Budget -->\r\n\r\n<p>Original Proposed</p>\r\n\r\n<table border=\"1\" cellspacing=\"0\" style=\"border-collapse:collapse; width:100%\">\r\n	<thead>\r\n		<tr>\r\n			<th>S.No</th>\r\n			<th>Budget Head</th>\r\n			<th>Players</th>\r\n			<th>Days</th>\r\n			<th>Currency</th>\r\n			<th>Rate</th>\r\n			<th>Conv. Rate</th>\r\n			<th>Total</th>\r\n		</tr>\r\n	</thead>\r\n	<tbody>\r\n		<tr>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px\">Lodging-(Single)</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">INR</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">Rs.0</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1.00</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">Rs.0</td>\r\n		</tr>\r\n		<tr>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">2</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px\">Insurance</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">INR</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">Rs.0</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1.00</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">Rs.0</td>\r\n		</tr>\r\n		<tr>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">3</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px\">Boarding/Diet</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">INR</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">Rs.0</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1.00</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">Rs.0</td>\r\n		</tr>\r\n		<tr>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">4</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px\">Additional Diet</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">INR</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">Rs.0</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1.00</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">Rs.0</td>\r\n		</tr>\r\n		<tr>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">5</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px\">Travel Details</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">INR</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">Rs.0</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1.00</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">Rs.0</td>\r\n		</tr>\r\n		<tr>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">6</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px\">Sports Kit</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">INR</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">Rs.0</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1.00</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">Rs.0</td>\r\n		</tr>\r\n		<tr>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">7</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px\">Lodging-(Triple)</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">INR</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">Rs.0</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1.00</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">Rs.0</td>\r\n		</tr>\r\n		<tr>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">8</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px\">OPA</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">INR</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">Rs.0</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1.00</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">Rs.0</td>\r\n		</tr>\r\n		<tr>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">9</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px\">Local Transport (Abroad)</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">INR</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">Rs.0</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1.00</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">Rs.0</td>\r\n		</tr>\r\n		<tr>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">10</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px\">Equipment/Consumable</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">INR</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">Rs.0</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1.00</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">Rs.0</td>\r\n		</tr>\r\n		<tr>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">11</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px\">Insurance - Personal Accident</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">INR</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">Rs.0</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1.00</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">Rs.0</td>\r\n		</tr>\r\n		<tr>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">12</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px\">Entry Fee For Event</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">INR</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">Rs.0</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1.00</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">Rs.0</td>\r\n		</tr>\r\n		<tr>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">13</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px\">Visa Fee</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">INR</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">Rs.0</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1.00</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">Rs.0</td>\r\n		</tr>\r\n		<tr>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">14</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px\">Extra Baggage</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">INR</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">Rs.0</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1.00</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">Rs.0</td>\r\n		</tr>\r\n		<tr>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">15</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px\">Lodging-(Double)</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">INR</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">Rs.30</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1.00</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">Rs.30</td>\r\n		</tr>\r\n		<tr>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">16</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px\">Filed of Play</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">INR</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">Rs.20</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1.00</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">Rs.20</td>\r\n		</tr>\r\n		<tr>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">17</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px\">Local Transport (Domestic)</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">INR</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">Rs.10</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1.00</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">Rs.10</td>\r\n		</tr>\r\n		<tr>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">&nbsp;</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:left\">Total:</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px\">&nbsp;</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px\">&nbsp;</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px\">&nbsp;</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px\">&nbsp;</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px\">&nbsp;</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">Rs. 60</td>\r\n		</tr>\r\n	</tbody>\r\n</table>\r\n\r\n<p>Officer Approved</p>\r\n\r\n<table border=\"1\" cellspacing=\"0\" style=\"border-collapse:collapse; width:100%\">\r\n	<thead>\r\n		<tr>\r\n			<th>S.No</th>\r\n			<th>Budget Head</th>\r\n			<th>Players</th>\r\n			<th>Days</th>\r\n			<th>Currency</th>\r\n			<th>Rate</th>\r\n			<th>Conv. Rate</th>\r\n			<th>Total</th>\r\n		</tr>\r\n	</thead>\r\n	<tbody>\r\n		<tr>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px\">Lodging-(Single)</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">INR</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">Rs.0</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1.00</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">Rs.0</td>\r\n		</tr>\r\n		<tr>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">2</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px\">Insurance</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">INR</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">Rs.0</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1.00</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">Rs.0</td>\r\n		</tr>\r\n		<tr>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">3</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px\">Boarding/Diet</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">INR</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">Rs.0</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1.00</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">Rs.0</td>\r\n		</tr>\r\n		<tr>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">4</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px\">Additional Diet</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">INR</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">Rs.0</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1.00</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">Rs.0</td>\r\n		</tr>\r\n		<tr>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">5</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px\">Travel Details</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">INR</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">Rs.0</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1.00</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">Rs.0</td>\r\n		</tr>\r\n		<tr>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">6</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px\">Sports Kit</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">INR</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">Rs.0</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1.00</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">Rs.0</td>\r\n		</tr>\r\n		<tr>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">7</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px\">Lodging-(Triple)</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">INR</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">Rs.0</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1.00</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">Rs.0</td>\r\n		</tr>\r\n		<tr>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">8</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px\">OPA</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">INR</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">Rs.0</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1.00</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">Rs.0</td>\r\n		</tr>\r\n		<tr>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">9</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px\">Local Transport (Abroad)</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">INR</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">Rs.0</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1.00</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">Rs.0</td>\r\n		</tr>\r\n		<tr>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">10</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px\">Equipment/Consumable</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">INR</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">Rs.0</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1.00</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">Rs.0</td>\r\n		</tr>\r\n		<tr>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">11</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px\">Insurance - Personal Accident</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">INR</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">Rs.0</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1.00</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">Rs.0</td>\r\n		</tr>\r\n		<tr>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">12</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px\">Entry Fee For Event</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">INR</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">Rs.0</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1.00</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">Rs.0</td>\r\n		</tr>\r\n		<tr>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">13</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px\">Visa Fee</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">INR</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">Rs.0</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1.00</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">Rs.0</td>\r\n		</tr>\r\n		<tr>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">14</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px\">Extra Baggage</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">INR</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">Rs.0</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1.00</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">Rs.0</td>\r\n		</tr>\r\n		<tr>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">15</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px\">Lodging-(Double)</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">INR</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">Rs.30</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1.00</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">Rs.0.3</td>\r\n		</tr>\r\n		<tr>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">16</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px\">Filed of Play</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">INR</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">Rs.20</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1.00</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">Rs.0.2</td>\r\n		</tr>\r\n		<tr>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">17</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px\">Local Transport (Domestic)</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">INR</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">Rs.10</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1.00</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">Rs.0.1</td>\r\n		</tr>\r\n		<tr>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">&nbsp;</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:left\">Total:</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px\">&nbsp;</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px\">&nbsp;</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px\">&nbsp;</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px\">&nbsp;</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px\">&nbsp;</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">Rs. 0.6</td>\r\n		</tr>\r\n	</tbody>\r\n</table>\r\n<!-- Coach/Manager Budget Section -->\r\n\r\n<p>Coach/Manager Budget</p>\r\n<!-- Original Proposed Coach/Manager Budget -->\r\n\r\n<p>Original Proposed</p>\r\n\r\n<table border=\"1\" cellspacing=\"0\" style=\"border-collapse:collapse; width:100%\">\r\n	<thead>\r\n		<tr>\r\n			<th>S.No</th>\r\n			<th>Budget Head</th>\r\n			<th>Coach/Manager</th>\r\n			<th>Days</th>\r\n			<th>Currency</th>\r\n			<th>Rate</th>\r\n			<th>Conv. Rate</th>\r\n			<th>Total</th>\r\n		</tr>\r\n	</thead>\r\n	<tbody>\r\n		<tr>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px\">Lodging-(Single)</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">INR</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">Rs.0</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1.00</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">Rs.0</td>\r\n		</tr>\r\n		<tr>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">2</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px\">Insurance</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">INR</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">Rs.0</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1.00</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">Rs.0</td>\r\n		</tr>\r\n		<tr>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">3</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px\">Boarding/Diet</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">INR</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">Rs.0</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1.00</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">Rs.0</td>\r\n		</tr>\r\n		<tr>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">4</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px\">Additional Diet</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">INR</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">Rs.0</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1.00</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">Rs.0</td>\r\n		</tr>\r\n		<tr>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">5</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px\">Travel Details</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">INR</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">Rs.0</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1.00</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">Rs.0</td>\r\n		</tr>\r\n		<tr>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">6</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px\">Sports Kit</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">INR</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">Rs.0</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1.00</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">Rs.0</td>\r\n		</tr>\r\n		<tr>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">7</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px\">Lodging-(Triple)</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">INR</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">Rs.0</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1.00</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">Rs.0</td>\r\n		</tr>\r\n		<tr>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">8</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px\">OPA</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">INR</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">Rs.0</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1.00</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">Rs.0</td>\r\n		</tr>\r\n		<tr>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">9</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px\">Local Transport (Abroad)</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">INR</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">Rs.0</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1.00</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">Rs.0</td>\r\n		</tr>\r\n		<tr>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">10</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px\">Equipment/Consumable</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">INR</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">Rs.0</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1.00</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">Rs.0</td>\r\n		</tr>\r\n		<tr>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">11</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px\">Insurance - Personal Accident</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">INR</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">Rs.0</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1.00</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">Rs.0</td>\r\n		</tr>\r\n		<tr>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">12</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px\">Entry Fee For Event</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">INR</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">Rs.0</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1.00</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">Rs.0</td>\r\n		</tr>\r\n		<tr>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">13</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px\">Visa Fee</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">INR</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">Rs.0</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1.00</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">Rs.0</td>\r\n		</tr>\r\n		<tr>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">14</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px\">Extra Baggage</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">INR</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">Rs.0</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1.00</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">Rs.0</td>\r\n		</tr>\r\n		<tr>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">15</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px\">Lodging-(Double)</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">INR</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">Rs.60</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1.00</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">Rs.60</td>\r\n		</tr>\r\n		<tr>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">16</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px\">Filed of Play</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">INR</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">Rs.50</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1.00</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">Rs.50</td>\r\n		</tr>\r\n		<tr>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">17</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px\">Local Transport (Domestic)</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">INR</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">Rs.40</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1.00</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">Rs.40</td>\r\n		</tr>\r\n		<tr>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">&nbsp;</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:left\">Total:</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px\">&nbsp;</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px\">&nbsp;</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px\">&nbsp;</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px\">&nbsp;</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px\">&nbsp;</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">Rs. 150</td>\r\n		</tr>\r\n	</tbody>\r\n</table>\r\n\r\n<p>Officer Approved</p>\r\n\r\n<table border=\"1\" cellspacing=\"0\" style=\"border-collapse:collapse; width:100%\">\r\n	<thead>\r\n		<tr>\r\n			<th>S.No</th>\r\n			<th>Budget Head</th>\r\n			<th>Coach/Manager</th>\r\n			<th>Days</th>\r\n			<th>Currency</th>\r\n			<th>Rate</th>\r\n			<th>Conv. Rate</th>\r\n			<th>Total</th>\r\n		</tr>\r\n	</thead>\r\n	<tbody>\r\n		<tr>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px\">Lodging-(Single)</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">INR</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">Rs.0</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1.00</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">Rs.0</td>\r\n		</tr>\r\n		<tr>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">2</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px\">Insurance</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">INR</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">Rs.0</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1.00</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">Rs.0</td>\r\n		</tr>\r\n		<tr>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">3</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px\">Boarding/Diet</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">INR</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">Rs.0</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1.00</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">Rs.0</td>\r\n		</tr>\r\n		<tr>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">4</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px\">Additional Diet</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">INR</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">Rs.0</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1.00</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">Rs.0</td>\r\n		</tr>\r\n		<tr>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">5</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px\">Travel Details</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">INR</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">Rs.0</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1.00</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">Rs.0</td>\r\n		</tr>\r\n		<tr>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">6</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px\">Sports Kit</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">INR</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">Rs.0</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1.00</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">Rs.0</td>\r\n		</tr>\r\n		<tr>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">7</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px\">Lodging-(Triple)</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">INR</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">Rs.0</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1.00</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">Rs.0</td>\r\n		</tr>\r\n		<tr>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">8</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px\">OPA</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">INR</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">Rs.0</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1.00</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">Rs.0</td>\r\n		</tr>\r\n		<tr>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">9</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px\">Local Transport (Abroad)</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">INR</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">Rs.0</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1.00</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">Rs.0</td>\r\n		</tr>\r\n		<tr>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">10</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px\">Equipment/Consumable</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">INR</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">Rs.0</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1.00</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">Rs.0</td>\r\n		</tr>\r\n		<tr>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">11</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px\">Insurance - Personal Accident</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">INR</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">Rs.0</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1.00</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">Rs.0</td>\r\n		</tr>\r\n		<tr>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">12</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px\">Entry Fee For Event</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">INR</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">Rs.0</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1.00</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">Rs.0</td>\r\n		</tr>\r\n		<tr>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">13</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px\">Visa Fee</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">INR</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">Rs.0</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1.00</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">Rs.0</td>\r\n		</tr>\r\n		<tr>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">14</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px\">Extra Baggage</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">INR</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">Rs.0</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1.00</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">Rs.0</td>\r\n		</tr>\r\n		<tr>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">15</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px\">Lodging-(Double)</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">INR</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">Rs.60</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1.00</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">Rs.0.6</td>\r\n		</tr>\r\n		<tr>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">16</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px\">Filed of Play</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">INR</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">Rs.50</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1.00</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">Rs.0.5</td>\r\n		</tr>\r\n		<tr>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">17</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px\">Local Transport (Domestic)</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">INR</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">Rs.40</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1.00</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">Rs.0.4</td>\r\n		</tr>\r\n		<tr>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">&nbsp;</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:left\">Total:</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px\">&nbsp;</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px\">&nbsp;</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px\">&nbsp;</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px\">&nbsp;</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px\">&nbsp;</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">Rs. 1.5</td>\r\n		</tr>\r\n	</tbody>\r\n</table>\r\n<!-- Total Summary Section -->\r\n\r\n<p>Budget Summary</p>\r\n\r\n<p><strong>Total NSF:</strong> Rs. 210</p>\r\n\r\n<p><strong>Total Officer:</strong> Rs. 2.1</p>', '2026-01-23 08:06:39', '2026-01-23 08:06:39');
INSERT INTO `officer_proposals` (`id`, `officer_proposal_id`, `original_proposal_id`, `officer_id`, `proposal_head_name`, `category`, `start_date`, `end_date`, `proposed_budget`, `tournament_name`, `sport`, `status`, `current_role`, `tournament_id`, `stakeholders_data`, `budget_details_data`, `officer_remarks`, `admin_session_content`, `created_at`, `updated_at`) VALUES
(53, 'OPR000053', 87, 6, 'National Championship', 'Senior', '2026-01-24', '2026-01-31', 670.00, 'All India Chess', 'chess', 'pending', NULL, 1, '[{\"type\":\"athlete\",\"athlete_id\":13,\"scheme\":\"cost_to_government\"}]', '[{\"section\":\"athlete\",\"stakeholder_type\":\"athlete\",\"unique_id\":\"athlete_1\",\"budget_head\":\"Lodging-(Single)\",\"total_players\":1,\"total_days\":1,\"currency\":\"INR\",\"rate_per_day\":0,\"conversion_rate\":1,\"total_amount\":0},{\"section\":\"athlete\",\"stakeholder_type\":\"athlete\",\"unique_id\":\"athlete_2\",\"budget_head\":\"Insurance\",\"total_players\":1,\"total_days\":1,\"currency\":\"INR\",\"rate_per_day\":0,\"conversion_rate\":1,\"total_amount\":0},{\"section\":\"athlete\",\"stakeholder_type\":\"athlete\",\"unique_id\":\"athlete_3\",\"budget_head\":\"Boarding\\/Diet\",\"total_players\":1,\"total_days\":1,\"currency\":\"INR\",\"rate_per_day\":0,\"conversion_rate\":1,\"total_amount\":0},{\"section\":\"athlete\",\"stakeholder_type\":\"athlete\",\"unique_id\":\"athlete_4\",\"budget_head\":\"Additional Diet\",\"total_players\":1,\"total_days\":1,\"currency\":\"INR\",\"rate_per_day\":0,\"conversion_rate\":1,\"total_amount\":0},{\"section\":\"athlete\",\"stakeholder_type\":\"athlete\",\"unique_id\":\"athlete_5\",\"budget_head\":\"Travel Details\",\"total_players\":1,\"total_days\":1,\"currency\":\"INR\",\"rate_per_day\":0,\"conversion_rate\":1,\"total_amount\":0},{\"section\":\"athlete\",\"stakeholder_type\":\"athlete\",\"unique_id\":\"athlete_6\",\"budget_head\":\"Sports Kit\",\"total_players\":1,\"total_days\":1,\"currency\":\"INR\",\"rate_per_day\":0,\"conversion_rate\":1,\"total_amount\":0},{\"section\":\"athlete\",\"stakeholder_type\":\"athlete\",\"unique_id\":\"athlete_7\",\"budget_head\":\"Lodging-(Triple)\",\"total_players\":1,\"total_days\":1,\"currency\":\"INR\",\"rate_per_day\":0,\"conversion_rate\":1,\"total_amount\":0},{\"section\":\"athlete\",\"stakeholder_type\":\"athlete\",\"unique_id\":\"athlete_8\",\"budget_head\":\"OPA\",\"total_players\":1,\"total_days\":1,\"currency\":\"INR\",\"rate_per_day\":0,\"conversion_rate\":1,\"total_amount\":0},{\"section\":\"athlete\",\"stakeholder_type\":\"athlete\",\"unique_id\":\"athlete_9\",\"budget_head\":\"Local Transport (Abroad)\",\"total_players\":1,\"total_days\":1,\"currency\":\"INR\",\"rate_per_day\":0,\"conversion_rate\":1,\"total_amount\":0},{\"section\":\"athlete\",\"stakeholder_type\":\"athlete\",\"unique_id\":\"athlete_10\",\"budget_head\":\"Equipment\\/Consumable\",\"total_players\":1,\"total_days\":1,\"currency\":\"INR\",\"rate_per_day\":0,\"conversion_rate\":1,\"total_amount\":0},{\"section\":\"athlete\",\"stakeholder_type\":\"athlete\",\"unique_id\":\"athlete_11\",\"budget_head\":\"Insurance - Personal Accident\",\"total_players\":1,\"total_days\":1,\"currency\":\"INR\",\"rate_per_day\":0,\"conversion_rate\":1,\"total_amount\":0},{\"section\":\"athlete\",\"stakeholder_type\":\"athlete\",\"unique_id\":\"athlete_12\",\"budget_head\":\"Entry Fee For Event\",\"total_players\":1,\"total_days\":1,\"currency\":\"INR\",\"rate_per_day\":0,\"conversion_rate\":1,\"total_amount\":0},{\"section\":\"athlete\",\"stakeholder_type\":\"athlete\",\"unique_id\":\"athlete_13\",\"budget_head\":\"Visa Fee\",\"total_players\":1,\"total_days\":1,\"currency\":\"INR\",\"rate_per_day\":0,\"conversion_rate\":1,\"total_amount\":0},{\"section\":\"athlete\",\"stakeholder_type\":\"athlete\",\"unique_id\":\"athlete_14\",\"budget_head\":\"Extra Baggage\",\"total_players\":1,\"total_days\":1,\"currency\":\"INR\",\"rate_per_day\":0,\"conversion_rate\":1,\"total_amount\":0},{\"section\":\"athlete\",\"stakeholder_type\":\"athlete\",\"unique_id\":\"athlete_15\",\"budget_head\":\"Lodging-(Double)\",\"total_players\":1,\"total_days\":1,\"currency\":\"INR\",\"rate_per_day\":60,\"conversion_rate\":1,\"total_amount\":60},{\"section\":\"athlete\",\"stakeholder_type\":\"athlete\",\"unique_id\":\"athlete_16\",\"budget_head\":\"Filed of Play\",\"total_players\":1,\"total_days\":1,\"currency\":\"INR\",\"rate_per_day\":60,\"conversion_rate\":1,\"total_amount\":60},{\"section\":\"athlete\",\"stakeholder_type\":\"athlete\",\"unique_id\":\"athlete_17\",\"budget_head\":\"Local Transport (Domestic)\",\"total_players\":1,\"total_days\":1,\"currency\":\"INR\",\"rate_per_day\":550,\"conversion_rate\":1,\"total_amount\":550}]', 'Step 4: ok', '<p><img alt=\"Logo\" src=\"http://127.0.0.1:8000/images/bssalogo73.png\" style=\"height:60px; width:60px\" /></p>\r\n\r\n<p>&nbsp;</p>\r\n\r\n<p>Step 1: Basic Information</p>\r\n\r\n<table border=\"1\" cellspacing=\"0\" style=\"border-collapse:collapse; width:100%\">\r\n	<thead>\r\n		<tr>\r\n			<th style=\"background-color:#f8f9fa; text-align:center; width:40%\">Field</th>\r\n			<th style=\"background-color:#f8f9fa; text-align:center\">Value</th>\r\n		</tr>\r\n	</thead>\r\n	<tbody>\r\n		<tr>\r\n			<td style=\"background-color:#f8f9fa; border-color:#000000; border-style:solid; border-width:1px; text-align:left\">Proposal ID:</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">GEN0120260003</td>\r\n		</tr>\r\n		<tr>\r\n			<td style=\"background-color:#f8f9fa; border-color:#000000; border-style:solid; border-width:1px; text-align:left\">Proposal Head:</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">National Championship</td>\r\n		</tr>\r\n		<tr>\r\n			<td style=\"background-color:#f8f9fa; border-color:#000000; border-style:solid; border-width:1px; text-align:left\">Tournament:</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">All India Chess</td>\r\n		</tr>\r\n		<tr>\r\n			<td style=\"background-color:#f8f9fa; border-color:#000000; border-style:solid; border-width:1px; text-align:left\">Sport:</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">chess</td>\r\n		</tr>\r\n		<tr>\r\n			<td style=\"background-color:#f8f9fa; border-color:#000000; border-style:solid; border-width:1px; text-align:left\">Category:</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">Senior</td>\r\n		</tr>\r\n		<tr>\r\n			<td style=\"background-color:#f8f9fa; border-color:#000000; border-style:solid; border-width:1px; text-align:left\">Venue:</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">Muzaffarpur National Statidum</td>\r\n		</tr>\r\n		<tr>\r\n			<td style=\"background-color:#f8f9fa; border-color:#000000; border-style:solid; border-width:1px; text-align:left\">Status:</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">pending</td>\r\n		</tr>\r\n	</tbody>\r\n</table>\r\n\r\n<p>Kit &amp; Equipment Details</p>\r\n\r\n<table border=\"1\" cellspacing=\"0\" style=\"border-collapse:collapse; width:100%\">\r\n	<thead>\r\n		<tr>\r\n			<th style=\"text-align:center\">Item</th>\r\n			<th style=\"text-align:center\">Size</th>\r\n			<th style=\"text-align:center\">Brand</th>\r\n			<th style=\"text-align:center\">Notes</th>\r\n		</tr>\r\n	</thead>\r\n	<tbody>\r\n		<tr>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">Tshirt</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">medium</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">nike</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">Blue</td>\r\n		</tr>\r\n	</tbody>\r\n</table>\r\n\r\n<p>&nbsp;</p>\r\n\r\n<p>Step 2: Stakeholders Information</p>\r\n\r\n<p>Officer Approved Stakeholders</p>\r\n\r\n<table border=\"1\" cellspacing=\"0\" style=\"border-collapse:collapse; width:100%\">\r\n	<thead>\r\n		<tr>\r\n			<th style=\"background-color:#cce7ff; text-align:center\">Type</th>\r\n			<th style=\"background-color:#cce7ff; text-align:center\">Name</th>\r\n			<th style=\"background-color:#cce7ff; text-align:center\">Unique ID</th>\r\n			<th style=\"background-color:#cce7ff; text-align:center\">Email</th>\r\n			<th style=\"background-color:#cce7ff; text-align:center\">Phone</th>\r\n			<th style=\"background-color:#cce7ff; text-align:center\">Scheme</th>\r\n		</tr>\r\n	</thead>\r\n	<tbody>\r\n		<tr>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">athlete</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">Amit Kumar Yadav</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\"><strong>ATH000003</strong></td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">N/A</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">N/A</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">Cost to Government</td>\r\n		</tr>\r\n	</tbody>\r\n</table>\r\n\r\n<p>&nbsp;</p>\r\n\r\n<p>Step 3: Budget Details</p>\r\n<!-- Athlete Budget Section -->\r\n\r\n<p>Athlete Budget</p>\r\n<!-- Original Proposed Athlete Budget -->\r\n\r\n<p>Original Proposed</p>\r\n\r\n<table border=\"1\" cellspacing=\"0\" style=\"border-collapse:collapse; width:100%\">\r\n	<thead>\r\n		<tr>\r\n			<th>S.No</th>\r\n			<th>Budget Head</th>\r\n			<th>Players</th>\r\n			<th>Days</th>\r\n			<th>Currency</th>\r\n			<th>Rate</th>\r\n			<th>Conv. Rate</th>\r\n			<th>Total</th>\r\n		</tr>\r\n	</thead>\r\n	<tbody>\r\n		<tr>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px\">Lodging-(Single)</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">INR</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">₹0</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1.00</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">₹0</td>\r\n		</tr>\r\n		<tr>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">2</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px\">Insurance</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">INR</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">₹0</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1.00</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">₹0</td>\r\n		</tr>\r\n		<tr>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">3</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px\">Boarding/Diet</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">INR</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">₹0</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1.00</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">₹0</td>\r\n		</tr>\r\n		<tr>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">4</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px\">Additional Diet</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">INR</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">₹0</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1.00</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">₹0</td>\r\n		</tr>\r\n		<tr>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">5</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px\">Travel Details</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">INR</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">₹0</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1.00</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">₹0</td>\r\n		</tr>\r\n		<tr>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">6</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px\">Sports Kit</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">INR</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">₹0</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1.00</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">₹0</td>\r\n		</tr>\r\n		<tr>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">7</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px\">Lodging-(Triple)</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">INR</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">₹0</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1.00</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">₹0</td>\r\n		</tr>\r\n		<tr>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">8</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px\">OPA</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">INR</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">₹0</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1.00</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">₹0</td>\r\n		</tr>\r\n		<tr>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">9</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px\">Local Transport (Abroad)</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">INR</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">₹0</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1.00</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">₹0</td>\r\n		</tr>\r\n		<tr>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">10</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px\">Equipment/Consumable</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">INR</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">₹0</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1.00</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">₹0</td>\r\n		</tr>\r\n		<tr>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">11</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px\">Insurance - Personal Accident</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">INR</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">₹0</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1.00</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">₹0</td>\r\n		</tr>\r\n		<tr>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">12</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px\">Entry Fee For Event</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">INR</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">₹0</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1.00</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">₹0</td>\r\n		</tr>\r\n		<tr>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">13</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px\">Visa Fee</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">INR</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">₹0</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1.00</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">₹0</td>\r\n		</tr>\r\n		<tr>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">14</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px\">Extra Baggage</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">INR</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">₹0</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1.00</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">₹0</td>\r\n		</tr>\r\n		<tr>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">15</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px\">Lodging-(Double)</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">INR</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">₹60</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1.00</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">₹60</td>\r\n		</tr>\r\n		<tr>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">16</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px\">Filed of Play</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">INR</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">₹60</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1.00</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">₹60</td>\r\n		</tr>\r\n		<tr>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">17</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px\">Local Transport (Domestic)</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">INR</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">₹550</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1.00</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">₹550</td>\r\n		</tr>\r\n		<tr>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">&nbsp;</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:left\">Total:</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px\">&nbsp;</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px\">&nbsp;</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px\">&nbsp;</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px\">&nbsp;</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px\">&nbsp;</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">₹670</td>\r\n		</tr>\r\n	</tbody>\r\n</table>\r\n\r\n<p>Officer Approved</p>\r\n\r\n<table border=\"1\" cellspacing=\"0\" style=\"border-collapse:collapse; width:100%\">\r\n	<thead>\r\n		<tr>\r\n			<th>S.No</th>\r\n			<th>Budget Head</th>\r\n			<th>Players</th>\r\n			<th>Days</th>\r\n			<th>Currency</th>\r\n			<th>Rate</th>\r\n			<th>Conv. Rate</th>\r\n			<th>Total</th>\r\n		</tr>\r\n	</thead>\r\n	<tbody>\r\n		<tr>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px\">Lodging-(Single)</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">INR</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">₹0</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1.00</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">₹0</td>\r\n		</tr>\r\n		<tr>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">2</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px\">Insurance</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">INR</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">₹0</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1.00</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">₹0</td>\r\n		</tr>\r\n		<tr>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">3</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px\">Boarding/Diet</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">INR</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">₹0</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1.00</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">₹0</td>\r\n		</tr>\r\n		<tr>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">4</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px\">Additional Diet</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">INR</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">₹0</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1.00</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">₹0</td>\r\n		</tr>\r\n		<tr>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">5</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px\">Travel Details</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">INR</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">₹0</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1.00</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">₹0</td>\r\n		</tr>\r\n		<tr>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">6</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px\">Sports Kit</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">INR</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">₹0</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1.00</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">₹0</td>\r\n		</tr>\r\n		<tr>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">7</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px\">Lodging-(Triple)</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">INR</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">₹0</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1.00</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">₹0</td>\r\n		</tr>\r\n		<tr>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">8</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px\">OPA</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">INR</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">₹0</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1.00</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">₹0</td>\r\n		</tr>\r\n		<tr>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">9</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px\">Local Transport (Abroad)</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">INR</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">₹0</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1.00</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">₹0</td>\r\n		</tr>\r\n		<tr>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">10</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px\">Equipment/Consumable</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">INR</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">₹0</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1.00</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">₹0</td>\r\n		</tr>\r\n		<tr>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">11</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px\">Insurance - Personal Accident</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">INR</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">₹0</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1.00</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">₹0</td>\r\n		</tr>\r\n		<tr>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">12</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px\">Entry Fee For Event</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">INR</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">₹0</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1.00</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">₹0</td>\r\n		</tr>\r\n		<tr>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">13</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px\">Visa Fee</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">INR</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">₹0</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1.00</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">₹0</td>\r\n		</tr>\r\n		<tr>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">14</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px\">Extra Baggage</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">INR</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">₹0</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1.00</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">₹0</td>\r\n		</tr>\r\n		<tr>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">15</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px\">Lodging-(Double)</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">INR</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">₹60</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1.00</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">₹60</td>\r\n		</tr>\r\n		<tr>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">16</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px\">Filed of Play</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">INR</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">₹60</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1.00</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">₹60</td>\r\n		</tr>\r\n		<tr>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">17</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px\">Local Transport (Domestic)</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">INR</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">₹550</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1.00</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">₹550</td>\r\n		</tr>\r\n		<tr>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">&nbsp;</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:left\">Total:</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px\">&nbsp;</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px\">&nbsp;</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px\">&nbsp;</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px\">&nbsp;</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px\">&nbsp;</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">₹670</td>\r\n		</tr>\r\n	</tbody>\r\n</table>\r\n<!-- Coach/Manager Budget Section -->\r\n\r\n<p>Coach/Manager Budget</p>\r\n<!-- Original Proposed Coach/Manager Budget -->\r\n\r\n<p>Original Proposed</p>\r\n\r\n<p>No coach/manager budget items</p>\r\n\r\n<p>Officer Approved</p>\r\n\r\n<p>No officer approved coach/manager budget items</p>\r\n<!-- Total Summary Section -->\r\n\r\n<p>Budget Summary</p>\r\n\r\n<p><strong>Total NSF:</strong> ₹670</p>\r\n\r\n<p><strong>Total Officer:</strong> ₹670</p>', '2026-01-23 10:34:08', '2026-01-23 10:34:08');
INSERT INTO `officer_proposals` (`id`, `officer_proposal_id`, `original_proposal_id`, `officer_id`, `proposal_head_name`, `category`, `start_date`, `end_date`, `proposed_budget`, `tournament_name`, `sport`, `status`, `current_role`, `tournament_id`, `stakeholders_data`, `budget_details_data`, `officer_remarks`, `admin_session_content`, `created_at`, `updated_at`) VALUES
(54, 'OPR000054', 86, 6, 'International competition in india', 'Senior', '2026-01-24', '2026-01-31', 600.00, 'All India Chess', 'chess', 'pending', NULL, 1, '[{\"type\":\"athlete\",\"athlete_id\":13,\"scheme\":\"cost_to_government\"},{\"type\":\"athlete\",\"athlete_id\":21,\"scheme\":\"cost_to_government\"},{\"type\":\"coach\",\"athlete_id\":12,\"scheme\":\"cost_to_government\"}]', '[{\"section\":\"athlete\",\"stakeholder_type\":\"athlete\",\"unique_id\":\"athlete_1\",\"budget_head\":\"Lodging-(Single)\",\"total_players\":2,\"total_days\":1,\"currency\":\"INR\",\"rate_per_day\":0,\"conversion_rate\":1,\"total_amount\":0},{\"section\":\"athlete\",\"stakeholder_type\":\"athlete\",\"unique_id\":\"athlete_2\",\"budget_head\":\"Insurance\",\"total_players\":2,\"total_days\":1,\"currency\":\"INR\",\"rate_per_day\":0,\"conversion_rate\":1,\"total_amount\":0},{\"section\":\"athlete\",\"stakeholder_type\":\"athlete\",\"unique_id\":\"athlete_3\",\"budget_head\":\"Boarding\\/Diet\",\"total_players\":2,\"total_days\":1,\"currency\":\"INR\",\"rate_per_day\":0,\"conversion_rate\":1,\"total_amount\":0},{\"section\":\"athlete\",\"stakeholder_type\":\"athlete\",\"unique_id\":\"athlete_4\",\"budget_head\":\"Additional Diet\",\"total_players\":2,\"total_days\":1,\"currency\":\"INR\",\"rate_per_day\":0,\"conversion_rate\":1,\"total_amount\":0},{\"section\":\"athlete\",\"stakeholder_type\":\"athlete\",\"unique_id\":\"athlete_5\",\"budget_head\":\"Travel Details\",\"total_players\":2,\"total_days\":1,\"currency\":\"INR\",\"rate_per_day\":0,\"conversion_rate\":1,\"total_amount\":0},{\"section\":\"athlete\",\"stakeholder_type\":\"athlete\",\"unique_id\":\"athlete_6\",\"budget_head\":\"Sports Kit\",\"total_players\":2,\"total_days\":1,\"currency\":\"INR\",\"rate_per_day\":0,\"conversion_rate\":1,\"total_amount\":0},{\"section\":\"athlete\",\"stakeholder_type\":\"athlete\",\"unique_id\":\"athlete_7\",\"budget_head\":\"Lodging-(Triple)\",\"total_players\":2,\"total_days\":1,\"currency\":\"INR\",\"rate_per_day\":0,\"conversion_rate\":1,\"total_amount\":0},{\"section\":\"athlete\",\"stakeholder_type\":\"athlete\",\"unique_id\":\"athlete_8\",\"budget_head\":\"OPA\",\"total_players\":2,\"total_days\":1,\"currency\":\"INR\",\"rate_per_day\":0,\"conversion_rate\":1,\"total_amount\":0},{\"section\":\"athlete\",\"stakeholder_type\":\"athlete\",\"unique_id\":\"athlete_9\",\"budget_head\":\"Local Transport (Abroad)\",\"total_players\":2,\"total_days\":1,\"currency\":\"INR\",\"rate_per_day\":0,\"conversion_rate\":1,\"total_amount\":0},{\"section\":\"athlete\",\"stakeholder_type\":\"athlete\",\"unique_id\":\"athlete_10\",\"budget_head\":\"Equipment\\/Consumable\",\"total_players\":2,\"total_days\":1,\"currency\":\"INR\",\"rate_per_day\":0,\"conversion_rate\":1,\"total_amount\":0},{\"section\":\"athlete\",\"stakeholder_type\":\"athlete\",\"unique_id\":\"athlete_11\",\"budget_head\":\"Insurance - Personal Accident\",\"total_players\":2,\"total_days\":1,\"currency\":\"INR\",\"rate_per_day\":0,\"conversion_rate\":1,\"total_amount\":0},{\"section\":\"athlete\",\"stakeholder_type\":\"athlete\",\"unique_id\":\"athlete_12\",\"budget_head\":\"Entry Fee For Event\",\"total_players\":2,\"total_days\":1,\"currency\":\"INR\",\"rate_per_day\":0,\"conversion_rate\":1,\"total_amount\":0},{\"section\":\"athlete\",\"stakeholder_type\":\"athlete\",\"unique_id\":\"athlete_13\",\"budget_head\":\"Visa Fee\",\"total_players\":2,\"total_days\":1,\"currency\":\"INR\",\"rate_per_day\":0,\"conversion_rate\":1,\"total_amount\":0},{\"section\":\"athlete\",\"stakeholder_type\":\"athlete\",\"unique_id\":\"athlete_14\",\"budget_head\":\"Extra Baggage\",\"total_players\":2,\"total_days\":1,\"currency\":\"INR\",\"rate_per_day\":0,\"conversion_rate\":1,\"total_amount\":0},{\"section\":\"athlete\",\"stakeholder_type\":\"athlete\",\"unique_id\":\"athlete_15\",\"budget_head\":\"Lodging-(Double)\",\"total_players\":2,\"total_days\":1,\"currency\":\"INR\",\"rate_per_day\":20,\"conversion_rate\":1,\"total_amount\":40},{\"section\":\"athlete\",\"stakeholder_type\":\"athlete\",\"unique_id\":\"athlete_16\",\"budget_head\":\"Filed of Play\",\"total_players\":2,\"total_days\":1,\"currency\":\"INR\",\"rate_per_day\":20,\"conversion_rate\":1,\"total_amount\":40},{\"section\":\"athlete\",\"stakeholder_type\":\"athlete\",\"unique_id\":\"athlete_17\",\"budget_head\":\"Local Transport (Domestic)\",\"total_players\":2,\"total_days\":1,\"currency\":\"INR\",\"rate_per_day\":20,\"conversion_rate\":1,\"total_amount\":40},{\"section\":\"coach_manager\",\"stakeholder_type\":\"coach_manager\",\"unique_id\":\"coach_manager_1\",\"budget_head\":\"Lodging-(Single)\",\"total_players\":1,\"total_days\":1,\"currency\":\"INR\",\"rate_per_day\":0,\"conversion_rate\":1,\"total_amount\":0},{\"section\":\"coach_manager\",\"stakeholder_type\":\"coach_manager\",\"unique_id\":\"coach_manager_2\",\"budget_head\":\"Insurance\",\"total_players\":1,\"total_days\":1,\"currency\":\"INR\",\"rate_per_day\":0,\"conversion_rate\":1,\"total_amount\":0},{\"section\":\"coach_manager\",\"stakeholder_type\":\"coach_manager\",\"unique_id\":\"coach_manager_3\",\"budget_head\":\"Boarding\\/Diet\",\"total_players\":1,\"total_days\":1,\"currency\":\"INR\",\"rate_per_day\":0,\"conversion_rate\":1,\"total_amount\":0},{\"section\":\"coach_manager\",\"stakeholder_type\":\"coach_manager\",\"unique_id\":\"coach_manager_4\",\"budget_head\":\"Additional Diet\",\"total_players\":1,\"total_days\":1,\"currency\":\"INR\",\"rate_per_day\":0,\"conversion_rate\":1,\"total_amount\":0},{\"section\":\"coach_manager\",\"stakeholder_type\":\"coach_manager\",\"unique_id\":\"coach_manager_5\",\"budget_head\":\"Travel Details\",\"total_players\":1,\"total_days\":1,\"currency\":\"INR\",\"rate_per_day\":0,\"conversion_rate\":1,\"total_amount\":0},{\"section\":\"coach_manager\",\"stakeholder_type\":\"coach_manager\",\"unique_id\":\"coach_manager_6\",\"budget_head\":\"Sports Kit\",\"total_players\":1,\"total_days\":1,\"currency\":\"INR\",\"rate_per_day\":0,\"conversion_rate\":1,\"total_amount\":0},{\"section\":\"coach_manager\",\"stakeholder_type\":\"coach_manager\",\"unique_id\":\"coach_manager_7\",\"budget_head\":\"Lodging-(Triple)\",\"total_players\":1,\"total_days\":1,\"currency\":\"INR\",\"rate_per_day\":0,\"conversion_rate\":1,\"total_amount\":0},{\"section\":\"coach_manager\",\"stakeholder_type\":\"coach_manager\",\"unique_id\":\"coach_manager_8\",\"budget_head\":\"OPA\",\"total_players\":1,\"total_days\":1,\"currency\":\"INR\",\"rate_per_day\":0,\"conversion_rate\":1,\"total_amount\":0},{\"section\":\"coach_manager\",\"stakeholder_type\":\"coach_manager\",\"unique_id\":\"coach_manager_9\",\"budget_head\":\"Local Transport (Abroad)\",\"total_players\":1,\"total_days\":1,\"currency\":\"INR\",\"rate_per_day\":0,\"conversion_rate\":1,\"total_amount\":0},{\"section\":\"coach_manager\",\"stakeholder_type\":\"coach_manager\",\"unique_id\":\"coach_manager_10\",\"budget_head\":\"Equipment\\/Consumable\",\"total_players\":1,\"total_days\":1,\"currency\":\"INR\",\"rate_per_day\":0,\"conversion_rate\":1,\"total_amount\":0},{\"section\":\"coach_manager\",\"stakeholder_type\":\"coach_manager\",\"unique_id\":\"coach_manager_11\",\"budget_head\":\"Insurance - Personal Accident\",\"total_players\":1,\"total_days\":1,\"currency\":\"INR\",\"rate_per_day\":0,\"conversion_rate\":1,\"total_amount\":0},{\"section\":\"coach_manager\",\"stakeholder_type\":\"coach_manager\",\"unique_id\":\"coach_manager_12\",\"budget_head\":\"Entry Fee For Event\",\"total_players\":1,\"total_days\":1,\"currency\":\"INR\",\"rate_per_day\":0,\"conversion_rate\":1,\"total_amount\":0},{\"section\":\"coach_manager\",\"stakeholder_type\":\"coach_manager\",\"unique_id\":\"coach_manager_13\",\"budget_head\":\"Visa Fee\",\"total_players\":1,\"total_days\":1,\"currency\":\"INR\",\"rate_per_day\":0,\"conversion_rate\":1,\"total_amount\":0},{\"section\":\"coach_manager\",\"stakeholder_type\":\"coach_manager\",\"unique_id\":\"coach_manager_14\",\"budget_head\":\"Extra Baggage\",\"total_players\":1,\"total_days\":1,\"currency\":\"INR\",\"rate_per_day\":0,\"conversion_rate\":1,\"total_amount\":0},{\"section\":\"coach_manager\",\"stakeholder_type\":\"coach_manager\",\"unique_id\":\"coach_manager_15\",\"budget_head\":\"Lodging-(Double)\",\"total_players\":1,\"total_days\":1,\"currency\":\"INR\",\"rate_per_day\":0,\"conversion_rate\":1,\"total_amount\":0},{\"section\":\"coach_manager\",\"stakeholder_type\":\"coach_manager\",\"unique_id\":\"coach_manager_16\",\"budget_head\":\"Filed of Play\",\"total_players\":1,\"total_days\":1,\"currency\":\"INR\",\"rate_per_day\":440,\"conversion_rate\":1,\"total_amount\":440},{\"section\":\"coach_manager\",\"stakeholder_type\":\"coach_manager\",\"unique_id\":\"coach_manager_17\",\"budget_head\":\"Local Transport (Domestic)\",\"total_players\":1,\"total_days\":1,\"currency\":\"INR\",\"rate_per_day\":40,\"conversion_rate\":1,\"total_amount\":40}]', 'Step 4: kjkj', '<p><img alt=\"Logo\" src=\"http://127.0.0.1:8000/images/bssalogo73.png\" style=\"height:60px; width:60px\" /></p>\r\n\r\n<p>&nbsp;</p>\r\n\r\n<p>Step 1: Basic Information</p>\r\n\r\n<table border=\"1\" cellspacing=\"0\" style=\"border-collapse:collapse; width:100%\">\r\n	<thead>\r\n		<tr>\r\n			<th style=\"background-color:#f8f9fa; text-align:center; width:40%\">Field</th>\r\n			<th style=\"background-color:#f8f9fa; text-align:center\">Value</th>\r\n		</tr>\r\n	</thead>\r\n	<tbody>\r\n		<tr>\r\n			<td style=\"background-color:#f8f9fa; border-color:#000000; border-style:solid; border-width:1px; text-align:left\">Proposal ID:</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">GEN0120260002</td>\r\n		</tr>\r\n		<tr>\r\n			<td style=\"background-color:#f8f9fa; border-color:#000000; border-style:solid; border-width:1px; text-align:left\">Proposal Head:</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">International competition in india</td>\r\n		</tr>\r\n		<tr>\r\n			<td style=\"background-color:#f8f9fa; border-color:#000000; border-style:solid; border-width:1px; text-align:left\">Tournament:</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">All India Chess</td>\r\n		</tr>\r\n		<tr>\r\n			<td style=\"background-color:#f8f9fa; border-color:#000000; border-style:solid; border-width:1px; text-align:left\">Sport:</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">chess</td>\r\n		</tr>\r\n		<tr>\r\n			<td style=\"background-color:#f8f9fa; border-color:#000000; border-style:solid; border-width:1px; text-align:left\">Category:</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">Senior</td>\r\n		</tr>\r\n		<tr>\r\n			<td style=\"background-color:#f8f9fa; border-color:#000000; border-style:solid; border-width:1px; text-align:left\">Venue:</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">Muzaffarpur National Statidum</td>\r\n		</tr>\r\n		<tr>\r\n			<td style=\"background-color:#f8f9fa; border-color:#000000; border-style:solid; border-width:1px; text-align:left\">Status:</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">pending</td>\r\n		</tr>\r\n	</tbody>\r\n</table>\r\n\r\n<p>Kit &amp; Equipment Details</p>\r\n\r\n<table border=\"1\" cellspacing=\"0\" style=\"border-collapse:collapse; width:100%\">\r\n	<thead>\r\n		<tr>\r\n			<th style=\"text-align:center\">Item</th>\r\n			<th style=\"text-align:center\">Size</th>\r\n			<th style=\"text-align:center\">Brand</th>\r\n			<th style=\"text-align:center\">Notes</th>\r\n		</tr>\r\n	</thead>\r\n	<tbody>\r\n		<tr>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">Tshirt</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">medium</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">nike</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">Blue</td>\r\n		</tr>\r\n	</tbody>\r\n</table>\r\n\r\n<p>&nbsp;</p>\r\n\r\n<p>Step 2: Stakeholders Information</p>\r\n\r\n<p>Officer Approved Stakeholders</p>\r\n\r\n<table border=\"1\" cellspacing=\"0\" style=\"border-collapse:collapse; width:100%\">\r\n	<thead>\r\n		<tr>\r\n			<th style=\"background-color:#cce7ff; text-align:center\">Type</th>\r\n			<th style=\"background-color:#cce7ff; text-align:center\">Name</th>\r\n			<th style=\"background-color:#cce7ff; text-align:center\">Unique ID</th>\r\n			<th style=\"background-color:#cce7ff; text-align:center\">Email</th>\r\n			<th style=\"background-color:#cce7ff; text-align:center\">Phone</th>\r\n			<th style=\"background-color:#cce7ff; text-align:center\">Scheme</th>\r\n		</tr>\r\n	</thead>\r\n	<tbody>\r\n		<tr>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">athlete</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">Amit Kumar Yadav</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\"><strong>ATH000003</strong></td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">N/A</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">N/A</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">Cost to Government</td>\r\n		</tr>\r\n		<tr>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">athlete</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">Mohan Lal Sharma</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\"><strong>BSR000008</strong></td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">N/A</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">N/A</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">Cost to Government</td>\r\n		</tr>\r\n		<tr>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">coach</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">Priya Sharma</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\"><strong>ATH000002</strong></td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">N/A</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">N/A</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">Cost to Government</td>\r\n		</tr>\r\n	</tbody>\r\n</table>\r\n\r\n<p>&nbsp;</p>\r\n\r\n<p>Step 3: Budget Details</p>\r\n<!-- Athlete Budget Section -->\r\n\r\n<p>Athlete Budget</p>\r\n<!-- Original Proposed Athlete Budget -->\r\n\r\n<p>Original Proposed</p>\r\n\r\n<table border=\"1\" cellspacing=\"0\" style=\"border-collapse:collapse; width:100%\">\r\n	<thead>\r\n		<tr>\r\n			<th>S.No</th>\r\n			<th>Budget Head</th>\r\n			<th>Players</th>\r\n			<th>Days</th>\r\n			<th>Currency</th>\r\n			<th>Rate</th>\r\n			<th>Conv. Rate</th>\r\n			<th>Total</th>\r\n		</tr>\r\n	</thead>\r\n	<tbody>\r\n		<tr>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px\">Lodging-(Single)</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">2</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">INR</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">₹0</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1.00</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">₹0</td>\r\n		</tr>\r\n		<tr>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">2</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px\">Insurance</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">2</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">INR</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">₹0</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1.00</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">₹0</td>\r\n		</tr>\r\n		<tr>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">3</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px\">Boarding/Diet</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">2</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">INR</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">₹0</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1.00</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">₹0</td>\r\n		</tr>\r\n		<tr>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">4</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px\">Additional Diet</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">2</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">INR</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">₹0</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1.00</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">₹0</td>\r\n		</tr>\r\n		<tr>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">5</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px\">Travel Details</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">2</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">INR</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">₹0</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1.00</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">₹0</td>\r\n		</tr>\r\n		<tr>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">6</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px\">Sports Kit</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">2</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">INR</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">₹0</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1.00</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">₹0</td>\r\n		</tr>\r\n		<tr>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">7</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px\">Lodging-(Triple)</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">2</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">INR</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">₹0</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1.00</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">₹0</td>\r\n		</tr>\r\n		<tr>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">8</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px\">OPA</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">2</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">INR</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">₹0</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1.00</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">₹0</td>\r\n		</tr>\r\n		<tr>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">9</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px\">Local Transport (Abroad)</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">2</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">INR</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">₹0</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1.00</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">₹0</td>\r\n		</tr>\r\n		<tr>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">10</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px\">Equipment/Consumable</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">2</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">INR</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">₹0</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1.00</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">₹0</td>\r\n		</tr>\r\n		<tr>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">11</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px\">Insurance - Personal Accident</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">2</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">INR</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">₹0</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1.00</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">₹0</td>\r\n		</tr>\r\n		<tr>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">12</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px\">Entry Fee For Event</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">2</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">INR</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">₹0</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1.00</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">₹0</td>\r\n		</tr>\r\n		<tr>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">13</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px\">Visa Fee</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">2</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">INR</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">₹0</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1.00</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">₹0</td>\r\n		</tr>\r\n		<tr>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">14</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px\">Extra Baggage</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">2</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">INR</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">₹0</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1.00</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">₹0</td>\r\n		</tr>\r\n		<tr>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">15</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px\">Lodging-(Double)</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">2</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">INR</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">₹20</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1.00</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">₹40</td>\r\n		</tr>\r\n		<tr>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">16</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px\">Filed of Play</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">2</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">INR</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">₹20</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1.00</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">₹40</td>\r\n		</tr>\r\n		<tr>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">17</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px\">Local Transport (Domestic)</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">2</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">INR</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">₹20</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1.00</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">₹40</td>\r\n		</tr>\r\n		<tr>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">&nbsp;</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:left\">Total:</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px\">&nbsp;</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px\">&nbsp;</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px\">&nbsp;</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px\">&nbsp;</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px\">&nbsp;</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">₹120</td>\r\n		</tr>\r\n	</tbody>\r\n</table>\r\n\r\n<p>Officer Approved</p>\r\n\r\n<table border=\"1\" cellspacing=\"0\" style=\"border-collapse:collapse; width:100%\">\r\n	<thead>\r\n		<tr>\r\n			<th>S.No</th>\r\n			<th>Budget Head</th>\r\n			<th>Players</th>\r\n			<th>Days</th>\r\n			<th>Currency</th>\r\n			<th>Rate</th>\r\n			<th>Conv. Rate</th>\r\n			<th>Total</th>\r\n		</tr>\r\n	</thead>\r\n	<tbody>\r\n		<tr>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px\">Lodging-(Single)</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">2</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">INR</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">₹0</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1.00</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">₹0</td>\r\n		</tr>\r\n		<tr>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">2</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px\">Insurance</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">2</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">INR</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">₹0</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1.00</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">₹0</td>\r\n		</tr>\r\n		<tr>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">3</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px\">Boarding/Diet</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">2</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">INR</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">₹0</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1.00</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">₹0</td>\r\n		</tr>\r\n		<tr>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">4</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px\">Additional Diet</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">2</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">INR</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">₹0</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1.00</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">₹0</td>\r\n		</tr>\r\n		<tr>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">5</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px\">Travel Details</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">2</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">INR</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">₹0</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1.00</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">₹0</td>\r\n		</tr>\r\n		<tr>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">6</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px\">Sports Kit</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">2</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">INR</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">₹0</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1.00</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">₹0</td>\r\n		</tr>\r\n		<tr>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">7</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px\">Lodging-(Triple)</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">2</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">INR</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">₹0</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1.00</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">₹0</td>\r\n		</tr>\r\n		<tr>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">8</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px\">OPA</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">2</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">INR</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">₹0</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1.00</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">₹0</td>\r\n		</tr>\r\n		<tr>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">9</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px\">Local Transport (Abroad)</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">2</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">INR</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">₹0</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1.00</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">₹0</td>\r\n		</tr>\r\n		<tr>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">10</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px\">Equipment/Consumable</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">2</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">INR</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">₹0</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1.00</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">₹0</td>\r\n		</tr>\r\n		<tr>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">11</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px\">Insurance - Personal Accident</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">2</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">INR</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">₹0</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1.00</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">₹0</td>\r\n		</tr>\r\n		<tr>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">12</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px\">Entry Fee For Event</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">2</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">INR</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">₹0</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1.00</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">₹0</td>\r\n		</tr>\r\n		<tr>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">13</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px\">Visa Fee</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">2</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">INR</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">₹0</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1.00</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">₹0</td>\r\n		</tr>\r\n		<tr>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">14</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px\">Extra Baggage</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">2</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">INR</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">₹0</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1.00</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">₹0</td>\r\n		</tr>\r\n		<tr>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">15</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px\">Lodging-(Double)</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">2</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">INR</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">₹20</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1.00</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">₹40</td>\r\n		</tr>\r\n		<tr>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">16</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px\">Filed of Play</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">2</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">INR</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">₹20</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1.00</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">₹40</td>\r\n		</tr>\r\n		<tr>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">17</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px\">Local Transport (Domestic)</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">2</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">INR</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">₹20</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1.00</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">₹40</td>\r\n		</tr>\r\n		<tr>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">&nbsp;</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:left\">Total:</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px\">&nbsp;</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px\">&nbsp;</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px\">&nbsp;</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px\">&nbsp;</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px\">&nbsp;</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">₹120</td>\r\n		</tr>\r\n	</tbody>\r\n</table>\r\n<!-- Coach/Manager Budget Section -->\r\n\r\n<p>Coach/Manager Budget</p>\r\n<!-- Original Proposed Coach/Manager Budget -->\r\n\r\n<p>Original Proposed</p>\r\n\r\n<table border=\"1\" cellspacing=\"0\" style=\"border-collapse:collapse; width:100%\">\r\n	<thead>\r\n		<tr>\r\n			<th>S.No</th>\r\n			<th>Budget Head</th>\r\n			<th>Coach/Manager</th>\r\n			<th>Days</th>\r\n			<th>Currency</th>\r\n			<th>Rate</th>\r\n			<th>Conv. Rate</th>\r\n			<th>Total</th>\r\n		</tr>\r\n	</thead>\r\n	<tbody>\r\n		<tr>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px\">Lodging-(Single)</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">INR</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">₹0</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1.00</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">₹0</td>\r\n		</tr>\r\n		<tr>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">2</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px\">Insurance</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">INR</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">₹0</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1.00</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">₹0</td>\r\n		</tr>\r\n		<tr>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">3</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px\">Boarding/Diet</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">INR</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">₹0</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1.00</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">₹0</td>\r\n		</tr>\r\n		<tr>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">4</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px\">Additional Diet</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">INR</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">₹0</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1.00</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">₹0</td>\r\n		</tr>\r\n		<tr>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">5</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px\">Travel Details</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">INR</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">₹0</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1.00</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">₹0</td>\r\n		</tr>\r\n		<tr>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">6</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px\">Sports Kit</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">INR</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">₹0</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1.00</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">₹0</td>\r\n		</tr>\r\n		<tr>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">7</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px\">Lodging-(Triple)</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">INR</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">₹0</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1.00</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">₹0</td>\r\n		</tr>\r\n		<tr>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">8</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px\">OPA</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">INR</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">₹0</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1.00</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">₹0</td>\r\n		</tr>\r\n		<tr>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">9</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px\">Local Transport (Abroad)</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">INR</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">₹0</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1.00</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">₹0</td>\r\n		</tr>\r\n		<tr>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">10</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px\">Equipment/Consumable</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">INR</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">₹0</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1.00</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">₹0</td>\r\n		</tr>\r\n		<tr>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">11</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px\">Insurance - Personal Accident</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">INR</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">₹0</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1.00</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">₹0</td>\r\n		</tr>\r\n		<tr>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">12</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px\">Entry Fee For Event</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">INR</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">₹0</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1.00</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">₹0</td>\r\n		</tr>\r\n		<tr>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">13</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px\">Visa Fee</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">INR</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">₹0</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1.00</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">₹0</td>\r\n		</tr>\r\n		<tr>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">14</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px\">Extra Baggage</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">INR</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">₹0</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1.00</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">₹0</td>\r\n		</tr>\r\n		<tr>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">15</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px\">Lodging-(Double)</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">INR</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">₹0</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1.00</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">₹0</td>\r\n		</tr>\r\n		<tr>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">16</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px\">Filed of Play</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">INR</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">₹440</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1.00</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">₹440</td>\r\n		</tr>\r\n		<tr>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">17</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px\">Local Transport (Domestic)</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">INR</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">₹40</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1.00</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">₹40</td>\r\n		</tr>\r\n		<tr>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">&nbsp;</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:left\">Total:</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px\">&nbsp;</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px\">&nbsp;</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px\">&nbsp;</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px\">&nbsp;</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px\">&nbsp;</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">₹480</td>\r\n		</tr>\r\n	</tbody>\r\n</table>\r\n\r\n<p>Officer Approved</p>\r\n\r\n<table border=\"1\" cellspacing=\"0\" style=\"border-collapse:collapse; width:100%\">\r\n	<thead>\r\n		<tr>\r\n			<th>S.No</th>\r\n			<th>Budget Head</th>\r\n			<th>Coach/Manager</th>\r\n			<th>Days</th>\r\n			<th>Currency</th>\r\n			<th>Rate</th>\r\n			<th>Conv. Rate</th>\r\n			<th>Total</th>\r\n		</tr>\r\n	</thead>\r\n	<tbody>\r\n		<tr>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px\">Lodging-(Single)</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">INR</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">₹0</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1.00</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">₹0</td>\r\n		</tr>\r\n		<tr>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">2</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px\">Insurance</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">INR</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">₹0</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1.00</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">₹0</td>\r\n		</tr>\r\n		<tr>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">3</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px\">Boarding/Diet</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">INR</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">₹0</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1.00</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">₹0</td>\r\n		</tr>\r\n		<tr>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">4</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px\">Additional Diet</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">INR</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">₹0</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1.00</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">₹0</td>\r\n		</tr>\r\n		<tr>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">5</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px\">Travel Details</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">INR</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">₹0</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1.00</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">₹0</td>\r\n		</tr>\r\n		<tr>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">6</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px\">Sports Kit</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">INR</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">₹0</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1.00</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">₹0</td>\r\n		</tr>\r\n		<tr>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">7</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px\">Lodging-(Triple)</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">INR</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">₹0</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1.00</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">₹0</td>\r\n		</tr>\r\n		<tr>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">8</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px\">OPA</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">INR</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">₹0</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1.00</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">₹0</td>\r\n		</tr>\r\n		<tr>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">9</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px\">Local Transport (Abroad)</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">INR</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">₹0</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1.00</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">₹0</td>\r\n		</tr>\r\n		<tr>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">10</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px\">Equipment/Consumable</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">INR</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">₹0</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1.00</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">₹0</td>\r\n		</tr>\r\n		<tr>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">11</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px\">Insurance - Personal Accident</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">INR</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">₹0</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1.00</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">₹0</td>\r\n		</tr>\r\n		<tr>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">12</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px\">Entry Fee For Event</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">INR</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">₹0</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1.00</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">₹0</td>\r\n		</tr>\r\n		<tr>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">13</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px\">Visa Fee</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">INR</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">₹0</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1.00</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">₹0</td>\r\n		</tr>\r\n		<tr>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">14</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px\">Extra Baggage</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">INR</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">₹0</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1.00</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">₹0</td>\r\n		</tr>\r\n		<tr>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">15</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px\">Lodging-(Double)</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">INR</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">₹0</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1.00</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">₹0</td>\r\n		</tr>\r\n		<tr>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">16</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px\">Filed of Play</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">INR</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">₹440</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1.00</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">₹440</td>\r\n		</tr>\r\n		<tr>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">17</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px\">Local Transport (Domestic)</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">INR</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">₹40</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">1.00</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">₹40</td>\r\n		</tr>\r\n		<tr>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:center\">&nbsp;</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:left\">Total:</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px\">&nbsp;</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px\">&nbsp;</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px\">&nbsp;</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px\">&nbsp;</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px\">&nbsp;</td>\r\n			<td style=\"border-color:#000000; border-style:solid; border-width:1px; text-align:right\">₹480</td>\r\n		</tr>\r\n	</tbody>\r\n</table>\r\n<!-- Total Summary Section -->\r\n\r\n<p>Budget Summary</p>\r\n\r\n<p><strong>Total NSF:</strong> ₹600</p>\r\n\r\n<p><strong>Total Officer:</strong> ₹600</p>', '2026-01-23 10:35:38', '2026-01-23 10:35:38');

-- --------------------------------------------------------

--
-- Table structure for table `otp_verifications`
--

CREATE TABLE `otp_verifications` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `identifier` varchar(255) NOT NULL,
  `type` varchar(255) NOT NULL,
  `otp` varchar(6) NOT NULL,
  `expires_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `is_verified` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `otp_verifications`
--

INSERT INTO `otp_verifications` (`id`, `identifier`, `type`, `otp`, `expires_at`, `is_verified`, `created_at`, `updated_at`) VALUES
(1, '+919876543210', 'mobile', '123456', '2025-12-07 18:39:48', 1, '2025-12-07 13:09:48', '2025-12-07 13:09:48'),
(2, 'test@example.com', 'email', '123456', '2025-12-07 18:39:48', 1, '2025-12-07 13:09:48', '2025-12-07 13:09:48'),
(3, '+919999999999', 'mobile', '123456', '2025-12-07 18:40:59', 1, '2025-12-07 13:10:59', '2025-12-07 13:10:59'),
(4, '+917250192394', 'mobile', '861117', '2025-12-07 18:46:11', 1, '2025-12-07 13:16:01', '2025-12-07 13:16:11'),
(7, '+919507409896', 'mobile', '159234', '2025-12-23 05:47:57', 1, '2025-12-23 00:17:53', '2025-12-23 00:17:57'),
(9, '+919898787678', 'mobile', '573255', '2026-01-24 07:58:08', 1, '2026-01-24 07:58:03', '2026-01-24 07:58:08'),
(10, '+919898787677', 'mobile', '693753', '2026-01-24 12:03:44', 1, '2026-01-24 12:03:41', '2026-01-24 12:03:44'),
(11, '+919898787673', 'mobile', '368538', '2026-01-24 12:29:56', 0, '2026-01-24 12:19:56', '2026-01-24 12:19:56');

-- --------------------------------------------------------

--
-- Table structure for table `password_resets`
--

CREATE TABLE `password_resets` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `user_type` enum('super_admin','state_admin','athlete') NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `permissions`
--

CREATE TABLE `permissions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `display_name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `module` varchar(255) NOT NULL DEFAULT 'general',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `permissions`
--

INSERT INTO `permissions` (`id`, `name`, `display_name`, `description`, `module`, `created_at`, `updated_at`) VALUES
(1, 'athletes.view', 'View Athletes', 'View athlete profiles and data', 'athletes', '2025-12-07 12:54:17', '2025-12-07 12:54:17'),
(2, 'athletes.manage', 'Manage Athletes', 'Create, edit, and update athlete profiles', 'athletes', '2025-12-07 12:54:17', '2025-12-07 12:54:17'),
(3, 'athletes.approve', 'Approve Athletes', 'Approve or reject athlete applications', 'athletes', '2025-12-07 12:54:17', '2025-12-07 12:54:17'),
(4, 'athletes.delete', 'Delete Athletes', 'Delete athlete records permanently', 'athletes', '2025-12-07 12:54:17', '2025-12-07 12:54:17'),
(5, 'athletes.suspend', 'Suspend/Unsuspend Athletes', 'Suspend or unsuspend athlete accounts', 'athletes', '2025-12-07 12:54:17', '2025-12-07 12:54:17'),
(6, 'athletes.status', 'Enable/Disable Athletes', 'Enable or disable athlete accounts', 'athletes', '2025-12-07 12:54:17', '2025-12-07 12:54:17'),
(7, 'athletes.reject', 'Reject Athletes', 'Reject athlete applications', 'athletes', '2025-12-07 12:54:17', '2025-12-07 12:54:17'),
(8, 'athletes.export', 'Export Athletes', 'Export athlete data to Excel/CSV', 'athletes', '2025-12-07 12:54:17', '2025-12-07 12:54:17'),
(9, 'athletes.import', 'Import Athletes', 'Import athlete data from Excel/CSV', 'athletes', '2025-12-07 12:54:17', '2025-12-07 12:54:17'),
(10, 'kyc.view', 'View KYC', 'View KYC documents and status', 'kyc', '2025-12-07 12:54:17', '2025-12-07 12:54:17'),
(11, 'kyc.manage', 'Manage KYC', 'Verify, reject, or reset KYC status', 'kyc', '2025-12-07 12:54:17', '2025-12-07 12:54:17'),
(12, 'kyc.verify', 'Verify KYC', 'Verify KYC documents and approve', 'kyc', '2025-12-07 12:54:17', '2025-12-07 12:54:17'),
(13, 'kyc.reject', 'Reject KYC', 'Reject KYC documents with reason', 'kyc', '2025-12-07 12:54:17', '2025-12-07 12:54:17'),
(14, 'reports.view', 'View Reports', 'View system reports and analytics', 'reports', '2025-12-07 12:54:17', '2025-12-07 12:54:17'),
(15, 'reports.export', 'Export Reports', 'Export reports to various formats', 'reports', '2025-12-07 12:54:17', '2025-12-07 12:54:17'),
(16, 'competitions.view', 'View Competitions', 'View competition data and results', 'competitions', '2025-12-07 12:54:17', '2025-12-07 12:54:17'),
(17, 'competitions.manage', 'Manage Competitions', 'Create, edit, and manage competitions', 'competitions', '2025-12-07 12:54:17', '2025-12-07 12:54:17'),
(23, 'federation_admins.delete', 'Delete Federation Admins', 'Delete federation administrator accounts', 'federation_admins', '2025-12-08 04:28:35', '2025-12-08 04:28:35'),
(24, 'federation_admins.manage', 'Manage Federation Admins', 'Create, edit, and manage federation administrators', 'federation_admins', '2025-12-08 04:28:35', '2025-12-08 04:28:35'),
(25, 'federation_admins.status', 'Enable/Disable Federation Admins', 'Enable or disable federation admin accounts', 'federation_admins', '2025-12-08 04:28:35', '2025-12-08 04:28:35'),
(26, 'federation_admins.suspend', 'Suspend/Unsuspend Federation Admins', 'Suspend or unsuspend federation admin accounts', 'federation_admins', '2025-12-08 04:28:35', '2025-12-08 04:28:35'),
(27, 'federation_admins.view', 'View Federation Admins', 'View federation administrator profiles', 'federation_admins', '2025-12-08 04:28:35', '2025-12-08 04:28:35');

-- --------------------------------------------------------

--
-- Table structure for table `permission_role`
--

CREATE TABLE `permission_role` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `permission_id` bigint(20) UNSIGNED NOT NULL,
  `role_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `permission_role`
--

INSERT INTO `permission_role` (`id`, `permission_id`, `role_id`, `created_at`, `updated_at`) VALUES
(1, 3, 1, NULL, NULL),
(2, 4, 1, NULL, NULL),
(3, 8, 1, NULL, NULL),
(4, 9, 1, NULL, NULL),
(5, 2, 1, NULL, NULL),
(6, 7, 1, NULL, NULL),
(7, 6, 1, NULL, NULL),
(8, 5, 1, NULL, NULL),
(9, 1, 1, NULL, NULL),
(10, 17, 1, NULL, NULL),
(11, 16, 1, NULL, NULL),
(12, 11, 1, NULL, NULL),
(13, 13, 1, NULL, NULL),
(14, 12, 1, NULL, NULL),
(15, 10, 1, NULL, NULL),
(16, 15, 1, NULL, NULL),
(17, 14, 1, NULL, NULL),
(23, 3, 2, NULL, NULL),
(24, 8, 2, NULL, NULL),
(25, 9, 2, NULL, NULL),
(26, 2, 2, NULL, NULL),
(27, 7, 2, NULL, NULL),
(28, 6, 2, NULL, NULL),
(29, 5, 2, NULL, NULL),
(30, 1, 2, NULL, NULL),
(31, 17, 2, NULL, NULL),
(32, 16, 2, NULL, NULL),
(33, 11, 2, NULL, NULL),
(34, 13, 2, NULL, NULL),
(35, 12, 2, NULL, NULL),
(36, 10, 2, NULL, NULL),
(37, 15, 2, NULL, NULL),
(38, 14, 2, NULL, NULL),
(43, 3, 3, NULL, NULL),
(44, 2, 3, NULL, NULL),
(45, 7, 3, NULL, NULL),
(46, 6, 3, NULL, NULL),
(47, 5, 3, NULL, NULL),
(48, 1, 3, NULL, NULL),
(49, 16, 3, NULL, NULL),
(50, 11, 3, NULL, NULL),
(51, 13, 3, NULL, NULL),
(52, 12, 3, NULL, NULL),
(53, 10, 3, NULL, NULL),
(54, 14, 3, NULL, NULL),
(55, 1, 4, NULL, NULL),
(56, 10, 4, NULL, NULL),
(57, 14, 4, NULL, NULL),
(58, 1, 5, NULL, NULL),
(59, 10, 5, NULL, NULL),
(60, 23, 1, NULL, NULL),
(61, 24, 1, NULL, NULL),
(62, 24, 2, NULL, NULL),
(63, 25, 1, NULL, NULL),
(64, 25, 2, NULL, NULL),
(65, 26, 1, NULL, NULL),
(66, 26, 2, NULL, NULL),
(67, 27, 1, NULL, NULL),
(68, 27, 2, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `proposals`
--

CREATE TABLE `proposals` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `proposal_id` varchar(255) NOT NULL,
  `state_admin_id` bigint(20) UNSIGNED NOT NULL,
  `tournament_id` bigint(20) UNSIGNED DEFAULT NULL,
  `proposal_head_name` varchar(255) NOT NULL,
  `category` varchar(255) DEFAULT NULL,
  `start_date` date DEFAULT NULL,
  `end_date` date DEFAULT NULL,
  `proposed_budget` decimal(15,2) NOT NULL,
  `budget_comments` text DEFAULT NULL,
  `step1_comments` text DEFAULT NULL,
  `step2_comments` text DEFAULT NULL,
  `step3_comments` text DEFAULT NULL,
  `tournament_name` varchar(255) DEFAULT NULL,
  `sport` varchar(255) DEFAULT NULL,
  `tournament_brochure` varchar(255) DEFAULT NULL,
  `status` enum('pending','in_progress','approved','rejected','return') NOT NULL DEFAULT 'pending',
  `current_role` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `return_comments` text DEFAULT NULL,
  `return_step` int(11) DEFAULT NULL,
  `returned_by` bigint(20) UNSIGNED DEFAULT NULL,
  `returned_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `proposals`
--

INSERT INTO `proposals` (`id`, `proposal_id`, `state_admin_id`, `tournament_id`, `proposal_head_name`, `category`, `start_date`, `end_date`, `proposed_budget`, `budget_comments`, `step1_comments`, `step2_comments`, `step3_comments`, `tournament_name`, `sport`, `tournament_brochure`, `status`, `current_role`, `created_at`, `updated_at`, `return_comments`, `return_step`, `returned_by`, `returned_at`) VALUES
(85, 'GEN0120260001', 1, 1, 'Foriegn Tournament', 'Senior', '2026-01-24', '2026-01-31', 210.00, 'comments for final submission of our proposals', NULL, NULL, NULL, 'All India Chess', 'chess', 'proposals/brochures/tl9RWEiMWqYjEusyn3gIqp7xILtjGkEcttjiKtQc.pdf', 'approved', NULL, '2026-01-23 07:56:25', '2026-01-23 08:06:39', NULL, NULL, NULL, NULL),
(86, 'GEN0120260002', 1, 1, 'International competition in india', 'Senior', '2026-01-24', '2026-01-31', 600.00, 'second proposals submitted', NULL, NULL, NULL, 'All India Chess', 'chess', 'proposals/brochures/laG2LgYqgppbGk9OLIyXHdPdJ3PWQbPlhTisTHsD.pdf', 'approved', NULL, '2026-01-23 07:58:10', '2026-01-23 10:35:38', NULL, NULL, NULL, NULL),
(87, 'GEN0120260003', 1, 1, 'National Championship', 'Senior', '2026-01-24', '2026-01-31', 670.00, 'third proposals for only athlete budget', NULL, NULL, NULL, 'All India Chess', 'chess', 'proposals/brochures/ympwAIXw2OvJ7d4Yek4GMoESzK33PqNAoVUVVVUZ.pdf', 'approved', NULL, '2026-01-23 08:00:27', '2026-01-23 10:34:08', 'not accepted', 3, 6, '2026-01-23 08:07:50'),
(88, 'GEN0120260004', 1, 1, 'International competition in india', 'Senior', '2026-01-24', '2026-01-31', 1920.00, 'dsa', NULL, NULL, NULL, 'All India Chess', 'chess', 'proposals/brochures/dhND2fygaS087ANxuesJq2BzdlaPzGHD1LNMPVo6.pdf', 'pending', NULL, '2026-01-23 11:31:19', '2026-01-23 11:31:19', NULL, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `proposal_budget_details`
--

CREATE TABLE `proposal_budget_details` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `proposal_id` bigint(20) UNSIGNED NOT NULL,
  `section` varchar(255) NOT NULL DEFAULT 'athlete',
  `stakeholder_type` varchar(255) DEFAULT NULL,
  `unique_id` varchar(255) DEFAULT NULL,
  `budget_head` varchar(255) NOT NULL,
  `total_players` int(11) NOT NULL,
  `total_days` int(11) NOT NULL,
  `currency` varchar(10) NOT NULL DEFAULT 'INR',
  `rate_per_day` decimal(15,2) NOT NULL,
  `conversion_rate` decimal(10,2) NOT NULL DEFAULT 1.00,
  `total_amount` decimal(15,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `proposal_budget_details`
--

INSERT INTO `proposal_budget_details` (`id`, `proposal_id`, `section`, `stakeholder_type`, `unique_id`, `budget_head`, `total_players`, `total_days`, `currency`, `rate_per_day`, `conversion_rate`, `total_amount`, `created_at`, `updated_at`) VALUES
(2145, 85, 'athlete', 'athlete', 'athlete_1', 'Lodging-(Single)', 1, 1, 'INR', 0.00, 1.00, 0.00, '2026-01-23 07:56:25', '2026-01-23 07:56:25'),
(2146, 85, 'athlete', 'athlete', 'athlete_2', 'Insurance', 1, 1, 'INR', 0.00, 1.00, 0.00, '2026-01-23 07:56:25', '2026-01-23 07:56:25'),
(2147, 85, 'athlete', 'athlete', 'athlete_3', 'Boarding/Diet', 1, 1, 'INR', 0.00, 1.00, 0.00, '2026-01-23 07:56:25', '2026-01-23 07:56:25'),
(2148, 85, 'athlete', 'athlete', 'athlete_4', 'Additional Diet', 1, 1, 'INR', 0.00, 1.00, 0.00, '2026-01-23 07:56:25', '2026-01-23 07:56:25'),
(2149, 85, 'athlete', 'athlete', 'athlete_5', 'Travel Details', 1, 1, 'INR', 0.00, 1.00, 0.00, '2026-01-23 07:56:25', '2026-01-23 07:56:25'),
(2150, 85, 'athlete', 'athlete', 'athlete_6', 'Sports Kit', 1, 1, 'INR', 0.00, 1.00, 0.00, '2026-01-23 07:56:25', '2026-01-23 07:56:25'),
(2151, 85, 'athlete', 'athlete', 'athlete_7', 'Lodging-(Triple)', 1, 1, 'INR', 0.00, 1.00, 0.00, '2026-01-23 07:56:25', '2026-01-23 07:56:25'),
(2152, 85, 'athlete', 'athlete', 'athlete_8', 'OPA', 1, 1, 'INR', 0.00, 1.00, 0.00, '2026-01-23 07:56:25', '2026-01-23 07:56:25'),
(2153, 85, 'athlete', 'athlete', 'athlete_9', 'Local Transport (Abroad)', 1, 1, 'INR', 0.00, 1.00, 0.00, '2026-01-23 07:56:25', '2026-01-23 07:56:25'),
(2154, 85, 'athlete', 'athlete', 'athlete_10', 'Equipment/Consumable', 1, 1, 'INR', 0.00, 1.00, 0.00, '2026-01-23 07:56:25', '2026-01-23 07:56:25'),
(2155, 85, 'athlete', 'athlete', 'athlete_11', 'Insurance - Personal Accident', 1, 1, 'INR', 0.00, 1.00, 0.00, '2026-01-23 07:56:25', '2026-01-23 07:56:25'),
(2156, 85, 'athlete', 'athlete', 'athlete_12', 'Entry Fee For Event', 1, 1, 'INR', 0.00, 1.00, 0.00, '2026-01-23 07:56:25', '2026-01-23 07:56:25'),
(2157, 85, 'athlete', 'athlete', 'athlete_13', 'Visa Fee', 1, 1, 'INR', 0.00, 1.00, 0.00, '2026-01-23 07:56:25', '2026-01-23 07:56:25'),
(2158, 85, 'athlete', 'athlete', 'athlete_14', 'Extra Baggage', 1, 1, 'INR', 0.00, 1.00, 0.00, '2026-01-23 07:56:25', '2026-01-23 07:56:25'),
(2159, 85, 'athlete', 'athlete', 'athlete_15', 'Lodging-(Double)', 1, 1, 'INR', 30.00, 1.00, 30.00, '2026-01-23 07:56:25', '2026-01-23 07:56:25'),
(2160, 85, 'athlete', 'athlete', 'athlete_16', 'Filed of Play', 1, 1, 'INR', 20.00, 1.00, 20.00, '2026-01-23 07:56:25', '2026-01-23 07:56:25'),
(2161, 85, 'athlete', 'athlete', 'athlete_17', 'Local Transport (Domestic)', 1, 1, 'INR', 10.00, 1.00, 10.00, '2026-01-23 07:56:25', '2026-01-23 07:56:25'),
(2162, 85, 'coach_manager', 'coach_manager', 'coach_manager_1', 'Lodging-(Single)', 1, 1, 'INR', 0.00, 1.00, 0.00, '2026-01-23 07:56:25', '2026-01-23 07:56:25'),
(2163, 85, 'coach_manager', 'coach_manager', 'coach_manager_2', 'Insurance', 1, 1, 'INR', 0.00, 1.00, 0.00, '2026-01-23 07:56:25', '2026-01-23 07:56:25'),
(2164, 85, 'coach_manager', 'coach_manager', 'coach_manager_3', 'Boarding/Diet', 1, 1, 'INR', 0.00, 1.00, 0.00, '2026-01-23 07:56:25', '2026-01-23 07:56:25'),
(2165, 85, 'coach_manager', 'coach_manager', 'coach_manager_4', 'Additional Diet', 1, 1, 'INR', 0.00, 1.00, 0.00, '2026-01-23 07:56:25', '2026-01-23 07:56:25'),
(2166, 85, 'coach_manager', 'coach_manager', 'coach_manager_5', 'Travel Details', 1, 1, 'INR', 0.00, 1.00, 0.00, '2026-01-23 07:56:25', '2026-01-23 07:56:25'),
(2167, 85, 'coach_manager', 'coach_manager', 'coach_manager_6', 'Sports Kit', 1, 1, 'INR', 0.00, 1.00, 0.00, '2026-01-23 07:56:25', '2026-01-23 07:56:25'),
(2168, 85, 'coach_manager', 'coach_manager', 'coach_manager_7', 'Lodging-(Triple)', 1, 1, 'INR', 0.00, 1.00, 0.00, '2026-01-23 07:56:25', '2026-01-23 07:56:25'),
(2169, 85, 'coach_manager', 'coach_manager', 'coach_manager_8', 'OPA', 1, 1, 'INR', 0.00, 1.00, 0.00, '2026-01-23 07:56:25', '2026-01-23 07:56:25'),
(2170, 85, 'coach_manager', 'coach_manager', 'coach_manager_9', 'Local Transport (Abroad)', 1, 1, 'INR', 0.00, 1.00, 0.00, '2026-01-23 07:56:25', '2026-01-23 07:56:25'),
(2171, 85, 'coach_manager', 'coach_manager', 'coach_manager_10', 'Equipment/Consumable', 1, 1, 'INR', 0.00, 1.00, 0.00, '2026-01-23 07:56:25', '2026-01-23 07:56:25'),
(2172, 85, 'coach_manager', 'coach_manager', 'coach_manager_11', 'Insurance - Personal Accident', 1, 1, 'INR', 0.00, 1.00, 0.00, '2026-01-23 07:56:25', '2026-01-23 07:56:25'),
(2173, 85, 'coach_manager', 'coach_manager', 'coach_manager_12', 'Entry Fee For Event', 1, 1, 'INR', 0.00, 1.00, 0.00, '2026-01-23 07:56:25', '2026-01-23 07:56:25'),
(2174, 85, 'coach_manager', 'coach_manager', 'coach_manager_13', 'Visa Fee', 1, 1, 'INR', 0.00, 1.00, 0.00, '2026-01-23 07:56:25', '2026-01-23 07:56:25'),
(2175, 85, 'coach_manager', 'coach_manager', 'coach_manager_14', 'Extra Baggage', 1, 1, 'INR', 0.00, 1.00, 0.00, '2026-01-23 07:56:25', '2026-01-23 07:56:25'),
(2176, 85, 'coach_manager', 'coach_manager', 'coach_manager_15', 'Lodging-(Double)', 1, 1, 'INR', 60.00, 1.00, 60.00, '2026-01-23 07:56:25', '2026-01-23 07:56:25'),
(2177, 85, 'coach_manager', 'coach_manager', 'coach_manager_16', 'Filed of Play', 1, 1, 'INR', 50.00, 1.00, 50.00, '2026-01-23 07:56:25', '2026-01-23 07:56:25'),
(2178, 85, 'coach_manager', 'coach_manager', 'coach_manager_17', 'Local Transport (Domestic)', 1, 1, 'INR', 40.00, 1.00, 40.00, '2026-01-23 07:56:25', '2026-01-23 07:56:25'),
(2179, 86, 'athlete', 'athlete', 'athlete_1', 'Lodging-(Single)', 2, 1, 'INR', 0.00, 1.00, 0.00, '2026-01-23 07:58:10', '2026-01-23 07:58:10'),
(2180, 86, 'athlete', 'athlete', 'athlete_2', 'Insurance', 2, 1, 'INR', 0.00, 1.00, 0.00, '2026-01-23 07:58:10', '2026-01-23 07:58:10'),
(2181, 86, 'athlete', 'athlete', 'athlete_3', 'Boarding/Diet', 2, 1, 'INR', 0.00, 1.00, 0.00, '2026-01-23 07:58:10', '2026-01-23 07:58:10'),
(2182, 86, 'athlete', 'athlete', 'athlete_4', 'Additional Diet', 2, 1, 'INR', 0.00, 1.00, 0.00, '2026-01-23 07:58:10', '2026-01-23 07:58:10'),
(2183, 86, 'athlete', 'athlete', 'athlete_5', 'Travel Details', 2, 1, 'INR', 0.00, 1.00, 0.00, '2026-01-23 07:58:10', '2026-01-23 07:58:10'),
(2184, 86, 'athlete', 'athlete', 'athlete_6', 'Sports Kit', 2, 1, 'INR', 0.00, 1.00, 0.00, '2026-01-23 07:58:10', '2026-01-23 07:58:10'),
(2185, 86, 'athlete', 'athlete', 'athlete_7', 'Lodging-(Triple)', 2, 1, 'INR', 0.00, 1.00, 0.00, '2026-01-23 07:58:10', '2026-01-23 07:58:10'),
(2186, 86, 'athlete', 'athlete', 'athlete_8', 'OPA', 2, 1, 'INR', 0.00, 1.00, 0.00, '2026-01-23 07:58:10', '2026-01-23 07:58:10'),
(2187, 86, 'athlete', 'athlete', 'athlete_9', 'Local Transport (Abroad)', 2, 1, 'INR', 0.00, 1.00, 0.00, '2026-01-23 07:58:10', '2026-01-23 07:58:10'),
(2188, 86, 'athlete', 'athlete', 'athlete_10', 'Equipment/Consumable', 2, 1, 'INR', 0.00, 1.00, 0.00, '2026-01-23 07:58:10', '2026-01-23 07:58:10'),
(2189, 86, 'athlete', 'athlete', 'athlete_11', 'Insurance - Personal Accident', 2, 1, 'INR', 0.00, 1.00, 0.00, '2026-01-23 07:58:10', '2026-01-23 07:58:10'),
(2190, 86, 'athlete', 'athlete', 'athlete_12', 'Entry Fee For Event', 2, 1, 'INR', 0.00, 1.00, 0.00, '2026-01-23 07:58:10', '2026-01-23 07:58:10'),
(2191, 86, 'athlete', 'athlete', 'athlete_13', 'Visa Fee', 2, 1, 'INR', 0.00, 1.00, 0.00, '2026-01-23 07:58:10', '2026-01-23 07:58:10'),
(2192, 86, 'athlete', 'athlete', 'athlete_14', 'Extra Baggage', 2, 1, 'INR', 0.00, 1.00, 0.00, '2026-01-23 07:58:10', '2026-01-23 07:58:10'),
(2193, 86, 'athlete', 'athlete', 'athlete_15', 'Lodging-(Double)', 2, 1, 'INR', 20.00, 1.00, 40.00, '2026-01-23 07:58:10', '2026-01-23 07:58:10'),
(2194, 86, 'athlete', 'athlete', 'athlete_16', 'Filed of Play', 2, 1, 'INR', 20.00, 1.00, 40.00, '2026-01-23 07:58:10', '2026-01-23 07:58:10'),
(2195, 86, 'athlete', 'athlete', 'athlete_17', 'Local Transport (Domestic)', 2, 1, 'INR', 20.00, 1.00, 40.00, '2026-01-23 07:58:10', '2026-01-23 07:58:10'),
(2196, 86, 'coach_manager', 'coach_manager', 'coach_manager_1', 'Lodging-(Single)', 1, 1, 'INR', 0.00, 1.00, 0.00, '2026-01-23 07:58:10', '2026-01-23 07:58:10'),
(2197, 86, 'coach_manager', 'coach_manager', 'coach_manager_2', 'Insurance', 1, 1, 'INR', 0.00, 1.00, 0.00, '2026-01-23 07:58:10', '2026-01-23 07:58:10'),
(2198, 86, 'coach_manager', 'coach_manager', 'coach_manager_3', 'Boarding/Diet', 1, 1, 'INR', 0.00, 1.00, 0.00, '2026-01-23 07:58:10', '2026-01-23 07:58:10'),
(2199, 86, 'coach_manager', 'coach_manager', 'coach_manager_4', 'Additional Diet', 1, 1, 'INR', 0.00, 1.00, 0.00, '2026-01-23 07:58:10', '2026-01-23 07:58:10'),
(2200, 86, 'coach_manager', 'coach_manager', 'coach_manager_5', 'Travel Details', 1, 1, 'INR', 0.00, 1.00, 0.00, '2026-01-23 07:58:10', '2026-01-23 07:58:10'),
(2201, 86, 'coach_manager', 'coach_manager', 'coach_manager_6', 'Sports Kit', 1, 1, 'INR', 0.00, 1.00, 0.00, '2026-01-23 07:58:10', '2026-01-23 07:58:10'),
(2202, 86, 'coach_manager', 'coach_manager', 'coach_manager_7', 'Lodging-(Triple)', 1, 1, 'INR', 0.00, 1.00, 0.00, '2026-01-23 07:58:10', '2026-01-23 07:58:10'),
(2203, 86, 'coach_manager', 'coach_manager', 'coach_manager_8', 'OPA', 1, 1, 'INR', 0.00, 1.00, 0.00, '2026-01-23 07:58:10', '2026-01-23 07:58:10'),
(2204, 86, 'coach_manager', 'coach_manager', 'coach_manager_9', 'Local Transport (Abroad)', 1, 1, 'INR', 0.00, 1.00, 0.00, '2026-01-23 07:58:10', '2026-01-23 07:58:10'),
(2205, 86, 'coach_manager', 'coach_manager', 'coach_manager_10', 'Equipment/Consumable', 1, 1, 'INR', 0.00, 1.00, 0.00, '2026-01-23 07:58:10', '2026-01-23 07:58:10'),
(2206, 86, 'coach_manager', 'coach_manager', 'coach_manager_11', 'Insurance - Personal Accident', 1, 1, 'INR', 0.00, 1.00, 0.00, '2026-01-23 07:58:10', '2026-01-23 07:58:10'),
(2207, 86, 'coach_manager', 'coach_manager', 'coach_manager_12', 'Entry Fee For Event', 1, 1, 'INR', 0.00, 1.00, 0.00, '2026-01-23 07:58:10', '2026-01-23 07:58:10'),
(2208, 86, 'coach_manager', 'coach_manager', 'coach_manager_13', 'Visa Fee', 1, 1, 'INR', 0.00, 1.00, 0.00, '2026-01-23 07:58:10', '2026-01-23 07:58:10'),
(2209, 86, 'coach_manager', 'coach_manager', 'coach_manager_14', 'Extra Baggage', 1, 1, 'INR', 0.00, 1.00, 0.00, '2026-01-23 07:58:10', '2026-01-23 07:58:10'),
(2210, 86, 'coach_manager', 'coach_manager', 'coach_manager_15', 'Lodging-(Double)', 1, 1, 'INR', 0.00, 1.00, 0.00, '2026-01-23 07:58:10', '2026-01-23 07:58:10'),
(2211, 86, 'coach_manager', 'coach_manager', 'coach_manager_16', 'Filed of Play', 1, 1, 'INR', 440.00, 1.00, 440.00, '2026-01-23 07:58:10', '2026-01-23 07:58:10'),
(2212, 86, 'coach_manager', 'coach_manager', 'coach_manager_17', 'Local Transport (Domestic)', 1, 1, 'INR', 40.00, 1.00, 40.00, '2026-01-23 07:58:10', '2026-01-23 07:58:10'),
(2230, 87, 'athlete', 'athlete', 'athlete_1', 'Lodging-(Single)', 1, 1, 'INR', 0.00, 1.00, 0.00, '2026-01-23 10:31:39', '2026-01-23 10:31:39'),
(2231, 87, 'athlete', 'athlete', 'athlete_2', 'Insurance', 1, 1, 'INR', 0.00, 1.00, 0.00, '2026-01-23 10:31:39', '2026-01-23 10:31:39'),
(2232, 87, 'athlete', 'athlete', 'athlete_3', 'Boarding/Diet', 1, 1, 'INR', 0.00, 1.00, 0.00, '2026-01-23 10:31:39', '2026-01-23 10:31:39'),
(2233, 87, 'athlete', 'athlete', 'athlete_4', 'Additional Diet', 1, 1, 'INR', 0.00, 1.00, 0.00, '2026-01-23 10:31:39', '2026-01-23 10:31:39'),
(2234, 87, 'athlete', 'athlete', 'athlete_5', 'Travel Details', 1, 1, 'INR', 0.00, 1.00, 0.00, '2026-01-23 10:31:39', '2026-01-23 10:31:39'),
(2235, 87, 'athlete', 'athlete', 'athlete_6', 'Sports Kit', 1, 1, 'INR', 0.00, 1.00, 0.00, '2026-01-23 10:31:39', '2026-01-23 10:31:39'),
(2236, 87, 'athlete', 'athlete', 'athlete_7', 'Lodging-(Triple)', 1, 1, 'INR', 0.00, 1.00, 0.00, '2026-01-23 10:31:39', '2026-01-23 10:31:39'),
(2237, 87, 'athlete', 'athlete', 'athlete_8', 'OPA', 1, 1, 'INR', 0.00, 1.00, 0.00, '2026-01-23 10:31:39', '2026-01-23 10:31:39'),
(2238, 87, 'athlete', 'athlete', 'athlete_9', 'Local Transport (Abroad)', 1, 1, 'INR', 0.00, 1.00, 0.00, '2026-01-23 10:31:39', '2026-01-23 10:31:39'),
(2239, 87, 'athlete', 'athlete', 'athlete_10', 'Equipment/Consumable', 1, 1, 'INR', 0.00, 1.00, 0.00, '2026-01-23 10:31:39', '2026-01-23 10:31:39'),
(2240, 87, 'athlete', 'athlete', 'athlete_11', 'Insurance - Personal Accident', 1, 1, 'INR', 0.00, 1.00, 0.00, '2026-01-23 10:31:39', '2026-01-23 10:31:39'),
(2241, 87, 'athlete', 'athlete', 'athlete_12', 'Entry Fee For Event', 1, 1, 'INR', 0.00, 1.00, 0.00, '2026-01-23 10:31:39', '2026-01-23 10:31:39'),
(2242, 87, 'athlete', 'athlete', 'athlete_13', 'Visa Fee', 1, 1, 'INR', 0.00, 1.00, 0.00, '2026-01-23 10:31:39', '2026-01-23 10:31:39'),
(2243, 87, 'athlete', 'athlete', 'athlete_14', 'Extra Baggage', 1, 1, 'INR', 0.00, 1.00, 0.00, '2026-01-23 10:31:39', '2026-01-23 10:31:39'),
(2244, 87, 'athlete', 'athlete', 'athlete_15', 'Lodging-(Double)', 1, 1, 'INR', 60.00, 1.00, 60.00, '2026-01-23 10:31:39', '2026-01-23 10:31:39'),
(2245, 87, 'athlete', 'athlete', 'athlete_16', 'Filed of Play', 1, 1, 'INR', 60.00, 1.00, 60.00, '2026-01-23 10:31:39', '2026-01-23 10:31:39'),
(2246, 87, 'athlete', 'athlete', 'athlete_17', 'Local Transport (Domestic)', 1, 1, 'INR', 550.00, 1.00, 550.00, '2026-01-23 10:31:39', '2026-01-23 10:31:39'),
(2247, 88, 'athlete', 'athlete', 'athlete_1', 'Lodging-(Single)', 1, 11, 'INR', 20.00, 1.00, 220.00, '2026-01-23 11:31:19', '2026-01-23 11:31:19'),
(2248, 88, 'athlete', 'athlete', 'athlete_2', 'Insurance', 1, 21, 'INR', 30.00, 1.00, 630.00, '2026-01-23 11:31:19', '2026-01-23 11:31:19'),
(2249, 88, 'athlete', 'athlete', 'athlete_3', 'Boarding/Diet', 1, 1, 'INR', 0.00, 1.00, 0.00, '2026-01-23 11:31:19', '2026-01-23 11:31:19'),
(2250, 88, 'athlete', 'athlete', 'athlete_4', 'Additional Diet', 1, 1, 'INR', 0.00, 1.00, 0.00, '2026-01-23 11:31:19', '2026-01-23 11:31:19'),
(2251, 88, 'athlete', 'athlete', 'athlete_5', 'Travel Details', 1, 1, 'INR', 0.00, 1.00, 0.00, '2026-01-23 11:31:19', '2026-01-23 11:31:19'),
(2252, 88, 'athlete', 'athlete', 'athlete_6', 'Sports Kit', 1, 1, 'INR', 0.00, 1.00, 0.00, '2026-01-23 11:31:19', '2026-01-23 11:31:19'),
(2253, 88, 'athlete', 'athlete', 'athlete_7', 'Lodging-(Triple)', 1, 1, 'INR', 0.00, 1.00, 0.00, '2026-01-23 11:31:19', '2026-01-23 11:31:19'),
(2254, 88, 'athlete', 'athlete', 'athlete_8', 'OPA', 1, 1, 'INR', 0.00, 1.00, 0.00, '2026-01-23 11:31:19', '2026-01-23 11:31:19'),
(2255, 88, 'athlete', 'athlete', 'athlete_9', 'Local Transport (Abroad)', 1, 1, 'INR', 0.00, 1.00, 0.00, '2026-01-23 11:31:19', '2026-01-23 11:31:19'),
(2256, 88, 'athlete', 'athlete', 'athlete_10', 'Equipment/Consumable', 1, 1, 'INR', 0.00, 1.00, 0.00, '2026-01-23 11:31:19', '2026-01-23 11:31:19'),
(2257, 88, 'athlete', 'athlete', 'athlete_11', 'Insurance - Personal Accident', 1, 1, 'INR', 0.00, 1.00, 0.00, '2026-01-23 11:31:19', '2026-01-23 11:31:19'),
(2258, 88, 'athlete', 'athlete', 'athlete_12', 'Entry Fee For Event', 1, 1, 'INR', 0.00, 1.00, 0.00, '2026-01-23 11:31:19', '2026-01-23 11:31:19'),
(2259, 88, 'athlete', 'athlete', 'athlete_13', 'Visa Fee', 1, 1, 'INR', 0.00, 1.00, 0.00, '2026-01-23 11:31:19', '2026-01-23 11:31:19'),
(2260, 88, 'athlete', 'athlete', 'athlete_14', 'Extra Baggage', 1, 1, 'INR', 0.00, 1.00, 0.00, '2026-01-23 11:31:19', '2026-01-23 11:31:19'),
(2261, 88, 'athlete', 'athlete', 'athlete_15', 'Lodging-(Double)', 1, 1, 'INR', 0.00, 1.00, 0.00, '2026-01-23 11:31:19', '2026-01-23 11:31:19'),
(2262, 88, 'athlete', 'athlete', 'athlete_16', 'Filed of Play', 1, 1, 'INR', 0.00, 1.00, 0.00, '2026-01-23 11:31:19', '2026-01-23 11:31:19'),
(2263, 88, 'athlete', 'athlete', 'athlete_17', 'Local Transport (Domestic)', 1, 1, 'INR', 0.00, 1.00, 0.00, '2026-01-23 11:31:19', '2026-01-23 11:31:19'),
(2264, 88, 'coach_manager', 'coach_manager', 'coach_manager_1', 'Lodging-(Single)', 1, 1, 'INR', 0.00, 1.00, 0.00, '2026-01-23 11:31:19', '2026-01-23 11:31:19'),
(2265, 88, 'coach_manager', 'coach_manager', 'coach_manager_2', 'Insurance', 1, 1, 'INR', 0.00, 1.00, 0.00, '2026-01-23 11:31:19', '2026-01-23 11:31:19'),
(2266, 88, 'coach_manager', 'coach_manager', 'coach_manager_3', 'Boarding/Diet', 1, 1, 'INR', 0.00, 1.00, 0.00, '2026-01-23 11:31:19', '2026-01-23 11:31:19'),
(2267, 88, 'coach_manager', 'coach_manager', 'coach_manager_4', 'Additional Diet', 1, 1, 'INR', 0.00, 1.00, 0.00, '2026-01-23 11:31:19', '2026-01-23 11:31:19'),
(2268, 88, 'coach_manager', 'coach_manager', 'coach_manager_5', 'Travel Details', 1, 1, 'INR', 0.00, 1.00, 0.00, '2026-01-23 11:31:19', '2026-01-23 11:31:19'),
(2269, 88, 'coach_manager', 'coach_manager', 'coach_manager_6', 'Sports Kit', 1, 1, 'INR', 0.00, 1.00, 0.00, '2026-01-23 11:31:19', '2026-01-23 11:31:19'),
(2270, 88, 'coach_manager', 'coach_manager', 'coach_manager_7', 'Lodging-(Triple)', 1, 1, 'INR', 0.00, 1.00, 0.00, '2026-01-23 11:31:19', '2026-01-23 11:31:19'),
(2271, 88, 'coach_manager', 'coach_manager', 'coach_manager_8', 'OPA', 1, 1, 'INR', 0.00, 1.00, 0.00, '2026-01-23 11:31:19', '2026-01-23 11:31:19'),
(2272, 88, 'coach_manager', 'coach_manager', 'coach_manager_9', 'Local Transport (Abroad)', 1, 1, 'INR', 0.00, 1.00, 0.00, '2026-01-23 11:31:19', '2026-01-23 11:31:19'),
(2273, 88, 'coach_manager', 'coach_manager', 'coach_manager_10', 'Equipment/Consumable', 1, 1, 'INR', 0.00, 1.00, 0.00, '2026-01-23 11:31:19', '2026-01-23 11:31:19'),
(2274, 88, 'coach_manager', 'coach_manager', 'coach_manager_11', 'Insurance - Personal Accident', 1, 1, 'INR', 0.00, 1.00, 0.00, '2026-01-23 11:31:19', '2026-01-23 11:31:19'),
(2275, 88, 'coach_manager', 'coach_manager', 'coach_manager_12', 'Entry Fee For Event', 1, 1, 'INR', 0.00, 1.00, 0.00, '2026-01-23 11:31:19', '2026-01-23 11:31:19'),
(2276, 88, 'coach_manager', 'coach_manager', 'coach_manager_13', 'Visa Fee', 1, 1, 'INR', 0.00, 1.00, 0.00, '2026-01-23 11:31:19', '2026-01-23 11:31:19'),
(2277, 88, 'coach_manager', 'coach_manager', 'coach_manager_14', 'Extra Baggage', 1, 1, 'INR', 0.00, 1.00, 0.00, '2026-01-23 11:31:19', '2026-01-23 11:31:19'),
(2278, 88, 'coach_manager', 'coach_manager', 'coach_manager_15', 'Lodging-(Double)', 1, 1, 'INR', 0.00, 1.00, 0.00, '2026-01-23 11:31:19', '2026-01-23 11:31:19'),
(2279, 88, 'coach_manager', 'coach_manager', 'coach_manager_16', 'Filed of Play', 1, 11, 'INR', 40.00, 1.00, 440.00, '2026-01-23 11:31:19', '2026-01-23 11:31:19'),
(2280, 88, 'coach_manager', 'coach_manager', 'coach_manager_17', 'Local Transport (Domestic)', 1, 21, 'INR', 30.00, 1.00, 630.00, '2026-01-23 11:31:19', '2026-01-23 11:31:19');

-- --------------------------------------------------------

--
-- Table structure for table `proposal_return_comments`
--

CREATE TABLE `proposal_return_comments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `proposal_id` bigint(20) UNSIGNED NOT NULL,
  `officer_id` bigint(20) UNSIGNED NOT NULL,
  `step_number` int(11) NOT NULL,
  `comments` text NOT NULL,
  `returned_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `proposal_return_comments`
--

INSERT INTO `proposal_return_comments` (`id`, `proposal_id`, `officer_id`, `step_number`, `comments`, `returned_at`, `created_at`, `updated_at`) VALUES
(15, 87, 6, 3, 'not accepted', '2026-01-23 08:07:50', '2026-01-23 08:07:50', '2026-01-23 08:07:50');

-- --------------------------------------------------------

--
-- Table structure for table `proposal_stakeholders`
--

CREATE TABLE `proposal_stakeholders` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `proposal_id` bigint(20) UNSIGNED NOT NULL,
  `athlete_id` bigint(20) UNSIGNED NOT NULL,
  `stakeholder_type` enum('athlete','coach','manager') NOT NULL,
  `scheme` varchar(255) NOT NULL DEFAULT 'cost_to_government',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `proposal_stakeholders`
--

INSERT INTO `proposal_stakeholders` (`id`, `proposal_id`, `athlete_id`, `stakeholder_type`, `scheme`, `created_at`, `updated_at`) VALUES
(185, 85, 21, 'athlete', 'cost_to_government', '2026-01-23 07:56:25', '2026-01-23 07:56:25'),
(186, 85, 12, 'coach', 'cost_to_government', '2026-01-23 07:56:25', '2026-01-23 07:56:25'),
(187, 86, 13, 'athlete', 'cost_to_government', '2026-01-23 07:58:10', '2026-01-23 07:58:10'),
(188, 86, 21, 'athlete', 'cost_to_government', '2026-01-23 07:58:10', '2026-01-23 07:58:10'),
(189, 86, 12, 'coach', 'cost_to_government', '2026-01-23 07:58:10', '2026-01-23 07:58:10'),
(191, 87, 13, 'athlete', 'cost_to_government', '2026-01-23 10:31:39', '2026-01-23 10:31:39'),
(192, 88, 13, 'athlete', 'cost_to_government', '2026-01-23 11:31:19', '2026-01-23 11:31:19'),
(193, 88, 12, 'coach', 'cost_to_government', '2026-01-23 11:31:19', '2026-01-23 11:31:19');

-- --------------------------------------------------------

--
-- Table structure for table `rejected_athletes`
--

CREATE TABLE `rejected_athletes` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `aadhaar_number` text DEFAULT NULL,
  `aadhaar_data` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`aadhaar_data`)),
  `state_id` bigint(20) UNSIGNED DEFAULT NULL,
  `source` enum('manual','google','excel') NOT NULL DEFAULT 'manual',
  `documents` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`documents`)),
  `rejected_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `rejected_by` bigint(20) UNSIGNED DEFAULT NULL,
  `rejection_reason` text DEFAULT NULL,
  `original_created_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `roles`
--

CREATE TABLE `roles` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `display_name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `guard_name` varchar(255) NOT NULL DEFAULT 'web',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `roles`
--

INSERT INTO `roles` (`id`, `name`, `display_name`, `description`, `guard_name`, `created_at`, `updated_at`) VALUES
(1, 'super_admin_full', 'Super Admin (Full Access)', 'Complete system access with all permissions', 'web', '2025-12-07 12:54:17', '2025-12-07 12:54:17'),
(2, 'super_admin_manager', 'Super Admin Manager', 'Advanced management access with most permissions', 'web', '2025-12-07 12:54:18', '2025-12-07 12:54:18'),
(3, 'state_admin_manager', 'Federation Admin Manager', 'Full management access for assigned federation', 'web', '2025-12-07 12:54:18', '2025-12-08 04:21:13'),
(4, 'state_admin_viewer', 'Federation Admin Viewer', 'Read-only access for assigned federation', 'web', '2025-12-07 12:54:18', '2025-12-08 04:21:13'),
(5, 'state_admin_limited', 'Federation Admin Limited', 'Basic view access only', 'web', '2025-12-07 12:54:18', '2025-12-08 04:21:13');

-- --------------------------------------------------------

--
-- Table structure for table `role_athlete`
--

CREATE TABLE `role_athlete` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `role_id` bigint(20) UNSIGNED NOT NULL,
  `athlete_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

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
('0XhTNYATEcuRfSRLN3SBQQGXvd6hbrLM8FaDNdXy', NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Code/1.106.2 Chrome/138.0.7204.251 Electron/37.7.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiYTZaSlNXSFozZWdxOFJld2psZk5jeW5RTnhKSmpNYjhqN2V2bzJDdCI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMCI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1769495257),
('B4ZOEmaC1xu9oH66Uee4TpG0W6hneoqJ2jVRXrqY', NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Code/1.106.2 Chrome/138.0.7204.251 Electron/37.7.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiQWFzQ1FXVngxRWhwOVJ2dTdEYmVSVHk1VklRSGhvZWhTc2hGcXhyZCI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MTA0OiJodHRwOi8vMTI3LjAuMC4xOjgwMDAvYWRtaW4va3ljP2lkPWQxYzRjMDljLTVjMzEtNDRlNC1iZjRmLTI4YzJkOWI3NmYzYyZ2c2NvZGVCcm93c2VyUmVxSWQ9MTc2OTQ5NDk0MTkzNCI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1769494941),
('cie1fDu7snFzWKpHJ5hN91dRhIsGRNsDLSlHlKlK', NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Code/1.106.2 Chrome/138.0.7204.251 Electron/37.7.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoic1RqRlhsb1NRc3VLV3JIZ2FsMXVJMHZTeUdpVFNhUENXSk5hdU1NaCI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzM6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9hZG1pbi9sb2dpbiI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1769494642),
('k2A3og2sscNrX4UJePsGDmLx1tsXV5Bi1jn82toS', NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Code/1.106.2 Chrome/138.0.7204.251 Electron/37.7.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoieE9kbDc3b0ZlOG9ic2Y5b1dwdEJGSjNheGpheVFwc1o3bWluUlkwNyI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MTA0OiJodHRwOi8vMTI3LjAuMC4xOjgwMDAvYWRtaW4va3ljP2lkPWRlYTA4NDA2LTYzYjAtNGE1OC1iYjk4LWZiMWQwMTY0YWIyMiZ2c2NvZGVCcm93c2VyUmVxSWQ9MTc2OTQ5NDY0MjQ3OCI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1769494642),
('Oietsm92QgcnPXjdYYMgQ53WuJHU7PS9cBjwDya2', NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoickh0NHdLcVQ0bTAySzZZdDhaM3dXSHlycDhHYTBKa3FrNVVqWUlwdiI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMCI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1769496764),
('OoTpvt4HUQLjJ4hRERd30AT5HbYvR1l8qg1aFrKD', NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoia3RSc2FpUzFZcWZ1eEtnd2ZSY1puVTZnekRLZklOYkVmVG1HazRwdCI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJuZXciO2E6MDp7fXM6Mzoib2xkIjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzM6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9hdXRoL2dvb2dsZSI7fX0=', 1769241337),
('PsLwdDCsUT3Sjcp2RdV0lyo7mc5PRXMKiPQaeWVn', NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiSGVEQXQ0Q1JiMlRGblREa0ZSYm9pY21RSnFacm9SclNuYk9oZWwzVSI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6Mjc6Imh0dHA6Ly9sb2NhbGhvc3Q6ODAwMC9hZG1pbiI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fXM6NTg6ImxvZ2luX3N1cGVyX2FkbWluXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiO2k6MTt9', 1769498681),
('QZ7NErVKlOU5KgTFPUBc1bRdQr00qXuwLyU5n1dz', NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Code/1.106.2 Chrome/138.0.7204.251 Electron/37.7.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiMzRyNk1LdUs5UTZudGJtaEs4TW0wclFTZWFhUTcxdzl6bkdyS0hLYSI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzM6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9hZG1pbi9sb2dpbiI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1769494941),
('SIJfbPaQcGfd6P9P0Jrwhy3FkuUaB8S02yKcN2H2', NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', 'YTo1OntzOjY6Il90b2tlbiI7czo0MDoiZTBYNG1kQk1odUxBdHdsWEJDYWNkQktUMGNXR25qaEZ2RENwVzRFWCI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJuZXciO2E6MDp7fXM6Mzoib2xkIjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6NTU6Imh0dHA6Ly9sb2NhbGhvc3Q6ODAwMC9hZG1pbi9hdGhsZXRlLW1hbmFnZW1lbnQvYXRobGV0ZXMiO31zOjEwOiJsb2dpbl90aW1lIjtPOjI1OiJJbGx1bWluYXRlXFN1cHBvcnRcQ2FyYm9uIjozOntzOjQ6ImRhdGUiO3M6MjY6IjIwMjYtMDEtMjQgMTc6NTE6NDMuODAwOTcyIjtzOjEzOiJ0aW1lem9uZV90eXBlIjtpOjM7czo4OiJ0aW1lem9uZSI7czoxMjoiQXNpYS9Lb2xrYXRhIjt9czo1ODoibG9naW5fc3VwZXJfYWRtaW5fNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI7aToxO30=', 1769258194),
('t4oU3rp65sAj9oYaI2gBT1RMZszV6IVZoWYN42BM', NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Code/1.106.2 Chrome/138.0.7204.251 Electron/37.7.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiZVNyN25uZEJmNmJyQzVqdDVVZEJKZnRMTmpwdWFCY2duc3ZkM2dJTyI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzM6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9hZG1pbi9sb2dpbiI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1769495270),
('uKtcjlwITu9wNV48u5gXKmlM240tcTTiFDbN6Nt5', NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Code/1.106.2 Chrome/138.0.7204.251 Electron/37.7.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiNVVLN1EzdExJMjZLU2YyNXAyUkpkN2xlR3hjMzU2SjdEWm9oNnpQUSI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMCI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1769494728),
('vw64Nvb7L9yiQ2tRjoewNNsxMkI7aJ8ZctXndfxr', NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Code/1.106.2 Chrome/138.0.7204.251 Electron/37.7.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiMG5nVmdrbGVFazlrdUtUbWd1bFBjYUtXSEtUYXJlU1pGRHoyVkhzUiI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6Mjc6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9sb2dpbiI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1769495265),
('yGXLamxX3UKXMbNAEJifssQKy1E97FiHePgs73fD', NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiMGdhZFo5T21oa3Y5aDN1R1VwV0JvMVZWazBYVWdqbXY5aHhTa3dmZCI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJuZXciO2E6MDp7fXM6Mzoib2xkIjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6NTc6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwNi9hcGkvYXRobGV0ZXMvbGlzdD91c2VyX3JvbGU9YXRobGV0ZSI7fXM6NTQ6ImxvZ2luX2FjYWRlbXlfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI7aToxMTt9', 1770450665),
('ZGtohZOOJdbXYCtTsVkXn6VzF7zANVpbhMWUCxB1', NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiOERqTjJxWmM3YlM4Y0E1UWthRE4wRmJIT2hFVHZ1SGNsOGppYnBTbCI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzM6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9hZG1pbi9sb2dpbiI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1782274930);

-- --------------------------------------------------------

--
-- Table structure for table `states`
--

CREATE TABLE `states` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `code` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `states`
--

INSERT INTO `states` (`id`, `code`, `name`, `created_at`, `updated_at`) VALUES
(1, 'andhra-pradesh', 'Andhra Pradesh', NULL, NULL),
(2, 'arunachal-pradesh', 'Arunachal Pradesh', NULL, NULL),
(3, 'assam', 'Assam', NULL, NULL),
(4, 'bihar', 'Bihar', NULL, NULL),
(5, 'chhattisgarh', 'Chhattisgarh', NULL, NULL),
(6, 'goa', 'Goa', NULL, NULL),
(7, 'gujarat', 'Gujarat', NULL, NULL),
(8, 'haryana', 'Haryana', NULL, NULL),
(9, 'himachal-pradesh', 'Himachal Pradesh', NULL, NULL),
(10, 'jharkhand', 'Jharkhand', NULL, NULL),
(11, 'karnataka', 'Karnataka', NULL, NULL),
(12, 'kerala', 'Kerala', NULL, NULL),
(13, 'madhya-pradesh', 'Madhya Pradesh', NULL, NULL),
(14, 'maharashtra', 'Maharashtra', NULL, NULL),
(15, 'manipur', 'Manipur', NULL, NULL),
(16, 'meghalaya', 'Meghalaya', NULL, NULL),
(17, 'mizoram', 'Mizoram', NULL, NULL),
(18, 'nagaland', 'Nagaland', NULL, NULL),
(19, 'odisha', 'Odisha', NULL, NULL),
(20, 'punjab', 'Punjab', NULL, NULL),
(21, 'rajasthan', 'Rajasthan', NULL, NULL),
(22, 'sikkim', 'Sikkim', NULL, NULL),
(23, 'tamil-nadu', 'Tamil Nadu', NULL, NULL),
(24, 'telangana', 'Telangana', NULL, NULL),
(25, 'tripura', 'Tripura', NULL, NULL),
(26, 'uttar-pradesh', 'Uttar Pradesh', NULL, NULL),
(27, 'uttarakhand', 'Uttarakhand', NULL, NULL),
(28, 'west-bengal', 'West Bengal', NULL, NULL),
(29, 'delhi', 'Delhi', NULL, NULL),
(30, 'jammu-kashmir', 'Jammu & Kashmir', NULL, NULL),
(31, 'ladakh', 'Ladakh', NULL, NULL),
(32, 'chandigarh', 'Chandigarh', NULL, NULL),
(33, 'dadra-nagar-haveli', 'Dadra & Nagar Haveli', NULL, NULL),
(34, 'daman-diu', 'Daman & Diu', NULL, NULL),
(35, 'lakshadweep', 'Lakshadweep', NULL, NULL),
(36, 'puducherry', 'Puducherry', NULL, NULL),
(37, 'andaman-nicobar', 'Andaman & Nicobar Islands', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `state_admins`
--

CREATE TABLE `state_admins` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `super_admin_id` bigint(20) UNSIGNED NOT NULL,
  `role_id` bigint(20) UNSIGNED DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `state_id` varchar(255) NOT NULL,
  `federation_id` bigint(20) UNSIGNED DEFAULT NULL,
  `unique_id` varchar(255) NOT NULL,
  `state_logo` varchar(255) DEFAULT NULL,
  `documents` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`documents`)),
  `status` enum('active','inactive','suspended') NOT NULL DEFAULT 'active',
  `is_suspended` tinyint(1) NOT NULL DEFAULT 0,
  `permissions` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`permissions`)),
  `sports_mapping` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`sports_mapping`)),
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `state_admins`
--

INSERT INTO `state_admins` (`id`, `super_admin_id`, `role_id`, `name`, `email`, `email_verified_at`, `password`, `phone`, `state_id`, `federation_id`, `unique_id`, `state_logo`, `documents`, `status`, `is_suspended`, `permissions`, `sports_mapping`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 1, 3, 'All India Chess Federation', 'admin@test.in', '2025-12-08 12:20:37', '$2y$12$egxBkt3dab5iCvIEDuedgO2YqNHDWdK0gZ96Z2LznWp206IL6MU5a', '+918707409896', '1', 1, 'STA000001', 'uploads/state-admins/logos/Yar2YtDa9khYKW7EeTMz3WvVwo274H7DqkDVZF8e.jpg', NULL, 'active', 0, NULL, '[\"chess\"]', NULL, '2025-12-08 12:20:37', '2026-01-15 06:25:03'),
(2, 1, 3, 'Amateur Baseball Federation of India', 'admin@tests.in', '2025-12-08 12:33:56', '$2y$12$opgYYp9GbQmdpKHaA49.6OCH4UFhofOv8s9g.1lmGNyBaI9n5hozO', '+919507409865', '5', 5, 'STA000002', NULL, NULL, 'active', 0, '[\"athletes.approve\",\"athletes.manage\",\"athletes.reject\",\"athletes.status\",\"athletes.suspend\",\"athletes.view\",\"competitions.view\",\"kyc.manage\",\"kyc.reject\",\"kyc.verify\",\"kyc.view\",\"reports.view\"]', '[\"baseball\"]', NULL, '2025-12-08 12:33:56', '2026-01-13 03:37:45'),
(3, 1, 3, 'All India Tennis Association', 'rajesh.kumar@biharsports.in', NULL, '$2y$12$ensoAdyYEMyNMDuYic3kA./H./avYl4xG37NjRYmUjBOJnasxEKa2', '+919876543210', '4', 4, 'STA000003', 'uploads/state-admins/logos/c3s0pVYmmYNK9D6o9WPkOvsO0q8GkCitKqNJ4uXh.jpg', NULL, 'active', 0, NULL, '[\"tennis\"]', NULL, '2026-01-14 07:02:57', '2026-01-14 11:36:04'),
(4, 1, NULL, 'Priya Singh', 'priya.singh@biharsports.in', NULL, '$2y$12$biI6IDoX6ijgQ/vymamhcum5w/NsQtGIqmmEiks16SDEIuPaffQeS', '+919876543211', '1', NULL, 'STA000004', NULL, NULL, 'active', 0, '[\"athletes.approve\",\"athletes.manage\",\"athletes.reject\",\"athletes.status\",\"athletes.suspend\",\"athletes.view\",\"competitions.view\",\"kyc.manage\",\"kyc.reject\",\"kyc.verify\",\"kyc.view\",\"reports.view\"]', NULL, NULL, '2026-01-14 07:02:57', '2026-01-14 07:07:45'),
(5, 1, NULL, 'Amit Sharma', 'amit.sharma@biharsports.in', NULL, '$2y$12$g6TGLFj4s2PPbrLaDz8.z.VNBuzqm.jpsqF/oTIJrfpzgZkunpyBW', '+919876543212', '1', NULL, 'STA000005', NULL, NULL, 'active', 0, '[\"athletes.approve\",\"athletes.manage\",\"athletes.reject\",\"athletes.status\",\"athletes.suspend\",\"athletes.view\",\"competitions.view\",\"kyc.manage\",\"kyc.reject\",\"kyc.verify\",\"kyc.view\",\"reports.view\"]', NULL, NULL, '2026-01-14 07:02:57', '2026-01-14 07:07:45'),
(6, 1, NULL, 'Sunita Devi', 'sunita.devi@biharsports.in', NULL, '$2y$12$EINvE6ihWtWbY0ekf0xnNu9pyYZcfCCDOG7W2po1u4YvP3HHLrNN.', '+919876543213', '1', NULL, 'STA000006', NULL, NULL, 'active', 0, '[\"athletes.approve\",\"athletes.manage\",\"athletes.reject\",\"athletes.status\",\"athletes.suspend\",\"athletes.view\",\"competitions.view\",\"kyc.manage\",\"kyc.reject\",\"kyc.verify\",\"kyc.view\",\"reports.view\"]', NULL, NULL, '2026-01-14 07:02:57', '2026-01-14 07:07:45'),
(7, 1, 3, 'Volleyball Federation of India', 'vikram.yadav@biharsports.in', NULL, '$2y$12$uQoEWLNBkM22d3IjiyYKtOkBEh28NdgbPqE9/1gBUQ3pCPH9SDlEa', '+919876543214', '52', 52, 'STA000007', NULL, NULL, 'active', 0, NULL, '[\"volleyball\"]', NULL, '2026-01-14 07:02:58', '2026-01-16 04:42:13');

-- --------------------------------------------------------

--
-- Table structure for table `state_admin_documents`
--

CREATE TABLE `state_admin_documents` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `state_admin_id` bigint(20) UNSIGNED NOT NULL,
  `document_type` varchar(255) NOT NULL,
  `file_name` varchar(255) NOT NULL,
  `file_path` varchar(255) NOT NULL,
  `file_size` varchar(255) DEFAULT NULL,
  `mime_type` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `state_admin_logs`
--

CREATE TABLE `state_admin_logs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `action` varchar(255) NOT NULL,
  `entity_type` varchar(255) NOT NULL DEFAULT 'state_admin',
  `entity_id` bigint(20) UNSIGNED DEFAULT NULL,
  `entity_name` varchar(255) DEFAULT NULL,
  `target_entity` varchar(255) DEFAULT NULL,
  `target_id` bigint(20) UNSIGNED DEFAULT NULL,
  `description` text DEFAULT NULL,
  `reason` text DEFAULT NULL,
  `admin_type` varchar(255) NOT NULL DEFAULT 'super_admin',
  `admin_id` bigint(20) UNSIGNED DEFAULT NULL,
  `admin_name` varchar(255) DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'completed',
  `details` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`details`)),
  `old_values` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`old_values`)),
  `new_values` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`new_values`)),
  `ip_address` varchar(255) DEFAULT NULL,
  `user_agent` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `state_admin_logs`
--

INSERT INTO `state_admin_logs` (`id`, `user_id`, `action`, `entity_type`, `entity_id`, `entity_name`, `target_entity`, `target_id`, `description`, `reason`, `admin_type`, `admin_id`, `admin_name`, `status`, `details`, `old_values`, `new_values`, `ip_address`, `user_agent`, `created_at`, `updated_at`) VALUES
(1, 2, 'create', 'state_admin', 2, 'All India Football Federation', 'state_admin', 2, 'Federation Admin created by Super Admin: All India Football Federation for 2', NULL, 'super_admin', NULL, NULL, 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-12-08 12:33:57', '2025-12-08 12:33:57'),
(2, 1, 'login', 'state_admin', NULL, NULL, NULL, NULL, 'Federation Admin logged in successfully', NULL, 'state_admin', 1, 'All India Chess Federation', 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-12-08 12:41:32', '2025-12-08 12:41:32'),
(3, 1, 'login', 'state_admin', NULL, NULL, NULL, NULL, 'Federation Admin logged in successfully', NULL, 'state_admin', 1, 'All India Chess Federation', 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-12-08 22:14:35', '2025-12-08 22:14:35'),
(4, 1, 'login', 'state_admin', NULL, NULL, NULL, NULL, 'Federation Admin logged in successfully', NULL, 'state_admin', 1, 'All India Chess Federation', 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-12-09 22:39:20', '2025-12-09 22:39:20'),
(5, 1, 'login', 'state_admin', NULL, NULL, NULL, NULL, 'Federation Admin logged in successfully', NULL, 'state_admin', 1, 'All India Chess Federation', 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-12-10 12:33:37', '2025-12-10 12:33:37'),
(6, 1, 'login', 'state_admin', NULL, NULL, NULL, NULL, 'Federation Admin logged in successfully', NULL, 'state_admin', 1, 'All India Chess Federation', 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-12-10 22:55:29', '2025-12-10 22:55:29'),
(7, 1, 'login', 'state_admin', NULL, NULL, NULL, NULL, 'Federation Admin logged in successfully', NULL, 'state_admin', 1, 'All India Chess Federation', 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-12-11 22:40:53', '2025-12-11 22:40:53'),
(8, 1, 'login', 'state_admin', NULL, NULL, NULL, NULL, 'Federation Admin logged in successfully', NULL, 'state_admin', 1, 'All India Chess Federation', 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-12-12 02:47:16', '2025-12-12 02:47:16'),
(9, 1, 'login', 'state_admin', NULL, NULL, NULL, NULL, 'Federation Admin logged in successfully', NULL, 'state_admin', 1, 'All India Chess Federation', 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-12-12 05:22:08', '2025-12-12 05:22:08'),
(10, 1, 'login', 'state_admin', NULL, NULL, NULL, NULL, 'Federation Admin logged in successfully', NULL, 'state_admin', 1, 'All India Chess Federation', 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-12-12 06:39:31', '2025-12-12 06:39:31'),
(11, 1, 'login', 'state_admin', NULL, NULL, NULL, NULL, 'Federation Admin logged in successfully', NULL, 'state_admin', 1, 'All India Chess Federation', 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-12-12 07:42:59', '2025-12-12 07:42:59'),
(12, 1, 'login', 'state_admin', NULL, NULL, NULL, NULL, 'Federation Admin logged in successfully', NULL, 'state_admin', 1, 'All India Chess Federation', 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-12-12 22:07:43', '2025-12-12 22:07:43'),
(13, 1, 'login', 'state_admin', NULL, NULL, NULL, NULL, 'Federation Admin logged in successfully', NULL, 'state_admin', 1, 'All India Chess Federation', 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-12-12 22:08:46', '2025-12-12 22:08:46'),
(14, 1, 'login', 'state_admin', NULL, NULL, NULL, NULL, 'Federation Admin logged in successfully', NULL, 'state_admin', 1, 'All India Chess Federation', 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-12-13 02:43:25', '2025-12-13 02:43:25'),
(15, 1, 'login', 'state_admin', NULL, NULL, NULL, NULL, 'Federation Admin logged in successfully', NULL, 'state_admin', 1, 'All India Chess Federation', 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-12-13 03:40:09', '2025-12-13 03:40:09'),
(16, 1, 'login', 'state_admin', NULL, NULL, NULL, NULL, 'Federation Admin logged in successfully', NULL, 'state_admin', 1, 'All India Chess Federation', 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-12-13 04:02:38', '2025-12-13 04:02:38'),
(17, 1, 'login', 'state_admin', NULL, NULL, NULL, NULL, 'Federation Admin logged in successfully', NULL, 'state_admin', 1, 'All India Chess Federation', 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-12-13 04:43:23', '2025-12-13 04:43:23'),
(18, 1, 'login', 'state_admin', NULL, NULL, NULL, NULL, 'Federation Admin logged in successfully', NULL, 'state_admin', 1, 'All India Chess Federation', 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-12-13 09:46:01', '2025-12-13 09:46:01'),
(19, 1, 'login', 'state_admin', NULL, NULL, NULL, NULL, 'Federation Admin logged in successfully', NULL, 'state_admin', 1, 'All India Chess Federation', 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-12-13 10:40:47', '2025-12-13 10:40:47'),
(20, 1, 'login', 'state_admin', NULL, NULL, NULL, NULL, 'Federation Admin logged in successfully', NULL, 'state_admin', 1, 'All India Chess Federation', 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-12-13 11:24:30', '2025-12-13 11:24:30'),
(21, 1, 'login', 'state_admin', NULL, NULL, NULL, NULL, 'Federation Admin logged in successfully', NULL, 'state_admin', 1, 'All India Chess Federation', 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-12-13 11:51:42', '2025-12-13 11:51:42'),
(22, 1, 'login', 'state_admin', NULL, NULL, NULL, NULL, 'Federation Admin logged in successfully', NULL, 'state_admin', 1, 'All India Chess Federation', 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-12-13 11:53:36', '2025-12-13 11:53:36'),
(23, 1, 'login', 'state_admin', NULL, NULL, NULL, NULL, 'Federation Admin logged in successfully', NULL, 'state_admin', 1, 'All India Chess Federation', 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-12-13 12:02:47', '2025-12-13 12:02:47'),
(24, 1, 'login', 'state_admin', NULL, NULL, NULL, NULL, 'Federation Admin logged in successfully', NULL, 'state_admin', 1, 'All India Chess Federation', 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-12-13 12:06:20', '2025-12-13 12:06:20'),
(25, 1, 'login', 'state_admin', NULL, NULL, NULL, NULL, 'Federation Admin logged in successfully', NULL, 'state_admin', 1, 'All India Chess Federation', 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-12-13 12:11:31', '2025-12-13 12:11:31'),
(26, 1, 'login', 'state_admin', NULL, NULL, NULL, NULL, 'Federation Admin logged in successfully', NULL, 'state_admin', 1, 'All India Chess Federation', 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-12-13 12:23:37', '2025-12-13 12:23:37'),
(27, 1, 'login', 'state_admin', NULL, NULL, NULL, NULL, 'Federation Admin logged in successfully', NULL, 'state_admin', 1, 'All India Chess Federation', 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-12-13 12:31:23', '2025-12-13 12:31:23'),
(28, 1, 'login', 'state_admin', NULL, NULL, NULL, NULL, 'Federation Admin logged in successfully', NULL, 'state_admin', 1, 'All India Chess Federation', 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-12-14 04:31:31', '2025-12-14 04:31:31'),
(29, 1, 'login', 'state_admin', NULL, NULL, NULL, NULL, 'Federation Admin logged in successfully', NULL, 'state_admin', 1, 'All India Chess Federation', 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-12-14 04:34:59', '2025-12-14 04:34:59'),
(30, 1, 'login', 'state_admin', NULL, NULL, NULL, NULL, 'Federation Admin logged in successfully', NULL, 'state_admin', 1, 'All India Chess Federation', 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-12-14 05:05:04', '2025-12-14 05:05:04'),
(31, 1, 'login', 'state_admin', NULL, NULL, NULL, NULL, 'Federation Admin logged in successfully', NULL, 'state_admin', 1, 'All India Chess Federation', 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-12-14 05:23:44', '2025-12-14 05:23:44'),
(32, 1, 'login', 'state_admin', NULL, NULL, NULL, NULL, 'Federation Admin logged in successfully', NULL, 'state_admin', 1, 'All India Chess Federation', 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-12-14 05:29:40', '2025-12-14 05:29:40'),
(33, 1, 'login', 'state_admin', NULL, NULL, NULL, NULL, 'Federation Admin logged in successfully', NULL, 'state_admin', 1, 'All India Chess Federation', 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-12-14 05:38:17', '2025-12-14 05:38:17'),
(34, 1, 'login', 'state_admin', NULL, NULL, NULL, NULL, 'Federation Admin logged in successfully', NULL, 'state_admin', 1, 'All India Chess Federation', 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-12-14 23:18:37', '2025-12-14 23:18:37'),
(35, 1, 'login', 'state_admin', NULL, NULL, NULL, NULL, 'Federation Admin logged in successfully', NULL, 'state_admin', 1, 'All India Chess Federation', 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-12-15 00:06:46', '2025-12-15 00:06:46'),
(36, 1, 'login', 'state_admin', NULL, NULL, NULL, NULL, 'Federation Admin logged in successfully', NULL, 'state_admin', 1, 'All India Chess Federation', 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-12-15 00:23:46', '2025-12-15 00:23:46'),
(37, 1, 'login', 'state_admin', NULL, NULL, NULL, NULL, 'Federation Admin logged in successfully', NULL, 'state_admin', 1, 'All India Chess Federation', 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-12-15 00:25:39', '2025-12-15 00:25:39'),
(38, 1, 'login', 'state_admin', NULL, NULL, NULL, NULL, 'Federation Admin logged in successfully', NULL, 'state_admin', 1, 'All India Chess Federation', 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-12-15 00:33:35', '2025-12-15 00:33:35'),
(39, 1, 'login', 'state_admin', NULL, NULL, NULL, NULL, 'Federation Admin logged in successfully', NULL, 'state_admin', 1, 'All India Chess Federation', 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-12-15 00:59:28', '2025-12-15 00:59:28'),
(40, 1, 'login', 'state_admin', NULL, NULL, NULL, NULL, 'Federation Admin logged in successfully', NULL, 'state_admin', 1, 'All India Chess Federation', 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-12-15 01:03:35', '2025-12-15 01:03:35'),
(41, 1, 'login', 'state_admin', NULL, NULL, NULL, NULL, 'Federation Admin logged in successfully', NULL, 'state_admin', 1, 'All India Chess Federation', 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-12-15 01:14:12', '2025-12-15 01:14:12'),
(42, 1, 'login', 'state_admin', NULL, NULL, NULL, NULL, 'Federation Admin logged in successfully', NULL, 'state_admin', 1, 'All India Chess Federation', 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-12-15 01:57:54', '2025-12-15 01:57:54'),
(43, 1, 'login', 'state_admin', NULL, NULL, NULL, NULL, 'Federation Admin logged in successfully', NULL, 'state_admin', 1, 'All India Chess Federation', 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-12-16 00:46:25', '2025-12-16 00:46:25'),
(44, 1, 'login', 'state_admin', NULL, NULL, NULL, NULL, 'Federation Admin logged in successfully', NULL, 'state_admin', 1, 'All India Chess Federation', 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-12-16 05:35:24', '2025-12-16 05:35:24'),
(45, 1, 'login', 'state_admin', NULL, NULL, NULL, NULL, 'Federation Admin logged in successfully', NULL, 'state_admin', 1, 'All India Chess Federation', 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-12-17 00:07:06', '2025-12-17 00:07:06'),
(46, 1, 'login', 'state_admin', NULL, NULL, NULL, NULL, 'Federation Admin logged in successfully', NULL, 'state_admin', 1, 'All India Chess Federation', 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-12-17 01:05:40', '2025-12-17 01:05:40'),
(47, 1, 'login', 'state_admin', NULL, NULL, NULL, NULL, 'Federation Admin logged in successfully', NULL, 'state_admin', 1, 'All India Chess Federation', 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-12-17 01:47:20', '2025-12-17 01:47:20'),
(48, 1, 'login', 'state_admin', NULL, NULL, NULL, NULL, 'Federation Admin logged in successfully', NULL, 'state_admin', 1, 'All India Chess Federation', 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-12-17 03:49:33', '2025-12-17 03:49:33'),
(49, 1, 'login', 'state_admin', NULL, NULL, NULL, NULL, 'Federation Admin logged in successfully', NULL, 'state_admin', 1, 'All India Chess Federation', 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-12-18 22:46:54', '2025-12-18 22:46:54'),
(50, 1, 'login', 'state_admin', NULL, NULL, NULL, NULL, 'Federation Admin logged in successfully', NULL, 'state_admin', 1, 'All India Chess Federation', 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-12-19 02:04:37', '2025-12-19 02:04:37'),
(51, 1, 'login', 'state_admin', NULL, NULL, NULL, NULL, 'Federation Admin logged in successfully', NULL, 'state_admin', 1, 'All India Chess Federation', 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-12-19 05:52:47', '2025-12-19 05:52:47'),
(52, 1, 'login', 'state_admin', NULL, NULL, NULL, NULL, 'Federation Admin logged in successfully', NULL, 'state_admin', 1, 'All India Chess Federation', 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-12-19 05:56:44', '2025-12-19 05:56:44'),
(53, 1, 'login', 'state_admin', NULL, NULL, NULL, NULL, 'Federation Admin logged in successfully', NULL, 'state_admin', 1, 'All India Chess Federation', 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-12-19 06:22:44', '2025-12-19 06:22:44'),
(54, 1, 'login', 'state_admin', NULL, NULL, NULL, NULL, 'Federation Admin logged in successfully', NULL, 'state_admin', 1, 'All India Chess Federation', 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-12-19 06:37:43', '2025-12-19 06:37:43'),
(55, 1, 'login', 'state_admin', NULL, NULL, NULL, NULL, 'Federation Admin logged in successfully', NULL, 'state_admin', 1, 'All India Chess Federation', 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-12-19 06:54:14', '2025-12-19 06:54:14'),
(56, 1, 'login', 'state_admin', NULL, NULL, NULL, NULL, 'Federation Admin logged in successfully', NULL, 'state_admin', 1, 'All India Chess Federation', 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-12-31 04:47:40', '2025-12-31 04:47:40'),
(57, 1, 'login', 'state_admin', NULL, NULL, NULL, NULL, 'Federation Admin logged in successfully', NULL, 'state_admin', 1, 'All India Chess Federation', 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-12-31 04:53:36', '2025-12-31 04:53:36'),
(58, 1, 'login', 'state_admin', NULL, NULL, NULL, NULL, 'Federation Admin logged in successfully', NULL, 'state_admin', 1, 'All India Chess Federation', 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-14 00:13:41', '2026-01-14 00:13:41'),
(59, 1, 'login', 'state_admin', NULL, NULL, NULL, NULL, 'Federation Admin logged in successfully', NULL, 'state_admin', 1, 'All India Chess Federation', 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-14 09:30:37', '2026-01-14 09:30:37'),
(60, 1, 'login', 'state_admin', NULL, NULL, NULL, NULL, 'Federation Admin logged in successfully', NULL, 'state_admin', 1, 'All India Chess Federation', 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-14 09:37:32', '2026-01-14 09:37:32'),
(61, 3, 'login', 'state_admin', NULL, NULL, NULL, NULL, 'Federation Admin logged in successfully', NULL, 'state_admin', 3, 'Rajesh Kumar', 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-14 11:31:45', '2026-01-14 11:31:45'),
(62, 3, 'login', 'state_admin', NULL, NULL, NULL, NULL, 'Federation Admin logged in successfully', NULL, 'state_admin', 3, 'All India Tennis Association', 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-14 11:37:33', '2026-01-14 11:37:33'),
(63, 1, 'login', 'state_admin', NULL, NULL, NULL, NULL, 'Federation Admin logged in successfully', NULL, 'state_admin', 1, 'All India Chess Federation', 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-15 05:46:09', '2026-01-15 05:46:09'),
(64, 1, 'login', 'state_admin', NULL, NULL, NULL, NULL, 'Federation Admin logged in successfully', NULL, 'state_admin', 1, 'All India Chess Federation', 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-15 06:25:38', '2026-01-15 06:25:38'),
(65, 1, 'login', 'state_admin', NULL, NULL, NULL, NULL, 'Federation Admin logged in successfully', NULL, 'state_admin', 1, 'All India Chess Federation', 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-15 06:33:32', '2026-01-15 06:33:32'),
(66, 1, 'login', 'state_admin', NULL, NULL, NULL, NULL, 'Federation Admin logged in successfully', NULL, 'state_admin', 1, 'All India Chess Federation', 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-15 07:13:57', '2026-01-15 07:13:57'),
(67, 1, 'login', 'state_admin', NULL, NULL, NULL, NULL, 'Federation Admin logged in successfully', NULL, 'state_admin', 1, 'All India Chess Federation', 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-15 11:34:16', '2026-01-15 11:34:16'),
(68, 1, 'login', 'state_admin', NULL, NULL, NULL, NULL, 'Federation Admin logged in successfully', NULL, 'state_admin', 1, 'All India Chess Federation', 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-15 11:58:03', '2026-01-15 11:58:03'),
(69, 7, 'login', 'state_admin', NULL, NULL, NULL, NULL, 'Federation Admin logged in successfully', NULL, 'state_admin', 7, 'Wushu Association of India', 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-16 04:37:23', '2026-01-16 04:37:23'),
(70, 7, 'login', 'state_admin', NULL, NULL, NULL, NULL, 'Federation Admin logged in successfully', NULL, 'state_admin', 7, 'Volleyball Federation of India', 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-16 04:43:03', '2026-01-16 04:43:03'),
(71, 1, 'login', 'state_admin', NULL, NULL, NULL, NULL, 'Federation Admin logged in successfully', NULL, 'state_admin', 1, 'All India Chess Federation', 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-16 04:45:00', '2026-01-16 04:45:00'),
(72, 7, 'login', 'state_admin', NULL, NULL, NULL, NULL, 'Federation Admin logged in successfully', NULL, 'state_admin', 7, 'Volleyball Federation of India', 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-16 04:46:19', '2026-01-16 04:46:19'),
(73, 1, 'login', 'state_admin', NULL, NULL, NULL, NULL, 'Federation Admin logged in successfully', NULL, 'state_admin', 1, 'All India Chess Federation', 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-16 04:47:52', '2026-01-16 04:47:52'),
(74, 1, 'login', 'state_admin', NULL, NULL, NULL, NULL, 'Federation Admin logged in successfully', NULL, 'state_admin', 1, 'All India Chess Federation', 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-19 05:14:17', '2026-01-19 05:14:17'),
(75, 8, 'create', 'state_admin', 8, 'All India Chess Federation', 'state_admin', 8, 'Federation Admin created by Super Admin: All India Chess Federation for 1', NULL, 'super_admin', NULL, NULL, 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-20 11:32:16', '2026-01-20 11:32:16'),
(76, 8, 'delete', 'state_admin', 8, 'All India Chess Federation', 'state_admin', 8, 'Federation Admin deleted by Super Admin: All India Chess Federation from 1', NULL, 'super_admin', NULL, NULL, 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-20 11:37:51', '2026-01-20 11:37:51'),
(77, 9, 'create', 'state_admin', 9, 'All India Chess Federation', 'state_admin', 9, 'Federation Admin created by Super Admin: All India Chess Federation for 1', NULL, 'super_admin', NULL, NULL, 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-20 11:38:26', '2026-01-20 11:38:26'),
(78, 9, 'delete', 'state_admin', 9, 'All India Chess Federation', 'state_admin', 9, 'Federation Admin deleted by Super Admin: All India Chess Federation from 1', NULL, 'super_admin', NULL, NULL, 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-20 11:47:29', '2026-01-20 11:47:29'),
(79, 1, 'login', 'state_admin', NULL, NULL, NULL, NULL, 'Federation Admin logged in successfully', NULL, 'state_admin', 1, 'All India Chess Federation', 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-20 12:32:18', '2026-01-20 12:32:18'),
(80, 1, 'login', 'state_admin', NULL, NULL, NULL, NULL, 'Federation Admin logged in successfully', NULL, 'state_admin', 1, 'All India Chess Federation', 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-22 10:17:29', '2026-01-22 10:17:29'),
(81, 7, 'login', 'state_admin', NULL, NULL, NULL, NULL, 'Federation Admin logged in successfully', NULL, 'state_admin', 7, 'Volleyball Federation of India', 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-22 11:28:21', '2026-01-22 11:28:21'),
(82, 1, 'login', 'state_admin', NULL, NULL, NULL, NULL, 'Federation Admin logged in successfully', NULL, 'state_admin', 1, 'All India Chess Federation', 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-22 12:18:58', '2026-01-22 12:18:58'),
(83, 1, 'login', 'state_admin', NULL, NULL, NULL, NULL, 'Federation Admin logged in successfully', NULL, 'state_admin', 1, 'All India Chess Federation', 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-23 05:30:49', '2026-01-23 05:30:49'),
(84, 1, 'login', 'state_admin', NULL, NULL, NULL, NULL, 'Federation Admin logged in successfully', NULL, 'state_admin', 1, 'All India Chess Federation', 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-23 07:26:54', '2026-01-23 07:26:54'),
(85, 1, 'login', 'state_admin', NULL, NULL, NULL, NULL, 'Federation Admin logged in successfully', NULL, 'state_admin', 1, 'All India Chess Federation', 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-23 07:43:16', '2026-01-23 07:43:16'),
(86, 1, 'login', 'state_admin', NULL, NULL, NULL, NULL, 'Federation Admin logged in successfully', NULL, 'state_admin', 1, 'All India Chess Federation', 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-23 07:49:38', '2026-01-23 07:49:38'),
(87, 1, 'login', 'state_admin', NULL, NULL, NULL, NULL, 'Federation Admin logged in successfully', NULL, 'state_admin', 1, 'All India Chess Federation', 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-23 08:08:51', '2026-01-23 08:08:51'),
(88, 1, 'login', 'state_admin', NULL, NULL, NULL, NULL, 'Federation Admin logged in successfully', NULL, 'state_admin', 1, 'All India Chess Federation', 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-23 09:51:48', '2026-01-23 09:51:48'),
(89, 1, 'login', 'state_admin', NULL, NULL, NULL, NULL, 'Federation Admin logged in successfully', NULL, 'state_admin', 1, 'All India Chess Federation', 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-23 10:31:07', '2026-01-23 10:31:07'),
(90, 1, 'login', 'state_admin', NULL, NULL, NULL, NULL, 'Federation Admin logged in successfully', NULL, 'state_admin', 1, 'All India Chess Federation', 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-23 10:32:10', '2026-01-23 10:32:10'),
(91, 1, 'login', 'state_admin', NULL, NULL, NULL, NULL, 'Federation Admin logged in successfully', NULL, 'state_admin', 1, 'All India Chess Federation', 'completed', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-23 11:28:28', '2026-01-23 11:28:28');

-- --------------------------------------------------------

--
-- Table structure for table `super_admins`
--

CREATE TABLE `super_admins` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `unique_id` varchar(255) NOT NULL,
  `status` enum('active','inactive','suspended') NOT NULL DEFAULT 'active',
  `role_id` bigint(20) UNSIGNED DEFAULT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `super_admins`
--

INSERT INTO `super_admins` (`id`, `name`, `email`, `email_verified_at`, `password`, `phone`, `unique_id`, `status`, `role_id`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Super Administrator', 'admin@biharsports.in', '2025-12-07 12:54:18', '$2y$12$ow36Mol0K0s4EOryHIKjseI5jhAARbh.D8AKgAeDSEH/Ux7iBh5WG', '+91-9876543210', 'SA000001', 'active', 1, NULL, '2025-12-07 12:54:18', '2026-01-22 08:57:13');

-- --------------------------------------------------------

--
-- Table structure for table `super_admin_logs`
--

CREATE TABLE `super_admin_logs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `action` varchar(255) NOT NULL,
  `target_entity` varchar(255) DEFAULT NULL,
  `target_id` bigint(20) UNSIGNED DEFAULT NULL,
  `description` text DEFAULT NULL,
  `reason` text DEFAULT NULL,
  `old_values` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`old_values`)),
  `new_values` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`new_values`)),
  `ip_address` varchar(255) DEFAULT NULL,
  `user_agent` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `super_admin_logs`
--

INSERT INTO `super_admin_logs` (`id`, `user_id`, `action`, `target_entity`, `target_id`, `description`, `reason`, `old_values`, `new_values`, `ip_address`, `user_agent`, `created_at`, `updated_at`) VALUES
(1, 1, 'login', NULL, NULL, 'Super Admin logged in successfully', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-12-07 12:55:40', '2025-12-07 12:55:40'),
(2, 1, 'login', NULL, NULL, 'Super Admin logged in successfully', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-12-07 13:38:59', '2025-12-07 13:38:59'),
(3, 1, 'login', NULL, NULL, 'Super Admin logged in successfully', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-12-07 13:47:25', '2025-12-07 13:47:25'),
(4, 1, 'login', NULL, NULL, 'Super Admin logged in successfully', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-12-07 22:48:03', '2025-12-07 22:48:03'),
(5, 1, 'login', NULL, NULL, 'Super Admin logged in successfully', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-12-08 00:44:55', '2025-12-08 00:44:55'),
(6, 1, 'delete', 'athlete', 1, 'Deleted Athlete: hello patna (hellopatna2015@gmail.com)', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-12-08 00:50:02', '2025-12-08 00:50:02'),
(7, 1, 'approve', 'athlete', 2, 'Approved Athlete: Sandeep Kumar Goswami', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-12-08 01:22:30', '2025-12-08 01:22:30'),
(8, 1, 'create', 'state_admin', 1, 'Created Federation Admin: All India Chess Federation for 1', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-12-08 12:20:37', '2025-12-08 12:20:37'),
(9, 1, 'create', 'state_admin', 2, 'Created Federation Admin: All India Football Federation for 2', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-12-08 12:33:57', '2025-12-08 12:33:57'),
(10, 1, 'login', NULL, NULL, 'Super Admin logged in successfully', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-12-08 22:13:25', '2025-12-08 22:13:25'),
(11, 1, 'login', NULL, NULL, 'Super Admin logged in successfully', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-12-08 22:58:34', '2025-12-08 22:58:34'),
(12, 1, 'update_role', 'athlete', 2, 'Changed user role from athlete to coach for: Sandeep Kumar Goswami', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-12-09 08:19:48', '2025-12-09 08:19:48'),
(13, 1, 'update_role', 'athlete', 2, 'Changed user role from coach to coach for: Sandeep Kumar Goswami', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-12-09 08:55:23', '2025-12-09 08:55:23'),
(14, 1, 'update_role', 'athlete', 2, 'Changed user role from coach to scientist for: Sandeep Kumar Goswami', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-12-09 08:55:38', '2025-12-09 08:55:38'),
(15, 1, 'login', NULL, NULL, 'Super Admin logged in successfully', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-12-09 23:10:08', '2025-12-09 23:10:08'),
(16, 1, 'login', NULL, NULL, 'Super Admin logged in successfully', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-12-10 12:33:07', '2025-12-10 12:33:07'),
(17, 1, 'login', NULL, NULL, 'Super Admin logged in successfully', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-12-10 15:03:00', '2025-12-10 15:03:00'),
(18, 1, 'login', NULL, NULL, 'Super Admin logged in successfully', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-12-12 05:18:27', '2025-12-12 05:18:27'),
(19, 1, 'login', NULL, NULL, 'Super Admin logged in successfully', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-12-12 05:21:33', '2025-12-12 05:21:33'),
(20, 1, 'login', NULL, NULL, 'Super Admin logged in successfully', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-12-13 02:23:32', '2025-12-13 02:23:32'),
(21, 1, 'login', NULL, NULL, 'Super Admin logged in successfully', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-12-14 23:33:44', '2025-12-14 23:33:44'),
(22, 1, 'update_role', 'athlete', 2, 'Changed user role from athlete to coach for: Sandeep Kumar Goswami', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-12-14 23:38:55', '2025-12-14 23:38:55'),
(23, 1, 'update_role', 'athlete', 2, 'Changed user role from coach to coach for: Sandeep Kumar Goswami', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-12-14 23:45:39', '2025-12-14 23:45:39'),
(24, 1, 'update_role', 'athlete', 2, 'Changed user role from coach to scientist for: Sandeep Kumar Goswami', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-12-14 23:45:46', '2025-12-14 23:45:46'),
(25, 1, 'update_role', 'athlete', 2, 'Changed user role from scientist to scientist for: Sandeep Kumar Goswami', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-12-14 23:46:08', '2025-12-14 23:46:08'),
(26, 1, 'update_role', 'athlete', 2, 'Changed user role from scientist to scientist for: Sandeep Kumar Goswami', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-12-14 23:46:17', '2025-12-14 23:46:17'),
(27, 1, 'update_role', 'athlete', 2, 'Changed user role from manager to coach for: Sandeep Kumar Goswami', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-12-14 23:55:03', '2025-12-14 23:55:03'),
(28, 1, 'update_role', 'athlete', 2, 'Changed user role from coach to scientist for: Sandeep Kumar Goswami', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-12-14 23:55:15', '2025-12-14 23:55:15'),
(29, 1, 'update_role', 'athlete', 2, 'Changed user role from scientist to athlete for: Sandeep Kumar Goswami', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-12-14 23:58:56', '2025-12-14 23:58:56'),
(30, 1, 'update_role', 'athlete', 2, 'Changed user role from athlete to manager for: Sandeep Kumar Goswami', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-12-14 23:59:05', '2025-12-14 23:59:05'),
(31, 1, 'update_role', 'athlete', 2, 'Changed user role from manager to coach for: Sandeep Kumar Goswami', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-12-15 00:04:18', '2025-12-15 00:04:18'),
(32, 1, 'update_role', 'athlete', 2, 'Changed user role from coach to athlete for: Sandeep Kumar Goswami', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-12-15 00:11:44', '2025-12-15 00:11:44'),
(33, 1, 'login', NULL, NULL, 'Super Admin logged in successfully', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-12-16 00:42:57', '2025-12-16 00:42:57'),
(34, 1, 'update_role', 'athlete', 5, 'Changed user role from athlete to coach for: Priya Sharma', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-12-16 00:43:19', '2025-12-16 00:43:19'),
(35, 1, 'update_role', 'athlete', 6, 'Changed user role from athlete to coach for: Amit Kumar Yadav', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-12-16 00:43:23', '2025-12-16 00:43:23'),
(36, 1, 'update_role', 'athlete', 7, 'Changed user role from athlete to manager for: Sunita Devi', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-12-16 00:43:29', '2025-12-16 00:43:29'),
(37, 1, 'login', NULL, NULL, 'Super Admin logged in successfully', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-12-22 22:52:35', '2025-12-22 22:52:35'),
(38, 1, 'login', NULL, NULL, 'Super Admin logged in successfully', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-12-31 04:46:11', '2025-12-31 04:46:11'),
(39, 1, 'login', NULL, NULL, 'Super Admin logged in successfully', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2025-12-31 04:51:15', '2025-12-31 04:51:15'),
(40, 1, 'login', NULL, NULL, 'Super Admin logged in successfully', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-10 03:31:12', '2026-01-10 03:31:12'),
(41, 1, 'login', NULL, NULL, 'Super Admin logged in successfully', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-11 23:04:34', '2026-01-11 23:04:34'),
(42, 1, 'login', NULL, NULL, 'Super Admin logged in successfully', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-13 00:35:48', '2026-01-13 00:35:48'),
(43, 1, 'approve', 'athlete', 10, 'Approved Athlete: Sandeep Kumar Goswami', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-13 00:37:04', '2026-01-13 00:37:04'),
(44, 1, 'login', NULL, NULL, 'Super Admin logged in successfully', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-13 00:42:17', '2026-01-13 00:42:17'),
(45, 1, 'update', 'athlete', 10, 'Updated Athlete: Sandeep Kumar Goswami', NULL, '\"{\\\"id\\\":10,\\\"state_admin_id\\\":null,\\\"name\\\":\\\"Sandeep Kumar Goswami\\\",\\\"email\\\":\\\"mesandeepk92@gmail.com\\\",\\\"email_verified_at\\\":\\\"2025-12-23T05:47:49.000000Z\\\",\\\"email_changed_at\\\":null,\\\"password\\\":\\\"$2y$12$Oey89f6Sle7v5J6pximrT.EupKEFIP377W01i8EI66OXfuMB5dLbG\\\",\\\"password_changed_at\\\":null,\\\"google_id\\\":\\\"112821391280596894078\\\",\\\"phone\\\":\\\"+919507409896\\\",\\\"unique_id\\\":\\\"BSR2026000010\\\",\\\"role\\\":\\\"athlete\\\",\\\"user_role\\\":\\\"athlete\\\",\\\"state_id\\\":null,\\\"dob\\\":\\\"1992-05-15T00:00:00.000000Z\\\",\\\"father_name\\\":\\\"S\\\\\\/O: Dular Chand Goswami\\\",\\\"gender\\\":\\\"M\\\",\\\"blood_group\\\":null,\\\"bio\\\":null,\\\"photo\\\":null,\\\"address\\\":null,\\\"documents\\\":[],\\\"aadhaar_number\\\":\\\"634672109886\\\",\\\"aadhaar_ref\\\":\\\"68682678\\\",\\\"aadhaar_status\\\":\\\"verified\\\",\\\"aadhaar_data\\\":{\\\"name\\\":\\\"Sandeep Kumar Goswami\\\",\\\"dob\\\":\\\"15-05-1992\\\",\\\"gender\\\":\\\"M\\\",\\\"care_of\\\":\\\"S\\\\\\/O: Dular Chand Goswami\\\",\\\"address\\\":\\\"ward no 8, jatiyahi, Jokiyari, Raxaul, East Champaran, JakiYari, Bihar, India, 845305\\\",\\\"split_address\\\":{\\\"country\\\":\\\"India\\\",\\\"dist\\\":\\\"East Champaran\\\",\\\"house\\\":\\\"\\\",\\\"landmark\\\":\\\"ward no 8\\\",\\\"pincode\\\":\\\"845305\\\",\\\"po\\\":\\\"Jokiyari\\\",\\\"state\\\":\\\"Bihar\\\",\\\"street\\\":\\\"\\\",\\\"subdist\\\":\\\"Raxaul\\\",\\\"vtc\\\":\\\"JakiYari\\\",\\\"locality\\\":\\\"jatiyahi\\\",\\\"pc\\\":\\\"845305\\\"},\\\"year_of_birth\\\":\\\"1992\\\",\\\"aadhaar_number\\\":\\\"634672109886\\\"},\\\"aadhaar_photo\\\":\\\"data:image\\\\\\/jpeg;base64,\\\\\\/9j\\\\\\/4AAQSkZJRgABAgAAAQABAAD\\\\\\/2wBDAAgGBgcGBQgHBwcJCQgKDBQNDAsLDBkSEw8UHRofHh0aHBwgJC4nICIsIxwcKDcpLDAxNDQ0Hyc5PTgyPC4zNDL\\\\\\/2wBDAQkJCQwLDBgNDRgyIRwhMjIyMjIyMjIyMjIyMjIyMjIyMjIyMjIyMjIyMjIyMjIyMjIyMjIyMjIyMjIyMjIyMjL\\\\\\/wAARCADIAKADASIAAhEBAxEB\\\\\\/8QAHwAAAQUBAQEBAQEAAAAAAAAAAAECAwQFBgcICQoL\\\\\\/8QAtRAAAgEDAwIEAwUFBAQAAAF9AQIDAAQRBRIhMUEGE1FhByJxFDKBkaEII0KxwRVS0fAkM2JyggkKFhcYGRolJicoKSo0NTY3ODk6Q0RFRkdISUpTVFVWV1hZWmNkZWZnaGlqc3R1dnd4eXqDhIWGh4iJipKTlJWWl5iZmqKjpKWmp6ipqrKztLW2t7i5usLDxMXGx8jJytLT1NXW19jZ2uHi4+Tl5ufo6erx8vP09fb3+Pn6\\\\\\/8QAHwEAAwEBAQEBAQEBAQAAAAAAAAECAwQFBgcICQoL\\\\\\/8QAtREAAgECBAQDBAcFBAQAAQJ3AAECAxEEBSExBhJBUQdhcRMiMoEIFEKRobHBCSMzUvAVYnLRChYkNOEl8RcYGRomJygpKjU2Nzg5OkNERUZHSElKU1RVVldYWVpjZGVmZ2hpanN0dXZ3eHl6goOEhYaHiImKkpOUlZaXmJmaoqOkpaanqKmqsrO0tba3uLm6wsPExcbHyMnK0tPU1dbX2Nna4uPk5ebn6Onq8vP09fb3+Pn6\\\\\\/9oADAMBAAIRAxEAPwDaI4qJxVgjiomWvEOArkUmPankUdBUlDMUYpaXFACYpMUp44qm+pW4Yr5igggYJx1oSbAu4pccGs1tZgS6EO4Y3AZPbIz0+vB+tLJrljFvMlzGuH2qM5z\\\\\\/AJwarlkI0wMGm9zVBdZspWAhmDANg\\\\\\/lmrBvYMkCVCQMnBHA9fpScX1ET0lME8ZcpuG8AEg\\\\\\/59qcjh1DL0IqQJk5Aqyo6VXQdKtJVIljttKBx0p2KMUyRAOaMUuKUUAQVG68VLTWHFM0KrCm45qZlpmKkYzFLjFO4Bqq93C0jxJMhdeGVTyD707XGc\\\\\\/rev\\\\\\/Yrt4IFLyAD5hyEPPX9a4G91eZ7kyZ24woA4xj\\\\\\/APVW9ra+XdXzu37wuDkDtgAfpxXKyiM53EZJyDXoUaaSuaxSI7nULyS4Nw0jKxO7IOOfWomu5XjVWLbuSTnrTnO7I68daZG0cjnIAVeCa35EWJHdzRtkSMMH1qcaxdlgTKeBgfSq7xqGGWBBPFKbOTIIAIPPBocELRmpa+J9QinWR5i7Z5Ld\\\\\\/r\\\\\\/Ku\\\\\\/8AC+szahD84G1T8xJxknPT6AdK8p8vackV3PhS9gsrHJkDO5xsjzu69Pfr+Fc1emuW6RnOKselxfSrka8ZxWXYyefyXHDEFevf\\\\\\/P6VsRADGK4UtTBi7aNvPGafijFMkZt5pQuDTqXrSAqBeKQipBQRntTNCu44zUR4qw64zUB6n2pDRlavdGOzlWKQpIy8MM5HrjHfGa86m12bSWa3jXCDtGQua6Lxheok\\\\\\/kiQ79p3bG+76A\\\\\\/zxXnE7u8hyS468iu6hSTjd9TWMdC3qGsTXhEh3h8YJJJyKzmDYDHkZ5FO82MQlSGBI7GoleRl2YLDoM11JKJol2F88J0z6AmqwmKhverAs5X5AIp\\\\\\/9mn1\\\\\\/ChzSLUWVPPYsCecDipPtkhG0MQO\\\\\\/NSvYccGoWsnWhTQco5pg6gD05PrVyzuHtcOMMO4YA\\\\\\/zqgkRUHJxVlHwmN2CeABxQ7Mho9K8I+I1nnS3eTZ6Bn4J\\\\\\/r\\\\\\/nivSYJNwzgD3zXzlb3ElrMrY2kHINeweCPEA1W2NtKf30Q5Pcjn8\\\\\\/xrhrUre8jmqQtqdpijFKKUVzGQ0A0YxTwOfajFAiqBS44pQKcB7UjUideKqTlUR3c4VVJPHatArkVj+IpDb6DeyDIIjxn68f1qkruwI8m1q7a9uJJXYbSfl+lc5MWzhFJBPGa1ryZFLb+g7Vf0HSP7VvBM8eIl59sdq9VWijtjG+hnaZoE90oklBCnnBrVOkRw8BRmuvkhjgTaigAelZVyAMgnp6VhNs6YxSMFrMLxtpv2ZT1GK0WXcelQPGQfu8VlcqxSNqg9KheyU1bf5OeKgacjtTTJaM+axGCMVSaHyWBAzitvzN\\\\\\/UVFNCJB05rSMmjKUUZDuRjDAgjkGtrwlqn9m+IbOdpBFGJAkjFuAhOCT64HP4Vj3kJiQkDvzUNtKCTuA6d61+NHPOPQ+nVHABpwGDXKeAfEL65o3k3GDc2m2Njnl1x8rfofxBrre+K82UeV2ZxNWdhMd6MU7FHSpJKwFKfpmlC4xTsUWNWJjjjmsHxdKIPDV22PvAL+ZrfIxXNeOD\\\\\\/xT7A9PMXjHWtIK8kOO6PFrmGS9v44FP8ArJAPpXq+m2UNjYJDGuABye5rz6wtM+KrVV+bc4Nd9rGoJp0HPLHgLXoSPRgtLjbhC5IBrMnt1xy+Ce1YN14kuGOEU5PQCqDatfSv8+FFRKm2aKpFG7Jb7W4P61G8PNMsnluCCWByM81eS0kknK449awcbaGimmZEgRHAbuapzXVvH1xXQaho7EIw+8eorNbw3cTyABFUY6mrjGL3ZnKT6GQ15E2duPwpqXRYgdq6FfBAZctMoPfYKo3Php7TBDl1z6c1XuLqZ2m+hnXMH2iEkdxWEiMjHA5Ga6iOA28wjLb0YcN7+hrO1OzEUrMoIVuc1VN62ImtDd+HGsSWHihIdw8m6Uxurdzglf1479a9zxmvmjR5mtdXtp0ba8UyMDnGCCDX0xFzEpx1APNYYlapnDWWtxKCM8U\\\\\\/HFIMGuYxIO1LijHGaGIxVWNBjtiuY8a4l8PuCBkODz2ro3OK5zxahfQpyDjGD+tVD4kVDc4LQED+K7THOyNiT9BXTHTU1i\\\\\\/kurlT5SkhFz2rnPDC7vE2Qc\\\\\\/6O4H5iumv5Jra1EMKksxG7HHHeu2pJp6HqU1dalaWLTrZyp8oEdu4qhLLpRfbhAfeMj+lVdbtjLpDMbho7zduFuiMqAemcYJ981jWiHSZvtEsct0JLfHlzKEKOcdOTkDHB4yD0HSojT6tjlPokaFzqVvZ3iRW4U57joK07jVWsPLfAKsueK5fR9Gur++8xvulsknsK2fEcaLKkachRjFTKKWxcdUaA1WO5KHdyx6VLc3ciMsVvGZZDwFXnP0A61xLJIuJImIIq1aXN0J1niuZUmX\\\\\\/AGulKMYic30Nm68TXWm3MltMqho+GCrnB9DzVtNaaa2SW6g2JKxVXK7RkcEd+eKx5bdr+W5nujIZZ0COwjU5wQc9sH5RzUjRzNYxWJkkNtCfkiGFX64HU+5qpRp8pKc76l26t4pk82LGRzwOorJ1eIGx3\\\\\\/3Tnir9vcGFfLkP51W1EiWynC9dpI\\\\\\/Ks4NxYqlmrnL7FyTjr29q+jPDepHVvDdhenG+SEbsZ+8OD156g18724MsStnjuTXtvw3Hl+E4\\\\\\/vf61ic+vHT2wBWuJjeNzzq2x1xPFJjAPrSbqVWB4z+FcRzFffgUxmqNn4qJpKo1sOkYHmsvVoPtOm3MZz88ZH6VeZskU1huUj1oKWh5V4YkEPiW3BYkSxugOPx\\\\\\/pXdShHnOcYAwK5+70ePTfF2kGH5UlaXaAOBhG\\\\\\/xFdTJbKkO5hya7JPmSaPSoO8Tnb21VmO4k\\\\\\/U1nHTEmO3AArTu8+Yec1GkioPcnrWV3c6eVGhZ2KW1ptiQAkYFc34hhY3P3e3WuqWb7PCk1yyhQAVTP6mkEVtemSaddy4+UA8USa6CS7nmhUwZY9O9T2uyYEqMMK27260Ga4e2eeKF+gLZC5+vSqo0j+zmEnmLJDKBhlOR9Qam76kcuuhJA\\\\\\/QED65qV\\\\\\/m+4D+NNEDD5gRg+lTIpAJzipZpYoPauzAsajnj2W0uf7h\\\\\\/lWlljncAaimTcrDHBGKE2mY1Focbp8LPCFBPXGK968PWX9kaLbWzACQIDJzn5sDP65ryvRbe1CwWzRlLmSVQWPYE4H869aMmePzrSvUvoefXjZItm4GetPWfms7PPNPDkHrXMc\\\\\\/KKWNJk96Sj64+taWLFzmlpmcnOMc07p\\\\\\/8ArpAYWqzJLq2nx+Wd8U5cNg8ZRh1\\\\\\/Gr8jBkxnNVdXKJcwOFJfkZxSCYbeWxn0reDtGx6GGXuGddxKWPUN6CqggwM81oTlWk4I56ntWZcXWCUj5J9Kajc6eaxU1BItRhWC+i3Ih4O4jiltZ4NOhFvaoFh5AQGoprWZ1Dv06gk1nML1ZT5MBkyeNpp8qsS5XEubkQSZMEEiryFkTOKqzavcXhSOTbHFH92OMYFWp9M1CX5niVf9luKqHS5l+V1x9KOVEuTNCzuxjaT+daseHGePpXNfZprf5sEgGtvTZjIu1uKzlHqXCd3Zk8qc8ACqrcE5q5KOSeetUZeWzj8RULcmrsQWYH9pJdSMq+U6qq7sYUHqa9RHT+dcHpmgte+XOqsAzks3bGcH8a70Y3Hr0qZu7ODENOwh5YfQ04ADAGKb1HOc0vvUnMO7UMODxwQRz9KBSmtbFDM9cdvSn8Adaj6HrxTxzSsBV1GBZbdm6MgyOK593KMB2rqHXzI2Qn7wxXK3Aw5BGGHGD2q4vQ7MLLdCSvmJ2BOCKyJL9YV+SNmOcDAzWorAxkGq8MaxfP1I9q2i11OqV76GXINRn3SNA20dNxptvdzwuC1vyvcNW29+SpTIGe9UglngmSQ59F5NO\\\\\\/YcUupSvNWvnBCRIB3y2f6Vmvqd2OTCGPsa6POn7Cm2Xf8A3sZqlNbQgkqM+5FDkyWk9jPh1Bp4issGz0yc1csflckdCag8hXfOOhq3brtf2rOTTQopp6ll8ncApx9apyrgZ59zV9sbT6d6qsjO4VBuZzhQOpNZIqotDsfDqbNCtlPox\\\\\\/Nia0znI+v9KhtIvs9nFCP4EC1KSah7nkS1YuKP4eKQHmkLALSEP3UZ96jDUua1KAn5xnrSqcnFNzSA9aQEua5\\\\\\/XLV4pDdIMxt9\\\\\\/A+6fX6H\\\\\\/PWtwGmXEsSQu8pGwDJB7imty6c3CV0ccsvoRSk5BA\\\\\\/KqSOLprma3AVVlIEfbHGP60R3WwncMfWtuRp2Z6dyZ4T1wMfWohndtRAW6dKDd+dkAAds9KswlI1IOMkZzT2FcgkS4jTIXGPaoDeuylHUAjjgVdNwXlw5ULg1XuEiGWbAOaHcSZRMp3ZHAqeFxnOapSOCfl456mlDMy4Xp3NQ4hzamg04TJB4960PDBtrrU5S7\\\\\\/voVDxpjrnIJ\\\\\\/D6dxXOu\\\\\\/QZqjb3k1prguYW2vFjZ6HjnOOxyQaI076E1m5Rsj2It70hP8qqWN\\\\\\/DqFstxbvuQ8EHggjqD6Gp93PPTHFc7VtDzLWJM5GRTcAZz0FIGwPrS5x1+tFgGBzSh+P6VBu\\\\\\/QUgJJz3rRFWLG8AfhTfM9O9VrieC2iMk8qRoByztgVlWXijSr83AiuRGIGwxl+UEHoQT1B\\\\\\/P2os2NQk1dI3fN2kgmuX17WTJE6R5EKsFLY6k9\\\\\\/5fnVi+1eKa2zbOxjPV8YDD0Gef\\\\\\/wBVYMm2SzeFvvSgsM+v+RXXQpfaZ10aPL70lqQ6FkTXkZPOE4z7tVyeLfn19R1Fczpd89vrIR26rtOe+K67Ak+Yd+9TVdpHTFcyMWfzomznvnI709LiduAeSODmr80OBk8iqht1yTyp9aXNclwaHOtxJlu\\\\\\/Q4qOSOXfmWQlcVYgUE43Zps+Bldo+tFxcpS2gsAAAvc0FhjCjn1FI+SwAqxFFgbjUSkOMSswCrknnrWLbP59xJJ0Xd19a1dVnW3s5ZM4wDj61kWAJSFTjp0H8zWtBXbYqmmhv6fqVzpF6s9uC8bj95GfusPT2Poe2fQkHvdP1mx1JUFvcJ5rAkwsQHHrx7evSvPnZo8KO4qndxniSMlZVIZWDYII54\\\\\\/Gqq0FLVbnPOmpHroP0pScmvMNF8e3dnF5N6hvU4CyF8SL9Tj5vx5962bzx\\\\\\/B+4Nhbs5LnzUn+U7R6YJ5Pr2x0rkdORj7Cd7I1bzxRo9iD5l7G7Afdj+b+XFctqXxGdw0Wl2+H7Oy7j+XT+dcpHpERYNPM7+3rVsCG2Q7EVF9q2UYrzPSp4JLVr7yteX2tazIDezvt\\\\\\/wBrAA\\\\\\/AYFS2Fost2lnb\\\\\\/wC9LIecDvVG5vnc4Xp6V0mkQfYdNSRuJrr53PXC\\\\\\/wAI\\\\\\/Ln8a2hG7szT3aatE32CGzCRqAq4UD2qtehWQRnggDafQ1YhH7gD1qpqJ3K7ocPEp3DPXArqRlLucZNNs1JbkcAOc89jXc6fc74Vyc8Vwk6Bhll\\\\\\/MV0Xhy4LwCNj80Zx9R2rjrxvqRQlrY6rCsuDVaS2BHy9anj5XrUqjLdK5Oax0tXM5I3Q8ceoxQ9uZPmOPp6VsrbowO4Uj2yqCRj8KftCOQwRAFfipHUhcA1bMBLk4z+FUdVvIdPtzLIcYHAzyaV22VZI5fxLcruS1Ujj5n\\\\\\/oKfoUZkTzGGAOlc\\\\\\/PcPe3UkrfxHJrsNLgMdkrEAAKAOPavQowsrHJKXNIfOcvkdqjfHlksWyOmKkIBlPtVC\\\\\\/uDnaDxWr01EzL1SFUkE8YO1jzn1rPzvbIOGHIINbQjE8LRsPlYdcdDWNFGwkZW4KnBrCS6lwd9DeHWql8T5fSiiskepL4SHStO+2XirJkIPmb6DvXV6gSNhAx2H0oorop7NnFUVrI1LYhoE3HjHOKzdYbZHNg43D7wPJ9qKK2WxjU2Oa2Bo+q5x9CfamWl2dOvklJIib5W9qKKymk0c8G1LQ7ywnEyA5ByO1aCL81FFeVLRnorYuKmDjNSvGNpzRRUJjMnVL63023MkzBeOBmvLNW1ObU7xmdiQT8q+goorsw8VuYVm7WH2VmWZUx8zMFGfU1206NEsdssewL1PqKKK9CGxzRKEw2sSOnrWTKDLIMdc80UVM9ymTgeUgAAz71n3ODeb9uCy8+5FFFZyKp\\\\\\/Ef\\\\\\/2Q==\\\",\\\"final_submission_status\\\":\\\"pending\\\",\\\"submitted_for_approval_at\\\":null,\\\"first_reminder_sent_at\\\":null,\\\"second_reminder_sent_at\\\":null,\\\"is_approved\\\":true,\\\"is_rejected\\\":false,\\\"approved_by\\\":1,\\\"approved_at\\\":\\\"2026-01-13T06:06:53.000000Z\\\",\\\"rejected_at\\\":null,\\\"status\\\":\\\"active\\\",\\\"is_suspended\\\":false,\\\"source\\\":\\\"google\\\",\\\"imported_at\\\":null,\\\"remember_token\\\":null,\\\"created_at\\\":\\\"2025-12-23T05:47:49.000000Z\\\",\\\"updated_at\\\":\\\"2026-01-13T06:06:54.000000Z\\\"}\"', '\"{\\\"id\\\":10,\\\"state_admin_id\\\":null,\\\"name\\\":\\\"Sandeep Kumar Goswami\\\",\\\"email\\\":\\\"mesandeepk92@gmail.com\\\",\\\"email_verified_at\\\":\\\"2025-12-23T05:47:49.000000Z\\\",\\\"email_changed_at\\\":null,\\\"password_changed_at\\\":null,\\\"google_id\\\":\\\"112821391280596894078\\\",\\\"phone\\\":\\\"+919507409896\\\",\\\"unique_id\\\":\\\"BSR2026000010\\\",\\\"role\\\":\\\"athlete\\\",\\\"user_role\\\":\\\"athlete\\\",\\\"state_id\\\":null,\\\"dob\\\":\\\"1992-05-15T00:00:00.000000Z\\\",\\\"father_name\\\":\\\"S\\\\\\/O: Dular Chand Goswami\\\",\\\"gender\\\":\\\"M\\\",\\\"blood_group\\\":null,\\\"bio\\\":null,\\\"photo\\\":null,\\\"address\\\":null,\\\"documents\\\":[],\\\"aadhaar_number\\\":\\\"634672109886\\\",\\\"aadhaar_ref\\\":\\\"68682678\\\",\\\"aadhaar_status\\\":\\\"verified\\\",\\\"aadhaar_data\\\":{\\\"name\\\":\\\"Sandeep Kumar Goswami\\\",\\\"dob\\\":\\\"15-05-1992\\\",\\\"gender\\\":\\\"M\\\",\\\"care_of\\\":\\\"S\\\\\\/O: Dular Chand Goswami\\\",\\\"address\\\":\\\"ward no 8, jatiyahi, Jokiyari, Raxaul, East Champaran, JakiYari, Bihar, India, 845305\\\",\\\"split_address\\\":{\\\"country\\\":\\\"India\\\",\\\"dist\\\":\\\"East Champaran\\\",\\\"house\\\":\\\"\\\",\\\"landmark\\\":\\\"ward no 8\\\",\\\"pincode\\\":\\\"845305\\\",\\\"po\\\":\\\"Jokiyari\\\",\\\"state\\\":\\\"Bihar\\\",\\\"street\\\":\\\"\\\",\\\"subdist\\\":\\\"Raxaul\\\",\\\"vtc\\\":\\\"JakiYari\\\",\\\"locality\\\":\\\"jatiyahi\\\",\\\"pc\\\":\\\"845305\\\"},\\\"year_of_birth\\\":\\\"1992\\\",\\\"aadhaar_number\\\":\\\"634672109886\\\"},\\\"aadhaar_photo\\\":\\\"data:image\\\\\\/jpeg;base64,\\\\\\/9j\\\\\\/4AAQSkZJRgABAgAAAQABAAD\\\\\\/2wBDAAgGBgcGBQgHBwcJCQgKDBQNDAsLDBkSEw8UHRofHh0aHBwgJC4nICIsIxwcKDcpLDAxNDQ0Hyc5PTgyPC4zNDL\\\\\\/2wBDAQkJCQwLDBgNDRgyIRwhMjIyMjIyMjIyMjIyMjIyMjIyMjIyMjIyMjIyMjIyMjIyMjIyMjIyMjIyMjIyMjIyMjL\\\\\\/wAARCADIAKADASIAAhEBAxEB\\\\\\/8QAHwAAAQUBAQEBAQEAAAAAAAAAAAECAwQFBgcICQoL\\\\\\/8QAtRAAAgEDAwIEAwUFBAQAAAF9AQIDAAQRBRIhMUEGE1FhByJxFDKBkaEII0KxwRVS0fAkM2JyggkKFhcYGRolJicoKSo0NTY3ODk6Q0RFRkdISUpTVFVWV1hZWmNkZWZnaGlqc3R1dnd4eXqDhIWGh4iJipKTlJWWl5iZmqKjpKWmp6ipqrKztLW2t7i5usLDxMXGx8jJytLT1NXW19jZ2uHi4+Tl5ufo6erx8vP09fb3+Pn6\\\\\\/8QAHwEAAwEBAQEBAQEBAQAAAAAAAAECAwQFBgcICQoL\\\\\\/8QAtREAAgECBAQDBAcFBAQAAQJ3AAECAxEEBSExBhJBUQdhcRMiMoEIFEKRobHBCSMzUvAVYnLRChYkNOEl8RcYGRomJygpKjU2Nzg5OkNERUZHSElKU1RVVldYWVpjZGVmZ2hpanN0dXZ3eHl6goOEhYaHiImKkpOUlZaXmJmaoqOkpaanqKmqsrO0tba3uLm6wsPExcbHyMnK0tPU1dbX2Nna4uPk5ebn6Onq8vP09fb3+Pn6\\\\\\/9oADAMBAAIRAxEAPwDaI4qJxVgjiomWvEOArkUmPankUdBUlDMUYpaXFACYpMUp44qm+pW4Yr5igggYJx1oSbAu4pccGs1tZgS6EO4Y3AZPbIz0+vB+tLJrljFvMlzGuH2qM5z\\\\\\/AJwarlkI0wMGm9zVBdZspWAhmDANg\\\\\\/lmrBvYMkCVCQMnBHA9fpScX1ET0lME8ZcpuG8AEg\\\\\\/59qcjh1DL0IqQJk5Aqyo6VXQdKtJVIljttKBx0p2KMUyRAOaMUuKUUAQVG68VLTWHFM0KrCm45qZlpmKkYzFLjFO4Bqq93C0jxJMhdeGVTyD707XGc\\\\\\/rev\\\\\\/Yrt4IFLyAD5hyEPPX9a4G91eZ7kyZ24woA4xj\\\\\\/APVW9ra+XdXzu37wuDkDtgAfpxXKyiM53EZJyDXoUaaSuaxSI7nULyS4Nw0jKxO7IOOfWomu5XjVWLbuSTnrTnO7I68daZG0cjnIAVeCa35EWJHdzRtkSMMH1qcaxdlgTKeBgfSq7xqGGWBBPFKbOTIIAIPPBocELRmpa+J9QinWR5i7Z5Ld\\\\\\/r\\\\\\/Ku\\\\\\/8AC+szahD84G1T8xJxknPT6AdK8p8vackV3PhS9gsrHJkDO5xsjzu69Pfr+Fc1emuW6RnOKselxfSrka8ZxWXYyefyXHDEFevf\\\\\\/P6VsRADGK4UtTBi7aNvPGafijFMkZt5pQuDTqXrSAqBeKQipBQRntTNCu44zUR4qw64zUB6n2pDRlavdGOzlWKQpIy8MM5HrjHfGa86m12bSWa3jXCDtGQua6Lxheok\\\\\\/kiQ79p3bG+76A\\\\\\/zxXnE7u8hyS468iu6hSTjd9TWMdC3qGsTXhEh3h8YJJJyKzmDYDHkZ5FO82MQlSGBI7GoleRl2YLDoM11JKJol2F88J0z6AmqwmKhverAs5X5AIp\\\\\\/9mn1\\\\\\/ChzSLUWVPPYsCecDipPtkhG0MQO\\\\\\/NSvYccGoWsnWhTQco5pg6gD05PrVyzuHtcOMMO4YA\\\\\\/zqgkRUHJxVlHwmN2CeABxQ7Mho9K8I+I1nnS3eTZ6Bn4J\\\\\\/r\\\\\\/nivSYJNwzgD3zXzlb3ElrMrY2kHINeweCPEA1W2NtKf30Q5Pcjn8\\\\\\/xrhrUre8jmqQtqdpijFKKUVzGQ0A0YxTwOfajFAiqBS44pQKcB7UjUideKqTlUR3c4VVJPHatArkVj+IpDb6DeyDIIjxn68f1qkruwI8m1q7a9uJJXYbSfl+lc5MWzhFJBPGa1ryZFLb+g7Vf0HSP7VvBM8eIl59sdq9VWijtjG+hnaZoE90oklBCnnBrVOkRw8BRmuvkhjgTaigAelZVyAMgnp6VhNs6YxSMFrMLxtpv2ZT1GK0WXcelQPGQfu8VlcqxSNqg9KheyU1bf5OeKgacjtTTJaM+axGCMVSaHyWBAzitvzN\\\\\\/UVFNCJB05rSMmjKUUZDuRjDAgjkGtrwlqn9m+IbOdpBFGJAkjFuAhOCT64HP4Vj3kJiQkDvzUNtKCTuA6d61+NHPOPQ+nVHABpwGDXKeAfEL65o3k3GDc2m2Njnl1x8rfofxBrre+K82UeV2ZxNWdhMd6MU7FHSpJKwFKfpmlC4xTsUWNWJjjjmsHxdKIPDV22PvAL+ZrfIxXNeOD\\\\\\/xT7A9PMXjHWtIK8kOO6PFrmGS9v44FP8ArJAPpXq+m2UNjYJDGuABye5rz6wtM+KrVV+bc4Nd9rGoJp0HPLHgLXoSPRgtLjbhC5IBrMnt1xy+Ce1YN14kuGOEU5PQCqDatfSv8+FFRKm2aKpFG7Jb7W4P61G8PNMsnluCCWByM81eS0kknK449awcbaGimmZEgRHAbuapzXVvH1xXQaho7EIw+8eorNbw3cTyABFUY6mrjGL3ZnKT6GQ15E2duPwpqXRYgdq6FfBAZctMoPfYKo3Php7TBDl1z6c1XuLqZ2m+hnXMH2iEkdxWEiMjHA5Ga6iOA28wjLb0YcN7+hrO1OzEUrMoIVuc1VN62ImtDd+HGsSWHihIdw8m6Uxurdzglf1479a9zxmvmjR5mtdXtp0ba8UyMDnGCCDX0xFzEpx1APNYYlapnDWWtxKCM8U\\\\\\/HFIMGuYxIO1LijHGaGIxVWNBjtiuY8a4l8PuCBkODz2ro3OK5zxahfQpyDjGD+tVD4kVDc4LQED+K7THOyNiT9BXTHTU1i\\\\\\/kurlT5SkhFz2rnPDC7vE2Qc\\\\\\/6O4H5iumv5Jra1EMKksxG7HHHeu2pJp6HqU1dalaWLTrZyp8oEdu4qhLLpRfbhAfeMj+lVdbtjLpDMbho7zduFuiMqAemcYJ981jWiHSZvtEsct0JLfHlzKEKOcdOTkDHB4yD0HSojT6tjlPokaFzqVvZ3iRW4U57joK07jVWsPLfAKsueK5fR9Gur++8xvulsknsK2fEcaLKkachRjFTKKWxcdUaA1WO5KHdyx6VLc3ciMsVvGZZDwFXnP0A61xLJIuJImIIq1aXN0J1niuZUmX\\\\\\/AGulKMYic30Nm68TXWm3MltMqho+GCrnB9DzVtNaaa2SW6g2JKxVXK7RkcEd+eKx5bdr+W5nujIZZ0COwjU5wQc9sH5RzUjRzNYxWJkkNtCfkiGFX64HU+5qpRp8pKc76l26t4pk82LGRzwOorJ1eIGx3\\\\\\/3Tnir9vcGFfLkP51W1EiWynC9dpI\\\\\\/Ks4NxYqlmrnL7FyTjr29q+jPDepHVvDdhenG+SEbsZ+8OD156g18724MsStnjuTXtvw3Hl+E4\\\\\\/vf61ic+vHT2wBWuJjeNzzq2x1xPFJjAPrSbqVWB4z+FcRzFffgUxmqNn4qJpKo1sOkYHmsvVoPtOm3MZz88ZH6VeZskU1huUj1oKWh5V4YkEPiW3BYkSxugOPx\\\\\\/pXdShHnOcYAwK5+70ePTfF2kGH5UlaXaAOBhG\\\\\\/xFdTJbKkO5hya7JPmSaPSoO8Tnb21VmO4k\\\\\\/U1nHTEmO3AArTu8+Yec1GkioPcnrWV3c6eVGhZ2KW1ptiQAkYFc34hhY3P3e3WuqWb7PCk1yyhQAVTP6mkEVtemSaddy4+UA8USa6CS7nmhUwZY9O9T2uyYEqMMK27260Ga4e2eeKF+gLZC5+vSqo0j+zmEnmLJDKBhlOR9Qam76kcuuhJA\\\\\\/QED65qV\\\\\\/m+4D+NNEDD5gRg+lTIpAJzipZpYoPauzAsajnj2W0uf7h\\\\\\/lWlljncAaimTcrDHBGKE2mY1Focbp8LPCFBPXGK968PWX9kaLbWzACQIDJzn5sDP65ryvRbe1CwWzRlLmSVQWPYE4H869aMmePzrSvUvoefXjZItm4GetPWfms7PPNPDkHrXMc\\\\\\/KKWNJk96Sj64+taWLFzmlpmcnOMc07p\\\\\\/8ArpAYWqzJLq2nx+Wd8U5cNg8ZRh1\\\\\\/Gr8jBkxnNVdXKJcwOFJfkZxSCYbeWxn0reDtGx6GGXuGddxKWPUN6CqggwM81oTlWk4I56ntWZcXWCUj5J9Kajc6eaxU1BItRhWC+i3Ih4O4jiltZ4NOhFvaoFh5AQGoprWZ1Dv06gk1nML1ZT5MBkyeNpp8qsS5XEubkQSZMEEiryFkTOKqzavcXhSOTbHFH92OMYFWp9M1CX5niVf9luKqHS5l+V1x9KOVEuTNCzuxjaT+daseHGePpXNfZprf5sEgGtvTZjIu1uKzlHqXCd3Zk8qc8ACqrcE5q5KOSeetUZeWzj8RULcmrsQWYH9pJdSMq+U6qq7sYUHqa9RHT+dcHpmgte+XOqsAzks3bGcH8a70Y3Hr0qZu7ODENOwh5YfQ04ADAGKb1HOc0vvUnMO7UMODxwQRz9KBSmtbFDM9cdvSn8Adaj6HrxTxzSsBV1GBZbdm6MgyOK593KMB2rqHXzI2Qn7wxXK3Aw5BGGHGD2q4vQ7MLLdCSvmJ2BOCKyJL9YV+SNmOcDAzWorAxkGq8MaxfP1I9q2i11OqV76GXINRn3SNA20dNxptvdzwuC1vyvcNW29+SpTIGe9UglngmSQ59F5NO\\\\\\/YcUupSvNWvnBCRIB3y2f6Vmvqd2OTCGPsa6POn7Cm2Xf8A3sZqlNbQgkqM+5FDkyWk9jPh1Bp4issGz0yc1csflckdCag8hXfOOhq3brtf2rOTTQopp6ll8ncApx9apyrgZ59zV9sbT6d6qsjO4VBuZzhQOpNZIqotDsfDqbNCtlPox\\\\\\/Nia0znI+v9KhtIvs9nFCP4EC1KSah7nkS1YuKP4eKQHmkLALSEP3UZ96jDUua1KAn5xnrSqcnFNzSA9aQEua5\\\\\\/XLV4pDdIMxt9\\\\\\/A+6fX6H\\\\\\/PWtwGmXEsSQu8pGwDJB7imty6c3CV0ccsvoRSk5BA\\\\\\/KqSOLprma3AVVlIEfbHGP60R3WwncMfWtuRp2Z6dyZ4T1wMfWohndtRAW6dKDd+dkAAds9KswlI1IOMkZzT2FcgkS4jTIXGPaoDeuylHUAjjgVdNwXlw5ULg1XuEiGWbAOaHcSZRMp3ZHAqeFxnOapSOCfl456mlDMy4Xp3NQ4hzamg04TJB4960PDBtrrU5S7\\\\\\/voVDxpjrnIJ\\\\\\/D6dxXOu\\\\\\/QZqjb3k1prguYW2vFjZ6HjnOOxyQaI076E1m5Rsj2It70hP8qqWN\\\\\\/DqFstxbvuQ8EHggjqD6Gp93PPTHFc7VtDzLWJM5GRTcAZz0FIGwPrS5x1+tFgGBzSh+P6VBu\\\\\\/QUgJJz3rRFWLG8AfhTfM9O9VrieC2iMk8qRoByztgVlWXijSr83AiuRGIGwxl+UEHoQT1B\\\\\\/P2os2NQk1dI3fN2kgmuX17WTJE6R5EKsFLY6k9\\\\\\/5fnVi+1eKa2zbOxjPV8YDD0Gef\\\\\\/wBVYMm2SzeFvvSgsM+v+RXXQpfaZ10aPL70lqQ6FkTXkZPOE4z7tVyeLfn19R1Fczpd89vrIR26rtOe+K67Ak+Yd+9TVdpHTFcyMWfzomznvnI709LiduAeSODmr80OBk8iqht1yTyp9aXNclwaHOtxJlu\\\\\\/Q4qOSOXfmWQlcVYgUE43Zps+Bldo+tFxcpS2gsAAAvc0FhjCjn1FI+SwAqxFFgbjUSkOMSswCrknnrWLbP59xJJ0Xd19a1dVnW3s5ZM4wDj61kWAJSFTjp0H8zWtBXbYqmmhv6fqVzpF6s9uC8bj95GfusPT2Poe2fQkHvdP1mx1JUFvcJ5rAkwsQHHrx7evSvPnZo8KO4qndxniSMlZVIZWDYII54\\\\\\/Gqq0FLVbnPOmpHroP0pScmvMNF8e3dnF5N6hvU4CyF8SL9Tj5vx5962bzx\\\\\\/B+4Nhbs5LnzUn+U7R6YJ5Pr2x0rkdORj7Cd7I1bzxRo9iD5l7G7Afdj+b+XFctqXxGdw0Wl2+H7Oy7j+XT+dcpHpERYNPM7+3rVsCG2Q7EVF9q2UYrzPSp4JLVr7yteX2tazIDezvt\\\\\\/wBrAA\\\\\\/AYFS2Fost2lnb\\\\\\/wC9LIecDvVG5vnc4Xp6V0mkQfYdNSRuJrr53PXC\\\\\\/wAI\\\\\\/Ln8a2hG7szT3aatE32CGzCRqAq4UD2qtehWQRnggDafQ1YhH7gD1qpqJ3K7ocPEp3DPXArqRlLucZNNs1JbkcAOc89jXc6fc74Vyc8Vwk6Bhll\\\\\\/MV0Xhy4LwCNj80Zx9R2rjrxvqRQlrY6rCsuDVaS2BHy9anj5XrUqjLdK5Oax0tXM5I3Q8ceoxQ9uZPmOPp6VsrbowO4Uj2yqCRj8KftCOQwRAFfipHUhcA1bMBLk4z+FUdVvIdPtzLIcYHAzyaV22VZI5fxLcruS1Ujj5n\\\\\\/oKfoUZkTzGGAOlc\\\\\\/PcPe3UkrfxHJrsNLgMdkrEAAKAOPavQowsrHJKXNIfOcvkdqjfHlksWyOmKkIBlPtVC\\\\\\/uDnaDxWr01EzL1SFUkE8YO1jzn1rPzvbIOGHIINbQjE8LRsPlYdcdDWNFGwkZW4KnBrCS6lwd9DeHWql8T5fSiiskepL4SHStO+2XirJkIPmb6DvXV6gSNhAx2H0oorop7NnFUVrI1LYhoE3HjHOKzdYbZHNg43D7wPJ9qKK2WxjU2Oa2Bo+q5x9CfamWl2dOvklJIib5W9qKKymk0c8G1LQ7ywnEyA5ByO1aCL81FFeVLRnorYuKmDjNSvGNpzRRUJjMnVL63023MkzBeOBmvLNW1ObU7xmdiQT8q+goorsw8VuYVm7WH2VmWZUx8zMFGfU1206NEsdssewL1PqKKK9CGxzRKEw2sSOnrWTKDLIMdc80UVM9ymTgeUgAAz71n3ODeb9uCy8+5FFFZyKp\\\\\\/Ef\\\\\\/2Q==\\\",\\\"final_submission_status\\\":\\\"pending\\\",\\\"submitted_for_approval_at\\\":null,\\\"first_reminder_sent_at\\\":null,\\\"second_reminder_sent_at\\\":null,\\\"is_approved\\\":true,\\\"is_rejected\\\":false,\\\"approved_by\\\":1,\\\"approved_at\\\":\\\"2026-01-13T06:06:53.000000Z\\\",\\\"rejected_at\\\":null,\\\"status\\\":\\\"active\\\",\\\"is_suspended\\\":false,\\\"source\\\":\\\"google\\\",\\\"imported_at\\\":null,\\\"created_at\\\":\\\"2025-12-23T05:47:49.000000Z\\\",\\\"updated_at\\\":\\\"2026-01-13T06:13:18.000000Z\\\"}\"', '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-13 00:43:18', '2026-01-13 00:43:18'),
(46, 1, 'login', NULL, NULL, 'Super Admin logged in successfully', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-13 03:38:58', '2026-01-13 03:38:58'),
(47, 1, 'update_role', 'athlete', 11, 'Changed user role from athlete to coach for: Rajesh Kumar Singh', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-13 03:39:12', '2026-01-13 03:39:12'),
(48, 1, 'update_role', 'athlete', 12, 'Changed user role from athlete to coach for: Priya Sharma', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-13 03:39:18', '2026-01-13 03:39:18'),
(49, 1, 'login', NULL, NULL, 'Super Admin logged in successfully', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-14 00:07:48', '2026-01-14 00:07:48'),
(50, 1, 'login', NULL, NULL, 'Super Admin logged in successfully', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-14 00:13:02', '2026-01-14 00:13:02'),
(51, 1, 'login', NULL, NULL, 'Super Admin logged in successfully', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-14 00:14:17', '2026-01-14 00:14:17'),
(52, 1, 'approve_profile_fields', 'athlete', 10, 'Approved fields (height, weight, academy_id, coach_id, education, languages, achievements, success_story, kit_details, bank_info) for Sandeep Kumar Goswami', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-14 00:25:40', '2026-01-14 00:25:40'),
(53, 1, 'approve_profile_fields', 'athlete', 13, 'Approved fields (coach_id) for Amit Kumar Yadav', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-14 00:26:02', '2026-01-14 00:26:02'),
(54, 1, 'login', NULL, NULL, 'Super Admin logged in successfully', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-14 00:27:50', '2026-01-14 00:27:50'),
(55, 1, 'login', NULL, NULL, 'Super Admin logged in successfully', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-14 00:53:02', '2026-01-14 00:53:02'),
(56, 1, 'login', NULL, NULL, 'Super Admin logged in successfully', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-14 09:11:54', '2026-01-14 09:11:54'),
(57, 1, 'login', NULL, NULL, 'Super Admin logged in successfully', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-14 09:22:37', '2026-01-14 09:22:37'),
(58, 1, 'login', NULL, NULL, 'Super Admin logged in successfully', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-14 09:28:17', '2026-01-14 09:28:17'),
(59, 1, 'login', NULL, NULL, 'Super Admin logged in successfully', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-14 09:38:26', '2026-01-14 09:38:26'),
(60, 1, 'login', NULL, NULL, 'Super Admin logged in successfully', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-14 11:34:22', '2026-01-14 11:34:22'),
(61, 1, 'login', NULL, NULL, 'Super Admin logged in successfully', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-14 11:48:54', '2026-01-14 11:48:54'),
(62, 1, 'login', NULL, NULL, 'Super Admin logged in successfully', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-14 12:21:55', '2026-01-14 12:21:55'),
(63, 1, 'export', 'athletes', NULL, 'Export athletes - 7 records - File: all-athletes-2026-01-14.xlsx', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-14 12:25:06', '2026-01-14 12:25:06'),
(64, 1, 'approve_profile_fields', 'athlete', 13, 'Approved fields (coach_id) for Amit Kumar Yadav', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-15 04:27:52', '2026-01-15 04:27:52'),
(65, 1, 'approve_profile_fields', 'athlete', 10, 'Approved fields (height, weight, academy_id, coach_id, education, languages, achievements, success_story, kit_details, bank_info) for Sandeep Kumar Goswami', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-15 04:44:06', '2026-01-15 04:44:06'),
(66, 1, 'approve_profile_fields', 'athlete', 10, 'Approved fields (height, weight, academy_id, coach_id, education, languages, achievements, success_story, kit_details, bank_info) for Sandeep Kumar Goswami', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-15 04:56:32', '2026-01-15 04:56:32'),
(67, 1, 'login', NULL, NULL, 'Super Admin logged in successfully', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-15 05:14:35', '2026-01-15 05:14:35'),
(68, 1, 'login', NULL, NULL, 'Super Admin logged in successfully', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-15 05:22:47', '2026-01-15 05:22:47'),
(69, 1, 'create', 'athlete', 21, 'Created Athlete: Full Name (testing@gmail.com)', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-15 05:27:53', '2026-01-15 05:27:53'),
(70, 1, 'update', 'athlete', 21, 'Updated Athlete: Full Names', NULL, '\"{\\\"id\\\":21,\\\"state_admin_id\\\":null,\\\"name\\\":\\\"Full Names\\\",\\\"email\\\":\\\"testing@gmail.com\\\",\\\"email_verified_at\\\":\\\"2026-01-15T05:27:53.000000Z\\\",\\\"email_changed_at\\\":null,\\\"password\\\":\\\"$2y$12$o5Vi4URS2\\\\\\/oSZP.pCDOwn.Z3S5psCmc9FdJGNGfCCK87QC\\\\\\/onCoW2\\\",\\\"password_changed_at\\\":null,\\\"google_id\\\":null,\\\"phone\\\":\\\"+918798789879\\\",\\\"unique_id\\\":\\\"BSR000008\\\",\\\"role\\\":\\\"athlete\\\",\\\"user_role\\\":\\\"athlete\\\",\\\"state_id\\\":\\\"4\\\",\\\"dob\\\":\\\"2008-02-14T18:30:00.000000Z\\\",\\\"father_name\\\":\\\"Father\'s Name\\\",\\\"gender\\\":\\\"male\\\",\\\"blood_group\\\":\\\"B+\\\",\\\"bio\\\":\\\"Test Bio\\\",\\\"photo\\\":\\\"uploads\\\\\\/athletes\\\\\\/photos\\\\\\/HLTnWFcHqkazWx5BZePfqnGWXnltLOiR1Mj2dmnn.jpg\\\",\\\"address\\\":null,\\\"documents\\\":[],\\\"aadhaar_number\\\":null,\\\"aadhaar_ref\\\":null,\\\"aadhaar_status\\\":\\\"verified\\\",\\\"aadhaar_data\\\":null,\\\"aadhaar_photo\\\":null,\\\"final_submission_status\\\":\\\"pending\\\",\\\"submitted_for_approval_at\\\":null,\\\"first_reminder_sent_at\\\":null,\\\"second_reminder_sent_at\\\":null,\\\"is_approved\\\":true,\\\"is_rejected\\\":false,\\\"approved_by\\\":1,\\\"approved_at\\\":\\\"2026-01-15T05:28:45.000000Z\\\",\\\"rejected_at\\\":null,\\\"status\\\":\\\"active\\\",\\\"is_suspended\\\":false,\\\"source\\\":\\\"manual\\\",\\\"imported_at\\\":null,\\\"remember_token\\\":null,\\\"created_at\\\":\\\"2026-01-15T05:27:53.000000Z\\\",\\\"updated_at\\\":\\\"2026-01-15T05:28:45.000000Z\\\",\\\"height\\\":\\\"168.00\\\",\\\"weight\\\":\\\"65.00\\\",\\\"education\\\":null,\\\"medical_history\\\":null,\\\"kit_details\\\":null,\\\"bank_info\\\":null,\\\"languages\\\":null,\\\"success_story\\\":\\\"Success Story\\\",\\\"id_proof\\\":null,\\\"achievements\\\":[{\\\"title\\\":\\\"Sports Achievements\\\",\\\"event\\\":\\\"event\\\",\\\"position\\\":\\\"1st\\\",\\\"year\\\":\\\"2025\\\"}],\\\"academy_id\\\":\\\"12\\\",\\\"coach_id\\\":\\\"12\\\"}\"', '\"{\\\"id\\\":21,\\\"state_admin_id\\\":null,\\\"name\\\":\\\"Full Names\\\",\\\"email\\\":\\\"testing@gmail.com\\\",\\\"email_verified_at\\\":\\\"2026-01-15T05:27:53.000000Z\\\",\\\"email_changed_at\\\":null,\\\"password_changed_at\\\":null,\\\"google_id\\\":null,\\\"phone\\\":\\\"+918798789879\\\",\\\"unique_id\\\":\\\"BSR000008\\\",\\\"role\\\":\\\"athlete\\\",\\\"user_role\\\":\\\"athlete\\\",\\\"state_id\\\":\\\"4\\\",\\\"dob\\\":\\\"2008-02-14T18:30:00.000000Z\\\",\\\"father_name\\\":\\\"Father\'s Name\\\",\\\"gender\\\":\\\"male\\\",\\\"blood_group\\\":\\\"B+\\\",\\\"bio\\\":\\\"Test Bio\\\",\\\"photo\\\":\\\"uploads\\\\\\/athletes\\\\\\/photos\\\\\\/HLTnWFcHqkazWx5BZePfqnGWXnltLOiR1Mj2dmnn.jpg\\\",\\\"address\\\":null,\\\"documents\\\":[],\\\"aadhaar_number\\\":null,\\\"aadhaar_ref\\\":null,\\\"aadhaar_status\\\":\\\"verified\\\",\\\"aadhaar_data\\\":null,\\\"aadhaar_photo\\\":null,\\\"final_submission_status\\\":\\\"pending\\\",\\\"submitted_for_approval_at\\\":null,\\\"first_reminder_sent_at\\\":null,\\\"second_reminder_sent_at\\\":null,\\\"is_approved\\\":true,\\\"is_rejected\\\":false,\\\"approved_by\\\":1,\\\"approved_at\\\":\\\"2026-01-15T05:28:45.000000Z\\\",\\\"rejected_at\\\":null,\\\"status\\\":\\\"active\\\",\\\"is_suspended\\\":false,\\\"source\\\":\\\"manual\\\",\\\"imported_at\\\":null,\\\"created_at\\\":\\\"2026-01-15T05:27:53.000000Z\\\",\\\"updated_at\\\":\\\"2026-01-15T05:28:45.000000Z\\\",\\\"height\\\":\\\"168.00\\\",\\\"weight\\\":\\\"65.00\\\",\\\"education\\\":null,\\\"medical_history\\\":null,\\\"kit_details\\\":null,\\\"bank_info\\\":null,\\\"languages\\\":null,\\\"success_story\\\":\\\"Success Story\\\",\\\"id_proof\\\":null,\\\"achievements\\\":[{\\\"title\\\":\\\"Sports Achievements\\\",\\\"event\\\":\\\"event\\\",\\\"position\\\":\\\"1st\\\",\\\"year\\\":\\\"2025\\\"}],\\\"academy_id\\\":\\\"12\\\",\\\"coach_id\\\":\\\"12\\\"}\"', '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-15 05:28:52', '2026-01-15 05:28:52'),
(71, 1, 'export', 'athletes', NULL, 'Export athletes - 8 records - File: all-athletes-2026-01-15.xlsx', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-15 05:29:26', '2026-01-15 05:29:26'),
(72, 1, 'download_template', 'athletes', NULL, 'Downloaded athletes import template', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-15 05:31:15', '2026-01-15 05:31:15'),
(73, 1, 'export', 'athletes', NULL, 'Export athletes - 8 records - File: all-athletes-2026-01-15.xlsx', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-15 05:34:07', '2026-01-15 05:34:07'),
(74, 1, 'download_template', 'athletes', NULL, 'Downloaded athletes import template', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-15 05:40:53', '2026-01-15 05:40:53'),
(75, 1, 'login', NULL, NULL, 'Super Admin logged in successfully', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-15 05:43:47', '2026-01-15 05:43:47'),
(76, 1, 'login', NULL, NULL, 'Super Admin logged in successfully', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-15 06:15:33', '2026-01-15 06:15:33'),
(77, 1, 'login', NULL, NULL, 'Super Admin logged in successfully', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-15 06:19:39', '2026-01-15 06:19:39'),
(78, 1, 'login', NULL, NULL, 'Super Admin logged in successfully', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-15 06:22:09', '2026-01-15 06:22:09'),
(79, 1, 'login', NULL, NULL, 'Super Admin logged in successfully', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-15 06:31:40', '2026-01-15 06:31:40'),
(80, 1, 'approve_profile_fields', 'athlete', 10, 'Approved fields (achievements, kit_details, languages, success_story) for Sandeep Kumar Goswami', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-15 06:32:05', '2026-01-15 06:32:05'),
(81, 1, 'login', NULL, NULL, 'Super Admin logged in successfully', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-15 07:03:23', '2026-01-15 07:03:23'),
(82, 1, 'login', NULL, NULL, 'Super Admin logged in successfully', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-16 04:18:25', '2026-01-16 04:18:25'),
(83, 1, 'login', NULL, NULL, 'Super Admin logged in successfully', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-16 04:29:30', '2026-01-16 04:29:30'),
(84, 1, 'login', NULL, NULL, 'Super Admin logged in successfully', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-16 04:33:59', '2026-01-16 04:33:59'),
(85, 1, 'login', NULL, NULL, 'Super Admin logged in successfully', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-16 04:40:44', '2026-01-16 04:40:44'),
(86, 1, 'login', NULL, NULL, 'Super Admin logged in successfully', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-16 04:42:36', '2026-01-16 04:42:36'),
(87, 1, 'login', NULL, NULL, 'Super Admin logged in successfully', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-16 05:17:58', '2026-01-16 05:17:58'),
(88, 1, 'login', NULL, NULL, 'Super Admin logged in successfully', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-16 05:28:47', '2026-01-16 05:28:47'),
(89, 1, 'login', NULL, NULL, 'Super Admin logged in successfully', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-16 08:47:32', '2026-01-16 08:47:32'),
(90, 1, 'approve_profile_fields', 'athlete', 10, 'Approved fields (kit_details) for Sandeep Kumar Goswami', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-16 08:48:19', '2026-01-16 08:48:19'),
(91, 1, 'approve_profile_fields', 'athlete', 10, 'Approved fields (achievements, kit_details, languages, success_story) for Sandeep Kumar Goswami', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-16 08:48:32', '2026-01-16 08:48:32'),
(92, 1, 'login', NULL, NULL, 'Super Admin logged in successfully', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-16 08:53:32', '2026-01-16 08:53:32'),
(93, 1, 'approve_profile_fields', 'athlete', 10, 'Approved fields (bio, success_story, kit_details) for Sandeep Kumar Goswami', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-16 08:54:05', '2026-01-16 08:54:05'),
(94, 1, 'login', NULL, NULL, 'Super Admin logged in successfully', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-16 10:20:09', '2026-01-16 10:20:09');
INSERT INTO `super_admin_logs` (`id`, `user_id`, `action`, `target_entity`, `target_id`, `description`, `reason`, `old_values`, `new_values`, `ip_address`, `user_agent`, `created_at`, `updated_at`) VALUES
(95, 1, 'update', 'athlete', 21, 'Updated Athlete: Mohan Lal Sharma', NULL, '\"{\\\"id\\\":21,\\\"state_admin_id\\\":null,\\\"name\\\":\\\"Full Names\\\",\\\"email\\\":\\\"testing@gmail.com\\\",\\\"email_verified_at\\\":\\\"2026-01-15T05:27:53.000000Z\\\",\\\"email_changed_at\\\":null,\\\"password\\\":\\\"$2y$12$o5Vi4URS2\\\\\\/oSZP.pCDOwn.Z3S5psCmc9FdJGNGfCCK87QC\\\\\\/onCoW2\\\",\\\"password_changed_at\\\":null,\\\"google_id\\\":null,\\\"phone\\\":\\\"+918798789879\\\",\\\"unique_id\\\":\\\"BSR000008\\\",\\\"role\\\":\\\"athlete\\\",\\\"user_role\\\":\\\"athlete\\\",\\\"state_id\\\":4,\\\"dob\\\":\\\"2008-02-14T18:30:00.000000Z\\\",\\\"father_name\\\":\\\"Father\'s Name\\\",\\\"gender\\\":\\\"male\\\",\\\"blood_group\\\":\\\"B+\\\",\\\"bio\\\":\\\"Test Bio\\\",\\\"photo\\\":\\\"uploads\\\\\\/athletes\\\\\\/photos\\\\\\/HLTnWFcHqkazWx5BZePfqnGWXnltLOiR1Mj2dmnn.jpg\\\",\\\"address\\\":null,\\\"documents\\\":[],\\\"aadhaar_number\\\":null,\\\"aadhaar_ref\\\":null,\\\"aadhaar_status\\\":\\\"verified\\\",\\\"aadhaar_data\\\":null,\\\"aadhaar_photo\\\":null,\\\"final_submission_status\\\":\\\"pending\\\",\\\"submitted_for_approval_at\\\":null,\\\"first_reminder_sent_at\\\":null,\\\"second_reminder_sent_at\\\":null,\\\"is_approved\\\":true,\\\"is_rejected\\\":false,\\\"approved_by\\\":1,\\\"approved_at\\\":\\\"2026-01-15T05:28:45.000000Z\\\",\\\"rejected_at\\\":null,\\\"status\\\":\\\"active\\\",\\\"is_suspended\\\":false,\\\"source\\\":\\\"manual\\\",\\\"imported_at\\\":null,\\\"remember_token\\\":null,\\\"created_at\\\":\\\"2026-01-15T05:27:53.000000Z\\\",\\\"updated_at\\\":\\\"2026-01-15T05:28:45.000000Z\\\",\\\"height\\\":\\\"168.00\\\",\\\"weight\\\":\\\"65.00\\\",\\\"education\\\":null,\\\"medical_history\\\":null,\\\"kit_details\\\":null,\\\"bank_info\\\":null,\\\"languages\\\":null,\\\"success_story\\\":\\\"Success Story\\\",\\\"id_proof\\\":null,\\\"achievements\\\":[{\\\"title\\\":\\\"Sports Achievements\\\",\\\"event\\\":\\\"event\\\",\\\"position\\\":\\\"1st\\\",\\\"year\\\":\\\"2025\\\"}],\\\"academy_id\\\":12,\\\"coach_id\\\":12}\"', '\"{\\\"id\\\":21,\\\"state_admin_id\\\":null,\\\"name\\\":\\\"Mohan Lal Sharma\\\",\\\"email\\\":\\\"mohan@gmail.com\\\",\\\"email_verified_at\\\":\\\"2026-01-15T05:27:53.000000Z\\\",\\\"email_changed_at\\\":null,\\\"password_changed_at\\\":null,\\\"google_id\\\":null,\\\"phone\\\":\\\"+918798789879\\\",\\\"unique_id\\\":\\\"BSR000008\\\",\\\"role\\\":\\\"athlete\\\",\\\"user_role\\\":\\\"athlete\\\",\\\"state_id\\\":\\\"4\\\",\\\"dob\\\":\\\"2008-02-14T18:30:00.000000Z\\\",\\\"father_name\\\":\\\"Sohan Lal Sharma\\\",\\\"gender\\\":\\\"male\\\",\\\"blood_group\\\":\\\"B+\\\",\\\"bio\\\":\\\"Testing Bio For mohan lal sharma\\\",\\\"photo\\\":\\\"uploads\\\\\\/athletes\\\\\\/photos\\\\\\/HLTnWFcHqkazWx5BZePfqnGWXnltLOiR1Mj2dmnn.jpg\\\",\\\"address\\\":null,\\\"documents\\\":[\\\"uploads\\\\\\/athletes\\\\\\/documents\\\\\\/H7b14pBNXvYkq3rcl5XAFopAxCWSq44c2FQxmzzo.pdf\\\"],\\\"aadhaar_number\\\":null,\\\"aadhaar_ref\\\":null,\\\"aadhaar_status\\\":\\\"verified\\\",\\\"aadhaar_data\\\":null,\\\"aadhaar_photo\\\":null,\\\"final_submission_status\\\":\\\"pending\\\",\\\"submitted_for_approval_at\\\":null,\\\"first_reminder_sent_at\\\":null,\\\"second_reminder_sent_at\\\":null,\\\"is_approved\\\":true,\\\"is_rejected\\\":false,\\\"approved_by\\\":1,\\\"approved_at\\\":\\\"2026-01-15T05:28:45.000000Z\\\",\\\"rejected_at\\\":null,\\\"status\\\":\\\"active\\\",\\\"is_suspended\\\":false,\\\"source\\\":\\\"manual\\\",\\\"imported_at\\\":null,\\\"created_at\\\":\\\"2026-01-15T05:27:53.000000Z\\\",\\\"updated_at\\\":\\\"2026-01-16T10:22:22.000000Z\\\",\\\"height\\\":\\\"168.00\\\",\\\"weight\\\":\\\"65.00\\\",\\\"education\\\":null,\\\"medical_history\\\":null,\\\"kit_details\\\":null,\\\"bank_info\\\":null,\\\"languages\\\":null,\\\"success_story\\\":\\\"Testing Success Story\\\",\\\"id_proof\\\":null,\\\"achievements\\\":[{\\\"title\\\":\\\"Sports Achievements\\\",\\\"event\\\":\\\"event\\\",\\\"position\\\":\\\"1st\\\",\\\"year\\\":\\\"2025\\\"}],\\\"academy_id\\\":\\\"12\\\",\\\"coach_id\\\":\\\"12\\\"}\"', '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-16 10:22:22', '2026-01-16 10:22:22'),
(96, 1, 'login', NULL, NULL, 'Super Admin logged in successfully', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-16 11:36:33', '2026-01-16 11:36:33'),
(97, 1, 'update_role', 'athlete', 15, 'Changed user role from athlete to scientist for: Vikash Kumar', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-16 11:36:53', '2026-01-16 11:36:53'),
(98, 1, 'approve_profile_fields', 'athlete', 10, 'Approved fields (id_proof) for Sandeep Kumar Goswami', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-16 12:29:19', '2026-01-16 12:29:19'),
(99, 1, 'login', NULL, NULL, 'Super Admin logged in successfully', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-19 05:13:12', '2026-01-19 05:13:12'),
(100, 1, 'login', NULL, NULL, 'Super Admin logged in successfully', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-19 05:35:44', '2026-01-19 05:35:44'),
(101, 1, 'approve_profile_fields', 'athlete', 10, 'Approved fields (achievements, id_proof) for Sandeep Kumar Goswami', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-19 07:50:17', '2026-01-19 07:50:17'),
(102, 1, 'update', 'athlete', 21, 'Updated Athlete: Mohan Lal Sharma', NULL, '\"{\\\"id\\\":21,\\\"state_admin_id\\\":null,\\\"name\\\":\\\"Mohan Lal Sharma\\\",\\\"email\\\":\\\"mohan@gmail.com\\\",\\\"email_verified_at\\\":\\\"2026-01-15T05:27:53.000000Z\\\",\\\"email_changed_at\\\":null,\\\"password\\\":\\\"$2y$12$o5Vi4URS2\\\\\\/oSZP.pCDOwn.Z3S5psCmc9FdJGNGfCCK87QC\\\\\\/onCoW2\\\",\\\"password_changed_at\\\":null,\\\"google_id\\\":null,\\\"phone\\\":\\\"+918798789879\\\",\\\"unique_id\\\":\\\"BSR000008\\\",\\\"role\\\":\\\"athlete\\\",\\\"user_role\\\":\\\"athlete\\\",\\\"state_id\\\":4,\\\"dob\\\":\\\"2008-02-14T18:30:00.000000Z\\\",\\\"father_name\\\":\\\"Sohan Lal Sharma\\\",\\\"gender\\\":\\\"male\\\",\\\"blood_group\\\":\\\"B+\\\",\\\"bio\\\":\\\"Testing Bio For mohan lal sharma\\\",\\\"photo\\\":\\\"uploads\\\\\\/athletes\\\\\\/photos\\\\\\/HLTnWFcHqkazWx5BZePfqnGWXnltLOiR1Mj2dmnn.jpg\\\",\\\"address\\\":null,\\\"documents\\\":[\\\"uploads\\\\\\/athletes\\\\\\/documents\\\\\\/H7b14pBNXvYkq3rcl5XAFopAxCWSq44c2FQxmzzo.pdf\\\"],\\\"aadhaar_number\\\":null,\\\"aadhaar_ref\\\":null,\\\"aadhaar_status\\\":\\\"verified\\\",\\\"aadhaar_data\\\":null,\\\"aadhaar_photo\\\":null,\\\"final_submission_status\\\":\\\"pending\\\",\\\"submitted_for_approval_at\\\":null,\\\"first_reminder_sent_at\\\":null,\\\"second_reminder_sent_at\\\":null,\\\"is_approved\\\":true,\\\"is_rejected\\\":false,\\\"approved_by\\\":1,\\\"approved_at\\\":\\\"2026-01-15T05:28:45.000000Z\\\",\\\"rejected_at\\\":null,\\\"status\\\":\\\"active\\\",\\\"is_suspended\\\":false,\\\"source\\\":\\\"manual\\\",\\\"imported_at\\\":null,\\\"remember_token\\\":null,\\\"created_at\\\":\\\"2026-01-15T05:27:53.000000Z\\\",\\\"updated_at\\\":\\\"2026-01-16T10:22:22.000000Z\\\",\\\"height\\\":\\\"168.00\\\",\\\"weight\\\":\\\"65.00\\\",\\\"education\\\":null,\\\"medical_history\\\":null,\\\"kit_details\\\":null,\\\"bank_info\\\":null,\\\"languages\\\":null,\\\"success_story\\\":\\\"Testing Success Story\\\",\\\"id_proof\\\":null,\\\"achievements\\\":[{\\\"title\\\":\\\"Sports Achievements\\\",\\\"event\\\":\\\"event\\\",\\\"position\\\":\\\"1st\\\",\\\"year\\\":\\\"2025\\\"}],\\\"academy_id\\\":12,\\\"coach_id\\\":12}\"', '\"{\\\"id\\\":21,\\\"state_admin_id\\\":null,\\\"name\\\":\\\"Mohan Lal Sharma\\\",\\\"email\\\":\\\"mohan@gmail.com\\\",\\\"email_verified_at\\\":\\\"2026-01-15T05:27:53.000000Z\\\",\\\"email_changed_at\\\":null,\\\"password_changed_at\\\":null,\\\"google_id\\\":null,\\\"phone\\\":\\\"+918798789879\\\",\\\"unique_id\\\":\\\"BSR000008\\\",\\\"role\\\":\\\"athlete\\\",\\\"user_role\\\":\\\"athlete\\\",\\\"state_id\\\":\\\"4\\\",\\\"dob\\\":\\\"2008-02-14T18:30:00.000000Z\\\",\\\"father_name\\\":\\\"Sohan Lal Sharma\\\",\\\"gender\\\":\\\"male\\\",\\\"blood_group\\\":\\\"B+\\\",\\\"bio\\\":\\\"Testing Bio For mohan lal sharma\\\",\\\"photo\\\":\\\"uploads\\\\\\/athletes\\\\\\/photos\\\\\\/HLTnWFcHqkazWx5BZePfqnGWXnltLOiR1Mj2dmnn.jpg\\\",\\\"address\\\":null,\\\"documents\\\":[\\\"uploads\\\\\\/athletes\\\\\\/documents\\\\\\/H7b14pBNXvYkq3rcl5XAFopAxCWSq44c2FQxmzzo.pdf\\\"],\\\"aadhaar_number\\\":null,\\\"aadhaar_ref\\\":null,\\\"aadhaar_status\\\":\\\"verified\\\",\\\"aadhaar_data\\\":null,\\\"aadhaar_photo\\\":null,\\\"final_submission_status\\\":\\\"pending\\\",\\\"submitted_for_approval_at\\\":null,\\\"first_reminder_sent_at\\\":null,\\\"second_reminder_sent_at\\\":null,\\\"is_approved\\\":true,\\\"is_rejected\\\":false,\\\"approved_by\\\":1,\\\"approved_at\\\":\\\"2026-01-15T05:28:45.000000Z\\\",\\\"rejected_at\\\":null,\\\"status\\\":\\\"active\\\",\\\"is_suspended\\\":false,\\\"source\\\":\\\"manual\\\",\\\"imported_at\\\":null,\\\"created_at\\\":\\\"2026-01-15T05:27:53.000000Z\\\",\\\"updated_at\\\":\\\"2026-01-19T10:27:47.000000Z\\\",\\\"height\\\":\\\"168.00\\\",\\\"weight\\\":\\\"65.00\\\",\\\"education\\\":[{\\\"degree\\\":\\\"matric\\\",\\\"institution\\\":\\\"bssc\\\",\\\"year\\\":\\\"2010\\\"}],\\\"medical_history\\\":null,\\\"kit_details\\\":[{\\\"item\\\":\\\"Tshirt\\\",\\\"size\\\":\\\"M\\\",\\\"brand\\\":\\\"Nike\\\",\\\"notes\\\":\\\"Blue\\\"}],\\\"bank_info\\\":null,\\\"languages\\\":[{\\\"name\\\":\\\"english\\\",\\\"proficiency\\\":\\\"advanced\\\",\\\"can_read\\\":\\\"1\\\",\\\"can_write\\\":\\\"1\\\",\\\"can_speak\\\":\\\"1\\\"}],\\\"success_story\\\":\\\"Testing Success Story\\\",\\\"id_proof\\\":null,\\\"achievements\\\":[{\\\"title\\\":\\\"Sports Achievements\\\",\\\"event\\\":\\\"event\\\",\\\"position\\\":\\\"1st\\\",\\\"year\\\":\\\"2025\\\"}],\\\"academy_id\\\":\\\"12\\\",\\\"coach_id\\\":\\\"12\\\"}\"', '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-19 10:27:47', '2026-01-19 10:27:47'),
(103, 1, 'download_template', 'athletes', NULL, 'Downloaded athletes import template', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-19 10:29:13', '2026-01-19 10:29:13'),
(104, 1, 'export', 'athletes', NULL, 'Export athletes - 8 records - File: all-athletes-2026-01-19.xlsx', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-19 10:41:34', '2026-01-19 10:41:34'),
(105, 1, 'download_template', 'athletes', NULL, 'Downloaded athletes import template', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-19 10:43:02', '2026-01-19 10:43:02'),
(106, 1, 'download_template', 'athletes', NULL, 'Downloaded athletes import template', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-19 10:43:17', '2026-01-19 10:43:17'),
(107, 1, 'export', 'athletes', NULL, 'Export athletes - 8 records - File: all-athletes-2026-01-19.xlsx', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-19 10:43:30', '2026-01-19 10:43:30'),
(108, 1, 'export', 'athletes', NULL, 'Export athletes - 8 records - File: all-athletes-2026-01-19.xlsx', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-19 10:46:20', '2026-01-19 10:46:20'),
(109, 1, 'export', 'athletes', NULL, 'Export athletes - 8 records - File: all-athletes-2026-01-19.xlsx', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-19 10:46:34', '2026-01-19 10:46:34'),
(110, 1, 'download_template', 'athletes', NULL, 'Downloaded athletes import template', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-19 10:46:37', '2026-01-19 10:46:37'),
(111, 1, 'download_template', 'athletes', NULL, 'Downloaded athletes import template', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-19 10:47:14', '2026-01-19 10:47:14'),
(112, 1, 'export', 'athletes', NULL, 'Export athletes - 1 records - File: selected-athletes-2026-01-19.xlsx', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-19 10:47:31', '2026-01-19 10:47:31'),
(113, 1, 'export', 'athletes', NULL, 'Export athletes - 8 records - File: all-athletes-2026-01-19.xlsx', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-19 10:47:58', '2026-01-19 10:47:58'),
(114, 1, 'disabled', 'athlete', 21, 'Athlete disabled: Mohan Lal Sharma', 'dddds', NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-19 10:48:45', '2026-01-19 10:48:45'),
(115, 1, 'enabled', 'athlete', 21, 'Athlete enabled: Mohan Lal Sharma', 'ssa', NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-19 10:48:50', '2026-01-19 10:48:50'),
(116, 1, 'suspend', 'athlete', 21, 'Athlete suspended: Mohan Lal Sharma', 'sdf', NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-19 10:48:59', '2026-01-19 10:48:59'),
(117, 1, 'unsuspend', 'athlete', 21, 'Athlete unsuspended: Mohan Lal Sharma', 'dsa', NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-19 10:49:33', '2026-01-19 10:49:33'),
(118, 1, 'reset_kyc', 'athlete', 10, 'Reset KYC for Athlete: Sandeep Kumar Goswami', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-19 10:50:02', '2026-01-19 10:50:02'),
(119, 1, 'verify_kyc', 'athlete', 10, 'Verified KYC for Athlete: Sandeep Kumar Goswami', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-19 10:50:25', '2026-01-19 10:50:25'),
(120, 1, 'login', NULL, NULL, 'Super Admin logged in successfully', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-19 11:21:10', '2026-01-19 11:21:10'),
(121, 1, 'login', NULL, NULL, 'Super Admin logged in successfully', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-19 11:22:08', '2026-01-19 11:22:08'),
(122, 1, 'login', NULL, NULL, 'Super Admin logged in successfully', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-19 11:22:59', '2026-01-19 11:22:59'),
(123, 1, 'approve_profile_fields', 'athlete', 10, 'Approved fields (bio) for Sandeep Kumar Goswami', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-19 11:44:46', '2026-01-19 11:44:46'),
(124, 1, 'delete', 'athlete', 10, 'Deleted Athlete: Sandeep Kumar Goswami (mesandeepk92@gmail.com)', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-19 12:15:41', '2026-01-19 12:15:41'),
(125, 1, 'create', 'state_admin', 8, 'Created Federation Admin: All India Chess Federation for 1', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-20 11:32:16', '2026-01-20 11:32:16'),
(126, 1, 'delete', 'state_admin', 8, 'Deleted Federation Admin: All India Chess Federation from 1', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-20 11:37:51', '2026-01-20 11:37:51'),
(127, 1, 'create', 'state_admin', 9, 'Created Federation Admin: All India Chess Federation for 1', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-20 11:38:26', '2026-01-20 11:38:26'),
(128, 1, 'delete', 'state_admin', 9, 'Deleted Federation Admin: All India Chess Federation from 1', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-20 11:47:29', '2026-01-20 11:47:29'),
(129, 1, 'login', NULL, NULL, 'Super Admin logged in successfully', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-20 12:01:34', '2026-01-20 12:01:34'),
(130, 1, 'login', NULL, NULL, 'Super Admin logged in successfully', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-20 12:22:01', '2026-01-20 12:22:01'),
(131, 1, 'delete', 'athlete', 22, 'Deleted Athlete: sandeep goswami (mesandeepk92@gmail.com)', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-20 12:22:13', '2026-01-20 12:22:13'),
(132, 1, 'login', NULL, NULL, 'Super Admin logged in successfully', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-20 12:30:53', '2026-01-20 12:30:53'),
(133, 1, 'login', NULL, NULL, 'Super Admin logged in successfully', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-21 04:21:10', '2026-01-21 04:21:10'),
(134, 1, 'login', NULL, NULL, 'Super Admin logged in successfully', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-21 05:41:16', '2026-01-21 05:41:16'),
(135, 1, 'update', 'athlete', 23, 'Updated Athlete: sandeep goswami', NULL, '\"{\\\"id\\\":23,\\\"state_admin_id\\\":null,\\\"name\\\":\\\"sandeep goswami\\\",\\\"email\\\":\\\"mesandeepk92@gmail.com\\\",\\\"email_verified_at\\\":\\\"2026-01-20T12:22:33.000000Z\\\",\\\"email_changed_at\\\":null,\\\"password\\\":\\\"$2y$12$egwldYxTAvSPlmHOC0Hss.Tej92u\\\\\\/iB0MhYdveiJZlLm7FkLBmusK\\\",\\\"password_changed_at\\\":null,\\\"google_id\\\":\\\"112821391280596894078\\\",\\\"phone\\\":\\\"+919507409896\\\",\\\"unique_id\\\":\\\"BSR2026000023\\\",\\\"role\\\":\\\"athlete\\\",\\\"user_role\\\":\\\"athlete\\\",\\\"state_id\\\":null,\\\"dob\\\":null,\\\"father_name\\\":null,\\\"gender\\\":null,\\\"blood_group\\\":null,\\\"bio\\\":null,\\\"photo\\\":null,\\\"address\\\":null,\\\"documents\\\":[],\\\"aadhaar_number\\\":null,\\\"aadhaar_ref\\\":null,\\\"aadhaar_status\\\":\\\"verified\\\",\\\"aadhaar_data\\\":null,\\\"aadhaar_photo\\\":null,\\\"final_submission_status\\\":\\\"pending\\\",\\\"submitted_for_approval_at\\\":null,\\\"first_reminder_sent_at\\\":null,\\\"second_reminder_sent_at\\\":null,\\\"is_approved\\\":true,\\\"is_rejected\\\":false,\\\"approved_by\\\":1,\\\"approved_at\\\":\\\"2026-01-21T05:42:02.000000Z\\\",\\\"rejected_at\\\":null,\\\"status\\\":\\\"active\\\",\\\"is_suspended\\\":false,\\\"source\\\":\\\"google\\\",\\\"imported_at\\\":null,\\\"remember_token\\\":null,\\\"created_at\\\":\\\"2026-01-20T12:22:34.000000Z\\\",\\\"updated_at\\\":\\\"2026-01-21T05:42:07.000000Z\\\",\\\"height\\\":null,\\\"weight\\\":null,\\\"education\\\":null,\\\"medical_history\\\":null,\\\"kit_details\\\":null,\\\"bank_info\\\":null,\\\"languages\\\":null,\\\"success_story\\\":null,\\\"id_proof\\\":null,\\\"achievements\\\":null,\\\"academy_id\\\":null,\\\"coach_id\\\":null}\"', '\"{\\\"id\\\":23,\\\"state_admin_id\\\":null,\\\"name\\\":\\\"sandeep goswami\\\",\\\"email\\\":\\\"mesandeepk92@gmail.com\\\",\\\"email_verified_at\\\":\\\"2026-01-20T12:22:33.000000Z\\\",\\\"email_changed_at\\\":null,\\\"password_changed_at\\\":null,\\\"google_id\\\":\\\"112821391280596894078\\\",\\\"phone\\\":\\\"+919507409896\\\",\\\"unique_id\\\":\\\"BSR2026000023\\\",\\\"role\\\":\\\"athlete\\\",\\\"user_role\\\":\\\"athlete\\\",\\\"state_id\\\":null,\\\"dob\\\":null,\\\"father_name\\\":null,\\\"gender\\\":null,\\\"blood_group\\\":null,\\\"bio\\\":null,\\\"photo\\\":null,\\\"address\\\":null,\\\"documents\\\":[],\\\"aadhaar_number\\\":null,\\\"aadhaar_ref\\\":null,\\\"aadhaar_status\\\":\\\"verified\\\",\\\"aadhaar_data\\\":null,\\\"aadhaar_photo\\\":null,\\\"final_submission_status\\\":\\\"pending\\\",\\\"submitted_for_approval_at\\\":null,\\\"first_reminder_sent_at\\\":null,\\\"second_reminder_sent_at\\\":null,\\\"is_approved\\\":true,\\\"is_rejected\\\":false,\\\"approved_by\\\":1,\\\"approved_at\\\":\\\"2026-01-21T05:42:02.000000Z\\\",\\\"rejected_at\\\":null,\\\"status\\\":\\\"active\\\",\\\"is_suspended\\\":false,\\\"source\\\":\\\"google\\\",\\\"imported_at\\\":null,\\\"created_at\\\":\\\"2026-01-20T12:22:34.000000Z\\\",\\\"updated_at\\\":\\\"2026-01-21T05:42:07.000000Z\\\",\\\"height\\\":null,\\\"weight\\\":null,\\\"education\\\":null,\\\"medical_history\\\":null,\\\"kit_details\\\":null,\\\"bank_info\\\":null,\\\"languages\\\":null,\\\"success_story\\\":null,\\\"id_proof\\\":null,\\\"achievements\\\":null,\\\"academy_id\\\":null,\\\"coach_id\\\":null}\"', '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-21 05:42:11', '2026-01-21 05:42:11'),
(136, 1, 'login', NULL, NULL, 'Super Admin logged in successfully', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-21 05:44:52', '2026-01-21 05:44:52'),
(137, 1, 'update', 'athlete', 23, 'Updated Athlete: sandeep goswami', NULL, '\"{\\\"id\\\":23,\\\"state_admin_id\\\":null,\\\"name\\\":\\\"sandeep goswami\\\",\\\"email\\\":\\\"mesandeepk92@gmail.com\\\",\\\"email_verified_at\\\":\\\"2026-01-20T12:22:33.000000Z\\\",\\\"email_changed_at\\\":null,\\\"password\\\":\\\"$2y$12$egwldYxTAvSPlmHOC0Hss.Tej92u\\\\\\/iB0MhYdveiJZlLm7FkLBmusK\\\",\\\"password_changed_at\\\":null,\\\"google_id\\\":\\\"112821391280596894078\\\",\\\"phone\\\":\\\"+919507409896\\\",\\\"unique_id\\\":\\\"BSR2026000023\\\",\\\"role\\\":\\\"athlete\\\",\\\"user_role\\\":\\\"athlete\\\",\\\"state_id\\\":null,\\\"dob\\\":null,\\\"father_name\\\":null,\\\"gender\\\":null,\\\"blood_group\\\":null,\\\"bio\\\":null,\\\"photo\\\":null,\\\"address\\\":null,\\\"documents\\\":[],\\\"aadhaar_number\\\":null,\\\"aadhaar_ref\\\":null,\\\"aadhaar_status\\\":\\\"verified\\\",\\\"aadhaar_data\\\":null,\\\"aadhaar_photo\\\":null,\\\"final_submission_status\\\":\\\"pending\\\",\\\"submitted_for_approval_at\\\":null,\\\"first_reminder_sent_at\\\":null,\\\"second_reminder_sent_at\\\":null,\\\"is_approved\\\":true,\\\"is_rejected\\\":false,\\\"approved_by\\\":1,\\\"approved_at\\\":\\\"2026-01-21T05:42:02.000000Z\\\",\\\"rejected_at\\\":null,\\\"status\\\":\\\"active\\\",\\\"is_suspended\\\":false,\\\"source\\\":\\\"google\\\",\\\"imported_at\\\":null,\\\"remember_token\\\":null,\\\"created_at\\\":\\\"2026-01-20T12:22:34.000000Z\\\",\\\"updated_at\\\":\\\"2026-01-21T05:42:07.000000Z\\\",\\\"height\\\":null,\\\"weight\\\":null,\\\"education\\\":null,\\\"medical_history\\\":null,\\\"kit_details\\\":null,\\\"bank_info\\\":null,\\\"languages\\\":null,\\\"success_story\\\":null,\\\"id_proof\\\":null,\\\"achievements\\\":null,\\\"academy_id\\\":null,\\\"coach_id\\\":null}\"', '\"{\\\"id\\\":23,\\\"state_admin_id\\\":null,\\\"name\\\":\\\"sandeep goswami\\\",\\\"email\\\":\\\"mesandeepk92@gmail.com\\\",\\\"email_verified_at\\\":\\\"2026-01-20T12:22:33.000000Z\\\",\\\"email_changed_at\\\":null,\\\"password_changed_at\\\":null,\\\"google_id\\\":\\\"112821391280596894078\\\",\\\"phone\\\":\\\"+919507409896\\\",\\\"unique_id\\\":\\\"BSR2026000023\\\",\\\"role\\\":\\\"athlete\\\",\\\"user_role\\\":\\\"athlete\\\",\\\"state_id\\\":null,\\\"dob\\\":null,\\\"father_name\\\":null,\\\"gender\\\":null,\\\"blood_group\\\":null,\\\"bio\\\":null,\\\"photo\\\":null,\\\"address\\\":null,\\\"documents\\\":[],\\\"aadhaar_number\\\":null,\\\"aadhaar_ref\\\":null,\\\"aadhaar_status\\\":\\\"verified\\\",\\\"aadhaar_data\\\":null,\\\"aadhaar_photo\\\":null,\\\"final_submission_status\\\":\\\"pending\\\",\\\"submitted_for_approval_at\\\":null,\\\"first_reminder_sent_at\\\":null,\\\"second_reminder_sent_at\\\":null,\\\"is_approved\\\":true,\\\"is_rejected\\\":false,\\\"approved_by\\\":1,\\\"approved_at\\\":\\\"2026-01-21T05:42:02.000000Z\\\",\\\"rejected_at\\\":null,\\\"status\\\":\\\"active\\\",\\\"is_suspended\\\":false,\\\"source\\\":\\\"google\\\",\\\"imported_at\\\":null,\\\"created_at\\\":\\\"2026-01-20T12:22:34.000000Z\\\",\\\"updated_at\\\":\\\"2026-01-21T05:45:34.000000Z\\\",\\\"height\\\":null,\\\"weight\\\":null,\\\"education\\\":null,\\\"medical_history\\\":null,\\\"kit_details\\\":null,\\\"bank_info\\\":null,\\\"languages\\\":null,\\\"success_story\\\":null,\\\"id_proof\\\":null,\\\"achievements\\\":null,\\\"academy_id\\\":null,\\\"coach_id\\\":null}\"', '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-21 05:45:34', '2026-01-21 05:45:34'),
(138, 1, 'login', NULL, NULL, 'Super Admin logged in successfully', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-21 05:50:43', '2026-01-21 05:50:43'),
(139, 1, 'approve_profile_fields', 'athlete', 23, 'Approved fields (bio) for sandeep goswami', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-21 05:51:06', '2026-01-21 05:51:06'),
(140, 1, 'approve_profile_fields', 'athlete', 23, 'Approved fields (bio) for sandeep goswami', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-21 05:58:00', '2026-01-21 05:58:00'),
(141, 1, 'approve_profile_fields', 'athlete', 23, 'Approved fields (height) for sandeep goswami', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-21 05:59:13', '2026-01-21 05:59:13'),
(142, 1, 'approve_profile_fields', 'athlete', 23, 'Approved fields (weight) for sandeep goswami', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-21 05:59:18', '2026-01-21 05:59:18'),
(143, 1, 'approve_profile_fields', 'athlete', 23, 'Approved fields (bank_info) for sandeep goswami', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-21 05:59:24', '2026-01-21 05:59:24'),
(144, 1, 'approve_profile_fields', 'athlete', 23, 'Approved fields (bio) for sandeep goswami', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-21 05:59:33', '2026-01-21 05:59:33'),
(145, 1, 'approve_profile_fields', 'athlete', 23, 'Approved fields (bio) for sandeep goswami', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-21 06:01:17', '2026-01-21 06:01:17'),
(146, 1, 'approve_profile_fields', 'athlete', 23, 'Approved fields (weight) for sandeep goswami', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-21 06:02:14', '2026-01-21 06:02:14'),
(147, 1, 'approve_profile_fields', 'athlete', 23, 'Approved fields (height) for sandeep goswami', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-21 06:18:34', '2026-01-21 06:18:34'),
(148, 1, 'approve_profile_fields', 'athlete', 23, 'Approved fields (academy_id) for sandeep goswami', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-21 06:20:44', '2026-01-21 06:20:44'),
(149, 1, 'approve_profile_fields', 'athlete', 23, 'Approved fields (coach_id) for sandeep goswami', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-21 06:21:47', '2026-01-21 06:21:47'),
(150, 1, 'delete', 'athlete', 23, 'Deleted Athlete: sandeep goswami (mesandeepk92@gmail.com)', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-21 06:23:02', '2026-01-21 06:23:02'),
(151, 1, 'bulk_delete_profile_update', 'profile_update', 14, 'Bulk deleted profile update for Mohan Lal Sharma', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-21 06:34:15', '2026-01-21 06:34:15'),
(152, 1, 'bulk_delete_profile_update', 'profile_update', 15, 'Bulk deleted profile update for Mohan Lal Sharma', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-21 06:41:01', '2026-01-21 06:41:01'),
(153, 1, 'approve_profile_fields', 'athlete', 21, 'Approved fields (weight) for Mohan Lal Sharma', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-21 06:43:10', '2026-01-21 06:43:10'),
(154, 1, 'approve_profile_fields', 'athlete', 21, 'Approved fields (achievements) for Mohan Lal Sharma', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-21 06:43:35', '2026-01-21 06:43:35'),
(155, 1, 'delete_profile_update', 'profile_update', 16, 'Deleted profile update for Mohan Lal Sharma', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-21 06:48:44', '2026-01-21 06:48:44'),
(156, 1, 'approve_profile_fields', 'athlete', 21, 'Approved fields (languages) for Mohan Lal Sharma', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-21 06:49:26', '2026-01-21 06:49:26'),
(157, 1, 'approve_profile_fields', 'athlete', 21, 'Approved fields (languages) for Mohan Lal Sharma', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-21 06:52:24', '2026-01-21 06:52:24'),
(158, 1, 'approve_profile_fields', 'athlete', 21, 'Approved fields (blood_group) for Mohan Lal Sharma', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-21 06:52:47', '2026-01-21 06:52:47'),
(159, 1, 'login', NULL, NULL, 'Super Admin logged in successfully', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-21 08:37:55', '2026-01-21 08:37:55'),
(160, 1, 'login', NULL, NULL, 'Super Admin logged in successfully', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-21 08:40:56', '2026-01-21 08:40:56'),
(161, 1, 'login', NULL, NULL, 'Super Admin logged in successfully', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-21 09:30:17', '2026-01-21 09:30:17'),
(162, 1, 'login', NULL, NULL, 'Super Admin logged in successfully', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-21 09:33:02', '2026-01-21 09:33:02'),
(163, 1, 'approve_profile_fields', 'athlete', 14, 'Approved fields (blood_group) for Sunita Devi', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-21 09:33:21', '2026-01-21 09:33:21'),
(164, 1, 'login', NULL, NULL, 'Super Admin logged in successfully', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-21 09:35:26', '2026-01-21 09:35:26'),
(165, 1, 'login', NULL, NULL, 'Super Admin logged in successfully', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-21 09:36:54', '2026-01-21 09:36:54'),
(166, 1, 'login', NULL, NULL, 'Super Admin logged in successfully', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-21 10:23:29', '2026-01-21 10:23:29'),
(167, 1, 'approve_profile_fields', 'athlete', 14, 'Approved fields (blood_group) for Sunita Devi', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-21 10:23:51', '2026-01-21 10:23:51'),
(168, 1, 'login', NULL, NULL, 'Super Admin logged in successfully', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-21 10:38:41', '2026-01-21 10:38:41'),
(169, 1, 'approve_profile_fields', 'athlete', 14, 'Approved fields (height) for Sunita Devi', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-21 10:39:09', '2026-01-21 10:39:09'),
(170, 1, 'delete_profile_update', 'profile_update', 20, 'Deleted profile update for Sunita Devi', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-21 10:51:21', '2026-01-21 10:51:21'),
(171, 1, 'delete_profile_update', 'profile_update', 1, 'Deleted profile update for Amit Kumar Yadav', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-21 10:51:28', '2026-01-21 10:51:28'),
(172, 1, 'delete_profile_update', 'profile_update', 19, 'Deleted profile update for Mohan Lal Sharma', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-21 10:51:39', '2026-01-21 10:51:39'),
(173, 1, 'delete_profile_update', 'profile_update', 22, 'Deleted profile update for Sunita Devi', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-21 10:51:44', '2026-01-21 10:51:44'),
(174, 1, 'login', NULL, NULL, 'Super Admin logged in successfully', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-21 10:53:58', '2026-01-21 10:53:58'),
(175, 1, 'approve_profile_fields', 'athlete', 14, 'Approved fields (languages) for Sunita Devi', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-21 10:54:21', '2026-01-21 10:54:21'),
(176, 1, 'login', NULL, NULL, 'Super Admin logged in successfully', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-21 10:56:06', '2026-01-21 10:56:06'),
(177, 1, 'approve_profile_fields', 'athlete', 14, 'Approved fields (weight) for Sunita Devi', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-21 10:57:01', '2026-01-21 10:57:01'),
(178, 1, 'approve_profile_fields', 'athlete', 14, 'Approved fields (languages) for Sunita Devi', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-21 10:57:20', '2026-01-21 10:57:20'),
(179, 1, 'login', NULL, NULL, 'Super Admin logged in successfully', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-21 11:02:42', '2026-01-21 11:02:42'),
(180, 1, 'login', NULL, NULL, 'Super Admin logged in successfully', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-21 11:09:56', '2026-01-21 11:09:56'),
(181, 1, 'login', NULL, NULL, 'Super Admin logged in successfully', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-21 11:16:01', '2026-01-21 11:16:01'),
(182, 1, 'delete_profile_update', 'profile_update', 23, 'Deleted profile update for Sunita Devi', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-21 11:16:11', '2026-01-21 11:16:11'),
(183, 1, 'login', NULL, NULL, 'Super Admin logged in successfully', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-21 11:18:01', '2026-01-21 11:18:01'),
(184, 1, 'login', NULL, NULL, 'Super Admin logged in successfully', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-21 11:20:58', '2026-01-21 11:20:58'),
(185, 1, 'login', NULL, NULL, 'Super Admin logged in successfully', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-21 11:24:24', '2026-01-21 11:24:24'),
(186, 1, 'login', NULL, NULL, 'Super Admin logged in successfully', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-21 11:27:35', '2026-01-21 11:27:35'),
(187, 1, 'login', NULL, NULL, 'Super Admin logged in successfully', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-21 11:41:09', '2026-01-21 11:41:09'),
(188, 1, 'login', NULL, NULL, 'Super Admin logged in successfully', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-21 11:45:06', '2026-01-21 11:45:06'),
(189, 1, 'login', NULL, NULL, 'Super Admin logged in successfully', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-21 12:23:55', '2026-01-21 12:23:55'),
(190, 1, 'delete_profile_update', 'profile_update', 26, 'Deleted profile update for Sunita Devi', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-21 12:24:04', '2026-01-21 12:24:04'),
(191, 1, 'login', NULL, NULL, 'Super Admin logged in successfully', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-22 04:24:53', '2026-01-22 04:24:53'),
(192, 1, 'login', NULL, NULL, 'Super Admin logged in successfully', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-22 04:30:55', '2026-01-22 04:30:55'),
(193, 1, 'login', NULL, NULL, 'Super Admin logged in successfully', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-22 05:41:13', '2026-01-22 05:41:13'),
(194, 1, 'login', NULL, NULL, 'Super Admin logged in successfully', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-22 05:45:02', '2026-01-22 05:45:02'),
(195, 1, 'login', NULL, NULL, 'Super Admin logged in successfully', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-22 07:18:21', '2026-01-22 07:18:21'),
(196, 1, 'login', NULL, NULL, 'Super Admin logged in successfully', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-22 07:26:38', '2026-01-22 07:26:38'),
(197, 1, 'update', 'athlete', 21, 'Updated Athlete: Mohan Lal Sharma', NULL, '\"{\\\"id\\\":21,\\\"state_admin_id\\\":null,\\\"name\\\":\\\"Mohan Lal Sharma\\\",\\\"email\\\":\\\"mohan@gmail.com\\\",\\\"email_verified_at\\\":\\\"2026-01-15T05:27:53.000000Z\\\",\\\"email_changed_at\\\":null,\\\"password\\\":\\\"$2y$12$\\\\\\/nwSa9i6KMbtJMCa\\\\\\/N.Wrub\\\\\\/GBSQGzB1OxDyvGvKp.RDR.rcc9dQ.\\\",\\\"password_changed_at\\\":\\\"2026-01-19T12:17:23.000000Z\\\",\\\"google_id\\\":null,\\\"phone\\\":\\\"+918798789879\\\",\\\"unique_id\\\":\\\"BSR000008\\\",\\\"role\\\":\\\"athlete\\\",\\\"user_role\\\":\\\"athlete\\\",\\\"state_id\\\":4,\\\"dob\\\":\\\"2008-02-14T18:30:00.000000Z\\\",\\\"father_name\\\":\\\"Sohan Lal Sharma\\\",\\\"gender\\\":\\\"male\\\",\\\"blood_group\\\":\\\"B+\\\",\\\"bio\\\":\\\"Testing Bio For mohan lal sharma\\\",\\\"photo\\\":\\\"uploads\\\\\\/athletes\\\\\\/photos\\\\\\/HLTnWFcHqkazWx5BZePfqnGWXnltLOiR1Mj2dmnn.jpg\\\",\\\"address\\\":null,\\\"documents\\\":[\\\"uploads\\\\\\/athletes\\\\\\/documents\\\\\\/H7b14pBNXvYkq3rcl5XAFopAxCWSq44c2FQxmzzo.pdf\\\"],\\\"aadhaar_number\\\":null,\\\"aadhaar_ref\\\":null,\\\"aadhaar_status\\\":\\\"verified\\\",\\\"aadhaar_data\\\":null,\\\"aadhaar_photo\\\":null,\\\"final_submission_status\\\":\\\"pending\\\",\\\"submitted_for_approval_at\\\":null,\\\"first_reminder_sent_at\\\":null,\\\"second_reminder_sent_at\\\":null,\\\"is_approved\\\":true,\\\"is_rejected\\\":false,\\\"approved_by\\\":1,\\\"approved_at\\\":\\\"2026-01-15T05:28:45.000000Z\\\",\\\"rejected_at\\\":null,\\\"status\\\":\\\"active\\\",\\\"is_suspended\\\":false,\\\"source\\\":\\\"manual\\\",\\\"imported_at\\\":null,\\\"remember_token\\\":null,\\\"created_at\\\":\\\"2026-01-15T05:27:53.000000Z\\\",\\\"updated_at\\\":\\\"2026-01-21T06:54:43.000000Z\\\",\\\"height\\\":\\\"168.00\\\",\\\"weight\\\":\\\"62.00\\\",\\\"education\\\":[{\\\"degree\\\":\\\"matric\\\",\\\"institution\\\":\\\"bssc\\\",\\\"year\\\":\\\"2010\\\"}],\\\"medical_history\\\":null,\\\"kit_details\\\":[{\\\"item\\\":\\\"Tshirt\\\",\\\"size\\\":\\\"M\\\",\\\"brand\\\":\\\"Nike\\\",\\\"notes\\\":\\\"Blue\\\"}],\\\"bank_info\\\":null,\\\"languages\\\":[{\\\"name\\\":\\\"english\\\",\\\"proficiency\\\":\\\"advanced\\\",\\\"can_read\\\":\\\"1\\\",\\\"can_write\\\":\\\"1\\\",\\\"can_speak\\\":\\\"1\\\"}],\\\"success_story\\\":\\\"Testing Success Story\\\",\\\"id_proof\\\":null,\\\"achievements\\\":[{\\\"title\\\":\\\"Sports Achievements\\\",\\\"event\\\":null,\\\"position\\\":\\\"1st\\\",\\\"year\\\":\\\"2025\\\"}],\\\"academy_id\\\":12,\\\"coach_id\\\":12}\"', '\"{\\\"id\\\":21,\\\"state_admin_id\\\":null,\\\"name\\\":\\\"Mohan Lal Sharma\\\",\\\"email\\\":\\\"mohan@gmail.com\\\",\\\"email_verified_at\\\":\\\"2026-01-15T05:27:53.000000Z\\\",\\\"email_changed_at\\\":null,\\\"password_changed_at\\\":\\\"2026-01-19T12:17:23.000000Z\\\",\\\"google_id\\\":null,\\\"phone\\\":\\\"+918798789879\\\",\\\"unique_id\\\":\\\"BSR000008\\\",\\\"role\\\":\\\"athlete\\\",\\\"user_role\\\":\\\"athlete\\\",\\\"state_id\\\":\\\"4\\\",\\\"dob\\\":\\\"2008-02-14T18:30:00.000000Z\\\",\\\"father_name\\\":\\\"Sohan Lal Sharma\\\",\\\"gender\\\":\\\"male\\\",\\\"blood_group\\\":\\\"B+\\\",\\\"bio\\\":\\\"Testing Bio For mohan lal sharma\\\",\\\"photo\\\":\\\"uploads\\\\\\/athletes\\\\\\/photos\\\\\\/HLTnWFcHqkazWx5BZePfqnGWXnltLOiR1Mj2dmnn.jpg\\\",\\\"address\\\":null,\\\"documents\\\":[\\\"uploads\\\\\\/athletes\\\\\\/documents\\\\\\/H7b14pBNXvYkq3rcl5XAFopAxCWSq44c2FQxmzzo.pdf\\\"],\\\"aadhaar_number\\\":null,\\\"aadhaar_ref\\\":null,\\\"aadhaar_status\\\":\\\"verified\\\",\\\"aadhaar_data\\\":null,\\\"aadhaar_photo\\\":null,\\\"final_submission_status\\\":\\\"pending\\\",\\\"submitted_for_approval_at\\\":null,\\\"first_reminder_sent_at\\\":null,\\\"second_reminder_sent_at\\\":null,\\\"is_approved\\\":true,\\\"is_rejected\\\":false,\\\"approved_by\\\":1,\\\"approved_at\\\":\\\"2026-01-15T05:28:45.000000Z\\\",\\\"rejected_at\\\":null,\\\"status\\\":\\\"active\\\",\\\"is_suspended\\\":false,\\\"source\\\":\\\"manual\\\",\\\"imported_at\\\":null,\\\"created_at\\\":\\\"2026-01-15T05:27:53.000000Z\\\",\\\"updated_at\\\":\\\"2026-01-22T07:30:43.000000Z\\\",\\\"height\\\":\\\"168.00\\\",\\\"weight\\\":\\\"62.00\\\",\\\"education\\\":[{\\\"degree\\\":\\\"matric\\\",\\\"institution\\\":\\\"bssc\\\",\\\"year\\\":\\\"2010\\\"}],\\\"medical_history\\\":null,\\\"kit_details\\\":[{\\\"item\\\":\\\"Tshirt\\\",\\\"size\\\":\\\"M\\\",\\\"brand\\\":\\\"Nike\\\",\\\"notes\\\":\\\"Blue\\\"}],\\\"bank_info\\\":null,\\\"languages\\\":[{\\\"name\\\":\\\"english\\\",\\\"proficiency\\\":\\\"advanced\\\",\\\"can_read\\\":\\\"1\\\",\\\"can_write\\\":\\\"1\\\",\\\"can_speak\\\":\\\"1\\\"}],\\\"success_story\\\":\\\"Testing Success Story\\\",\\\"id_proof\\\":null,\\\"achievements\\\":[{\\\"title\\\":\\\"Sports Achievements\\\",\\\"event\\\":null,\\\"position\\\":\\\"1st\\\",\\\"year\\\":\\\"2025\\\"}],\\\"academy_id\\\":\\\"1\\\",\\\"coach_id\\\":\\\"17\\\"}\"', '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-22 07:30:43', '2026-01-22 07:30:43'),
(198, 1, 'login', NULL, NULL, 'Super Admin logged in successfully', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-22 07:32:18', '2026-01-22 07:32:18');
INSERT INTO `super_admin_logs` (`id`, `user_id`, `action`, `target_entity`, `target_id`, `description`, `reason`, `old_values`, `new_values`, `ip_address`, `user_agent`, `created_at`, `updated_at`) VALUES
(199, 1, 'update', 'athlete', 14, 'Updated Athlete: Sunita Devi', NULL, '\"{\\\"id\\\":14,\\\"state_admin_id\\\":null,\\\"name\\\":\\\"Sunita Devi\\\",\\\"email\\\":\\\"sunita.devi@biharsports.in\\\",\\\"email_verified_at\\\":\\\"2026-01-13T03:37:46.000000Z\\\",\\\"email_changed_at\\\":null,\\\"password\\\":\\\"$2y$12$vM\\\\\\/dbl\\\\\\/Qpd0U3RqmiXeL5.NwlrcGviKoJFPu7C5CDjJxJGbOdq45G\\\",\\\"password_changed_at\\\":\\\"2026-01-21T09:31:24.000000Z\\\",\\\"google_id\\\":null,\\\"phone\\\":\\\"+91-9876543204\\\",\\\"unique_id\\\":\\\"ATH000004\\\",\\\"role\\\":\\\"athlete\\\",\\\"user_role\\\":\\\"athlete\\\",\\\"state_id\\\":10,\\\"dob\\\":\\\"1997-03-17T18:30:00.000000Z\\\",\\\"father_name\\\":\\\"Ramesh Prasad\\\",\\\"gender\\\":\\\"female\\\",\\\"blood_group\\\":\\\"AB+\\\",\\\"bio\\\":\\\"Long distance runner specializing in marathon events.\\\",\\\"photo\\\":\\\"uploads\\\\\\/athletes\\\\\\/photos\\\\\\/D2fxPUCseNkrKlL0Def0Dngy4TJoEhk9hWrsrcod.jpg\\\",\\\"address\\\":{\\\"street\\\":\\\"Danapur Cantonment\\\",\\\"city\\\":\\\"Danapur\\\",\\\"state\\\":\\\"Bihar\\\",\\\"pincode\\\":\\\"801503\\\",\\\"country\\\":\\\"India\\\"},\\\"documents\\\":[],\\\"aadhaar_number\\\":null,\\\"aadhaar_ref\\\":null,\\\"aadhaar_status\\\":\\\"verified\\\",\\\"aadhaar_data\\\":null,\\\"aadhaar_photo\\\":null,\\\"final_submission_status\\\":\\\"pending\\\",\\\"submitted_for_approval_at\\\":null,\\\"first_reminder_sent_at\\\":null,\\\"second_reminder_sent_at\\\":null,\\\"is_approved\\\":true,\\\"is_rejected\\\":false,\\\"approved_by\\\":null,\\\"approved_at\\\":\\\"2026-01-13T03:37:46.000000Z\\\",\\\"rejected_at\\\":null,\\\"status\\\":\\\"active\\\",\\\"is_suspended\\\":false,\\\"source\\\":\\\"manual\\\",\\\"imported_at\\\":null,\\\"remember_token\\\":null,\\\"created_at\\\":\\\"2026-01-13T03:37:46.000000Z\\\",\\\"updated_at\\\":\\\"2026-01-22T05:41:23.000000Z\\\",\\\"height\\\":\\\"156.00\\\",\\\"weight\\\":\\\"58.00\\\",\\\"education\\\":[{\\\"degree\\\":\\\"12th\\\",\\\"institution\\\":\\\"bssc\\\",\\\"year\\\":\\\"2012\\\"}],\\\"medical_history\\\":null,\\\"kit_details\\\":[{\\\"item\\\":\\\"Tshirt\\\",\\\"size\\\":\\\"M\\\",\\\"brand\\\":\\\"Nike\\\",\\\"notes\\\":\\\"Blue\\\"},{\\\"item\\\":\\\"Shoes\\\",\\\"size\\\":\\\"7\\\",\\\"brand\\\":\\\"Adidas\\\",\\\"notes\\\":\\\"Black\\\"}],\\\"bank_info\\\":null,\\\"languages\\\":[{\\\"name\\\":\\\"Hindi\\\",\\\"proficiency\\\":\\\"native\\\",\\\"can_read\\\":\\\"1\\\",\\\"can_write\\\":\\\"1\\\",\\\"can_speak\\\":\\\"1\\\"},{\\\"name\\\":\\\"English\\\",\\\"proficiency\\\":\\\"advanced\\\",\\\"can_read\\\":\\\"1\\\",\\\"can_write\\\":\\\"1\\\",\\\"can_speak\\\":\\\"1\\\"}],\\\"success_story\\\":\\\"Your Success Story\\\",\\\"id_proof\\\":null,\\\"achievements\\\":[{\\\"title\\\":\\\"Silver\\\",\\\"event\\\":\\\"100m Sprint\\\",\\\"position\\\":\\\"1st\\\",\\\"year\\\":\\\"2025\\\"}],\\\"academy_id\\\":1,\\\"coach_id\\\":17}\"', '\"{\\\"id\\\":14,\\\"state_admin_id\\\":null,\\\"name\\\":\\\"Sunita Devi\\\",\\\"email\\\":\\\"sunita.devi@biharsports.in\\\",\\\"email_verified_at\\\":\\\"2026-01-13T03:37:46.000000Z\\\",\\\"email_changed_at\\\":null,\\\"password_changed_at\\\":\\\"2026-01-21T09:31:24.000000Z\\\",\\\"google_id\\\":null,\\\"phone\\\":\\\"+919876543204\\\",\\\"unique_id\\\":\\\"ATH000004\\\",\\\"role\\\":\\\"athlete\\\",\\\"user_role\\\":\\\"athlete\\\",\\\"state_id\\\":\\\"10\\\",\\\"dob\\\":\\\"1997-03-17T18:30:00.000000Z\\\",\\\"father_name\\\":\\\"Ramesh Prasad Singh\\\",\\\"gender\\\":\\\"female\\\",\\\"blood_group\\\":\\\"AB+\\\",\\\"bio\\\":\\\"Long distance runner specializing in marathon events.\\\",\\\"photo\\\":\\\"uploads\\\\\\/athletes\\\\\\/photos\\\\\\/D2fxPUCseNkrKlL0Def0Dngy4TJoEhk9hWrsrcod.jpg\\\",\\\"address\\\":{\\\"street\\\":\\\"Danapur Cantonment\\\",\\\"city\\\":\\\"Danapur\\\",\\\"state\\\":\\\"Bihar\\\",\\\"pincode\\\":\\\"801503\\\",\\\"country\\\":\\\"India\\\"},\\\"documents\\\":[],\\\"aadhaar_number\\\":null,\\\"aadhaar_ref\\\":null,\\\"aadhaar_status\\\":\\\"verified\\\",\\\"aadhaar_data\\\":null,\\\"aadhaar_photo\\\":null,\\\"final_submission_status\\\":\\\"pending\\\",\\\"submitted_for_approval_at\\\":null,\\\"first_reminder_sent_at\\\":null,\\\"second_reminder_sent_at\\\":null,\\\"is_approved\\\":true,\\\"is_rejected\\\":false,\\\"approved_by\\\":null,\\\"approved_at\\\":\\\"2026-01-13T03:37:46.000000Z\\\",\\\"rejected_at\\\":null,\\\"status\\\":\\\"active\\\",\\\"is_suspended\\\":false,\\\"source\\\":\\\"manual\\\",\\\"imported_at\\\":null,\\\"created_at\\\":\\\"2026-01-13T03:37:46.000000Z\\\",\\\"updated_at\\\":\\\"2026-01-22T07:33:43.000000Z\\\",\\\"height\\\":\\\"156.00\\\",\\\"weight\\\":\\\"58.00\\\",\\\"education\\\":[{\\\"degree\\\":\\\"12th\\\",\\\"institution\\\":\\\"bssc\\\",\\\"year\\\":\\\"2012\\\"}],\\\"medical_history\\\":null,\\\"kit_details\\\":[{\\\"item\\\":\\\"Tshirt\\\",\\\"size\\\":\\\"M\\\",\\\"brand\\\":\\\"Nike\\\",\\\"notes\\\":\\\"Blue\\\"},{\\\"item\\\":\\\"Shoes\\\",\\\"size\\\":\\\"7\\\",\\\"brand\\\":\\\"Adidas\\\",\\\"notes\\\":\\\"Black\\\"}],\\\"bank_info\\\":null,\\\"languages\\\":[{\\\"name\\\":\\\"Hindi\\\",\\\"proficiency\\\":\\\"native\\\",\\\"can_read\\\":\\\"1\\\",\\\"can_write\\\":\\\"1\\\",\\\"can_speak\\\":\\\"1\\\"},{\\\"name\\\":\\\"English\\\",\\\"proficiency\\\":\\\"advanced\\\",\\\"can_read\\\":\\\"1\\\",\\\"can_write\\\":\\\"1\\\",\\\"can_speak\\\":\\\"1\\\"}],\\\"success_story\\\":\\\"Your Success Story\\\",\\\"id_proof\\\":[{\\\"type\\\":\\\"other\\\",\\\"number\\\":null,\\\"file_path\\\":\\\"uploads\\\\\\/athletes\\\\\\/id_proofs\\\\\\/SiSYEMiJjB5LEk5RQNCAwpR8qis0lTukVRiUegf9.pdf\\\"}],\\\"achievements\\\":[{\\\"title\\\":\\\"Silver\\\",\\\"event\\\":\\\"100m Sprint\\\",\\\"position\\\":\\\"1st\\\",\\\"year\\\":\\\"2025\\\"}],\\\"academy_id\\\":\\\"1\\\",\\\"coach_id\\\":\\\"17\\\"}\"', '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-22 07:33:43', '2026-01-22 07:33:43'),
(200, 1, 'login', NULL, NULL, 'Super Admin logged in successfully', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-22 07:37:08', '2026-01-22 07:37:08'),
(201, 1, 'update', 'athlete', 14, 'Updated Athlete: Sunita Devi', NULL, '\"{\\\"id\\\":14,\\\"state_admin_id\\\":null,\\\"name\\\":\\\"Sunita Devi\\\",\\\"email\\\":\\\"sunita.devi@biharsports.in\\\",\\\"email_verified_at\\\":\\\"2026-01-13T03:37:46.000000Z\\\",\\\"email_changed_at\\\":null,\\\"password\\\":\\\"$2y$12$vM\\\\\\/dbl\\\\\\/Qpd0U3RqmiXeL5.NwlrcGviKoJFPu7C5CDjJxJGbOdq45G\\\",\\\"password_changed_at\\\":\\\"2026-01-21T09:31:24.000000Z\\\",\\\"google_id\\\":null,\\\"phone\\\":\\\"+919876543204\\\",\\\"unique_id\\\":\\\"ATH000004\\\",\\\"role\\\":\\\"athlete\\\",\\\"user_role\\\":\\\"athlete\\\",\\\"state_id\\\":10,\\\"dob\\\":\\\"1997-03-17T18:30:00.000000Z\\\",\\\"father_name\\\":\\\"Ramesh Prasad Singh\\\",\\\"gender\\\":\\\"female\\\",\\\"blood_group\\\":\\\"AB+\\\",\\\"bio\\\":\\\"Long distance runner specializing in marathon events.\\\",\\\"photo\\\":\\\"uploads\\\\\\/athletes\\\\\\/photos\\\\\\/D2fxPUCseNkrKlL0Def0Dngy4TJoEhk9hWrsrcod.jpg\\\",\\\"address\\\":{\\\"street\\\":\\\"Danapur Cantonment\\\",\\\"city\\\":\\\"Danapur\\\",\\\"state\\\":\\\"Bihar\\\",\\\"pincode\\\":\\\"801503\\\",\\\"country\\\":\\\"India\\\"},\\\"documents\\\":[],\\\"aadhaar_number\\\":null,\\\"aadhaar_ref\\\":null,\\\"aadhaar_status\\\":\\\"verified\\\",\\\"aadhaar_data\\\":null,\\\"aadhaar_photo\\\":null,\\\"final_submission_status\\\":\\\"pending\\\",\\\"submitted_for_approval_at\\\":null,\\\"first_reminder_sent_at\\\":null,\\\"second_reminder_sent_at\\\":null,\\\"is_approved\\\":true,\\\"is_rejected\\\":false,\\\"approved_by\\\":null,\\\"approved_at\\\":\\\"2026-01-13T03:37:46.000000Z\\\",\\\"rejected_at\\\":null,\\\"status\\\":\\\"active\\\",\\\"is_suspended\\\":false,\\\"source\\\":\\\"manual\\\",\\\"imported_at\\\":null,\\\"remember_token\\\":null,\\\"created_at\\\":\\\"2026-01-13T03:37:46.000000Z\\\",\\\"updated_at\\\":\\\"2026-01-22T07:33:43.000000Z\\\",\\\"height\\\":\\\"156.00\\\",\\\"weight\\\":\\\"58.00\\\",\\\"education\\\":[{\\\"degree\\\":\\\"12th\\\",\\\"institution\\\":\\\"bssc\\\",\\\"year\\\":\\\"2012\\\"}],\\\"medical_history\\\":null,\\\"kit_details\\\":[{\\\"item\\\":\\\"Tshirt\\\",\\\"size\\\":\\\"M\\\",\\\"brand\\\":\\\"Nike\\\",\\\"notes\\\":\\\"Blue\\\"},{\\\"item\\\":\\\"Shoes\\\",\\\"size\\\":\\\"7\\\",\\\"brand\\\":\\\"Adidas\\\",\\\"notes\\\":\\\"Black\\\"}],\\\"bank_info\\\":null,\\\"languages\\\":[{\\\"name\\\":\\\"Hindi\\\",\\\"proficiency\\\":\\\"native\\\",\\\"can_read\\\":\\\"1\\\",\\\"can_write\\\":\\\"1\\\",\\\"can_speak\\\":\\\"1\\\"},{\\\"name\\\":\\\"English\\\",\\\"proficiency\\\":\\\"advanced\\\",\\\"can_read\\\":\\\"1\\\",\\\"can_write\\\":\\\"1\\\",\\\"can_speak\\\":\\\"1\\\"}],\\\"success_story\\\":\\\"Your Success Story\\\",\\\"id_proof\\\":[{\\\"type\\\":\\\"other\\\",\\\"number\\\":null,\\\"file_path\\\":\\\"uploads\\\\\\/athletes\\\\\\/id_proofs\\\\\\/SiSYEMiJjB5LEk5RQNCAwpR8qis0lTukVRiUegf9.pdf\\\"}],\\\"achievements\\\":[{\\\"title\\\":\\\"Silver\\\",\\\"event\\\":\\\"100m Sprint\\\",\\\"position\\\":\\\"1st\\\",\\\"year\\\":\\\"2025\\\"}],\\\"academy_id\\\":1,\\\"coach_id\\\":17}\"', '\"{\\\"id\\\":14,\\\"state_admin_id\\\":null,\\\"name\\\":\\\"Sunita Devi\\\",\\\"email\\\":\\\"sunita.devi@biharsports.in\\\",\\\"email_verified_at\\\":\\\"2026-01-13T03:37:46.000000Z\\\",\\\"email_changed_at\\\":null,\\\"password_changed_at\\\":\\\"2026-01-21T09:31:24.000000Z\\\",\\\"google_id\\\":null,\\\"phone\\\":\\\"+919876543204\\\",\\\"unique_id\\\":\\\"ATH000004\\\",\\\"role\\\":\\\"athlete\\\",\\\"user_role\\\":\\\"athlete\\\",\\\"state_id\\\":10,\\\"dob\\\":\\\"1997-03-17T18:30:00.000000Z\\\",\\\"father_name\\\":\\\"Ramesh Prasad Singh\\\",\\\"gender\\\":\\\"female\\\",\\\"blood_group\\\":\\\"AB+\\\",\\\"bio\\\":\\\"Long distance runner specializing in marathon events.\\\",\\\"photo\\\":\\\"uploads\\\\\\/athletes\\\\\\/photos\\\\\\/D2fxPUCseNkrKlL0Def0Dngy4TJoEhk9hWrsrcod.jpg\\\",\\\"address\\\":{\\\"street\\\":\\\"Danapur Cantonment\\\",\\\"city\\\":\\\"Danapur\\\",\\\"state\\\":\\\"Bihar\\\",\\\"pincode\\\":\\\"801503\\\",\\\"country\\\":\\\"India\\\"},\\\"documents\\\":[],\\\"aadhaar_number\\\":null,\\\"aadhaar_ref\\\":null,\\\"aadhaar_status\\\":\\\"verified\\\",\\\"aadhaar_data\\\":null,\\\"aadhaar_photo\\\":null,\\\"final_submission_status\\\":\\\"pending\\\",\\\"submitted_for_approval_at\\\":null,\\\"first_reminder_sent_at\\\":null,\\\"second_reminder_sent_at\\\":null,\\\"is_approved\\\":true,\\\"is_rejected\\\":false,\\\"approved_by\\\":null,\\\"approved_at\\\":\\\"2026-01-13T03:37:46.000000Z\\\",\\\"rejected_at\\\":null,\\\"status\\\":\\\"active\\\",\\\"is_suspended\\\":false,\\\"source\\\":\\\"manual\\\",\\\"imported_at\\\":null,\\\"created_at\\\":\\\"2026-01-13T03:37:46.000000Z\\\",\\\"updated_at\\\":\\\"2026-01-22T07:39:30.000000Z\\\",\\\"height\\\":\\\"156.00\\\",\\\"weight\\\":\\\"58.00\\\",\\\"education\\\":[{\\\"degree\\\":\\\"12th\\\",\\\"institution\\\":\\\"bssc\\\",\\\"year\\\":\\\"2012\\\"}],\\\"medical_history\\\":null,\\\"kit_details\\\":[{\\\"item\\\":\\\"Tshirt\\\",\\\"size\\\":\\\"M\\\",\\\"brand\\\":\\\"Nike\\\",\\\"notes\\\":\\\"Blue\\\"},{\\\"item\\\":\\\"Shoes\\\",\\\"size\\\":\\\"7\\\",\\\"brand\\\":\\\"Adidas\\\",\\\"notes\\\":\\\"Black\\\"}],\\\"bank_info\\\":null,\\\"languages\\\":[{\\\"name\\\":\\\"Hindi\\\",\\\"proficiency\\\":\\\"native\\\",\\\"can_read\\\":\\\"1\\\",\\\"can_write\\\":\\\"1\\\",\\\"can_speak\\\":\\\"1\\\"},{\\\"name\\\":\\\"English\\\",\\\"proficiency\\\":\\\"advanced\\\",\\\"can_read\\\":\\\"1\\\",\\\"can_write\\\":\\\"1\\\",\\\"can_speak\\\":\\\"1\\\"}],\\\"success_story\\\":\\\"Your Success Story\\\",\\\"id_proof\\\":[{\\\"type\\\":\\\"other\\\",\\\"number\\\":null}],\\\"achievements\\\":[{\\\"title\\\":\\\"Silver\\\",\\\"event\\\":\\\"100m Sprint\\\",\\\"position\\\":\\\"1st\\\",\\\"year\\\":\\\"2025\\\"}],\\\"academy_id\\\":1,\\\"coach_id\\\":17}\"', '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-22 07:39:30', '2026-01-22 07:39:30'),
(202, 1, 'update', 'athlete', 14, 'Updated Athlete: Sunita Devi', NULL, '\"{\\\"id\\\":14,\\\"state_admin_id\\\":null,\\\"name\\\":\\\"Sunita Devi\\\",\\\"email\\\":\\\"sunita.devi@biharsports.in\\\",\\\"email_verified_at\\\":\\\"2026-01-13T03:37:46.000000Z\\\",\\\"email_changed_at\\\":null,\\\"password\\\":\\\"$2y$12$vM\\\\\\/dbl\\\\\\/Qpd0U3RqmiXeL5.NwlrcGviKoJFPu7C5CDjJxJGbOdq45G\\\",\\\"password_changed_at\\\":\\\"2026-01-21T09:31:24.000000Z\\\",\\\"google_id\\\":null,\\\"phone\\\":\\\"+919876543204\\\",\\\"unique_id\\\":\\\"ATH000004\\\",\\\"role\\\":\\\"athlete\\\",\\\"user_role\\\":\\\"athlete\\\",\\\"state_id\\\":10,\\\"dob\\\":\\\"1997-03-17T18:30:00.000000Z\\\",\\\"father_name\\\":\\\"Ramesh Prasad Singh\\\",\\\"gender\\\":\\\"female\\\",\\\"blood_group\\\":\\\"AB+\\\",\\\"bio\\\":\\\"Long distance runner specializing in marathon events.\\\",\\\"photo\\\":\\\"uploads\\\\\\/athletes\\\\\\/photos\\\\\\/D2fxPUCseNkrKlL0Def0Dngy4TJoEhk9hWrsrcod.jpg\\\",\\\"address\\\":{\\\"street\\\":\\\"Danapur Cantonment\\\",\\\"city\\\":\\\"Danapur\\\",\\\"state\\\":\\\"Bihar\\\",\\\"pincode\\\":\\\"801503\\\",\\\"country\\\":\\\"India\\\"},\\\"documents\\\":[],\\\"aadhaar_number\\\":null,\\\"aadhaar_ref\\\":null,\\\"aadhaar_status\\\":\\\"verified\\\",\\\"aadhaar_data\\\":null,\\\"aadhaar_photo\\\":null,\\\"final_submission_status\\\":\\\"pending\\\",\\\"submitted_for_approval_at\\\":null,\\\"first_reminder_sent_at\\\":null,\\\"second_reminder_sent_at\\\":null,\\\"is_approved\\\":true,\\\"is_rejected\\\":false,\\\"approved_by\\\":null,\\\"approved_at\\\":\\\"2026-01-13T03:37:46.000000Z\\\",\\\"rejected_at\\\":null,\\\"status\\\":\\\"active\\\",\\\"is_suspended\\\":false,\\\"source\\\":\\\"manual\\\",\\\"imported_at\\\":null,\\\"remember_token\\\":null,\\\"created_at\\\":\\\"2026-01-13T03:37:46.000000Z\\\",\\\"updated_at\\\":\\\"2026-01-22T07:39:30.000000Z\\\",\\\"height\\\":\\\"156.00\\\",\\\"weight\\\":\\\"58.00\\\",\\\"education\\\":[{\\\"degree\\\":\\\"12th\\\",\\\"institution\\\":\\\"bssc\\\",\\\"year\\\":\\\"2012\\\"}],\\\"medical_history\\\":null,\\\"kit_details\\\":[{\\\"item\\\":\\\"Tshirt\\\",\\\"size\\\":\\\"M\\\",\\\"brand\\\":\\\"Nike\\\",\\\"notes\\\":\\\"Blue\\\"},{\\\"item\\\":\\\"Shoes\\\",\\\"size\\\":\\\"7\\\",\\\"brand\\\":\\\"Adidas\\\",\\\"notes\\\":\\\"Black\\\"}],\\\"bank_info\\\":null,\\\"languages\\\":[{\\\"name\\\":\\\"Hindi\\\",\\\"proficiency\\\":\\\"native\\\",\\\"can_read\\\":\\\"1\\\",\\\"can_write\\\":\\\"1\\\",\\\"can_speak\\\":\\\"1\\\"},{\\\"name\\\":\\\"English\\\",\\\"proficiency\\\":\\\"advanced\\\",\\\"can_read\\\":\\\"1\\\",\\\"can_write\\\":\\\"1\\\",\\\"can_speak\\\":\\\"1\\\"}],\\\"success_story\\\":\\\"Your Success Story\\\",\\\"id_proof\\\":[{\\\"type\\\":\\\"other\\\",\\\"number\\\":null}],\\\"achievements\\\":[{\\\"title\\\":\\\"Silver\\\",\\\"event\\\":\\\"100m Sprint\\\",\\\"position\\\":\\\"1st\\\",\\\"year\\\":\\\"2025\\\"}],\\\"academy_id\\\":1,\\\"coach_id\\\":17}\"', '\"{\\\"id\\\":14,\\\"state_admin_id\\\":null,\\\"name\\\":\\\"Sunita Devi\\\",\\\"email\\\":\\\"sunita.devi@biharsports.in\\\",\\\"email_verified_at\\\":\\\"2026-01-13T03:37:46.000000Z\\\",\\\"email_changed_at\\\":null,\\\"password_changed_at\\\":\\\"2026-01-21T09:31:24.000000Z\\\",\\\"google_id\\\":null,\\\"phone\\\":\\\"+919876543204\\\",\\\"unique_id\\\":\\\"ATH000004\\\",\\\"role\\\":\\\"athlete\\\",\\\"user_role\\\":\\\"athlete\\\",\\\"state_id\\\":\\\"10\\\",\\\"dob\\\":\\\"1997-03-17T18:30:00.000000Z\\\",\\\"father_name\\\":\\\"Ramesh Prasad Singh\\\",\\\"gender\\\":\\\"female\\\",\\\"blood_group\\\":\\\"AB+\\\",\\\"bio\\\":\\\"Long distance runner specializing in marathon events.\\\",\\\"photo\\\":\\\"uploads\\\\\\/athletes\\\\\\/photos\\\\\\/D2fxPUCseNkrKlL0Def0Dngy4TJoEhk9hWrsrcod.jpg\\\",\\\"address\\\":{\\\"street\\\":\\\"Danapur Cantonment\\\",\\\"city\\\":\\\"Danapur\\\",\\\"state\\\":\\\"Bihar\\\",\\\"pincode\\\":\\\"801503\\\",\\\"country\\\":\\\"India\\\"},\\\"documents\\\":[\\\"uploads\\\\\\/athletes\\\\\\/documents\\\\\\/ec5pmHU52v1LeOUrY8ngCN65dKdOdebSWO3fV34W.pdf\\\",\\\"uploads\\\\\\/athletes\\\\\\/documents\\\\\\/X58dQRzMHEO0yVapJfPMykpr4cbBbg3vDrwzjNx6.pdf\\\",\\\"uploads\\\\\\/athletes\\\\\\/documents\\\\\\/pe2w0NqmGmF31skS50yp8ioTt4b9bw8JmRPJBBRg.pdf\\\"],\\\"aadhaar_number\\\":null,\\\"aadhaar_ref\\\":null,\\\"aadhaar_status\\\":\\\"verified\\\",\\\"aadhaar_data\\\":null,\\\"aadhaar_photo\\\":null,\\\"final_submission_status\\\":\\\"pending\\\",\\\"submitted_for_approval_at\\\":null,\\\"first_reminder_sent_at\\\":null,\\\"second_reminder_sent_at\\\":null,\\\"is_approved\\\":true,\\\"is_rejected\\\":false,\\\"approved_by\\\":null,\\\"approved_at\\\":\\\"2026-01-13T03:37:46.000000Z\\\",\\\"rejected_at\\\":null,\\\"status\\\":\\\"active\\\",\\\"is_suspended\\\":false,\\\"source\\\":\\\"manual\\\",\\\"imported_at\\\":null,\\\"created_at\\\":\\\"2026-01-13T03:37:46.000000Z\\\",\\\"updated_at\\\":\\\"2026-01-22T07:42:16.000000Z\\\",\\\"height\\\":\\\"156.00\\\",\\\"weight\\\":\\\"58.00\\\",\\\"education\\\":[{\\\"degree\\\":\\\"12th\\\",\\\"institution\\\":\\\"bssc\\\",\\\"year\\\":\\\"2012\\\"}],\\\"medical_history\\\":null,\\\"kit_details\\\":[{\\\"item\\\":\\\"Tshirt\\\",\\\"size\\\":\\\"M\\\",\\\"brand\\\":\\\"Nike\\\",\\\"notes\\\":\\\"Blue\\\"},{\\\"item\\\":\\\"Shoes\\\",\\\"size\\\":\\\"7\\\",\\\"brand\\\":\\\"Adidas\\\",\\\"notes\\\":\\\"Black\\\"}],\\\"bank_info\\\":null,\\\"languages\\\":[{\\\"name\\\":\\\"Hindi\\\",\\\"proficiency\\\":\\\"native\\\",\\\"can_read\\\":\\\"1\\\",\\\"can_write\\\":\\\"1\\\",\\\"can_speak\\\":\\\"1\\\"},{\\\"name\\\":\\\"English\\\",\\\"proficiency\\\":\\\"advanced\\\",\\\"can_read\\\":\\\"1\\\",\\\"can_write\\\":\\\"1\\\",\\\"can_speak\\\":\\\"1\\\"}],\\\"success_story\\\":\\\"Your Success Story\\\",\\\"id_proof\\\":[{\\\"type\\\":\\\"other\\\",\\\"number\\\":null,\\\"file_path\\\":\\\"uploads\\\\\\/athletes\\\\\\/id_proofs\\\\\\/xvvxSB8mXXK4TmN4qD0URYeYRyZ6mIr2troYwyMy.pdf\\\"}],\\\"achievements\\\":[{\\\"title\\\":\\\"Silver\\\",\\\"event\\\":\\\"100m Sprint\\\",\\\"position\\\":\\\"1st\\\",\\\"year\\\":\\\"2025\\\"}],\\\"academy_id\\\":\\\"1\\\",\\\"coach_id\\\":\\\"17\\\"}\"', '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-22 07:42:16', '2026-01-22 07:42:16'),
(203, 1, 'login', NULL, NULL, 'Super Admin logged in successfully', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-22 07:46:43', '2026-01-22 07:46:43'),
(204, 1, 'update', 'athlete', 14, 'Updated Athlete: Sunita Devi', NULL, '\"{\\\"id\\\":14,\\\"state_admin_id\\\":null,\\\"name\\\":\\\"Sunita Devi\\\",\\\"email\\\":\\\"sunita.devi@biharsports.in\\\",\\\"email_verified_at\\\":\\\"2026-01-13T03:37:46.000000Z\\\",\\\"email_changed_at\\\":null,\\\"password\\\":\\\"$2y$12$vM\\\\\\/dbl\\\\\\/Qpd0U3RqmiXeL5.NwlrcGviKoJFPu7C5CDjJxJGbOdq45G\\\",\\\"password_changed_at\\\":\\\"2026-01-21T09:31:24.000000Z\\\",\\\"google_id\\\":null,\\\"phone\\\":\\\"+919876543204\\\",\\\"unique_id\\\":\\\"ATH000004\\\",\\\"role\\\":\\\"athlete\\\",\\\"user_role\\\":\\\"athlete\\\",\\\"state_id\\\":10,\\\"dob\\\":\\\"1997-03-17T18:30:00.000000Z\\\",\\\"father_name\\\":\\\"Ramesh Prasad Singh\\\",\\\"gender\\\":\\\"female\\\",\\\"blood_group\\\":\\\"AB+\\\",\\\"bio\\\":\\\"Long distance runner specializing in marathon events.\\\",\\\"photo\\\":\\\"uploads\\\\\\/athletes\\\\\\/photos\\\\\\/D2fxPUCseNkrKlL0Def0Dngy4TJoEhk9hWrsrcod.jpg\\\",\\\"address\\\":{\\\"street\\\":\\\"Danapur Cantonment\\\",\\\"city\\\":\\\"Danapur\\\",\\\"state\\\":\\\"Bihar\\\",\\\"pincode\\\":\\\"801503\\\",\\\"country\\\":\\\"India\\\"},\\\"documents\\\":[\\\"uploads\\\\\\/athletes\\\\\\/documents\\\\\\/ec5pmHU52v1LeOUrY8ngCN65dKdOdebSWO3fV34W.pdf\\\",\\\"uploads\\\\\\/athletes\\\\\\/documents\\\\\\/X58dQRzMHEO0yVapJfPMykpr4cbBbg3vDrwzjNx6.pdf\\\",\\\"uploads\\\\\\/athletes\\\\\\/documents\\\\\\/pe2w0NqmGmF31skS50yp8ioTt4b9bw8JmRPJBBRg.pdf\\\"],\\\"aadhaar_number\\\":null,\\\"aadhaar_ref\\\":null,\\\"aadhaar_status\\\":\\\"verified\\\",\\\"aadhaar_data\\\":null,\\\"aadhaar_photo\\\":null,\\\"final_submission_status\\\":\\\"pending\\\",\\\"submitted_for_approval_at\\\":null,\\\"first_reminder_sent_at\\\":null,\\\"second_reminder_sent_at\\\":null,\\\"is_approved\\\":true,\\\"is_rejected\\\":false,\\\"approved_by\\\":null,\\\"approved_at\\\":\\\"2026-01-13T03:37:46.000000Z\\\",\\\"rejected_at\\\":null,\\\"status\\\":\\\"active\\\",\\\"is_suspended\\\":false,\\\"source\\\":\\\"manual\\\",\\\"imported_at\\\":null,\\\"remember_token\\\":null,\\\"created_at\\\":\\\"2026-01-13T03:37:46.000000Z\\\",\\\"updated_at\\\":\\\"2026-01-22T07:42:16.000000Z\\\",\\\"height\\\":\\\"156.00\\\",\\\"weight\\\":\\\"58.00\\\",\\\"education\\\":[{\\\"degree\\\":\\\"12th\\\",\\\"institution\\\":\\\"bssc\\\",\\\"year\\\":\\\"2012\\\"}],\\\"medical_history\\\":null,\\\"kit_details\\\":[{\\\"item\\\":\\\"Tshirt\\\",\\\"size\\\":\\\"M\\\",\\\"brand\\\":\\\"Nike\\\",\\\"notes\\\":\\\"Blue\\\"},{\\\"item\\\":\\\"Shoes\\\",\\\"size\\\":\\\"7\\\",\\\"brand\\\":\\\"Adidas\\\",\\\"notes\\\":\\\"Black\\\"}],\\\"bank_info\\\":null,\\\"languages\\\":[{\\\"name\\\":\\\"Hindi\\\",\\\"proficiency\\\":\\\"native\\\",\\\"can_read\\\":\\\"1\\\",\\\"can_write\\\":\\\"1\\\",\\\"can_speak\\\":\\\"1\\\"},{\\\"name\\\":\\\"English\\\",\\\"proficiency\\\":\\\"advanced\\\",\\\"can_read\\\":\\\"1\\\",\\\"can_write\\\":\\\"1\\\",\\\"can_speak\\\":\\\"1\\\"}],\\\"success_story\\\":\\\"Your Success Story\\\",\\\"id_proof\\\":[{\\\"type\\\":\\\"other\\\",\\\"number\\\":null,\\\"file_path\\\":\\\"uploads\\\\\\/athletes\\\\\\/id_proofs\\\\\\/xvvxSB8mXXK4TmN4qD0URYeYRyZ6mIr2troYwyMy.pdf\\\"}],\\\"achievements\\\":[{\\\"title\\\":\\\"Silver\\\",\\\"event\\\":\\\"100m Sprint\\\",\\\"position\\\":\\\"1st\\\",\\\"year\\\":\\\"2025\\\"}],\\\"academy_id\\\":1,\\\"coach_id\\\":17}\"', '\"{\\\"id\\\":14,\\\"state_admin_id\\\":null,\\\"name\\\":\\\"Sunita Devi\\\",\\\"email\\\":\\\"sunita.devi@biharsports.in\\\",\\\"email_verified_at\\\":\\\"2026-01-13T03:37:46.000000Z\\\",\\\"email_changed_at\\\":null,\\\"password_changed_at\\\":\\\"2026-01-21T09:31:24.000000Z\\\",\\\"google_id\\\":null,\\\"phone\\\":\\\"+919876543204\\\",\\\"unique_id\\\":\\\"ATH000004\\\",\\\"role\\\":\\\"athlete\\\",\\\"user_role\\\":\\\"athlete\\\",\\\"state_id\\\":\\\"10\\\",\\\"dob\\\":\\\"1997-03-17T18:30:00.000000Z\\\",\\\"father_name\\\":\\\"Ramesh Prasad Singh\\\",\\\"gender\\\":\\\"female\\\",\\\"blood_group\\\":\\\"AB+\\\",\\\"bio\\\":\\\"Long distance runner specializing in marathon events.\\\",\\\"photo\\\":\\\"uploads\\\\\\/athletes\\\\\\/photos\\\\\\/D2fxPUCseNkrKlL0Def0Dngy4TJoEhk9hWrsrcod.jpg\\\",\\\"address\\\":{\\\"street\\\":\\\"Danapur Cantonment\\\",\\\"city\\\":\\\"Danapur\\\",\\\"state\\\":\\\"Bihar\\\",\\\"pincode\\\":\\\"801503\\\",\\\"country\\\":\\\"India\\\"},\\\"documents\\\":[\\\"uploads\\\\\\/athletes\\\\\\/documents\\\\\\/ec5pmHU52v1LeOUrY8ngCN65dKdOdebSWO3fV34W.pdf\\\",\\\"uploads\\\\\\/athletes\\\\\\/documents\\\\\\/X58dQRzMHEO0yVapJfPMykpr4cbBbg3vDrwzjNx6.pdf\\\",\\\"uploads\\\\\\/athletes\\\\\\/documents\\\\\\/pe2w0NqmGmF31skS50yp8ioTt4b9bw8JmRPJBBRg.pdf\\\"],\\\"aadhaar_number\\\":null,\\\"aadhaar_ref\\\":null,\\\"aadhaar_status\\\":\\\"verified\\\",\\\"aadhaar_data\\\":null,\\\"aadhaar_photo\\\":null,\\\"final_submission_status\\\":\\\"pending\\\",\\\"submitted_for_approval_at\\\":null,\\\"first_reminder_sent_at\\\":null,\\\"second_reminder_sent_at\\\":null,\\\"is_approved\\\":true,\\\"is_rejected\\\":false,\\\"approved_by\\\":null,\\\"approved_at\\\":\\\"2026-01-13T03:37:46.000000Z\\\",\\\"rejected_at\\\":null,\\\"status\\\":\\\"active\\\",\\\"is_suspended\\\":false,\\\"source\\\":\\\"manual\\\",\\\"imported_at\\\":null,\\\"created_at\\\":\\\"2026-01-13T03:37:46.000000Z\\\",\\\"updated_at\\\":\\\"2026-01-22T07:51:59.000000Z\\\",\\\"height\\\":\\\"156.00\\\",\\\"weight\\\":\\\"58.00\\\",\\\"education\\\":[{\\\"degree\\\":\\\"12th\\\",\\\"institution\\\":\\\"bssc\\\",\\\"year\\\":\\\"2012\\\"}],\\\"medical_history\\\":null,\\\"kit_details\\\":[{\\\"item\\\":\\\"Tshirt\\\",\\\"size\\\":\\\"M\\\",\\\"brand\\\":\\\"Nike\\\",\\\"notes\\\":\\\"Blue\\\"},{\\\"item\\\":\\\"Shoes\\\",\\\"size\\\":\\\"7\\\",\\\"brand\\\":\\\"Adidas\\\",\\\"notes\\\":\\\"Black\\\"}],\\\"bank_info\\\":null,\\\"languages\\\":[{\\\"name\\\":\\\"Hindi\\\",\\\"proficiency\\\":\\\"native\\\",\\\"can_read\\\":\\\"1\\\",\\\"can_write\\\":\\\"1\\\",\\\"can_speak\\\":\\\"1\\\"},{\\\"name\\\":\\\"English\\\",\\\"proficiency\\\":\\\"advanced\\\",\\\"can_read\\\":\\\"1\\\",\\\"can_write\\\":\\\"1\\\",\\\"can_speak\\\":\\\"1\\\"}],\\\"success_story\\\":\\\"Your Success Story\\\",\\\"id_proof\\\":[{\\\"type\\\":\\\"other\\\",\\\"number\\\":null,\\\"file_path\\\":\\\"uploads\\\\\\/athletes\\\\\\/id_proofs\\\\\\/xvvxSB8mXXK4TmN4qD0URYeYRyZ6mIr2troYwyMy.pdf\\\"}],\\\"achievements\\\":[{\\\"title\\\":\\\"Silver\\\",\\\"event\\\":\\\"100m Sprint\\\",\\\"position\\\":\\\"1st\\\",\\\"year\\\":\\\"2024\\\"}],\\\"academy_id\\\":\\\"1\\\",\\\"coach_id\\\":\\\"17\\\"}\"', '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-22 07:51:59', '2026-01-22 07:51:59'),
(205, 1, 'login', NULL, NULL, 'Super Admin logged in successfully', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-22 08:02:20', '2026-01-22 08:02:20'),
(206, 1, 'download_template', 'athletes', NULL, 'Downloaded athletes import template', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-22 08:23:37', '2026-01-22 08:23:37'),
(207, 1, 'export', 'athletes', NULL, 'Export athletes - 7 records - File: all-athletes-2026-01-22.xlsx', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-22 08:24:43', '2026-01-22 08:24:43'),
(208, 1, 'login', NULL, NULL, 'Super Admin logged in successfully', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-22 10:43:40', '2026-01-22 10:43:40'),
(209, 1, 'login', NULL, NULL, 'Super Admin logged in successfully', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-22 11:03:25', '2026-01-22 11:03:25'),
(210, 1, 'login', NULL, NULL, 'Super Admin logged in successfully', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-22 11:31:30', '2026-01-22 11:31:30'),
(211, 1, 'login', NULL, NULL, 'Super Admin logged in successfully', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-22 12:25:41', '2026-01-22 12:25:41'),
(212, 1, 'suspend', 'athlete', 13, 'Athlete suspended: Amit Kumar Yadav', 'hh', NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-23 05:28:09', '2026-01-23 05:28:09'),
(213, 1, 'unsuspend', 'athlete', 13, 'Athlete unsuspended: Amit Kumar Yadav', 'jk', NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-23 05:28:30', '2026-01-23 05:28:30'),
(214, 1, 'login', NULL, NULL, 'Super Admin logged in successfully', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-23 05:39:17', '2026-01-23 05:39:17'),
(215, 1, 'login', NULL, NULL, 'Super Admin logged in successfully', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-23 07:44:18', '2026-01-23 07:44:18'),
(216, 1, 'login', NULL, NULL, 'Super Admin logged in successfully', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-23 11:47:22', '2026-01-23 11:47:22'),
(217, 1, 'login', NULL, NULL, 'Super Admin logged in successfully', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-24 05:36:30', '2026-01-24 05:36:30'),
(218, 1, 'login', NULL, NULL, 'Super Admin logged in successfully', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-24 05:42:56', '2026-01-24 05:42:56'),
(219, 1, 'login', NULL, NULL, 'Super Admin logged in successfully', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-24 07:56:11', '2026-01-24 07:56:11'),
(220, 1, 'login', NULL, NULL, 'Super Admin logged in successfully', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-24 08:01:27', '2026-01-24 08:01:27'),
(221, 1, 'approve', 'athlete', 24, 'Approved Athlete: Sandeep Kumar Goswami', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-24 08:01:50', '2026-01-24 08:01:50'),
(222, 1, 'login', NULL, NULL, 'Super Admin logged in successfully', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-24 11:38:00', '2026-01-24 11:38:00'),
(223, 1, 'login', NULL, NULL, 'Super Admin logged in successfully', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-24 12:04:44', '2026-01-24 12:04:44'),
(224, 1, 'delete', 'athlete', 25, 'Deleted Athlete: sandeep (mesandeepk030696@gmail.com)', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-24 12:05:13', '2026-01-24 12:05:13'),
(225, 1, 'login', NULL, NULL, 'Super Admin logged in successfully', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-24 12:36:30', '2026-01-24 12:36:30'),
(226, 1, 'login', NULL, NULL, 'Super Admin logged in successfully', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-01-27 04:40:37', '2026-01-27 04:40:37'),
(227, 1, 'login', NULL, NULL, 'Super Admin logged in successfully', NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', '2026-02-07 07:27:04', '2026-02-07 07:27:04');

-- --------------------------------------------------------

--
-- Table structure for table `system_activity_logs`
--

CREATE TABLE `system_activity_logs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_type` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `user_name` varchar(255) NOT NULL,
  `action` varchar(255) NOT NULL,
  `target_entity` varchar(255) DEFAULT NULL,
  `target_id` bigint(20) UNSIGNED DEFAULT NULL,
  `description` text DEFAULT NULL,
  `ip_address` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `system_activity_logs`
--

INSERT INTO `system_activity_logs` (`id`, `user_type`, `user_id`, `user_name`, `action`, `target_entity`, `target_id`, `description`, `ip_address`, `created_at`, `updated_at`) VALUES
(1, 'super_admin', 1, 'Super Administrator', 'login', NULL, NULL, 'Super Admin logged in successfully', '127.0.0.1', '2025-12-07 12:55:40', '2025-12-07 12:55:40'),
(2, 'super_admin', 1, 'Super Administrator', 'login', NULL, NULL, 'Super Admin logged in successfully', '127.0.0.1', '2025-12-07 13:38:59', '2025-12-07 13:38:59'),
(3, 'super_admin', 1, 'Super Administrator', 'login', NULL, NULL, 'Super Admin logged in successfully', '127.0.0.1', '2025-12-07 13:47:25', '2025-12-07 13:47:25'),
(4, 'super_admin', 1, 'Super Administrator', 'login', NULL, NULL, 'Super Admin logged in successfully', '127.0.0.1', '2025-12-07 22:48:03', '2025-12-07 22:48:03'),
(5, 'super_admin', 1, 'Super Administrator', 'login', NULL, NULL, 'Super Admin logged in successfully', '127.0.0.1', '2025-12-08 00:44:55', '2025-12-08 00:44:55'),
(6, 'super_admin', 1, 'Super Administrator', 'delete', 'athlete', 1, 'Deleted Athlete: hello patna (hellopatna2015@gmail.com)', '127.0.0.1', '2025-12-08 00:50:02', '2025-12-08 00:50:02'),
(7, 'athlete', 2, 'Sandeep Kumar Goswami', 'verify_kyc', 'athlete', 2, 'Completed KYC verification', '127.0.0.1', '2025-12-08 01:15:44', '2025-12-08 01:15:44'),
(8, 'athlete', 2, 'Sandeep Kumar Goswami', 'save_state_documents', 'athlete', 2, 'Saved state selection and documents', '127.0.0.1', '2025-12-08 01:20:19', '2025-12-08 01:20:19'),
(9, 'athlete', 2, 'Sandeep Kumar Goswami', 'submit_for_approval', 'athlete', 2, 'Submitted registration for admin approval', '127.0.0.1', '2025-12-08 01:20:36', '2025-12-08 01:20:36'),
(10, 'super_admin', 1, 'Super Administrator', 'approve', 'athlete', 2, 'Approved Athlete: Sandeep Kumar Goswami', '127.0.0.1', '2025-12-08 01:22:30', '2025-12-08 01:22:30'),
(11, 'athlete', 2, 'Sandeep Kumar Goswami', 'logout', NULL, NULL, 'Athlete logged out successfully', '127.0.0.1', '2025-12-08 01:26:09', '2025-12-08 01:26:09'),
(12, 'super_admin', 1, 'Super Administrator', 'create', 'state_admin', 1, 'Created Federation Admin: All India Chess Federation for 1', '127.0.0.1', '2025-12-08 12:20:37', '2025-12-08 12:20:37'),
(13, 'super_admin', 1, 'Super Administrator', 'create', 'state_admin', 2, 'Created Federation Admin: All India Football Federation for 2', '127.0.0.1', '2025-12-08 12:33:57', '2025-12-08 12:33:57'),
(14, 'state_admin', 1, 'All India Chess Federation', 'login', NULL, NULL, 'Federation Admin logged in successfully', '127.0.0.1', '2025-12-08 12:41:32', '2025-12-08 12:41:32'),
(15, 'super_admin', 1, 'Super Administrator', 'login', NULL, NULL, 'Super Admin logged in successfully', '127.0.0.1', '2025-12-08 22:13:25', '2025-12-08 22:13:25'),
(16, 'state_admin', 1, 'All India Chess Federation', 'login', NULL, NULL, 'Federation Admin logged in successfully', '127.0.0.1', '2025-12-08 22:14:35', '2025-12-08 22:14:35'),
(17, 'super_admin', 1, 'Super Administrator', 'login', NULL, NULL, 'Super Admin logged in successfully', '127.0.0.1', '2025-12-08 22:58:34', '2025-12-08 22:58:34'),
(18, 'super_admin', 1, 'Super Administrator', 'update_role', 'athlete', 2, 'Changed user role from athlete to coach for: Sandeep Kumar Goswami', '127.0.0.1', '2025-12-09 08:19:48', '2025-12-09 08:19:48'),
(19, 'super_admin', 1, 'Super Administrator', 'update_role', 'athlete', 2, 'Changed user role from coach to coach for: Sandeep Kumar Goswami', '127.0.0.1', '2025-12-09 08:55:23', '2025-12-09 08:55:23'),
(20, 'super_admin', 1, 'Super Administrator', 'update_role', 'athlete', 2, 'Changed user role from coach to scientist for: Sandeep Kumar Goswami', '127.0.0.1', '2025-12-09 08:55:38', '2025-12-09 08:55:38'),
(21, 'state_admin', 1, 'All India Chess Federation', 'login', NULL, NULL, 'Federation Admin logged in successfully', '127.0.0.1', '2025-12-09 22:39:20', '2025-12-09 22:39:20'),
(22, 'super_admin', 1, 'Super Administrator', 'login', NULL, NULL, 'Super Admin logged in successfully', '127.0.0.1', '2025-12-09 23:10:08', '2025-12-09 23:10:08'),
(23, 'super_admin', 1, 'Super Administrator', 'login', NULL, NULL, 'Super Admin logged in successfully', '127.0.0.1', '2025-12-10 12:33:07', '2025-12-10 12:33:07'),
(24, 'state_admin', 1, 'All India Chess Federation', 'login', NULL, NULL, 'Federation Admin logged in successfully', '127.0.0.1', '2025-12-10 12:33:37', '2025-12-10 12:33:37'),
(25, 'super_admin', 1, 'Super Administrator', 'login', NULL, NULL, 'Super Admin logged in successfully', '127.0.0.1', '2025-12-10 15:03:00', '2025-12-10 15:03:00'),
(26, 'state_admin', 1, 'All India Chess Federation', 'login', NULL, NULL, 'Federation Admin logged in successfully', '127.0.0.1', '2025-12-10 22:55:29', '2025-12-10 22:55:29'),
(27, 'state_admin', 1, 'All India Chess Federation', 'login', NULL, NULL, 'Federation Admin logged in successfully', '127.0.0.1', '2025-12-11 22:40:53', '2025-12-11 22:40:53'),
(28, 'state_admin', 1, 'All India Chess Federation', 'login', NULL, NULL, 'Federation Admin logged in successfully', '127.0.0.1', '2025-12-12 02:47:16', '2025-12-12 02:47:16'),
(29, 'athlete', 2, 'Sandeep Kumar Goswami', 'login', NULL, NULL, 'Athlete logged in successfully', '127.0.0.1', '2025-12-12 05:18:01', '2025-12-12 05:18:01'),
(30, 'athlete', 2, 'Sandeep Kumar Goswami', 'logout', NULL, NULL, 'Athlete logged out successfully', '127.0.0.1', '2025-12-12 05:18:10', '2025-12-12 05:18:10'),
(31, 'super_admin', 1, 'Super Administrator', 'login', NULL, NULL, 'Super Admin logged in successfully', '127.0.0.1', '2025-12-12 05:18:27', '2025-12-12 05:18:27'),
(32, 'super_admin', 1, 'Super Administrator', 'login', NULL, NULL, 'Super Admin logged in successfully', '127.0.0.1', '2025-12-12 05:21:33', '2025-12-12 05:21:33'),
(33, 'state_admin', 1, 'All India Chess Federation', 'login', NULL, NULL, 'Federation Admin logged in successfully', '127.0.0.1', '2025-12-12 05:22:08', '2025-12-12 05:22:08'),
(34, 'state_admin', 1, 'All India Chess Federation', 'login', NULL, NULL, 'Federation Admin logged in successfully', '127.0.0.1', '2025-12-12 06:39:31', '2025-12-12 06:39:31'),
(35, 'state_admin', 1, 'All India Chess Federation', 'login', NULL, NULL, 'Federation Admin logged in successfully', '127.0.0.1', '2025-12-12 07:42:59', '2025-12-12 07:42:59'),
(36, 'state_admin', 1, 'All India Chess Federation', 'login', NULL, NULL, 'Federation Admin logged in successfully', '127.0.0.1', '2025-12-12 22:07:43', '2025-12-12 22:07:43'),
(37, 'state_admin', 1, 'All India Chess Federation', 'login', NULL, NULL, 'Federation Admin logged in successfully', '127.0.0.1', '2025-12-12 22:08:46', '2025-12-12 22:08:46'),
(38, 'super_admin', 1, 'Super Administrator', 'login', NULL, NULL, 'Super Admin logged in successfully', '127.0.0.1', '2025-12-13 02:23:32', '2025-12-13 02:23:32'),
(39, 'state_admin', 1, 'All India Chess Federation', 'login', NULL, NULL, 'Federation Admin logged in successfully', '127.0.0.1', '2025-12-13 02:43:25', '2025-12-13 02:43:25'),
(40, 'state_admin', 1, 'All India Chess Federation', 'login', NULL, NULL, 'Federation Admin logged in successfully', '127.0.0.1', '2025-12-13 03:40:09', '2025-12-13 03:40:09'),
(41, 'state_admin', 1, 'All India Chess Federation', 'login', NULL, NULL, 'Federation Admin logged in successfully', '127.0.0.1', '2025-12-13 04:02:38', '2025-12-13 04:02:38'),
(42, 'state_admin', 1, 'All India Chess Federation', 'login', NULL, NULL, 'Federation Admin logged in successfully', '127.0.0.1', '2025-12-13 04:43:23', '2025-12-13 04:43:23'),
(43, 'state_admin', 1, 'All India Chess Federation', 'login', NULL, NULL, 'Federation Admin logged in successfully', '127.0.0.1', '2025-12-13 09:46:01', '2025-12-13 09:46:01'),
(44, 'state_admin', 1, 'All India Chess Federation', 'login', NULL, NULL, 'Federation Admin logged in successfully', '127.0.0.1', '2025-12-13 10:40:47', '2025-12-13 10:40:47'),
(45, 'state_admin', 1, 'All India Chess Federation', 'login', NULL, NULL, 'Federation Admin logged in successfully', '127.0.0.1', '2025-12-13 11:24:30', '2025-12-13 11:24:30'),
(46, 'state_admin', 1, 'All India Chess Federation', 'login', NULL, NULL, 'Federation Admin logged in successfully', '127.0.0.1', '2025-12-13 11:51:42', '2025-12-13 11:51:42'),
(47, 'state_admin', 1, 'All India Chess Federation', 'login', NULL, NULL, 'Federation Admin logged in successfully', '127.0.0.1', '2025-12-13 11:53:36', '2025-12-13 11:53:36'),
(48, 'state_admin', 1, 'All India Chess Federation', 'login', NULL, NULL, 'Federation Admin logged in successfully', '127.0.0.1', '2025-12-13 12:02:47', '2025-12-13 12:02:47'),
(49, 'state_admin', 1, 'All India Chess Federation', 'login', NULL, NULL, 'Federation Admin logged in successfully', '127.0.0.1', '2025-12-13 12:06:20', '2025-12-13 12:06:20'),
(50, 'state_admin', 1, 'All India Chess Federation', 'login', NULL, NULL, 'Federation Admin logged in successfully', '127.0.0.1', '2025-12-13 12:11:31', '2025-12-13 12:11:31'),
(51, 'state_admin', 1, 'All India Chess Federation', 'login', NULL, NULL, 'Federation Admin logged in successfully', '127.0.0.1', '2025-12-13 12:23:37', '2025-12-13 12:23:37'),
(52, 'state_admin', 1, 'All India Chess Federation', 'login', NULL, NULL, 'Federation Admin logged in successfully', '127.0.0.1', '2025-12-13 12:31:23', '2025-12-13 12:31:23'),
(53, 'state_admin', 1, 'All India Chess Federation', 'login', NULL, NULL, 'Federation Admin logged in successfully', '127.0.0.1', '2025-12-14 04:31:31', '2025-12-14 04:31:31'),
(54, 'state_admin', 1, 'All India Chess Federation', 'login', NULL, NULL, 'Federation Admin logged in successfully', '127.0.0.1', '2025-12-14 04:34:59', '2025-12-14 04:34:59'),
(55, 'state_admin', 1, 'All India Chess Federation', 'login', NULL, NULL, 'Federation Admin logged in successfully', '127.0.0.1', '2025-12-14 05:05:04', '2025-12-14 05:05:04'),
(56, 'state_admin', 1, 'All India Chess Federation', 'login', NULL, NULL, 'Federation Admin logged in successfully', '127.0.0.1', '2025-12-14 05:23:44', '2025-12-14 05:23:44'),
(57, 'state_admin', 1, 'All India Chess Federation', 'login', NULL, NULL, 'Federation Admin logged in successfully', '127.0.0.1', '2025-12-14 05:29:40', '2025-12-14 05:29:40'),
(58, 'state_admin', 1, 'All India Chess Federation', 'login', NULL, NULL, 'Federation Admin logged in successfully', '127.0.0.1', '2025-12-14 05:38:17', '2025-12-14 05:38:17'),
(59, 'state_admin', 1, 'All India Chess Federation', 'login', NULL, NULL, 'Federation Admin logged in successfully', '127.0.0.1', '2025-12-14 23:18:37', '2025-12-14 23:18:37'),
(60, 'super_admin', 1, 'Super Administrator', 'login', NULL, NULL, 'Super Admin logged in successfully', '127.0.0.1', '2025-12-14 23:33:44', '2025-12-14 23:33:44'),
(61, 'super_admin', 1, 'Super Administrator', 'update_role', 'athlete', 2, 'Changed user role from athlete to coach for: Sandeep Kumar Goswami', '127.0.0.1', '2025-12-14 23:38:55', '2025-12-14 23:38:55'),
(62, 'super_admin', 1, 'Super Administrator', 'update_role', 'athlete', 2, 'Changed user role from coach to coach for: Sandeep Kumar Goswami', '127.0.0.1', '2025-12-14 23:45:39', '2025-12-14 23:45:39'),
(63, 'super_admin', 1, 'Super Administrator', 'update_role', 'athlete', 2, 'Changed user role from coach to scientist for: Sandeep Kumar Goswami', '127.0.0.1', '2025-12-14 23:45:46', '2025-12-14 23:45:46'),
(64, 'super_admin', 1, 'Super Administrator', 'update_role', 'athlete', 2, 'Changed user role from scientist to scientist for: Sandeep Kumar Goswami', '127.0.0.1', '2025-12-14 23:46:08', '2025-12-14 23:46:08'),
(65, 'super_admin', 1, 'Super Administrator', 'update_role', 'athlete', 2, 'Changed user role from scientist to scientist for: Sandeep Kumar Goswami', '127.0.0.1', '2025-12-14 23:46:17', '2025-12-14 23:46:17'),
(66, 'super_admin', 1, 'Super Administrator', 'update_role', 'athlete', 2, 'Changed user role from manager to coach for: Sandeep Kumar Goswami', '127.0.0.1', '2025-12-14 23:55:03', '2025-12-14 23:55:03'),
(67, 'super_admin', 1, 'Super Administrator', 'update_role', 'athlete', 2, 'Changed user role from coach to scientist for: Sandeep Kumar Goswami', '127.0.0.1', '2025-12-14 23:55:15', '2025-12-14 23:55:15'),
(68, 'super_admin', 1, 'Super Administrator', 'update_role', 'athlete', 2, 'Changed user role from scientist to athlete for: Sandeep Kumar Goswami', '127.0.0.1', '2025-12-14 23:58:56', '2025-12-14 23:58:56'),
(69, 'super_admin', 1, 'Super Administrator', 'update_role', 'athlete', 2, 'Changed user role from athlete to manager for: Sandeep Kumar Goswami', '127.0.0.1', '2025-12-14 23:59:05', '2025-12-14 23:59:05'),
(70, 'super_admin', 1, 'Super Administrator', 'update_role', 'athlete', 2, 'Changed user role from manager to coach for: Sandeep Kumar Goswami', '127.0.0.1', '2025-12-15 00:04:18', '2025-12-15 00:04:18'),
(71, 'state_admin', 1, 'All India Chess Federation', 'login', NULL, NULL, 'Federation Admin logged in successfully', '127.0.0.1', '2025-12-15 00:06:46', '2025-12-15 00:06:46'),
(72, 'super_admin', 1, 'Super Administrator', 'update_role', 'athlete', 2, 'Changed user role from coach to athlete for: Sandeep Kumar Goswami', '127.0.0.1', '2025-12-15 00:11:44', '2025-12-15 00:11:44'),
(73, 'state_admin', 1, 'All India Chess Federation', 'login', NULL, NULL, 'Federation Admin logged in successfully', '127.0.0.1', '2025-12-15 00:23:46', '2025-12-15 00:23:46'),
(74, 'state_admin', 1, 'All India Chess Federation', 'login', NULL, NULL, 'Federation Admin logged in successfully', '127.0.0.1', '2025-12-15 00:25:39', '2025-12-15 00:25:39'),
(75, 'state_admin', 1, 'All India Chess Federation', 'login', NULL, NULL, 'Federation Admin logged in successfully', '127.0.0.1', '2025-12-15 00:33:35', '2025-12-15 00:33:35'),
(76, 'state_admin', 1, 'All India Chess Federation', 'login', NULL, NULL, 'Federation Admin logged in successfully', '127.0.0.1', '2025-12-15 00:59:28', '2025-12-15 00:59:28'),
(77, 'state_admin', 1, 'All India Chess Federation', 'login', NULL, NULL, 'Federation Admin logged in successfully', '127.0.0.1', '2025-12-15 01:03:35', '2025-12-15 01:03:35'),
(78, 'state_admin', 1, 'All India Chess Federation', 'login', NULL, NULL, 'Federation Admin logged in successfully', '127.0.0.1', '2025-12-15 01:14:12', '2025-12-15 01:14:12'),
(79, 'state_admin', 1, 'All India Chess Federation', 'login', NULL, NULL, 'Federation Admin logged in successfully', '127.0.0.1', '2025-12-15 01:57:54', '2025-12-15 01:57:54'),
(80, 'super_admin', 1, 'Super Administrator', 'login', NULL, NULL, 'Super Admin logged in successfully', '127.0.0.1', '2025-12-16 00:42:57', '2025-12-16 00:42:57'),
(81, 'super_admin', 1, 'Super Administrator', 'update_role', 'athlete', 5, 'Changed user role from athlete to coach for: Priya Sharma', '127.0.0.1', '2025-12-16 00:43:19', '2025-12-16 00:43:19'),
(82, 'super_admin', 1, 'Super Administrator', 'update_role', 'athlete', 6, 'Changed user role from athlete to coach for: Amit Kumar Yadav', '127.0.0.1', '2025-12-16 00:43:23', '2025-12-16 00:43:23'),
(83, 'super_admin', 1, 'Super Administrator', 'update_role', 'athlete', 7, 'Changed user role from athlete to manager for: Sunita Devi', '127.0.0.1', '2025-12-16 00:43:29', '2025-12-16 00:43:29'),
(84, 'state_admin', 1, 'All India Chess Federation', 'login', NULL, NULL, 'Federation Admin logged in successfully', '127.0.0.1', '2025-12-16 00:46:25', '2025-12-16 00:46:25'),
(85, 'state_admin', 1, 'All India Chess Federation', 'login', NULL, NULL, 'Federation Admin logged in successfully', '127.0.0.1', '2025-12-16 05:35:24', '2025-12-16 05:35:24'),
(86, 'state_admin', 1, 'All India Chess Federation', 'login', NULL, NULL, 'Federation Admin logged in successfully', '127.0.0.1', '2025-12-17 00:07:06', '2025-12-17 00:07:06'),
(87, 'state_admin', 1, 'All India Chess Federation', 'login', NULL, NULL, 'Federation Admin logged in successfully', '127.0.0.1', '2025-12-17 01:05:40', '2025-12-17 01:05:40'),
(88, 'state_admin', 1, 'All India Chess Federation', 'login', NULL, NULL, 'Federation Admin logged in successfully', '127.0.0.1', '2025-12-17 01:47:20', '2025-12-17 01:47:20'),
(89, 'state_admin', 1, 'All India Chess Federation', 'login', NULL, NULL, 'Federation Admin logged in successfully', '127.0.0.1', '2025-12-17 03:49:34', '2025-12-17 03:49:34'),
(90, 'state_admin', 1, 'All India Chess Federation', 'login', NULL, NULL, 'Federation Admin logged in successfully', '127.0.0.1', '2025-12-18 22:46:54', '2025-12-18 22:46:54'),
(91, 'state_admin', 1, 'All India Chess Federation', 'login', NULL, NULL, 'Federation Admin logged in successfully', '127.0.0.1', '2025-12-19 02:04:37', '2025-12-19 02:04:37'),
(92, 'state_admin', 1, 'All India Chess Federation', 'login', NULL, NULL, 'Federation Admin logged in successfully', '127.0.0.1', '2025-12-19 05:52:47', '2025-12-19 05:52:47'),
(93, 'state_admin', 1, 'All India Chess Federation', 'login', NULL, NULL, 'Federation Admin logged in successfully', '127.0.0.1', '2025-12-19 05:56:44', '2025-12-19 05:56:44'),
(94, 'state_admin', 1, 'All India Chess Federation', 'login', NULL, NULL, 'Federation Admin logged in successfully', '127.0.0.1', '2025-12-19 06:22:44', '2025-12-19 06:22:44'),
(95, 'state_admin', 1, 'All India Chess Federation', 'login', NULL, NULL, 'Federation Admin logged in successfully', '127.0.0.1', '2025-12-19 06:37:43', '2025-12-19 06:37:43'),
(96, 'state_admin', 1, 'All India Chess Federation', 'login', NULL, NULL, 'Federation Admin logged in successfully', '127.0.0.1', '2025-12-19 06:54:14', '2025-12-19 06:54:14'),
(97, 'super_admin', 1, 'Super Administrator', 'login', NULL, NULL, 'Super Admin logged in successfully', '127.0.0.1', '2025-12-22 22:52:35', '2025-12-22 22:52:35'),
(98, 'athlete', 9, 'Sandeep Kumar Goswami', 'verify_kyc', 'athlete', 9, 'Completed KYC verification', '127.0.0.1', '2025-12-23 00:05:26', '2025-12-23 00:05:26'),
(99, 'athlete', 9, 'Sandeep Kumar Goswami', 'save_state_documents', 'athlete', 9, 'Saved state selection and documents', '127.0.0.1', '2025-12-23 00:05:56', '2025-12-23 00:05:56'),
(100, 'athlete', 9, 'Sandeep Kumar Goswami', 'submit_for_approval', 'athlete', 9, 'Submitted registration for admin approval', '127.0.0.1', '2025-12-23 00:06:06', '2025-12-23 00:06:06'),
(101, 'athlete', 9, 'Sandeep Kumar Goswami', 'send_first_reminder', 'athlete', 9, 'Sent first approval reminder', '127.0.0.1', '2025-12-23 00:16:09', '2025-12-23 00:16:09'),
(102, 'athlete', 10, 'Sandeep Kumar Goswami', 'verify_kyc', 'athlete', 10, 'Completed KYC verification', '127.0.0.1', '2025-12-23 00:18:27', '2025-12-23 00:18:27'),
(103, 'super_admin', 1, 'Super Administrator', 'login', NULL, NULL, 'Super Admin logged in successfully', '127.0.0.1', '2025-12-31 04:46:11', '2025-12-31 04:46:11'),
(104, 'state_admin', 1, 'All India Chess Federation', 'login', NULL, NULL, 'Federation Admin logged in successfully', '127.0.0.1', '2025-12-31 04:47:40', '2025-12-31 04:47:40'),
(105, 'super_admin', 1, 'Super Administrator', 'login', NULL, NULL, 'Super Admin logged in successfully', '127.0.0.1', '2025-12-31 04:51:15', '2025-12-31 04:51:15'),
(106, 'state_admin', 1, 'All India Chess Federation', 'login', NULL, NULL, 'Federation Admin logged in successfully', '127.0.0.1', '2025-12-31 04:53:36', '2025-12-31 04:53:36'),
(107, 'super_admin', 1, 'Super Administrator', 'login', NULL, NULL, 'Super Admin logged in successfully', '127.0.0.1', '2026-01-10 03:31:12', '2026-01-10 03:31:12'),
(108, 'super_admin', 1, 'Super Administrator', 'login', NULL, NULL, 'Super Admin logged in successfully', '127.0.0.1', '2026-01-11 23:04:34', '2026-01-11 23:04:34'),
(109, 'super_admin', 1, 'Super Administrator', 'login', NULL, NULL, 'Super Admin logged in successfully', '127.0.0.1', '2026-01-13 00:35:48', '2026-01-13 00:35:48'),
(110, 'super_admin', 1, 'Super Administrator', 'approve', 'athlete', 10, 'Approved Athlete: Sandeep Kumar Goswami', '127.0.0.1', '2026-01-13 00:37:04', '2026-01-13 00:37:04'),
(111, 'super_admin', 1, 'Super Administrator', 'login', NULL, NULL, 'Super Admin logged in successfully', '127.0.0.1', '2026-01-13 00:42:17', '2026-01-13 00:42:17'),
(112, 'super_admin', 1, 'Super Administrator', 'update', 'athlete', 10, 'Updated Athlete: Sandeep Kumar Goswami', '127.0.0.1', '2026-01-13 00:43:18', '2026-01-13 00:43:18'),
(113, 'athlete', 10, 'Sandeep Kumar Goswami', 'login', NULL, NULL, 'Athlete logged in successfully', '127.0.0.1', '2026-01-13 00:43:31', '2026-01-13 00:43:31'),
(114, 'athlete', 10, 'Sandeep Kumar Goswami', 'logout', NULL, NULL, 'Athlete logged out successfully', '127.0.0.1', '2026-01-13 03:38:45', '2026-01-13 03:38:45'),
(115, 'super_admin', 1, 'Super Administrator', 'login', NULL, NULL, 'Super Admin logged in successfully', '127.0.0.1', '2026-01-13 03:38:58', '2026-01-13 03:38:58'),
(116, 'super_admin', 1, 'Super Administrator', 'update_role', 'athlete', 11, 'Changed user role from athlete to coach for: Rajesh Kumar Singh', '127.0.0.1', '2026-01-13 03:39:12', '2026-01-13 03:39:12'),
(117, 'super_admin', 1, 'Super Administrator', 'update_role', 'athlete', 12, 'Changed user role from athlete to coach for: Priya Sharma', '127.0.0.1', '2026-01-13 03:39:18', '2026-01-13 03:39:18'),
(118, 'athlete', 10, 'Sandeep Kumar Goswami', 'login', NULL, NULL, 'Athlete logged in successfully', '127.0.0.1', '2026-01-13 03:41:05', '2026-01-13 03:41:05'),
(119, 'athlete', 10, 'Sandeep Kumar Goswami', 'logout', NULL, NULL, 'Athlete logged out successfully', '127.0.0.1', '2026-01-13 03:54:02', '2026-01-13 03:54:02'),
(120, 'athlete', 13, 'Amit Kumar Yadav', 'login', NULL, NULL, 'Athlete logged in successfully', '127.0.0.1', '2026-01-13 03:54:41', '2026-01-13 03:54:41'),
(121, 'athlete', 13, 'Amit Kumar Yadav', 'profile_update_request', 'athlete', 13, 'Submitted new profile update request with 1 field(s)', '127.0.0.1', '2026-01-13 04:17:12', '2026-01-13 04:17:12'),
(122, 'athlete', 13, 'Amit Kumar Yadav', 'logout', NULL, NULL, 'Athlete logged out successfully', '127.0.0.1', '2026-01-13 06:05:20', '2026-01-13 06:05:20'),
(123, 'athlete', 10, 'Sandeep Kumar Goswami', 'login', NULL, NULL, 'Athlete logged in successfully', '127.0.0.1', '2026-01-13 06:05:28', '2026-01-13 06:05:28'),
(124, 'athlete', 10, 'Sandeep Kumar Goswami', 'profile_update_request', 'athlete', 10, 'Submitted new profile update request with 10 field(s)', '127.0.0.1', '2026-01-14 00:06:24', '2026-01-14 00:06:24'),
(125, 'athlete', 10, 'Sandeep Kumar Goswami', 'logout', NULL, NULL, 'Athlete logged out successfully', '127.0.0.1', '2026-01-14 00:07:24', '2026-01-14 00:07:24'),
(126, 'super_admin', 1, 'Super Administrator', 'login', NULL, NULL, 'Super Admin logged in successfully', '127.0.0.1', '2026-01-14 00:07:48', '2026-01-14 00:07:48'),
(127, 'super_admin', 1, 'Super Administrator', 'login', NULL, NULL, 'Super Admin logged in successfully', '127.0.0.1', '2026-01-14 00:13:02', '2026-01-14 00:13:02'),
(128, 'state_admin', 1, 'All India Chess Federation', 'login', NULL, NULL, 'Federation Admin logged in successfully', '127.0.0.1', '2026-01-14 00:13:41', '2026-01-14 00:13:41'),
(129, 'super_admin', 1, 'Super Administrator', 'login', NULL, NULL, 'Super Admin logged in successfully', '127.0.0.1', '2026-01-14 00:14:17', '2026-01-14 00:14:17'),
(130, 'super_admin', 1, 'Super Administrator', 'approve_profile_fields', 'athlete', 10, 'Approved fields (height, weight, academy_id, coach_id, education, languages, achievements, success_story, kit_details, bank_info) for Sandeep Kumar Goswami', '127.0.0.1', '2026-01-14 00:25:40', '2026-01-14 00:25:40'),
(131, 'super_admin', 1, 'Super Administrator', 'approve_profile_fields', 'athlete', 13, 'Approved fields (coach_id) for Amit Kumar Yadav', '127.0.0.1', '2026-01-14 00:26:02', '2026-01-14 00:26:02'),
(132, 'athlete', 10, 'Sandeep Kumar Goswami', 'login', NULL, NULL, 'Athlete logged in successfully', '127.0.0.1', '2026-01-14 00:26:52', '2026-01-14 00:26:52'),
(133, 'super_admin', 1, 'Super Administrator', 'login', NULL, NULL, 'Super Admin logged in successfully', '127.0.0.1', '2026-01-14 00:27:50', '2026-01-14 00:27:50'),
(134, 'athlete', 10, 'Sandeep Kumar Goswami', 'login', NULL, NULL, 'Athlete logged in successfully', '127.0.0.1', '2026-01-14 00:29:17', '2026-01-14 00:29:17'),
(135, 'athlete', 10, 'Sandeep Kumar Goswami', 'profile_update_request', 'athlete', 10, 'Submitted new profile update request with 2 field(s)', '127.0.0.1', '2026-01-14 00:42:39', '2026-01-14 00:42:39'),
(136, 'athlete', 10, 'Sandeep Kumar Goswami', 'logout', NULL, NULL, 'Athlete logged out successfully', '127.0.0.1', '2026-01-14 00:52:52', '2026-01-14 00:52:52'),
(137, 'super_admin', 1, 'Super Administrator', 'login', NULL, NULL, 'Super Admin logged in successfully', '127.0.0.1', '2026-01-14 00:53:02', '2026-01-14 00:53:02'),
(138, 'athlete', 10, 'Sandeep Kumar Goswami', 'login', NULL, NULL, 'Athlete logged in successfully', '127.0.0.1', '2026-01-14 00:55:26', '2026-01-14 00:55:26'),
(139, 'super_admin', 1, 'Super Administrator', 'login', NULL, NULL, 'Super Admin logged in successfully', '127.0.0.1', '2026-01-14 09:11:54', '2026-01-14 09:11:54'),
(140, 'super_admin', 1, 'Super Administrator', 'login', NULL, NULL, 'Super Admin logged in successfully', '127.0.0.1', '2026-01-14 09:22:37', '2026-01-14 09:22:37'),
(141, 'super_admin', 1, 'Super Administrator', 'login', NULL, NULL, 'Super Admin logged in successfully', '127.0.0.1', '2026-01-14 09:28:17', '2026-01-14 09:28:17'),
(142, 'state_admin', 1, 'All India Chess Federation', 'login', NULL, NULL, 'Federation Admin logged in successfully', '127.0.0.1', '2026-01-14 09:30:37', '2026-01-14 09:30:37'),
(143, 'state_admin', 1, 'All India Chess Federation', 'login', NULL, NULL, 'Federation Admin logged in successfully', '127.0.0.1', '2026-01-14 09:37:32', '2026-01-14 09:37:32'),
(144, 'super_admin', 1, 'Super Administrator', 'login', NULL, NULL, 'Super Admin logged in successfully', '127.0.0.1', '2026-01-14 09:38:26', '2026-01-14 09:38:26'),
(145, 'athlete', 13, 'Amit Kumar Yadav', 'login', NULL, NULL, 'Athlete logged in successfully', '127.0.0.1', '2026-01-14 09:39:35', '2026-01-14 09:39:35'),
(146, 'athlete', 13, 'Amit Kumar Yadav', 'logout', NULL, NULL, 'Athlete logged out successfully', '127.0.0.1', '2026-01-14 09:41:37', '2026-01-14 09:41:37'),
(147, 'athlete', 10, 'Sandeep Kumar Goswami', 'login', NULL, NULL, 'Athlete logged in successfully', '127.0.0.1', '2026-01-14 09:41:47', '2026-01-14 09:41:47'),
(148, 'athlete', 10, 'Sandeep Kumar Goswami', 'logout', NULL, NULL, 'Athlete logged out successfully', '127.0.0.1', '2026-01-14 11:31:34', '2026-01-14 11:31:34'),
(149, 'state_admin', 3, 'Rajesh Kumar', 'login', NULL, NULL, 'Federation Admin logged in successfully', '127.0.0.1', '2026-01-14 11:31:45', '2026-01-14 11:31:45'),
(150, 'super_admin', 1, 'Super Administrator', 'login', NULL, NULL, 'Super Admin logged in successfully', '127.0.0.1', '2026-01-14 11:34:22', '2026-01-14 11:34:22'),
(151, 'state_admin', 3, 'All India Tennis Association', 'login', NULL, NULL, 'Federation Admin logged in successfully', '127.0.0.1', '2026-01-14 11:37:33', '2026-01-14 11:37:33'),
(152, 'super_admin', 1, 'Super Administrator', 'login', NULL, NULL, 'Super Admin logged in successfully', '127.0.0.1', '2026-01-14 11:48:54', '2026-01-14 11:48:54'),
(153, 'super_admin', 1, 'Super Administrator', 'login', NULL, NULL, 'Super Admin logged in successfully', '127.0.0.1', '2026-01-14 12:21:55', '2026-01-14 12:21:55'),
(154, 'super_admin', 1, 'Super Administrator', 'export', 'athletes', NULL, 'Export athletes - 7 records - File: all-athletes-2026-01-14.xlsx', '127.0.0.1', '2026-01-14 12:25:06', '2026-01-14 12:25:06'),
(155, 'super_admin', 1, 'Super Administrator', 'approve_profile_fields', 'athlete', 13, 'Approved fields (coach_id) for Amit Kumar Yadav', '127.0.0.1', '2026-01-15 04:27:52', '2026-01-15 04:27:52'),
(156, 'super_admin', 1, 'Super Administrator', 'approve_profile_fields', 'athlete', 10, 'Approved fields (height, weight, academy_id, coach_id, education, languages, achievements, success_story, kit_details, bank_info) for Sandeep Kumar Goswami', '127.0.0.1', '2026-01-15 04:44:06', '2026-01-15 04:44:06'),
(157, 'super_admin', 1, 'Super Administrator', 'approve_profile_fields', 'athlete', 10, 'Approved fields (height, weight, academy_id, coach_id, education, languages, achievements, success_story, kit_details, bank_info) for Sandeep Kumar Goswami', '127.0.0.1', '2026-01-15 04:56:32', '2026-01-15 04:56:32'),
(158, 'athlete', 10, 'Sandeep Kumar Goswami', 'login', NULL, NULL, 'Athlete logged in successfully', '127.0.0.1', '2026-01-15 05:09:59', '2026-01-15 05:09:59'),
(159, 'athlete', 10, 'Sandeep Kumar Goswami', 'logout', NULL, NULL, 'Athlete logged out successfully', '127.0.0.1', '2026-01-15 05:14:27', '2026-01-15 05:14:27'),
(160, 'super_admin', 1, 'Super Administrator', 'login', NULL, NULL, 'Super Admin logged in successfully', '127.0.0.1', '2026-01-15 05:14:35', '2026-01-15 05:14:35'),
(161, 'athlete', 10, 'Sandeep Kumar Goswami', 'login', NULL, NULL, 'Athlete logged in successfully', '127.0.0.1', '2026-01-15 05:20:54', '2026-01-15 05:20:54'),
(162, 'athlete', 10, 'Sandeep Kumar Goswami', 'logout', NULL, NULL, 'Athlete logged out successfully', '127.0.0.1', '2026-01-15 05:22:33', '2026-01-15 05:22:33'),
(163, 'super_admin', 1, 'Super Administrator', 'login', NULL, NULL, 'Super Admin logged in successfully', '127.0.0.1', '2026-01-15 05:22:47', '2026-01-15 05:22:47'),
(164, 'super_admin', 1, 'Super Administrator', 'create', 'athlete', 21, 'Created Athlete: Full Name (testing@gmail.com)', '127.0.0.1', '2026-01-15 05:27:53', '2026-01-15 05:27:53'),
(165, 'super_admin', 1, 'Super Administrator', 'update', 'athlete', 21, 'Updated Athlete: Full Names', '127.0.0.1', '2026-01-15 05:28:52', '2026-01-15 05:28:52'),
(166, 'super_admin', 1, 'Super Administrator', 'export', 'athletes', NULL, 'Export athletes - 8 records - File: all-athletes-2026-01-15.xlsx', '127.0.0.1', '2026-01-15 05:29:26', '2026-01-15 05:29:26'),
(167, 'super_admin', 1, 'Super Administrator', 'download_template', 'athletes', NULL, 'Downloaded athletes import template', '127.0.0.1', '2026-01-15 05:31:15', '2026-01-15 05:31:15'),
(168, 'super_admin', 1, 'Super Administrator', 'export', 'athletes', NULL, 'Export athletes - 8 records - File: all-athletes-2026-01-15.xlsx', '127.0.0.1', '2026-01-15 05:34:07', '2026-01-15 05:34:07'),
(169, 'super_admin', 1, 'Super Administrator', 'download_template', 'athletes', NULL, 'Downloaded athletes import template', '127.0.0.1', '2026-01-15 05:40:53', '2026-01-15 05:40:53'),
(170, 'super_admin', 1, 'Super Administrator', 'login', NULL, NULL, 'Super Admin logged in successfully', '127.0.0.1', '2026-01-15 05:43:47', '2026-01-15 05:43:47'),
(171, 'state_admin', 1, 'All India Chess Federation', 'login', NULL, NULL, 'Federation Admin logged in successfully', '127.0.0.1', '2026-01-15 05:46:09', '2026-01-15 05:46:09'),
(172, 'super_admin', 1, 'Super Administrator', 'login', NULL, NULL, 'Super Admin logged in successfully', '127.0.0.1', '2026-01-15 06:15:33', '2026-01-15 06:15:33'),
(173, 'super_admin', 1, 'Super Administrator', 'login', NULL, NULL, 'Super Admin logged in successfully', '127.0.0.1', '2026-01-15 06:19:39', '2026-01-15 06:19:39'),
(174, 'super_admin', 1, 'Super Administrator', 'login', NULL, NULL, 'Super Admin logged in successfully', '127.0.0.1', '2026-01-15 06:22:09', '2026-01-15 06:22:09'),
(175, 'state_admin', 1, 'All India Chess Federation', 'login', NULL, NULL, 'Federation Admin logged in successfully', '127.0.0.1', '2026-01-15 06:25:38', '2026-01-15 06:25:38'),
(176, 'athlete', 10, 'Sandeep Kumar Goswami', 'login', NULL, NULL, 'Athlete logged in successfully', '127.0.0.1', '2026-01-15 06:27:08', '2026-01-15 06:27:08'),
(177, 'athlete', 10, 'Sandeep Kumar Goswami', 'profile_update_request', 'athlete', 10, 'Updated existing profile update request with 4 field(s)', '127.0.0.1', '2026-01-15 06:30:19', '2026-01-15 06:30:19'),
(178, 'athlete', 10, 'Sandeep Kumar Goswami', 'logout', NULL, NULL, 'Athlete logged out successfully', '127.0.0.1', '2026-01-15 06:31:26', '2026-01-15 06:31:26'),
(179, 'super_admin', 1, 'Super Administrator', 'login', NULL, NULL, 'Super Admin logged in successfully', '127.0.0.1', '2026-01-15 06:31:40', '2026-01-15 06:31:40'),
(180, 'super_admin', 1, 'Super Administrator', 'approve_profile_fields', 'athlete', 10, 'Approved fields (achievements, kit_details, languages, success_story) for Sandeep Kumar Goswami', '127.0.0.1', '2026-01-15 06:32:05', '2026-01-15 06:32:05'),
(181, 'athlete', 10, 'Sandeep Kumar Goswami', 'login', NULL, NULL, 'Athlete logged in successfully', '127.0.0.1', '2026-01-15 06:32:34', '2026-01-15 06:32:34'),
(182, 'athlete', 10, 'Sandeep Kumar Goswami', 'logout', NULL, NULL, 'Athlete logged out successfully', '127.0.0.1', '2026-01-15 06:33:22', '2026-01-15 06:33:22'),
(183, 'state_admin', 1, 'All India Chess Federation', 'login', NULL, NULL, 'Federation Admin logged in successfully', '127.0.0.1', '2026-01-15 06:33:32', '2026-01-15 06:33:32'),
(184, 'super_admin', 1, 'Super Administrator', 'login', NULL, NULL, 'Super Admin logged in successfully', '127.0.0.1', '2026-01-15 07:03:23', '2026-01-15 07:03:23'),
(185, 'state_admin', 1, 'All India Chess Federation', 'login', NULL, NULL, 'Federation Admin logged in successfully', '127.0.0.1', '2026-01-15 07:13:57', '2026-01-15 07:13:57'),
(186, 'state_admin', 1, 'All India Chess Federation', 'login', NULL, NULL, 'Federation Admin logged in successfully', '127.0.0.1', '2026-01-15 11:34:16', '2026-01-15 11:34:16'),
(187, 'state_admin', 1, 'All India Chess Federation', 'login', NULL, NULL, 'Federation Admin logged in successfully', '127.0.0.1', '2026-01-15 11:58:03', '2026-01-15 11:58:03'),
(188, 'super_admin', 1, 'Super Administrator', 'login', NULL, NULL, 'Super Admin logged in successfully', '127.0.0.1', '2026-01-16 04:18:25', '2026-01-16 04:18:25'),
(189, 'super_admin', 1, 'Super Administrator', 'login', NULL, NULL, 'Super Admin logged in successfully', '127.0.0.1', '2026-01-16 04:29:30', '2026-01-16 04:29:30'),
(190, 'super_admin', 1, 'Super Administrator', 'login', NULL, NULL, 'Super Admin logged in successfully', '127.0.0.1', '2026-01-16 04:33:59', '2026-01-16 04:33:59'),
(191, 'state_admin', 7, 'Wushu Association of India', 'login', NULL, NULL, 'Federation Admin logged in successfully', '127.0.0.1', '2026-01-16 04:37:23', '2026-01-16 04:37:23'),
(192, 'super_admin', 1, 'Super Administrator', 'login', NULL, NULL, 'Super Admin logged in successfully', '127.0.0.1', '2026-01-16 04:40:44', '2026-01-16 04:40:44'),
(193, 'super_admin', 1, 'Super Administrator', 'login', NULL, NULL, 'Super Admin logged in successfully', '127.0.0.1', '2026-01-16 04:42:36', '2026-01-16 04:42:36'),
(194, 'state_admin', 7, 'Volleyball Federation of India', 'login', NULL, NULL, 'Federation Admin logged in successfully', '127.0.0.1', '2026-01-16 04:43:03', '2026-01-16 04:43:03'),
(195, 'state_admin', 1, 'All India Chess Federation', 'login', NULL, NULL, 'Federation Admin logged in successfully', '127.0.0.1', '2026-01-16 04:45:00', '2026-01-16 04:45:00'),
(196, 'state_admin', 7, 'Volleyball Federation of India', 'login', NULL, NULL, 'Federation Admin logged in successfully', '127.0.0.1', '2026-01-16 04:46:19', '2026-01-16 04:46:19'),
(197, 'state_admin', 1, 'All India Chess Federation', 'login', NULL, NULL, 'Federation Admin logged in successfully', '127.0.0.1', '2026-01-16 04:47:52', '2026-01-16 04:47:52'),
(198, 'athlete', 10, 'Sandeep Kumar Goswami', 'login', NULL, NULL, 'Athlete logged in successfully', '127.0.0.1', '2026-01-16 05:06:14', '2026-01-16 05:06:14'),
(199, 'athlete', 10, 'Sandeep Kumar Goswami', 'login', NULL, NULL, 'Athlete logged in successfully', '127.0.0.1', '2026-01-16 05:14:21', '2026-01-16 05:14:21'),
(200, 'super_admin', 1, 'Super Administrator', 'login', NULL, NULL, 'Super Admin logged in successfully', '127.0.0.1', '2026-01-16 05:17:58', '2026-01-16 05:17:58'),
(201, 'athlete', 10, 'Sandeep Kumar Goswami', 'logout', NULL, NULL, 'Athlete logged out successfully', '127.0.0.1', '2026-01-16 05:21:21', '2026-01-16 05:21:21'),
(202, 'super_admin', 1, 'Super Administrator', 'login', NULL, NULL, 'Super Admin logged in successfully', '127.0.0.1', '2026-01-16 05:28:47', '2026-01-16 05:28:47'),
(203, 'athlete', 10, 'Sandeep Kumar Goswami', 'login', NULL, NULL, 'Athlete logged in successfully', '127.0.0.1', '2026-01-16 05:48:10', '2026-01-16 05:48:10'),
(204, 'athlete', 10, 'Sandeep Kumar Goswami', 'profile_update_request', 'athlete', 10, 'Submitted new profile update request with 1 field(s)', '127.0.0.1', '2026-01-16 08:47:01', '2026-01-16 08:47:01'),
(205, 'athlete', 10, 'Sandeep Kumar Goswami', 'logout', NULL, NULL, 'Athlete logged out successfully', '127.0.0.1', '2026-01-16 08:47:24', '2026-01-16 08:47:24'),
(206, 'super_admin', 1, 'Super Administrator', 'login', NULL, NULL, 'Super Admin logged in successfully', '127.0.0.1', '2026-01-16 08:47:32', '2026-01-16 08:47:32'),
(207, 'super_admin', 1, 'Super Administrator', 'approve_profile_fields', 'athlete', 10, 'Approved fields (kit_details) for Sandeep Kumar Goswami', '127.0.0.1', '2026-01-16 08:48:19', '2026-01-16 08:48:19'),
(208, 'super_admin', 1, 'Super Administrator', 'approve_profile_fields', 'athlete', 10, 'Approved fields (achievements, kit_details, languages, success_story) for Sandeep Kumar Goswami', '127.0.0.1', '2026-01-16 08:48:32', '2026-01-16 08:48:32'),
(209, 'athlete', 10, 'Sandeep Kumar Goswami', 'login', NULL, NULL, 'Athlete logged in successfully', '127.0.0.1', '2026-01-16 08:48:55', '2026-01-16 08:48:55'),
(210, 'athlete', 10, 'Sandeep Kumar Goswami', 'profile_update_request', 'athlete', 10, 'Submitted new profile update request with 3 field(s)', '127.0.0.1', '2026-01-16 08:53:10', '2026-01-16 08:53:10'),
(211, 'athlete', 10, 'Sandeep Kumar Goswami', 'logout', NULL, NULL, 'Athlete logged out successfully', '127.0.0.1', '2026-01-16 08:53:21', '2026-01-16 08:53:21'),
(212, 'super_admin', 1, 'Super Administrator', 'login', NULL, NULL, 'Super Admin logged in successfully', '127.0.0.1', '2026-01-16 08:53:32', '2026-01-16 08:53:32'),
(213, 'super_admin', 1, 'Super Administrator', 'approve_profile_fields', 'athlete', 10, 'Approved fields (bio, success_story, kit_details) for Sandeep Kumar Goswami', '127.0.0.1', '2026-01-16 08:54:05', '2026-01-16 08:54:05'),
(214, 'athlete', 10, 'Sandeep Kumar Goswami', 'login', NULL, NULL, 'Athlete logged in successfully', '127.0.0.1', '2026-01-16 08:54:30', '2026-01-16 08:54:30'),
(215, 'athlete', 10, 'Sandeep Kumar Goswami', 'logout', NULL, NULL, 'Athlete logged out successfully', '127.0.0.1', '2026-01-16 10:19:56', '2026-01-16 10:19:56'),
(216, 'super_admin', 1, 'Super Administrator', 'login', NULL, NULL, 'Super Admin logged in successfully', '127.0.0.1', '2026-01-16 10:20:09', '2026-01-16 10:20:09'),
(217, 'super_admin', 1, 'Super Administrator', 'update', 'athlete', 21, 'Updated Athlete: Mohan Lal Sharma', '127.0.0.1', '2026-01-16 10:22:22', '2026-01-16 10:22:22'),
(218, 'athlete', 10, 'Sandeep Kumar Goswami', 'login', NULL, NULL, 'Athlete logged in successfully', '127.0.0.1', '2026-01-16 10:32:57', '2026-01-16 10:32:57'),
(219, 'athlete', 10, 'Sandeep Kumar Goswami', 'profile_update_request', 'athlete', 10, 'Submitted new profile update request with 1 field(s)', '127.0.0.1', '2026-01-16 10:46:12', '2026-01-16 10:46:12'),
(220, 'super_admin', 1, 'Super Administrator', 'login', NULL, NULL, 'Super Admin logged in successfully', '127.0.0.1', '2026-01-16 11:36:33', '2026-01-16 11:36:33'),
(221, 'super_admin', 1, 'Super Administrator', 'update_role', 'athlete', 15, 'Changed user role from athlete to scientist for: Vikash Kumar', '127.0.0.1', '2026-01-16 11:36:53', '2026-01-16 11:36:53'),
(222, 'super_admin', 1, 'Super Administrator', 'approve_profile_fields', 'athlete', 10, 'Approved fields (id_proof) for Sandeep Kumar Goswami', '127.0.0.1', '2026-01-16 12:29:19', '2026-01-16 12:29:19'),
(223, 'athlete', 10, 'Sandeep Kumar Goswami', 'login', NULL, NULL, 'Athlete logged in successfully', '127.0.0.1', '2026-01-19 04:21:16', '2026-01-19 04:21:16'),
(224, 'athlete', 10, 'Sandeep Kumar Goswami', 'logout', NULL, NULL, 'Athlete logged out successfully', '127.0.0.1', '2026-01-19 04:23:02', '2026-01-19 04:23:02'),
(225, 'athlete', 10, 'Sandeep Kumar Goswami', 'login', NULL, NULL, 'Athlete logged in successfully', '127.0.0.1', '2026-01-19 04:26:45', '2026-01-19 04:26:45'),
(226, 'athlete', 10, 'Sandeep Kumar Goswami', 'logout', NULL, NULL, 'Athlete logged out successfully', '127.0.0.1', '2026-01-19 05:13:04', '2026-01-19 05:13:04'),
(227, 'super_admin', 1, 'Super Administrator', 'login', NULL, NULL, 'Super Admin logged in successfully', '127.0.0.1', '2026-01-19 05:13:12', '2026-01-19 05:13:12'),
(228, 'state_admin', 1, 'All India Chess Federation', 'login', NULL, NULL, 'Federation Admin logged in successfully', '127.0.0.1', '2026-01-19 05:14:17', '2026-01-19 05:14:17'),
(229, 'super_admin', 1, 'Super Administrator', 'login', NULL, NULL, 'Super Admin logged in successfully', '127.0.0.1', '2026-01-19 05:35:45', '2026-01-19 05:35:45'),
(230, 'athlete', 10, 'Sandeep Kumar Goswami', 'login', NULL, NULL, 'Athlete logged in successfully', '127.0.0.1', '2026-01-19 07:43:16', '2026-01-19 07:43:16'),
(231, 'athlete', 10, 'Sandeep Kumar Goswami', 'profile_update_request', 'athlete', 10, 'Submitted new profile update request with 2 field(s)', '127.0.0.1', '2026-01-19 07:49:39', '2026-01-19 07:49:39'),
(232, 'super_admin', 1, 'Super Administrator', 'approve_profile_fields', 'athlete', 10, 'Approved fields (achievements, id_proof) for Sandeep Kumar Goswami', '127.0.0.1', '2026-01-19 07:50:17', '2026-01-19 07:50:17'),
(233, 'super_admin', 1, 'Super Administrator', 'update', 'athlete', 21, 'Updated Athlete: Mohan Lal Sharma', '127.0.0.1', '2026-01-19 10:27:47', '2026-01-19 10:27:47'),
(234, 'super_admin', 1, 'Super Administrator', 'download_template', 'athletes', NULL, 'Downloaded athletes import template', '127.0.0.1', '2026-01-19 10:29:13', '2026-01-19 10:29:13'),
(235, 'super_admin', 1, 'Super Administrator', 'export', 'athletes', NULL, 'Export athletes - 8 records - File: all-athletes-2026-01-19.xlsx', '127.0.0.1', '2026-01-19 10:41:34', '2026-01-19 10:41:34'),
(236, 'super_admin', 1, 'Super Administrator', 'download_template', 'athletes', NULL, 'Downloaded athletes import template', '127.0.0.1', '2026-01-19 10:43:02', '2026-01-19 10:43:02'),
(237, 'super_admin', 1, 'Super Administrator', 'download_template', 'athletes', NULL, 'Downloaded athletes import template', '127.0.0.1', '2026-01-19 10:43:17', '2026-01-19 10:43:17'),
(238, 'super_admin', 1, 'Super Administrator', 'export', 'athletes', NULL, 'Export athletes - 8 records - File: all-athletes-2026-01-19.xlsx', '127.0.0.1', '2026-01-19 10:43:30', '2026-01-19 10:43:30'),
(239, 'super_admin', 1, 'Super Administrator', 'export', 'athletes', NULL, 'Export athletes - 8 records - File: all-athletes-2026-01-19.xlsx', '127.0.0.1', '2026-01-19 10:46:20', '2026-01-19 10:46:20'),
(240, 'super_admin', 1, 'Super Administrator', 'export', 'athletes', NULL, 'Export athletes - 8 records - File: all-athletes-2026-01-19.xlsx', '127.0.0.1', '2026-01-19 10:46:34', '2026-01-19 10:46:34'),
(241, 'super_admin', 1, 'Super Administrator', 'download_template', 'athletes', NULL, 'Downloaded athletes import template', '127.0.0.1', '2026-01-19 10:46:37', '2026-01-19 10:46:37'),
(242, 'super_admin', 1, 'Super Administrator', 'download_template', 'athletes', NULL, 'Downloaded athletes import template', '127.0.0.1', '2026-01-19 10:47:14', '2026-01-19 10:47:14'),
(243, 'super_admin', 1, 'Super Administrator', 'export', 'athletes', NULL, 'Export athletes - 1 records - File: selected-athletes-2026-01-19.xlsx', '127.0.0.1', '2026-01-19 10:47:31', '2026-01-19 10:47:31'),
(244, 'super_admin', 1, 'Super Administrator', 'export', 'athletes', NULL, 'Export athletes - 8 records - File: all-athletes-2026-01-19.xlsx', '127.0.0.1', '2026-01-19 10:47:58', '2026-01-19 10:47:58'),
(245, 'super_admin', 1, 'Super Administrator', 'disabled', 'athlete', 21, 'Athlete disabled: Mohan Lal Sharma', '127.0.0.1', '2026-01-19 10:48:45', '2026-01-19 10:48:45'),
(246, 'super_admin', 1, 'Super Administrator', 'enabled', 'athlete', 21, 'Athlete enabled: Mohan Lal Sharma', '127.0.0.1', '2026-01-19 10:48:50', '2026-01-19 10:48:50'),
(247, 'super_admin', 1, 'Super Administrator', 'suspend', 'athlete', 21, 'Athlete suspended: Mohan Lal Sharma', '127.0.0.1', '2026-01-19 10:48:59', '2026-01-19 10:48:59'),
(248, 'super_admin', 1, 'Super Administrator', 'unsuspend', 'athlete', 21, 'Athlete unsuspended: Mohan Lal Sharma', '127.0.0.1', '2026-01-19 10:49:33', '2026-01-19 10:49:33'),
(249, 'super_admin', 1, 'Super Administrator', 'reset_kyc', 'athlete', 10, 'Reset KYC for Athlete: Sandeep Kumar Goswami', '127.0.0.1', '2026-01-19 10:50:02', '2026-01-19 10:50:02'),
(250, 'super_admin', 1, 'Super Administrator', 'verify_kyc', 'athlete', 10, 'Verified KYC for Athlete: Sandeep Kumar Goswami', '127.0.0.1', '2026-01-19 10:50:25', '2026-01-19 10:50:25'),
(251, 'super_admin', 1, 'Super Administrator', 'login', NULL, NULL, 'Super Admin logged in successfully', '127.0.0.1', '2026-01-19 11:21:10', '2026-01-19 11:21:10'),
(252, 'super_admin', 1, 'Super Administrator', 'login', NULL, NULL, 'Super Admin logged in successfully', '127.0.0.1', '2026-01-19 11:22:08', '2026-01-19 11:22:08'),
(253, 'super_admin', 1, 'Super Administrator', 'login', NULL, NULL, 'Super Admin logged in successfully', '127.0.0.1', '2026-01-19 11:22:59', '2026-01-19 11:22:59'),
(254, 'athlete', 10, 'Sandeep Kumar Goswami', 'profile_update_request', 'athlete', 10, 'Submitted new profile update request with 2 field(s)', '127.0.0.1', '2026-01-19 11:34:07', '2026-01-19 11:34:07'),
(255, 'super_admin', 1, 'Super Administrator', 'approve_profile_fields', 'athlete', 10, 'Approved fields (bio) for Sandeep Kumar Goswami', '127.0.0.1', '2026-01-19 11:44:46', '2026-01-19 11:44:46'),
(256, 'athlete', 10, 'Sandeep Kumar Goswami', 'logout', NULL, NULL, 'Athlete logged out successfully', '127.0.0.1', '2026-01-19 11:55:03', '2026-01-19 11:55:03'),
(257, 'athlete', 10, 'Sandeep Kumar Goswami', 'login', NULL, NULL, 'Athlete logged in successfully', '127.0.0.1', '2026-01-19 11:55:15', '2026-01-19 11:55:15'),
(258, 'athlete', 10, 'Sandeep Kumar Goswami', 'profile_update_request', 'athlete', 10, 'Updated existing profile update request with 1 field(s)', '127.0.0.1', '2026-01-19 12:03:38', '2026-01-19 12:03:38'),
(259, 'athlete', 10, 'Sandeep Kumar Goswami', 'profile_update_request', 'athlete', 10, 'Updated existing profile update request with 1 field(s)', '127.0.0.1', '2026-01-19 12:04:07', '2026-01-19 12:04:07'),
(260, 'athlete', 10, 'Sandeep Kumar Goswami', 'profile_update_request', 'athlete', 10, 'Updated existing profile update request with 1 field(s)', '127.0.0.1', '2026-01-19 12:04:20', '2026-01-19 12:04:20'),
(261, 'athlete', 10, 'Sandeep Kumar Goswami', 'profile_update_request', 'athlete', 10, 'Updated existing profile update request with 1 field(s)', '127.0.0.1', '2026-01-19 12:04:35', '2026-01-19 12:04:35'),
(262, 'athlete', 10, 'Sandeep Kumar Goswami', 'profile_update_request', 'athlete', 10, 'Updated existing profile update request with 1 field(s)', '127.0.0.1', '2026-01-19 12:04:52', '2026-01-19 12:04:52'),
(263, 'athlete', 10, 'Sandeep Kumar Goswami', 'profile_update_request', 'athlete', 10, 'Updated existing profile update request with 2 field(s)', '127.0.0.1', '2026-01-19 12:08:33', '2026-01-19 12:08:33'),
(264, 'athlete', 10, 'Sandeep Kumar Goswami', 'profile_update_request', 'athlete', 10, 'Updated existing profile update request with 2 field(s)', '127.0.0.1', '2026-01-19 12:08:51', '2026-01-19 12:08:51'),
(265, 'athlete', 10, 'Sandeep Kumar Goswami', 'logout', NULL, NULL, 'Athlete logged out successfully', '127.0.0.1', '2026-01-19 12:14:54', '2026-01-19 12:14:54'),
(266, 'athlete', 10, 'Sandeep Kumar Goswami', 'login', NULL, NULL, 'Athlete logged in successfully', '127.0.0.1', '2026-01-19 12:15:04', '2026-01-19 12:15:04'),
(267, 'super_admin', 1, 'Super Administrator', 'delete', 'athlete', 10, 'Deleted Athlete: Sandeep Kumar Goswami (mesandeepk92@gmail.com)', '127.0.0.1', '2026-01-19 12:15:41', '2026-01-19 12:15:41'),
(268, 'athlete', 21, 'Mohan Lal Sharma', 'login', NULL, NULL, 'Athlete logged in successfully', '127.0.0.1', '2026-01-19 12:17:04', '2026-01-19 12:17:04'),
(269, 'super_admin', 1, 'Super Administrator', 'create', 'state_admin', 8, 'Created Federation Admin: All India Chess Federation for 1', '127.0.0.1', '2026-01-20 11:32:16', '2026-01-20 11:32:16'),
(270, 'super_admin', 1, 'Super Administrator', 'delete', 'state_admin', 8, 'Deleted Federation Admin: All India Chess Federation from 1', '127.0.0.1', '2026-01-20 11:37:51', '2026-01-20 11:37:51'),
(271, 'super_admin', 1, 'Super Administrator', 'create', 'state_admin', 9, 'Created Federation Admin: All India Chess Federation for 1', '127.0.0.1', '2026-01-20 11:38:26', '2026-01-20 11:38:26'),
(272, 'super_admin', 1, 'Super Administrator', 'delete', 'state_admin', 9, 'Deleted Federation Admin: All India Chess Federation from 1', '127.0.0.1', '2026-01-20 11:47:29', '2026-01-20 11:47:29'),
(273, 'super_admin', 1, 'Super Administrator', 'login', NULL, NULL, 'Super Admin logged in successfully', '127.0.0.1', '2026-01-20 12:01:34', '2026-01-20 12:01:34'),
(274, 'athlete', 22, 'sandeep goswami', 'logout', NULL, NULL, 'Athlete logged out successfully', '127.0.0.1', '2026-01-20 12:13:43', '2026-01-20 12:13:43'),
(275, 'super_admin', 1, 'Super Administrator', 'login', NULL, NULL, 'Super Admin logged in successfully', '127.0.0.1', '2026-01-20 12:22:01', '2026-01-20 12:22:01'),
(276, 'super_admin', 1, 'Super Administrator', 'delete', 'athlete', 22, 'Deleted Athlete: sandeep goswami (mesandeepk92@gmail.com)', '127.0.0.1', '2026-01-20 12:22:13', '2026-01-20 12:22:13'),
(277, 'athlete', 23, 'sandeep goswami', 'logout', NULL, NULL, 'Athlete logged out successfully', '127.0.0.1', '2026-01-20 12:25:55', '2026-01-20 12:25:55'),
(278, 'super_admin', 1, 'Super Administrator', 'login', NULL, NULL, 'Super Admin logged in successfully', '127.0.0.1', '2026-01-20 12:30:53', '2026-01-20 12:30:53'),
(279, 'state_admin', 1, 'All India Chess Federation', 'login', NULL, NULL, 'Federation Admin logged in successfully', '127.0.0.1', '2026-01-20 12:32:18', '2026-01-20 12:32:18'),
(280, 'super_admin', 1, 'Super Administrator', 'login', NULL, NULL, 'Super Admin logged in successfully', '127.0.0.1', '2026-01-21 04:21:10', '2026-01-21 04:21:10');
INSERT INTO `system_activity_logs` (`id`, `user_type`, `user_id`, `user_name`, `action`, `target_entity`, `target_id`, `description`, `ip_address`, `created_at`, `updated_at`) VALUES
(281, 'super_admin', 1, 'Super Administrator', 'login', NULL, NULL, 'Super Admin logged in successfully', '127.0.0.1', '2026-01-21 05:41:16', '2026-01-21 05:41:16'),
(282, 'super_admin', 1, 'Super Administrator', 'update', 'athlete', 23, 'Updated Athlete: sandeep goswami', '127.0.0.1', '2026-01-21 05:42:11', '2026-01-21 05:42:11'),
(283, 'super_admin', 1, 'Super Administrator', 'login', NULL, NULL, 'Super Admin logged in successfully', '127.0.0.1', '2026-01-21 05:44:52', '2026-01-21 05:44:52'),
(284, 'super_admin', 1, 'Super Administrator', 'update', 'athlete', 23, 'Updated Athlete: sandeep goswami', '127.0.0.1', '2026-01-21 05:45:34', '2026-01-21 05:45:34'),
(285, 'athlete', 23, 'sandeep goswami', 'login', NULL, NULL, 'Athlete logged in successfully', '127.0.0.1', '2026-01-21 05:46:18', '2026-01-21 05:46:18'),
(286, 'athlete', 23, 'sandeep goswami', 'profile_update_request', 'athlete', 23, 'Submitted new profile update request with 4 field(s)', '127.0.0.1', '2026-01-21 05:50:13', '2026-01-21 05:50:13'),
(287, 'athlete', 23, 'sandeep goswami', 'logout', NULL, NULL, 'Athlete logged out successfully', '127.0.0.1', '2026-01-21 05:50:32', '2026-01-21 05:50:32'),
(288, 'super_admin', 1, 'Super Administrator', 'login', NULL, NULL, 'Super Admin logged in successfully', '127.0.0.1', '2026-01-21 05:50:43', '2026-01-21 05:50:43'),
(289, 'super_admin', 1, 'Super Administrator', 'approve_profile_fields', 'athlete', 23, 'Approved fields (bio) for sandeep goswami', '127.0.0.1', '2026-01-21 05:51:06', '2026-01-21 05:51:06'),
(290, 'athlete', 23, 'sandeep goswami', 'login', NULL, NULL, 'Athlete logged in successfully', '127.0.0.1', '2026-01-21 05:52:06', '2026-01-21 05:52:06'),
(291, 'super_admin', 1, 'Super Administrator', 'approve_profile_fields', 'athlete', 23, 'Approved fields (bio) for sandeep goswami', '127.0.0.1', '2026-01-21 05:58:00', '2026-01-21 05:58:00'),
(292, 'super_admin', 1, 'Super Administrator', 'approve_profile_fields', 'athlete', 23, 'Approved fields (height) for sandeep goswami', '127.0.0.1', '2026-01-21 05:59:13', '2026-01-21 05:59:13'),
(293, 'super_admin', 1, 'Super Administrator', 'approve_profile_fields', 'athlete', 23, 'Approved fields (weight) for sandeep goswami', '127.0.0.1', '2026-01-21 05:59:18', '2026-01-21 05:59:18'),
(294, 'super_admin', 1, 'Super Administrator', 'approve_profile_fields', 'athlete', 23, 'Approved fields (bank_info) for sandeep goswami', '127.0.0.1', '2026-01-21 05:59:24', '2026-01-21 05:59:24'),
(295, 'super_admin', 1, 'Super Administrator', 'approve_profile_fields', 'athlete', 23, 'Approved fields (bio) for sandeep goswami', '127.0.0.1', '2026-01-21 05:59:33', '2026-01-21 05:59:33'),
(296, 'athlete', 23, 'sandeep goswami', 'profile_update_request', 'athlete', 23, 'Submitted new profile update request with 1 field(s)', '127.0.0.1', '2026-01-21 06:00:56', '2026-01-21 06:00:56'),
(297, 'super_admin', 1, 'Super Administrator', 'approve_profile_fields', 'athlete', 23, 'Approved fields (bio) for sandeep goswami', '127.0.0.1', '2026-01-21 06:01:17', '2026-01-21 06:01:17'),
(298, 'athlete', 23, 'sandeep goswami', 'profile_update_request', 'athlete', 23, 'Submitted new profile update request with 2 field(s)', '127.0.0.1', '2026-01-21 06:01:54', '2026-01-21 06:01:54'),
(299, 'super_admin', 1, 'Super Administrator', 'approve_profile_fields', 'athlete', 23, 'Approved fields (weight) for sandeep goswami', '127.0.0.1', '2026-01-21 06:02:14', '2026-01-21 06:02:14'),
(300, 'athlete', 23, 'sandeep goswami', 'profile_update_request', 'athlete', 23, 'Updated existing profile update request with 1 field(s)', '127.0.0.1', '2026-01-21 06:07:43', '2026-01-21 06:07:43'),
(301, 'athlete', 23, 'sandeep goswami', 'profile_update_request', 'athlete', 23, 'Updated existing profile update request with 2 field(s)', '127.0.0.1', '2026-01-21 06:17:46', '2026-01-21 06:17:46'),
(302, 'super_admin', 1, 'Super Administrator', 'approve_profile_fields', 'athlete', 23, 'Approved fields (height) for sandeep goswami', '127.0.0.1', '2026-01-21 06:18:34', '2026-01-21 06:18:34'),
(303, 'athlete', 23, 'sandeep goswami', 'profile_update_request', 'athlete', 23, 'Updated existing profile update request with 2 field(s)', '127.0.0.1', '2026-01-21 06:18:56', '2026-01-21 06:18:56'),
(304, 'athlete', 23, 'sandeep goswami', 'profile_update_request', 'athlete', 23, 'Submitted new profile update request with 2 field(s)', '127.0.0.1', '2026-01-21 06:20:08', '2026-01-21 06:20:08'),
(305, 'super_admin', 1, 'Super Administrator', 'approve_profile_fields', 'athlete', 23, 'Approved fields (academy_id) for sandeep goswami', '127.0.0.1', '2026-01-21 06:20:44', '2026-01-21 06:20:44'),
(306, 'super_admin', 1, 'Super Administrator', 'approve_profile_fields', 'athlete', 23, 'Approved fields (coach_id) for sandeep goswami', '127.0.0.1', '2026-01-21 06:21:47', '2026-01-21 06:21:47'),
(307, 'super_admin', 1, 'Super Administrator', 'delete', 'athlete', 23, 'Deleted Athlete: sandeep goswami (mesandeepk92@gmail.com)', '127.0.0.1', '2026-01-21 06:23:02', '2026-01-21 06:23:02'),
(308, 'athlete', 21, 'Mohan Lal Sharma', 'login', NULL, NULL, 'Athlete logged in successfully', '127.0.0.1', '2026-01-21 06:23:43', '2026-01-21 06:23:43'),
(309, 'athlete', 21, 'Mohan Lal Sharma', 'profile_update_request', 'athlete', 21, 'Submitted new profile update request with 4 field(s)', '127.0.0.1', '2026-01-21 06:24:16', '2026-01-21 06:24:16'),
(310, 'athlete', 21, 'Mohan Lal Sharma', 'profile_update_request', 'athlete', 21, 'Updated existing profile update request with 5 field(s)', '127.0.0.1', '2026-01-21 06:24:33', '2026-01-21 06:24:33'),
(311, 'athlete', 21, 'Mohan Lal Sharma', 'profile_update_request', 'athlete', 21, 'Updated existing profile update request with 5 field(s)', '127.0.0.1', '2026-01-21 06:25:14', '2026-01-21 06:25:14'),
(312, 'athlete', 21, 'Mohan Lal Sharma', 'profile_update_request', 'athlete', 21, 'Updated existing profile update request with 4 field(s)', '127.0.0.1', '2026-01-21 06:33:06', '2026-01-21 06:33:06'),
(313, 'super_admin', 1, 'Super Administrator', 'bulk_delete_profile_update', 'profile_update', 14, 'Bulk deleted profile update for Mohan Lal Sharma', '127.0.0.1', '2026-01-21 06:34:15', '2026-01-21 06:34:15'),
(314, 'athlete', 21, 'Mohan Lal Sharma', 'profile_update_request', 'athlete', 21, 'Submitted new profile update request with 5 field(s)', '127.0.0.1', '2026-01-21 06:34:58', '2026-01-21 06:34:58'),
(315, 'super_admin', 1, 'Super Administrator', 'bulk_delete_profile_update', 'profile_update', 15, 'Bulk deleted profile update for Mohan Lal Sharma', '127.0.0.1', '2026-01-21 06:41:01', '2026-01-21 06:41:01'),
(316, 'athlete', 21, 'Mohan Lal Sharma', 'profile_update_request', 'athlete', 21, 'Submitted new profile update request with 3 field(s)', '127.0.0.1', '2026-01-21 06:42:28', '2026-01-21 06:42:28'),
(317, 'super_admin', 1, 'Super Administrator', 'approve_profile_fields', 'athlete', 21, 'Approved fields (weight) for Mohan Lal Sharma', '127.0.0.1', '2026-01-21 06:43:10', '2026-01-21 06:43:10'),
(318, 'super_admin', 1, 'Super Administrator', 'approve_profile_fields', 'athlete', 21, 'Approved fields (achievements) for Mohan Lal Sharma', '127.0.0.1', '2026-01-21 06:43:35', '2026-01-21 06:43:35'),
(319, 'athlete', 21, 'Mohan Lal Sharma', 'profile_update_request', 'athlete', 21, 'Updated existing profile update request with 2 field(s)', '127.0.0.1', '2026-01-21 06:43:58', '2026-01-21 06:43:58'),
(320, 'super_admin', 1, 'Super Administrator', 'delete_profile_update', 'profile_update', 16, 'Deleted profile update for Mohan Lal Sharma', '127.0.0.1', '2026-01-21 06:48:44', '2026-01-21 06:48:44'),
(321, 'athlete', 21, 'Mohan Lal Sharma', 'profile_update_request', 'athlete', 21, 'Submitted new profile update request with 2 field(s)', '127.0.0.1', '2026-01-21 06:49:09', '2026-01-21 06:49:09'),
(322, 'super_admin', 1, 'Super Administrator', 'approve_profile_fields', 'athlete', 21, 'Approved fields (languages) for Mohan Lal Sharma', '127.0.0.1', '2026-01-21 06:49:26', '2026-01-21 06:49:26'),
(323, 'athlete', 21, 'Mohan Lal Sharma', 'profile_update_request', 'athlete', 21, 'Updated existing profile update request with 2 field(s)', '127.0.0.1', '2026-01-21 06:50:13', '2026-01-21 06:50:13'),
(324, 'athlete', 21, 'Mohan Lal Sharma', 'profile_update_request', 'athlete', 21, 'Updated existing profile update request with 2 field(s)', '127.0.0.1', '2026-01-21 06:51:50', '2026-01-21 06:51:50'),
(325, 'super_admin', 1, 'Super Administrator', 'approve_profile_fields', 'athlete', 21, 'Approved fields (languages) for Mohan Lal Sharma', '127.0.0.1', '2026-01-21 06:52:24', '2026-01-21 06:52:24'),
(326, 'super_admin', 1, 'Super Administrator', 'approve_profile_fields', 'athlete', 21, 'Approved fields (blood_group) for Mohan Lal Sharma', '127.0.0.1', '2026-01-21 06:52:47', '2026-01-21 06:52:47'),
(327, 'athlete', 21, 'Mohan Lal Sharma', 'profile_update_request', 'athlete', 21, 'Submitted new profile update request with 1 field(s)', '127.0.0.1', '2026-01-21 06:53:00', '2026-01-21 06:53:00'),
(328, 'athlete', 21, 'Mohan Lal Sharma', 'profile_update_request', 'athlete', 21, 'Updated existing profile update request with 2 field(s)', '127.0.0.1', '2026-01-21 06:53:27', '2026-01-21 06:53:27'),
(329, 'super_admin', 1, 'Super Administrator', 'login', NULL, NULL, 'Super Admin logged in successfully', '127.0.0.1', '2026-01-21 08:37:55', '2026-01-21 08:37:55'),
(330, 'athlete', 21, 'Mohan Lal Sharma', 'login', NULL, NULL, 'Athlete logged in successfully', '127.0.0.1', '2026-01-21 08:40:00', '2026-01-21 08:40:00'),
(331, 'athlete', 21, 'Mohan Lal Sharma', 'profile_update_request', 'athlete', 21, 'Submitted new profile update request with 1 field(s)', '127.0.0.1', '2026-01-21 08:40:23', '2026-01-21 08:40:23'),
(332, 'athlete', 21, 'Mohan Lal Sharma', 'logout', NULL, NULL, 'Athlete logged out successfully', '127.0.0.1', '2026-01-21 08:40:46', '2026-01-21 08:40:46'),
(333, 'super_admin', 1, 'Super Administrator', 'login', NULL, NULL, 'Super Admin logged in successfully', '127.0.0.1', '2026-01-21 08:40:56', '2026-01-21 08:40:56'),
(334, 'athlete', 21, 'Mohan Lal Sharma', 'login', NULL, NULL, 'Athlete logged in successfully', '127.0.0.1', '2026-01-21 08:42:34', '2026-01-21 08:42:34'),
(335, 'athlete', 21, 'Mohan Lal Sharma', 'logout', NULL, NULL, 'Athlete logged out successfully', '127.0.0.1', '2026-01-21 09:30:06', '2026-01-21 09:30:06'),
(336, 'super_admin', 1, 'Super Administrator', 'login', NULL, NULL, 'Super Admin logged in successfully', '127.0.0.1', '2026-01-21 09:30:17', '2026-01-21 09:30:17'),
(337, 'athlete', 14, 'Sunita Devi', 'login', NULL, NULL, 'Athlete logged in successfully', '127.0.0.1', '2026-01-21 09:31:01', '2026-01-21 09:31:01'),
(338, 'athlete', 14, 'Sunita Devi', 'profile_update_request', 'athlete', 14, 'Submitted new profile update request with 3 field(s)', '127.0.0.1', '2026-01-21 09:32:08', '2026-01-21 09:32:08'),
(339, 'athlete', 14, 'Sunita Devi', 'logout', NULL, NULL, 'Athlete logged out successfully', '127.0.0.1', '2026-01-21 09:32:54', '2026-01-21 09:32:54'),
(340, 'super_admin', 1, 'Super Administrator', 'login', NULL, NULL, 'Super Admin logged in successfully', '127.0.0.1', '2026-01-21 09:33:02', '2026-01-21 09:33:02'),
(341, 'super_admin', 1, 'Super Administrator', 'approve_profile_fields', 'athlete', 14, 'Approved fields (blood_group) for Sunita Devi', '127.0.0.1', '2026-01-21 09:33:21', '2026-01-21 09:33:21'),
(342, 'athlete', 14, 'Sunita Devi', 'login', NULL, NULL, 'Athlete logged in successfully', '127.0.0.1', '2026-01-21 09:33:50', '2026-01-21 09:33:50'),
(343, 'athlete', 14, 'Sunita Devi', 'profile_update_request', 'athlete', 14, 'Updated existing profile update request with 3 field(s)', '127.0.0.1', '2026-01-21 09:34:04', '2026-01-21 09:34:04'),
(344, 'athlete', 14, 'Sunita Devi', 'profile_update_request', 'athlete', 14, 'Updated existing profile update request with 5 field(s)', '127.0.0.1', '2026-01-21 09:34:43', '2026-01-21 09:34:43'),
(345, 'athlete', 14, 'Sunita Devi', 'logout', NULL, NULL, 'Athlete logged out successfully', '127.0.0.1', '2026-01-21 09:35:18', '2026-01-21 09:35:18'),
(346, 'super_admin', 1, 'Super Administrator', 'login', NULL, NULL, 'Super Admin logged in successfully', '127.0.0.1', '2026-01-21 09:35:26', '2026-01-21 09:35:26'),
(347, 'athlete', 14, 'Sunita Devi', 'login', NULL, NULL, 'Athlete logged in successfully', '127.0.0.1', '2026-01-21 09:36:27', '2026-01-21 09:36:27'),
(348, 'athlete', 14, 'Sunita Devi', 'logout', NULL, NULL, 'Athlete logged out successfully', '127.0.0.1', '2026-01-21 09:36:45', '2026-01-21 09:36:45'),
(349, 'super_admin', 1, 'Super Administrator', 'login', NULL, NULL, 'Super Admin logged in successfully', '127.0.0.1', '2026-01-21 09:36:54', '2026-01-21 09:36:54'),
(350, 'athlete', 14, 'Sunita Devi', 'login', NULL, NULL, 'Athlete logged in successfully', '127.0.0.1', '2026-01-21 09:37:56', '2026-01-21 09:37:56'),
(351, 'athlete', 14, 'Sunita Devi', 'profile_update_request', 'athlete', 14, 'Submitted new profile update request with 1 field(s)', '127.0.0.1', '2026-01-21 10:23:06', '2026-01-21 10:23:06'),
(352, 'athlete', 14, 'Sunita Devi', 'logout', NULL, NULL, 'Athlete logged out successfully', '127.0.0.1', '2026-01-21 10:23:21', '2026-01-21 10:23:21'),
(353, 'super_admin', 1, 'Super Administrator', 'login', NULL, NULL, 'Super Admin logged in successfully', '127.0.0.1', '2026-01-21 10:23:29', '2026-01-21 10:23:29'),
(354, 'super_admin', 1, 'Super Administrator', 'approve_profile_fields', 'athlete', 14, 'Approved fields (blood_group) for Sunita Devi', '127.0.0.1', '2026-01-21 10:23:51', '2026-01-21 10:23:51'),
(355, 'athlete', 14, 'Sunita Devi', 'login', NULL, NULL, 'Athlete logged in successfully', '127.0.0.1', '2026-01-21 10:24:09', '2026-01-21 10:24:09'),
(356, 'athlete', 14, 'Sunita Devi', 'profile_update_request', 'athlete', 14, 'Submitted new profile update request with 1 field(s)', '127.0.0.1', '2026-01-21 10:38:31', '2026-01-21 10:38:31'),
(357, 'athlete', 14, 'Sunita Devi', 'logout', NULL, NULL, 'Athlete logged out successfully', '127.0.0.1', '2026-01-21 10:38:33', '2026-01-21 10:38:33'),
(358, 'super_admin', 1, 'Super Administrator', 'login', NULL, NULL, 'Super Admin logged in successfully', '127.0.0.1', '2026-01-21 10:38:42', '2026-01-21 10:38:42'),
(359, 'super_admin', 1, 'Super Administrator', 'approve_profile_fields', 'athlete', 14, 'Approved fields (height) for Sunita Devi', '127.0.0.1', '2026-01-21 10:39:09', '2026-01-21 10:39:09'),
(360, 'super_admin', 1, 'Super Administrator', 'delete_profile_update', 'profile_update', 20, 'Deleted profile update for Sunita Devi', '127.0.0.1', '2026-01-21 10:51:21', '2026-01-21 10:51:21'),
(361, 'super_admin', 1, 'Super Administrator', 'delete_profile_update', 'profile_update', 1, 'Deleted profile update for Amit Kumar Yadav', '127.0.0.1', '2026-01-21 10:51:28', '2026-01-21 10:51:28'),
(362, 'super_admin', 1, 'Super Administrator', 'delete_profile_update', 'profile_update', 19, 'Deleted profile update for Mohan Lal Sharma', '127.0.0.1', '2026-01-21 10:51:39', '2026-01-21 10:51:39'),
(363, 'super_admin', 1, 'Super Administrator', 'delete_profile_update', 'profile_update', 22, 'Deleted profile update for Sunita Devi', '127.0.0.1', '2026-01-21 10:51:44', '2026-01-21 10:51:44'),
(364, 'athlete', 14, 'Sunita Devi', 'login', NULL, NULL, 'Athlete logged in successfully', '127.0.0.1', '2026-01-21 10:52:33', '2026-01-21 10:52:33'),
(365, 'athlete', 14, 'Sunita Devi', 'profile_update_request', 'athlete', 14, 'Submitted new profile update request with 3 field(s)', '127.0.0.1', '2026-01-21 10:53:07', '2026-01-21 10:53:07'),
(366, 'athlete', 14, 'Sunita Devi', 'logout', NULL, NULL, 'Athlete logged out successfully', '127.0.0.1', '2026-01-21 10:53:49', '2026-01-21 10:53:49'),
(367, 'super_admin', 1, 'Super Administrator', 'login', NULL, NULL, 'Super Admin logged in successfully', '127.0.0.1', '2026-01-21 10:53:58', '2026-01-21 10:53:58'),
(368, 'super_admin', 1, 'Super Administrator', 'approve_profile_fields', 'athlete', 14, 'Approved fields (languages) for Sunita Devi', '127.0.0.1', '2026-01-21 10:54:21', '2026-01-21 10:54:21'),
(369, 'athlete', 14, 'Sunita Devi', 'login', NULL, NULL, 'Athlete logged in successfully', '127.0.0.1', '2026-01-21 10:55:05', '2026-01-21 10:55:05'),
(370, 'athlete', 14, 'Sunita Devi', 'profile_update_request', 'athlete', 14, 'Updated existing profile update request with 3 field(s)', '127.0.0.1', '2026-01-21 10:55:40', '2026-01-21 10:55:40'),
(371, 'athlete', 14, 'Sunita Devi', 'logout', NULL, NULL, 'Athlete logged out successfully', '127.0.0.1', '2026-01-21 10:55:56', '2026-01-21 10:55:56'),
(372, 'super_admin', 1, 'Super Administrator', 'login', NULL, NULL, 'Super Admin logged in successfully', '127.0.0.1', '2026-01-21 10:56:06', '2026-01-21 10:56:06'),
(373, 'super_admin', 1, 'Super Administrator', 'approve_profile_fields', 'athlete', 14, 'Approved fields (weight) for Sunita Devi', '127.0.0.1', '2026-01-21 10:57:01', '2026-01-21 10:57:01'),
(374, 'super_admin', 1, 'Super Administrator', 'approve_profile_fields', 'athlete', 14, 'Approved fields (languages) for Sunita Devi', '127.0.0.1', '2026-01-21 10:57:20', '2026-01-21 10:57:20'),
(375, 'athlete', 14, 'Sunita Devi', 'login', NULL, NULL, 'Athlete logged in successfully', '127.0.0.1', '2026-01-21 10:57:44', '2026-01-21 10:57:44'),
(376, 'athlete', 14, 'Sunita Devi', 'profile_update_request', 'athlete', 14, 'Updated existing profile update request with 2 field(s)', '127.0.0.1', '2026-01-21 10:59:51', '2026-01-21 10:59:51'),
(377, 'athlete', 14, 'Sunita Devi', 'logout', NULL, NULL, 'Athlete logged out successfully', '127.0.0.1', '2026-01-21 11:02:34', '2026-01-21 11:02:34'),
(378, 'super_admin', 1, 'Super Administrator', 'login', NULL, NULL, 'Super Admin logged in successfully', '127.0.0.1', '2026-01-21 11:02:42', '2026-01-21 11:02:42'),
(379, 'athlete', 14, 'Sunita Devi', 'login', NULL, NULL, 'Athlete logged in successfully', '127.0.0.1', '2026-01-21 11:05:06', '2026-01-21 11:05:06'),
(380, 'athlete', 14, 'Sunita Devi', 'profile_update_request', 'athlete', 14, 'Updated existing profile update request with 4 field(s)', '127.0.0.1', '2026-01-21 11:06:55', '2026-01-21 11:06:55'),
(381, 'athlete', 14, 'Sunita Devi', 'logout', NULL, NULL, 'Athlete logged out successfully', '127.0.0.1', '2026-01-21 11:09:47', '2026-01-21 11:09:47'),
(382, 'super_admin', 1, 'Super Administrator', 'login', NULL, NULL, 'Super Admin logged in successfully', '127.0.0.1', '2026-01-21 11:09:56', '2026-01-21 11:09:56'),
(383, 'athlete', 14, 'Sunita Devi', 'login', NULL, NULL, 'Athlete logged in successfully', '127.0.0.1', '2026-01-21 11:15:31', '2026-01-21 11:15:31'),
(384, 'athlete', 14, 'Sunita Devi', 'logout', NULL, NULL, 'Athlete logged out successfully', '127.0.0.1', '2026-01-21 11:15:53', '2026-01-21 11:15:53'),
(385, 'super_admin', 1, 'Super Administrator', 'login', NULL, NULL, 'Super Admin logged in successfully', '127.0.0.1', '2026-01-21 11:16:01', '2026-01-21 11:16:01'),
(386, 'super_admin', 1, 'Super Administrator', 'delete_profile_update', 'profile_update', 23, 'Deleted profile update for Sunita Devi', '127.0.0.1', '2026-01-21 11:16:11', '2026-01-21 11:16:11'),
(387, 'athlete', 14, 'Sunita Devi', 'login', NULL, NULL, 'Athlete logged in successfully', '127.0.0.1', '2026-01-21 11:16:30', '2026-01-21 11:16:30'),
(388, 'athlete', 14, 'Sunita Devi', 'profile_update_request', 'athlete', 14, 'Submitted new profile update request with 5 field(s)', '127.0.0.1', '2026-01-21 11:17:36', '2026-01-21 11:17:36'),
(389, 'athlete', 14, 'Sunita Devi', 'logout', NULL, NULL, 'Athlete logged out successfully', '127.0.0.1', '2026-01-21 11:17:54', '2026-01-21 11:17:54'),
(390, 'super_admin', 1, 'Super Administrator', 'login', NULL, NULL, 'Super Admin logged in successfully', '127.0.0.1', '2026-01-21 11:18:01', '2026-01-21 11:18:01'),
(391, 'athlete', 14, 'Sunita Devi', 'login', NULL, NULL, 'Athlete logged in successfully', '127.0.0.1', '2026-01-21 11:19:07', '2026-01-21 11:19:07'),
(392, 'athlete', 14, 'Sunita Devi', 'profile_update_request', 'athlete', 14, 'Submitted new profile update request with 5 field(s)', '127.0.0.1', '2026-01-21 11:19:49', '2026-01-21 11:19:49'),
(393, 'athlete', 14, 'Sunita Devi', 'logout', NULL, NULL, 'Athlete logged out successfully', '127.0.0.1', '2026-01-21 11:20:50', '2026-01-21 11:20:50'),
(394, 'super_admin', 1, 'Super Administrator', 'login', NULL, NULL, 'Super Admin logged in successfully', '127.0.0.1', '2026-01-21 11:20:58', '2026-01-21 11:20:58'),
(395, 'athlete', 14, 'Sunita Devi', 'login', NULL, NULL, 'Athlete logged in successfully', '127.0.0.1', '2026-01-21 11:23:10', '2026-01-21 11:23:10'),
(396, 'athlete', 14, 'Sunita Devi', 'profile_update_request', 'athlete', 14, 'Updated existing profile update request with 1 field(s)', '127.0.0.1', '2026-01-21 11:24:10', '2026-01-21 11:24:10'),
(397, 'athlete', 14, 'Sunita Devi', 'logout', NULL, NULL, 'Athlete logged out successfully', '127.0.0.1', '2026-01-21 11:24:16', '2026-01-21 11:24:16'),
(398, 'super_admin', 1, 'Super Administrator', 'login', NULL, NULL, 'Super Admin logged in successfully', '127.0.0.1', '2026-01-21 11:24:24', '2026-01-21 11:24:24'),
(399, 'athlete', 14, 'Sunita Devi', 'login', NULL, NULL, 'Athlete logged in successfully', '127.0.0.1', '2026-01-21 11:26:27', '2026-01-21 11:26:27'),
(400, 'athlete', 14, 'Sunita Devi', 'profile_update_request', 'athlete', 14, 'Submitted new profile update request with 3 field(s)', '127.0.0.1', '2026-01-21 11:27:07', '2026-01-21 11:27:07'),
(401, 'athlete', 14, 'Sunita Devi', 'logout', NULL, NULL, 'Athlete logged out successfully', '127.0.0.1', '2026-01-21 11:27:28', '2026-01-21 11:27:28'),
(402, 'super_admin', 1, 'Super Administrator', 'login', NULL, NULL, 'Super Admin logged in successfully', '127.0.0.1', '2026-01-21 11:27:35', '2026-01-21 11:27:35'),
(403, 'athlete', 14, 'Sunita Devi', 'login', NULL, NULL, 'Athlete logged in successfully', '127.0.0.1', '2026-01-21 11:29:09', '2026-01-21 11:29:09'),
(404, 'athlete', 14, 'Sunita Devi', 'profile_update_request', 'athlete', 14, 'Updated existing profile update request with 1 field(s)', '127.0.0.1', '2026-01-21 11:29:25', '2026-01-21 11:29:25'),
(405, 'athlete', 14, 'Sunita Devi', 'logout', NULL, NULL, 'Athlete logged out successfully', '127.0.0.1', '2026-01-21 11:41:00', '2026-01-21 11:41:00'),
(406, 'super_admin', 1, 'Super Administrator', 'login', NULL, NULL, 'Super Admin logged in successfully', '127.0.0.1', '2026-01-21 11:41:09', '2026-01-21 11:41:09'),
(407, 'super_admin', 1, 'Super Administrator', 'login', NULL, NULL, 'Super Admin logged in successfully', '127.0.0.1', '2026-01-21 11:45:06', '2026-01-21 11:45:06'),
(408, 'athlete', 14, 'Sunita Devi', 'login', NULL, NULL, 'Athlete logged in successfully', '127.0.0.1', '2026-01-21 11:55:01', '2026-01-21 11:55:01'),
(409, 'athlete', 14, 'Sunita Devi', 'logout', NULL, NULL, 'Athlete logged out successfully', '127.0.0.1', '2026-01-21 12:23:47', '2026-01-21 12:23:47'),
(410, 'super_admin', 1, 'Super Administrator', 'login', NULL, NULL, 'Super Admin logged in successfully', '127.0.0.1', '2026-01-21 12:23:55', '2026-01-21 12:23:55'),
(411, 'super_admin', 1, 'Super Administrator', 'delete_profile_update', 'profile_update', 26, 'Deleted profile update for Sunita Devi', '127.0.0.1', '2026-01-21 12:24:04', '2026-01-21 12:24:04'),
(412, 'athlete', 14, 'Sunita Devi', 'login', NULL, NULL, 'Athlete logged in successfully', '127.0.0.1', '2026-01-21 12:24:23', '2026-01-21 12:24:23'),
(413, 'athlete', 14, 'Sunita Devi', 'login', NULL, NULL, 'Athlete logged in successfully', '127.0.0.1', '2026-01-22 04:11:12', '2026-01-22 04:11:12'),
(414, 'athlete', 14, 'Sunita Devi', 'profile_update_request', 'athlete', 14, 'Submitted new profile update request with 3 field(s)', '127.0.0.1', '2026-01-22 04:23:55', '2026-01-22 04:23:55'),
(415, 'athlete', 14, 'Sunita Devi', 'profile_update_request', 'athlete', 14, 'Updated existing profile update request with 3 field(s)', '127.0.0.1', '2026-01-22 04:24:29', '2026-01-22 04:24:29'),
(416, 'athlete', 14, 'Sunita Devi', 'logout', NULL, NULL, 'Athlete logged out successfully', '127.0.0.1', '2026-01-22 04:24:43', '2026-01-22 04:24:43'),
(417, 'super_admin', 1, 'Super Administrator', 'login', NULL, NULL, 'Super Admin logged in successfully', '127.0.0.1', '2026-01-22 04:24:53', '2026-01-22 04:24:53'),
(418, 'athlete', 14, 'Sunita Devi', 'login', NULL, NULL, 'Athlete logged in successfully', '127.0.0.1', '2026-01-22 04:30:20', '2026-01-22 04:30:20'),
(419, 'athlete', 14, 'Sunita Devi', 'profile_update_request', 'athlete', 14, 'Updated existing profile update request with 2 field(s)', '127.0.0.1', '2026-01-22 04:30:43', '2026-01-22 04:30:43'),
(420, 'athlete', 14, 'Sunita Devi', 'logout', NULL, NULL, 'Athlete logged out successfully', '127.0.0.1', '2026-01-22 04:30:48', '2026-01-22 04:30:48'),
(421, 'super_admin', 1, 'Super Administrator', 'login', NULL, NULL, 'Super Admin logged in successfully', '127.0.0.1', '2026-01-22 04:30:55', '2026-01-22 04:30:55'),
(422, 'athlete', 14, 'Sunita Devi', 'login', NULL, NULL, 'Athlete logged in successfully', '127.0.0.1', '2026-01-22 04:31:43', '2026-01-22 04:31:43'),
(423, 'athlete', 14, 'Sunita Devi', 'contact_change_request', 'athlete', 14, 'Contact Change Request: email change from \'sunita.devi@biharsports.in\' to \'me@gmail.com\' | IP: 127.0.0.1 | User: Sunita Devi (ID: 14)', '127.0.0.1', '2026-01-22 05:27:15', '2026-01-22 05:27:15'),
(424, 'athlete', 14, 'Sunita Devi', 'profile_update_request', 'athlete', 14, 'Submitted new profile update request with 3 field(s)', '127.0.0.1', '2026-01-22 05:40:54', '2026-01-22 05:40:54'),
(425, 'athlete', 14, 'Sunita Devi', 'logout', NULL, NULL, 'Athlete logged out successfully', '127.0.0.1', '2026-01-22 05:41:04', '2026-01-22 05:41:04'),
(426, 'super_admin', 1, 'Super Administrator', 'login', NULL, NULL, 'Super Admin logged in successfully', '127.0.0.1', '2026-01-22 05:41:13', '2026-01-22 05:41:13'),
(427, 'super_admin', 1, 'Super Administrator', 'login', NULL, NULL, 'Super Admin logged in successfully', '127.0.0.1', '2026-01-22 05:45:02', '2026-01-22 05:45:02'),
(428, 'athlete', 14, 'Sunita Devi', 'login', NULL, NULL, 'Athlete logged in successfully', '127.0.0.1', '2026-01-22 06:05:41', '2026-01-22 06:05:41'),
(429, 'athlete', 14, 'Sunita Devi', 'logout', NULL, NULL, 'Athlete logged out successfully', '127.0.0.1', '2026-01-22 07:18:15', '2026-01-22 07:18:15'),
(430, 'super_admin', 1, 'Super Administrator', 'login', NULL, NULL, 'Super Admin logged in successfully', '127.0.0.1', '2026-01-22 07:18:21', '2026-01-22 07:18:21'),
(431, 'athlete', 14, 'Sunita Devi', 'login', NULL, NULL, 'Athlete logged in successfully', '127.0.0.1', '2026-01-22 07:23:29', '2026-01-22 07:23:29'),
(432, 'athlete', 14, 'Sunita Devi', 'logout', NULL, NULL, 'Athlete logged out successfully', '127.0.0.1', '2026-01-22 07:26:31', '2026-01-22 07:26:31'),
(433, 'super_admin', 1, 'Super Administrator', 'login', NULL, NULL, 'Super Admin logged in successfully', '127.0.0.1', '2026-01-22 07:26:38', '2026-01-22 07:26:38'),
(434, 'super_admin', 1, 'Super Administrator', 'update', 'athlete', 21, 'Updated Athlete: Mohan Lal Sharma', '127.0.0.1', '2026-01-22 07:30:43', '2026-01-22 07:30:43'),
(435, 'super_admin', 1, 'Super Administrator', 'login', NULL, NULL, 'Super Admin logged in successfully', '127.0.0.1', '2026-01-22 07:32:18', '2026-01-22 07:32:18'),
(436, 'super_admin', 1, 'Super Administrator', 'update', 'athlete', 14, 'Updated Athlete: Sunita Devi', '127.0.0.1', '2026-01-22 07:33:43', '2026-01-22 07:33:43'),
(437, 'athlete', 14, 'Sunita Devi', 'login', NULL, NULL, 'Athlete logged in successfully', '127.0.0.1', '2026-01-22 07:34:47', '2026-01-22 07:34:47'),
(438, 'athlete', 14, 'Sunita Devi', 'logout', NULL, NULL, 'Athlete logged out successfully', '127.0.0.1', '2026-01-22 07:37:01', '2026-01-22 07:37:01'),
(439, 'super_admin', 1, 'Super Administrator', 'login', NULL, NULL, 'Super Admin logged in successfully', '127.0.0.1', '2026-01-22 07:37:08', '2026-01-22 07:37:08'),
(440, 'super_admin', 1, 'Super Administrator', 'update', 'athlete', 14, 'Updated Athlete: Sunita Devi', '127.0.0.1', '2026-01-22 07:39:30', '2026-01-22 07:39:30'),
(441, 'super_admin', 1, 'Super Administrator', 'update', 'athlete', 14, 'Updated Athlete: Sunita Devi', '127.0.0.1', '2026-01-22 07:42:16', '2026-01-22 07:42:16'),
(442, 'athlete', 14, 'Sunita Devi', 'login', NULL, NULL, 'Athlete logged in successfully', '127.0.0.1', '2026-01-22 07:43:00', '2026-01-22 07:43:00'),
(443, 'athlete', 14, 'Sunita Devi', 'logout', NULL, NULL, 'Athlete logged out successfully', '127.0.0.1', '2026-01-22 07:46:35', '2026-01-22 07:46:35'),
(444, 'super_admin', 1, 'Super Administrator', 'login', NULL, NULL, 'Super Admin logged in successfully', '127.0.0.1', '2026-01-22 07:46:43', '2026-01-22 07:46:43'),
(445, 'super_admin', 1, 'Super Administrator', 'update', 'athlete', 14, 'Updated Athlete: Sunita Devi', '127.0.0.1', '2026-01-22 07:51:59', '2026-01-22 07:51:59'),
(446, 'athlete', 14, 'Sunita Devi', 'login', NULL, NULL, 'Athlete logged in successfully', '127.0.0.1', '2026-01-22 07:52:20', '2026-01-22 07:52:20'),
(447, 'athlete', 14, 'Sunita Devi', 'logout', NULL, NULL, 'Athlete logged out successfully', '127.0.0.1', '2026-01-22 08:02:11', '2026-01-22 08:02:11'),
(448, 'super_admin', 1, 'Super Administrator', 'login', NULL, NULL, 'Super Admin logged in successfully', '127.0.0.1', '2026-01-22 08:02:20', '2026-01-22 08:02:20'),
(449, 'super_admin', 1, 'Super Administrator', 'download_template', 'athletes', NULL, 'Downloaded athletes import template', '127.0.0.1', '2026-01-22 08:23:37', '2026-01-22 08:23:37'),
(450, 'super_admin', 1, 'Super Administrator', 'export', 'athletes', NULL, 'Export athletes - 7 records - File: all-athletes-2026-01-22.xlsx', '127.0.0.1', '2026-01-22 08:24:43', '2026-01-22 08:24:43'),
(451, 'athlete', 14, 'Sunita Devi', 'login', NULL, NULL, 'Athlete logged in successfully', '127.0.0.1', '2026-01-22 10:13:13', '2026-01-22 10:13:13'),
(452, 'athlete', 14, 'Sunita Devi', 'logout', NULL, NULL, 'Athlete logged out successfully', '127.0.0.1', '2026-01-22 10:15:19', '2026-01-22 10:15:19'),
(453, 'state_admin', 1, 'All India Chess Federation', 'login', NULL, NULL, 'Federation Admin logged in successfully', '127.0.0.1', '2026-01-22 10:17:29', '2026-01-22 10:17:29'),
(454, 'athlete', 14, 'Sunita Devi', 'login', NULL, NULL, 'Athlete logged in successfully', '127.0.0.1', '2026-01-22 10:25:40', '2026-01-22 10:25:40'),
(455, 'athlete', 14, 'Sunita Devi', 'logout', NULL, NULL, 'Athlete logged out successfully', '127.0.0.1', '2026-01-22 10:43:32', '2026-01-22 10:43:32'),
(456, 'super_admin', 1, 'Super Administrator', 'login', NULL, NULL, 'Super Admin logged in successfully', '127.0.0.1', '2026-01-22 10:43:40', '2026-01-22 10:43:40'),
(457, 'athlete', 14, 'Sunita Devi', 'login', NULL, NULL, 'Athlete logged in successfully', '127.0.0.1', '2026-01-22 10:52:58', '2026-01-22 10:52:58'),
(458, 'athlete', 14, 'Sunita Devi', 'logout', NULL, NULL, 'Athlete logged out successfully', '127.0.0.1', '2026-01-22 11:03:16', '2026-01-22 11:03:16'),
(459, 'super_admin', 1, 'Super Administrator', 'login', NULL, NULL, 'Super Admin logged in successfully', '127.0.0.1', '2026-01-22 11:03:25', '2026-01-22 11:03:25'),
(460, 'state_admin', 7, 'Volleyball Federation of India', 'login', NULL, NULL, 'Federation Admin logged in successfully', '127.0.0.1', '2026-01-22 11:28:21', '2026-01-22 11:28:21'),
(461, 'super_admin', 1, 'Super Administrator', 'login', NULL, NULL, 'Super Admin logged in successfully', '127.0.0.1', '2026-01-22 11:31:30', '2026-01-22 11:31:30'),
(462, 'athlete', 14, 'Sunita Devi', 'login', NULL, NULL, 'Athlete logged in successfully', '127.0.0.1', '2026-01-22 12:18:12', '2026-01-22 12:18:12'),
(463, 'athlete', 14, 'Sunita Devi', 'logout', NULL, NULL, 'Athlete logged out successfully', '127.0.0.1', '2026-01-22 12:18:49', '2026-01-22 12:18:49'),
(464, 'state_admin', 1, 'All India Chess Federation', 'login', NULL, NULL, 'Federation Admin logged in successfully', '127.0.0.1', '2026-01-22 12:18:58', '2026-01-22 12:18:58'),
(465, 'super_admin', 1, 'Super Administrator', 'login', NULL, NULL, 'Super Admin logged in successfully', '127.0.0.1', '2026-01-22 12:25:41', '2026-01-22 12:25:41'),
(466, 'super_admin', 1, 'Super Administrator', 'suspend', 'athlete', 13, 'Athlete suspended: Amit Kumar Yadav', '127.0.0.1', '2026-01-23 05:28:09', '2026-01-23 05:28:09'),
(467, 'super_admin', 1, 'Super Administrator', 'unsuspend', 'athlete', 13, 'Athlete unsuspended: Amit Kumar Yadav', '127.0.0.1', '2026-01-23 05:28:30', '2026-01-23 05:28:30'),
(468, 'state_admin', 1, 'All India Chess Federation', 'login', NULL, NULL, 'Federation Admin logged in successfully', '127.0.0.1', '2026-01-23 05:30:49', '2026-01-23 05:30:49'),
(469, 'super_admin', 1, 'Super Administrator', 'login', NULL, NULL, 'Super Admin logged in successfully', '127.0.0.1', '2026-01-23 05:39:17', '2026-01-23 05:39:17'),
(470, 'state_admin', 1, 'All India Chess Federation', 'login', NULL, NULL, 'Federation Admin logged in successfully', '127.0.0.1', '2026-01-23 07:26:54', '2026-01-23 07:26:54'),
(471, 'state_admin', 1, 'All India Chess Federation', 'login', NULL, NULL, 'Federation Admin logged in successfully', '127.0.0.1', '2026-01-23 07:43:16', '2026-01-23 07:43:16'),
(472, 'super_admin', 1, 'Super Administrator', 'login', NULL, NULL, 'Super Admin logged in successfully', '127.0.0.1', '2026-01-23 07:44:18', '2026-01-23 07:44:18'),
(473, 'state_admin', 1, 'All India Chess Federation', 'login', NULL, NULL, 'Federation Admin logged in successfully', '127.0.0.1', '2026-01-23 07:49:38', '2026-01-23 07:49:38'),
(474, 'state_admin', 1, 'All India Chess Federation', 'login', NULL, NULL, 'Federation Admin logged in successfully', '127.0.0.1', '2026-01-23 08:08:51', '2026-01-23 08:08:51'),
(475, 'state_admin', 1, 'All India Chess Federation', 'login', NULL, NULL, 'Federation Admin logged in successfully', '127.0.0.1', '2026-01-23 09:51:48', '2026-01-23 09:51:48'),
(476, 'state_admin', 1, 'All India Chess Federation', 'login', NULL, NULL, 'Federation Admin logged in successfully', '127.0.0.1', '2026-01-23 10:31:07', '2026-01-23 10:31:07'),
(477, 'state_admin', 1, 'All India Chess Federation', 'login', NULL, NULL, 'Federation Admin logged in successfully', '127.0.0.1', '2026-01-23 10:32:10', '2026-01-23 10:32:10'),
(478, 'state_admin', 1, 'All India Chess Federation', 'login', NULL, NULL, 'Federation Admin logged in successfully', '127.0.0.1', '2026-01-23 11:28:28', '2026-01-23 11:28:28'),
(479, 'super_admin', 1, 'Super Administrator', 'login', NULL, NULL, 'Super Admin logged in successfully', '127.0.0.1', '2026-01-23 11:47:22', '2026-01-23 11:47:22'),
(480, 'athlete', 14, 'Sunita Devi', 'login', NULL, NULL, 'Athlete logged in successfully', '127.0.0.1', '2026-01-24 05:19:48', '2026-01-24 05:19:48'),
(481, 'athlete', 14, 'Sunita Devi', 'logout', NULL, NULL, 'Athlete logged out successfully', '127.0.0.1', '2026-01-24 05:19:51', '2026-01-24 05:19:51'),
(482, 'super_admin', 1, 'Super Administrator', 'login', NULL, NULL, 'Super Admin logged in successfully', '127.0.0.1', '2026-01-24 05:36:30', '2026-01-24 05:36:30'),
(483, 'super_admin', 1, 'Super Administrator', 'login', NULL, NULL, 'Super Admin logged in successfully', '127.0.0.1', '2026-01-24 05:42:56', '2026-01-24 05:42:56'),
(484, 'super_admin', 1, 'Super Administrator', 'login', NULL, NULL, 'Super Admin logged in successfully', '127.0.0.1', '2026-01-24 07:56:11', '2026-01-24 07:56:11'),
(485, 'athlete', 24, 'Sandeep Kumar Goswami', 'verify_kyc', 'athlete', 24, 'Completed KYC verification', '127.0.0.1', '2026-01-24 07:58:40', '2026-01-24 07:58:40'),
(486, 'athlete', 24, 'Sandeep Kumar Goswami', 'save_state_documents', 'athlete', 24, 'Saved state selection and documents', '127.0.0.1', '2026-01-24 08:00:34', '2026-01-24 08:00:34'),
(487, 'athlete', 24, 'Sandeep Kumar Goswami', 'submit_for_approval', 'athlete', 24, 'Submitted registration for admin approval', '127.0.0.1', '2026-01-24 08:00:45', '2026-01-24 08:00:45'),
(488, 'athlete', 24, 'Sandeep Kumar Goswami', 'logout', NULL, NULL, 'Athlete logged out successfully', '127.0.0.1', '2026-01-24 08:01:19', '2026-01-24 08:01:19'),
(489, 'super_admin', 1, 'Super Administrator', 'login', NULL, NULL, 'Super Admin logged in successfully', '127.0.0.1', '2026-01-24 08:01:27', '2026-01-24 08:01:27'),
(490, 'super_admin', 1, 'Super Administrator', 'approve', 'athlete', 24, 'Approved Athlete: Sandeep Kumar Goswami', '127.0.0.1', '2026-01-24 08:01:50', '2026-01-24 08:01:50'),
(491, 'super_admin', 1, 'Super Administrator', 'login', NULL, NULL, 'Super Admin logged in successfully', '127.0.0.1', '2026-01-24 11:38:00', '2026-01-24 11:38:00'),
(492, 'athlete', 25, 'sandeep', 'logout', NULL, NULL, 'Athlete logged out successfully', '127.0.0.1', '2026-01-24 12:04:28', '2026-01-24 12:04:28'),
(493, 'super_admin', 1, 'Super Administrator', 'login', NULL, NULL, 'Super Admin logged in successfully', '127.0.0.1', '2026-01-24 12:04:44', '2026-01-24 12:04:44'),
(494, 'super_admin', 1, 'Super Administrator', 'delete', 'athlete', 25, 'Deleted Athlete: sandeep (mesandeepk030696@gmail.com)', '127.0.0.1', '2026-01-24 12:05:13', '2026-01-24 12:05:13'),
(495, 'super_admin', 1, 'Super Administrator', 'login', NULL, NULL, 'Super Admin logged in successfully', '127.0.0.1', '2026-01-24 12:36:30', '2026-01-24 12:36:30'),
(496, 'super_admin', 1, 'Super Administrator', 'login', NULL, NULL, 'Super Admin logged in successfully', '127.0.0.1', '2026-01-27 04:40:37', '2026-01-27 04:40:37'),
(497, 'super_admin', 1, 'Super Administrator', 'login', NULL, NULL, 'Super Admin logged in successfully', '127.0.0.1', '2026-02-07 07:27:04', '2026-02-07 07:27:04');

-- --------------------------------------------------------

--
-- Table structure for table `tournaments`
--

CREATE TABLE `tournaments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `unique_id` varchar(255) NOT NULL,
  `state_admin_id` bigint(20) UNSIGNED NOT NULL,
  `tournament_type` enum('national','international') NOT NULL,
  `name` varchar(255) NOT NULL,
  `edition` varchar(255) DEFAULT NULL,
  `year` year(4) NOT NULL,
  `sports` varchar(255) NOT NULL,
  `category` varchar(255) NOT NULL,
  `age_category` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`age_category`)),
  `start_date` date NOT NULL,
  `end_date` date NOT NULL,
  `country` varchar(255) NOT NULL,
  `state` varchar(255) NOT NULL,
  `city` varchar(255) NOT NULL,
  `venue` varchar(255) DEFAULT NULL COMMENT 'Tournament venue/stadium name',
  `kit_details` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL COMMENT 'Kit and equipment details for tournament' CHECK (json_valid(`kit_details`)),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tournaments`
--

INSERT INTO `tournaments` (`id`, `unique_id`, `state_admin_id`, `tournament_type`, `name`, `edition`, `year`, `sports`, `category`, `age_category`, `start_date`, `end_date`, `country`, `state`, `city`, `venue`, `kit_details`, `created_at`, `updated_at`) VALUES
(1, 'TRN000001', 1, 'national', 'All India Chess', '1st edition', '2025', 'chess', 'Senior', '[\"Above 21\"]', '2026-01-25', '2026-02-01', 'India', 'Bihar', 'Patna', 'Muzaffarpur National Statidum', '[{\"item\":\"Tshirt\",\"size\":\"medium\",\"brand\":\"nike\",\"notes\":\"Blue\"}]', '2025-12-09 02:18:31', '2026-01-15 11:37:43'),
(2, 'TRN000002', 1, 'national', 'Chess Championship', '2nd', '2025', 'chess', 'Senior', '[\"Below 21\"]', '2025-12-10', '2025-12-15', 'India', 'Bihar', 'Muzaffarpur', 'Muzaffarpur National Statidum', '[{\"item\":\"Tshirt\",\"size\":\"medium\",\"brand\":\"nike\",\"notes\":\"Blue\"}]', '2025-12-09 02:37:28', '2026-01-15 09:22:41'),
(3, 'TRN000003', 1, 'national', 'Chess Federation of india', '3rd', '2025', 'chess', 'Senior', '[\"Above 21\",\"above 16\"]', '2025-12-13', '2025-12-18', 'India', 'Bihar', 'Muzaffarpur', 'Muzaffarpur National Statidum', '[{\"item\":\"Tshirt\",\"size\":\"medium\",\"brand\":\"nike\",\"notes\":\"Blue\"}]', '2025-12-13 03:21:02', '2026-01-15 11:37:21'),
(4, 'TRN000004', 1, 'national', 'hello chess', '4th', '2025', 'chess', 'Senior', '[\"Below 21\",\"Above 21\"]', '2025-12-14', '2025-12-25', 'India', 'Bihar', 'Bhagalpur', 'Muzaffarpur National Statidum', '[{\"item\":\"Tshirt\",\"size\":\"M\",\"brand\":\"Nike\",\"notes\":\"Blue\"}]', '2025-12-14 05:27:58', '2026-01-15 11:37:01'),
(6, 'TRN000005', 1, 'national', 'Asian Games Federation', '2nd', '2026', 'chess', 'Senior', '[\"Below 21\",\"Above 21\",\"above 16\"]', '2026-01-20', '2026-01-24', 'India', 'Bihar', 'Muzaffarpur', 'Muzaffarpur National Statidum', '[{\"item\":\"Tshirt\",\"size\":\"M\",\"brand\":\"Nike\",\"notes\":\"Blue\"},{\"item\":\"Shoes\",\"size\":\"7\",\"brand\":\"Adidas\",\"notes\":\"Black\"}]', '2026-01-15 07:16:46', '2026-01-15 07:16:46'),
(7, 'TRN000006', 7, 'national', 'Tournament Name', '2nd', '2026', 'volleyball', 'Youth', '[\"above 15\"]', '2026-01-17', '2026-01-20', 'India', 'Bihar', 'Gaya', 'Gaya National Statidum', '[{\"item\":\"Tshirt\",\"size\":\"M\",\"brand\":\"Nike\",\"notes\":\"Blue\"}]', '2026-01-16 04:44:19', '2026-01-16 04:44:19');

-- --------------------------------------------------------

--
-- Table structure for table `t_events`
--

CREATE TABLE `t_events` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tournament_id` bigint(20) UNSIGNED NOT NULL,
  `tournament_name` varchar(255) NOT NULL,
  `sport` varchar(255) NOT NULL,
  `events` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`events`)),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `t_events`
--

INSERT INTO `t_events` (`id`, `tournament_id`, `tournament_name`, `sport`, `events`, `created_at`, `updated_at`) VALUES
(1, 1, 'All India Chess', 'Chess', '[\"Rapid Chess\",\"Blitz Chess\",\"Classical Chess\"]', '2025-12-09 03:25:02', '2026-01-14 07:06:46'),
(2, 3, 'Chess Federation of india', 'Chess', '[\"Open Category\",\"Junior Category\",\"Senior Category\"]', '2025-12-13 03:21:18', '2026-01-14 07:06:46'),
(3, 4, 'hello chess', 'Chess', '[\"Beginner Level\",\"Intermediate Level\",\"Advanced Level\"]', '2025-12-14 05:28:26', '2026-01-14 07:06:46'),
(4, 1, 'Bihar State Cricket Championship', 'Cricket', '[\"T20 Match\",\"One Day Match\",\"Test Match\"]', '2026-01-14 07:05:57', '2026-01-14 07:05:57'),
(5, 2, 'Chess Championship', 'Chess', '[\"Individual\",\"Team Event\",\"Women Category\"]', '2026-01-14 07:05:57', '2026-01-14 07:06:46'),
(6, 3, 'South Asian Hockey Championship', 'Hockey', '[\"Men\'s Hockey\",\"Women\'s Hockey\",\"Junior Hockey\"]', '2026-01-14 07:05:57', '2026-01-14 07:05:57'),
(7, 4, 'Bihar Athletics Meet', 'Athletics', '[\"100m Sprint\",\"200m Sprint\",\"400m Sprint\",\"Long Jump\",\"High Jump\",\"Shot Put\"]', '2026-01-14 07:05:57', '2026-01-14 07:05:57'),
(9, 6, 'Asian Games Federation', 'chess', '[\"Asian Games\"]', '2026-01-15 07:27:19', '2026-01-15 07:27:19');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `aadhaar_otps`
--
ALTER TABLE `aadhaar_otps`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `aadhaar_otps_ref_id_unique` (`ref_id`),
  ADD KEY `aadhaar_otps_ref_id_expires_at_index` (`ref_id`,`expires_at`);

--
-- Indexes for table `academies`
--
ALTER TABLE `academies`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `academies_email_unique` (`email`),
  ADD UNIQUE KEY `academies_unique_id_unique` (`unique_id`),
  ADD UNIQUE KEY `academies_phone_unique` (`phone`),
  ADD KEY `academies_state_id_district_index` (`state_id`,`district`);

--
-- Indexes for table `academy_athletes`
--
ALTER TABLE `academy_athletes`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `academy_athletes_mobile_unique` (`mobile`),
  ADD KEY `academy_athletes_state_id_foreign` (`state_id`),
  ADD KEY `academy_athletes_transferred_from_academy_id_foreign` (`transferred_from_academy_id`),
  ADD KEY `academy_athletes_academy_id_status_index` (`academy_id`,`status`);

--
-- Indexes for table `academy_coaches`
--
ALTER TABLE `academy_coaches`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `academy_coaches_mobile_unique` (`mobile`),
  ADD KEY `academy_coaches_transferred_from_academy_id_foreign` (`transferred_from_academy_id`),
  ADD KEY `academy_coaches_state_id_foreign` (`state_id`),
  ADD KEY `academy_coaches_academy_id_status_index` (`academy_id`,`status`);

--
-- Indexes for table `academy_scientists`
--
ALTER TABLE `academy_scientists`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `academy_scientists_mobile_unique` (`mobile`),
  ADD KEY `academy_scientists_transferred_from_academy_id_foreign` (`transferred_from_academy_id`),
  ADD KEY `academy_scientists_state_id_foreign` (`state_id`),
  ADD KEY `academy_scientists_academy_id_status_index` (`academy_id`,`status`);

--
-- Indexes for table `athletes`
--
ALTER TABLE `athletes`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `athletes_email_unique` (`email`),
  ADD UNIQUE KEY `athletes_unique_id_unique` (`unique_id`),
  ADD UNIQUE KEY `athletes_phone_unique` (`phone`),
  ADD KEY `athletes_state_admin_id_foreign` (`state_admin_id`),
  ADD KEY `athletes_state_id_aadhaar_status_index` (`state_id`,`aadhaar_status`),
  ADD KEY `athletes_role_status_index` (`role`,`status`),
  ADD KEY `athletes_approved_by_foreign` (`approved_by`),
  ADD KEY `idx_athlete_status_suspension` (`status`,`is_suspended`),
  ADD KEY `idx_athlete_rejected_state` (`is_rejected`,`state_id`),
  ADD KEY `idx_athlete_approval_kyc` (`is_approved`,`aadhaar_status`),
  ADD KEY `idx_athlete_created_state` (`created_at`,`state_id`),
  ADD KEY `idx_athlete_email` (`email`),
  ADD KEY `idx_athlete_name` (`name`),
  ADD KEY `idx_athlete_kyc_approval` (`aadhaar_status`,`is_approved`),
  ADD KEY `idx_athlete_source` (`source`),
  ADD KEY `athletes_academy_id_foreign` (`academy_id`),
  ADD KEY `athletes_coach_id_foreign` (`coach_id`);

--
-- Indexes for table `athlete_logs`
--
ALTER TABLE `athlete_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `athlete_logs_user_id_action_created_at_index` (`user_id`,`action`,`created_at`),
  ADD KEY `idx_athlete_logs_date_user` (`created_at`,`user_id`);

--
-- Indexes for table `athlete_profile_updates`
--
ALTER TABLE `athlete_profile_updates`
  ADD PRIMARY KEY (`id`),
  ADD KEY `athlete_profile_updates_athlete_id_status_index` (`athlete_id`);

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
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `categories_unique_id_unique` (`unique_id`),
  ADD KEY `categories_age_category_id_foreign` (`age_category_id`),
  ADD KEY `categories_state_admin_id_foreign` (`state_admin_id`);

--
-- Indexes for table `contact_change_requests`
--
ALTER TABLE `contact_change_requests`
  ADD PRIMARY KEY (`id`),
  ADD KEY `contact_change_requests_user_type_user_id_field_type_index` (`user_type`,`user_id`,`field_type`),
  ADD KEY `contact_change_requests_status_otp_expires_at_index` (`status`,`otp_expires_at`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `federations`
--
ALTER TABLE `federations`
  ADD PRIMARY KEY (`id`);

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
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `officers`
--
ALTER TABLE `officers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `officers_email_unique` (`email`),
  ADD UNIQUE KEY `officers_phone_unique` (`phone`),
  ADD KEY `officers_federation_admin_id_foreign` (`federation_admin_id`);

--
-- Indexes for table `officer_proposals`
--
ALTER TABLE `officer_proposals`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `officer_proposals_officer_proposal_id_unique` (`officer_proposal_id`),
  ADD KEY `officer_proposals_original_proposal_id_foreign` (`original_proposal_id`),
  ADD KEY `officer_proposals_officer_id_foreign` (`officer_id`),
  ADD KEY `officer_proposals_tournament_id_foreign` (`tournament_id`);

--
-- Indexes for table `otp_verifications`
--
ALTER TABLE `otp_verifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `otp_verifications_identifier_type_index` (`identifier`,`type`);

--
-- Indexes for table `password_resets`
--
ALTER TABLE `password_resets`
  ADD PRIMARY KEY (`id`),
  ADD KEY `password_resets_email_user_type_index` (`email`,`user_type`);

--
-- Indexes for table `permissions`
--
ALTER TABLE `permissions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `permissions_name_unique` (`name`);

--
-- Indexes for table `permission_role`
--
ALTER TABLE `permission_role`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `permission_role_permission_id_role_id_unique` (`permission_id`,`role_id`),
  ADD KEY `permission_role_role_id_foreign` (`role_id`);

--
-- Indexes for table `proposals`
--
ALTER TABLE `proposals`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `proposals_proposal_id_unique` (`proposal_id`),
  ADD KEY `proposals_state_admin_id_foreign` (`state_admin_id`),
  ADD KEY `proposals_tournament_id_foreign` (`tournament_id`);

--
-- Indexes for table `proposal_budget_details`
--
ALTER TABLE `proposal_budget_details`
  ADD PRIMARY KEY (`id`),
  ADD KEY `proposal_budget_details_proposal_id_foreign` (`proposal_id`);

--
-- Indexes for table `proposal_return_comments`
--
ALTER TABLE `proposal_return_comments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `proposal_return_comments_proposal_id_foreign` (`proposal_id`),
  ADD KEY `proposal_return_comments_officer_id_foreign` (`officer_id`);

--
-- Indexes for table `proposal_stakeholders`
--
ALTER TABLE `proposal_stakeholders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `proposal_stakeholders_proposal_id_foreign` (`proposal_id`),
  ADD KEY `proposal_stakeholders_athlete_id_foreign` (`athlete_id`);

--
-- Indexes for table `rejected_athletes`
--
ALTER TABLE `rejected_athletes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `rejected_athletes_state_id_foreign` (`state_id`),
  ADD KEY `idx_rejected_date_state` (`rejected_at`,`state_id`);

--
-- Indexes for table `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `roles_name_unique` (`name`);

--
-- Indexes for table `role_athlete`
--
ALTER TABLE `role_athlete`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `role_athlete_role_id_athlete_id_unique` (`role_id`,`athlete_id`),
  ADD KEY `role_athlete_athlete_id_foreign` (`athlete_id`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `states`
--
ALTER TABLE `states`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `states_code_unique` (`code`);

--
-- Indexes for table `state_admins`
--
ALTER TABLE `state_admins`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `state_admins_email_unique` (`email`),
  ADD UNIQUE KEY `state_admins_unique_id_unique` (`unique_id`),
  ADD UNIQUE KEY `state_admins_phone_unique` (`phone`),
  ADD KEY `state_admins_super_admin_id_foreign` (`super_admin_id`),
  ADD KEY `state_admins_role_id_foreign` (`role_id`),
  ADD KEY `state_admins_federation_id_foreign` (`federation_id`);

--
-- Indexes for table `state_admin_documents`
--
ALTER TABLE `state_admin_documents`
  ADD PRIMARY KEY (`id`),
  ADD KEY `state_admin_documents_state_admin_id_foreign` (`state_admin_id`);

--
-- Indexes for table `state_admin_logs`
--
ALTER TABLE `state_admin_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `state_admin_logs_user_id_action_created_at_index` (`user_id`,`action`,`created_at`),
  ADD KEY `idx_state_logs_date_action` (`created_at`,`action`);

--
-- Indexes for table `super_admins`
--
ALTER TABLE `super_admins`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `super_admins_email_unique` (`email`),
  ADD UNIQUE KEY `super_admins_unique_id_unique` (`unique_id`),
  ADD UNIQUE KEY `super_admins_phone_unique` (`phone`),
  ADD KEY `super_admins_role_id_foreign` (`role_id`);

--
-- Indexes for table `super_admin_logs`
--
ALTER TABLE `super_admin_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `super_admin_logs_user_id_action_created_at_index` (`user_id`,`action`,`created_at`),
  ADD KEY `idx_super_logs_date_action` (`created_at`,`action`);

--
-- Indexes for table `system_activity_logs`
--
ALTER TABLE `system_activity_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `system_activity_logs_user_type_action_created_at_index` (`user_type`,`action`,`created_at`),
  ADD KEY `system_activity_logs_user_id_user_type_index` (`user_id`,`user_type`);

--
-- Indexes for table `tournaments`
--
ALTER TABLE `tournaments`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `tournaments_unique_id_unique` (`unique_id`),
  ADD KEY `tournaments_state_admin_id_foreign` (`state_admin_id`);

--
-- Indexes for table `t_events`
--
ALTER TABLE `t_events`
  ADD PRIMARY KEY (`id`),
  ADD KEY `t_events_tournament_id_foreign` (`tournament_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `aadhaar_otps`
--
ALTER TABLE `aadhaar_otps`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `academies`
--
ALTER TABLE `academies`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `academy_athletes`
--
ALTER TABLE `academy_athletes`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `academy_coaches`
--
ALTER TABLE `academy_coaches`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `academy_scientists`
--
ALTER TABLE `academy_scientists`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `athletes`
--
ALTER TABLE `athletes`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT for table `athlete_logs`
--
ALTER TABLE `athlete_logs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=185;

--
-- AUTO_INCREMENT for table `athlete_profile_updates`
--
ALTER TABLE `athlete_profile_updates`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `contact_change_requests`
--
ALTER TABLE `contact_change_requests`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `federations`
--
ALTER TABLE `federations`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=57;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=89;

--
-- AUTO_INCREMENT for table `officers`
--
ALTER TABLE `officers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `officer_proposals`
--
ALTER TABLE `officer_proposals`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=55;

--
-- AUTO_INCREMENT for table `otp_verifications`
--
ALTER TABLE `otp_verifications`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `password_resets`
--
ALTER TABLE `password_resets`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `permissions`
--
ALTER TABLE `permissions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT for table `permission_role`
--
ALTER TABLE `permission_role`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=69;

--
-- AUTO_INCREMENT for table `proposals`
--
ALTER TABLE `proposals`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=89;

--
-- AUTO_INCREMENT for table `proposal_budget_details`
--
ALTER TABLE `proposal_budget_details`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2281;

--
-- AUTO_INCREMENT for table `proposal_return_comments`
--
ALTER TABLE `proposal_return_comments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `proposal_stakeholders`
--
ALTER TABLE `proposal_stakeholders`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=194;

--
-- AUTO_INCREMENT for table `rejected_athletes`
--
ALTER TABLE `rejected_athletes`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `roles`
--
ALTER TABLE `roles`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `role_athlete`
--
ALTER TABLE `role_athlete`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `states`
--
ALTER TABLE `states`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=38;

--
-- AUTO_INCREMENT for table `state_admins`
--
ALTER TABLE `state_admins`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `state_admin_documents`
--
ALTER TABLE `state_admin_documents`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `state_admin_logs`
--
ALTER TABLE `state_admin_logs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=92;

--
-- AUTO_INCREMENT for table `super_admins`
--
ALTER TABLE `super_admins`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `super_admin_logs`
--
ALTER TABLE `super_admin_logs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=228;

--
-- AUTO_INCREMENT for table `system_activity_logs`
--
ALTER TABLE `system_activity_logs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=498;

--
-- AUTO_INCREMENT for table `tournaments`
--
ALTER TABLE `tournaments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `t_events`
--
ALTER TABLE `t_events`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `academies`
--
ALTER TABLE `academies`
  ADD CONSTRAINT `academies_state_id_foreign` FOREIGN KEY (`state_id`) REFERENCES `states` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `academy_athletes`
--
ALTER TABLE `academy_athletes`
  ADD CONSTRAINT `academy_athletes_academy_id_foreign` FOREIGN KEY (`academy_id`) REFERENCES `academies` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `academy_athletes_state_id_foreign` FOREIGN KEY (`state_id`) REFERENCES `states` (`id`),
  ADD CONSTRAINT `academy_athletes_transferred_from_academy_id_foreign` FOREIGN KEY (`transferred_from_academy_id`) REFERENCES `academies` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `academy_coaches`
--
ALTER TABLE `academy_coaches`
  ADD CONSTRAINT `academy_coaches_academy_id_foreign` FOREIGN KEY (`academy_id`) REFERENCES `academies` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `academy_coaches_state_id_foreign` FOREIGN KEY (`state_id`) REFERENCES `states` (`id`),
  ADD CONSTRAINT `academy_coaches_transferred_from_academy_id_foreign` FOREIGN KEY (`transferred_from_academy_id`) REFERENCES `academies` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `academy_scientists`
--
ALTER TABLE `academy_scientists`
  ADD CONSTRAINT `academy_scientists_academy_id_foreign` FOREIGN KEY (`academy_id`) REFERENCES `academies` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `academy_scientists_state_id_foreign` FOREIGN KEY (`state_id`) REFERENCES `states` (`id`),
  ADD CONSTRAINT `academy_scientists_transferred_from_academy_id_foreign` FOREIGN KEY (`transferred_from_academy_id`) REFERENCES `academies` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `athletes`
--
ALTER TABLE `athletes`
  ADD CONSTRAINT `athletes_academy_id_foreign` FOREIGN KEY (`academy_id`) REFERENCES `academies` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `athletes_coach_id_foreign` FOREIGN KEY (`coach_id`) REFERENCES `athletes` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `athletes_state_admin_id_foreign` FOREIGN KEY (`state_admin_id`) REFERENCES `state_admins` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `athletes_state_id_foreign` FOREIGN KEY (`state_id`) REFERENCES `states` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `athlete_profile_updates`
--
ALTER TABLE `athlete_profile_updates`
  ADD CONSTRAINT `athlete_profile_updates_athlete_id_foreign` FOREIGN KEY (`athlete_id`) REFERENCES `athletes` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `categories`
--
ALTER TABLE `categories`
  ADD CONSTRAINT `categories_state_admin_id_foreign` FOREIGN KEY (`state_admin_id`) REFERENCES `state_admins` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `officers`
--
ALTER TABLE `officers`
  ADD CONSTRAINT `officers_federation_admin_id_foreign` FOREIGN KEY (`federation_admin_id`) REFERENCES `state_admins` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `officer_proposals`
--
ALTER TABLE `officer_proposals`
  ADD CONSTRAINT `officer_proposals_officer_id_foreign` FOREIGN KEY (`officer_id`) REFERENCES `officers` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `officer_proposals_original_proposal_id_foreign` FOREIGN KEY (`original_proposal_id`) REFERENCES `proposals` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `officer_proposals_tournament_id_foreign` FOREIGN KEY (`tournament_id`) REFERENCES `tournaments` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `permission_role`
--
ALTER TABLE `permission_role`
  ADD CONSTRAINT `permission_role_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `permission_role_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `proposals`
--
ALTER TABLE `proposals`
  ADD CONSTRAINT `proposals_state_admin_id_foreign` FOREIGN KEY (`state_admin_id`) REFERENCES `state_admins` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `proposals_tournament_id_foreign` FOREIGN KEY (`tournament_id`) REFERENCES `tournaments` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `proposal_budget_details`
--
ALTER TABLE `proposal_budget_details`
  ADD CONSTRAINT `proposal_budget_details_proposal_id_foreign` FOREIGN KEY (`proposal_id`) REFERENCES `proposals` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `proposal_return_comments`
--
ALTER TABLE `proposal_return_comments`
  ADD CONSTRAINT `proposal_return_comments_officer_id_foreign` FOREIGN KEY (`officer_id`) REFERENCES `officers` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `proposal_return_comments_proposal_id_foreign` FOREIGN KEY (`proposal_id`) REFERENCES `proposals` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `proposal_stakeholders`
--
ALTER TABLE `proposal_stakeholders`
  ADD CONSTRAINT `proposal_stakeholders_athlete_id_foreign` FOREIGN KEY (`athlete_id`) REFERENCES `athletes` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `proposal_stakeholders_proposal_id_foreign` FOREIGN KEY (`proposal_id`) REFERENCES `proposals` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `rejected_athletes`
--
ALTER TABLE `rejected_athletes`
  ADD CONSTRAINT `rejected_athletes_state_id_foreign` FOREIGN KEY (`state_id`) REFERENCES `states` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `role_athlete`
--
ALTER TABLE `role_athlete`
  ADD CONSTRAINT `role_athlete_athlete_id_foreign` FOREIGN KEY (`athlete_id`) REFERENCES `athletes` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `role_athlete_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `state_admins`
--
ALTER TABLE `state_admins`
  ADD CONSTRAINT `state_admins_federation_id_foreign` FOREIGN KEY (`federation_id`) REFERENCES `federations` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `state_admins_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `state_admins_super_admin_id_foreign` FOREIGN KEY (`super_admin_id`) REFERENCES `super_admins` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `state_admin_documents`
--
ALTER TABLE `state_admin_documents`
  ADD CONSTRAINT `state_admin_documents_state_admin_id_foreign` FOREIGN KEY (`state_admin_id`) REFERENCES `state_admins` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `super_admins`
--
ALTER TABLE `super_admins`
  ADD CONSTRAINT `super_admins_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `tournaments`
--
ALTER TABLE `tournaments`
  ADD CONSTRAINT `tournaments_state_admin_id_foreign` FOREIGN KEY (`state_admin_id`) REFERENCES `state_admins` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `t_events`
--
ALTER TABLE `t_events`
  ADD CONSTRAINT `t_events_tournament_id_foreign` FOREIGN KEY (`tournament_id`) REFERENCES `tournaments` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
