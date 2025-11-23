<?php
class Database {
    private $host = "localhost:3308";
    private $user = "root";
    private $password = "";
    private $dbname = "catatan_harian";
    public $conn;

    public function __construct() {
        $this->conn = new mysqli($this->host, $this->user, $this->password, $this->dbname);
        if ($this->conn->connect_error) {
            die("Koneksi gagal: " . $this->conn->connect_error);
        }
    }
}
?>
