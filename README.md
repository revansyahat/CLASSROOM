# CLASSROOM — iOS-inspired Class Management

A PHP 8.1+ / MySQL class management application using HTML, CSS and vanilla JavaScript.

## Included
- Role-aware dashboards: siswa, guru, ketua, wakil, sekretaris, bendahara, admin.
- Responsive iOS-inspired sidebar, navbar, Spotlight-style live search (Ctrl+K), light/dark theme.
- Student permission submissions with mandatory JPG/PNG/PDF evidence.
- Staff attendance recording; Alpha is recorded by authorized staff, not self-selected by students.
- Class fund invoices and payment intents with manual treasurer verification.
- Notifications, announcements, schedules, calendar overview, reports, user administration.
- SQL schema, audit logs, daily reminder cron.

## Requirements
- PHP 8.1+ with PDO MySQL, fileinfo, mbstring.
- MySQL 8.0+ or MariaDB 10.5+.
- Apache/Nginx. HTTPS strongly recommended for deployment.


## Instalasi di Termux (Android)

> Termux tidak otomatis menyediakan server MySQL. PHP membutuhkan server MariaDB/MySQL yang sedang aktif. Error `SQLSTATE[HY000] [2002] Connection refused` biasanya berarti server belum aktif atau tidak mendengarkan pada host/port yang dipakai.

1. Perbarui paket dan pasang MariaDB serta ekstensi PHP:
   ```bash
   pkg update && pkg upgrade
   pkg install mariadb php
   ```
2. Jika instalasi MariaDB belum menginisialisasi data directory, jalankan:
   ```bash
   mariadb-install-db --user=root --auth-root-authentication-method=normal --datadir=$PREFIX/var/lib/mysql
   ```
   Jika muncul pesan bahwa data directory sudah terinisialisasi, jangan hapus folder database.
3. Jalankan server MariaDB di sesi Termux:
   ```bash
   mariadbd-safe &
   ```
   Biarkan proses server tetap berjalan. Untuk memastikan prosesnya:
   ```bash
   pgrep -a mariadbd
   ```
4. Coba masuk ke MariaDB:
   ```bash
   mariadb -u root
   ```
   Jika instalasi Anda meminta password, gunakan `mariadb -u root -p`.
5. Di prompt MariaDB, buat database dan akun khusus aplikasi (ganti password contoh dengan password kuat milik Anda):
   ```sql
   CREATE DATABASE classroom_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   CREATE USER 'classroom_user'@'127.0.0.1' IDENTIFIED BY 'GantiPasswordKuat123!';
   GRANT ALL PRIVILEGES ON classroom_db.* TO 'classroom_user'@'127.0.0.1';
   FLUSH PRIVILEGES;
   EXIT;
   ```
6. Import skema:
   ```bash
   mariadb -u root classroom_db < database/schema.sql
   ```
   Jika root memerlukan password, tambahkan `-p` setelah `-u root`.
7. Pastikan PHP memiliki PDO MySQL:
   ```bash
   php -m | grep -Ei 'PDO|pdo_mysql'
   ```
   Output harus memuat `PDO` dan `pdo_mysql`. Jika `pdo_mysql` tidak muncul, instal/aktifkan ekstensi PHP yang sesuai dari repositori Termux sebelum melanjutkan.
8. Edit `config/config.php` dan atur kredensial database:
   ```php
   define('DB_HOST', '127.0.0.1');
   define('DB_PORT', 3306);
   define('DB_NAME', 'classroom_db');
   define('DB_USER', 'classroom_user');
   define('DB_PASS', 'GantiPasswordKuat123!');
   ```
   Jangan bagikan file konfigurasi atau password tersebut.
9. Tes koneksi:
   ```bash
   php check_database.php
   ```
   Jika tertulis `KONEKSI DATABASE BERHASIL`, buat admin:
   ```bash
   php seed_admin.php "Admin Kelas" admin@example.com "PasswordAdminKuat123"
   ```

Jika `mariadbd-safe` tidak ditemukan, periksa nama executable yang tersedia dengan `command -v mariadbd` dan `command -v mysqld_safe`. Jangan menghapus `$PREFIX/var/lib/mysql` untuk mencoba memperbaiki koneksi karena tindakan itu dapat menghapus seluruh database lokal.

Untuk menjalankan PHP built-in server (pengembangan lokal saja), dari folder `CLASSROOM`:
```bash
php -S 127.0.0.1:8080
```
Lalu buka `http://127.0.0.1:8080`. Server database tetap harus berjalan terpisah.

## Local installation (XAMPP)
1. Copy the `CLASSROOM` folder into `htdocs`.
2. Start Apache and MySQL.
3. Open phpMyAdmin and import `database/schema.sql`.
4. Edit `config/config.php` or set environment variables: `DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASS`, `APP_BASE_URL`.
5. Ensure `storage/private_uploads` is writable by the PHP process and is not publicly served.
6. Open `http://localhost/CLASSROOM/`.
7. Create the first admin from a terminal in the project directory:
   `php seed_admin.php "Administrator" admin@example.com "ChangeThisPass123"`
8. Sign in and create user accounts from **Manajemen Akun**.

## Payment integration — important
The included checkout creates a `pending` payment intent only. It does NOT collect money and never marks a payment as paid automatically. The treasurer can verify manual payments from the transaction page.

For real QRIS / bank / e-wallet processing, select a licensed payment gateway available in your country (for example, a supported Indonesian provider), create a merchant account, then implement its server-side checkout API and signed webhook verification in a dedicated service. Never expose secret API keys in JavaScript. Only mark a transaction paid after validating the provider's webhook signature, transaction ID, amount, merchant reference and final paid status. Do not treat uploaded screenshots as proof of successful online payment.

## Security / production checklist
- Use HTTPS.
- Change database credentials and use a dedicated least-privilege DB user.
- Keep `storage/private_uploads` outside the public web root where possible. The sample app streams evidence through an authenticated PHP route.
- Configure web server rules to deny direct access to `storage`.
- Add backups, monitoring, and log rotation.
- Add email verification and password reset before public production use.
- Review permissions and privacy policy with school administration.
- Do not use this starter unchanged for sensitive official student records without a security review.

## Daily reminders
Set a daily cron job:
`0 7 * * * /usr/bin/php /path/to/CLASSROOM/cron/daily.php`
On Windows, use Task Scheduler to run `php.exe` with `cron/daily.php` once a day.

## Notes / limitations in this starter
- Search covers student names, announcement titles and transaction references.
- Calendar currently shows published announcements as a simple timeline, not a full month calendar.
- Payment provider live integration requires merchant credentials and webhook configuration; intentionally not simulated.
- No real-time WebSocket server is included; page refresh/search and notification center read stored notifications. A production deployment can add polling or a WebSocket service.
- Email/SMS/WhatsApp delivery is not configured; notifications are in-app.


## CLASSROOM V2 — update database yang sudah ada

Jangan import ulang `database/schema.sql` ke database yang sudah berisi data karena itu bukan prosedur pembaruan. Setelah menyalin versi V2 ke folder proyek, jalankan dari folder CLASSROOM:

```bash
php migrate_v2.php
```

Migrasi menambahkan kolom foto profil dan nomor induk, tabel profil kelas, serta tabel pembatasan percobaan login. Migrasi dirancang aman dijalankan ulang.

### Foto profil dan profil kelas
- Setiap pengguna dapat mengubah foto melalui `Profil & Pengaturan`.
- Format foto: JPG, PNG, WEBP; maksimum 3 MB.
- File disimpan di `storage/private_uploads`, bukan direktori publik, dan disajikan melalui `media.php` setelah login.
- Profil kelas dapat dilihat semua role; hanya admin dan guru dapat mengubah nama kelas, sekolah, tahun ajaran, deskripsi, dan wali kelas.
- Data siswa menampilkan foto profil dan nomor induk.

### Pemeriksaan keamanan SQL
- Query yang menerima input pengguna menggunakan PDO prepared statements dan parameter binding.
- Login dan pencarian tidak menggabungkan input ke dalam teks SQL.
- Tanda petik tunggal (`'`) di kata sandi atau pencarian diperlakukan sebagai karakter biasa. Jangan melakukan `addslashes()` atau menghapus tanda petik untuk “mengamankan” input.
- Login dibatasi maksimal 10 kegagalan per alamat IP dalam 15 menit.
- Formulir POST menggunakan token CSRF; output teks HTML di-escape dengan `e()`.
- Password disimpan menggunakan `password_hash()` dan diverifikasi menggunakan `password_verify()`.
- Upload divalidasi berdasarkan MIME dan ukuran; nama file disimpan secara acak di folder privat.

Catatan: ini adalah hardening dan pemeriksaan kode statis, bukan sertifikasi keamanan atau pengganti pengujian penetrasi profesional. Untuk pengujian lokal, gunakan hanya akun dan data dummy milik sendiri.


## CLASSROOM V3 — Liquid Glass Navigation

V3 mengganti quick navigation horizontal di bawah topbar dengan floating bottom tab bar bergaya iOS Liquid Glass. Navigasi utama menyesuaikan role (siswa, guru/pengurus kelas, bendahara, admin), sementara menu lengkap tetap tersedia melalui sidebar. Dock mendukung Light/Dark Mode, safe-area perangkat mobile, indikator halaman aktif, dan badge notifikasi.

### Memperbarui dari V2
1. Backup folder proyek dan database terlebih dahulu.
2. Salin source V3 untuk menggantikan file proyek V2; pertahankan `config/config.php` milik instalasi jika kredensial lokal berbeda.
3. Tidak ada perubahan skema database pada V3, sehingga tidak perlu menjalankan migrasi SQL.
4. Restart PHP built-in server lalu muat ulang browser. Jika tampilan lama masih tersimpan, lakukan hard refresh/bersihkan cache browser.
