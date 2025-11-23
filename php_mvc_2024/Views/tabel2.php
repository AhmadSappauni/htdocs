<h1>TABLE 2</h1>
<a href="../App/createYour.php" class="btn btn-primary">Tambahkan Data</a>
<table class="table">
    <thead>
        <tr>
            <th scope="col">NIK</th>
            <th scope="col">Alamat</th>
            <th scope="col">Hobi</th>
            <th scope="col">Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($your as $yours) : ?>
            <tr>
                <td><?= $yours['nik'] ?></td>
                <td><?= $yours['alamat'] ?></td>
                <td><?= $yours['hobi'] ?></td>
                <td>
                    <a href="../App/updateYour.php?nik=<?= $yours['nik'] ?>&id=<?= $yours['id'] ?>" class="btn btn-primary">Edit</a>
                    <a href="../App/deleteYour.php?nik=<?= $yours['nik'] ?>" class="btn btn-danger">Hapus</a>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>
