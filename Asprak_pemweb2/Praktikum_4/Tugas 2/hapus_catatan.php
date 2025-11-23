<?php
include 'controller.php';

$id = $_GET['id'];
if ($catatan->hapusCatatan($id)) {
    echo "<script>alert('Catatan berhasil dihapus!'); window.location='index.php';</script>";
}
?>
