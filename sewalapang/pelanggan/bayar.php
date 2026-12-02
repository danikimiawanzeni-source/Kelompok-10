<?php
require_once __DIR__ . '/../config/koneksi.php';
require_login('pelanggan');
$judul = 'Pembayaran';

$id = (int)($_GET['id'] ?? $_POST['id'] ?? 0);
$r = q_one('SELECT * FROM v_reservasi_detail WHERE id_reservasi = ? AND id_user = ?', 'ii', [$id, user()['id']]);
if (!$r) { flash('error', 'Reservasi tidak ditemukan.'); redirect('pelanggan/riwayat.php'); }

$boleh = $r['status_reservasi'] !== 'Dibatalkan' && in_array($r['status_pembayaran'], ['Belum Bayar', 'Ditolak'], true);
$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $boleh) {
    csrf_check();
    $metode = $_POST['metode'] ?? '';
    $okMetode = ['Transfer BCA', 'Transfer BRI', 'Transfer Mandiri', 'QRIS', 'E-Wallet'];
    if (!in_array($metode, $okMetode, true)) {
        $err = 'Pilih metode pembayaran.';
    } elseif (empty($_FILES['bukti']['name'])) {
        $err = 'Bukti pembayaran wajib diunggah.';
    } else {
        $file = upload_file($_FILES['bukti'], 'bukti', MIME_BUKTI);
        if ($file === null || str_starts_with($file, 'ERR:')) {
            $err = $file ? substr($file, 4) : 'Bukti pembayaran wajib diunggah.';
        } else {
            if ($r['bukti'] && is_file(ROOT_PATH . '/uploads/bukti/' . $r['bukti'])) @unlink(ROOT_PATH . '/uploads/bukti/' . $r['bukti']);
            q("UPDATE pembayaran SET bukti = ?, metode = ?, tanggal_bayar = NOW(), status = 'Menunggu Validasi', catatan = NULL WHERE id_pembayaran = ?",
              'ssi', [$file, $metode, $r['id_pembayaran']]);
            flash('success', 'Bukti pembayaran terkirim. Menunggu validasi admin.');
            redirect('pelanggan/detail.php?id=' . $id);
        }
    }
}
include __DIR__ . '/../includes/header.php';
?>
<h2>Pembayaran Reservasi <?= e($r['kode_reservasi']) ?></h2>
<div class="panel" style="max-width:640px">
  <dl class="detail">
    <dt>Lapangan</dt><dd><?= e($r['nama_lapangan']) ?></dd>
    <dt>Jadwal</dt><dd><?= tgl($r['tanggal']) ?>, <?= jam($r['jam_mulai']) ?>–<?= jam($r['jam_selesai']) ?> (<?= (int)$r['durasi'] ?> jam)</dd>
    <dt>Total Bayar</dt><dd><?= rupiah($r['total_harga']) ?></dd>
    <dt>Status</dt><dd><?= badge($r['status_pembayaran']) ?></dd>
  </dl>
  <?php if ($r['status_pembayaran'] === 'Ditolak' && $r['catatan']): ?>
    <div class="alert error" style="margin-top:12px">Pembayaran ditolak: <?= e($r['catatan']) ?>. Silakan unggah ulang bukti yang benar.</div>
  <?php endif; ?>
</div>

<?php if ($boleh): ?>
<div class="panel" style="max-width:640px">
  <div class="alert info">Transfer ke rekening <b>BCA 1234567890 a.n. SewaLapang</b>, BRI 0987654321, atau QRIS di kasir. Lalu unggah bukti transfer.</div>
  <?php if ($err): ?><div class="alert error"><?= e($err) ?></div><?php endif; ?>
  <form method="post" enctype="multipart/form-data">
    <?= csrf_field() ?><input type="hidden" name="id" value="<?= $id ?>">
    <label>Metode Pembayaran</label>
    <select name="metode" required>
      <option value="">— pilih —</option>
      <?php foreach (['Transfer BCA', 'Transfer BRI', 'Transfer Mandiri', 'QRIS', 'E-Wallet'] as $m): ?><option><?= $m ?></option><?php endforeach; ?>
    </select>
    <label>Bukti Pembayaran (JPG/PNG/WEBP/PDF, maks 2 MB)</label>
    <input type="file" name="bukti" accept=".jpg,.jpeg,.png,.webp,.pdf" required>
    <button class="btn" type="submit" style="margin-top:14px">Kirim Bukti Pembayaran</button>
  </form>
</div>
<?php elseif ($r['status_pembayaran'] === 'Menunggu Validasi'): ?>
  <div class="alert warn">Bukti pembayaran sedang diperiksa admin.</div>
<?php elseif ($r['status_pembayaran'] === 'Lunas'): ?>
  <div class="alert success">Pembayaran lunas. Reservasi Anda sudah dikonfirmasi.</div>
<?php endif; ?>
<a class="btn out" href="detail.php?id=<?= $id ?>">← Kembali ke detail</a>
<?php include __DIR__ . '/../includes/footer.php'; ?>
