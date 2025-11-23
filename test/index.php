<?php
//     $conn = mysqli_connect('localhost:3308','root','','test');
//     $sql = "INSERT INTO mahasiswa VALUES (1,'Ahmad','2210131210010')";
//     $result = mysqli_query($conn, $sql);

//     // $row = mysqli_fetch_assoc($result);

//     // echo "<h1>Data Produk</h1>";
//     // while ($row){
//     //     echo "<p>ID: ". $row["id_barang"]. " - Nama: ". $row["nama_barang"]. " - Harga: ". $row["harga_barang"]. "</p>";
//     //     $row = mysqli_fetch_assoc($result);
//     // };
//     if ($result){
//         echo "data berhasil di tambahkan";
//     }else {
//         echo "Gagal";
//     };
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
<form action='latihan_post.php' method="POST">
        <label for='nama'>Nama</label>
        <input type="text" name='nama' id ='nama'>
        <br><br>
        <label for='nim'>Nim</label>
        <input type='text' name='nim' id='nim'>
        <br><br>
        <button type="submit" name="submit">Kirim</button>
    </form>
</body>
</html>