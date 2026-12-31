<?php
require_once __DIR__ . '/includes/proteksi.php';   // harus paling atas: cek login sebelum apa pun
// Halaman Admin: Dashboard
$judul_halaman = 'Dashboard';
$halaman_aktif = 'dashboard.php';
require_once __DIR__ . '/../includes/data-produk.php';   // menyediakan $pdo dan $produk dari database
require_once __DIR__ . '/../includes/admin-header.php';

// Hitung jumlah produk per status stok memakai tentukanStatusStok()
$hitung = ['tersedia' => 0, 'menipis' => 0, 'habis' => 0];
$perlu_perhatian = [];
foreach ($produk as $p) {
    $status = tentukanStatusStok($p['stok']);
    $hitung[$status]++;
    if ($status !== 'tersedia') {
        $perlu_perhatian[] = $p + ['status' => $status];
    }
}
// Stok paling sedikit di atas
usort($perlu_perhatian, function ($a, $b) {
    return $a['stok'] <=> $b['stok'];
});
$pesan_sukses = pesanSukses();
?>

        <h1 class="text-3xl font-bold text-teks dark:text-krim-100">Dashboard</h1>
        <p class="mt-1 text-redup dark:text-krim-200">Ringkasan produk toko hari ini.</p>
<?php if ($pesan_sukses !== ''): ?>
        <div class="mt-6"><p id="pesan" role="status" class="mb-6 rounded-lg border border-green-700 bg-green-100 px-4 py-3 font-semibold text-green-900 dark:border-green-300 dark:bg-green-900/50 dark:text-green-100"><?= e($pesan_sukses) ?></p></div>
<?php endif; ?>

        <section aria-label="Statistik produk" class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
          <div class="rounded-xl border border-krim-200 bg-white shadow-md dark:border-gelap-700 dark:bg-gelap-800 border-t-4 border-t-roti-600 dark:border-t-krim-200 p-5">
            <p class="text-sm font-semibold text-redup dark:text-krim-200">Total Produk</p>
            <p id="stat-total" class="mt-2 text-4xl font-bold text-teks dark:text-krim-100"><?= count($produk) ?></p>
            <p class="mt-1 text-sm text-redup dark:text-krim-200">Semua produk di katalog</p>
          </div>
          <div class="rounded-xl border border-krim-200 bg-white shadow-md dark:border-gelap-700 dark:bg-gelap-800 border-t-4 border-t-green-600 p-5">
            <p class="text-sm font-semibold text-redup dark:text-krim-200">Produk Tersedia</p>
            <p id="stat-tersedia" class="mt-2 text-4xl font-bold text-teks dark:text-krim-100"><?= $hitung['tersedia'] ?></p>
            <p class="mt-1 text-sm text-redup dark:text-krim-200">Stok lebih dari 10</p>
          </div>
          <div class="rounded-xl border border-krim-200 bg-white shadow-md dark:border-gelap-700 dark:bg-gelap-800 border-t-4 border-t-aksen p-5">
            <p class="text-sm font-semibold text-redup dark:text-krim-200">Stok Menipis</p>
            <p id="stat-menipis" class="mt-2 text-4xl font-bold text-teks dark:text-krim-100"><?= $hitung['menipis'] ?></p>
            <p class="mt-1 text-sm text-redup dark:text-krim-200">Stok 1 sampai 10</p>
          </div>
          <div class="rounded-xl border border-krim-200 bg-white shadow-md dark:border-gelap-700 dark:bg-gelap-800 border-t-4 border-t-bata p-5">
            <p class="text-sm font-semibold text-redup dark:text-krim-200">Produk Habis</p>
            <p id="stat-habis" class="mt-2 text-4xl font-bold text-teks dark:text-krim-100"><?= $hitung['habis'] ?></p>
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
                <tbody id="isi-perhatian">
<?php if (count($perlu_perhatian) === 0): ?>
                  <tr><td colspan="4" class="px-4 py-6 text-center text-redup dark:text-krim-200">Semua produk stoknya aman.</td></tr>
<?php endif; ?>
<?php foreach ($perlu_perhatian as $p): ?>
                  <tr class="border-t border-krim-200 dark:border-gelap-700">
                    <td class="px-4 py-3 font-semibold"><?= e($p['nama']) ?></td>
                    <td class="px-4 py-3"><?= (int) $p['stok'] ?></td>
                    <td class="px-4 py-3"><?= badgeStatus($p['status']) ?></td>
                    <td class="px-4 py-3"><a class="inline-block rounded-lg bg-roti-600 px-3 py-1.5 text-sm font-semibold text-white hover:bg-roti-800 dark:bg-krim-200 dark:text-teks dark:hover:bg-krim-100" href="edit-produk.php?id=<?= (int) $p['id'] ?>">Edit<span class="sr-only"> <?= e($p['nama']) ?></span></a></td>
                  </tr>
<?php endforeach; ?>
                </tbody>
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

        <p class="mt-8 text-sm text-redup dark:text-krim-200">Data produk disimpan di database MySQL <code>mounzea_sweet</code>. Kelola lewat menu <a class="font-semibold text-roti-600 underline underline-offset-4 dark:text-aksen" href="produk.php">Produk</a>.</p>
<?php require_once __DIR__ . '/../includes/admin-footer.php'; ?>
