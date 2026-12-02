<?php
require_once __DIR__ . '/config/koneksi.php';
$hash = password_hash('password', PASSWORD_DEFAULT);
q("UPDATE users SET password = ? WHERE email IN ('admin@sewalapang.com','budi@gmail.com','siti@gmail.com')", 's', [$hash]);
echo 'Password akun demo direset menjadi "password". Segera hapus file setup.php.';
