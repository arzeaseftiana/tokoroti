# MOUNZEA SWEET

Website toko roti, kue, dan cookies di Ketapang, Kalimantan Barat. Project akhir UAS Desain Pemrograman Web (DPW1), lanjutan project sejak Minggu 1.

- Nama : Arzea Seftiana
- NIM  : 3042026032
- Kelas: 1B, D3 Teknologi Informasi, Politeknik Negeri Ketapang

## Fitur

Halaman publik
- Beranda, Katalog (filter `?kategori=`), dan Detail Produk (`detail-produk.php?id=`) menampilkan data dari database MySQL lewat PDO.
- Tentang dan Kontak (form pemesanan dengan validasi: atribut `required`, tipe input, batas karakter, dan pesan sukses lewat JavaScript).
- Mode gelap dan tampilan responsif (Tailwind CSS v4).

Halaman admin (`admin/`)
- Login memakai `password_verify()`; password disimpan sebagai hash (`password_hash()`).
- Semua halaman admin dilindungi `admin/includes/proteksi.php` (cek `$_SESSION`).
- Logout menghancurkan session (`admin/logout.php`).
- Dashboard, daftar produk, Tambah, Edit, dan Hapus produk memakai PDO Prepared Statement dengan validasi di server.

## Teknologi

PHP 8 (PDO), MySQL/MariaDB, HTML semantik, Tailwind CSS v4 (CDN), JavaScript biasa.

## Cara instalasi (Laragon)

1. Salin folder project ini ke `C:\laragon\www\` (misalnya `C:\laragon\www\mounzea-sweet`).
2. Jalankan Laragon (Start All) sampai Apache dan MySQL hijau.
3. Buka phpMyAdmin (`http://localhost/phpmyadmin`), tab **Import**, pilih `database/mounzea_sweet.sql`, klik **Go**. Berkas ini membuat database `mounzea_sweet`, tabel `produk` (17 data contoh) dan tabel `admin`.
4. Buat akun admin: tab **Import**, pilih `database/contoh-admin.sql`, klik **Go**.
5. Jika perlu, sesuaikan kredensial database di `includes/koneksi.php` (bawaan Laragon: host `localhost`, user `root`, password kosong).
6. Buka `http://localhost/mounzea-sweet/` (halaman publik) dan `http://localhost/mounzea-sweet/admin/login.php` (admin).

Akun demo untuk penilaian (dibuat oleh `contoh-admin.sql`):

| Username | Password |
|---|---|
| admin | Mounzea2026! |

Password tidak disimpan polos; kolom `password` berisi hash bcrypt. Akun demo ini hanya untuk penilaian.

## Skema database `mounzea_sweet`

Tabel `produk`

| Kolom | Tipe | Keterangan |
|---|---|---|
| id | INT, PK, AUTO_INCREMENT | ID produk |
| nama | VARCHAR(100) | Nama produk (tidak boleh kembar, dicek di PHP) |
| kategori | VARCHAR(50) | Roti tawar, Roti manis, Pastry, Roti isi, Kue gulung, Kue lapis, Cookies |
| harga | INT | Harga (rupiah) |
| stok | INT, default 0 | Stok; 10 atau kurang dianggap menipis |
| deskripsi | TEXT | Deskripsi produk |
| gambar | VARCHAR(100) | Alamat foto, misalnya `images/roti-keju.jpg` |
| badge | VARCHAR(20), NULL | `terlaris`, `baru`, atau kosong |

Tabel `admin`

| Kolom | Tipe | Keterangan |
|---|---|---|
| id | INT, PK, AUTO_INCREMENT | ID admin |
| username | VARCHAR(50), UNIQUE | Nama pengguna |
| password | VARCHAR(255) | Hash dari `password_hash()` |
| dibuat_pada | TIMESTAMP | Waktu akun dibuat |

## Struktur folder

```
index.php  katalog.php  detail-produk.php  tentang.php  kontak.php
includes/   koneksi.php (PDO + try-catch), header/footer, functions, data-produk, produk-crud
admin/      login.php  logout.php  dashboard.php  produk.php  tambah-produk.php  edit-produk.php  hapus-produk.php
admin/includes/proteksi.php   (penjaga session halaman admin)
assets/     js/ dan data/produk.php (JSON dari database)
database/   mounzea_sweet.sql  contoh-admin.sql  (serta berkas bantu per minggu)
images/     foto produk
```

## Keamanan yang diterapkan

- Prepared statement pada semua query yang memakai input pengguna.
- Output ke HTML di-escape (`htmlspecialchars`).
- Password di-hash; pesan galat login sama untuk username salah dan password salah.
- `session_regenerate_id(true)` setelah login; cookie session `HttpOnly` dan `SameSite=Lax`.
- Hapus produk lewat POST, bukan tautan.
- Pesan galat koneksi database tidak membuka detail ke pengunjung.
