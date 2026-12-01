-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 01, 2026 at 12:26 PM
-- Server version: 10.11.16-MariaDB
-- PHP Version: 8.4.27

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `my_store`
--

-- --------------------------------------------------------

--
-- Table structure for table `produk`
--

CREATE TABLE `produk` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `harga` int(11) NOT NULL,
  `stok` int(11) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `gambar` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `produk`
--

INSERT INTO `produk` (`id`, `nama`, `harga`, `stok`, `deskripsi`, `gambar`) VALUES
(1, 'Kaos Polos Hitam', 75000, 10, 'Kaos katun combed 30s nyaman', 'kaos.jpg'),
(2, 'Kaos Polos Putih', 75000, 12, 'Kaos katun basic', 'kaos-putih.jpg'),
(3, 'Hoodie Oversize Hitam', 150000, 5, 'Hoodie tebal fleece', 'hoodie.jpg'),
(4, 'Hoodie Cream', 155000, 7, 'Hoodie oversize warna cream', 'hoodie-cream.jpg'),
(5, 'Topi Baseball Hitam', 50000, 20, 'Topi baseball adjustable', 'topi.jpg'),
(6, 'Topi Bucket', 45000, 15, 'Topi bucket kekinian', 'bucket.jpg'),
(7, 'Kemeja Flanel', 120000, 8, 'Kemeja flanel kotak-kotak', 'kemeja.jpg'),
(8, 'Celana Jeans Slim', 180000, 6, 'Jeans stretch nyaman', 'jeans.jpg'),
(9, 'Celana Cargo', 165000, 9, 'Cargo 6 kantong', 'cargo.jpg'),
(10, 'Jaket Denim', 210000, 4, 'Jaket jeans washed', 'jaket-denim.jpg'),
(11, 'Jaket Bomber', 195000, 5, 'Bomber water resistant', 'bomber.jpg'),
(12, 'Sweater Rajut', 135000, 10, 'Sweater rajut halus', 'sweater.jpg'),
(13, 'Crewneck Abu', 125000, 11, 'Crewneck polos', 'crewneck.jpg'),
(14, 'Dress Midi', 175000, 6, 'Dress midi bunga', 'dress.jpg'),
(15, 'Rok Plisket', 95000, 14, 'Rok plisket panjang', 'rok.jpg'),
(16, 'Blouse Putih', 110000, 8, 'Blouse formal', 'blouse.jpg'),
(17, 'Tas Tote Bag', 65000, 25, 'Tote bag kanvas', 'tote.jpg'),
(18, 'Tas Selempang', 85000, 13, 'Sling bag mini', 'selempang.jpg'),
(19, 'Sneakers Putih', 250000, 7, 'Sneakers casual', 'sneakers.jpg'),
(20, 'Sandal Slide', 60000, 18, 'Sandal slide empuk', 'sandal.jpg'),
(21, 'Sepatu Boots', 320000, 3, 'Boots kulit sintetis', 'boots.jpg'),
(22, 'Jam Tangan', 140000, 9, 'Jam tangan analog', 'jam.jpg'),
(23, 'Kacamata Hitam', 70000, 16, 'Kacamata UV', 'kacamata.jpg'),
(24, 'Ikat Pinggang', 55000, 22, 'Belt kulit', 'belt.jpg'),
(25, 'Kaos Kaki 3 Pasang', 35000, 30, 'Kaos kaki sport', 'kaoskaki.jpg');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `produk`
--
ALTER TABLE `produk`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `produk`
--
ALTER TABLE `produk`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
