-- ============================================================
-- Database project MOUNZEA SWEET (versi akhir UAS: tabel produk + tabel admin)
-- Nama   : Arzea Seftiana | NIM 3042026032 | Kelas 1B
-- Isi    : database mounzea_sweet, tabel produk (8 kolom, kolom badge ditambah Minggu 13), 17 baris data
-- Data sama dengan includes/data-produk.php (Minggu 11), urutan sama.
-- Cara impor: phpMyAdmin > tab Import > pilih berkas ini > Go
-- ============================================================

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";
SET NAMES utf8mb4;

CREATE DATABASE IF NOT EXISTS `mounzea_sweet`
  DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `mounzea_sweet`;

-- ------------------------------------------------------------
-- Struktur tabel `produk`
-- ------------------------------------------------------------
DROP TABLE IF EXISTS `produk`;
CREATE TABLE `produk` (
  `id`        INT          NOT NULL AUTO_INCREMENT,
  `nama`      VARCHAR(100) NOT NULL,
  `kategori`  VARCHAR(50)  NOT NULL,
  `harga`     INT          NOT NULL,
  `stok`      INT          NOT NULL DEFAULT 0,
  `deskripsi` TEXT         NOT NULL,
  `gambar`    VARCHAR(100) NOT NULL,
  `badge`     VARCHAR(20)  NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ------------------------------------------------------------
-- Data tabel `produk`
-- ------------------------------------------------------------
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

-- ------------------------------------------------------------
-- Label produk (Minggu 13): terlaris / baru. Label "Stok menipis"
-- tidak disimpan, dihitung PHP dari stok (<= 10).
-- ------------------------------------------------------------
UPDATE `produk` SET `badge` = 'terlaris' WHERE `id` IN (2, 4, 5, 14);
UPDATE `produk` SET `badge` = 'baru'     WHERE `id` IN (1, 3, 9, 10, 11, 12, 15, 16);

-- Agar id berikutnya dilanjutkan dari 18
ALTER TABLE `produk` AUTO_INCREMENT = 18;

-- ------------------------------------------------------------
-- Tabel admin (Minggu 15): akun login admin. Dibuat kosong.
-- Isi dengan database/contoh-admin.sql (akun demo untuk penilaian)
-- atau dengan skrip pembuat admin milik sendiri.
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `admin` (
  `id`          INT          NOT NULL AUTO_INCREMENT,
  `username`    VARCHAR(50)  NOT NULL,
  `password`    VARCHAR(255) NOT NULL,
  `dibuat_pada` TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
