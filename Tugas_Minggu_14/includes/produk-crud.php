<?php
/*
 * produk-crud.php (Minggu 14)
 * Fungsi validasi dan penyimpanan untuk form Tambah dan Edit Produk.
 */
require_once __DIR__ . '/koneksi.php';
require_once __DIR__ . '/functions.php';

// Mengambil isi form dari $_POST: semua nilai di-trim, kolom yang hilang menjadi string kosong
function ambilInputProduk(array $post)
{
    $kolom = ['nama', 'kategori', 'foto', 'harga', 'stok', 'deskripsi', 'badge'];
    $nilai = [];
    foreach ($kolom as $k) {
        $nilai[$k] = trim((string) ($post[$k] ?? ''));
    }
    return $nilai;
}

// Memeriksa semua isian. Mengembalikan array pesan galat (kosong = lolos).
// Semua galat dikumpulkan dulu supaya pengunjung melihat seluruh masalah sekaligus.
// $idSendiri diisi saat Edit agar produk yang sedang diedit tidak dianggap duplikat dirinya sendiri.
function validasiProduk(PDO $pdo, array $nilai, $idSendiri = null)
{
    $error = [];

    // Nama
    if ($nilai['nama'] === '') {
        $error[] = 'Nama produk wajib diisi.';
    } elseif (strlen($nilai['nama']) < 3) {
        $error[] = 'Nama produk minimal 3 karakter.';
    } elseif (strlen($nilai['nama']) > 60) {
        $error[] = 'Nama produk maksimal 60 karakter.';
    } else {
        // Mini Challenge Minggu 14: nama tidak boleh sama dengan produk lain
        if ($idSendiri === null) {
            $stmt = $pdo->prepare('SELECT COUNT(*) FROM produk WHERE nama = ?');
            $stmt->execute([$nilai['nama']]);
        } else {
            $stmt = $pdo->prepare('SELECT COUNT(*) FROM produk WHERE nama = ? AND id <> ?');
            $stmt->execute([$nilai['nama'], $idSendiri]);
        }
        if ((int) $stmt->fetchColumn() > 0) {
            $error[] = 'Nama produk sudah dipakai, gunakan nama lain.';
        }
    }

    // Kategori harus salah satu dari daftar
    if (!in_array($nilai['kategori'], DAFTAR_KATEGORI, true)) {
        $error[] = 'Pilih kategori dari daftar yang tersedia.';
    }

    // Foto: hanya nama berkas biasa (tanpa folder), berakhiran gambar, dan berkasnya ada di folder images
    if ($nilai['foto'] === '') {
        $error[] = 'Nama file foto wajib diisi.';
    } elseif (!preg_match('/^[A-Za-z0-9._-]+\.(jpg|jpeg|png|webp)$/i', $nilai['foto'])) {
        $error[] = 'Nama file foto harus berakhiran .jpg, .jpeg, .png, atau .webp dan tidak memakai spasi atau folder.';
    } elseif (!is_file(__DIR__ . '/../images/' . $nilai['foto'])) {
        $error[] = 'File foto tidak ditemukan di folder images. Taruh fotonya di folder images lebih dulu.';
    }

    // Harga: angka bulat 0 sampai 10.000.000
    if ($nilai['harga'] === '') {
        $error[] = 'Harga wajib diisi.';
    } elseif (!ctype_digit($nilai['harga'])) {
        $error[] = 'Harga harus berupa angka bulat tanpa titik atau huruf.';
    } elseif ((int) $nilai['harga'] > 10000000) {
        $error[] = 'Harga terlalu besar (maksimal 10.000.000).';
    }

    // Stok: angka bulat 0 sampai 99.999
    if ($nilai['stok'] === '') {
        $error[] = 'Stok wajib diisi.';
    } elseif (!ctype_digit($nilai['stok'])) {
        $error[] = 'Stok harus berupa angka bulat 0 atau lebih.';
    } elseif ((int) $nilai['stok'] > 99999) {
        $error[] = 'Stok terlalu besar (maksimal 99.999).';
    }

    // Deskripsi
    if ($nilai['deskripsi'] === '') {
        $error[] = 'Deskripsi wajib diisi.';
    } elseif (strlen($nilai['deskripsi']) < 10) {
        $error[] = 'Deskripsi minimal 10 karakter.';
    } elseif (strlen($nilai['deskripsi']) > 300) {
        $error[] = 'Deskripsi maksimal 300 karakter.';
    }

    // Label: kosong, terlaris, atau baru
    if (!in_array($nilai['badge'], ['', 'terlaris', 'baru'], true)) {
        $error[] = 'Label yang dipilih tidak dikenal.';
    }

    return $error;
}
