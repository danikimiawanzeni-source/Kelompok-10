<?php
// ---------- Query helper (prepared statement) ----------
function q(string $sql, string $types = '', array $params = []): mysqli_stmt {
    global $db;
    $st = $db->prepare($sql);
    if ($types !== '') {
        $st->bind_param($types, ...$params);
    }
    $st->execute();
    return $st;
}
function q_all(string $sql, string $types = '', array $params = []): array {
    return q($sql, $types, $params)->get_result()->fetch_all(MYSQLI_ASSOC);
}
function q_one(string $sql, string $types = '', array $params = []): ?array {
    return q($sql, $types, $params)->get_result()->fetch_assoc() ?: null;
}
function q_val(string $sql, string $types = '', array $params = []) {
    $r = q($sql, $types, $params)->get_result()->fetch_row();
    return $r ? $r[0] : null;
}

// ---------- Output & format ----------
function e($s): string { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
function rupiah($n): string { return 'Rp ' . number_format((float)$n, 0, ',', '.'); }
function tgl($d): string {
    $bulan = ['', 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
    $t = strtotime($d);
    return date('d', $t) . ' ' . $bulan[(int)date('n', $t)] . ' ' . date('Y', $t);
}
function jam($t): string { return substr($t, 0, 5); }
function redirect(string $path): void {
    header('Location: ' . BASE_URL . '/' . ltrim($path, '/'));
    exit;
}
function badge(string $status): string {
    $map = [
        'Lunas' => 'ok', 'Dikonfirmasi' => 'ok', 'Selesai' => 'info', 'Aktif' => 'ok',
        'Menunggu' => 'warn', 'Menunggu Validasi' => 'warn',
        'Belum Bayar' => 'gray', 'Nonaktif' => 'gray',
        'Ditolak' => 'bad', 'Dibatalkan' => 'bad',
    ];
    return '<span class="badge ' . ($map[$status] ?? 'gray') . '">' . e($status) . '</span>';
}

// ---------- Flash message ----------
function flash(string $type, string $msg): void { $_SESSION['flash'] = [$type, $msg]; }
function flash_show(): string {
    if (empty($_SESSION['flash'])) return '';
    [$t, $m] = $_SESSION['flash'];
    unset($_SESSION['flash']);
    return '<div class="alert ' . e($t) . '">' . e($m) . '</div>';
}

// ---------- CSRF ----------
function csrf_token(): string {
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf'];
}
function csrf_field(): string { return '<input type="hidden" name="csrf" value="' . csrf_token() . '">'; }
function csrf_check(): void {
    if (!hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')) {
        http_response_code(419);
        die('Sesi formulir tidak valid. Silakan kembali dan muat ulang halaman.');
    }
}

// ---------- Auth & role ----------
function user(): ?array { return $_SESSION['user'] ?? null; }
function is_login(): bool { return isset($_SESSION['user']); }
function require_login(?string $role = null): void {
    if (!is_login()) {
        flash('error', 'Silakan login terlebih dahulu.');
        redirect('auth/login.php');
    }
    if ($role !== null && user()['role'] !== $role) {
        http_response_code(403);
        flash('error', 'Anda tidak memiliki akses ke halaman tersebut.');
        redirect(user()['role'] === 'admin' ? 'admin/dashboard.php' : 'pelanggan/dashboard.php');
    }
}
function home_path(): string {
    return is_login() && user()['role'] === 'admin' ? 'admin/dashboard.php' : 'pelanggan/dashboard.php';
}

// ---------- Logika reservasi ----------
// Reservasi berstatus Dibatalkan tidak lagi memblokir jadwal.
function cek_bentrok(int $id_lapangan, string $tanggal, string $mulai, string $selesai, int $exclude = 0): bool {
    $n = q_val(
        "SELECT COUNT(*) FROM reservasi
         WHERE id_lapangan = ? AND tanggal = ? AND status_reservasi <> 'Dibatalkan'
           AND jam_mulai < ? AND jam_selesai > ? AND id_reservasi <> ?",
        'isssi', [$id_lapangan, $tanggal, $selesai, $mulai, $exclude]
    );
    return (int)$n > 0;
}
function jam_sql(int $h): string { return sprintf('%02d:00:00', $h); }
function valid_tanggal(string $d): bool {
    $x = DateTime::createFromFormat('Y-m-d', $d);
    return $x && $x->format('Y-m-d') === $d;
}
function jam_options(int $selected = 0, int $from = JAM_BUKA, int $to = JAM_TUTUP): string {
    $o = '';
    for ($h = $from; $h <= $to; $h++) {
        $o .= '<option value="' . $h . '"' . ($h === $selected ? ' selected' : '') . '>' . sprintf('%02d:00', $h) . '</option>';
    }
    return $o;
}
function kode_reservasi(): string {
    do {
        $kode = 'SL' . date('ymd') . '-' . strtoupper(substr(bin2hex(random_bytes(3)), 0, 4));
    } while (q_val('SELECT COUNT(*) FROM reservasi WHERE kode_reservasi = ?', 's', [$kode]) > 0);
    return $kode;
}

// ---------- Upload file aman ----------
// Mengembalikan nama file tersimpan, atau string error diawali "ERR:"
function upload_file(array $f, string $folder, array $allowed, int $maxBytes = 2097152): ?string {
    if (($f['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) return null;
    if ($f['error'] !== UPLOAD_ERR_OK) return 'ERR:Upload gagal (kode ' . $f['error'] . ').';
    if ($f['size'] > $maxBytes) return 'ERR:Ukuran file maksimal ' . ($maxBytes / 1048576) . ' MB.';
    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($f['tmp_name']);
    if (!isset($allowed[$mime])) return 'ERR:Tipe file tidak diizinkan.';
    $nama = bin2hex(random_bytes(10)) . '.' . $allowed[$mime];
    $dir = ROOT_PATH . '/uploads/' . $folder;
    if (!is_dir($dir)) mkdir($dir, 0755, true);
    if (!move_uploaded_file($f['tmp_name'], $dir . '/' . $nama)) return 'ERR:File gagal disimpan.';
    return $nama;
}
const MIME_GAMBAR = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
const MIME_BUKTI  = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp', 'application/pdf' => 'pdf'];
