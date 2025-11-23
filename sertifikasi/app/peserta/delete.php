<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $id_peserta = $_POST['id'];

    $query = "DELETE FROM peserta WHERE id ='$id_peserta'";

    if (mysqli_query($koneksi, $query)) {
        $_SESSION['flash_data'] = 'Data Berhasil Dihapus';
        header("Location: " . BASE_URL . "peserta");
    } else {
        $_SESSION['flash_data'] = 'Data Gagal Dihapus';
        header("Location: " . BASE_URL . "peserta");
    }
    mysqli_close($koneksi);
}
?>