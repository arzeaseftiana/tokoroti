// Skrip area admin MOUNZEA SWEET (simulasi tanpa server).
// Login hanya simulasi untuk tugas kuliah, bukan keamanan sungguhan.
// Data produk disimpan di localStorage browser, jadi hanya berlaku di komputer ini.
// Membutuhkan main.js (dimuat lebih dulu) untuk fungsi bersama di window.MZ.
// Data produk diambil dulu dari data produk (database) (lewat MZ.muatProduk), baru halaman admin dijalankan.
window.MZ.muatProduk().catch(function () { return []; }).then(function () {
  'use strict';
  var KUNCI = 'admin_produk';
  var MASUK = 'admin_masuk';
  var USER = 'admin';
  var SANDI = 'admin123';

  // ---------- data
  function ambil() {
    try {
      var s = localStorage.getItem(KUNCI);
      if (s) return JSON.parse(s);
    } catch (e) {}
    return JSON.parse(JSON.stringify(window.PRODUK_DATA || []));
  }
  function simpan(list) {
    try { localStorage.setItem(KUNCI, JSON.stringify(list)); } catch (e) {}
  }
  // rupiah() dan esc() dipakai bersama dengan halaman publik, jadi ada di main.js
  var rupiah = window.MZ.rupiah;
  var esc = window.MZ.esc;
  function statusDari(p) {
    if (p.stok <= 0) return 'habis';
    if (p.stok <= 10) return 'menipis';
    return 'tersedia';
  }
  var STATUS = {
    tersedia: ['Tersedia', 'bg-green-100 text-green-900 dark:bg-green-900/50 dark:text-green-100'],
    menipis: ['Stok menipis', 'bg-aksen text-teks'],
    habis: ['Habis', 'bg-bata text-white']
  };
  function badge(s) {
    return '<span class="inline-block whitespace-nowrap rounded-full px-2.5 py-1 text-xs font-bold ' + STATUS[s][1] + '">' + STATUS[s][0] + '</span>';
  }
  var PESAN = {
    tambah: 'Produk baru berhasil ditambahkan.',
    edit: 'Perubahan produk berhasil disimpan.',
    hapus: 'Produk berhasil dihapus.',
    reset: 'Data contoh sudah dikembalikan.'
  };
  function tampilPesan(kunci) {
    var el = document.getElementById('pesan');
    if (!el || !PESAN[kunci]) return;
    el.textContent = PESAN[kunci];
    el.hidden = false;
  }

  var halaman = document.body.getAttribute('data-halaman');
  function el(id) { return document.getElementById(id); }

  // ---------- login
  if (halaman === 'login') {
    var fl = el('form-login');
    fl.addEventListener('submit', function (e) {
      e.preventDefault();
      var u = el('username').value.trim();
      var s = el('sandi').value;
      var galat = el('galat-login');
      if (u === USER && s === SANDI) {
        try { sessionStorage.setItem(MASUK, '1'); } catch (x) {}
        location.href = 'dashboard.php';
      } else {
        galat.textContent = 'Username atau password salah. Coba lagi.';
        galat.hidden = false;
        el('sandi').value = '';
        el('sandi').focus();
      }
    });
    return;
  }

  // ---------- sidebar dan tombol keluar (semua halaman selain login)
  var tombolMenu = el('tombol-menu');
  var sidebar = el('sidebar');
  var tutup = el('tutup-menu');
  function bukaMenu(buka) {
    sidebar.classList.toggle('-translate-x-full', !buka);
    tutup.hidden = !buka;
    tombolMenu.setAttribute('aria-expanded', buka ? 'true' : 'false');
  }
  if (tombolMenu && sidebar && tutup) {
    tombolMenu.addEventListener('click', function () { bukaMenu(tombolMenu.getAttribute('aria-expanded') !== 'true'); });
    tutup.addEventListener('click', function () { bukaMenu(false); });
    document.addEventListener('keydown', function (e) { if (e.key === 'Escape') bukaMenu(false); });
  }
  var keluar = el('tombol-keluar');
  if (keluar) keluar.addEventListener('click', function () {
    try { sessionStorage.removeItem(MASUK); } catch (x) {}
    location.href = 'login.php';
  });

  var qs = new URLSearchParams(location.search);
  tampilPesan(qs.get('pesan'));

  // ---------- dashboard
  if (halaman === 'dashboard') {
    var data = ambil();
    var hitung = { tersedia: 0, menipis: 0, habis: 0 };
    data.forEach(function (p) { hitung[statusDari(p)]++; });
    el('stat-total').textContent = data.length;
    el('stat-tersedia').textContent = hitung.tersedia;
    el('stat-menipis').textContent = hitung.menipis;
    el('stat-habis').textContent = hitung.habis;

    var perlu = data.filter(function (p) { return statusDari(p) !== 'tersedia'; })
      .sort(function (a, b) { return a.stok - b.stok; });
    el('isi-perhatian').innerHTML = perlu.length ? perlu.map(function (p) {
      return '<tr class="border-t border-krim-200 dark:border-gelap-700">' +
        '<td class="px-4 py-3 font-semibold">' + esc(p.nama) + '</td>' +
        '<td class="px-4 py-3">' + p.stok + '</td>' +
        '<td class="px-4 py-3">' + badge(statusDari(p)) + '</td>' +
        '<td class="px-4 py-3"><a class="inline-block rounded-lg bg-roti-600 px-3 py-1.5 text-sm font-semibold text-white hover:bg-roti-800 dark:bg-krim-200 dark:text-teks dark:hover:bg-krim-100" href="edit-produk.php?id=' + encodeURIComponent(p.id) + '">Edit<span class="sr-only"> ' + esc(p.nama) + '</span></a></td></tr>';
    }).join('') : '<tr><td colspan="4" class="px-4 py-6 text-center text-redup dark:text-krim-200">Semua produk stoknya aman.</td></tr>';

    // Tombol "Kembalikan data contoh": buka modal (dari main.js), lalu jalankan jika dikonfirmasi
    function kembalikan() {
      try { localStorage.removeItem(KUNCI); } catch (x) {}
      location.href = 'dashboard.php?pesan=reset';
    }
    el('tombol-reset').addEventListener('click', function () {
      if (window.MZ) window.MZ.bukaModal('modal-reset');
      else if (confirm('Kembalikan semua data produk ke data contoh?')) kembalikan();
    });
    el('modal-reset-ya').addEventListener('click', kembalikan);
  }

  // ---------- daftar produk
  if (halaman === 'produk') {
    var cari = el('cari'), saring = el('saring'), isi = el('isi-produk'), info = el('info-jumlah');
    function gambar() {
      var data = ambil();
      var kata = cari.value.trim().toLowerCase();
      var st = saring.value;
      var hasil = data.filter(function (p) {
        var cocokKata = !kata || p.nama.toLowerCase().indexOf(kata) > -1 || p.kategori.toLowerCase().indexOf(kata) > -1;
        return cocokKata && (!st || statusDari(p) === st);
      });
      isi.innerHTML = hasil.length ? hasil.map(function (p, i) {
        var id = encodeURIComponent(p.id);
        return '<tr class="border-t border-krim-200 dark:border-gelap-700">' +
          '<td class="px-4 py-3">' + (i + 1) + '</td>' +
          '<td class="px-4 py-3"><img src="../' + esc(p.gambar) + '" alt="Foto ' + esc(p.nama) + '" class="h-12 w-12 rounded-lg object-cover"></td>' +
          '<td class="px-4 py-3"><span class="block font-semibold">' + esc(p.nama) + '</span><span class="block text-sm text-redup dark:text-krim-200">' + esc(p.kategori) + '</span></td>' +
          '<td class="whitespace-nowrap px-4 py-3">' + rupiah(p.harga) + '</td>' +
          '<td class="px-4 py-3">' + p.stok + '</td>' +
          '<td class="px-4 py-3">' + badge(statusDari(p)) + '</td>' +
          '<td class="px-4 py-3"><div class="flex flex-wrap gap-2">' +
            '<a class="rounded-lg border-2 border-roti-600 px-3 py-1.5 text-sm font-semibold text-roti-800 hover:bg-roti-600 hover:text-white dark:border-krim-200 dark:text-krim-100 dark:hover:bg-krim-200 dark:hover:text-teks" href="../detail-produk.php?id=' + id + '">Lihat<span class="sr-only"> ' + esc(p.nama) + '</span></a>' +
            '<a class="rounded-lg bg-roti-600 px-3 py-1.5 text-sm font-semibold text-white hover:bg-roti-800 dark:bg-krim-200 dark:text-teks dark:hover:bg-krim-100" href="edit-produk.php?id=' + id + '">Edit<span class="sr-only"> ' + esc(p.nama) + '</span></a>' +
            '<button type="button" data-hapus="' + esc(p.id) + '" class="rounded-lg border-2 border-bata px-3 py-1.5 text-sm font-semibold text-bata hover:bg-bata hover:text-white dark:border-red-300 dark:text-red-300 dark:hover:bg-red-300 dark:hover:text-gelap-900">Hapus<span class="sr-only"> ' + esc(p.nama) + '</span></button>' +
          '</div></td></tr>';
      }).join('') : '<tr><td colspan="7" class="px-4 py-8 text-center text-redup dark:text-krim-200">Tidak ada produk yang cocok.</td></tr>';
      info.textContent = 'Menampilkan ' + hasil.length + ' dari ' + data.length + ' produk';
    }
    cari.addEventListener('input', gambar);
    saring.addEventListener('change', gambar);
    // Hapus memakai modal konfirmasi (markup di produk.php, buka/tutup oleh main.js)
    var idHapus = null;
    function hapusSekarang() {
      var data = ambil();
      simpan(data.filter(function (x) { return x.id !== idHapus; }));
      idHapus = null;
      if (window.MZ) window.MZ.tutupModal('modal-hapus');
      gambar();
      tampilPesan('hapus');
      cari.focus(); // tombol Hapus tadi sudah hilang, jadi fokus dipindah ke kolom cari
    }
    isi.addEventListener('click', function (e) {
      var t = e.target.closest('[data-hapus]');
      if (!t) return;
      var p = ambil().filter(function (x) { return x.id === t.getAttribute('data-hapus'); })[0];
      if (!p) return;
      idHapus = p.id;
      if (window.MZ) {
        el('modal-nama').textContent = p.nama;
        window.MZ.bukaModal('modal-hapus');
      } else if (confirm('Hapus produk "' + p.nama + '"? Tindakan ini tidak bisa dibatalkan.')) {
        hapusSekarang();
      }
    });
    el('modal-hapus-ya').addEventListener('click', hapusSekarang);
    gambar();
  }

  // ---------- form tambah dan edit
  var form = el('form-produk');
  if (form) {
    var mode = form.getAttribute('data-mode');
    var foto = el('foto'), pratinjau = el('pratinjau'), galat = el('galat-form');
    function segarkanFoto() {
      if (!foto.value) { pratinjau.hidden = true; return; }
      pratinjau.hidden = false;
      pratinjau.src = '../images/' + foto.value;
    }
    pratinjau.addEventListener('error', function () { pratinjau.hidden = true; });
    foto.addEventListener('input', segarkanFoto);

    var yangDiedit = null;
    if (mode === 'edit') {
      var daftar = ambil();
      yangDiedit = daftar.filter(function (p) { return p.id === qs.get('id'); })[0];
      if (!yangDiedit) {
        form.hidden = true;
        el('tidak-ditemukan').hidden = false;
        return;
      }
      el('nama').value = yangDiedit.nama;
      var kat = el('kategori');
      if (![].some.call(kat.options, function (o) { return o.value === yangDiedit.kategori; })) {
        kat.add(new Option(yangDiedit.kategori, yangDiedit.kategori));
      }
      kat.value = yangDiedit.kategori;
      el('harga').value = yangDiedit.harga;
      el('stok').value = yangDiedit.stok;
      foto.value = yangDiedit.gambar.replace(/^images\//, '');
      el('deskripsi').value = yangDiedit.deskripsi;
      el('label-terlaris').checked = yangDiedit.badge.indexOf('terlaris') > -1;
      el('label-baru').checked = yangDiedit.badge.indexOf('baru') > -1;
      el('judul-edit').textContent = 'Edit: ' + yangDiedit.nama;
      document.title = 'Edit ' + yangDiedit.nama + ' | Admin MOUNZEA SWEET';
      segarkanFoto();
    }

    form.addEventListener('submit', function (e) {
      e.preventDefault();
      var nama = el('nama').value.trim();
      var harga = parseInt(el('harga').value, 10);
      var stok = parseInt(el('stok').value, 10);
      var masalah = [];
      if (!nama) masalah.push('Nama produk wajib diisi.');
      if (isNaN(harga) || harga < 0) masalah.push('Harga harus berupa angka 0 atau lebih.');
      if (isNaN(stok) || stok < 0) masalah.push('Stok harus berupa angka 0 atau lebih.');
      if (masalah.length) {
        galat.innerHTML = masalah.map(function (m) { return '<li>' + esc(m) + '</li>'; }).join('');
        galat.parentNode.hidden = false;
        galat.parentNode.focus();
        return;
      }
      var badgeBaru = [];
      if (el('label-terlaris').checked) badgeBaru.push('terlaris');
      if (el('label-baru').checked) badgeBaru.push('baru');
      if (stok > 0 && stok <= 10) badgeBaru.push('stok');

      var data = ambil();
      var item = {
        nama: nama,
        kategori: el('kategori').value,
        harga: harga,
        stok: stok,
        gambar: 'images/' + foto.value.trim(),
        deskripsi: el('deskripsi').value.trim(),
        badge: badgeBaru
      };
      if (mode === 'edit') {
        item.id = yangDiedit.id;
        data = data.map(function (p) { return p.id === item.id ? item : p; });
        simpan(data);
        location.href = 'produk.php?pesan=edit';
      } else {
        var dasar = nama.toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/^-+|-+$/g, '') || 'produk';
        var id = dasar, n = 2;
        while (data.some(function (p) { return p.id === id; })) { id = dasar + '-' + n++; }
        item.id = id;
        data.push(item);
        simpan(data);
        location.href = 'produk.php?pesan=tambah';
      }
    });
  }
});
