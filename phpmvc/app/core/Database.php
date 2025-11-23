<?php
class Database {
    private $host = 'localhost:3308';
    private $dbname = 'mahasiswa';
    private $username = 'root';
    private $password = '';
    public $db;

    public function __construct() {
        $dsn = "mysql:host=$this->host;dbname=$this->dbname";
        try {
            $this->db = new PDO($dsn, $this->username, $this->password);
            $this->db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $error) {
            die("Koneksi gagal: " . $error->getMessage());
        }
    }
}
?>

