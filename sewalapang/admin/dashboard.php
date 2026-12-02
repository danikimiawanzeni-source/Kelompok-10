<?php
require_once __DIR__ . '/../config/koneksi.php';
require_login('admin');
$judul = 'Dashboard Admin';

$nLap   = q_val('SELECT COUNT(*) FROM lapangan');
$nRes   = q_val('SELECT COUNT(*) FROM reservasi');
$nTunggu = q_val("SELECT COUNT(*) FROM pembayaran WHERE status = 'Menunggu Validasi'");
$nHari  = q_val("SELECT COUNT(*) FROM reservasi WHERE tanggal = CURDATE() AND status_reservasi <> 'Dibatalkan'");
$omzet  = q_val("SELECT COALESCE(SUM(jumlah),0) FROM pembayaran WHERE status = 'Lunas'");
$perStatus = q_all('SELECT status_reservasi s, COUNT(*) n FROM reservasi GROUP BY status_reservasi');
$perBayar  = q_all('SELECT status s, COUNT(*) n FROM pembayaran GROUP BY status');
$terbaru = q_all('SELECT * FROM v_reservasi_detail ORDER BY created_at DESC, id_reservasi DESC LIMIT 8');
include __DIR__ . '/../includes/header.php';
?>
<h2>Dashboard Admin</h2>
<div class="stats">
  <div class="stat"><b><?= (int)$nLap ?></b><span>Jumlah lapangan</span></div>
  <div class="stat"><b><?= (int)$nRes ?></b><span>Total reservasi</span></div>
  <div class="stat"><b><?= (int)$nTunggu ?></b><span>Pembayaran menunggu validasi</span></div>
  <div class="stat"><b><?= (int)$nHari ?></b><span>Reservasi hari ini</span></div>
  <div class="stat"><b><?= rupiah($omzet) ?></b><span>Pendapatan (lunas)</span></div>
</div>
<?php if ($nTunggu > 0): ?><div class="alert warn"><?= (int)$nTunggu ?> pembayaran menunggu validasi. <a href="pembayaran.php?status=Menunggu+Validasi">Periksa sekarang →</a></div><?php endif; ?>

<div class="row" style="margin-top:12px">
  <div class="panel"><h3 style="margin-top:0">Status Reservasi</h3>
    <?php foreach ($perStatus as $x): ?><p style="margin:4px 0"><?= badge($x['s']) ?> <b><?= (int)$x['n'] ?></b></p><?php endforeach; if (!$perStatus) echo '<p class="muted">Belum ada data.</p>'; ?></div>
  <div class="panel"><h3 style="margin-top:0">Status Pembayaran</h3>
    <?php foreach ($perBayar as $x): ?><p style="margin:4px 0"><?= badge($x['s']) ?> <b><?= (int)$x['n'] ?></b></p><?php endforeach; if (!$perBayar) echo '<p class="muted">Belum ada data.</p>'; ?></div>
</div>

<h2>Transaksi Terbaru</h2>
<div class="table-wrap"><table>
<tr><th>Kode</th><th>Pelanggan</th><th>Lapangan</th><th>Tanggal</th><th>Jam</th><th>Total</th><th>Reservasi</th><th>Pembayaran</th></tr>
<?php foreach ($terbaru as $r): ?>
<tr><td><?= e($r['kode_reservasi']) ?></td><td><?= e($r['nama_pelanggan']) ?></td><td><?= e($r['nama_lapangan']) ?></td>
<td><?= tgl($r['tanggal']) ?></td><td><?= jam($r['jam_mulai']) ?>–<?= jam($r['jam_selesai']) ?></td><td><?= rupiah($r['total_harga']) ?></td>
<td><?= badge($r['status_reservasi']) ?></td><td><?= badge($r['status_pembayaran'] ?? 'Belum Bayar') ?></td></tr>
<?php endforeach; if (!$terbaru): ?><tr><td colspan="8" class="muted center">Belum ada transaksi.</td></tr><?php endif; ?>
</table></div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
