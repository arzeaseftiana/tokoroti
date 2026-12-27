<?php
// Halaman Admin: Edit Produk
$judul_halaman = 'Edit Produk';
$halaman_aktif = 'produk.php';
require_once __DIR__ . '/../includes/admin-header.php';
?>

        <nav aria-label="Breadcrumb" class="text-sm text-redup dark:text-krim-200"><ol class="flex flex-wrap gap-2"><li><a class="underline-offset-2 hover:underline" href="produk.php">Produk</a></li><li aria-hidden="true">/</li><li aria-current="page" class="font-semibold">Edit Produk</li></ol></nav>
        <h1 id="judul-edit" class="mt-2 text-3xl font-bold text-teks dark:text-krim-100">Edit Produk</h1>
        <p class="mt-1 text-redup dark:text-krim-200">Ubah data produk, lalu simpan perubahan.</p>

        <div id="tidak-ditemukan" hidden class="rounded-xl border border-krim-200 bg-white shadow-md dark:border-gelap-700 dark:bg-gelap-800 mt-6 p-8 text-center">
          <h2 class="text-2xl font-bold text-teks dark:text-krim-100">Produk tidak ditemukan</h2>
          <p class="mt-2 text-redup dark:text-krim-200">Alamat produk yang kamu buka tidak cocok dengan daftar produk.</p>
          <a class="inline-block rounded-lg bg-roti-600 px-5 py-3 text-center font-semibold text-white shadow-md transition duration-200 hover:bg-roti-800 hover:shadow-lg active:scale-95 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-roti-600 dark:bg-krim-200 dark:text-teks dark:hover:bg-krim-100 dark:focus-visible:outline-aksen motion-reduce:transition-none mt-6" href="produk.php">Kembali ke Daftar Produk</a>
        </div>

        <form id="form-produk" data-mode="edit" class="mt-6 grid gap-6 lg:grid-cols-3" novalidate>
          <div class="rounded-xl border border-krim-200 bg-white shadow-md dark:border-gelap-700 dark:bg-gelap-800 space-y-4 p-5 lg:col-span-2">
            <div hidden tabindex="-1" role="alert" class="rounded-lg border border-bata bg-red-50 px-4 py-3 text-sm font-semibold text-bata dark:border-red-300 dark:bg-red-950/50 dark:text-red-200">
              Periksa kembali isian berikut:<ul id="galat-form" class="mt-1 list-inside list-disc font-normal"></ul>
            </div>
            <div>
              <label for="nama" class="block font-semibold">Nama produk</label>
              <input id="nama" name="nama" type="text" required maxlength="60" placeholder="Contoh: Roti Pisang Cokelat" class="mt-1 block w-full rounded-lg border border-garis bg-white px-4 py-2.5 text-base text-teks placeholder:text-redup focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-roti-600 dark:border-garis-terang dark:bg-gelap-900 dark:text-krim-100 dark:placeholder:text-krim-200 dark:focus-visible:outline-aksen">
            </div>
            <div class="grid gap-4 sm:grid-cols-2">
              <div>
                <label for="kategori" class="block font-semibold">Kategori</label>
                <select id="kategori" name="kategori" required class="mt-1 block w-full rounded-lg border border-garis bg-white px-4 py-2.5 text-base text-teks placeholder:text-redup focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-roti-600 dark:border-garis-terang dark:bg-gelap-900 dark:text-krim-100 dark:placeholder:text-krim-200 dark:focus-visible:outline-aksen"><option value="Roti tawar">Roti tawar</option><option value="Roti manis">Roti manis</option><option value="Roti isi">Roti isi</option><option value="Pastry">Pastry</option><option value="Kue gulung">Kue gulung</option><option value="Kue lapis">Kue lapis</option><option value="Cookies">Cookies</option></select>
              </div>
              <div>
                <label for="foto" class="block font-semibold">Nama file foto</label>
                <input id="foto" name="foto" type="text" required placeholder="Contoh: roti-pisang.jpg" pattern=".+\.(jpg|jpeg|png|webp)" title="Isi nama file berakhiran .jpg, .jpeg, .png, atau .webp" class="mt-1 block w-full rounded-lg border border-garis bg-white px-4 py-2.5 text-base text-teks placeholder:text-redup focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-roti-600 dark:border-garis-terang dark:bg-gelap-900 dark:text-krim-100 dark:placeholder:text-krim-200 dark:focus-visible:outline-aksen">
              </div>
            </div>
            <p class="-mt-2 text-sm text-redup dark:text-krim-200">Taruh fotonya di folder <code>images</code>, lalu tulis nama filenya di atas.</p>
            <div class="grid gap-4 sm:grid-cols-2">
              <div>
                <label for="harga" class="block font-semibold">Harga (Rp)</label>
                <input id="harga" name="harga" type="number" min="0" step="500" required placeholder="Contoh: 15000" class="mt-1 block w-full rounded-lg border border-garis bg-white px-4 py-2.5 text-base text-teks placeholder:text-redup focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-roti-600 dark:border-garis-terang dark:bg-gelap-900 dark:text-krim-100 dark:placeholder:text-krim-200 dark:focus-visible:outline-aksen">
              </div>
              <div>
                <label for="stok" class="block font-semibold">Stok</label>
                <input id="stok" name="stok" type="number" min="0" required placeholder="Contoh: 20" class="mt-1 block w-full rounded-lg border border-garis bg-white px-4 py-2.5 text-base text-teks placeholder:text-redup focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-roti-600 dark:border-garis-terang dark:bg-gelap-900 dark:text-krim-100 dark:placeholder:text-krim-200 dark:focus-visible:outline-aksen">
              </div>
            </div>
            <div>
              <label for="deskripsi" class="block font-semibold">Deskripsi</label>
              <textarea id="deskripsi" name="deskripsi" rows="4" required maxlength="300" placeholder="Ceritakan rasa dan bahan produk." class="mt-1 block w-full rounded-lg border border-garis bg-white px-4 py-2.5 text-base text-teks placeholder:text-redup focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-roti-600 dark:border-garis-terang dark:bg-gelap-900 dark:text-krim-100 dark:placeholder:text-krim-200 dark:focus-visible:outline-aksen"></textarea>
            </div>
            <fieldset>
              <legend class="font-semibold">Label (opsional)</legend>
              <div class="mt-2 flex flex-wrap gap-x-6 gap-y-2">
                <label class="inline-flex items-center gap-2"><input id="label-terlaris" type="checkbox" class="h-5 w-5 accent-roti-600"> Best Seller</label>
                <label class="inline-flex items-center gap-2"><input id="label-baru" type="checkbox" class="h-5 w-5 accent-roti-600"> Baru</label>
              </div>
              <p class="mt-1 text-sm text-redup dark:text-krim-200">Label Stok menipis dipasang otomatis jika stok 1 sampai 10.</p>
            </fieldset>
            <div class="flex flex-col gap-3 pt-2 sm:flex-row">
              <button type="submit" class="inline-block rounded-lg bg-roti-600 px-5 py-3 text-center font-semibold text-white shadow-md transition duration-200 hover:bg-roti-800 hover:shadow-lg active:scale-95 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-roti-600 dark:bg-krim-200 dark:text-teks dark:hover:bg-krim-100 dark:focus-visible:outline-aksen motion-reduce:transition-none">Simpan Perubahan</button>
              <a class="inline-block rounded-lg border-2 border-roti-600 px-5 py-3 text-center font-semibold text-roti-800 transition duration-200 hover:bg-roti-600 hover:text-white active:scale-95 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-roti-600 dark:border-krim-200 dark:text-krim-100 dark:hover:bg-krim-200 dark:hover:text-teks dark:focus-visible:outline-aksen motion-reduce:transition-none" href="produk.php">Batal</a>
            </div>
          </div>
          <aside class="rounded-xl border border-krim-200 bg-white shadow-md dark:border-gelap-700 dark:bg-gelap-800 h-fit p-5" aria-label="Pratinjau foto">
            <h2 class="text-lg font-bold text-teks dark:text-krim-100">Pratinjau Foto</h2>
            <img id="pratinjau" hidden alt="Pratinjau foto produk" class="mt-3 aspect-square w-full rounded-lg object-cover">
            <p class="mt-3 text-sm text-redup dark:text-krim-200">Foto muncul di sini jika nama file benar dan ada di folder images.</p>
          </aside>
        </form>
<?php require_once __DIR__ . '/../includes/admin-footer.php'; ?>
