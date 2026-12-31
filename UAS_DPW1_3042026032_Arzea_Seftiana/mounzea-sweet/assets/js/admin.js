// Skrip area admin MOUNZEA SWEET (Minggu 14).
// Data produk sekarang diolah PHP + MySQL (tambah, ubah, hapus, daftar, dashboard).
// Skrip ini hanya mengurus tampilan: menu samping, filter daftar produk,
// modal konfirmasi hapus, dan pratinjau foto.
// Login, proteksi halaman, dan logout kini ditangani PHP (session), bukan skrip ini.
// Membutuhkan main.js (dimuat lebih dulu) untuk fungsi bersama di window.MZ.
(function () {
  'use strict';

  var halaman = document.body.getAttribute('data-halaman');
  function el(id) { return document.getElementById(id); }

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
  // ---------- daftar produk: filter di browser dan modal hapus
  if (halaman === 'produk') {
    var cari = el('cari'), saring = el('saring'), info = el('info-jumlah'), kosong = el('baris-kosong');
    var baris = [].slice.call(document.querySelectorAll('[data-baris]'));
    function saringBaris() {
      var kata = cari.value.trim().toLowerCase();
      var st = saring.value;
      var tampil = 0;
      baris.forEach(function (b) {
        var cocok = (!kata || b.getAttribute('data-cari').indexOf(kata) > -1) && (!st || b.getAttribute('data-status') === st);
        b.hidden = !cocok;
        if (cocok) tampil++;
      });
      kosong.hidden = tampil > 0;
      info.textContent = 'Menampilkan ' + tampil + ' dari ' + baris.length + ' produk';
    }
    cari.addEventListener('input', saringBaris);
    saring.addEventListener('change', saringBaris);

    // Tombol Hapus membuka modal; tombol "Ya, hapus" mengirim form POST ke hapus-produk.php
    document.addEventListener('click', function (e) {
      var t = e.target.closest('[data-hapus]');
      if (!t) return;
      el('modal-id').value = t.getAttribute('data-hapus');
      el('modal-nama').textContent = t.getAttribute('data-nama');
      window.MZ.bukaModal('modal-hapus');
    });
  }

  // ---------- form tambah dan edit: pratinjau foto
  var foto = el('foto'), pratinjau = el('pratinjau');
  if (foto && pratinjau) {
    function segarkanFoto() {
      if (!foto.value) { pratinjau.hidden = true; return; }
      pratinjau.hidden = false;
      pratinjau.src = '../images/' + foto.value;
    }
    pratinjau.addEventListener('error', function () { pratinjau.hidden = true; });
    foto.addEventListener('input', segarkanFoto);
    segarkanFoto();
    var kotakGalat = el('kotak-galat');
    if (kotakGalat) kotakGalat.focus();
  }
})();
