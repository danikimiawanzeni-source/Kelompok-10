// Hitung durasi & total harga secara langsung di form reservasi/cek jadwal
(function () {
  var mulai = document.getElementById('jam_mulai');
  var selesai = document.getElementById('jam_selesai');
  var out = document.getElementById('total_preview');
  var harga = document.getElementById('harga_per_jam');
  function rp(n) { return 'Rp ' + n.toLocaleString('id-ID'); }
  function update() {
    if (!mulai || !selesai || !out || !harga) return;
    var d = parseInt(selesai.value, 10) - parseInt(mulai.value, 10);
    if (isNaN(d) || d <= 0) { out.textContent = 'Jam selesai harus setelah jam mulai'; out.className = 'bad-text'; return; }
    out.className = '';
    out.textContent = d + ' jam × ' + rp(parseInt(harga.value, 10)) + ' = ' + rp(d * parseInt(harga.value, 10));
  }
  if (mulai && selesai) { mulai.addEventListener('change', update); selesai.addEventListener('change', update); update(); }

  // konfirmasi sebelum aksi berbahaya
  document.querySelectorAll('[data-confirm]').forEach(function (el) {
    el.addEventListener('click', function (ev) {
      if (!confirm(el.getAttribute('data-confirm'))) ev.preventDefault();
    });
  });
})();
