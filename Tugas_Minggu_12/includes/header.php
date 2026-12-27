<?php
/*
 * header.php (templating Minggu 11)
 * Dipakai semua halaman publik lewat require_once.
 * Variabel yang HARUS diset halaman SEBELUM require header:
 *   $judul_halaman : teks untuk <title>
 *   $halaman_aktif : nama berkas menu yang sedang aktif, misalnya 'katalog.php'
 * Opsional: $skrip_halaman = ['katalog.js'] untuk skrip khusus halaman.
 */
require_once __DIR__ . '/functions.php';

$menu = [
    'index.php'   => 'Beranda',
    'katalog.php' => 'Katalog',
    'tentang.php' => 'Tentang',
    'kontak.php'  => 'Kontak',
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($judul_halaman) ?> | MOUNZEA SWEET</title>
  <!-- Mode gelap: dipasang lebih awal agar halaman tidak berkedip -->
  <script>try{var t=localStorage.getItem('tema');if(t==='dark'||(!t&&matchMedia('(prefers-color-scheme: dark)').matches))document.documentElement.classList.add('dark')}catch(e){}</script>
  <!-- Font judul: Playfair Display (Google Fonts) -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,600;0,700;1,500&display=swap" rel="stylesheet">
  <!-- Tailwind CSS v4 (CDN browser build) -->
  <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
  <style type="text/tailwindcss">
    @custom-variant dark (&:where(.dark, .dark *));
    /* Palet warna: krim, cokelat roti, aksen kuning muda, bata untuk peringatan */
    @theme {
      --color-krim-50: #FFF8EF;
      --color-krim-100: #F6E6D2;
      --color-krim-200: #E8D3B5;
      --color-aksen: #F2C98B;
      --color-roti-600: #8A4B1F;
      --color-roti-800: #5E3214;
      --color-teks: #3B2A20;
      --color-redup: #5B4636;
      --color-garis: #8C735F;
      --color-garis-terang: #B89F8A;
      --color-bata: #9B2C2C;
      --color-gelap-700: #3F2D22;
      --color-gelap-800: #2D2018;
      --color-gelap-900: #1F1511;
      --color-gelap-950: #150E0B;
      --font-display: "Playfair Display", Georgia, "Times New Roman", serif;
    }
    /* Semua judul besar memakai font display */
    @layer base {
      h1, h2 { font-family: var(--font-display); }
    }
  </style>
  <noscript><style>#menu-utama{display:flex!important;flex-wrap:wrap;gap:.75rem;align-items:center}[data-menu-tombol]{display:none!important}</style></noscript>
  <script src="assets/js/tema.js" defer></script>
  <script src="assets/js/main.js" defer></script>
  <?php foreach ($skrip_halaman ?? [] as $skrip): ?>
  <script src="assets/js/<?= $skrip ?>" defer></script>
  <?php endforeach; ?>
</head>
<body class="flex min-h-screen flex-col bg-krim-50 text-base leading-relaxed text-teks antialiased dark:bg-gelap-900 dark:text-krim-100">
  <a class="sr-only focus:not-sr-only focus:absolute focus:left-2 focus:top-2 focus:z-50 focus:rounded-lg focus:bg-white focus:px-4 focus:py-2 focus:text-teks" href="#konten">Lewati ke konten</a>

  <header class="border-b-4 border-aksen bg-roti-800 text-krim-50 shadow-md dark:bg-gelap-950">
    <div class="mx-auto flex max-w-5xl flex-wrap items-center justify-between gap-3 px-4 py-3">
      <a class="group inline-flex flex-col rounded focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white" href="index.php" aria-label="MOUNZEA SWEET, ke Beranda">
        <span class="font-display text-2xl font-bold leading-none tracking-[0.22em]">MOUNZEA</span>
        <span class="mt-1 flex items-center gap-2 text-[0.65rem] font-semibold leading-none tracking-[0.55em] text-aksen" aria-hidden="true"><span class="h-px flex-1 bg-aksen/60"></span>SWEET<span class="h-px flex-1 bg-aksen/60"></span></span>
      </a>
      <button id="tombol-menu-publik" type="button" data-menu-tombol aria-expanded="false" aria-controls="menu-utama" class="inline-flex items-center gap-2 rounded-lg border border-krim-200 px-3 py-2 text-sm font-semibold transition-colors duration-200 hover:bg-roti-600 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white sm:hidden dark:hover:bg-gelap-800 motion-reduce:transition-none">Menu<svg data-ikon class="h-4 w-4 transition-transform duration-200 motion-reduce:transition-none" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 8l5 5 5-5"/></svg></button>
      <div id="menu-utama" class="hidden w-full space-y-3 sm:flex sm:w-auto sm:flex-row sm:flex-wrap sm:items-center sm:gap-3 sm:space-y-0">
        <nav aria-label="Navigasi utama">
          <ul class="flex flex-col gap-1 sm:flex-row sm:flex-wrap">
<?php foreach ($menu as $berkas => $nama): ?>
            <li><a href="<?= $berkas ?>" class="block rounded-lg px-3 py-2 transition-colors duration-200 hover:bg-roti-600 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white aria-[current=page]:bg-krim-100 aria-[current=page]:text-teks aria-[current=page]:hover:bg-krim-100 dark:hover:bg-gelap-800 motion-reduce:transition-none"<?= $berkas === $halaman_aktif ? ' aria-current="page"' : '' ?>><?= $nama ?></a></li>
            <?php endforeach; ?>
          </ul>
        </nav>
        <button id="tombol-tema" type="button" aria-pressed="false" class="rounded-lg border border-krim-200 px-3 py-2 text-sm transition-colors duration-200 hover:bg-roti-600 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white dark:hover:bg-gelap-800 motion-reduce:transition-none">Mode gelap</button>
      </div>
    </div>
  </header>

  <main id="konten" class="flex-1">
