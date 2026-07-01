<?php
// Class untuk koneksi ke database menggunakan PDO
class Database
{
    private $host = "localhost";
    private $db_name = "uas_251011700913_pendaftaran_event";
    private $username = "root";
    private $password = "";
    public $conn;

    // Fungsi untuk membuka koneksi database
    public function connect()
    {
        $this->conn = null;
        try {
            $this->conn = new PDO(
                "mysql:host=" . $this->host . ";dbname=" . $this->db_name,
                $this->username,
                $this->password
            );
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $e) {
            echo "Koneksi database gagal: " . $e->getMessage();
        }
        return $this->conn;
    }
}
