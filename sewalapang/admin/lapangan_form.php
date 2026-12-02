<?php
require_once __DIR__ . '/../config/koneksi.php';
require_login('admin');

$id = (int)($_GET['id'] ?? $_POST['id'] ?? 0);
$row = $id ? q_one('SELECT * FROM lapangan WHERE id_lapangan = ?', 'i', [$id]) : null;
if ($id && !$row) { flash('error', 'Lapangan tidak ditemukan.'); redirect('admin/lapangan.php'); }
$d = $row ?: ['nama_lapangan' => '', 'jenis' => 'Futsal', 'nomor' => '', 'harga_per_jam' => '', 'deskripsi' => '', 'foto' => null, 'status' => 'Aktif'];
$err = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $d['nama_lapangan'] = trim($_POST['nama_lapangan'] ?? '');
    $d['jenis'] = $_POST['jenis'] ?? '';
    $d['nomor'] = trim($_POST['nomor'] ?? '');
    $d['harga_per_jam'] = $_POST['harga_per_jam'] ?? '';
    $d['deskripsi'] = trim($_POST['deskripsi'] ?? '');
    $d['status'] = $_POST['status'] ?? '';

    if ($d['nama_lapangan'] === '' || mb_strlen($d['nama_lapangan']) > 100) $err[] = 'Nama lapangan wajib diisi (maks 100 karakter).';
    if (!in_array($d['jenis'], ['Futsal', 'Badminton'], true)) $err[] = 'Jenis tidak valid.';
    if ($d['nomor'] === '' || mb_strlen($d['nomor']) > 10) $err[] = 'Nomor lapangan wajib diisi (maks 10 karakter).';
    if (!ctype_digit((string)$d['harga_per_jam']) || (int)$d['harga_per_jam'] < 1000) $err[] = 'Harga per jam harus angka minimal 1000.';
    if (!in_array($d['status'], ['Aktif', 'Nonaktif'], true)) $err[] = 'Status tidak valid.';
    if (!$err && q_val('SELECT COUNT(*) FROM lapangan WHERE jenis = ? AND nomor = ? AND id_lapangan <> ?', 'ssi', [$d['jenis'], $d['nomor'], $id]) > 0) {
        $err[] = 'Nomor lapangan untuk jenis tersebut sudah ada.';
    }
    $foto = $row['foto'] ?? null;
    if (!$err && !empty($_FILES['foto']['name'])) {
        $up = upload_file($_FILES['foto'], 'lapangan', MIME_GAMBAR);
        if ($up && str_starts_with($up, 'ERR:')) $err[] = substr($up, 4);
        elseif ($up) {
            if ($foto && is_file(ROOT_PATH . '/uploads/lapangan/' . $foto)) @unlink(ROOT_PATH . '/uploads/lapangan/' . $foto);
            $foto = $up;
        }
    }
    if (!$err) {
        $harga = (int)$d['harga_per_jam'];
        if ($id) {
            q('UPDATE lapangan SET nama_lapangan=?, jenis=?, nomor=?, harga_per_jam=?, deskripsi=?, foto=?, status=? WHERE id_lapangan=?',
              'sssisssi', [$d['nama_lapangan'], $d['jenis'], $d['nomor'], $harga, $d['deskripsi'], $foto, $d['status'], $id]);
            flash('success', 'Data lapangan diperbarui.');
        } else {
            q('INSERT INTO lapangan (nama_lapangan, jenis, nomor, harga_per_jam, deskripsi, foto, status) VALUES (?,?,?,?,?,?,?)',
              'sssisss', [$d['nama_lapangan'], $d['jenis'], $d['nomor'], $harga, $d['deskripsi'], $foto, $d['status']]);
            flash('success', 'Lapangan baru ditambahkan.');
        }
        redirect('admin/lapangan.php');
    }
    $d['foto'] = $row['foto'] ?? null;
}
$judul = $id ? 'Ubah Lapangan' : 'Tambah Lapangan';
include __DIR__ . '/../includes/header.php';
?>
<h2><?= e($judul) ?></h2>
<?php foreach ($err as $m): ?><div class="alert error"><?= e($m) ?></div><?php endforeach; ?>
<div class="panel" style="max-width:640px">
<form method="post" enctype="multipart/form-data">
  <?= csrf_field() ?><input type="hidden" name="id" value="<?= $id ?>">
  <label>Nama Lapangan</label><input name="nama_lapangan" value="<?= e($d['nama_lapangan']) ?>" required maxlength="100">
  <div class="row">
    <div><label>Jenis</label><select name="jenis"><?php foreach (['Futsal', 'Badminton'] as $j): ?><option <?= $d['jenis'] === $j ? 'selected' : '' ?>><?= $j ?></option><?php endforeach; ?></select></div>
    <div><label>Nomor</label><input name="nomor" value="<?= e($d['nomor']) ?>" required maxlength="10"></div>
    <div><label>Harga per Jam (Rp)</label><input type="number" name="harga_per_jam" min="1000" step="1000" value="<?= e($d['harga_per_jam']) ?>" required></div>
  </div>
  <label>Deskripsi</label><textarea name="deskripsi" rows="3"><?= e($d['deskripsi']) ?></textarea>
  <label>Foto (JPG/PNG/WEBP, maks 2 MB)</label>
  <?php if ($d['foto']): ?><img src="<?= BASE_URL ?>/uploads/lapangan/<?= e($d['foto']) ?>" alt="" width="140" style="border-radius:8px;display:block;margin-bottom:6px"><?php endif; ?>
  <input type="file" name="foto" accept=".jpg,.jpeg,.png,.webp">
  <label>Status</label><select name="status"><?php foreach (['Aktif', 'Nonaktif'] as $s): ?><option <?= $d['status'] === $s ? 'selected' : '' ?>><?= $s ?></option><?php endforeach; ?></select>
  <div class="actions" style="margin-top:16px"><button class="btn" type="submit">Simpan</button><a class="btn out" href="lapangan.php">Batal</a></div>
</form>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
