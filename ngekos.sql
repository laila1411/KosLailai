-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Jan 22, 2026 at 05:37 AM
-- Server version: 8.4.3
-- PHP Version: 8.3.28

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `ngekos`
--

-- --------------------------------------------------------

--
-- Table structure for table `boarding_houses`
--

CREATE TABLE `boarding_houses` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `thumbnail` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `city_id` bigint UNSIGNED NOT NULL,
  `category_id` bigint UNSIGNED NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `price` int NOT NULL,
  `address` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `boarding_houses`
--

INSERT INTO `boarding_houses` (`id`, `name`, `slug`, `thumbnail`, `city_id`, `category_id`, `description`, `price`, `address`, `deleted_at`, `created_at`, `updated_at`) VALUES
(1, 'Nayara House', 'nayara-house', 'boarding-houses/01KDQ0R5BR7JNQGF65PKVG8PF5.jpg', 1, 1, '<p>Boutique hotel berkonsep modern dengan sentuhan hangat, menghadirkan kenyamanan, ketenangan, dan pengalaman menginap yang berkesan</p>', 5000000, 'Jl.Panglima Muda KM 7 No.125', NULL, '2025-12-29 22:57:26', '2025-12-30 17:57:29'),
(2, 'Vila Samudra', 'vila-samudra', 'boarding-houses/01KDS1WF70PKEC9JDMP989EGNH.jpg', 4, 2, '<p>Perpaduan arsitektur modern dan nuansa lokal, menghadirkan pengalaman menginap yang sederhana namun berkelas.</p>', 8000000, 'Jl. Dago Asri No.15 Blok C, Dago, Kec. Coblong, Kota Bandung, Jawa Barat 40135', NULL, '2025-12-30 17:55:43', '2025-12-30 17:57:53'),
(3, 'Hening Forest Camp', 'hening-forest-camp', 'boarding-houses/01KDS470TVKJB3NN6X7AKM9N5E.jpg', 4, 3, '<p>Tempat menginap camping yang menyatu dengan alam, menghadirkan suasana tenang dan nyaman untuk beristirahat serta melepas penat.</p>', 6000000, 'Kp. Puncak Mulya, Jl. Cukul, Sukaluyu, Pangalengan, Bandung Regency, Jawa Barat (lihat pemandangan 360°)', NULL, '2025-12-30 18:36:25', '2025-12-30 18:36:25'),
(4, 'Kos Sahabat Kampus', 'kos-sahabat-kampus', 'boarding-houses/01KFGJMNA674TV8ES672H295QC.jpg', 5, 7, '<p>os putri adalah rumah kos khusus untuk perempuan yang mengutamakan keamanan, kenyamanan, dan ketertiban. Cocok bagi mahasiswi maupun karyawati dengan suasana tenang serta peraturan yang menjaga privasi penghuni.K</p>', 700000, 'Jl. Pandu Raya Jl. Drupada IV No.1, Tegal Gundil, Bogor Utara, Kota Bogor, Jawa Barat 16152, Indonesia', NULL, '2026-01-21 07:26:46', '2026-01-21 07:26:46');

-- --------------------------------------------------------

--
-- Table structure for table `bonuses`
--

CREATE TABLE `bonuses` (
  `id` bigint UNSIGNED NOT NULL,
  `boarding_house_id` bigint UNSIGNED NOT NULL,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `bonuses`
--

INSERT INTO `bonuses` (`id`, `boarding_house_id`, `image`, `name`, `description`, `deleted_at`, `created_at`, `updated_at`) VALUES
(1, 1, 'bonuses/01KDQ0R78R3FDYQQ32DNPSGNDC.jpg', 'Ruang makan', 'Ruang makan dengan suasana hangat dan desain elegan, menyajikan hidangan pilihan untuk pengalaman bersantap yang nyaman dan berkesan.', NULL, '2025-12-29 22:57:26', '2025-12-29 22:57:26'),
(2, 1, 'bonuses/01KDQ0R78V0F9CDWY1DEVXA9GJ.jpg', 'Gym', 'Fasilitas gym modern dengan peralatan lengkap untuk menunjang kebugaran selama Anda menginap', NULL, '2025-12-29 22:57:26', '2025-12-29 22:57:26'),
(3, 2, 'bonuses/01KDS1WF8A0A0M0G79GWNFM1D0.jpg', 'Kolam Renang', 'Kolam renang dengan suasana tenang dan desain elegan, menjadi tempat ideal untuk bersantai dan menyegarkan diri', NULL, '2025-12-30 17:55:43', '2025-12-30 17:55:43'),
(4, 2, 'bonuses/01KDS1WF8FFWXNNEPZ8XRDSEKZ.jpg', 'Halaman ', 'Halaman dengan pemandangan indah dan luas yang dapat di gunakan untuk kegiatan seru', NULL, '2025-12-30 17:55:43', '2025-12-30 17:55:43'),
(5, 3, 'bonuses/01KDS470WV72J8QJ63VHHZHZPE.jpg', 'Blat dan Bahan BBQ', 'Alat dan bahan BBQ bebas pilih ', NULL, '2025-12-30 18:36:25', '2025-12-30 18:36:25'),
(6, 3, 'bonuses/01KDS470WZBVZ2PA1T9B3XKVA3.jpg', 'Kursi Santay', '5 Kursi Santay yang nyaman', NULL, '2025-12-30 18:36:25', '2025-12-30 18:36:25'),
(7, 4, 'bonuses/01KFGJMND2M8DVKD289A6912B7.jpg', 'loundry gratis', 'Kos putri ini menyediakan hunian yang aman dan nyaman khusus untuk perempuan, dilengkapi dengan fasilitas laundry gratis  Cocok bagi mahasiswi maupun karyawati yang menginginkan tempat tinggal praktis dengan suasana tenang dan bersih.', NULL, '2026-01-21 07:26:46', '2026-01-21 07:26:46'),
(8, 4, 'bonuses/01KFGJMND54ZF91181Q4EXRFVR.png', 'WIFI gratis', 'Kos putri ini menyediakan hunian yang aman dan nyaman khusus untuk perempuan, dilengkapi dengan fasilitas  dan WiFi gratis. Cocok bagi mahasiswi maupun karyawati yang menginginkan tempat tinggal praktis dengan suasana tenang dan bersih.', NULL, '2026-01-21 07:26:46', '2026-01-21 07:26:46');

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `cache`
--

INSERT INTO `cache` (`key`, `value`, `expiration`) VALUES
('laravel-cache-1b6453892473a467d07372d45eb05abc2031647a', 'i:1;', 1767148639),
('laravel-cache-1b6453892473a467d07372d45eb05abc2031647a:timer', 'i:1767148639;', 1767148639),
('laravel-cache-77de68daecd823babbb58edb1c8e14d7106e83bb', 'i:1;', 1769010067),
('laravel-cache-77de68daecd823babbb58edb1c8e14d7106e83bb:timer', 'i:1769010067;', 1769010067),
('laravel-cache-livewire-rate-limiter:16d36dff9abd246c67dfac3e63b993a169af77e6', 'i:1;', 1769049041),
('laravel-cache-livewire-rate-limiter:16d36dff9abd246c67dfac3e63b993a169af77e6:timer', 'i:1769049041;', 1769049041);

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` bigint UNSIGNED NOT NULL,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `image`, `name`, `slug`, `deleted_at`, `created_at`, `updated_at`) VALUES
(1, 'cities/01KDM5ARZ10SHAZYQG29MDQNSJ.jpg', 'Boutique Hotel', 'boutique-hotel', NULL, '2025-12-28 20:19:45', '2025-12-28 20:19:45'),
(2, 'cities/01KDM5DPBTZXWKP8W6S9S1TFJM.jpeg', 'Villa Estetik', 'villa-estetik', NULL, '2025-12-28 20:21:20', '2025-12-28 20:21:20'),
(3, 'cities/01KDM5FN9XWVADXP4V1RCSB8JT.jpg', 'Glamorous Camping', 'glamorous-camping', NULL, '2025-12-28 20:22:25', '2025-12-28 20:22:25'),
(4, 'cities/01KDM5GJ7REH3PAE6H4N8VSTCP.jpg', 'Rumah Kayu', 'rumah-kayu', NULL, '2025-12-28 20:22:54', '2025-12-28 20:22:54'),
(5, 'cities/01KDM5KRA894Q86MCA4ZV5HVVX.jpg', 'Beachfront Stay', 'beachfront-stay', NULL, '2025-12-28 20:24:39', '2025-12-28 20:24:39'),
(6, 'cities/01KDM5MBD9ZQ6PQ1TP5KGC6SBN.jpg', 'Eco Lodge', 'eco-lodge', NULL, '2025-12-28 20:24:59', '2025-12-28 20:24:59'),
(7, 'cities/01KFGH1AX0B4JJ8EHVTQ5H9G0F.jpg', 'Kos putri', 'kos-putri', NULL, '2026-01-21 06:58:44', '2026-01-21 06:58:44');

-- --------------------------------------------------------

--
-- Table structure for table `cities`
--

CREATE TABLE `cities` (
  `id` bigint UNSIGNED NOT NULL,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `cities`
--

INSERT INTO `cities` (`id`, `image`, `name`, `slug`, `deleted_at`, `created_at`, `updated_at`) VALUES
(1, 'cities/01KDM679XW9QEYBHK1VHNGNYD6.jpg', 'Bali', 'bali', NULL, '2025-12-28 20:35:20', '2025-12-28 20:35:20'),
(2, 'cities/01KDM68T3Q0Y5SE4ZFBVRYP7EX.jpg', 'Jakarta', 'jakarta', NULL, '2025-12-28 20:36:09', '2025-12-28 20:36:09'),
(3, 'cities/01KDM69XWSWD4H5T7HJQQN4S9Y.jpg', 'Jogja', 'jogja', NULL, '2025-12-28 20:36:46', '2025-12-28 20:36:46'),
(4, 'cities/01KDM6B7Q43JQYCGP2SZ3SQX1B.jpg', 'Bandung', 'bandung', NULL, '2025-12-28 20:37:28', '2025-12-28 20:37:28'),
(5, 'cities/01KFGDCH304JG1DGFDTEP7709T.jpg', 'Bogor', 'bogor', NULL, '2026-01-21 05:54:57', '2026-01-21 05:54:57');

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` tinyint UNSIGNED NOT NULL,
  `reserved_at` int UNSIGNED DEFAULT NULL,
  `available_at` int UNSIGNED NOT NULL,
  `created_at` int UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext COLLATE utf8mb4_unicode_ci,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int UNSIGNED NOT NULL,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2025_12_24_010623_create_cities_table', 1),
(5, '2025_12_24_010641_create_categories_table', 1),
(6, '2025_12_24_010654_create_boarding_houses_table', 1),
(7, '2025_12_24_010705_create_rooms_table', 1),
(8, '2025_12_24_010715_create_room_images_table', 1),
(9, '2025_12_24_010729_create_bonuses_table', 1),
(10, '2025_12_24_010740_create_testimonials_table', 1),
(11, '2025_12_24_010750_create_transactions_table', 1),
(12, '2025_12_24_030745_add_name_column_to_testimonials_table', 2),
(13, '2026_01_14_024912_create_personal_access_tokens_table', 3);

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tokenable_id` bigint UNSIGNED NOT NULL,
  `name` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `abilities` text COLLATE utf8mb4_unicode_ci,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `rooms`
--

CREATE TABLE `rooms` (
  `id` bigint UNSIGNED NOT NULL,
  `boarding_house_id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `room_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `square_feet` int NOT NULL,
  `capacity` int NOT NULL,
  `price_per_month` int NOT NULL,
  `is_available` tinyint(1) NOT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `rooms`
--

INSERT INTO `rooms` (`id`, `boarding_house_id`, `name`, `room_type`, `square_feet`, `capacity`, `price_per_month`, `is_available`, `deleted_at`, `created_at`, `updated_at`) VALUES
(1, 1, 'Standard Room', 'A', 184, 2, 800000, 1, NULL, '2025-12-29 22:57:26', '2025-12-30 17:57:28'),
(2, 2, 'Double Room', 'A', 245, 2, 3600000, 1, NULL, '2025-12-30 17:55:43', '2025-12-30 17:57:53'),
(3, 2, 'King Room', 'B', 245, 2, 3600000, 1, NULL, '2025-12-30 17:55:43', '2025-12-30 17:57:53'),
(4, 3, 'Langit Suite', 'AB', 148, 2, 3000000, 1, NULL, '2025-12-30 18:36:25', '2025-12-30 18:36:25'),
(5, 4, 'Kamar Standar', 'Tipe A (Standar)', 100, 1, 700000, 1, NULL, '2026-01-21 07:26:46', '2026-01-21 07:26:46'),
(6, 4, 'Kamar Ekonomi', 'Tipe A', 100, 1, 500000, 1, NULL, '2026-01-21 07:26:46', '2026-01-21 07:26:46');

-- --------------------------------------------------------

--
-- Table structure for table `room_images`
--

CREATE TABLE `room_images` (
  `id` bigint UNSIGNED NOT NULL,
  `room_id` bigint UNSIGNED NOT NULL,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `room_images`
--

INSERT INTO `room_images` (`id`, `room_id`, `image`, `deleted_at`, `created_at`, `updated_at`) VALUES
(1, 1, 'room-images/01KDQ0R78YJBVSQDXTCX0BHMRD.jpg', NULL, '2025-12-29 22:57:26', '2025-12-29 22:57:26'),
(2, 2, 'room-images/01KDS1WF8KNV1B0R8R40K6WPGJ.jpg', NULL, '2025-12-30 17:55:43', '2025-12-30 17:55:43'),
(3, 3, 'room-images/01KDS1WF8Q3WSS6KWP68GTPNGH.jpg', NULL, '2025-12-30 17:55:43', '2025-12-30 17:55:43'),
(4, 4, 'room-images/01KDS470X473TAJBCEVSH7XMKV.jpg', NULL, '2025-12-30 18:36:25', '2025-12-30 18:36:25'),
(5, 5, 'room-images/01KFGJMND7KP190PGVB157B868.jpg', NULL, '2026-01-21 07:26:46', '2026-01-21 07:26:46'),
(6, 6, 'room-images/01KFGJMNDATTFKF5B85H45V1VY.jpg', NULL, '2026-01-21 07:26:46', '2026-01-21 07:26:46');

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('2GxLNYq4ygw64uNBcG8GsQlDIo6FaHHmcJ0gC8o0', 3, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:147.0) Gecko/20100101 Firefox/147.0', 'YTo3OntzOjY6Il90b2tlbiI7czo0MDoid3h1RjBLSTg2R0pSMXZSZ3FVUEpkSGlkeE16OUw3eE5FTm9OUVViQSI7czozOiJ1cmwiO2E6MDp7fXM6OToiX3ByZXZpb3VzIjthOjI6e3M6MzoidXJsIjtzOjQ4OiJodHRwOi8vMTI3LjAuMC4xOjgwMDAvYWRtaW4vdHJhbnNhY3Rpb25zLzEzL2VkaXQiO3M6NToicm91dGUiO3M6NDI6ImZpbGFtZW50LmFkbWluLnJlc291cmNlcy50cmFuc2FjdGlvbnMuZWRpdCI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fXM6NTA6ImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjtpOjM7czoxNzoicGFzc3dvcmRfaGFzaF93ZWIiO3M6NjA6IiQyeSQxMiR4LmY0dHI2WGpVWFhNT294REo1aHRlZUxmSFd3RS5UNjhKUGN0am9JRy5VdkljQ1plc3JiNiI7czo2OiJ0YWJsZXMiO2E6Mjp7czo0MDoiOTZiZTZjMTU3NGFjYzUzYWM2MDM3NTk2OTAwZDFiMzVfY29sdW1ucyI7YTo2OntpOjA7YTo3OntzOjQ6InR5cGUiO3M6NjoiY29sdW1uIjtzOjQ6Im5hbWUiO3M6OToidGh1bWJuYWlsIjtzOjU6ImxhYmVsIjtzOjk6IlRodW1ibmFpbCI7czo4OiJpc0hpZGRlbiI7YjowO3M6OToiaXNUb2dnbGVkIjtiOjE7czoxMjoiaXNUb2dnbGVhYmxlIjtiOjA7czoyNDoiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0IjtOO31pOjE7YTo3OntzOjQ6InR5cGUiO3M6NjoiY29sdW1uIjtzOjQ6Im5hbWUiO3M6NDoibmFtZSI7czo1OiJsYWJlbCI7czo0OiJOYW1lIjtzOjg6ImlzSGlkZGVuIjtiOjA7czo5OiJpc1RvZ2dsZWQiO2I6MTtzOjEyOiJpc1RvZ2dsZWFibGUiO2I6MDtzOjI0OiJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiO047fWk6MjthOjc6e3M6NDoidHlwZSI7czo2OiJjb2x1bW4iO3M6NDoibmFtZSI7czo5OiJjaXR5Lm5hbWUiO3M6NToibGFiZWwiO3M6NDoiQ2l0eSI7czo4OiJpc0hpZGRlbiI7YjowO3M6OToiaXNUb2dnbGVkIjtiOjE7czoxMjoiaXNUb2dnbGVhYmxlIjtiOjA7czoyNDoiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0IjtOO31pOjM7YTo3OntzOjQ6InR5cGUiO3M6NjoiY29sdW1uIjtzOjQ6Im5hbWUiO3M6MTM6ImNhdGVnb3J5Lm5hbWUiO3M6NToibGFiZWwiO3M6ODoiQ2F0ZWdvcnkiO3M6ODoiaXNIaWRkZW4iO2I6MDtzOjk6ImlzVG9nZ2xlZCI7YjoxO3M6MTI6ImlzVG9nZ2xlYWJsZSI7YjowO3M6MjQ6ImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI7Tjt9aTo0O2E6Nzp7czo0OiJ0eXBlIjtzOjY6ImNvbHVtbiI7czo0OiJuYW1lIjtzOjU6InByaWNlIjtzOjU6ImxhYmVsIjtzOjU6IlByaWNlIjtzOjg6ImlzSGlkZGVuIjtiOjA7czo5OiJpc1RvZ2dsZWQiO2I6MTtzOjEyOiJpc1RvZ2dsZWFibGUiO2I6MDtzOjI0OiJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiO047fWk6NTthOjc6e3M6NDoidHlwZSI7czo2OiJjb2x1bW4iO3M6NDoibmFtZSI7czoxMDoiY3JlYXRlZF9hdCI7czo1OiJsYWJlbCI7czoxMDoiQ3JlYXRlZCBhdCI7czo4OiJpc0hpZGRlbiI7YjowO3M6OToiaXNUb2dnbGVkIjtiOjA7czoxMjoiaXNUb2dnbGVhYmxlIjtiOjE7czoyNDoiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0IjtiOjE7fX1zOjQwOiIxNjQ2ZWVmNTU0OGQ1MjIwZTM3MDg4YzkwYjcyOWRkNF9jb2x1bW5zIjthOjg6e2k6MDthOjc6e3M6NDoidHlwZSI7czo2OiJjb2x1bW4iO3M6NDoibmFtZSI7czo0OiJjb2RlIjtzOjU6ImxhYmVsIjtzOjQ6IkNvZGUiO3M6ODoiaXNIaWRkZW4iO2I6MDtzOjk6ImlzVG9nZ2xlZCI7YjoxO3M6MTI6ImlzVG9nZ2xlYWJsZSI7YjowO3M6MjQ6ImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI7Tjt9aToxO2E6Nzp7czo0OiJ0eXBlIjtzOjY6ImNvbHVtbiI7czo0OiJuYW1lIjtzOjE4OiJib2FyZGluZ0hvdXNlLm5hbWUiO3M6NToibGFiZWwiO3M6MTQ6IkJvYXJkaW5nIGhvdXNlIjtzOjg6ImlzSGlkZGVuIjtiOjA7czo5OiJpc1RvZ2dsZWQiO2I6MTtzOjEyOiJpc1RvZ2dsZWFibGUiO2I6MDtzOjI0OiJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiO047fWk6MjthOjc6e3M6NDoidHlwZSI7czo2OiJjb2x1bW4iO3M6NDoibmFtZSI7czo5OiJyb29tLm5hbWUiO3M6NToibGFiZWwiO3M6NDoiUm9vbSI7czo4OiJpc0hpZGRlbiI7YjowO3M6OToiaXNUb2dnbGVkIjtiOjE7czoxMjoiaXNUb2dnbGVhYmxlIjtiOjA7czoyNDoiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0IjtOO31pOjM7YTo3OntzOjQ6InR5cGUiO3M6NjoiY29sdW1uIjtzOjQ6Im5hbWUiO3M6NDoibmFtZSI7czo1OiJsYWJlbCI7czo0OiJOYW1lIjtzOjg6ImlzSGlkZGVuIjtiOjA7czo5OiJpc1RvZ2dsZWQiO2I6MTtzOjEyOiJpc1RvZ2dsZWFibGUiO2I6MDtzOjI0OiJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiO047fWk6NDthOjc6e3M6NDoidHlwZSI7czo2OiJjb2x1bW4iO3M6NDoibmFtZSI7czoxNDoicGF5bWVudF9tZXRob2QiO3M6NToibGFiZWwiO3M6MTQ6IlBheW1lbnQgbWV0aG9kIjtzOjg6ImlzSGlkZGVuIjtiOjA7czo5OiJpc1RvZ2dsZWQiO2I6MTtzOjEyOiJpc1RvZ2dsZWFibGUiO2I6MDtzOjI0OiJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiO047fWk6NTthOjc6e3M6NDoidHlwZSI7czo2OiJjb2x1bW4iO3M6NDoibmFtZSI7czoxNDoicGF5bWVudF9zdGF0dXMiO3M6NToibGFiZWwiO3M6MTQ6IlBheW1lbnQgc3RhdHVzIjtzOjg6ImlzSGlkZGVuIjtiOjA7czo5OiJpc1RvZ2dsZWQiO2I6MTtzOjEyOiJpc1RvZ2dsZWFibGUiO2I6MDtzOjI0OiJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiO047fWk6NjthOjc6e3M6NDoidHlwZSI7czo2OiJjb2x1bW4iO3M6NDoibmFtZSI7czoxMjoidG90YWxfYW1vdW50IjtzOjU6ImxhYmVsIjtzOjEyOiJUb3RhbCBhbW91bnQiO3M6ODoiaXNIaWRkZW4iO2I6MDtzOjk6ImlzVG9nZ2xlZCI7YjoxO3M6MTI6ImlzVG9nZ2xlYWJsZSI7YjowO3M6MjQ6ImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI7Tjt9aTo3O2E6Nzp7czo0OiJ0eXBlIjtzOjY6ImNvbHVtbiI7czo0OiJuYW1lIjtzOjE2OiJ0cmFuc2FjdGlvbl9kYXRlIjtzOjU6ImxhYmVsIjtzOjE2OiJUcmFuc2FjdGlvbiBkYXRlIjtzOjg6ImlzSGlkZGVuIjtiOjA7czo5OiJpc1RvZ2dsZWQiO2I6MTtzOjEyOiJpc1RvZ2dsZWFibGUiO2I6MDtzOjI0OiJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiO047fX19fQ==', 1769049299),
('ywP0JxiYwtUPGF289EJ8fD9wACBrK792SdFXPM5O', NULL, '127.0.0.1', 'Mozilla/5.0 (iPhone; CPU iPhone OS 15_0 like Mac OS X) AppleWebKit/603.1.30 (KHTML, like Gecko) Version/17.5 Mobile/15A5370a Safari/602.1', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoieEE3Tm5ZMXNIeFlUNm9xQWdua0VyMWhGNGx4ZG9TeFYwR0tmaUU3OCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzI6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9jaXR5L2pvZ2phIjtzOjU6InJvdXRlIjtzOjk6ImNpdHkuc2hvdyI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1769049805);

-- --------------------------------------------------------

--
-- Table structure for table `testimonials`
--

CREATE TABLE `testimonials` (
  `id` bigint UNSIGNED NOT NULL,
  `boarding_house_id` bigint UNSIGNED NOT NULL,
  `photo` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `content` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `rating` int NOT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `testimonials`
--

INSERT INTO `testimonials` (`id`, `boarding_house_id`, `photo`, `name`, `content`, `rating`, `deleted_at`, `created_at`, `updated_at`) VALUES
(1, 1, 'testimonials/01KFGFPG59SK559G06VH2Z7YJ2.png', 'juju', 'bagus sekali nyaman dan tenang', 5, NULL, '2026-01-21 06:35:21', '2026-01-21 06:35:21'),
(2, 4, 'testimonials/01KFGKNY5A08RY3WCZ1R44NEHT.jpeg', 'laila', 'nyaman , murah , bersih, dan sejuk', 5, NULL, '2026-01-21 07:44:57', '2026-01-21 07:44:57');

-- --------------------------------------------------------

--
-- Table structure for table `transactions`
--

CREATE TABLE `transactions` (
  `id` bigint UNSIGNED NOT NULL,
  `code` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `boarding_house_id` bigint UNSIGNED NOT NULL,
  `room_id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone_number` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payment_method` enum('down_payment','full_payment') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `payment_status` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `start_date` date NOT NULL,
  `duration` int NOT NULL,
  `total_amount` int DEFAULT NULL,
  `transaction_date` date DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `transactions`
--

INSERT INTO `transactions` (`id`, `code`, `boarding_house_id`, `room_id`, `name`, `email`, `phone_number`, `payment_method`, `payment_status`, `start_date`, `duration`, `total_amount`, `transaction_date`, `deleted_at`, `created_at`, `updated_at`) VALUES
(1, 'TRX863902', 1, 1, 'lai', 'lai@gmail.com', '085754905679', 'full_payment', 'pending', '2026-01-11', 4, 3584000, '2026-01-07', NULL, '2026-01-06 18:29:49', '2026-01-06 18:29:49'),
(2, 'TRX882733', 2, 2, 'lailai', 'lailai@gmail.com', '768954321726', 'full_payment', 'pending', '2026-01-08', 1, 4032000, '2026-01-07', NULL, '2026-01-06 20:01:38', '2026-01-06 20:01:38'),
(3, 'TRX988920', 2, 2, 'laila', 'laila@gmail.com', '085754968319', 'full_payment', 'pending', '2026-01-15', 1, 4032000, '2026-01-14', NULL, '2026-01-13 17:16:43', '2026-01-13 17:16:43'),
(4, 'TRX608744', 1, 1, 'laila', 'laila@gmail.com', '085754968319', 'full_payment', 'pending', '2026-01-15', 1, 896000, '2026-01-14', NULL, '2026-01-13 17:23:02', '2026-01-13 17:23:02'),
(5, 'TRX719723', 1, 1, 'lailai', 'laila@gmail.com', '085754968319', 'down_payment', 'pending', '2026-01-16', 1, 268800, '2026-01-14', NULL, '2026-01-13 17:51:42', '2026-01-13 17:51:42'),
(6, 'TRX363521', 1, 1, 'L', 'l@gmail.com', '123456789101', 'down_payment', 'pending', '2026-01-14', 1, 268800, '2026-01-14', NULL, '2026-01-13 18:33:09', '2026-01-13 18:33:09'),
(7, 'TRX840423', 2, 3, 'dudung', 'dudung@gmail.com', '123453671891', 'full_payment', 'pending', '2026-01-16', 1, 4032000, '2026-01-14', NULL, '2026-01-13 18:57:43', '2026-01-13 18:57:43'),
(8, 'TRX246576', 3, 4, 'Dwi', 'Dwi@gmail.com', '142413141325', 'full_payment', 'pending', '2026-01-17', 1, 3360000, '2026-01-14', NULL, '2026-01-13 19:28:30', '2026-01-13 19:28:30'),
(9, 'TRX370292', 3, 4, 'diding', 'l@gmail.com', '123456789101', 'down_payment', 'success', '2026-01-16', 1, 1008000, '2026-01-15', NULL, '2026-01-14 20:25:08', '2026-01-14 20:25:51'),
(10, 'TRX301664', 2, 2, 'dede', 'dede@gmail.com', '123456789101', 'down_payment', 'success', '2026-01-20', 2, 2419200, '2026-01-19', NULL, '2026-01-19 00:12:34', '2026-01-19 00:12:54'),
(11, 'TRX379351', 1, 1, 'laila', 'laila@gmail.com', '123456789101', 'down_payment', 'pending', '2026-01-20', 2, 537600, '2026-01-20', NULL, '2026-01-20 05:24:15', '2026-01-20 05:24:15'),
(12, 'TRX681892', 2, 2, 'laila', 'laila@gmail.com', '085754968319', 'down_payment', 'success', '2026-01-22', 2, 2419200, '2026-01-21', NULL, '2026-01-20 22:47:26', '2026-01-20 22:47:53'),
(13, 'TRX591291', 4, 5, 'laila', 'laila@gmail.com', '085754968319', 'full_payment', 'success', '2026-01-23', 1, 784000, '2026-01-21', NULL, '2026-01-21 08:30:19', '2026-01-21 08:32:58');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Test User', 'test@example.com', '2025-12-23 19:01:21', '$2y$12$q3kl./BHNV1T7A0VClNsOOxaLXTtME88cYHhKe1Iw4IbHSFO/yJ3K', 'rgjV7DZoAm', '2025-12-23 19:01:22', '2025-12-23 19:01:22'),
(2, 'Lailai', 'admin1@gmail.com', NULL, '$2y$12$jY.8HKoZuryO//qiz7XZm.LemPZqi/pp4DebbwRfQjMZOZUCOvWUK', NULL, '2025-12-23 19:02:13', '2025-12-23 19:02:13'),
(3, 'Laila', 'LailaAdmin@gmail.com', NULL, '$2y$12$x.f4tr6XjUXXMOoxDJ5hteeLfHWwE.T68JPctjoIG.UvIcCZesrb6', 'VUh4rTfgXPY34ScfNH9CktUrT2R9Pd3PTqQuuwND7V2Kcj4LZ3I1FxYfZixz', '2025-12-23 19:04:25', '2025-12-23 19:04:25'),
(4, 'Laila', '123@gmail.com', NULL, '$2y$12$wD4RFyb3q2R39KV/3r.wVeYK.Q2rgsUoVqnExjxDUmlJFOaHBvxDm', 'nHM0NdMmdZUpsJtcJE9thN4WYD7eyAw2fjSGs08wirRiv1JInnnAbKLsXJUc', '2025-12-28 05:37:21', '2025-12-28 05:37:21');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `boarding_houses`
--
ALTER TABLE `boarding_houses`
  ADD PRIMARY KEY (`id`),
  ADD KEY `boarding_houses_city_id_foreign` (`city_id`),
  ADD KEY `boarding_houses_category_id_foreign` (`category_id`);

--
-- Indexes for table `bonuses`
--
ALTER TABLE `bonuses`
  ADD PRIMARY KEY (`id`),
  ADD KEY `bonuses_boarding_house_id_foreign` (`boarding_house_id`);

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
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `cities`
--
ALTER TABLE `cities`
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
-- Indexes for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`),
  ADD KEY `personal_access_tokens_expires_at_index` (`expires_at`);

--
-- Indexes for table `rooms`
--
ALTER TABLE `rooms`
  ADD PRIMARY KEY (`id`),
  ADD KEY `rooms_boarding_house_id_foreign` (`boarding_house_id`);

--
-- Indexes for table `room_images`
--
ALTER TABLE `room_images`
  ADD PRIMARY KEY (`id`),
  ADD KEY `room_images_room_id_foreign` (`room_id`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `testimonials`
--
ALTER TABLE `testimonials`
  ADD PRIMARY KEY (`id`),
  ADD KEY `testimonials_boarding_house_id_foreign` (`boarding_house_id`);

--
-- Indexes for table `transactions`
--
ALTER TABLE `transactions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `transactions_boarding_house_id_foreign` (`boarding_house_id`),
  ADD KEY `transactions_room_id_foreign` (`room_id`);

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
-- AUTO_INCREMENT for table `boarding_houses`
--
ALTER TABLE `boarding_houses`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `bonuses`
--
ALTER TABLE `bonuses`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `cities`
--
ALTER TABLE `cities`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `rooms`
--
ALTER TABLE `rooms`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `room_images`
--
ALTER TABLE `room_images`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `testimonials`
--
ALTER TABLE `testimonials`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `transactions`
--
ALTER TABLE `transactions`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `boarding_houses`
--
ALTER TABLE `boarding_houses`
  ADD CONSTRAINT `boarding_houses_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `boarding_houses_city_id_foreign` FOREIGN KEY (`city_id`) REFERENCES `cities` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `bonuses`
--
ALTER TABLE `bonuses`
  ADD CONSTRAINT `bonuses_boarding_house_id_foreign` FOREIGN KEY (`boarding_house_id`) REFERENCES `boarding_houses` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `rooms`
--
ALTER TABLE `rooms`
  ADD CONSTRAINT `rooms_boarding_house_id_foreign` FOREIGN KEY (`boarding_house_id`) REFERENCES `boarding_houses` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `room_images`
--
ALTER TABLE `room_images`
  ADD CONSTRAINT `room_images_room_id_foreign` FOREIGN KEY (`room_id`) REFERENCES `rooms` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `testimonials`
--
ALTER TABLE `testimonials`
  ADD CONSTRAINT `testimonials_boarding_house_id_foreign` FOREIGN KEY (`boarding_house_id`) REFERENCES `boarding_houses` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `transactions`
--
ALTER TABLE `transactions`
  ADD CONSTRAINT `transactions_boarding_house_id_foreign` FOREIGN KEY (`boarding_house_id`) REFERENCES `boarding_houses` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `transactions_room_id_foreign` FOREIGN KEY (`room_id`) REFERENCES `rooms` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
