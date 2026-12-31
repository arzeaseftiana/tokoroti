<?php
require_once __DIR__ . '/includes/proteksi.php';   // harus paling atas: cek login sebelum apa pun
// Halaman Admin: Edit Produk
$judul_halaman = 'Edit Produk';
$halaman_aktif = 'produk.php';
require_once __DIR__ . '/../includes/produk-crud.php';

// 1. id produk dari alamat (?id=N); harus bilangan bulat positif
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if ($id === false || $id === null || $id < 1) {
    $id = 0;
}

$error = [];
$nilai = null;

// 2. Proses form dulu (UPDATE), baru ambil data untuk ditampilkan (pre-fill)
if ($id > 0 && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $nilai = ambilInputProduk($_POST);
    $error = validasiProduk($pdo, $nilai, $id);

    if (count($error) === 0) {
        // Urutan nilai di execute() harus sama dengan urutan tanda tanya di query
        $stmt = $pdo->prepare('UPDATE produk SET nama = ?, kategori = ?, harga = ?, stok = ?, deskripsi = ?, gambar = ?, badge = ? WHERE id = ?');
        $stmt->execute([
            $nilai['nama'],
            $nilai['kategori'],
            (int) $nilai['harga'],
            (int) $nilai['stok'],
            $nilai['deskripsi'],
            'images/' . $nilai['foto'],
            $nilai['badge'] === '' ? null : $nilai['badge'],
            $id,
        ]);
        header('Location: produk.php?sukses=ubah');
        exit;
    }
}

// 3. Pre-fill: data produk dari database (dipakai juga untuk memastikan produknya ada)
$produk_edit = false;
if ($id > 0) {
    $stmt = $pdo->prepare('SELECT id, nama, kategori, harga, stok, deskripsi, gambar, badge FROM produk WHERE id = ?');
    $stmt->execute([$id]);
    $produk_edit = $stmt->fetch();
}
if ($produk_edit && $nilai === null) {
    // Form dibuka pertama kali: isi kolom dengan data dari database
    $nilai = [
        'nama'      => $produk_edit['nama'],
        'kategori'  => $produk_edit['kategori'],
        'foto'      => preg_replace('#^images/#', '', $produk_edit['gambar']),
        'harga'     => (string) $produk_edit['harga'],
        'stok'      => (string) $produk_edit['stok'],
        'deskripsi' => $produk_edit['deskripsi'],
        'badge'     => (string) $produk_edit['badge'],
    ];
}
if (!$produk_edit) {
    http_response_code(404);
}

$aksi = 'edit-produk.php?id=' . $id;
$mode = 'edit';
require_once __DIR__ . '/../includes/admin-header.php';
?>

        <nav aria-label="Breadcrumb" class="text-sm text-redup dark:text-krim-200"><ol class="flex flex-wrap gap-2"><li><a class="underline-offset-2 hover:underline" href="produk.php">Produk</a></li><li aria-hidden="true">/</li><li aria-current="page" class="font-semibold">Edit Produk</li></ol></nav>
        <h1 id="judul-edit" class="mt-2 text-3xl font-bold text-teks dark:text-krim-100">Edit Produk</h1>
        <p class="mt-1 text-redup dark:text-krim-200">Ubah data produk, lalu simpan perubahan.</p>

<?php if (!$produk_edit): ?>
        <div id="tidak-ditemukan" class="rounded-xl border border-krim-200 bg-white shadow-md dark:border-gelap-700 dark:bg-gelap-800 mt-6 p-8 text-center">
          <h2 class="text-2xl font-bold text-teks dark:text-krim-100">Produk tidak ditemukan</h2>
          <p class="mt-2 text-redup dark:text-krim-200">Alamat produk yang kamu buka tidak cocok dengan daftar produk.</p>
          <a class="inline-block rounded-lg bg-roti-600 px-5 py-3 text-center font-semibold text-white shadow-md transition duration-200 hover:bg-roti-800 hover:shadow-lg active:scale-95 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-roti-600 dark:bg-krim-200 dark:text-teks dark:hover:bg-krim-100 dark:focus-visible:outline-aksen motion-reduce:transition-none mt-6" href="produk.php">Kembali ke Daftar Produk</a>
        </div>
<?php endif; ?>

<?php if ($produk_edit): ?>
<?php require_once __DIR__ . '/../includes/admin-form-produk.php'; ?>
<?php endif; ?>
<?php require_once __DIR__ . '/../includes/admin-footer.php'; ?>
