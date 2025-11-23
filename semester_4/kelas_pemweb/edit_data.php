<?php
$conn = mysqli_connect("localhost:3308", "root", "", "db_mobil");

if (isset($_POST['submit'])) {
    $id = $_POST['id'];
    $name = $_POST['nama'];
    $color = $_POST['warna'];
    $year = $_POST['tahun'];
    $cost = $_POST['harga'];

    $sql = "UPDATE cars SET nama = '$name', warna = '$color', tahun = '$year', harga = '$cost' WHERE id = '$id'";
    $updateResult = mysqli_query($conn, $sql);

    if ($updateResult) {
        echo "Data berhasil diupdate. <a href='from_awal.php'>Kembali ke Daftar Mahasiswa</a>";
        exit();
    } else {
        echo "Gagal mengupdate data";
    }
}

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $query = "SELECT * FROM cars WHERE id = '$id'";
    $result = mysqli_query($conn, $query);

    if ($result && $data = mysqli_fetch_assoc($result)) {
        ?>
        <!DOCTYPE html>
        <html lang="id">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>Edit Data</title>
        </head>
        <body>
            <h1>Edit Data Mobil <?php echo $data['nama']?></h1>
            <form action="" method="POST">
                <label for="id">Id</label>
                <input type="text" id="id" name="id" value="<?php echo $data['id']; ?>" readonly>
                <br><br>
                <label for="nama">Nama</label>
                <input type="text" id="nama" name="nama" value="<?php echo $data['nama']; ?>">
                <br><br>
                <label for="warna">Warna</label>
                <input type="text" id="warna" name="warna" value="<?php echo $data['warna']; ?>">
                <br><br>
                <label for="tahun">Tahun</label>
                <input type="text" id="tahun" name="tahun" value="<?php echo $data['tahun']; ?>">
                <br><br>
                <label for="harga">Harga</label>
                <input type="text" id="harga" name="harga" value="<?php echo $data['harga']; ?>">
                <br><br>
                <button type="submit" name="submit">Simpan Perubahan</button><button type="submit" name="cancel"><a href='from_awal.php'>Batal edit</a></button>
            </form>
        </body>
        </html>
        <?php
    } else {
        echo "Data tidak ditemukan.";
    }
}
?>
