<?php
require_once __DIR__ . '/../config/koneksi.php';
require_login('admin');
$id = (int)($_GET['id'] ?? $_POST['id'] ?? 0);
$row = $id ? q_one('SELECT * FROM users WHERE id_user = ?', 'i', [$id]) : null;
if ($id && !$row) { flash('error', 'Pengguna tidak ditemukan.'); redirect('admin/pengguna.php'); }
$d = $row ?: ['nama' => '', 'email' => '', 'no_hp' => '', 'role' => 'pelanggan'];
$err = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $d['nama'] = trim($_POST['nama'] ?? '');
    $d['email'] = strtolower(trim($_POST['email'] ?? ''));
    $d['no_hp'] = trim($_POST['no_hp'] ?? '');
    $d['role'] = $_POST['role'] ?? '';
    $pw = $_POST['password'] ?? '';
    if (mb_strlen($d['nama']) < 3) $err[] = 'Nama minimal 3 karakter.';
    if (!filter_var($d['email'], FILTER_VALIDATE_EMAIL)) $err[] = 'Email tidak valid.';
    if (!preg_match('/^(\+62|62|0)[0-9]{8,13}$/', $d['no_hp'])) $err[] = 'Nomor telepon tidak valid.';
    if (!in_array($d['role'], ['admin', 'pelanggan'], true)) $err[] = 'Role tidak valid.';
    if ($id === user()['id'] && $d['role'] !== 'admin') $err[] = 'Anda tidak dapat menurunkan role akun sendiri.';
    if (!$id && strlen($pw) < 6) $err[] = 'Password minimal 6 karakter.';
    if ($id && $pw !== '' && strlen($pw) < 6) $err[] = 'Password baru minimal 6 karakter.';
    if (!$err && q_val('SELECT COUNT(*) FROM users WHERE email = ? AND id_user <> ?', 'si', [$d['email'], $id]) > 0) $err[] = 'Email sudah digunakan.';
    if (!$err) {
        if ($id) {
            if ($pw !== '') q('UPDATE users SET nama=?, email=?, no_hp=?, role=?, password=? WHERE id_user=?', 'sssssi', [$d['nama'], $d['email'], $d['no_hp'], $d['role'], password_hash($pw, PASSWORD_DEFAULT), $id]);
            else q('UPDATE users SET nama=?, email=?, no_hp=?, role=? WHERE id_user=?', 'ssssi', [$d['nama'], $d['email'], $d['no_hp'], $d['role'], $id]);
            flash('success', 'Data pengguna diperbarui.');
        } else {
            q('INSERT INTO users (nama, email, password, no_hp, role) VALUES (?,?,?,?,?)', 'sssss', [$d['nama'], $d['email'], password_hash($pw, PASSWORD_DEFAULT), $d['no_hp'], $d['role']]);
            flash('success', 'Pengguna ditambahkan.');
        }
        redirect('admin/pengguna.php');
    }
}
$judul = $id ? 'Ubah Pengguna' : 'Tambah Pengguna';
include __DIR__ . '/../includes/header.php';
?>
<h2><?= e($judul) ?></h2>
<?php foreach ($err as $m): ?><div class="alert error"><?= e($m) ?></div><?php endforeach; ?>
<div class="panel" style="max-width:560px">
<form method="post"><?= csrf_field() ?><input type="hidden" name="id" value="<?= $id ?>">
  <label>Nama Lengkap</label><input name="nama" value="<?= e($d['nama']) ?>" required>
  <label>Email</label><input type="email" name="email" value="<?= e($d['email']) ?>" required>
  <label>No. Telepon</label><input name="no_hp" value="<?= e($d['no_hp']) ?>" required>
  <label>Role</label><select name="role"><option value="pelanggan" <?= $d['role'] === 'pelanggan' ? 'selected' : '' ?>>pelanggan</option><option value="admin" <?= $d['role'] === 'admin' ? 'selected' : '' ?>>admin</option></select>
  <label>Password <?= $id ? '(kosongkan jika tidak diubah)' : '' ?></label><input type="password" name="password" <?= $id ? '' : 'required' ?> minlength="6">
  <div class="actions" style="margin-top:16px"><button class="btn">Simpan</button><a class="btn out" href="pengguna.php">Batal</a></div>
</form></div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
