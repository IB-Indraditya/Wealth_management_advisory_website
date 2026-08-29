-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jul 31, 2025 at 05:04 PM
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
-- Database: `fooddelivery`
--

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `food_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `total_price` decimal(10,2) NOT NULL,
  `delivery_address` text NOT NULL,
  `payment_method` varchar(50) NOT NULL,
  `order_status` varchar(50) DEFAULT 'Pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `status` varchar(50) DEFAULT 'Pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `user_id`, `food_id`, `quantity`, `total_price`, `delivery_address`, `payment_method`, `order_status`, `created_at`, `status`) VALUES
(8, 1, 3, 2, 178.00, 'Kolkata', 'UPI', 'Paid', '2025-07-27 10:51:37', 'Delivered'),
(9, 1, 1, 1, 145.00, 'Kolkata', 'UPI', 'Paid', '2025-07-27 10:51:37', 'Delivered'),
(10, 1, 8, 4, 236.00, 'Habra', 'Cash on Delivery', 'Pending', '2025-07-27 15:57:22', 'Pending'),
(11, 1, 6, 2, 318.00, 'Habra', 'Cash on Delivery', 'Pending', '2025-07-27 15:57:22', 'Pending'),
(12, 1, 5, 1, 119.00, 'Habra', 'Cash on Delivery', 'Pending', '2025-07-27 15:57:22', 'Pending'),
(13, 1, 3, 2, 178.00, 'Habra', 'Cash on Delivery', 'Pending', '2025-07-27 15:57:22', 'Pending'),
(14, 4, 14, 1, 36.00, 'Chennai', 'Cash on Delivery', 'Pending', '2025-07-27 18:07:57', 'Pending'),
(15, 4, 13, 1, 42.00, 'Chennai', 'Cash on Delivery', 'Pending', '2025-07-27 18:07:57', 'Pending'),
(16, 4, 10, 1, 12.00, 'Chennai', 'Cash on Delivery', 'Pending', '2025-07-27 18:07:57', 'Pending'),
(17, 4, 9, 1, 22.00, 'Chennai', 'Cash on Delivery', 'Pending', '2025-07-27 18:07:57', 'Pending'),
(18, 4, 3, 2, 178.00, 'Chennai', 'Cash on Delivery', 'Pending', '2025-07-27 18:07:57', 'Pending');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `food_id` (`food_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `orders_ibfk_2` FOREIGN KEY (`food_id`) REFERENCES `foodpost` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
