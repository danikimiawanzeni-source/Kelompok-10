<?php
require_once __DIR__ . '/config/koneksi.php';
$judul = 'Beranda';
$lapangan = q_all("SELECT * FROM lapangan WHERE status='Aktif' ORDER BY jenis, nomor");
include __DIR__ . '/includes/header.php';
?>
<section class="hero">
  <h1>Sewa Lapangan Futsal &amp; Badminton, Tanpa Ribet</h1>
  <p>Cek jadwal, reservasi, dan bayar secara online. Jadwal bebas bentrok, konfirmasi cepat.</p>
  <?php if (is_login()): ?>
    <a class="btn" href="<?= BASE_URL . '/' . home_path() ?>">Ke Dashboard</a>
  <?php else: ?>
    <a class="btn" href="<?= BASE_URL ?>/auth/register.php">Daftar Sekarang</a>
    <a class="btn out" href="<?= BASE_URL ?>/auth/login.php">Masuk</a>
  <?php endif; ?>
</section>

<h2>Lapangan Tersedia</h2>
<div class="grid">
<?php foreach ($lapangan as $l): ?>
  <div class="card">
    <?php if ($l['foto']): ?><img class="thumb" src="<?= BASE_URL ?>/uploads/lapangan/<?= e($l['foto']) ?>" alt=""><?php else: ?><div class="thumb ph"><?= $l['jenis'] === 'Futsal' ? '⚽' : '🏸' ?></div><?php endif; ?>
    <div class="card-body">
      <h3><?= e($l['nama_lapangan']) ?></h3>
      <p class="muted"><?= e($l['jenis']) ?> · No. <?= e($l['nomor']) ?></p>
      <p><?= e($l['deskripsi']) ?></p>
      <p class="price"><?= rupiah($l['harga_per_jam']) ?> <small>/ jam</small></p>
    </div>
  </div>
<?php endforeach; ?>
<?php if (!$lapangan): ?><p class="muted">Belum ada lapangan.</p><?php endif; ?>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
