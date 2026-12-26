<?php
// Halaman Kontak
$judul_halaman = 'Kontak';
$halaman_aktif = 'kontak.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/header.php';
?>
    <div class="mx-auto max-w-5xl px-4 pt-8 md:pt-12">
      <h1 class="text-3xl font-bold md:text-4xl text-teks dark:text-krim-100">Kontak dan Pemesanan</h1>
      <p class="mt-2 text-redup dark:text-krim-200">Hubungi kami atau isi formulir pesanan di bawah ini.</p>
      <div class="mt-8 grid gap-8 md:grid-cols-5">
        <aside class="md:col-span-2">
          <div class="rounded-xl border border-krim-200 bg-white p-6 shadow-md dark:border-gelap-700 dark:bg-gelap-800">
            <h2 class="text-xl font-bold text-teks dark:text-krim-100">Informasi Toko</h2>
            <dl class="mt-4 space-y-4">
              <div><dt class="font-semibold">Alamat</dt><dd class="text-redup dark:text-krim-200">Jl. Gatot Subroto, Ketapang, Kalimantan Barat</dd></div>
              <div><dt class="font-semibold">Jam buka</dt><dd class="text-redup dark:text-krim-200">Setiap hari, 08.00-20.00</dd></div>
              <div><dt class="font-semibold">WhatsApp</dt><dd class="flex flex-wrap items-center gap-x-3 gap-y-1"><a class="font-semibold text-roti-600 underline underline-offset-4 dark:text-aksen" href="https://wa.me/6281234567890">0812-3456-7890</a><button type="button" data-salin="081234567890" data-salin-label="nomor WhatsApp" data-salin-status="status-salin-wa" class="rounded-md border border-roti-600 px-2.5 py-1 text-sm font-semibold text-roti-800 transition-colors duration-200 hover:bg-roti-600 hover:text-white focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-roti-600 dark:border-krim-200 dark:text-krim-100 dark:hover:bg-krim-200 dark:hover:text-teks motion-reduce:transition-none"><span data-salin-teks>Salin</span><span class="sr-only"> nomor WhatsApp</span></button><span id="status-salin-wa" role="status" class="text-sm text-redup dark:text-krim-200"></span></dd></div>
              <div><dt class="font-semibold">Email</dt><dd class="flex flex-wrap items-center gap-x-3 gap-y-1"><a class="font-semibold text-roti-600 underline underline-offset-4 dark:text-aksen" href="mailto:mounzeasweet@gmail.com">mounzeasweet@gmail.com</a><button type="button" data-salin="mounzeasweet@gmail.com" data-salin-label="alamat email" data-salin-status="status-salin-email" class="rounded-md border border-roti-600 px-2.5 py-1 text-sm font-semibold text-roti-800 transition-colors duration-200 hover:bg-roti-600 hover:text-white focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-roti-600 dark:border-krim-200 dark:text-krim-100 dark:hover:bg-krim-200 dark:hover:text-teks motion-reduce:transition-none"><span data-salin-teks>Salin</span><span class="sr-only"> alamat email</span></button><span id="status-salin-email" role="status" class="text-sm text-redup dark:text-krim-200"></span></dd></div>
            </dl>
            <a class="inline-block rounded-lg bg-roti-600 px-5 py-3 text-center font-semibold text-white shadow-md transition duration-200 hover:bg-roti-800 hover:shadow-lg active:scale-95 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-roti-600 dark:bg-krim-200 dark:text-teks dark:hover:bg-krim-100 dark:focus-visible:outline-aksen motion-reduce:transition-none mt-6 w-full" href="https://wa.me/6281234567890?text=Halo%20MOUNZEA%20SWEET%2C%20saya%20mau%20bertanya.">Chat via WhatsApp</a>
          </div>
        </aside>
        <div class="md:col-span-3">
          <form id="form-pesan" action="#" method="post" data-pesan-sukses="pesan-sukses">
            <fieldset class="mb-6 rounded-xl border border-krim-200 bg-white p-5 shadow-md dark:border-gelap-700 dark:bg-gelap-800">
              <legend class="px-2 text-lg font-bold text-teks dark:text-krim-100">Data Pemesan</legend>
              <label for="nama" class="block font-semibold">Nama lengkap</label>
              <input type="text" id="nama" name="nama" placeholder="Contoh: Siti Aminah" required class="mt-1 block w-full rounded-lg border border-garis bg-white px-3 py-2 text-teks transition duration-150 placeholder:text-garis focus:border-roti-600 focus:outline-2 focus:outline-roti-600 dark:border-garis-terang dark:bg-gelap-900 dark:text-krim-100 dark:placeholder:text-garis-terang dark:focus:border-aksen dark:focus:outline-aksen motion-reduce:transition-none">
              <label for="telepon" class="mt-3 block font-semibold">Nomor telepon</label>
              <input type="tel" id="telepon" name="telepon" placeholder="Contoh: 081234567890" required class="mt-1 block w-full rounded-lg border border-garis bg-white px-3 py-2 text-teks transition duration-150 placeholder:text-garis focus:border-roti-600 focus:outline-2 focus:outline-roti-600 dark:border-garis-terang dark:bg-gelap-900 dark:text-krim-100 dark:placeholder:text-garis-terang dark:focus:border-aksen dark:focus:outline-aksen motion-reduce:transition-none">
            </fieldset>
            <fieldset class="mb-6 rounded-xl border border-krim-200 bg-white p-5 shadow-md dark:border-gelap-700 dark:bg-gelap-800">
              <legend class="px-2 text-lg font-bold text-teks dark:text-krim-100">Detail Pesanan</legend>
              <label for="roti" class="block font-semibold">Pilih produk</label>
              <select id="roti" name="roti" required class="mt-1 block w-full rounded-lg border border-garis bg-white px-3 py-2 text-teks transition duration-150 placeholder:text-garis focus:border-roti-600 focus:outline-2 focus:outline-roti-600 dark:border-garis-terang dark:bg-gelap-900 dark:text-krim-100 dark:placeholder:text-garis-terang dark:focus:border-aksen dark:focus:outline-aksen motion-reduce:transition-none"><option value="">-- Pilih produk --</option><option value="Roti Tawar">Roti Tawar</option><option value="Roti Cokelat">Roti Cokelat</option><option value="Roti Keju">Roti Keju</option><option value="Croissant">Croissant</option><option value="Donat Gula">Donat Gula</option><option value="Roti Sosis Keju">Roti Sosis Keju</option><option value="Bolu Gulung Stroberi">Bolu Gulung Stroberi</option><option value="Bolu Gulung Oreo">Bolu Gulung Oreo</option><option value="Bolu Gulung Matcha">Bolu Gulung Matcha</option><option value="Kue Lapis Matcha Stroberi">Kue Lapis Matcha Stroberi</option><option value="Choux Cream Buah">Choux Cream Buah</option><option value="Roti Matcha Pilin">Roti Matcha Pilin</option><option value="Roti Pisang Cokelat">Roti Pisang Cokelat</option><option value="Choco Chip Cookies">Choco Chip Cookies</option><option value="Red Velvet Cookies">Red Velvet Cookies</option><option value="Matcha Cookies">Matcha Cookies</option><option value="Butter Cookies">Butter Cookies</option></select>
              <div class="grid gap-x-4 sm:grid-cols-2">
                <div><label for="jumlah" class="mt-3 block font-semibold">Jumlah</label><input type="number" id="jumlah" name="jumlah" min="1" max="50" value="1" required class="mt-1 block w-full rounded-lg border border-garis bg-white px-3 py-2 text-teks transition duration-150 placeholder:text-garis focus:border-roti-600 focus:outline-2 focus:outline-roti-600 dark:border-garis-terang dark:bg-gelap-900 dark:text-krim-100 dark:placeholder:text-garis-terang dark:focus:border-aksen dark:focus:outline-aksen motion-reduce:transition-none"></div>
                <div><label for="tanggal" class="mt-3 block font-semibold">Tanggal ambil</label><input type="date" id="tanggal" name="tanggal" required class="mt-1 block w-full rounded-lg border border-garis bg-white px-3 py-2 text-teks transition duration-150 placeholder:text-garis focus:border-roti-600 focus:outline-2 focus:outline-roti-600 dark:border-garis-terang dark:bg-gelap-900 dark:text-krim-100 dark:placeholder:text-garis-terang dark:focus:border-aksen dark:focus:outline-aksen motion-reduce:transition-none"></div>
              </div>
              <label for="catatan" class="mt-3 block font-semibold">Catatan (opsional)</label>
              <textarea id="catatan" name="catatan" rows="3" maxlength="200" data-hitung="hitung-catatan" aria-describedby="hitung-catatan" placeholder="Contoh: tanpa kacang" class="mt-1 block w-full rounded-lg border border-garis bg-white px-3 py-2 text-teks transition duration-150 placeholder:text-garis focus:border-roti-600 focus:outline-2 focus:outline-roti-600 dark:border-garis-terang dark:bg-gelap-900 dark:text-krim-100 dark:placeholder:text-garis-terang dark:focus:border-aksen dark:focus:outline-aksen motion-reduce:transition-none"></textarea>
              <p id="hitung-catatan" class="mt-1 text-right text-sm text-redup dark:text-krim-200">0 / 200 karakter</p>
            </fieldset>
            <button class="inline-block rounded-lg bg-roti-600 px-5 py-3 text-center font-semibold text-white shadow-md transition duration-200 hover:bg-roti-800 hover:shadow-lg active:scale-95 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-roti-600 dark:bg-krim-200 dark:text-teks dark:hover:bg-krim-100 dark:focus-visible:outline-aksen motion-reduce:transition-none w-full sm:w-auto" type="submit">Kirim Pesanan</button>
          </form>
          <div id="pesan-sukses" role="status" tabindex="-1" class="mt-6 hidden rounded-xl border border-roti-600 bg-krim-100 p-5 text-teks dark:border-aksen dark:bg-gelap-800 dark:text-krim-100">
            <p class="font-bold">Pesanan tercatat. Terima kasih!</p>
            <p id="pesan-ringkas" class="mt-1"></p>
            <p class="mt-2 text-sm text-redup dark:text-krim-200">Catatan: ini masih simulasi di sisi tampilan. Data belum dikirim ke server, karena backend baru dibuat di minggu-minggu berikutnya.</p>
          </div>
        </div>
      </div>
      <section class="mt-16" aria-labelledby="judul-faq">
        <h2 id="judul-faq" class="text-2xl font-bold text-teks dark:text-krim-100">Pertanyaan yang Sering Diajukan</h2>
        <p class="mt-1 text-redup dark:text-krim-200">Klik pertanyaan untuk melihat jawabannya.</p>
        <div data-accordion class="mt-6 divide-y divide-krim-200 rounded-xl border border-krim-200 bg-white shadow-md dark:divide-gelap-700 dark:border-gelap-700 dark:bg-gelap-800">
          <div>
            <h3><button type="button" id="faq-1-tombol" data-accordion-tombol aria-expanded="false" aria-controls="faq-1" class="flex w-full items-center justify-between gap-4 px-5 py-4 text-left font-semibold transition-colors duration-200 hover:bg-krim-100 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-roti-600 dark:hover:bg-gelap-700 dark:focus-visible:outline-aksen motion-reduce:transition-none">Bagaimana cara memesan?<svg data-ikon class="h-5 w-5 shrink-0 transition-transform duration-200 motion-reduce:transition-none" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 8l5 5 5-5"/></svg></button></h3>
            <div id="faq-1" role="region" aria-labelledby="faq-1-tombol" class="hidden px-5 pb-4 text-redup dark:text-krim-200"><p>Isi formulir di halaman ini, atau chat kami lewat WhatsApp. Sebutkan produk, jumlah, dan tanggal ambil.</p></div>
          </div>
          <div>
            <h3><button type="button" id="faq-2-tombol" data-accordion-tombol aria-expanded="false" aria-controls="faq-2" class="flex w-full items-center justify-between gap-4 px-5 py-4 text-left font-semibold transition-colors duration-200 hover:bg-krim-100 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-roti-600 dark:hover:bg-gelap-700 dark:focus-visible:outline-aksen motion-reduce:transition-none">Apakah bisa memesan untuk acara?<svg data-ikon class="h-5 w-5 shrink-0 transition-transform duration-200 motion-reduce:transition-none" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 8l5 5 5-5"/></svg></button></h3>
            <div id="faq-2" role="region" aria-labelledby="faq-2-tombol" class="hidden px-5 pb-4 text-redup dark:text-krim-200"><p>Bisa. Pesan sehari sebelumnya supaya sempat kami siapkan, dan tulis kebutuhan khususmu di kolom catatan.</p></div>
          </div>
          <div>
            <h3><button type="button" id="faq-3-tombol" data-accordion-tombol aria-expanded="false" aria-controls="faq-3" class="flex w-full items-center justify-between gap-4 px-5 py-4 text-left font-semibold transition-colors duration-200 hover:bg-krim-100 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-roti-600 dark:hover:bg-gelap-700 dark:focus-visible:outline-aksen motion-reduce:transition-none">Jam berapa toko buka?<svg data-ikon class="h-5 w-5 shrink-0 transition-transform duration-200 motion-reduce:transition-none" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 8l5 5 5-5"/></svg></button></h3>
            <div id="faq-3" role="region" aria-labelledby="faq-3-tombol" class="hidden px-5 pb-4 text-redup dark:text-krim-200"><p>Setiap hari pukul 08.00-20.00 di Jl. Gatot Subroto, Ketapang, Kalimantan Barat.</p></div>
          </div>
          <div>
            <h3><button type="button" id="faq-4-tombol" data-accordion-tombol aria-expanded="false" aria-controls="faq-4" class="flex w-full items-center justify-between gap-4 px-5 py-4 text-left font-semibold transition-colors duration-200 hover:bg-krim-100 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-roti-600 dark:hover:bg-gelap-700 dark:focus-visible:outline-aksen motion-reduce:transition-none">Apakah rotinya dipanggang segar setiap hari?<svg data-ikon class="h-5 w-5 shrink-0 transition-transform duration-200 motion-reduce:transition-none" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 8l5 5 5-5"/></svg></button></h3>
            <div id="faq-4" role="region" aria-labelledby="faq-4-tombol" class="hidden px-5 pb-4 text-redup dark:text-krim-200"><p>Ya. Semua adonan dipanggang pada hari yang sama, dan kami tidak menyimpan roti kemarin untuk dijual.</p></div>
          </div>
          <div>
            <h3><button type="button" id="faq-5-tombol" data-accordion-tombol aria-expanded="false" aria-controls="faq-5" class="flex w-full items-center justify-between gap-4 px-5 py-4 text-left font-semibold transition-colors duration-200 hover:bg-krim-100 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-roti-600 dark:hover:bg-gelap-700 dark:focus-visible:outline-aksen motion-reduce:transition-none">Bagaimana jika produk yang kucari tidak ada di katalog?<svg data-ikon class="h-5 w-5 shrink-0 transition-transform duration-200 motion-reduce:transition-none" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 8l5 5 5-5"/></svg></button></h3>
            <div id="faq-5" role="region" aria-labelledby="faq-5-tombol" class="hidden px-5 pb-4 text-redup dark:text-krim-200"><p>Hubungi kami lewat WhatsApp. Kami siap membantu pesanan khusus dan menjawab pertanyaan seputar produk.</p></div>
          </div>
        </div>
      </section>
    </div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
