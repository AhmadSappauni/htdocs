<?php
    $students = [
        [
        "nama" => "Ahmadi Akmal",
        "nim" => "2010131210010",
        "prodi" => "Pendidikan Komputer"
        ],
        [
        "nama" => "Aulia Yana",
        "nim" => "1910131210010",
        "prodi" => "Pendidikan Sejarah"
        ],
        [
        "nama" => "Dede Mahendra",
        "nim" => "1810131210010",
        "prodi" => "Pendidikan Komputer"
        ]
        ];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>P11</title>
</head>
<body>
    <table border ="1">
        <tr>
            <td>No.</td>
            <td>Nama</td>
            <td>NIM</td>
            <td>Prodi</td>
        </tr>
        <?php $no = 1; ?>
        <?php foreach($students as $students) : ?>
            <tr>
                <td><?= $no ?></td>
                <td><?= $students["nama"]?></td>
                <td><?= $students["nim"]?></td>
                <td><?= $students["prodi"]?></td>
            </tr>
        <?php $no++; ?>
        <?php endforeach; ?>
    </table>
</body>
</html>