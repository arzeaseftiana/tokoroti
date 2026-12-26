/*
  main.js: skrip bersama untuk SEMUA halaman (publik dan admin).
  Minggu 7: modal, accordion, penghitung karakter, form Kontak (UTS).
  Minggu 9: tab, menu mobile, tombol salin, dan refactor jadi fungsi yang bisa dipakai ulang.

  Isi file ini:
    0. Fungsi bantu bersama            -> semua(), rupiah(), esc(), aturPanel()
    1. Modal                           -> admin/produk.php dan admin/dashboard.php
    2. Accordion FAQ (eksklusif)       -> kontak.php dan detail-produk.php
    3. Tab                             -> detail-produk.php
    4. Menu mobile (hamburger)         -> header semua halaman publik
    5. Penghitung karakter             -> kontak.php (Mini Challenge Minggu 7)
    6. Form Kontak + preventDefault    -> kontak.php
    7. Tombol salin (Mini Challenge Minggu 9) -> kontak.php

  Cara kerjanya: HTML hanya memberi "penanda" berupa atribut data-..., lalu skrip ini
  mencari penanda itu dan menambahkan perilakunya. Jika penandanya tidak ada di
  halaman, bagian itu tidak berjalan, jadi file ini aman dimuat di semua halaman.

  Komponen yang dibuat lewat JavaScript setelah halaman dimuat (misalnya detail
  produk) memanggil MZ.pasang(wadah) agar komponen di dalamnya ikut aktif.
*/
(function () {
  'use strict';

  // =====================================================================
  // 0. FUNGSI BANTU (dipakai ulang oleh bagian lain, produk.js, dan admin.js)
  // =====================================================================
  function semua(selektor, akar) {
    // querySelectorAll menghasilkan NodeList; diubah jadi array supaya mudah di-loop
    return Array.prototype.slice.call((akar || document).querySelectorAll(selektor));
  }

  function rupiah(n) {
    return 'Rp' + String(n).replace(/\B(?=(\d{3})+(?!\d))/g, '.');
  }

  // Mengubah teks menjadi aman untuk disisipkan lewat innerHTML
  function esc(t) {
    return String(t).replace(/[&<>"']/g, function (c) {
      return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c];
    });
  }

  // Buka/tutup satu panel yang dikendalikan sebuah tombol (accordion dan menu mobile).
  // Tombol harus punya aria-controls = id panel. Ikon [data-ikon] ikut berputar.
  function aturPanel(tombol, buka) {
    var panel = document.getElementById(tombol.getAttribute('aria-controls'));
    var ikon = tombol.querySelector('[data-ikon]');
    tombol.setAttribute('aria-expanded', buka ? 'true' : 'false');
    if (panel) panel.classList.toggle('hidden', !buka);
    if (ikon) ikon.classList.toggle('rotate-180', buka);
  }

  // Pendaftaran komponen: setiap komponen cukup menyebut nama, penanda, dan fungsinya.
  var KOMPONEN = [];
  function daftarkan(nama, selektor, fungsi) {
    KOMPONEN.push({ nama: nama, selektor: selektor, fungsi: fungsi });
  }

  // Pasang semua komponen yang ada di dalam "akar" (bawaan: seluruh dokumen).
  // Elemen yang sudah terpasang dilewati, jadi aman dipanggil berkali-kali.
  function pasang(akar) {
    KOMPONEN.forEach(function (k) {
      semua(k.selektor, akar).forEach(function (el) {
        el._mz = el._mz || {};
        if (el._mz[k.nama]) return;
        el._mz[k.nama] = true;
        k.fungsi(el);
      });
    });
  }

  // =====================================================================
  // 1. MODAL
  //    Markup modal ada di HTML (lihat admin/produk.php). Skrip ini hanya
  //    membuka dan menutupnya. Modal terbuka = class "hidden" dilepas.
  //    Tutup lewat tombol [data-modal-tutup], klik area gelap, atau Esc.
  // =====================================================================
  var modalAktif = null;   // modal yang sedang terbuka (atau null)
  var fokusSebelum = null; // elemen yang difokus sebelum modal dibuka

  function bisaDifokus(akar) {
    return semua('button, [href], input, select, textarea', akar).filter(function (e) {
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
  // 2. ACCORDION FAQ (eksklusif: hanya satu jawaban terbuka)
  //    Markup: <div data-accordion> berisi tombol [data-accordion-tombol]
  //    yang punya aria-controls = id panel jawabannya.
  // =====================================================================
  daftarkan('accordion', '[data-accordion]', function (kotak) {
    var tombolTombol = semua('[data-accordion-tombol]', kotak);

    tombolTombol.forEach(function (tombol, i) {
      tombol.addEventListener('click', function () {
        // Baca status SEBELUM diubah. Urutan ini penting: kalau tombol ditutup dulu,
        // kita tidak bisa lagi tahu apakah tadi memang sedang terbuka.
        var sudahTerbuka = tombol.getAttribute('aria-expanded') === 'true';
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
  // 3. TAB
  //    Markup: <div data-tab> berisi tombol [data-tab-tombol] (role="tab",
  //    aria-controls = id panel) dan panel role="tabpanel".
  //    Pola: "reset semua dulu, lalu aktifkan satu".
  //    Setiap grup tab dicari DI DALAM kotaknya sendiri (scope), jadi dua grup
  //    tab di satu halaman tidak saling memengaruhi.
  // =====================================================================
  daftarkan('tab', '[data-tab]', function (kotak) {
    var tombolTombol = semua('[data-tab-tombol]', kotak);
    if (!tombolTombol.length) return;

    function aktifkan(tombol, pindahFokus) {
      tombolTombol.forEach(function (t) {
        var aktif = t === tombol;
        var panel = document.getElementById(t.getAttribute('aria-controls'));
        t.setAttribute('aria-selected', aktif ? 'true' : 'false');
        t.tabIndex = aktif ? 0 : -1; // hanya tab aktif yang bisa dicapai dengan Tab
        if (panel) panel.classList.toggle('hidden', !aktif);
      });
      if (pindahFokus) tombol.focus();
    }

    tombolTombol.forEach(function (tombol, i) {
      tombol.addEventListener('click', function () { aktifkan(tombol, false); });
      tombol.addEventListener('keydown', function (e) {
        var tujuan = null;
        if (e.key === 'ArrowRight') tujuan = tombolTombol[(i + 1) % tombolTombol.length];
        if (e.key === 'ArrowLeft') tujuan = tombolTombol[(i - 1 + tombolTombol.length) % tombolTombol.length];
        if (e.key === 'Home') tujuan = tombolTombol[0];
        if (e.key === 'End') tujuan = tombolTombol[tombolTombol.length - 1];
        if (tujuan) {
          e.preventDefault();
          aktifkan(tujuan, true);
        }
      });
    });

    // Tab awal: yang bertanda aria-selected="true" di HTML, atau yang pertama
    var awal = tombolTombol.filter(function (t) { return t.getAttribute('aria-selected') === 'true'; })[0];
    aktifkan(awal || tombolTombol[0], false);
  });

  // =====================================================================
  // 4. MENU MOBILE (hamburger)
  //    Markup: tombol [data-menu-tombol] dengan aria-controls = id menu.
  //    Memakai aturPanel() yang sama dengan accordion.
  //    Menu menutup sendiri saat: Esc, klik di luar, klik link, atau layar melebar.
  // =====================================================================
  daftarkan('menu', '[data-menu-tombol]', function (tombol) {
    var menu = document.getElementById(tombol.getAttribute('aria-controls'));
    if (!menu) return;

    function terbuka() { return tombol.getAttribute('aria-expanded') === 'true'; }

    tombol.addEventListener('click', function () { aturPanel(tombol, !terbuka()); });

    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape' && terbuka()) {
        aturPanel(tombol, false);
        tombol.focus();
      }
    });

    document.addEventListener('click', function (e) {
      if (terbuka() && !menu.contains(e.target) && !tombol.contains(e.target)) aturPanel(tombol, false);
    });

    menu.addEventListener('click', function (e) {
      if (e.target.closest('a')) aturPanel(tombol, false);
    });

    // Saat layar melebar ke ukuran desktop, kembalikan status tombol ke "tertutup"
    // (di desktop menu selalu terlihat lewat class sm:flex)
    var desktop = window.matchMedia('(min-width: 640px)');
    desktop.addEventListener('change', function (e) {
      if (e.matches) aturPanel(tombol, false);
    });
  });

  // =====================================================================
  // 5. PENGHITUNG KARAKTER (Mini Challenge Minggu 7)
  //    Markup: <textarea data-hitung="id-penghitung" maxlength="200">
  //    Teks "12 / 200 karakter" diperbarui setiap kali mengetik, dan berubah
  //    jadi merah saat sisa 20 karakter atau kurang.
  // =====================================================================
  daftarkan('hitung', 'textarea[data-hitung]', function (area) {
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
  // 6. FORM KONTAK: event.preventDefault()
  //    Tanpa preventDefault, submit membuat halaman reload ke "#" dan isian hilang.
  //    Dengan preventDefault, kita yang mengatur apa yang terjadi sesudah submit:
  //    menampilkan pesan sukses, lalu mengosongkan form.
  //    Catatan: validasi bawaan browser (required, min, max) berjalan SEBELUM event
  //    "submit", jadi fungsi ini hanya jalan jika semua isian sudah valid.
  // =====================================================================
  daftarkan('form', 'form[data-pesan-sukses]', function (form) {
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

  // =====================================================================
  // 7. TOMBOL SALIN (Mini Challenge Minggu 9)
  //    Markup: <button data-salin="teks yang disalin" data-salin-label="Nomor WhatsApp"
  //            data-salin-status="id-elemen-status"> ... <span data-salin-teks>Salin</span>
  //    Setelah diklik, teks tombol berubah jadi "Tersalin!" selama 2 detik, dan
  //    elemen status (role="status") mengumumkannya ke pembaca layar.
  //    Memakai navigator.clipboard; jika tidak tersedia, dipakai cara lama.
  // =====================================================================
  function salinTeks(teks) {
    if (navigator.clipboard && window.isSecureContext) {
      return navigator.clipboard.writeText(teks);
    }
    return new Promise(function (berhasil, gagal) {
      var area = document.createElement('textarea');
      area.value = teks;
      area.setAttribute('readonly', '');
      area.style.position = 'fixed';
      area.style.opacity = '0';
      document.body.appendChild(area);
      area.select();
      var ok = false;
      try { ok = document.execCommand('copy'); } catch (err) { ok = false; }
      document.body.removeChild(area);
      if (ok) berhasil(); else gagal(new Error('Salin tidak didukung'));
    });
  }

  daftarkan('salin', '[data-salin]', function (tombol) {
    var status = document.getElementById(tombol.getAttribute('data-salin-status'));
    var label = tombol.getAttribute('data-salin-label') || 'Teks';
    var teksTombol = tombol.querySelector('[data-salin-teks]') || tombol;
    var teksAwal = teksTombol.textContent;
    var timer = null;

    function umpanBalik(berhasil) {
      clearTimeout(timer);
      teksTombol.textContent = berhasil ? 'Tersalin!' : 'Gagal';
      tombol.classList.toggle('bg-krim-200', berhasil);
      tombol.classList.toggle('dark:bg-gelap-700', berhasil);
      if (status) {
        status.textContent = berhasil
          ? label.charAt(0).toUpperCase() + label.slice(1) + ' tersalin.'
          : 'Gagal menyalin. Salin manual: ' + tombol.getAttribute('data-salin');
        status.classList.toggle('text-bata', !berhasil);
        status.classList.toggle('dark:text-red-300', !berhasil);
      }
      timer = setTimeout(function () {
        teksTombol.textContent = teksAwal;
        tombol.classList.remove('bg-krim-200', 'dark:bg-gelap-700');
        if (status) status.textContent = '';
      }, 2000);
    }

    tombol.addEventListener('click', function () {
      salinTeks(tombol.getAttribute('data-salin')).then(
        function () { umpanBalik(true); },
        function () { umpanBalik(false); }
      );
    });
  });

  // =====================================================================
  // Dibuka ke luar supaya produk.js dan admin.js bisa memakainya
  // =====================================================================

  // Memotong teks jadi paling banyak 'panjang' karakter; diberi '...' jika terpotong
  // (padanan singkatDeskripsi() di includes/functions.php)
  function singkat(teks, panjang) {
    teks = String(teks);
    if (teks.length <= panjang) return teks;
    return teks.slice(0, panjang).replace(/\s+$/, '') + '...';
  }

  // Label produk (Best Seller / Baru / Stok menipis), dipakai katalog dan detail produk
  var LABEL = {
    terlaris: ['Best Seller', 'bg-aksen text-teks'],
    baru: ['Baru', 'bg-roti-600 text-white dark:bg-krim-200 dark:text-teks'],
    stok: ['Stok menipis', 'bg-bata text-white']
  };
  function badgeHtml(list) {
    return list.map(function (b) {
      return '<span class="inline-block rounded-full px-2.5 py-1 text-xs font-bold ' + LABEL[b][1] + '">' + LABEL[b][0] + '</span>';
    }).join(' ');
  }

  // Data produk: satu sumber di assets/data/produk.json, diambil dengan fetch().
  // Alamat dihitung dari lokasi main.js supaya sama benarnya untuk halaman biasa dan halaman admin.
  var ALAMAT_DATA = (document.currentScript && document.currentScript.src)
    ? document.currentScript.src.replace(/js\/main\.js.*$/, 'data/produk.json')
    : 'assets/data/produk.json';
  var janjiProduk = null;
  function muatProduk() {
    if (!janjiProduk) {
      janjiProduk = fetch(ALAMAT_DATA)
        .then(function (res) {
          if (!res.ok) throw new Error('Gagal mengambil produk.json (' + res.status + ')');
          return res.json();
        })
        .then(function (data) {
          window.PRODUK_DATA = data; // admin.js memakai ini sebagai data awal
          return data;
        })
        .catch(function (err) {
          janjiProduk = null; // supaya tombol "Coba lagi" benar-benar mengambil ulang
          throw err;
        });
    }
    return janjiProduk;
  }

  window.MZ = {
    bukaModal: bukaModal,
    tutupModal: tutupModal,
    pasang: pasang,
    semua: semua,
    rupiah: rupiah,
    esc: esc,
    aturPanel: aturPanel,
    badgeHtml: badgeHtml,
    singkat: singkat,
    muatProduk: muatProduk
  };

  pasang(document); // aktifkan semua komponen yang sudah ada di halaman
})();
