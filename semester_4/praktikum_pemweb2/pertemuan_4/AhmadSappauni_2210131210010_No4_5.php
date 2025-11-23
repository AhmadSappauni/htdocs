<?php
include("connect.php");
if(isset($_GET['nim'])){
    $nim = $_GET['nim'];
    $sql = "DELETE FROM bimbingan WHERE nim = '$nim'";
    $result = mysqli_query($conn, $sql);
    if($result){
        echo "Data Berhasil di hapus <a href='bimbingan.php'>Kembali</a>";
    }else{
        echo "Data Gagal di hapus<a href='bimbingan.php'>Kembali</a";
    }
} 
?>