<?php
class Mahasiswa_model{
    private $db;
    private $stmt;
    public function __construct(){
        $database = new Database();
        $this->db = $database->db;
    }
    public function getAllMahasiswa(){
        $this->stmt = $this->db->prepare('SELECT * FROM daftar_mahasiswa');
        $this->stmt->execute();
        return $this->stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}

