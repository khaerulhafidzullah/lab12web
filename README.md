[README.md](https://github.com/user-attachments/files/36497810/README.md)
# Praktikum 11 — PHP OOP, Autentikasi, dan Integrasi API (Praktikum 12)

Aplikasi ini merupakan pengembangan project Praktikum 10 dan 11 menggunakan PHP OOP dan struktur modular. Pada penyesuaian Praktikum 12, aplikasi dilengkapi endpoint REST API untuk data barang, pertukaran data berformat JSON, serta Fetch API (AJAX) agar data dapat dibaca dan dikirim tanpa memuat ulang seluruh halaman.

## 1. Teknologi yang Digunakan

- PHP 8.1 atau lebih baru
- MySQL/MariaDB
- Apache (XAMPP atau Laragon)
- HTML, CSS, dan JavaScript
- PHP MySQLi dengan prepared statement
- REST API, JSON, HTTP method, dan Fetch API

## 2. Fitur Aplikasi

### Praktikum 10 — PHP OOP dan Framework Modular
- Penggunaan class `Database` dan `Form`.
- Struktur aplikasi modular menggunakan folder `module/`.
- Front controller dan whitelist routing melalui `index.php`.
- URL rewrite menggunakan `.htaccess`.
- Pengelolaan data barang (tambah, tampil, ubah, dan hapus).
- Latihan class dan form.

### Praktikum 11 — Autentikasi dan Manajemen Sesi
- Registrasi pengguna.
- Login dan logout.
- Password disimpan menggunakan `password_hash()` dan diverifikasi dengan `password_verify()`.
- Informasi pengguna disimpan dalam session.
- Pembatasan akses halaman tertentu bagi pengguna yang sudah login.
- Pembatasan halaman pengelolaan admin berdasarkan role.

### Penyesuaian Praktikum 12 — Integrasi REST API
- Endpoint `api/barang.php` menghasilkan respons JSON.
- Method GET mengambil daftar barang dari tabel `data_barang`.
- Method POST menerima data barang dalam format JSON.
- Method POST memerlukan pengguna yang sudah login.
- Fetch API mengambil dan menampilkan data barang pada halaman demo.
- Fetch API mengirim data barang tanpa reload halaman.
- Validasi data dilakukan di sisi server dan respons menggunakan status HTTP yang sesuai.

## 3. Struktur Folder

```text
lab11_php_OOP/
├── api/
│   └── barang.php
├── assets/
│   ├── css/
│   │   └── style.css
│   └── js/
│       └── artikel-api.js
├── class/
│   ├── Auth.php
│   ├── Database.php
│   └── Form.php
├── database/
│   └── latihan_oop.sql
├── module/
│   ├── admin/
│   │   └── kelola.php
│   ├── artikel/
│   │   ├── form.php
│   │   ├── mahasiswa.php
│   │   ├── mobil.php
│   │   └── produk.php
│   ├── auth/
│   │   ├── login.php
│   │   ├── logout.php
│   │   └── register.php
│   ├── barang/
│   │   ├── api-demo.php
│   │   ├── hapus.php
│   │   ├── index.php
│   │   ├── tambah.php
│   │   └── ubah.php
│   └── dashboard/
│       └── index.php
├── template/
│   ├── footer.php
│   ├── header.php
│   └── sidebar.php
├── config.php
├── database_test.php
├── index.php
├── .htaccess
└── README.md
```

## 4. Persiapan dan Instalasi

1. Pastikan Apache dan MySQL/MariaDB sudah tersedia melalui XAMPP atau Laragon.
2. Salin folder project `lab11_php_OOP` ke direktori web server, misalnya:
   - XAMPP: `C:\xampp\htdocs\lab11_php_OOP`
   - Laragon: `C:\laragon\www\lab11_php_OOP`
3. Jalankan Apache dan MySQL.
4. Buka phpMyAdmin, lalu impor file `database/latihan_oop.sql`.
5. Pastikan database `latihan_oop` berhasil dibuat.
6. Periksa konfigurasi database pada `config.php`. Sesuaikan host, username, password, dan nama database jika berbeda.
7. Pastikan Apache mengizinkan `.htaccess` (`AllowOverride All`) dan modul `mod_rewrite` aktif.
8. Buka aplikasi melalui browser:

```text
http://localhost/lab11_php_OOP/barang/index
```

> Jika nama folder project atau konfigurasi virtual host berbeda, sesuaikan alamat URL dengan lingkungan lokal yang digunakan.

## 5. Daftar Route Aplikasi

| Route | Keterangan |
|---|---|
| `/barang/index` | Menampilkan daftar barang |
| `/barang/tambah` | Form tambah barang |
| `/barang/ubah?id=ID` | Mengubah data barang |
| `/barang/hapus` | Menghapus data barang melalui form |
| `/barang/api-demo` | Demo integrasi Fetch API |
| `/auth/register` | Registrasi pengguna |
| `/auth/login` | Login pengguna |
| `/auth/logout` | Logout pengguna |
| `/dashboard/index` | Dashboard pengguna |
| `/admin/kelola` | Halaman pengelolaan admin |
| `/latihan/mobil` | Latihan class Mobil |
| `/latihan/mahasiswa` | Latihan class Mahasiswa |
| `/latihan/form` | Latihan Form |
| `/latihan/produk` | Latihan class Produk |

Halaman tambah, ubah, hapus barang, dan dashboard dibatasi untuk pengguna yang sudah login. Route admin memerlukan role `admin`.

## 6. Dokumentasi REST API

### Endpoint

```text
GET  /lab11_php_OOP/api/barang.php
POST /lab11_php_OOP/api/barang.php
```

Alamat lengkap pada konfigurasi localhost standar:

```text
http://localhost/lab11_php_OOP/api/barang.php
```

### Method GET — Mengambil daftar barang

- Tujuan: membaca seluruh data barang dari tabel `data_barang`.
- Autentikasi: tidak diwajibkan oleh implementasi endpoint saat ini.
- Respons berhasil: HTTP `200 OK`.

Contoh respons:

```json
{
  "success": true,
  "data": [
    {
      "id_barang": 1,
      "nama": "Contoh Barang",
      "kategori": "Elektronik",
      "harga_beli": "10000.00",
      "harga_jual": "15000.00",
      "stok": 5,
      "gambar": null
    }
  ]
}
```

Data di atas hanya contoh format respons. Isi sebenarnya mengikuti data yang tersimpan di database.

### Method POST — Menambahkan barang

- Tujuan: menambahkan data barang baru.
- Content-Type: `application/json`.
- Autentikasi: wajib login menggunakan session aplikasi.
- Respons berhasil: HTTP `201 Created`.
- Jika belum login: HTTP `401 Unauthorized`.
- Jika JSON atau data tidak valid: HTTP `400 Bad Request`.

Contoh request body:

```json
{
  "nama": "Contoh Barang",
  "kategori": "Elektronik",
  "harga_beli": 10000,
  "harga_jual": 15000,
  "stok": 5
}
```

Contoh respons berhasil:

```json
{
  "success": true,
  "message": "Barang berhasil ditambahkan"
}
```

Contoh respons ketika belum login:

```json
{
  "success": false,
  "message": "Silakan login terlebih dahulu"
}
```

### Method yang didukung

| Method | Status pada project |
|---|---|
| GET | Diimplementasikan untuk membaca data barang |
| POST | Diimplementasikan untuk menambahkan data barang |
| PUT | Belum diimplementasikan |
| PATCH | Belum diimplementasikan |
| DELETE | Belum diimplementasikan pada endpoint API |

Operasi ubah dan hapus barang tetap tersedia melalui fitur CRUD aplikasi, tetapi endpoint API pada project ini saat ini baru menangani GET dan POST.

## 7. Penggunaan Fetch API

File JavaScript:

```text
assets/js/artikel-api.js
```

Halaman demo:

```text
/barang/api-demo
```

Pada halaman demo tersedia:
- Form untuk mengirim data barang.
- Proses pengiriman menggunakan Fetch API dengan method POST.
- Bagian daftar barang yang mengambil data dari endpoint menggunakan method GET.
- Pesan status ketika data sedang dimuat, berhasil dikirim, atau terjadi kesalahan.

URL API pada halaman demo dibentuk menggunakan konstanta `BASE_URL` agar mengikuti lokasi folder project.

## 8. Database

Nama database:

```text
latihan_oop
```

Tabel utama:

### Tabel `users`

| Kolom | Keterangan |
|---|---|
| `id` | Primary key pengguna |
| `nama` | Nama pengguna |
| `email` | Email pengguna, bersifat unik |
| `password_hash` | Password yang telah di-hash |
| `role` | Hak akses pengguna (`user` atau `admin`) |

### Tabel `data_barang`

| Kolom | Keterangan |
|---|---|
| `id_barang` | Primary key barang |
| `nama` | Nama barang |
| `kategori` | Kategori barang |
| `harga_beli` | Harga beli |
| `harga_jual` | Harga jual |
| `stok` | Jumlah stok |
| `gambar` | Lokasi/nama file gambar, dapat bernilai NULL |

## 9. Pengujian

Pengujian yang dapat dilakukan:

1. Buka `/barang/index` dan pastikan daftar barang tampil.
2. Uji tambah, ubah, dan hapus barang melalui fitur CRUD.
3. Registrasikan akun melalui `/auth/register`, kemudian login melalui `/auth/login`.
4. Buka `/dashboard/index` setelah login.
5. Buka endpoint `api/barang.php` dan pastikan respons yang tampil berupa JSON.
6. Buka `/barang/api-demo` dan periksa apakah daftar barang dimuat melalui Fetch API.
7. Setelah login, kirim data barang melalui form demo dan periksa apakah data tersimpan di database.
8. Coba kirim POST tanpa login untuk memastikan endpoint menolak request dengan status `401`.
9. Gunakan DevTools browser:
   - **Network** untuk memeriksa URL request, method, status HTTP, dan response.
   - **Console** untuk memeriksa error JavaScript.
10. Periksa perubahan data melalui phpMyAdmin.

## 10. Keamanan dan Penanganan Kesalahan

- Query database menggunakan prepared statement pada operasi yang menerima input.
- Password pengguna disimpan dalam bentuk hash, bukan teks biasa.
- Halaman tertentu dilindungi melalui autentikasi session dan pemeriksaan role.
- Endpoint POST memeriksa session login dan memvalidasi data sebelum menyimpan.
- Respons API menggunakan format JSON dan status HTTP.
- Pesan kesalahan teknis dicatat melalui `error_log()` dan tidak ditampilkan secara rinci kepada client.

**Catatan pengembangan:** implementasi endpoint saat ini belum mencakup PUT/PATCH, DELETE melalui API, dan perlindungan CSRF khusus untuk request API berbasis session cookie. Fitur tersebut dapat ditambahkan sebagai pengembangan lanjutan sesuai arahan Praktikum 12.

## 11. Referensi

- Modul Praktikum 12 — Integrasi API dan Web Dinamis: REST API, JSON, HTTP Method, Fetch/AJAX.
- MDN Web Docs — [Using the Fetch API](https://developer.mozilla.org/en-US/docs/Web/API/Fetch_API/Using_Fetch).
- MDN Web Docs — [HTTP request methods](https://developer.mozilla.org/en-US/docs/Web/HTTP/Reference/Methods).
- PHP Manual — [json_encode()](https://www.php.net/manual/en/function.json-encode.php).
- PHP Manual — [json_decode()](https://www.php.net/manual/en/function.json-decode.php).
- PHP Manual — [MySQLi prepared statements](https://www.php.net/manual/en/mysqli.quickstart.prepared-statements.php).
