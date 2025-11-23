<?php
    $conn = mysqli_connect("localhost:3308", "root", "", "db_mobil");
    $sql = "SELECT id, nama, warna, tahun, harga FROM cars";
    $result = mysqli_query($conn, $sql);
    $cars = mysqli_fetch_all($result, MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tugas 4</title>
    <link rel="stylesheet" href="css_formulir.css">
</head>
<body>
    <H1>Daftar Mobil</H1>
    <a href='tambah_data.php' id="tambah">Tambah Mobil</a>
    <p></p>
    <div id="tabel">
    <table border = "1">
        <tr>
            <div>
            <th>No.</th>
            <th>Id Mobil</th>
            <th>Nama</th>
            <th>Warna</th>
            <th>Tahun</th>
            <th>Harga</th>
            <th>Aksi</th>
            </div>
        </tr>
        <?php $no = 1; ?>
        <?php foreach($cars as $car) : ?>
            <tr>
                <th><?= $no."." ?></td>
                <td><?= $car["id"]?></td>
                <td><?= $car["nama"]?></td>
                <td><?= $car["warna"]?></td>
                <td><?= $car["tahun"]?></td>
                <td><?= $car["harga"]?></td>
                <td><a href='edit_data.php?id=<?= $car["id"] ?>' id="edit"> Edit </a><a href='hapus_data.php?id=<?= $car["id"] ?>' id="hapus"> Hapus </a></td>
            </tr>
        <?php $no++; ?>
        <?php endforeach; ?>
    </table>
    </div>
</body>
</html>