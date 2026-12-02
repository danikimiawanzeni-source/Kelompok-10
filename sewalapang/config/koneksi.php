<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
date_default_timezone_set('Asia/Jakarta');

define('BASE_URL', '/sewalapang');          // nama folder di htdocs
define('ROOT_PATH', dirname(__DIR__));
define('JAM_BUKA', 8);
define('JAM_TUTUP', 23);

$DB_HOST = 'localhost';
$DB_USER = 'root';
$DB_PASS = '';
$DB_NAME = 'sewalapang';

try {
    $db = new mysqli($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);
    $db->set_charset('utf8mb4');
} catch (Throwable $e) {
    die('Koneksi database gagal. Pastikan MySQL di XAMPP menyala dan database "sewalapang" sudah di-import.');
}

require_once __DIR__ . '/helpers.php';
