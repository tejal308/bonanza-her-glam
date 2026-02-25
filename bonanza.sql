-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Feb 25, 2026 at 05:06 PM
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
-- Database: `bonanza`
--

-- --------------------------------------------------------

--
-- Table structure for table `appointments`
--

CREATE TABLE `appointments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `service_id` bigint(20) UNSIGNED NOT NULL,
  `appointment_date` date NOT NULL,
  `appointment_time` time NOT NULL,
  `status` enum('Pending','Approved','Rejected','Cancelled') NOT NULL DEFAULT 'Pending',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `appointments`
--

INSERT INTO `appointments` (`id`, `user_id`, `service_id`, `appointment_date`, `appointment_time`, `status`, `created_at`, `updated_at`) VALUES
(1, 1, 1, '2026-02-25', '16:30:00', 'Pending', '2026-02-24 14:07:03', '2026-02-24 14:07:03');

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
-- Table structure for table `contacts`
--

CREATE TABLE `contacts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `subject` varchar(255) DEFAULT NULL,
  `message` text NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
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
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2026_02_16_135826_create_register_table', 1),
(5, '2026_02_16_135959_add_status_to_register_table', 1),
(6, '2026_02_16_141053_create_owner_register_table', 1),
(7, '2026_02_16_162813_create_services_table', 1),
(8, '2026_02_17_145654_create_products_table', 1),
(9, '2026_02_17_161440_add_service_id_to_products_table', 1),
(10, '2026_02_18_153208_create_appointments_table', 1),
(11, '2026_02_18_171921_create_contacts_table', 1),
(12, '2026_02_18_180251_create_order_table', 1),
(13, '2026_02_21_203144_create_offers_table', 1),
(14, '2026_02_23_180523_create_notifications_table', 2);

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--

CREATE TABLE `notifications` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `title` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `type` varchar(255) DEFAULT NULL,
  `is_read` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `offers`
--

CREATE TABLE `offers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `service_id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) DEFAULT NULL,
  `discount_percentage` int(11) NOT NULL,
  `start_date` date NOT NULL,
  `end_date` date NOT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `offers`
--

INSERT INTO `offers` (`id`, `service_id`, `title`, `discount_percentage`, `start_date`, `end_date`, `status`, `created_at`, `updated_at`) VALUES
(1, 1, 'Fresh Look Special', 20, '2026-01-27', '2026-04-21', 1, '2026-02-23 15:09:32', '2026-02-23 15:10:49'),
(2, 2, 'Smooth & Shine Deal', 15, '2025-09-04', '2026-03-01', 1, '2026-02-23 15:18:11', '2026-02-23 15:18:11'),
(3, 6, 'Color Streak Fest', 15, '2026-06-06', '2026-06-08', 1, '2026-02-23 15:20:54', '2026-02-23 15:20:54'),
(4, 10, 'Smooth Hair Mega Deal', 30, '2026-01-03', '2026-05-06', 1, '2026-02-23 15:22:56', '2026-02-23 15:22:56'),
(5, 24, 'Smooth Arms Deal', 15, '2025-07-08', '2026-05-03', 1, '2026-02-23 15:24:33', '2026-02-23 15:24:33'),
(6, 28, 'Party Glam Deal', 20, '2025-09-03', '2026-03-23', 1, '2026-02-23 15:29:18', '2026-02-23 15:29:18'),
(7, 4, 'Party Curl Special', 20, '2025-09-10', '2026-07-02', 1, '2026-02-23 15:31:30', '2026-02-23 15:31:30'),
(8, 5, 'Occasion Glam Offer', 20, '2025-12-31', '2026-03-04', 1, '2026-02-23 15:33:36', '2026-02-23 15:33:36'),
(9, 7, 'Complete Color Deal', 20, '2025-11-02', '2026-12-04', 1, '2026-02-23 15:35:42', '2026-02-23 15:35:42'),
(10, 9, 'Healthy Hair Special', 20, '2025-08-08', '2026-06-04', 1, '2026-02-23 15:37:29', '2026-02-23 15:37:29'),
(11, 12, 'Glow Facial Deal', 20, '2025-12-31', '2026-05-05', 1, '2026-02-23 15:39:15', '2026-02-23 15:39:15'),
(12, 8, 'Quick Fix Offer', 15, '2025-12-03', '2026-03-03', 1, '2026-02-23 15:45:00', '2026-02-23 15:45:00');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `product_name` varchar(255) NOT NULL,
  `quantity` int(11) NOT NULL DEFAULT 1,
  `price` decimal(10,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `owner_register`
--

CREATE TABLE `owner_register` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `owner_register`
--

INSERT INTO `owner_register` (`id`, `name`, `email`, `phone`, `password`, `created_at`, `updated_at`) VALUES
(1, 'Admin', 'admin@bonanza.com', '8866563913', '$2y$12$ZC.sSXXpjRgFtz.M9W.X1.jw6Kmfwncv68zGeX5vc1QoPABoEHS/e', '2026-02-23 12:38:27', '2026-02-23 12:38:27');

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
  `service_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `service_id`, `name`, `description`, `price`, `image`, `status`, `created_at`, `updated_at`) VALUES
(1, 36, 'Anastasia Beverly Hills Brow Wiz', 'Ultra-fine pencil to precisely define and shape eyebrows.', 500.00, '1771862221.jfif', 1, '2026-02-23 15:57:01', '2026-02-23 15:57:01'),
(2, 36, 'Benefit Cosmetics Precisely, My Brow Pencil', 'Smooth brow pencil for natural-looking hair-like strokes.', 450.00, '1771862268.jfif', 1, '2026-02-23 15:57:48', '2026-02-23 15:57:48'),
(3, 36, 'NYX Professional Makeup Micro Brow Pencil', 'Affordable brow pencil with precise tip for detailed shaping.', 900.00, '1771862312.png', 1, '2026-02-23 15:58:32', '2026-02-23 15:58:32'),
(4, 36, 'Maybelline Brow Precise Fiber Filler', 'Fills sparse areas with tiny fibers for full, natural brows.', 700.00, '1771862381.jfif', 1, '2026-02-23 15:59:41', '2026-02-23 15:59:41'),
(5, 24, 'Rica Professional Wax (Aloe Vera / Chocolate / Honey)', 'High-quality gentle hot wax that adheres well for effective hair removal with minimal irritation.', 4500.00, '1771862475.jfif', 1, '2026-02-23 16:01:15', '2026-02-23 16:01:15'),
(6, 24, 'GiGi Brazilian Body Hard Wax', 'Premium hard wax ideal for coarse arm hair and easy, less-pain removal.', 3500.00, '1771862516.jfif', 1, '2026-02-23 16:01:56', '2026-02-23 16:01:56'),
(7, 24, 'Parissa Organic Waxing Kit', 'Natural wax kit that’s gentle on sensitive skin and great for arm areas.', 7500.00, '1771862573.jfif', 1, '2026-02-23 16:02:53', '2026-02-23 16:02:53'),
(8, 24, 'Almond Oil Pre-Wax Cleanser', 'Prepares skin by removing oils and dirt for better wax adherence.', 1500.00, '1771862611.jfif', 1, '2026-02-23 16:03:31', '2026-02-23 16:03:31'),
(9, 41, 'Gelish Soak-Off Gel Polish', 'Long-lasting color gel polish that cures under LED/UV lamp for a flawless finish.', 2300.00, '1771862669.jfif', 1, '2026-02-23 16:04:30', '2026-02-23 16:04:30'),
(10, 41, 'OXXI Gel Builder in a Bottle', 'Builds extension length and strength without needing acrylic powder.', 1000.00, '1771862712.jfif', 1, '2026-02-23 16:05:12', '2026-02-23 16:05:12'),
(11, 41, 'Akzentz Structure Gel', 'Professional builder gel that shapes and strengthens nail extensions.', 3400.00, '1771862748.jfif', 1, '2026-02-23 16:05:48', '2026-02-23 16:05:48'),
(12, 41, 'CND Shellac Base Coat', 'Prepares and balances the nail surface for gel application.', 800.00, '1771862798.jfif', 1, '2026-02-23 16:06:38', '2026-02-23 16:06:38'),
(13, 26, 'MAC Studio Fix Fluid Foundation', 'Provides full coverage with a flawless, long-lasting matte finish perfect for bridal makeup.', 5400.00, '1771862862.jfif', 1, '2026-02-23 16:07:42', '2026-02-23 16:07:42'),
(14, 26, 'Huda Beauty Faux Filter Foundation', 'Gives high coverage and smooth, photo-ready skin for special occasions.', 4500.00, '1771862902.jfif', 1, '2026-02-23 16:08:23', '2026-02-23 16:08:23'),
(15, 26, 'Kryolan TV Paint Stick', 'Professional base product used for heavy bridal coverage and stage-ready finish.', 2300.00, '1771862943.jfif', 1, '2026-02-23 16:09:03', '2026-02-23 16:09:03'),
(16, 26, 'LA Girl Pro Conceal', 'Brightens under-eyes and hides imperfections for a flawless complexion.', 1500.00, '1771862980.jfif', 1, '2026-02-23 16:09:40', '2026-02-23 16:09:40'),
(17, 10, 'L’Oréal Professionnel X-Tenso Care Shampoo', 'Gently cleanses the hair and prepares it for the keratin treatment process.', 2300.00, '1771863026.jfif', 1, '2026-02-23 16:10:26', '2026-02-23 16:10:26'),
(18, 10, 'Schwarzkopf Professional Keratin Smooth Treatment', 'Infuses keratin into the hair to reduce frizz and improve smoothness.', 3000.00, '1771863063.jfif', 1, '2026-02-23 16:11:04', '2026-02-23 16:11:04'),
(19, 10, 'Wella Professionals Fusion Intense Repair Mask', 'Strengthens and repairs damaged hair before and after treatment.', 1500.00, '1771863107.jfif', 1, '2026-02-23 16:11:47', '2026-02-23 16:11:47'),
(20, 10, 'GK Hair (Global Keratin) The Best Keratin Treatment', 'Professional smoothing system that eliminates frizz and adds long-lasting shine.', 3400.00, '1771863141.png', 1, '2026-02-23 16:12:21', '2026-02-23 16:12:21'),
(21, 6, 'L’Oréal Professionnel Majirel Hair Color', 'Provides rich, vibrant highlight shades with long-lasting color results.', 4300.00, '1771863189.jfif', 1, '2026-02-23 16:13:09', '2026-02-23 16:13:09'),
(22, 6, 'Schwarzkopf Igora Royal Hair Color', 'Delivers intense pigmentation and even color coverage for professional highlights.', 1500.00, '1771863221.jfif', 1, '2026-02-23 16:13:41', '2026-02-23 16:13:41'),
(23, 6, 'Wella Professionals Blondor Multi Blonde Powder', 'Wella Professionals Blondor Multi Blonde Powder', 900.00, '1771863257.jfif', 1, '2026-02-23 16:14:17', '2026-02-23 16:14:17'),
(24, 6, 'Matrix Light Master Bleach Powder', 'Fast-acting lightener that ensures controlled and consistent lifting.', 2000.00, '1771863292.jfif', 1, '2026-02-23 16:14:53', '2026-02-23 16:14:53'),
(25, 12, 'Cetaphil Gentle Skin Cleanser', 'Gently removes dirt, oil, and impurities without stripping the skin’s natural moisture.', 700.00, '1771863348.jfif', 1, '2026-02-23 16:15:48', '2026-02-23 16:15:48'),
(26, 12, 'Neutrogena Deep Clean Facial Cleanser', 'Deeply cleans pores and refreshes the skin for a clean, oil-free feel.', 2300.00, '1771863386.jfif', 1, '2026-02-23 16:16:26', '2026-02-23 16:16:26'),
(27, 12, 'L’Oréal Paris Revitalift Cleanser', 'Purifies and smooths the skin while improving texture.', 1300.00, '1771863429.jfif', 1, '2026-02-23 16:17:09', '2026-02-23 16:17:09'),
(28, 12, 'Forest Essentials Delicate Facial Cleanser', 'A natural cleanser that refreshes and maintains skin balance.', 900.00, '1771863470.jfif', 1, '2026-02-23 16:17:50', '2026-02-23 16:17:50'),
(31, 2, 'Wella Professionals Thermal Image Heat Protection Spray', 'Protects hair from heat damage before blow drying and ensures a smooth, healthy finish.', 1500.00, '1771942318.jfif', 1, '2026-02-24 14:11:58', '2026-02-24 14:11:58'),
(32, 2, 'L’Oréal Professionnel Tecni.Art Blow Dry Cream', 'Controls frizz and provides long-lasting smoothness during blow-dry styling.', 2300.00, '1771942351.jfif', 1, '2026-02-24 14:12:31', '2026-02-24 14:12:31'),
(33, 2, 'Matrix Style Link Smooth Setter Cream', 'Enhances smoothness and shine, perfect for sleek straight blow-dry styles.', 900.00, '1771942406.jpg', 1, '2026-02-24 14:13:26', '2026-02-24 14:13:26'),
(34, 2, 'L’Oréal Professionnel Liss Unlimited Serum', 'Delivers a silky touch and glossy shine as a finishing product.', 800.00, '1771942436.jpg', 1, '2026-02-24 14:13:56', '2026-02-24 14:13:56'),
(35, 3, 'Wella Professionals Thermal Image Heat Protection Spray', 'Protects hair from heat damage during straightening while maintaining smoothness and shine.', 2300.00, '1771942505.jfif', 1, '2026-02-24 14:15:05', '2026-02-24 14:15:05'),
(36, 3, 'L’Oréal Professionnel Tecni.Art Liss Control Cream', 'Controls frizz and helps achieve a sleek, polished straight finish.', 1300.00, '1771942542.jfif', 1, '2026-02-24 14:15:42', '2026-02-24 14:15:42'),
(37, 3, 'Schwarzkopf Osis+ Flatliner Heat Protection Spray', 'Provides heat protection up to high temperatures and ensures long-lasting straight styles.', 2300.00, '1771942594.jfif', 1, '2026-02-24 14:16:35', '2026-02-24 14:16:35'),
(38, 3, 'L’Oréal Professionnel Liss Unlimited Serum', 'Adds extra gloss and softness as a finishing touch after straightening.', 900.00, '1771942644.jpg', 1, '2026-02-24 14:17:24', '2026-02-24 14:17:24'),
(39, 1, 'L’Oréal Professionnel Liss Unlimited Serum', 'Controls frizz and adds silky smooth shine to hair while protecting against humidity.', 1200.00, '1771942892.jpg', 1, '2026-02-24 14:21:32', '2026-02-24 14:21:32'),
(40, 1, 'Schwarzkopf Osis+ Hair Wax', 'Provides flexible hold and natural texture without making hair stiff or sticky.', 3000.00, '1771943029.jpg', 1, '2026-02-24 14:22:11', '2026-02-24 14:23:49'),
(41, 1, 'Wella EIMI Sculpt Force Gel', 'Extra strong hold gel that keeps hairstyles intact for long hours with high shine finish.', 800.00, '1771943006.jfif', 1, '2026-02-24 14:23:26', '2026-02-24 14:23:26'),
(42, 1, 'Matrix Style Link Smooth Setter Cream', 'Smoothening styling cream that controls frizz and makes blow-drying easier.', 800.00, '1771943076.jpg', 1, '2026-02-24 14:24:36', '2026-02-24 14:24:36');

-- --------------------------------------------------------

--
-- Table structure for table `register`
--

CREATE TABLE `register` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `register`
--

INSERT INTO `register` (`id`, `name`, `email`, `phone`, `password`, `created_at`, `updated_at`, `status`) VALUES
(1, 'Tejal Damani', 'tejaldamani23@gmail.com', '9054965710', '$2y$12$ZAsHRnAd7iXvE5.4LX3GQePVpfbTtw/SZubg2gvhs4p6HtGXuPPaK', '2026-02-23 12:37:59', '2026-02-23 12:38:55', 'approved');

-- --------------------------------------------------------

--
-- Table structure for table `services`
--

CREATE TABLE `services` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(8,2) NOT NULL,
  `duration` varchar(255) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `services`
--

INSERT INTO `services` (`id`, `name`, `description`, `price`, `duration`, `image`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Regular Haircut (Ladies)', 'Basic haircut, trims split ends, face shaping haircut.', 600.00, '30-40 min', 'uploads/services/1771851623.png', 1, '2026-02-23 13:00:24', '2026-02-23 13:00:24'),
(2, 'Blow-dry', 'Hair wash & styling for smooth, sleek finish.', 700.00, '30-40 min', 'uploads/services/1771851702.png', 1, '2026-02-23 13:01:42', '2026-02-23 13:01:42'),
(3, 'Hair Straightening', 'Temporary straightening for frizz-free hair.', 1500.00, '60-90 min', 'uploads/services/1771851847.png', 1, '2026-02-23 13:04:08', '2026-02-23 13:04:08'),
(4, 'Hair Curling', 'Curling with styling for parties/events.', 1200.00, '45-60 min', 'uploads/services/1771851908.png', 1, '2026-02-23 13:05:08', '2026-02-23 13:05:08'),
(5, 'Updos / Hair Styling', 'Hair styled in buns, braids or updos for occasions.', 2000.00, '60-90 min', 'uploads/services/1771851970.png', 1, '2026-02-23 13:06:10', '2026-02-23 13:06:10'),
(6, 'Highlights', 'Partial hair color streaks for texture & style.', 2500.00, '90-120 min', 'uploads/services/1771852026.png', 1, '2026-02-23 13:07:06', '2026-02-23 13:07:06'),
(7, 'Full Color', 'Complete hair coloring with standard shades.', 3000.00, '90-120 min', 'uploads/services/1771852113.png', 1, '2026-02-23 13:08:33', '2026-02-23 13:08:33'),
(8, 'Root Touch-up', 'Coloring only roots to match hair.', 1200.00, '45-60 min', 'uploads/services/1771852170.png', 1, '2026-02-23 13:09:30', '2026-02-23 13:09:30'),
(9, 'Deep Conditioning', 'Hair treatment for nourishment & shine.', 1000.00, '45-60 min', 'uploads/services/1771852233.png', 1, '2026-02-23 13:10:33', '2026-02-23 13:10:33'),
(10, 'Keratin Treatment', 'Protein treatment for frizz-free, smooth hair.', 4000.00, '2 hrs', 'uploads/services/1771852359.png', 1, '2026-02-23 13:12:40', '2026-02-23 13:12:40'),
(11, 'Protein Treatment', 'Hair strengthening treatment for damaged hair.', 1200.00, '60 min', 'uploads/services/1771852492.jpg', 1, '2026-02-23 13:14:52', '2026-02-23 13:14:52'),
(12, 'Cleanser / Facial', 'Deep cleansing for skin, removes dirt & oil.', 700.00, '45-60 min', 'uploads/services/1771852657.png', 1, '2026-02-23 13:17:37', '2026-02-23 13:17:37'),
(13, 'Exfoliation', 'Removes dead skin, smooth & glowing skin.', 500.00, '30 min', 'uploads/services/1771852783.png', 1, '2026-02-23 13:19:43', '2026-02-23 13:19:43'),
(14, 'Facial Massage', 'Relaxing massage to improve circulation & skin texture.', 600.00, '30 min', 'uploads/services/1771852875.png', 1, '2026-02-23 13:21:15', '2026-02-23 13:21:15'),
(15, 'Face Mask', 'Hydrating / repairing mask for glowing skin.', 500.00, '20-30 min', 'uploads/services/1771853003.png', 1, '2026-02-23 13:23:23', '2026-02-23 13:23:23'),
(16, 'Foot Care', 'Foot soak, exfoliation & massage.', 600.00, '40 min', 'uploads/services/1771853296.png', 1, '2026-02-23 13:28:16', '2026-02-23 13:28:16'),
(18, 'Nail Shaping', 'Cuticle care, nail shaping, buffing.', 400.00, '20-25 min', 'uploads/services/1771853417.jpg', 1, '2026-02-23 13:30:17', '2026-02-23 13:30:17'),
(19, 'Nail Polish', 'Applying color polish / gel polish.', 300.00, '15-20 min', 'uploads/services/1771853597.png', 1, '2026-02-23 13:33:17', '2026-02-23 13:33:17'),
(21, 'Hand Care', 'Hand soak, scrub, massage, moisturizing.', 500.00, '30 min', 'uploads/services/1771854642.png', 1, '2026-02-23 13:50:42', '2026-02-23 13:50:42'),
(22, 'Eyebrow Threading / Waxing', 'Shaping eyebrows precisely', 300.00, '15 min', 'uploads/services/1771854774.png', 1, '2026-02-23 13:52:54', '2026-02-23 13:52:54'),
(23, 'Upper Lip Wax / Chin Wax', 'Hair removal on face areas.', 200.00, '10-15 min', 'uploads/services/1771854903.png', 1, '2026-02-23 13:55:03', '2026-02-23 13:55:03'),
(24, 'Arms Waxing', 'Hair removal for smooth arms.', 500.00, '30 min', 'uploads/services/1771855011.png', 1, '2026-02-23 13:56:52', '2026-02-23 13:56:52'),
(25, 'Legs Waxing', 'Hair removal for smooth legs.', 800.00, '45 min', 'uploads/services/1771855165.jpg', 1, '2026-02-23 13:59:25', '2026-02-23 13:59:25'),
(26, 'Wedding Makeup Packages', 'Full bridal makeup including trial & day of wedding.', 8000.00, '3-4 hrs', 'uploads/services/1771855264.jpg', 1, '2026-02-23 14:01:04', '2026-02-23 14:01:04'),
(28, 'Occasional / Party Makeup', 'Makeup for events or parties.', 2500.00, '90-120 min', 'uploads/services/1771855386.jpg', 1, '2026-02-23 14:03:06', '2026-02-23 14:03:06'),
(29, 'Bridal / Casual Mehendi', 'Mehendi event makeup & styling.', 4000.00, '2-3 hrs', 'uploads/services/1771855577.jpg', 1, '2026-02-23 14:06:17', '2026-02-23 14:06:17'),
(30, 'Relaxing Full Body Massage', 'Aromatherapy / Swedish massage for relaxation.', 1500.00, '60 min', 'uploads/services/1771855841.jpg', 1, '2026-02-23 14:10:41', '2026-02-23 14:10:41'),
(31, 'Skin Brightening Treatments', 'Facials / peels for glowing skin.', 1200.00, '60 min', 'uploads/services/1771855963.jpg', 1, '2026-02-23 14:12:43', '2026-02-23 14:12:43'),
(33, 'Tinting (Eyebrows/Lashes)', 'Eyebrow or eyelash tint for darker, defined look.', 500.00, '20-30 min', 'uploads/services/1771856085.jpg', 1, '2026-02-23 14:14:45', '2026-02-23 14:14:45'),
(35, 'Hair Extensions', 'Clip-in / tape-in extensions for length & volume.', 5000.00, '2 hrs', 'uploads/services/1771856266.jpg', 1, '2026-02-23 14:17:46', '2026-02-23 14:17:46'),
(36, 'Eyebrow Shaping', 'Threading / Waxing / Tweezing to shape brows.', 300.00, '15 min', 'uploads/services/1771856356.jpg', 1, '2026-02-23 14:19:16', '2026-02-23 14:19:16'),
(39, 'Lash Extensions', 'Semi-permanent eyelash extensions for fuller look.', 3500.00, '90 min', 'uploads/services/1771856523.jpg', 1, '2026-02-23 14:22:03', '2026-02-23 14:22:03'),
(40, 'Acrylic Nail Extensions', 'Strong artificial nails using acrylic.', 2200.00, '90-120 min', 'uploads/services/1771856622.jpg', 1, '2026-02-23 14:23:42', '2026-02-23 14:23:42'),
(41, 'Gel Nail Extensions', 'Artificial nail extensions with gel finish.', 2500.00, '90-120 min', 'uploads/services/1771857943.jpg', 1, '2026-02-23 14:45:43', '2026-02-23 14:45:43'),
(42, 'Brazilian Wax', 'Complete intimate area hair removal.', 2000.00, '45 min', 'uploads/services/1771858086.jpg', 1, '2026-02-23 14:48:07', '2026-02-23 14:48:07'),
(43, 'Pre-Bridal Skin Package', 'Multi-session skin preparation before wedding.', 10000.00, '4-5 hrs (multiple sessions)', 'uploads/services/1771858362.jpg', 1, '2026-02-23 14:52:42', '2026-02-23 14:52:42'),
(44, 'Ombre Hair Color', 'Two-tone gradient hair coloring.', 5500.00, '2-3 hrs', 'uploads/services/1771858478.jpg', 1, '2026-02-23 14:54:38', '2026-02-23 14:54:38'),
(45, 'Permanent Hair Straightening', 'Long-lasting straight hair treatment.', 6000.00, '3-4 hrs', 'uploads/services/1771858592.jpg', 1, '2026-02-23 14:56:32', '2026-02-23 14:56:32'),
(47, 'Anti-Dandruff Treatment', 'Specialized treatment to reduce dandruff & itching.', 1200.00, '60 min', 'uploads/services/1771858933.png', 1, '2026-02-23 15:02:13', '2026-02-23 15:02:13');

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
('FymS0dp93MrgEpM6daZWJlTPGhdEgqCOifqS27i7', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', 'YTozOntzOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX1zOjY6Il90b2tlbiI7czo0MDoiSkt6Zk1pWnhHMUIwamcxYmNkallrdHhkSU01M2VOVkd2eUFzMWtBTyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMCI7czo1OiJyb3V0ZSI7czo0OiJob21lIjt9fQ==', 1771943187);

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
-- Indexes for dumped tables
--

--
-- Indexes for table `appointments`
--
ALTER TABLE `appointments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `appointments_user_id_foreign` (`user_id`),
  ADD KEY `appointments_service_id_foreign` (`service_id`);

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
-- Indexes for table `contacts`
--
ALTER TABLE `contacts`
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
-- Indexes for table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `notifications_user_id_foreign` (`user_id`);

--
-- Indexes for table `offers`
--
ALTER TABLE `offers`
  ADD PRIMARY KEY (`id`),
  ADD KEY `offers_service_id_foreign` (`service_id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `orders_user_id_foreign` (`user_id`);

--
-- Indexes for table `owner_register`
--
ALTER TABLE `owner_register`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `owner_register_email_unique` (`email`);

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
  ADD KEY `products_service_id_foreign` (`service_id`);

--
-- Indexes for table `register`
--
ALTER TABLE `register`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `register_email_unique` (`email`);

--
-- Indexes for table `services`
--
ALTER TABLE `services`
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
-- AUTO_INCREMENT for table `appointments`
--
ALTER TABLE `appointments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `contacts`
--
ALTER TABLE `contacts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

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
-- AUTO_INCREMENT for table `notifications`
--
ALTER TABLE `notifications`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `offers`
--
ALTER TABLE `offers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `owner_register`
--
ALTER TABLE `owner_register`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=43;

--
-- AUTO_INCREMENT for table `register`
--
ALTER TABLE `register`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `services`
--
ALTER TABLE `services`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=49;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `appointments`
--
ALTER TABLE `appointments`
  ADD CONSTRAINT `appointments_service_id_foreign` FOREIGN KEY (`service_id`) REFERENCES `services` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `appointments_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `register` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `notifications`
--
ALTER TABLE `notifications`
  ADD CONSTRAINT `notifications_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `register` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `offers`
--
ALTER TABLE `offers`
  ADD CONSTRAINT `offers_service_id_foreign` FOREIGN KEY (`service_id`) REFERENCES `services` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_service_id_foreign` FOREIGN KEY (`service_id`) REFERENCES `services` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
