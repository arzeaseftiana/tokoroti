<?php
require_once __DIR__ . '/includes/proteksi.php';   // harus paling atas: cek login sebelum apa pun
/*
 * hapus-produk.php (Minggu 14): action handler murni, tanpa tampilan.
 * Menerima id lewat POST dari modal konfirmasi di produk.php, menghapus barisnya
 * dengan prepared statement, lalu kembali ke daftar produk (Post/Redirect/Get).
 * Dibuat POST (bukan link biasa) supaya produk tidak terhapus hanya karena sebuah alamat dibuka.
 */
require_once __DIR__ . '/../includes/koneksi.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: produk.php');
    exit;
}

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
if ($id === false || $id === null || $id < 1) {
    header('Location: produk.php?galat=tidak-ditemukan');
    exit;
}

// WHERE id = ? wajib ada; tanpa itu seluruh produk akan terhapus
$stmt = $pdo->prepare('DELETE FROM produk WHERE id = ?');
$stmt->execute([$id]);

if ($stmt->rowCount() > 0) {
    header('Location: produk.php?sukses=hapus');
} else {
    header('Location: produk.php?galat=tidak-ditemukan');
}
exit;
