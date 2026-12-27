-- ============================================================
-- Minggu 13: menambah kolom badge ke tabel produk yang SUDAH ada
-- Pakai berkas ini kalau database mounzea_sweet dari Minggu 12 sudah
-- ada dan terisi. (Kalau mengimpor ulang mounzea_sweet.sql, berkas ini
-- TIDAK perlu dijalankan karena kolom badge sudah termasuk.)
-- Cara: phpMyAdmin > klik database mounzea_sweet > tab Import > pilih
-- berkas ini > Go. Jalankan SEKALI saja (kolom yang sama tidak bisa
-- ditambah dua kali).
-- Kolom badge: 'terlaris', 'baru', atau NULL (tidak ada label).
-- Label "Stok menipis" tidak disimpan; PHP menghitungnya dari stok <= 10.
-- ============================================================
USE `mounzea_sweet`;

ALTER TABLE `produk` ADD COLUMN `badge` VARCHAR(20) NULL DEFAULT NULL AFTER `gambar`;

UPDATE `produk` SET `badge` = 'terlaris' WHERE `id` IN (2, 4, 5, 14);
UPDATE `produk` SET `badge` = 'baru'     WHERE `id` IN (1, 3, 9, 10, 11, 12, 15, 16);
