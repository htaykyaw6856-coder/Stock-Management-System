-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 03, 2026 at 03:46 AM
-- Server version: 8.0.46
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `stock`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id` int NOT NULL,
  `username` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` int NOT NULL DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id`, `username`, `password`, `role`) VALUES
(1, 'Thomax', '202cb962ac59075b964b07152d234b70', 1),
(2, 'admin', '81dc9bdb52d04dc20036dbd8313ed055', 1);

-- --------------------------------------------------------

--
-- Table structure for table `brands`
--

CREATE TABLE `brands` (
  `brand_id` int NOT NULL,
  `brand_name` varchar(20) NOT NULL,
  `brand_active` varchar(20) NOT NULL,
  `brand_status` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `brands`
--

INSERT INTO `brands` (`brand_id`, `brand_name`, `brand_active`, `brand_status`) VALUES
(36, 'Samsaung', '2', '0'),
(37, 'Redmin', '1', '2'),
(38, 'Oppo', '2', '1'),
(39, 'I Phone', '1', '2'),
(40, 'Apache', '1', '1'),
(41, 'Dell', '1', '1'),
(42, 'Hond click125', '2', '1');

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `categories_id` int NOT NULL,
  `categories_name` varchar(20) NOT NULL,
  `categories_active` varchar(20) NOT NULL,
  `categories_status` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`categories_id`, `categories_name`, `categories_active`, `categories_status`) VALUES
(22, 'Phone', '1', 1),
(23, 'Clothes', '1', 1),
(24, 'Cemant', '1', 1),
(25, 'Laptop', '1', 1),
(26, 'Motocycle', '1', 1);

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `order_id` int NOT NULL,
  `users_id` int NOT NULL,
  `order_date` date NOT NULL,
  `client_name` varchar(50) NOT NULL,
  `client_contact` varchar(50) NOT NULL,
  `sub_total` int NOT NULL,
  `vat` int NOT NULL,
  `total_amount` int NOT NULL,
  `discount` int NOT NULL,
  `grand_total` decimal(10,2) NOT NULL DEFAULT '0.00',
  `paid` int NOT NULL DEFAULT '0',
  `due` int NOT NULL DEFAULT '0',
  `payment_type` varchar(20) NOT NULL,
  `payment_status` varchar(20) NOT NULL,
  `order_status` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`order_id`, `users_id`, `order_date`, `client_name`, `client_contact`, `sub_total`, `vat`, `total_amount`, `discount`, `grand_total`, `paid`, `due`, `payment_type`, `payment_status`, `order_status`) VALUES
(125, 2, '2026-08-01', 'Kyaw Win', '09400125892', 100040000, 10004000, 110044000, 11004400, 99039600.00, 9039600, 90000000, '2', '2', 1),
(127, 9, '2026-09-04', 'Mg Mg', '09256569978', 200000, 20000, 220000, 22000, 219990.00, 19990, 200000, '1', '2', 1),
(128, 2, '2026-09-03', 'kaung', '098277727727', 60000000, 6000000, 66000000, 1320000, 64680000.00, 64680000, 0, '2', '1', 1),
(129, 8, '2026-09-01', 'Aung OO', '09262626266', 71500000, 7150000, 78650000, 31460000, 47190000.00, 90000, 47100000, '1', '2', 1),
(130, 9, '2026-09-12', 'Yangaung Lynn', '0925656829', 0, 0, 0, 0, 0.00, 877000, 0, '2', '2', 1),
(131, 9, '2026-09-01', 'Aung Ko Lynn', '09338838383', 60080000, 6008000, 66088000, 6608800, 59479200.00, 9200, 59470000, '2', '2', 1),
(132, 9, '2026-09-12', 'Kyaw Kyaw', '098876643', 68000000, 6800000, 74800000, 7480000, 67320000.00, 320000, 67000000, '2', '2', 1);

-- --------------------------------------------------------

--
-- Table structure for table `order_item`
--

CREATE TABLE `order_item` (
  `product_id` varchar(30) NOT NULL,
  `quantity` int NOT NULL,
  `rate` int NOT NULL,
  `total` int NOT NULL,
  `order_item_status` int NOT NULL,
  `order_item_id` int NOT NULL,
  `order_id` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `order_item`
--

INSERT INTO `order_item` (`product_id`, `quantity`, `rate`, `total`, `order_item_status`, `order_item_id`, `order_id`) VALUES
('27', 2, 20000, 40000, 1, 59, 125),
('26', 5, 20000000, 100000000, 1, 60, 125),
('27', 10, 20000, 200000, 1, 61, 127),
('26', 3, 20000000, 60000000, 1, 62, 128),
('26', 3, 20000000, 60000000, 1, 63, 129),
('28', 5, 2300000, 11500000, 1, 64, 129),
('26', 13, 20000000, 60000000, 1, 65, 131),
('27', 4, 20000, 80000, 1, 66, 131),
('29', 2, 24000000, 48000000, 1, 67, 132),
('26', 1, 20000000, 20000000, 1, 68, 132);

-- --------------------------------------------------------

--
-- Table structure for table `product`
--

CREATE TABLE `product` (
  `product_id` int NOT NULL,
  `product_name` varchar(20) NOT NULL,
  `product_image` varchar(50) NOT NULL,
  `brand_id` varchar(50) NOT NULL,
  `categories_id` varchar(50) NOT NULL,
  `quantity` int NOT NULL,
  `rate` int NOT NULL,
  `active` varchar(20) NOT NULL,
  `status` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `product`
--

INSERT INTO `product` (`product_id`, `product_name`, `product_image`, `brand_id`, `categories_id`, `quantity`, `rate`, `active`, `status`) VALUES
(26, 'Redmin13C', '../assests/images/stock/952788976a9a952025836.jpg', '37', '22', 36, 20000000, '1', 1),
(27, 'Apache Red', '../assests/images/stock/8968905926a9a9616734fa.jpg', '40', '24', 86, 20000, '1', 1),
(28, 'Dell i5', '../assests/images/stock/6613907656aa280a78d8af.jpg', '41', '25', 84, 2300000, '1', 1),
(29, 'Brown ', '../assests/images/stock/1474090886aa3baf4d833a.jpg', '42', '26', 38, 24000000, '1', 1);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int NOT NULL,
  `name` varchar(225) NOT NULL,
  `username` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` int NOT NULL DEFAULT '2'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `username`, `password`, `role`) VALUES
(7, 'Htay', 'htay', '$2y$10$/7VExotJ6FcgrvuMW8jnHeuXD9wiTo1ydtXqW7y67aF6Rx07iMNmW', 2),
(8, 'Thomx', 'hein', '$2y$10$Cu4ahVn.AaU/YfTxewLN.OdUvX5wz8Q7qQJ1Shqnr28Gu4pkwnBW2', 2),
(9, 'htay kyaw', 'kyaw', '$2y$10$O/7XrabHRmNvG3a5IwBNPuc1w/Db0BafKe5QBRgJpIaFp1jt1AQOO', 2),
(10, 'Kaung Linn', 'kaung', '202cb962ac59075b964b07152d234b70', 2);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `brands`
--
ALTER TABLE `brands`
  ADD PRIMARY KEY (`brand_id`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`categories_id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`order_id`);

--
-- Indexes for table `order_item`
--
ALTER TABLE `order_item`
  ADD PRIMARY KEY (`order_item_id`);

--
-- Indexes for table `product`
--
ALTER TABLE `product`
  ADD PRIMARY KEY (`product_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `brands`
--
ALTER TABLE `brands`
  MODIFY `brand_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=43;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `categories_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `order_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=133;

--
-- AUTO_INCREMENT for table `order_item`
--
ALTER TABLE `order_item`
  MODIFY `order_item_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=69;

--
-- AUTO_INCREMENT for table `product`
--
ALTER TABLE `product`
  MODIFY `product_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
