<?php
include 'koneksi.php';

class Catatan {
    private $db;

    public function __construct($database) {
        $this->db = $database;
    }

    public function getAllCatatan() {
        $sql = "SELECT catatan.id, catatan.tanggal, catatan.keterangan, catatan.status, users.nama AS pengguna, categories.nama AS kategori
                FROM catatan
                JOIN users ON catatan.user_id = users.id
                JOIN categories ON catatan.category_id = categories.id
                ORDER BY catatan.tanggal DESC";
        return $this->db->conn->query($sql);
    }

    public function getUsers() {
        return $this->db->conn->query("SELECT * FROM users");
    }

    public function getCategories() {
        return $this->db->conn->query("SELECT * FROM categories");
    }
    public function tambahCatatan($user_id, $category_id, $tanggal, $keterangan) {
        $sql = "INSERT INTO catatan (user_id, category_id, tanggal, keterangan, status) 
                VALUES ('$user_id', '$category_id', '$tanggal', '$keterangan', 0)";
        return $this->db->conn->query($sql);
    }
    

    public function hapusCatatan($id) {
        $sql = "DELETE FROM catatan WHERE id = $id";
        return $this->db->conn->query($sql);
    }

    public function getCatatanById($id) {
        $sql = "SELECT * FROM catatan WHERE id = $id";
        $result = $this->db->conn->query($sql);
        return $result->fetch_assoc();
    }

    public function editCatatan($id, $user_id, $category_id, $tanggal, $keterangan) {
        $sql = "UPDATE catatan SET user_id = '$user_id', category_id = '$category_id', 
                tanggal = '$tanggal', keterangan = '$keterangan' WHERE id = $id";
        return $this->db->conn->query($sql);
    }

    public function updateStatus($id, $status) {
        $sql = "UPDATE catatan SET status = $status WHERE id = $id";
        return $this->db->conn->query($sql);
    }

    public function getCatatanByStatus($status) {
        $sql = "SELECT catatan.id, catatan.tanggal, catatan.keterangan, users.nama AS pengguna, categories.nama AS kategori
                FROM catatan
                JOIN users ON catatan.user_id = users.id
                JOIN categories ON catatan.category_id = categories.id
                WHERE catatan.status = $status
                ORDER BY catatan.tanggal DESC";
        return $this->db->conn->query($sql);
    }
    
    
}

$database = new Database();
$catatan = new Catatan($database);
?>
