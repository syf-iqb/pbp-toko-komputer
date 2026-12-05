-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Dec 05, 2026 at 12:29 PM
-- Server version: 8.4.7
-- PHP Version: 8.3.28

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `fulldata`
--

-- --------------------------------------------------------

--
-- Table structure for table `cpu`
--

DROP TABLE IF EXISTS `cpu`;
CREATE TABLE IF NOT EXISTS `cpu` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nama` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `brand` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `socket_id` int NOT NULL,
  `cores` int DEFAULT NULL,
  `tdp` int DEFAULT NULL,
  `harga` decimal(12,2) DEFAULT NULL,
  `stok` int NOT NULL DEFAULT '0',
  `foto` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `deskripsi` text COLLATE utf8mb4_unicode_ci,
  PRIMARY KEY (`id`),
  KEY `socket_id` (`socket_id`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `cpu`
--

INSERT INTO `cpu` (`id`, `nama`, `brand`, `socket_id`, `cores`, `tdp`, `harga`, `stok`, `foto`, `deskripsi`) VALUES
(1, 'AMD Ryzen 7 9800X3D', 'AMD', 2, 8, 120, 8500000.00, 9, NULL, 'Prosesor gaming terbaik dengan teknologi 3D V-Cache, cocok untuk gaming performa tinggi.'),
(2, 'AMD Ryzen 5 5500', 'AMD', 1, 6, 65, 1800000.00, 14, NULL, 'Prosesor mid-range AMD dengan 6 core, efisien dan terjangkau untuk kebutuhan sehari-hari.'),
(3, 'Intel Core i7-14700K', 'Intel', 3, 20, 125, 7200000.00, 8, NULL, 'Prosesor Intel generasi ke-14 dengan 20 core, ideal untuk multitasking dan content creation.'),
(4, 'AMD Ryzen 9 9950X3D', 'AMD', 2, 16, 170, 12000000.00, 5, NULL, 'Flagship AMD dengan 16 core dan 3D V-Cache, performa gaming dan produktivitas kelas atas.'),
(5, 'AMD Ryzen 7 5700X', 'AMD', 1, 8, 65, 2500000.00, 12, NULL, 'Pilihan tepat untuk build PC mid-range, 8 core dengan konsumsi daya rendah.'),
(6, 'Intel Core i9-12900K', 'Intel', 3, 16, 125, 6500000.00, 7, NULL, 'Prosesor Intel 12th Gen dengan hybrid architecture, kuat untuk gaming dan rendering.'),
(7, 'AMD Ryzen 9 9950X', 'AMD', 2, 16, 170, 11000000.00, 4, NULL, 'Prosesor AMD Zen 5 dengan 16 core, cocok untuk workstation dan content creation berat.'),
(8, 'AMD Ryzen 9 5900X', 'AMD', 1, 12, 105, 4500000.00, 9, NULL, 'Prosesor 12 core generasi Zen 3, performa tinggi untuk gaming dan rendering.'),
(9, 'Intel Core i7-12700F', 'Intel', 3, 12, 65, 3200000.00, 11, NULL, 'Versi tanpa integrated graphics, efisien dan bertenaga untuk gaming dengan GPU dedicated.'),
(10, 'AMD Ryzen 9 7950X', 'AMD', 2, 16, 170, 9800000.00, 6, NULL, 'Prosesor Zen 4 dengan 16 core, pilihan utama untuk workstation profesional.');

-- --------------------------------------------------------

--
-- Table structure for table `gpu`
--

DROP TABLE IF EXISTS `gpu`;
CREATE TABLE IF NOT EXISTS `gpu` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nama` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `chipset` varchar(80) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `vram_gb` int DEFAULT NULL,
  `tdp` int DEFAULT NULL,
  `harga` decimal(12,2) DEFAULT NULL,
  `stok` int NOT NULL DEFAULT '0',
  `foto` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `deskripsi` text COLLATE utf8mb4_unicode_ci,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `gpu`
--

INSERT INTO `gpu` (`id`, `nama`, `chipset`, `vram_gb`, `tdp`, `harga`, `stok`, `foto`, `deskripsi`) VALUES
(1, 'MSI GeForce RTX 3060 Ventus 2X 12G', 'GeForce RTX 3060 12GB', 12, 170, 4200000.00, 8, NULL, 'GPU gaming 1080p andalan dengan 12GB VRAM, cocok untuk gaming dan light content creation.'),
(2, 'Asus PRIME RTX 5070', 'GeForce RTX 5070', 12, 250, 15000000.00, 4, NULL, 'Kartu grafis generasi terbaru NVIDIA dengan arsitektur Blackwell, performa 4K gaming.'),
(3, 'Gigabyte EAGLE OC RTX 5060 Ti 16G', 'GeForce RTX 5060 Ti', 16, 180, 11000000.00, 6, NULL, 'Versi 16GB VRAM dari RTX 5060 Ti, sangat baik untuk 1440p gaming dan AI workload.'),
(4, 'PNY Dual Fan OC RTX 5060 Ti 8G', 'GeForce RTX 5060 Ti', 8, 180, 9500000.00, 7, NULL, 'Versi 8GB dari RTX 5060 Ti, pilihan terjangkau untuk gaming 1440p.'),
(5, 'PowerColor Fighter RX 6600', 'Radeon RX 6600', 8, 132, 2800000.00, 12, NULL, 'GPU AMD mid-range untuk gaming 1080p dengan konsumsi daya rendah.'),
(6, 'Palit GameRock RTX 5070 Ti', 'GeForce RTX 5070 Ti', 16, 300, 18000000.00, 3, NULL, 'GPU flagship tier dengan performa mendekati RTX 5080, ideal untuk 4K ultra gaming.'),
(7, 'Sapphire PULSE RX 6600 XT', 'Radeon RX 6600 XT', 8, 160, 3500000.00, 10, NULL, 'Versi XT dari RX 6600 dengan performa lebih tinggi untuk 1080p high settings.'),
(8, 'Gigabyte GAMING OC RX 7900 XT', 'Radeon RX 7900 XT', 20, 315, 14000000.00, 5, NULL, 'GPU AMD high-end dengan 20GB VRAM, cocok untuk 4K gaming dan profesional.'),
(9, 'Gigabyte EAGLE OC RTX 3070 Ti', 'GeForce RTX 3070 Ti', 8, 290, 7500000.00, 6, NULL, 'GPU gaming 1440p dengan performa solid dan harga yang kompetitif.'),
(10, 'Sapphire NITRO+ RX 6900 XT SE', 'Radeon RX 6900 XT', 16, 300, 12000000.00, 4, NULL, 'Flagship AMD RDNA2 dengan pendingin Nitro+ terbaik, performa 4K gaming.');

-- --------------------------------------------------------

--
-- Table structure for table `motherboard`
--

DROP TABLE IF EXISTS `motherboard`;
CREATE TABLE IF NOT EXISTS `motherboard` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nama` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `socket_id` int NOT NULL,
  `form_factor` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `ram_type_id` int NOT NULL,
  `ram_slots` int DEFAULT NULL,
  `max_ram_gb` int DEFAULT NULL,
  `harga` decimal(12,2) DEFAULT NULL,
  `stok` int NOT NULL DEFAULT '0',
  `foto` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `deskripsi` text COLLATE utf8mb4_unicode_ci,
  PRIMARY KEY (`id`),
  KEY `socket_id` (`socket_id`),
  KEY `ram_type_id` (`ram_type_id`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `motherboard`
--

INSERT INTO `motherboard` (`id`, `nama`, `socket_id`, `form_factor`, `ram_type_id`, `ram_slots`, `max_ram_gb`, `harga`, `stok`, `foto`, `deskripsi`) VALUES
(1, 'Asus PRIME B650-PLUS WIFI', 2, 'ATX', 2, 4, 192, 2800000.00, 10, NULL, 'Motherboard ATX AM5 dengan WiFi 6, cocok untuk build Ryzen 7000/9000 series.'),
(2, 'Asus PRIME B550M-A WIFI II', 1, 'mATX', 1, 4, 128, 1500000.00, 12, NULL, 'Motherboard mATX AM4 yang kompak dengan WiFi, ideal untuk build hemat Ryzen 5000.'),
(3, 'MSI B760 GAMING PLUS WIFI', 3, 'ATX', 2, 4, 192, 2200000.00, 9, NULL, 'Motherboard Intel LGA1700 dengan fitur gaming lengkap dan WiFi 6E.'),
(4, 'Gigabyte B760M GAMING PLUS WIFI DDR4', 3, 'mATX', 1, 4, 128, 1800000.00, 11, NULL, 'Pilihan mATX LGA1700 dengan dukungan DDR4, hemat biaya untuk platform Intel.'),
(5, 'MSI MAG X870E TOMAHAWK WIFI', 2, 'ATX', 2, 4, 256, 4500000.00, 6, NULL, 'Motherboard premium AM5 dengan chipset X870E, mendukung PCIe 5.0 dan DDR5.'),
(6, 'Asus TUF GAMING B550M-PLUS WIFI II', 1, 'mATX', 1, 4, 128, 1600000.00, 10, NULL, 'Motherboard mATX gaming dengan build quality TUF, dukungan WiFi 6.'),
(7, 'Asus ROG STRIX Z690-E GAMING WIFI', 3, 'ATX', 2, 4, 192, 5000000.00, 5, NULL, 'Motherboard flagship Intel DDR5 dengan fitur ROG lengkap untuk enthusiast.'),
(8, 'Gigabyte H610I DDR4', 3, 'ITX', 1, 2, 64, 1200000.00, 8, NULL, 'Motherboard Mini-ITX compact untuk build PC kecil dengan platform Intel.'),
(9, 'Asus ROG STRIX X870-F GAMING WIFI', 2, 'ATX', 2, 4, 192, 4800000.00, 4, NULL, 'Motherboard high-end AM5 dengan fitur ROG terlengkap dan WiFi 7.'),
(10, 'Asus TUF GAMING B550M-PLUS', 1, 'mATX', 1, 4, 128, 1550000.00, 10, NULL, 'Versi tanpa WiFi dari TUF B550M, pilihan hemat dengan kualitas TUF.');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

DROP TABLE IF EXISTS `orders`;
CREATE TABLE IF NOT EXISTS `orders` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `total` decimal(12,2) NOT NULL,
  `status` enum('pending','paid','done','cancelled') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `midtrans_order_id` varchar(64) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `snap_token` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `payment_type` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_midtrans_order_id` (`midtrans_order_id`),
  KEY `user_id` (`user_id`)
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `user_id`, `total`, `status`, `midtrans_order_id`, `snap_token`, `payment_type`, `created_at`) VALUES
(1, 2, 1800000.00, 'pending', NULL, NULL, NULL, '2026-12-01 11:16:39'),
(2, 2, 8500000.00, 'cancelled', NULL, NULL, NULL, '2026-12-05 10:50:29'),
(3, 2, 8500000.00, 'cancelled', NULL, NULL, NULL, '2026-12-05 10:50:32'),
(4, 2, 8500000.00, 'cancelled', NULL, NULL, NULL, '2026-12-05 10:51:10'),
(5, 2, 8500000.00, 'cancelled', NULL, NULL, NULL, '2026-12-05 10:51:16'),
(6, 2, 8500000.00, 'cancelled', NULL, NULL, NULL, '2026-12-05 10:51:29'),
(7, 2, 8500000.00, 'cancelled', NULL, NULL, NULL, '2026-12-05 10:52:09'),
(8, 2, 8500000.00, 'cancelled', NULL, NULL, NULL, '2026-12-05 10:55:35'),
(9, 2, 8500000.00, 'cancelled', NULL, NULL, NULL, '2026-12-05 11:04:25'),
(10, 2, 8500000.00, 'cancelled', NULL, NULL, NULL, '2026-12-05 11:05:33'),
(11, 2, 8500000.00, 'cancelled', NULL, NULL, NULL, '2026-12-05 11:05:59'),
(12, 2, 8500000.00, 'pending', 'TK-12-1796468834', 'f1b36653-f2bb-4033-a22c-6ee797b75198', NULL, '2026-12-05 11:07:14');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

DROP TABLE IF EXISTS `order_items`;
CREATE TABLE IF NOT EXISTS `order_items` (
  `id` int NOT NULL AUTO_INCREMENT,
  `order_id` int NOT NULL,
  `product_id` int NOT NULL,
  `quantity` int NOT NULL,
  `price` decimal(12,2) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `order_id` (`order_id`),
  KEY `product_id` (`product_id`)
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `product_id`, `quantity`, `price`) VALUES
(1, 1, 1, 1, 1800000.00),
(2, 2, 2, 1, 8500000.00),
(3, 3, 2, 1, 8500000.00),
(4, 4, 2, 1, 8500000.00),
(5, 5, 2, 1, 8500000.00),
(6, 6, 2, 1, 8500000.00),
(7, 7, 2, 1, 8500000.00),
(8, 8, 2, 1, 8500000.00),
(9, 9, 2, 1, 8500000.00),
(10, 10, 2, 1, 8500000.00),
(11, 11, 2, 1, 8500000.00),
(12, 12, 2, 1, 8500000.00);

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

DROP TABLE IF EXISTS `products`;
CREATE TABLE IF NOT EXISTS `products` (
  `id` int NOT NULL AUTO_INCREMENT,
  `part_type` enum('cpu','gpu','motherboard','psu','ram') COLLATE utf8mb4_unicode_ci NOT NULL,
  `part_id` int NOT NULL,
  `price` decimal(12,2) NOT NULL,
  `stock` int NOT NULL DEFAULT '0',
  `image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_by` int DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_part` (`part_type`,`part_id`),
  KEY `created_by` (`created_by`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `part_type`, `part_id`, `price`, `stock`, `image`, `created_by`) VALUES
(1, 'cpu', 2, 1800000.00, 0, NULL, NULL),
(2, 'cpu', 1, 8500000.00, 0, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `psu`
--

DROP TABLE IF EXISTS `psu`;
CREATE TABLE IF NOT EXISTS `psu` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nama` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `wattage` int DEFAULT NULL,
  `efficiency` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `harga` decimal(12,2) DEFAULT NULL,
  `stok` int NOT NULL DEFAULT '0',
  `foto` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `deskripsi` text COLLATE utf8mb4_unicode_ci,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `psu`
--

INSERT INTO `psu` (`id`, `nama`, `wattage`, `efficiency`, `harga`, `stok`, `foto`, `deskripsi`) VALUES
(1, 'MSI MAG A750GL PCIE5', 750, 'gold', 1400000.00, 12, NULL, 'PSU 750W Gold dengan konektor PCIe 5.0, cocok untuk GPU generasi terbaru.'),
(2, 'MSI MAG A650BN', 650, 'bronze', 850000.00, 15, NULL, 'PSU 650W Bronze terjangkau, cukup untuk build mid-range standard.'),
(3, 'Corsair SF1000 (2024)', 1000, 'platinum', 3200000.00, 5, NULL, 'PSU SFX 1000W Platinum, ukuran kecil dengan efisiensi tinggi untuk build ITX.'),
(4, 'Thermaltake Smart 500W', 500, 'plus', 500000.00, 20, NULL, 'PSU entry-level 500W, cocok untuk build budget dengan GPU mid-range.'),
(5, 'Asus ROG THOR 1600T Gaming', 1600, 'titanium', 6500000.00, 3, NULL, 'PSU extreme 1600W Titanium dengan layar OLED, untuk sistem high-end ekstrem.'),
(6, 'Silverstone Strider 1500W', 1500, 'silver', 5800000.00, 4, NULL, 'PSU 1500W Silver, kapasitas besar untuk sistem multi-GPU atau workstation.'),
(7, 'Corsair RM750x (2018)', 750, 'gold', 1350000.00, 11, NULL, 'PSU modular Gold dari Corsair, seri RM populer dengan kabel sleeved rapi.'),
(8, 'Silverstone SFX 300W', 300, 'bronze', 650000.00, 14, NULL, 'PSU SFX ultra compact 300W untuk build Mini-ITX hemat daya.'),
(9, 'Asus ROG THOR P2 1000W Gaming', 1000, 'platinum', 3100000.00, 5, NULL, 'PSU 1000W Platinum dengan desain ROG dan layar OLED power meter.'),
(10, 'EVGA 750 N1', 750, 'plus', 950000.00, 13, NULL, 'PSU 750W entry yang reliable, pilihan aman untuk build gaming standard.');

-- --------------------------------------------------------

--
-- Table structure for table `ram`
--

DROP TABLE IF EXISTS `ram`;
CREATE TABLE IF NOT EXISTS `ram` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nama` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `ram_type_id` int NOT NULL,
  `jumlah_keping` int DEFAULT NULL,
  `kapasitas_gb` int DEFAULT NULL,
  `speed_mhz` int DEFAULT NULL,
  `harga` decimal(12,2) DEFAULT NULL,
  `stok` int NOT NULL DEFAULT '0',
  `foto` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `deskripsi` text COLLATE utf8mb4_unicode_ci,
  PRIMARY KEY (`id`),
  KEY `ram_type_id` (`ram_type_id`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `ram`
--

INSERT INTO `ram` (`id`, `nama`, `ram_type_id`, `jumlah_keping`, `kapasitas_gb`, `speed_mhz`, `harga`, `stok`, `foto`, `deskripsi`) VALUES
(1, 'Corsair Vengeance RGB 32 GB', 2, 2, 32, 6000, 1800000.00, 15, NULL, 'RAM DDR5 32GB dengan RGB, performa tinggi untuk platform AM5 dan LGA1700.'),
(2, 'Corsair Vengeance LPX 16 GB', 1, 2, 16, 3200, 650000.00, 20, NULL, 'RAM DDR4 profil rendah 16GB, mudah dipasang di sistem dengan cooler besar.'),
(3, 'TEAMGROUP T-Force Vulcan 32 GB', 2, 2, 32, 6400, 1950000.00, 12, NULL, 'RAM DDR5 gaming 32GB dengan heatspreader tipis, kecepatan 6400MHz.'),
(4, 'PNY Performance 16 GB', 1, 1, 16, 3200, 580000.00, 18, NULL, 'RAM DDR4 16GB single stick terjangkau, pilihan hemat untuk upgrade.'),
(5, 'Kingston FURY Beast RGB 64 GB', 2, 2, 64, 5600, 3800000.00, 8, NULL, 'RAM DDR5 64GB kit dengan RGB, kapasitas besar untuk workstation dan multitasking.'),
(6, 'G.Skill Value 32 GB', 1, 4, 32, 2400, 750000.00, 16, NULL, 'RAM DDR4 kit 4x8GB tanpa RGB, pilihan ekonomis untuk kapasitas 32GB.'),
(7, 'Kingston Fury Renegade RGB 16 GB', 2, 1, 16, 6800, 1200000.00, 10, NULL, 'RAM DDR5 16GB single stick berkecepatan tinggi 6800MHz dengan RGB.'),
(8, 'Crucial CT8G4SFS8266 8 GB', 1, 1, 8, 2666, 320000.00, 25, NULL, 'RAM DDR4 SODIMM 8GB untuk laptop atau SFF PC, harga paling terjangkau.');

-- --------------------------------------------------------

--
-- Table structure for table `ram_types`
--

DROP TABLE IF EXISTS `ram_types`;
CREATE TABLE IF NOT EXISTS `ram_types` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nama` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `nama` (`nama`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `ram_types`
--

INSERT INTO `ram_types` (`id`, `nama`) VALUES
(1, 'DDR4'),
(2, 'DDR5');

-- --------------------------------------------------------

--
-- Table structure for table `sockets`
--

DROP TABLE IF EXISTS `sockets`;
CREATE TABLE IF NOT EXISTS `sockets` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nama` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `nama` (`nama`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sockets`
--

INSERT INTO `sockets` (`id`, `nama`) VALUES
(1, 'AM4'),
(2, 'AM5'),
(3, 'LGA1700');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
CREATE TABLE IF NOT EXISTS `users` (
  `id` int NOT NULL AUTO_INCREMENT,
  `username` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `alamat` text COLLATE utf8mb4_unicode_ci,
  `no_telepon` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `role` enum('user','admin') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'user',
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `alamat`, `no_telepon`, `role`) VALUES
(1, 'admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', NULL, NULL, 'admin'),
(2, 'pobi', '$2y$10$aJo7tGrqrgdt.MfChDLq6upOORp7.hX518m9OZbf8w9zYmL56U6Iq', '222', '222', 'user'),
(3, 'tes', '$2y$10$cYI5bD3GJpJyjSr71.Z6se0aokQ5EOx/WSlTAkHCn3oLzJzvybRuG', '22', '22', 'admin');

--
-- Constraints for dumped tables
--

--
-- Constraints for table `cpu`
--
ALTER TABLE `cpu`
  ADD CONSTRAINT `cpu_ibfk_1` FOREIGN KEY (`socket_id`) REFERENCES `sockets` (`id`);

--
-- Constraints for table `motherboard`
--
ALTER TABLE `motherboard`
  ADD CONSTRAINT `motherboard_ibfk_1` FOREIGN KEY (`socket_id`) REFERENCES `sockets` (`id`),
  ADD CONSTRAINT `motherboard_ibfk_2` FOREIGN KEY (`ram_type_id`) REFERENCES `ram_types` (`id`);

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `order_items_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`);

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_ibfk_1` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `ram`
--
ALTER TABLE `ram`
  ADD CONSTRAINT `ram_ibfk_1` FOREIGN KEY (`ram_type_id`) REFERENCES `ram_types` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
