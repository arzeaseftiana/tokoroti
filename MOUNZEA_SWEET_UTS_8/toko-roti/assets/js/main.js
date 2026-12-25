/*
  main.js: skrip bersama untuk SEMUA halaman (publik dan admin).
  Minggu 7: JavaScript fundamentals, DOM manipulation, komponen interaktif.

  Isi file ini:
    1. Modal (jendela konfirmasi)      -> dipakai di admin/produk.html dan admin/dashboard.html
    2. Accordion FAQ                   -> dipakai di kontak.html dan detail-produk.html
    3. Penghitung karakter (kreatif)   -> dipakai di kontak.html (kolom Catatan)
    4. Form Kontak + preventDefault    -> dipakai di kontak.html (UTS)

  Cara kerjanya: HTML hanya memberi "penanda" berupa atribut data-..., lalu skrip ini
  mencari penanda itu dan menambahkan perilakunya. Jika penandanya tidak ada di
  halaman, bagian itu tidak berjalan, jadi file ini aman dimuat di semua halaman.
*/
(function () {
  'use strict';

  // ---------- fungsi bantu kecil
  function semua(selektor, akar) {
    // querySelectorAll menghasilkan NodeList; diubah jadi array supaya mudah di-loop
    return Array.prototype.slice.call((akar || document).querySelectorAll(selektor));
  }

  // =====================================================================
  // 1. MODAL
  //    Markup modal ada di HTML (lihat admin/produk.html). Skrip ini hanya
  //    membuka dan menutupnya. Modal terbuka = class "hidden" dilepas.
  // =====================================================================
  var modalAktif = null;   // modal yang sedang terbuka (atau null)
  var fokusSebelum = null; // elemen yang difokus sebelum modal dibuka

  function bisaDifokus(modal) {
    return semua('button, [href], input, select, textarea', modal).filter(function (e) {
      return !e.disabled;
    });
  }

  function bukaModal(id) {
    var modal = document.getElementById(id);
    if (!modal) return;
    fokusSebelum = document.activeElement;
    modal.classList.remove('hidden');
    modal.classList.add('flex');
    document.body.classList.add('overflow-hidden'); // halaman di belakang tidak ikut ter-scroll
    modalAktif = modal;
    // fokus awal ke tombol pertama (Batal) supaya tidak sengaja menghapus dengan Enter
    var daftar = bisaDifokus(modal);
    if (daftar.length) daftar[0].focus();
  }

  function tutupModal(id) {
    var modal = id ? document.getElementById(id) : modalAktif;
    if (!modal) return;
    modal.classList.add('hidden');
    modal.classList.remove('flex');
    document.body.classList.remove('overflow-hidden');
    modalAktif = null;
    // kembalikan fokus ke tombol pemicu jika masih ada di halaman
    if (fokusSebelum && document.body.contains(fokusSebelum)) fokusSebelum.focus();
  }

  // Dibuka ke luar supaya admin.js bisa memakainya
  window.MZ = { bukaModal: bukaModal, tutupModal: tutupModal };

  // Klik: tombol [data-modal-tutup] atau area gelap di luar kotak menutup modal
  document.addEventListener('click', function (e) {
    if (!modalAktif) return;
    if (e.target.closest('[data-modal-tutup]') || e.target === modalAktif) tutupModal();
  });

  // Keyboard: Esc menutup; Tab dijaga agar tidak keluar dari kotak modal
  document.addEventListener('keydown', function (e) {
    if (!modalAktif) return;
    if (e.key === 'Escape') {
      tutupModal();
      return;
    }
    if (e.key === 'Tab') {
      var daftar = bisaDifokus(modalAktif);
      if (!daftar.length) return;
      var pertama = daftar[0];
      var terakhir = daftar[daftar.length - 1];
      if (e.shiftKey && document.activeElement === pertama) {
        e.preventDefault();
        terakhir.focus();
      } else if (!e.shiftKey && document.activeElement === terakhir) {
        e.preventDefault();
        pertama.focus();
      }
    }
  });

  // =====================================================================
  // 2. ACCORDION FAQ
  //    Markup: <div data-accordion> berisi tombol [data-accordion-tombol]
  //    yang punya aria-controls = id panel jawabannya.
  //    Hanya satu jawaban yang terbuka dalam satu waktu.
  // =====================================================================
  function aturPanel(tombol, buka) {
    var panel = document.getElementById(tombol.getAttribute('aria-controls'));
    var ikon = tombol.querySelector('[data-ikon]');
    tombol.setAttribute('aria-expanded', buka ? 'true' : 'false');
    if (panel) panel.classList.toggle('hidden', !buka);
    if (ikon) ikon.classList.toggle('rotate-180', buka);
  }

  semua('[data-accordion]').forEach(function (kotak) {
    var tombolTombol = semua('[data-accordion-tombol]', kotak);

    tombolTombol.forEach(function (tombol, i) {
      tombol.addEventListener('click', function () {
        var sudahTerbuka = tombol.getAttribute('aria-expanded') === 'true';
        // tutup semuanya dulu, lalu buka yang diklik (kecuali tadi memang sedang terbuka)
        tombolTombol.forEach(function (t) { aturPanel(t, false); });
        if (!sudahTerbuka) aturPanel(tombol, true);
      });

      // Panah atas/bawah, Home, End untuk berpindah antar pertanyaan
      tombol.addEventListener('keydown', function (e) {
        var tujuan = null;
        if (e.key === 'ArrowDown') tujuan = tombolTombol[(i + 1) % tombolTombol.length];
        if (e.key === 'ArrowUp') tujuan = tombolTombol[(i - 1 + tombolTombol.length) % tombolTombol.length];
        if (e.key === 'Home') tujuan = tombolTombol[0];
        if (e.key === 'End') tujuan = tombolTombol[tombolTombol.length - 1];
        if (tujuan) {
          e.preventDefault();
          tujuan.focus();
        }
      });
    });
  });

  // =====================================================================
  // 3. FITUR KREATIF (Mini Challenge): PENGHITUNG KARAKTER
  //    Markup: <textarea data-hitung="id-penghitung" maxlength="200">
  //    Teks "12 / 200 karakter" diperbarui setiap kali mengetik, dan berubah
  //    jadi merah saat sisa 20 karakter atau kurang.
  // =====================================================================
  semua('textarea[data-hitung]').forEach(function (area) {
    var tampil = document.getElementById(area.getAttribute('data-hitung'));
    if (!tampil) return;
    var batas = parseInt(area.getAttribute('maxlength'), 10) || 200;

    function perbarui() {
      var jumlah = area.value.length;
      var sisa = batas - jumlah;
      var hampirPenuh = sisa <= 20;
      tampil.textContent = jumlah + ' / ' + batas + ' karakter' +
        (sisa === 0 ? ' (batas tercapai)' : '');
      // warna biasa dilepas saat peringatan agar tidak bentrok dengan warna merah
      tampil.classList.toggle('text-redup', !hampirPenuh);
      tampil.classList.toggle('dark:text-krim-200', !hampirPenuh);
      tampil.classList.toggle('text-bata', hampirPenuh);
      tampil.classList.toggle('dark:text-red-300', hampirPenuh);
      tampil.classList.toggle('font-semibold', hampirPenuh);
    }

    area.addEventListener('input', perbarui);
    perbarui(); // tampilkan angka awal (0, atau isi yang dipulihkan browser)
  });

  // =====================================================================
  // 4. FORM KONTAK: event.preventDefault()
  //    Tanpa preventDefault, submit membuat halaman reload ke "#" dan isian hilang.
  //    Dengan preventDefault, kita yang mengatur apa yang terjadi sesudah submit:
  //    menampilkan pesan sukses, lalu mengosongkan form.
  //    Catatan: validasi bawaan browser (required, min, max) berjalan SEBELUM event
  //    "submit", jadi fungsi ini hanya jalan jika semua isian sudah valid.
  // =====================================================================
  semua('form[data-pesan-sukses]').forEach(function (form) {
    var kotak = document.getElementById(form.getAttribute('data-pesan-sukses'));
    var ringkas = document.getElementById('pesan-ringkas');
    if (!kotak || !ringkas) return;

    form.addEventListener('submit', function (e) {
      e.preventDefault(); // cegah reload halaman

      var nama = form.elements.nama.value.trim();
      var jumlah = form.elements.jumlah.value;
      var roti = form.elements.roti.value;
      var tanggal = form.elements.tanggal.value;
      ringkas.textContent = 'Halo ' + nama + ', pesanan ' + jumlah + ' ' + roti +
        ' untuk tanggal ambil ' + tanggal + ' sudah kami catat.';

      kotak.classList.remove('hidden');
      form.reset();
      // form.reset() tidak memicu event input, jadi penghitung karakter dipancing manual
      semua('textarea[data-hitung]', form).forEach(function (a) {
        a.dispatchEvent(new Event('input'));
      });
      kotak.focus(); // pembaca layar langsung membacakan pesan sukses
      kotak.scrollIntoView({ behavior: 'smooth', block: 'center' });
    });
  });
})();
