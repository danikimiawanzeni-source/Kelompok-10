<?php
require_once __DIR__ . '/../config/koneksi.php';
if (is_login()) redirect(home_path());

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $id = trim($_POST['email'] ?? '');
    $pw = $_POST['password'] ?? '';
    if ($id === '' || $pw === '') {
        $error = 'Email dan password wajib diisi.';
    } else {
        $row = q_one('SELECT * FROM users WHERE email = ? LIMIT 1', 's', [$id]);
        if ($row && password_verify($pw, $row['password'])) {
            session_regenerate_id(true);
            $_SESSION['user'] = [
                'id' => (int)$row['id_user'], 'nama' => $row['nama'],
                'email' => $row['email'], 'role' => $row['role'],
            ];
            redirect(home_path());
        }
        $error = 'Email atau password salah.';   // FR-02
    }
}
$judul = 'Masuk';
include __DIR__ . '/../includes/header.php';
?>
<div class="auth-box">
  <h2>Masuk ke SewaLapang</h2>
  <?php if ($error): ?><div class="alert error"><?= e($error) ?></div><?php endif; ?>
  <form method="post" autocomplete="on">
    <?= csrf_field() ?>
    <label>Email</label>
    <input type="email" name="email" value="<?= e($_POST['email'] ?? '') ?>" required autofocus>
    <label>Password</label>
    <input type="password" name="password" required>
    <button class="btn block" type="submit">Masuk</button>
  </form>
  <p class="muted center">Belum punya akun? <a href="register.php">Daftar di sini</a></p>
  <p class="muted center small">Demo: admin@sewalapang.com / budi@gmail.com — password: <b>password</b></p>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
