<?php
/*
 * proteksi.php (Minggu 15): penjaga halaman admin.
 * Pasang di BARIS PALING ATAS setiap halaman admin, kecuali login.php:
 *   require_once __DIR__ . '/includes/proteksi.php';
 * Pengunjung yang belum login dialihkan ke login.php.
 * (Jangan dipasang di login.php sendiri: itu membuat redirect tanpa ujung.)
 */
session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
session_start();

if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit;   // tanpa exit, kode di bawahnya tetap berjalan dan halaman admin bisa bocor
}
