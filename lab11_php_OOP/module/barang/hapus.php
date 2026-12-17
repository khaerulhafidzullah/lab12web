<?php
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    echo "<h2>Metode permintaan tidak diizinkan</h2>";
    return;
}
$id = filter_var($_POST["id"] ?? null, FILTER_VALIDATE_INT);
if (!$id) {
    http_response_code(404);
    echo "<h2>Barang tidak ditemukan</h2>";
    return;
}
try {
    $db = new Database();
    $barang = $db->getBarang((int) $id);
    if ($barang) {
        $db->deleteBarang((int) $id);
        if (!empty($barang["gambar"]) && is_file(__DIR__ . "/../../" . $barang["gambar"])) {
            unlink(__DIR__ . "/../../" . $barang["gambar"]);
        }
        $_SESSION["pesan"] = "Data barang berhasil dihapus.";
    } else {
        $_SESSION["pesan"] = "Data barang tidak ditemukan.";
    }
} catch (Throwable $e) {
    error_log($e->getMessage());
    $_SESSION["pesan"] = "Data barang gagal dihapus.";
}
header("Location: " . BASE_URL . "/barang/index");
exit;
