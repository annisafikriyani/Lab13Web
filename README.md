# Aplikasi Modular PHP: Kelola Artikel

Aplikasi PHP berbasis OOP untuk mengelola artikel, dibuat untuk Praktikum Pemrograman Web.

| Keterangan | Isi |
| --- | --- |
| Nama | Annisa Fikriyani |
| NIM | 312510314 |
| Kelas | I252A |
| Program Studi | S1 Teknik Informatika |
| Dosen Pengampu | Agung Nugroho |

## Fitur

- Registrasi, login, dan logout (password disimpan sebagai hash)
- Dashboard pengguna
- Tambah, lihat, ubah, dan hapus artikel
- Pencarian judul dan pagination (10 data per halaman) dengan Fetch API
- API daftar artikel berformat JSON (`api/artikel-list.php`, wajib login)
- Halaman khusus admin

## Struktur Folder

```
lab10_php_oop/
├── api/          Endpoint JSON
├── assets/       CSS dan JavaScript
├── class/        Class Database, Auth, Form
├── module/       Halaman admin, artikel, auth, dashboard
├── template/     Header, sidebar, footer
├── .htaccess     Aturan URL
├── config.php    Konfigurasi database
└── index.php     Routing
data_dummy.sql    100 artikel contoh
```

## Cara Menjalankan (XAMPP)

1. Salin folder `lab10_php_oop` ke `htdocs`.
2. Jalankan **Apache** dan **MySQL**.
3. Buka phpMyAdmin, lalu jalankan SQL berikut:

```sql
CREATE DATABASE latihan_oop CHARACTER SET utf8mb4;
USE latihan_oop;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role VARCHAR(20) NOT NULL DEFAULT 'user'
);

CREATE TABLE artikel (
    id INT AUTO_INCREMENT PRIMARY KEY,
    judul VARCHAR(200) NOT NULL,
    kategori VARCHAR(50) NOT NULL,
    status VARCHAR(20) NOT NULL,
    tag VARCHAR(100) NOT NULL DEFAULT '',
    isi TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

4. (Opsional) Impor `data_dummy.sql` ke database `latihan_oop`.
5. Sesuaikan `config.php` jika username atau password MySQL berbeda.
6. Buka `http://localhost/lab10_php_oop/`, lalu registrasi akun.

Untuk menjadikan sebuah akun sebagai admin, ganti emailnya lalu jalankan SQL ini, kemudian login ulang:

```sql
UPDATE users SET role = 'admin' WHERE email = 'email@contoh.com';
```

Halaman admin ada di `/lab10_php_oop/admin/index`.

## Catatan

Form belum memiliki perlindungan CSRF, sehingga aplikasi ini ditujukan untuk latihan, bukan produksi.
