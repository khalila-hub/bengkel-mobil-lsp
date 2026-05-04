-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 04, 2026 at 02:31 PM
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
-- Database: `bengkel-mobil-online`
--

-- --------------------------------------------------------

--
-- Table structure for table `bookings`
--

CREATE TABLE `bookings` (
  `id` bigint(20) NOT NULL,
  `user_id` bigint(20) DEFAULT NULL,
  `vehicle_id` bigint(20) DEFAULT NULL,
  `booking_date` date DEFAULT NULL,
  `booking_time` time DEFAULT NULL,
  `status` varchar(50) DEFAULT 'pending',
  `complaint` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `bookings`
--

INSERT INTO `bookings` (`id`, `user_id`, `vehicle_id`, `booking_date`, `booking_time`, `status`, `complaint`, `created_at`, `updated_at`) VALUES
(10, 20, 7, '2026-05-01', '14:30:00', 'selesai', 'ac nya tidak dinginn', '2026-04-29 00:19:22', '2026-04-29 19:15:12'),
(11, 20, 6, '2026-05-02', '14:00:00', 'selesai', NULL, '2026-04-29 20:18:04', '2026-04-29 20:19:35'),
(12, 20, 6, '2026-05-08', '10:00:00', 'selesai', 'ganti oli, cat body', '2026-04-29 20:26:11', '2026-04-29 20:26:45');

-- --------------------------------------------------------

--
-- Table structure for table `booking_service`
--

CREATE TABLE `booking_service` (
  `id` bigint(20) NOT NULL,
  `booking_id` bigint(20) DEFAULT NULL,
  `service_id` bigint(20) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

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
(1, '2026_04_28_235836_add_photo_to_users_table', 1);

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

CREATE TABLE `payments` (
  `id` bigint(20) NOT NULL,
  `transaction_id` bigint(20) DEFAULT NULL,
  `payment_date` date DEFAULT NULL,
  `amount_paid` decimal(12,2) DEFAULT NULL,
  `payment_method` varchar(50) DEFAULT NULL,
  `payment_status` varchar(50) DEFAULT 'unpaid',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `payments`
--

INSERT INTO `payments` (`id`, `transaction_id`, `payment_date`, `amount_paid`, `payment_method`, `payment_status`, `created_at`, `updated_at`) VALUES
(6, 3, '2026-04-30', 420000.00, 'transfer', 'lunas', '2026-04-29 19:16:49', '2026-04-29 19:17:06'),
(7, 4, '2026-05-01', 456000.00, 'transfer', 'lunas', '2026-04-29 20:20:48', '2026-04-30 23:49:24'),
(8, 5, '2026-05-01', 1300000.00, 'midtrans', 'unpaid', '2026-04-30 23:56:24', '2026-04-30 23:56:24');

-- --------------------------------------------------------

--
-- Table structure for table `services`
--

CREATE TABLE `services` (
  `id` bigint(20) NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(12,2) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `services`
--

INSERT INTO `services` (`id`, `name`, `description`, `price`, `created_at`, `updated_at`) VALUES
(1, 'ganti oli', 'bengkel mantep', 150000.00, '2026-04-19 23:40:01', '2026-04-19 23:40:01'),
(2, 'Tune Up', 'Servis tune up lengkap mesin', 350000.00, '2026-04-27 03:41:12', '2026-04-27 03:41:12'),
(3, 'Ganti Ban', 'Penggantian ban + balancing', 250000.00, '2026-04-27 03:41:12', '2026-04-27 03:41:12'),
(4, 'Servis AC', 'Pembersihan dan pengisian freon AC', 400000.00, '2026-04-27 03:41:12', '2026-04-27 03:41:12'),
(5, 'Rem & Kopling', 'Pengecekan dan perbaikan sistem rem', 300000.00, '2026-04-27 03:41:12', '2026-04-27 03:41:12'),
(6, 'Cuci Motor', 'Cuci bersih eksterior kendaraan', 50000.00, '2026-04-27 03:41:12', '2026-04-27 03:41:12');

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext DEFAULT NULL,
  `last_activity` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `spareparts`
--

CREATE TABLE `spareparts` (
  `id` bigint(20) NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `brand` varchar(255) DEFAULT NULL,
  `price` decimal(12,2) DEFAULT NULL,
  `stock` int(11) DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `spareparts`
--

INSERT INTO `spareparts` (`id`, `name`, `brand`, `price`, `stock`, `created_at`, `updated_at`) VALUES
(1, 'Oli Shell Helix', 'Shell', 85000.00, 50, '2026-04-27 03:41:12', '2026-04-27 03:41:12'),
(2, 'Filter Oli', 'Toyota', 35000.00, 30, '2026-04-27 03:41:12', '2026-04-27 03:41:12'),
(3, 'Busi NGK', 'NGK', 25000.00, 60, '2026-04-27 03:41:12', '2026-04-27 03:41:12'),
(4, 'Kampas Rem Depan', 'Bendix', 120000.00, 15, '2026-04-27 03:41:12', '2026-04-27 03:41:12'),
(5, 'Aki GS Astra', 'GS', 650000.00, 8, '2026-04-27 03:41:12', '2026-04-27 03:41:12'),
(6, 'Filter Udara', 'Honda', 45000.00, 4, '2026-04-27 03:41:12', '2026-04-27 03:41:12'),
(7, 'Freon AC R134a', 'Denso', 180000.00, 20, '2026-04-27 03:41:12', '2026-04-27 03:41:12'),
(8, 'Timing Belt', 'Gates', 320000.00, 3, '2026-04-27 03:41:12', '2026-04-27 03:41:12');

-- --------------------------------------------------------

--
-- Table structure for table `transactions`
--

CREATE TABLE `transactions` (
  `id` bigint(20) NOT NULL,
  `booking_id` bigint(20) DEFAULT NULL,
  `total_service` decimal(12,2) DEFAULT 0.00,
  `total_sparepart` decimal(12,2) DEFAULT 0.00,
  `grand_total` decimal(12,2) DEFAULT 0.00,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `transactions`
--

INSERT INTO `transactions` (`id`, `booking_id`, `total_service`, `total_sparepart`, `grand_total`, `created_at`, `updated_at`) VALUES
(3, 10, 300000.00, 120000.00, 420000.00, '2026-04-29 19:16:49', '2026-04-29 19:16:49'),
(4, 11, 300000.00, 156000.00, 456000.00, '2026-04-29 20:20:48', '2026-04-29 20:20:48'),
(5, 12, 0.00, 1300000.00, 1300000.00, '2026-04-30 23:56:24', '2026-04-30 23:56:24');

-- --------------------------------------------------------

--
-- Table structure for table `transaction_spareparts`
--

CREATE TABLE `transaction_spareparts` (
  `id` bigint(20) NOT NULL,
  `transaction_id` bigint(20) DEFAULT NULL,
  `sparepart_id` bigint(20) DEFAULT NULL,
  `qty` int(11) DEFAULT NULL,
  `price` decimal(12,2) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `role` enum('admin','mekanik','kasir','customer','owner') DEFAULT 'customer',
  `phone` varchar(20) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `photo` varchar(255) DEFAULT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `role`, `phone`, `address`, `photo`, `remember_token`, `created_at`, `updated_at`) VALUES
(16, 'Mekanik Handal', 'mekanik@gmail.com', NULL, '$2y$12$Ja9a4OR6njXORpEtddgEreqdHd4FJ4/fd9.eQeW0W8liyK5ipD6pa', 'mekanik', NULL, NULL, 'photos/0GgJXYe2yxnLHT9mBBeZqnB5lRvhDFq6HpKhgRfG.jpg', NULL, '2026-04-27 04:03:57', '2026-05-01 00:07:31'),
(17, 'Kasir Rapi', 'kasir@gmail.com', NULL, '$2y$12$9BYWFMuyPwzTxpA3mPrOIOlTyxZFbgiUhQCAQXdThATqU.4CNoZiC', 'kasir', NULL, NULL, NULL, NULL, '2026-04-27 04:03:57', '2026-04-27 04:03:57'),
(18, 'Owner Utama', 'owner@gmail.com', NULL, '$2y$12$Lbtbxok5wjREZWGNwCzQ9OOW34hIa/HH4.uy0oUAPYsakb3Z6rL7a', 'owner', NULL, NULL, 'photos/UHbDtEHHYXA2QmwHIOxK8crUC4ZwtREOffLRObik.jpg', NULL, '2026-04-27 04:03:58', '2026-05-01 00:03:24'),
(20, 'Customer Demo', 'customer@gmail.com', NULL, '$2y$12$V9vRcb4MITnL81Pj9PblUOtr3sKTYGOZ2D7XaFZRTkD1CQ0qDwgZe', 'customer', NULL, NULL, 'photos/3cxgjuFEhdhf0DtBE1ViRRv9pGi7GwLW7KL1SmoO.jpg', NULL, '2026-04-27 04:09:46', '2026-04-28 17:52:14'),
(21, 'Admin Bengkel', 'admin@gmail.com', NULL, '$2y$12$lbekAuoml//ER0sm.laUC.xAjYsQyb.oMQ3qd4SR3Iec08soP0QyO', 'admin', NULL, NULL, 'photos/b8vrTbmnzpcVBCtjW15m0KzJsMYUnHeleitRMzcD.jpg', NULL, '2026-04-27 04:12:39', '2026-04-28 17:50:00');

-- --------------------------------------------------------

--
-- Table structure for table `vehicles`
--

CREATE TABLE `vehicles` (
  `id` bigint(20) NOT NULL,
  `user_id` bigint(20) DEFAULT NULL,
  `brand` varchar(100) DEFAULT NULL,
  `model` varchar(100) DEFAULT NULL,
  `year` year(4) DEFAULT NULL,
  `license_plate` varchar(50) DEFAULT NULL,
  `color` varchar(50) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `vehicles`
--

INSERT INTO `vehicles` (`id`, `user_id`, `brand`, `model`, `year`, `license_plate`, `color`, `created_at`, `updated_at`) VALUES
(6, 20, 'toyota', 'avanza', '2024', 'A 4375 A5U', 'putih', '2026-04-28 22:44:32', '2026-04-28 22:44:32'),
(7, 20, 'nissan', 'narava', '2025', 'B S1JA 1223', 'merah', '2026-04-28 22:45:25', '2026-04-28 22:45:25');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `bookings`
--
ALTER TABLE `bookings`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `vehicle_id` (`vehicle_id`);

--
-- Indexes for table `booking_service`
--
ALTER TABLE `booking_service`
  ADD PRIMARY KEY (`id`),
  ADD KEY `booking_id` (`booking_id`),
  ADD KEY `service_id` (`service_id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `transaction_id` (`transaction_id`);

--
-- Indexes for table `services`
--
ALTER TABLE `services`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `spareparts`
--
ALTER TABLE `spareparts`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `transactions`
--
ALTER TABLE `transactions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `booking_id` (`booking_id`);

--
-- Indexes for table `transaction_spareparts`
--
ALTER TABLE `transaction_spareparts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `transaction_id` (`transaction_id`),
  ADD KEY `sparepart_id` (`sparepart_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `vehicles`
--
ALTER TABLE `vehicles`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `bookings`
--
ALTER TABLE `bookings`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `booking_service`
--
ALTER TABLE `booking_service`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `services`
--
ALTER TABLE `services`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `spareparts`
--
ALTER TABLE `spareparts`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `transactions`
--
ALTER TABLE `transactions`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `transaction_spareparts`
--
ALTER TABLE `transaction_spareparts`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `vehicles`
--
ALTER TABLE `vehicles`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `bookings`
--
ALTER TABLE `bookings`
  ADD CONSTRAINT `bookings_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `bookings_ibfk_2` FOREIGN KEY (`vehicle_id`) REFERENCES `vehicles` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `booking_service`
--
ALTER TABLE `booking_service`
  ADD CONSTRAINT `booking_service_ibfk_1` FOREIGN KEY (`booking_id`) REFERENCES `bookings` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `booking_service_ibfk_2` FOREIGN KEY (`service_id`) REFERENCES `services` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `payments`
--
ALTER TABLE `payments`
  ADD CONSTRAINT `payments_ibfk_1` FOREIGN KEY (`transaction_id`) REFERENCES `transactions` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `transactions`
--
ALTER TABLE `transactions`
  ADD CONSTRAINT `transactions_ibfk_1` FOREIGN KEY (`booking_id`) REFERENCES `bookings` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `transaction_spareparts`
--
ALTER TABLE `transaction_spareparts`
  ADD CONSTRAINT `transaction_spareparts_ibfk_1` FOREIGN KEY (`transaction_id`) REFERENCES `transactions` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `transaction_spareparts_ibfk_2` FOREIGN KEY (`sparepart_id`) REFERENCES `spareparts` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `vehicles`
--
ALTER TABLE `vehicles`
  ADD CONSTRAINT `vehicles_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
