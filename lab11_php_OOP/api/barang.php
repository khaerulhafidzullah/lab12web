
<?php
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

require_once __DIR__ . '/../class/Database.php';

header('Content-Type: application/json; charset=utf-8');

$method = $_SERVER['REQUEST_METHOD'];

$db = null;

try {
    $db = new Database();

    // METHOD GET: Mengambil data barang
    if ($method === 'GET') {
        $data = $db->getAllBarang();

        echo json_encode([
            'success' => true,
            'data' => $data
        ], JSON_UNESCAPED_UNICODE);

        exit;
    }

    // METHOD POST: Menambahkan data barang
    if ($method === 'POST') {

        // Memeriksa apakah pengguna sudah login
        if (!isset($_SESSION['user'])) {
            http_response_code(401);

            echo json_encode([
                'success' => false,
                'message' => 'Silakan login terlebih dahulu'
            ]);

            exit;
        }

        // Membaca JSON dari browser
        $input = json_decode(
            file_get_contents('php://input'),
            true
        );

        if (!is_array($input)) {
            http_response_code(400);

            echo json_encode([
                'success' => false,
                'message' => 'Format JSON tidak valid'
            ]);

            exit;
        }

        // Mengambil data input
        $data = [
            'nama' => trim($input['nama'] ?? ''),
            'kategori' => trim($input['kategori'] ?? ''),
            'harga_beli' => $input['harga_beli'] ?? '',
            'harga_jual' => $input['harga_jual'] ?? '',
            'stok' => $input['stok'] ?? '',
            'gambar' => ''
        ];

        // Validasi
        if (
            $data['nama'] === '' ||
            $data['kategori'] === '' ||
            !is_numeric($data['harga_beli']) ||
            !is_numeric($data['harga_jual']) ||
            filter_var($data['stok'], FILTER_VALIDATE_INT) === false ||
            (float)$data['harga_beli'] < 0 ||
            (float)$data['harga_jual'] < 0 ||
            (int)$data['stok'] < 0
        ) {
            http_response_code(400);

            echo json_encode([
                'success' => false,
                'message' => 'Data barang tidak valid atau belum lengkap'
            ]);

            exit;
        }

        // Menyimpan data menggunakan Database.php
        if ($db->insertBarang($data)) {
            http_response_code(201);

            echo json_encode([
                'success' => true,
                'message' => 'Barang berhasil ditambahkan'
            ]);

        } else {
            http_response_code(500);

            echo json_encode([
                'success' => false,
                'message' => 'Gagal menyimpan barang'
            ]);
        }

        exit;
    }

    // Method selain GET dan POST ditolak
    http_response_code(405);

    echo json_encode([
        'success' => false,
        'message' => 'Method tidak diizinkan'
    ]);

} catch (Throwable $e) {

    error_log($e->getMessage());

    http_response_code(500);

    echo json_encode([
        'success' => false,
        'message' => 'Terjadi kesalahan pada server'
    ]);

} finally {
    if ($db !== null) {
        $db->close();
    }
}
