<?php
class Database
{
    protected mysqli $conn;

    public function __construct()
    {
        require __DIR__ . '/../config.php';
        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
        try {
            $this->conn = new mysqli(
                $config["host"],
                $config["username"],
                $config["password"],
                $config["db_name"]
            );
            $this->conn->set_charset("utf8mb4");
        } catch (mysqli_sql_exception $e) {
            error_log($e->getMessage());
            throw new RuntimeException("Koneksi database gagal.");
        }
    }

    public function query(string $sql): mysqli_result|bool
    {
        return $this->conn->query($sql);
    }

    public function getAllUsers(): array
    {
        $result = $this->conn->query("SELECT id, nama, email FROM users");
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function insertUser(string $nama, string $email): bool
    {
        $stmt = $this->conn->prepare("INSERT INTO users (nama, email) VALUES (?, ?)");
        $stmt->bind_param("ss", $nama, $email);
        return $stmt->execute();
    }

    public function getAllBarang(): array
    {
        $result = $this->conn->query(
            "SELECT id_barang, nama, kategori, harga_beli, harga_jual, stok, gambar
             FROM data_barang ORDER BY id_barang DESC"
        );
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function getBarang(int $id): ?array
    {
        $stmt = $this->conn->prepare("SELECT * FROM data_barang WHERE id_barang = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        return $row ?: null;
    }

    public function insertBarang(array $data): bool
    {
        $stmt = $this->conn->prepare(
            "INSERT INTO data_barang (nama, kategori, harga_beli, harga_jual, stok, gambar)
             VALUES (?, ?, ?, ?, ?, ?)"
        );
        $stmt->bind_param(
            "ssddis",
            $data["nama"],
            $data["kategori"],
            $data["harga_beli"],
            $data["harga_jual"],
            $data["stok"],
            $data["gambar"]
        );
        return $stmt->execute();
    }

    public function updateBarang(int $id, array $data): bool
    {
        $stmt = $this->conn->prepare(
            "UPDATE data_barang
             SET nama = ?, kategori = ?, harga_beli = ?, harga_jual = ?, stok = ?, gambar = ?
             WHERE id_barang = ?"
        );
        $stmt->bind_param(
            "ssddisi",
            $data["nama"],
            $data["kategori"],
            $data["harga_beli"],
            $data["harga_jual"],
            $data["stok"],
            $data["gambar"],
            $id
        );
        return $stmt->execute();
    }

    public function deleteUser(int $id): bool
    {
        $stmt = $this->conn->prepare("DELETE FROM users WHERE id = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

    public function deleteBarang(int $id): bool
    {
        $stmt = $this->conn->prepare("DELETE FROM data_barang WHERE id_barang = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

    public function close(): void
    {
        $this->conn->close();
    }
   
    public function findUserByEmail(string $email): ?array
    {
        $stmt = $this->conn->prepare(
            "SELECT id, nama, email, password_hash, role
             FROM users
             WHERE email = ?
             LIMIT 1"
        );

        $stmt->bind_param("s", $email);
        $stmt->execute();

        $result = $stmt->get_result();

        return $result->fetch_assoc() ?: null;
    }

    public function registerUser(
        string $nama,
        string $email,
        string $passwordHash
    ): bool {
        $role = "user";

        $stmt = $this->conn->prepare(
            "INSERT INTO users (nama, email, password_hash, role)
             VALUES (?, ?, ?, ?)"
        );

        $stmt->bind_param(
            "ssss",
            $nama,
            $email,
            $passwordHash,
            $role
        );

        return $stmt->execute();
    }

}
