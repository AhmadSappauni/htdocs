<?php
// Koneksi ke database
$servername = "localhost:3308";
$username = "root";
$password = "";
$database = "crud_db";

$conn = new mysqli($servername, $username, $password, $database);
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

// Ambil ID presensi dan mata pelajaran dari URL
$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$mata_pelajaran_id = isset($_GET['mata_pelajaran_id']) ? (int) $_GET['mata_pelajaran_id'] : 0;

if ($id) {
    $sql = "DELETE FROM presensi WHERE id = $id";
    $conn->query($sql);
}

// Redirect kembali ke halaman presensi yang sesuai
header("Location: index.php?mata_pelajaran_id=" . $mata_pelajaran_id);
exit();
?>
