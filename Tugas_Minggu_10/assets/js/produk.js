// Data produk dan pengisi halaman detail-produk.html
// Halaman ini dibuka dengan alamat seperti detail-produk.html?id=croissant
(function () {
  var PRODUK = []; // diisi dari assets/data/produk.json lewat MZ.muatProduk()
  var NOMOR_WA = '6281234567890';
  var MZ = window.MZ;       // fungsi bersama dari main.js (dimuat lebih dulu)
  var rupiah = MZ.rupiah;
  var esc = MZ.esc;
  var badgeHtml = MZ.badgeHtml;

  var wadah = document.getElementById('detail');
  if (!wadah) return;

  function tampil() {
  var id = new URLSearchParams(location.search).get('id');
  var p = PRODUK.filter(function (x) { return x.id === id; })[0];

  if (!p) {
    document.title = 'Produk tidak ditemukan | MOUNZEA SWEET';
    wadah.innerHTML = '<div class="rounded-xl bg-white p-8 text-center shadow-md dark:bg-gelap-800">' +
      '<h1 class="text-2xl font-bold">Produk tidak ditemukan</h1>' +
      '<p class="mt-2 text-redup dark:text-krim-200">Alamat produk yang kamu buka tidak cocok dengan daftar kami.</p>' +
      '<a class="mt-6 inline-block rounded-lg bg-roti-600 px-5 py-3 font-semibold text-white hover:bg-roti-800 dark:bg-krim-200 dark:text-teks" href="katalog.html">Kembali ke Katalog</a></div>';
    var bagian = document.getElementById('bagian-lain');
    if (bagian) bagian.hidden = true;
    var faqBagian = document.getElementById('bagian-faq');
    if (faqBagian) faqBagian.hidden = true;
    return;
  }

  document.title = p.nama + ' | MOUNZEA SWEET';
  var pesan = 'Halo MOUNZEA SWEET, saya mau pesan ' + p.nama + '.';
  var wa = 'https://wa.me/' + NOMOR_WA + '?text=' + encodeURIComponent(pesan);
  var stokTeks = p.stok <= 10 ? 'Sisa ' + p.stok + ' (hampir habis)' : 'Tersedia (' + p.stok + ')';

  // Pembuat markup tab (dipakai tiga kali supaya tidak menulis ulang)
  function tombolTab(id, teks, aktif) {
    return '<button type="button" role="tab" id="tab-' + id + '" data-tab-tombol aria-selected="' + aktif + '" aria-controls="panel-' + id + '" tabindex="' + (aktif ? 0 : -1) + '" ' +
      'class="-mb-px whitespace-nowrap border-b-2 border-transparent px-3 py-2 text-sm font-semibold text-redup sm:px-4 sm:text-base transition-colors duration-200 hover:text-roti-800 aria-selected:border-roti-600 aria-selected:text-roti-800 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-roti-600 dark:text-krim-200 dark:hover:text-aksen dark:aria-selected:border-aksen dark:aria-selected:text-aksen dark:focus-visible:outline-aksen motion-reduce:transition-none">' + teks + '</button>';
  }
  function panelTab(id, isi, aktif) {
    return '<div role="tabpanel" id="panel-' + id + '" aria-labelledby="tab-' + id + '" tabindex="0" class="pt-4 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-roti-600' + (aktif ? '' : ' hidden') + '">' + isi + '</div>';
  }

  wadah.innerHTML =
    '<nav aria-label="Breadcrumb" class="text-sm text-redup dark:text-krim-200"><ol class="flex flex-wrap gap-2">' +
      '<li><a class="underline-offset-2 hover:underline" href="index.html">Beranda</a></li><li aria-hidden="true">/</li>' +
      '<li><a class="underline-offset-2 hover:underline" href="katalog.html">Katalog</a></li><li aria-hidden="true">/</li>' +
      '<li aria-current="page" class="font-semibold">' + esc(p.nama) + '</li></ol></nav>' +
    '<div class="mt-6 grid items-start gap-8 md:grid-cols-2">' +
      '<img src="' + p.gambar + '" alt="' + esc(p.nama) + '" class="aspect-square w-full rounded-2xl object-cover shadow-lg">' +
      '<div>' +
        '<p class="text-sm text-redup dark:text-krim-200">' + p.kategori + '</p>' +
        '<h1 class="mt-1 text-3xl font-bold md:text-4xl">' + esc(p.nama) + '</h1>' +
        '<div class="mt-3 flex flex-wrap gap-1.5">' + badgeHtml(p.badge) + '</div>' +
        '<p class="mt-4 text-3xl font-bold text-roti-600 dark:text-aksen">' + rupiah(p.harga) + '</p>' +
        '<div data-tab class="mt-6">' +
          '<div role="tablist" aria-label="Informasi produk" class="flex gap-1 border-b border-krim-200 dark:border-gelap-700">' +
            tombolTab('deskripsi', 'Deskripsi', true) + tombolTab('spesifikasi', 'Spesifikasi', false) + tombolTab('pesan', 'Cara Memesan', false) +
          '</div>' +
          panelTab('deskripsi', '<p>' + esc(p.deskripsi) + '</p>', true) +
          panelTab('spesifikasi',
            '<dl class="divide-y divide-krim-200 rounded-xl border border-krim-200 bg-white text-sm shadow-md dark:divide-gelap-700 dark:border-gelap-700 dark:bg-gelap-800">' +
              '<div class="flex justify-between px-4 py-3"><dt class="text-redup dark:text-krim-200">Kategori</dt><dd class="font-semibold">' + esc(p.kategori) + '</dd></div>' +
              '<div class="flex justify-between px-4 py-3"><dt class="text-redup dark:text-krim-200">Stok</dt><dd class="font-semibold">' + stokTeks + '</dd></div>' +
              '<div class="flex justify-between px-4 py-3"><dt class="text-redup dark:text-krim-200">Pemesanan</dt><dd class="font-semibold">Pesan H-1 untuk jumlah banyak</dd></div>' +
            '</dl>', false) +
          panelTab('pesan',
            '<p>Klik tombol <strong>Pesan via WhatsApp</strong> di bawah, atau isi formulir di halaman <a class="font-semibold text-roti-600 underline underline-offset-4 dark:text-aksen" href="kontak.html">Kontak</a>. Sebutkan jumlah dan tanggal ambil. Untuk jumlah banyak, pesan sehari sebelumnya (H-1).</p>', false) +
        '</div>' +
        '<div class="mt-6 flex flex-col gap-3 sm:flex-row">' +
          '<a class="inline-block rounded-lg bg-roti-600 px-5 py-3 text-center font-semibold text-white shadow-md transition duration-200 hover:bg-roti-800 hover:shadow-lg active:scale-95 dark:bg-krim-200 dark:text-teks dark:hover:bg-krim-100" href="' + wa + '">Pesan via WhatsApp</a>' +
          '<a class="inline-block rounded-lg border-2 border-roti-600 px-5 py-3 text-center font-semibold text-roti-800 transition duration-200 hover:bg-roti-600 hover:text-white active:scale-95 dark:border-krim-200 dark:text-krim-100 dark:hover:bg-krim-200 dark:hover:text-teks" href="katalog.html">Kembali ke Katalog</a>' +
        '</div>' +
      '</div>' +
    '</div>';

  // Komponen yang baru dibuat lewat innerHTML (tab) perlu diaktifkan oleh main.js
  MZ.pasang(wadah);

  // Produk lain (3 produk selain yang sedang dibuka)
  var lain = document.getElementById('produk-lain');
  if (lain) {
    var daftar = PRODUK.filter(function (x) { return x.id !== p.id; }).slice(0, 3);
    lain.innerHTML = daftar.map(function (x) {
      return '<a class="group overflow-hidden rounded-xl border border-krim-200 bg-white shadow-md transition duration-200 hover:-translate-y-1 hover:shadow-lg dark:border-gelap-700 dark:bg-gelap-800" href="detail-produk.html?id=' + x.id + '">' +
        '<img src="' + x.gambar + '" alt="' + x.nama + '" loading="lazy" class="aspect-[4/3] w-full object-cover">' +
        '<span class="block p-4"><span class="block font-semibold">' + x.nama + '</span>' +
        '<span class="block font-bold text-roti-600 dark:text-aksen">' + rupiah(x.harga) + '</span></span></a>';
    }).join('');
  }
  }

  MZ.muatProduk().then(function (data) {
    PRODUK = data;
    tampil();
  }).catch(function () {
    wadah.innerHTML = '<div role="alert" class="rounded-xl border-2 border-bata bg-white p-8 text-center shadow-md dark:bg-gelap-800">' +
      '<h1 class="text-2xl font-bold">Produk gagal dimuat</h1>' +
      '<p class="mt-2 text-redup dark:text-krim-200">Buka website lewat server (misalnya Laragon), bukan langsung dari file, lalu muat ulang halaman.</p>' +
      '<a class="mt-6 inline-block rounded-lg bg-roti-600 px-5 py-3 font-semibold text-white hover:bg-roti-800 dark:bg-krim-200 dark:text-teks" href="katalog.html">Kembali ke Katalog</a></div>';
  });
})();
