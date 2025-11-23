<?php
$conn = mysqli_connect("localhost:3308", "root", "", "php_sql");

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $sql = "DELETE FROM students WHERE id = $id";
    $updateResult = mysqli_query($conn, $sql);

    if ($updateResult) {
        echo "Data berhasil dihapus. <a href='praktikum12.php'>Kembali ke Daftar Mahasiswa</a>";
        exit();
    } else {
        echo "Gagal menghapus data";
    }
}