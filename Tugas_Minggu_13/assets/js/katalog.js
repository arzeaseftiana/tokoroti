// Katalog dinamis MOUNZEA SWEET (Minggu 10)
// Alur: fetch data produk (database) -> simpan di dataProduk -> filter + sort -> renderProduk()
// Membutuhkan main.js (dimuat lebih dulu) untuk fungsi bersama di window.MZ.
(function () {
  'use strict';

  const MZ = window.MZ;
  const rupiah = MZ.rupiah;
  const esc = MZ.esc;
  const badgeHtml = MZ.badgeHtml;

  const daftar = document.getElementById('daftar-produk');
  if (!daftar) return;

  const kotakCari = document.getElementById('cari');
  const pilihUrut = document.getElementById('urut');
  const wadahKategori = document.getElementById('filter-kategori');
  const teksJumlah = document.getElementById('jumlah-hasil');
  const pesanKosong = document.getElementById('pesan-kosong');
  const pesanError = document.getElementById('pesan-error');

  // let (bukan const) karena isinya baru ada setelah fetch selesai
  let dataProduk = [];
  // Keadaan filter saat ini: satu objek, dibaca oleh tampilkan()
  const keadaan = { kata: '', kategori: 'Semua', urut: 'awal' };
  // Minggu 13: alamat katalog.php?kategori=Cookies membuka katalog dengan kategori itu terpilih
  const kategoriAlamat = new URLSearchParams(location.search).get('kategori');
  if (kategoriAlamat) keadaan.kategori = kategoriAlamat;

  // ---------- 1. Render: mengubah satu produk menjadi kartu HTML
  function buatKartu(p) {
    return '<article class="group relative flex flex-col overflow-hidden rounded-xl border border-krim-200 bg-white shadow-md transition duration-200 hover:-translate-y-1 hover:shadow-lg motion-reduce:transition-none motion-reduce:hover:translate-y-0 dark:border-gelap-700 dark:bg-gelap-800"> <div class="relative overflow-hidden"> <img src="' +
      p.gambar +
      '" alt="' +
      esc(p.nama) +
      '" loading="lazy" class="aspect-square w-full object-cover transition duration-300 group-hover:scale-105 motion-reduce:transition-none motion-reduce:group-hover:scale-100"> <div class="absolute left-3 top-3">' +
      (p.badge.length ? '<div class="flex flex-col items-start gap-1.5">' + badgeHtml(p.badge) + '</div>' : '') +
      '</div> </div> <div class="flex flex-1 flex-col p-5"> <p class="text-sm text-redup dark:text-krim-200">' +
      esc(p.kategori) +
      '</p> <h3 class="mt-1 text-xl font-semibold text-teks dark:text-krim-100">' +
      esc(p.nama) +
      '</h3> <p class="mt-2 flex-1 text-sm text-redup dark:text-krim-200">' +
      esc(MZ.singkat(p.deskripsi, 60)) +
      '</p> <p class="mt-3 text-lg font-bold text-roti-600 dark:text-aksen">' +
      rupiah(p.harga) +
      '</p> <a href="detail-produk.php?id=' +
      p.id +
      '" class="mt-4 inline-block rounded-lg border-2 border-roti-600 px-4 py-2 text-center font-semibold text-roti-800 transition duration-200 hover:bg-roti-600 hover:text-white focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-roti-600 dark:border-krim-200 dark:text-krim-100 dark:hover:bg-krim-200 dark:hover:text-teks motion-reduce:transition-none">Lihat Detail<span class="sr-only"> ' +
      esc(p.nama) +
      '</span></a> </div> </article>';
  }

  // Satu fungsi render dipakai ulang oleh search, filter, dan sort
  function renderProduk(list) {
    daftar.innerHTML = ''; // kosongkan dulu supaya produk tidak menumpuk dobel
    daftar.innerHTML = list.map(buatKartu).join('');
  }

  // ---------- 2. Mengolah data: search -> filter -> sort
  function cocokKata(p) {
    const kata = keadaan.kata.toLowerCase().trim();
    if (!kata) return true;
    // toLowerCase() di kedua sisi supaya "MATCHA" dan "matcha" sama
    return p.nama.toLowerCase().includes(kata) || p.kategori.toLowerCase().includes(kata);
  }
  function cocokKategori(p) {
    return keadaan.kategori === 'Semua' || p.kategori === keadaan.kategori;
  }
  function urutkan(list) {
    const salinan = [...list]; // salin dulu, sort() mengubah array aslinya
    if (keadaan.urut === 'murah') salinan.sort(function (a, b) { return a.harga - b.harga; });
    if (keadaan.urut === 'mahal') salinan.sort(function (a, b) { return b.harga - a.harga; });
    return salinan;
  }

  // ---------- 3. Menggabungkan semuanya lalu menampilkan hasil
  function tampilkan() {
    const hasil = urutkan(dataProduk.filter(cocokKata).filter(cocokKategori));
    renderProduk(hasil);
    // Mini Challenge: jumlah hasil ikut berubah setiap search/filter dipakai
    teksJumlah.textContent = 'Menampilkan ' + hasil.length + ' dari ' + dataProduk.length + ' produk';
    pesanKosong.hidden = hasil.length > 0;
    daftar.hidden = hasil.length === 0;
  }

  // ---------- 4. Tombol kategori dibuat dari data (bukan ditulis manual)
  const KELAS_CHIP = 'rounded-full border-2 border-roti-600 px-4 py-1.5 text-sm font-semibold text-roti-800 transition-colors duration-200 hover:bg-krim-100 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-roti-600 aria-pressed:bg-roti-600 aria-pressed:text-white dark:border-krim-200 dark:text-krim-100 dark:hover:bg-gelap-700 dark:aria-pressed:bg-krim-200 dark:aria-pressed:text-teks dark:focus-visible:outline-aksen motion-reduce:transition-none';
  function buatFilterKategori() {
    const nama = ['Semua'];
    dataProduk.forEach(function (p) {
      if (nama.indexOf(p.kategori) === -1) nama.push(p.kategori);
    });
    wadahKategori.innerHTML = nama.map(function (k) {
      return '<button type="button" data-kategori="' + esc(k) + '" aria-pressed="' + (k === keadaan.kategori) + '" class="' + KELAS_CHIP + '">' + esc(k) + '</button>';
    }).join('');
  }
  function tandaiKategori() {
    MZ.semua('[data-kategori]', wadahKategori).forEach(function (t) {
      t.setAttribute('aria-pressed', String(t.getAttribute('data-kategori') === keadaan.kategori));
    });
  }

  // ---------- 5. Event
  kotakCari.addEventListener('input', function () {
    keadaan.kata = kotakCari.value;
    tampilkan();
  });
  pilihUrut.addEventListener('change', function () {
    keadaan.urut = pilihUrut.value;
    tampilkan();
  });
  wadahKategori.addEventListener('click', function (e) {
    const tombol = e.target.closest('[data-kategori]');
    if (!tombol) return;
    keadaan.kategori = tombol.getAttribute('data-kategori');
    tandaiKategori();
    tampilkan();
  });
  document.getElementById('reset-filter').addEventListener('click', function () {
    keadaan.kata = '';
    keadaan.kategori = 'Semua';
    keadaan.urut = 'awal';
    kotakCari.value = '';
    pilihUrut.value = 'awal';
    tandaiKategori();
    tampilkan();
    kotakCari.focus();
  });
  document.getElementById('coba-lagi').addEventListener('click', muat);

  // ---------- 6. Mengambil data dengan async/await + try...catch
  async function muat() {
    pesanError.hidden = true;
    if (!daftar.children.length) teksJumlah.textContent = 'Memuat produk...';
    try {
      dataProduk = await MZ.muatProduk();
      buatFilterKategori();
      tampilkan();
    } catch (err) {
      dataProduk = [];
      pesanKosong.hidden = true;
      pesanError.hidden = false;
    }
  }

  muat();
})();
