<?php
require_once __DIR__ . '/../config/koneksi.php';
require_login('pelanggan');
$judul = 'Data Lapangan';
$jenis = $_GET['jenis'] ?? '';
if (in_array($jenis, ['Futsal', 'Badminton'], true)) {
    $list = q_all("SELECT * FROM lapangan WHERE status='Aktif' AND jenis = ? ORDER BY nomor", 's', [$jenis]);
} else {
    $list = q_all("SELECT * FROM lapangan WHERE status='Aktif' ORDER BY jenis, nomor");
}
include __DIR__ . '/../includes/header.php';
?>
<div class="head"><h2>Data Lapangan</h2>
  <form method="get" style="display:flex;gap:8px"><select name="jenis" onchange="this.form.submit()">
    <option value="">Semua jenis</option>
    <option <?= $jenis === 'Futsal' ? 'selected' : '' ?>>Futsal</option>
    <option <?= $jenis === 'Badminton' ? 'selected' : '' ?>>Badminton</option>
  </select></form>
</div>
<div class="grid">
<?php foreach ($list as $l): ?>
  <div class="card">
    <?php if ($l['foto']): ?><img class="thumb" src="<?= BASE_URL ?>/uploads/lapangan/<?= e($l['foto']) ?>" alt=""><?php else: ?><div class="thumb ph"><?= $l['jenis'] === 'Futsal' ? '⚽' : '🏸' ?></div><?php endif; ?>
    <div class="card-body">
      <h3><?= e($l['nama_lapangan']) ?></h3>
      <p class="muted"><?= e($l['jenis']) ?> · No. <?= e($l['nomor']) ?></p>
      <p><?= e($l['deskripsi']) ?></p>
      <p class="price"><?= rupiah($l['harga_per_jam']) ?> <small>/ jam</small></p>
      <a class="btn small block" href="jadwal.php?lapangan=<?= (int)$l['id_lapangan'] ?>">Cek Jadwal</a>
    </div>
  </div>
<?php endforeach; if (!$list): ?><p class="muted">Tidak ada lapangan.</p><?php endif; ?>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
