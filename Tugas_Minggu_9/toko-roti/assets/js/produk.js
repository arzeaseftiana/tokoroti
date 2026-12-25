// Data produk dan pengisi halaman detail-produk.html
// Halaman ini dibuka dengan alamat seperti detail-produk.html?id=croissant
(function () {
  var PRODUK = [
  {
    "id": "roti-tawar",
    "nama": "Roti Tawar",
    "kategori": "Roti tawar",
    "harga": 15000,
    "stok": 24,
    "gambar": "images/roti-tawar.jpg",
    "deskripsi": "Roti lembut berlapis dengan taburan gurih di atasnya. Enak dimakan hangat atau dijadikan sandwich.",
    "badge": [
      "baru"
    ]
  },
  {
    "id": "roti-cokelat",
    "nama": "Roti Cokelat",
    "kategori": "Roti manis",
    "harga": 8000,
    "stok": 40,
    "gambar": "images/roti-cokelat.jpg",
    "deskripsi": "Roti pilin yang empuk dengan lapisan cokelat manis di atasnya.",
    "badge": [
      "terlaris"
    ]
  },
  {
    "id": "roti-keju",
    "nama": "Roti Keju",
    "kategori": "Roti manis",
    "harga": 9000,
    "stok": 30,
    "gambar": "images/roti-keju.jpg",
    "deskripsi": "Roti lembut dengan krim keju yang gurih dan sedikit asin.",
    "badge": [
      "baru"
    ]
  },
  {
    "id": "croissant",
    "nama": "Croissant",
    "kategori": "Pastry",
    "harga": 12000,
    "stok": 18,
    "gambar": "images/croissant.jpg",
    "deskripsi": "Croissant berlapis renyah di luar dan harum mentega di dalam, dengan siraman cokelat dan irisan almond.",
    "badge": [
      "terlaris"
    ]
  },
  {
    "id": "donat-gula",
    "nama": "Donat Gula",
    "kategori": "Roti manis",
    "harga": 6000,
    "stok": 50,
    "gambar": "images/donat-gula.jpg",
    "deskripsi": "Donat empuk dengan taburan gula halus. Cocok untuk camilan sore.",
    "badge": [
      "terlaris"
    ]
  },
  {
    "id": "roti-sosis-keju",
    "nama": "Roti Sosis Keju",
    "kategori": "Roti isi",
    "harga": 11000,
    "stok": 6,
    "gambar": "images/roti-sosis-keju.jpg",
    "deskripsi": "Roti isi sosis dengan keju leleh dan taburan bumbu di atasnya.",
    "badge": [
      "stok"
    ]
  },
  {
    "id": "bolu-gulung-stroberi",
    "nama": "Bolu Gulung Stroberi",
    "kategori": "Kue gulung",
    "harga": 35000,
    "stok": 8,
    "gambar": "images/bolu-stroberi.jpg",
    "deskripsi": "Bolu gulung lembut dengan krim dan hiasan stroberi segar.",
    "badge": [
      "stok"
    ]
  },
  {
    "id": "bolu-gulung-oreo",
    "nama": "Bolu Gulung Oreo",
    "kategori": "Kue gulung",
    "harga": 32000,
    "stok": 8,
    "gambar": "images/bolu-oreo.jpg",
    "deskripsi": "Bolu gulung cokelat dengan krim dan remahan biskuit Oreo.",
    "badge": [
      "stok"
    ]
  },
  {
    "id": "bolu-gulung-matcha",
    "nama": "Bolu Gulung Matcha",
    "kategori": "Kue gulung",
    "harga": 35000,
    "stok": 8,
    "gambar": "images/bolu-matcha.jpg",
    "deskripsi": "Bolu gulung matcha dengan krim putih dan stroberi di atasnya.",
    "badge": [
      "baru",
      "stok"
    ]
  },
  {
    "id": "kue-lapis-matcha-stroberi",
    "nama": "Kue Lapis Matcha Stroberi",
    "kategori": "Kue lapis",
    "harga": 38000,
    "stok": 10,
    "gambar": "images/kue-lapis-matcha.jpg",
    "deskripsi": "Kue lapis matcha dengan krim dan potongan stroberi, ditaburi irisan almond.",
    "badge": [
      "baru",
      "stok"
    ]
  },
  {
    "id": "choux-cream-buah",
    "nama": "Choux Cream Buah",
    "kategori": "Pastry",
    "harga": 25000,
    "stok": 12,
    "gambar": "images/choux-buah.jpg",
    "deskripsi": "Choux renyah berisi krim dan potongan buah segar.",
    "badge": [
      "baru"
    ]
  },
  {
    "id": "roti-matcha-pilin",
    "nama": "Roti Matcha Pilin",
    "kategori": "Roti manis",
    "harga": 10000,
    "stok": 25,
    "gambar": "images/roti-matcha.jpg",
    "deskripsi": "Roti manis berbentuk pilin dengan aroma matcha dan taburan wijen.",
    "badge": [
      "baru"
    ]
  },
  {
    "id": "roti-pisang-cokelat",
    "nama": "Roti Pisang Cokelat",
    "kategori": "Roti manis",
    "harga": 10000,
    "stok": 8,
    "gambar": "images/roti-pisang-cokelat.jpg",
    "deskripsi": "Roti Pisang Cokelat lembut dengan isian pisang matang dan cokelat yang pekat. Manisnya pas, tidak bikin enek, dan enak disantap hangat maupun dingin.",
    "badge": [
      "stok"
    ]
  },
  {
    "id": "cookies-choco-chip",
    "nama": "Choco Chip Cookies",
    "kategori": "Cookies",
    "harga": 25000,
    "stok": 30,
    "gambar": "images/cookies-choco-chip.jpg",
    "deskripsi": "Cookies renyah di tepi dan lembut di tengah, penuh potongan cokelat.",
    "badge": [
      "terlaris"
    ]
  },
  {
    "id": "cookies-red-velvet",
    "nama": "Red Velvet Cookies",
    "kategori": "Cookies",
    "harga": 28000,
    "stok": 20,
    "gambar": "images/cookies-red-velvet.jpg",
    "deskripsi": "Cookies red velvet yang lembut dengan lelehan cokelat putih.",
    "badge": [
      "baru"
    ]
  },
  {
    "id": "cookies-matcha",
    "nama": "Matcha Cookies",
    "kategori": "Cookies",
    "harga": 28000,
    "stok": 20,
    "gambar": "images/cookies-matcha.jpg",
    "deskripsi": "Cookies dengan aroma matcha yang harum dan rasa manis yang pas.",
    "badge": [
      "baru"
    ]
  },
  {
    "id": "cookies-butter",
    "nama": "Butter Cookies",
    "kategori": "Cookies",
    "harga": 30000,
    "stok": 15,
    "gambar": "images/cookies-butter.jpg",
    "deskripsi": "Cookies mentega yang renyah dan harum, cocok untuk teman minum teh.",
    "badge": []
  }
];
  window.PRODUK_DATA = PRODUK; // dipakai juga oleh halaman admin
  var NOMOR_WA = '6281234567890';
  var LABEL = {
    terlaris: ['Best Seller', 'bg-aksen text-teks'],
    baru: ['Baru', 'bg-roti-600 text-white dark:bg-krim-200 dark:text-teks'],
    stok: ['Stok menipis', 'bg-bata text-white']
  };

  var MZ = window.MZ;       // fungsi bersama dari main.js (dimuat lebih dulu)
  var rupiah = MZ.rupiah;
  var esc = MZ.esc;
  function badgeHtml(list) {
    return list.map(function (b) {
      return '<span class="inline-block rounded-full px-2.5 py-1 text-xs font-bold ' + LABEL[b][1] + '">' + LABEL[b][0] + '</span>';
    }).join(' ');
  }

  var wadah = document.getElementById('detail');
  if (!wadah) return;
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
})();
