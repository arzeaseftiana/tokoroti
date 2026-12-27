-- ============================================================
-- latihan-query.sql: query latihan Minggu 12 (jalankan satu per satu di tab SQL)
-- JANGAN diimpor sekaligus. Database: mounzea_sweet
-- ============================================================

-- 1. SELECT dasar
SELECT * FROM produk;                                   -- 17 baris
SELECT nama, harga FROM produk;

-- 2. WHERE
SELECT * FROM produk WHERE kategori = 'Cookies';        -- 4 baris
SELECT * FROM produk WHERE harga > 30000;               -- 4 baris
SELECT * FROM produk WHERE nama LIKE '%matcha%';        -- 4 baris

-- 3. ORDER BY
SELECT nama, harga FROM produk ORDER BY harga DESC;     -- paling mahal: Kue Lapis Matcha Stroberi
SELECT nama, harga FROM produk ORDER BY harga ASC;      -- paling murah: Donat Gula

-- 4. Mini Challenge: kandidat restock (stok di bawah 5), paling sedikit di atas
SELECT * FROM produk WHERE stok < 5 ORDER BY stok ASC;  -- hasil: 0 baris (stok terkecil saat ini 6)

-- 5. Pembanding dengan status "Stok menipis" di halaman admin (stok 1 sampai 10)
SELECT id, nama, stok FROM produk WHERE stok <= 10 ORDER BY stok ASC;   -- 6 baris

-- 6. INSERT / UPDATE / DELETE pada satu baris percobaan
INSERT INTO produk (nama, kategori, harga, stok, deskripsi, gambar)
VALUES ('Roti Uji Coba', 'Roti manis', 5000, 3, 'Baris percobaan untuk latihan query.', 'images/roti-tawar.jpg');

-- Selalu cek dulu dengan SELECT yang WHERE-nya sama:
SELECT * FROM produk WHERE nama = 'Roti Uji Coba';
UPDATE produk SET stok = 2 WHERE nama = 'Roti Uji Coba';
-- Setelah ini query nomor 4 akan menghasilkan 1 baris (kandidat restock)
SELECT * FROM produk WHERE stok < 5 ORDER BY stok ASC;

SELECT * FROM produk WHERE nama = 'Roti Uji Coba';
DELETE FROM produk WHERE nama = 'Roti Uji Coba';

-- 7. Pastikan data kembali 17 baris sebelum export
SELECT COUNT(*) FROM produk;
