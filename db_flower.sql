-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 18, 2024 at 11:29 AM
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
-- Database: `db_flower`
--

-- --------------------------------------------------------

--
-- Table structure for table `tbl_admin_info`
--

CREATE TABLE `tbl_admin_info` (
  `admin_id` int(100) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `gender` varchar(10) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `phone_no` varchar(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_admin_info`
--

INSERT INTO `tbl_admin_info` (`admin_id`, `full_name`, `gender`, `email`, `password`, `phone_no`) VALUES
(1, 'Nency Modi', 'Female', 'nency@gmail.com', 'modi', '8487853696'),
(2, 'Zalak Mewada', 'Female', 'zalak312@gmail.com', '312', '7990927988');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_flower_info`
--

CREATE TABLE `tbl_flower_info` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `image` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_flower_info`
--

INSERT INTO `tbl_flower_info` (`id`, `name`, `price`, `image`) VALUES
(1, 'Pink Tulip', 200.00, 'PinkTulip.webp'),
(2, 'Saffron', 250.00, 'saffron.webp'),
(3, 'Rose', 250.00, 'rose.webp'),
(4, 'Primrose', 350.00, 'primrose.webp'),
(5, 'Poppy', 250.00, 'poppy.webp'),
(8, 'Tulip', 450.00, 'tulip.jpg'),
(10, 'Lotus', 550.00, 'lotus1.jpeg'),
(11, 'Lily', 350.00, 'lily.webp'),
(16, 'Lavender', 200.00, 'lavender.jpg'),
(18, 'Hosta', 650.00, 'hosta.webp'),
(22, 'Datura', 250.00, '6762893ae2f7d_Datura2.jpg'),
(24, 'Iris', 700.00, 'IRIS.jpg'),
(26, 'Iris White', 950.00, 'Iris White.jpg'),
(27, 'Sunflower', 550.00, 'Sunflower.jpg'),
(28, 'Orchid', 1200.00, 'Orchid.webp'),
(30, 'Black Rose', 950.00, '6761a824e0787_Black Rose 2.webp');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_order_info`
--

CREATE TABLE `tbl_order_info` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `full_name` varchar(255) NOT NULL,
  `address` text NOT NULL,
  `city` varchar(100) NOT NULL,
  `pin_code` varchar(20) NOT NULL,
  `payment_method` varchar(50) NOT NULL,
  `products` text NOT NULL,
  `total_price` decimal(10,2) NOT NULL,
  `order_date` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_order_info`
--

INSERT INTO `tbl_order_info` (`id`, `user_id`, `full_name`, `address`, `city`, `pin_code`, `payment_method`, `products`, `total_price`, `order_date`) VALUES
(3, 2, 'Patel Bhoomi Jitendrabhai', '83,nandanvan Township', 'Siddhpur', '384151', 'Cash on Delivery', '[{\"id\":\"27\",\"name\":\"Sunflower\",\"price\":\"550.00\",\"image\":\"Sunflower.jpg\"},{\"id\":\"28\",\"name\":\"Orchid\",\"price\":\"1200.00\",\"image\":\"Orchid.webp\"}]', 1750.00, '2024-12-18 09:35:04'),
(4, 5, 'Gandhi Bonny H', '84,nandanvan Township', 'Siddhpur', '384151', 'Cash on Delivery', '[{\"id\":\"30\",\"name\":\"Black Rose\",\"price\":\"950.00\",\"image\":\"6761a824e0787_Black Rose 2.webp\"},{\"id\":\"11\",\"name\":\"Lily\",\"price\":\"350.00\",\"image\":\"lily.webp\"}]', 1300.00, '2024-12-18 09:45:53'),
(5, 9, 'Arunaben Bharatbhai mewada', '83,nandanvan Township', 'Siddhpur', '384151', 'Cash on Delivery', '[{\"id\":\"10\",\"name\":\"Lotus\",\"price\":\"550.00\",\"image\":\"lotus1.jpeg\"}]', 550.00, '2024-12-18 10:04:43'),
(6, 4, 'Suthar Smit Kalpeshbhai', '02,Bhaikaka Soceity', 'Siddhpur', '384151', 'Cash on Delivery', '[{\"id\":\"27\",\"name\":\"Sunflower\",\"price\":\"550.00\",\"image\":\"Sunflower.jpg\"},{\"id\":\"28\",\"name\":\"Orchid\",\"price\":\"1200.00\",\"image\":\"Orchid.webp\"},{\"id\":\"30\",\"name\":\"Black Rose\",\"price\":\"950.00\",\"image\":\"6761a824e0787_Black Rose 2.webp\"}]', 2700.00, '2024-12-18 10:14:59');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_user_info`
--

CREATE TABLE `tbl_user_info` (
  `user_id` int(100) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `gender` varchar(10) NOT NULL,
  `phone_no` varchar(10) NOT NULL,
  `b_date` varchar(10) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_user_info`
--

INSERT INTO `tbl_user_info` (`user_id`, `full_name`, `gender`, `phone_no`, `b_date`, `email`, `password`) VALUES
(1, 'Mewada Zalak Bharatbhai', ' female', '7990927988', '2003-12-03', 'ishanmewada32@gmail.com', '123'),
(2, 'Patel bhoomi J', ' female', '9825450190', '2003-10-03', 'bhoomi@gmail.com', '310'),
(4, 'Mewada smit K', ' male', '9865321254', '2004-08-30', 'smit@gmail.com', '000'),
(5, 'Gandhi Bonny H', ' female', '7856325969', '2004-10-02', 'b12@gmail.com', 'bonny'),
(9, 'Arunaben Bharatbhai mewada', ' female', '8200884997', '1980-12-30', 'a@gmail.com', '3012');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `tbl_admin_info`
--
ALTER TABLE `tbl_admin_info`
  ADD PRIMARY KEY (`admin_id`),
  ADD UNIQUE KEY `phone_no` (`phone_no`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `tbl_flower_info`
--
ALTER TABLE `tbl_flower_info`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_order_info`
--
ALTER TABLE `tbl_order_info`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_user_info`
--
ALTER TABLE `tbl_user_info`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `phone_no` (`phone_no`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `tbl_admin_info`
--
ALTER TABLE `tbl_admin_info`
  MODIFY `admin_id` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `tbl_flower_info`
--
ALTER TABLE `tbl_flower_info`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT for table `tbl_order_info`
--
ALTER TABLE `tbl_order_info`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `tbl_user_info`
--
ALTER TABLE `tbl_user_info`
  MODIFY `user_id` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
