-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jul 02, 2026 at 12:54 PM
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
-- Database: `agri_potato_marketplace`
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

--
-- Dumping data for table `cache`
--

INSERT INTO `cache` (`key`, `value`, `expiration`) VALUES
('f1@gmail.com|127.0.0.1:timer', 'i:1782723559;', 1782723559),
('f1@gmail.com|127.0.0.1', 'i:1;', 1782723559),
('f@gmail.com|127.0.0.1:timer', 'i:1782913466;', 1782913467),
('f@gmail.com|127.0.0.1', 'i:2;', 1782913467),
('c@gmail.com|127.0.0.1:timer', 'i:1782931621;', 1782931621),
('c@gmail.com|127.0.0.1', 'i:1;', 1782931621);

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
-- Table structure for table `delivery_assignments`
--

CREATE TABLE `delivery_assignments` (
  `id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `driver_id` int(11) NOT NULL,
  `vehicle_id` int(11) NOT NULL,
  `status` varchar(50) DEFAULT 'assigned',
  `assigned_at` timestamp NULL DEFAULT current_timestamp(),
  `delivered_at` timestamp NULL DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `delivery_assignments`
--

INSERT INTO `delivery_assignments` (`id`, `order_id`, `driver_id`, `vehicle_id`, `status`, `assigned_at`, `delivered_at`, `notes`, `created_at`, `updated_at`) VALUES
(1, 1, 7, 1, 'assigned', '2026-06-19 08:09:06', NULL, NULL, '2026-06-19 08:02:36', '2026-06-19 08:09:06'),
(2, 2, 7, 1, 'assigned', '2026-06-29 06:08:58', NULL, 'xyz', '2026-06-29 06:08:58', '2026-06-29 06:08:58');

-- --------------------------------------------------------

--
-- Table structure for table `farmers`
--

CREATE TABLE `farmers` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `farm_name` varchar(150) DEFAULT NULL,
  `district` varchar(100) DEFAULT NULL,
  `village` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `farmers`
--

INSERT INTO `farmers` (`id`, `user_id`, `farm_name`, `district`, `village`, `created_at`, `updated_at`) VALUES
(3, 5, 'cathy', 'ntcheu', 'njolomole', '2026-05-19 10:51:47', '2026-05-19 10:52:30');

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--

CREATE TABLE `notifications` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `order_id` int(11) DEFAULT NULL,
  `title` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `type` varchar(100) DEFAULT 'general',
  `is_read` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `notifications`
--

INSERT INTO `notifications` (`id`, `user_id`, `order_id`, `title`, `message`, `type`, `is_read`, `created_at`, `updated_at`) VALUES
(1, 2, 14, 'Order status updated', 'Your order ORD-1778257397-87943 is now confirmed.', 'order_status', 0, '2026-05-13 17:23:13', '2026-05-13 17:23:13'),
(2, 5, 3, 'Order status updated', 'Your order ORD-1778597541-3326 is now confirmed.', 'order_status', 0, '2026-05-13 17:23:45', '2026-05-13 17:23:45'),
(3, 5, 3, 'New confirmed order', 'Order ORD-1778597541-3326 has been confirmed. Please check the order details.', 'order_confirmed', 1, '2026-05-13 17:23:45', '2026-05-13 17:25:07'),
(4, 5, 16, 'Order status updated', 'Your order ORD-1778597566-62434 is now cancelled.', 'order_status', 0, '2026-05-13 17:23:55', '2026-05-13 17:23:55'),
(5, 2, 14, 'Order status updated', 'Your order ORD-1778257397-87943 is now delivered.', 'order_status', 1, '2026-05-13 17:40:09', '2026-05-15 03:37:58'),
(6, 2, 18, 'Order status updated', 'Your order ORD-1779194619-7749 is now confirmed.', 'order_status', 1, '2026-05-19 10:45:17', '2026-05-19 10:47:02'),
(7, 5, 18, 'New confirmed order', 'Order ORD-1779194619-7749 has been confirmed. Please check the order details.', 'order_confirmed', 0, '2026-05-19 10:45:17', '2026-05-19 10:45:17'),
(8, 4, 23, 'Order status updated', 'Your order ORD-1782722973-5962 is now delivered.', 'order_status', 1, '2026-07-01 16:43:26', '2026-07-01 17:05:19');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `order_number` varchar(50) DEFAULT NULL,
  `total_amount` decimal(10,2) NOT NULL,
  `status` enum('pending','confirmed','delivered','cancelled') DEFAULT 'pending',
  `payment_status` enum('pending','paid') DEFAULT 'pending',
  `delivery_address` text DEFAULT NULL,
  `order_date` datetime DEFAULT current_timestamp(),
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `user_id`, `order_number`, `total_amount`, `status`, `payment_status`, `delivery_address`, `order_date`, `created_at`, `updated_at`) VALUES
(1, 4, 'ORD-1778148838-1844', 440.00, 'delivered', 'pending', 'ASCAC', '2026-05-13 12:13:58', '2026-03-08 08:13:58', '2026-05-15 06:21:09'),
(2, 2, 'ORD-1778257397-8794', 220.00, 'confirmed', 'pending', 'mzuzu', '2026-04-30 18:23:17', '2026-04-06 14:23:17', '2026-05-15 06:21:36'),
(3, 5, 'ORD-1778597541-3326', 132.00, 'delivered', 'pending', 'yjgyj', '2026-05-04 16:52:21', '2026-05-12 12:52:21', '2026-05-15 06:20:26'),
(4, 5, 'ORD-1778597566-6243', 88.00, 'pending', 'pending', 'hgh', '2026-05-12 16:52:46', '2026-05-12 12:52:46', '2026-05-15 06:21:42'),
(13, 4, 'ORD-1778148838-18444', 440.00, 'delivered', 'pending', 'ASCAC', '2026-05-09 12:13:58', '2026-05-07 08:13:58', '2026-05-12 14:55:26'),
(14, 2, 'ORD-1778257397-87943', 220.00, 'delivered', 'pending', 'mzuzu', '2026-05-08 18:23:17', '2026-05-11 14:23:17', '2026-05-13 17:40:09'),
(15, 5, 'ORD-1778597541-33263', 132.00, 'delivered', 'pending', 'yjgyj', '2026-05-12 16:52:21', '2026-05-12 12:52:21', '2026-05-12 14:53:16'),
(16, 5, 'ORD-1778597566-62434', 88.00, 'cancelled', 'pending', 'hgh', '2026-05-11 16:52:46', '2026-05-10 12:52:46', '2026-05-13 17:23:55'),
(17, 2, 'ORD-1778823688-4567', 44.00, 'delivered', 'pending', 'mzuzu', '2026-05-15 07:41:28', '2026-05-15 03:41:28', '2026-05-15 06:19:19'),
(18, 2, 'ORD-1779194619-7749', 308.00, 'confirmed', 'pending', 'mzuzu', '2026-05-19 14:43:39', '2026-05-19 10:43:39', '2026-05-19 10:45:17'),
(19, 4, 'ORD-1781855442-2966', 88.00, 'pending', 'paid', 'm', '2026-06-19 09:50:42', '2026-06-19 05:50:42', '2026-06-19 05:50:42'),
(20, 4, 'ORD-1781856568-5648', 88.00, 'pending', 'paid', 'm', '2026-06-19 10:09:28', '2026-06-19 06:09:28', '2026-06-19 06:09:28'),
(21, 4, 'ORD-1781857671-2515', 88.00, 'pending', 'paid', 'm', '2026-06-19 10:27:51', '2026-06-19 06:27:51', '2026-06-19 06:27:51'),
(22, 4, 'ORD-1781859358-4134', 88.00, 'pending', 'paid', 'mzuzu', '2026-06-19 10:55:58', '2026-06-19 06:55:58', '2026-06-19 06:55:58'),
(23, 4, 'ORD-1782722973-5962', 88.00, 'delivered', 'paid', 'mzuzu', '2026-06-29 10:49:33', '2026-06-29 06:49:33', '2026-07-01 16:43:26'),
(24, 4, 'ORD-1782935375-2655', 88.00, 'pending', 'paid', 'mzuzu', '2026-07-01 21:49:35', '2026-07-01 17:49:35', '2026-07-01 17:49:35'),
(25, 4, 'ORD-1782936161-9640', 88.00, 'pending', 'paid', 'mzuzu', '2026-07-01 22:02:41', '2026-07-01 18:02:41', '2026-07-01 18:02:41');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `subtotal` decimal(10,2) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `product_id`, `quantity`, `price`, `subtotal`, `created_at`, `updated_at`) VALUES
(1, 1, 6, 10, 44.00, 440.00, '2026-03-01 08:13:58', '2026-03-01 15:13:37'),
(2, 2, 5, 3, 44.00, 132.00, '2026-04-14 14:23:17', '2026-04-05 15:13:43'),
(3, 2, 6, 2, 44.00, 88.00, '2026-05-08 14:23:17', '2026-05-08 14:23:17'),
(4, 3, 5, 3, 44.00, 132.00, '2026-05-12 12:52:21', '2026-05-12 12:52:21'),
(5, 4, 5, 1, 44.00, 44.00, '2026-05-12 12:52:46', '2026-05-12 12:52:46'),
(6, 4, 6, 1, 44.00, 44.00, '2026-05-12 12:52:46', '2026-05-12 12:52:46'),
(7, 17, 6, 1, 44.00, 44.00, '2026-05-15 03:41:28', '2026-05-15 03:41:28'),
(8, 18, 5, 6, 44.00, 264.00, '2026-05-19 10:43:39', '2026-05-19 10:43:39'),
(9, 18, 6, 1, 44.00, 44.00, '2026-05-19 10:43:39', '2026-05-19 10:43:39'),
(10, 19, 6, 2, 44.00, 88.00, '2026-06-19 05:50:42', '2026-06-19 05:50:42'),
(11, 20, 6, 2, 44.00, 88.00, '2026-06-19 06:09:28', '2026-06-19 06:09:28'),
(12, 21, 6, 2, 44.00, 88.00, '2026-06-19 06:27:51', '2026-06-19 06:27:51'),
(13, 22, 6, 2, 44.00, 88.00, '2026-06-19 06:55:58', '2026-06-19 06:55:58'),
(14, 23, 6, 2, 44.00, 88.00, '2026-06-29 06:49:33', '2026-06-29 06:49:33'),
(15, 24, 6, 2, 44.00, 88.00, '2026-07-01 17:49:35', '2026-07-01 17:49:35'),
(16, 25, 6, 2, 44.00, 88.00, '2026-07-01 18:02:41', '2026-07-01 18:02:41');

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

CREATE TABLE `payments` (
  `id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `payment_method` enum('Airtel Money','TNM Mpamba','Bank Transfer','Cash') DEFAULT NULL,
  `transaction_reference` varchar(100) DEFAULT NULL,
  `payment_date` datetime DEFAULT NULL,
  `status` enum('pending','completed','failed') DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `payments`
--

INSERT INTO `payments` (`id`, `order_id`, `amount`, `payment_method`, `transaction_reference`, `payment_date`, `status`, `created_at`, `updated_at`) VALUES
(1, 19, 88.00, 'TNM Mpamba', 'TX_6a34f476d88b1', '2026-06-19 07:50:42', 'completed', '2026-06-19 05:50:42', '2026-06-19 05:50:42'),
(2, 20, 88.00, 'TNM Mpamba', 'TX_6a34f844982fb', '2026-06-19 08:09:28', 'completed', '2026-06-19 06:09:28', '2026-06-19 06:09:28'),
(3, 21, 88.00, 'TNM Mpamba', 'TX_6a34fd34ac99c', '2026-06-19 08:27:51', 'completed', '2026-06-19 06:27:51', '2026-06-19 06:27:51'),
(4, 22, 88.00, 'TNM Mpamba', 'TX_6a3503ec424a2', '2026-06-19 08:55:58', 'completed', '2026-06-19 06:55:58', '2026-06-19 06:55:58'),
(5, 23, 88.00, 'TNM Mpamba', 'TX_6a42316932aed', '2026-06-29 08:49:33', 'completed', '2026-06-29 06:49:33', '2026-06-29 06:49:33'),
(6, 24, 88.00, 'TNM Mpamba', 'TX_6a456eed654ae', '2026-07-01 19:49:35', 'completed', '2026-07-01 17:49:35', '2026-07-01 17:49:35'),
(7, 25, 88.00, 'TNM Mpamba', 'TX_6a457231cbafc', '2026-07-01 20:02:41', 'completed', '2026-07-01 18:02:41', '2026-07-01 18:02:41');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `farmer_id` int(11) NOT NULL,
  `name` varchar(150) NOT NULL,
  `description` text DEFAULT NULL,
  `grade` varchar(50) DEFAULT NULL,
  `price_per_kg` decimal(10,2) NOT NULL,
  `stock_quantity` int(11) DEFAULT 0,
  `image` varchar(255) DEFAULT NULL,
  `status` enum('available','out_of_stock','delisted') DEFAULT 'available',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `farmer_id`, `name`, `description`, `grade`, `price_per_kg`, `stock_quantity`, `image`, `status`, `created_at`, `updated_at`) VALUES
(5, 6, 'Rosita', 'Rosita', '4', 300.00, 500, '/storage/products/TnKv3em5KBxr4HIBFNYvpsSKbMWxhrYuGHqw1eXh.jpg', 'available', '2026-05-07 03:37:12', '2026-05-22 08:37:13'),
(6, 5, 'Ya Ufa Nkati', 'Ya Ufa Nkati', 'B', 44.00, 44, '/storage/products/LxqerMb4iqUfQbYuTjNaHI7Ua0rj9w8kd59Un7cl.jpg', 'available', '2026-05-07 03:38:16', '2026-05-22 08:30:38'),
(7, 6, 'violet', 'violet', 'A', 600.00, 200, '/storage/products/hxAC3ehmzN1fIw0wGxxj5E87ZlcdAvdpkMQGk3pR.jpg', 'available', '2026-05-22 08:29:04', '2026-05-22 08:37:39');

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
('n1BbebNxekILaL0kK3IkyZYshqSGJEDz7AKoDyuC', 4, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36', 'YTo4OntzOjY6Il90b2tlbiI7czo0MDoiVzlSSVJBQVI1V1lsWGs4RjVwN2tRUlVwd29JcEF1eENDS0NsWWhNciI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6Mjk6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9wYXltZW50Ijt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czozOiJ1cmwiO2E6MDp7fXM6NTA6ImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjtpOjQ7czo0OiJjYXJ0IjthOjE6e2k6NjtzOjE6IjIiO31zOjg6ImNoZWNrb3V0IjthOjM6e3M6MTY6ImRlbGl2ZXJ5X2FkZHJlc3MiO3M6NToibXp1bmkiO3M6MTQ6InBheW1lbnRfbWV0aG9kIjtzOjEwOiJUTk0gTXBhbWJhIjtzOjU6InRvdGFsIjtkOjg4O31zOjE0OiJwYXltZW50X3R4X3JlZiI7czoxNjoiVFhfNmE0NjMyOTMzMjliOSI7fQ==', 1782985363);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(150) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','farmer','customer','manager','sales','driver') DEFAULT 'customer',
  `address` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `status` varchar(100) NOT NULL DEFAULT 'active'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `phone`, `password`, `role`, `address`, `created_at`, `updated_at`, `status`) VALUES
(1, 'Cathy Jamu', 'admin@gmail.com', NULL, '$2y$12$i5sOpkm.b29oxRK1MzxnQOYNxOTSN6aMG0koyXHVaBSFdy.cisuWK', 'admin', NULL, '2026-04-29 06:51:25', '2026-05-22 10:15:55', 'active'),
(2, 'angella', 'a@gmail.com', NULL, '$2y$12$kcVNeDIHkpK2gwhAyBe6.ufCHc4QX7hAoPiiUpCsAsVvtyJajqsYC', 'customer', NULL, '2026-05-07 02:07:04', '2026-05-22 10:15:48', 'active'),
(3, 'vitu', 'vm@gmail.com', NULL, '$2y$12$ty6YtLDxSeYzcBMEx5KEPeSKXRVtMdqOpyHLeRfRMmRc0DVeTUkkm', 'customer', NULL, '2026-05-07 02:55:08', '2026-05-22 10:14:55', 'active'),
(4, 'charles', 'allancanto77@gmail.com', NULL, '$2y$12$8/6gRCODwgqZ6OX/953mT.MQslZFGIU/5gULnxU4ROTfCnIxVXLhe', 'customer', NULL, '2026-05-07 02:55:56', '2026-06-19 07:47:43', 'active'),
(5, 'cathy', 'cj@gmail.com', NULL, '$2y$12$p9echUr4wLQo5QR.rUr1u.YxwMCbASg7ISlV9MiY/kJfFBSZIAnDO', 'farmer', NULL, '2026-05-07 02:56:54', '2026-05-22 10:15:31', 'active'),
(6, 'James banda', 'jb@gmail.com', NULL, '$2y$12$bcV/j1ODiopF.DahwikMN.KZpBj/pSkQsMBJlNpywpJvddupQMyAm', 'farmer', NULL, '2026-05-07 03:08:09', '2026-05-22 10:15:15', 'active'),
(7, 'cathy driver', 'd@gmail.com', NULL, '$2y$12$KuwHJ84v0LvkuO9p3B1FX.yCia5TX.9ssrbbsmz6PFaGjBFkBDvFq', 'driver', NULL, '2026-06-19 08:02:08', '2026-06-19 08:02:08', 'active');

-- --------------------------------------------------------

--
-- Table structure for table `vehicles`
--

CREATE TABLE `vehicles` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `plate_number` varchar(100) NOT NULL,
  `vehicle_type` varchar(100) DEFAULT 'truck',
  `driver_id` int(11) DEFAULT NULL,
  `status` varchar(50) DEFAULT 'available',
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `vehicles`
--

INSERT INTO `vehicles` (`id`, `name`, `plate_number`, `vehicle_type`, `driver_id`, `status`, `created_at`, `updated_at`) VALUES
(1, 'scania', 'mz9020', 'truck', NULL, 'available', '2026-06-19 07:47:03', '2026-06-19 07:47:03');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `delivery_assignments`
--
ALTER TABLE `delivery_assignments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_delivery_order` (`order_id`),
  ADD KEY `fk_delivery_driver` (`driver_id`),
  ADD KEY `fk_delivery_vehicle` (`vehicle_id`);

--
-- Indexes for table `farmers`
--
ALTER TABLE `farmers`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_notifications_user` (`user_id`),
  ADD KEY `fk_notifications_order` (`order_id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `order_number` (`order_number`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_id` (`order_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD KEY `farmer_id` (`farmer_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `phone` (`phone`);

--
-- Indexes for table `vehicles`
--
ALTER TABLE `vehicles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `plate_number` (`plate_number`),
  ADD KEY `fk_vehicles_driver` (`driver_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `delivery_assignments`
--
ALTER TABLE `delivery_assignments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `farmers`
--
ALTER TABLE `farmers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `notifications`
--
ALTER TABLE `notifications`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `vehicles`
--
ALTER TABLE `vehicles`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `delivery_assignments`
--
ALTER TABLE `delivery_assignments`
  ADD CONSTRAINT `fk_delivery_driver` FOREIGN KEY (`driver_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_delivery_order` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_delivery_vehicle` FOREIGN KEY (`vehicle_id`) REFERENCES `vehicles` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `farmers`
--
ALTER TABLE `farmers`
  ADD CONSTRAINT `farmers_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `notifications`
--
ALTER TABLE `notifications`
  ADD CONSTRAINT `fk_notifications_order` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_notifications_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `order_items_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `payments`
--
ALTER TABLE `payments`
  ADD CONSTRAINT `payments_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_ibfk_1` FOREIGN KEY (`farmer_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `vehicles`
--
ALTER TABLE `vehicles`
  ADD CONSTRAINT `fk_vehicles_driver` FOREIGN KEY (`driver_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
