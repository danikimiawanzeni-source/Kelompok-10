<?php
require_once __DIR__ . '/../config/koneksi.php';
require_login('pelanggan');
$judul = 'Detail Reservasi';
$id = (int)($_GET['id'] ?? $_POST['id'] ?? 0);
$r = q_one('SELECT * FROM v_reservasi_detail WHERE id_reservasi = ? AND id_user = ?', 'ii', [$id, user()['id']]);
if (!$r) { flash('error', 'Reservasi tidak ditemukan.'); redirect('pelanggan/riwayat.php'); }

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['aksi'] ?? '') === 'batal') {
    csrf_check();
    if ($r['status_reservasi'] === 'Menunggu' && $r['status_pembayaran'] !== 'Lunas') {
        q("UPDATE reservasi SET status_reservasi = 'Dibatalkan' WHERE id_reservasi = ?", 'i', [$id]);
        flash('success', 'Reservasi dibatalkan.');
    } else {
        flash('error', 'Reservasi ini tidak dapat dibatalkan.');
    }
    redirect('pelanggan/detail.php?id=' . $id);
}
include __DIR__ . '/../includes/header.php';
?>
<h2>Reservasi <?= e($r['kode_reservasi']) ?></h2>
<div class="panel" style="max-width:700px">
  <dl class="detail">
    <dt>Lapangan</dt><dd><?= e($r['nama_lapangan']) ?> (<?= e($r['jenis']) ?> No. <?= e($r['nomor']) ?>)</dd>
    <dt>Tanggal</dt><dd><?= tgl($r['tanggal']) ?></dd>
    <dt>Jam</dt><dd><?= jam($r['jam_mulai']) ?>–<?= jam($r['jam_selesai']) ?> (<?= (int)$r['durasi'] ?> jam)</dd>
    <dt>Total Harga</dt><dd><?= rupiah($r['total_harga']) ?></dd>
    <dt>Status Reservasi</dt><dd><?= badge($r['status_reservasi']) ?></dd>
    <dt>Status Pembayaran</dt><dd><?= badge($r['status_pembayaran'] ?? 'Belum Bayar') ?></dd>
    <?php if ($r['metode']): ?><dt>Metode</dt><dd><?= e($r['metode']) ?></dd><?php endif; ?>
    <?php if ($r['catatan']): ?><dt>Catatan Admin</dt><dd><?= e($r['catatan']) ?></dd><?php endif; ?>
    <dt>Dibuat</dt><dd><?= e($r['created_at']) ?></dd>
  </dl>
  <?php if ($r['bukti']): ?>
    <p><a class="btn small out" target="_blank" href="<?= BASE_URL ?>/uploads/bukti/<?= e($r['bukti']) ?>">Lihat Bukti Pembayaran</a></p>
  <?php endif; ?>
  <div class="actions" style="margin-top:14px">
    <?php if ($r['status_reservasi'] !== 'Dibatalkan' && in_array($r['status_pembayaran'], ['Belum Bayar', 'Ditolak'], true)): ?>
      <a class="btn" href="bayar.php?id=<?= $id ?>">Bayar / Upload Bukti</a>
    <?php endif; ?>
    <?php if ($r['status_reservasi'] === 'Menunggu' && $r['status_pembayaran'] !== 'Lunas'): ?>
      <form method="post"><?= csrf_field() ?><input type="hidden" name="id" value="<?= $id ?>"><input type="hidden" name="aksi" value="batal">
        <button class="btn danger" data-confirm="Batalkan reservasi ini?">Batalkan</button></form>
    <?php endif; ?>
    <a class="btn out" href="riwayat.php">← Riwayat</a>
  </div>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
