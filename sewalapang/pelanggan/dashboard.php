<?php
require_once __DIR__ . '/../config/koneksi.php';
require_login('pelanggan');
$uid = user()['id'];
$judul = 'Dashboard';

$total   = q_val('SELECT COUNT(*) FROM reservasi WHERE id_user = ?', 'i', [$uid]);
$aktif   = q_val("SELECT COUNT(*) FROM reservasi WHERE id_user = ? AND status_reservasi IN ('Menunggu','Dikonfirmasi')", 'i', [$uid]);
$perluBayar = q_val("SELECT COUNT(*) FROM v_reservasi_detail WHERE id_user = ? AND status_reservasi <> 'Dibatalkan' AND status_pembayaran IN ('Belum Bayar','Ditolak')", 'i', [$uid]);
$terbaru = q_all('SELECT * FROM v_reservasi_detail WHERE id_user = ? ORDER BY created_at DESC, id_reservasi DESC LIMIT 5', 'i', [$uid]);   // FR-07

include __DIR__ . '/../includes/header.php';
?>
<h2>Halo, <?= e(user()['nama']) ?> 👋</h2>
<div class="stats">
  <div class="stat"><b><?= (int)$total ?></b><span>Total reservasi</span></div>
  <div class="stat"><b><?= (int)$aktif ?></b><span>Reservasi aktif</span></div>
  <div class="stat"><b><?= (int)$perluBayar ?></b><span>Perlu pembayaran</span></div>
</div>
<div class="actions" style="margin-bottom:8px">
  <a class="btn" href="jadwal.php">+ Cek Jadwal &amp; Reservasi</a>
  <a class="btn out" href="lapangan.php">Lihat Lapangan</a>
</div>

<h2>Reservasi Terbaru</h2>
<div class="table-wrap"><table>
<tr><th>Kode</th><th>Lapangan</th><th>Tanggal</th><th>Jam</th><th>Total</th><th>Reservasi</th><th>Pembayaran</th><th></th></tr>
<?php foreach ($terbaru as $r): ?>
<tr>
  <td><?= e($r['kode_reservasi']) ?></td><td><?= e($r['nama_lapangan']) ?></td>
  <td><?= tgl($r['tanggal']) ?></td><td><?= jam($r['jam_mulai']) ?>–<?= jam($r['jam_selesai']) ?></td>
  <td><?= rupiah($r['total_harga']) ?></td>
  <td><?= badge($r['status_reservasi']) ?></td><td><?= badge($r['status_pembayaran'] ?? 'Belum Bayar') ?></td>
  <td><a class="btn small out" href="detail.php?id=<?= (int)$r['id_reservasi'] ?>">Detail</a></td>
</tr>
<?php endforeach; if (!$terbaru): ?><tr><td colspan="8" class="muted center">Belum ada reservasi.</td></tr><?php endif; ?>
</table></div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
