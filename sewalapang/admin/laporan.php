<?php
require_once __DIR__ . '/../config/koneksi.php';
require_login('admin');
$judul = 'Laporan Reservasi';

$dari = $_GET['dari'] ?? ''; $sampai = $_GET['sampai'] ?? '';
$bulan = (int)($_GET['bulan'] ?? 0); $tahun = (int)($_GET['tahun'] ?? 0);
$jenis = $_GET['jenis'] ?? ''; $sbayar = $_GET['status_pembayaran'] ?? ''; $sres = $_GET['status_reservasi'] ?? '';

$w = ['1=1']; $t = ''; $p = [];
if (valid_tanggal($dari)) { $w[] = 'tanggal >= ?'; $t .= 's'; $p[] = $dari; }
if (valid_tanggal($sampai)) { $w[] = 'tanggal <= ?'; $t .= 's'; $p[] = $sampai; }
if ($bulan >= 1 && $bulan <= 12) { $w[] = 'MONTH(tanggal) = ?'; $t .= 'i'; $p[] = $bulan; }
if ($tahun >= 2000 && $tahun <= 2100) { $w[] = 'YEAR(tanggal) = ?'; $t .= 'i'; $p[] = $tahun; }
if (in_array($jenis, ['Futsal', 'Badminton'], true)) { $w[] = 'jenis = ?'; $t .= 's'; $p[] = $jenis; }
if (in_array($sbayar, ['Belum Bayar', 'Menunggu Validasi', 'Lunas', 'Ditolak'], true)) { $w[] = 'status_pembayaran = ?'; $t .= 's'; $p[] = $sbayar; }
if (in_array($sres, ['Menunggu', 'Dikonfirmasi', 'Selesai', 'Dibatalkan'], true)) { $w[] = 'status_reservasi = ?'; $t .= 's'; $p[] = $sres; }
$list = q_all('SELECT * FROM v_reservasi_detail WHERE ' . implode(' AND ', $w) . ' ORDER BY tanggal, jam_mulai', $t, $p);

$jml = count($list); $pendapatan = 0; $jam = 0;
foreach ($list as $r) { if ($r['status_pembayaran'] === 'Lunas' && $r['status_reservasi'] !== 'Dibatalkan') { $pendapatan += $r['total_harga']; } if ($r['status_reservasi'] !== 'Dibatalkan') $jam += $r['durasi']; }
$namaBulan = ['', 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
include __DIR__ . '/../includes/header.php';
?>
<div class="head no-print"><h2>Laporan Reservasi</h2><button class="btn" onclick="window.print()">🖨 Cetak Laporan</button></div>
<form class="filters no-print" method="get">
  <div><label>Dari tanggal</label><input type="date" name="dari" value="<?= e($dari) ?>"></div>
  <div><label>Sampai tanggal</label><input type="date" name="sampai" value="<?= e($sampai) ?>"></div>
  <div><label>Bulan</label><select name="bulan"><option value="0">Semua</option><?php for ($i = 1; $i <= 12; $i++): ?><option value="<?= $i ?>" <?= $bulan === $i ? 'selected' : '' ?>><?= $namaBulan[$i] ?></option><?php endfor; ?></select></div>
  <div><label>Tahun</label><input type="number" name="tahun" min="2000" max="2100" value="<?= $tahun ?: '' ?>" placeholder="<?= date('Y') ?>"></div>
  <div><label>Jenis</label><select name="jenis"><option value="">Semua</option><option <?= $jenis === 'Futsal' ? 'selected' : '' ?>>Futsal</option><option <?= $jenis === 'Badminton' ? 'selected' : '' ?>>Badminton</option></select></div>
  <div><label>Status Pembayaran</label><select name="status_pembayaran"><option value="">Semua</option><?php foreach (['Belum Bayar', 'Menunggu Validasi', 'Lunas', 'Ditolak'] as $s): ?><option <?= $sbayar === $s ? 'selected' : '' ?>><?= $s ?></option><?php endforeach; ?></select></div>
  <div><label>Status Reservasi</label><select name="status_reservasi"><option value="">Semua</option><?php foreach (['Menunggu', 'Dikonfirmasi', 'Selesai', 'Dibatalkan'] as $s): ?><option <?= $sres === $s ? 'selected' : '' ?>><?= $s ?></option><?php endforeach; ?></select></div>
  <div style="flex:0 0 auto"><button class="btn">Tampilkan</button> <a class="btn out" href="laporan.php">Reset</a></div>
</form>

<div style="display:none" class="print-title"></div>
<h3 style="margin:6px 0">SewaLapang — Laporan Reservasi <small class="muted">(dicetak <?= date('d/m/Y H:i') ?>)</small></h3>
<div class="stats">
  <div class="stat"><b><?= $jml ?></b><span>Jumlah reservasi</span></div>
  <div class="stat"><b><?= (int)$jam ?></b><span>Total jam terpakai</span></div>
  <div class="stat"><b><?= rupiah($pendapatan) ?></b><span>Pendapatan (lunas)</span></div>
</div>
<div class="table-wrap"><table>
<tr><th>No</th><th>Kode</th><th>Tanggal</th><th>Pelanggan</th><th>Lapangan</th><th>Jam</th><th>Durasi</th><th>Total</th><th>Reservasi</th><th>Pembayaran</th></tr>
<?php foreach ($list as $i => $r): ?>
<tr><td><?= $i + 1 ?></td><td><?= e($r['kode_reservasi']) ?></td><td><?= tgl($r['tanggal']) ?></td><td><?= e($r['nama_pelanggan']) ?></td>
<td><?= e($r['nama_lapangan']) ?></td><td><?= jam($r['jam_mulai']) ?>–<?= jam($r['jam_selesai']) ?></td><td><?= (int)$r['durasi'] ?> jam</td>
<td><?= rupiah($r['total_harga']) ?></td><td><?= e($r['status_reservasi']) ?></td><td><?= e($r['status_pembayaran'] ?? 'Belum Bayar') ?></td></tr>
<?php endforeach; if (!$list): ?><tr><td colspan="10" class="muted center">Tidak ada data untuk filter ini.</td></tr><?php endif; ?>
</table></div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
