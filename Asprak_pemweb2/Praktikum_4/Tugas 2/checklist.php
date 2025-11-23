<?php
include 'controller.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST['id'];
    $status = isset($_POST['status']) ? 1 : 0; // Jika checkbox dicentang, status = 1 (selesai)

    if ($catatan->updateStatus($id, $status)) {
        echo "<script>window.location='index.php';</script>";
    }
}
?>
