
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<body>
    
<div class="row">
    <h4>Selamat Datang di Dashboard</h4>
    <nav class="navbar bg-body-tertiary">
        <div class="container-fluid">
            <form class="d-flex" role="search" method="GET">
                <input class="form-control me-2" type="search" name="search" placeholder="Search Name" aria-label="Search">
                <button class="btn btn-outline-success" type="submit">Search</button>
            </form>
        </div>
    </nav>

    <div class="container">
        <table class="table table-bordered table-hover">
            <thead >
                <tr class="table">
                    <th class="text-center">No</th>
                    <th class="text-center">Kode Skema</th>
                    <th class="text-center">Nama Peserta</th>
                    <th class="text-center">Nama Skema</th>
                    <th class="text-center">Jenis Skema</th>
                    <th class="text-center">Jumlah Unit</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $search = isset($_GET['search']) ? $_GET['search'] : '';
                
                $query = "SELECT * FROM peserta JOIN skema USING (kd_skema)";
                if ($search) {
                    $query .= " WHERE nm_peserta LIKE '%$search%'";
                }

                $hasil = mysqli_query($koneksi, $query);
                $no = 0;
                if (mysqli_num_rows($hasil) > 0) {
                    foreach ($hasil as $data) {
                        $no++; ?>
                        <tr>
                            <td class="text-center"><?= $no; ?></td>
                            <td class="text-center"><?= $data["kd_skema"] ?></td>
                            <td><?= $data["nm_peserta"]; ?></td>
                            <td class="text-center"><?= $data["nm_skema"] ?></td>
                            <td><?= $data["jenis"]; ?></td>
                            <td class="text-center"><?= $data["jml_unit"]; ?></td>
                        </tr>
                    <?php }
                } else { ?>
                    <tr>
                        <td colspan="6" class="text-center">Nama tidak ditemukan</td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</div>
</body>
</html>