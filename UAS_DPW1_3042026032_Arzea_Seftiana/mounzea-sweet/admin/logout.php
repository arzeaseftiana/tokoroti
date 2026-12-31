<?php
/*
 * logout.php (Minggu 15): action handler murni, tanpa tampilan.
 * Menghancurkan session lalu kembali ke halaman login.
 */
session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
session_start();

$_SESSION = [];                       // kosongkan semua data session
if (ini_get('session.use_cookies')) { // hapus juga cookie session di browser
    $p = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
}
session_destroy();

header('Location: login.php?keluar=1');
exit;
