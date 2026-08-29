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
-- Table structure for table `gallery`
--

CREATE TABLE `gallery` (
  `id` int(11) NOT NULL,
  `media_url` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `gallery`
--

INSERT INTO `gallery` (`id`, `media_url`) VALUES
(5, 'gallery/1753636010_Ultimate-Veggie-Burgers-FT-Recipe-0821-5d7532c53a924a7298d2175cf1d4219f.jpg'),
(6, 'gallery/1753636010_veg-noodles-vegetable-noodles-recipe.jpg'),
(7, 'gallery/1753636010_download.jpg'),
(8, 'gallery/1753636010_Easy-Cheese-Pasta-Sauce-Recipe-34.jpg'),
(10, 'https://www.mistay.in/travel-blog/content/images/2020/07/Oberoid-1.jpg'),
(11, 'https://b.zmtcdn.com/data/pictures/0/20931680/ece67d31f44e0400fb92c1fbde6a5560.jpeg?fit=around|750:500&crop=750:500;*,*'),
(12, 'https://assets.cntraveller.in/photos/66f3a5a67597ce29202525ae/1:1/w_2902,h_2902,c_limit/himur%20heshel%20DSC01876~2.JPG'),
(13, 'https://b.zmtcdn.com/data/pictures/1/19314111/ed522b1da33687ab0983914344a038f2_featured_v2.jpg'),
(14, 'gallery/1753639994_sandwich_1339-1108.avif'),
(16, 'gallery/1753639994_image-8LDDGZ-1706080808.jpg'),
(17, 'gallery/1753639994_Fruitcake-Loaf-Cake-close-up-of-cut-cake-and-slice-on-white-plate.webp'),
(18, 'gallery/1753639994_glass-with-orange-juice-8JM399A-600.jpg');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `gallery`
--
ALTER TABLE `gallery`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `gallery`
--
ALTER TABLE `gallery`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
