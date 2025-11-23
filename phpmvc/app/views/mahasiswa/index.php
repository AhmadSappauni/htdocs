<h3>Daftar Mahasiswa</h3>
<table border="1">
    <tr>
        <th>ID</th>
        <th>Nama</th>
        <th>NIM</th>
    </tr>
    <?php foreach ($data['mhs'] as $mhs) : ?>
    <tr>
        <td><?= $mhs['id']; ?></td>
        <td><?= $mhs['nama']; ?></td>
        <td><?= $mhs['nim']; ?></td>
    </tr>
    <?php endforeach; ?>
</table>

