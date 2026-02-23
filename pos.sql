-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Feb 23, 2026 at 06:11 AM
-- Server version: 10.6.22-MariaDB-0ubuntu0.22.04.1
-- PHP Version: 8.3.29

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `pos`
--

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
  `name` varchar(255) NOT NULL,
  `icon` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `icon`, `description`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'Vegetable', '🥬', 'Fresh vegetables', 1, '2026-02-21 09:40:40', '2026-02-21 09:40:40'),
(2, 'Coffee & Drinks', '☕', 'Hot and cold beverages', 1, '2026-02-21 09:40:40', '2026-02-21 09:40:40'),
(3, 'Milk & Juice', '🥛', 'Juice & Dairy products', 1, '2026-02-21 09:40:40', '2026-02-21 22:15:13'),
(6, 'Fresh Fruits', '🍎', 'Fresh seasonal fruits', 1, '2026-02-21 09:40:40', '2026-02-21 09:40:40'),
(7, 'Beverages', '🧃', 'Soft drinks and juices', 1, '2026-02-21 09:40:40', '2026-02-21 09:40:40'),
(8, 'Bakery', '🍞', 'Fresh bakery items', 1, '2026-02-21 09:40:40', '2026-02-21 09:40:40');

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
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2026_02_21_145752_add_role_to_users_table', 1),
(5, '2026_02_21_145757_create_categories_table', 1),
(6, '2026_02_21_145758_create_products_table', 1),
(7, '2026_02_21_145758_create_stock_table', 1),
(8, '2026_02_21_145800_create_sales_table', 1),
(9, '2026_02_21_145801_create_sale_items_table', 1),
(10, '2026_02_21_160341_create_settings_table', 2),
(11, '2026_02_22_000001_create_product_variations_table', 3),
(12, '2026_02_22_000002_add_variation_to_sale_items_table', 3),
(13, '2026_02_22_000003_add_gst_to_products_and_variations', 4),
(14, '2026_02_22_000004_add_tax_to_sale_items_and_sales', 4);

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
  `item_code` varchar(255) NOT NULL,
  `category_id` bigint(20) UNSIGNED NOT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `old_price` decimal(10,2) DEFAULT NULL,
  `gst_rate` decimal(5,2) NOT NULL DEFAULT 0.00,
  `image` varchar(255) DEFAULT NULL,
  `icon` varchar(255) DEFAULT NULL,
  `quantity` int(11) NOT NULL DEFAULT 0,
  `alert_quantity` int(11) NOT NULL DEFAULT 10,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `name`, `item_code`, `category_id`, `description`, `price`, `old_price`, `gst_rate`, `image`, `icon`, `quantity`, `alert_quantity`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'Samosa + Ketchup', 'PRD001', 7, 'Alloo Samosa with Tometo Ketchup', 15.00, 20.00, 0.00, 'products/4r8BzVHZsCda6hgPb1pzDz1DUJmmi70mVPjq60cX.png', '🍫', 40, 10, 1, '2026-02-21 09:40:40', '2026-02-22 08:56:09'),
(2, 'Sandwich + Ketchup', 'PRD002', 8, 'Fresh strawberry shortcake', 25.00, 35.00, 0.00, 'products/F2RwDxph2ttKRTKNW6T0jiaVDMZn3J1SfeZxUjDp.png', '🍓', 3, 5, 1, '2026-02-21 09:40:40', '2026-02-22 08:55:33'),
(3, 'Ginger Tea', 'PRD003', 2, 'Citrus fruit mix', 15.00, 20.00, 0.00, 'products/DHAwQO8HbwFowptozv4MEfa7ONpwSHDPaRf9cYqG.png', '🍊', 90, 20, 1, '2026-02-21 09:40:40', '2026-02-22 13:44:57'),
(4, 'Alloo Petties', 'PRD004', 7, 'Healthy dried fruits and nuts', 20.60, 25.00, 0.00, 'products/VOrh4ZCezyDeI11lpHqWwtET3RRvo0GsofpP3AA2.png', '🥜', 65, 15, 1, '2026-02-21 09:40:40', '2026-02-22 08:55:33'),
(5, 'Nescafe Coffee', 'PRD005', 2, 'Premium Nescafe Coffee', 20.00, 25.00, 5.00, 'products/jAadoWgbunD9F2yk5eojutIVxgPvFQzFbVjzA5so.png', '🥩', 86, 10, 1, '2026-02-21 09:40:40', '2026-02-23 05:54:22'),
(6, 'Maggi - Noodles', 'PRD006', 7, 'Noodles Fast Food', 40.00, 50.00, 0.00, 'products/LVAHI2tgB0dipmQVsflDywuF12vG1zfpn0GEfPLW.jpg', '🥕', 55, 10, 1, '2026-02-21 09:40:40', '2026-02-23 05:54:22'),
(7, 'Bread Pakoda', 'PRD007', 7, 'Fresh Bread Pakoda', 25.00, 30.00, 0.00, 'products/eAQ4USxdSnJ712OkdnfcbRlAzYmvKZrxWHOtYEKJ.png', '🐔', 38, 5, 1, '2026-02-21 09:40:40', '2026-02-22 08:50:54'),
(8, 'Veg Fry Rice - Half', 'PRD008', 1, 'Premium Fry Rice', 50.00, 65.00, 0.00, 'products/zZiYp4BHtwMxPChGTZPWPpds2L9sgtKBNtfGipVB.png', '🍄', 42, 10, 1, '2026-02-21 09:40:40', '2026-02-22 13:44:57'),
(9, 'Banana', 'PRD009', 6, 'Banana 3 Pice', 15.00, 20.00, 0.00, 'products/e59ZvuRcIsMpzkexptUF5EXcl8Ts1QAVj3tXWwc6.jpg', '🍌', 100, 10, 1, '2026-02-21 22:21:21', '2026-02-21 22:59:55'),
(10, 'Red Apple', 'PRD0010', 6, 'Apple', 100.00, 150.00, 0.00, 'products/jpss61F4vhBSmDXhZRSoi3fUxjvYxQsNO2bloZzr.png', '🍎', 100, 10, 1, '2026-02-21 22:23:40', '2026-02-21 22:55:48');

-- --------------------------------------------------------

--
-- Table structure for table `product_variations`
--

CREATE TABLE `product_variations` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `unit_type` varchar(255) NOT NULL,
  `unit_value` decimal(10,2) NOT NULL,
  `unit` varchar(255) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `old_price` decimal(10,2) DEFAULT NULL,
  `gst_rate` decimal(5,2) NOT NULL DEFAULT 0.00,
  `quantity` int(11) NOT NULL DEFAULT 0,
  `sku` varchar(255) DEFAULT NULL,
  `is_default` tinyint(1) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `product_variations`
--

INSERT INTO `product_variations` (`id`, `product_id`, `name`, `unit_type`, `unit_value`, `unit`, `price`, `old_price`, `gst_rate`, `quantity`, `sku`, `is_default`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 10, '250 gm', 'weight', 250.00, 'gm', 35.00, 40.00, 0.00, 48, 'PRD0010-W250.00', 1, 1, '2026-02-21 22:55:28', '2026-02-22 08:55:33'),
(2, 9, '12 pc', 'piece', 12.00, 'Pc', 60.00, 70.00, 0.00, 200, 'PRD009-P12.00', 1, 1, '2026-02-21 22:58:54', '2026-02-21 22:59:55'),
(3, 9, '6 pc', 'piece', 6.00, 'Pc', 30.00, 35.00, 0.00, 99, 'PRD009-P6.00', 0, 1, '2026-02-21 23:00:49', '2026-02-21 23:02:45'),
(4, 9, '3 Pc', 'piece', 3.00, 'Pc', 15.00, 20.00, 0.00, 96, 'PRD009-P3', 0, 1, '2026-02-21 23:02:03', '2026-02-23 05:54:22');

-- --------------------------------------------------------

--
-- Table structure for table `sales`
--

CREATE TABLE `sales` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `invoice_number` varchar(255) NOT NULL,
  `cashier_id` bigint(20) UNSIGNED NOT NULL,
  `subtotal` decimal(10,2) NOT NULL,
  `tax_amount` decimal(10,2) NOT NULL DEFAULT 0.00,
  `product_discount` decimal(10,2) NOT NULL DEFAULT 0.00,
  `extra_discount` decimal(10,2) NOT NULL DEFAULT 0.00,
  `coupon_discount` decimal(10,2) NOT NULL DEFAULT 0.00,
  `total` decimal(10,2) NOT NULL,
  `paid_amount` decimal(10,2) NOT NULL,
  `change_amount` decimal(10,2) NOT NULL DEFAULT 0.00,
  `payment_method` enum('cash','card','upi') NOT NULL DEFAULT 'cash',
  `customer_name` varchar(255) DEFAULT NULL,
  `customer_phone` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sales`
--

INSERT INTO `sales` (`id`, `invoice_number`, `cashier_id`, `subtotal`, `tax_amount`, `product_discount`, `extra_discount`, `coupon_discount`, `total`, `paid_amount`, `change_amount`, `payment_method`, `customer_name`, `customer_phone`, `created_at`, `updated_at`) VALUES
(1, 'INV-20260221-0001', 1, 211.20, 0.00, 0.00, 0.00, 0.00, 211.20, 221.20, 10.00, 'cash', NULL, NULL, '2026-02-21 09:45:14', '2026-02-21 09:45:14'),
(2, 'INV-20260221-0002', 1, 211.20, 0.00, 0.00, 0.00, 0.00, 211.20, 211.20, 0.00, 'upi', NULL, NULL, '2026-02-21 09:56:26', '2026-02-21 09:56:26'),
(3, 'INV-20260221-0003', 2, 211.20, 0.00, 0.00, 0.00, 0.00, 211.20, 211.20, 0.00, 'upi', NULL, NULL, '2026-02-21 09:57:28', '2026-02-21 09:57:28'),
(4, 'INV-20260221-0004', 2, 316.80, 0.00, 0.00, 0.00, 0.00, 316.80, 316.80, 0.00, 'cash', NULL, NULL, '2026-02-21 10:04:33', '2026-02-21 10:04:33'),
(5, 'INV-20260221-0005', 2, 209.20, 0.00, 0.00, 0.00, 0.00, 209.20, 209.20, 0.00, 'card', NULL, NULL, '2026-02-21 10:19:11', '2026-02-21 10:19:11'),
(6, 'INV-20260221-0006', 2, 211.20, 0.00, 0.00, 0.00, 0.00, 211.20, 211.20, 0.00, 'cash', NULL, NULL, '2026-02-21 10:23:27', '2026-02-21 10:23:27'),
(7, 'INV-20260221-0007', 2, 1056.00, 0.00, 0.00, 0.00, 0.00, 1056.00, 1056.00, 0.00, 'cash', NULL, NULL, '2026-02-21 10:25:16', '2026-02-21 10:25:16'),
(8, 'INV-20260221-0008', 2, 1900.80, 0.00, 0.00, 0.00, 0.00, 1900.80, 1900.80, 0.00, 'cash', NULL, NULL, '2026-02-21 11:06:39', '2026-02-21 11:06:39'),
(9, 'INV-20260221-0009', 1, 75.60, 0.00, 0.00, 0.00, 0.00, 75.60, 75.60, 0.00, 'cash', NULL, NULL, '2026-02-21 11:31:02', '2026-02-21 11:31:02'),
(10, 'INV-20260221-0010', 1, 156.80, 0.00, 0.00, 0.00, 0.00, 156.80, 156.80, 0.00, 'cash', NULL, NULL, '2026-02-21 11:35:36', '2026-02-21 11:35:36'),
(11, 'INV-20260222-0011', 1, 90.00, 0.00, 0.00, 0.00, 0.00, 90.00, 90.00, 0.00, 'cash', NULL, NULL, '2026-02-21 22:02:57', '2026-02-21 22:02:57'),
(12, 'INV-20260222-0012', 1, 45.00, 0.00, 0.00, 0.00, 0.00, 45.00, 45.00, 0.00, 'cash', NULL, NULL, '2026-02-21 23:02:45', '2026-02-21 23:02:45'),
(13, 'INV-20260222-0013', 1, 100.00, 5.00, 0.00, 0.00, 0.00, 105.00, 105.00, 0.00, 'upi', NULL, NULL, '2026-02-21 23:18:41', '2026-02-21 23:18:41'),
(14, 'INV-20260222-0014', 1, 75.60, 2.00, 0.00, 0.00, 0.00, 77.60, 77.60, 0.00, 'upi', NULL, NULL, '2026-02-21 23:19:52', '2026-02-21 23:19:52'),
(15, 'INV-20260222-0015', 2, 50.00, 1.00, 0.00, 0.00, 0.00, 51.00, 51.00, 0.00, 'upi', NULL, NULL, '2026-02-21 23:49:01', '2026-02-21 23:49:01'),
(16, 'INV-20260222-0016', 1, 200.00, 0.00, 0.00, 0.00, 0.00, 200.00, 200.00, 0.00, 'upi', NULL, NULL, '2026-02-22 08:10:23', '2026-02-22 08:10:23'),
(17, 'INV-20260222-0017', 1, 60.00, 1.00, 0.00, 0.00, 0.00, 61.00, 61.00, 0.00, 'card', NULL, NULL, '2026-02-22 08:22:41', '2026-02-22 08:22:41'),
(18, 'INV-20260222-0018', 1, 50.00, 1.00, 0.00, 0.00, 0.00, 51.00, 51.00, 0.00, 'cash', NULL, NULL, '2026-02-22 08:29:34', '2026-02-22 08:29:34'),
(19, 'INV-20260222-0019', 2, 245.60, 1.00, 0.00, 0.00, 0.00, 246.60, 246.60, 0.00, 'cash', NULL, NULL, '2026-02-22 08:50:54', '2026-02-22 08:50:54'),
(20, 'INV-20260222-0020', 2, 45.60, 0.00, 0.00, 0.00, 0.00, 45.60, 45.60, 0.00, 'cash', NULL, NULL, '2026-02-22 08:53:58', '2026-02-22 08:53:58'),
(21, 'INV-20260222-0021', 2, 95.60, 0.00, 0.00, 0.00, 0.00, 95.60, 95.60, 0.00, 'card', NULL, NULL, '2026-02-22 08:55:33', '2026-02-22 08:55:33'),
(22, 'INV-20260222-0022', 2, 65.00, 0.00, 0.00, 0.00, 0.00, 65.00, 65.00, 0.00, 'card', NULL, NULL, '2026-02-22 08:56:09', '2026-02-22 08:56:09'),
(23, 'INV-20260222-0023', 2, 85.00, 1.00, 0.00, 0.00, 0.00, 86.00, 86.00, 0.00, 'cash', NULL, NULL, '2026-02-22 13:44:57', '2026-02-22 13:44:57'),
(24, 'INV-20260223-0024', 1, 120.00, 0.00, 0.00, 0.00, 0.00, 120.00, 120.00, 0.00, 'cash', NULL, NULL, '2026-02-23 05:52:44', '2026-02-23 05:52:44'),
(25, 'INV-20260223-0025', 1, 95.00, 2.00, 0.00, 0.00, 0.00, 97.00, 97.00, 0.00, 'cash', NULL, NULL, '2026-02-23 05:54:22', '2026-02-23 05:54:22');

-- --------------------------------------------------------

--
-- Table structure for table `sale_items`
--

CREATE TABLE `sale_items` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `sale_id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `product_variation_id` bigint(20) UNSIGNED DEFAULT NULL,
  `variation_name` varchar(255) DEFAULT NULL,
  `quantity` int(11) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `gst_rate` decimal(5,2) NOT NULL DEFAULT 0.00,
  `gst_amount` decimal(10,2) NOT NULL DEFAULT 0.00,
  `subtotal` decimal(10,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sale_items`
--

INSERT INTO `sale_items` (`id`, `sale_id`, `product_id`, `product_variation_id`, `variation_name`, `quantity`, `price`, `gst_rate`, `gst_amount`, `subtotal`, `created_at`, `updated_at`) VALUES
(1, 1, 3, NULL, NULL, 1, 105.60, 0.00, 0.00, 105.60, '2026-02-21 09:45:14', '2026-02-21 09:45:14'),
(2, 1, 4, NULL, NULL, 1, 105.60, 0.00, 0.00, 105.60, '2026-02-21 09:45:14', '2026-02-21 09:45:14'),
(3, 2, 1, NULL, NULL, 1, 105.60, 0.00, 0.00, 105.60, '2026-02-21 09:56:26', '2026-02-21 09:56:26'),
(4, 2, 8, NULL, NULL, 1, 105.60, 0.00, 0.00, 105.60, '2026-02-21 09:56:26', '2026-02-21 09:56:26'),
(5, 3, 3, NULL, NULL, 1, 105.60, 0.00, 0.00, 105.60, '2026-02-21 09:57:28', '2026-02-21 09:57:28'),
(6, 3, 2, NULL, NULL, 1, 105.60, 0.00, 0.00, 105.60, '2026-02-21 09:57:28', '2026-02-21 09:57:28'),
(7, 4, 3, NULL, NULL, 1, 105.60, 0.00, 0.00, 105.60, '2026-02-21 10:04:33', '2026-02-21 10:04:33'),
(8, 4, 7, NULL, NULL, 1, 105.60, 0.00, 0.00, 105.60, '2026-02-21 10:04:33', '2026-02-21 10:04:33'),
(9, 4, 8, NULL, NULL, 1, 105.60, 0.00, 0.00, 105.60, '2026-02-21 10:04:33', '2026-02-21 10:04:33'),
(10, 5, 2, NULL, NULL, 1, 105.60, 0.00, 0.00, 105.60, '2026-02-21 10:19:11', '2026-02-21 10:19:11'),
(11, 5, 5, NULL, NULL, 1, 103.60, 0.00, 0.00, 103.60, '2026-02-21 10:19:11', '2026-02-21 10:19:11'),
(12, 6, 4, NULL, NULL, 1, 105.60, 0.00, 0.00, 105.60, '2026-02-21 10:23:27', '2026-02-21 10:23:27'),
(13, 6, 3, NULL, NULL, 1, 105.60, 0.00, 0.00, 105.60, '2026-02-21 10:23:27', '2026-02-21 10:23:27'),
(14, 7, 2, NULL, NULL, 10, 105.60, 0.00, 0.00, 1056.00, '2026-02-21 10:25:16', '2026-02-21 10:25:16'),
(15, 8, 2, NULL, NULL, 18, 105.60, 0.00, 0.00, 1900.80, '2026-02-21 11:06:39', '2026-02-21 11:06:39'),
(16, 9, 1, NULL, NULL, 1, 15.00, 0.00, 0.00, 15.00, '2026-02-21 11:31:02', '2026-02-21 11:31:02'),
(17, 9, 2, NULL, NULL, 1, 25.00, 0.00, 0.00, 25.00, '2026-02-21 11:31:02', '2026-02-21 11:31:02'),
(18, 9, 3, NULL, NULL, 1, 15.00, 0.00, 0.00, 15.00, '2026-02-21 11:31:02', '2026-02-21 11:31:02'),
(19, 9, 4, NULL, NULL, 1, 20.60, 0.00, 0.00, 20.60, '2026-02-21 11:31:02', '2026-02-21 11:31:02'),
(20, 10, 1, NULL, NULL, 2, 15.00, 0.00, 0.00, 30.00, '2026-02-21 11:35:36', '2026-02-21 11:35:36'),
(21, 10, 2, NULL, NULL, 2, 25.00, 0.00, 0.00, 50.00, '2026-02-21 11:35:36', '2026-02-21 11:35:36'),
(22, 10, 3, NULL, NULL, 1, 15.00, 0.00, 0.00, 15.00, '2026-02-21 11:35:36', '2026-02-21 11:35:36'),
(23, 10, 4, NULL, NULL, 3, 20.60, 0.00, 0.00, 61.80, '2026-02-21 11:35:36', '2026-02-21 11:35:36'),
(24, 11, 1, NULL, NULL, 1, 15.00, 0.00, 0.00, 15.00, '2026-02-21 22:02:57', '2026-02-21 22:02:57'),
(25, 11, 7, NULL, NULL, 1, 25.00, 0.00, 0.00, 25.00, '2026-02-21 22:02:57', '2026-02-21 22:02:57'),
(26, 11, 8, NULL, NULL, 1, 50.00, 0.00, 0.00, 50.00, '2026-02-21 22:02:57', '2026-02-21 22:02:57'),
(27, 12, 9, 4, '3 Pc', 1, 15.00, 0.00, 0.00, 15.00, '2026-02-21 23:02:45', '2026-02-21 23:02:45'),
(28, 12, 9, 3, '6 pc', 1, 30.00, 0.00, 0.00, 30.00, '2026-02-21 23:02:45', '2026-02-21 23:02:45'),
(29, 13, 5, NULL, NULL, 5, 20.00, 5.00, 5.00, 100.00, '2026-02-21 23:18:42', '2026-02-21 23:18:42'),
(30, 14, 4, NULL, NULL, 1, 20.60, 0.00, 0.00, 20.60, '2026-02-21 23:19:52', '2026-02-21 23:19:52'),
(31, 14, 1, NULL, NULL, 1, 15.00, 0.00, 0.00, 15.00, '2026-02-21 23:19:52', '2026-02-21 23:19:52'),
(32, 14, 5, NULL, NULL, 2, 20.00, 5.00, 2.00, 40.00, '2026-02-21 23:19:52', '2026-02-21 23:19:52'),
(33, 15, 1, NULL, NULL, 1, 15.00, 0.00, 0.00, 15.00, '2026-02-21 23:49:01', '2026-02-21 23:49:01'),
(34, 15, 5, NULL, NULL, 1, 20.00, 5.00, 1.00, 20.00, '2026-02-21 23:49:01', '2026-02-21 23:49:01'),
(35, 15, 9, 4, '3 Pc', 1, 15.00, 0.00, 0.00, 15.00, '2026-02-21 23:49:01', '2026-02-21 23:49:01'),
(36, 16, 8, NULL, NULL, 4, 50.00, 0.00, 0.00, 200.00, '2026-02-22 08:10:23', '2026-02-22 08:10:23'),
(37, 17, 5, NULL, NULL, 1, 20.00, 5.00, 1.00, 20.00, '2026-02-22 08:22:41', '2026-02-22 08:22:41'),
(38, 17, 3, NULL, NULL, 1, 15.00, 0.00, 0.00, 15.00, '2026-02-22 08:22:41', '2026-02-22 08:22:41'),
(39, 17, 2, NULL, NULL, 1, 25.00, 0.00, 0.00, 25.00, '2026-02-22 08:22:41', '2026-02-22 08:22:41'),
(40, 18, 9, 4, '3 Pc', 1, 15.00, 0.00, 0.00, 15.00, '2026-02-22 08:29:35', '2026-02-22 08:29:35'),
(41, 18, 5, NULL, NULL, 1, 20.00, 5.00, 1.00, 20.00, '2026-02-22 08:29:35', '2026-02-22 08:29:35'),
(42, 18, 3, NULL, NULL, 1, 15.00, 0.00, 0.00, 15.00, '2026-02-22 08:29:35', '2026-02-22 08:29:35'),
(43, 19, 10, 1, '250 gm', 1, 35.00, 0.00, 0.00, 35.00, '2026-02-22 08:50:54', '2026-02-22 08:50:54'),
(44, 19, 4, NULL, NULL, 1, 20.60, 0.00, 0.00, 20.60, '2026-02-22 08:50:54', '2026-02-22 08:50:54'),
(45, 19, 1, NULL, NULL, 1, 15.00, 0.00, 0.00, 15.00, '2026-02-22 08:50:54', '2026-02-22 08:50:54'),
(46, 19, 2, NULL, NULL, 1, 25.00, 0.00, 0.00, 25.00, '2026-02-22 08:50:54', '2026-02-22 08:50:54'),
(47, 19, 3, NULL, NULL, 1, 15.00, 0.00, 0.00, 15.00, '2026-02-22 08:50:54', '2026-02-22 08:50:54'),
(48, 19, 5, NULL, NULL, 1, 20.00, 5.00, 1.00, 20.00, '2026-02-22 08:50:54', '2026-02-22 08:50:54'),
(49, 19, 6, NULL, NULL, 1, 40.00, 0.00, 0.00, 40.00, '2026-02-22 08:50:54', '2026-02-22 08:50:54'),
(50, 19, 7, NULL, NULL, 1, 25.00, 0.00, 0.00, 25.00, '2026-02-22 08:50:54', '2026-02-22 08:50:54'),
(51, 19, 8, NULL, NULL, 1, 50.00, 0.00, 0.00, 50.00, '2026-02-22 08:50:54', '2026-02-22 08:50:54'),
(52, 20, 2, NULL, NULL, 1, 25.00, 0.00, 0.00, 25.00, '2026-02-22 08:53:58', '2026-02-22 08:53:58'),
(53, 20, 4, NULL, NULL, 1, 20.60, 0.00, 0.00, 20.60, '2026-02-22 08:53:58', '2026-02-22 08:53:58'),
(54, 21, 4, NULL, NULL, 1, 20.60, 0.00, 0.00, 20.60, '2026-02-22 08:55:33', '2026-02-22 08:55:33'),
(55, 21, 2, NULL, NULL, 1, 25.00, 0.00, 0.00, 25.00, '2026-02-22 08:55:33', '2026-02-22 08:55:33'),
(56, 21, 1, NULL, NULL, 1, 15.00, 0.00, 0.00, 15.00, '2026-02-22 08:55:33', '2026-02-22 08:55:33'),
(57, 21, 10, 1, '250 gm', 1, 35.00, 0.00, 0.00, 35.00, '2026-02-22 08:55:33', '2026-02-22 08:55:33'),
(58, 22, 1, NULL, NULL, 1, 15.00, 0.00, 0.00, 15.00, '2026-02-22 08:56:09', '2026-02-22 08:56:09'),
(59, 22, 8, NULL, NULL, 1, 50.00, 0.00, 0.00, 50.00, '2026-02-22 08:56:09', '2026-02-22 08:56:09'),
(60, 23, 3, NULL, NULL, 1, 15.00, 0.00, 0.00, 15.00, '2026-02-22 13:44:57', '2026-02-22 13:44:57'),
(61, 23, 5, NULL, NULL, 1, 20.00, 5.00, 1.00, 20.00, '2026-02-22 13:44:57', '2026-02-22 13:44:57'),
(62, 23, 8, NULL, NULL, 1, 50.00, 0.00, 0.00, 50.00, '2026-02-22 13:44:57', '2026-02-22 13:44:57'),
(63, 24, 6, NULL, NULL, 3, 40.00, 0.00, 0.00, 120.00, '2026-02-23 05:52:44', '2026-02-23 05:52:44'),
(64, 25, 6, NULL, NULL, 1, 40.00, 0.00, 0.00, 40.00, '2026-02-23 05:54:22', '2026-02-23 05:54:22'),
(65, 25, 5, NULL, NULL, 2, 20.00, 5.00, 2.00, 40.00, '2026-02-23 05:54:22', '2026-02-23 05:54:22'),
(66, 25, 9, 4, '3 Pc', 1, 15.00, 0.00, 0.00, 15.00, '2026-02-23 05:54:22', '2026-02-23 05:54:22');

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
('99U07J9GtwAJNnYz5Qo2AjhhMVodN5EQl1V0FEwZ', NULL, '104.23.170.42', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/110.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiNjJWZkFaVktnMnNkekJBdHhobUdOQmJwU1ZMN3J3RjlFU2NyaU5xVSI7czozOiJ1cmwiO2E6MTp7czo4OiJpbnRlbmRlZCI7czo1MToiaHR0cHM6Ly9wb3MubGlua3JhYmJpdC5vbmxpbmUvYWRtaW4vcHJvZHVjdHMvY3JlYXRlIjt9czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzU6Imh0dHBzOi8vcG9zLmxpbmtyYWJiaXQub25saW5lL2xvZ2luIjtzOjU6InJvdXRlIjtzOjU6ImxvZ2luIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1771825847),
('AQfOOonOaYKJMVNKsMCZpggkXMfZ6spmYncmp21a', NULL, '172.70.47.144', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoicnYwbWk2SnRWSlNKQmt6bmFmcEE5a05PVktQUHJMWnZRUm9UTE5xMiI7czozOiJ1cmwiO2E6MTp7czo4OiJpbnRlbmRlZCI7czo0NToiaHR0cHM6Ly9wb3MubGlua3JhYmJpdC5vbmxpbmUvYWRtaW4vZGFzaGJvYXJkIjt9czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzU6Imh0dHBzOi8vcG9zLmxpbmtyYWJiaXQub25saW5lL2xvZ2luIjtzOjU6InJvdXRlIjtzOjU6ImxvZ2luIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1771825839),
('hIJ6DpsUghmegIcZKCFGKxqW668krdMAhWiAbpVR', 2, '104.23.251.148', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Mobile Safari/537.36', 'YTo1OntzOjY6Il90b2tlbiI7czo0MDoiMm8ybDA4cGluN25IVHdCNTJ3R2pKbFozNURiSXluV0dEa0M4MnRkWiI7czozOiJ1cmwiO2E6MDp7fXM6OToiX3ByZXZpb3VzIjthOjI6e3M6MzoidXJsIjtzOjMzOiJodHRwczovL3Bvcy5saW5rcmFiYml0Lm9ubGluZS9wb3MiO3M6NToicm91dGUiO3M6MTM6InBvcy5kYXNoYm9hcmQiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX1zOjUwOiJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI7aToyO30=', 1771819729),
('NALokBhLHA7MEHul7BAt81pDpVoFVPbB7xRyUqJq', NULL, '104.23.172.97', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiUTF2em5rSkxYVWt3TDVkWjhyUG1US3BsOVVTYldUSW45bmFRU2pWSyI7czozOiJ1cmwiO2E6MTp7czo4OiJpbnRlbmRlZCI7czo0OToiaHR0cHM6Ly9wb3MubGlua3JhYmJpdC5vbmxpbmUvYWRtaW4vcmVwb3J0cy9zYWxlcyI7fXM6OToiX3ByZXZpb3VzIjthOjI6e3M6MzoidXJsIjtzOjM1OiJodHRwczovL3Bvcy5saW5rcmFiYml0Lm9ubGluZS9sb2dpbiI7czo1OiJyb3V0ZSI7czo1OiJsb2dpbiI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1771825866),
('ObhkzBnTSMTNQh7R9bUEhsLBy9Uoyf2lrLlaRY5L', NULL, '162.159.113.116', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiWVdOaHQwT0M5UlEzYWVtN1BINlVRMkE3NWtRUEd4bHZ3Z2x2aWRDcCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzU6Imh0dHBzOi8vcG9zLmxpbmtyYWJiaXQub25saW5lL2xvZ2luIjtzOjU6InJvdXRlIjtzOjU6ImxvZ2luIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1771825816),
('PjKybS1LyEkOZ7Rf7JZD8IzhsxeeldMsXdtDyx7d', NULL, '172.70.46.82', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiYUVJNENxdDkzSEhRenVTNGR4ZFNqN21MQzZBV0NWUFVYbU5GY0F0dCI7czozOiJ1cmwiO2E6MTp7czo4OiJpbnRlbmRlZCI7czo0MjoiaHR0cHM6Ly9wb3MubGlua3JhYmJpdC5vbmxpbmUvcG9zL215LXNhbGVzIjt9czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzU6Imh0dHBzOi8vcG9zLmxpbmtyYWJiaXQub25saW5lL2xvZ2luIjtzOjU6InJvdXRlIjtzOjU6ImxvZ2luIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1771826013),
('T4CAI6T6ififTNCOuDDYpN8G48VAzbAoJ35IVQIq', NULL, '104.22.48.237', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiUXFlaElFd1Y0ZHNqVXNvODdlU09pUzkzVHNTeXBrbTEyN1g2WTcxQiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzU6Imh0dHBzOi8vcG9zLmxpbmtyYWJiaXQub25saW5lL2xvZ2luIjtzOjU6InJvdXRlIjtzOjU6ImxvZ2luIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1771826991),
('TkSwMlsIxCIWfulZo2f77kY2WJxxaVseDnU5KHMk', NULL, '104.23.166.136', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) SamsungBrowser/29.0 Chrome/136.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoic0lTZGdRbndJQWxpamJrY3M4QkZxaGd0U1lDRXVrOGFhcjU0am9JViI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzU6Imh0dHBzOi8vcG9zLmxpbmtyYWJiaXQub25saW5lL2xvZ2luIjtzOjU6InJvdXRlIjtzOjU6ImxvZ2luIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1771824776),
('XmTLVYWZrKKEIOoSngs2QhEigVqPs3rFNjTPuxPf', NULL, '104.23.172.97', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoicWdEZ29WNEZPN1Roc0ZRb3E1dXdCNUNqbmExVDF2U3d6VmhDNmpJViI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzU6Imh0dHBzOi8vcG9zLmxpbmtyYWJiaXQub25saW5lL2xvZ2luIjtzOjU6InJvdXRlIjtzOjU6ImxvZ2luIjt9fQ==', 1771826099);

-- --------------------------------------------------------

--
-- Table structure for table `settings`
--

CREATE TABLE `settings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `store_name` varchar(255) NOT NULL DEFAULT 'Grostore POS',
  `store_logo` varchar(255) DEFAULT NULL,
  `currency` varchar(255) NOT NULL DEFAULT '₹',
  `currency_code` varchar(255) NOT NULL DEFAULT 'INR',
  `invoice_format` enum('a4','thermal') NOT NULL DEFAULT 'thermal',
  `gst_number` varchar(255) DEFAULT NULL,
  `store_address` varchar(255) DEFAULT NULL,
  `store_phone` varchar(255) DEFAULT NULL,
  `store_email` varchar(255) DEFAULT NULL,
  `tax_percentage` decimal(5,2) NOT NULL DEFAULT 0.00,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `settings`
--

INSERT INTO `settings` (`id`, `store_name`, `store_logo`, `currency`, `currency_code`, `invoice_format`, `gst_number`, `store_address`, `store_phone`, `store_email`, `tax_percentage`, `created_at`, `updated_at`) VALUES
(1, 'Agerwal`s Bakery', 'logos/qFLHF2jQkw45T4tDUL8uoi8qoswg7pgy8sPeIMt3.png', '₹', 'INR', 'thermal', '09BXWPS9173A1ZP', 'LGF 10 ANORA KALAN SAI COMPLEX', '+91-9457790679', 'info@digitalcreativeinternational.com', 0.00, '2026-02-21 10:37:37', '2026-02-22 08:23:54');

-- --------------------------------------------------------

--
-- Table structure for table `stock`
--

CREATE TABLE `stock` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `type` enum('in','out') NOT NULL,
  `quantity` int(11) NOT NULL,
  `remarks` text DEFAULT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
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
  `role` enum('admin','cashier') NOT NULL DEFAULT 'cashier',
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `role`, `is_active`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Admin User', 'admin@grostore.com', 'admin', 1, NULL, '$2y$12$SxqJ6lfUi7paUO6yb9wj7evN5s3xrR46ZbC8X3rewq4dZ3Dbexjiq', NULL, '2026-02-21 09:40:40', '2026-02-21 09:40:40'),
(2, 'John Cashier', 'cashier@grostore.com', 'cashier', 1, NULL, '$2y$12$gCiiTXXV2XaPB79WbEleCu3hwaW81o.ejP944IereF6GXK3Xitj2.', NULL, '2026-02-21 09:40:40', '2026-02-21 09:40:40');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_expiration_index` (`expiration`);

--
-- Indexes for table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_locks_expiration_index` (`expiration`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`);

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
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `products_item_code_unique` (`item_code`),
  ADD KEY `products_category_id_foreign` (`category_id`);

--
-- Indexes for table `product_variations`
--
ALTER TABLE `product_variations`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `product_variations_sku_unique` (`sku`),
  ADD KEY `product_variations_product_id_foreign` (`product_id`);

--
-- Indexes for table `sales`
--
ALTER TABLE `sales`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `sales_invoice_number_unique` (`invoice_number`),
  ADD KEY `sales_cashier_id_foreign` (`cashier_id`);

--
-- Indexes for table `sale_items`
--
ALTER TABLE `sale_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sale_items_sale_id_foreign` (`sale_id`),
  ADD KEY `sale_items_product_id_foreign` (`product_id`),
  ADD KEY `sale_items_product_variation_id_foreign` (`product_variation_id`);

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
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `stock`
--
ALTER TABLE `stock`
  ADD PRIMARY KEY (`id`),
  ADD KEY `stock_product_id_foreign` (`product_id`),
  ADD KEY `stock_user_id_foreign` (`user_id`);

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
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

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
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `product_variations`
--
ALTER TABLE `product_variations`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `sales`
--
ALTER TABLE `sales`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `sale_items`
--
ALTER TABLE `sale_items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=67;

--
-- AUTO_INCREMENT for table `settings`
--
ALTER TABLE `settings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `stock`
--
ALTER TABLE `stock`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `product_variations`
--
ALTER TABLE `product_variations`
  ADD CONSTRAINT `product_variations_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `sales`
--
ALTER TABLE `sales`
  ADD CONSTRAINT `sales_cashier_id_foreign` FOREIGN KEY (`cashier_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `sale_items`
--
ALTER TABLE `sale_items`
  ADD CONSTRAINT `sale_items_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `sale_items_product_variation_id_foreign` FOREIGN KEY (`product_variation_id`) REFERENCES `product_variations` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `sale_items_sale_id_foreign` FOREIGN KEY (`sale_id`) REFERENCES `sales` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `stock`
--
ALTER TABLE `stock`
  ADD CONSTRAINT `stock_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `stock_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
