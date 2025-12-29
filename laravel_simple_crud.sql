-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jul 07, 2025 at 12:05 PM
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
-- Database: `laravel_simple_crud`
--

-- --------------------------------------------------------

--
-- Table structure for table `addresses`
--

CREATE TABLE `addresses` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `customer_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `mobile` varchar(10) NOT NULL,
  `address` text NOT NULL,
  `city` varchar(255) NOT NULL,
  `state` varchar(255) NOT NULL,
  `pincode` varchar(6) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `addresses`
--

INSERT INTO `addresses` (`id`, `customer_id`, `name`, `mobile`, `address`, `city`, `state`, `pincode`, `created_at`, `updated_at`) VALUES
(1, 1, 'Mihir Mehta', '7861991374', '7, shantibaug Estate opp. Narmada channel\r\nNear. Kalamandir Jewellers', 'Bharuch', 'Gujarat', '392001', '2025-06-20 05:35:40', '2025-06-20 05:35:40');

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `mobile` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `name`, `mobile`, `email`, `password`, `created_at`, `updated_at`) VALUES
(1, 'Mihir Jayeshkumar Mehta', '7861991374', 'mehtamihir2304@gmail.com', '$2y$10$45yH9s90rgxzbR1Dxb8qAOE.5ykSSkUWhoZ/4iG95Icx3vhSEdyTC', '2025-06-20 05:17:54', '2025-06-20 05:17:54');

-- --------------------------------------------------------

--
-- Table structure for table `carts`
--

CREATE TABLE `carts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `customer_id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `size_id` bigint(20) UNSIGNED DEFAULT NULL,
  `color_id` bigint(20) UNSIGNED DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `carts`
--

INSERT INTO `carts` (`id`, `customer_id`, `product_id`, `size_id`, `color_id`, `price`, `image`, `created_at`, `updated_at`) VALUES
(26, 4, 6, 2, 3, 20000.00, '1750417477.avif', '2025-07-07 03:49:19', '2025-07-07 03:49:19');

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `status` enum('active','inactive','deleted') NOT NULL DEFAULT 'active',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Good', 'active', '2025-06-20 05:24:38', '2025-06-20 05:24:38'),
(2, 'bed', 'active', '2025-06-20 05:25:16', '2025-06-20 05:25:16'),
(3, 'medium', 'active', '2025-06-20 05:25:28', '2025-06-20 05:25:28');

-- --------------------------------------------------------

--
-- Table structure for table `colors`
--

CREATE TABLE `colors` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'active',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `colors`
--

INSERT INTO `colors` (`id`, `name`, `status`, `created_at`, `updated_at`) VALUES
(1, 'White', 'active', '2025-06-20 05:24:51', '2025-06-20 05:24:51'),
(2, 'Pink', 'active', '2025-06-20 05:25:01', '2025-06-20 05:25:01'),
(3, 'Green', 'active', '2025-06-20 05:25:09', '2025-06-20 05:25:09');

-- --------------------------------------------------------

--
-- Table structure for table `customers`
--

CREATE TABLE `customers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `mobile` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `otp` varchar(255) DEFAULT NULL,
  `otp_expires_at` timestamp NULL DEFAULT NULL,
  `fcm_token` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `customers`
--

INSERT INTO `customers` (`id`, `name`, `mobile`, `email`, `password`, `created_at`, `updated_at`, `otp`, `otp_expires_at`, `fcm_token`) VALUES
(1, 'Mihir Mehta', '7861991374', 'mca23b023@gmail.com', '$2y$10$VAA2RDi8sdx1l/cZ5H/PLO1WHL56fqw8B94nn4ZYb/BLG5kkYRHwu', '2025-06-20 05:12:59', '2025-07-07 04:33:38', NULL, NULL, 'eoHx0cGtxF82qldSzc2-js:APA91bFK9UmePskW_hsVPcYYZfnyWYlRxymDc0eT6JaBjOLo7W1_H4PMAMltKS90paO837iTWVTh5K-xaZpcaK6uvHFV0JwHyBxdQGZ1eRT-0VFL_sQVrkY'),
(4, 'Raj Mehta', '9106979851', 'mihirmehta011@gmail.com', '$2y$10$FZUMhPzCqh.UY.095x1UUO9TO1z3hxUip4B1qXt47lKY4/Fi0t0EC', '2025-07-04 04:21:41', '2025-07-07 03:52:40', NULL, NULL, NULL);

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
(1, '2014_10_12_000000_create_users_table', 1),
(2, '2014_10_12_100000_create_password_reset_tokens_table', 1),
(3, '2019_08_19_000000_create_failed_jobs_table', 1),
(5, '2025_05_30_084917_create_products_table', 1),
(11, '2025_06_02_085605_add_price_to_products_table', 2),
(16, '2025_06_05_084956_create_colors_table', 3),
(17, '2025_06_05_084956_create_sizes_table', 3),
(18, '2025_06_05_085303_create_color_product_table', 3),
(19, '2025_06_05_085304_create_product_size_table', 3),
(32, '2025_06_16_081657_create_addresses_table', 10),
(33, '2025_06_16_084059_create_payments_table', 11),
(34, '2025_06_17_082111_create_customer_addresses_table', 12),
(37, '2025_06_17_084509_create_addresses_table', 14),
(39, '2025_06_17_093525_create_orders_table', 16),
(40, '2025_06_17_093551_create_order_items_table', 16),
(74, '2025_06_13_085710_create_carts_table', 17),
(75, '2019_12_14_000001_create_personal_access_tokens_table', 18),
(76, '2025_06_05_104143_create_sizes_table', 18),
(77, '2025_06_05_104149_create_categories_table', 18),
(78, '2025_06_05_104153_create_colors_table', 18),
(79, '2025_06_06_095157_create_products_table', 18),
(80, '2025_06_10_095839_create_customers_table', 18),
(81, '2025_06_11_080837_create_admins_table', 18),
(82, '2025_06_12_084918_add_status_to_products_table', 18),
(83, '2025_06_17_083948_create_carts_table', 18),
(84, '2025_06_17_090904_create_addresses_table', 18),
(85, '2025_06_17_102322_create_orders_table', 18),
(86, '2025_06_17_102328_create_order_items_table', 18),
(87, '2025_06_18_093231_add_status_to_categories_table', 18),
(88, '2025_06_18_094353_add_status_to_colors_table', 18),
(89, '2025_06_18_094721_add_status_to_sizes_table', 18),
(90, '2025_06_24_094301_make_size_nullable_in_products_table', 19),
(91, '2025_06_26_093330_add_otp_to_customers_table', 20),
(92, '2025_06_30_100450_change_image_column_in_products_table', 21),
(93, '2025_07_01_100341_create_user_infos_table', 22),
(94, '2025_07_01_102301_create_user_infos_table', 23),
(95, '2025_07_02_082136_create_user_infos_table', 24),
(96, '2025_07_02_110547_add_fcm_token_to_customers_table', 25),
(97, '2025_07_04_081943_add_fcm_token_to_customers_table', 26),
(98, '2025_07_04_084507_add_fcm_token_to_customers_table', 27),
(99, '2025_07_04_103524_add_fcm_token_to_customers_table', 28);

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `customer_id` bigint(20) UNSIGNED NOT NULL,
  `address_id` bigint(20) UNSIGNED NOT NULL,
  `payment_method` varchar(255) NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'Pending',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `customer_id`, `address_id`, `payment_method`, `amount`, `status`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 'Cash on Delivery', 20000.00, 'in_progress', '2025-06-20 05:35:51', '2025-06-24 03:12:32'),
(2, 1, 1, 'Cash on Delivery', 1500.00, 'Pending', '2025-06-27 04:16:02', '2025-06-27 04:16:02'),
(15, 1, 1, 'Cash on Delivery', 2000.00, 'Pending', '2025-07-03 04:35:08', '2025-07-03 04:35:08'),
(22, 1, 1, 'Cash on Delivery', 2599.00, 'Pending', '2025-07-07 04:04:47', '2025-07-07 04:04:47'),
(23, 1, 1, 'Cash on Delivery', 1499.00, 'Pending', '2025-07-07 04:06:48', '2025-07-07 04:06:48');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `order_id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `quantity` int(11) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `product_id`, `quantity`, `price`, `created_at`, `updated_at`) VALUES
(1, 1, 6, 1, 20000.00, '2025-06-20 05:35:51', '2025-06-20 05:35:51'),
(2, 2, 3, 1, 1500.00, '2025-06-27 04:16:02', '2025-06-27 04:16:02'),
(15, 15, 4, 1, 2000.00, '2025-07-03 04:35:08', '2025-07-03 04:35:08'),
(23, 22, 8, 1, 2599.00, '2025-07-07 04:04:47', '2025-07-07 04:04:47'),
(24, 23, 7, 1, 1499.00, '2025-07-07 04:06:48', '2025-07-07 04:06:48');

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
-- Table structure for table `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) NOT NULL,
  `tokenable_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `token` varchar(64) NOT NULL,
  `abilities` text DEFAULT NULL,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `detail` text NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `image` text DEFAULT NULL,
  `size` varchar(255) DEFAULT NULL,
  `category` varchar(255) NOT NULL,
  `color` varchar(255) NOT NULL,
  `status` enum('active','inactive','deleted') NOT NULL DEFAULT 'active',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `name`, `detail`, `price`, `image`, `size`, `category`, `color`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Mouse', 'Ant Esports GM810 PRO RGB Rechargeable Wireless Gaming Mouse with Charging Dock - High-Precision Sensor Long-Lasting Battery Up to 6000 DPI PC Gaming Mouse - Wired and Wireless Mouse for PC – White', 1000.00, '1750760555.avif', '1,2', '3', '1,2', 'active', '2025-06-20 05:27:03', '2025-06-24 04:52:35'),
(2, 'Gaming Chair', 'Green Soul Vision Pro Multi-Functional Ergonomic Gaming Chair, with Premium Fabric, 4D Armrests, Integrated Footrest, Sturdy Metal Base & 180° Back Recline (Slate) Installation Provided', 21000.00, '1750417091.webp', '1,3', '1', '1,2,3', 'active', '2025-06-20 05:28:11', '2025-06-20 05:28:11'),
(3, 'Gaming Keyboard', 'EvoFox Fireblade TKL Semi-Mechanical Gaming Keyboard with Rainbow Backlit& Breathing Effect, Floating Keycaps, 19 Anti-Ghosting & 12 Multimedia Keys, Windows Lock Key, Braided Cable (Black)', 1500.00, '1750417171.jpg', '1,2', '3', '1,2', 'active', '2025-06-20 05:29:31', '2025-06-20 05:29:31'),
(4, 'Gaming Controller', 'Cosmic Byte ARES Wireless Controller for PC, Magnetic Triggers, Accurate Joysticks, Dual Vibration, Backit LED Buttons, USB Extension Cable (White)', 2000.00, '1750417244.avif', '2,3', '2', '1,2', 'active', '2025-06-20 05:30:44', '2025-06-20 05:30:44'),
(5, 'Gaming PC', 'TrakinPC Core i5 Gaming PC RGB Cooling Fan (16 GB RAM / 128 GB SSD/500 GB HDD / Win10 Pro) Assembled Desktop Computer (19 inch Display) RGB Keyboard & Mouse, WiFi', 15000.00, '1750417352.jpg', '1,2', '1', '2,3', 'active', '2025-06-20 05:32:32', '2025-06-20 05:32:32'),
(6, 'Headphone', 'boAt Rockerz 450, 15 HRS Battery, 40mm Drivers, Padded Ear Cushions, Integrated Controls, Dual Modes, On Ear Bluetooth Headphones, Wireless Headphone with Mic (Hazel Beige)', 20000.00, '1750417477.avif', '2,3', '2', '1,3', 'active', '2025-06-20 05:34:37', '2025-06-20 05:34:37'),
(7, 'Gaming Mouse', 'High precision wired gaming mouse', 1499.00, '1750758361.jpg', '2,3', '3', '2,3', 'active', '2025-06-24 04:14:02', '2025-06-24 04:16:01'),
(8, 'Mechanical Keyboard', 'RGB mechanical keyboard', 2599.00, '1750758317.jpg', '1,2', '2', '1,3', 'active', '2025-06-24 04:14:02', '2025-06-24 04:15:17'),
(9, 'Gaming Chair', 'Comfortable chair for long sessions', 5999.00, NULL, '2,1', '1', '1,3', 'inactive', '2025-06-24 04:14:02', '2025-06-24 04:14:02'),
(10, 'car', 'Ant Esports GM810 PRO RGB Rechargeable Wireless Gaming Mouse with Charging Dock - High-Precision Sensor Long-Lasting Battery Up to 6000 DPI PC Gaming Mouse - Wired and Wireless Mouse for PC – White', 1000.00, '1750417023.jpg', '', '1', '', 'deleted', '2025-06-24 04:44:27', '2025-06-24 04:46:40'),
(11, 'car', 'car', 1000.00, '1750417023.jpg', '', '1', '', 'deleted', '2025-06-24 04:47:12', '2025-06-24 04:49:31'),
(12, 'Gaming PC', 'Cyntexia Computer Desktop PC (Core I7-4770 / 16GB RAM / 512GB SSD/HDMI/VGA/Ethernet/HD Graphics 4600 / USB 3.0 / Win 11) Basic Software Installed', 25000.00, '1750760622.jpg,1751361240_6863a6d8ab0d3.webp', '1,2', '3', '1,2', 'active', '2025-06-24 04:49:55', '2025-07-01 03:44:00'),
(18, 'Gaming Pc Lenovo', 'Lenovo IdeaCentre 3 Tower Intel Core i7 13620H (16GB RAM/1TB SSD/Windows 11/ Microsoft 365 Basic + Office Home 2024/WiFi 6/Bluetooth 5.2/USB Calliope Keyboard & Mouse/Cloud Grey), 90XW0051IN', 60000.00, '1751281736_68627048c2dd3.jpg,1751360929_6863a5a1df76f.png', '1,2', '1', '1,3', 'active', '2025-06-30 05:38:56', '2025-07-01 03:38:49'),
(19, 'Gaming Chair', 'Green Soul Vision Pro Multi-Functional Ergonomic Gaming Chair, with Premium Fabric, 4D Armrests, Integrated Footrest, Sturdy Metal Base & 180° Back Recline (Slate) Installation Provided', 25000.00, '1751359226_68639efaeed42.png,1751359595_6863a06b2c788.png', '1,2', '1', '1,2', 'active', '2025-07-01 03:05:11', '2025-07-01 03:16:35');

-- --------------------------------------------------------

--
-- Table structure for table `sizes`
--

CREATE TABLE `sizes` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'active',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sizes`
--

INSERT INTO `sizes` (`id`, `name`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Big', 'active', '2025-06-20 05:24:18', '2025-06-20 05:24:18'),
(2, 'Small', 'active', '2025-06-20 05:25:36', '2025-06-20 05:25:36'),
(3, 'mini', 'active', '2025-06-20 05:25:59', '2025-06-20 05:25:59');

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
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Mihir Mehta', 'mca23b023@gmail.com', NULL, '$2y$10$nmy6aRBynmfJdlTvWR.CM.YoTHy633H4WxyNVDpEb5a8E3.262bXC', NULL, '2025-06-10 03:53:08', '2025-06-10 03:53:08'),
(2, 'Mihir Mehta', 'mehtamihir2304@gmail.com', NULL, '$2y$10$Hw3ybQUOZNz8KNwIDabIs.ufrzTXINsnzvzvQ7bYOBuYoVEUA4qWm', NULL, '2025-06-11 03:05:33', '2025-06-11 03:05:33');

-- --------------------------------------------------------

--
-- Table structure for table `user_infos`
--

CREATE TABLE `user_infos` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `data` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`data`)),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `user_infos`
--

INSERT INTO `user_infos` (`id`, `data`, `created_at`, `updated_at`) VALUES
(1, '\"[{\\\"title\\\":\\\"Gaming Chair\\\",\\\"image\\\":\\\"1751446169_3.png\\\",\\\"initial_points\\\":\\\"Good\\\",\\\"extra_points\\\":\\\"Bed\\\"}]\"', '2025-07-02 03:19:29', '2025-07-02 03:19:29'),
(9, '\"[{\\\"title\\\":\\\"Gaming Mouse\\\",\\\"image\\\":\\\"1751448437_butterfly.jpg\\\",\\\"initial_points\\\":\\\"Good\\\",\\\"extra_points\\\":[\\\"Bed\\\",\\\"vdfff\\\",\\\"hfjadhfk\\\"]},{\\\"title\\\":\\\"amka\\\",\\\"image\\\":\\\"1751448437_spider-man.png\\\",\\\"initial_points\\\":\\\"sdasdc\\\",\\\"extra_points\\\":[\\\"kgyjft\\\"]}]\"', '2025-07-02 03:43:12', '2025-07-02 04:04:21');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `addresses`
--
ALTER TABLE `addresses`
  ADD PRIMARY KEY (`id`),
  ADD KEY `addresses_customer_id_foreign` (`customer_id`);

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `admins_mobile_unique` (`mobile`),
  ADD UNIQUE KEY `admins_email_unique` (`email`);

--
-- Indexes for table `carts`
--
ALTER TABLE `carts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `carts_customer_id_foreign` (`customer_id`),
  ADD KEY `carts_product_id_foreign` (`product_id`),
  ADD KEY `carts_size_id_foreign` (`size_id`),
  ADD KEY `carts_color_id_foreign` (`color_id`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `categories_name_unique` (`name`);

--
-- Indexes for table `colors`
--
ALTER TABLE `colors`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `colors_name_unique` (`name`);

--
-- Indexes for table `customers`
--
ALTER TABLE `customers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `customers_mobile_unique` (`mobile`),
  ADD UNIQUE KEY `customers_email_unique` (`email`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `orders_customer_id_foreign` (`customer_id`),
  ADD KEY `orders_address_id_foreign` (`address_id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_items_order_id_foreign` (`order_id`),
  ADD KEY `order_items_product_id_foreign` (`product_id`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sizes`
--
ALTER TABLE `sizes`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `sizes_name_unique` (`name`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- Indexes for table `user_infos`
--
ALTER TABLE `user_infos`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `addresses`
--
ALTER TABLE `addresses`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `carts`
--
ALTER TABLE `carts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `colors`
--
ALTER TABLE `colors`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `customers`
--
ALTER TABLE `customers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=100;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `sizes`
--
ALTER TABLE `sizes`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `user_infos`
--
ALTER TABLE `user_infos`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `addresses`
--
ALTER TABLE `addresses`
  ADD CONSTRAINT `addresses_customer_id_foreign` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `carts`
--
ALTER TABLE `carts`
  ADD CONSTRAINT `carts_color_id_foreign` FOREIGN KEY (`color_id`) REFERENCES `colors` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `carts_customer_id_foreign` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `carts_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `carts_size_id_foreign` FOREIGN KEY (`size_id`) REFERENCES `sizes` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_address_id_foreign` FOREIGN KEY (`address_id`) REFERENCES `addresses` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `orders_customer_id_foreign` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `order_items_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
