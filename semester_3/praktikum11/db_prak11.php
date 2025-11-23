<?php
    // $conn = mysqli_connect("localhost:3308", "root", "", "db_prak11");
    // $sql = "SELECT nama, nim FROM mahasiswa";
    // $result = mysqli_query($conn, $sql);

    // $row = mysqli_fetch_assoc($result);

    // while($row) {
    //     echo "Nama : " . $row['nama']. " " . $row["nim"]. "<br>";

    //     $row = mysqli_fetch_assoc($result);
    // }
?>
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
    <title>praktikum11</title>
</head>
<body>
    <table border = "1">
        <tr>
            <td>No.</td>
            <td>Id</td>
            <td>Nama</td>
            <td>NIM</td>
            <td>Prodi</td>
        </tr>
        <?php $no = 1; ?>
        <?php foreach($students as $students) : ?>
            <tr>
                <td><?= $no ?></td>
                <td><?= $students["id"]?></td>
                <td><?= $students["nama"]?></td>
                <td><?= $students["nim"]?></td>
                <td><?= $students["prodi"]?></td>
            </tr>
        <?php $no++; ?>
        <?php endforeach; ?>
    </table>
</body>
</html>