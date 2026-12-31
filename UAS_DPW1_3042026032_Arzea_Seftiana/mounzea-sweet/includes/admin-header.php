<?php
/*
 * admin-header.php: template admin (head, sidebar, bilah atas, pembuka <main>).
 * Variabel yang diset halaman sebelum require:
 *   $judul_halaman, $halaman_aktif (berkas menu aktif, misalnya 'produk.php')
 * $data_halaman otomatis dari nama berkas (dipakai admin.js untuk tahu halaman mana).
 */
require_once __DIR__ . '/admin-head.php';

$data_halaman = basename($_SERVER['SCRIPT_NAME'], '.php');
$menu_admin = [
    'dashboard.php'     => 'Dashboard',
    'produk.php'        => 'Produk',
    'tambah-produk.php' => 'Tambah Produk',
];
?>

<body data-halaman="<?= e($data_halaman) ?>" class="min-h-screen bg-krim-50 text-base leading-relaxed text-teks antialiased dark:bg-gelap-900 dark:text-krim-100">
  <a class="sr-only focus:not-sr-only focus:absolute focus:left-2 focus:top-2 focus:z-50 focus:rounded-lg focus:bg-white focus:px-4 focus:py-2 focus:text-teks" href="#konten">Lewati ke konten</a>
  <div class="md:flex">
    <div id="tutup-menu" hidden class="fixed inset-0 z-30 bg-black/50 md:hidden"></div>
    <aside id="sidebar" class="fixed inset-y-0 left-0 z-40 flex w-64 -translate-x-full flex-col bg-roti-800 text-krim-50 transition-transform duration-200 md:sticky md:top-0 md:h-screen md:shrink-0 md:translate-x-0 dark:bg-gelap-950 motion-reduce:transition-none">
      <div class="border-b border-roti-600 px-5 py-5 dark:border-gelap-700">
        <a class="inline-flex flex-col rounded focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white" href="dashboard.php" aria-label="MOUNZEA SWEET, ke Dashboard">
          <span class="font-display text-2xl font-bold leading-none tracking-[0.22em]">MOUNZEA</span>
          <span class="mt-1 flex items-center gap-2 text-[0.65rem] font-semibold leading-none tracking-[0.55em] text-aksen" aria-hidden="true"><span class="h-px flex-1 bg-aksen/60"></span>SWEET<span class="h-px flex-1 bg-aksen/60"></span></span>
        </a>
        <p class="mt-3 text-xs font-semibold uppercase tracking-widest text-aksen">Panel Admin</p>
      </div>
      <nav aria-label="Menu admin" class="flex-1 overflow-y-auto px-3 py-4">
        <ul class="space-y-1">
<?php foreach ($menu_admin as $berkas => $nama): ?>
          <li><a href="<?= $berkas ?>" class="flex items-center rounded-lg px-3 py-2.5 transition-colors duration-200 hover:bg-roti-600 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white aria-[current=page]:bg-krim-100 aria-[current=page]:font-semibold aria-[current=page]:text-teks aria-[current=page]:hover:bg-krim-100 dark:hover:bg-gelap-800 motion-reduce:transition-none"<?= $berkas === $halaman_aktif ? ' aria-current="page"' : '' ?>><?= $nama ?></a></li>
          <?php endforeach; ?>
        </ul>
        <ul class="mt-6 space-y-1 border-t border-roti-600 pt-4 dark:border-gelap-700">
          <li><a href="../index.php" class="flex items-center rounded-lg px-3 py-2.5 transition-colors duration-200 hover:bg-roti-600 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white aria-[current=page]:bg-krim-100 aria-[current=page]:font-semibold aria-[current=page]:text-teks aria-[current=page]:hover:bg-krim-100 dark:hover:bg-gelap-800 motion-reduce:transition-none">Lihat Website</a></li>
          <li><a id="tombol-keluar" href="logout.php" class="w-full text-left flex items-center rounded-lg px-3 py-2.5 transition-colors duration-200 hover:bg-roti-600 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white aria-[current=page]:bg-krim-100 aria-[current=page]:font-semibold aria-[current=page]:text-teks aria-[current=page]:hover:bg-krim-100 dark:hover:bg-gelap-800 motion-reduce:transition-none">Keluar</a></li>
        </ul>
      </nav>
    </aside>

    <div class="min-w-0 flex-1">
      <header class="sticky top-0 z-20 flex items-center gap-3 border-b border-krim-200 bg-krim-50/95 px-4 py-3 backdrop-blur md:px-8 dark:border-gelap-700 dark:bg-gelap-900/95">
        <button id="tombol-menu" type="button" aria-expanded="false" aria-controls="sidebar" class="rounded-lg border border-garis px-3 py-2 text-sm font-semibold md:hidden focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-roti-600 dark:border-garis-terang dark:focus-visible:outline-aksen">Menu</button>
        <p class="flex-1 text-sm text-redup dark:text-krim-200">Halo, <span class="font-semibold text-teks dark:text-krim-100"><?= e($_SESSION['admin_username'] ?? 'Admin') ?></span></p>
        <button id="tombol-tema" type="button" aria-pressed="false" class="rounded-lg border border-garis px-3 py-2 text-sm transition-colors duration-200 hover:bg-krim-100 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-roti-600 dark:border-garis-terang dark:hover:bg-gelap-800 dark:focus-visible:outline-aksen motion-reduce:transition-none">Mode gelap</button>
      </header>
      <main id="konten" class="mx-auto max-w-6xl px-4 py-6 md:px-8 md:py-8">
