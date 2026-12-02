<?php
require_once __DIR__ . '/../config/koneksi.php';
require_login('admin');
$judul = 'Kelola Pengguna';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['aksi'] ?? '') === 'hapus') {
    csrf_check();
    $id = (int)$_POST['id'];
    if ($id === user()['id']) {
        flash('error', 'Anda tidak dapat menghapus akun sendiri.');
    } else {
        try { q('DELETE FROM users WHERE id_user = ?', 'i', [$id]); flash('success', 'Pengguna dihapus.'); }
        catch (mysqli_sql_exception $ex) { flash('error', 'Pengguna tidak bisa dihapus karena memiliki riwayat reservasi.'); }
    }
    redirect('admin/pengguna.php');
}
$cari = trim($_GET['cari'] ?? '');
$role = $_GET['role'] ?? '';
$w = ['1=1']; $t = ''; $p = [];
if ($cari !== '') { $w[] = '(nama LIKE ? OR email LIKE ?)'; $t .= 'ss'; $p[] = "%$cari%"; $p[] = "%$cari%"; }
if (in_array($role, ['admin', 'pelanggan'], true)) { $w[] = 'role = ?'; $t .= 's'; $p[] = $role; }
$list = q_all('SELECT u.*, (SELECT COUNT(*) FROM reservasi r WHERE r.id_user = u.id_user) AS n_res FROM users u WHERE ' . implode(' AND ', $w) . ' ORDER BY role, nama', $t, $p);
include __DIR__ . '/../includes/header.php';
?>
<div class="head"><h2>Data Pengguna</h2><a class="btn" href="pengguna_form.php">+ Tambah Pengguna</a></div>
<form class="filters" method="get">
  <div><label>Cari nama / email</label><input name="cari" value="<?= e($cari) ?>"></div>
  <div><label>Role</label><select name="role"><option value="">Semua</option><option <?= $role === 'admin' ? 'selected' : '' ?>>admin</option><option <?= $role === 'pelanggan' ? 'selected' : '' ?>>pelanggan</option></select></div>
  <div style="flex:0 0 auto"><button class="btn">Filter</button></div>
</form>
<div class="table-wrap"><table>
<tr><th>Nama</th><th>Email</th><th>No. HP</th><th>Role</th><th>Reservasi</th><th>Terdaftar</th><th>Aksi</th></tr>
<?php foreach ($list as $u): ?>
<tr><td><?= e($u['nama']) ?></td><td><?= e($u['email']) ?></td><td><?= e($u['no_hp']) ?></td>
<td><span class="badge <?= $u['role'] === 'admin' ? 'info' : 'gray' ?>"><?= e($u['role']) ?></span></td><td><?= (int)$u['n_res'] ?></td><td><?= tgl($u['created_at']) ?></td>
<td><div class="actions"><a class="btn small out" href="pengguna_form.php?id=<?= (int)$u['id_user'] ?>">Ubah</a>
<?php if ((int)$u['id_user'] !== user()['id']): ?>
  <form method="post"><?= csrf_field() ?><input type="hidden" name="aksi" value="hapus"><input type="hidden" name="id" value="<?= (int)$u['id_user'] ?>">
  <button class="btn small danger" data-confirm="Hapus pengguna <?= e($u['nama']) ?>?">Hapus</button></form>
<?php endif; ?></div></td></tr>
<?php endforeach; if (!$list): ?><tr><td colspan="7" class="muted center">Tidak ada pengguna.</td></tr><?php endif; ?>
</table></div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
