<?php
require_once __DIR__ . '/../config/koneksi.php';
require_login('admin');
$judul = 'Validasi Pembayaran';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $idp = (int)$_POST['id_pembayaran'];
    $aksi = $_POST['aksi'] ?? '';
    $p = q_one("SELECT p.*, r.status_reservasi FROM pembayaran p JOIN reservasi r ON r.id_reservasi = p.id_reservasi WHERE p.id_pembayaran = ?", 'i', [$idp]);
    if (!$p || $p['status'] !== 'Menunggu Validasi') {
        flash('error', 'Pembayaran tidak dalam status Menunggu Validasi.');
    } elseif ($aksi === 'konfirmasi') {
        global $db;
        try {
            $db->begin_transaction();
            q("UPDATE pembayaran SET status = 'Lunas', catatan = NULL WHERE id_pembayaran = ?", 'i', [$idp]);
            q("UPDATE reservasi SET status_reservasi = 'Dikonfirmasi' WHERE id_reservasi = ? AND status_reservasi = 'Menunggu'", 'i', [$p['id_reservasi']]);
            $db->commit();
            flash('success', 'Pembayaran dikonfirmasi. Reservasi berstatus Dikonfirmasi.');
        } catch (Throwable $e) { $db->rollback(); flash('error', 'Gagal memproses pembayaran.'); }
    } elseif ($aksi === 'tolak') {
        $cat = trim($_POST['catatan'] ?? '');
        if ($cat === '') $cat = 'Bukti pembayaran tidak sesuai';
        q("UPDATE pembayaran SET status = 'Ditolak', catatan = ? WHERE id_pembayaran = ?", 'si', [mb_substr($cat, 0, 255), $idp]);
        flash('success', 'Bukti pembayaran ditolak. Pelanggan dapat mengunggah ulang.');
    }
    redirect('admin/pembayaran.php');
}
$f = $_GET['status'] ?? '';
$ok = ['Belum Bayar', 'Menunggu Validasi', 'Lunas', 'Ditolak'];
if (in_array($f, $ok, true)) $list = q_all('SELECT * FROM v_reservasi_detail WHERE status_pembayaran = ? ORDER BY tanggal_bayar DESC, id_reservasi DESC', 's', [$f]);
else $list = q_all("SELECT * FROM v_reservasi_detail ORDER BY FIELD(status_pembayaran,'Menunggu Validasi','Ditolak','Belum Bayar','Lunas'), tanggal_bayar DESC, id_reservasi DESC");
include __DIR__ . '/../includes/header.php';
?>
<div class="head"><h2>Validasi Pembayaran</h2>
  <form method="get"><select name="status" onchange="this.form.submit()"><option value="">Semua status</option>
    <?php foreach ($ok as $s): ?><option <?= $f === $s ? 'selected' : '' ?>><?= $s ?></option><?php endforeach; ?></select></form></div>
<div class="table-wrap"><table>
<tr><th>Kode</th><th>Pelanggan</th><th>Lapangan / Jadwal</th><th>Jumlah</th><th>Metode</th><th>Tgl Bayar</th><th>Bukti</th><th>Status</th><th>Aksi</th></tr>
<?php foreach ($list as $r): ?>
<tr>
  <td><?= e($r['kode_reservasi']) ?></td><td><?= e($r['nama_pelanggan']) ?></td>
  <td><?= e($r['nama_lapangan']) ?><br><small class="muted"><?= tgl($r['tanggal']) ?> <?= jam($r['jam_mulai']) ?>–<?= jam($r['jam_selesai']) ?></small></td>
  <td><?= rupiah($r['total_harga']) ?></td><td><?= e($r['metode'] ?? '-') ?></td><td><?= $r['tanggal_bayar'] ? e($r['tanggal_bayar']) : '-' ?></td>
  <td><?php if ($r['bukti']): ?><a class="btn small out" target="_blank" href="<?= BASE_URL ?>/uploads/bukti/<?= e($r['bukti']) ?>">Lihat</a><?php else: ?>-<?php endif; ?></td>
  <td><?= badge($r['status_pembayaran'] ?? 'Belum Bayar') ?><?php if ($r['catatan']): ?><br><small class="muted"><?= e($r['catatan']) ?></small><?php endif; ?></td>
  <td><?php if ($r['status_pembayaran'] === 'Menunggu Validasi'): ?>
    <div class="actions">
      <form method="post"><?= csrf_field() ?><input type="hidden" name="id_pembayaran" value="<?= (int)$r['id_pembayaran'] ?>"><input type="hidden" name="aksi" value="konfirmasi">
        <button class="btn small" data-confirm="Konfirmasi pembayaran <?= e($r['kode_reservasi']) ?>?">Konfirmasi</button></form>
      <form method="post" onsubmit="var c=prompt('Alasan penolakan:','Bukti pembayaran tidak sesuai');if(c===null)return false;this.catatan.value=c;"><?= csrf_field() ?>
        <input type="hidden" name="id_pembayaran" value="<?= (int)$r['id_pembayaran'] ?>"><input type="hidden" name="aksi" value="tolak"><input type="hidden" name="catatan">
        <button class="btn small danger">Tolak</button></form>
    </div><?php else: ?>-<?php endif; ?></td>
</tr>
<?php endforeach; if (!$list): ?><tr><td colspan="9" class="muted center">Tidak ada data pembayaran.</td></tr><?php endif; ?>
</table></div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
