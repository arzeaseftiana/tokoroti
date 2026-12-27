<?php
// Halaman Beranda
$judul_halaman = 'Beranda';
$halaman_aktif = 'index.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/data-produk.php';

// Produk favorit beranda: id 2 (Roti Cokelat), 4 (Croissant), 5 (Donat Gula) dari database
$favorit = array_filter($produk, function ($p) {
    return in_array((int) $p['id'], [2, 4, 5]);
});

require_once __DIR__ . '/includes/header.php';
?>
    <section class="bg-krim-100 dark:bg-gelap-800">
      <div class="mx-auto grid max-w-5xl items-center gap-8 px-4 py-10 md:grid-cols-2 md:py-16">
        <div>
          <p class="font-display text-lg italic text-roti-600 dark:text-aksen">freshly baked, sweetly made</p>
          <h1 class="mt-2 text-3xl font-bold md:text-5xl text-teks dark:text-krim-100">Segar dari Oven, <span class="text-roti-600 dark:text-aksen">Hangat</span> di Hati</h1>
          <p class="mt-4 max-w-xl text-lg text-teks dark:text-krim-100">Beraneka roti dan kue, mulai dari roti yang lembut, pastry berlapis, kue gulung, hingga cookies yang renyah. Dipanggang segar untuk menemani pagi, sore, dan setiap momenmu.</p>
          <div class="mt-8 flex flex-col gap-3 sm:flex-row">
            <a class="inline-block rounded-lg bg-roti-600 px-5 py-3 text-center font-semibold text-white shadow-md transition duration-200 hover:bg-roti-800 hover:shadow-lg active:scale-95 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-roti-600 dark:bg-krim-200 dark:text-teks dark:hover:bg-krim-100 dark:focus-visible:outline-aksen motion-reduce:transition-none" href="katalog.php">Lihat Katalog</a>
            <a class="inline-block rounded-lg border-2 border-roti-600 px-5 py-3 text-center font-semibold text-roti-800 transition duration-200 hover:bg-roti-600 hover:text-white active:scale-95 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-roti-600 dark:border-krim-200 dark:text-krim-100 dark:hover:bg-krim-200 dark:hover:text-teks dark:focus-visible:outline-aksen motion-reduce:transition-none" href="kontak.php">Pesan Sekarang</a>
          </div>
        </div>
        <img src="images/hero.jpg" alt="Etalase toko roti berisi donat dan aneka pastry" class="aspect-[4/3] w-full rounded-2xl object-cover shadow-lg">
      </div>
    </section>

    <section aria-labelledby="fav-judul" class="mx-auto mt-12 max-w-5xl px-4">
      <div class="flex flex-wrap items-end justify-between gap-2">
        <h2 id="fav-judul" class="text-2xl font-bold md:text-3xl text-teks dark:text-krim-100">Roti Favorit</h2>
        <a class="font-semibold text-roti-600 underline-offset-4 hover:underline dark:text-aksen" href="katalog.php">Lihat semua produk &rarr;</a>
      </div>
      <p class="mt-2 text-redup dark:text-krim-200">Pilihan yang paling sering dipesan pelanggan kami.</p>
      <div class="mt-6 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
        <?php foreach ($favorit as $p): ?>
        <article class="group relative flex flex-col overflow-hidden rounded-xl border border-krim-200 bg-white shadow-md transition duration-200 hover:-translate-y-1 hover:shadow-lg motion-reduce:transition-none motion-reduce:hover:translate-y-0 dark:border-gelap-700 dark:bg-gelap-800">
          <div class="relative overflow-hidden">
            <img src="<?= e($p['gambar']) ?>" alt="<?= e($p['nama']) ?>" loading="lazy" class="aspect-square w-full object-cover transition duration-300 group-hover:scale-105 motion-reduce:transition-none motion-reduce:group-hover:scale-100">
            <div class="absolute left-3 top-3"><?= badgeProduk($p['badge']) ?></div>
          </div>
          <div class="flex flex-1 flex-col p-5">
            <p class="text-sm text-redup dark:text-krim-200"><?= e($p['kategori']) ?></p>
            <h3 class="mt-1 text-xl font-semibold text-teks dark:text-krim-100"><?= e($p['nama']) ?></h3>
            <p class="mt-3 text-lg font-bold text-roti-600 dark:text-aksen"><?= formatRupiah($p['harga']) ?></p>
            <a href="detail-produk.php?id=<?= e($p['id']) ?>" class="mt-4 inline-block rounded-lg border-2 border-roti-600 px-4 py-2 text-center font-semibold text-roti-800 transition duration-200 hover:bg-roti-600 hover:text-white focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-roti-600 dark:border-krim-200 dark:text-krim-100 dark:hover:bg-krim-200 dark:hover:text-teks motion-reduce:transition-none">Lihat Detail<span class="sr-only"> <?= e($p['nama']) ?></span></a>
          </div>
        </article>
        <?php endforeach; ?>
      </div>
    </section>

    <section aria-labelledby="cookies-judul" class="mx-auto mt-16 max-w-5xl px-4">
      <div class="grid items-center gap-8 rounded-2xl bg-krim-100 p-8 shadow-md md:grid-cols-2 md:p-12 dark:bg-gelap-800">
        <div>
          <span class="inline-block rounded-full bg-aksen px-3 py-1 text-xs font-bold tracking-widest text-teks">COOKIES</span>
          <h2 id="cookies-judul" class="mt-3 text-2xl font-bold md:text-3xl text-teks dark:text-krim-100">Renyah di Luar, Lembut di Dalam</h2>
          <p class="mt-3 text-teks dark:text-krim-100">Cookies kami dipanggang kecil-kecilan supaya selalu segar. Satu gigitan, langsung jatuh cinta. Teman ngopi yang manis, juga cocok untuk hampers dan oleh-oleh.</p>
          <ul class="mt-4 space-y-2 text-teks dark:text-krim-100">
            <li class="flex gap-2"><span aria-hidden="true" class="font-bold text-roti-600 dark:text-aksen">&#10003;</span>Dipanggang kecil-kecilan, selalu segar</li>
            <li class="flex gap-2"><span aria-hidden="true" class="font-bold text-roti-600 dark:text-aksen">&#10003;</span>Manisnya pas, tidak bikin enek</li>
            <li class="flex gap-2"><span aria-hidden="true" class="font-bold text-roti-600 dark:text-aksen">&#10003;</span>Bisa pesan satu toples atau banyak untuk acara</li>
          </ul>
          <a class="inline-block rounded-lg bg-roti-600 px-5 py-3 text-center font-semibold text-white shadow-md transition duration-200 hover:bg-roti-800 hover:shadow-lg active:scale-95 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-roti-600 dark:bg-krim-200 dark:text-teks dark:hover:bg-krim-100 dark:focus-visible:outline-aksen motion-reduce:transition-none mt-6" href="https://wa.me/6281234567890?text=Halo%20MOUNZEA%20SWEET%2C%20saya%20mau%20pesan%20cookies.">Pesan Cookies</a>
        </div>
        <div class="flex min-h-48 items-center justify-center rounded-2xl bg-aksen p-8 text-center shadow-inner dark:bg-gelap-900 dark:ring-1 dark:ring-aksen">
          <p class="font-display text-2xl italic text-teks md:text-3xl dark:text-krim-100">&ldquo;Sedikit manis untuk hari yang panjang.&rdquo;</p>
        </div>
      </div>
    </section>

    <section aria-labelledby="alasan-judul" class="mx-auto mt-16 max-w-5xl px-4">
      <h2 id="alasan-judul" class="text-2xl font-bold md:text-3xl text-teks dark:text-krim-100">Kenapa MOUNZEA SWEET?</h2>
      <div class="mt-6 grid gap-6 md:grid-cols-3">
        <div class="rounded-xl bg-white p-6 shadow-md dark:bg-gelap-800"><h3 class="text-lg font-semibold text-teks dark:text-krim-100">Bahan pilihan</h3><p class="mt-2 text-redup dark:text-krim-200">Kami memilih bahan yang segar dan berkualitas untuk setiap adonan.</p></div>
        <div class="rounded-xl bg-white p-6 shadow-md dark:bg-gelap-800"><h3 class="text-lg font-semibold text-teks dark:text-krim-100">Dipanggang tiap pagi</h3><p class="mt-2 text-redup dark:text-krim-200">Roti keluar dari oven setiap pagi, jadi selalu hangat dan harum.</p></div>
        <div class="rounded-xl bg-white p-6 shadow-md dark:bg-gelap-800"><h3 class="text-lg font-semibold text-teks dark:text-krim-100">Terima pesanan khusus</h3><p class="mt-2 text-redup dark:text-krim-200">Butuh kue untuk acara? Pesan sehari sebelumnya dan kami siapkan.</p></div>
      </div>
    </section>

    <section aria-labelledby="testi-judul" class="mx-auto mt-16 max-w-5xl px-4">
      <h2 id="testi-judul" class="text-2xl font-bold md:text-3xl text-teks dark:text-krim-100">Kata Pelanggan</h2>
      <p class="mt-2 text-redup dark:text-krim-200">Beberapa cerita dari pelanggan setia kami.</p>
      <div class="mt-6 grid gap-6 md:grid-cols-3">
        <figure class="flex h-full flex-col rounded-xl border border-krim-200 bg-white p-6 shadow-md dark:border-gelap-700 dark:bg-gelap-800">
          <div class="text-aksen" aria-label="Bintang 5 dari 5"><span class="text-xl tracking-widest text-roti-600 dark:text-aksen" aria-hidden="true">&#9733;&#9733;&#9733;&#9733;&#9733;</span></div>
          <blockquote class="mt-3 flex-1 text-teks dark:text-krim-100">&ldquo;Rotinya selalu hangat dan empuk. Croissant almondnya jadi langganan sarapan saya.&rdquo;</blockquote>
          <figcaption class="mt-4 flex items-center gap-3">
            <span class="flex h-10 w-10 items-center justify-center rounded-full bg-roti-600 font-bold text-white dark:bg-krim-200 dark:text-teks" aria-hidden="true">R</span>
            <span><span class="block font-semibold text-teks dark:text-krim-100">Rina</span><span class="block text-sm text-redup dark:text-krim-200">Mahasiswa</span></span>
          </figcaption>
        </figure>
        <figure class="flex h-full flex-col rounded-xl border border-krim-200 bg-white p-6 shadow-md dark:border-gelap-700 dark:bg-gelap-800">
          <div class="text-aksen" aria-label="Bintang 5 dari 5"><span class="text-xl tracking-widest text-roti-600 dark:text-aksen" aria-hidden="true">&#9733;&#9733;&#9733;&#9733;&#9733;</span></div>
          <blockquote class="mt-3 flex-1 text-teks dark:text-krim-100">&ldquo;Pesan untuk rapat kantor sering banget. Rapi, tepat waktu, dan rasanya konsisten.&rdquo;</blockquote>
          <figcaption class="mt-4 flex items-center gap-3">
            <span class="flex h-10 w-10 items-center justify-center rounded-full bg-roti-600 font-bold text-white dark:bg-krim-200 dark:text-teks" aria-hidden="true">P</span>
            <span><span class="block font-semibold text-teks dark:text-krim-100">Pak Budi</span><span class="block text-sm text-redup dark:text-krim-200">Pegawai kantor</span></span>
          </figcaption>
        </figure>
        <figure class="flex h-full flex-col rounded-xl border border-krim-200 bg-white p-6 shadow-md dark:border-gelap-700 dark:bg-gelap-800">
          <div class="text-aksen" aria-label="Bintang 5 dari 5"><span class="text-xl tracking-widest text-roti-600 dark:text-aksen" aria-hidden="true">&#9733;&#9733;&#9733;&#9733;&#9733;</span></div>
          <blockquote class="mt-3 flex-1 text-teks dark:text-krim-100">&ldquo;Bolu gulungnya lembut dan tidak terlalu manis. Anak-anak suka sekali.&rdquo;</blockquote>
          <figcaption class="mt-4 flex items-center gap-3">
            <span class="flex h-10 w-10 items-center justify-center rounded-full bg-roti-600 font-bold text-white dark:bg-krim-200 dark:text-teks" aria-hidden="true">S</span>
            <span><span class="block font-semibold text-teks dark:text-krim-100">Sinta</span><span class="block text-sm text-redup dark:text-krim-200">Ibu rumah tangga</span></span>
          </figcaption>
        </figure>
      </div>
      <p class="mt-4 text-sm italic text-redup dark:text-krim-200">Catatan: testimoni di atas adalah contoh untuk keperluan tugas kuliah.</p>
    </section>

    <section aria-labelledby="cta-judul" class="mx-auto mt-16 max-w-5xl px-4">
      <div class="rounded-2xl bg-aksen p-8 text-center shadow-lg md:p-12 dark:bg-gelap-800 dark:ring-1 dark:ring-aksen">
        <h2 id="cta-judul" class="text-2xl font-bold text-teks md:text-3xl dark:text-krim-100">Siap memesan roti hangat?</h2>
        <p class="mx-auto mt-3 max-w-xl text-teks dark:text-krim-200">Pilih roti favoritmu di katalog, lalu pesan lewat WhatsApp atau formulir kontak.</p>
        <div class="mt-6 flex flex-col justify-center gap-3 sm:flex-row">
          <a class="inline-block rounded-lg bg-roti-800 px-5 py-3 text-center font-semibold text-white shadow-md transition duration-200 hover:bg-teks hover:shadow-lg active:scale-95 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-roti-600 dark:bg-krim-200 dark:text-teks dark:hover:bg-krim-100 dark:focus-visible:outline-aksen motion-reduce:transition-none" href="kontak.php">Pesan Sekarang</a>
        </div>
      </div>
    </section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
