-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 30, 2026 at 12:22 PM
-- Server version: 10.11.19-MariaDB
-- PHP Version: 8.3.37

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `school_canteen_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `activity`
--

CREATE TABLE `activity` (
  `ActivityID` int(11) NOT NULL,
  `Action` varchar(100) NOT NULL,
  `ProductID` int(11) DEFAULT NULL,
  `UserID` int(11) DEFAULT NULL,
  `Timestamp` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `activity`
--

INSERT INTO `activity` (`ActivityID`, `Action`, `ProductID`, `UserID`, `Timestamp`) VALUES
(1, 'Restock recorded', 21, NULL, '2026-11-30 05:41:53'),
(2, 'Restock recorded', 15, NULL, '2026-11-30 11:01:22'),
(5, 'Restock recorded', 14, 3, '2026-11-30 11:07:30'),
(6, 'Restock recorded', 9, 3, '2026-11-30 11:07:48');

-- --------------------------------------------------------

--
-- Table structure for table `category`
--

CREATE TABLE `category` (
  `CategoryID` int(11) NOT NULL,
  `CategoryName` varchar(100) NOT NULL,
  `Priority` enum('High','Medium','Low') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `category`
--

INSERT INTO `category` (`CategoryID`, `CategoryName`, `Priority`) VALUES
(1, 'Beverages', 'High'),
(2, 'Canned Goods', 'Medium'),
(3, 'Snacks', 'High'),
(4, 'Personal Care', 'Low'),
(5, 'Dairy', 'High'),
(6, 'Apparel', 'Low');

-- --------------------------------------------------------

--
-- Table structure for table `product`
--

CREATE TABLE `product` (
  `ProductID` int(11) NOT NULL,
  `ProductName` varchar(150) NOT NULL,
  `CategoryID` int(11) NOT NULL,
  `SizeID` int(11) DEFAULT NULL,
  `Price` decimal(10,2) NOT NULL,
  `CostPrice` decimal(10,2) DEFAULT NULL,
  `Stock` int(11) NOT NULL DEFAULT 0,
  `ExpirationDate` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `product`
--

INSERT INTO `product` (`ProductID`, `ProductName`, `CategoryID`, `SizeID`, `Price`, `CostPrice`, `Stock`, `ExpirationDate`) VALUES
(1, 'Bottled Water', 1, 2, 15.00, NULL, 58, '2027-06-15'),
(2, 'Bottled Water', 1, 3, 25.00, NULL, 20, '2027-07-10'),
(3, 'Orange Juice', 1, 2, 20.00, NULL, 25, '2027-05-20'),
(4, 'Iced Tea', 1, 2, 18.00, NULL, 20, '2027-04-15'),
(5, 'Canned Sardines', 2, NULL, 25.00, NULL, 15, '2028-01-15'),
(6, 'Canned Tuna', 2, NULL, 35.00, NULL, 12, '2028-03-10'),
(7, 'Corned Beef', 2, NULL, 40.00, NULL, 10, '2028-02-20'),
(8, 'Potato Chips', 3, NULL, 15.00, NULL, 30, '2027-03-15'),
(9, 'Chocolate Bar', 3, NULL, 20.00, NULL, 35, '2027-04-20'),
(10, 'Biscuits', 3, NULL, 10.00, NULL, 40, '2027-05-10'),
(11, 'Cookies', 3, NULL, 15.00, NULL, 20, '2027-06-01'),
(12, 'Bath Soap', 4, NULL, 25.00, NULL, 15, NULL),
(13, 'Shampoo Sachet', 4, NULL, 8.00, NULL, 30, NULL),
(14, 'Toothpaste', 4, NULL, 35.00, NULL, 20, NULL),
(15, 'Fresh Milk', 5, NULL, 30.00, NULL, 20, '2026-12-15'),
(16, 'Chocolate Milk', 5, 2, 25.00, NULL, 20, '2026-12-20'),
(17, 'Yogurt Drink', 5, 2, 20.00, NULL, 15, '2026-12-10'),
(19, 'OJT Uniform', 6, 7, 450.00, NULL, 8, NULL),
(20, 'School Shirt', 6, 5, 250.00, NULL, 12, NULL),
(21, 'Onion Rings', 3, NULL, 30.00, NULL, 20, '0000-00-00'),
(22, 'Bottled Water', 1, 1, 10.00, NULL, 30, NULL),
(23, 'PE Uniform', 6, 6, 250.00, NULL, 10, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `restock`
--

CREATE TABLE `restock` (
  `RestockID` int(11) NOT NULL,
  `ProductID` int(11) NOT NULL,
  `Quantity` int(11) NOT NULL,
  `Date` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `restock`
--

INSERT INTO `restock` (`RestockID`, `ProductID`, `Quantity`, `Date`) VALUES
(1, 1, 10, '2026-11-30'),
(2, 1, 8, '2026-11-30'),
(3, 22, 10, '2026-11-30'),
(4, 1, 10, '2026-11-30'),
(5, 21, 10, '2026-11-30'),
(6, 15, 5, '2026-11-30'),
(9, 14, 10, '2026-11-30'),
(10, 9, 10, '2026-11-30');

-- --------------------------------------------------------

--
-- Table structure for table `saledetails`
--

CREATE TABLE `saledetails` (
  `SaleDetailID` int(11) NOT NULL,
  `SaleID` int(11) NOT NULL,
  `ProductID` int(11) NOT NULL,
  `Quantity` int(11) NOT NULL,
  `UnitCost` decimal(10,2) NOT NULL,
  `UnitPrice` decimal(10,2) NOT NULL,
  `Subtotal` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sales`
--

CREATE TABLE `sales` (
  `SaleID` int(11) NOT NULL,
  `UserID` int(11) DEFAULT NULL,
  `SaleDate` timestamp NULL DEFAULT current_timestamp(),
  `TotalAmount` decimal(10,2) NOT NULL DEFAULT 0.00
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `size`
--

CREATE TABLE `size` (
  `SizeID` int(11) NOT NULL,
  `SizeName` varchar(50) NOT NULL,
  `SizeType` enum('Volume','Apparel','Other') NOT NULL,
  `VolumeML` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `size`
--

INSERT INTO `size` (`SizeID`, `SizeName`, `SizeType`, `VolumeML`) VALUES
(1, '350 mL', 'Volume', 350),
(2, '500 mL', 'Volume', 500),
(3, '1 Liter', 'Volume', 1000),
(4, '1.5 Liters', 'Volume', 1500),
(5, 'Small', 'Apparel', NULL),
(6, 'Medium', 'Apparel', NULL),
(7, '3 Liters', 'Volume', 1000),
(8, 'Extra Large', 'Apparel', NULL),
(9, 'Extra', 'Volume', 2000);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `UserID` int(11) NOT NULL,
  `UserName` varchar(100) NOT NULL,
  `PasswordHash` varchar(255) NOT NULL,
  `Role` enum('Administrator','Staff') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`UserID`, `UserName`, `PasswordHash`, `Role`) VALUES
(1, 'Vengie', '$2y$10$/3rNR7nUHjGpU3solUoYIOR7cXDjsXnmQ85tdFx6xHI4wnoTwd7De', 'Administrator'),
(3, 'Juan', '$2y$10$tg7gKWB/CvKyEMMvKtbwtuQBln2wj1ULQPsEXqX2uM4J5.s0m.oXi', 'Staff');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `activity`
--
ALTER TABLE `activity`
  ADD PRIMARY KEY (`ActivityID`),
  ADD KEY `ProductID` (`ProductID`),
  ADD KEY `UserID` (`UserID`);

--
-- Indexes for table `category`
--
ALTER TABLE `category`
  ADD PRIMARY KEY (`CategoryID`),
  ADD UNIQUE KEY `CategoryName` (`CategoryName`);

--
-- Indexes for table `product`
--
ALTER TABLE `product`
  ADD PRIMARY KEY (`ProductID`),
  ADD KEY `CategoryID` (`CategoryID`),
  ADD KEY `SizeID` (`SizeID`);

--
-- Indexes for table `restock`
--
ALTER TABLE `restock`
  ADD PRIMARY KEY (`RestockID`),
  ADD KEY `ProductID` (`ProductID`);

--
-- Indexes for table `saledetails`
--
ALTER TABLE `saledetails`
  ADD PRIMARY KEY (`SaleDetailID`),
  ADD KEY `SaleID` (`SaleID`),
  ADD KEY `ProductID` (`ProductID`);

--
-- Indexes for table `sales`
--
ALTER TABLE `sales`
  ADD PRIMARY KEY (`SaleID`),
  ADD KEY `UserID` (`UserID`);

--
-- Indexes for table `size`
--
ALTER TABLE `size`
  ADD PRIMARY KEY (`SizeID`),
  ADD UNIQUE KEY `SizeName` (`SizeName`,`SizeType`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`UserID`),
  ADD UNIQUE KEY `UserName` (`UserName`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `activity`
--
ALTER TABLE `activity`
  MODIFY `ActivityID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `category`
--
ALTER TABLE `category`
  MODIFY `CategoryID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `product`
--
ALTER TABLE `product`
  MODIFY `ProductID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT for table `restock`
--
ALTER TABLE `restock`
  MODIFY `RestockID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `saledetails`
--
ALTER TABLE `saledetails`
  MODIFY `SaleDetailID` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `sales`
--
ALTER TABLE `sales`
  MODIFY `SaleID` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `size`
--
ALTER TABLE `size`
  MODIFY `SizeID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `UserID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `activity`
--
ALTER TABLE `activity`
  ADD CONSTRAINT `activity_ibfk_1` FOREIGN KEY (`ProductID`) REFERENCES `product` (`ProductID`) ON DELETE SET NULL,
  ADD CONSTRAINT `activity_ibfk_2` FOREIGN KEY (`UserID`) REFERENCES `users` (`UserID`) ON DELETE SET NULL;

--
-- Constraints for table `product`
--
ALTER TABLE `product`
  ADD CONSTRAINT `product_ibfk_1` FOREIGN KEY (`CategoryID`) REFERENCES `category` (`CategoryID`),
  ADD CONSTRAINT `product_ibfk_2` FOREIGN KEY (`SizeID`) REFERENCES `size` (`SizeID`);

--
-- Constraints for table `restock`
--
ALTER TABLE `restock`
  ADD CONSTRAINT `restock_ibfk_1` FOREIGN KEY (`ProductID`) REFERENCES `product` (`ProductID`);

--
-- Constraints for table `saledetails`
--
ALTER TABLE `saledetails`
  ADD CONSTRAINT `saledetails_ibfk_1` FOREIGN KEY (`SaleID`) REFERENCES `sales` (`SaleID`) ON DELETE CASCADE,
  ADD CONSTRAINT `saledetails_ibfk_2` FOREIGN KEY (`ProductID`) REFERENCES `product` (`ProductID`);

--
-- Constraints for table `sales`
--
ALTER TABLE `sales`
  ADD CONSTRAINT `sales_ibfk_1` FOREIGN KEY (`UserID`) REFERENCES `users` (`UserID`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
