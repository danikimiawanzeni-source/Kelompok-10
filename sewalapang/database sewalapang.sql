-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 03 Des 2026 pada 03.18
-- Versi server: 10.4.32-MariaDB
-- Versi PHP: 8.1.25

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `sewalapang`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `lapangan`
--

CREATE TABLE `lapangan` (
  `id_lapangan` int(10) UNSIGNED NOT NULL,
  `nama_lapangan` varchar(100) NOT NULL,
  `jenis` enum('Futsal','Badminton') NOT NULL,
  `nomor` varchar(10) NOT NULL,
  `harga_per_jam` int(10) UNSIGNED NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `foto` varchar(255) DEFAULT NULL,
  `status` enum('Aktif','Nonaktif') NOT NULL DEFAULT 'Aktif'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `lapangan`
--

INSERT INTO `lapangan` (`id_lapangan`, `nama_lapangan`, `jenis`, `nomor`, `harga_per_jam`, `deskripsi`, `foto`, `status`) VALUES
(1, 'Lapangan Futsal B', 'Badminton', '7', 130000, 'Lantai vinyl standar, indoor, pencahayaan LED dan ruang ganti.', NULL, 'Aktif'),
(2, 'Lapangan Futsal B', 'Futsal', '2', 100000, 'Lantai sintetis, indoor, cocok untuk latihan rutin dan sparring.', NULL, 'Aktif'),
(3, 'Lapangan Badminton 1', 'Badminton', '1', 50000, 'Lantai karpet standar BWF, indoor, 1 court dengan net standar.', NULL, 'Aktif'),
(4, 'Lapangan Badminton 2', 'Badminton', '2', 50000, 'Lantai karpet, indoor, 1 court, pencahayaan anti silau.', NULL, 'Aktif'),
(5, 'Lapangan Futsal C', 'Futsal', '3', 90000, 'Sedang dalam perawatan lantai.', NULL, 'Nonaktif');

-- --------------------------------------------------------

--
-- Struktur dari tabel `pembayaran`
--

CREATE TABLE `pembayaran` (
  `id_pembayaran` int(10) UNSIGNED NOT NULL,
  `id_reservasi` int(10) UNSIGNED NOT NULL,
  `tanggal_bayar` datetime DEFAULT NULL,
  `jumlah` int(10) UNSIGNED NOT NULL,
  `metode` varchar(30) DEFAULT NULL,
  `bukti` varchar(255) DEFAULT NULL,
  `status` enum('Belum Bayar','Menunggu Validasi','Lunas','Ditolak') NOT NULL DEFAULT 'Belum Bayar',
  `catatan` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `pembayaran`
--

INSERT INTO `pembayaran` (`id_pembayaran`, `id_reservasi`, `tanggal_bayar`, `jumlah`, `metode`, `bukti`, `status`, `catatan`) VALUES
(1, 1, '2026-11-13 16:28:51', 240000, 'Transfer BCA', NULL, 'Lunas', NULL),
(2, 2, '2026-11-13 16:28:51', 50000, 'QRIS', NULL, 'Lunas', NULL),
(3, 3, '2026-11-09 16:28:51', 200000, 'Transfer BRI', NULL, 'Lunas', NULL),
(4, 4, NULL, 100000, NULL, NULL, 'Belum Bayar', NULL),
(5, 5, '2026-11-13 16:35:05', 50000, 'Transfer BCA', '6b8341b64ba62354b801.pdf', 'Lunas', NULL),
(6, 6, '2026-12-02 18:15:11', 100000, 'Transfer BCA', 'b43e3194a9ec85c0b97f.jpg', 'Lunas', NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `reservasi`
--

CREATE TABLE `reservasi` (
  `id_reservasi` int(10) UNSIGNED NOT NULL,
  `kode_reservasi` varchar(20) NOT NULL,
  `id_user` int(10) UNSIGNED NOT NULL,
  `id_lapangan` int(10) UNSIGNED NOT NULL,
  `tanggal` date NOT NULL,
  `jam_mulai` time NOT NULL,
  `jam_selesai` time NOT NULL,
  `durasi` tinyint(3) UNSIGNED NOT NULL,
  `total_harga` int(10) UNSIGNED NOT NULL,
  `status_reservasi` enum('Menunggu','Dikonfirmasi','Selesai','Dibatalkan') NOT NULL DEFAULT 'Menunggu',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ;

--
-- Dumping data untuk tabel `reservasi`
--

INSERT INTO `reservasi` (`id_reservasi`, `kode_reservasi`, `id_user`, `id_lapangan`, `tanggal`, `jam_mulai`, `jam_selesai`, `durasi`, `total_harga`, `status_reservasi`, `created_at`) VALUES
(1, 'SL-DEMO0001', 2, 1, '2026-11-14', '19:00:00', '21:00:00', 2, 240000, 'Dikonfirmasi', '2026-11-13 09:28:51'),
(2, 'SL-DEMO0002', 3, 3, '2026-11-14', '16:00:00', '17:00:00', 1, 50000, 'Dikonfirmasi', '2026-11-13 09:28:51'),
(3, 'SL-DEMO0003', 2, 2, '2026-11-10', '18:00:00', '20:00:00', 2, 200000, 'Selesai', '2026-11-13 09:28:51'),
(4, 'SL-DEMO0004', 3, 4, '2026-11-15', '10:00:00', '12:00:00', 2, 100000, 'Menunggu', '2026-11-13 09:28:51'),
(5, 'SL261113-A6DA', 5, 3, '2026-11-13', '18:00:00', '19:00:00', 1, 50000, 'Dikonfirmasi', '2026-11-13 09:34:06'),
(6, 'SL261202-31F3', 6, 2, '2026-12-02', '19:00:00', '20:00:00', 1, 100000, 'Dikonfirmasi', '2026-12-02 11:14:45');

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id_user` int(10) UNSIGNED NOT NULL,
  `nama` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `no_hp` varchar(20) NOT NULL,
  `role` enum('admin','pelanggan') NOT NULL DEFAULT 'pelanggan',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id_user`, `nama`, `email`, `password`, `no_hp`, `role`, `created_at`) VALUES
(1, 'Administrator', 'admin@sewalapang.com', '$2y$10$crnkkFyuYozVDwALvBPNPepAukZ6PMcZgUdasLElFZKrzq4kavqfG', '081200000001', 'admin', '2026-11-13 09:28:51'),
(2, 'Budi Santoso', 'budi@gmail.com', '$2y$10$crnkkFyuYozVDwALvBPNPepAukZ6PMcZgUdasLElFZKrzq4kavqfG', '081200000002', 'pelanggan', '2026-11-13 09:28:51'),
(3, 'Siti Aminah', 'siti@gmail.com', '$2y$10$crnkkFyuYozVDwALvBPNPepAukZ6PMcZgUdasLElFZKrzq4kavqfG', '081200000003', 'pelanggan', '2026-11-13 09:28:51'),
(4, 'Khaerunisa Aini', 'ainikhaerunisa49@gmail.com', '$2y$10$MTpZ2OYxdlLx37GRpNPoHuf9XoadteZGEEq7YAFtT6iEIzy4nrmVi', '09876543456789', 'pelanggan', '2026-11-13 09:31:55'),
(5, 'kontol', 'kontol@gmail.com', '$2y$10$eV/pn4fvUm/pBnk246nYfuemtmXPwYBlD8uZ2X8OYQXktMofnLZcu', '0878666776', 'pelanggan', '2026-11-13 09:33:05'),
(6, 'arul', 'arul77@gmail.com', '$2y$10$vlHtItf4P.ikmtG/.7MurOMEu/6GTj6OmYV7UGSvxnJPMflONhC4e', '0878666776', 'pelanggan', '2026-12-02 10:08:11'),
(7, 'pelanggan1', 'pelanngan1@gmail.com', '$2y$10$ZjJ5qGKg84opX13ujVZpnejaCyVg/22VRSeFQPQdrJBjGlncpCYgu', '089737636', 'pelanggan', '2026-12-03 02:16:12'),
(8, 'pelanggan2', 'pelanngan2@gmail.com', '$2y$10$nQ3IubXH1VMZtppJq1PUWOV9pPvNzGTCICw8o8zD.W6/6nPR2R1wC', '09876543456789', 'pelanggan', '2026-12-03 02:17:12');

-- --------------------------------------------------------

--
-- Stand-in struktur untuk tampilan `v_reservasi_detail`
-- (Lihat di bawah untuk tampilan aktual)
--
CREATE TABLE `v_reservasi_detail` (
`id_reservasi` int(10) unsigned
,`kode_reservasi` varchar(20)
,`tanggal` date
,`jam_mulai` time
,`jam_selesai` time
,`durasi` tinyint(3) unsigned
,`total_harga` int(10) unsigned
,`status_reservasi` enum('Menunggu','Dikonfirmasi','Selesai','Dibatalkan')
,`created_at` timestamp
,`id_user` int(10) unsigned
,`nama_pelanggan` varchar(100)
,`email` varchar(100)
,`no_hp` varchar(20)
,`id_lapangan` int(10) unsigned
,`nama_lapangan` varchar(100)
,`jenis` enum('Futsal','Badminton')
,`nomor` varchar(10)
,`id_pembayaran` int(10) unsigned
,`status_pembayaran` enum('Belum Bayar','Menunggu Validasi','Lunas','Ditolak')
,`metode` varchar(30)
,`bukti` varchar(255)
,`tanggal_bayar` datetime
,`catatan` varchar(255)
);

-- --------------------------------------------------------

--
-- Struktur untuk view `v_reservasi_detail`
--
DROP TABLE IF EXISTS `v_reservasi_detail`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `v_reservasi_detail`  AS SELECT `r`.`id_reservasi` AS `id_reservasi`, `r`.`kode_reservasi` AS `kode_reservasi`, `r`.`tanggal` AS `tanggal`, `r`.`jam_mulai` AS `jam_mulai`, `r`.`jam_selesai` AS `jam_selesai`, `r`.`durasi` AS `durasi`, `r`.`total_harga` AS `total_harga`, `r`.`status_reservasi` AS `status_reservasi`, `r`.`created_at` AS `created_at`, `u`.`id_user` AS `id_user`, `u`.`nama` AS `nama_pelanggan`, `u`.`email` AS `email`, `u`.`no_hp` AS `no_hp`, `l`.`id_lapangan` AS `id_lapangan`, `l`.`nama_lapangan` AS `nama_lapangan`, `l`.`jenis` AS `jenis`, `l`.`nomor` AS `nomor`, `p`.`id_pembayaran` AS `id_pembayaran`, `p`.`status` AS `status_pembayaran`, `p`.`metode` AS `metode`, `p`.`bukti` AS `bukti`, `p`.`tanggal_bayar` AS `tanggal_bayar`, `p`.`catatan` AS `catatan` FROM (((`reservasi` `r` join `users` `u` on(`u`.`id_user` = `r`.`id_user`)) join `lapangan` `l` on(`l`.`id_lapangan` = `r`.`id_lapangan`)) left join `pembayaran` `p` on(`p`.`id_reservasi` = `r`.`id_reservasi`)) ;

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `lapangan`
--
ALTER TABLE `lapangan`
  ADD PRIMARY KEY (`id_lapangan`),
  ADD UNIQUE KEY `uq_lapangan_jenis_nomor` (`jenis`,`nomor`),
  ADD KEY `idx_lapangan_status` (`status`);

--
-- Indeks untuk tabel `pembayaran`
--
ALTER TABLE `pembayaran`
  ADD PRIMARY KEY (`id_pembayaran`),
  ADD UNIQUE KEY `uq_pembayaran_reservasi` (`id_reservasi`),
  ADD KEY `idx_pembayaran_status` (`status`);

--
-- Indeks untuk tabel `reservasi`
--
ALTER TABLE `reservasi`
  ADD PRIMARY KEY (`id_reservasi`),
  ADD UNIQUE KEY `uq_reservasi_kode` (`kode_reservasi`),
  ADD KEY `idx_reservasi_jadwal` (`id_lapangan`,`tanggal`,`jam_mulai`,`jam_selesai`),
  ADD KEY `idx_reservasi_user` (`id_user`),
  ADD KEY `idx_reservasi_status` (`status_reservasi`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id_user`),
  ADD UNIQUE KEY `uq_users_email` (`email`),
  ADD KEY `idx_users_role` (`role`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `lapangan`
--
ALTER TABLE `lapangan`
  MODIFY `id_lapangan` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT untuk tabel `pembayaran`
--
ALTER TABLE `pembayaran`
  MODIFY `id_pembayaran` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT untuk tabel `reservasi`
--
ALTER TABLE `reservasi`
  MODIFY `id_reservasi` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id_user` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `pembayaran`
--
ALTER TABLE `pembayaran`
  ADD CONSTRAINT `fk_pembayaran_reservasi` FOREIGN KEY (`id_reservasi`) REFERENCES `reservasi` (`id_reservasi`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `reservasi`
--
ALTER TABLE `reservasi`
  ADD CONSTRAINT `fk_reservasi_lapangan` FOREIGN KEY (`id_lapangan`) REFERENCES `lapangan` (`id_lapangan`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_reservasi_user` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`) ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
