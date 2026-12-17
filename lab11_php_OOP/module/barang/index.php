<?php
$pesan = $_SESSION["pesan"] ?? "";
unset($_SESSION["pesan"]);

try {
    $db = new Database();
    $barang = $db->getAllBarang();
    $db->close();
} catch (Throwable $e) {
    error_log($e->getMessage());
    $barang = [];
    $pesan = "Data barang tidak dapat dimuat.";
}
?>

<?php if ($pesan !== ""): ?>
    <p class="<?php echo (str_contains($pesan, "gagal") || str_contains($pesan, "tidak")) ? "error" : "success"; ?>">
        <?php echo htmlspecialchars($pesan, ENT_QUOTES, "UTF-8"); ?>
    </p>
<?php endif; ?>

<p>
    <a class="button" href="<?php echo BASE_URL; ?>/barang/tambah">
        Tambah Barang
    </a>
</p>

<table class="crud-table" width="100%">
    <thead>
        <tr>
            <th>No</th>
            <th>Gambar</th>
            <th>Nama</th>
            <th>Kategori</th>
            <th>Harga Beli</th>
            <th>Harga Jual</th>
            <th>Stok</th>
            <th>Aksi</th>
        </tr>
    </thead>

    <tbody>
        <?php if ($barang): ?>
            <?php foreach ($barang as $i => $item): ?>
                <tr>
                    <td><?php echo $i + 1; ?></td>

                    <td>
                        <?php
                        echo !empty($item["gambar"])
                            ? '<img src="' . BASE_URL . '/' .
                            htmlspecialchars($item["gambar"], ENT_QUOTES, "UTF-8") .
                            '" width="70" alt="Gambar">'
                            : "-";
                        ?>
                    </td>

                    <td><?php echo htmlspecialchars($item["nama"], ENT_QUOTES, "UTF-8"); ?></td>

                    <td><?php echo htmlspecialchars($item["kategori"], ENT_QUOTES, "UTF-8"); ?></td>

                    <td>Rp <?php echo number_format((float) $item["harga_beli"], 0, ",", "."); ?></td>

                    <td>Rp <?php echo number_format((float) $item["harga_jual"], 0, ",", "."); ?></td>

                    <td><?php echo (int) $item["stok"]; ?></td>

                    <td>
                        <a href="<?php echo BASE_URL; ?>/barang/ubah?id=<?php echo (int) $item["id_barang"]; ?>">
                            Ubah
                        </a>

                        <form
                            action="<?php echo BASE_URL; ?>/barang/hapus"
                            method="POST"
                            style="display:inline"
                            onsubmit="return confirm('Yakin hapus barang ini?')"
                        >
                            <input
                                type="hidden"
                                name="id"
                                value="<?php echo (int) $item["id_barang"]; ?>"
                            >

                            <button type="submit">Hapus</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>

        <?php else: ?>
            <tr>
                <td colspan="8" align="center">
                    Belum ada data barang.
                </td>
            </tr>
        <?php endif; ?>
    </tbody>
</table>
