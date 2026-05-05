# Buku Tamu (My Guest)

Aplikasi **buku tamu digital** berbasis web. Admin mencatat data tamu (nama,
jenis kelamin, alamat, foto), lalu tamu yang sudah didaftarkan bisa **login
sendiri** untuk menandai bahwa mereka sudah hadir (check-in). Status kehadiran
otomatis tampil di dashboard admin.

Dibangun dengan **CodeIgniter 3**, **MySQL/MariaDB**, dan **Bootstrap 3**
(template Doodle Admin).

---

## Fitur

### Sisi Admin
- Login dashboard (default user: `admin` / `admin`).
- CRUD data tamu: tambah, edit, hapus.
- **Upload foto tamu** (jpg / jpeg / png / gif, maks 2 MB) dengan preview.
- Generate kredensial **Guest Login** (username & password) per tamu.
- Lihat **status kehadiran** real-time per tamu (Belum hadir / Hadir + waktu).
- Statistik jumlah tamu per tanggal.

### Sisi Tamu
- Halaman login terpisah di `/logintamu`.
- Login = check-in. Saat login berhasil, kolom `kehadiran` otomatis terisi
  `NOW()` dan tampil di dashboard admin.
- Halaman konfirmasi menampilkan foto, nama, dan waktu check-in.

---

## Cara Menjalankan

### 1. Persyaratan
- **XAMPP** (atau LAMP/WAMP) dengan **PHP ≥ 5.6** dan **MySQL/MariaDB**.
- **Apache** dengan modul `mod_rewrite` aktif (sudah default di XAMPP).

### 2. Letakkan Project
Letakkan folder ini di dalam `htdocs` XAMPP, contoh:

```
c:\xampp\htdocs\buku-tamu\
```

### 3. Buat Database
1. Jalankan Apache + MySQL dari XAMPP Control Panel.
2. Buka <http://localhost/phpmyadmin>.
3. Buat database baru bernama **`db_tamu`** (collation `utf8mb4_general_ci`).
4. Pilih database `db_tamu` → tab **Import** → pilih file
   [`db_tamu.sql`](db_tamu.sql) → **Go**.

> Kalau database `db_tamu` sudah pernah dibuat di versi lama (belum punya
> kolom foto / login tamu), jangan import ulang. Cukup salin blok `ALTER TABLE`
> di bagian bawah file `db_tamu.sql` dan jalankan di tab **SQL** phpMyAdmin.

### 4. Konfigurasi (kalau perlu)
File [`application/config/config.php`](application/config/config.php) line 26:

```php
$config['base_url'] = 'http://localhost/buku-tamu';
```

Sesuaikan kalau folder/nama project diubah.

File [`application/config/database.php`](application/config/database.php):
default sudah pakai `localhost`, user `root`, password kosong, database
`db_tamu`. Sesuaikan kalau setup MySQL Anda berbeda.

### 5. Pastikan Folder Upload Bisa Ditulis
Folder [`uploads/foto_tamu/`](uploads/foto_tamu/) sudah ada di repo. Pada
Windows + XAMPP biasanya langsung writable. Kalau di Linux:

```bash
chmod -R 755 uploads/
```

### 6. Buka Aplikasi
- Admin login    : <http://localhost/buku-tamu/login>  (user `admin` / `admin`)
- Guest check-in : <http://localhost/buku-tamu/logintamu>

---

## Alur Penggunaan

1. **Admin login** ke `/login`.
2. Klik **Add Guest** → isi nama, alamat, gender, foto, lalu **opsional** isi
   `Guest Username` + `Guest Password` agar tamu bisa check-in mandiri.
3. Bagikan URL `/logintamu` + kredensial ke tamu.
4. **Tamu** buka URL → login dengan kredensial → otomatis tercatat hadir.
5. Admin melihat kolom **Attendance** berubah dari "Belum hadir" jadi
   "Hadir + timestamp".

---

## Struktur Penting

```
buku-tamu/
├─ application/
│  ├─ controllers/
│  │  ├─ Login.php          ← admin login
│  │  ├─ LoginTamu.php      ← guest login + mark check-in
│  │  └─ Beranda.php        ← dashboard admin (CRUD JSON endpoints)
│  ├─ models/
│  │  ├─ Mlogin.php
│  │  └─ Mtamu.php          ← upload foto, hash password, mark kehadiran
│  ├─ views/
│  │  ├─ login.php          ← halaman login admin
│  │  ├─ login_tamu.php     ← halaman login tamu
│  │  ├─ kehadiran.php      ← halaman konfirmasi check-in
│  │  └─ beranda.php        ← dashboard admin
│  └─ config/routes.php
├─ assets/dist/img/
│  └─ default-avatar.svg    ← avatar default kalau tamu belum upload foto
├─ uploads/foto_tamu/        ← target upload foto tamu
├─ db_tamu.sql               ← schema + seed + migration
└─ README.md
```

---

## Catatan Keamanan

- Password admin (tabel `admin`) **masih plain-text** (warisan kode lama).
  Untuk produksi, sebaiknya migrasikan ke `password_hash()` seperti pada
  tabel `tb_tamu`.
- Password tamu (tabel `tb_tamu.password`) sudah di-hash pakai
  `password_hash(PASSWORD_DEFAULT)` saat disimpan.
- Folder `uploads/` sudah dilindungi `index.html` agar tidak bisa di-listing,
  tapi file di dalamnya tetap bisa diakses langsung lewat URL — wajar untuk
  foto profil publik.

---

## Troubleshooting

**Foto gagal disimpan** → swal akan menampilkan error spesifik dari upload
library (mis. "The filetype you are attempting to upload is not allowed",
"folder not writable", dll). Periksa:
- Permission folder `uploads/foto_tamu/`.
- `upload_max_filesize` & `post_max_size` di `php.ini` (default 2M & 8M cukup).
- Format file harus jpg/jpeg/png/gif.

**Halaman 404 di `/logintamu` atau `/beranda`** → pastikan `mod_rewrite`
aktif dan file [`.htaccess`](.htaccess) di root project terbaca Apache.

**Error "Unknown column 'kehadiran'"** → database masih schema lama.
Jalankan blok `ALTER TABLE` di bagian bawah [`db_tamu.sql`](db_tamu.sql).
