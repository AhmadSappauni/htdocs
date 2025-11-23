<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $kd = $_POST['kd_skema'];

    $query = "DELETE FROM skema WHERE kd_skema ='$kd'";

    if (mysqli_query($koneksi, $query)) {
        $_SESSION['flash_data'] = 'Data Berhasil Dihapus';
        header("Location: " . BASE_URL . "skema");
    } else {
        $_SESSION['flash_data'] = 'Data Gagal Dihapus';
        header("Location: " . BASE_URL . "skema");
    }
    mysqli_close($koneksi);
}
?>