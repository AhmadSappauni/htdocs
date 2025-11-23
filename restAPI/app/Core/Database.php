<?php 
class Database{
    private $host = 'localhost:3308';
    private $user = 'root';
    private  $pass = '';
    private $dbname = 'rest_api_db';
    public $conn;

    public function __construct(){
        $this->conn = new mysqli($this->host, $this->user, $this->pass, $this->dbname);
        if ($this->conn->connect_error){
            die("Koneksi gagal: ".$this->conn->connect_error);
        }
    }
}