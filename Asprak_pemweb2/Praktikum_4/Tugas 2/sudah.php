<?php
include 'controller.php';

$database = new Database();
$catatan = new Catatan($database);
$result = $catatan->getCatatanByStatus(1); // Status 1 = sudah selesai
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Catatan Selesai</title>
</head>
<body>
    <h2>✅ Catatan yang Sudah Selesai</h2>
    <a href="index.php">🔙 Kembali ke Semua Catatan</a>

    <table border="1">
        <tr>
            <th>Tanggal</th>
            <th>Keterangan</th>
            <th>Pengguna</th>
            <th>Kategori</th>
        </tr>
        <?php while ($row = $result->fetch_assoc()) { ?>
        <tr>
            <td><?= $row['tanggal'] ?></td>
            <td><?= $row['keterangan'] ?></td>
            <td><?= $row['pengguna'] ?></td>
            <td><?= $row['kategori'] ?></td>
        </tr>
        <?php } ?>
    </table>
</body>
</html>
