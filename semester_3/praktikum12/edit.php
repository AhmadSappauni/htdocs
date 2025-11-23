<?php
$conn = mysqli_connect("localhost:3308", "root", "", "php_sql");

if (isset($_POST['submit'])) {
    $id = $_POST['id'];
    $nama = $_POST['nama'];
    $nim = $_POST['nim'];
    $prodi = $_POST['prodi'];

    $sql = "UPDATE students SET nama = '$nama', nim = '$nim', prodi = '$prodi' WHERE id = $id";
    $updateResult = mysqli_query($conn, $sql);

    if ($updateResult) {
        echo "Data berhasil diupdate. <a href='praktikum12.php'>Kembali ke Daftar Mahasiswa</a>";
        exit();
    } else {
        echo "Gagal mengupdate data";
    }
}

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $query = "SELECT * FROM students WHERE id = $id";
    $result = mysqli_query($conn, $query);

    if ($result && $data = mysqli_fetch_assoc($result)) {
        ?>
        <!DOCTYPE html>
        <html lang="id">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>Edit Mahasiswa</title>
        </head>
        <body>
            <h1>Edit Mahasiswa</h1>
            <form action="" method="POST">
                <label for="id">Id</label>
                <input type="text" id="id" name="id" value="<?php echo $data['id']; ?>" readonly>
                <br><br>
                <label for="nama">Nama</label>
                <input type="text" id="nama" name="nama" value="<?php echo $data['nama']; ?>">
                <br><br>
                <label for="nim">NIM</label>
                <input type="text" id="nim" name="nim" value="<?php echo $data['nim']; ?>" readonly>
                <br><br>
                <label for="prodi">Prodi</label>
                <input type="text" id="prodi" name="prodi" value="<?php echo $data['prodi']; ?>">
                <br><br>
                <button type="submit" name="submit">Simpan Perubahan</button><button type="submit" name="cancel"><a href='praktikum12.php'>Batal edit</a></button>
            </form>
        </body>
        </html>
        <?php
    } else {
        echo "Data tidak ditemukan.";
    }
}
?>
