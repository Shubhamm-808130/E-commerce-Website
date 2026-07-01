-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 26, 2026 at 06:59 PM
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
-- Database: `laddoo`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id` int(11) NOT NULL,
  `username` varchar(50) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id`, `username`, `password`) VALUES
(5, 'shubham', '$2y$10$3Lxjgq3WPAMsavoKjgohCONdHTaOARxxQS/VfUY1cwNEdlD8Dsxvi');

-- --------------------------------------------------------

--
-- Table structure for table `admin_password_resets`
--

CREATE TABLE `admin_password_resets` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `token` varchar(64) NOT NULL,
  `expires_at` datetime NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cart`
--

CREATE TABLE `cart` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(11) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `category_id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `status` tinyint(4) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`category_id`, `name`, `status`) VALUES
(1, 'Sweets', 1),
(2, 'Dry Fruits', 1);

-- --------------------------------------------------------

--
-- Table structure for table `delivery_pincodes`
--

CREATE TABLE `delivery_pincodes` (
  `id` int(11) NOT NULL,
  `pincode` varchar(10) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `delivery_pincodes`
--

INSERT INTO `delivery_pincodes` (`id`, `pincode`) VALUES
(1, '221005'),
(2, '231304'),
(3, '221009'),
(4, '110044'),
(5, '110059');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `order_id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `total_amount` decimal(10,2) DEFAULT NULL,
  `payment_method` varchar(50) DEFAULT NULL,
  `payment_status` varchar(50) DEFAULT 'Pending',
  `order_status` varchar(50) DEFAULT 'Pending',
  `transaction_id` varchar(100) DEFAULT NULL,
  `order_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `address` text DEFAULT NULL,
  `mobile` varchar(15) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `order_addresses`
--

CREATE TABLE `order_addresses` (
  `id` int(11) NOT NULL,
  `order_id` int(11) DEFAULT NULL,
  `name` varchar(100) DEFAULT NULL,
  `mobile` varchar(15) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `city` varchar(50) DEFAULT NULL,
  `state` varchar(50) DEFAULT NULL,
  `pincode` varchar(10) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` int(11) NOT NULL,
  `order_id` int(11) DEFAULT NULL,
  `product_id` int(11) DEFAULT NULL,
  `price` decimal(10,2) DEFAULT NULL,
  `quantity` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `category_id` int(11) DEFAULT NULL,
  `name` varchar(150) DEFAULT NULL,
  `price` decimal(10,2) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `stock` int(11) DEFAULT 0,
  `status` tinyint(4) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `slug` varchar(255) DEFAULT NULL,
  `offer_price` decimal(10,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `category_id`, `name`, `price`, `description`, `image`, `stock`, `status`, `created_at`, `updated_at`, `slug`, `offer_price`) VALUES
(83, 1, 'Besan Laddoo', 320.00, 'Traditional besan laddoo made with pure ghee', '1778902850_istockphoto-1463562412-612x612.jpg', 80, 1, '2026-04-10 16:40:05', '2026-05-16 03:40:50', 'besan-laddoo', 280.00),
(84, 1, 'Best Combo Laddoo', 600.00, 'Special combo pack of laddoos', '1778903204_IMG_8219_1.webp', 50, 1, '2026-04-10 16:40:05', '2026-05-16 03:46:44', 'best-combo-laddoo', 550.00),
(85, 1, 'Diwali Special Laddoo', 700.00, 'Festive special laddoo for Diwali', '1778903115_istockphoto-864466356-612x612.jpg', 40, 1, '2026-04-10 16:40:05', '2026-05-16 03:45:15', 'diwali-special-laddoo', 650.00),
(86, 1, 'Makar Sankranti Laddoo', 350.00, 'Til gud laddoo for Sankranti', '1778903093_7e2964f0b6b6748bba4dcbb6321af99d.jpg', 60, 1, '2026-04-10 16:40:05', '2026-05-16 03:44:53', 'makar-sankranti-laddoo', 300.00),
(87, 1, 'Motichoor Laddoo', 400.00, 'Soft motichoor laddoo', '1778903058_Motichoor-laddu-900x600.jpg', 80, 1, '2026-04-10 16:40:05', '2026-05-16 03:44:18', 'motichoor-laddoo', 350.00),
(88, 1, 'Raksha Bandhan Laddoo', 500.00, 'Special laddoo for Raksha Bandhan', '1778903074_traditional-raksha-bandhan-scene-featuring-rakhi-plate-bundi-laddu-sweet_1257902-3161.jpg', 50, 1, '2026-04-10 16:40:05', '2026-05-16 03:44:34', 'raksha-bandhan-laddoo', 450.00),
(89, 1, 'Til Laddoo', 300.00, 'Healthy til laddoo', '1778903007_istockphoto-1781270524-612x612.jpg', 70, 1, '2026-04-10 16:40:05', '2026-05-16 03:43:27', 'til-laddoo', 250.00),
(90, 1, 'Kaju Katli', 550.00, 'Premium kaju katli sweet', '1778903297_kaju-katli-is-diamond-shape-indian-sweet-made-using-cashew-sugar-mava-served-plate-moody-surface-selective-focus_466689-4838.avif', 60, 1, '2026-04-10 16:40:05', '2026-05-16 03:48:17', 'kaju-katli', 500.00),
(92, 2, 'Anjeer', 900.00, 'Dry figs rich in nutrients', '1778903190_AnjeerDried.webp', 80, 1, '2026-04-10 16:40:05', '2026-05-16 03:46:30', 'anjeer', 850.00),
(93, 2, 'Cashewnuts', 950.00, 'Premium quality cashews', '1778902889_cashew-nut-1721908585_cae793e1e7af853da439.webp', 100, 1, '2026-04-10 16:40:05', '2026-05-16 03:41:29', 'cashewnuts', 900.00),
(94, 2, 'Coconut', 400.00, 'Dry coconut pieces', '1778902952_high-angle-coconut-burlap_23-2148452942.avif', 90, 1, '2026-04-10 16:40:05', '2026-05-16 03:42:32', 'coconut', 350.00),
(95, 2, 'Dates', 500.00, 'Sweet and fresh dates', '1778902919_dates-Fruit-Bowl-516816730-770x533-1_jpg.avif', 110, 1, '2026-04-10 16:40:05', '2026-05-16 03:41:59', 'dates', 450.00),
(96, 2, 'Dry Grapes', 350.00, 'Sweet kishmish raisins', '1778903230_y-f.png', 130, 1, '2026-04-10 16:40:05', '2026-05-16 03:47:10', 'dry-grapes', 300.00),
(97, 2, 'Groundnuts', 250.00, 'Healthy peanuts', '1778903259_fresh-peanuts-on-wooden-table.jpg', 150, 1, '2026-04-10 16:40:05', '2026-05-16 03:47:39', 'groundnuts', 200.00),
(98, 2, 'Healthy & Nutrition Dryfruits', 1200.00, 'Mix of healthy dry fruits', '1778903274_indian-sweet-dry-fruits-nuts-600nw-2117792204.webp', 40, 1, '2026-04-10 16:40:05', '2026-05-16 03:47:54', 'healthy-nutrition-dryfruits', 1100.00),
(99, 2, 'Makhana', 600.00, 'Roasted fox nuts', '1778903322_organic-makhana-500x500.webp', 70, 1, '2026-04-10 16:40:05', '2026-05-16 03:48:42', 'makhana', 550.00),
(100, 2, 'Pista', 1000.00, 'Premium pistachios', '1778903030_Pista.jpg', 60, 1, '2026-04-10 16:40:05', '2026-05-16 03:43:50', 'pista', 950.00),
(101, 2, 'Walnut', 850.00, 'Healthy walnuts', '1778902987_Akhrot-Giri.webp', 75, 1, '2026-04-10 16:40:05', '2026-05-16 03:43:07', 'walnut', 800.00),
(102, 2, 'Mixed Dryfruits', 1300.00, 'Combination of all dry fruits', '1782381709_pngtree-mixed-nuts-on-a-wooden-bowl-plate-png-image_10615263.png', 50, 1, '2026-04-10 16:40:05', '2026-06-25 10:01:49', 'mixed-dryfruits', 1200.00),
(103, 1, 'Almond', 800.00, NULL, '1778902776_fresh-almond-nut-500x500.webp', 97, 1, '2026-05-15 14:23:06', '2026-05-26 16:22:08', NULL, 0.00);

-- --------------------------------------------------------

--
-- Table structure for table `sliders`
--

CREATE TABLE `sliders` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `left_image` varchar(255) DEFAULT NULL,
  `right_image` varchar(255) DEFAULT NULL,
  `bg_color` varchar(30) DEFAULT '#ffffff',
  `product_id` int(11) NOT NULL,
  `status` tinyint(1) DEFAULT 1,
  `sort_order` int(11) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `sliders`
--

INSERT INTO `sliders` (`id`, `title`, `description`, `left_image`, `right_image`, `bg_color`, `product_id`, `status`, `sort_order`, `created_at`) VALUES
(3, 'Motichoor Laddu', 'Fresh & Delicious Motichoor Laddu', 'Product img/Motichoor laddu/360_F_114659226_qptdYH9G97BFOeOIDQ3J4uOy9JiE449k.jpg', 'Product img/Motichoor laddu/depositphotos_114509810-stock-photo-indian-sweets-bundi-laddu-or.jpg', 'yellow', 1, 1, 1, '2026-06-26 14:13:53'),
(4, 'Besan Laddu', 'Pure Desi Ghee Besan Laddu', 'Product img/Besan laddu/indian-sweet-besan-laddu-full-600nw-1736964029.webp', 'Product img/Besan laddu/Besan_Laddu.webp', 'orange', 2, 1, 2, '2026-06-26 14:13:53'),
(5, 'Bundi Laddu', 'Traditional Sweet & Fresh Bundi Laddu', 'Product img/Bundi laddu/bundi-laddu-left.jpg', 'Product img/Bundi laddu/bundi-laddu-right.jpg', 'lightgreen', 3, 1, 3, '2026-06-26 14:34:04'),
(6, 'Til Laddu', 'Healthy & Nutritious Til Laddu', 'Product img/Til laddu/til-laddu-left.jpg', 'Product img/Til laddu/til-laddu-right.jpg', 'lightsalmon', 4, 1, 4, '2026-06-26 14:34:04');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `mobile` varchar(15) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `image` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `mobile`, `password`, `address`, `image`, `created_at`) VALUES
(1, 'Shubham Kumar', 'shubhamkr3006@gmail.com', '8081305371', '$2y$10$l/GquY8utn8jUoLvE0yLyesRCq4z26TluM44uAmT0fk2OHo3uiN.G', 'R.K Girls Hostel Saket nagar naria lanka varanasi 221005', '1775363873_cropped.png', '2026-03-27 06:22:24'),
(2, 'Abhay singh', 'abhaysingh123@gmail.com', '9123456780', '$2y$10$s0TKkzT4wQrFBY3kNx16t.59ry.JBg87tVbD1IxBT9Y8yJEmEgevu', NULL, '', '2026-03-27 06:42:07');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `admin_password_resets`
--
ALTER TABLE `admin_password_resets`
  ADD PRIMARY KEY (`id`),
  ADD KEY `token` (`token`),
  ADD KEY `username` (`username`);

--
-- Indexes for table `cart`
--
ALTER TABLE `cart`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_cart` (`user_id`,`product_id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`category_id`);

--
-- Indexes for table `delivery_pincodes`
--
ALTER TABLE `delivery_pincodes`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`order_id`);

--
-- Indexes for table `order_addresses`
--
ALTER TABLE `order_addresses`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_id` (`order_id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_id` (`order_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD KEY `category_id` (`category_id`);

--
-- Indexes for table `sliders`
--
ALTER TABLE `sliders`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `admin_password_resets`
--
ALTER TABLE `admin_password_resets`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `cart`
--
ALTER TABLE `cart`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `category_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `delivery_pincodes`
--
ALTER TABLE `delivery_pincodes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `order_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `order_addresses`
--
ALTER TABLE `order_addresses`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=104;

--
-- AUTO_INCREMENT for table `sliders`
--
ALTER TABLE `sliders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `cart`
--
ALTER TABLE `cart`
  ADD CONSTRAINT `fk_cart_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_cart_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `order_addresses`
--
ALTER TABLE `order_addresses`
  ADD CONSTRAINT `order_addresses_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`order_id`) ON DELETE CASCADE;

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`order_id`) ON DELETE CASCADE;

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`category_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
