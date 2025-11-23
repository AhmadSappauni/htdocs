<?php
include 'controller.php';

$database = new Database();
$catatan = new Catatan($database);
$catatanList = $catatan->getAllCatatan();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Catatan Harian</title>
</head>
<body>
    <h2>Catatan Harian</h2>
    <a href="sudah.php">✅ Lihat Catatan Selesai</a> |
    <a href="belum.php">⏳ Lihat Catatan Belum Selesai</a><br><br>
    <a href="tambah_catatan.php">Tambah Catatan</a>
    
    <br><br>

    <table border="1">
        <tr>
            <th>Tanggal</th>
            <th>Keterangan</th>
            <th>Pengguna</th>
            <th>Kategori</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>
        <?php while ($row = $catatanList->fetch_assoc()) { ?>
        <tr>
            <td><?= $row['tanggal'] ?></td>
            <td><?= $row['keterangan'] ?></td>
            <td><?= $row['pengguna'] ?></td>
            <td><?= $row['kategori'] ?></td>
            <td>
                <form method="POST" action="checklist.php">
                    <input type="hidden" name="id" value="<?= $row['id'] ?>">
                    <input type="checkbox" name="status" onchange="this.form.submit()" <?= $row['status'] ? 'checked' : '' ?>>
                </form>
            </td>

            <td>
                <a href="edit_catatan.php?id=<?= $row['id']; ?>">Edit</a> |
                <a href="hapus_catatan.php?id=<?= $row['id']; ?>" onclick="return confirm('Yakin ingin menghapus?')">Hapus</a>
            </td>
        </tr>
        <?php } ?>
    </table>
</body>
</html>
