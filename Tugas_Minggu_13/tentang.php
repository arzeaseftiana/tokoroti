<?php
// Halaman Tentang Kami
$judul_halaman = 'Tentang Kami';
$halaman_aktif = 'tentang.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/header.php';
?>
    <section class="bg-krim-100 dark:bg-gelap-800">
      <div class="mx-auto max-w-5xl px-4 py-10 md:py-14">
        <h1 class="text-3xl font-bold md:text-4xl text-teks dark:text-krim-100">Tentang Kami</h1>
        <p class="mt-3 max-w-2xl text-lg text-teks dark:text-krim-100">MOUNZEA SWEET adalah usaha roti, kue, dan cookies rumahan yang dipanggang segar setiap pagi dengan sentuhan manis.</p>
      </div>
    </section>
    <div class="mx-auto mt-10 grid max-w-5xl items-center gap-8 px-4 md:grid-cols-2">
      <img src="images/hero.jpg" alt="Etalase toko roti berisi donat dan aneka pastry" loading="lazy" class="aspect-[4/3] w-full rounded-2xl object-cover shadow-lg">
      <div>
        <h2 class="text-2xl font-bold md:text-3xl text-teks dark:text-krim-100">Cerita Kami</h2>
        <p class="mt-3">Kami memulai dari dapur kecil dengan satu tujuan: menyajikan roti yang hangat, empuk, dan terjangkau untuk warga sekitar. Dari roti tawar dan donat, kini menu kami bertambah dengan croissant, bolu gulung, kue lapis, dan cookies renyah.</p>
        <p class="mt-3">Setiap adonan dibuat dengan bahan pilihan dan dipanggang pada hari yang sama, supaya yang sampai ke meja Anda selalu segar.</p>
      </div>
    </div>
    <section aria-labelledby="nilai-judul" class="mx-auto mt-14 max-w-5xl px-4">
      <h2 id="nilai-judul" class="text-2xl font-bold md:text-3xl text-teks dark:text-krim-100">Yang Kami Pegang</h2>
      <div class="mt-6 grid gap-6 md:grid-cols-3">
        <div class="rounded-xl bg-white p-6 shadow-md dark:bg-gelap-800"><h3 class="text-lg font-semibold text-teks dark:text-krim-100">Segar</h3><p class="mt-2 text-redup dark:text-krim-200">Dipanggang setiap hari dan tidak menyimpan roti kemarin untuk dijual.</p></div>
        <div class="rounded-xl bg-white p-6 shadow-md dark:bg-gelap-800"><h3 class="text-lg font-semibold text-teks dark:text-krim-100">Jujur</h3><p class="mt-2 text-redup dark:text-krim-200">Harga dan stok ditulis apa adanya di katalog.</p></div>
        <div class="rounded-xl bg-white p-6 shadow-md dark:bg-gelap-800"><h3 class="text-lg font-semibold text-teks dark:text-krim-100">Ramah</h3><p class="mt-2 text-redup dark:text-krim-200">Siap membantu pesanan harian maupun untuk acara.</p></div>
      </div>
    </section>

    <section aria-labelledby="cta-judul" class="mx-auto mt-16 max-w-5xl px-4">
      <div class="rounded-2xl bg-aksen p-8 text-center shadow-lg md:p-12 dark:bg-gelap-800 dark:ring-1 dark:ring-aksen">
        <h2 id="cta-judul" class="text-2xl font-bold text-teks md:text-3xl dark:text-krim-100">Mau mencicipi?</h2>
        <p class="mx-auto mt-3 max-w-xl text-teks dark:text-krim-200">Lihat katalog kami dan pilih roti yang paling menggoda.</p>
        <div class="mt-6 flex flex-col justify-center gap-3 sm:flex-row">
          <a class="inline-block rounded-lg bg-roti-800 px-5 py-3 text-center font-semibold text-white shadow-md transition duration-200 hover:bg-teks hover:shadow-lg active:scale-95 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-roti-600 dark:bg-krim-200 dark:text-teks dark:hover:bg-krim-100 dark:focus-visible:outline-aksen motion-reduce:transition-none" href="katalog.php">Lihat Katalog</a>
        </div>
      </div>
    </section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
