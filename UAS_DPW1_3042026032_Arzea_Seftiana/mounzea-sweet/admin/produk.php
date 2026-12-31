<?php
require_once __DIR__ . '/includes/proteksi.php';   // harus paling atas: cek login sebelum apa pun
// Halaman Admin: Produk
$judul_halaman = 'Produk';
$halaman_aktif = 'produk.php';
require_once __DIR__ . '/../includes/data-produk.php';   // menyediakan $pdo dan $produk dari database
require_once __DIR__ . '/../includes/admin-header.php';
$pesan_sukses = pesanSukses();
$pesan_galat = pesanGalat();
?>

        <div class="flex flex-wrap items-end justify-between gap-4">
          <div>
            <h1 class="text-3xl font-bold text-teks dark:text-krim-100">Produk</h1>
            <p class="mt-1 text-redup dark:text-krim-200">Kelola daftar produk: lihat, ubah, dan hapus.</p>
          </div>
          <a class="inline-block rounded-lg bg-roti-600 px-5 py-3 text-center font-semibold text-white shadow-md transition duration-200 hover:bg-roti-800 hover:shadow-lg active:scale-95 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-roti-600 dark:bg-krim-200 dark:text-teks dark:hover:bg-krim-100 dark:focus-visible:outline-aksen motion-reduce:transition-none" href="tambah-produk.php">Tambah Produk</a>
        </div>
        <div class="mt-6">
<?php if ($pesan_sukses !== ''): ?>
          <p id="pesan" role="status" class="mb-6 rounded-lg border border-green-700 bg-green-100 px-4 py-3 font-semibold text-green-900 dark:border-green-300 dark:bg-green-900/50 dark:text-green-100"><?= e($pesan_sukses) ?></p>
<?php endif; ?>
<?php if ($pesan_galat !== ''): ?>
          <p id="pesan-galat" role="alert" class="mb-6 rounded-lg border border-bata bg-red-50 px-4 py-3 font-semibold text-bata dark:border-red-300 dark:bg-red-950/50 dark:text-red-200"><?= e($pesan_galat) ?></p>
<?php endif; ?>
        </div>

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
              <tbody id="isi-produk">
<?php foreach ($produk as $no => $p): $status = tentukanStatusStok($p['stok']); ?>
                <tr class="border-t border-krim-200 dark:border-gelap-700" data-baris data-cari="<?= e(strtolower($p['nama'] . ' ' . $p['kategori'])) ?>" data-status="<?= e($status) ?>">
                  <td class="px-4 py-3"><?= $no + 1 ?></td>
                  <td class="px-4 py-3"><img src="../<?= e($p['gambar']) ?>" alt="Foto <?= e($p['nama']) ?>" class="h-12 w-12 rounded-lg object-cover"></td>
                  <td class="px-4 py-3"><span class="block font-semibold"><?= e($p['nama']) ?></span><span class="block text-sm text-redup dark:text-krim-200"><?= e($p['kategori']) ?></span></td>
                  <td class="whitespace-nowrap px-4 py-3"><?= formatRupiah($p['harga']) ?></td>
                  <td class="px-4 py-3"><?= (int) $p['stok'] ?></td>
                  <td class="px-4 py-3"><?= badgeStatus($status) ?></td>
                  <td class="px-4 py-3"><div class="flex flex-wrap gap-2">
                    <a class="rounded-lg border-2 border-roti-600 px-3 py-1.5 text-sm font-semibold text-roti-800 hover:bg-roti-600 hover:text-white dark:border-krim-200 dark:text-krim-100 dark:hover:bg-krim-200 dark:hover:text-teks" href="../detail-produk.php?id=<?= (int) $p['id'] ?>">Lihat<span class="sr-only"> <?= e($p['nama']) ?></span></a>
                    <a class="rounded-lg bg-roti-600 px-3 py-1.5 text-sm font-semibold text-white hover:bg-roti-800 dark:bg-krim-200 dark:text-teks dark:hover:bg-krim-100" href="edit-produk.php?id=<?= (int) $p['id'] ?>">Edit<span class="sr-only"> <?= e($p['nama']) ?></span></a>
                    <button type="button" data-hapus="<?= (int) $p['id'] ?>" data-nama="<?= e($p['nama']) ?>" class="rounded-lg border-2 border-bata px-3 py-1.5 text-sm font-semibold text-bata hover:bg-bata hover:text-white dark:border-red-300 dark:text-red-300 dark:hover:bg-red-300 dark:hover:text-gelap-900">Hapus<span class="sr-only"> <?= e($p['nama']) ?></span></button>
                  </div></td>
                </tr>
<?php endforeach; ?>
                <tr id="baris-kosong" hidden><td colspan="7" class="px-4 py-8 text-center text-redup dark:text-krim-200">Tidak ada produk yang cocok.</td></tr>
              </tbody>
            </table>
          </div>
          <p id="info-jumlah" data-total="<?= count($produk) ?>" class="border-t border-krim-200 px-4 py-3 text-sm text-redup dark:text-krim-200 dark:border-gelap-700" aria-live="polite">Menampilkan <?= count($produk) ?> dari <?= count($produk) ?> produk</p>
        </div>
        <!-- Modal konfirmasi: tersembunyi sampai dibuka oleh main.js (MZ.bukaModal) -->
        <div id="modal-hapus" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/60 p-4">
          <div role="dialog" aria-modal="true" aria-labelledby="modal-hapus-judul" aria-describedby="modal-hapus-pesan" class="w-full max-w-md rounded-xl border border-krim-200 bg-white p-6 shadow-xl dark:border-gelap-700 dark:bg-gelap-800">
            <h2 id="modal-hapus-judul" class="text-xl font-bold text-teks dark:text-krim-100">Hapus produk ini?</h2>
            <p id="modal-hapus-pesan" class="mt-2 text-redup dark:text-krim-200">Produk <strong id="modal-nama" class="font-semibold"></strong> akan dihapus dari daftar. Tindakan ini tidak bisa dibatalkan.</p>
            <form method="post" action="hapus-produk.php" class="mt-6 flex flex-wrap justify-end gap-3">
              <input type="hidden" name="id" id="modal-id" value="">
              <button type="button" data-modal-tutup class="rounded-lg border-2 border-garis px-4 py-2 font-semibold transition-colors duration-200 hover:bg-krim-100 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-roti-600 dark:border-garis-terang dark:hover:bg-gelap-700 dark:focus-visible:outline-aksen motion-reduce:transition-none">Batal</button>
              <button type="submit" id="modal-hapus-ya" class="rounded-lg bg-bata px-4 py-2 font-semibold text-white transition-colors duration-200 hover:bg-red-800 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-bata dark:bg-red-300 dark:text-gelap-900 dark:hover:bg-red-200 dark:focus-visible:outline-red-300 motion-reduce:transition-none">Ya, hapus</button>
            </form>
          </div>
        </div>
<?php require_once __DIR__ . '/../includes/admin-footer.php'; ?>
