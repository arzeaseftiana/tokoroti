<?php
// Halaman Login Admin (tanpa sidebar)
$judul_halaman = 'Login';
$halaman_login = true;
require_once __DIR__ . '/../includes/admin-head.php';
?>
<body data-halaman="login" class="flex min-h-screen items-center justify-center bg-krim-100 px-4 py-10 text-base leading-relaxed text-teks antialiased dark:bg-gelap-950 dark:text-krim-100">
  <main id="konten" class="w-full max-w-md">
    <div class="mb-6 text-center">
      <p class="font-display text-3xl font-bold leading-none tracking-[0.22em] text-roti-800 dark:text-krim-100">MOUNZEA</p>
      <p class="mt-2 flex items-center justify-center gap-2 text-xs font-semibold tracking-[0.55em] text-roti-600 dark:text-aksen" aria-hidden="true"><span class="h-px w-10 bg-roti-600/50 dark:bg-aksen/60"></span>SWEET<span class="h-px w-10 bg-roti-600/50 dark:bg-aksen/60"></span></p>
    </div>
    <div class="rounded-xl border border-krim-200 bg-white shadow-md dark:border-gelap-700 dark:bg-gelap-800 p-6 md:p-8">
      <h1 class="text-2xl font-bold text-teks dark:text-krim-100">Login Admin</h1>
      <p class="mt-1 text-redup dark:text-krim-200">Masuk untuk mengelola produk toko.</p>
      <form id="form-login" class="mt-6 space-y-4" novalidate>
        <p id="galat-login" role="alert" hidden class="rounded-lg border border-bata bg-red-50 px-4 py-3 text-sm font-semibold text-bata dark:border-red-300 dark:bg-red-950/50 dark:text-red-200"></p>
        <div>
          <label for="username" class="block font-semibold">Username</label>
          <input id="username" name="username" type="text" autocomplete="username" required class="mt-1 block w-full rounded-lg border border-garis bg-white px-4 py-2.5 text-base text-teks placeholder:text-redup focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-roti-600 dark:border-garis-terang dark:bg-gelap-900 dark:text-krim-100 dark:placeholder:text-krim-200 dark:focus-visible:outline-aksen">
        </div>
        <div>
          <label for="sandi" class="block font-semibold">Password</label>
          <input id="sandi" name="sandi" type="password" autocomplete="current-password" required class="mt-1 block w-full rounded-lg border border-garis bg-white px-4 py-2.5 text-base text-teks placeholder:text-redup focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-roti-600 dark:border-garis-terang dark:bg-gelap-900 dark:text-krim-100 dark:placeholder:text-krim-200 dark:focus-visible:outline-aksen">
        </div>
        <button type="submit" class="inline-block rounded-lg bg-roti-600 px-5 py-3 text-center font-semibold text-white shadow-md transition duration-200 hover:bg-roti-800 hover:shadow-lg active:scale-95 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-roti-600 dark:bg-krim-200 dark:text-teks dark:hover:bg-krim-100 dark:focus-visible:outline-aksen motion-reduce:transition-none w-full">Masuk</button>
      </form>
      <p class="mt-4 rounded-lg bg-krim-100 px-4 py-3 text-sm dark:bg-gelap-900">Untuk tugas kuliah (simulasi): username <strong>admin</strong>, password <strong>admin123</strong>.</p>
    </div>
    <p class="mt-6 text-center text-sm"><a class="font-semibold text-roti-600 underline underline-offset-4 dark:text-aksen" href="../index.php">&larr; Kembali ke website</a></p>
    <div class="mt-4 text-center"><button id="tombol-tema" type="button" aria-pressed="false" class="rounded-lg border border-garis px-3 py-2 text-sm focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-roti-600 dark:border-garis-terang dark:focus-visible:outline-aksen">Mode gelap</button></div>
  </main>
</body>
</html>
