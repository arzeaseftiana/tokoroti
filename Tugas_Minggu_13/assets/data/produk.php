<?php
/*
 * produk.php (Minggu 13)
 * Mengeluarkan data produk dari database sebagai JSON untuk JavaScript
 * (katalog.js dan admin.js lewat MZ.muatProduk()). Menggantikan produk.json:
 * sumber data kini satu, yaitu database.
 */
require_once __DIR__ . '/../../includes/data-produk.php';

// id dikirim sebagai teks karena JavaScript membandingkannya dengan ?id= dari alamat
$keluaran = array_map(function ($p) {
    $p['id'] = (string) $p['id'];
    return $p;
}, $produk);

header('Content-Type: application/json; charset=utf-8');
echo json_encode($keluaran, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
