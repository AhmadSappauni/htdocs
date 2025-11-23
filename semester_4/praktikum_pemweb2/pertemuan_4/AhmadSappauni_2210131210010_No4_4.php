<?php
include("connect.php");

if (isset($_GET['nim'])) {
    $nim = $_GET['nim'];
    $query = "SELECT * FROM bimbingan WHERE nim = '$nim'";
    $result = mysqli_query($conn, $query);

    if ($result && $data = mysqli_fetch_assoc($result)) {
        ?>
        <!DOCTYPE html>
        <html lang="id">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>Edit Bimbingan</title>
        </head>
        <body>
            <h1>Edit Bimbingan</h1>
            <form action="" method="POST">
                <label for="judul">Judul</label>
                <input type="text" id="judul" name="judul" value="<?php echo $data['judul']; ?>">
                <br><br>
                <label for="nama">Nama</label>
                <select name="nama">
                    <?php
                    $sql_mahasiswa = "SELECT nim, nama FROM mahasiswa";
                    $result_mahasiswa = mysqli_query($conn, $sql_mahasiswa);
                    while ($row_mahasiswa = mysqli_fetch_assoc($result_mahasiswa)){
                        echo "<option value='" . $row_mahasiswa['nim'] . "'>" . $row_mahasiswa['nama'] . "</option>";
                    }
                    ?>
                </select>
                <br><br>
                <label for="nip_dospem_1">Pilih Dosen Pembimbing 1</label>
                <select name="nip_dospem_1" id="nip_dospem_1">
                    <?php
                    $sql_dosen = "SELECT nip, nama FROM dosen";
                    $result_dosen = mysqli_query($conn, $sql_dosen);
                    while ($row_dosen = mysqli_fetch_assoc($result_dosen)){
                        echo "<option value='". $row_dosen['nip'] . "'>" .$row_dosen['nama']."</option>";
                    }
                    ?>
                </select>
                <br><br>
                <label for="nip_dospem_2">Pilih Dosen Pembimbing 2</label>
                <select name="nip_dospem_2" id="nip_dospem_2">
                    <?php
                    mysqli_data_seek($result_dosen, 0);
                    while ($row_dosen2 = mysqli_fetch_assoc($result_dosen)){
                        echo "<option value='". $row_dosen2['nip'] . "'>" .$row_dosen2['nama']."</option>";
                    }
                    ?>
                </select>
                <br><br>
                <button type="submit" name="edit">Simpan Perubahan</button>
                <a href='bimbingan.php'>Batal edit</a>
                <input type="hidden" name="nim" value="<?php echo $nim; ?>">
            </form>
        </body>
        </html>
        <?php
    } else {
        echo "Data tidak ditemukan.";
    }
}
if (isset($_POST['edit'])) {
    $nim = $_POST['nim'];
    $nama = $_POST['nama'];
    $judul = $_POST['judul'];
    $dospem_1 = $_POST['nip_dospem_1'];
    $dospem_2 = $_POST['nip_dospem_2'];

    $sql = "UPDATE bimbingan SET judul = '$judul', nim = '$nama', nip_dospem_1 = '$dospem_1', nip_dospem_2 ='$dospem_2' WHERE nim = '$nim'";
    $updateResult = mysqli_query($conn, $sql);

    if ($updateResult) {
        echo "Data berhasil diupdate. <a href='bimbingan.php'>Kembali ke Daftar Mahasiswa</a>";
        exit();
    } else {
        echo "Gagal mengupdate data";
    }
}

?>
