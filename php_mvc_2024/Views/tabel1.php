<h1>TABEL 1</h1>
<a href="../App/createMine.php" class="btn btn-primary">Tambahkan Data</a>
<table class="table">
        <thead>
            <tr>
                <th scope="col">ID</th>
                <th scope="col">Nama</th>
                <th scope="col">Pekerjaan</th>
                <th scope="col">Aksi</th>
            </tr>
        </thead>
        <tbody>
            <tr>
            <?php foreach ($mine as $mines) : ?>
                <td><?= $mines['id'] ?></td>
                <td><?= $mines['nama'] ?></td>
                <td><?= $mines['pekerjaan'] ?></td>
                <td>
                    <a href="../App/updateMine.php?id=<?= $mines['id'] ?>" class="btn btn-primary">Edit</a>
                    <a href="../App/deleteMine.php?id=<?= $mines['id'] ?>" class="btn btn-danger">Hapus</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>