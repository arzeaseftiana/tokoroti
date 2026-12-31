<?php
require_once __DIR__ . '/includes/proteksi.php';   // harus paling atas: cek login sebelum apa pun
// Halaman Admin: Tambah Produk
$judul_halaman = 'Tambah Produk';
$halaman_aktif = 'tambah-produk.php';
require_once __DIR__ . '/../includes/produk-crud.php';

// Nilai awal form kosong; kalau form dikirim (POST), nilainya diambil dari $_POST
$nilai = ['nama' => '', 'kategori' => '', 'foto' => '', 'harga' => '', 'stok' => '', 'deskripsi' => '', 'badge' => ''];
$error = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nilai = ambilInputProduk($_POST);
    $error = validasiProduk($pdo, $nilai);

    if (count($error) === 0) {
        $stmt = $pdo->prepare('INSERT INTO produk (nama, kategori, harga, stok, deskripsi, gambar, badge) VALUES (?, ?, ?, ?, ?, ?, ?)');
        $stmt->execute([
            $nilai['nama'],
            $nilai['kategori'],
            (int) $nilai['harga'],
            (int) $nilai['stok'],
            $nilai['deskripsi'],
            'images/' . $nilai['foto'],
            $nilai['badge'] === '' ? null : $nilai['badge'],
        ]);
        // Post/Redirect/Get: pindah ke daftar produk supaya refresh tidak mengirim ulang form
        header('Location: produk.php?sukses=tambah');
        exit;
    }
}

$aksi = 'tambah-produk.php';
$mode = 'tambah';
require_once __DIR__ . '/../includes/admin-header.php';
?>

        <nav aria-label="Breadcrumb" class="text-sm text-redup dark:text-krim-200"><ol class="flex flex-wrap gap-2"><li><a class="underline-offset-2 hover:underline" href="produk.php">Produk</a></li><li aria-hidden="true">/</li><li aria-current="page" class="font-semibold">Tambah Produk</li></ol></nav>
        <h1 class="mt-2 text-3xl font-bold text-teks dark:text-krim-100">Tambah Produk</h1>
        <p class="mt-1 text-redup dark:text-krim-200">Isi data produk baru, lalu simpan.</p>


<?php require_once __DIR__ . '/../includes/admin-form-produk.php'; ?>
<?php require_once __DIR__ . '/../includes/admin-footer.php'; ?>
