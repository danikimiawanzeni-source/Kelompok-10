# SewaLapang — Sistem Reservasi Lapangan Futsal/Badminton (PHP + MySQL)

## Cara menjalankan (VS Code + XAMPP)
1. Install XAMPP, lalu nyalakan **Apache** dan **MySQL** di XAMPP Control Panel.
2. Extract folder ini ke `C:\xampp\htdocs\sewalapang` (nama folder harus `sewalapang`).
3. Buka folder itu di VS Code (File > Open Folder).
4. Buka http://localhost/phpmyadmin > tab **Import** > pilih `database/sewalapang.sql` > Go.
   (Otomatis membuat database `sewalapang`, tabel, view, dan data contoh.)
5. Buka http://localhost/sewalapang/

## Akun demo (password: `password`)
| Role | Email |
|------|-------|
| Admin | admin@sewalapang.com |
| Pelanggan | budi@gmail.com / siti@gmail.com |

Jika login gagal, buka http://localhost/sewalapang/setup.php sekali, lalu hapus file `setup.php`.

## Konfigurasi
- Koneksi DB: `config/koneksi.php` (host, user, password, nama DB).
- Jika folder bukan `sewalapang`, ubah `BASE_URL` di file yang sama.
- Jam operasional: `JAM_BUKA` dan `JAM_TUTUP` di file yang sama.

## Struktur folder
- `config/` koneksi & fungsi bantu · `auth/` login, registrasi, logout
- `admin/` dashboard, lapangan, reservasi, pembayaran, pengguna, laporan
- `pelanggan/` dashboard, lapangan, jadwal, reservasi, bayar, riwayat, detail
- `assets/` css & js · `uploads/` foto lapangan & bukti bayar · `database/` SQL
