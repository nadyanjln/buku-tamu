# Buku Tamu (My Guest)

Aplikasi **buku tamu digital** berbasis web.  
Admin mengelola data tamu (nama, jenis kelamin, alamat, foto), lalu tamu yang sudah didaftarkan bisa **login sendiri** untuk melakukan check-in kehadiran.

Dibangun dengan:
- CodeIgniter 3
- MySQL/MariaDB
- Bootstrap 3 (template Doodle Admin)

---

## Fitur

### Admin
- Login dashboard (`admin` / `admin` default).
- CRUD data tamu.
- Upload foto tamu (`jpg`, `jpeg`, `png`, `gif`, maks 2 MB) + preview.
- Set kredensial guest (`username`, `password`) per tamu.
- Lihat status kehadiran tamu (belum hadir / hadir + timestamp).
- Statistik jumlah tamu per tanggal.

### Tamu
- Halaman login terpisah di `/logintamu`.
- Login tamu otomatis menandai check-in.
- Halaman konfirmasi menampilkan foto, nama, dan waktu kehadiran.

---

## Cara Menjalankan

### 1. Persyaratan
- XAMPP/LAMP/WAMP.
- PHP >= 5.6.
- MySQL/MariaDB.
- Apache dengan `mod_rewrite` aktif.

### 2. Letakkan project
Contoh path:

```text
c:\xampp\htdocs\buku-tamu\
```

### 3. Buat database
1. Jalankan Apache + MySQL dari XAMPP.
2. Buka `http://localhost/phpmyadmin`.
3. Buat database `db_tamu`.
4. Import file [`db_tamu.sql`](db_tamu.sql).

Jika database lama belum punya kolom terbaru, jalankan blok `ALTER TABLE` di bagian bawah `db_tamu.sql`.

### 4. Konfigurasi (jika perlu)
Atur base URL di [`application/config/config.php`](application/config/config.php):

```php
$config['base_url'] = 'http://localhost/buku-tamu';
```

Pastikan juga setting database di [`application/config/database.php`](application/config/database.php) sesuai environment.

### 5. Pastikan folder upload writable
Folder upload:
- `uploads/foto_tamu/`

Di Linux:

```bash
chmod -R 755 uploads/
```

### 6. Akses aplikasi
- Admin: `http://localhost/buku-tamu/login`
- Guest check-in: `http://localhost/buku-tamu/logintamu`

---

## Alur Penggunaan

1. Admin login ke `/login`.
2. Admin klik **Add Guest** dan isi data tamu.
3. Opsional: isi `Guest Username` + `Guest Password`.
4. Bagikan URL `/logintamu` + kredensial ke tamu.
5. Tamu login, sistem otomatis mencatat kehadiran.
6. Admin melihat kolom **Attendance** berubah menjadi hadir + timestamp.

---

## Struktur Utama

```text
buku-tamu/
|-- application/
|   |-- controllers/
|   |   |-- Login.php
|   |   |-- LoginTamu.php
|   |   `-- Beranda.php
|   |-- models/
|   |   |-- Mlogin.php
|   |   `-- Mtamu.php
|   |-- views/
|   |   |-- login.php
|   |   |-- login_tamu.php
|   |   |-- kehadiran.php
|   |   |-- beranda.php
|   |   `-- partials/
|   |       |-- beranda_modals.php
|   |       `-- beranda_scripts.php
|   `-- config/routes.php
|-- assets/dist/img/default-avatar.svg
|-- uploads/foto_tamu/
|-- db_tamu.sql
`-- README.md
```

---

## Catatan Keamanan

- Password admin di tabel `admin` masih plain text (legacy).
- Password tamu di tabel `tb_tamu.password` sudah di-hash (`password_hash`).
- Folder `uploads/` memiliki `index.html` untuk mencegah listing direktori.

---

## Troubleshooting

### Upload foto gagal
Periksa:
- Permission `uploads/foto_tamu/`.
- `upload_max_filesize` dan `post_max_size` di `php.ini`.
- Format file harus `jpg/jpeg/png/gif`.

### 404 pada `/logintamu` atau `/beranda`
Periksa:
- `mod_rewrite` aktif.
- File [`.htaccess`](.htaccess) di root project terbaca Apache.

### Error `Unknown column 'kehadiran'`
Schema database masih versi lama. Jalankan blok migrasi `ALTER TABLE` di [`db_tamu.sql`](db_tamu.sql).
