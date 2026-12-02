<?php
require_once __DIR__ . '/../config/koneksi.php';
require_login('admin');
$judul = 'Kelola Lapangan';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['aksi'] ?? '') === 'hapus') {
    csrf_check();
    $id = (int)$_POST['id'];
    $l = q_one('SELECT foto FROM lapangan WHERE id_lapangan = ?', 'i', [$id]);
    try {
        q('DELETE FROM lapangan WHERE id_lapangan = ?', 'i', [$id]);
        if ($l && $l['foto'] && is_file(ROOT_PATH . '/uploads/lapangan/' . $l['foto'])) @unlink(ROOT_PATH . '/uploads/lapangan/' . $l['foto']);
        flash('success', 'Lapangan dihapus.');
    } catch (mysqli_sql_exception $ex) {
        flash('error', 'Lapangan tidak bisa dihapus karena sudah memiliki riwayat reservasi. Ubah statusnya menjadi Nonaktif.');
    }
    redirect('admin/lapangan.php');
}
$list = q_all('SELECT * FROM lapangan ORDER BY jenis, nomor');
include __DIR__ . '/../includes/header.php';
?>
<div class="head"><h2>Data Lapangan</h2><a class="btn" href="lapangan_form.php">+ Tambah Lapangan</a></div>
<div class="table-wrap"><table>
<tr><th>Foto</th><th>Nama</th><th>Jenis</th><th>No.</th><th>Harga/jam</th><th>Deskripsi</th><th>Status</th><th>Aksi</th></tr>
<?php foreach ($list as $l): ?>
<tr>
  <td><?php if ($l['foto']): ?><img src="<?= BASE_URL ?>/uploads/lapangan/<?= e($l['foto']) ?>" alt="" width="56" height="40" style="object-fit:cover;border-radius:6px"><?php else: ?>—<?php endif; ?></td>
  <td><?= e($l['nama_lapangan']) ?></td><td><?= e($l['jenis']) ?></td><td><?= e($l['nomor']) ?></td>
  <td><?= rupiah($l['harga_per_jam']) ?></td><td class="wrap"><?= e(mb_strimwidth((string)$l['deskripsi'], 0, 70, '…')) ?></td>
  <td><?= badge($l['status']) ?></td>
  <td><div class="actions">
    <a class="btn small out" href="lapangan_form.php?id=<?= (int)$l['id_lapangan'] ?>">Ubah</a>
    <form method="post"><?= csrf_field() ?><input type="hidden" name="aksi" value="hapus"><input type="hidden" name="id" value="<?= (int)$l['id_lapangan'] ?>">
      <button class="btn small danger" data-confirm="Hapus lapangan <?= e($l['nama_lapangan']) ?>?">Hapus</button></form>
  </div></td>
</tr>
<?php endforeach; if (!$list): ?><tr><td colspan="8" class="muted center">Belum ada data lapangan.</td></tr><?php endif; ?>
</table></div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
