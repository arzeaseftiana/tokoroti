<?php
/*
 * data-produk.php (Minggu 13: data dari database)
 * Dulu berisi array $produk yang ditulis manual. Sekarang isinya diambil dari
 * tabel `produk` lewat PDO, dengan bentuk yang SAMA (array of associative arrays),
 * sehingga index.php dan katalog.php tidak perlu diubah.
 */
require_once __DIR__ . '/koneksi.php';
require_once __DIR__ . '/functions.php';

$hasil = $pdo->query('SELECT id, nama, kategori, harga, stok, deskripsi, gambar, badge FROM produk ORDER BY id');
$produk = array_map('siapkanProduk', $hasil->fetchAll());
