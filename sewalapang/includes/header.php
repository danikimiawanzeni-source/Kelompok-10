<?php
$u = user();
$cur = basename($_SERVER['SCRIPT_NAME']);
function nav_link(string $file, string $path, string $label, string $cur): string {
    return '<a href="' . BASE_URL . '/' . $path . '" class="' . ($cur === $file ? 'active' : '') . '">' . $label . '</a>';
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($judul ?? 'SewaLapang') ?> - SewaLapang</title>
<link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
</head>
<body>
<header class="topbar no-print">
  <div class="container bar">
    <a class="brand" href="<?= BASE_URL ?>/index.php">⚽ SewaLapang</a>
    <button class="burger" onclick="document.getElementById('menu').classList.toggle('open')" aria-label="Menu">☰</button>
    <nav id="menu">
    <?php if ($u && $u['role'] === 'admin'): ?>
      <?= nav_link('dashboard.php', 'admin/dashboard.php', 'Dashboard', $cur) ?>
      <?= nav_link('lapangan.php', 'admin/lapangan.php', 'Lapangan', $cur) ?>
      <?= nav_link('reservasi.php', 'admin/reservasi.php', 'Reservasi', $cur) ?>
      <?= nav_link('pembayaran.php', 'admin/pembayaran.php', 'Pembayaran', $cur) ?>
      <?= nav_link('pengguna.php', 'admin/pengguna.php', 'Pengguna', $cur) ?>
      <?= nav_link('laporan.php', 'admin/laporan.php', 'Laporan', $cur) ?>
    <?php elseif ($u): ?>
      <?= nav_link('dashboard.php', 'pelanggan/dashboard.php', 'Dashboard', $cur) ?>
      <?= nav_link('lapangan.php', 'pelanggan/lapangan.php', 'Lapangan', $cur) ?>
      <?= nav_link('jadwal.php', 'pelanggan/jadwal.php', 'Cek Jadwal', $cur) ?>
      <?= nav_link('riwayat.php', 'pelanggan/riwayat.php', 'Riwayat', $cur) ?>
    <?php endif; ?>
    <?php if ($u): ?>
      <span class="user">👤 <?= e($u['nama']) ?> <small>(<?= e($u['role']) ?>)</small></span>
      <a class="btn small out" href="<?= BASE_URL ?>/auth/logout.php">Keluar</a>
    <?php else: ?>
      <a href="<?= BASE_URL ?>/auth/login.php">Masuk</a>
      <a class="btn small" href="<?= BASE_URL ?>/auth/register.php">Daftar</a>
    <?php endif; ?>
    </nav>
  </div>
</header>
<main class="container">
<?= flash_show() ?>
