-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Mar 10, 2026 at 08:02 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `pdo2`
--

-- --------------------------------------------------------

--
-- Table structure for table `customers`
--

CREATE TABLE `customers` (
  `customer_id` int(11) NOT NULL,
  `first_name` varchar(50) NOT NULL,
  `last_name` varchar(50) NOT NULL,
  `phone_number` varchar(15) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `customers`
--

INSERT INTO `customers` (`customer_id`, `first_name`, `last_name`, `phone_number`) VALUES
(1, 'dada', 'dada', 'dada'),
(2, 'prince', 'cabute', '2323232'),
(3, 'prince', 'cabute', '2323232'),
(4, 'prince', 'cabute', '2323232'),
(5, 'prince', 'cabute', '2323232'),
(6, 'prince', 'cabute', '2323232'),
(7, 'prince', 'cabute', '2323232'),
(8, 'prince', 'cabute', '2323232'),
(9, 'prince', 'cabute', '2323232'),
(10, 'prince', 'cabute', '2323232'),
(11, 'prince', 'cabute', '2323232'),
(12, 'prince', 'cabute', '2323232'),
(13, 'prince', 'cabute', '2323232'),
(14, 'prince', 'cabute', '2323232'),
(15, 'prince', 'cabute', '2323232'),
(16, 'prince', 'cabute', '2323232'),
(17, 'prince', 'cabute', '2323232'),
(18, 'prince', 'cabute', '2323232'),
(19, 'prince', 'cabute', '2323232'),
(20, 'prince', 'cabute', '2323232'),
(21, 'prince', 'cabute', '2323232'),
(22, 'prince', 'cabute', '2323232'),
(23, 'prince', 'cabute', '2323232'),
(24, 'prince', 'cabute', '2323232'),
(25, 'prince', 'cabute', '2323232'),
(26, 'prince', 'cabute', '2323232'),
(27, 'prince', 'cabute', '2323232'),
(28, '', '', ''),
(29, '', '', ''),
(30, '', '', ''),
(31, 'prince', 'cabute', '2323232'),
(32, '', '', ''),
(33, '', '', ''),
(34, 'prince', 'cabute', '2323232'),
(35, 'prince', 'cabute', '2323232'),
(36, 'prince', 'cabute', '2323232'),
(37, 'prince', 'cabute', '2323232'),
(38, 'niga', 'naldo', '2323232'),
(39, 'test', 'test', '2323232'),
(40, 'prince', 'cabute', '2323232'),
(41, 'prince', 'cabute', '2323232'),
(42, 'prince', 'cabute', '2323232'),
(43, 'prince', 'cabute', '2323232'),
(44, '', '', '');

-- --------------------------------------------------------

--
-- Table structure for table `menuitems`
--

CREATE TABLE `menuitems` (
  `item_id` int(11) NOT NULL,
  `dish_name` varchar(100) NOT NULL,
  `price` decimal(5,0) NOT NULL,
  `category` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `menuitems`
--

INSERT INTO `menuitems` (`item_id`, `dish_name`, `price`, `category`) VALUES
(1, 'niga', 222, 'dick'),
(2, 'bilat', 2, 'tite');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `order_id` int(11) NOT NULL,
  `customer_id` int(11) NOT NULL,
  `item_id` int(11) NOT NULL,
  `order_date` datetime NOT NULL,
  `quantity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`order_id`, `customer_id`, `item_id`, `order_date`, `quantity`) VALUES
(3, 39, 1, '2026-03-06 01:35:21', 3),
(4, 40, 1, '2026-03-06 01:39:32', 2),
(5, 41, 1, '2026-03-06 01:40:19', 2),
(6, 42, 1, '2026-03-06 01:40:54', 2);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `customers`
--
ALTER TABLE `customers`
  ADD PRIMARY KEY (`customer_id`);

--
-- Indexes for table `menuitems`
--
ALTER TABLE `menuitems`
  ADD PRIMARY KEY (`item_id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`order_id`),
  ADD KEY `orders_ibfk_1` (`customer_id`),
  ADD KEY `orders_ibfk_2` (`item_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `customers`
--
ALTER TABLE `customers`
  MODIFY `customer_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=45;

--
-- AUTO_INCREMENT for table `menuitems`
--
ALTER TABLE `menuitems`
  MODIFY `item_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `order_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`customer_id`),
  ADD CONSTRAINT `orders_ibfk_2` FOREIGN KEY (`item_id`) REFERENCES `menuitems` (`item_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
