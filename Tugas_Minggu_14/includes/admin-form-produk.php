<?php
/*
 * admin-form-produk.php (Minggu 14)
 * Form Tambah dan Edit Produk dipakai bersama supaya markup tidak ditulis dua kali.
 * Variabel yang harus ada sebelum require:
 *   $aksi  : alamat tujuan form (tambah-produk.php atau edit-produk.php?id=N)
 *   $mode  : 'tambah' atau 'edit'
 *   $nilai : isi kolom (nama, kategori, foto, harga, stok, deskripsi, badge)
 *   $error : array pesan galat validasi (boleh kosong)
 */
?>
        <form id="form-produk" method="post" action="<?= e($aksi) ?>" data-mode="<?= e($mode) ?>" class="mt-6 grid gap-6 lg:grid-cols-3" novalidate>
          <div class="rounded-xl border border-krim-200 bg-white shadow-md dark:border-gelap-700 dark:bg-gelap-800 space-y-4 p-5 lg:col-span-2">
<?php if (count($error) > 0): ?>
            <div tabindex="-1" id="kotak-galat" role="alert" class="rounded-lg border border-bata bg-red-50 px-4 py-3 text-sm font-semibold text-bata dark:border-red-300 dark:bg-red-950/50 dark:text-red-200">
              Periksa kembali isian berikut:<ul id="galat-form" class="mt-1 list-inside list-disc font-normal">
<?php foreach ($error as $pesan_galat): ?>
                <li><?= e($pesan_galat) ?></li>
<?php endforeach; ?>
              </ul>
            </div>
<?php endif; ?>
            <div>
              <label for="nama" class="block font-semibold">Nama produk</label>
              <input id="nama" name="nama" type="text" value="<?= e($nilai['nama']) ?>" required maxlength="60" placeholder="Contoh: Roti Pisang Cokelat" class="mt-1 block w-full rounded-lg border border-garis bg-white px-4 py-2.5 text-base text-teks placeholder:text-redup focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-roti-600 dark:border-garis-terang dark:bg-gelap-900 dark:text-krim-100 dark:placeholder:text-krim-200 dark:focus-visible:outline-aksen">
            </div>
            <div class="grid gap-4 sm:grid-cols-2">
              <div>
                <label for="kategori" class="block font-semibold">Kategori</label>
                <select id="kategori" name="kategori" required class="mt-1 block w-full rounded-lg border border-garis bg-white px-4 py-2.5 text-base text-teks placeholder:text-redup focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-roti-600 dark:border-garis-terang dark:bg-gelap-900 dark:text-krim-100 dark:placeholder:text-krim-200 dark:focus-visible:outline-aksen"><option value="Roti tawar"<?= $nilai['kategori'] === 'Roti tawar' ? ' selected' : '' ?>>Roti tawar</option><option value="Roti manis"<?= $nilai['kategori'] === 'Roti manis' ? ' selected' : '' ?>>Roti manis</option><option value="Roti isi"<?= $nilai['kategori'] === 'Roti isi' ? ' selected' : '' ?>>Roti isi</option><option value="Pastry"<?= $nilai['kategori'] === 'Pastry' ? ' selected' : '' ?>>Pastry</option><option value="Kue gulung"<?= $nilai['kategori'] === 'Kue gulung' ? ' selected' : '' ?>>Kue gulung</option><option value="Kue lapis"<?= $nilai['kategori'] === 'Kue lapis' ? ' selected' : '' ?>>Kue lapis</option><option value="Cookies"<?= $nilai['kategori'] === 'Cookies' ? ' selected' : '' ?>>Cookies</option></select>
              </div>
              <div>
                <label for="foto" class="block font-semibold">Nama file foto</label>
                <input id="foto" name="foto" type="text" value="<?= e($nilai['foto']) ?>" required placeholder="Contoh: roti-pisang.jpg" pattern=".+\.(jpg|jpeg|png|webp)" title="Isi nama file berakhiran .jpg, .jpeg, .png, atau .webp" class="mt-1 block w-full rounded-lg border border-garis bg-white px-4 py-2.5 text-base text-teks placeholder:text-redup focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-roti-600 dark:border-garis-terang dark:bg-gelap-900 dark:text-krim-100 dark:placeholder:text-krim-200 dark:focus-visible:outline-aksen">
              </div>
            </div>
            <p class="-mt-2 text-sm text-redup dark:text-krim-200">Taruh fotonya di folder <code>images</code> lebih dulu, lalu tulis nama filenya di atas.</p>
            <div class="grid gap-4 sm:grid-cols-2">
              <div>
                <label for="harga" class="block font-semibold">Harga (Rp)</label>
                <input id="harga" name="harga" type="number" value="<?= e($nilai['harga']) ?>" min="0" step="500" required placeholder="Contoh: 15000" class="mt-1 block w-full rounded-lg border border-garis bg-white px-4 py-2.5 text-base text-teks placeholder:text-redup focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-roti-600 dark:border-garis-terang dark:bg-gelap-900 dark:text-krim-100 dark:placeholder:text-krim-200 dark:focus-visible:outline-aksen">
              </div>
              <div>
                <label for="stok" class="block font-semibold">Stok</label>
                <input id="stok" name="stok" type="number" value="<?= e($nilai['stok']) ?>" min="0" required placeholder="Contoh: 20" class="mt-1 block w-full rounded-lg border border-garis bg-white px-4 py-2.5 text-base text-teks placeholder:text-redup focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-roti-600 dark:border-garis-terang dark:bg-gelap-900 dark:text-krim-100 dark:placeholder:text-krim-200 dark:focus-visible:outline-aksen">
              </div>
            </div>
            <div>
              <label for="deskripsi" class="block font-semibold">Deskripsi</label>
              <textarea id="deskripsi" name="deskripsi" rows="4" required maxlength="300" placeholder="Ceritakan rasa dan bahan produk." class="mt-1 block w-full rounded-lg border border-garis bg-white px-4 py-2.5 text-base text-teks placeholder:text-redup focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-roti-600 dark:border-garis-terang dark:bg-gelap-900 dark:text-krim-100 dark:placeholder:text-krim-200 dark:focus-visible:outline-aksen"><?= e($nilai['deskripsi']) ?></textarea>
            </div>
            <div>
              <label for="badge" class="block font-semibold">Label (opsional)</label>
              <select id="badge" name="badge" class="mt-1 block w-full rounded-lg border border-garis bg-white px-4 py-2.5 text-base text-teks focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-roti-600 dark:border-garis-terang dark:bg-gelap-900 dark:text-krim-100 dark:focus-visible:outline-aksen sm:w-64">
                <option value=""<?= $nilai['badge'] === '' ? ' selected' : '' ?>>Tanpa label</option>
                <option value="terlaris"<?= $nilai['badge'] === 'terlaris' ? ' selected' : '' ?>>Best Seller</option>
                <option value="baru"<?= $nilai['badge'] === 'baru' ? ' selected' : '' ?>>Baru</option>
              </select>
              <p class="mt-1 text-sm text-redup dark:text-krim-200">Label Stok menipis dipasang otomatis jika stok 10 atau kurang.</p>
            </div>
            <div class="flex flex-col gap-3 pt-2 sm:flex-row">
              <button type="submit" class="inline-block rounded-lg bg-roti-600 px-5 py-3 text-center font-semibold text-white shadow-md transition duration-200 hover:bg-roti-800 hover:shadow-lg active:scale-95 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-roti-600 dark:bg-krim-200 dark:text-teks dark:hover:bg-krim-100 dark:focus-visible:outline-aksen motion-reduce:transition-none">Simpan Produk</button>
              <a class="inline-block rounded-lg border-2 border-roti-600 px-5 py-3 text-center font-semibold text-roti-800 transition duration-200 hover:bg-roti-600 hover:text-white active:scale-95 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-roti-600 dark:border-krim-200 dark:text-krim-100 dark:hover:bg-krim-200 dark:hover:text-teks dark:focus-visible:outline-aksen motion-reduce:transition-none" href="produk.php">Batal</a>
            </div>
          </div>
          <aside class="rounded-xl border border-krim-200 bg-white shadow-md dark:border-gelap-700 dark:bg-gelap-800 h-fit p-5" aria-label="Pratinjau foto">
            <h2 class="text-lg font-bold text-teks dark:text-krim-100">Pratinjau Foto</h2>
            <img id="pratinjau" hidden alt="Pratinjau foto produk" class="mt-3 aspect-square w-full rounded-lg object-cover">
            <p class="mt-3 text-sm text-redup dark:text-krim-200">Foto muncul di sini jika nama file benar dan ada di folder images.</p>
          </aside>
        </form>
