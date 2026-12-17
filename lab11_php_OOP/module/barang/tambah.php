<?php
$errors = [];
$data = ["nama" => "", "kategori" => "", "harga_beli" => "", "harga_jual" => "", "stok" => ""];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    foreach ($data as $key => $_) {
        $data[$key] = trim($_POST[$key] ?? "");
    }
    $data["gambar"] = "";

    if ($data["nama"] === "") $errors[] = "Nama barang wajib diisi.";
    if ($data["kategori"] === "") $errors[] = "Kategori wajib diisi.";
    if (!is_numeric($data["harga_beli"]) || (float) $data["harga_beli"] < 0) $errors[] = "Harga beli harus angka tidak negatif.";
    if (!is_numeric($data["harga_jual"]) || (float) $data["harga_jual"] < 0) $errors[] = "Harga jual harus angka tidak negatif.";
    if (!filter_var($data["stok"], FILTER_VALIDATE_INT) || (int) $data["stok"] < 0) $errors[] = "Stok harus bilangan bulat tidak negatif.";

    if (isset($_FILES["gambar"]) && $_FILES["gambar"]["error"] !== UPLOAD_ERR_NO_FILE) {
        $allowed = ["image/jpeg" => "jpg", "image/png" => "png", "image/gif" => "gif", "image/webp" => "webp"];
        $file = $_FILES["gambar"];
        $mime = mime_content_type($file["tmp_name"]);
        if ($file["error"] !== UPLOAD_ERR_OK) $errors[] = "Gagal mengunggah gambar.";
        elseif (!isset($allowed[$mime])) $errors[] = "Format gambar tidak didukung.";
        elseif ($file["size"] > 2 * 1024 * 1024) $errors[] = "Ukuran gambar maksimal 2 MB.";
        else {
            $folder = __DIR__ . "/../../assets/images";
            if (!is_dir($folder)) mkdir($folder, 0777, true);
            $filename = "barang_" . uniqid("", true) . "." . $allowed[$mime];
            if (move_uploaded_file($file["tmp_name"], $folder . "/" . $filename)) {
                $data["gambar"] = "assets/images/" . $filename;
            } else {
                $errors[] = "Gambar tidak dapat disimpan.";
            }
        }
    }

    if (!$errors) {
        try {
            $db = new Database();
            if ($db->insertBarang($data)) {
                $_SESSION["pesan"] = "Data barang berhasil disimpan.";
                header("Location: " . BASE_URL . "/barang/index");
                exit;
            }
            $errors[] = "Data barang gagal disimpan.";
        } catch (Throwable $e) {
            error_log($e->getMessage());
            $errors[] = "Terjadi kesalahan database.";
        }
    }
}
?>
<?php if ($errors): ?>
    <div class="error"><ul><?php foreach ($errors as $error): ?><li><?= htmlspecialchars($error) ?></li><?php endforeach; ?></ul></div>
<?php endif; ?>
<?php
$form = new Form(BASE_URL . "/barang/tambah", "Simpan", $data);
$form->addField("nama", "Nama Barang", "text", [], ["required" => true]);
$form->addField("kategori", "Kategori", "text", [], ["required" => true]);
$form->addField("harga_beli", "Harga Beli", "number", [], ["required" => true, "min" => "0", "step" => "0.01"]);
$form->addField("harga_jual", "Harga Jual", "number", [], ["required" => true, "min" => "0", "step" => "0.01"]);
$form->addField("stok", "Stok", "number", [], ["required" => true, "min" => "0"]);
$form->addField("gambar", "Gambar", "file", [], ["accept" => "image/jpeg,image/png,image/gif,image/webp"]);
$form->displayForm();
?>
