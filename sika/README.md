# SIKA v1.0-rc1
Butuh PHP 8.1+ (pdo_mysql) dan MariaDB (mis. XAMPP).

## Instalasi
1. Sebagai root: `CREATE DATABASE sika_db CHARACTER SET utf8mb4;`
2. Import berurutan ke sika_db: `database/sika.sql`, `sql/final.sql`, `sql/auth.sql`.
   Jika sika_db dari Tugas 5 sudah ada, pakai database baru agar tidak bentrok (ubah dsn di config).
3. `CREATE USER 'sika_app'@'localhost' IDENTIFIED BY 'password-anda';`
   `GRANT SELECT,INSERT,UPDATE,DELETE ON sika_db.* TO 'sika_app'@'localhost';`
4. Salin `config/config.example.php` ke `config/config.php`, isi password.
5. Buat akun:
   `php tools/make-user.php admin admin`
   `php tools/make-user.php dosen1 dosen 0800000001`
   `php tools/make-user.php mhs1 mahasiswa 24010001`
6. Jalankan `php -S localhost:8000 -t public`, buka http://localhost:8000

## Hak akses (ditegakkan di router)
| Fitur | Admin | Dosen | Mahasiswa |
|---|---|---|---|
| Dashboard | ya | ya | ya |
| Mahasiswa, Dosen, KRS | CRUD (KRS tanpa ubah) | baca | 403 |
| Mata Kuliah | CRUD | baca | baca |
| Profil sendiri | - | - | baca (NIM dari session) |
| KRS sendiri | - | - | baca dan isi (NIM dari session) |

## Security debt
MFA, reset password, audit log, rate limit terdistribusi (throttle saat ini per session), session timeout, HTTPS produksi.
