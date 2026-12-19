-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 19, 2026 at 05:36 PM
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
-- Database: `multiecommerce`
--

-- --------------------------------------------------------

--
-- Table structure for table `activity_log`
--

CREATE TABLE `activity_log` (
  `id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED DEFAULT NULL,
  `role` varchar(20) DEFAULT NULL,
  `action` varchar(80) NOT NULL,
  `details` varchar(500) DEFAULT NULL,
  `ip` varchar(45) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `activity_log`
--

INSERT INTO `activity_log` (`id`, `user_id`, `role`, `action`, `details`, `ip`, `created_at`) VALUES
(1, 1, 'admin', 'login', 'Admin signed in', '::1', '2026-12-16 10:53:04'),
(2, 13, 'customer', 'password_reset', 'Required password change completed', '::1', '2026-12-19 20:22:30'),
(3, 14, 'customer', 'login', 'Customer signed in', '::1', '2026-12-19 20:24:07'),
(4, 15, 'customer', 'login', 'Customer signed in', '::1', '2026-12-19 20:59:28'),
(5, 17, 'vendor', 'login', 'Vendor signed in', '::1', '2026-12-19 20:59:30'),
(6, 16, 'admin', 'login', 'Admin signed in', '::1', '2026-12-19 20:59:34'),
(7, 1, 'admin', 'password_set', 'reset', '::1', '2026-12-19 21:00:47'),
(8, 1, 'admin', 'login', 'Admin signed in', '::1', '2026-12-19 21:00:53'),
(9, 18, 'customer', 'login', 'Customer signed in', '::1', '2026-12-19 21:27:55'),
(10, 19, 'customer', 'login', 'Customer signed in', '::1', '2026-12-19 21:33:14'),
(11, 20, 'admin', 'login', 'Admin signed in', '::1', '2026-12-19 21:47:56'),
(12, 1, 'admin', 'login', 'Admin signed in', '::1', '2026-12-19 21:48:26'),
(13, 20, 'admin', 'login', 'Admin signed in', '::1', '2026-12-19 21:49:11'),
(14, 20, 'admin', 'login', 'Admin signed in', '::1', '2026-12-19 21:50:50');

-- --------------------------------------------------------

--
-- Table structure for table `banners`
--

CREATE TABLE `banners` (
  `id` int(10) UNSIGNED NOT NULL,
  `position` enum('hero','promo') NOT NULL DEFAULT 'hero',
  `title` varchar(150) NOT NULL,
  `highlight` varchar(150) DEFAULT NULL,
  `subtitle` varchar(255) DEFAULT NULL,
  `chips` varchar(255) DEFAULT NULL,
  `button_text` varchar(40) DEFAULT NULL,
  `link` varchar(255) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `art` varchar(120) DEFAULT NULL,
  `bg_from` varchar(9) NOT NULL DEFAULT '#5b21b6',
  `bg_to` varchar(9) NOT NULL DEFAULT '#7c3aed',
  `dark_text` tinyint(1) NOT NULL DEFAULT 0,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `active` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `banners`
--

INSERT INTO `banners` (`id`, `position`, `title`, `highlight`, `subtitle`, `chips`, `button_text`, `link`, `image`, `art`, `bg_from`, `bg_to`, `dark_text`, `sort_order`, `active`) VALUES
(1, 'hero', 'Shop from', 'Multiple Trusted Sellers at One Place!', '', 'Wide Seller Network,Secure Payment,Fast Delivery', 'Shop Now', 'shop.php', 'f8a479de9e1d2d80cf5ed85b.png', 'bi-headphones,bi-camera,bi-smartwatch', '#2563eb', '#1d4ed8', 0, 1, 1),
(2, 'hero', 'Flash Sale is live', 'Up to 40% off top gadgets', 'Limited stock from verified sellers.', 'Genuine Products,Easy Returns', 'See Flash Deals', 'shop.php?view=flash', '4453775b62802df6b4e7e23e.png', 'bi-lightning-charge-fill,bi-phone,bi-battery-charging', '#2563eb', '#1d4ed8', 0, 2, 1),
(3, 'hero', 'Sell on Multi Shop', 'Open your own store today', 'Reach thousands of buyers. Simple tools, clear profit reports.', '', 'Request to Join', 'become-seller.php', '239f0524c19c0c7092c75d23.png', 'bi-shop,bi-graph-up-arrow,bi-wallet2', '#2563eb', '#1d4ed8', 1, 3, 1);

-- --------------------------------------------------------

--
-- Table structure for table `brands`
--

CREATE TABLE `brands` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(100) NOT NULL,
  `slug` varchar(120) NOT NULL,
  `logo` varchar(255) DEFAULT NULL,
  `active` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `brands`
--

INSERT INTO `brands` (`id`, `name`, `slug`, `logo`, `active`) VALUES
(1, 'Sony', 'sony', NULL, 1),
(2, 'Apple', 'apple', NULL, 1),
(3, 'Samsung', 'samsung', NULL, 1),
(4, 'ASUS', 'asus', NULL, 1),
(5, 'Casio', 'casio', NULL, 1),
(6, 'Xiaomi', 'xiaomi', NULL, 1),
(7, 'Nike', 'nike', NULL, 1),
(8, 'Adidas', 'adidas', NULL, 1),
(9, 'Logitech', 'logitech', NULL, 1),
(10, 'Anker', 'anker', NULL, 1),
(11, 'Philips', 'philips', NULL, 1),
(12, 'Dior', 'dior', NULL, 1),
(13, 'Local Brand', 'local-brand', NULL, 1);

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int(10) UNSIGNED NOT NULL,
  `parent_id` int(10) UNSIGNED DEFAULT NULL,
  `name` varchar(100) NOT NULL,
  `slug` varchar(120) NOT NULL,
  `icon` varchar(40) NOT NULL DEFAULT 'bi-tag',
  `color` varchar(9) NOT NULL DEFAULT '#7c3aed',
  `image` varchar(255) DEFAULT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `active` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `parent_id`, `name`, `slug`, `icon`, `color`, `image`, `sort_order`, `active`) VALUES
(1, NULL, 'Electronics', 'electronics', 'bi-laptop', '#2563eb', NULL, 1, 1),
(2, NULL, 'Fashion', 'fashion', 'bi-handbag', '#e11d48', NULL, 2, 1),
(3, NULL, 'Mobiles & Accessories', 'mobiles', 'bi-phone', '#0891b2', NULL, 3, 1),
(4, NULL, 'Home & Living', 'home-living', 'bi-house-heart', '#d97706', NULL, 4, 1),
(5, NULL, 'Beauty & Personal Care', 'beauty', 'bi-flower1', '#c026d3', NULL, 5, 1),
(6, NULL, 'Health & Wellness', 'health', 'bi-heart-pulse', '#dc2626', NULL, 6, 1),
(7, NULL, 'Sports & Outdoors', 'sports', 'bi-dribbble', '#16a34a', NULL, 7, 1),
(8, NULL, 'Books & Stationery', 'books', 'bi-book', '#b45309', NULL, 8, 1),
(9, NULL, 'Toys & Baby', 'toys-baby', 'bi-balloon-heart', '#ea580c', NULL, 9, 1),
(10, NULL, 'Automotive', 'automotive', 'bi-car-front', '#4f46e5', NULL, 10, 1),
(11, 3, 'Smartphones', 'smartphones', 'bi-phone-fill', '#7c3aed', NULL, 11, 1),
(12, 1, 'Laptops', 'laptops', 'bi-laptop-fill', '#2563eb', NULL, 12, 1),
(13, 1, 'Headphones', 'headphones', 'bi-headphones', '#6d28d9', NULL, 13, 1),
(14, 1, 'Smart Watches', 'smart-watches', 'bi-smartwatch', '#0f766e', NULL, 14, 1),
(15, 1, 'Computer Accessories', 'computer-accessories', 'bi-keyboard', '#475569', NULL, 15, 1),
(16, 2, 'Men\'s Fashion', 'mens-fashion', 'bi-person-standing', '#1d4ed8', NULL, 16, 1),
(17, 2, 'Women\'s Fashion', 'womens-fashion', 'bi-person-standing-dress', '#db2777', NULL, 17, 1),
(18, 4, 'Home Appliances', 'home-appliances', 'bi-cup-hot', '#64748b', NULL, 18, 1),
(19, 4, 'Furniture', 'furniture', 'bi-lamp', '#b45309', NULL, 19, 1),
(20, 5, 'Beauty Care', 'beauty-care', 'bi-stars', '#c026d3', NULL, 20, 1),
(21, 7, 'Sports Gear', 'sports-gear', 'bi-trophy', '#16a34a', NULL, 21, 1);

-- --------------------------------------------------------

--
-- Table structure for table `coupons`
--

CREATE TABLE `coupons` (
  `id` int(10) UNSIGNED NOT NULL,
  `code` varchar(40) NOT NULL,
  `type` enum('percent','fixed') NOT NULL DEFAULT 'percent',
  `value` decimal(10,2) NOT NULL,
  `min_order` decimal(12,2) NOT NULL DEFAULT 0.00,
  `max_discount` decimal(12,2) DEFAULT NULL,
  `usage_limit` int(10) UNSIGNED DEFAULT NULL,
  `used_count` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `starts_at` date DEFAULT NULL,
  `expires_at` date DEFAULT NULL,
  `active` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `coupons`
--

INSERT INTO `coupons` (`id`, `code`, `type`, `value`, `min_order`, `max_discount`, `usage_limit`, `used_count`, `starts_at`, `expires_at`, `active`) VALUES
(1, 'WELCOME10', 'percent', 10.00, 1000.00, 500.00, 500, 0, NULL, '2027-03-15', 1),
(2, 'SAVE200', 'fixed', 200.00, 2500.00, NULL, NULL, 0, NULL, '2027-02-13', 1);

-- --------------------------------------------------------

--
-- Table structure for table `email_log`
--

CREATE TABLE `email_log` (
  `id` int(10) UNSIGNED NOT NULL,
  `to_email` varchar(190) NOT NULL,
  `subject` varchar(255) NOT NULL,
  `body` mediumtext DEFAULT NULL,
  `status` enum('sent','failed') NOT NULL,
  `error` varchar(500) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `email_log`
--

INSERT INTO `email_log` (`id`, `to_email`, `subject`, `body`, `status`, `error`, `created_at`) VALUES
(1, 'mdjhk19@gmail.com', 'Reset your password', '<!doctype html><html><body style=\"margin:0;background:#fff;font-family:Segoe UI,Arial,sans-serif;color:#252525\"><table width=\"100%\" cellpadding=\"0\" cellspacing=\"0\"><tr><td align=\"center\" style=\"padding:28px 12px\"><table width=\"580\" cellpadding=\"0\" cellspacing=\"0\" style=\"max-width:580px;background:#fff;border:1px solid #dbeafe;border-radius:14px;overflow:hidden\"><tr><td style=\"background:#071c3e;padding:22px 30px\"><table cellpadding=\"0\" cellspacing=\"0\"><tr><td style=\"width:72px\"><img src=\"http://localhost/e-commerce/uploads/mimshop-logo.png\" alt=\"Mim Shop\" style=\"display:block;width:72px;height:72px;object-fit:contain;border-radius:8px\"></td><td style=\"padding-left:12px;color:#fff;font-size:24px;font-weight:700\">Mim Shop</td></tr></table></td></tr><tr><td style=\"padding:30px\"><h2 style=\"margin:0 0 14px;font-size:20px\">Reset your password</h2><div style=\"font-size:15px;line-height:1.65\"><p>Hi Jahid, we received a request to reset your password. This link works for 2 hours. If you did not ask for this, you can ignore this email.</p></div><p style=\"margin:26px 0\"><a href=\"http://localhost/e-commerce/reset-password.php?token=927ee9c716579030f8d1327a6496ab37904c610a94e23ce9\" style=\"background:#2563eb;color:#fff;text-decoration:none;padding:13px 26px;border-radius:8px;font-weight:600;display:inline-block\">Choose a new password</a></p><p style=\"font-size:12px;color:#6b7280\">If the button does not work, copy this link into your browser:<br><span style=\"word-break:break-all\">http://localhost/e-commerce/reset-password.php?token=927ee9c716579030f8d1327a6496ab37904c610a94e23ce9</span></p></td></tr><tr><td style=\"padding:16px 30px;background:#eff6ff;font-size:12px;color:#6b7280\">&copy; 2026 Mim Shop. This is an automated message.</td></tr></table></td></tr></table></body></html>', 'failed', 'Could not instantiate mail function.', '2026-12-19 20:25:55'),
(2, 'mdjhk19@gmail.com', 'Reset your password', '<!doctype html><html><body style=\"margin:0;background:#fff;font-family:Segoe UI,Arial,sans-serif;color:#252525\"><table width=\"100%\" cellpadding=\"0\" cellspacing=\"0\"><tr><td align=\"center\" style=\"padding:28px 12px\"><table width=\"580\" cellpadding=\"0\" cellspacing=\"0\" style=\"max-width:580px;background:#fff;border:1px solid #dbeafe;border-radius:14px;overflow:hidden\"><tr><td style=\"background:#071c3e;padding:22px 30px\"><table cellpadding=\"0\" cellspacing=\"0\"><tr><td style=\"width:72px\"><img src=\"http://localhost/e-commerce/uploads/mimshop-logo.png\" alt=\"Mim Shop\" style=\"display:block;width:72px;height:72px;object-fit:contain;border-radius:8px\"></td><td style=\"padding-left:12px;color:#fff;font-size:24px;font-weight:700\">Mim Shop</td></tr></table></td></tr><tr><td style=\"padding:30px\"><h2 style=\"margin:0 0 14px;font-size:20px\">Reset your password</h2><div style=\"font-size:15px;line-height:1.65\"><p>Hi Jahid, we received a request to reset your password. This link works for 2 hours. If you did not ask for this, you can ignore this email.</p></div><p style=\"margin:26px 0\"><a href=\"http://localhost/e-commerce/reset-password.php?token=cd97ccf536522e377bbfeddc1be75de1032c24060b516858\" style=\"background:#2563eb;color:#fff;text-decoration:none;padding:13px 26px;border-radius:8px;font-weight:600;display:inline-block\">Choose a new password</a></p><p style=\"font-size:12px;color:#6b7280\">If the button does not work, copy this link into your browser:<br><span style=\"word-break:break-all\">http://localhost/e-commerce/reset-password.php?token=cd97ccf536522e377bbfeddc1be75de1032c24060b516858</span></p></td></tr><tr><td style=\"padding:16px 30px;background:#eff6ff;font-size:12px;color:#6b7280\">&copy; 2026 Mim Shop. This is an automated message.</td></tr></table></td></tr></table></body></html>', 'sent', '', '2026-12-19 21:00:08');

-- --------------------------------------------------------

--
-- Table structure for table `login_attempts`
--

CREATE TABLE `login_attempts` (
  `id` int(10) UNSIGNED NOT NULL,
  `ip` varchar(45) NOT NULL,
  `ident` varchar(190) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `login_attempts`
--

INSERT INTO `login_attempts` (`id`, `ip`, `ident`, `created_at`) VALUES
(14, '::1', 'admin@drynutri.com', '2026-12-19 20:41:47'),
(16, '::1', 'artsbd.com@gmail.com', '2026-12-19 20:44:14'),
(17, '::1', 'artsbd.com@gmail.com', '2026-12-19 20:45:25'),
(18, '::1', 'artsbd.com@gmail.com', '2026-12-19 20:45:33'),
(19, '::1', 'artsbd.com@gmail.com', '2026-12-19 20:46:04'),
(20, '::1', 'artsbd.com@gmail.com', '2026-12-19 20:46:15'),
(21, '::1', 'artsbd.com@gmail.com', '2026-12-19 20:54:39'),
(22, '::1', 'artsbd.com@gmail.com', '2026-12-19 20:59:56'),
(23, '::1', 'fp:mdjhk19@gmail.com', '2026-12-19 21:00:01');

-- --------------------------------------------------------

--
-- Table structure for table `newsletter`
--

CREATE TABLE `newsletter` (
  `id` int(10) UNSIGNED NOT NULL,
  `email` varchar(190) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `newsletter`
--

INSERT INTO `newsletter` (`id`, `email`, `created_at`) VALUES
(1, 'newsfan@demo.test', '2026-12-15 18:12:32'),
(2, 'shopper@demo.test', '2026-12-15 18:12:32');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(10) UNSIGNED NOT NULL,
  `order_no` varchar(20) NOT NULL,
  `customer_id` int(10) UNSIGNED DEFAULT NULL,
  `name` varchar(120) NOT NULL,
  `email` varchar(190) NOT NULL,
  `phone` varchar(30) NOT NULL,
  `address` text NOT NULL,
  `city` varchar(80) DEFAULT NULL,
  `zone` enum('inside','outside') NOT NULL DEFAULT 'inside',
  `subtotal` decimal(12,2) NOT NULL,
  `shipping` decimal(12,2) NOT NULL DEFAULT 0.00,
  `discount` decimal(12,2) NOT NULL DEFAULT 0.00,
  `total` decimal(12,2) NOT NULL,
  `coupon_code` varchar(40) DEFAULT NULL,
  `payment_method` varchar(20) NOT NULL DEFAULT 'cod',
  `payment_status` enum('unpaid','paid','refunded') NOT NULL DEFAULT 'unpaid',
  `payment_ref` varchar(80) DEFAULT NULL,
  `status` enum('pending','processing','shipped','completed','cancelled') NOT NULL DEFAULT 'pending',
  `notes` text DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `order_no`, `customer_id`, `name`, `email`, `phone`, `address`, `city`, `zone`, `subtotal`, `shipping`, `discount`, `total`, `coupon_code`, `payment_method`, `payment_status`, `payment_ref`, `status`, `notes`, `created_at`) VALUES
(1, 'MS261215DF402', 10, 'Imran Khan', 'customer4@demo.test', '01812345678', 'House 12, Road 5, Dhanmondi', 'Dhaka', 'inside', 3990.00, 60.00, 0.00, 4050.00, NULL, 'bkash', 'paid', NULL, 'completed', NULL, '2026-10-27 12:31:18'),
(2, 'MS261215C0532', 12, 'Tanvir Ahmed', 'customer6@demo.test', '01812345678', 'House 12, Road 5, Dhanmondi', 'Dhaka', 'inside', 6160.00, 60.00, 0.00, 6220.00, NULL, 'bkash', 'paid', NULL, 'completed', NULL, '2026-11-25 08:30:19'),
(3, 'MS261215E1F85', 9, 'Farhana Akter', 'customer3@demo.test', '01812345678', 'House 12, Road 5, Dhanmondi', 'Dhaka', 'inside', 51270.00, 60.00, 0.00, 51330.00, NULL, 'cod', 'paid', NULL, 'completed', NULL, '2026-12-01 21:12:30'),
(4, 'MS2612153A8CD', 7, 'Ayesha Siddika', 'customer1@demo.test', '01812345678', 'House 12, Road 5, Dhanmondi', 'Dhaka', 'inside', 3570.00, 60.00, 0.00, 3630.00, NULL, 'cod', 'paid', NULL, 'completed', NULL, '2026-10-18 01:43:59'),
(5, 'MS261215FCF91', 11, 'Sumaiya Islam', 'customer5@demo.test', '01812345678', 'House 12, Road 5, Dhanmondi', 'Rajshahi', 'outside', 2390.00, 120.00, 0.00, 2510.00, NULL, 'nagad', 'paid', NULL, 'completed', NULL, '2026-11-23 21:05:41'),
(6, 'MS2612152EDF6', 7, 'Ayesha Siddika', 'customer1@demo.test', '01812345678', 'House 12, Road 5, Dhanmondi', 'Dhaka', 'inside', 490.00, 60.00, 0.00, 550.00, NULL, 'cod', 'unpaid', NULL, 'processing', NULL, '2026-12-14 16:16:41'),
(7, 'MS261215ED4FC', 8, 'Mahmudul Hasan', 'customer2@demo.test', '01812345678', 'House 12, Road 5, Dhanmondi', 'Dhaka', 'inside', 7360.00, 60.00, 0.00, 7420.00, NULL, 'cod', 'paid', NULL, 'completed', NULL, '2026-11-26 12:27:19'),
(8, 'MS261215F5243', 10, 'Imran Khan', 'customer4@demo.test', '01812345678', 'House 12, Road 5, Dhanmondi', 'Dhaka', 'inside', 6080.00, 60.00, 0.00, 6140.00, NULL, 'nagad', 'paid', NULL, 'completed', NULL, '2026-10-19 02:33:50'),
(9, 'MS2612153D222', 7, 'Ayesha Siddika', 'customer1@demo.test', '01812345678', 'House 12, Road 5, Dhanmondi', 'Dhaka', 'inside', 20550.00, 60.00, 0.00, 20610.00, NULL, 'cod', 'paid', NULL, 'completed', NULL, '2026-11-13 16:11:48'),
(10, 'MS2612151706D', 7, 'Ayesha Siddika', 'customer1@demo.test', '01812345678', 'House 12, Road 5, Dhanmondi', 'Dhaka', 'inside', 490.00, 60.00, 0.00, 550.00, NULL, 'cod', 'unpaid', NULL, 'shipped', NULL, '2026-12-07 03:56:42'),
(11, 'MS26121511553', 12, 'Tanvir Ahmed', 'customer6@demo.test', '01812345678', 'House 12, Road 5, Dhanmondi', 'Dhaka', 'inside', 6380.00, 60.00, 0.00, 6440.00, NULL, 'bkash', 'paid', NULL, 'completed', NULL, '2026-12-07 19:59:12'),
(12, 'MS261215D1096', 9, 'Farhana Akter', 'customer3@demo.test', '01812345678', 'House 12, Road 5, Dhanmondi', 'Dhaka', 'inside', 10450.00, 60.00, 0.00, 10510.00, NULL, 'cod', 'paid', NULL, 'completed', NULL, '2026-11-15 02:28:52'),
(13, 'MS2612152F96E', 9, 'Farhana Akter', 'customer3@demo.test', '01812345678', 'House 12, Road 5, Dhanmondi', 'Rajshahi', 'outside', 1180.00, 120.00, 0.00, 1300.00, NULL, 'cod', 'unpaid', NULL, 'cancelled', NULL, '2026-10-21 20:59:19'),
(14, 'MS261215A0910', 9, 'Farhana Akter', 'customer3@demo.test', '01812345678', 'House 12, Road 5, Dhanmondi', 'Dhaka', 'inside', 6490.00, 60.00, 0.00, 6550.00, NULL, 'nagad', 'paid', NULL, 'completed', NULL, '2026-12-03 22:10:29'),
(15, 'MS261215A7836', 11, 'Sumaiya Islam', 'customer5@demo.test', '01812345678', 'House 12, Road 5, Dhanmondi', 'Dhaka', 'inside', 5160.00, 60.00, 0.00, 5220.00, NULL, 'bkash', 'paid', NULL, 'completed', NULL, '2026-10-27 17:28:24'),
(16, 'MS26121541308', 9, 'Farhana Akter', 'customer3@demo.test', '01812345678', 'House 12, Road 5, Dhanmondi', 'Rajshahi', 'outside', 51990.00, 120.00, 0.00, 52110.00, NULL, 'cod', 'paid', NULL, 'completed', NULL, '2026-11-15 17:36:22'),
(17, 'MS2612150CF60', 11, 'Sumaiya Islam', 'customer5@demo.test', '01812345678', 'House 12, Road 5, Dhanmondi', 'Dhaka', 'inside', 53270.00, 60.00, 0.00, 53330.00, NULL, 'nagad', 'paid', NULL, 'completed', NULL, '2026-11-26 09:39:22'),
(18, 'MS2612150CED8', 9, 'Farhana Akter', 'customer3@demo.test', '01812345678', 'House 12, Road 5, Dhanmondi', 'Dhaka', 'inside', 231970.00, 60.00, 0.00, 232030.00, NULL, 'bkash', 'paid', NULL, 'completed', NULL, '2026-11-08 13:32:51'),
(19, 'MS261215AABB3', 10, 'Imran Khan', 'customer4@demo.test', '01812345678', 'House 12, Road 5, Dhanmondi', 'Rajshahi', 'outside', 59860.00, 120.00, 0.00, 59980.00, NULL, 'cod', 'paid', NULL, 'completed', NULL, '2026-11-16 23:23:51'),
(20, 'MS26121546B46', 8, 'Mahmudul Hasan', 'customer2@demo.test', '01812345678', 'House 12, Road 5, Dhanmondi', 'Rajshahi', 'outside', 980.00, 120.00, 0.00, 1100.00, NULL, 'cod', 'paid', NULL, 'completed', NULL, '2026-11-18 11:33:20'),
(21, 'MS261215C17F4', 7, 'Ayesha Siddika', 'customer1@demo.test', '01812345678', 'House 12, Road 5, Dhanmondi', 'Dhaka', 'inside', 12980.00, 60.00, 0.00, 13040.00, NULL, 'nagad', 'paid', NULL, 'completed', NULL, '2026-12-03 12:10:00'),
(22, 'MS261215AE759', 8, 'Mahmudul Hasan', 'customer2@demo.test', '01812345678', 'House 12, Road 5, Dhanmondi', 'Dhaka', 'inside', 990.00, 60.00, 0.00, 1050.00, NULL, 'bkash', 'paid', NULL, 'completed', NULL, '2026-11-26 09:11:29'),
(23, 'MS261215C138E', 8, 'Mahmudul Hasan', 'customer2@demo.test', '01812345678', 'House 12, Road 5, Dhanmondi', 'Rajshahi', 'outside', 2670.00, 120.00, 0.00, 2790.00, NULL, 'cod', 'unpaid', NULL, 'cancelled', NULL, '2026-11-23 16:28:36'),
(24, 'MS261215E4E44', 11, 'Sumaiya Islam', 'customer5@demo.test', '01812345678', 'House 12, Road 5, Dhanmondi', 'Dhaka', 'inside', 18970.00, 60.00, 0.00, 19030.00, NULL, 'cod', 'paid', NULL, 'completed', NULL, '2026-11-08 02:13:55'),
(25, 'MS26121589CC0', 10, 'Imran Khan', 'customer4@demo.test', '01812345678', 'House 12, Road 5, Dhanmondi', 'Dhaka', 'inside', 8370.00, 60.00, 0.00, 8430.00, NULL, 'bkash', 'paid', NULL, 'completed', NULL, '2026-10-23 17:05:00'),
(26, 'MS261215D0240', 10, 'Imran Khan', 'customer4@demo.test', '01812345678', 'House 12, Road 5, Dhanmondi', 'Dhaka', 'inside', 6970.00, 60.00, 0.00, 7030.00, NULL, 'nagad', 'paid', NULL, 'completed', NULL, '2026-10-21 11:38:03'),
(27, 'MS261215775FC', 7, 'Ayesha Siddika', 'customer1@demo.test', '01812345678', 'House 12, Road 5, Dhanmondi', 'Dhaka', 'inside', 5380.00, 60.00, 0.00, 5440.00, NULL, 'cod', 'unpaid', NULL, 'shipped', NULL, '2026-12-06 12:12:04'),
(28, 'MS2612156AB26', 8, 'Mahmudul Hasan', 'customer2@demo.test', '01812345678', 'House 12, Road 5, Dhanmondi', 'Dhaka', 'inside', 3980.00, 60.00, 0.00, 4040.00, NULL, 'nagad', 'unpaid', NULL, 'cancelled', NULL, '2026-11-21 05:52:34'),
(29, 'MS261215C0C63', 8, 'Mahmudul Hasan', 'customer2@demo.test', '01812345678', 'House 12, Road 5, Dhanmondi', 'Dhaka', 'inside', 8170.00, 60.00, 0.00, 8230.00, NULL, 'nagad', 'paid', NULL, 'completed', NULL, '2026-11-20 21:40:48'),
(30, 'MS261215FBDBE', 7, 'Ayesha Siddika', 'customer1@demo.test', '01812345678', 'House 12, Road 5, Dhanmondi', 'Dhaka', 'inside', 5280.00, 60.00, 0.00, 5340.00, NULL, 'cod', 'paid', NULL, 'completed', NULL, '2026-11-03 05:56:20'),
(31, 'MS26121506489', 12, 'Tanvir Ahmed', 'customer6@demo.test', '01812345678', 'House 12, Road 5, Dhanmondi', 'Dhaka', 'inside', 10560.00, 60.00, 0.00, 10620.00, NULL, 'cod', 'paid', NULL, 'completed', NULL, '2026-11-17 20:29:40'),
(32, 'MS2612157C8CA', 8, 'Mahmudul Hasan', 'customer2@demo.test', '01812345678', 'House 12, Road 5, Dhanmondi', 'Dhaka', 'inside', 2390.00, 60.00, 0.00, 2450.00, NULL, 'cod', 'unpaid', NULL, 'shipped', NULL, '2026-12-08 13:44:27'),
(33, 'MS261215A4F06', 11, 'Sumaiya Islam', 'customer5@demo.test', '01812345678', 'House 12, Road 5, Dhanmondi', 'Dhaka', 'inside', 114990.00, 60.00, 0.00, 115050.00, NULL, 'cod', 'paid', NULL, 'completed', NULL, '2026-10-19 08:12:36'),
(34, 'MS261215489F0', 11, 'Sumaiya Islam', 'customer5@demo.test', '01812345678', 'House 12, Road 5, Dhanmondi', 'Dhaka', 'inside', 5260.00, 60.00, 0.00, 5320.00, NULL, 'cod', 'paid', NULL, 'completed', NULL, '2026-12-04 01:12:09'),
(35, 'MS2612151AF8F', 7, 'Ayesha Siddika', 'customer1@demo.test', '01812345678', 'House 12, Road 5, Dhanmondi', 'Rajshahi', 'outside', 7950.00, 120.00, 0.00, 8070.00, NULL, 'nagad', 'paid', NULL, 'completed', NULL, '2026-11-07 14:37:01'),
(36, 'MS261215116D1', 11, 'Sumaiya Islam', 'customer5@demo.test', '01812345678', 'House 12, Road 5, Dhanmondi', 'Rajshahi', 'outside', 11860.00, 120.00, 0.00, 11980.00, NULL, 'bkash', 'paid', NULL, 'completed', NULL, '2026-10-27 07:05:44'),
(37, 'MS261215FFD38', 10, 'Imran Khan', 'customer4@demo.test', '01812345678', 'House 12, Road 5, Dhanmondi', 'Dhaka', 'inside', 33250.00, 60.00, 0.00, 33310.00, NULL, 'nagad', 'unpaid', NULL, 'processing', NULL, '2026-12-13 21:02:04'),
(38, 'MS26121561FE4', 8, 'Mahmudul Hasan', 'customer2@demo.test', '01812345678', 'House 12, Road 5, Dhanmondi', 'Rajshahi', 'outside', 15170.00, 120.00, 0.00, 15290.00, NULL, 'cod', 'paid', NULL, 'completed', NULL, '2026-11-17 05:11:14'),
(39, 'MS261215D9EA8', 10, 'Imran Khan', 'customer4@demo.test', '01812345678', 'House 12, Road 5, Dhanmondi', 'Dhaka', 'inside', 2980.00, 60.00, 0.00, 3040.00, NULL, 'cod', 'paid', NULL, 'completed', NULL, '2026-11-21 05:48:33'),
(40, 'MS261215D3C6A', 12, 'Tanvir Ahmed', 'customer6@demo.test', '01812345678', 'House 12, Road 5, Dhanmondi', 'Dhaka', 'inside', 4470.00, 60.00, 0.00, 4530.00, NULL, 'cod', 'paid', NULL, 'completed', NULL, '2026-10-22 21:17:22'),
(41, 'MS26121599582', 10, 'Imran Khan', 'customer4@demo.test', '01812345678', 'House 12, Road 5, Dhanmondi', 'Dhaka', 'inside', 1490.00, 60.00, 0.00, 1550.00, NULL, 'cod', 'paid', NULL, 'completed', NULL, '2026-10-23 21:05:27'),
(42, 'MS2612158884E', 8, 'Mahmudul Hasan', 'customer2@demo.test', '01812345678', 'House 12, Road 5, Dhanmondi', 'Dhaka', 'inside', 12990.00, 60.00, 0.00, 13050.00, NULL, 'cod', 'paid', NULL, 'completed', NULL, '2026-11-02 22:33:35'),
(43, 'MS2612150D459', 7, 'Ayesha Siddika', 'customer1@demo.test', '01812345678', 'House 12, Road 5, Dhanmondi', 'Rajshahi', 'outside', 1490.00, 120.00, 0.00, 1610.00, NULL, 'cod', 'paid', NULL, 'completed', NULL, '2026-11-05 15:07:05'),
(44, 'MS26121502DAD', 12, 'Tanvir Ahmed', 'customer6@demo.test', '01812345678', 'House 12, Road 5, Dhanmondi', 'Dhaka', 'inside', 980.00, 60.00, 0.00, 1040.00, NULL, 'nagad', 'unpaid', NULL, 'processing', NULL, '2026-12-08 08:39:10'),
(45, 'MS261215D4357', 7, 'Ayesha Siddika', 'customer1@demo.test', '01812345678', 'House 12, Road 5, Dhanmondi', 'Dhaka', 'inside', 2980.00, 60.00, 0.00, 3040.00, NULL, 'bkash', 'paid', NULL, 'completed', NULL, '2026-11-30 07:51:38'),
(46, 'MS2612157802F', 10, 'Imran Khan', 'customer4@demo.test', '01812345678', 'House 12, Road 5, Dhanmondi', 'Rajshahi', 'outside', 15150.00, 120.00, 0.00, 15270.00, NULL, 'cod', 'paid', NULL, 'completed', NULL, '2026-11-28 22:58:08'),
(47, 'MS2612159BFC8', 12, 'Tanvir Ahmed', 'customer6@demo.test', '01812345678', 'House 12, Road 5, Dhanmondi', 'Dhaka', 'inside', 8160.00, 60.00, 0.00, 8220.00, NULL, 'cod', 'unpaid', NULL, 'shipped', NULL, '2026-12-09 01:59:09'),
(48, 'MS2612153C59D', 12, 'Tanvir Ahmed', 'customer6@demo.test', '01812345678', 'House 12, Road 5, Dhanmondi', 'Dhaka', 'inside', 12550.00, 60.00, 0.00, 12610.00, NULL, 'nagad', 'paid', NULL, 'completed', NULL, '2026-12-04 22:46:37'),
(49, 'MS2612151A860', 7, 'Ayesha Siddika', 'customer1@demo.test', '01812345678', 'House 12, Road 5, Dhanmondi', 'Rajshahi', 'outside', 7550.00, 120.00, 0.00, 7670.00, NULL, 'bkash', 'unpaid', NULL, 'shipped', NULL, '2026-12-09 20:30:34'),
(50, 'MS2612153FDB4', 11, 'Sumaiya Islam', 'customer5@demo.test', '01812345678', 'House 12, Road 5, Dhanmondi', 'Dhaka', 'inside', 21350.00, 60.00, 0.00, 21410.00, NULL, 'nagad', 'paid', NULL, 'completed', NULL, '2026-11-19 01:58:13'),
(51, 'MS2612152151C', 8, 'Mahmudul Hasan', 'customer2@demo.test', '01812345678', 'House 12, Road 5, Dhanmondi', 'Rajshahi', 'outside', 4260.00, 120.00, 0.00, 4380.00, NULL, 'cod', 'paid', NULL, 'completed', NULL, '2026-12-10 08:11:54'),
(52, 'MS2612152325C', 11, 'Sumaiya Islam', 'customer5@demo.test', '01812345678', 'House 12, Road 5, Dhanmondi', 'Dhaka', 'inside', 4870.00, 60.00, 0.00, 4930.00, NULL, 'cod', 'paid', NULL, 'completed', NULL, '2026-11-20 09:30:01'),
(53, 'MS261215215A8', 10, 'Imran Khan', 'customer4@demo.test', '01812345678', 'House 12, Road 5, Dhanmondi', 'Rajshahi', 'outside', 4170.00, 120.00, 0.00, 4290.00, NULL, 'cod', 'paid', NULL, 'completed', NULL, '2026-10-31 17:40:16'),
(54, 'MS261215B5AC1', 12, 'Tanvir Ahmed', 'customer6@demo.test', '01812345678', 'House 12, Road 5, Dhanmondi', 'Dhaka', 'inside', 6060.00, 60.00, 0.00, 6120.00, NULL, 'bkash', 'paid', NULL, 'completed', NULL, '2026-11-09 07:01:25'),
(55, 'MS261215F9B05', 7, 'Ayesha Siddika', 'customer1@demo.test', '01812345678', 'House 12, Road 5, Dhanmondi', 'Dhaka', 'inside', 232950.00, 60.00, 0.00, 233010.00, NULL, 'cod', 'paid', NULL, 'completed', NULL, '2026-11-21 03:29:29'),
(56, 'MS261215495F8', 7, 'Ayesha Siddika', 'customer1@demo.test', '01812345678', 'House 12, Road 5, Dhanmondi', 'Dhaka', 'inside', 52560.00, 60.00, 0.00, 52620.00, NULL, 'cod', 'paid', NULL, 'completed', NULL, '2026-10-30 22:20:37'),
(57, 'MS2612156BB3E', 9, 'Farhana Akter', 'customer3@demo.test', '01812345678', 'House 12, Road 5, Dhanmondi', 'Rajshahi', 'outside', 3070.00, 120.00, 0.00, 3190.00, NULL, 'cod', 'paid', NULL, 'completed', NULL, '2026-11-13 20:16:11'),
(58, 'MS261215041FD', 12, 'Tanvir Ahmed', 'customer6@demo.test', '01812345678', 'House 12, Road 5, Dhanmondi', 'Dhaka', 'inside', 7350.00, 60.00, 0.00, 7410.00, NULL, 'cod', 'paid', NULL, 'completed', NULL, '2026-10-18 22:12:47'),
(59, 'MS2612150B842', 7, 'Ayesha Siddika', 'customer1@demo.test', '01812345678', 'House 12, Road 5, Dhanmondi', 'Dhaka', 'inside', 15760.00, 60.00, 0.00, 15820.00, NULL, 'nagad', 'unpaid', NULL, 'processing', NULL, '2026-12-11 08:08:57'),
(60, 'MS261215B599B', 10, 'Imran Khan', 'customer4@demo.test', '01812345678', 'House 12, Road 5, Dhanmondi', 'Dhaka', 'inside', 9980.00, 60.00, 0.00, 10040.00, NULL, 'bkash', 'paid', NULL, 'completed', NULL, '2026-11-25 22:14:02'),
(61, 'MS261215DCF25', 10, 'Imran Khan', 'customer4@demo.test', '01812345678', 'House 12, Road 5, Dhanmondi', 'Dhaka', 'inside', 5990.00, 60.00, 0.00, 6050.00, NULL, 'nagad', 'paid', NULL, 'completed', NULL, '2026-11-23 17:29:50'),
(62, 'MS261215636FA', 8, 'Mahmudul Hasan', 'customer2@demo.test', '01812345678', 'House 12, Road 5, Dhanmondi', 'Dhaka', 'inside', 5570.00, 60.00, 0.00, 5630.00, NULL, 'bkash', 'unpaid', NULL, 'shipped', NULL, '2026-12-07 14:27:11'),
(63, 'MS261215564D8', 12, 'Tanvir Ahmed', 'customer6@demo.test', '01812345678', 'House 12, Road 5, Dhanmondi', 'Dhaka', 'inside', 5660.00, 60.00, 0.00, 5720.00, NULL, 'cod', 'paid', NULL, 'completed', NULL, '2026-10-18 06:27:39'),
(64, 'MS2612157FABF', 10, 'Imran Khan', 'customer4@demo.test', '01812345678', 'House 12, Road 5, Dhanmondi', 'Dhaka', 'inside', 6770.00, 60.00, 0.00, 6830.00, NULL, 'cod', 'paid', NULL, 'completed', NULL, '2026-12-02 15:16:09'),
(65, 'MS261215D7AD1', 8, 'Mahmudul Hasan', 'customer2@demo.test', '01812345678', 'House 12, Road 5, Dhanmondi', 'Dhaka', 'inside', 7070.00, 60.00, 0.00, 7130.00, NULL, 'cod', 'paid', NULL, 'completed', NULL, '2026-11-26 09:01:30'),
(66, 'MS26121507E31', 8, 'Mahmudul Hasan', 'customer2@demo.test', '01812345678', 'House 12, Road 5, Dhanmondi', 'Rajshahi', 'outside', 8650.00, 120.00, 0.00, 8770.00, NULL, 'nagad', 'paid', NULL, 'completed', NULL, '2026-11-05 04:47:35'),
(67, 'MS2612155DFE5', 11, 'Sumaiya Islam', 'customer5@demo.test', '01812345678', 'House 12, Road 5, Dhanmondi', 'Rajshahi', 'outside', 7960.00, 120.00, 0.00, 8080.00, NULL, 'nagad', 'paid', NULL, 'completed', NULL, '2026-11-22 23:35:05'),
(68, 'MS26121555A06', 12, 'Tanvir Ahmed', 'customer6@demo.test', '01812345678', 'House 12, Road 5, Dhanmondi', 'Dhaka', 'inside', 147050.00, 60.00, 0.00, 147110.00, NULL, 'cod', 'paid', NULL, 'completed', NULL, '2026-10-25 06:36:06'),
(69, 'MS261215675D1', 11, 'Sumaiya Islam', 'customer5@demo.test', '01812345678', 'House 12, Road 5, Dhanmondi', 'Dhaka', 'inside', 4680.00, 60.00, 0.00, 4740.00, NULL, 'cod', 'paid', NULL, 'completed', NULL, '2026-11-02 07:31:14'),
(70, 'MS261215B2926', 10, 'Imran Khan', 'customer4@demo.test', '01812345678', 'House 12, Road 5, Dhanmondi', 'Dhaka', 'inside', 13250.00, 60.00, 0.00, 13310.00, NULL, 'bkash', 'paid', NULL, 'completed', NULL, '2026-10-28 16:54:59'),
(71, 'MS2612153BA28', 7, 'Ayesha Siddika', 'customer1@demo.test', '01812345678', 'House 12, Road 5, Dhanmondi', 'Dhaka', 'inside', 1790.00, 60.00, 0.00, 1850.00, NULL, 'nagad', 'paid', NULL, 'completed', NULL, '2026-10-23 14:57:05'),
(72, 'MS261215D9018', 7, 'Ayesha Siddika', 'customer1@demo.test', '01812345678', 'House 12, Road 5, Dhanmondi', 'Dhaka', 'inside', 10140.00, 60.00, 0.00, 10200.00, NULL, 'cod', 'paid', NULL, 'completed', NULL, '2026-11-10 02:30:39'),
(73, 'MS261215BB1B9', 11, 'Sumaiya Islam', 'customer5@demo.test', '01812345678', 'House 12, Road 5, Dhanmondi', 'Dhaka', 'inside', 10850.00, 60.00, 0.00, 10910.00, NULL, 'nagad', 'paid', NULL, 'completed', NULL, '2026-12-01 08:37:50'),
(74, 'MS2612159FF6C', 12, 'Tanvir Ahmed', 'customer6@demo.test', '01812345678', 'House 12, Road 5, Dhanmondi', 'Dhaka', 'inside', 144760.00, 60.00, 0.00, 144820.00, NULL, 'nagad', 'paid', NULL, 'completed', NULL, '2026-11-18 00:40:55'),
(75, 'MS261215254CF', 12, 'Tanvir Ahmed', 'customer6@demo.test', '01812345678', 'House 12, Road 5, Dhanmondi', 'Dhaka', 'inside', 32750.00, 60.00, 0.00, 32810.00, NULL, 'cod', 'unpaid', NULL, 'shipped', NULL, '2026-12-06 06:36:03'),
(76, 'MS261215F6A7F', 10, 'Imran Khan', 'customer4@demo.test', '01812345678', 'House 12, Road 5, Dhanmondi', 'Rajshahi', 'outside', 1490.00, 120.00, 0.00, 1610.00, NULL, 'cod', 'unpaid', NULL, 'processing', NULL, '2026-12-08 04:20:08'),
(77, 'MS261215FB382', 11, 'Sumaiya Islam', 'customer5@demo.test', '01812345678', 'House 12, Road 5, Dhanmondi', 'Rajshahi', 'outside', 1290.00, 120.00, 0.00, 1410.00, NULL, 'cod', 'unpaid', NULL, 'cancelled', NULL, '2026-11-09 15:10:06'),
(78, 'MS2612151C27E', 10, 'Imran Khan', 'customer4@demo.test', '01812345678', 'House 12, Road 5, Dhanmondi', 'Rajshahi', 'outside', 109160.00, 120.00, 0.00, 109280.00, NULL, 'bkash', 'paid', NULL, 'completed', NULL, '2026-10-30 16:09:59'),
(79, 'MS26121506707', 11, 'Sumaiya Islam', 'customer5@demo.test', '01812345678', 'House 12, Road 5, Dhanmondi', 'Dhaka', 'inside', 3780.00, 60.00, 0.00, 3840.00, NULL, 'cod', 'paid', NULL, 'completed', NULL, '2026-11-23 15:42:21'),
(80, 'MS26121559A2B', 7, 'Ayesha Siddika', 'customer1@demo.test', '01812345678', 'House 12, Road 5, Dhanmondi', 'Rajshahi', 'outside', 23950.00, 120.00, 0.00, 24070.00, NULL, 'bkash', 'paid', NULL, 'completed', NULL, '2026-11-14 02:06:35'),
(81, 'MS26121596447', 9, 'Farhana Akter', 'customer3@demo.test', '01812345678', 'House 12, Road 5, Dhanmondi', 'Rajshahi', 'outside', 4070.00, 120.00, 0.00, 4190.00, NULL, 'cod', 'paid', NULL, 'completed', NULL, '2026-10-26 11:48:43'),
(82, 'MS261215EB0AE', 9, 'Farhana Akter', 'customer3@demo.test', '01812345678', 'House 12, Road 5, Dhanmondi', 'Dhaka', 'inside', 1990.00, 60.00, 0.00, 2050.00, NULL, 'cod', 'paid', NULL, 'completed', NULL, '2026-11-10 02:51:20'),
(83, 'MS26121510959', 9, 'Farhana Akter', 'customer3@demo.test', '01812345678', 'House 12, Road 5, Dhanmondi', 'Dhaka', 'inside', 15750.00, 60.00, 0.00, 15810.00, NULL, 'cod', 'paid', NULL, 'completed', NULL, '2026-11-08 08:30:14'),
(84, 'MS26121544034', 7, 'Ayesha Siddika', 'customer1@demo.test', '01812345678', 'House 12, Road 5, Dhanmondi', 'Dhaka', 'inside', 9160.00, 60.00, 0.00, 9220.00, NULL, 'cod', 'paid', NULL, 'completed', NULL, '2026-10-22 20:22:08'),
(85, 'MS2612150539F', 10, 'Imran Khan', 'customer4@demo.test', '01812345678', 'House 12, Road 5, Dhanmondi', 'Dhaka', 'inside', 2490.00, 60.00, 0.00, 2550.00, NULL, 'bkash', 'paid', NULL, 'completed', NULL, '2026-11-23 05:09:43'),
(86, 'MS2612150B8F4', 9, 'Farhana Akter', 'customer3@demo.test', '01812345678', 'House 12, Road 5, Dhanmondi', 'Dhaka', 'inside', 57570.00, 60.00, 0.00, 57630.00, NULL, 'nagad', 'paid', NULL, 'completed', NULL, '2026-11-18 17:22:16'),
(87, 'MS2612156BCA5', 9, 'Farhana Akter', 'customer3@demo.test', '01812345678', 'House 12, Road 5, Dhanmondi', 'Dhaka', 'inside', 2380.00, 60.00, 0.00, 2440.00, NULL, 'cod', 'unpaid', NULL, 'processing', NULL, '2026-12-06 10:58:11'),
(88, 'MS26121519EC3', 9, 'Farhana Akter', 'customer3@demo.test', '01812345678', 'House 12, Road 5, Dhanmondi', 'Dhaka', 'inside', 1990.00, 60.00, 0.00, 2050.00, NULL, 'cod', 'paid', NULL, 'completed', NULL, '2026-12-06 06:35:30'),
(89, 'MS26121551BF3', 8, 'Mahmudul Hasan', 'customer2@demo.test', '01812345678', 'House 12, Road 5, Dhanmondi', 'Rajshahi', 'outside', 12260.00, 120.00, 0.00, 12380.00, NULL, 'cod', 'paid', NULL, 'completed', NULL, '2026-11-03 06:25:41'),
(90, 'MS261215999ED', 7, 'Ayesha Siddika', 'customer1@demo.test', '01812345678', 'House 12, Road 5, Dhanmondi', 'Dhaka', 'inside', 59970.00, 60.00, 0.00, 60030.00, NULL, 'bkash', 'paid', NULL, 'completed', NULL, '2026-10-29 00:40:10');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` int(10) UNSIGNED NOT NULL,
  `order_id` int(10) UNSIGNED NOT NULL,
  `product_id` int(10) UNSIGNED DEFAULT NULL,
  `vendor_id` int(10) UNSIGNED NOT NULL,
  `name` varchar(200) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `price` decimal(12,2) NOT NULL,
  `qty` int(10) UNSIGNED NOT NULL,
  `cost` decimal(12,2) NOT NULL DEFAULT 0.00,
  `commission_rate` decimal(5,2) NOT NULL DEFAULT 0.00,
  `commission_amount` decimal(12,2) NOT NULL DEFAULT 0.00,
  `vendor_earning` decimal(12,2) NOT NULL DEFAULT 0.00,
  `status` enum('pending','confirmed','processing','shipped','delivered','cancelled','returned') NOT NULL DEFAULT 'pending',
  `courier` varchar(60) DEFAULT NULL,
  `tracking_no` varchar(80) DEFAULT NULL,
  `delivered_at` datetime DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `product_id`, `vendor_id`, `name`, `image`, `price`, `qty`, `cost`, `commission_rate`, `commission_amount`, `vendor_earning`, `status`, `courier`, `tracking_no`, `delivered_at`, `created_at`) VALUES
(1, 1, 23, 3, 'Non-stick Cookware Set (7 pcs)', NULL, 3990.00, 1, 2600.00, 10.00, 399.00, 3591.00, 'delivered', NULL, NULL, '2026-10-30 12:31:18', '2026-10-27 12:31:18'),
(2, 2, 6, 4, 'Power Bank 20000mAh', NULL, 2390.00, 1, 1600.00, 8.00, 191.20, 2198.80, 'delivered', NULL, NULL, '2026-11-28 08:30:19', '2026-11-25 08:30:19'),
(3, 2, 29, 5, 'Yoga Mat (6mm)', NULL, 990.00, 2, 500.00, 12.00, 237.60, 1742.40, 'delivered', NULL, NULL, '2026-11-28 08:30:19', '2026-11-25 08:30:19'),
(4, 2, 30, 5, 'Football (Size 5)', NULL, 1790.00, 1, 950.00, 12.00, 214.80, 1575.20, 'returned', NULL, NULL, NULL, '2026-11-25 08:30:19'),
(5, 3, 10, 1, 'Redmi Note 13 (6/128GB)', NULL, 24990.00, 2, 21000.00, 9.00, 4498.20, 45481.80, 'delivered', NULL, NULL, '2026-12-04 21:12:30', '2026-12-01 21:12:30'),
(6, 3, 5, 4, 'Gaming Mouse (High DPI)', NULL, 1290.00, 1, 700.00, 8.00, 103.20, 1186.80, 'returned', NULL, NULL, NULL, '2026-12-01 21:12:30'),
(7, 4, 14, 2, 'Cotton Panjabi (Eid Edition)', NULL, 1590.00, 1, 900.00, 12.00, 190.80, 1399.20, 'delivered', NULL, NULL, '2026-10-21 01:43:59', '2026-10-18 01:43:59'),
(8, 4, 29, 5, 'Yoga Mat (6mm)', NULL, 990.00, 2, 500.00, 12.00, 237.60, 1742.40, 'delivered', NULL, NULL, '2026-10-21 01:43:59', '2026-10-18 01:43:59'),
(9, 5, 6, 4, 'Power Bank 20000mAh', NULL, 2390.00, 1, 1600.00, 8.00, 191.20, 2198.80, 'delivered', NULL, NULL, '2026-11-26 21:05:41', '2026-11-23 21:05:41'),
(10, 6, 35, 3, 'Notebook Set (A5, 5 pcs)', NULL, 490.00, 1, 220.00, 10.00, 49.00, 441.00, 'processing', NULL, NULL, NULL, '2026-12-14 16:16:41'),
(11, 7, 5, 4, 'Gaming Mouse (High DPI)', NULL, 1290.00, 2, 700.00, 8.00, 206.40, 2373.60, 'delivered', NULL, NULL, '2026-11-29 12:27:19', '2026-11-26 12:27:19'),
(12, 7, 6, 4, 'Power Bank 20000mAh', NULL, 2390.00, 2, 1600.00, 8.00, 382.40, 4397.60, 'delivered', NULL, NULL, '2026-11-29 12:27:19', '2026-11-26 12:27:19'),
(13, 8, 38, 1, 'Blood Pressure Monitor', NULL, 2790.00, 1, 1900.00, 9.00, 251.10, 2538.90, 'delivered', NULL, NULL, '2026-10-22 02:33:50', '2026-10-19 02:33:50'),
(14, 8, 11, 2, 'Men\'s Winter Jacket', NULL, 3290.00, 1, 1700.00, 12.00, 394.80, 2895.20, 'returned', NULL, NULL, NULL, '2026-10-19 02:33:50'),
(15, 9, 11, 2, 'Men\'s Winter Jacket', NULL, 3290.00, 2, 1700.00, 12.00, 789.60, 5790.40, 'delivered', NULL, NULL, '2026-11-16 16:11:48', '2026-11-13 16:11:48'),
(16, 9, 21, 3, 'Wooden Study Chair', NULL, 6490.00, 2, 4300.00, 10.00, 1298.00, 11682.00, 'delivered', NULL, NULL, '2026-11-16 16:11:48', '2026-11-13 16:11:48'),
(17, 9, 29, 5, 'Yoga Mat (6mm)', NULL, 990.00, 1, 500.00, 12.00, 118.80, 871.20, 'delivered', NULL, NULL, '2026-11-16 16:11:48', '2026-11-13 16:11:48'),
(18, 10, 35, 3, 'Notebook Set (A5, 5 pcs)', NULL, 490.00, 1, 220.00, 10.00, 49.00, 441.00, 'shipped', NULL, NULL, NULL, '2026-12-07 03:56:42'),
(19, 11, 4, 4, 'RGB Mechanical Keyboard', NULL, 3190.00, 2, 2300.00, 8.00, 510.40, 5869.60, 'delivered', NULL, NULL, '2026-12-10 19:59:12', '2026-12-07 19:59:12'),
(20, 12, 11, 2, 'Men\'s Winter Jacket', NULL, 3290.00, 1, 1700.00, 12.00, 394.80, 2895.20, 'delivered', NULL, NULL, '2026-11-18 02:28:52', '2026-11-15 02:28:52'),
(21, 12, 36, 3, 'Kids Building Blocks (250 pcs)', NULL, 1190.00, 2, 650.00, 10.00, 238.00, 2142.00, 'returned', NULL, NULL, NULL, '2026-11-15 02:28:52'),
(22, 12, 6, 4, 'Power Bank 20000mAh', NULL, 2390.00, 2, 1600.00, 8.00, 382.40, 4397.60, 'cancelled', NULL, NULL, NULL, '2026-11-15 02:28:52'),
(23, 13, 28, 5, 'Herbal Shampoo 500ml', NULL, 590.00, 2, 280.00, 12.00, 141.60, 1038.40, 'cancelled', NULL, NULL, NULL, '2026-10-21 20:59:19'),
(24, 14, 21, 3, 'Wooden Study Chair', NULL, 6490.00, 1, 4300.00, 10.00, 649.00, 5841.00, 'delivered', NULL, NULL, '2026-12-06 22:10:29', '2026-12-03 22:10:29'),
(25, 15, 24, 3, 'Memory Foam Pillow', NULL, 1290.00, 2, 600.00, 10.00, 258.00, 2322.00, 'delivered', NULL, NULL, '2026-10-30 17:28:24', '2026-10-27 17:28:24'),
(26, 15, 5, 4, 'Gaming Mouse (High DPI)', NULL, 1290.00, 2, 700.00, 8.00, 206.40, 2373.60, 'cancelled', NULL, NULL, NULL, '2026-10-27 17:28:24'),
(27, 16, 9, 1, 'Samsung Galaxy A55 (8/256GB)', NULL, 51990.00, 1, 47000.00, 9.00, 4679.10, 47310.90, 'delivered', NULL, NULL, '2026-11-18 17:36:22', '2026-11-15 17:36:22'),
(28, 17, 9, 1, 'Samsung Galaxy A55 (8/256GB)', NULL, 51990.00, 1, 47000.00, 9.00, 4679.10, 47310.90, 'delivered', NULL, NULL, '2026-11-29 09:39:22', '2026-11-26 09:39:22'),
(29, 17, 37, 3, 'Car Phone Holder', NULL, 690.00, 1, 300.00, 10.00, 69.00, 621.00, 'returned', NULL, NULL, NULL, '2026-11-26 09:39:22'),
(30, 17, 28, 5, 'Herbal Shampoo 500ml', NULL, 590.00, 1, 280.00, 12.00, 70.80, 519.20, 'delivered', NULL, NULL, '2026-11-29 09:39:22', '2026-11-26 09:39:22'),
(31, 18, 7, 1, 'iPhone 15 (128GB)', NULL, 114990.00, 2, 101000.00, 9.00, 20698.20, 209281.80, 'delivered', NULL, NULL, '2026-11-11 13:32:51', '2026-11-08 13:32:51'),
(32, 18, 27, 5, 'Hair Dryer 2000W', NULL, 1990.00, 1, 1300.00, 12.00, 238.80, 1751.20, 'cancelled', NULL, NULL, NULL, '2026-11-08 13:32:51'),
(33, 19, 9, 1, 'Samsung Galaxy A55 (8/256GB)', NULL, 51990.00, 1, 47000.00, 9.00, 4679.10, 47310.90, 'delivered', NULL, NULL, '2026-11-19 23:23:51', '2026-11-16 23:23:51'),
(34, 19, 11, 2, 'Men\'s Winter Jacket', NULL, 3290.00, 2, 1700.00, 12.00, 789.60, 5790.40, 'delivered', NULL, NULL, '2026-11-19 23:23:51', '2026-11-16 23:23:51'),
(35, 19, 24, 3, 'Memory Foam Pillow', NULL, 1290.00, 1, 600.00, 10.00, 129.00, 1161.00, 'cancelled', NULL, NULL, NULL, '2026-11-16 23:23:51'),
(36, 20, 35, 3, 'Notebook Set (A5, 5 pcs)', NULL, 490.00, 2, 220.00, 10.00, 98.00, 882.00, 'delivered', NULL, NULL, '2026-11-21 11:33:20', '2026-11-18 11:33:20'),
(37, 21, 21, 3, 'Wooden Study Chair', NULL, 6490.00, 2, 4300.00, 10.00, 1298.00, 11682.00, 'delivered', NULL, NULL, '2026-12-06 12:10:00', '2026-12-03 12:10:00'),
(38, 22, 29, 5, 'Yoga Mat (6mm)', NULL, 990.00, 1, 500.00, 12.00, 118.80, 871.20, 'delivered', NULL, NULL, '2026-11-29 09:11:29', '2026-11-26 09:11:29'),
(39, 23, 37, 3, 'Car Phone Holder', NULL, 690.00, 1, 300.00, 10.00, 69.00, 621.00, 'cancelled', NULL, NULL, NULL, '2026-11-23 16:28:36'),
(40, 23, 29, 5, 'Yoga Mat (6mm)', NULL, 990.00, 2, 500.00, 12.00, 237.60, 1742.40, 'cancelled', NULL, NULL, NULL, '2026-11-23 16:28:36'),
(41, 24, 1, 1, 'Sony WH-CH720N Wireless Headphone', NULL, 12990.00, 1, 15500.00, 9.00, 1169.10, 11820.90, 'delivered', NULL, NULL, '2026-11-11 02:13:55', '2026-11-08 02:13:55'),
(42, 24, 12, 2, 'Women\'s Party Dress', NULL, 2990.00, 2, 1500.00, 12.00, 717.60, 5262.40, 'delivered', NULL, NULL, '2026-11-11 02:13:55', '2026-11-08 02:13:55'),
(43, 25, 4, 4, 'RGB Mechanical Keyboard', NULL, 3190.00, 2, 2300.00, 8.00, 510.40, 5869.60, 'delivered', NULL, NULL, '2026-10-26 17:05:00', '2026-10-23 17:05:00'),
(44, 25, 33, 4, 'USB-C Fast Charger 65W', NULL, 1990.00, 1, 1100.00, 8.00, 159.20, 1830.80, 'cancelled', NULL, NULL, NULL, '2026-10-23 17:05:00'),
(45, 26, 13, 2, 'Men\'s Sports Shoes', NULL, 2490.00, 2, 1500.00, 12.00, 597.60, 4382.40, 'delivered', NULL, NULL, '2026-10-24 11:38:03', '2026-10-21 11:38:03'),
(46, 26, 33, 4, 'USB-C Fast Charger 65W', NULL, 1990.00, 1, 1100.00, 8.00, 159.20, 1830.80, 'delivered', NULL, NULL, '2026-10-24 11:38:03', '2026-10-21 11:38:03'),
(47, 27, 20, 3, 'Electric Kettle 1.8L', NULL, 1890.00, 1, 1000.00, 10.00, 189.00, 1701.00, 'processing', NULL, NULL, NULL, '2026-12-06 12:12:04'),
(48, 27, 22, 3, 'Modern Floor Lamp', NULL, 3490.00, 1, 1900.00, 10.00, 349.00, 3141.00, 'shipped', NULL, NULL, NULL, '2026-12-06 12:12:04'),
(49, 28, 27, 5, 'Hair Dryer 2000W', NULL, 1990.00, 2, 1300.00, 12.00, 477.60, 3502.40, 'returned', NULL, NULL, NULL, '2026-11-21 05:52:34'),
(50, 29, 21, 3, 'Wooden Study Chair', NULL, 6490.00, 1, 4300.00, 10.00, 649.00, 5841.00, 'delivered', NULL, NULL, '2026-11-23 21:40:48', '2026-11-20 21:40:48'),
(51, 29, 37, 3, 'Car Phone Holder', NULL, 690.00, 1, 300.00, 10.00, 69.00, 621.00, 'delivered', NULL, NULL, '2026-11-23 21:40:48', '2026-11-20 21:40:48'),
(52, 29, 29, 5, 'Yoga Mat (6mm)', NULL, 990.00, 1, 500.00, 12.00, 118.80, 871.20, 'delivered', NULL, NULL, '2026-11-23 21:40:48', '2026-11-20 21:40:48'),
(53, 30, 11, 2, 'Men\'s Winter Jacket', NULL, 3290.00, 1, 1700.00, 12.00, 394.80, 2895.20, 'delivered', NULL, NULL, '2026-11-06 05:56:20', '2026-11-03 05:56:20'),
(54, 30, 27, 5, 'Hair Dryer 2000W', NULL, 1990.00, 1, 1300.00, 12.00, 238.80, 1751.20, 'delivered', NULL, NULL, '2026-11-06 05:56:20', '2026-11-03 05:56:20'),
(55, 31, 22, 3, 'Modern Floor Lamp', NULL, 3490.00, 2, 1900.00, 10.00, 698.00, 6282.00, 'delivered', NULL, NULL, '2026-11-20 20:29:40', '2026-11-17 20:29:40'),
(56, 31, 30, 5, 'Football (Size 5)', NULL, 1790.00, 2, 950.00, 12.00, 429.60, 3150.40, 'delivered', NULL, NULL, '2026-11-20 20:29:40', '2026-11-17 20:29:40'),
(57, 32, 6, 4, 'Power Bank 20000mAh', NULL, 2390.00, 1, 1600.00, 8.00, 191.20, 2198.80, 'shipped', NULL, NULL, NULL, '2026-12-08 13:44:27'),
(58, 33, 7, 1, 'iPhone 15 (128GB)', NULL, 114990.00, 1, 101000.00, 9.00, 10349.10, 104640.90, 'delivered', NULL, NULL, '2026-10-22 08:12:36', '2026-10-19 08:12:36'),
(59, 34, 24, 3, 'Memory Foam Pillow', NULL, 1290.00, 2, 600.00, 10.00, 258.00, 2322.00, 'delivered', NULL, NULL, '2026-12-07 01:12:09', '2026-12-04 01:12:09'),
(60, 34, 18, 4, 'Laptop Backpack', NULL, 1790.00, 1, 900.00, 8.00, 143.20, 1646.80, 'delivered', NULL, NULL, '2026-12-07 01:12:09', '2026-12-04 01:12:09'),
(61, 34, 26, 5, 'Vitamin C Face Serum', NULL, 890.00, 1, 450.00, 12.00, 106.80, 783.20, 'delivered', NULL, NULL, '2026-12-07 01:12:09', '2026-12-04 01:12:09'),
(62, 35, 32, 1, 'Smartphone Tripod Stand', NULL, 890.00, 2, 400.00, 9.00, 160.20, 1619.80, 'delivered', NULL, NULL, '2026-11-10 14:37:01', '2026-11-07 14:37:01'),
(63, 35, 34, 4, 'Bluetooth Speaker (Waterproof)', NULL, 4990.00, 1, 3500.00, 8.00, 399.20, 4590.80, 'delivered', NULL, NULL, '2026-11-10 14:37:01', '2026-11-07 14:37:01'),
(64, 35, 28, 5, 'Herbal Shampoo 500ml', NULL, 590.00, 2, 280.00, 12.00, 141.60, 1038.40, 'cancelled', NULL, NULL, NULL, '2026-11-07 14:37:01'),
(65, 36, 16, 2, 'Adidas Training T-Shirt', NULL, 1490.00, 1, 800.00, 12.00, 178.80, 1311.20, 'delivered', NULL, NULL, '2026-10-30 07:05:44', '2026-10-27 07:05:44'),
(66, 36, 23, 3, 'Non-stick Cookware Set (7 pcs)', NULL, 3990.00, 2, 2600.00, 10.00, 798.00, 7182.00, 'delivered', NULL, NULL, '2026-10-30 07:05:44', '2026-10-27 07:05:44'),
(67, 36, 6, 4, 'Power Bank 20000mAh', NULL, 2390.00, 1, 1600.00, 8.00, 191.20, 2198.80, 'delivered', NULL, NULL, '2026-10-30 07:05:44', '2026-10-27 07:05:44'),
(68, 37, 1, 1, 'Sony WH-CH720N Wireless Headphone', NULL, 12990.00, 2, 15500.00, 9.00, 2338.20, 23641.80, 'confirmed', NULL, NULL, NULL, '2026-12-13 21:02:04'),
(69, 37, 11, 2, 'Men\'s Winter Jacket', NULL, 3290.00, 1, 1700.00, 12.00, 394.80, 2895.20, 'pending', NULL, NULL, NULL, '2026-12-13 21:02:04'),
(70, 37, 27, 5, 'Hair Dryer 2000W', NULL, 1990.00, 2, 1300.00, 12.00, 477.60, 3502.40, 'pending', NULL, NULL, NULL, '2026-12-13 21:02:04'),
(71, 38, 21, 3, 'Wooden Study Chair', NULL, 6490.00, 2, 4300.00, 10.00, 1298.00, 11682.00, 'delivered', NULL, NULL, '2026-11-20 05:11:14', '2026-11-17 05:11:14'),
(72, 38, 17, 4, 'Casio Analog Watch', NULL, 2190.00, 1, 1300.00, 8.00, 175.20, 2014.80, 'delivered', NULL, NULL, '2026-11-20 05:11:14', '2026-11-17 05:11:14'),
(73, 39, 16, 2, 'Adidas Training T-Shirt', NULL, 1490.00, 2, 800.00, 12.00, 357.60, 2622.40, 'delivered', NULL, NULL, '2026-11-24 05:48:33', '2026-11-21 05:48:33'),
(74, 40, 35, 3, 'Notebook Set (A5, 5 pcs)', NULL, 490.00, 1, 220.00, 10.00, 49.00, 441.00, 'delivered', NULL, NULL, '2026-10-25 21:17:22', '2026-10-22 21:17:22'),
(75, 40, 33, 4, 'USB-C Fast Charger 65W', NULL, 1990.00, 2, 1100.00, 8.00, 318.40, 3661.60, 'delivered', NULL, NULL, '2026-10-25 21:17:22', '2026-10-22 21:17:22'),
(76, 41, 16, 2, 'Adidas Training T-Shirt', NULL, 1490.00, 1, 800.00, 12.00, 178.80, 1311.20, 'delivered', NULL, NULL, '2026-10-26 21:05:27', '2026-10-23 21:05:27'),
(77, 42, 1, 1, 'Sony WH-CH720N Wireless Headphone', NULL, 12990.00, 1, 15500.00, 9.00, 1169.10, 11820.90, 'delivered', NULL, NULL, '2026-11-05 22:33:35', '2026-11-02 22:33:35'),
(78, 43, 25, 5, 'Perfume for Men 100ml', NULL, 1490.00, 1, 800.00, 12.00, 178.80, 1311.20, 'delivered', NULL, NULL, '2026-11-08 15:07:05', '2026-11-05 15:07:05'),
(79, 44, 35, 3, 'Notebook Set (A5, 5 pcs)', NULL, 490.00, 2, 220.00, 10.00, 98.00, 882.00, 'processing', NULL, NULL, NULL, '2026-12-08 08:39:10'),
(80, 45, 25, 5, 'Perfume for Men 100ml', NULL, 1490.00, 2, 800.00, 12.00, 357.60, 2622.40, 'delivered', NULL, NULL, '2026-12-03 07:51:38', '2026-11-30 07:51:38'),
(81, 46, 23, 3, 'Non-stick Cookware Set (7 pcs)', NULL, 3990.00, 2, 2600.00, 10.00, 798.00, 7182.00, 'cancelled', NULL, NULL, NULL, '2026-11-28 22:58:08'),
(82, 46, 4, 4, 'RGB Mechanical Keyboard', NULL, 3190.00, 1, 2300.00, 8.00, 255.20, 2934.80, 'returned', NULL, NULL, NULL, '2026-11-28 22:58:08'),
(83, 46, 33, 4, 'USB-C Fast Charger 65W', NULL, 1990.00, 2, 1100.00, 8.00, 318.40, 3661.60, 'delivered', NULL, NULL, '2026-12-01 22:58:08', '2026-11-28 22:58:08'),
(84, 47, 20, 3, 'Electric Kettle 1.8L', NULL, 1890.00, 2, 1000.00, 10.00, 378.00, 3402.00, 'shipped', NULL, NULL, NULL, '2026-12-09 01:59:09'),
(85, 47, 22, 3, 'Modern Floor Lamp', NULL, 3490.00, 1, 1900.00, 10.00, 349.00, 3141.00, 'delivered', NULL, NULL, '2026-12-12 01:59:09', '2026-12-09 01:59:09'),
(86, 47, 26, 5, 'Vitamin C Face Serum', NULL, 890.00, 1, 450.00, 12.00, 106.80, 783.20, 'delivered', NULL, NULL, '2026-12-12 01:59:09', '2026-12-09 01:59:09'),
(87, 48, 4, 4, 'RGB Mechanical Keyboard', NULL, 3190.00, 2, 2300.00, 8.00, 510.40, 5869.60, 'cancelled', NULL, NULL, NULL, '2026-12-04 22:46:37'),
(88, 48, 17, 4, 'Casio Analog Watch', NULL, 2190.00, 2, 1300.00, 8.00, 350.40, 4029.60, 'delivered', NULL, NULL, '2026-12-07 22:46:37', '2026-12-04 22:46:37'),
(89, 48, 18, 4, 'Laptop Backpack', NULL, 1790.00, 1, 900.00, 8.00, 143.20, 1646.80, 'cancelled', NULL, NULL, NULL, '2026-12-04 22:46:37'),
(90, 49, 14, 2, 'Cotton Panjabi (Eid Edition)', NULL, 1590.00, 2, 900.00, 12.00, 381.60, 2798.40, 'processing', NULL, NULL, NULL, '2026-12-09 20:30:34'),
(91, 49, 24, 3, 'Memory Foam Pillow', NULL, 1290.00, 2, 600.00, 10.00, 258.00, 2322.00, 'shipped', NULL, NULL, NULL, '2026-12-09 20:30:34'),
(92, 49, 18, 4, 'Laptop Backpack', NULL, 1790.00, 1, 900.00, 8.00, 143.20, 1646.80, 'shipped', NULL, NULL, NULL, '2026-12-09 20:30:34'),
(93, 50, 15, 2, 'Embroidered Salwar Kameez', NULL, 2990.00, 2, 1800.00, 12.00, 717.60, 5262.40, 'delivered', NULL, NULL, '2026-11-22 01:58:13', '2026-11-19 01:58:13'),
(94, 50, 21, 3, 'Wooden Study Chair', NULL, 6490.00, 2, 4300.00, 10.00, 1298.00, 11682.00, 'delivered', NULL, NULL, '2026-11-22 01:58:13', '2026-11-19 01:58:13'),
(95, 50, 6, 4, 'Power Bank 20000mAh', NULL, 2390.00, 1, 1600.00, 8.00, 191.20, 2198.80, 'cancelled', NULL, NULL, NULL, '2026-11-19 01:58:13'),
(96, 51, 20, 3, 'Electric Kettle 1.8L', NULL, 1890.00, 1, 1000.00, 10.00, 189.00, 1701.00, 'delivered', NULL, NULL, '2026-12-13 08:11:54', '2026-12-10 08:11:54'),
(97, 51, 26, 5, 'Vitamin C Face Serum', NULL, 890.00, 2, 450.00, 12.00, 213.60, 1566.40, 'delivered', NULL, NULL, '2026-12-13 08:11:54', '2026-12-10 08:11:54'),
(98, 51, 28, 5, 'Herbal Shampoo 500ml', NULL, 590.00, 1, 280.00, 12.00, 70.80, 519.20, 'delivered', NULL, NULL, '2026-12-13 08:11:54', '2026-12-10 08:11:54'),
(99, 52, 24, 3, 'Memory Foam Pillow', NULL, 1290.00, 1, 600.00, 10.00, 129.00, 1161.00, 'delivered', NULL, NULL, '2026-11-23 09:30:01', '2026-11-20 09:30:01'),
(100, 52, 18, 4, 'Laptop Backpack', NULL, 1790.00, 2, 900.00, 8.00, 286.40, 3293.60, 'delivered', NULL, NULL, '2026-11-23 09:30:01', '2026-11-20 09:30:01'),
(101, 53, 14, 2, 'Cotton Panjabi (Eid Edition)', NULL, 1590.00, 1, 900.00, 12.00, 190.80, 1399.20, 'delivered', NULL, NULL, '2026-11-03 17:40:16', '2026-10-31 17:40:16'),
(102, 53, 24, 3, 'Memory Foam Pillow', NULL, 1290.00, 2, 600.00, 10.00, 258.00, 2322.00, 'delivered', NULL, NULL, '2026-11-03 17:40:16', '2026-10-31 17:40:16'),
(103, 54, 35, 3, 'Notebook Set (A5, 5 pcs)', NULL, 490.00, 1, 220.00, 10.00, 49.00, 441.00, 'delivered', NULL, NULL, '2026-11-12 07:01:25', '2026-11-09 07:01:25'),
(104, 54, 3, 4, 'Wireless Earbuds ANC', NULL, 1890.00, 2, 1100.00, 8.00, 302.40, 3477.60, 'delivered', NULL, NULL, '2026-11-12 07:01:25', '2026-11-09 07:01:25'),
(105, 54, 30, 5, 'Football (Size 5)', NULL, 1790.00, 1, 950.00, 12.00, 214.80, 1575.20, 'returned', NULL, NULL, NULL, '2026-11-09 07:01:25'),
(106, 55, 7, 1, 'iPhone 15 (128GB)', NULL, 114990.00, 2, 101000.00, 9.00, 20698.20, 209281.80, 'delivered', NULL, NULL, '2026-11-24 03:29:29', '2026-11-21 03:29:29'),
(107, 55, 18, 4, 'Laptop Backpack', NULL, 1790.00, 1, 900.00, 8.00, 143.20, 1646.80, 'delivered', NULL, NULL, '2026-11-24 03:29:29', '2026-11-21 03:29:29'),
(108, 55, 28, 5, 'Herbal Shampoo 500ml', NULL, 590.00, 2, 280.00, 12.00, 141.60, 1038.40, 'delivered', NULL, NULL, '2026-11-24 03:29:29', '2026-11-21 03:29:29'),
(109, 56, 10, 1, 'Redmi Note 13 (6/128GB)', NULL, 24990.00, 2, 21000.00, 9.00, 4498.20, 45481.80, 'delivered', NULL, NULL, '2026-11-02 22:20:37', '2026-10-30 22:20:37'),
(110, 56, 20, 3, 'Electric Kettle 1.8L', NULL, 1890.00, 1, 1000.00, 10.00, 189.00, 1701.00, 'delivered', NULL, NULL, '2026-11-02 22:20:37', '2026-10-30 22:20:37'),
(111, 56, 37, 3, 'Car Phone Holder', NULL, 690.00, 1, 300.00, 10.00, 69.00, 621.00, 'delivered', NULL, NULL, '2026-11-02 22:20:37', '2026-10-30 22:20:37'),
(112, 57, 5, 4, 'Gaming Mouse (High DPI)', NULL, 1290.00, 1, 700.00, 8.00, 103.20, 1186.80, 'delivered', NULL, NULL, '2026-11-16 20:16:11', '2026-11-13 20:16:11'),
(113, 57, 26, 5, 'Vitamin C Face Serum', NULL, 890.00, 2, 450.00, 12.00, 213.60, 1566.40, 'delivered', NULL, NULL, '2026-11-16 20:16:11', '2026-11-13 20:16:11'),
(114, 58, 24, 3, 'Memory Foam Pillow', NULL, 1290.00, 2, 600.00, 10.00, 258.00, 2322.00, 'delivered', NULL, NULL, '2026-10-21 22:12:47', '2026-10-18 22:12:47'),
(115, 58, 36, 3, 'Kids Building Blocks (250 pcs)', NULL, 1190.00, 2, 650.00, 10.00, 238.00, 2142.00, 'delivered', NULL, NULL, '2026-10-21 22:12:47', '2026-10-18 22:12:47'),
(116, 58, 6, 4, 'Power Bank 20000mAh', NULL, 2390.00, 1, 1600.00, 8.00, 191.20, 2198.80, 'delivered', NULL, NULL, '2026-10-21 22:12:47', '2026-10-18 22:12:47'),
(117, 59, 20, 3, 'Electric Kettle 1.8L', NULL, 1890.00, 2, 1000.00, 10.00, 378.00, 3402.00, 'confirmed', NULL, NULL, NULL, '2026-12-11 08:08:57'),
(118, 59, 31, 5, 'Cricket Bat (English Willow)', NULL, 5990.00, 2, 4200.00, 12.00, 1437.60, 10542.40, 'confirmed', NULL, NULL, NULL, '2026-12-11 08:08:57'),
(119, 60, 34, 4, 'Bluetooth Speaker (Waterproof)', NULL, 4990.00, 2, 3500.00, 8.00, 798.40, 9181.60, 'delivered', NULL, NULL, '2026-11-28 22:14:02', '2026-11-25 22:14:02'),
(120, 61, 31, 5, 'Cricket Bat (English Willow)', NULL, 5990.00, 1, 4200.00, 12.00, 718.80, 5271.20, 'delivered', NULL, NULL, '2026-11-26 17:29:50', '2026-11-23 17:29:50'),
(121, 62, 36, 3, 'Kids Building Blocks (250 pcs)', NULL, 1190.00, 1, 650.00, 10.00, 119.00, 1071.00, 'processing', NULL, NULL, NULL, '2026-12-07 14:27:11'),
(122, 62, 17, 4, 'Casio Analog Watch', NULL, 2190.00, 2, 1300.00, 8.00, 350.40, 4029.60, 'shipped', NULL, NULL, NULL, '2026-12-07 14:27:11'),
(123, 63, 32, 1, 'Smartphone Tripod Stand', NULL, 890.00, 1, 400.00, 9.00, 80.10, 809.90, 'delivered', NULL, NULL, '2026-10-21 06:27:39', '2026-10-18 06:27:39'),
(124, 63, 15, 2, 'Embroidered Salwar Kameez', NULL, 2990.00, 1, 1800.00, 12.00, 358.80, 2631.20, 'delivered', NULL, NULL, '2026-10-21 06:27:39', '2026-10-18 06:27:39'),
(125, 63, 26, 5, 'Vitamin C Face Serum', NULL, 890.00, 2, 450.00, 12.00, 213.60, 1566.40, 'delivered', NULL, NULL, '2026-10-21 06:27:39', '2026-10-18 06:27:39'),
(126, 64, 13, 2, 'Men\'s Sports Shoes', NULL, 2490.00, 2, 1500.00, 12.00, 597.60, 4382.40, 'delivered', NULL, NULL, '2026-12-05 15:16:09', '2026-12-02 15:16:09'),
(127, 64, 30, 5, 'Football (Size 5)', NULL, 1790.00, 1, 950.00, 12.00, 214.80, 1575.20, 'delivered', NULL, NULL, '2026-12-05 15:16:09', '2026-12-02 15:16:09'),
(128, 65, 38, 1, 'Blood Pressure Monitor', NULL, 2790.00, 1, 1900.00, 9.00, 251.10, 2538.90, 'delivered', NULL, NULL, '2026-11-29 09:01:30', '2026-11-26 09:01:30'),
(129, 65, 13, 2, 'Men\'s Sports Shoes', NULL, 2490.00, 1, 1500.00, 12.00, 298.80, 2191.20, 'delivered', NULL, NULL, '2026-11-29 09:01:30', '2026-11-26 09:01:30'),
(130, 65, 18, 4, 'Laptop Backpack', NULL, 1790.00, 1, 900.00, 8.00, 143.20, 1646.80, 'delivered', NULL, NULL, '2026-11-29 09:01:30', '2026-11-26 09:01:30'),
(131, 66, 16, 2, 'Adidas Training T-Shirt', NULL, 1490.00, 2, 800.00, 12.00, 357.60, 2622.40, 'delivered', NULL, NULL, '2026-11-08 04:47:35', '2026-11-05 04:47:35'),
(132, 66, 6, 4, 'Power Bank 20000mAh', NULL, 2390.00, 2, 1600.00, 8.00, 382.40, 4397.60, 'delivered', NULL, NULL, '2026-11-08 04:47:35', '2026-11-05 04:47:35'),
(133, 66, 26, 5, 'Vitamin C Face Serum', NULL, 890.00, 1, 450.00, 12.00, 106.80, 783.20, 'delivered', NULL, NULL, '2026-11-08 04:47:35', '2026-11-05 04:47:35'),
(134, 67, 38, 1, 'Blood Pressure Monitor', NULL, 2790.00, 1, 1900.00, 9.00, 251.10, 2538.90, 'delivered', NULL, NULL, '2026-11-25 23:35:05', '2026-11-22 23:35:05'),
(135, 67, 4, 4, 'RGB Mechanical Keyboard', NULL, 3190.00, 1, 2300.00, 8.00, 255.20, 2934.80, 'delivered', NULL, NULL, '2026-11-25 23:35:05', '2026-11-22 23:35:05'),
(136, 67, 29, 5, 'Yoga Mat (6mm)', NULL, 990.00, 2, 500.00, 12.00, 237.60, 1742.40, 'returned', NULL, NULL, NULL, '2026-11-22 23:35:05'),
(137, 68, 8, 1, 'ASUS Vivobook 15', NULL, 69990.00, 2, 62000.00, 9.00, 12598.20, 127381.80, 'delivered', NULL, NULL, '2026-10-28 06:36:06', '2026-10-25 06:36:06'),
(138, 68, 22, 3, 'Modern Floor Lamp', NULL, 3490.00, 1, 1900.00, 10.00, 349.00, 3141.00, 'delivered', NULL, NULL, '2026-10-28 06:36:06', '2026-10-25 06:36:06'),
(139, 68, 30, 5, 'Football (Size 5)', NULL, 1790.00, 2, 950.00, 12.00, 429.60, 3150.40, 'delivered', NULL, NULL, '2026-10-28 06:36:06', '2026-10-25 06:36:06'),
(140, 69, 38, 1, 'Blood Pressure Monitor', NULL, 2790.00, 1, 1900.00, 9.00, 251.10, 2538.90, 'delivered', NULL, NULL, '2026-11-05 07:31:14', '2026-11-02 07:31:14'),
(141, 69, 20, 3, 'Electric Kettle 1.8L', NULL, 1890.00, 1, 1000.00, 10.00, 189.00, 1701.00, 'delivered', NULL, NULL, '2026-11-05 07:31:14', '2026-11-02 07:31:14'),
(142, 70, 15, 2, 'Embroidered Salwar Kameez', NULL, 2990.00, 2, 1800.00, 12.00, 717.60, 5262.40, 'delivered', NULL, NULL, '2026-10-31 16:54:59', '2026-10-28 16:54:59'),
(143, 70, 4, 4, 'RGB Mechanical Keyboard', NULL, 3190.00, 2, 2300.00, 8.00, 510.40, 5869.60, 'cancelled', NULL, NULL, NULL, '2026-10-28 16:54:59'),
(144, 70, 26, 5, 'Vitamin C Face Serum', NULL, 890.00, 1, 450.00, 12.00, 106.80, 783.20, 'delivered', NULL, NULL, '2026-10-31 16:54:59', '2026-10-28 16:54:59'),
(145, 71, 18, 4, 'Laptop Backpack', NULL, 1790.00, 1, 900.00, 8.00, 143.20, 1646.80, 'delivered', NULL, NULL, '2026-10-26 14:57:05', '2026-10-23 14:57:05'),
(146, 72, 14, 2, 'Cotton Panjabi (Eid Edition)', NULL, 1590.00, 2, 900.00, 12.00, 381.60, 2798.40, 'cancelled', NULL, NULL, NULL, '2026-11-10 02:30:39'),
(147, 72, 16, 2, 'Adidas Training T-Shirt', NULL, 1490.00, 2, 800.00, 12.00, 357.60, 2622.40, 'delivered', NULL, NULL, '2026-11-13 02:30:39', '2026-11-10 02:30:39'),
(148, 72, 27, 5, 'Hair Dryer 2000W', NULL, 1990.00, 2, 1300.00, 12.00, 477.60, 3502.40, 'delivered', NULL, NULL, '2026-11-13 02:30:39', '2026-11-10 02:30:39'),
(149, 73, 32, 1, 'Smartphone Tripod Stand', NULL, 890.00, 1, 400.00, 9.00, 80.10, 809.90, 'delivered', NULL, NULL, '2026-12-04 08:37:50', '2026-12-01 08:37:50'),
(150, 73, 16, 2, 'Adidas Training T-Shirt', NULL, 1490.00, 2, 800.00, 12.00, 357.60, 2622.40, 'delivered', NULL, NULL, '2026-12-04 08:37:50', '2026-12-01 08:37:50'),
(151, 73, 22, 3, 'Modern Floor Lamp', NULL, 3490.00, 2, 1900.00, 10.00, 698.00, 6282.00, 'delivered', NULL, NULL, '2026-12-04 08:37:50', '2026-12-01 08:37:50'),
(152, 74, 8, 1, 'ASUS Vivobook 15', NULL, 69990.00, 2, 62000.00, 9.00, 12598.20, 127381.80, 'delivered', NULL, NULL, '2026-11-21 00:40:55', '2026-11-18 00:40:55'),
(153, 74, 6, 4, 'Power Bank 20000mAh', NULL, 2390.00, 2, 1600.00, 8.00, 382.40, 4397.60, 'delivered', NULL, NULL, '2026-11-21 00:40:55', '2026-11-18 00:40:55'),
(154, 75, 1, 1, 'Sony WH-CH720N Wireless Headphone', NULL, 12990.00, 2, 15500.00, 9.00, 2338.20, 23641.80, 'shipped', NULL, NULL, NULL, '2026-12-06 06:36:03'),
(155, 75, 13, 2, 'Men\'s Sports Shoes', NULL, 2490.00, 2, 1500.00, 12.00, 597.60, 4382.40, 'delivered', NULL, NULL, '2026-12-09 06:36:03', '2026-12-06 06:36:03'),
(156, 75, 30, 5, 'Football (Size 5)', NULL, 1790.00, 1, 950.00, 12.00, 214.80, 1575.20, 'shipped', NULL, NULL, NULL, '2026-12-06 06:36:03'),
(157, 76, 16, 2, 'Adidas Training T-Shirt', NULL, 1490.00, 1, 800.00, 12.00, 178.80, 1311.20, 'processing', NULL, NULL, NULL, '2026-12-08 04:20:08'),
(158, 77, 5, 4, 'Gaming Mouse (High DPI)', NULL, 1290.00, 1, 700.00, 8.00, 103.20, 1186.80, 'returned', NULL, NULL, NULL, '2026-11-09 15:10:06'),
(159, 78, 2, 1, 'Smart Watch Pro (BT Calling)', NULL, 2590.00, 2, 1700.00, 9.00, 466.20, 4713.80, 'delivered', NULL, NULL, '2026-11-02 16:09:59', '2026-10-30 16:09:59'),
(160, 78, 9, 1, 'Samsung Galaxy A55 (8/256GB)', NULL, 51990.00, 2, 47000.00, 9.00, 9358.20, 94621.80, 'delivered', NULL, NULL, '2026-11-02 16:09:59', '2026-10-30 16:09:59'),
(161, 79, 20, 3, 'Electric Kettle 1.8L', NULL, 1890.00, 2, 1000.00, 10.00, 378.00, 3402.00, 'delivered', NULL, NULL, '2026-11-26 15:42:21', '2026-11-23 15:42:21'),
(162, 80, 15, 2, 'Embroidered Salwar Kameez', NULL, 2990.00, 1, 1800.00, 12.00, 358.80, 2631.20, 'delivered', NULL, NULL, '2026-11-17 02:06:35', '2026-11-14 02:06:35'),
(163, 80, 21, 3, 'Wooden Study Chair', NULL, 6490.00, 2, 4300.00, 10.00, 1298.00, 11682.00, 'delivered', NULL, NULL, '2026-11-17 02:06:35', '2026-11-14 02:06:35'),
(164, 80, 23, 3, 'Non-stick Cookware Set (7 pcs)', NULL, 3990.00, 2, 2600.00, 10.00, 798.00, 7182.00, 'returned', NULL, NULL, NULL, '2026-11-14 02:06:35'),
(165, 81, 16, 2, 'Adidas Training T-Shirt', NULL, 1490.00, 1, 800.00, 12.00, 178.80, 1311.20, 'delivered', NULL, NULL, '2026-10-29 11:48:43', '2026-10-26 11:48:43'),
(166, 81, 24, 3, 'Memory Foam Pillow', NULL, 1290.00, 2, 600.00, 10.00, 258.00, 2322.00, 'delivered', NULL, NULL, '2026-10-29 11:48:43', '2026-10-26 11:48:43'),
(167, 82, 27, 5, 'Hair Dryer 2000W', NULL, 1990.00, 1, 1300.00, 12.00, 238.80, 1751.20, 'delivered', NULL, NULL, '2026-11-13 02:51:20', '2026-11-10 02:51:20'),
(168, 83, 24, 3, 'Memory Foam Pillow', NULL, 1290.00, 2, 600.00, 10.00, 258.00, 2322.00, 'delivered', NULL, NULL, '2026-11-11 08:30:14', '2026-11-08 08:30:14'),
(169, 83, 4, 4, 'RGB Mechanical Keyboard', NULL, 3190.00, 1, 2300.00, 8.00, 255.20, 2934.80, 'delivered', NULL, NULL, '2026-11-11 08:30:14', '2026-11-08 08:30:14'),
(170, 83, 34, 4, 'Bluetooth Speaker (Waterproof)', NULL, 4990.00, 2, 3500.00, 8.00, 798.40, 9181.60, 'delivered', NULL, NULL, '2026-11-11 08:30:14', '2026-11-08 08:30:14'),
(171, 84, 12, 2, 'Women\'s Party Dress', NULL, 2990.00, 2, 1500.00, 12.00, 717.60, 5262.40, 'delivered', NULL, NULL, '2026-10-25 20:22:08', '2026-10-22 20:22:08'),
(172, 84, 14, 2, 'Cotton Panjabi (Eid Edition)', NULL, 1590.00, 2, 900.00, 12.00, 381.60, 2798.40, 'delivered', NULL, NULL, '2026-10-25 20:22:08', '2026-10-22 20:22:08'),
(173, 85, 13, 2, 'Men\'s Sports Shoes', NULL, 2490.00, 1, 1500.00, 12.00, 298.80, 2191.20, 'delivered', NULL, NULL, '2026-11-26 05:09:43', '2026-11-23 05:09:43'),
(174, 86, 2, 1, 'Smart Watch Pro (BT Calling)', NULL, 2590.00, 1, 1700.00, 9.00, 233.10, 2356.90, 'delivered', NULL, NULL, '2026-11-21 17:22:16', '2026-11-18 17:22:16'),
(175, 86, 9, 1, 'Samsung Galaxy A55 (8/256GB)', NULL, 51990.00, 1, 47000.00, 9.00, 4679.10, 47310.90, 'delivered', NULL, NULL, '2026-11-21 17:22:16', '2026-11-18 17:22:16'),
(176, 86, 12, 2, 'Women\'s Party Dress', NULL, 2990.00, 1, 1500.00, 12.00, 358.80, 2631.20, 'returned', NULL, NULL, NULL, '2026-11-18 17:22:16'),
(177, 87, 36, 3, 'Kids Building Blocks (250 pcs)', NULL, 1190.00, 2, 650.00, 10.00, 238.00, 2142.00, 'processing', NULL, NULL, NULL, '2026-12-06 10:58:11'),
(178, 88, 33, 4, 'USB-C Fast Charger 65W', NULL, 1990.00, 1, 1100.00, 8.00, 159.20, 1830.80, 'delivered', NULL, NULL, '2026-12-09 06:35:30', '2026-12-06 06:35:30'),
(179, 89, 20, 3, 'Electric Kettle 1.8L', NULL, 1890.00, 1, 1000.00, 10.00, 189.00, 1701.00, 'delivered', NULL, NULL, '2026-11-06 06:25:41', '2026-11-03 06:25:41'),
(180, 89, 23, 3, 'Non-stick Cookware Set (7 pcs)', NULL, 3990.00, 2, 2600.00, 10.00, 798.00, 7182.00, 'delivered', NULL, NULL, '2026-11-06 06:25:41', '2026-11-03 06:25:41'),
(181, 89, 6, 4, 'Power Bank 20000mAh', NULL, 2390.00, 1, 1600.00, 8.00, 191.20, 2198.80, 'delivered', NULL, NULL, '2026-11-06 06:25:41', '2026-11-03 06:25:41'),
(182, 90, 9, 1, 'Samsung Galaxy A55 (8/256GB)', NULL, 51990.00, 1, 47000.00, 9.00, 4679.10, 47310.90, 'delivered', NULL, NULL, '2026-11-01 00:40:10', '2026-10-29 00:40:10'),
(183, 90, 27, 5, 'Hair Dryer 2000W', NULL, 1990.00, 1, 1300.00, 12.00, 238.80, 1751.20, 'delivered', NULL, NULL, '2026-11-01 00:40:10', '2026-10-29 00:40:10'),
(184, 90, 31, 5, 'Cricket Bat (English Willow)', NULL, 5990.00, 1, 4200.00, 12.00, 718.80, 5271.20, 'returned', NULL, NULL, NULL, '2026-10-29 00:40:10');

-- --------------------------------------------------------

--
-- Table structure for table `order_status_log`
--

CREATE TABLE `order_status_log` (
  `id` int(10) UNSIGNED NOT NULL,
  `order_id` int(10) UNSIGNED NOT NULL,
  `order_item_id` int(10) UNSIGNED DEFAULT NULL,
  `status` varchar(30) NOT NULL,
  `note` varchar(255) DEFAULT NULL,
  `actor` varchar(60) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `order_status_log`
--

INSERT INTO `order_status_log` (`id`, `order_id`, `order_item_id`, `status`, `note`, `actor`, `created_at`) VALUES
(1, 1, NULL, 'pending', 'Order placed', 'customer', '2026-10-27 12:31:18'),
(2, 2, NULL, 'pending', 'Order placed', 'customer', '2026-11-25 08:30:19'),
(3, 3, NULL, 'pending', 'Order placed', 'customer', '2026-12-01 21:12:30'),
(4, 4, NULL, 'pending', 'Order placed', 'customer', '2026-10-18 01:43:59'),
(5, 5, NULL, 'pending', 'Order placed', 'customer', '2026-11-23 21:05:41'),
(6, 6, NULL, 'pending', 'Order placed', 'customer', '2026-12-14 16:16:41'),
(7, 7, NULL, 'pending', 'Order placed', 'customer', '2026-11-26 12:27:19'),
(8, 8, NULL, 'pending', 'Order placed', 'customer', '2026-10-19 02:33:50'),
(9, 9, NULL, 'pending', 'Order placed', 'customer', '2026-11-13 16:11:48'),
(10, 10, NULL, 'pending', 'Order placed', 'customer', '2026-12-07 03:56:42'),
(11, 11, NULL, 'pending', 'Order placed', 'customer', '2026-12-07 19:59:12'),
(12, 12, NULL, 'pending', 'Order placed', 'customer', '2026-11-15 02:28:52'),
(13, 13, NULL, 'pending', 'Order placed', 'customer', '2026-10-21 20:59:19'),
(14, 14, NULL, 'pending', 'Order placed', 'customer', '2026-12-03 22:10:29'),
(15, 15, NULL, 'pending', 'Order placed', 'customer', '2026-10-27 17:28:24'),
(16, 16, NULL, 'pending', 'Order placed', 'customer', '2026-11-15 17:36:22'),
(17, 17, NULL, 'pending', 'Order placed', 'customer', '2026-11-26 09:39:22'),
(18, 18, NULL, 'pending', 'Order placed', 'customer', '2026-11-08 13:32:51'),
(19, 19, NULL, 'pending', 'Order placed', 'customer', '2026-11-16 23:23:51'),
(20, 20, NULL, 'pending', 'Order placed', 'customer', '2026-11-18 11:33:20'),
(21, 21, NULL, 'pending', 'Order placed', 'customer', '2026-12-03 12:10:00'),
(22, 22, NULL, 'pending', 'Order placed', 'customer', '2026-11-26 09:11:29'),
(23, 23, NULL, 'pending', 'Order placed', 'customer', '2026-11-23 16:28:36'),
(24, 24, NULL, 'pending', 'Order placed', 'customer', '2026-11-08 02:13:55'),
(25, 25, NULL, 'pending', 'Order placed', 'customer', '2026-10-23 17:05:00'),
(26, 26, NULL, 'pending', 'Order placed', 'customer', '2026-10-21 11:38:03'),
(27, 27, NULL, 'pending', 'Order placed', 'customer', '2026-12-06 12:12:04'),
(28, 28, NULL, 'pending', 'Order placed', 'customer', '2026-11-21 05:52:34'),
(29, 29, NULL, 'pending', 'Order placed', 'customer', '2026-11-20 21:40:48'),
(30, 30, NULL, 'pending', 'Order placed', 'customer', '2026-11-03 05:56:20'),
(31, 31, NULL, 'pending', 'Order placed', 'customer', '2026-11-17 20:29:40'),
(32, 32, NULL, 'pending', 'Order placed', 'customer', '2026-12-08 13:44:27'),
(33, 33, NULL, 'pending', 'Order placed', 'customer', '2026-10-19 08:12:36'),
(34, 34, NULL, 'pending', 'Order placed', 'customer', '2026-12-04 01:12:09'),
(35, 35, NULL, 'pending', 'Order placed', 'customer', '2026-11-07 14:37:01'),
(36, 36, NULL, 'pending', 'Order placed', 'customer', '2026-10-27 07:05:44'),
(37, 37, NULL, 'pending', 'Order placed', 'customer', '2026-12-13 21:02:04'),
(38, 38, NULL, 'pending', 'Order placed', 'customer', '2026-11-17 05:11:14'),
(39, 39, NULL, 'pending', 'Order placed', 'customer', '2026-11-21 05:48:33'),
(40, 40, NULL, 'pending', 'Order placed', 'customer', '2026-10-22 21:17:22'),
(41, 41, NULL, 'pending', 'Order placed', 'customer', '2026-10-23 21:05:27'),
(42, 42, NULL, 'pending', 'Order placed', 'customer', '2026-11-02 22:33:35'),
(43, 43, NULL, 'pending', 'Order placed', 'customer', '2026-11-05 15:07:05'),
(44, 44, NULL, 'pending', 'Order placed', 'customer', '2026-12-08 08:39:10'),
(45, 45, NULL, 'pending', 'Order placed', 'customer', '2026-11-30 07:51:38'),
(46, 46, NULL, 'pending', 'Order placed', 'customer', '2026-11-28 22:58:08'),
(47, 47, NULL, 'pending', 'Order placed', 'customer', '2026-12-09 01:59:09'),
(48, 48, NULL, 'pending', 'Order placed', 'customer', '2026-12-04 22:46:37'),
(49, 49, NULL, 'pending', 'Order placed', 'customer', '2026-12-09 20:30:34'),
(50, 50, NULL, 'pending', 'Order placed', 'customer', '2026-11-19 01:58:13'),
(51, 51, NULL, 'pending', 'Order placed', 'customer', '2026-12-10 08:11:54'),
(52, 52, NULL, 'pending', 'Order placed', 'customer', '2026-11-20 09:30:01'),
(53, 53, NULL, 'pending', 'Order placed', 'customer', '2026-10-31 17:40:16'),
(54, 54, NULL, 'pending', 'Order placed', 'customer', '2026-11-09 07:01:25'),
(55, 55, NULL, 'pending', 'Order placed', 'customer', '2026-11-21 03:29:29'),
(56, 56, NULL, 'pending', 'Order placed', 'customer', '2026-10-30 22:20:37'),
(57, 57, NULL, 'pending', 'Order placed', 'customer', '2026-11-13 20:16:11'),
(58, 58, NULL, 'pending', 'Order placed', 'customer', '2026-10-18 22:12:47'),
(59, 59, NULL, 'pending', 'Order placed', 'customer', '2026-12-11 08:08:57'),
(60, 60, NULL, 'pending', 'Order placed', 'customer', '2026-11-25 22:14:02'),
(61, 61, NULL, 'pending', 'Order placed', 'customer', '2026-11-23 17:29:50'),
(62, 62, NULL, 'pending', 'Order placed', 'customer', '2026-12-07 14:27:11'),
(63, 63, NULL, 'pending', 'Order placed', 'customer', '2026-10-18 06:27:39'),
(64, 64, NULL, 'pending', 'Order placed', 'customer', '2026-12-02 15:16:09'),
(65, 65, NULL, 'pending', 'Order placed', 'customer', '2026-11-26 09:01:30'),
(66, 66, NULL, 'pending', 'Order placed', 'customer', '2026-11-05 04:47:35'),
(67, 67, NULL, 'pending', 'Order placed', 'customer', '2026-11-22 23:35:05'),
(68, 68, NULL, 'pending', 'Order placed', 'customer', '2026-10-25 06:36:06'),
(69, 69, NULL, 'pending', 'Order placed', 'customer', '2026-11-02 07:31:14'),
(70, 70, NULL, 'pending', 'Order placed', 'customer', '2026-10-28 16:54:59'),
(71, 71, NULL, 'pending', 'Order placed', 'customer', '2026-10-23 14:57:05'),
(72, 72, NULL, 'pending', 'Order placed', 'customer', '2026-11-10 02:30:39'),
(73, 73, NULL, 'pending', 'Order placed', 'customer', '2026-12-01 08:37:50'),
(74, 74, NULL, 'pending', 'Order placed', 'customer', '2026-11-18 00:40:55'),
(75, 75, NULL, 'pending', 'Order placed', 'customer', '2026-12-06 06:36:03'),
(76, 76, NULL, 'pending', 'Order placed', 'customer', '2026-12-08 04:20:08'),
(77, 77, NULL, 'pending', 'Order placed', 'customer', '2026-11-09 15:10:06'),
(78, 78, NULL, 'pending', 'Order placed', 'customer', '2026-10-30 16:09:59'),
(79, 79, NULL, 'pending', 'Order placed', 'customer', '2026-11-23 15:42:21'),
(80, 80, NULL, 'pending', 'Order placed', 'customer', '2026-11-14 02:06:35'),
(81, 81, NULL, 'pending', 'Order placed', 'customer', '2026-10-26 11:48:43'),
(82, 82, NULL, 'pending', 'Order placed', 'customer', '2026-11-10 02:51:20'),
(83, 83, NULL, 'pending', 'Order placed', 'customer', '2026-11-08 08:30:14'),
(84, 84, NULL, 'pending', 'Order placed', 'customer', '2026-10-22 20:22:08'),
(85, 85, NULL, 'pending', 'Order placed', 'customer', '2026-11-23 05:09:43'),
(86, 86, NULL, 'pending', 'Order placed', 'customer', '2026-11-18 17:22:16'),
(87, 87, NULL, 'pending', 'Order placed', 'customer', '2026-12-06 10:58:11'),
(88, 88, NULL, 'pending', 'Order placed', 'customer', '2026-12-06 06:35:30'),
(89, 89, NULL, 'pending', 'Order placed', 'customer', '2026-11-03 06:25:41'),
(90, 90, NULL, 'pending', 'Order placed', 'customer', '2026-10-29 00:40:10');

-- --------------------------------------------------------

--
-- Table structure for table `pages`
--

CREATE TABLE `pages` (
  `id` int(10) UNSIGNED NOT NULL,
  `slug` varchar(80) NOT NULL,
  `title` varchar(150) NOT NULL,
  `content` mediumtext DEFAULT NULL,
  `active` tinyint(1) NOT NULL DEFAULT 1,
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pages`
--

INSERT INTO `pages` (`id`, `slug`, `title`, `content`, `active`, `updated_at`) VALUES
(1, 'help-support', 'Help & Support', '<h4>How can we help?</h4><p>Browse the questions below or contact our support team.</p><h5>How do I track my order?</h5><p>Use the <a href=\'track-order.php\'>Track Your Order</a> page with your order number and the email or phone number you used at checkout.</p><h5>Which payment methods do you accept?</h5><p>Cash on Delivery, bKash, Nagad and other methods shown at checkout.</p><h5>I am a seller — how do I join?</h5><p>Send a request from the <a href=\'become-seller.php\'>Become a Seller</a> page. After the marketplace admin approves it you receive a confirmation email with a link to set your password.</p>', 1, '2026-12-15 18:12:29'),
(2, 'return-refund', 'Return & Refund', '<p>You can return most items within 7 days of delivery if they are unused and in the original packaging.</p><ul><li>Contact support with your order number.</li><li>The seller will confirm the return and arrange pickup.</li><li>Refunds are processed after the item is received and checked.</li></ul>', 1, '2026-12-15 18:12:29'),
(3, 'privacy-policy', 'Privacy Policy', '<p>We collect only the information needed to process your orders and improve our service. We never sell your personal data. Payment details entered on mobile wallets are handled by the wallet provider.</p>', 1, '2026-12-15 18:12:29'),
(4, 'terms-conditions', 'Terms & Conditions', '<p>By using this marketplace you agree to provide accurate information, to pay for the orders you place, and to follow the rules for buyers and sellers. Sellers are responsible for the accuracy of their listings and for fulfilling orders on time.</p>', 1, '2026-12-15 18:12:29'),
(5, 'seller-guidelines', 'Seller Guidelines', '<ul><li>List only genuine, legal products with accurate photos and prices.</li><li>Confirm and ship orders within 2 working days.</li><li>The marketplace charges a commission on each delivered item; your rate is shown in your vendor panel.</li><li>Request payouts from your vendor panel once your balance passes the minimum amount.</li></ul>', 1, '2026-12-15 18:12:29');

-- --------------------------------------------------------

--
-- Table structure for table `password_tokens`
--

CREATE TABLE `password_tokens` (
  `id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL,
  `token_hash` char(64) NOT NULL,
  `purpose` enum('setup','reset') NOT NULL DEFAULT 'reset',
  `expires_at` datetime NOT NULL,
  `used_at` datetime DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `password_tokens`
--

INSERT INTO `password_tokens` (`id`, `user_id`, `token_hash`, `purpose`, `expires_at`, `used_at`, `created_at`) VALUES
(1, 1, '5e24d7b04e8125d72ca1e213a681ce268b6f12229e235e407e93eef622ac75f1', 'reset', '2026-12-19 22:25:53', '2026-12-19 21:00:02', '2026-12-19 20:25:53'),
(2, 1, '69e2491b79b86e7a869c31885199c93f40b95f828704e65b8cda334caf855016', 'reset', '2026-12-19 23:00:02', '2026-12-19 21:00:47', '2026-12-19 21:00:02');

-- --------------------------------------------------------

--
-- Table structure for table `payouts`
--

CREATE TABLE `payouts` (
  `id` int(10) UNSIGNED NOT NULL,
  `vendor_id` int(10) UNSIGNED NOT NULL,
  `amount` decimal(12,2) NOT NULL,
  `method` varchar(30) NOT NULL,
  `account` varchar(120) NOT NULL,
  `status` enum('requested','paid','rejected') NOT NULL DEFAULT 'requested',
  `vendor_note` varchar(255) DEFAULT NULL,
  `admin_note` varchar(255) DEFAULT NULL,
  `transaction_ref` varchar(80) DEFAULT NULL,
  `requested_at` datetime NOT NULL DEFAULT current_timestamp(),
  `processed_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(10) UNSIGNED NOT NULL,
  `vendor_id` int(10) UNSIGNED NOT NULL,
  `category_id` int(10) UNSIGNED NOT NULL,
  `brand_id` int(10) UNSIGNED DEFAULT NULL,
  `name` varchar(200) NOT NULL,
  `slug` varchar(230) NOT NULL,
  `sku` varchar(60) DEFAULT NULL,
  `short_desc` varchar(300) DEFAULT NULL,
  `description` mediumtext DEFAULT NULL,
  `price` decimal(12,2) NOT NULL,
  `sale_price` decimal(12,2) DEFAULT NULL,
  `cost_price` decimal(12,2) NOT NULL DEFAULT 0.00,
  `stock` int(11) NOT NULL DEFAULT 0,
  `image` varchar(255) DEFAULT NULL,
  `status` enum('pending','active','rejected','draft') NOT NULL DEFAULT 'pending',
  `reject_reason` varchar(255) DEFAULT NULL,
  `is_featured` tinyint(1) NOT NULL DEFAULT 0,
  `is_flash` tinyint(1) NOT NULL DEFAULT 0,
  `views` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `sold_count` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `rating_avg` decimal(3,2) NOT NULL DEFAULT 0.00,
  `rating_count` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `vendor_id`, `category_id`, `brand_id`, `name`, `slug`, `sku`, `short_desc`, `description`, `price`, `sale_price`, `cost_price`, `stock`, `image`, `status`, `reject_reason`, `is_featured`, `is_flash`, `views`, `sold_count`, `rating_avg`, `rating_count`, `created_at`, `updated_at`) VALUES
(1, 1, 13, 1, 'Sony WH-CH720N Wireless Headphone', 'sony-wh-ch720n-wireless-headphone', 'SKU14387', 'Genuine sony wh-ch720n wireless headphone with warranty and fast delivery across Bangladesh.', '<p>Sony WH-CH720N Wireless Headphone — quality guaranteed by TechWorld Store.</p><ul><li>100% original product</li><li>7 days easy return</li><li>Fast delivery across Bangladesh</li></ul>', 21990.00, 12990.00, 15500.00, 40, NULL, 'active', NULL, 1, 1, 2908, 6, 4.30, 340, '2026-12-03 18:12:30', '2026-12-15 18:12:32'),
(2, 1, 14, 6, 'Smart Watch Pro (BT Calling)', 'smart-watch-pro-bt-calling', 'SKU44611', 'Genuine smart watch pro (bt calling) with warranty and fast delivery across Bangladesh.', '<p>Smart Watch Pro (BT Calling) — quality guaranteed by TechWorld Store.</p><ul><li>100% original product</li><li>7 days easy return</li><li>Fast delivery across Bangladesh</li></ul>', 3990.00, 2590.00, 1700.00, 80, NULL, 'active', NULL, 1, 1, 3390, 3, 4.50, 1150, '2026-12-09 18:12:30', '2026-12-15 18:12:32'),
(3, 4, 13, 10, 'Wireless Earbuds ANC', 'wireless-earbuds-anc', 'SKU86331', 'Genuine wireless earbuds anc with warranty and fast delivery across Bangladesh.', '<p>Wireless Earbuds ANC — quality guaranteed by Gadget Point.</p><ul><li>100% original product</li><li>7 days easy return</li><li>Fast delivery across Bangladesh</li></ul>', 2690.00, 1890.00, 1100.00, 120, NULL, 'active', NULL, 0, 1, 2152, 2, 4.00, 144, '2026-12-10 18:12:30', '2026-12-19 21:17:39'),
(4, 4, 15, 9, 'RGB Mechanical Keyboard', 'rgb-mechanical-keyboard', 'SKU36468', 'Genuine rgb mechanical keyboard with warranty and fast delivery across Bangladesh.', '<p>RGB Mechanical Keyboard — quality guaranteed by Gadget Point.</p><ul><li>100% original product</li><li>7 days easy return</li><li>Fast delivery across Bangladesh</li></ul>', 4250.00, 3190.00, 2300.00, 60, NULL, 'active', NULL, 1, 1, 1344, 6, 4.50, 713, '2026-11-15 18:12:30', '2026-12-15 18:12:32'),
(5, 4, 15, 9, 'Gaming Mouse (High DPI)', 'gaming-mouse-high-dpi', 'SKU95857', 'Genuine gaming mouse (high dpi) with warranty and fast delivery across Bangladesh.', '<p>Gaming Mouse (High DPI) — quality guaranteed by Gadget Point.</p><ul><li>100% original product</li><li>7 days easy return</li><li>Fast delivery across Bangladesh</li></ul>', 1590.00, 1290.00, 700.00, 90, NULL, 'active', NULL, 0, 1, 111, 3, 4.00, 119, '2026-11-17 18:12:30', '2026-12-15 18:12:32'),
(6, 4, 3, 10, 'Power Bank 20000mAh', 'power-bank-20000mah', 'SKU94613', 'Genuine power bank 20000mah with warranty and fast delivery across Bangladesh.', '<p>Power Bank 20000mAh — quality guaranteed by Gadget Point.</p><ul><li>100% original product</li><li>7 days easy return</li><li>Fast delivery across Bangladesh</li></ul>', 3690.00, 2390.00, 1600.00, 70, NULL, 'active', NULL, 0, 1, 1642, 12, 4.50, 376, '2026-11-26 18:12:30', '2026-12-19 21:13:06'),
(7, 1, 11, 2, 'iPhone 15 (128GB)', 'iphone-15-128gb', 'SKU39379', 'Genuine iphone 15 (128gb) with warranty and fast delivery across Bangladesh.', '<p>iPhone 15 (128GB) — quality guaranteed by TechWorld Store.</p><ul><li>100% original product</li><li>7 days easy return</li><li>Fast delivery across Bangladesh</li></ul>', 114990.00, NULL, 101000.00, 14, NULL, 'active', NULL, 1, 0, 1846, 5, 4.90, 202, '2026-12-08 18:12:30', '2026-12-15 18:12:32'),
(8, 1, 12, 4, 'ASUS Vivobook 15', 'asus-vivobook-15', 'SKU55396', 'Genuine asus vivobook 15 with warranty and fast delivery across Bangladesh.', '<p>ASUS Vivobook 15 — quality guaranteed by TechWorld Store.</p><ul><li>100% original product</li><li>7 days easy return</li><li>Fast delivery across Bangladesh</li></ul>', 69990.00, NULL, 62000.00, 18, NULL, 'active', NULL, 1, 0, 232, 4, 4.00, 305, '2026-12-05 18:12:30', '2026-12-15 18:12:32'),
(9, 1, 11, 3, 'Samsung Galaxy A55 (8/256GB)', 'samsung-galaxy-a55-8-256gb', 'SKU14514', 'Genuine samsung galaxy a55 (8/256gb) with warranty and fast delivery across Bangladesh.', '<p>Samsung Galaxy A55 (8/256GB) — quality guaranteed by TechWorld Store.</p><ul><li>100% original product</li><li>7 days easy return</li><li>Fast delivery across Bangladesh</li></ul>', 54990.00, 51990.00, 47000.00, 22, NULL, 'active', NULL, 0, 0, 1572, 7, 4.40, 1093, '2026-11-21 18:12:30', '2026-12-15 18:12:32'),
(10, 1, 11, 6, 'Redmi Note 13 (6/128GB)', 'redmi-note-13-6-128gb', 'SKU37968', 'Genuine redmi note 13 (6/128gb) with warranty and fast delivery across Bangladesh.', '<p>Redmi Note 13 (6/128GB) — quality guaranteed by TechWorld Store.</p><ul><li>100% original product</li><li>7 days easy return</li><li>Fast delivery across Bangladesh</li></ul>', 24990.00, NULL, 21000.00, 35, NULL, 'active', NULL, 0, 0, 2462, 4, 4.30, 1214, '2026-11-29 18:12:30', '2026-12-15 18:12:32'),
(11, 2, 16, 13, 'Men\'s Winter Jacket', 'men-s-winter-jacket', 'SKU72816', 'Genuine men\'s winter jacket with warranty and fast delivery across Bangladesh.', '<p>Men\'s Winter Jacket — quality guaranteed by Fashion Hub.</p><ul><li>100% original product</li><li>7 days easy return</li><li>Fast delivery across Bangladesh</li></ul>', 3290.00, NULL, 1700.00, 45, NULL, 'active', NULL, 0, 0, 3786, 7, 4.20, 270, '2026-12-14 18:12:30', '2026-12-19 18:41:15'),
(12, 2, 17, 13, 'Women\'s Party Dress', 'women-s-party-dress', 'SKU25033', 'Genuine women\'s party dress with warranty and fast delivery across Bangladesh.', '<p>Women\'s Party Dress — quality guaranteed by Fashion Hub.</p><ul><li>100% original product</li><li>7 days easy return</li><li>Fast delivery across Bangladesh</li></ul>', 2990.00, NULL, 1500.00, 30, NULL, 'active', NULL, 1, 0, 283, 4, 4.40, 1150, '2026-11-24 18:12:30', '2026-12-15 18:12:32'),
(13, 2, 16, 7, 'Men\'s Sports Shoes', 'men-s-sports-shoes', 'SKU99578', 'Genuine men\'s sports shoes with warranty and fast delivery across Bangladesh.', '<p>Men\'s Sports Shoes — quality guaranteed by Fashion Hub.</p><ul><li>100% original product</li><li>7 days easy return</li><li>Fast delivery across Bangladesh</li></ul>', 2490.00, NULL, 1500.00, 55, NULL, 'active', NULL, 0, 0, 133, 8, 4.20, 287, '2026-11-12 18:12:30', '2026-12-15 18:12:32'),
(14, 2, 16, 13, 'Cotton Panjabi (Eid Edition)', 'cotton-panjabi-eid-edition', 'SKU50695', 'Genuine cotton panjabi (eid edition) with warranty and fast delivery across Bangladesh.', '<p>Cotton Panjabi (Eid Edition) — quality guaranteed by Fashion Hub.</p><ul><li>100% original product</li><li>7 days easy return</li><li>Fast delivery across Bangladesh</li></ul>', 1990.00, 1590.00, 900.00, 70, NULL, 'active', NULL, 0, 0, 1569, 6, 4.00, 1096, '2026-11-26 18:12:30', '2026-12-15 18:12:32'),
(15, 2, 17, 13, 'Embroidered Salwar Kameez', 'embroidered-salwar-kameez', 'SKU73468', 'Genuine embroidered salwar kameez with warranty and fast delivery across Bangladesh.', '<p>Embroidered Salwar Kameez — quality guaranteed by Fashion Hub.</p><ul><li>100% original product</li><li>7 days easy return</li><li>Fast delivery across Bangladesh</li></ul>', 3490.00, 2990.00, 1800.00, 40, NULL, 'active', NULL, 0, 0, 3164, 6, 4.20, 811, '2026-12-04 18:12:30', '2026-12-15 18:12:32'),
(16, 2, 16, 8, 'Adidas Training T-Shirt', 'adidas-training-t-shirt', 'SKU14943', 'Genuine adidas training t-shirt with warranty and fast delivery across Bangladesh.', '<p>Adidas Training T-Shirt — quality guaranteed by Fashion Hub.</p><ul><li>100% original product</li><li>7 days easy return</li><li>Fast delivery across Bangladesh</li></ul>', 1490.00, NULL, 800.00, 100, NULL, 'active', NULL, 0, 0, 1035, 12, 4.10, 722, '2026-12-03 18:12:30', '2026-12-15 18:12:32'),
(17, 4, 14, 5, 'Casio Analog Watch', 'casio-analog-watch', 'SKU80211', 'Genuine casio analog watch with warranty and fast delivery across Bangladesh.', '<p>Casio Analog Watch — quality guaranteed by Gadget Point.</p><ul><li>100% original product</li><li>7 days easy return</li><li>Fast delivery across Bangladesh</li></ul>', 2190.00, NULL, 1300.00, 50, NULL, 'active', NULL, 0, 0, 2985, 5, 4.80, 152, '2026-11-10 18:12:30', '2026-12-15 18:12:32'),
(18, 4, 15, 13, 'Laptop Backpack', 'laptop-backpack', 'SKU51415', 'Genuine laptop backpack with warranty and fast delivery across Bangladesh.', '<p>Laptop Backpack — quality guaranteed by Gadget Point.</p><ul><li>100% original product</li><li>7 days easy return</li><li>Fast delivery across Bangladesh</li></ul>', 1790.00, NULL, 900.00, 65, NULL, 'active', NULL, 0, 0, 3097, 7, 4.80, 266, '2026-12-04 18:12:30', '2026-12-15 18:12:32'),
(19, 3, 18, 11, 'Smart Blender 1.5L', 'smart-blender-1-5l', 'SKU32547', 'Genuine smart blender 1.5l with warranty and fast delivery across Bangladesh.', '<p>Smart Blender 1.5L — quality guaranteed by Home Living BD.</p><ul><li>100% original product</li><li>7 days easy return</li><li>Fast delivery across Bangladesh</li></ul>', 5290.00, 4490.00, 3200.00, 25, NULL, 'active', NULL, 1, 0, 3589, 0, 4.70, 894, '2026-11-17 18:12:30', '2026-12-15 18:12:30'),
(20, 3, 18, 11, 'Electric Kettle 1.8L', 'electric-kettle-1-8l', 'SKU52420', 'Genuine electric kettle 1.8l with warranty and fast delivery across Bangladesh.', '<p>Electric Kettle 1.8L — quality guaranteed by Home Living BD.</p><ul><li>100% original product</li><li>7 days easy return</li><li>Fast delivery across Bangladesh</li></ul>', 1890.00, NULL, 1000.00, 60, NULL, 'active', NULL, 0, 0, 2993, 11, 4.10, 1237, '2026-12-05 18:12:30', '2026-12-15 18:12:32'),
(21, 3, 19, 13, 'Wooden Study Chair', 'wooden-study-chair', 'SKU74118', 'Genuine wooden study chair with warranty and fast delivery across Bangladesh.', '<p>Wooden Study Chair — quality guaranteed by Home Living BD.</p><ul><li>100% original product</li><li>7 days easy return</li><li>Fast delivery across Bangladesh</li></ul>', 7490.00, 6490.00, 4300.00, 15, NULL, 'active', NULL, 0, 0, 2124, 12, 4.00, 570, '2026-12-15 18:12:30', '2026-12-15 18:12:32'),
(22, 3, 19, 13, 'Modern Floor Lamp', 'modern-floor-lamp', 'SKU78709', 'Genuine modern floor lamp with warranty and fast delivery across Bangladesh.', '<p>Modern Floor Lamp — quality guaranteed by Home Living BD.</p><ul><li>100% original product</li><li>7 days easy return</li><li>Fast delivery across Bangladesh</li></ul>', 3490.00, NULL, 1900.00, 28, NULL, 'active', NULL, 0, 0, 1267, 7, 4.60, 1181, '2026-11-23 18:12:30', '2026-12-15 18:12:32'),
(23, 3, 18, 13, 'Non-stick Cookware Set (7 pcs)', 'non-stick-cookware-set-7-pcs', 'SKU88337', 'Genuine non-stick cookware set (7 pcs) with warranty and fast delivery across Bangladesh.', '<p>Non-stick Cookware Set (7 pcs) — quality guaranteed by Home Living BD.</p><ul><li>100% original product</li><li>7 days easy return</li><li>Fast delivery across Bangladesh</li></ul>', 4990.00, 3990.00, 2600.00, 33, NULL, 'active', NULL, 1, 0, 714, 5, 4.10, 71, '2026-11-16 18:12:30', '2026-12-15 18:12:32'),
(24, 3, 4, 13, 'Memory Foam Pillow', 'memory-foam-pillow', 'SKU62480', 'Genuine memory foam pillow with warranty and fast delivery across Bangladesh.', '<p>Memory Foam Pillow — quality guaranteed by Home Living BD.</p><ul><li>100% original product</li><li>7 days easy return</li><li>Fast delivery across Bangladesh</li></ul>', 1290.00, NULL, 600.00, 80, NULL, 'active', NULL, 0, 0, 1760, 15, 4.20, 263, '2026-12-02 18:12:30', '2026-12-15 18:12:32'),
(25, 5, 20, 12, 'Perfume for Men 100ml', 'perfume-for-men-100ml', 'SKU99476', 'Genuine perfume for men 100ml with warranty and fast delivery across Bangladesh.', '<p>Perfume for Men 100ml — quality guaranteed by Beauty Mart.</p><ul><li>100% original product</li><li>7 days easy return</li><li>Fast delivery across Bangladesh</li></ul>', 1490.00, NULL, 800.00, 75, NULL, 'active', NULL, 0, 0, 437, 3, 4.20, 753, '2026-11-26 18:12:30', '2026-12-15 18:12:32'),
(26, 5, 20, 13, 'Vitamin C Face Serum', 'vitamin-c-face-serum', 'SKU82314', 'Genuine vitamin c face serum with warranty and fast delivery across Bangladesh.', '<p>Vitamin C Face Serum — quality guaranteed by Beauty Mart.</p><ul><li>100% original product</li><li>7 days easy return</li><li>Fast delivery across Bangladesh</li></ul>', 1190.00, 890.00, 450.00, 110, NULL, 'active', NULL, 1, 0, 612, 10, 4.40, 990, '2026-11-05 18:12:30', '2026-12-15 18:12:32'),
(27, 5, 20, 11, 'Hair Dryer 2000W', 'hair-dryer-2000w', 'SKU67559', 'Genuine hair dryer 2000w with warranty and fast delivery across Bangladesh.', '<p>Hair Dryer 2000W — quality guaranteed by Beauty Mart.</p><ul><li>100% original product</li><li>7 days easy return</li><li>Fast delivery across Bangladesh</li></ul>', 2490.00, 1990.00, 1300.00, 40, NULL, 'active', NULL, 0, 0, 2409, 7, 4.70, 501, '2026-11-29 18:12:30', '2026-12-15 18:12:32'),
(28, 5, 5, 13, 'Herbal Shampoo 500ml', 'herbal-shampoo-500ml', 'SKU73924', 'Genuine herbal shampoo 500ml with warranty and fast delivery across Bangladesh.', '<p>Herbal Shampoo 500ml — quality guaranteed by Beauty Mart.</p><ul><li>100% original product</li><li>7 days easy return</li><li>Fast delivery across Bangladesh</li></ul>', 590.00, NULL, 280.00, 200, NULL, 'active', NULL, 0, 0, 756, 4, 4.30, 426, '2026-11-25 18:12:30', '2026-12-15 18:12:32'),
(29, 5, 21, 13, 'Yoga Mat (6mm)', 'yoga-mat-6mm', 'SKU24607', 'Genuine yoga mat (6mm) with warranty and fast delivery across Bangladesh.', '<p>Yoga Mat (6mm) — quality guaranteed by Beauty Mart.</p><ul><li>100% original product</li><li>7 days easy return</li><li>Fast delivery across Bangladesh</li></ul>', 1290.00, 990.00, 500.00, 85, NULL, 'active', NULL, 0, 0, 2855, 7, 4.70, 947, '2026-11-20 18:12:30', '2026-12-15 18:12:32'),
(30, 5, 21, 8, 'Football (Size 5)', 'football-size-5', 'SKU43664', 'Genuine football (size 5) with warranty and fast delivery across Bangladesh.', '<p>Football (Size 5) — quality guaranteed by Beauty Mart.</p><ul><li>100% original product</li><li>7 days easy return</li><li>Fast delivery across Bangladesh</li></ul>', 1790.00, NULL, 950.00, 60, NULL, 'active', NULL, 0, 0, 2020, 6, 4.70, 782, '2026-12-01 18:12:30', '2026-12-15 18:12:32'),
(31, 5, 21, 13, 'Cricket Bat (English Willow)', 'cricket-bat-english-willow', 'SKU42052', 'Genuine cricket bat (english willow) with warranty and fast delivery across Bangladesh.', '<p>Cricket Bat (English Willow) — quality guaranteed by Beauty Mart.</p><ul><li>100% original product</li><li>7 days easy return</li><li>Fast delivery across Bangladesh</li></ul>', 6990.00, 5990.00, 4200.00, 12, NULL, 'active', NULL, 0, 0, 647, 3, 4.00, 284, '2026-11-13 18:12:30', '2026-12-15 18:12:32'),
(32, 1, 3, 13, 'Smartphone Tripod Stand', 'smartphone-tripod-stand', 'SKU46114', 'Genuine smartphone tripod stand with warranty and fast delivery across Bangladesh.', '<p>Smartphone Tripod Stand — quality guaranteed by TechWorld Store.</p><ul><li>100% original product</li><li>7 days easy return</li><li>Fast delivery across Bangladesh</li></ul>', 890.00, NULL, 400.00, 140, NULL, 'active', NULL, 0, 0, 2781, 4, 4.60, 327, '2026-12-03 18:12:30', '2026-12-15 18:12:32'),
(33, 4, 3, 10, 'USB-C Fast Charger 65W', 'usb-c-fast-charger-65w', 'SKU48306', 'Genuine usb-c fast charger 65w with warranty and fast delivery across Bangladesh.', '<p>USB-C Fast Charger 65W — quality guaranteed by Gadget Point.</p><ul><li>100% original product</li><li>7 days easy return</li><li>Fast delivery across Bangladesh</li></ul>', 2490.00, 1990.00, 1100.00, 95, NULL, 'active', NULL, 0, 0, 547, 6, 4.60, 720, '2026-11-15 18:12:30', '2026-12-15 18:12:32'),
(34, 4, 13, 1, 'Bluetooth Speaker (Waterproof)', 'bluetooth-speaker-waterproof', 'SKU80863', 'Genuine bluetooth speaker (waterproof) with warranty and fast delivery across Bangladesh.', '<p>Bluetooth Speaker (Waterproof) — quality guaranteed by Gadget Point.</p><ul><li>100% original product</li><li>7 days easy return</li><li>Fast delivery across Bangladesh</li></ul>', 5990.00, 4990.00, 3500.00, 38, NULL, 'active', NULL, 1, 0, 1772, 5, 4.50, 477, '2026-11-09 18:12:30', '2026-12-15 18:12:32'),
(35, 3, 8, 13, 'Notebook Set (A5, 5 pcs)', 'notebook-set-a5-5-pcs', 'SKU36726', 'Genuine notebook set (a5, 5 pcs) with warranty and fast delivery across Bangladesh.', '<p>Notebook Set (A5, 5 pcs) — quality guaranteed by Home Living BD.</p><ul><li>100% original product</li><li>7 days easy return</li><li>Fast delivery across Bangladesh</li></ul>', 490.00, NULL, 220.00, 300, NULL, 'active', NULL, 0, 0, 765, 8, 4.40, 322, '2026-12-12 18:12:30', '2026-12-19 22:23:21'),
(36, 3, 9, 13, 'Kids Building Blocks (250 pcs)', 'kids-building-blocks-250-pcs', 'SKU91012', 'Genuine kids building blocks (250 pcs) with warranty and fast delivery across Bangladesh.', '<p>Kids Building Blocks (250 pcs) — quality guaranteed by Home Living BD.</p><ul><li>100% original product</li><li>7 days easy return</li><li>Fast delivery across Bangladesh</li></ul>', 1490.00, 1190.00, 650.00, 50, NULL, 'active', NULL, 0, 0, 1192, 5, 4.20, 151, '2026-11-29 18:12:30', '2026-12-15 18:12:32'),
(37, 3, 10, 13, 'Car Phone Holder', 'car-phone-holder', 'SKU15677', 'Genuine car phone holder with warranty and fast delivery across Bangladesh.', '<p>Car Phone Holder — quality guaranteed by Home Living BD.</p><ul><li>100% original product</li><li>7 days easy return</li><li>Fast delivery across Bangladesh</li></ul>', 690.00, NULL, 300.00, 120, NULL, 'active', NULL, 0, 0, 1627, 2, 4.40, 1049, '2026-12-03 18:12:30', '2026-12-15 18:12:32'),
(38, 1, 6, 13, 'Blood Pressure Monitor', 'blood-pressure-monitor', 'SKU69209', 'Genuine blood pressure monitor with warranty and fast delivery across Bangladesh.', '<p>Blood Pressure Monitor — quality guaranteed by TechWorld Store.</p><ul><li>100% original product</li><li>7 days easy return</li><li>Fast delivery across Bangladesh</li></ul>', 3290.00, 2790.00, 1900.00, 26, NULL, 'active', NULL, 0, 0, 717, 4, 4.10, 313, '2026-11-28 18:12:30', '2026-12-15 18:12:32'),
(39, 2, 17, NULL, 'Handloom Cotton Saree', 'handloom-cotton-saree', NULL, 'Pending approval demo product.', '<p>Waiting for super admin approval.</p>', 2590.00, NULL, 1400.00, 20, NULL, 'active', NULL, 0, 0, 1, 0, 0.00, 0, '2026-12-15 18:12:30', '2026-12-19 22:23:35');

-- --------------------------------------------------------

--
-- Table structure for table `product_images`
--

CREATE TABLE `product_images` (
  `id` int(10) UNSIGNED NOT NULL,
  `product_id` int(10) UNSIGNED NOT NULL,
  `image` varchar(255) NOT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `reviews`
--

CREATE TABLE `reviews` (
  `id` int(10) UNSIGNED NOT NULL,
  `product_id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL,
  `rating` tinyint(3) UNSIGNED NOT NULL,
  `comment` text DEFAULT NULL,
  `status` enum('approved','hidden') NOT NULL DEFAULT 'approved',
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `reviews`
--

INSERT INTO `reviews` (`id`, `product_id`, `user_id`, `rating`, `comment`, `status`, `created_at`) VALUES
(1, 1, 7, 4, 'Very happy with this purchase.', 'approved', '2026-12-15 18:12:32'),
(2, 2, 7, 4, 'Great quality, exactly as described!', 'approved', '2026-12-15 18:12:32'),
(3, 3, 7, 5, 'Value for money. Recommended seller.', 'approved', '2026-12-15 18:12:32'),
(4, 3, 8, 5, 'Value for money. Recommended seller.', 'approved', '2026-12-15 18:12:32'),
(5, 3, 9, 5, 'Very happy with this purchase.', 'approved', '2026-12-15 18:12:32'),
(6, 4, 7, 4, 'Very happy with this purchase.', 'approved', '2026-12-15 18:12:32'),
(7, 5, 7, 5, 'Fast delivery and well packed.', 'approved', '2026-12-15 18:12:32'),
(8, 5, 8, 5, 'Very happy with this purchase.', 'approved', '2026-12-15 18:12:32'),
(9, 5, 9, 5, 'Great quality, exactly as described!', 'approved', '2026-12-15 18:12:32'),
(10, 6, 7, 5, 'Very happy with this purchase.', 'approved', '2026-12-15 18:12:32'),
(11, 6, 8, 4, 'Very happy with this purchase.', 'approved', '2026-12-15 18:12:32'),
(12, 6, 9, 4, 'Value for money. Recommended seller.', 'approved', '2026-12-15 18:12:32'),
(13, 7, 7, 5, 'Very happy with this purchase.', 'approved', '2026-12-15 18:12:32'),
(14, 7, 8, 5, 'Great quality, exactly as described!', 'approved', '2026-12-15 18:12:32'),
(15, 7, 9, 4, 'Very happy with this purchase.', 'approved', '2026-12-15 18:12:32'),
(16, 8, 7, 4, 'Very happy with this purchase.', 'approved', '2026-12-15 18:12:32'),
(17, 9, 7, 4, 'Value for money. Recommended seller.', 'approved', '2026-12-15 18:12:32'),
(18, 9, 8, 4, 'Fast delivery and well packed.', 'approved', '2026-12-15 18:12:32'),
(19, 9, 9, 5, 'Great quality, exactly as described!', 'approved', '2026-12-15 18:12:32'),
(20, 10, 7, 5, 'Great quality, exactly as described!', 'approved', '2026-12-15 18:12:32'),
(21, 10, 8, 4, 'Fast delivery and well packed.', 'approved', '2026-12-15 18:12:32'),
(22, 11, 7, 5, 'Value for money. Recommended seller.', 'approved', '2026-12-15 18:12:32'),
(23, 11, 8, 4, 'Great quality, exactly as described!', 'approved', '2026-12-15 18:12:32'),
(24, 12, 7, 4, 'Great quality, exactly as described!', 'approved', '2026-12-15 18:12:32'),
(25, 12, 8, 4, 'Fast delivery and well packed.', 'approved', '2026-12-15 18:12:32'),
(26, 12, 9, 4, 'Very happy with this purchase.', 'approved', '2026-12-15 18:12:32'),
(27, 13, 7, 5, 'Fast delivery and well packed.', 'approved', '2026-12-15 18:12:32'),
(28, 13, 8, 5, 'Fast delivery and well packed.', 'approved', '2026-12-15 18:12:32'),
(29, 14, 7, 5, 'Fast delivery and well packed.', 'approved', '2026-12-15 18:12:32'),
(30, 14, 8, 5, 'Fast delivery and well packed.', 'approved', '2026-12-15 18:12:32');

-- --------------------------------------------------------

--
-- Table structure for table `settings`
--

CREATE TABLE `settings` (
  `k` varchar(100) NOT NULL,
  `v` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `settings`
--

INSERT INTO `settings` (`k`, `v`) VALUES
('bank_details', 'Bank: Example Bank Ltd, A/C: 0000 0000 0000, Name: Multi Shop'),
('bkash_number', '01700-000000'),
('brand_sub', 'Multi-Vendor E-Commerce'),
('currency_symbol', '৳'),
('default_commission', '10'),
('flash_sale_ends_at', '2026-12-18 18:12:29'),
('footer_about', 'A trusted multi-vendor marketplace in Bangladesh. Shop from multiple verified sellers with confidence.'),
('free_shipping_over', '5000'),
('mail_from', 'artsbd.com@gmail.com'),
('min_payout', '500'),
('nagad_number', '01800-000000'),
('payment_methods', 'cod,bkash,nagad'),
('require_product_approval', '1'),
('shipping_inside', '60'),
('shipping_outside', '120'),
('site_logo', 'mimshop-logo.png'),
('site_name', 'Mim Shop'),
('site_url', 'http://localhost/e-commerce'),
('smtp_encryption', 'tls'),
('smtp_host', 'smtp.gmail.com'),
('smtp_pass', 'pvcelqphogjwchxb'),
('smtp_port', '587'),
('smtp_user', 'artsbd.com@gmail.com'),
('social_facebook', '#'),
('social_instagram', '#'),
('social_tiktok', '#'),
('social_youtube', '#'),
('tagline_top', 'Multi-Vendor Marketplace'),
('tagline_top2', 'Shop from Verified Sellers'),
('vendor_registration', '1');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(10) UNSIGNED NOT NULL,
  `role` enum('admin','vendor','customer') NOT NULL,
  `name` varchar(120) NOT NULL,
  `email` varchar(190) NOT NULL,
  `phone` varchar(30) DEFAULT NULL,
  `password_hash` varchar(255) NOT NULL,
  `password_reset_required` tinyint(1) NOT NULL DEFAULT 0,
  `status` enum('active','suspended') NOT NULL DEFAULT 'active',
  `address` text DEFAULT NULL,
  `city` varchar(80) DEFAULT NULL,
  `last_login` datetime DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `profile_image` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `role`, `name`, `email`, `phone`, `password_hash`, `password_reset_required`, `status`, `address`, `city`, `last_login`, `created_at`, `profile_image`) VALUES
(1, 'admin', 'Jahid', 'mdjhk19@gmail.com', NULL, '$2y$10$jtyPojcOK7dAuAeUMCT96ujRP1sbZlTzohreRkbGDNgMaH/LeLdoy', 0, 'active', NULL, NULL, '2026-12-19 21:48:26', '2026-12-15 18:12:29', '8ea624f8512d1a11c0bf44d1.jpg'),
(2, 'vendor', 'Rahim Uddin', 'techworld@demo.test', '01714334694', '$2y$10$DceEW7rtuL/Dx0USg/CRGeFlJrBjbxyZZVzAnN5xngpCWV/J1rrfy', 1, 'active', NULL, 'Dhaka', NULL, '2026-12-15 18:12:30', NULL),
(3, 'vendor', 'Nusrat Jahan', 'fashionhub@demo.test', '01715257175', '$2y$10$aBEUDNb0HJWel2h1f1llS.658o5CYNMvPAniXKQzXz43qh2JeUITS', 1, 'active', NULL, 'Chattogram', NULL, '2026-12-15 18:12:30', NULL),
(4, 'vendor', 'Karim Hossain', 'homeliving@demo.test', '01717999110', '$2y$10$LlW3jQM2cGn1h8HqB/E1T.7BdFqzC6OMdEqd7TKhZHxmaGyMu77d2', 1, 'active', NULL, 'Dhaka', NULL, '2026-12-15 18:12:30', NULL),
(5, 'vendor', 'Sabbir Ahmed', 'gadgetpoint@demo.test', '01718625819', '$2y$10$vkojzUFbOOLcHPcB1kJ6DOZ57p49xC4gNr3e6Db7Mi/1gTU300bGO', 1, 'active', NULL, 'Sylhet', NULL, '2026-12-15 18:12:30', NULL),
(6, 'vendor', 'Tania Rahman', 'beautymart@demo.test', '01718198450', '$2y$10$/0XAJeVPlFbkk.hj15DPruVVJuTpwiCHRXytiFFhikocsXLCgJJBe', 1, 'active', NULL, 'Dhaka', NULL, '2026-12-15 18:12:30', NULL),
(7, 'customer', 'Ayesha Siddika', 'customer1@demo.test', '01811569314', '$2y$10$3y61gFbmHDjdkLF9FSBKTef6d4i5IqPHqMDjH3wFcB.8hn8ZnZK9i', 1, 'active', 'House 43, Road 9, Dhaka', 'Dhaka', NULL, '2026-12-15 18:12:30', NULL),
(8, 'customer', 'Mahmudul Hasan', 'customer2@demo.test', '01817068059', '$2y$10$XCYyU.Q/2OQ8Es1f9RdW6e8buF06wwNeIAQr.Q5rkBSrm3bUKgM7.', 1, 'active', 'House 61, Road 20, Dhaka', 'Dhaka', NULL, '2026-12-15 18:12:30', NULL),
(9, 'customer', 'Farhana Akter', 'customer3@demo.test', '01813368713', '$2y$10$5CQC1OlGIKzu157i0VJkDuV/YUtPTObwL59hthU6bolV7vdSI1Y8C', 1, 'active', 'House 56, Road 18, Dhaka', 'Dhaka', NULL, '2026-12-15 18:12:30', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `vendors`
--

CREATE TABLE `vendors` (
  `id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL,
  `application_id` int(10) UNSIGNED DEFAULT NULL,
  `store_name` varchar(150) NOT NULL,
  `slug` varchar(160) NOT NULL,
  `logo` varchar(255) DEFAULT NULL,
  `banner` varchar(255) DEFAULT NULL,
  `tagline` varchar(190) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `phone` varchar(30) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `city` varchar(80) DEFAULT NULL,
  `commission_rate` decimal(5,2) NOT NULL DEFAULT 10.00,
  `status` enum('active','suspended') NOT NULL DEFAULT 'active',
  `is_verified` tinyint(1) NOT NULL DEFAULT 1,
  `is_featured` tinyint(1) NOT NULL DEFAULT 0,
  `rating_avg` decimal(3,2) NOT NULL DEFAULT 0.00,
  `rating_count` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `icon` varchar(40) DEFAULT NULL,
  `color` varchar(9) DEFAULT NULL,
  `payout_method` varchar(30) DEFAULT NULL,
  `payout_account` varchar(120) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `vendors`
--

INSERT INTO `vendors` (`id`, `user_id`, `application_id`, `store_name`, `slug`, `logo`, `banner`, `tagline`, `description`, `phone`, `address`, `city`, `commission_rate`, `status`, `is_verified`, `is_featured`, `rating_avg`, `rating_count`, `icon`, `color`, `payout_method`, `payout_account`, `created_at`) VALUES
(1, 2, NULL, 'TechWorld Store', 'techworld-store', NULL, NULL, 'Trusted seller on Multi Shop', 'TechWorld Store offers genuine products with fast delivery and easy returns.', NULL, NULL, 'Dhaka', 9.00, 'active', 1, 1, 4.90, 2400, 'bi-shop-window', '#6d28d9', 'bkash', '01711-000000', '2026-12-15 18:12:30'),
(2, 3, NULL, 'Fashion Hub', 'fashion-hub', NULL, NULL, 'Trusted seller on Multi Shop', 'Fashion Hub offers genuine products with fast delivery and easy returns.', NULL, NULL, 'Chattogram', 12.00, 'active', 1, 1, 4.80, 1900, 'bi-person-arms-up', '#e11d48', 'bkash', '01711-000000', '2026-12-15 18:12:30'),
(3, 4, NULL, 'Home Living BD', 'home-living-bd', NULL, NULL, 'Trusted seller on Multi Shop', 'Home Living BD offers genuine products with fast delivery and easy returns.', NULL, NULL, 'Dhaka', 10.00, 'active', 1, 1, 4.70, 3100, 'bi-cup-hot', '#0891b2', 'bkash', '01711-000000', '2026-12-15 18:12:30'),
(4, 5, NULL, 'Gadget Point', 'gadget-point', NULL, NULL, 'Trusted seller on Multi Shop', 'Gadget Point offers genuine products with fast delivery and easy returns.', NULL, NULL, 'Sylhet', 8.00, 'active', 1, 1, 4.80, 1600, 'bi-truck', '#1e293b', 'bkash', '01711-000000', '2026-12-15 18:12:30'),
(5, 6, NULL, 'Beauty Mart', 'beauty-mart', NULL, NULL, 'Trusted seller on Multi Shop', 'Beauty Mart offers genuine products with fast delivery and easy returns.', NULL, NULL, 'Dhaka', 12.00, 'active', 1, 1, 4.70, 2200, 'bi-flower2', '#db2777', 'bkash', '01711-000000', '2026-12-15 18:12:30');

-- --------------------------------------------------------

--
-- Table structure for table `vendor_applications`
--

CREATE TABLE `vendor_applications` (
  `id` int(10) UNSIGNED NOT NULL,
  `ref` varchar(20) NOT NULL,
  `owner_name` varchar(120) NOT NULL,
  `email` varchar(190) NOT NULL,
  `phone` varchar(30) NOT NULL,
  `store_name` varchar(150) NOT NULL,
  `category_interest` varchar(150) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `city` varchar(80) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `nid_front` varchar(255) DEFAULT NULL,
  `nid_back` varchar(255) DEFAULT NULL,
  `trade_license` varchar(255) DEFAULT NULL,
  `status` enum('pending','approved','rejected') NOT NULL DEFAULT 'pending',
  `admin_note` text DEFAULT NULL,
  `reviewed_by` int(10) UNSIGNED DEFAULT NULL,
  `reviewed_at` datetime DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `vendor_applications`
--

INSERT INTO `vendor_applications` (`id`, `ref`, `owner_name`, `email`, `phone`, `store_name`, `category_interest`, `address`, `city`, `description`, `nid_front`, `nid_back`, `trade_license`, `status`, `admin_note`, `reviewed_by`, `reviewed_at`, `created_at`) VALUES
(1, 'APP-DEMO01', 'Shamim Reza', 'shamim.reza@demo.test', '01755000111', 'Reza Electronics', 'Electronics, Mobiles', 'Mirpur 10, Dhaka', 'Dhaka', 'We sell genuine mobile accessories and small electronics. 5 years of offline retail experience.', NULL, NULL, NULL, 'pending', NULL, NULL, NULL, '2026-12-15 18:12:32');

-- --------------------------------------------------------

--
-- Table structure for table `vendor_expenses`
--

CREATE TABLE `vendor_expenses` (
  `id` int(10) UNSIGNED NOT NULL,
  `vendor_id` int(10) UNSIGNED NOT NULL,
  `title` varchar(150) NOT NULL,
  `category` varchar(50) NOT NULL DEFAULT 'Other',
  `amount` decimal(12,2) NOT NULL,
  `expense_date` date NOT NULL,
  `note` varchar(255) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `vendor_expenses`
--

INSERT INTO `vendor_expenses` (`id`, `vendor_id`, `title`, `category`, `amount`, `expense_date`, `note`, `created_at`) VALUES
(1, 1, 'Marketing cost', 'Marketing', 6342.00, '2026-10-23', NULL, '2026-12-15 18:12:32'),
(2, 1, 'Packaging cost', 'Packaging', 4863.00, '2026-11-16', NULL, '2026-12-15 18:12:32'),
(3, 1, 'Rent cost', 'Rent', 7748.00, '2026-11-29', NULL, '2026-12-15 18:12:32'),
(4, 1, 'Staff cost', 'Staff', 4572.00, '2026-11-03', NULL, '2026-12-15 18:12:32'),
(5, 1, 'Delivery cost', 'Delivery', 6981.00, '2026-12-11', NULL, '2026-12-15 18:12:32'),
(6, 1, 'Utilities cost', 'Utilities', 6765.00, '2026-11-02', NULL, '2026-12-15 18:12:32'),
(7, 1, 'Marketing cost', 'Marketing', 8185.00, '2026-11-03', NULL, '2026-12-15 18:12:32'),
(8, 1, 'Packaging cost', 'Packaging', 6196.00, '2026-10-23', NULL, '2026-12-15 18:12:32'),
(9, 1, 'Rent cost', 'Rent', 8589.00, '2026-11-15', NULL, '2026-12-15 18:12:32'),
(10, 1, 'Staff cost', 'Staff', 6153.00, '2026-12-02', NULL, '2026-12-15 18:12:32'),
(11, 2, 'Marketing cost', 'Marketing', 27860.00, '2026-12-03', NULL, '2026-12-15 18:12:32'),
(12, 2, 'Packaging cost', 'Packaging', 29500.00, '2026-11-17', NULL, '2026-12-15 18:12:32'),
(13, 2, 'Rent cost', 'Rent', 35129.00, '2026-12-07', NULL, '2026-12-15 18:12:32'),
(14, 2, 'Staff cost', 'Staff', 7519.00, '2026-10-26', NULL, '2026-12-15 18:12:32'),
(15, 2, 'Delivery cost', 'Delivery', 7307.00, '2026-11-26', NULL, '2026-12-15 18:12:32'),
(16, 2, 'Utilities cost', 'Utilities', 4174.00, '2026-11-03', NULL, '2026-12-15 18:12:32'),
(17, 2, 'Marketing cost', 'Marketing', 2102.00, '2026-11-14', NULL, '2026-12-15 18:12:32'),
(18, 2, 'Packaging cost', 'Packaging', 1591.00, '2026-11-03', NULL, '2026-12-15 18:12:32'),
(19, 2, 'Rent cost', 'Rent', 7214.00, '2026-11-10', NULL, '2026-12-15 18:12:32'),
(20, 2, 'Staff cost', 'Staff', 8336.00, '2026-11-23', NULL, '2026-12-15 18:12:32'),
(21, 3, 'Marketing cost', 'Marketing', 4956.00, '2026-12-10', NULL, '2026-12-15 18:12:32'),
(22, 3, 'Packaging cost', 'Packaging', 3428.00, '2026-10-28', NULL, '2026-12-15 18:12:32'),
(23, 3, 'Rent cost', 'Rent', 4070.00, '2026-11-26', NULL, '2026-12-15 18:12:32'),
(24, 3, 'Staff cost', 'Staff', 7273.00, '2026-10-30', NULL, '2026-12-15 18:12:32'),
(25, 3, 'Delivery cost', 'Delivery', 3413.00, '2026-11-06', NULL, '2026-12-15 18:12:32'),
(26, 3, 'Utilities cost', 'Utilities', 6803.00, '2026-11-17', NULL, '2026-12-15 18:12:32'),
(27, 3, 'Marketing cost', 'Marketing', 2618.00, '2026-10-22', NULL, '2026-12-15 18:12:32'),
(28, 3, 'Packaging cost', 'Packaging', 8080.00, '2026-12-14', NULL, '2026-12-15 18:12:32'),
(29, 3, 'Rent cost', 'Rent', 5612.00, '2026-11-24', NULL, '2026-12-15 18:12:32'),
(30, 3, 'Staff cost', 'Staff', 3724.00, '2026-10-27', NULL, '2026-12-15 18:12:32'),
(31, 4, 'Marketing cost', 'Marketing', 7582.00, '2026-12-03', NULL, '2026-12-15 18:12:32'),
(32, 4, 'Packaging cost', 'Packaging', 6166.00, '2026-11-22', NULL, '2026-12-15 18:12:32'),
(33, 4, 'Rent cost', 'Rent', 6509.00, '2026-12-14', NULL, '2026-12-15 18:12:32'),
(34, 4, 'Staff cost', 'Staff', 5199.00, '2026-11-30', NULL, '2026-12-15 18:12:32'),
(35, 4, 'Delivery cost', 'Delivery', 6583.00, '2026-11-23', NULL, '2026-12-15 18:12:32'),
(36, 4, 'Utilities cost', 'Utilities', 1759.00, '2026-12-08', NULL, '2026-12-15 18:12:32'),
(37, 4, 'Marketing cost', 'Marketing', 7566.00, '2026-12-09', NULL, '2026-12-15 18:12:32'),
(38, 4, 'Packaging cost', 'Packaging', 2677.00, '2026-12-01', NULL, '2026-12-15 18:12:32'),
(39, 4, 'Rent cost', 'Rent', 6978.00, '2026-11-08', NULL, '2026-12-15 18:12:32'),
(40, 4, 'Staff cost', 'Staff', 3489.00, '2026-11-24', NULL, '2026-12-15 18:12:32'),
(41, 5, 'Marketing cost', 'Marketing', 8133.00, '2026-12-04', NULL, '2026-12-15 18:12:32'),
(42, 5, 'Packaging cost', 'Packaging', 5519.00, '2026-12-10', NULL, '2026-12-15 18:12:32'),
(43, 5, 'Rent cost', 'Rent', 7068.00, '2026-11-21', NULL, '2026-12-15 18:12:32'),
(44, 5, 'Staff cost', 'Staff', 5537.00, '2026-12-04', NULL, '2026-12-15 18:12:32'),
(45, 5, 'Delivery cost', 'Delivery', 8761.00, '2026-11-22', NULL, '2026-12-15 18:12:32'),
(46, 5, 'Utilities cost', 'Utilities', 8110.00, '2026-11-21', NULL, '2026-12-15 18:12:32'),
(47, 5, 'Marketing cost', 'Marketing', 3503.00, '2026-11-24', NULL, '2026-12-15 18:12:32'),
(48, 5, 'Packaging cost', 'Packaging', 4055.00, '2026-12-11', NULL, '2026-12-15 18:12:32'),
(49, 5, 'Rent cost', 'Rent', 5451.00, '2026-11-27', NULL, '2026-12-15 18:12:32'),
(50, 5, 'Staff cost', 'Staff', 6543.00, '2026-11-06', NULL, '2026-12-15 18:12:32');

-- --------------------------------------------------------

--
-- Table structure for table `wishlists`
--

CREATE TABLE `wishlists` (
  `user_id` int(10) UNSIGNED NOT NULL,
  `product_id` int(10) UNSIGNED NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `activity_log`
--
ALTER TABLE `activity_log`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_created` (`created_at`);

--
-- Indexes for table `banners`
--
ALTER TABLE `banners`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `brands`
--
ALTER TABLE `brands`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`),
  ADD KEY `idx_parent` (`parent_id`);

--
-- Indexes for table `coupons`
--
ALTER TABLE `coupons`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `code` (`code`);

--
-- Indexes for table `email_log`
--
ALTER TABLE `email_log`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_created` (`created_at`);

--
-- Indexes for table `login_attempts`
--
ALTER TABLE `login_attempts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_ident` (`ident`,`created_at`);

--
-- Indexes for table `newsletter`
--
ALTER TABLE `newsletter`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `order_no` (`order_no`),
  ADD KEY `idx_customer` (`customer_id`),
  ADD KEY `idx_status` (`status`),
  ADD KEY `idx_created` (`created_at`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_order` (`order_id`),
  ADD KEY `idx_vendor` (`vendor_id`,`status`),
  ADD KEY `idx_product` (`product_id`);

--
-- Indexes for table `order_status_log`
--
ALTER TABLE `order_status_log`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_order` (`order_id`);

--
-- Indexes for table `pages`
--
ALTER TABLE `pages`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`);

--
-- Indexes for table `password_tokens`
--
ALTER TABLE `password_tokens`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_hash` (`token_hash`),
  ADD KEY `fk_pt_user` (`user_id`);

--
-- Indexes for table `payouts`
--
ALTER TABLE `payouts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_vendor` (`vendor_id`,`status`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`),
  ADD KEY `idx_vendor` (`vendor_id`),
  ADD KEY `idx_cat` (`category_id`),
  ADD KEY `idx_brand` (`brand_id`),
  ADD KEY `idx_status` (`status`);
ALTER TABLE `products` ADD FULLTEXT KEY `ft_search` (`name`,`short_desc`);

--
-- Indexes for table `product_images`
--
ALTER TABLE `product_images`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_product` (`product_id`);

--
-- Indexes for table `reviews`
--
ALTER TABLE `reviews`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_user_product` (`user_id`,`product_id`),
  ADD KEY `idx_product` (`product_id`);

--
-- Indexes for table `settings`
--
ALTER TABLE `settings`
  ADD PRIMARY KEY (`k`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `idx_role` (`role`);

--
-- Indexes for table `vendors`
--
ALTER TABLE `vendors`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `user_id` (`user_id`),
  ADD UNIQUE KEY `slug` (`slug`);

--
-- Indexes for table `vendor_applications`
--
ALTER TABLE `vendor_applications`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `ref` (`ref`),
  ADD KEY `idx_status` (`status`),
  ADD KEY `idx_email` (`email`);

--
-- Indexes for table `vendor_expenses`
--
ALTER TABLE `vendor_expenses`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_vendor_date` (`vendor_id`,`expense_date`);

--
-- Indexes for table `wishlists`
--
ALTER TABLE `wishlists`
  ADD PRIMARY KEY (`user_id`,`product_id`),
  ADD KEY `fk_wl_product` (`product_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `activity_log`
--
ALTER TABLE `activity_log`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `banners`
--
ALTER TABLE `banners`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `brands`
--
ALTER TABLE `brands`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `coupons`
--
ALTER TABLE `coupons`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `email_log`
--
ALTER TABLE `email_log`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `login_attempts`
--
ALTER TABLE `login_attempts`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT for table `newsletter`
--
ALTER TABLE `newsletter`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=91;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=185;

--
-- AUTO_INCREMENT for table `order_status_log`
--
ALTER TABLE `order_status_log`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=91;

--
-- AUTO_INCREMENT for table `pages`
--
ALTER TABLE `pages`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `password_tokens`
--
ALTER TABLE `password_tokens`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `payouts`
--
ALTER TABLE `payouts`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=40;

--
-- AUTO_INCREMENT for table `product_images`
--
ALTER TABLE `product_images`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `reviews`
--
ALTER TABLE `reviews`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `vendors`
--
ALTER TABLE `vendors`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `vendor_applications`
--
ALTER TABLE `vendor_applications`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `vendor_expenses`
--
ALTER TABLE `vendor_expenses`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=51;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `fk_oi_order` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `order_status_log`
--
ALTER TABLE `order_status_log`
  ADD CONSTRAINT `fk_osl_order` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `password_tokens`
--
ALTER TABLE `password_tokens`
  ADD CONSTRAINT `fk_pt_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `product_images`
--
ALTER TABLE `product_images`
  ADD CONSTRAINT `fk_pi_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `reviews`
--
ALTER TABLE `reviews`
  ADD CONSTRAINT `fk_rv_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `vendors`
--
ALTER TABLE `vendors`
  ADD CONSTRAINT `fk_vendor_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `wishlists`
--
ALTER TABLE `wishlists`
  ADD CONSTRAINT `fk_wl_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
