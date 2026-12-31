-- ============================================================
-- Minggu 15: tabel admin untuk login
-- Cara: phpMyAdmin > klik database mounzea_sweet > tab Import >
-- pilih berkas ini > Go. Jalankan SEKALI.
-- Tabel ini sengaja KOSONG. Akun admin dibuat dengan buat-admin.php
-- (dijalankan sekali, lalu berkasnya DIHAPUS).
-- Kolom password bertipe VARCHAR(255) karena hash password_hash() panjang.
-- ============================================================
USE `mounzea_sweet`;

CREATE TABLE IF NOT EXISTS `admin` (
  `id`         INT          NOT NULL AUTO_INCREMENT,
  `username`   VARCHAR(50)  NOT NULL,
  `password`   VARCHAR(255) NOT NULL,
  `dibuat_pada` TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
