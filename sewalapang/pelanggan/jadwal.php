<?php
require_once __DIR__ . '/../config/koneksi.php';
require_login('pelanggan');
$judul = 'Cek Jadwal';

$lapList = q_all("SELECT * FROM lapangan WHERE status='Aktif' ORDER BY jenis, nomor");
$idl = (int)($_GET['lapangan'] ?? ($lapList[0]['id_lapangan'] ?? 0));
$tanggal = $_GET['tanggal'] ?? date('Y-m-d');
$mulai = (int)($_GET['jam_mulai'] ?? 18);
$selesai = (int)($_GET['jam_selesai'] ?? 19);
$cek = isset($_GET['cek']);

$lap = $idl ? q_one("SELECT * FROM lapangan WHERE id_lapangan = ? AND status='Aktif'", 'i', [$idl]) : null;
$hasil = null; $slots = [];
if (!valid_tanggal($tanggal)) { $tanggal = date('Y-m-d'); }

if ($lap) {
    // peta jam terisi untuk tanggal terpilih
    $booked = q_all("SELECT jam_mulai, jam_selesai FROM reservasi
                     WHERE id_lapangan = ? AND tanggal = ? AND status_reservasi <> 'Dibatalkan'", 'is', [$idl, $tanggal]);
    for ($h = JAM_BUKA; $h < JAM_TUTUP; $h++) {
        $busy = false;
        foreach ($booked as $b) {
            if ((int)substr($b['jam_mulai'], 0, 2) <= $h && $h < (int)substr($b['jam_selesai'], 0, 2)) $busy = true;
        }
        $past = $tanggal < date('Y-m-d') || ($tanggal === date('Y-m-d') && $h <= (int)date('G'));
        $slots[$h] = $past ? 'past' : ($busy ? 'busy' : 'free');
    }
    if ($cek) {
        if ($tanggal < date('Y-m-d')) $hasil = ['bad', 'Tanggal sudah lewat.'];
        elseif ($selesai <= $mulai) $hasil = ['bad', 'Jam selesai harus lebih besar dari jam mulai.'];
        elseif ($mulai < JAM_BUKA || $selesai > JAM_TUTUP) $hasil = ['bad', 'Di luar jam operasional (' . sprintf('%02d:00–%02d:00', JAM_BUKA, JAM_TUTUP) . ').'];
        elseif ($tanggal === date('Y-m-d') && $mulai <= (int)date('G')) $hasil = ['bad', 'Jam mulai sudah lewat.'];
        elseif (cek_bentrok($idl, $tanggal, jam_sql($mulai), jam_sql($selesai))) $hasil = ['bad', 'Jadwal TIDAK tersedia (bentrok dengan reservasi lain).'];
        else {
            $d = $selesai - $mulai;
            $hasil = ['ok', 'Jadwal TERSEDIA. Total: ' . $d . ' jam × ' . rupiah($lap['harga_per_jam']) . ' = ' . rupiah($d * $lap['harga_per_jam'])];
        }
    }
}
include __DIR__ . '/../includes/header.php';
?>
<h2>Cek Jadwal Lapangan</h2>
<?php if (!$lapList): ?><div class="alert info">Belum ada lapangan aktif.</div><?php else: ?>
<div class="panel">
<form method="get">
  <div class="row">
    <div><label>Lapangan</label>
      <select name="lapangan"><?php foreach ($lapList as $l): ?>
        <option value="<?= (int)$l['id_lapangan'] ?>" <?= $l['id_lapangan'] == $idl ? 'selected' : '' ?>><?= e($l['nama_lapangan']) ?> (<?= e($l['jenis']) ?>) — <?= rupiah($l['harga_per_jam']) ?>/jam</option>
      <?php endforeach; ?></select></div>
    <div><label>Tanggal</label><input type="date" name="tanggal" min="<?= date('Y-m-d') ?>" value="<?= e($tanggal) ?>" required></div>
    <div><label>Jam Mulai</label><select id="jam_mulai" name="jam_mulai"><?= jam_options($mulai, JAM_BUKA, JAM_TUTUP - 1) ?></select></div>
    <div><label>Jam Selesai</label><select id="jam_selesai" name="jam_selesai"><?= jam_options($selesai, JAM_BUKA + 1, JAM_TUTUP) ?></select></div>
  </div>
  <input type="hidden" id="harga_per_jam" value="<?= (int)($lap['harga_per_jam'] ?? 0) ?>">
  <div id="total_preview"></div>
  <button class="btn" name="cek" value="1" type="submit" style="margin-top:12px">Cek Ketersediaan</button>
</form>
</div>

<?php if ($hasil): ?>
  <div class="alert <?= $hasil[0] === 'ok' ? 'success' : 'error' ?>"><?= e($hasil[1]) ?>
  <?php if ($hasil[0] === 'ok'): ?>
    <div style="margin-top:10px"><a class="btn small" href="reservasi.php?lapangan=<?= $idl ?>&tanggal=<?= e($tanggal) ?>&jam_mulai=<?= $mulai ?>&jam_selesai=<?= $selesai ?>">Lanjut Reservasi →</a></div>
  <?php endif; ?></div>
<?php endif; ?>

<?php if ($lap): ?>
<h2>Ketersediaan <?= e($lap['nama_lapangan']) ?> — <?= tgl($tanggal) ?></h2>
<div class="slots">
<?php foreach ($slots as $h => $s): ?>
  <div class="slot <?= $s ?>"><?= sprintf('%02d:00', $h) ?> · <?= ['free' => 'Kosong', 'busy' => 'Terisi', 'past' => 'Lewat'][$s] ?></div>
<?php endforeach; ?>
</div>
<?php endif; endif; ?>
<?php include __DIR__ . '/../includes/footer.php'; ?>
