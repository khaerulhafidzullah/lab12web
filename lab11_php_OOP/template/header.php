<?php
$routeKey = $routeKey ?? 'barang/index';
$pageTitles = [
    'auth/login' => 'Login Pengguna',
    'auth/register' => 'Registrasi Pengguna',
    'auth/logout' => 'Logout',
    'dashboard/index' => 'Dashboard Pengguna',
    'barang/index' => 'Daftar Barang',
    'barang/tambah' => 'Tambah Barang',
    'barang/ubah' => 'Ubah Barang',
    'latihan/mobil' => 'Latihan Class Mobil',
    'latihan/mahasiswa' => 'Latihan Class Mahasiswa',
    'latihan/form' => 'Form Dinamis',
    'latihan/produk' => 'Latihan Class Produk'
];
$pageTitle = $pageTitles[$routeKey] ?? 'Halaman Tidak Ditemukan';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8'); ?> | Aplikasi OOP Modular</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
</head>
<body>
<div class="container">
    <header class="header">
        <h1>Aplikasi OOP dan Framework Modular</h1>
        <p>Praktikum 10 · PHP Object-Oriented Programming</p>
    </header>
    <?php include __DIR__ . '/sidebar.php'; ?>
    <main class="content">
        <div class="page-heading">
            <span class="page-section"><?= str_starts_with($routeKey, 'barang/') ? 'MANAJEMEN DATA' : 'MATERI PRAKTIKUM'; ?></span>
            <h2><?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8'); ?></h2>
        </div>
