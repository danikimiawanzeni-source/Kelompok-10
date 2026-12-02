-- =====================================================
-- Database SewaLapang (sesuai SRS Kelompok 10)
-- Import lewat phpMyAdmin (tab Import) atau: mysql -u root < sewalapang.sql
-- =====================================================
CREATE DATABASE IF NOT EXISTS sewalapang CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE sewalapang;

SET FOREIGN_KEY_CHECKS = 0;
DROP VIEW  IF EXISTS v_reservasi_detail;
DROP TABLE IF EXISTS pembayaran;
DROP TABLE IF EXISTS reservasi;
DROP TABLE IF EXISTS lapangan;
DROP TABLE IF EXISTS users;
SET FOREIGN_KEY_CHECKS = 1;

-- ---------- users ----------
CREATE TABLE users (
  id_user     INT UNSIGNED NOT NULL AUTO_INCREMENT,
  nama        VARCHAR(100) NOT NULL,
  email       VARCHAR(100) NOT NULL,
  password    VARCHAR(255) NOT NULL,
  no_hp       VARCHAR(20)  NOT NULL,
  role        ENUM('admin','pelanggan') NOT NULL DEFAULT 'pelanggan',
  created_at  TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id_user),
  UNIQUE KEY uq_users_email (email),
  KEY idx_users_role (role)
) ENGINE=InnoDB;

-- ---------- lapangan ----------
CREATE TABLE lapangan (
  id_lapangan    INT UNSIGNED NOT NULL AUTO_INCREMENT,
  nama_lapangan  VARCHAR(100) NOT NULL,
  jenis          ENUM('Futsal','Badminton') NOT NULL,
  nomor          VARCHAR(10)  NOT NULL,
  harga_per_jam  INT UNSIGNED NOT NULL,
  deskripsi      TEXT NULL,
  foto           VARCHAR(255) NULL,
  status         ENUM('Aktif','Nonaktif') NOT NULL DEFAULT 'Aktif',
  PRIMARY KEY (id_lapangan),
  UNIQUE KEY uq_lapangan_jenis_nomor (jenis, nomor),
  KEY idx_lapangan_status (status)
) ENGINE=InnoDB;

-- ---------- reservasi ----------
CREATE TABLE reservasi (
  id_reservasi      INT UNSIGNED NOT NULL AUTO_INCREMENT,
  kode_reservasi    VARCHAR(20) NOT NULL,
  id_user           INT UNSIGNED NOT NULL,
  id_lapangan       INT UNSIGNED NOT NULL,
  tanggal           DATE NOT NULL,
  jam_mulai         TIME NOT NULL,
  jam_selesai       TIME NOT NULL,
  durasi            TINYINT UNSIGNED NOT NULL,
  total_harga       INT UNSIGNED NOT NULL,
  status_reservasi  ENUM('Menunggu','Dikonfirmasi','Selesai','Dibatalkan') NOT NULL DEFAULT 'Menunggu',
  created_at        TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id_reservasi),
  UNIQUE KEY uq_reservasi_kode (kode_reservasi),
  KEY idx_reservasi_jadwal (id_lapangan, tanggal, jam_mulai, jam_selesai),
  KEY idx_reservasi_user (id_user),
  KEY idx_reservasi_status (status_reservasi),
  CONSTRAINT fk_reservasi_user     FOREIGN KEY (id_user)     REFERENCES users(id_user)        ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT fk_reservasi_lapangan FOREIGN KEY (id_lapangan) REFERENCES lapangan(id_lapangan) ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT chk_reservasi_jam CHECK (jam_selesai > jam_mulai)
) ENGINE=InnoDB;

-- ---------- pembayaran ----------
CREATE TABLE pembayaran (
  id_pembayaran  INT UNSIGNED NOT NULL AUTO_INCREMENT,
  id_reservasi   INT UNSIGNED NOT NULL,
  tanggal_bayar  DATETIME NULL,
  jumlah         INT UNSIGNED NOT NULL,
  metode         VARCHAR(30) NULL,
  bukti          VARCHAR(255) NULL,
  status         ENUM('Belum Bayar','Menunggu Validasi','Lunas','Ditolak') NOT NULL DEFAULT 'Belum Bayar',
  catatan        VARCHAR(255) NULL,
  PRIMARY KEY (id_pembayaran),
  UNIQUE KEY uq_pembayaran_reservasi (id_reservasi),
  KEY idx_pembayaran_status (status),
  CONSTRAINT fk_pembayaran_reservasi FOREIGN KEY (id_reservasi) REFERENCES reservasi(id_reservasi) ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB;

-- ---------- view untuk laporan & riwayat ----------
CREATE VIEW v_reservasi_detail AS
SELECT r.id_reservasi, r.kode_reservasi, r.tanggal, r.jam_mulai, r.jam_selesai, r.durasi,
       r.total_harga, r.status_reservasi, r.created_at,
       u.id_user, u.nama AS nama_pelanggan, u.email, u.no_hp,
       l.id_lapangan, l.nama_lapangan, l.jenis, l.nomor,
       p.id_pembayaran, p.status AS status_pembayaran, p.metode, p.bukti, p.tanggal_bayar, p.catatan
FROM reservasi r
JOIN users u ON u.id_user = r.id_user
JOIN lapangan l ON l.id_lapangan = r.id_lapangan
LEFT JOIN pembayaran p ON p.id_reservasi = r.id_reservasi;

-- ---------- data awal ----------
-- Password semua akun demo: "password"
-- (jika gagal login, buka http://localhost/sewalapang/setup.php untuk mereset)
INSERT INTO users (nama, email, password, no_hp, role) VALUES
('Administrator', 'admin@sewalapang.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '081200000001', 'admin'),
('Budi Santoso',  'budi@gmail.com',       '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '081200000002', 'pelanggan'),
('Siti Aminah',   'siti@gmail.com',       '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '081200000003', 'pelanggan');

INSERT INTO lapangan (nama_lapangan, jenis, nomor, harga_per_jam, deskripsi, status) VALUES
('Lapangan Futsal A',    'Futsal',    '1', 120000, 'Lantai vinyl standar, indoor, pencahayaan LED dan ruang ganti.', 'Aktif'),
('Lapangan Futsal B',    'Futsal',    '2', 100000, 'Lantai sintetis, indoor, cocok untuk latihan rutin dan sparring.', 'Aktif'),
('Lapangan Badminton 1', 'Badminton', '1',  50000, 'Lantai karpet standar BWF, indoor, 1 court dengan net standar.', 'Aktif'),
('Lapangan Badminton 2', 'Badminton', '2',  50000, 'Lantai karpet, indoor, 1 court, pencahayaan anti silau.', 'Aktif'),
('Lapangan Futsal C',    'Futsal',    '3',  90000, 'Sedang dalam perawatan lantai.', 'Nonaktif');

INSERT INTO reservasi (kode_reservasi, id_user, id_lapangan, tanggal, jam_mulai, jam_selesai, durasi, total_harga, status_reservasi) VALUES
('SL-DEMO0001', 2, 1, DATE_ADD(CURDATE(), INTERVAL 1 DAY), '19:00:00', '21:00:00', 2, 240000, 'Dikonfirmasi'),
('SL-DEMO0002', 3, 3, DATE_ADD(CURDATE(), INTERVAL 1 DAY), '16:00:00', '17:00:00', 1,  50000, 'Menunggu'),
('SL-DEMO0003', 2, 2, DATE_SUB(CURDATE(), INTERVAL 3 DAY), '18:00:00', '20:00:00', 2, 200000, 'Selesai'),
('SL-DEMO0004', 3, 4, DATE_ADD(CURDATE(), INTERVAL 2 DAY), '10:00:00', '12:00:00', 2, 100000, 'Menunggu');

INSERT INTO pembayaran (id_reservasi, tanggal_bayar, jumlah, metode, bukti, status, catatan) VALUES
(1, NOW(), 240000, 'Transfer BCA', NULL, 'Lunas', NULL),
(2, NOW(),  50000, 'QRIS',         NULL, 'Menunggu Validasi', NULL),
(3, DATE_SUB(NOW(), INTERVAL 4 DAY), 200000, 'Transfer BRI', NULL, 'Lunas', NULL),
(4, NULL,  100000, NULL,           NULL, 'Belum Bayar', NULL);
