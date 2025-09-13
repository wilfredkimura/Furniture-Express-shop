-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 13, 2025 at 11:55 PM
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
-- Database: `shop`
--

-- --------------------------------------------------------

--
-- Table structure for table `blogs`
--

CREATE TABLE `blogs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `excerpt` text NOT NULL,
  `content` text NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `published_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `blogs`
--

INSERT INTO `blogs` (`id`, `title`, `slug`, `excerpt`, `content`, `image`, `user_id`, `published_at`, `created_at`, `updated_at`) VALUES
(1, '5 Tips for Choosing the Perfect Sofa', '5-tips-for-choosing-the-perfect-sofa', 'Discover how to select a sofa that complements your style and space.', 'Choosing the perfect sofa involves considering style, size, material, and comfort. Start with measuring your space, then select a design that matches your aesthetic.', 'images/fznZ0RLYnXWTc3ygeZI0NCFxadgz099tKtrkYF6Q.jpg', 2, '2025-09-01 10:12:00', '2025-09-01 10:12:44', '2025-09-01 12:53:03'),
(2, 'Why Oak Furniture Never Goes Out of Style', 'why-oak-furniture-never-goes-out-of-style', 'Explore the timeless appeal of oak furniture for your home.', 'Oak furniture is durable, versatile, and always in vogue. Its natural grain and warm tones make it a favorite for any room...', 'images/oak_furniture.jpg', 2, '2025-08-31 10:12:44', '2025-09-01 10:12:44', '2025-09-01 10:12:44'),
(5, '5 Timeless Furniture Pieces That Are Worth the Investment', '5-timeless-furniture-pieces-that-are-worth-the-investment', 'Not all furniture is created equal. Discover the 5 key furniture pieces worth splurging on for their style, function, and ability to last for decades, saving you money in the long run.', 'hi', 'images/vUtRhErGqrtfCQ0Zr9umUF6vv4a58qKsik1CdHkb.jpg', 1, '2025-09-01 15:58:00', '2025-09-01 13:03:44', '2025-09-01 13:05:41');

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
(11, '0001_01_01_000000_create_users_table', 1),
(12, '0001_01_01_000001_create_cache_table', 1),
(13, '0001_01_01_000002_create_jobs_table', 1),
(14, '2025_08_26_173122_create_products_table', 1),
(15, '2025_08_26_173143_create_orders_table', 1),
(16, '2025_08_26_182906_add_is_admin_to_users_table', 1),
(17, '2025_08_26_202952_create_newsletters_table', 2),
(19, '2025_09_01_124841_create_blogs_table', 3);

-- --------------------------------------------------------

--
-- Table structure for table `newsletters`
--

CREATE TABLE `newsletters` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `email` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `newsletters`
--

INSERT INTO `newsletters` (`id`, `email`, `created_at`, `updated_at`) VALUES
(1, 'admin@example.com', '2025-08-26 18:15:27', '2025-08-26 18:15:27');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `total` decimal(8,2) NOT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `user_id`, `total`, `status`, `created_at`, `updated_at`) VALUES
(1, 1, 2000.00, 'completed', '2025-08-26 16:26:27', '2025-08-26 16:26:27'),
(2, 3, 1299.99, 'completed', '2025-08-26 18:37:02', '2025-08-26 18:37:02'),
(3, 1, 5301.97, 'completed', '2025-08-27 15:01:03', '2025-08-27 15:01:03'),
(4, 4, 799.99, 'completed', '2025-09-01 13:30:49', '2025-09-01 13:30:49'),
(5, 1, 2000.99, 'completed', '2025-09-01 14:45:42', '2025-09-01 14:45:42'),
(6, 1, 799.99, 'completed', '2025-09-10 17:09:46', '2025-09-10 17:09:46'),
(7, 4, 799.99, 'completed', '2025-09-10 17:11:22', '2025-09-10 17:11:22'),
(8, 5, 1199.98, 'completed', '2025-09-11 03:53:43', '2025-09-11 03:53:43'),
(9, 1, 349.99, 'completed', '2025-09-11 03:59:08', '2025-09-11 03:59:08'),
(10, 1, 1049.98, 'completed', '2025-09-11 03:59:33', '2025-09-11 03:59:33'),
(11, 6, 499.98, 'completed', '2025-09-11 05:41:31', '2025-09-11 05:41:31');

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `price` decimal(8,2) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `name`, `description`, `price`, `image`, `created_at`, `updated_at`) VALUES
(1, 'Mahogany Chair', 'A mahogany chair is a classic piece of furniture, prized for its strength, rich reddish-brown color, and elegant grain. It embodies timeless craftsmanship, often featuring detailed carvings and a deep, lustrous finish that improves with age.', 2000.99, 'images/htk4r6H1GjayZnpo0y5tuzXac9ptfQ1z1JyzYyrn.jpg', '2025-08-26 16:24:05', '2025-08-26 18:13:02'),
(2, 'Modern Leather Sofa', 'A sleek, brown leather sofa with minimalist design, perfect for contemporary living rooms.', 599.99, 'images/gw7bYfzplOOdCt4gMSiuf3AQrB8BJwbx5rlON8oR.jpg', '2025-08-26 17:34:44', '2025-08-26 17:36:25'),
(3, 'Oak Dining Table', 'A sturdy oak dining table with a warm finish, ideal for family gatherings.', 799.99, 'images/0pXO3xQ0cO59DbS8rJ6FmOcIXPBbWvcez07cO5tJ.jpg', '2025-08-26 17:34:44', '2025-08-26 18:11:59'),
(4, 'Luxury King Bed', 'A luxurious king-sized bed with upholstered headboard in earthy tones.', 1299.99, 'images/u2dQ5SCmqGAxm39dyIBqpXH1R7hDDP4s3qYl8aqL.jpg', '2025-08-26 17:34:44', '2025-08-26 18:12:10'),
(5, 'Minimalist Coffee Table', 'A compact coffee table with clean lines and a walnut finish.', 249.99, 'images/XWyKWwAnlB97oSaI5GaVWDPj0JqmdqIdAU5nVzxG.jpg', '2025-08-26 17:34:44', '2025-08-26 18:12:30'),
(6, 'Ergonomic Office Chair', 'Comfortable chair with adjustable features, designed for long work hours.', 349.99, 'images/SLVXUGfMc8z0raDUpJTZDTMQp2DU8Zb47JDCQEsJ.jpg', '2025-08-26 17:34:44', '2025-08-26 18:12:40'),
(10, 'pallet Bed', 'Stylish Wooden Pallet bed-Durable, Affordable & Modern', 120.00, 'images/wqsqdD5v1WgWeLJRIcmaBplNXXaykYGdbNc6RMlD.jpg', '2025-09-11 04:13:04', '2025-09-11 04:13:22'),
(11, 'test', 'hi', 100.00, 'images/nOCIFvGhDmZU3vUPPSLVK2UsJnC1HC3XjD28ObYN.jpg', '2025-09-11 05:43:24', '2025-09-11 05:43:24');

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
('DhTGfPpCsogOg7zyLiWjTN6ATfnznhk4wzgF7W31', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', 'YToyOntzOjY6Il90b2tlbiI7czo0MDoidWh5cVZWTjl2dVJiZlBvanlSR1FjWmZ6NEpuQVJxWGtWUEZsc3VXcSI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1757580143),
('fxpOjPkec4RuAsvGEcvGQKTC0N7SpjAajHwWL00d', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', 'YTo1OntzOjY6Il90b2tlbiI7czo0MDoiWGRNTGdSVXhpaXZudExMbkRZdmxvVnZObFBITFRNRllJNGxyWHJNYyI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzM6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9hZG1pbi9ibG9ncyI7fXM6NTA6ImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjtpOjE7czo0OiJhdXRoIjthOjE6e3M6MjE6InBhc3N3b3JkX2NvbmZpcm1lZF9hdCI7aToxNzU3NTgwMTY5O319', 1757580857),
('NoGCpKHJkA9Rhqzw0KjjWmK0OUHWynOaaDXUyvtj', 4, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiQXZWV3lDbk1KR2ZVbEtlMUZ6Z3VaZTM2TE9FemRQRmZ5Nno3NVlxMCI7czo1MDoibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiO2k6NDtzOjk6Il9wcmV2aW91cyI7YToxOntzOjM6InVybCI7czoyMToiaHR0cDovLzEyNy4wLjAuMTo4MDAwIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1757573425),
('t8I3L8jdej8HdNSXFgi2W7kwjJwRht0gVV9VvRXO', 4, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiUkdHRVdOQ0k2cXk1TGJKTmI1eUFIbVc1Z3dhNnV5akxPUW9yUXN6QSI7czo1MDoibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiO2k6NDtzOjk6Il9wcmV2aW91cyI7YToxOntzOjM6InVybCI7czoyMToiaHR0cDovLzEyNy4wLjAuMTo4MDAwIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1757573424);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `is_admin` tinyint(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`, `is_admin`) VALUES
(1, 'test', 'test@gmail.com', NULL, '$2y$12$rEHqKHhyRO8GlcZulAVVXuRZySOsCX6pvjzkdbKNiLsZHQosZ8gIe', 'olUpYRutGvJgFpmlchAQaVUH7tzO5LYp00MtZTNFTqOFjYpnZuBhbLVwLTV9', '2025-08-26 16:23:04', '2025-08-26 16:23:04', 1),
(2, 'Admin', 'admin@example.com', NULL, '$2y$12$H2bN5Y0dbCKhgjhyyO4rhuTbUeIqhMxVsWr3NSYWB4yKYrqJlzMoy', NULL, '2025-08-26 17:34:44', '2025-08-26 17:34:44', 1),
(3, 'Kimura', 'kimuramutahi@protonmail.com', NULL, '$2y$12$uMmad1s3NWHftgnhUm/GK.b7KzjAz7Y1Of2Cdnw1u34T4y1yJUef2', NULL, '2025-08-26 18:36:50', '2025-08-26 18:36:50', 0),
(4, 'Leone', 'leon@gmail.com', NULL, '$2y$12$V4BpviQBRGsurJo8p2wHteAOvgIFkrSueEqNjhNbzEHBTNHGeVF8K', 'gBa9RyQwKJlrRozTaH1UVCWPHhBisZDnZsOf39B9uTGqSKsbwBPrEkhcqTko', '2025-09-01 13:21:20', '2025-09-01 13:21:20', 0),
(5, 'Muoki Anna', 'muokianna10@gmail.com', NULL, '$2y$12$hGps3qVU4eUvMW2gxgzi2OZ4rIBAVmEL5tWe/PvF/rdkcTXIv6XqK', NULL, '2025-09-11 03:51:56', '2025-09-11 03:51:56', 1),
(6, 'lorna Arwa', 'lornaarwa10@gmail.com', NULL, '$2y$12$k83lL3Jb0sO48h68ubZXyuHXLeDVHV5fgDzgU8nEd05kKsYHSSx1i', NULL, '2025-09-11 05:39:45', '2025-09-11 05:39:45', 0);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `blogs`
--
ALTER TABLE `blogs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `blogs_slug_unique` (`slug`),
  ADD KEY `blogs_user_id_foreign` (`user_id`);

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
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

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
-- Indexes for table `newsletters`
--
ALTER TABLE `newsletters`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `newsletters_email_unique` (`email`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `orders_user_id_foreign` (`user_id`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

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
-- AUTO_INCREMENT for table `blogs`
--
ALTER TABLE `blogs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `newsletters`
--
ALTER TABLE `newsletters`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `blogs`
--
ALTER TABLE `blogs`
  ADD CONSTRAINT `blogs_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
