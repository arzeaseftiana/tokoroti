<?php
// Halaman Katalog
$judul_halaman = 'Katalog';
$halaman_aktif = 'katalog.php';
$skrip_halaman = ['katalog.js'];
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/data-produk.php';

// Mini Challenge Minggu 13: filter kategori lewat ?kategori=Cookies
// Tanpa parameter: tampilkan SEMUA produk ($produk dari data-produk.php).
// Dengan parameter: query WHERE kategori = ? memakai prepared statement.
$kategori_dipilih = trim((string) ($_GET['kategori'] ?? ''));
if ($kategori_dipilih !== '') {
    $stmt = $pdo->prepare('SELECT id, nama, kategori, harga, stok, deskripsi, gambar, badge FROM produk WHERE kategori = ? ORDER BY id');
    $stmt->execute([$kategori_dipilih]);
    $tampil = array_map('siapkanProduk', $stmt->fetchAll());
} else {
    $tampil = $produk;
}
require_once __DIR__ . '/includes/header.php';
?>
    <div class="mx-auto max-w-5xl px-4 pt-8 md:pt-12">
      <h1 class="text-3xl font-bold md:text-4xl text-teks dark:text-krim-100">Katalog Produk</h1>
      <p class="mt-2 text-redup dark:text-krim-200">Pilih roti, kue, dan cookies favoritmu. Klik &ldquo;Lihat Detail&rdquo; untuk informasi lengkap.</p>
      <div class="mt-4 flex flex-wrap gap-2 text-sm" aria-label="Keterangan label">
        <span class="font-semibold text-teks dark:text-krim-100">Keterangan label:</span>
        <div class="flex flex-wrap gap-1.5"><span class="inline-block rounded-full px-2.5 py-1 text-xs font-bold bg-aksen text-teks">Best Seller</span><span class="inline-block rounded-full px-2.5 py-1 text-xs font-bold bg-roti-600 text-white dark:bg-krim-200 dark:text-teks">Baru</span><span class="inline-block rounded-full px-2.5 py-1 text-xs font-bold bg-bata text-white">Stok menipis</span></div>
      </div>
      <section aria-labelledby="judul-cari" class="mt-6 rounded-xl border border-krim-200 bg-white p-4 shadow-md dark:border-gelap-700 dark:bg-gelap-800">
        <h2 id="judul-cari" class="sr-only">Cari, filter, dan urutkan produk</h2>
        <div class="grid gap-4 md:grid-cols-3">
          <div class="md:col-span-2">
            <label for="cari" class="block text-sm font-semibold text-teks dark:text-krim-100">Cari produk</label>
            <input type="search" id="cari" autocomplete="off" placeholder="Contoh: matcha, croissant, cookies" class="mt-1 block w-full rounded-lg border border-garis bg-white px-4 py-2.5 text-base text-teks placeholder:text-redup focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-roti-600 dark:border-gelap-700 dark:bg-gelap-900 dark:text-krim-100 dark:focus-visible:outline-aksen">
          </div>
          <div>
            <label for="urut" class="block text-sm font-semibold text-teks dark:text-krim-100">Urutkan</label>
            <select id="urut" class="mt-1 block w-full rounded-lg border border-garis bg-white px-4 py-2.5 text-base text-teks placeholder:text-redup focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-roti-600 dark:border-gelap-700 dark:bg-gelap-900 dark:text-krim-100 dark:focus-visible:outline-aksen">
              <option value="awal">Urutan awal</option>
              <option value="murah">Harga terendah</option>
              <option value="mahal">Harga tertinggi</option>
            </select>
          </div>
        </div>
        <div class="mt-4">
          <p id="judul-kategori" class="text-sm font-semibold text-teks dark:text-krim-100">Kategori</p>
          <div id="filter-kategori" role="group" aria-labelledby="judul-kategori" class="mt-2 flex flex-wrap gap-2"></div>
        </div>
      </section>
      <p id="jumlah-hasil" role="status" aria-live="polite" class="mt-6 font-semibold text-teks dark:text-krim-100">Menampilkan <?= count($tampil) ?> dari <?= count($produk) ?> produk</p>
      <h2 class="sr-only">Daftar produk</h2>
      <div id="daftar-produk" class="mt-4 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
        <?php foreach ($tampil as $p): ?>
        <article class="group relative flex flex-col overflow-hidden rounded-xl border border-krim-200 bg-white shadow-md transition duration-200 hover:-translate-y-1 hover:shadow-lg motion-reduce:transition-none motion-reduce:hover:translate-y-0 dark:border-gelap-700 dark:bg-gelap-800">
          <div class="relative overflow-hidden">
            <img src="<?= e($p['gambar']) ?>" alt="<?= e($p['nama']) ?>" loading="lazy" class="aspect-square w-full object-cover transition duration-300 group-hover:scale-105 motion-reduce:transition-none motion-reduce:group-hover:scale-100">
            <div class="absolute left-3 top-3"><?= badgeProduk($p['badge']) ?></div>
          </div>
          <div class="flex flex-1 flex-col p-5">
            <p class="text-sm text-redup dark:text-krim-200"><?= e($p['kategori']) ?></p>
            <h3 class="mt-1 text-xl font-semibold text-teks dark:text-krim-100"><?= e($p['nama']) ?></h3>
            <p class="mt-2 flex-1 text-sm text-redup dark:text-krim-200"><?= e(singkatDeskripsi($p['deskripsi'], 60)) ?></p>
            <p class="mt-3 text-lg font-bold text-roti-600 dark:text-aksen"><?= formatRupiah($p['harga']) ?></p>
            <a href="detail-produk.php?id=<?= e($p['id']) ?>" class="mt-4 inline-block rounded-lg border-2 border-roti-600 px-4 py-2 text-center font-semibold text-roti-800 transition duration-200 hover:bg-roti-600 hover:text-white focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-roti-600 dark:border-krim-200 dark:text-krim-100 dark:hover:bg-krim-200 dark:hover:text-teks motion-reduce:transition-none">Lihat Detail<span class="sr-only"> <?= e($p['nama']) ?></span></a>
          </div>
        </article>
        <?php endforeach; ?>
      </div>
      <div id="pesan-kosong" <?= count($tampil) > 0 ? 'hidden' : '' ?> class="mt-4 rounded-xl border border-krim-200 bg-white p-8 text-center shadow-md dark:border-gelap-700 dark:bg-gelap-800">
        <p class="text-lg font-semibold text-teks dark:text-krim-100">Produk tidak ditemukan</p>
        <p class="mt-2 text-redup dark:text-krim-200">Coba kata kunci lain atau pilih kategori yang berbeda.</p>
        <button type="button" id="reset-filter" class="mt-4 inline-block rounded-lg bg-roti-600 px-5 py-3 text-center font-semibold text-white shadow-md transition duration-200 hover:bg-roti-800 hover:shadow-lg active:scale-95 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-roti-600 dark:bg-krim-200 dark:text-teks dark:hover:bg-krim-100 dark:focus-visible:outline-aksen motion-reduce:transition-none">Reset pencarian</button>
      </div>
      <div id="pesan-error" hidden role="alert" class="mt-4 rounded-xl border-2 border-bata bg-white p-8 text-center shadow-md dark:bg-gelap-800">
        <p class="text-lg font-semibold text-bata dark:text-krim-100">Produk gagal dimuat</p>
        <p class="mt-2 text-redup dark:text-krim-200">Data produk diambil dengan fetch(), jadi website harus dibuka lewat server (misalnya Laragon: <code>http://localhost/...</code>), bukan langsung dari file.</p>
        <button type="button" id="coba-lagi" class="mt-4 inline-block rounded-lg bg-roti-600 px-5 py-3 text-center font-semibold text-white shadow-md transition duration-200 hover:bg-roti-800 hover:shadow-lg active:scale-95 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-roti-600 dark:bg-krim-200 dark:text-teks dark:hover:bg-krim-100 dark:focus-visible:outline-aksen motion-reduce:transition-none">Coba lagi</button>
      </div>
      <noscript><p class="mt-6 text-redup dark:text-krim-200">Katalog membutuhkan JavaScript. Aktifkan JavaScript atau hubungi kami lewat halaman Kontak.</p></noscript>
    </div>

    <section aria-labelledby="cta-judul" class="mx-auto mt-16 max-w-5xl px-4">
      <div class="rounded-2xl bg-aksen p-8 text-center shadow-lg md:p-12 dark:bg-gelap-800 dark:ring-1 dark:ring-aksen">
        <h2 id="cta-judul" class="text-2xl font-bold text-teks md:text-3xl dark:text-krim-100">Tidak menemukan yang dicari?</h2>
        <p class="mx-auto mt-3 max-w-xl text-teks dark:text-krim-200">Hubungi kami untuk pesanan khusus atau pertanyaan seputar produk.</p>
        <div class="mt-6 flex flex-col justify-center gap-3 sm:flex-row">
          <a class="inline-block rounded-lg bg-roti-800 px-5 py-3 text-center font-semibold text-white shadow-md transition duration-200 hover:bg-teks hover:shadow-lg active:scale-95 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-roti-600 dark:bg-krim-200 dark:text-teks dark:hover:bg-krim-100 dark:focus-visible:outline-aksen motion-reduce:transition-none" href="kontak.php">Hubungi Kami</a>
        </div>
      </div>
    </section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
