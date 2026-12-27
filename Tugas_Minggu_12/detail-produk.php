<?php
// Halaman Detail Produk
$judul_halaman = 'Detail Produk';
$halaman_aktif = 'katalog.php';
$skrip_halaman = ['produk.js'];
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/header.php';
?>
    <div class="mx-auto max-w-5xl px-4 pt-8 md:pt-12">
      <div id="detail">
        <noscript><p>Halaman ini membutuhkan JavaScript. <a href="katalog.php">Kembali ke Katalog</a></p></noscript>
      </div>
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
        <div id="produk-lain" class="mt-6 grid gap-6 sm:grid-cols-3"></div>
      </section>
    </div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
