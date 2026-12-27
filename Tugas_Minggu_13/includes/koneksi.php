<?php
/*
 * koneksi.php (Minggu 13)
 * Membuat koneksi PDO ke database MySQL dan menyimpannya di variabel $pdo.
 * Dipakai dengan: require_once __DIR__ . '/koneksi.php';
 * Pengaturan bawaan Laragon: host localhost, user root, tanpa password.
 */
$db_host = 'localhost';
$db_nama = 'mounzea_sweet';
$db_user = 'root';
$db_sandi = '';

$dsn = "mysql:host=$db_host;dbname=$db_nama;charset=utf8mb4";

try {
    $pdo = new PDO($dsn, $db_user, $db_sandi, [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,  // error jadi exception
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,        // hasil berupa array asosiatif
        PDO::ATTR_EMULATE_PREPARES   => false,                   // prepared statement asli
    ]);
} catch (PDOException $e) {
    // Detail error hanya ditulis ke log server, pengunjung melihat pesan umum.
    error_log('Koneksi database gagal: ' . $e->getMessage());
    http_response_code(500);
    exit('Maaf, data produk belum bisa dimuat. Pastikan MySQL di Laragon sudah menyala dan database mounzea_sweet sudah dibuat.');
}
