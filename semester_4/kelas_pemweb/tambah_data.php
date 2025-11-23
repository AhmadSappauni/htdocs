<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Data Mobil</title>
</head>
<body>
    <form action="" method="GET">
        <label for="id">Id</label>
        <input type="text" id="id" name="id">
        <br><br>
        <label for="nama">Nama</label>
        <input type="text" id="nama" name="nama">
        <br><br>
        <label for="warna">Warna</label>
        <input type="text" id="warna" name="warna">
        <br><br>
        <label for="tahun">Tahun</label>
        <input type="number" id="tahun" name="tahun">
        <br><br>
        <label for="harga">Harga</label>
        <input type="decimal" id="harga" name="harga">
        <br><br>
        <button type="submit" name="submit">Kirim</button>
        <br><br>
    </form>
</body>
</html>
<?php
    if(isset($_GET["submit"])){
        echo "Anda Memasukan data yaitu ". $_GET["nama"]." ". $_GET["warna"] ." ".$_GET["tahun"]." ".$_GET["harga"]. "<br><br>";
        $id = $_GET["id"];
        $name = $_GET["nama"];
        $color = $_GET["warna"];
        $year = $_GET["tahun"];
        $cost = $_GET["harga"];
        $conn = mysqli_connect("localhost:3308","root","","db_mobil");
        $sql = "INSERT INTO cars (id, nama, warna, tahun, harga ) VALUES ( '$id', '$name', '$color', '$year', '$cost' )";

        if (mysqli_query($conn, $sql)){
            echo "Berhasil menambah data <a href='from_awal.php'>Kembali ke Daftar Mobil</a>";
        }else{
            echo "Gagal menambah data";
        }
    }
?>