<?php
require_once __DIR__ . '/../config/koneksi.php';
if (is_login()) redirect(home_path());

$err = [];
$in = ['nama' => '', 'email' => '', 'no_hp' => ''];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $in['nama']  = trim($_POST['nama'] ?? '');
    $in['email'] = strtolower(trim($_POST['email'] ?? ''));
    $in['no_hp'] = trim($_POST['no_hp'] ?? '');
    $pw  = $_POST['password'] ?? '';
    $pw2 = $_POST['password2'] ?? '';

    if (mb_strlen($in['nama']) < 3 || mb_strlen($in['nama']) > 100) $err[] = 'Nama lengkap 3-100 karakter.';
    if (!filter_var($in['email'], FILTER_VALIDATE_EMAIL)) $err[] = 'Format email tidak valid.';
    if (!preg_match('/^(\+62|62|0)[0-9]{8,13}$/', $in['no_hp'])) $err[] = 'Nomor telepon tidak valid (contoh: 081234567890).';
    if (strlen($pw) < 6) $err[] = 'Password minimal 6 karakter.';
    if ($pw !== $pw2) $err[] = 'Konfirmasi password tidak cocok.';
    if (!$err && q_val('SELECT COUNT(*) FROM users WHERE email = ?', 's', [$in['email']]) > 0) {
        $err[] = 'Email sudah terdaftar.';   // FR-05
    }
    if (!$err) {
        q("INSERT INTO users (nama, email, password, no_hp, role) VALUES (?,?,?,?, 'pelanggan')",
          'ssss', [$in['nama'], $in['email'], password_hash($pw, PASSWORD_DEFAULT), $in['no_hp']]);
        flash('success', 'Registrasi berhasil. Silakan login.');
        redirect('auth/login.php');
    }
}
$judul = 'Daftar';
include __DIR__ . '/../includes/header.php';
?>
<div class="auth-box">
  <h2>Daftar Akun Pelanggan</h2>
  <?php foreach ($err as $m): ?><div class="alert error"><?= e($m) ?></div><?php endforeach; ?>
  <form method="post">
    <?= csrf_field() ?>
    <label>Nama Lengkap</label>
    <input type="text" name="nama" value="<?= e($in['nama']) ?>" required maxlength="100">
    <label>Email</label>
    <input type="email" name="email" value="<?= e($in['email']) ?>" required>
    <label>No. Telepon</label>
    <input type="tel" name="no_hp" value="<?= e($in['no_hp']) ?>" required>
    <label>Password</label>
    <input type="password" name="password" required minlength="6">
    <label>Konfirmasi Password</label>
    <input type="password" name="password2" required minlength="6">
    <button class="btn block" type="submit">Daftar</button>
  </form>
  <p class="muted center">Sudah punya akun? <a href="login.php">Masuk</a></p>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
