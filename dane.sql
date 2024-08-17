-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 03, 2024 at 10:00 AM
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
-- Database: `dane`
--
CREATE DATABASE IF NOT EXISTS `dane` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `dane`;

-- --------------------------------------------------------

--
-- Table structure for table `fixed`
--

CREATE TABLE `fixed` (
  `Id` int(255) NOT NULL,
  `duration` text NOT NULL,
  `name` varchar(255) NOT NULL,
  `enddate` date DEFAULT NULL,
  `amount` int(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `fixed`
--

INSERT INTO `fixed` (`Id`, `duration`, `name`, `enddate`, `amount`) VALUES
(6, 'Yearly', 'Maintenance', NULL, 200),
(9, 'Daily', 'Materials', NULL, 100),
(11, 'Monthly', 'Internet', NULL, 200),
(14, 'Yearly', 'Rent', NULL, 2000),
(30, 'Daily', 'Cleaning', NULL, 10);

-- --------------------------------------------------------

--
-- Table structure for table `invoices`
--

CREATE TABLE `invoices` (
  `id` int(11) NOT NULL,
  `supplier` varchar(255) NOT NULL,
  `invoice_date` date NOT NULL,
  `invoice_number` varchar(255) NOT NULL,
  `invoice_total` int(255) NOT NULL,
  `fixed_field` int(255) NOT NULL,
  `sales` decimal(10,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `invoices`
--

INSERT INTO `invoices` (`id`, `supplier`, `invoice_date`, `invoice_number`, `invoice_total`, `fixed_field`, `sales`) VALUES
(1, 'Snow Cap', '2023-12-05', 'INV001', 150, 0, 2000.00),
(24, 'Snow Cap', '2023-12-10', 'INV002', 300, 0, 1000.00),
(25, 'Yen Bros', '2023-12-05', 'INV003', 450, 0, 2000.00),
(26, 'Cioffi\'s', '2023-12-20', 'INV004', 600, 0, 1000.00),
(27, 'Meadowfresh', '2023-12-25', 'INV005', 750, 0, 1000.00),
(28, 'Tierneys', '2024-01-05', 'INV006', 200, 0, 2000.00),
(29, 'Tapio', '2024-01-10', 'INV007', 350, 0, 1000.00),
(30, 'Timbertrain', '2024-01-15', 'INV008', 500, 0, 1000.00),
(31, 'Bows and Arrows', '2024-01-20', 'INV009', 650, 0, 1000.00),
(32, 'JagaSilk', '2024-01-25', 'INV010', 800, 0, 1000.00),
(33, 'O5 Tea', '2024-02-01', 'INV011', 250, 0, 5000.00),
(34, 'Two Hills Tea', '2024-02-01', 'INV012', 400, 0, 5000.00),
(35, 'Costco', '2024-02-02', 'INV013', 550, 0, 5000.00),
(36, 'Modernist Pantry', '2024-02-03', 'INV014', 700, 0, 1000.00),
(37, 'Brightside Coffee', '2024-02-03', 'INV015', 850, 0, 1000.00),
(38, 'Snow Cap', '2024-02-04', '12345', 500, 0, 2000.00),
(39, 'Yen Bros', '2024-02-05', '123456', 122, 0, 4000.00),
(42, 'BC Hydro', '2024-02-06', '1456', 100, 0, 1000.00),
(44, 'Internal Recipes', '2024-03-05', '12235', 11, 0, 1000.00),
(49, 'BC Hydro', '2024-03-15', '12222', 111, 0, 5000.00),
(50, 'BC Hydro', '2024-03-01', '11735', 122, 0, 1000.00),
(51, 'BC Hydro', '2024-03-05', '14565', 123, 0, 1000.00);

-- --------------------------------------------------------

--
-- Table structure for table `labor`
--

CREATE TABLE `labor` (
  `id` int(255) NOT NULL,
  `date` date NOT NULL,
  `price` decimal(65,2) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `labor`
--

INSERT INTO `labor` (`id`, `date`, `price`) VALUES
(1, '2024-02-01', 90.00),
(2, '2024-02-02', 3.00),
(3, '2024-02-03', 50.00),
(4, '2024-02-04', 1000.00),
(21, '2024-02-05', 11.00),
(14, '2024-01-18', 40.00),
(24, '2024-03-15', 20.00),
(25, '2024-03-01', 250.00),
(26, '2024-03-19', 150.00);

-- --------------------------------------------------------

--
-- Table structure for table `other`
--

CREATE TABLE `other` (
  `Id` int(255) NOT NULL,
  `time` text NOT NULL,
  `name` varchar(255) NOT NULL,
  `amount` int(255) NOT NULL,
  `date` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `other`
--

INSERT INTO `other` (`Id`, `time`, `name`, `amount`, `date`) VALUES
(1, 'One TIme', 'Fridge Repair', 1000, '2024-02-01'),
(2, '% of Sales', 'Credit Card Fees', 200, '2024-02-02'),
(3, 'One Time', 'Computers', 100, '2024-02-03'),
(4, 'One time', 'Wifi', 100, '2024-02-04'),
(5, 'One time', 'Test', 254, '2024-02-14');

-- --------------------------------------------------------

--
-- Table structure for table `sales`
--

CREATE TABLE `sales` (
  `id` int(11) NOT NULL,
  `sale_date` date NOT NULL,
  `amount` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `sales`
--

INSERT INTO `sales` (`id`, `sale_date`, `amount`) VALUES
(233, '2024-03-31', 1000.00),
(234, '2024-03-30', 1000.00),
(235, '2024-03-29', 1000.00),
(236, '2024-03-28', 1000.00),
(237, '2024-03-27', 1000.00),
(238, '2024-03-26', 1000.00),
(239, '2024-03-25', 1000.00),
(240, '2024-03-24', 1000.00),
(241, '2024-03-23', 1000.00),
(242, '2024-03-22', 1000.00),
(243, '2024-03-21', 1000.00),
(244, '2024-03-20', 1000.00),
(245, '2024-03-19', 1000.00),
(246, '2024-03-18', 1000.00),
(247, '2024-03-17', 1000.00),
(248, '2024-03-16', 1000.00),
(249, '2024-03-14', 1000.00),
(250, '2024-03-13', 1000.00),
(251, '2024-03-12', 1000.00),
(252, '2024-03-11', 1000.00),
(253, '2024-03-10', 1000.00),
(254, '2024-03-09', 1000.00),
(255, '2024-03-08', 1000.00),
(256, '2024-03-07', 1000.00),
(257, '2024-03-06', 1000.00),
(258, '2024-03-04', 1000.00),
(259, '2024-03-03', 1000.00),
(260, '2024-03-02', 5000.00),
(284, '2023-12-01', 1000.00),
(285, '2023-12-02', 1000.00),
(286, '2023-12-03', 1000.00),
(287, '2023-12-04', 1000.00),
(288, '2023-12-05', 1000.00),
(289, '2023-12-06', 1000.00),
(290, '2023-12-07', 1000.00),
(291, '2023-12-08', 1000.00),
(292, '2023-12-09', 1000.00),
(293, '2023-12-10', 1000.00),
(294, '2023-12-11', 1000.00),
(295, '2023-12-12', 1000.00),
(296, '2023-12-13', 1000.00),
(297, '2023-12-14', 1000.00),
(298, '2023-12-15', 1000.00),
(299, '2023-12-16', 1000.00),
(300, '2023-12-17', 1000.00),
(301, '2023-12-18', 1000.00),
(302, '2023-12-19', 1000.00),
(303, '2023-12-20', 1000.00),
(304, '2023-12-21', 1000.00),
(305, '2023-12-22', 1000.00),
(306, '2023-12-23', 1000.00),
(307, '2023-12-24', 1000.00),
(308, '2023-12-25', 1000.00),
(309, '2023-12-26', 1000.00),
(310, '2023-12-27', 1000.00),
(311, '2023-12-28', 1000.00),
(312, '2023-12-29', 1000.00),
(313, '2023-12-30', 1000.00),
(314, '2023-12-31', 1000.00),
(315, '2024-01-01', 1000.00),
(316, '2024-01-02', 1000.00),
(317, '2024-01-03', 1000.00),
(318, '2024-01-04', 1000.00),
(319, '2024-01-05', 2000.00),
(320, '2024-01-06', 1000.00),
(321, '2024-01-07', 1000.00),
(322, '2024-01-08', 1000.00),
(323, '2024-01-09', 1000.00),
(324, '2024-01-10', 1000.00),
(325, '2024-01-11', 1000.00),
(326, '2024-01-12', 1000.00),
(327, '2024-01-13', 1000.00),
(328, '2024-01-14', 1000.00),
(329, '2024-01-15', 1000.00),
(330, '2024-01-16', 1000.00),
(331, '2024-01-17', 1000.00),
(332, '2024-01-18', 1000.00),
(333, '2024-01-19', 1000.00),
(334, '2024-01-20', 1000.00),
(335, '2024-01-21', 1000.00),
(336, '2024-01-22', 1000.00),
(337, '2024-01-23', 1000.00),
(338, '2024-01-24', 1000.00),
(339, '2024-01-25', 1000.00),
(340, '2024-01-26', 1000.00),
(341, '2024-01-27', 1000.00),
(342, '2024-01-28', 1000.00),
(343, '2024-01-29', 1000.00),
(344, '2024-01-30', 1000.00),
(345, '2024-01-31', 1000.00),
(346, '2024-02-01', 5000.00),
(347, '2024-02-02', 1000.00),
(348, '2024-02-03', 1000.00),
(349, '2024-02-04', 2000.00),
(350, '2024-02-05', 4000.00),
(351, '2024-02-06', 1000.00),
(352, '2024-02-07', 1000.00),
(353, '2024-02-08', 1000.00),
(354, '2024-02-09', 1000.00),
(355, '2024-02-10', 1000.00),
(356, '2024-02-11', 1000.00),
(357, '2024-02-12', 1000.00),
(358, '2024-02-13', 1000.00),
(359, '2024-02-14', 1000.00),
(360, '2024-02-15', 1000.00),
(361, '2024-02-16', 1000.00),
(362, '2024-02-17', 1000.00),
(363, '2024-02-18', 1000.00),
(364, '2024-02-19', 1000.00),
(365, '2024-02-20', 1000.00),
(366, '2024-02-21', 1000.00),
(367, '2024-02-22', 1000.00),
(368, '2024-02-23', 1000.00),
(369, '2024-02-24', 1000.00),
(370, '2024-02-25', 1000.00),
(371, '2024-02-26', 1000.00),
(372, '2024-02-27', 1000.00),
(373, '2024-02-28', 1000.00),
(374, '2024-02-29', 1000.00),
(377, '2024-03-15', 5000.00),
(378, '2024-03-05', 1000.00),
(379, '2024-03-01', 1000.00),
(381, '2024-03-31', 1000.00),
(382, '2024-12-31', 1000.00),
(383, '2024-12-30', 1000.00),
(384, '2024-12-29', 1000.00),
(385, '2024-12-28', 1000.00),
(386, '2024-12-27', 1000.00),
(387, '2024-12-26', 1000.00),
(388, '2024-12-25', 1000.00),
(389, '2024-12-24', 1000.00),
(390, '2024-12-23', 1000.00),
(391, '2024-12-22', 1000.00),
(392, '2024-12-21', 1000.00),
(393, '2024-12-20', 1000.00),
(394, '2024-12-19', 1000.00),
(395, '2024-12-18', 1000.00),
(396, '2024-12-17', 1000.00),
(397, '2024-12-16', 1000.00),
(398, '2024-12-15', 1000.00),
(399, '2024-12-14', 1000.00),
(400, '2024-12-13', 1000.00),
(401, '2024-12-12', 1000.00),
(402, '2024-12-11', 1000.00),
(403, '2024-12-10', 1000.00),
(404, '2024-12-09', 1000.00),
(405, '2024-12-08', 1000.00),
(406, '2024-12-07', 1000.00),
(407, '2024-12-06', 1000.00),
(408, '2024-12-05', 2000.00),
(409, '2024-12-04', 1000.00),
(410, '2024-12-03', 1000.00),
(411, '2024-12-02', 1000.00),
(412, '2024-12-01', 1000.00);

-- --------------------------------------------------------

--
-- Table structure for table `suppliers`
--

CREATE TABLE `suppliers` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `abbreviation` varchar(10) NOT NULL,
  `websitelink` text NOT NULL,
  `catalogpath` varchar(255) NOT NULL,
  `cataloglink` text NOT NULL,
  `contactname` varchar(255) NOT NULL,
  `contactemail` varchar(255) NOT NULL,
  `orderemail` varchar(255) NOT NULL,
  `address` text NOT NULL,
  `notes` longtext NOT NULL,
  `status` enum('0','1') NOT NULL DEFAULT '1'
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `suppliers`
--

INSERT INTO `suppliers` (`id`, `name`, `abbreviation`, `websitelink`, `catalogpath`, `cataloglink`, `contactname`, `contactemail`, `orderemail`, `address`, `notes`, `status`) VALUES
(14, 'BC Hydro', 'BCH', '', '', '', '', '', '', '', '', '1'),
(13, 'Internal Recipes', 'INTR', '', '', '', 'Andrew', 'andrew@greatdanecoffee.com', 'andrew@greatdanecoffee.com', '6011 Walter Gage Road', '', '1'),
(2, 'Snow Cap', 'SNOW ', 'www.snowcap.com', '', 'snowcap.com/products', 'Eileen Nasu', 'eileen@snowcap.com', 'order@snowcap.com', '5698 Trapp Avenue, Burnaby, BC', '', '1'),
(4, 'Yen Bros', 'YEN', 'yenbros.com', '', '', '16', 'francois@yenbros.com', 'francois@yenbros.com', '1988 Vernon Drive, Vancouver, BC', '', '1'),
(5, 'Cioffi\'s', 'CIOF', 'cioffisgroup.com', '', '', 'Ian', 'wholesale@cioffisgroup.com', 'wholesale@cioffisgroup.com', 'Burnaby', '', '1'),
(6, 'Meadowfresh', 'MDWF', 'https://www.meadowfresh.ca/', '', 'https://www.meadowfresh.ca/', 'Kim', 'orderdesk@meadowfresh.ca', 'orderdesk@meadowfresh.ca', '1373 Kebet Way, Port Coquitlam, BC, V3C 6G1', '', '1'),
(7, 'Tierneys', 'TIER', 'https://tierneyswholesale.com/', '', '', 'Frank', 'sales@tierneyswholesale.com', 'sales@tierneyswholesale.com', 'Richmond', '', '1'),
(8, 'Tapio', 'TAPI', '', '', '', 'Order desk', 'order@ttcompany.ca', 'order@ttcompany.ca', 'Richmond', '', '1'),
(9, 'Timbertrain', 'TBTR', '', '', '', 'Jeff', 'peter@timbertrain.ca', 'peter@timbertrain.ca', 'Vancouver', '', '1'),
(10, 'Bows and Arrows', 'BWAR', '', '', '', 'Drew', 'info@bowsandarrowscoffee.com', 'info@bowsandarrowscoffee.com', 'Victoria', '', '1'),
(15, 'JagaSilk', 'Jaga', 'https://jagasilk.com/', '', 'https://jagasilk.com/shop/', '', 'maccha@jagasilk.com', '', 'A17-633 Courtney Street, Victoria, BC V8W 1B9', '', '1'),
(45, 'Blume', '', '', '', '', '', '', '', '', '', '1'),
(22, 'Labour Expense', 'LABR', '', '', '', 'Andrew', 'andrew@greatdanecoffee.com', 'andrew@greatdanecoffee.com', '6011 Walter Gage Road', '', '1'),
(20, 'O5 Tea', 'O5', 'https://www.o5tea.com/', '', '', 'O5', 'info@o5tea.com', 'info@o5tea.com', '2208 West 4th Avenue, Vancouver, BC', '', '1'),
(21, 'Two Hills Tea', 'Two Hills', 'https://twohillstea.com/', '', '', 'Two Hills Tea', 'info@twohillstea.com', 'sales@twohillstea.com', '175 - 11880 Hammersmith Way', '', '1'),
(23, 'Costco', 'CSTC', '', '', '', 'Noah', 'info@costco.ca', 'info@costco.ca', '605 Expo Blvd, Vancouver, BC V6B 1V4', '', '1'),
(46, 'Madeup2', '', '', '', '', '', '', '', '', '', '1'),
(47, 'Modernist Pantry', 'MDRP', '', '', '', 'None', 'None@none.ca', 'None@none.ca', 'US', '', '1'),
(48, 'BRIGHTSIDE COFFEE', 'BRIGHT', '', '', '', 'Rob', 'email@email.com', 'order@email.com', '127 East 5th Avenue', '', '1'),
(49, 'TekPak', 'TEK', 'tekpaksolutions.com', '', '', 'Contact', 'accounting@tekpaksolutions.com', 'email@email.com', '44 Ditton Drive unit 1, Hamilton, ON L8W0A9', '', '1'),
(50, 'Continental Sausage ', 'CNTL', '', '', '', 'William K. ', 'williamk@continentalsausage.ca', 'williamk@continentalsausage.ca', '#2-19195 33RD Avenue, Surrey, BC, V3Z 1A1', 'Customer #: 125\r\nPayment terms: 7 days ', '1'),
(51, 'Rebel Foods', 'RBL', 'rebelfoodcompany.com', '', '', 'Chad', 'accounts@rebelfoodcompany.com', 'accounts@rebelfoodcompany.com', '105-358 East Kent Ave South', '', '1'),
(52, 'Sysco ', 'SCO', 'www.sysco.ca', '', '', 'CJL', 'andrew@greatdanecoffee.com', 'andrew@greatdanecoffee.com', '1346 kingsway ave ', 'account number: 24003\r\nInvoices are paid on: pay.sysco.com', '1');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `password`) VALUES
(4, 'saqlainahmad894@', 'saqlainahmad894@gmail.com', '$2y$10$6lCeRBWXb0KDWkIpp61RUe7WTU5BMAUbTs9n2.bb1dE2mc0FaDsve'),
(11, 'Saqlain894', 'saqlainahmad894@gmail.com', '$2y$10$6iYp03vLC0GcrK6lz4YUnOTB.FMY0itEMTggXsF2t6w598pvDmUb.'),
(10, 'fa', 'saqlain@face', '$2y$10$MxRzZuyLKKqnGE5NrswIy.i1Q2qPanMYRKBZx9Tjr74z5bADZjqrW'),
(9, 'was', 'kk@gmail.com', '$2y$10$DaXb7ixWTPusqqZY1tV3r.LIChD/9ZdZrvG/APGoo.9ud7JoLYw9W');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `fixed`
--
ALTER TABLE `fixed`
  ADD PRIMARY KEY (`Id`);

--
-- Indexes for table `invoices`
--
ALTER TABLE `invoices`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `labor`
--
ALTER TABLE `labor`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_date` (`date`);

--
-- Indexes for table `other`
--
ALTER TABLE `other`
  ADD PRIMARY KEY (`Id`);

--
-- Indexes for table `sales`
--
ALTER TABLE `sales`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `suppliers`
--
ALTER TABLE `suppliers`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `fixed`
--
ALTER TABLE `fixed`
  MODIFY `Id` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT for table `invoices`
--
ALTER TABLE `invoices`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=52;

--
-- AUTO_INCREMENT for table `labor`
--
ALTER TABLE `labor`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT for table `other`
--
ALTER TABLE `other`
  MODIFY `Id` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `sales`
--
ALTER TABLE `sales`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=413;

--
-- AUTO_INCREMENT for table `suppliers`
--
ALTER TABLE `suppliers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=56;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
