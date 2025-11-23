<?php
$conn = mysqli_connect("localhost:3308", "root", "", "db_bimbingan");
$sql_mahasiswa = "SELECT nim, nama FROM mahasiswa";
$result_mahasiswa = mysqli_query($conn, $sql_mahasiswa);

$sql_dosen = "SELECT nip, nama FROM dosen";
$result_dosen = mysqli_query($conn, $sql_dosen);


?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<style>
        form {
            width : 500px;
            padding: 20px;
        }

        h1 {
            text-align: center;
        }

        label {
            display: block;
            margin-bottom: 10px;
            font-weight: bold;
        }

        input[type="text"],
        select {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 4px;
            box-sizing: border-box;
        }
        a {
            text-decoration: none;
            background-color: grey;
            color: black;
            padding: 10px 20px;
            border-radius: 4px;
            font-size : 14px;
        }

        input[type="submit"] {
            background-color: grey;
            color: black;
            padding: 10px 20px;
            border: none;
            border-radius: 4px;
        }


    </style>
<body>
    <form action="" method="GET">
        <h1>Buat Bimbingan</h1>
        <label>Judul Skripsi</label><br>
        <input type="text" name="judul_skiripsi"><br>
        <label>Pilih Mahasiswa</label><br>
        <select name="nama_mahasiswa">
            <?php
            while ($row_mahasiswa = mysqli_fetch_assoc($result_mahasiswa)){
                echo "<option value='" . $row_mahasiswa['nim'] . "' name='" . $row_mahasiswa['nama'] . "'>" . $row_mahasiswa['nama'] . "</option>";
            }
            ?>
        </select><br>
        <label>Pilih Dosen Pembimbing 1</label><br>
        <select name="nama_dosen_1">
            <?php
            mysqli_data_seek($result_dosen, 0);
            while ($row_dosen = mysqli_fetch_assoc($result_dosen)){
                echo "<option value='". $row_dosen['nip'] . "'name='" . $row_dosen['nama'] . "'>" .$row_dosen['nama']."</option>";
            }
            ?>
        </select><br>
        <label>Pilih Dosen Pembimbing 2</label><br>
        <select name="nama_dosen_2" id="">
            <?php
            mysqli_data_seek($result_dosen, 0);
            while ($row_dosen = mysqli_fetch_assoc($result_dosen)){
                echo "<option value='". $row_dosen['nip'] . "'name='" . $row_dosen['nama'] . "'>" .$row_dosen['nama']."</option>";
            }
            ?>
        </select><br>
        <input type="submit" name="submit" value="Submit">
        <a href="bimbingan.php">Kembali</a>
    </form>
    
</body>
</html>
<?php
if (isset($_GET['submit'])){
    $judul_skripsi = $_GET['judul_skiripsi'];
    $nim_mahasiswa = $_GET['nama_mahasiswa'];
    $nama_dosen_1 = $_GET['nama_dosen_1'];
    $nama_dosen_2 = $_GET['nama_dosen_2'];
    $sql = "INSERT INTO bimbingan VALUES ('$nim_mahasiswa', '$nama_dosen_1', '$nama_dosen_2','$judul_skripsi')";
    
    if (mysqli_query($conn, $sql)) {
        echo "Data berhasil membuat bimbingan";
    }else {
        echo "Gagal membuat bimbingan, data sudah ada";
    }
}
?>