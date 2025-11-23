<a href="?tabel=1" class="btn btn-secondary">Back</a>
<h1>TABLE 1 join TABLE 2</h1>
<table class="table">
        <thead>
            <tr>
                <th scope="col">ID</th>
                <th scope="col">NIK</th>
                <th scope="col">Nama</th>
                <th scope="col">Alamat</th>
                <th scope="col">Pekerjaan</th>
                <th scope="col">Hobi</th>
            </tr>
        </thead>
        <tbody>
            <tr>
            <?php foreach ($join as $joins) : ?>
                <td><?= $joins['id'] ?></td>
                <td><?= $joins['nik'] ?></td>
                <td><?= $joins['nama'] ?></td>
                <td><?= $joins['alamat'] ?></td>
                <td><?= $joins['pekerjaan'] ?></td>
                <td><?= $joins['hobi'] ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>