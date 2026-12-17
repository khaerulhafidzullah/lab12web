
<nav class="navbar" aria-label="Navigasi utama">

    <?php if (Auth::check()): ?>

        <a class="nav-link <?= str_starts_with($routeKey, 'dashboard/') ? 'active' : ''; ?>"
           href="<?= BASE_URL ?>/dashboard/index">
            Dashboard
        </a>

        <a class="nav-link <?= str_starts_with($routeKey, 'barang/') ? 'active' : ''; ?>"
           href="<?= BASE_URL ?>/barang/index">
            Data Barang
        </a>

        <a class="nav-add"
           href="<?= BASE_URL ?>/barang/tambah">
            Tambah Barang
        </a>

    <?php if (Auth::user()["role"] === "admin"): ?>
        <a href="<?= BASE_URL ?>/admin/kelola">
        Pengelolaan Admin
    </a>
    <?php endif; ?>

        <details class="nav-group"
            <?= str_starts_with($routeKey, 'latihan/') ? 'open' : ''; ?>>

            <summary class="<?= str_starts_with($routeKey, 'latihan/') ? 'active' : ''; ?>">
                Latihan Praktikum
            </summary>

            <div class="nav-dropdown">
                <a class="<?= $routeKey === 'latihan/mobil' ? 'active' : ''; ?>"
                   href="<?= BASE_URL ?>/latihan/mobil">
                    Class Mobil
                </a>

                <a class="<?= $routeKey === 'latihan/mahasiswa' ? 'active' : ''; ?>"
                   href="<?= BASE_URL ?>/latihan/mahasiswa">
                    Class Mahasiswa
                </a>

                <a class="<?= $routeKey === 'latihan/produk' ? 'active' : ''; ?>"
                   href="<?= BASE_URL ?>/latihan/produk">
                    Class Produk
                </a>

                <a class="<?= $routeKey === 'latihan/form' ? 'active' : ''; ?>"
                   href="<?= BASE_URL ?>/latihan/form">
                    Form Dinamis
                </a>
            </div>
        </details>

        <a class="nav-link" href="<?= BASE_URL ?>/auth/logout">
            Logout
        </a>

    <?php else: ?>

        <a class="nav-link <?= $routeKey === 'auth/login' ? 'active' : ''; ?>"
           href="<?= BASE_URL ?>/auth/login">
            Login
        </a>

        <a class="nav-add <?= $routeKey === 'auth/register' ? 'active' : ''; ?>"
           href="<?= BASE_URL ?>/auth/register">
            Registrasi
        </a>

    <?php endif; ?>

</nav>
