<?php
include "koneksi.php";
$id = $_GET['id'];

if (mysqli_query($koneksi, "DELETE FROM barang WHERE id_barang='$id'")) {
    header("Location: index.php?pesan=Data berhasil dihapus!");
} else {
    header("Location: index.php?pesan=Gagal menghapus data!");
}
?>
