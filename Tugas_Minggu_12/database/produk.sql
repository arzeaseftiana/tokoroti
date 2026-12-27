-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 27, 2026 at 04:22 AM
-- Server version: 8.4.3
-- PHP Version: 8.3.36

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `mounzea_sweet`
--

-- --------------------------------------------------------

--
-- Table structure for table `produk`
--

CREATE TABLE `produk` (
  `id` int NOT NULL,
  `nama` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `kategori` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  `harga` int NOT NULL,
  `stok` int NOT NULL DEFAULT '0',
  `deskripsi` text COLLATE utf8mb4_general_ci NOT NULL,
  `gambar` varchar(100) COLLATE utf8mb4_general_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `produk`
--

INSERT INTO `produk` (`id`, `nama`, `kategori`, `harga`, `stok`, `deskripsi`, `gambar`) VALUES
(1, 'Roti Tawar', 'Roti tawar', 15000, 24, 'Roti lembut berlapis dengan taburan gurih di atasnya. Enak dimakan hangat atau dijadikan sandwich.', 'images/roti-tawar.jpg'),
(2, 'Roti Cokelat', 'Roti manis', 8000, 40, 'Roti pilin yang empuk dengan lapisan cokelat manis di atasnya.', 'images/roti-cokelat.jpg'),
(3, 'Roti Keju', 'Roti manis', 9000, 30, 'Roti lembut dengan krim keju yang gurih dan sedikit asin.', 'images/roti-keju.jpg'),
(4, 'Croissant', 'Pastry', 12000, 18, 'Croissant berlapis renyah di luar dan harum mentega di dalam, dengan siraman cokelat dan irisan almond.', 'images/croissant.jpg'),
(5, 'Donat Gula', 'Roti manis', 6000, 50, 'Donat empuk dengan taburan gula halus. Cocok untuk camilan sore.', 'images/donat-gula.jpg'),
(6, 'Roti Sosis Keju', 'Roti isi', 11000, 6, 'Roti isi sosis dengan keju leleh dan taburan bumbu di atasnya.', 'images/roti-sosis-keju.jpg'),
(7, 'Bolu Gulung Stroberi', 'Kue gulung', 35000, 8, 'Bolu gulung lembut dengan krim dan hiasan stroberi segar.', 'images/bolu-stroberi.jpg'),
(8, 'Bolu Gulung Oreo', 'Kue gulung', 32000, 8, 'Bolu gulung cokelat dengan krim dan remahan biskuit Oreo.', 'images/bolu-oreo.jpg'),
(9, 'Bolu Gulung Matcha', 'Kue gulung', 35000, 8, 'Bolu gulung matcha dengan krim putih dan stroberi di atasnya.', 'images/bolu-matcha.jpg'),
(10, 'Kue Lapis Matcha Stroberi', 'Kue lapis', 38000, 10, 'Kue lapis matcha dengan krim dan potongan stroberi, ditaburi irisan almond.', 'images/kue-lapis-matcha.jpg'),
(11, 'Choux Cream Buah', 'Pastry', 25000, 12, 'Choux renyah berisi krim dan potongan buah segar.', 'images/choux-buah.jpg'),
(12, 'Roti Matcha Pilin', 'Roti manis', 10000, 25, 'Roti manis berbentuk pilin dengan aroma matcha dan taburan wijen.', 'images/roti-matcha.jpg'),
(13, 'Roti Pisang Cokelat', 'Roti manis', 10000, 8, 'Roti Pisang Cokelat lembut dengan isian pisang matang dan cokelat yang pekat. Manisnya pas, tidak bikin enek, dan enak disantap hangat maupun dingin.', 'images/roti-pisang-cokelat.jpg'),
(14, 'Choco Chip Cookies', 'Cookies', 25000, 30, 'Cookies renyah di tepi dan lembut di tengah, penuh potongan cokelat.', 'images/cookies-choco-chip.jpg'),
(15, 'Red Velvet Cookies', 'Cookies', 28000, 20, 'Cookies red velvet yang lembut dengan lelehan cokelat putih.', 'images/cookies-red-velvet.jpg'),
(16, 'Matcha Cookies', 'Cookies', 28000, 20, 'Cookies dengan aroma matcha yang harum dan rasa manis yang pas.', 'images/cookies-matcha.jpg'),
(17, 'Butter Cookies', 'Cookies', 30000, 15, 'Cookies mentega yang renyah dan harum, cocok untuk teman minum teh.', 'images/cookies-butter.jpg');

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
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
