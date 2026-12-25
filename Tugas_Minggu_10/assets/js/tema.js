// Tombol mode gelap: menambah/menghapus class "dark" pada <html>
// dan mengingat pilihan di localStorage.
(function () {
  var tombol = document.getElementById('tombol-tema');
  if (!tombol) return;
  var root = document.documentElement;

  function perbarui() {
    var gelap = root.classList.contains('dark');
    tombol.setAttribute('aria-pressed', gelap ? 'true' : 'false');
    tombol.textContent = gelap ? 'Mode terang' : 'Mode gelap';
  }

  tombol.addEventListener('click', function () {
    root.classList.toggle('dark');
    try {
      localStorage.setItem('tema', root.classList.contains('dark') ? 'dark' : 'light');
    } catch (e) {}
    perbarui();
  });

  perbarui();
})();
