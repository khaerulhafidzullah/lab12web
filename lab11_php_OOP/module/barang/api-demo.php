
<div class="container mt-4">

    <h2>Integrasi REST API - Data Barang</h2>

    <h3>Tambah Barang melalui Fetch API</h3>

    <form id="form-barang"
          data-api-url="<?= htmlspecialchars(BASE_URL, ENT_QUOTES, 'UTF-8') ?>/api/barang.php">

        <div class="mb-3">
            <label>Nama Barang</label>
            <input type="text" id="nama" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Kategori</label>
            <input type="text" id="kategori" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Harga Beli</label>
            <input type="number" id="harga_beli" class="form-control"
                   min="0" step="0.01" required>
        </div>

        <div class="mb-3">
            <label>Harga Jual</label>
            <input type="number" id="harga_jual" class="form-control"
                   min="0" step="0.01" required>
        </div>

        <div class="mb-3">
            <label>Stok</label>
            <input type="number" id="stok" class="form-control"
                   min="0" step="1" required>
        </div>

        <button type="submit" class="btn btn-primary">
            Simpan Barang
        </button>

    </form>

    <p id="pesan-api" aria-live="polite"></p>

    <hr>

    <h3>Daftar Barang dari API</h3>

    <div id="daftar-barang"
         data-api-url="<?= htmlspecialchars(BASE_URL, ENT_QUOTES, 'UTF-8') ?>/api/barang.php"
         aria-live="polite">
        Data akan dimuat...
    </div>

</div>

<script src="<?= htmlspecialchars(BASE_URL, ENT_QUOTES, 'UTF-8') ?>/assets/js/artikel-api.js" defer></script>