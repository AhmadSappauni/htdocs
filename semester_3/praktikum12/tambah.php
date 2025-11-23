<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Data</title>
</head>
<body>
    <form action="" method="GET">
        <label for="id">Id</label>
        <input type="number" id="id" name="id">
        <br><br>
        <label for="nama">Nama</label>
        <input type="text" id="nama" name="nama">
        <br><br>
        <label for="nim">NIM</label>
        <input type="text" id="nim" name="nim">
        <br><br>
        <label for="prodi">Prodi</label>
        <input type="text" id="prodi" name="prodi">
        <br><br>
        <button type="submit" name="submit">Kirim</button>
        <br><br>
    </form>
</body>
</html>
<?php
    if(isset($_GET["submit"])){
        echo "Anda Memasukan data yaitu ". $_GET["nama"]." ". $_GET["prodi"] . "<br><br>";
        $id = $_GET["id"];
        $nama = $_GET["nama"];
        $nim = $_GET["nim"];
        $prodi = $_GET["prodi"];
        $conn = mysqli_connect("localhost:3308","root","","php_sql");
        $sql = "INSERT INTO students (id, nama, nim, prodi) VALUES ( $id, '$nama', '$nim', '$prodi' )";

        if (mysqli_query($conn, $sql)){
            echo "Berhasil menambah data <a href='praktikum12.php'>Kembali ke Daftar Mahasiswa</a>";
        }else{
            echo "Gagal menambah data";
        }
    }
?>