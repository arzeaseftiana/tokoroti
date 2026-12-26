<?php
/* footer.php: penutup halaman publik (footer, tutup body dan html) */
?>
  </main>

  <footer class="mt-16 bg-roti-800 text-krim-50 dark:bg-gelap-950">
    <div class="mx-auto grid max-w-5xl gap-8 px-4 py-10 sm:grid-cols-3">
      <div>
        <p class="font-display text-lg font-bold tracking-[0.2em]">MOUNZEA SWEET</p>
        <p class="mt-2 text-sm text-krim-100">Roti, kue, dan cookies manis yang dipanggang segar setiap pagi.</p>
      </div>
      <div>
        <p class="font-semibold">Navigasi</p>
        <ul class="mt-2 space-y-1 text-sm">
          <?php foreach ($menu as $berkas => $nama): ?>
          <li><a class="rounded transition-colors duration-200 hover:underline hover:text-aksen focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white" href="<?= $berkas ?>"><?= $nama ?></a></li>
          <?php endforeach; ?>
        </ul>
      </div>
      <div>
        <p class="font-semibold">Hubungi Kami</p>
        <ul class="mt-2 space-y-1 text-sm">
          <li>Jl. Gatot Subroto, Ketapang, Kalimantan Barat</li>
          <li>Buka setiap hari 08.00-20.00</li>
          <li><a class="rounded transition-colors duration-200 hover:underline hover:text-aksen focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white" href="https://wa.me/6281234567890">WhatsApp 0812-3456-7890</a></li>
        </ul>
      </div>
    </div>
    <div class="border-t border-roti-600 px-4 py-4 text-center text-sm text-krim-100">&copy; 2026 MOUNZEA SWEET. Dibuat untuk tugas DPW (Minggu 11). <a class="underline underline-offset-4 hover:text-aksen" href="admin/login.php">Login Admin</a></div>
  </footer>
</body>
</html>
