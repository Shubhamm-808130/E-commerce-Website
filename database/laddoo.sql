-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jul 21, 2026 at 07:36 AM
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
  `password` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id`, `username`, `password`, `email`) VALUES
(5, 'shubham', '$2y$10$Hr25QI8bP61JUxnwZNt8rOZ9uZWXRMPrC8Su3loZUu.lhPU5oII2K', 'shubhamkr3006@gmail.com');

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

--
-- Dumping data for table `admin_password_resets`
--

INSERT INTO `admin_password_resets` (`id`, `username`, `token`, `expires_at`, `created_at`) VALUES
(12, 'shubham', '326044', '2026-07-20 18:32:53', '2026-07-20 16:17:53');

-- --------------------------------------------------------

--
-- Table structure for table `allowed_states`
--

CREATE TABLE `allowed_states` (
  `id` int(11) NOT NULL,
  `state_name` varchar(100) NOT NULL,
  `status` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `allowed_states`
--

INSERT INTO `allowed_states` (`id`, `state_name`, `status`) VALUES
(1, 'Andhra Pradesh', 1),
(2, 'Arunachal Pradesh', 0),
(3, 'Assam', 0),
(4, 'Bihar', 1),
(5, 'Chhattisgarh', 0),
(6, 'Goa', 0),
(7, 'Gujarat', 1),
(8, 'Haryana', 0),
(9, 'Himachal Pradesh', 0),
(10, 'Jharkhand', 1),
(11, 'Karnataka', 0),
(12, 'Kerala', 0),
(13, 'Madhya Pradesh', 0),
(14, 'Maharashtra', 0),
(15, 'Manipur', 0),
(16, 'Meghalaya', 0),
(17, 'Mizoram', 0),
(18, 'Nagaland', 0),
(19, 'Odisha', 0),
(20, 'Punjab', 0),
(21, 'Rajasthan', 0),
(22, 'Sikkim', 0),
(23, 'Tamil Nadu', 0),
(24, 'Telangana', 1),
(25, 'Tripura', 0),
(26, 'Uttar Pradesh', 1),
(27, 'Uttarakhand', 0),
(28, 'West Bengal', 0),
(29, 'Andaman and Nicobar Islands', 0),
(30, 'Chandigarh', 0),
(31, 'Dadra and Nagar Haveli and Daman and Diu', 0),
(32, 'Delhi', 1),
(33, 'Jammu and Kashmir', 0),
(34, 'Ladakh', 0),
(35, 'Lakshadweep', 0),
(36, 'Puducherry', 0);

-- --------------------------------------------------------

--
-- Table structure for table `cart`
--

CREATE TABLE `cart` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(11) DEFAULT 1,
  `weight_multiplier` decimal(4,2) DEFAULT 1.00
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
-- Table structure for table `contact_inquiries`
--

CREATE TABLE `contact_inquiries` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `mobile` varchar(15) NOT NULL,
  `message` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `coupons`
--

CREATE TABLE `coupons` (
  `id` int(11) NOT NULL,
  `code` varchar(50) NOT NULL,
  `type` enum('percentage','flat') DEFAULT 'percentage',
  `discount` decimal(10,2) NOT NULL,
  `min_order_amount` decimal(10,2) DEFAULT 0.00,
  `status` tinyint(4) DEFAULT 1,
  `expiry_date` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `coupons`
--

INSERT INTO `coupons` (`id`, `code`, `type`, `discount`, `min_order_amount`, `status`, `expiry_date`) VALUES
(1, 'DIWALI10', 'percentage', 10.00, 500.00, 1, NULL),
(2, 'LADDOO50', 'flat', 50.00, 300.00, 1, NULL),
(3, 'WELCOME20', 'percentage', 20.00, 800.00, 1, NULL),
(4, 'NEWUSER20', 'percentage', 20.00, 200.00, 1, '2027-07-16');

-- --------------------------------------------------------

--
-- Table structure for table `favorites`
--

CREATE TABLE `favorites` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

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
  `mobile` varchar(15) DEFAULT NULL,
  `payment_date` datetime DEFAULT NULL,
  `coupon_code` varchar(50) DEFAULT NULL,
  `discount_amount` decimal(10,2) DEFAULT 0.00,
  `courier_name` varchar(100) DEFAULT NULL,
  `tracking_id` varchar(100) DEFAULT NULL,
  `tracking_url` varchar(255) DEFAULT NULL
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
  `quantity` int(11) DEFAULT NULL,
  `weight_multiplier` decimal(4,2) DEFAULT 1.00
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
  `image4` varchar(255) DEFAULT NULL,
  `image3` varchar(255) DEFAULT NULL,
  `image2` varchar(255) DEFAULT NULL,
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

INSERT INTO `products` (`id`, `category_id`, `name`, `price`, `description`, `image`, `image4`, `image3`, `image2`, `stock`, `status`, `created_at`, `updated_at`, `slug`, `offer_price`) VALUES
(90, 1, 'Kaju Katli', 550.00, 'Premium kaju katli sweet', '1778903297_kaju-katli-is-diamond-shape-indian-sweet-made-using-cashew-sugar-mava-served-plate-moody-surface-selective-focus_466689-4838.avif', NULL, '1784522869_d00a9893.jpg', '1784522869_aea26313.webp', 60, 1, '2026-04-10 16:40:05', '2026-07-20 04:47:49', 'kaju-katli', 500.00),
(92, 2, 'Anjeer', 900.00, 'Dry figs rich in nutrients', '1778903190_AnjeerDried.webp', '1784197181_7aa24bdb.webp', '1784197181_b131a2d4.webp', '1784197181_7517a038.webp', 80, 1, '2026-04-10 16:40:05', '2026-07-16 10:19:41', 'anjeer', 850.00),
(93, 2, 'Cashewnuts', 950.00, 'Premium quality cashews', '1778902889_cashew-nut-1721908585_cae793e1e7af853da439.webp', '1784198123_7df7351c.webp', '1784198123_09401e60.webp', '1784198123_61fd99a1.jpg', 98, 1, '2026-04-10 16:40:05', '2026-07-17 09:54:07', 'cashewnuts', 900.00),
(94, 2, 'Coconut', 400.00, 'Dry coconut pieces', '1778902952_high-angle-coconut-burlap_23-2148452942.avif', '1784522498_50e39717.webp', '1784522498_c18bc949.jpg', '1784522498_2d0112a1.png', 90, 1, '2026-04-10 16:40:05', '2026-07-20 08:26:44', 'coconut', 350.00),
(95, 2, 'Dates', 500.00, 'Sweet and fresh dates', '1778902919_dates-Fruit-Bowl-516816730-770x533-1_jpg.avif', '1784522556_4bbd0d2e.webp', '1784522556_cf8346b0.jpg', '1784522556_048d63dd.webp', 110, 1, '2026-04-10 16:40:05', '2026-07-20 04:42:37', 'dates', 450.00),
(96, 2, 'Dry Grapes', 350.00, 'Sweet kishmish raisins', '1783615817_52f48d92.webp', '1784522595_c0a11368.jpeg', '1784522595_2965fffc.png', '1784522595_4a0f466f.png', 129, 1, '2026-04-10 16:40:05', '2026-07-20 08:35:27', 'dry-grapes', 300.00),
(97, 2, 'Groundnuts', 250.00, 'Healthy peanuts', '1778903259_fresh-peanuts-on-wooden-table.jpg', NULL, '1784522710_59a481fd.jpg', '1784522710_4503cc85.jpg', 150, 1, '2026-04-10 16:40:05', '2026-07-20 04:45:10', 'groundnuts', 200.00),
(99, 2, 'Makhana', 600.00, 'Roasted fox nuts', '1778903322_organic-makhana-500x500.webp', '1784522974_68ece42d.jpg', '1784522974_20b7feae.jpg', '1784522974_36b732c1.jpg', 70, 1, '2026-04-10 16:40:05', '2026-07-20 04:49:34', 'makhana', 550.00),
(100, 2, 'Pista', 1000.00, 'Premium pistachios', '1778903030_Pista.jpg', '1784523122_839dfbb4.jpg', '1784523122_728de203.jpg', '1784523121_6513f519.webp', 59, 1, '2026-04-10 16:40:05', '2026-07-20 04:52:02', 'pista', 950.00),
(101, 2, 'Walnut', 850.00, 'Healthy walnuts', '1778902987_Akhrot-Giri.webp', '1784523313_7cfee357.jpg', '1784523313_490d84a5.webp', '1784523313_de0c92c1.jpg', 75, 1, '2026-04-10 16:40:05', '2026-07-21 05:13:45', 'walnut', 800.00),
(102, 2, 'Mixed Dryfruits', 1300.00, 'Combination of all dry fruits', '1783759486_0b3a33c5.jpg', '1784523024_ae6b6111.jpg', '1784523024_b87a5f34.webp', '1784523024_d16c1983.jpg', 50, 1, '2026-04-10 16:40:05', '2026-07-20 04:50:24', 'mixed-dryfruits', 1200.00),
(103, 2, 'Almond', 800.00, NULL, '1778902776_fresh-almond-nut-500x500.webp', '1784196812_448519d3.webp', '1784196758_4b410f40.jpg', '1784196758_f774d91d.webp', 94, 1, '2026-05-15 14:23:06', '2026-07-17 09:54:07', NULL, 0.00),
(108, 1, 'Bundi Laddu', 800.00, NULL, 'Boondi-Laddu-1.jpg', NULL, '1784198095_1f088848.jpg', '1784198095_4d308faf.jpg', 93, 1, '2026-06-28 08:23:53', '2026-07-18 09:17:53', NULL, 720.00),
(109, 1, 'Motichoor Laddoo', 500.00, NULL, 'Motichoor-laddu-900x600.jpg', NULL, '1784523092_f5ea62d0.jpg', '1784523091_0d850d7e.webp', 100, 1, '2026-06-28 08:31:55', '2026-07-20 04:51:32', NULL, 480.00),
(110, 1, 'Besan Laddoo', 450.00, NULL, 'istockphoto-1463562412-612x612.jpg', '1784197499_4561aa58.webp', '1784197499_580bca09.webp', '1784197499_f3466751.webp', 100, 1, '2026-06-28 08:36:46', '2026-07-16 10:24:59', NULL, 450.00),
(111, 1, 'Til Laddoo', 600.00, NULL, 'images.jpg', '1784523213_54f76b1c.jpg', '1784523213_1285fc18.jpg', '1784523213_ccd7cc72.jpg', 100, 1, '2026-06-28 08:48:15', '2026-07-20 04:53:33', NULL, 585.00),
(112, 1, 'Holi Special Coconut Colorful Laddu', 600.00, NULL, '1783673544_e67b269f.jpeg', NULL, NULL, '1784522800_e242b071.jpg', 50, 1, '2026-07-10 08:52:24', '2026-07-20 04:46:40', NULL, 580.00),
(113, 1, 'Til-Gud ki Rewadi', 400.00, NULL, '1783674555_0c431c77.webp', '1784523247_53b4af01.jpg', '1784523247_15227ab1.jpg', '1784523247_a256ac39.jpg', 100, 1, '2026-07-10 09:09:15', '2026-07-20 04:54:07', NULL, 400.00),
(114, 1, 'Combo Pack 1', 750.00, NULL, '1783675795_2a311b4c.png', NULL, NULL, NULL, 100, 1, '2026-07-10 09:29:55', '2026-07-10 09:29:55', NULL, 750.00),
(115, 1, 'Combo Pack 2', 800.00, NULL, '1783675832_20db3ff5.webp', NULL, NULL, NULL, 50, 1, '2026-07-10 09:30:32', '2026-07-10 09:30:32', NULL, 800.00),
(116, 1, 'Combo Pack 3', 900.00, NULL, '1783675860_7ebc090c.jpg', NULL, NULL, NULL, 100, 1, '2026-07-10 09:31:00', '2026-07-10 09:31:00', NULL, 900.00),
(117, 1, 'Combo Pack 4', 1000.00, NULL, '1783675886_3280bed2.png', NULL, NULL, NULL, 100, 1, '2026-07-10 09:31:26', '2026-07-10 09:31:26', NULL, 980.00),
(118, 1, 'Brother Special Box', 550.00, NULL, '1783703846_822746a9.jpg', NULL, '1784198069_39746937.webp', '1784198069_58090330.jpg', 150, 1, '2026-07-10 17:17:26', '2026-07-16 10:34:29', NULL, 525.00),
(119, 1, 'Chocolate Rakhi Delight', 650.00, NULL, '1783703846_22b6d505.jpg', '1784522468_d0c1b1e3.webp', '1784522468_f7c7ea8c.jpg', '1784522468_7015b851.jpg', 199, 1, '2026-07-10 17:17:26', '2026-07-20 04:41:08', NULL, 630.00),
(121, 1, 'Elegant Rakhi Hamper', 660.00, NULL, '1783703846_36c0e604.webp', '1784522632_c49084c7.webp', '1784522632_5b6dc5fd.jpg', '1784522631_7dd21cc2.webp', 250, 1, '2026-07-10 17:17:26', '2026-07-20 04:43:52', NULL, 640.00),
(122, 1, 'Kaju Katli Rakhi Special', 1500.00, NULL, '1783703846_4e5588ab.jpg', NULL, NULL, '1784522895_4f65a340.jpg', 496, 1, '2026-07-10 17:17:26', '2026-07-21 05:13:42', NULL, 1450.00),
(123, 1, 'Kids Rakhi Combo', 550.00, NULL, '1783703846_01c71e62.jpg', '1784522942_3dfdf65e.jpg', '1784522942_70771d3e.jpg', '1784522942_341b4211.jpg', 300, 1, '2026-07-10 17:17:26', '2026-07-20 04:49:02', NULL, 530.00),
(124, 1, 'Rakhi Sweets Combo', 500.00, NULL, '1783703846_13ae02d1.webp', NULL, '1784523164_891caddb.webp', '1784523164_897f22f1.webp', 1000, 1, '2026-07-10 17:17:26', '2026-07-20 04:52:44', NULL, 500.00),
(125, 1, 'Traditional Rakhi Set', 450.00, NULL, '1783703846_22a35d28.jpg', '1784523279_9048a4d9.jpg', '1784523279_199dfff9.jpg', '1784523279_a0b85ce6.jpg', 1000, 1, '2026-07-10 17:17:26', '2026-07-20 04:54:39', NULL, 420.00),
(126, 1, 'Gulabjamun', 450.00, NULL, '1783758290_455da6e6.jpg', NULL, '1784522745_88ea43c5.jpg', '1784522745_8c775b2d.jpg', 200, 1, '2026-07-11 08:24:50', '2026-07-20 04:45:45', NULL, 450.00),
(127, 1, 'Diwali Chocolate Pack', 550.00, NULL, '1783759446_6f918a0f.png', NULL, NULL, NULL, 250, 1, '2026-07-11 08:24:50', '2026-07-11 08:44:06', NULL, 550.00),
(128, 1, 'Sugar Free Sweets', 650.00, NULL, '1783758290_26492a84.jpg', NULL, NULL, NULL, 300, 1, '2026-07-11 08:24:50', '2026-07-11 08:24:50', NULL, 630.00),
(129, 1, 'Proteen Laddoo Pack', 750.00, NULL, '1783758290_36f915e9.webp', NULL, NULL, NULL, 350, 1, '2026-07-11 08:24:50', '2026-07-11 08:24:50', NULL, 720.00);

-- --------------------------------------------------------

--
-- Table structure for table `reviews`
--

CREATE TABLE `reviews` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `rating` int(11) NOT NULL,
  `review_text` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `reviews`
--

INSERT INTO `reviews` (`id`, `user_id`, `product_id`, `rating`, `review_text`, `created_at`) VALUES
(9, 2, 90, 5, 'Best quality dry fruits I\'ve ordered online. Fresh, crunchy, and perfectly packed. My whole family loved it. Highly recommend Laddoo to everyone!', '2026-07-12 05:09:12'),
(10, 1, 90, 4, 'Good product, value for money. Delivery was fast. Taste could be slightly better but overall a great purchase. 4 stars from my side.', '2026-07-12 05:09:12');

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
(10, 'Bundi Laddu', 'Bundi laddu is a papular Indian Sweet & widely enjoyed during festivals, weedings, and celebrations across India.\r\nThis delightful dessert is loved for it\'s texture, rich flavor, and the perfect balance of Sweetness.', '1782635033_360_F_114659226_qptdYH9G97BFOeOIDQ3J4uOy9JiE449k.jpg', '1782635033_depositphotos_114509810-stock-photo-indian-sweets-bundi-laddu-or.jpg', '#62aafe', 108, 1, 1, '2026-06-28 08:23:53'),
(11, 'Motichoor Laddu', 'Motichoor laddu is a papular Indian sweet & the name \"Motichoor\" translate to \"Crumbs of Pearls\".\r\nMotichoor laddus are beloved for their rich taste, festive apperance, and cultural significance, making them a timeless dessert in Indian cusine.', '1782635515_360_F_614802940_yWmEJuNkUL93Bc0CjtFiJd7uriozeNr4.jpg', '1782635515_Motichur-Laddu-agrasweets-banjara.webp', '#54debd', 109, 1, 2, '2026-06-28 08:31:55'),
(12, 'Besan laddoo', 'Besan laddu is a papular Indian sweet & melt-in-mouth treats are widely enjoyed during festivals, celebrations, and as a homemade dessert.\r\nBesan laddu is a staple during Indian festivals such as Diwali, Ganesh Chaturthi, and Raksha Bandhan.', '1782635806_indian-sweet-besan-laddu-full-600nw-1736964029.webp', '1782635806_besan-ladoos-indian-sweets-600nw-1018347370.webp', '#f5d520', 110, 1, 3, '2026-06-28 08:36:46'),
(13, 'Til laddoo', 'Til laddu is a traditional Indian sweet & that is papular during festivals, espically during Makar Sankranti, Lohri, and Pongal.\r\nTil laddus are not only delicious but also a healthy treat, making them a favorite across India.', '1782636495_istockphoto-1781270524-612x612.jpg', '1782636495_image.jpg', '#da97e7', 111, 1, 4, '2026-06-28 08:48:15');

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
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `reset_token` varchar(255) DEFAULT NULL,
  `reset_token_expire` datetime DEFAULT NULL,
  `gender` varchar(10) DEFAULT NULL,
  `has_spun` tinyint(4) DEFAULT 0,
  `is_verified` tinyint(1) DEFAULT 1,
  `verification_otp` varchar(6) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `mobile`, `password`, `address`, `image`, `created_at`, `reset_token`, `reset_token_expire`, `gender`, `has_spun`, `is_verified`, `verification_otp`) VALUES
(1, 'Shubham Kumar', 'shubhamkr3006@gmail.com', '8081305371', '$2y$10$yOZY7aSXJ0/LMZP/uIC6je2nOZHE032KeaRDsSzyBlT4uPmStEjnK', 'R.K Girls Hostel Saket nagar naria lanka varanasi, Saket nagar (Near Sankat mochan), Varanasi, Uttar Pradesh - 221005', '1775363873_cropped.png', '2026-03-27 06:22:24', '767951', '2026-07-20 21:37:23', 'Male', 1, 1, NULL),
(2, 'Abhay singh', 'abhaysingh123@gmail.com', '9123456780', '$2y$10$s0TKkzT4wQrFBY3kNx16t.59ry.JBg87tVbD1IxBT9Y8yJEmEgevu', NULL, '', '2026-03-27 06:42:07', NULL, NULL, NULL, 0, 1, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `user_addresses`
--

CREATE TABLE `user_addresses` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `pincode` varchar(10) NOT NULL,
  `state` varchar(100) NOT NULL,
  `city` varchar(100) NOT NULL,
  `house_no` varchar(255) NOT NULL,
  `road_name` varchar(255) NOT NULL,
  `landmark` varchar(255) DEFAULT NULL,
  `address_type` enum('Home','Work','Office') DEFAULT 'Home',
  `is_default` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user_addresses`
--

INSERT INTO `user_addresses` (`id`, `user_id`, `pincode`, `state`, `city`, `house_no`, `road_name`, `landmark`, `address_type`, `is_default`) VALUES
(1, 1, '221005', 'Uttar Pradesh', 'Varanasi', 'R.K Girls Hostel Saket nagar naria lanka varanasi', 'Saket nagar', 'Sankat mochan', 'Home', 1);

-- --------------------------------------------------------

--
-- Table structure for table `user_coupons`
--

CREATE TABLE `user_coupons` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `coupon_id` int(11) NOT NULL,
  `coupon_code` varchar(50) NOT NULL,
  `expires_at` datetime NOT NULL,
  `is_used` tinyint(4) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user_coupons`
--

INSERT INTO `user_coupons` (`id`, `user_id`, `coupon_id`, `coupon_code`, `expires_at`, `is_used`, `created_at`) VALUES
(1, 6, 2, 'LADDOO50', '2026-07-17 11:08:47', 1, '2026-07-16 09:08:47'),
(2, 7, 2, 'LADDOO50', '2026-07-17 11:11:25', 0, '2026-07-16 09:11:25'),
(3, 8, 1, 'DIWALI10', '2026-07-17 11:21:00', 1, '2026-07-16 09:21:00'),
(4, 1, 3, 'WELCOME20', '2026-07-17 11:45:51', 0, '2026-07-16 09:45:51');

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
-- Indexes for table `allowed_states`
--
ALTER TABLE `allowed_states`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `state_name` (`state_name`);

--
-- Indexes for table `cart`
--
ALTER TABLE `cart`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_cart` (`user_id`,`product_id`,`weight_multiplier`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`category_id`);

--
-- Indexes for table `contact_inquiries`
--
ALTER TABLE `contact_inquiries`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `coupons`
--
ALTER TABLE `coupons`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `code` (`code`);

--
-- Indexes for table `favorites`
--
ALTER TABLE `favorites`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_user_product` (`user_id`,`product_id`);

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
-- Indexes for table `reviews`
--
ALTER TABLE `reviews`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `product_id` (`product_id`);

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
-- Indexes for table `user_addresses`
--
ALTER TABLE `user_addresses`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `user_coupons`
--
ALTER TABLE `user_coupons`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `coupon_code` (`coupon_code`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `admin_password_resets`
--
ALTER TABLE `admin_password_resets`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `allowed_states`
--
ALTER TABLE `allowed_states`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=37;

--
-- AUTO_INCREMENT for table `cart`
--
ALTER TABLE `cart`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=92;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `category_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `contact_inquiries`
--
ALTER TABLE `contact_inquiries`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `coupons`
--
ALTER TABLE `coupons`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `favorites`
--
ALTER TABLE `favorites`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `order_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=36;

--
-- AUTO_INCREMENT for table `order_addresses`
--
ALTER TABLE `order_addresses`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=36;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=36;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=130;

--
-- AUTO_INCREMENT for table `reviews`
--
ALTER TABLE `reviews`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `sliders`
--
ALTER TABLE `sliders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `user_addresses`
--
ALTER TABLE `user_addresses`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `user_coupons`
--
ALTER TABLE `user_coupons`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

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

--
-- Constraints for table `reviews`
--
ALTER TABLE `reviews`
  ADD CONSTRAINT `reviews_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `reviews_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `user_addresses`
--
ALTER TABLE `user_addresses`
  ADD CONSTRAINT `user_addresses_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
