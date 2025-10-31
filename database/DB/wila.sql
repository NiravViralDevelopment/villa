-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Oct 31, 2025 at 12:13 PM
-- Server version: 9.1.0
-- PHP Version: 8.2.26

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `wila`
--

-- --------------------------------------------------------

--
-- Table structure for table `banners`
--

DROP TABLE IF EXISTS `banners`;
CREATE TABLE IF NOT EXISTS `banners` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `title` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `subtitle` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `image` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `link_url` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `position` int UNSIGNED NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

DROP TABLE IF EXISTS `cache`;
CREATE TABLE IF NOT EXISTS `cache` (
  `key` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL,
  PRIMARY KEY (`key`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

DROP TABLE IF EXISTS `cache_locks`;
CREATE TABLE IF NOT EXISTS `cache_locks` (
  `key` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL,
  PRIMARY KEY (`key`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `clients`
--

DROP TABLE IF EXISTS `clients`;
CREATE TABLE IF NOT EXISTS `clients` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `logo` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `website_url` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `position` int UNSIGNED NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

DROP TABLE IF EXISTS `failed_jobs`;
CREATE TABLE IF NOT EXISTS `failed_jobs` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `uuid` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

DROP TABLE IF EXISTS `jobs`;
CREATE TABLE IF NOT EXISTS `jobs` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `queue` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` tinyint UNSIGNED NOT NULL,
  `reserved_at` int UNSIGNED DEFAULT NULL,
  `available_at` int UNSIGNED NOT NULL,
  `created_at` int UNSIGNED NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_batches`
--

DROP TABLE IF EXISTS `job_batches`;
CREATE TABLE IF NOT EXISTS `job_batches` (
  `id` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext COLLATE utf8mb4_unicode_ci,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

DROP TABLE IF EXISTS `migrations`;
CREATE TABLE IF NOT EXISTS `migrations` (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `migration` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2025_10_31_093505_add_is_admin_to_users_table', 1),
(5, '2025_10_31_101204_create_projects_table', 1),
(6, '2025_10_31_105320_create_sessions_table', 1),
(7, '2025_10_31_114109_create_banners_table', 2),
(8, '2025_10_31_115217_create_clients_table', 3);

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

DROP TABLE IF EXISTS `password_reset_tokens`;
CREATE TABLE IF NOT EXISTS `password_reset_tokens` (
  `email` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `projects`
--

DROP TABLE IF EXISTS `projects`;
CREATE TABLE IF NOT EXISTS `projects` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `title` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `images` json DEFAULT NULL,
  `brochure` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_featured` tinyint(1) NOT NULL DEFAULT '0',
  `is_completed` tinyint(1) NOT NULL DEFAULT '0',
  `is_ongoing` tinyint(1) NOT NULL DEFAULT '0',
  `location` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `features_amenities` json DEFAULT NULL,
  `bedrooms` int DEFAULT NULL,
  `bathrooms` int DEFAULT NULL,
  `sqft` decimal(10,2) DEFAULT NULL,
  `year_built` int DEFAULT NULL,
  `property_type` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `projects`
--

INSERT INTO `projects` (`id`, `title`, `description`, `images`, `brochure`, `is_featured`, `is_completed`, `is_ongoing`, `location`, `features_amenities`, `bedrooms`, `bathrooms`, `sqft`, `year_built`, `property_type`, `created_at`, `updated_at`) VALUES
(1, 'Contemporary Beachfront Villa56456456', 'Stunning modern architecture with panoramic ocean views and private beach access.', '[\"projects/images/1761906266_69048e5a598a4.jpg\", \"projects/images/1761906266_69048e5a5a42e.jpg\", \"projects/images/1761906266_69048e5a5a968.jpg\"]', 'projects/brochures/1761906266_69048e5a5b402.pdf', 1, 1, 0, 'Malibu, California', '[]', 5, 6, 8500.00, 2022, NULL, '2025-10-31 05:31:47', '2025-10-31 06:04:02'),
(2, 'Mediterranean Paradise', 'Elegant villa with infinity pool overlooking the Mediterranean Sea.', '[\"projects/images/1761906352_69048eb0cb248.jpg\", \"projects/images/1761906352_69048eb0cba18.jpg\", \"projects/images/1761906352_69048eb0cc036.jpg\"]', 'projects/brochures/1761906352_69048eb0d401c.pdf', 1, 0, 1, 'French Riviera, France', '[\"Wine Cellar\", \"Spa\", \"Private Dock\"]', 6, 7, 9200.00, 2024, 'Coastal', '2025-10-31 05:31:47', '2025-10-31 05:36:43'),
(3, 'Alpine Luxury Retreat', 'Mountain masterpiece with ski-in/ski-out access and breathtaking views.', '[\"projects/images/1761906352_69048eb0d340e.jpg\", \"projects/images/1761906352_69048eb0d39b8.jpg\", \"projects/images/1761906352_69048eb0cb248.jpg\"]', NULL, 0, 0, 1, 'Aspen, Colorado', '[\"Gym\"]', 7, 8, 12000.00, 2021, NULL, '2025-10-31 05:36:43', '2025-10-31 06:06:29'),
(4, 'Urban Oasis Mansion', 'Contemporary estate with smart home technology and resort-style amenities.', '[\"projects/images/1761906266_69048e5a598a4.jpg\", \"projects/images/1761906352_69048eb0cb248.jpg\"]', NULL, 1, 1, 0, 'Beverly Hills, California', '[\"Tennis Court\", \"Guest House\", \"CCTV\"]', 8, 10, 15000.00, 2019, 'Urban', '2025-10-31 05:36:43', '2025-10-31 05:36:43'),
(5, 'Tropical Island Estate', 'Private beachfront estate surrounded by lush tropical gardens.', '[\"projects/images/1761906266_69048e5a5a968.jpg\", \"projects/images/1761906352_69048eb0d39b8.jpg\"]', NULL, 1, 0, 1, 'Maui, Hawaii', '[\"Private Dock\", \"Infinity Pool\", \"Outdoor Pavilions\"]', 6, 7, 10500.00, 2020, 'Island', '2025-10-31 05:36:43', '2025-10-31 05:36:43'),
(6, 'Desert Modern Masterpiece', 'Mid-century modern inspired villa with desert landscape integration.', '[\"projects/images/1761906266_69048e5a5a42e.jpg\", \"projects/images/1761906352_69048eb0cc036.jpg\"]', NULL, 0, 1, 0, 'Palm Springs, California', '[\"Outdoor Kitchen\", \"Smart Home\", \"Garage\"]', 4, 5, 6800.00, 2018, 'Urban', '2025-10-31 05:36:43', '2025-10-31 05:36:43'),
(7, 'Hamptons Beach Estate', 'Classic coastal elegance with modern amenities.', '[\"projects/images/1761906352_69048eb0cb248.jpg\"]', NULL, 1, 1, 0, 'The Hamptons, New York', '[\"Private Beach\", \"Pool House\", \"Garden\"]', 7, 8, 11200.00, 2023, 'Beachfront', '2025-10-31 05:36:43', '2025-10-31 05:36:43'),
(8, 'Swiss Alpine Chalet', 'Luxurious chalet with panoramic mountain views.', '[\"projects/images/1761906352_69048eb0d340e.jpg\"]', NULL, 0, 0, 1, 'Zermatt, Switzerland', '[\"Spa\", \"Wine Cellar\", \"Cinema Room\"]', 6, 7, 9500.00, 2022, 'Mountain', '2025-10-31 05:36:43', '2025-10-31 05:36:43'),
(9, 'Caribbean Paradise Villa', 'Secluded beachfront villa with turquoise water views.', '[\"projects/images/1761906352_69048eb0cba18.jpg\"]', NULL, 1, 0, 1, 'Turks and Caicos', '[\"Private Dock\", \"Infinity Pool\", \"Garden\"]', 5, 6, 7800.00, 2021, 'Island', '2025-10-31 05:36:43', '2025-10-31 05:36:43'),
(10, 'Manhattan Sky Villa', 'Exclusive penthouse with 360-degree city views.', '[\"projects/images/1761906266_69048e5a598a4.jpg\"]', NULL, 1, 1, 0, 'New York City, New York', '[\"Rooftop Terrace\", \"Concierge\", \"Elevator\"]', 5, 6, 8200.00, 2017, 'Penthouse', '2025-10-31 05:36:43', '2025-10-31 05:36:43');

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

DROP TABLE IF EXISTS `sessions`;
CREATE TABLE IF NOT EXISTS `sessions` (
  `id` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('gehBWITGxSNt6TiGeEL9Oxum0QuGcvWSu4008373', 2, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiWFpSTUdtaE1mSzBHbFhKdk8ybVBFdmxpdXNxalpSendnczRDSGw3cSI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJuZXciO2E6MDp7fXM6Mzoib2xkIjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzY6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9hZG1pbi9wcm9qZWN0cyI7czo1OiJyb3V0ZSI7czoyMDoiYWRtaW4ucHJvamVjdHMuaW5kZXgiO31zOjUwOiJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI7aToyO30=', 1761912679),
('nR2edFnerpmU3bquW0gYaIJcAFEXdeJbelS8Un1G', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiVTd0bXA1czJKUkcxakV4THF0SW9zanlPUkVUQ3BUeXM4TXpxcmdOayI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMCI7czo1OiJyb3V0ZSI7czo0OiJob21lIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1761912686),
('U4VypRFk0QM4Hen1k4NHMFs8uu9rdisSBtGobmp1', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiZWU5RXBYdlhYVGNoNDJBcWRsTHRhYTZOdFk2eER2R3RyelJldUxhVyI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMCI7czo1OiJyb3V0ZSI7czo0OiJob21lIjt9fQ==', 1761912819);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
CREATE TABLE IF NOT EXISTS `users` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_admin` tinyint(1) NOT NULL DEFAULT '0',
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=MyISAM AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `is_admin`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Test User', 'test@example.com', 0, '2025-10-31 05:26:10', '$2y$12$ppwFkyCp23X5.GizEaRIZesGyIsp25fQgRIV4MOwfsJbVE4nrrfoW', 'W1ZsXB2vY8', '2025-10-31 05:26:10', '2025-10-31 05:26:10'),
(2, 'Admin User', 'admin@luxuryvillas.com', 1, NULL, '$2y$12$/vJhM7MJs59rTqWNgBtCHueW8.IQxiREtoWlgZPw5U6/nDnmGxivi', 'AiHt5ANphPQ2xya23hHNmS5cSUgg7USkqbNNOdh35Qa3FwsSyxoc4PHSlUHZ', '2025-10-31 05:26:15', '2025-10-31 05:26:15');
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
