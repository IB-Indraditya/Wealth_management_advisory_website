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
-- Table structure for table `foodpost`
--

CREATE TABLE `foodpost` (
  `id` int(11) NOT NULL,
  `food_name` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `food_image` varchar(255) DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `foodpost`
--

INSERT INTO `foodpost` (`id`, `food_name`, `description`, `food_image`, `price`, `created_at`) VALUES
(1, 'Masala Dhosa', 'Masala Dosa is a popular South Indian breakfast where a crispy crepe made of fermented rice and lentil batter is served with flavorful spiced potato curry.', 'uploads/1753521544_Mysore-masala-dosa-recipe@palates-desire.webp', 145.00, '2025-07-26 09:19:04'),
(2, 'Idli', 'Idli is a soft, fluffy, steamed cake from fermented rice and black lentil batter. It has a subtle, mildly tangy taste thanks to the fermentation process.', 'uploads/1753599097_images.webp', 59.00, '2025-07-27 06:51:37'),
(3, 'Pizza', 'Pizza is sold fresh or frozen, whole or in portion-size slices.  There are frozen pizzas with raw ingredients and self-rising crusts.', 'uploads/1753599386_images (1).webp', 89.00, '2025-07-27 06:56:26'),
(4, 'Chicken 65', 'It is made using boneless chicken pieces marinated with some spices and deep fried. I remember having this at Buhari hotel in the flavours stuck with me forever. ', 'uploads/1753607088_images (2).webp', 72.00, '2025-07-27 09:04:48'),
(5, 'Cheese Pasta', 'Food provides essential nutrients for health and well being.', 'uploads/1753630955_Easy-Cheese-Pasta-Sauce-Recipe-34.jpg', 119.00, '2025-07-27 15:42:35'),
(6, 'Butter Noodles', 'The combination of butter, cheese, and starchy pasta water creates a velvety, buttery sauce that lightly coats the noodles', 'uploads/1753631040_download.jpg', 159.00, '2025-07-27 15:44:00'),
(7, 'Veg Noodles', 'Veg Noodles, can take veggies like capsicum, carrots, cabbage, and spring onions, often seasoned with soy sauce, vinegar, green chili sauce, and garlic.', 'uploads/1753631252_veg-noodles-vegetable-noodles-recipe.jpg', 85.00, '2025-07-27 15:47:32'),
(8, 'Cheese Burger', 'This is one of the best Burger joints in Kolkata with a chilled out ambience, awesome music and most importantly the food is to die for.', 'uploads/1753631709_Ultimate-Veggie-Burgers-FT-Recipe-0821-5d7532c53a924a7298d2175cf1d4219f.jpg', 59.00, '2025-07-27 15:55:32'),
(9, 'Black Coffee', 'Coffee is a beverage brewed from roasted, ground coffee beans. Darkly colored, bitter, and slightly acidic, coffee has a stimulating effect on humans', 'uploads/1753637972_A_small_cup_of_coffee.JPG', 22.00, '2025-07-27 17:39:32'),
(10, 'Green Tea', 'Green tea is prepared by steaming and pan-frying the Camellia sinensis leaves and then drying them. ', 'uploads/1753638041_download (4).jpg', 12.00, '2025-07-27 17:40:41'),
(11, 'Coca Cola', 'It\'s a cola-flavored beverage with a distinct, powerful flavor profile that sets it apart from other soft drinks. ', 'uploads/1753638630_cola-ice-glass-isolated-on-600nw-2444619017.webp', 29.00, '2025-07-27 17:50:30'),
(12, 'Fruit Drinks', 'That moist and fruity dish is simply delectable. Similar to fruit or tasting of fruit.', 'uploads/1753638780_glass-with-orange-juice-8JM399A-600.jpg', 24.00, '2025-07-27 17:53:00'),
(13, 'Fruit Cake', 'Raisins, currants, dates, and apricots are commonly used dried fruits in fruitcakes. ', 'uploads/1753638894_Fruitcake-Loaf-Cake-close-up-of-cut-cake-and-slice-on-white-plate.webp', 42.00, '2025-07-27 17:54:54'),
(14, 'Chocolate Pastry', 'Order pastry cakes online at the best price from Bakingo, the best bakery shop. Buy pastries online in any flavor.', 'uploads/1753639003_image-8LDDGZ-1706080808.jpg', 36.00, '2025-07-27 17:56:43'),
(15, 'Pineapple Pastry', 'Order pineapple pastry cakes online at the best price from this restaurant, the best bakery shop. Buy pastries online in any flavor.', 'uploads/1753639115_IMG_0745-scaled.jpg', 32.00, '2025-07-27 17:58:35'),
(16, 'Vegetable Sandwich', 'A well-made sandwich with whole-grain bread, lean protein, and plenty of vegetables can be a nutritious and satisfying choice.', 'uploads/1753639282_sandwich_1339-1108.avif', 38.00, '2025-07-27 18:01:22');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `foodpost`
--
ALTER TABLE `foodpost`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `foodpost`
--
ALTER TABLE `foodpost`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
