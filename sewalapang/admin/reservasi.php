<?php
require_once __DIR__ . '/../config/koneksi.php';
require_login('admin');
$judul = 'Kelola Reservasi';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $id = (int)$_POST['id'];
    $aksi = $_POST['aksi'] ?? '';
    $r = q_one('SELECT status_reservasi, status_pembayaran FROM v_reservasi_detail WHERE id_reservasi = ?', 'i', [$id]);
    if ($r) {
        if ($aksi === 'batal' && $r['status_reservasi'] !== 'Selesai') {
            q("UPDATE reservasi SET status_reservasi = 'Dibatalkan' WHERE id_reservasi = ?", 'i', [$id]);
            flash('success', 'Reservasi dibatalkan, jadwal kembali tersedia.');
        } elseif ($aksi === 'selesai' && $r['status_reservasi'] === 'Dikonfirmasi') {
            q("UPDATE reservasi SET status_reservasi = 'Selesai' WHERE id_reservasi = ?", 'i', [$id]);
            flash('success', 'Reservasi ditandai selesai.');
        } else {
            flash('error', 'Aksi tidak dapat dilakukan pada status saat ini.');
        }
    }
    redirect('admin/reservasi.php?' . http_build_query(array_filter(['tanggal' => $_POST['f_tanggal'] ?? '', 'status' => $_POST['f_status'] ?? '', 'cari' => $_POST['f_cari'] ?? ''])));
}

$f_tanggal = $_GET['tanggal'] ?? '';
$f_status = $_GET['status'] ?? '';
$f_cari = trim($_GET['cari'] ?? '');
$w = ['1=1']; $t = ''; $p = [];
if ($f_tanggal !== '' && valid_tanggal($f_tanggal)) { $w[] = 'tanggal = ?'; $t .= 's'; $p[] = $f_tanggal; }
if (in_array($f_status, ['Menunggu', 'Dikonfirmasi', 'Selesai', 'Dibatalkan'], true)) { $w[] = 'status_reservasi = ?'; $t .= 's'; $p[] = $f_status; }
if ($f_cari !== '') { $w[] = '(kode_reservasi LIKE ? OR nama_pelanggan LIKE ?)'; $t .= 'ss'; $p[] = "%$f_cari%"; $p[] = "%$f_cari%"; }
$list = q_all('SELECT * FROM v_reservasi_detail WHERE ' . implode(' AND ', $w) . ' ORDER BY tanggal DESC, jam_mulai DESC LIMIT 300', $t, $p);
include __DIR__ . '/../includes/header.php';
?>
<h2>Seluruh Reservasi</h2>
<form class="filters" method="get">
  <div><label>Cari kode / pelanggan</label><input name="cari" value="<?= e($f_cari) ?>"></div>
  <div><label>Tanggal</label><input type="date" name="tanggal" value="<?= e($f_tanggal) ?>"></div>
  <div><label>Status</label><select name="status"><option value="">Semua</option>
    <?php foreach (['Menunggu', 'Dikonfirmasi', 'Selesai', 'Dibatalkan'] as $s): ?><option <?= $f_status === $s ? 'selected' : '' ?>><?= $s ?></option><?php endforeach; ?></select></div>
  <div style="flex:0 0 auto"><button class="btn">Filter</button> <a class="btn out" href="reservasi.php">Reset</a></div>
</form>
<div class="table-wrap"><table>
<tr><th>Kode</th><th>Pelanggan</th><th>Lapangan</th><th>Tanggal</th><th>Jam</th><th>Total</th><th>Reservasi</th><th>Pembayaran</th><th>Aksi</th></tr>
<?php foreach ($list as $r): ?>
<tr>
  <td><?= e($r['kode_reservasi']) ?></td><td><?= e($r['nama_pelanggan']) ?><br><small class="muted"><?= e($r['no_hp']) ?></small></td>
  <td><?= e($r['nama_lapangan']) ?></td><td><?= tgl($r['tanggal']) ?></td><td><?= jam($r['jam_mulai']) ?>–<?= jam($r['jam_selesai']) ?></td>
  <td><?= rupiah($r['total_harga']) ?></td><td><?= badge($r['status_reservasi']) ?></td><td><?= badge($r['status_pembayaran'] ?? 'Belum Bayar') ?></td>
  <td><div class="actions">
  <?php foreach ([['selesai', 'Selesai', $r['status_reservasi'] === 'Dikonfirmasi', ''], ['batal', 'Batalkan', !in_array($r['status_reservasi'], ['Selesai', 'Dibatalkan'], true), 'danger']] as [$a, $lbl, $show, $cls]): if (!$show) continue; ?>
    <form method="post"><?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$r['id_reservasi'] ?>"><input type="hidden" name="aksi" value="<?= $a ?>">
      <input type="hidden" name="f_tanggal" value="<?= e($f_tanggal) ?>"><input type="hidden" name="f_status" value="<?= e($f_status) ?>"><input type="hidden" name="f_cari" value="<?= e($f_cari) ?>">
      <button class="btn small <?= $cls ?>" <?= $a === 'batal' ? 'data-confirm="Batalkan reservasi ' . e($r['kode_reservasi']) . '?"' : '' ?>><?= $lbl ?></button></form>
  <?php endforeach; ?>
  </div></td>
</tr>
<?php endforeach; if (!$list): ?><tr><td colspan="9" class="muted center">Tidak ada reservasi.</td></tr><?php endif; ?>
</table></div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
