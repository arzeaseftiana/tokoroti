<?php
// Halaman Detail Produk (Minggu 13): dirender di server dari database.
// Alamat: detail-produk.php?id=4
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/koneksi.php';

// 1. Validasi input: id harus bilangan bulat positif, selain itu dianggap tidak ada
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

// 2. Prepared statement: nilai id dikirim terpisah dari perintah SQL (aman dari SQL Injection)
$p = null;
if ($id !== false && $id !== null && $id > 0) {
    $stmt = $pdo->prepare('SELECT id, nama, kategori, harga, stok, deskripsi, gambar, badge FROM produk WHERE id = ?');
    $stmt->execute([$id]);
    $baris = $stmt->fetch();
    if ($baris) {
        $p = siapkanProduk($baris);
    }
}

$lain = [];
if ($p) {
    $judul_halaman = $p['nama'];
    $stmt = $pdo->prepare('SELECT id, nama, harga, gambar FROM produk WHERE id <> ? ORDER BY id LIMIT 3');
    $stmt->execute([$p['id']]);
    $lain = $stmt->fetchAll();
    $stokTeks = $p['stok'] <= 10 ? 'Sisa ' . $p['stok'] . ' (hampir habis)' : 'Tersedia (' . $p['stok'] . ')';
    $wa = 'https://wa.me/6281234567890?text=' . rawurlencode('Halo MOUNZEA SWEET, saya mau pesan ' . $p['nama'] . '.');
} else {
    http_response_code(404);
    $judul_halaman = 'Produk tidak ditemukan';
}
$halaman_aktif = 'katalog.php';

$kelasTab = '-mb-px whitespace-nowrap border-b-2 border-transparent px-3 py-2 text-sm font-semibold text-redup sm:px-4 sm:text-base transition-colors duration-200 hover:text-roti-800 aria-selected:border-roti-600 aria-selected:text-roti-800 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-roti-600 dark:text-krim-200 dark:hover:text-aksen dark:aria-selected:border-aksen dark:aria-selected:text-aksen dark:focus-visible:outline-aksen motion-reduce:transition-none';
$kelasPanel = 'pt-4 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-roti-600';
require_once __DIR__ . '/includes/header.php';
?>
    <div class="mx-auto max-w-5xl px-4 pt-8 md:pt-12">
      <div id="detail">
<?php if (!$p): ?>
        <div class="rounded-xl bg-white p-8 text-center shadow-md dark:bg-gelap-800">
          <h1 class="text-2xl font-bold">Produk tidak ditemukan</h1>
          <p class="mt-2 text-redup dark:text-krim-200">Alamat produk yang kamu buka tidak cocok dengan daftar kami.</p>
          <a class="mt-6 inline-block rounded-lg bg-roti-600 px-5 py-3 font-semibold text-white hover:bg-roti-800 dark:bg-krim-200 dark:text-teks" href="katalog.php">Kembali ke Katalog</a>
        </div>
<?php else: ?>
        <nav aria-label="Breadcrumb" class="text-sm text-redup dark:text-krim-200"><ol class="flex flex-wrap gap-2">
          <li><a class="underline-offset-2 hover:underline" href="index.php">Beranda</a></li><li aria-hidden="true">/</li>
          <li><a class="underline-offset-2 hover:underline" href="katalog.php">Katalog</a></li><li aria-hidden="true">/</li>
          <li aria-current="page" class="font-semibold"><?= e($p['nama']) ?></li></ol></nav>
        <div class="mt-6 grid items-start gap-8 md:grid-cols-2">
          <img src="<?= e($p['gambar']) ?>" alt="<?= e($p['nama']) ?>" class="aspect-square w-full rounded-2xl object-cover shadow-lg">
          <div>
            <p class="text-sm text-redup dark:text-krim-200"><?= e($p['kategori']) ?></p>
            <h1 class="mt-1 text-3xl font-bold md:text-4xl"><?= e($p['nama']) ?></h1>
            <?= badgeProduk($p['badge'], 'mt-3 flex flex-wrap gap-1.5') ?>
            <p class="mt-4 text-3xl font-bold text-roti-600 dark:text-aksen"><?= formatRupiah($p['harga']) ?></p>
            <div data-tab class="mt-6">
              <div role="tablist" aria-label="Informasi produk" class="flex gap-1 border-b border-krim-200 dark:border-gelap-700">
                <button type="button" role="tab" id="tab-deskripsi" data-tab-tombol aria-selected="true" aria-controls="panel-deskripsi" tabindex="0" class="<?= $kelasTab ?>">Deskripsi</button>
                <button type="button" role="tab" id="tab-spesifikasi" data-tab-tombol aria-selected="false" aria-controls="panel-spesifikasi" tabindex="-1" class="<?= $kelasTab ?>">Spesifikasi</button>
                <button type="button" role="tab" id="tab-pesan" data-tab-tombol aria-selected="false" aria-controls="panel-pesan" tabindex="-1" class="<?= $kelasTab ?>">Cara Memesan</button>
              </div>
              <div role="tabpanel" id="panel-deskripsi" aria-labelledby="tab-deskripsi" tabindex="0" class="<?= $kelasPanel ?>"><p><?= e($p['deskripsi']) ?></p></div>
              <div role="tabpanel" id="panel-spesifikasi" aria-labelledby="tab-spesifikasi" tabindex="0" class="<?= $kelasPanel ?> hidden">
                <dl class="divide-y divide-krim-200 rounded-xl border border-krim-200 bg-white text-sm shadow-md dark:divide-gelap-700 dark:border-gelap-700 dark:bg-gelap-800">
                  <div class="flex justify-between px-4 py-3"><dt class="text-redup dark:text-krim-200">Kategori</dt><dd class="font-semibold"><?= e($p['kategori']) ?></dd></div>
                  <div class="flex justify-between px-4 py-3"><dt class="text-redup dark:text-krim-200">Stok</dt><dd class="font-semibold"><?= e($stokTeks) ?></dd></div>
                  <div class="flex justify-between px-4 py-3"><dt class="text-redup dark:text-krim-200">Pemesanan</dt><dd class="font-semibold">Pesan H-1 untuk jumlah banyak</dd></div>
                </dl>
              </div>
              <div role="tabpanel" id="panel-pesan" aria-labelledby="tab-pesan" tabindex="0" class="<?= $kelasPanel ?> hidden"><p>Klik tombol <strong>Pesan via WhatsApp</strong> di bawah, atau isi formulir di halaman <a class="font-semibold text-roti-600 underline underline-offset-4 dark:text-aksen" href="kontak.php">Kontak</a>. Sebutkan jumlah dan tanggal ambil. Untuk jumlah banyak, pesan sehari sebelumnya (H-1).</p></div>
            </div>
            <div class="mt-6 flex flex-col gap-3 sm:flex-row">
              <a class="inline-block rounded-lg bg-roti-600 px-5 py-3 text-center font-semibold text-white shadow-md transition duration-200 hover:bg-roti-800 hover:shadow-lg active:scale-95 dark:bg-krim-200 dark:text-teks dark:hover:bg-krim-100" href="<?= e($wa) ?>">Pesan via WhatsApp</a>
              <a class="inline-block rounded-lg border-2 border-roti-600 px-5 py-3 text-center font-semibold text-roti-800 transition duration-200 hover:bg-roti-600 hover:text-white active:scale-95 dark:border-krim-200 dark:text-krim-100 dark:hover:bg-krim-200 dark:hover:text-teks" href="katalog.php">Kembali ke Katalog</a>
            </div>
          </div>
        </div>
<?php endif; ?>
      </div>
<?php if ($p): ?>
      <section id="bagian-faq" aria-labelledby="judul-faq-detail" class="mt-16">
        <h2 id="judul-faq-detail" class="text-2xl font-bold md:text-3xl text-teks dark:text-krim-100">Pertanyaan Seputar Produk</h2>
        <div data-accordion class="mt-6 divide-y divide-krim-200 rounded-xl border border-krim-200 bg-white shadow-md dark:divide-gelap-700 dark:border-gelap-700 dark:bg-gelap-800">
          <div>
            <h3><button type="button" id="dfaq-1-tombol" data-accordion-tombol aria-expanded="false" aria-controls="dfaq-1" class="flex w-full items-center justify-between gap-4 px-5 py-4 text-left font-semibold transition-colors duration-200 hover:bg-krim-100 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-roti-600 dark:hover:bg-gelap-700 dark:focus-visible:outline-aksen motion-reduce:transition-none">Bagaimana cara memesan produk ini?<svg data-ikon class="h-5 w-5 shrink-0 transition-transform duration-200 motion-reduce:transition-none" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 8l5 5 5-5"/></svg></button></h3>
            <div id="dfaq-1" role="region" aria-labelledby="dfaq-1-tombol" class="hidden px-5 pb-4 text-redup dark:text-krim-200"><p>Klik tombol pesan lewat WhatsApp di atas, atau isi formulir di halaman Kontak. Sebutkan jumlah dan tanggal ambil.</p></div>
          </div>
          <div>
            <h3><button type="button" id="dfaq-2-tombol" data-accordion-tombol aria-expanded="false" aria-controls="dfaq-2" class="flex w-full items-center justify-between gap-4 px-5 py-4 text-left font-semibold transition-colors duration-200 hover:bg-krim-100 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-roti-600 dark:hover:bg-gelap-700 dark:focus-visible:outline-aksen motion-reduce:transition-none">Apakah bisa memesan dalam jumlah banyak?<svg data-ikon class="h-5 w-5 shrink-0 transition-transform duration-200 motion-reduce:transition-none" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 8l5 5 5-5"/></svg></button></h3>
            <div id="dfaq-2" role="region" aria-labelledby="dfaq-2-tombol" class="hidden px-5 pb-4 text-redup dark:text-krim-200"><p>Bisa. Pesan sehari sebelumnya (H-1) supaya sempat kami siapkan.</p></div>
          </div>
          <div>
            <h3><button type="button" id="dfaq-3-tombol" data-accordion-tombol aria-expanded="false" aria-controls="dfaq-3" class="flex w-full items-center justify-between gap-4 px-5 py-4 text-left font-semibold transition-colors duration-200 hover:bg-krim-100 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-roti-600 dark:hover:bg-gelap-700 dark:focus-visible:outline-aksen motion-reduce:transition-none">Apakah rotinya dipanggang segar setiap hari?<svg data-ikon class="h-5 w-5 shrink-0 transition-transform duration-200 motion-reduce:transition-none" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 8l5 5 5-5"/></svg></button></h3>
            <div id="dfaq-3" role="region" aria-labelledby="dfaq-3-tombol" class="hidden px-5 pb-4 text-redup dark:text-krim-200"><p>Ya. Semua adonan dipanggang pada hari yang sama, dan kami tidak menyimpan roti kemarin untuk dijual.</p></div>
          </div>
        </div>
      </section>
      <section id="bagian-lain" aria-labelledby="lain-judul" class="mt-16">
        <h2 id="lain-judul" class="text-2xl font-bold md:text-3xl text-teks dark:text-krim-100">Produk Lainnya</h2>
        <div id="produk-lain" class="mt-6 grid gap-6 sm:grid-cols-3">
<?php foreach ($lain as $x): ?>
          <a class="group overflow-hidden rounded-xl border border-krim-200 bg-white shadow-md transition duration-200 hover:-translate-y-1 hover:shadow-lg dark:border-gelap-700 dark:bg-gelap-800" href="detail-produk.php?id=<?= e($x['id']) ?>">
            <img src="<?= e($x['gambar']) ?>" alt="<?= e($x['nama']) ?>" loading="lazy" class="aspect-[4/3] w-full object-cover">
            <span class="block p-4"><span class="block font-semibold"><?= e($x['nama']) ?></span>
            <span class="block font-bold text-roti-600 dark:text-aksen"><?= formatRupiah($x['harga']) ?></span></span></a>
<?php endforeach; ?>
        </div>
      </section>
<?php endif; ?>
    </div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
