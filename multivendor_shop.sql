-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 08, 2026 at 01:44 PM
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
-- Database: `multivendor_shop`
--

-- --------------------------------------------------------

--
-- Table structure for table `approval_mail_log`
--

CREATE TABLE `approval_mail_log` (
  `id` int(11) NOT NULL,
  `vendor_id` int(11) NOT NULL,
  `sent` tinyint(4) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `name` varchar(80) NOT NULL,
  `image` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `image`) VALUES
(1, 'Electronics', NULL),
(2, 'Fashion', NULL),
(3, 'Food', NULL),
(4, 'Home & Living', NULL),
(5, 'Books', NULL),
(6, 'Beauty & Personal Care', NULL),
(7, 'Sports & Outdoors', NULL),
(8, 'Toys & Games', NULL),
(9, 'Health & Wellness', NULL),
(10, 'Jewelry & Accessories', NULL),
(11, 'Automotive', NULL),
(12, 'Pet Supplies', NULL),
(13, 'Office & Stationery', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `homepage_slides`
--

CREATE TABLE `homepage_slides` (
  `id` int(11) NOT NULL,
  `title` varchar(150) NOT NULL,
  `subtitle` text DEFAULT NULL,
  `image` varchar(255) NOT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `customer_id` int(11) DEFAULT NULL,
  `full_name` varchar(100) NOT NULL,
  `phone` varchar(30) NOT NULL,
  `address` text NOT NULL,
  `total` decimal(10,2) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `vendor_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `status` enum('Pending','Shipped','Delivered') NOT NULL DEFAULT 'Pending',
  `unit_cost` decimal(10,2) DEFAULT NULL,
  `commission_rate` decimal(5,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `payouts`
--

CREATE TABLE `payouts` (
  `id` int(11) NOT NULL,
  `vendor_id` int(11) NOT NULL,
  `amount` decimal(12,2) NOT NULL,
  `status` enum('Pending','Paid','Rejected') DEFAULT 'Pending',
  `reference` varchar(150) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `vendor_id` int(11) NOT NULL,
  `category_id` int(11) NOT NULL,
  `name` varchar(150) NOT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `stock` int(11) NOT NULL DEFAULT 0,
  `image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `is_featured` tinyint(1) NOT NULL DEFAULT 0,
  `is_flash_sale` tinyint(1) NOT NULL DEFAULT 0,
  `sale_price` decimal(10,2) DEFAULT NULL,
  `active` tinyint(4) NOT NULL DEFAULT 1,
  `unit_cost` decimal(10,2) NOT NULL DEFAULT 0.00
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `vendor_id`, `category_id`, `name`, `description`, `price`, `stock`, `image`, `created_at`, `is_featured`, `is_flash_sale`, `sale_price`, `active`, `unit_cost`) VALUES
(1, 2, 1, 'Wireless Bluetooth Earbuds', 'Compact wireless earbuds with a charging case, clear calls, and all-day listening comfort.', 1890.00, 24, NULL, '2026-12-02 03:32:07', 1, 1, 1590.00, 1, 1390.00),
(2, 2, 1, '10,000mAh Fast-Charge Power Bank', 'A portable high-capacity power bank with dual-device charging and a clear battery indicator.', 2450.00, 18, NULL, '2026-12-02 03:32:07', 1, 0, NULL, 1, 1800.00),
(3, 2, 1, 'Silent Wireless Mouse', 'Comfortable wireless mouse with quiet clicks and adjustable cursor sensitivity for work or study.', 980.00, 35, NULL, '2026-12-02 03:32:07', 0, 0, NULL, 1, 620.00),
(4, 2, 4, 'Adjustable LED Desk Lamp', 'Dimmable desk lamp with flexible positioning for reading, studying, and focused work.', 1650.00, 16, NULL, '2026-12-02 03:32:07', 1, 1, 1390.00, 1, 1050.00),
(5, 3, 2, 'Classic Cotton Panjabi', 'Breathable cotton panjabi with a clean everyday fit and subtle detailing.', 2200.00, 20, NULL, '2026-12-02 03:32:07', 1, 0, NULL, 1, 1500.00),
(6, 3, 2, 'Everyday Canvas Tote Bag', 'Reusable canvas tote with reinforced handles and room for daily essentials.', 850.00, 30, NULL, '2026-12-02 03:32:07', 0, 0, NULL, 1, 480.00),
(7, 3, 2, 'Casual Everyday Sneakers', 'Lightweight lace-up sneakers designed for comfortable everyday wear.', 3200.00, 12, NULL, '2026-12-02 03:32:07', 1, 1, 2790.00, 1, 2250.00),
(8, 3, 10, 'Minimal Analog Wristwatch', 'A versatile analog wristwatch with a simple dial and an adjustable everyday strap.', 1950.00, 14, NULL, '2026-12-02 03:32:07', 0, 0, NULL, 1, 1300.00);

-- --------------------------------------------------------

--
-- Table structure for table `reviews`
--

CREATE TABLE `reviews` (
  `customer_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `rating` tinyint(4) NOT NULL,
  `body` varchar(1000) NOT NULL,
  `visible` tinyint(4) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','vendor','customer') NOT NULL DEFAULT 'customer',
  `shop_name` varchar(100) DEFAULT NULL,
  `status` enum('pending','approved') NOT NULL DEFAULT 'approved',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `commission_rate` decimal(5,2) NOT NULL DEFAULT 10.00,
  `phone` varchar(30) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `nid_front` varchar(255) DEFAULT NULL,
  `nid_back` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `role`, `shop_name`, `status`, `created_at`, `commission_rate`, `phone`, `address`, `nid_front`, `nid_back`) VALUES
(1, 'Admin', 'admin@shop.com', '$2y$12$wWCUKn9BEHCyzaJ/RwM1Yurr8HffaTxobS022BDmFpLs0w.nIKn4G', 'admin', NULL, 'approved', '2026-12-01 13:17:00', 10.00, NULL, NULL, NULL, NULL),
(2, 'Vendor One', 'vendor1@shop.com', '$2y$12$On655d34XAW/DGiZYAiqm.lF4J72/Q61JCahxO4dx3KpaLJF0dKi6', 'vendor', 'Electronics Shop', 'approved', '2026-12-02 03:19:14', 10.00, NULL, NULL, NULL, NULL),
(3, 'Vendor Two', 'vendor2@shop.com', '$2y$12$mKM1qDyTkx8Uyc1.WFBuBew.2P9T/LtOLP0z/hG4k19Go63PCJEFm', 'vendor', 'Fashion Shop', 'approved', '2026-12-02 03:19:14', 10.00, NULL, NULL, NULL, NULL),
(4, 'Customer One', 'customer@shop.com', '$2y$12$w5aJpnXL/HKUruGKBOuCueRC6fw3D2fzIpxhmOvuPnoVV4Y42/A56', 'customer', NULL, 'approved', '2026-12-02 03:19:14', 10.00, NULL, NULL, NULL, NULL),
(6, 'jahid', 'jahidkhanboss2712@gmail.com', '$2y$10$79MTgE7CTM3.TsYgej1/EOOkEZ05fY5iVxXX4IVcM5MNvdm5VFIE.', 'customer', NULL, 'approved', '2026-12-02 05:40:55', 10.00, '0123456789', NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `vendor_expenses`
--

CREATE TABLE `vendor_expenses` (
  `id` int(11) NOT NULL,
  `vendor_id` int(11) NOT NULL,
  `description` varchar(200) NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `wishlists`
--

CREATE TABLE `wishlists` (
  `customer_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `approval_mail_log`
--
ALTER TABLE `approval_mail_log`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `homepage_slides`
--
ALTER TABLE `homepage_slides`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `customer_id` (`customer_id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `payouts`
--
ALTER TABLE `payouts`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD KEY `vendor_id` (`vendor_id`),
  ADD KEY `category_id` (`category_id`);

--
-- Indexes for table `reviews`
--
ALTER TABLE `reviews`
  ADD PRIMARY KEY (`customer_id`,`product_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `vendor_expenses`
--
ALTER TABLE `vendor_expenses`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `wishlists`
--
ALTER TABLE `wishlists`
  ADD PRIMARY KEY (`customer_id`,`product_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `approval_mail_log`
--
ALTER TABLE `approval_mail_log`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `homepage_slides`
--
ALTER TABLE `homepage_slides`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `payouts`
--
ALTER TABLE `payouts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `vendor_expenses`
--
ALTER TABLE `vendor_expenses`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`customer_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `order_items_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_ibfk_1` FOREIGN KEY (`vendor_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `products_ibfk_2` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
