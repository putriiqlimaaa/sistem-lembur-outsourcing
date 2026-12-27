# Sistem Lembur Outsourcing

Aplikasi berbasis web untuk mengelola administrasi lembur tenaga kerja outsourcing, mulai dari pengajuan Surat Perintah Kerja Lembur (SPKL), pemantauan riwayat pengajuan, hingga pengelolaan data oleh admin.

## Deskripsi

Sistem Lembur Outsourcing dikembangkan untuk mempermudah proses administrasi dan pengelolaan data lembur secara terstruktur. Aplikasi ini menyediakan akses bagi pegawai untuk melakukan pengajuan lembur serta fasilitas bagi admin untuk mengelola data dan memantau pengajuan yang masuk.

## Fitur Utama

- **Autentikasi Pengguna**: Login untuk mengakses sistem sesuai hak akses.
- **Pengajuan SPKL**: Formulir pengajuan Surat Perintah Kerja Lembur.
- **Riwayat Pengajuan**: Melihat data dan riwayat pengajuan lembur.
- **Manajemen Admin**: Pengelolaan data pengguna dan administrasi sistem.

## Teknologi

- PHP
- MySQL
- HTML
- CSS
- JavaScript
- Bootstrap
- XAMPP

## Instalasi dan Menjalankan Aplikasi

1. Clone repository:

   ```bash
   git clone https://github.com/putriiqlimaaa/sistem-lembur-outsourcing.git
   ```

2. Pindahkan folder project ke direktori `htdocs` pada XAMPP.

3. Jalankan Apache dan MySQL melalui XAMPP Control Panel.

4. Buka phpMyAdmin:

   ```text
   http://localhost/phpmyadmin
   ```

5. Buat database sesuai konfigurasi pada aplikasi, kemudian import file `outsourcing.sql`.

6. Sesuaikan konfigurasi koneksi database pada file `connection.php`.

7. Buka aplikasi melalui browser:

   ```text
   http://localhost/lembur/
   ```

## Struktur Project

```text
sistem-lembur-outsourcing/
├── adduser.php
├── composer.json
├── composer.lock
├── connection.php
├── index.php
├── loginadmin.php
├── outsourcing.sql
└── pasal.php
```

*Struktur direktori dapat berkembang sesuai penambahan fitur aplikasi.*

## Developer

**Putri Iqlima**

GitHub: [@putriiqlimaaa](https://github.com/putriiqlimaaa)
