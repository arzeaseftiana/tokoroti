<?php
/*
 * admin-head.php: bagian <head> semua halaman admin.
 * Variabel: $judul_halaman (wajib), $halaman_login = true (hanya di login.php).
 */
require_once __DIR__ . '/functions.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($judul_halaman) ?> | Admin MOUNZEA SWEET</title>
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
  <script src="../assets/js/tema.js" defer></script>
  <script src="../assets/js/main.js" defer></script>
  <?php if (empty($halaman_login)): ?>
  <!-- Penjaga halaman: yang belum login dikembalikan ke halaman login -->
  <script>try{if(sessionStorage.getItem('admin_masuk')!=='1')location.replace('login.php')}catch(e){}</script>
  <?php endif; ?>
  <script src="../assets/js/produk.js" defer></script>
  <script src="../assets/js/admin.js" defer></script>
</head>
