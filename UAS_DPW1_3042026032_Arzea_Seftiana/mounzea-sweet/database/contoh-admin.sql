-- ============================================================
-- OPSIONAL: akun admin DEMO untuk penilaian (UAS DPW1)
-- Jalankan SETELAH mounzea_sweet.sql (atau minggu15-tabel-admin.sql).
--   username : admin
--   password : Mounzea2026!
-- Password tidak disimpan polos: kolom password berisi hash bcrypt
-- hasil password_hash(). Untuk akun sendiri, buat hash baru dengan
-- PHP: echo password_hash('PASSWORD_BARU', PASSWORD_DEFAULT);
-- Akun demo ini hanya untuk kebutuhan penilaian; jangan dipakai
-- pada website sungguhan.
-- ============================================================
USE `mounzea_sweet`;

INSERT INTO `admin` (`username`, `password`)
VALUES ('admin', '$2y$10$hj3NV11CTRuwkjLfxRLdreMMth7izoompxAxlkNdHV5op.vCbe6AC')
ON DUPLICATE KEY UPDATE `username` = `username`;
