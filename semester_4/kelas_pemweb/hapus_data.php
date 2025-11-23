<?php
$conn = mysqli_connect("localhost:3308", "root", "", "db_mobil");

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $sql = "DELETE FROM cars WHERE id = '$id'";
    $updateResult = mysqli_query($conn, $sql);

    if ($updateResult) {
        echo "Data berhasil dihapus. <a href='from_awal.php'>Kembali ke Daftar Mobil</a>";
        exit();
    } else {
        echo "Gagal menghapus data";
    }
}