<?php
/*
 * functions.php
 * Fungsi bantu yang dipakai di banyak halaman.
 */

// Mengamankan teks sebelum dicetak ke HTML (mencegah XSS)
function e($teks)
{
    return htmlspecialchars((string) $teks, ENT_QUOTES, 'UTF-8');
}

// Contoh: formatRupiah(12000) menghasilkan "Rp12.000"
function formatRupiah($angka)
{
    return 'Rp' . number_format($angka, 0, ',', '.');
}

// Mini Challenge Minggu 11:
// Memotong deskripsi menjadi paling banyak $panjang karakter.
// Jika terpotong, ditambahkan "..." di akhir.
function singkatDeskripsi($teks, $panjang)
{
    if (strlen($teks) <= $panjang) {
        return $teks;
    }
    return rtrim(substr($teks, 0, $panjang)) . '...';
}

// Label produk (Best Seller / Baru / Stok menipis) sebagai HTML
function badgeProduk(array $labels, $kelasWadah = 'flex flex-col items-start gap-1.5')
{
    if (count($labels) === 0) {
        return '';
    }
    $gaya = [
        'terlaris' => ['Best Seller', 'bg-aksen text-teks'],
        'baru'     => ['Baru', 'bg-roti-600 text-white dark:bg-krim-200 dark:text-teks'],
        'stok'     => ['Stok menipis', 'bg-bata text-white'],
    ];
    $html = '<div class="' . $kelasWadah . '">';
    foreach ($labels as $label) {
        $html .= '<span class="inline-block rounded-full px-2.5 py-1 text-xs font-bold '
            . $gaya[$label][1] . '">' . $gaya[$label][0] . '</span>';
    }
    return $html . '</div>';
}

// Minggu 13: mengubah satu baris database menjadi bentuk yang dipakai tampilan.
// Kolom badge di database ('terlaris', 'baru', atau NULL) menjadi array label,
// dan label 'stok' (Stok menipis) ditambahkan otomatis bila stok <= 10.
function siapkanProduk(array $baris)
{
    $label = [];
    if (!empty($baris['badge'])) {
        $label[] = $baris['badge'];
    }
    if ((int) $baris['stok'] <= 10) {
        $label[] = 'stok';
    }
    $baris['badge'] = $label;
    $baris['harga'] = (int) $baris['harga'];
    $baris['stok'] = (int) $baris['stok'];
    return $baris;
}

// ---------- Minggu 14: bantuan untuk halaman admin ----------

// Daftar kategori yang boleh dipilih di form (dipakai form dan validasi server)
const DAFTAR_KATEGORI = ['Roti tawar', 'Roti manis', 'Roti isi', 'Pastry', 'Kue gulung', 'Kue lapis', 'Cookies'];

// Menentukan status stok: 'habis' (0), 'menipis' (1 sampai 10), atau 'tersedia' (lebih dari 10).
// Dipakai dashboard dan daftar produk; label "Stok menipis" di halaman publik memakai batas yang sama.
function tentukanStatusStok($stok)
{
    if ($stok <= 0) {
        return 'habis';
    }
    if ($stok <= 10) {
        return 'menipis';
    }
    return 'tersedia';
}

// Lencana status stok sebagai HTML
function badgeStatus($status)
{
    $gaya = [
        'tersedia' => ['Tersedia', 'bg-green-100 text-green-900 dark:bg-green-900/50 dark:text-green-100'],
        'menipis'  => ['Stok menipis', 'bg-aksen text-teks'],
        'habis'    => ['Habis', 'bg-bata text-white'],
    ];
    return '<span class="inline-block whitespace-nowrap rounded-full px-2.5 py-1 text-xs font-bold '
        . $gaya[$status][1] . '">' . $gaya[$status][0] . '</span>';
}

// Pesan sukses dari alamat ?sukses=tambah|ubah|hapus. Hanya kode yang dikenal yang diterima;
// teks dari alamat TIDAK pernah dicetak langsung.
function pesanSukses()
{
    $daftar = [
        'tambah' => 'Produk baru berhasil ditambahkan.',
        'ubah'   => 'Perubahan produk berhasil disimpan.',
        'hapus'  => 'Produk berhasil dihapus.',
    ];
    $kode = $_GET['sukses'] ?? '';
    return $daftar[$kode] ?? '';
}

// Pesan galat dari alamat ?galat=tidak-ditemukan
function pesanGalat()
{
    $daftar = ['tidak-ditemukan' => 'Produk tidak ditemukan atau sudah dihapus.'];
    $kode = $_GET['galat'] ?? '';
    return $daftar[$kode] ?? '';
}
