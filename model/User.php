<?php
// Model User - mengatur data user (login & registrasi)
class User
{
    private $conn;
    private $table = "users";

    // Properti (dibuat private supaya menerapkan enkapsulasi)
    public $id;
    public $username;
    public $nama_lengkap;
    public $password;

    public function __construct($db)
    {
        $this->conn = $db;
    }

    // Cek apakah username sudah terdaftar
    public function cekUsername($username)
    {
        $query = "SELECT id FROM " . $this->table . " WHERE username = :username LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":username", $username);
        $stmt->execute();
        return $stmt->rowCount() > 0;
    }

    // Simpan user baru (registrasi)
    public function register()
    {
        $query = "INSERT INTO " . $this->table . " (username, nama_lengkap, password)
                  VALUES (:username, :nama_lengkap, :password)";
        $stmt = $this->conn->prepare($query);

        $passwordHash = password_hash($this->password, PASSWORD_DEFAULT);

        $stmt->bindParam(":username", $this->username);
        $stmt->bindParam(":nama_lengkap", $this->nama_lengkap);
        $stmt->bindParam(":password", $passwordHash);

        return $stmt->execute();
    }

    // Cek login, kembalikan data user jika cocok
    public function login($username, $password)
    {
        $query = "SELECT id, username, nama_lengkap, password FROM " . $this->table . "
                  WHERE username = :username LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":username", $username);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            // Cocokkan password yang di-hash
            if (password_verify($password, $row['password'])) {
                return $row;
            }
        }
        return false;
    }
}
