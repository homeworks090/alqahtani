-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 27, 2026 at 11:10 AM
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
-- Database: `alqahtani`
--

-- --------------------------------------------------------

--
-- Table structure for table `buildings`
--

CREATE TABLE `buildings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `owner_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(200) NOT NULL,
  `address` varchar(255) DEFAULT NULL,
  `commission_rate` decimal(5,2) DEFAULT 5.00,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `buildings`
--

INSERT INTO `buildings` (`id`, `owner_id`, `name`, `address`, `commission_rate`, `created_at`) VALUES
(1, 1, 'السويداني', '', 5.00, '2026-01-25 12:06:47');

-- --------------------------------------------------------

--
-- Table structure for table `expenses`
--

CREATE TABLE `expenses` (
  `id` int(11) NOT NULL,
  `owner_id` int(11) DEFAULT NULL,
  `building_id` int(11) DEFAULT NULL,
  `unit_id` int(11) DEFAULT NULL,
  `expense_date` date NOT NULL,
  `amount` decimal(12,2) NOT NULL DEFAULT 0.00,
  `paid_by` enum('office','owner') NOT NULL DEFAULT 'office',
  `description` varchar(255) DEFAULT NULL,
  `category` varchar(50) DEFAULT NULL,
  `attachment_path` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `expenses`
--

INSERT INTO `expenses` (`id`, `owner_id`, `building_id`, `unit_id`, `expense_date`, `amount`, `paid_by`, `description`, `category`, `attachment_path`, `created_at`) VALUES
(1, NULL, 1, NULL, '2026-01-20', 150.00, 'office', 'غسيل درج شهر يناير', NULL, NULL, '2026-01-26 05:09:53'),
(2, NULL, 1, 1, '2026-01-26', 120.00, 'owner', 'ديمنو', NULL, NULL, '2026-01-26 06:53:01');

-- --------------------------------------------------------

--
-- Table structure for table `expense_categories`
--

CREATE TABLE `expense_categories` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `installments`
--

CREATE TABLE `installments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `occupancy_id` bigint(20) UNSIGNED NOT NULL,
  `installment_no` int(11) NOT NULL,
  `due_date` date NOT NULL,
  `amount` decimal(12,2) NOT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `installments`
--

INSERT INTO `installments` (`id`, `occupancy_id`, `installment_no`, `due_date`, `amount`, `created_at`) VALUES
(1, 1, 1, '2026-01-25', 18000.00, '2026-01-25 12:08:13'),
(2, 1, 2, '2026-02-25', 18000.00, '2026-01-25 12:08:13'),
(3, 1, 3, '2026-03-25', 18000.00, '2026-01-25 12:08:13'),
(4, 1, 4, '2026-04-25', 18000.00, '2026-01-25 12:08:13');

-- --------------------------------------------------------

--
-- Table structure for table `occupancies`
--

CREATE TABLE `occupancies` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `unit_id` bigint(20) UNSIGNED NOT NULL,
  `tenant_id` bigint(20) UNSIGNED NOT NULL,
  `official_contract_no` varchar(120) DEFAULT NULL,
  `start_date` date DEFAULT NULL,
  `end_date` date DEFAULT NULL,
  `rent_amount` decimal(12,2) DEFAULT NULL,
  `status` enum('active','ended','cancelled') DEFAULT 'active',
  `tenant_token` varchar(64) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `portal_token` varchar(128) DEFAULT NULL,
  `portal_token_created_at` datetime DEFAULT NULL,
  `portal_token_expires_at` datetime DEFAULT NULL,
  `portal_token_revoked_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `occupancies`
--

INSERT INTO `occupancies` (`id`, `unit_id`, `tenant_id`, `official_contract_no`, `start_date`, `end_date`, `rent_amount`, `status`, `tenant_token`, `created_at`, `portal_token`, `portal_token_created_at`, `portal_token_expires_at`, `portal_token_revoked_at`) VALUES
(1, 1, 1, '1005484474', '2026-01-25', '2027-01-24', 18000.00, 'active', '8f64c725f97bbd489cb72ce01353c24ea0a405d5c244cbc7c9bea6de4ebe5e1c', '2026-01-25 12:08:13', 'b2e3b7fc0e9908edc205093f1a222a3f45a053580952fea49c877aa325c96e35', '2026-01-27 12:56:54', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `office_settings`
--

CREATE TABLE `office_settings` (
  `id` int(11) NOT NULL,
  `office_name` varchar(255) NOT NULL,
  `phone` varchar(50) DEFAULT '',
  `whatsapp` varchar(50) DEFAULT '',
  `address` text DEFAULT NULL,
  `logo_path` varchar(255) DEFAULT '',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `office_settings`
--

INSERT INTO `office_settings` (`id`, `office_name`, `phone`, `whatsapp`, `address`, `logo_path`, `created_at`, `updated_at`) VALUES
(1, 'مكتب القحطاني للعقارات', '0533309379', '0533309379', 'الاحساء - محاسن شارع صلاح الدين الايوبي', '/alqahtani/public/uploads/office/logo_20260126_092529.png', '2026-01-26 08:25:29', '2026-01-26 08:25:29');

-- --------------------------------------------------------

--
-- Table structure for table `owners`
--

CREATE TABLE `owners` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `full_name` varchar(200) NOT NULL,
  `phone` varchar(50) DEFAULT NULL,
  `email` varchar(190) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `owners`
--

INSERT INTO `owners` (`id`, `full_name`, `phone`, `email`, `address`, `notes`, `created_at`) VALUES
(1, 'مناحي القحطاني', '0507777475', '', '', '', '2026-01-25 12:06:30');

-- --------------------------------------------------------

--
-- Table structure for table `owner_transfers`
--

CREATE TABLE `owner_transfers` (
  `id` int(11) NOT NULL,
  `building_id` int(11) NOT NULL,
  `owner_id` int(11) NOT NULL,
  `transfer_date` date NOT NULL,
  `amount` decimal(12,2) NOT NULL DEFAULT 0.00,
  `method` varchar(30) DEFAULT NULL,
  `note` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `owner_transfers`
--

INSERT INTO `owner_transfers` (`id`, `building_id`, `owner_id`, `transfer_date`, `amount`, `method`, `note`, `created_at`) VALUES
(1, 1, 0, '2026-01-30', 1200.00, 'حوالة', 'ايجار شقة 2 الدفعه الاولى', '2026-01-25 20:55:54'),
(2, 1, 0, '2026-01-26', 100.00, NULL, 'حواله للمالك', '2026-01-26 06:05:38'),
(3, 1, 0, '2026-01-26', 70.00, NULL, 'حواله للمالك', '2026-01-26 06:52:30');

-- --------------------------------------------------------

--
-- Table structure for table `owner_transfer_allocations`
--

CREATE TABLE `owner_transfer_allocations` (
  `id` int(11) NOT NULL,
  `transfer_id` int(11) NOT NULL,
  `payment_id` bigint(20) UNSIGNED NOT NULL,
  `allocated_amount` decimal(12,2) NOT NULL DEFAULT 0.00,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `owner_transfer_allocations`
--

INSERT INTO `owner_transfer_allocations` (`id`, `transfer_id`, `payment_id`, `allocated_amount`, `created_at`) VALUES
(1, 3, 9, 70.00, '2026-01-26 07:55:24'),
(2, 1, 9, 1200.00, '2026-01-26 07:57:02'),
(3, 2, 9, 100.00, '2026-01-26 07:57:38');

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

CREATE TABLE `payments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `occupancy_id` bigint(20) UNSIGNED NOT NULL,
  `payment_date` date NOT NULL,
  `amount` decimal(12,2) NOT NULL,
  `method` enum('cash','bank','online','other') DEFAULT 'cash',
  `received_by` enum('office','owner') NOT NULL DEFAULT 'office',
  `receiver_party` enum('office','owner') DEFAULT 'office',
  `notes` text DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `payments`
--

INSERT INTO `payments` (`id`, `occupancy_id`, `payment_date`, `amount`, `method`, `received_by`, `receiver_party`, `notes`, `created_at`) VALUES
(1, 1, '2026-01-25', 18000.00, 'online', 'owner', 'owner', '', '2026-01-25 12:21:39'),
(2, 1, '2026-01-25', 6000.00, 'cash', 'owner', 'office', '', '2026-01-25 12:21:48'),
(3, 1, '2026-01-25', 12000.00, 'cash', 'owner', 'owner', '', '2026-01-25 12:22:14'),
(4, 1, '2026-01-25', 3000.00, 'bank', 'owner', 'owner', '', '2026-01-25 23:15:53'),
(9, 1, '2026-01-26', 15000.00, 'cash', 'office', 'office', NULL, '2026-01-26 02:08:20');

-- --------------------------------------------------------

--
-- Table structure for table `payment_allocations`
--

CREATE TABLE `payment_allocations` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `payment_id` bigint(20) UNSIGNED NOT NULL,
  `installment_id` bigint(20) UNSIGNED NOT NULL,
  `allocated_amount` decimal(12,2) NOT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `payment_allocations`
--

INSERT INTO `payment_allocations` (`id`, `payment_id`, `installment_id`, `allocated_amount`, `created_at`) VALUES
(1, 1, 1, 18000.00, '2026-01-25 12:21:39'),
(2, 2, 2, 6000.00, '2026-01-25 12:21:48'),
(3, 3, 2, 12000.00, '2026-01-25 12:22:14'),
(4, 4, 3, 3000.00, '2026-01-25 23:15:53'),
(5, 9, 3, 15000.00, '2026-01-26 02:08:20');

-- --------------------------------------------------------

--
-- Table structure for table `tenants`
--

CREATE TABLE `tenants` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `full_name` varchar(200) NOT NULL,
  `phone` varchar(50) DEFAULT NULL,
  `email` varchar(190) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tenants`
--

INSERT INTO `tenants` (`id`, `full_name`, `phone`, `email`, `created_at`) VALUES
(1, 'جفين مناحي القحطاني', '0569404404', '', '2026-01-25 12:08:13');

-- --------------------------------------------------------

--
-- Table structure for table `tenant_requests`
--

CREATE TABLE `tenant_requests` (
  `id` int(11) NOT NULL,
  `tenant_id` int(11) NOT NULL,
  `occupancy_id` int(11) NOT NULL,
  `category` varchar(50) NOT NULL DEFAULT 'general',
  `title` varchar(200) NOT NULL,
  `description` text NOT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'new',
  `priority` varchar(20) NOT NULL DEFAULT 'normal',
  `admin_note` text DEFAULT NULL,
  `created_at` datetime NOT NULL,
  `updated_at` datetime NOT NULL,
  `closed_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `units`
--

CREATE TABLE `units` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `building_id` bigint(20) UNSIGNED NOT NULL,
  `unit_no` varchar(50) NOT NULL,
  `floor` varchar(50) DEFAULT NULL,
  `unit_type` varchar(100) DEFAULT NULL,
  `status` enum('available','occupied','maintenance') DEFAULT 'available',
  `rent_amount` decimal(12,2) DEFAULT 0.00,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `units`
--

INSERT INTO `units` (`id`, `building_id`, `unit_no`, `floor`, `unit_type`, `status`, `rent_amount`, `created_at`) VALUES
(1, 1, '1', 'الارضي', 'شقة', 'occupied', 18000.00, '2026-01-25 12:07:12'),
(2, 1, '2', 'الارضي', 'شقة', 'available', 15000.00, '2026-01-26 10:00:13');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `full_name` varchar(200) NOT NULL,
  `email` varchar(190) DEFAULT NULL,
  `phone` varchar(50) DEFAULT NULL,
  `password_hash` varchar(255) NOT NULL,
  `role` enum('admin','accountant','staff','viewer') DEFAULT 'admin',
  `theme` enum('light','dark') DEFAULT 'light',
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Stand-in structure for view `v_installment_status`
-- (See below for the actual view)
--
CREATE TABLE `v_installment_status` (
`installment_id` bigint(20) unsigned
,`occupancy_id` bigint(20) unsigned
,`installment_no` int(11)
,`due_date` date
,`amount` decimal(12,2)
,`paid_amount` decimal(34,2)
,`remaining_amount` decimal(35,2)
,`status_code` varchar(7)
);

-- --------------------------------------------------------

--
-- Stand-in structure for view `v_paid_allocations`
-- (See below for the actual view)
--
CREATE TABLE `v_paid_allocations` (
`allocation_id` bigint(20) unsigned
,`installment_id` bigint(20) unsigned
,`allocated_amount` decimal(12,2)
,`paid_date` datetime
,`method` enum('cash','bank','online','other')
,`received_by` enum('office','owner')
,`occupancy_id` bigint(20) unsigned
,`installment_no` int(11)
,`due_date` date
,`unit_id` bigint(20) unsigned
,`unit_no` varchar(50)
,`building_id` bigint(20) unsigned
,`building_name` varchar(200)
,`commission_rate` decimal(5,2)
,`owner_id` bigint(20) unsigned
,`owner_name` varchar(200)
);

-- --------------------------------------------------------

--
-- Structure for view `v_installment_status`
--
DROP TABLE IF EXISTS `v_installment_status`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `v_installment_status`  AS SELECT `i`.`id` AS `installment_id`, `i`.`occupancy_id` AS `occupancy_id`, `i`.`installment_no` AS `installment_no`, `i`.`due_date` AS `due_date`, `i`.`amount` AS `amount`, ifnull(sum(`a`.`allocated_amount`),0) AS `paid_amount`, `i`.`amount`- ifnull(sum(`a`.`allocated_amount`),0) AS `remaining_amount`, CASE WHEN `i`.`amount` - ifnull(sum(`a`.`allocated_amount`),0) <= 0 THEN 'paid' WHEN ifnull(sum(`a`.`allocated_amount`),0) > 0 THEN 'partial' WHEN `i`.`due_date` < curdate() THEN 'overdue' ELSE 'unpaid' END AS `status_code` FROM (`installments` `i` left join `payment_allocations` `a` on(`a`.`installment_id` = `i`.`id`)) GROUP BY `i`.`id` ;

-- --------------------------------------------------------

--
-- Structure for view `v_paid_allocations`
--
DROP TABLE IF EXISTS `v_paid_allocations`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `v_paid_allocations`  AS SELECT `a`.`id` AS `allocation_id`, `a`.`installment_id` AS `installment_id`, `a`.`allocated_amount` AS `allocated_amount`, `p`.`created_at` AS `paid_date`, `p`.`method` AS `method`, `p`.`received_by` AS `received_by`, `i`.`occupancy_id` AS `occupancy_id`, `i`.`installment_no` AS `installment_no`, `i`.`due_date` AS `due_date`, `u`.`id` AS `unit_id`, `u`.`unit_no` AS `unit_no`, `b`.`id` AS `building_id`, `b`.`name` AS `building_name`, `b`.`commission_rate` AS `commission_rate`, `ow`.`id` AS `owner_id`, `ow`.`full_name` AS `owner_name` FROM ((((((`payment_allocations` `a` join `payments` `p` on(`p`.`id` = `a`.`payment_id`)) join `installments` `i` on(`i`.`id` = `a`.`installment_id`)) join `occupancies` `o` on(`o`.`id` = `i`.`occupancy_id`)) join `units` `u` on(`u`.`id` = `o`.`unit_id`)) join `buildings` `b` on(`b`.`id` = `u`.`building_id`)) join `owners` `ow` on(`ow`.`id` = `b`.`owner_id`)) ;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `buildings`
--
ALTER TABLE `buildings`
  ADD PRIMARY KEY (`id`),
  ADD KEY `owner_id` (`owner_id`);

--
-- Indexes for table `expenses`
--
ALTER TABLE `expenses`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_exp_owner_date` (`owner_id`,`expense_date`),
  ADD KEY `idx_exp_building_date` (`building_id`,`expense_date`),
  ADD KEY `idx_exp_unit_date` (`unit_id`,`expense_date`);

--
-- Indexes for table `expense_categories`
--
ALTER TABLE `expense_categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `installments`
--
ALTER TABLE `installments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `occupancy_id` (`occupancy_id`);

--
-- Indexes for table `occupancies`
--
ALTER TABLE `occupancies`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `tenant_token` (`tenant_token`),
  ADD KEY `unit_id` (`unit_id`),
  ADD KEY `tenant_id` (`tenant_id`),
  ADD KEY `idx_occupancies_portal_token` (`portal_token`);

--
-- Indexes for table `office_settings`
--
ALTER TABLE `office_settings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `owners`
--
ALTER TABLE `owners`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `owner_transfers`
--
ALTER TABLE `owner_transfers`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_tr_building_date` (`building_id`,`transfer_date`),
  ADD KEY `idx_tr_owner_date` (`owner_id`,`transfer_date`);

--
-- Indexes for table `owner_transfer_allocations`
--
ALTER TABLE `owner_transfer_allocations`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uniq_transfer_payment` (`transfer_id`,`payment_id`),
  ADD KEY `idx_payment_id` (`payment_id`);

--
-- Indexes for table `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `occupancy_id` (`occupancy_id`);

--
-- Indexes for table `payment_allocations`
--
ALTER TABLE `payment_allocations`
  ADD PRIMARY KEY (`id`),
  ADD KEY `payment_id` (`payment_id`),
  ADD KEY `installment_id` (`installment_id`);

--
-- Indexes for table `tenants`
--
ALTER TABLE `tenants`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tenant_requests`
--
ALTER TABLE `tenant_requests`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_tr_tenant` (`tenant_id`),
  ADD KEY `idx_tr_occ` (`occupancy_id`),
  ADD KEY `idx_tr_status` (`status`);

--
-- Indexes for table `units`
--
ALTER TABLE `units`
  ADD PRIMARY KEY (`id`),
  ADD KEY `building_id` (`building_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `buildings`
--
ALTER TABLE `buildings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `expenses`
--
ALTER TABLE `expenses`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `expense_categories`
--
ALTER TABLE `expense_categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `installments`
--
ALTER TABLE `installments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `occupancies`
--
ALTER TABLE `occupancies`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `owners`
--
ALTER TABLE `owners`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `owner_transfers`
--
ALTER TABLE `owner_transfers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `owner_transfer_allocations`
--
ALTER TABLE `owner_transfer_allocations`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `payment_allocations`
--
ALTER TABLE `payment_allocations`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `tenants`
--
ALTER TABLE `tenants`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tenant_requests`
--
ALTER TABLE `tenant_requests`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `units`
--
ALTER TABLE `units`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `buildings`
--
ALTER TABLE `buildings`
  ADD CONSTRAINT `buildings_ibfk_1` FOREIGN KEY (`owner_id`) REFERENCES `owners` (`id`);

--
-- Constraints for table `installments`
--
ALTER TABLE `installments`
  ADD CONSTRAINT `installments_ibfk_1` FOREIGN KEY (`occupancy_id`) REFERENCES `occupancies` (`id`);

--
-- Constraints for table `occupancies`
--
ALTER TABLE `occupancies`
  ADD CONSTRAINT `occupancies_ibfk_1` FOREIGN KEY (`unit_id`) REFERENCES `units` (`id`),
  ADD CONSTRAINT `occupancies_ibfk_2` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`);

--
-- Constraints for table `owner_transfer_allocations`
--
ALTER TABLE `owner_transfer_allocations`
  ADD CONSTRAINT `fk_ota_payment` FOREIGN KEY (`payment_id`) REFERENCES `payments` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_ota_transfer` FOREIGN KEY (`transfer_id`) REFERENCES `owner_transfers` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `payments`
--
ALTER TABLE `payments`
  ADD CONSTRAINT `payments_ibfk_1` FOREIGN KEY (`occupancy_id`) REFERENCES `occupancies` (`id`);

--
-- Constraints for table `payment_allocations`
--
ALTER TABLE `payment_allocations`
  ADD CONSTRAINT `payment_allocations_ibfk_1` FOREIGN KEY (`payment_id`) REFERENCES `payments` (`id`),
  ADD CONSTRAINT `payment_allocations_ibfk_2` FOREIGN KEY (`installment_id`) REFERENCES `installments` (`id`);

--
-- Constraints for table `units`
--
ALTER TABLE `units`
  ADD CONSTRAINT `units_ibfk_1` FOREIGN KEY (`building_id`) REFERENCES `buildings` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
