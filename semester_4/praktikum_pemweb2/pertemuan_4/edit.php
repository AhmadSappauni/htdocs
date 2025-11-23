<?php
// Koneksi ke database
$conn = mysqli_connect("localhost:3309", "root", "", "db_bimbingan");
$sql_mahasiswa = "SELECT nim, nama FROM mahasiswa";
$result_mahasiswa = mysqli_query($conn, $sql_mahasiswa);

$sql_dosen = "SELECT nip, nama FROM dosen";
$result_dosen = mysqli_query($conn, $sql_dosen);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['judul_skripsi'], $_POST['nama_mahasiswa'], $_POST['nama_dosen_1'], $_POST['nama_dosen_2'], $_POST['nim'])) {
        // Mendapatkan data dari form
        $judul_skripsi = $_POST['judul_skripsi'];
        $nim_mahasiswa = $_POST['nama_mahasiswa'];
        $nama_dosen_1 = $_POST['nama_dosen_1'];
        $nama_dosen_2 = $_POST['nama_dosen_2'];
        $nim = $_POST['nim']; // Menyimpan nim yang diterima dari form

        // Perbarui nama mahasiswa di tabel mahasiswa
        $sql_update_mahasiswa = "UPDATE mahasiswa SET nama = (SELECT nama FROM (SELECT * FROM mahasiswa) AS temp WHERE nim = '$nim_mahasiswa') WHERE nim = '$nim_mahasiswa'";

        // Melakukan update data bimbingan
        $sql_update_bimbingan = "UPDATE bimbingan 
                                 SET nip_dospem_1 = '$nama_dosen_1', nip_dospem_2 = '$nama_dosen_2', judul = '$judul_skripsi' 
                                 WHERE nim = '$nim'"; // Menggunakan nim dari form

        // Mulai transaksi
        mysqli_begin_transaction($conn);
        if (mysqli_query($conn, $sql_update_mahasiswa) && mysqli_query($conn, $sql_update_bimbingan)) {
            // Commit transaksi jika berhasil
            mysqli_commit($conn);
            echo "Data berhasil diubah.";
        } else {
            // Rollback transaksi jika terjadi kesalahan
            mysqli_rollback($conn);
            echo "Error: " . mysqli_error($conn);
        }
    } else {
        echo "Data yang diharapkan tidak disertakan dalam permintaan POST.";
    }
}



// Mendapatkan data bimbingan yang akan diedit
if (isset($_GET['nim'])) {
    $nim = $_GET['nim'];
    $sql_bimbingan = "SELECT * FROM bimbingan WHERE nim = '$nim'";
    $result_bimbingan = mysqli_query($conn, $sql_bimbingan);
    $row_bimbingan = mysqli_fetch_assoc($result_bimbingan);
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data Mahasiswa</title>
    <style>
        /* CSS styling */
        form {
            width: 500px;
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

        a,
        input[type="submit"] {
            text-decoration: none;
            background-color: grey;
            color: black;
            padding: 10px 20px;
            border-radius: 4px;
            font-size: 14px;
            margin-right: 10px;
        }

        input[type="submit"] {
            background-color: grey;
            color: black;
            border: none;
        }
    </style>
</head>

<body>
    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="POST">
        <h1>Edit Data Mahasiswa</h1>
        <label>Judul Skripsi</label><br>
        <input type="text" name="judul_skripsi"
            value="<?php echo isset($row_bimbingan['judul']) ? $row_bimbingan['judul'] : ''; ?>"><br>
        <label>Pilih Mahasiswa</label><br>
        <select name="nama_mahasiswa">
            <?php
            while ($row_mahasiswa = mysqli_fetch_assoc($result_mahasiswa)) {
                echo "<option value='" . $row_mahasiswa['nim'] . "'" . ($row_mahasiswa['nim'] == $nim ? ' selected' : '') . ">" . $row_mahasiswa['nama'] . "</option>";
            }
            ?>
        </select><br>
        <label>Pilih Dosen Pembimbing 1</label><br>
        <select name="nama_dosen_1">
            <?php
            mysqli_data_seek($result_dosen, 0);
            while ($row_dosen = mysqli_fetch_assoc($result_dosen)) {
                echo "<option value='" . $row_dosen['nip'] . "'" . ($row_dosen['nip'] == $row_bimbingan['nip_dospem_1'] ? ' selected' : '') . ">" . $row_dosen['nama'] . "</option>";
            }
            ?>
        </select><br>
        <label>Pilih Dosen Pembimbing 2</label><br>
        <select name="nama_dosen_2" id="">
            <?php
            mysqli_data_seek($result_dosen, 0);
            while ($row_dosen = mysqli_fetch_assoc($result_dosen)) {
                echo "<option value='" . $row_dosen['nip'] . "'" . ($row_dosen['nip'] == $row_bimbingan['nip_dospem_2'] ? ' selected' : '') . ">" . $row_dosen['nama'] . "</option>";
            }
            ?>
        </select><br>
        <input type="submit" name="submit" value="Submit">
        <a href="utama.php">Kembali</a>
        <input type="hidden" name="nim" value="<?php echo $nim; ?>">
    </form>
</body>

</html>

<?php
mysqli_close($conn);
?>