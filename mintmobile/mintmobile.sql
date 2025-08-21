-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 25, 2023 at 08:09 PM
-- Server version: 10.4.28-MariaDB
-- PHP Version: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `mintmobile`
--

-- --------------------------------------------------------

--
-- Table structure for table `product`
--

CREATE TABLE `product` (
  `id` int(10) NOT NULL,
  `name` varchar(100) NOT NULL,
  `price` varchar(100) NOT NULL,
  `image` varchar(100) NOT NULL,
  `description` varchar(10000) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `product`
--

INSERT INTO `product` (`id`, `name`, `price`, `image`, `description`) VALUES
(1, 'Samsung S21 FE', '39,999', 'sm-s21-fe.jpeg', 'Exynos 2100, Octa Core, 2.9 GHz Processor <br>\r\n8 GB RAM, 128 GB inbuilt <br>\r\n4500 mAh Battery with 25W Fast Charging\r\n6.4 inches, 1080 x 2340 px, 120 Hz Display with Punch Hole <br> 12 MP + 12 MP + 8 MP Triple Rear & 32 MP Front Camera <br>'),
(2, 'Samsung M14', '14,999', 'sm-m14.jpeg', 'Exynos 1330, Octa Core, 2.4 GHz Processor <br>\r\n6 GB RAM, 128 GB inbuilt <br>\r\n6000 mAh Battery with 25W Fast Charging <br>\r\n6.6 inches, 1080 x 2408 px, 90 Hz Display with Water Drop Notch <br>\r\n50 MP + 2 MP + 2 MP Triple Rear & 13 MP Front Camera'),
(3, 'Samsung M04 ', '8,199', 'sm-m04.jpeg', 'Helio P35, Octa Core, 2.3 GHz Processor <br>\r\n4 GB RAM, 128 GB inbuilt <br>\r\n5000 mAh Battery with 15W Fast Charging <br>\r\n6.5 inches, 720 x 1600 px Display with Water Drop Notch <br>\r\n13 MP + 2 MP Dual Rear & 5 MP Front Camera'),
(4, 'Vivo V27 ', '32,999', 'vivo-v27.jpeg', 'Dimensity 7200, Octa Core, 2.8 GHz Processor<br>\r\n8 GB RAM, 128 GB inbuilt<br>\r\n4600 mAh Battery with 66W Fast Charging<br>\r\n6.78 inches, 1080 x 2400 px, 120 Hz Display with Punch Hole<br>\r\n50 MP + 8 MP + 2 MP Triple Rear & 50 MP Front Camera'),
(5, 'Vivo T2X ', '15,999', 'vivo-t2x.jpeg', 'Dimensity 6020, Octa Core, 2.2 GHz Processor<br>\r\n8 GB RAM, 128 GB inbuilt<br>\r\n5000 mAh Battery with 18W Fast Charging<br>\r\n6.58 inches, 1080 x 2408 px Display with Water Drop Notch<br>\r\n50 MP + 2 MP Dual Rear & 8 MP Front Camera'),
(6, 'Vivo U3X ', '8,999', 'vivo-u3x.jpeg', 'Snapdragon 480 , Octa Core, 2 GHz Processor<br>\r\n6 GB RAM, 64 GB inbuilt<br>\r\n5000 mAh Battery with 18W Fast Charging<br>\r\n6.58 inches, 1080 x 2408 px, 90 Hz Display with Water Drop Notch<br>\r\n13 MP + 2 MP Dual Rear & 8 MP Front Camera'),
(7, 'iQOO Z6 Lite ', '13,999', 'iqoo-z6-lite.jpeg', 'Snapdragon 4 Gen 1, Octa Core, 2 GHz Processor<br>\r\n6 GB RAM, 128 GB inbuilt<br>\r\n5000 mAh Battery with 18W Fast Charging<br>\r\n6.58 inches, 1080 x 2408 px, 120 Hz Display with Water Drop Notch<br>\r\n50 MP + 2 MP Dual Rear & 8 MP Front Camera'),
(8, 'iQOO 11', '54,999', 'iqoo-11.jpeg', 'Snapdragon 8 Gen2, Octa Core, 3.2 GHz Processor<br>\r\n8 GB RAM, 256 GB inbuilt<br>\r\n5000 mAh Battery with 120W Fast Charging<br>\r\n6.78 inches, 1440 x 3200 px, 144 Hz Display with Punch Hole<br>\r\n50 MP + 13 MP + 8 MP Triple Rear & 16 MP Front Camera'),
(9, 'OnePlus Nord 3 ', '36,599', 'oneplus-nord3.jpeg', 'Dimensity 9000, Octa Core, 3.05 GHz Processor<br>\r\n16 GB RAM, 256 GB inbuilt<br>\r\n5000 mAh Battery with 80W Fast Charging<br>\r\n6.74 inches, 1240 x 2772 px, 120 Hz Display with Punch Hole<br>\r\n50 MP + 8 MP + 2 MP Triple Rear & 16 MP Front Camera'),
(10, 'OnePlus Nord 2 ', '24,999', 'oneplus-nord2.jpeg', 'Dimensity 1200 AI, Octa Core, 3 GHz Processor<br>\r\n8 GB RAM, 128 GB inbuilt<br>\r\n4500 mAh Battery with 65W Fast Charging<br>\r\n6.43 inches, 1080 x 2400 px, 90 Hz Display with Punch Hole<br>\r\n50 MP + 8 MP + 2 MP Triple Rear & 32 MP Front Camera');

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `id` int(10) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `mobile` varchar(100) NOT NULL,
  `address` varchar(100) NOT NULL,
  `pass` varchar(100) NOT NULL,
  `cnfpass` varchar(100) NOT NULL,
  `mobileorder` varchar(100) NOT NULL,
  `payment` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`id`, `name`, `email`, `mobile`, `address`, `pass`, `cnfpass`, `mobileorder`, `payment`) VALUES
(1, 'Devendra', 'dchauhan2553@gmail.com', '8490888499', 'Pardi, Valsad.', '123', '123', 'Samsung M14', '14,999'),
(2, 'Darshan', 'darshanraval230@gmail.com', '9858869384', 'Valsad', '123', '123', 'Samsung S21 FE', '39,999');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `product`
--
ALTER TABLE `product`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `product`
--
ALTER TABLE `product`
  MODIFY `id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
