<?php
// Model Peserta - mengatur data pendaftaran event (CRUD + Searching)
class Peserta
{
    private $conn;
    private $table = "pendaftaran_event";

    public $id;
    public $nama_peserta;
    public $email;
    public $no_telepon;
    public $nama_event;
    public $tanggal_event;
    public $status;
    public $bukti_pembayaran;

    public function __construct($db)
    {
        $this->conn = $db;
    }

    // READ semua data, atau berdasarkan kata kunci pencarian
    public function getAll($keyword = "")
    {
        $query = "SELECT * FROM " . $this->table;

        if (!empty($keyword)) {
            $query .= " WHERE nama_peserta LIKE :keyword
                        OR nama_event LIKE :keyword
                        OR email LIKE :keyword";
        }
        $query .= " ORDER BY id ASC";

        $stmt = $this->conn->prepare($query);

        if (!empty($keyword)) {
            $like = "%" . $keyword . "%";
            $stmt->bindParam(":keyword", $like);
        }

        $stmt->execute();
        return $stmt;
    }

    // READ satu data berdasarkan id
    public function getById($id)
    {
        $query = "SELECT * FROM " . $this->table . " WHERE id = :id LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // CREATE data baru
    public function create()
    {
        $query = "INSERT INTO " . $this->table . "
                  (id, nama_peserta, email, no_telepon, nama_event, tanggal_event, status, bukti_pembayaran)
                  VALUES (:id, :nama_peserta, :email, :no_telepon, :nama_event, :tanggal_event, :status, :bukti_pembayaran)";
        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(":id", $this->id);
        $stmt->bindParam(":nama_peserta", $this->nama_peserta);
        $stmt->bindParam(":email", $this->email);
        $stmt->bindParam(":no_telepon", $this->no_telepon);
        $stmt->bindParam(":nama_event", $this->nama_event);
        $stmt->bindParam(":tanggal_event", $this->tanggal_event);
        $stmt->bindParam(":status", $this->status);
        $stmt->bindParam(":bukti_pembayaran", $this->bukti_pembayaran);

        return $stmt->execute();
    }

    // UPDATE data
    public function update()
    {
        $query = "UPDATE " . $this->table . "
                  SET nama_peserta = :nama_peserta,
                      email = :email,
                      no_telepon = :no_telepon,
                      nama_event = :nama_event,
                      tanggal_event = :tanggal_event,
                      status = :status,
                      bukti_pembayaran = :bukti_pembayaran
                  WHERE id = :id";
        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(":id", $this->id);
        $stmt->bindParam(":nama_peserta", $this->nama_peserta);
        $stmt->bindParam(":email", $this->email);
        $stmt->bindParam(":no_telepon", $this->no_telepon);
        $stmt->bindParam(":nama_event", $this->nama_event);
        $stmt->bindParam(":tanggal_event", $this->tanggal_event);
        $stmt->bindParam(":status", $this->status);
        $stmt->bindParam(":bukti_pembayaran", $this->bukti_pembayaran);

        return $stmt->execute();
    }

    // DELETE data
    public function delete($id)
    {
        $query = "DELETE FROM " . $this->table . " WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $id);
        return $stmt->execute();
    }
}
