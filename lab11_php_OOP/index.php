
<?php
// Memulai session sebelum menghasilkan output
session_start();

// Memuat class yang dibutuhkan
require_once __DIR__ . "/class/Database.php";
require_once __DIR__ . "/class/Form.php";
require_once __DIR__ . "/class/Auth.php";

// Mengambil alamat dasar project secara otomatis
$baseUrl = rtrim(
    str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'])),
    '/'
);

if ($baseUrl === '/' || $baseUrl === '.') {
    $baseUrl = '';
}

define('BASE_URL', $baseUrl);

// Mengambil URL yang diminta
$path = $_SERVER["PATH_INFO"] ?? "/barang/index";

$segments = array_values(array_filter(
    explode("/", trim($path, "/"))
));

$module = $segments[0] ?? "barang";
$page = $segments[1] ?? "index";

$routeKey = $module . "/" . $page;

// Daftar route yang diizinkan
$routes = [
    // Modul Barang
    "barang/index" => __DIR__ . "/module/barang/index.php",
    "barang/tambah" => __DIR__ . "/module/barang/tambah.php",
    "barang/ubah" => __DIR__ . "/module/barang/ubah.php",
    "barang/hapus" => __DIR__ . "/module/barang/hapus.php",
    "barang/api-demo" => __DIR__ . "/module/barang/api-demo.php",

    // Modul Latihan Praktikum 10
    "latihan/mobil" => __DIR__ . "/module/artikel/mobil.php",
    "latihan/mahasiswa" => __DIR__ . "/module/artikel/mahasiswa.php",
    "latihan/form" => __DIR__ . "/module/artikel/form.php",
    "latihan/produk" => __DIR__ . "/module/artikel/produk.php",

    // Modul Autentikasi Praktikum 11
    "admin/kelola" => __DIR__ . "/module/admin/kelola.php",
    "auth/register" => __DIR__ . "/module/auth/register.php",
    "auth/login" => __DIR__ . "/module/auth/login.php",
    "auth/logout" => __DIR__ . "/module/auth/logout.php",

    // Modul Dashboard
    "dashboard/index" => __DIR__ . "/module/dashboard/index.php"
];

// Route yang hanya boleh diakses pengguna login
$protectedRoutes = [
    "barang/tambah",
    "barang/ubah",
    "barang/hapus",
    "dashboard/index"
];

// Pemeriksaan autentikasi di sisi server
if (in_array($routeKey, $protectedRoutes, true)) {
    Auth::requireLogin();
}

if ($routeKey === "admin/kelola") {
    Auth::requireRole("admin");
}

// Menampilkan halaman
include __DIR__ . "/template/header.php";

if (isset($routes[$routeKey])) {
    require $routes[$routeKey];
} else {
    http_response_code(404);
    echo "<h2>404 - Modul atau halaman tidak ditemukan</h2>";
    echo "<p>Route yang diminta tidak terdaftar dalam whitelist.</p>";
}

include __DIR__ . "/template/footer.php";
