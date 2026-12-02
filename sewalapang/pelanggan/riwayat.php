<?php
require_once __DIR__ . '/../config/koneksi.php';
require_login('pelanggan');
$judul = 'Riwayat Reservasi';
$list = q_all('SELECT * FROM v_reservasi_detail WHERE id_user = ? ORDER BY tanggal DESC, jam_mulai DESC', 'i', [user()['id']]);
include __DIR__ . '/../includes/header.php';
?>
<div class="head"><h2>Riwayat Reservasi</h2><a class="btn" href="jadwal.php">+ Reservasi Baru</a></div>
<div class="table-wrap"><table>
<tr><th>Kode</th><th>Lapangan</th><th>Tanggal</th><th>Jam</th><th>Durasi</th><th>Total</th><th>Status</th><th>Pembayaran</th><th>Aksi</th></tr>
<?php foreach ($list as $r): ?>
<tr>
  <td><?= e($r['kode_reservasi']) ?></td><td><?= e($r['nama_lapangan']) ?></td>
  <td><?= tgl($r['tanggal']) ?></td><td><?= jam($r['jam_mulai']) ?>–<?= jam($r['jam_selesai']) ?></td>
  <td><?= (int)$r['durasi'] ?> jam</td><td><?= rupiah($r['total_harga']) ?></td>
  <td><?= badge($r['status_reservasi']) ?></td><td><?= badge($r['status_pembayaran'] ?? 'Belum Bayar') ?></td>
  <td class="actions">
    <a class="btn small out" href="detail.php?id=<?= (int)$r['id_reservasi'] ?>">Detail</a>
    <?php if ($r['status_reservasi'] !== 'Dibatalkan' && in_array($r['status_pembayaran'], ['Belum Bayar', 'Ditolak'], true)): ?>
      <a class="btn small" href="bayar.php?id=<?= (int)$r['id_reservasi'] ?>">Bayar</a>
    <?php endif; ?>
  </td>
</tr>
<?php endforeach; if (!$list): ?><tr><td colspan="9" class="muted center">Belum ada riwayat reservasi.</td></tr><?php endif; ?>
</table></div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
