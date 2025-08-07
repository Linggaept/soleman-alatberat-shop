-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jul 13, 2025 at 01:29 PM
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
-- Database: `joki_soleman_alatberat`
--

-- --------------------------------------------------------

--
-- Table structure for table `tb_cart`
--

CREATE TABLE `tb_cart` (
  `id_cart` int(11) NOT NULL,
  `id_user` int(11) DEFAULT NULL,
  `id_product` int(11) DEFAULT NULL,
  `qty` int(11) DEFAULT NULL,
  `create_date` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tb_category`
--

CREATE TABLE `tb_category` (
  `id_category` int(11) NOT NULL,
  `name` varchar(200) DEFAULT NULL,
  `status` enum('Y','N') DEFAULT 'Y',
  `reason` text DEFAULT NULL,
  `block_date` datetime DEFAULT NULL,
  `block_by` int(11) DEFAULT NULL,
  `create_by` int(11) DEFAULT NULL,
  `create_date` datetime DEFAULT current_timestamp(),
  `delete` enum('Y','N') DEFAULT 'N',
  `delete_by` int(11) DEFAULT NULL,
  `delete_date` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tb_category`
--

INSERT INTO `tb_category` (`id_category`, `name`, `status`, `reason`, `block_date`, `block_by`, `create_by`, `create_date`, `delete`, `delete_by`, `delete_date`) VALUES
(1, 'Kategori 1', 'Y', '', NULL, NULL, 72, '2025-06-23 08:54:25', 'N', NULL, '2025-06-23 08:54:25'),
(3, 'Kategori 2', 'Y', NULL, NULL, NULL, 72, '2025-06-23 08:55:29', 'N', NULL, '2025-06-23 08:55:29'),
(4, 'Kategori 3', 'Y', NULL, NULL, NULL, 72, '2025-06-23 08:55:35', 'N', NULL, '2025-06-23 08:55:35'),
(5, 'Kategori 4', 'Y', NULL, NULL, NULL, 72, '2025-06-23 08:55:43', 'N', NULL, '2025-06-23 08:55:43');

-- --------------------------------------------------------

--
-- Table structure for table `tb_product`
--

CREATE TABLE `tb_product` (
  `id_product` int(11) NOT NULL,
  `name` varchar(200) DEFAULT NULL,
  `image` varchar(200) DEFAULT NULL,
  `id_category` int(11) DEFAULT NULL,
  `price` double DEFAULT NULL,
  `weight` int(11) DEFAULT NULL,
  `status` enum('Y','N') DEFAULT 'Y',
  `description` text DEFAULT NULL,
  `block_by` int(11) DEFAULT NULL,
  `block_date` datetime DEFAULT NULL,
  `reason` text DEFAULT NULL,
  `create_by` int(11) DEFAULT NULL,
  `create_date` datetime DEFAULT current_timestamp(),
  `delete` enum('Y','N') DEFAULT 'N',
  `delete_by` int(11) DEFAULT NULL,
  `delete_date` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tb_product`
--

INSERT INTO `tb_product` (`id_product`, `name`, `image`, `id_category`, `price`, `weight`, `status`, `description`, `block_by`, `block_date`, `reason`, `create_by`, `create_date`, `delete`, `delete_by`, `delete_date`) VALUES
(2, 'Produk 1', '6858bdaf5c9a4-1750646191.jfif', 3, 1000000, 1000, 'Y', '<p>High Grade</p><p><strong>Lorem Ipsum</strong>&nbsp;is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry\'s standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged.</p><p><strong>Lorem Ipsum</strong>&nbsp;is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry\'s standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged.</p>', NULL, NULL, NULL, 72, '2025-05-19 07:59:24', 'N', NULL, NULL),
(3, 'Produk 2', '6858bcecc2c85-1750645996.jfif', 1, 50000000, 1000, 'Y', '<p>High Grade</p><p><strong>Lorem Ipsum</strong>&nbsp;is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry\'s standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged.</p><p><strong>Lorem Ipsum</strong>&nbsp;is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry\'s standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged.</p>', NULL, NULL, NULL, 72, '2025-06-23 09:33:16', 'N', NULL, NULL),
(4, 'Produk 3', '6858bd9bccd41-1750646171.jpg', 5, 30000000, 1000, 'Y', '<p>High Grade</p><p><strong>Lorem Ipsum</strong>&nbsp;is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry\'s standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged.</p><p><strong>Lorem Ipsum</strong>&nbsp;is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry\'s standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged.</p>', NULL, NULL, NULL, 72, '2025-06-23 09:36:11', 'N', NULL, NULL),
(5, 'Produk 4', '6858bdcb2a22d-1750646219.jfif', 5, 50000000, 1000, 'Y', '<p>High Grade</p><p><strong>Lorem Ipsum</strong>&nbsp;is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry\'s standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged.</p><p><strong>Lorem Ipsum</strong>&nbsp;is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry\'s standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged.</p>', NULL, NULL, NULL, 72, '2025-06-23 09:36:59', 'N', NULL, NULL),
(6, 'Produk 5', '6858bdeb08fdb-1750646251.jpg', 4, 2000000, 1000, 'Y', '<p>High Grade</p><p><strong>Lorem Ipsum</strong>&nbsp;is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry\'s standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged.</p><p><strong>Lorem Ipsum</strong>&nbsp;is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry\'s standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged.</p>', NULL, NULL, NULL, 72, '2025-06-23 09:37:31', 'N', NULL, NULL),
(7, 'Produk 6', '6858be07b98ba-1750646279.jpeg', 4, 2000000, 1000, 'Y', '<p>High Grade</p><p><strong>Lorem Ipsum</strong>&nbsp;is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry\'s standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged.</p><p><strong>Lorem Ipsum</strong>&nbsp;is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry\'s standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged.</p>', NULL, NULL, NULL, 72, '2025-06-23 09:37:59', 'N', NULL, NULL),
(8, 'Produk 7', '6858be289e0d8-1750646312.jpg', 1, 80000000, 1000, 'Y', '<p>High Grade</p><p><strong>Lorem Ipsum</strong>&nbsp;is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry\'s standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged.</p><p><strong>Lorem Ipsum</strong>&nbsp;is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry\'s standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged.</p>', NULL, NULL, NULL, 72, '2025-06-23 09:38:32', 'N', NULL, NULL),
(10, 'Produk 9', '6858be600b350-1750646368.jpeg', 3, 100000000, 1000, 'Y', '<p>High Grade</p><p><strong>Lorem Ipsum</strong>&nbsp;is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry\'s standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged.</p><p><strong>Lorem Ipsum</strong>&nbsp;is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry\'s standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged.</p>', NULL, NULL, '', 72, '2025-06-23 09:39:28', 'N', NULL, NULL),
(11, 'Produk 8', '6858be92f3710-1750646418.jfif', 4, 4000000, 800, 'Y', '<p>High Grade</p><p><strong>Lorem Ipsum</strong>&nbsp;is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry\'s standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged.</p><p><strong>Lorem Ipsum</strong>&nbsp;is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry\'s standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged.</p>', NULL, NULL, NULL, 72, '2025-06-23 09:40:18', 'N', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `tb_setting`
--

CREATE TABLE `tb_setting` (
  `id_setting` int(20) UNSIGNED NOT NULL,
  `logo` varchar(199) DEFAULT NULL,
  `icon` varchar(199) DEFAULT NULL,
  `logo_white` varchar(200) DEFAULT NULL,
  `icon_white` varchar(200) DEFAULT NULL,
  `meta_title` varchar(255) DEFAULT NULL,
  `meta_keyword` text DEFAULT NULL,
  `meta_description` text DEFAULT NULL,
  `meta_author` text DEFAULT NULL,
  `meta_address` text DEFAULT NULL,
  `shipping_code` text DEFAULT NULL,
  `shipping_detail` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tb_setting`
--

INSERT INTO `tb_setting` (`id_setting`, `logo`, `icon`, `logo_white`, `icon_white`, `meta_title`, `meta_keyword`, `meta_description`, `meta_author`, `meta_address`, `shipping_code`, `shipping_detail`, `created_at`, `updated_at`) VALUES
(1, '6858ad3475dc2-1750641972.png', '6858ad34de130-1750641972.png', '6858ad34a9a1b-1750641972.png', '', 'Alat Berat', 'alat,berat,alatberat', 'Lorem ipsum dolor sit, amet consectetur adipisicing elit. Reiciendis animi doloribus consequatur molestiae amet ad, veritatis unde odio modi, suscipit voluptates facilis inventore laboriosam eius quasi, sapiente architecto quas molestias.', 'Soleman', 'Jl. Danau Sebelah Rumah Saya RT. Korupsi RW. Kolusi', '{\"id_province\":\"18\",\"id_city\":\"577\",\"id_district\":\"5903\",\"id_subdistrict\":\"69363\"}', '{\"province\":\"JAWA TIMUR\",\"city\":\"SURABAYA\",\"district\":\"WONOKROMO\",\"subdistrict\":\"NGAGELREJO\"}', '2025-04-19 02:47:15', '2025-04-20 09:37:55');

-- --------------------------------------------------------

--
-- Table structure for table `tb_sosmed`
--

CREATE TABLE `tb_sosmed` (
  `id_sosmed` int(11) NOT NULL,
  `icon` varchar(200) DEFAULT NULL,
  `name` varchar(200) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tb_sosmed`
--

INSERT INTO `tb_sosmed` (`id_sosmed`, `icon`, `name`) VALUES
(1, 'fa-brands fa-facebook', 'facebook'),
(2, 'fa-brands fa-x-twitter', 'twitter'),
(3, 'fa-brands fa-instagram', 'instagram'),
(19, 'fa-brands fa-youtube', 'Youtube');

-- --------------------------------------------------------

--
-- Table structure for table `tb_sosmed_setting`
--

CREATE TABLE `tb_sosmed_setting` (
  `id_sosmed_setting` int(11) NOT NULL,
  `id_setting` int(11) DEFAULT NULL,
  `id_sosmed` int(11) DEFAULT NULL,
  `name_sosmed` varchar(200) DEFAULT NULL,
  `url` varchar(300) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tb_sosmed_setting`
--

INSERT INTO `tb_sosmed_setting` (`id_sosmed_setting`, `id_setting`, `id_sosmed`, `name_sosmed`, `url`) VALUES
(205, 1, 1, NULL, '#'),
(206, 1, 2, NULL, '#'),
(207, 1, 3, NULL, '#'),
(208, 1, 19, NULL, '#');

-- --------------------------------------------------------

--
-- Table structure for table `tb_transaction`
--

CREATE TABLE `tb_transaction` (
  `id_transaction` int(11) NOT NULL,
  `code_trx` varchar(200) DEFAULT NULL,
  `order_id` varchar(200) DEFAULT NULL,
  `id_user` int(11) DEFAULT NULL,
  `status` varchar(100) DEFAULT NULL,
  `payment_type` varchar(200) DEFAULT NULL,
  `invoice_midtrans` varchar(200) DEFAULT NULL,
  `shipping_code` text DEFAULT NULL,
  `shipping_detail` text DEFAULT NULL,
  `shipping_courier` varchar(200) DEFAULT NULL,
  `shipping_service` varchar(200) DEFAULT NULL,
  `shipping_price` double DEFAULT NULL,
  `shipping_estimation` varchar(200) DEFAULT NULL,
  `shipping_address` text DEFAULT NULL,
  `create_date` datetime DEFAULT current_timestamp(),
  `payment_date` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tb_transaction`
--

INSERT INTO `tb_transaction` (`id_transaction`, `code_trx`, `order_id`, `id_user`, `status`, `payment_type`, `invoice_midtrans`, `shipping_code`, `shipping_detail`, `shipping_courier`, `shipping_service`, `shipping_price`, `shipping_estimation`, `shipping_address`, `create_date`, `payment_date`) VALUES
(1, '0f91a343-7811-4e2a-baac-d35ade86d8fb', 'TRX-20250713182753', 76, '200', 'bank_transfer', 'https://app.sandbox.midtrans.com/snap/v1/transactions/29700460-9c0d-40bb-ab4f-0db112550498/pdf', '18|577|5876|69226', '{\"province\":\"JAWA TIMUR\",\"city\":\"SURABAYA\",\"district\":\"BULAK\",\"subdistrict\":\"KENJERAN\"}', 'Jalur Nugraha Ekakurir (JNE)', 'JTR>200', 500000, '3 day', 'Jl. aja dulu', '2025-07-13 18:28:19', '2025-07-14 18:29:17');

-- --------------------------------------------------------

--
-- Table structure for table `tb_transaction_detail`
--

CREATE TABLE `tb_transaction_detail` (
  `id_transaction_detail` int(11) NOT NULL,
  `id_transaction` int(11) DEFAULT NULL,
  `id_product` int(11) DEFAULT NULL,
  `name` varchar(200) DEFAULT NULL,
  `price` double DEFAULT NULL,
  `qty` int(11) DEFAULT NULL,
  `weight` int(11) DEFAULT NULL,
  `total` double DEFAULT NULL,
  `total_weight` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tb_transaction_detail`
--

INSERT INTO `tb_transaction_detail` (`id_transaction_detail`, `id_transaction`, `id_product`, `name`, `price`, `qty`, `weight`, `total`, `total_weight`) VALUES
(1, 1, 11, 'Produk 8', 4000000, 1, 800, 4000000, 800),
(2, 1, 8, 'Produk 7', 80000000, 2, 1000, 160000000, 2000);

-- --------------------------------------------------------

--
-- Table structure for table `tb_user`
--

CREATE TABLE `tb_user` (
  `id_user` int(11) NOT NULL,
  `username` varchar(200) DEFAULT NULL,
  `email` varchar(199) DEFAULT NULL,
  `phone` varchar(200) DEFAULT NULL,
  `id_role` tinyint(4) DEFAULT 2 COMMENT '1 = admin, 2 = user',
  `name` varchar(200) DEFAULT NULL,
  `image` varchar(200) DEFAULT NULL,
  `password` varchar(200) DEFAULT NULL,
  `status` enum('Y','N') NOT NULL DEFAULT 'Y',
  `reason` text DEFAULT NULL,
  `block_date` datetime DEFAULT NULL,
  `block_by` int(11) DEFAULT NULL,
  `create_by` int(11) DEFAULT NULL,
  `create_date` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `delete` enum('Y','N') DEFAULT 'N',
  `delete_by` int(11) DEFAULT NULL,
  `delete_date` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tb_user`
--

INSERT INTO `tb_user` (`id_user`, `username`, `email`, `phone`, `id_role`, `name`, `image`, `password`, `status`, `reason`, `block_date`, `block_by`, `create_by`, `create_date`, `delete`, `delete_by`, `delete_date`) VALUES
(72, 'admin', 'admin@gmail.com', '81111111111', 1, 'Superadmin 1', '68589afbf1ee4-1750637307.jpg', '5994471abb01112afcc18159f6cc74b4f511b99806da59b3caf5a9c173cacfc5', 'Y', '', NULL, NULL, NULL, '2025-06-23 07:08:27', 'N', NULL, NULL),
(76, 'user1', 'user1@gmail.com', '82111111111', 2, 'User 1', '6858a8fd1e7fe-1750640893.jpg', '5994471abb01112afcc18159f6cc74b4f511b99806da59b3caf5a9c173cacfc5', 'Y', '', NULL, NULL, NULL, '2025-06-23 08:08:13', 'N', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `tb_web_email`
--

CREATE TABLE `tb_web_email` (
  `id_web_mail` int(11) NOT NULL,
  `id_setting` int(11) DEFAULT NULL,
  `email` varchar(200) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tb_web_email`
--

INSERT INTO `tb_web_email` (`id_web_mail`, `id_setting`, `email`) VALUES
(92, 1, 'demo@gmail.com');

-- --------------------------------------------------------

--
-- Table structure for table `tb_web_phone`
--

CREATE TABLE `tb_web_phone` (
  `id_web_phone` int(11) NOT NULL,
  `id_setting` int(11) DEFAULT NULL,
  `phone` varchar(200) NOT NULL,
  `name` varchar(200) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tb_web_phone`
--

INSERT INTO `tb_web_phone` (`id_web_phone`, `id_setting`, `phone`, `name`) VALUES
(116, 1, '81333811057', 'CS 1'),
(117, 1, '82999455671', 'CS 2');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `tb_cart`
--
ALTER TABLE `tb_cart`
  ADD PRIMARY KEY (`id_cart`),
  ADD KEY `id_product` (`id_product`),
  ADD KEY `id_user` (`id_user`);

--
-- Indexes for table `tb_category`
--
ALTER TABLE `tb_category`
  ADD PRIMARY KEY (`id_category`),
  ADD KEY `create_by` (`create_by`),
  ADD KEY `block_by` (`block_by`),
  ADD KEY `delete_by` (`delete_by`);

--
-- Indexes for table `tb_product`
--
ALTER TABLE `tb_product`
  ADD PRIMARY KEY (`id_product`),
  ADD KEY `create_by` (`create_by`),
  ADD KEY `block_by` (`block_by`),
  ADD KEY `delete_by` (`delete_by`),
  ADD KEY `id_category` (`id_category`);

--
-- Indexes for table `tb_setting`
--
ALTER TABLE `tb_setting`
  ADD PRIMARY KEY (`id_setting`);

--
-- Indexes for table `tb_sosmed`
--
ALTER TABLE `tb_sosmed`
  ADD PRIMARY KEY (`id_sosmed`);

--
-- Indexes for table `tb_sosmed_setting`
--
ALTER TABLE `tb_sosmed_setting`
  ADD PRIMARY KEY (`id_sosmed_setting`),
  ADD KEY `id_sosmed` (`id_sosmed`);

--
-- Indexes for table `tb_transaction`
--
ALTER TABLE `tb_transaction`
  ADD PRIMARY KEY (`id_transaction`),
  ADD KEY `id_user` (`id_user`);

--
-- Indexes for table `tb_transaction_detail`
--
ALTER TABLE `tb_transaction_detail`
  ADD PRIMARY KEY (`id_transaction_detail`),
  ADD KEY `id_transaction` (`id_transaction`),
  ADD KEY `id_product` (`id_product`);

--
-- Indexes for table `tb_user`
--
ALTER TABLE `tb_user`
  ADD PRIMARY KEY (`id_user`),
  ADD KEY `block_by` (`block_by`),
  ADD KEY `user_ibfk_2` (`create_by`),
  ADD KEY `delete_by` (`delete_by`);

--
-- Indexes for table `tb_web_email`
--
ALTER TABLE `tb_web_email`
  ADD PRIMARY KEY (`id_web_mail`),
  ADD KEY `id_setting` (`id_setting`);

--
-- Indexes for table `tb_web_phone`
--
ALTER TABLE `tb_web_phone`
  ADD PRIMARY KEY (`id_web_phone`),
  ADD KEY `id_setting` (`id_setting`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `tb_cart`
--
ALTER TABLE `tb_cart`
  MODIFY `id_cart` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `tb_category`
--
ALTER TABLE `tb_category`
  MODIFY `id_category` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `tb_product`
--
ALTER TABLE `tb_product`
  MODIFY `id_product` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `tb_setting`
--
ALTER TABLE `tb_setting`
  MODIFY `id_setting` int(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tb_sosmed`
--
ALTER TABLE `tb_sosmed`
  MODIFY `id_sosmed` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `tb_sosmed_setting`
--
ALTER TABLE `tb_sosmed_setting`
  MODIFY `id_sosmed_setting` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=209;

--
-- AUTO_INCREMENT for table `tb_transaction`
--
ALTER TABLE `tb_transaction`
  MODIFY `id_transaction` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tb_transaction_detail`
--
ALTER TABLE `tb_transaction_detail`
  MODIFY `id_transaction_detail` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `tb_user`
--
ALTER TABLE `tb_user`
  MODIFY `id_user` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=78;

--
-- AUTO_INCREMENT for table `tb_web_email`
--
ALTER TABLE `tb_web_email`
  MODIFY `id_web_mail` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=93;

--
-- AUTO_INCREMENT for table `tb_web_phone`
--
ALTER TABLE `tb_web_phone`
  MODIFY `id_web_phone` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=118;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `tb_cart`
--
ALTER TABLE `tb_cart`
  ADD CONSTRAINT `tb_cart_ibfk_1` FOREIGN KEY (`id_product`) REFERENCES `tb_product` (`id_product`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `tb_cart_ibfk_2` FOREIGN KEY (`id_user`) REFERENCES `tb_user` (`id_user`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `tb_category`
--
ALTER TABLE `tb_category`
  ADD CONSTRAINT `tb_category_ibfk_1` FOREIGN KEY (`create_by`) REFERENCES `tb_user` (`id_user`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `tb_category_ibfk_2` FOREIGN KEY (`block_by`) REFERENCES `tb_user` (`id_user`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `tb_category_ibfk_3` FOREIGN KEY (`delete_by`) REFERENCES `tb_user` (`id_user`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `tb_product`
--
ALTER TABLE `tb_product`
  ADD CONSTRAINT `tb_product_ibfk_1` FOREIGN KEY (`create_by`) REFERENCES `tb_user` (`id_user`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `tb_product_ibfk_2` FOREIGN KEY (`block_by`) REFERENCES `tb_user` (`id_user`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `tb_product_ibfk_3` FOREIGN KEY (`delete_by`) REFERENCES `tb_user` (`id_user`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `tb_product_ibfk_4` FOREIGN KEY (`id_category`) REFERENCES `tb_category` (`id_category`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `tb_sosmed_setting`
--
ALTER TABLE `tb_sosmed_setting`
  ADD CONSTRAINT `tb_sosmed_setting_ibfk_1` FOREIGN KEY (`id_sosmed`) REFERENCES `tb_sosmed` (`id_sosmed`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `tb_transaction`
--
ALTER TABLE `tb_transaction`
  ADD CONSTRAINT `tb_transaction_ibfk_1` FOREIGN KEY (`id_user`) REFERENCES `tb_user` (`id_user`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `tb_transaction_detail`
--
ALTER TABLE `tb_transaction_detail`
  ADD CONSTRAINT `tb_transaction_detail_ibfk_1` FOREIGN KEY (`id_transaction`) REFERENCES `tb_transaction` (`id_transaction`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `tb_transaction_detail_ibfk_2` FOREIGN KEY (`id_product`) REFERENCES `tb_product` (`id_product`) ON DELETE SET NULL ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
