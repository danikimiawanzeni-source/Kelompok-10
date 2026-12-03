# Aplikasi Reservasi Lapangan - SewaLapang

Aplikasi web (PHP + MySQL) sesuai dokumen SRS "Sistem Reservasi Lapangan Futsal/Badminton Berbasis Web (SewaLapang)" Kelompok 10 Teknik Informatika UNINDRA.

## Cara pasang (XAMPP, Windows)
1. Install XAMPP (PHP 8.0 atau lebih baru), lalu jalankan **Apache** dan **MySQL** di XAMPP Control Panel.
2. Salin folder `sewalapang` ke `C:\xampp\htdocs\` (nama folder harus `sewalapang`).
3. Buka `http://localhost/phpmyadmin` -> tab **Import** -> pilih `database/sewalapang.sql` -> **Go**.
4. Kalau MySQL kamu punya password, ubah `$DB_PASS` di `config/koneksi.php`.
5. Buka `http://localhost/sewalapang/` lalu login:

| Role | Email | Password |
|---|---|---|
| Admin | `admin@sewalapang.com` | `password` |
| Pelanggan | `pelanngan1@gmail.com` | `password` |
| Pelanggan | `pelanggan2@gmail.com` | `password` |

**Ganti password akun admin lewat menu Pengguna** sebelum dipakai sungguhan. Data lapangan dan reservasi bawaan hanya contoh (harga juga contoh), ganti dengan data asli.

## Alur pemakaian
1. **Admin** mengisi data di menu *Lapangan* (nama, jenis Futsal/Badminton, nomor, harga per jam, deskripsi, foto, status Aktif/Nonaktif).
2. **Pelanggan** daftar akun di halaman *Daftar*, lalu login.
3. Pelanggan buka *Cek Jadwal*: pilih lapangan, tanggal, jam mulai dan jam selesai. Sistem menampilkan jam yang kosong/terisi dan menghitung total harga otomatis.
4. Klik *Lanjut Reservasi*, lalu *Reservasi Sekarang*. Sistem memeriksa bentrok jadwal; kalau aman, reservasi tersimpan dengan status **Menunggu**.
5. Pelanggan membayar lewat menu *Bayar*: pilih metode (Transfer BCA/BRI/Mandiri, QRIS, E-Wallet) dan unggah bukti pembayaran. Status pembayaran jadi **Menunggu Validasi**.
6. **Admin** buka menu *Pembayaran*: lihat bukti, lalu **Konfirmasi** (pembayaran **Lunas**, reservasi **Dikonfirmasi**) atau **Tolak** (isi alasan; pelanggan bisa unggah ulang).
7. Setelah pemakaian selesai, admin menandai reservasi **Selesai** di menu *Reservasi*. Reservasi bisa **Dibatalkan** sebelum selesai (jadwal otomatis kembali kosong).
8. Pelanggan memantau status di *Riwayat* dan *Detail* reservasi. Pelanggan boleh membatalkan sendiri selama masih berstatus Menunggu dan belum lunas.
9. **Admin**: menu *Dashboard*, *Pengguna* (kelola akun Admin/Pelanggan), dan *Laporan* (filter lalu cetak).

## Kesesuaian dengan SRS
| Fitur SRS | Requirement | File |
|---|---|---|
| Registrasi & login | FR-01 s.d. FR-05 | `auth/register.php`, `auth/login.php`, `auth/logout.php` |
| Hak akses admin/pelanggan | FR-06, NFR | `config/helpers.php` (`require_login`) |
| Dashboard pelanggan | FR-07 | `pelanggan/dashboard.php` |
| Data lapangan (admin) | FR-08 s.d. FR-12 | `admin/lapangan.php`, `admin/lapangan_form.php` |
| Lihat data & cek jadwal | FR-13, FR-14 | `pelanggan/lapangan.php`, `pelanggan/jadwal.php` |
| Reservasi, hitung total, validasi bentrok | FR-15 s.d. FR-18, NFR-02 | `pelanggan/reservasi.php`, `config/helpers.php` (`cek_bentrok`) |
| Pembayaran & upload bukti | FR-19, FR-20 | `pelanggan/bayar.php` |
| Validasi pembayaran (konfirmasi/tolak) | FR-21 s.d. FR-23 | `admin/pembayaran.php` |
| Riwayat & status reservasi | FR-24 | `pelanggan/riwayat.php`, `pelanggan/detail.php` |
| Laporan & cetak | FR-25, FR-26 | `admin/laporan.php` |
| Kelola reservasi & pengguna | Use case admin | `admin/reservasi.php`, `admin/pengguna.php`, `admin/pengguna_form.php` |

Catatan implementasi:
- **Cetak laporan**: klik *Cetak Laporan* di halaman laporan, lalu pilih printer "Save as PDF" / "Simpan sebagai PDF" di browser. Ekspor Excel tidak dibuat.
- **Keamanan**: password di-hash (`password_hash`), semua query memakai prepared statement, semua form memakai token CSRF, output di-escape (anti XSS), akses halaman dicek per role.
- **Bentrok jadwal**: dua reservasi bentrok kalau lapangan dan tanggalnya sama dan jamnya beririsan. Reservasi berstatus Dibatalkan tidak lagi memblokir jadwal. Pengecekan dan penyimpanan memakai transaksi database dengan penguncian baris lapangan, jadi dua pelanggan tidak bisa memesan jam yang sama secara bersamaan.
- **Reservasi belum dibayar**: tetap memblokir jadwal sampai dibatalkan (oleh pelanggan atau admin). Tidak ada pembatalan otomatis.
- **Upload file**: bukti pembayaran (JPG/PNG/WEBP/PDF) dan foto lapangan (JPG/PNG/WEBP) maksimal 2 MB, tipe file dicek isinya, nama file diacak. Folder `uploads` tidak boleh menjalankan script PHP.
- **Jam operasional**: bawaan 08:00 - 23:00, durasi dalam kelipatan satu jam.
- **Login**: memakai email (tabel `users` tidak memiliki kolom username).

## Backup database
Backup lewat phpMyAdmin: pilih database `sewalapang` -> tab **Export** -> **Go**.

Backup lewat command line (CMD, sesuaikan lokasi):
```
C:\xampp\mysql\bin\mysqldump.exe -u root sewalapang > C:\backup\sewalapang.sql
```
Untuk memulihkan: Import file `.sql` di phpMyAdmin. Foto lapangan dan bukti pembayaran ada di folder `uploads`, salin juga folder itu saat backup.

## Pengaturan
`config/koneksi.php`:
- koneksi database (`$DB_HOST`, `$DB_USER`, `$DB_PASS`, `$DB_NAME`)
- `BASE_URL` (bawaan `/sewalapang`, ubah kalau nama folder berbeda)
- `JAM_BUKA` dan `JAM_TUTUP` (jam operasional)

## Struktur file
```
index.php               beranda (daftar lapangan)
setup.php               reset password akun demo (hapus setelah dipakai)
auth/                   login.php register.php logout.php
pelanggan/              dashboard.php lapangan.php jadwal.php reservasi.php
                        bayar.php riwayat.php detail.php
admin/                  dashboard.php lapangan.php lapangan_form.php reservasi.php
                        pembayaran.php pengguna.php pengguna_form.php laporan.php
config/                 koneksi.php helpers.php
includes/               header.php footer.php
assets/                 css/style.css js/app.js
uploads/                lapangan/ (foto) bukti/ (bukti pembayaran)
database/               sewalapang.sql  (struktur tabel + data awal)
```

Tabel: `users`, `lapangan`, `reservasi`, `pembayaran`, ditambah view `v_reservasi_detail` untuk riwayat dan laporan.

Status:
- Reservasi: Menunggu, Dikonfirmasi, Selesai, Dibatalkan
- Pembayaran: Belum Bayar, Menunggu Validasi, Lunas, Ditolak

## Kalau ada masalah
- *"Koneksi database gagal"*: cek MySQL sudah **Start** di XAMPP, database `sewalapang` sudah di-import, dan `$DB_PASS` di `config/koneksi.php` benar.
- *"Email atau password salah" untuk akun demo*: buka `http://localhost/sewalapang/setup.php` sekali, lalu hapus file `setup.php`.
- *Tampilan polos tanpa warna, atau halaman 404*: cek nama folder di `htdocs` sudah `sewalapang`, atau sesuaikan `BASE_URL`.
- *Upload gagal*: pastikan folder `uploads/lapangan` dan `uploads/bukti` ada, dan ukuran file di bawah 2 MB.
- *Halaman kosong/error*: buka `C:\xampp\apache\logs\error.log`. Aplikasi ini butuh PHP 8.0 atau lebih baru.
- *Perubahan CSS tidak terlihat*: tekan **Ctrl+F5** di browser.
