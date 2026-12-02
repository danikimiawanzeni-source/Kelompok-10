<?php
require_once __DIR__ . '/../config/koneksi.php';
require_login('pelanggan');
$judul = 'Reservasi';

$lapList = q_all("SELECT * FROM lapangan WHERE status='Aktif' ORDER BY jenis, nomor");
$idl = (int)($_POST['id_lapangan'] ?? $_GET['lapangan'] ?? 0);
$tanggal = $_POST['tanggal'] ?? $_GET['tanggal'] ?? date('Y-m-d');
$mulai = (int)($_POST['jam_mulai'] ?? $_GET['jam_mulai'] ?? 18);
$selesai = (int)($_POST['jam_selesai'] ?? $_GET['jam_selesai'] ?? 19);
$lap = $idl ? q_one("SELECT * FROM lapangan WHERE id_lapangan = ? AND status='Aktif'", 'i', [$idl]) : null;
$err = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    if (!$lap) $err[] = 'Lapangan tidak valid atau sedang nonaktif.';
    if (!valid_tanggal($tanggal) || $tanggal < date('Y-m-d')) $err[] = 'Tanggal tidak valid atau sudah lewat.';
    if ($mulai < JAM_BUKA || $selesai > JAM_TUTUP || $selesai <= $mulai) $err[] = 'Jam tidak valid (operasional ' . sprintf('%02d:00–%02d:00', JAM_BUKA, JAM_TUTUP) . ', selesai harus setelah mulai).';
    if (!$err && $tanggal === date('Y-m-d') && $mulai <= (int)date('G')) $err[] = 'Jam mulai sudah lewat.';

    if (!$err) {
        $durasi = $selesai - $mulai;
        $total = $durasi * (int)$lap['harga_per_jam'];
        $m = jam_sql($mulai); $s = jam_sql($selesai);
        global $db;
        try {
            $db->begin_transaction();
            // kunci baris lapangan agar dua pemesan tidak lolos bersamaan (NFR-02)
            q('SELECT id_lapangan FROM lapangan WHERE id_lapangan = ? FOR UPDATE', 'i', [$idl]);
            if (cek_bentrok($idl, $tanggal, $m, $s)) {
                $db->rollback();
                $err[] = 'Jadwal bentrok dengan reservasi lain pada lapangan yang sama. Pilih jam lain.';   // FR-18
            } else {
                $kode = kode_reservasi();
                q("INSERT INTO reservasi (kode_reservasi, id_user, id_lapangan, tanggal, jam_mulai, jam_selesai, durasi, total_harga, status_reservasi)
                   VALUES (?,?,?,?,?,?,?,?, 'Menunggu')", 'siisssii',
                  [$kode, user()['id'], $idl, $tanggal, $m, $s, $durasi, $total]);
                $idr = $db->insert_id;
                q("INSERT INTO pembayaran (id_reservasi, jumlah, status) VALUES (?,?, 'Belum Bayar')", 'ii', [$idr, $total]);
                $db->commit();
                flash('success', "Reservasi $kode berhasil dibuat. Silakan lakukan pembayaran.");
                redirect('pelanggan/bayar.php?id=' . $idr);
            }
        } catch (Throwable $ex) {
            $db->rollback();
            $err[] = 'Terjadi kesalahan saat menyimpan reservasi. Coba lagi.';
        }
    }
}
include __DIR__ . '/../includes/header.php';
?>
<h2>Buat Reservasi</h2>
<?php foreach ($err as $m): ?><div class="alert error"><?= e($m) ?></div><?php endforeach; ?>
<div class="panel" style="max-width:640px">
<form method="post">
  <?= csrf_field() ?>
  <label>Lapangan</label>
  <select name="id_lapangan" required>
    <?php foreach ($lapList as $l): ?>
      <option value="<?= (int)$l['id_lapangan'] ?>" data-h="<?= (int)$l['harga_per_jam'] ?>" <?= $l['id_lapangan'] == $idl ? 'selected' : '' ?>><?= e($l['nama_lapangan']) ?> (<?= e($l['jenis']) ?>) — <?= rupiah($l['harga_per_jam']) ?>/jam</option>
    <?php endforeach; ?>
  </select>
  <div class="row">
    <div><label>Tanggal</label><input type="date" name="tanggal" min="<?= date('Y-m-d') ?>" value="<?= e($tanggal) ?>" required></div>
    <div><label>Jam Mulai</label><select id="jam_mulai" name="jam_mulai"><?= jam_options($mulai, JAM_BUKA, JAM_TUTUP - 1) ?></select></div>
    <div><label>Jam Selesai</label><select id="jam_selesai" name="jam_selesai"><?= jam_options($selesai, JAM_BUKA + 1, JAM_TUTUP) ?></select></div>
  </div>
  <input type="hidden" id="harga_per_jam" value="<?= (int)($lap['harga_per_jam'] ?? ($lapList[0]['harga_per_jam'] ?? 0)) ?>">
  <div id="total_preview"></div>
  <button class="btn" type="submit" style="margin-top:14px">Reservasi Sekarang</button>
  <a class="btn out" href="jadwal.php">Cek Jadwal Dulu</a>
</form>
</div>
<script>
// perbarui harga per jam saat lapangan diganti
document.querySelector('select[name=id_lapangan]').addEventListener('change', function () {
  document.getElementById('harga_per_jam').value = this.options[this.selectedIndex].dataset.h;
  document.getElementById('jam_mulai').dispatchEvent(new Event('change'));
});
</script>
<?php include __DIR__ . '/../includes/footer.php'; ?>
