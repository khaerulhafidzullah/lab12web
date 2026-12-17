<?php
$errors = [];
$data = [
    "nama" => $_POST["nama"] ?? "",
    "email" => $_POST["email"] ?? "",
    "pass" => "",
    "tanggal_lahir" => $_POST["tanggal_lahir"] ?? "",
    "jenis_kelamin" => $_POST["jenis_kelamin"] ?? "",
    "agama" => $_POST["agama"] ?? "Islam",
    "hobi" => $_POST["hobi"] ?? [],
    "alamat" => $_POST["alamat"] ?? ""
];
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    foreach (["nama", "email", "tanggal_lahir", "jenis_kelamin", "alamat"] as $field) {
        if (trim((string) $data[$field]) === "") $errors[] = "Field " . str_replace("_", " ", $field) . " wajib diisi.";
    }
    if (!filter_var($data["email"], FILTER_VALIDATE_EMAIL)) $errors[] = "Email tidak valid.";
}
?>
<?php if ($errors): ?>
    <div class="error"><ul><?php foreach ($errors as $error): ?><li><?= htmlspecialchars($error) ?></li><?php endforeach; ?></ul></div>
<?php elseif ($_SERVER["REQUEST_METHOD"] === "POST"): ?>
    <div class="success">Data berhasil divalidasi.</div>
<?php endif; ?>
<?php
$form = new Form(BASE_URL . "/latihan/form", "Kirim", $data);
$form->addField("nama", "Nama", "text", [], ["required" => true]);
$form->addField("email", "Email", "email", [], ["required" => true]);
$form->addField("pass", "Password", "password", [], ["required" => true]);
$form->addField("tanggal_lahir", "Tanggal Lahir", "date", [], ["required" => true]);
$form->addField("jenis_kelamin", "Jenis Kelamin", "radio", ["L" => "Laki-laki", "P" => "Perempuan"], ["required" => true]);
$form->addField("agama", "Agama", "select", ["Islam" => "Islam", "Kristen" => "Kristen", "Katolik" => "Katolik", "Hindu" => "Hindu", "Budha" => "Budha"]);
$form->addField("hobi", "Hobi", "checkbox", ["Membaca" => "Membaca", "Coding" => "Coding", "Traveling" => "Traveling"]);
$form->addField("alamat", "Alamat Lengkap", "textarea", [], ["required" => true]);
$form->displayForm();
?>
