<?php
    $conn = mysqli_connect("localhost:3308", "root", "", "php_sql");
    $sql = "SELECT id, nama, nim, prodi FROM students";
    $result = mysqli_query($conn, $sql);
    $students = mysqli_fetch_all($result, MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Prak 12</title>
</head>
<body>
    <H1>Daftar Mahasiswa</H1>
    <a href='tambah.php'>Tambah Mahasiswa</a>
    <p></p>
    <table border = "1">
        <tr>
            <td>No.</td>
            <td>Id</td>
            <td>Nama</td>
            <td>NIM</td>
            <td>Prodi</td>
            <td>Aksi</td>
        </tr>
        <?php $no = 1; ?>
        <?php foreach($students as $student) : ?>
            <tr>
                <td><?= $no ?></td>
                <td><?= $student["id"]?></td>
                <td><?= $student["nama"]?></td>
                <td><?= $student["nim"]?></td>
                <td><?= $student["prodi"]?></td>
                <td><a href='edit.php?id=<?= $student["id"] ?>'> Edit </a>|<a href='hapus.php?id=<?= $student["id"] ?>'> Hapus </a></td>
            </tr>
        <?php $no++; ?>
        <?php endforeach; ?>
    </table>
</body>
</html>