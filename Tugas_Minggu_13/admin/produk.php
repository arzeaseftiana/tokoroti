<?php
// Halaman Admin: Produk
$judul_halaman = 'Produk';
$halaman_aktif = 'produk.php';
require_once __DIR__ . '/../includes/admin-header.php';
?>

        <div class="flex flex-wrap items-end justify-between gap-4">
          <div>
            <h1 class="text-3xl font-bold text-teks dark:text-krim-100">Produk</h1>
            <p class="mt-1 text-redup dark:text-krim-200">Kelola daftar produk: lihat, ubah, dan hapus.</p>
          </div>
          <a class="inline-block rounded-lg bg-roti-600 px-5 py-3 text-center font-semibold text-white shadow-md transition duration-200 hover:bg-roti-800 hover:shadow-lg active:scale-95 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-roti-600 dark:bg-krim-200 dark:text-teks dark:hover:bg-krim-100 dark:focus-visible:outline-aksen motion-reduce:transition-none" href="tambah-produk.php">Tambah Produk</a>
        </div>
        <div class="mt-6"><p id="pesan" role="status" hidden class="mb-6 rounded-lg border border-green-700 bg-green-100 px-4 py-3 font-semibold text-green-900 dark:border-green-300 dark:bg-green-900/50 dark:text-green-100"></p></div>

        <div class="rounded-xl border border-krim-200 bg-white shadow-md dark:border-gelap-700 dark:bg-gelap-800">
          <div class="flex flex-col gap-3 p-4 sm:flex-row sm:items-end">
            <div class="flex-1">
              <label for="cari" class="block text-sm font-semibold">Cari produk</label>
              <input id="cari" type="search" placeholder="Nama atau kategori" class="mt-1 block w-full rounded-lg border border-garis bg-white px-4 py-2.5 text-base text-teks placeholder:text-redup focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-roti-600 dark:border-garis-terang dark:bg-gelap-900 dark:text-krim-100 dark:placeholder:text-krim-200 dark:focus-visible:outline-aksen">
            </div>
            <div class="sm:w-56">
              <label for="saring" class="block text-sm font-semibold">Status</label>
              <select id="saring" class="mt-1 block w-full rounded-lg border border-garis bg-white px-4 py-2.5 text-base text-teks placeholder:text-redup focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-roti-600 dark:border-garis-terang dark:bg-gelap-900 dark:text-krim-100 dark:placeholder:text-krim-200 dark:focus-visible:outline-aksen"><option value="">Semua status</option><option value="tersedia">Tersedia</option><option value="menipis">Stok menipis</option><option value="habis">Habis</option></select>
            </div>
          </div>
          <div class="relative overflow-x-auto" role="region" aria-label="Tabel produk" tabindex="0">
            <table class="w-full min-w-[46rem] text-sm">
              <thead class="bg-krim-100 dark:bg-gelap-700"><tr><th scope="col" class="px-4 py-3 text-left text-sm font-semibold">No</th><th scope="col" class="px-4 py-3 text-left text-sm font-semibold">Foto</th><th scope="col" class="px-4 py-3 text-left text-sm font-semibold">Produk</th><th scope="col" class="px-4 py-3 text-left text-sm font-semibold">Harga</th><th scope="col" class="px-4 py-3 text-left text-sm font-semibold">Stok</th><th scope="col" class="px-4 py-3 text-left text-sm font-semibold">Status</th><th scope="col" class="px-4 py-3 text-left text-sm font-semibold">Aksi</th></tr></thead>
              <tbody id="isi-produk"></tbody>
            </table>
          </div>
          <p id="info-jumlah" class="border-t border-krim-200 px-4 py-3 text-sm text-redup dark:text-krim-200 dark:border-gelap-700" aria-live="polite"></p>
        </div>
        <!-- Modal konfirmasi: tersembunyi sampai dibuka oleh main.js (MZ.bukaModal) -->
        <div id="modal-hapus" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/60 p-4">
          <div role="dialog" aria-modal="true" aria-labelledby="modal-hapus-judul" aria-describedby="modal-hapus-pesan" class="w-full max-w-md rounded-xl border border-krim-200 bg-white p-6 shadow-xl dark:border-gelap-700 dark:bg-gelap-800">
            <h2 id="modal-hapus-judul" class="text-xl font-bold text-teks dark:text-krim-100">Hapus produk ini?</h2>
            <p id="modal-hapus-pesan" class="mt-2 text-redup dark:text-krim-200">Produk <strong id="modal-nama" class="font-semibold"></strong> akan dihapus dari daftar. Tindakan ini tidak bisa dibatalkan.</p>
            <div class="mt-6 flex flex-wrap justify-end gap-3">
              <button type="button" data-modal-tutup class="rounded-lg border-2 border-garis px-4 py-2 font-semibold transition-colors duration-200 hover:bg-krim-100 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-roti-600 dark:border-garis-terang dark:hover:bg-gelap-700 dark:focus-visible:outline-aksen motion-reduce:transition-none">Batal</button>
              <button type="button" id="modal-hapus-ya" class="rounded-lg bg-bata px-4 py-2 font-semibold text-white transition-colors duration-200 hover:bg-red-800 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-bata dark:bg-red-300 dark:text-gelap-900 dark:hover:bg-red-200 dark:focus-visible:outline-red-300 motion-reduce:transition-none">Ya, hapus</button>
            </div>
          </div>
        </div>
<?php require_once __DIR__ . '/../includes/admin-footer.php'; ?>
