-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 08, 2025 at 08:51 PM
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
-- Database: `geallian_rey`
--

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `order_date` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `p_id` int(255) NOT NULL,
  `p_name` varchar(255) NOT NULL,
  `p_price` int(255) NOT NULL,
  `p_quantity` int(255) NOT NULL,
  `p_image` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`p_id`, `p_name`, `p_price`, `p_quantity`, `p_image`) VALUES
(1, 'COATSHINE', 180, 5, 'COATSHINE.JPG'),
(2, 'LC-VIT', 160, 5, 'LC-VIT.JPG'),
(3, 'LC-VIT PLUS', 140, 5, 'LC-VIT PLUS.JPG'),
(4, 'TEAR STAIN REMOVER', 139, 5, 'TEAR STAIN REMOVER.JPG'),
(5, 'EYE CARE', 139, 5, 'EYE CARE.JPG'),
(6, 'EAR CARE', 139, 5, 'EAR CARE.JPG'),
(7, 'EAR MITE', 169, 5, 'EAR MITE.JPG'),
(8, 'DOG FOOD', 190, 5, 'COATSHINE.JPG'),
(9, 'CAT FOOD', 140, 5, 'CAT FOOD.JPG');

-- --------------------------------------------------------

--
-- Table structure for table `services`
--

CREATE TABLE `services` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `category` enum('long_coat','short_coat','add_on') NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `services`
--

INSERT INTO `services` (`id`, `name`, `description`, `price`, `category`, `created_at`) VALUES
(1, 'Small Breed Long Coat', 'Includes: Haircut, Bathing, Blow Dry, Nail Trim, Ear cleaning', 500.00, 'long_coat', '2025-05-08 14:48:45'),
(2, 'Medium Breed Long Coat', 'Includes: Haircut, Bathing, Blow Dry, Nail Trim, Ear cleaning', 700.00, 'long_coat', '2025-05-08 14:48:45'),
(3, 'Large Breed Long Coat', 'Includes: Haircut, Bathing, Blow Dry, Nail Trim, Ear cleaning', 900.00, 'long_coat', '2025-05-08 14:48:45'),
(4, 'XLarge Breed Long Coat', 'Includes: Haircut, Bathing, Blow Dry, Nail Trim, Ear cleaning', 1200.00, 'long_coat', '2025-05-08 14:48:45'),
(5, 'Small Breed Short Coat', 'Includes: Haircut, Bathing, Blow Dry, Nail Trim, Ear cleaning', 350.00, 'short_coat', '2025-05-08 14:48:45'),
(6, 'Medium Breed Short Coat', 'Includes: Haircut, Bathing, Blow Dry, Nail Trim, Ear cleaning', 500.00, 'short_coat', '2025-05-08 14:48:45'),
(7, 'Large Breed Short Coat', 'Includes: Haircut, Bathing, Blow Dry, Nail Trim, Ear cleaning', 600.00, 'short_coat', '2025-05-08 14:48:45'),
(8, 'XLarge Breed Short Coat', 'Includes: Haircut, Bathing, Blow Dry, Nail Trim, Ear cleaning', 700.00, 'short_coat', '2025-05-08 14:48:45'),
(9, 'Tooth Brush', 'Professional gum and teeth cleansing', 150.00, 'add_on', '2025-05-08 14:48:45'),
(10, 'Anal Sac Cleaning', 'Professional cleaning and trimming of anal sac area', 150.00, 'add_on', '2025-05-08 14:48:45');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('user','owner') NOT NULL DEFAULT 'user'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `full_name`, `email`, `password`, `role`) VALUES
(1, 'Geallian Rey', 'owner@a', '$2y$10$TfoS13kMSj3L.EBi4kktK.HgFPhROT0Icfnufw4yGXr8JbsBYscmu', 'owner'),
(2, 'Alex Lakad', 'alexlk@gmail.com', '$2y$10$puL.SQFSIxRaYv9PaO2cXeU28aswjCJb6KYG.VFRKHNHt63hZA0Iy', 'user'),
(3, 'Charlene Aurea', 'charlene@gmail.com', '$2y$10$U53YtuY9twkDwEhKFLYE2OYduDZMalXALEhmHWzuB3n7Kt75OjeRG', 'user');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`p_id`);

--
-- Indexes for table `services`
--
ALTER TABLE `services`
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
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `p_id` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `services`
--
ALTER TABLE `services`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `orders_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`p_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
