<?php
// Halaman Admin: Dashboard
$judul_halaman = 'Dashboard';
$halaman_aktif = 'dashboard.php';
require_once __DIR__ . '/../includes/admin-header.php';
?>

        <h1 class="text-3xl font-bold text-teks dark:text-krim-100">Dashboard</h1>
        <p class="mt-1 text-redup dark:text-krim-200">Ringkasan produk toko hari ini.</p>
        <div class="mt-6"><p id="pesan" role="status" hidden class="mb-6 rounded-lg border border-green-700 bg-green-100 px-4 py-3 font-semibold text-green-900 dark:border-green-300 dark:bg-green-900/50 dark:text-green-100"></p></div>

        <section aria-label="Statistik produk" class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
          <div class="rounded-xl border border-krim-200 bg-white shadow-md dark:border-gelap-700 dark:bg-gelap-800 border-t-4 border-t-roti-600 dark:border-t-krim-200 p-5">
            <p class="text-sm font-semibold text-redup dark:text-krim-200">Total Produk</p>
            <p id="stat-total" class="mt-2 text-4xl font-bold text-teks dark:text-krim-100">0</p>
            <p class="mt-1 text-sm text-redup dark:text-krim-200">Semua produk di katalog</p>
          </div>
          <div class="rounded-xl border border-krim-200 bg-white shadow-md dark:border-gelap-700 dark:bg-gelap-800 border-t-4 border-t-green-600 p-5">
            <p class="text-sm font-semibold text-redup dark:text-krim-200">Produk Tersedia</p>
            <p id="stat-tersedia" class="mt-2 text-4xl font-bold text-teks dark:text-krim-100">0</p>
            <p class="mt-1 text-sm text-redup dark:text-krim-200">Stok lebih dari 10</p>
          </div>
          <div class="rounded-xl border border-krim-200 bg-white shadow-md dark:border-gelap-700 dark:bg-gelap-800 border-t-4 border-t-aksen p-5">
            <p class="text-sm font-semibold text-redup dark:text-krim-200">Stok Menipis</p>
            <p id="stat-menipis" class="mt-2 text-4xl font-bold text-teks dark:text-krim-100">0</p>
            <p class="mt-1 text-sm text-redup dark:text-krim-200">Stok 1 sampai 10</p>
          </div>
          <div class="rounded-xl border border-krim-200 bg-white shadow-md dark:border-gelap-700 dark:bg-gelap-800 border-t-4 border-t-bata p-5">
            <p class="text-sm font-semibold text-redup dark:text-krim-200">Produk Habis</p>
            <p id="stat-habis" class="mt-2 text-4xl font-bold text-teks dark:text-krim-100">0</p>
            <p class="mt-1 text-sm text-redup dark:text-krim-200">Stok 0</p>
          </div>
        </section>

        <div class="mt-8 grid gap-6 2xl:grid-cols-2">
          <section class="rounded-xl border border-krim-200 bg-white shadow-md dark:border-gelap-700 dark:bg-gelap-800 min-w-0" aria-labelledby="jdl-perhatian">
            <div class="flex items-center justify-between gap-3 px-4 pt-4">
              <h2 id="jdl-perhatian" class="text-xl font-bold text-teks dark:text-krim-100">Perlu Perhatian</h2>
              <a class="text-sm font-semibold text-roti-600 underline underline-offset-4 dark:text-aksen" href="produk.php">Semua produk</a>
            </div>
            <div class="relative overflow-x-auto mt-3" role="region" aria-labelledby="jdl-perhatian" tabindex="0">
              <table class="w-full min-w-[26rem] text-sm">
                <thead class="bg-krim-100 dark:bg-gelap-700"><tr><th scope="col" class="px-4 py-3 text-left text-sm font-semibold">Produk</th><th scope="col" class="px-4 py-3 text-left text-sm font-semibold">Stok</th><th scope="col" class="px-4 py-3 text-left text-sm font-semibold">Status</th><th scope="col" class="px-4 py-3 text-left text-sm font-semibold">Aksi</th></tr></thead>
                <tbody id="isi-perhatian"></tbody>
              </table>
            </div>
          </section>

          <section class="rounded-xl border border-krim-200 bg-white shadow-md dark:border-gelap-700 dark:bg-gelap-800 min-w-0" aria-labelledby="jdl-pesanan">
            <div class="px-4 pt-4">
              <h2 id="jdl-pesanan" class="text-xl font-bold text-teks dark:text-krim-100">Pesanan Terbaru</h2>
              <p class="text-sm text-redup dark:text-krim-200">Data contoh untuk keperluan tugas kuliah.</p>
            </div>
            <div class="relative overflow-x-auto mt-3" role="region" aria-labelledby="jdl-pesanan" tabindex="0">
              <table class="w-full min-w-[24rem] text-sm">
                <thead class="bg-krim-100 dark:bg-gelap-700"><tr><th scope="col" class="px-3 py-3 text-left text-sm font-semibold hidden xl:table-cell">No</th><th scope="col" class="px-3 py-3 text-left text-sm font-semibold">Pemesan</th><th scope="col" class="px-3 py-3 text-left text-sm font-semibold">Pesanan</th><th scope="col" class="px-3 py-3 text-left text-sm font-semibold">Total</th><th scope="col" class="px-3 py-3 text-left text-sm font-semibold">Status</th></tr></thead>
                <tbody><tr class="border-t border-krim-200 dark:border-gelap-700"><td class="hidden whitespace-nowrap px-3 py-3 font-semibold xl:table-cell">MS-1042</td><td class="px-3 py-3">Rina</td><td class="px-3 py-3">Croissant x6</td><td class="whitespace-nowrap px-3 py-3">Rp72.000</td><td class="whitespace-nowrap px-3 py-3"><span class="inline-block whitespace-nowrap rounded-full px-2.5 py-1 text-xs font-bold bg-roti-600 text-white dark:bg-krim-200 dark:text-teks">Baru</span></td></tr><tr class="border-t border-krim-200 dark:border-gelap-700"><td class="hidden whitespace-nowrap px-3 py-3 font-semibold xl:table-cell">MS-1041</td><td class="px-3 py-3">Pak Budi</td><td class="px-3 py-3">Bolu Gulung Matcha x2</td><td class="whitespace-nowrap px-3 py-3">Rp70.000</td><td class="whitespace-nowrap px-3 py-3"><span class="inline-block whitespace-nowrap rounded-full px-2.5 py-1 text-xs font-bold bg-blue-100 text-blue-900 dark:bg-blue-900/50 dark:text-blue-100">Diproses</span></td></tr><tr class="border-t border-krim-200 dark:border-gelap-700"><td class="hidden whitespace-nowrap px-3 py-3 font-semibold xl:table-cell">MS-1040</td><td class="px-3 py-3">Sinta</td><td class="px-3 py-3">Choco Chip Cookies x1</td><td class="whitespace-nowrap px-3 py-3">Rp25.000</td><td class="whitespace-nowrap px-3 py-3"><span class="inline-block whitespace-nowrap rounded-full px-2.5 py-1 text-xs font-bold bg-aksen text-teks">Siap diambil</span></td></tr><tr class="border-t border-krim-200 dark:border-gelap-700"><td class="hidden whitespace-nowrap px-3 py-3 font-semibold xl:table-cell">MS-1039</td><td class="px-3 py-3">Dewi</td><td class="px-3 py-3">Roti Cokelat x10</td><td class="whitespace-nowrap px-3 py-3">Rp80.000</td><td class="whitespace-nowrap px-3 py-3"><span class="inline-block whitespace-nowrap rounded-full px-2.5 py-1 text-xs font-bold bg-green-100 text-green-900 dark:bg-green-900/50 dark:text-green-100">Selesai</span></td></tr><tr class="border-t border-krim-200 dark:border-gelap-700"><td class="hidden whitespace-nowrap px-3 py-3 font-semibold xl:table-cell">MS-1038</td><td class="px-3 py-3">Andi</td><td class="px-3 py-3">Kue Lapis Matcha Stroberi x1</td><td class="whitespace-nowrap px-3 py-3">Rp38.000</td><td class="whitespace-nowrap px-3 py-3"><span class="inline-block whitespace-nowrap rounded-full px-2.5 py-1 text-xs font-bold bg-bata text-white">Dibatalkan</span></td></tr></tbody>
              </table>
            </div>
          </section>
        </div>

        <p class="mt-8 text-sm text-redup dark:text-krim-200">Data produk disimpan di browser ini saja. <button id="tombol-reset" type="button" class="font-semibold text-roti-600 underline underline-offset-4 dark:text-aksen">Kembalikan data contoh</button></p>
        <!-- Modal konfirmasi: tersembunyi sampai dibuka oleh main.js (MZ.bukaModal) -->
        <div id="modal-reset" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/60 p-4">
          <div role="dialog" aria-modal="true" aria-labelledby="modal-reset-judul" aria-describedby="modal-reset-pesan" class="w-full max-w-md rounded-xl border border-krim-200 bg-white p-6 shadow-xl dark:border-gelap-700 dark:bg-gelap-800">
            <h2 id="modal-reset-judul" class="text-xl font-bold text-teks dark:text-krim-100">Kembalikan data contoh?</h2>
            <p id="modal-reset-pesan" class="mt-2 text-redup dark:text-krim-200">Semua perubahan produk di browser ini akan hilang dan daftar kembali ke data awal.</p>
            <div class="mt-6 flex flex-wrap justify-end gap-3">
              <button type="button" data-modal-tutup class="rounded-lg border-2 border-garis px-4 py-2 font-semibold transition-colors duration-200 hover:bg-krim-100 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-roti-600 dark:border-garis-terang dark:hover:bg-gelap-700 dark:focus-visible:outline-aksen motion-reduce:transition-none">Batal</button>
              <button type="button" id="modal-reset-ya" class="rounded-lg bg-bata px-4 py-2 font-semibold text-white transition-colors duration-200 hover:bg-red-800 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-bata dark:bg-red-300 dark:text-gelap-900 dark:hover:bg-red-200 dark:focus-visible:outline-red-300 motion-reduce:transition-none">Ya, kembalikan</button>
            </div>
          </div>
        </div>
<?php require_once __DIR__ . '/../includes/admin-footer.php'; ?>
