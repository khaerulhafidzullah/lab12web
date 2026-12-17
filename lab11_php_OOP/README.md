# Lab10Web - PHP OOP dan Framework Modular

Project Praktikum 10 Universitas Pelita Bangsa ini mengintegrasikan class, library Form dan Database,
struktur modular, front controller, whitelist routing, URL rewrite, dan CRUD barang.

## Kebutuhan
- XAMPP atau Laragon
- PHP 8.1 atau lebih baru
- Apache dengan mod_rewrite aktif
- MySQL/MariaDB

## Instalasi
1. Letakkan folder project pada `C:\xampp\htdocs\lab10_php_OOP`.
2. Impor `database/latihan_oop.sql` melalui phpMyAdmin atau MySQL CLI.
3. Sesuaikan `config.php` bila kredensial database berbeda.
4. Aktifkan mod_rewrite pada Apache dan pastikan `AllowOverride All`.
5. Buka `http://localhost/lab10_php_OOP/barang/index`.

## Struktur
- `class/`: library Form dan Database.
- `module/barang/`: CRUD barang.
- `module/latihan/`: latihan class dan form.
- `template/`: header, sidebar, dan footer.
- `config.php`: konfigurasi database.
- `index.php`: front controller/router.
- `.htaccess`: URL rewrite.

## Route
- `/barang/index`
- `/barang/tambah`
- `/barang/ubah?id=ID`
- `/barang/hapus`
- `/latihan/mobil`
- `/latihan/mahasiswa`
- `/latihan/form`
- `/latihan/produk`

## Pengujian
1. Uji `database_test.php`.
2. Tambah, ubah, lihat, dan hapus barang.
3. Uji form dinamis serta validasi server-side.
4. Uji route tidak valid untuk memastikan halaman 404.
