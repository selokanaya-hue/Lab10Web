<?php
class Database
{
    protected $conn;

    public function __construct()
    {
        require __DIR__ . '/../config.php';
        $this->conn = new mysqli(
            $config["host"], $config["username"],
            $config["password"], $config["db_name"]
        );
        if ($this->conn->connect_error) {
            error_log($this->conn->connect_error);
            throw new RuntimeException("Koneksi database gagal.");
        }
        $this->conn->set_charset("utf8mb4");
    }

    public function query($sql)
    {
        return $this->conn->query($sql);
    }

    // ---------- USERS ----------
    public function getAllUsers()
    {
        $result = $this->conn->query("SELECT id, nama, email FROM users");
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function insertUser($nama, $email)
    {
        $stmt = $this->conn->prepare("INSERT INTO users (nama, email) VALUES (?, ?)");
        $stmt->bind_param("ss", $nama, $email);
        return $stmt->execute();
    }

    public function deleteUser($id)
    {
        $stmt = $this->conn->prepare("DELETE FROM users WHERE id = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

    // ---------- ARTIKEL ----------
    public function getAllArtikel()
    {
        $r = $this->conn->query("SELECT id, judul, status, created_at FROM artikel ORDER BY id DESC");
        return $r->fetch_all(MYSQLI_ASSOC);
    }

    public function getArtikel($id)
    {
        $stmt = $this->conn->prepare("SELECT id, judul, isi, status FROM artikel WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc(); // null jika tidak ada
    }

    public function insertArtikel($judul, $isi, $status)
    {
        $stmt = $this->conn->prepare("INSERT INTO artikel (judul, isi, status) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $judul, $isi, $status);
        return $stmt->execute();
    }

    public function updateArtikel($id, $judul, $isi, $status)
    {
        $stmt = $this->conn->prepare("UPDATE artikel SET judul = ?, isi = ?, status = ? WHERE id = ?");
        $stmt->bind_param("sssi", $judul, $isi, $status, $id);
        return $stmt->execute();
    }

    public function deleteArtikel($id)
    {
        $stmt = $this->conn->prepare("DELETE FROM artikel WHERE id = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

    public function close()
    {
        $this->conn->close();
    }
}
