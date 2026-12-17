<?php
$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);
$errors = [];
if (!$id) {
    http_response_code(404);
    echo "<h2>Barang tidak ditemukan</h2>";
    return;
}
try {
    $db = new Database();
    $barang = $db->getBarang((int) $id);
} catch (Throwable $e) {
    error_log($e->getMessage());
    $barang = null;
}
if (!$barang) {
    http_response_code(404);
    echo "<h2>Barang tidak ditemukan</h2>";
    return;
}
$data = [
    "nama" => $barang["nama"], "kategori" => $barang["kategori"],
    "harga_beli" => $barang["harga_beli"], "harga_jual" => $barang["harga_jual"],
    "stok" => $barang["stok"], "gambar" => $barang["gambar"]
];
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    foreach (["nama", "kategori", "harga_beli", "harga_jual", "stok"] as $key) {
        $data[$key] = trim($_POST[$key] ?? "");
    }
    if ($data["nama"] === "") $errors[] = "Nama barang wajib diisi.";
    if ($data["kategori"] === "") $errors[] = "Kategori wajib diisi.";
    if (!is_numeric($data["harga_beli"]) || (float) $data["harga_beli"] < 0) $errors[] = "Harga beli tidak valid.";
    if (!is_numeric($data["harga_jual"]) || (float) $data["harga_jual"] < 0) $errors[] = "Harga jual tidak valid.";
    if (!filter_var($data["stok"], FILTER_VALIDATE_INT) || (int) $data["stok"] < 0) $errors[] = "Stok tidak valid.";

    if (isset($_FILES["gambar"]) && $_FILES["gambar"]["error"] !== UPLOAD_ERR_NO_FILE) {
        $allowed = ["image/jpeg" => "jpg", "image/png" => "png", "image/gif" => "gif", "image/webp" => "webp"];
        $file = $_FILES["gambar"];
        $mime = mime_content_type($file["tmp_name"]);
        if (!isset($allowed[$mime]) || $file["size"] > 2 * 1024 * 1024) {
            $errors[] = "Gambar harus JPG/PNG/GIF/WebP maksimal 2 MB.";
        } else {
            $folder = __DIR__ . "/../../assets/images";
            if (!is_dir($folder)) mkdir($folder, 0777, true);
            $filename = "barang_" . uniqid("", true) . "." . $allowed[$mime];
            if (move_uploaded_file($file["tmp_name"], $folder . "/" . $filename)) {
                if (!empty($data["gambar"]) && is_file(__DIR__ . "/../../" . $data["gambar"])) {
                    unlink(__DIR__ . "/../../" . $data["gambar"]);
                }
                $data["gambar"] = "assets/images/" . $filename;
            } else $errors[] = "Gambar tidak dapat disimpan.";
        }
    }

    if (!$errors) {
        if ($db->updateBarang((int) $id, $data)) {
            $_SESSION["pesan"] = "Data barang berhasil diperbarui.";
            header("Location: " . BASE_URL . "/barang/index");
            exit;
        }
        $errors[] = "Data barang gagal diperbarui.";
    }
}
?>
<?php if ($errors): ?><div class="error"><ul><?php foreach ($errors as $error): ?><li><?= htmlspecialchars($error) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
<?php
$form = new Form(BASE_URL . "/barang/ubah?id=" . (int) $id, "Simpan Perubahan", $data);
$form->addField("nama", "Nama Barang", "text", [], ["required" => true]);
$form->addField("kategori", "Kategori", "text", [], ["required" => true]);
$form->addField("harga_beli", "Harga Beli", "number", [], ["required" => true, "min" => "0", "step" => "0.01"]);
$form->addField("harga_jual", "Harga Jual", "number", [], ["required" => true, "min" => "0", "step" => "0.01"]);
$form->addField("stok", "Stok", "number", [], ["required" => true, "min" => "0"]);
$form->addField("gambar", "Ganti Gambar", "file", [], ["accept" => "image/jpeg,image/png,image/gif,image/webp"]);
$form->displayForm();
?>
