<?php
// Koneksi ke database
$servername = "localhost:3308";
$username = "root";
$password = "";
$database = "crud_db";

$conn = new mysqli($servername, $username, $password, $database);
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

// Jika ada penambahan mata pelajaran
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_mapel'])) {
    $nama_mapel = trim($_POST['nama_mapel']);
    
    if (!empty($nama_mapel)) {
        $insert_sql = "INSERT INTO mata_pelajaran (name) VALUES ('$nama_mapel')";
        $conn->query($insert_sql);
    }
    header("Location: " . $_SERVER['PHP_SELF']); // Refresh halaman setelah menambah
    exit();
}

// Ambil data mata pelajaran dari database
$sql = "SELECT * FROM mata_pelajaran";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Mata Pelajaran</title>
</head>
<body>
    <h2>Daftar Mata Pelajaran</h2>

    <!-- Form Tambah Mata Pelajaran -->
    <h3>Tambah Mata Pelajaran</h3>
    <form method="POST" action="">
        <input type="text" name="nama_mapel" placeholder="Nama Mata Pelajaran" required>
        <button type="submit" name="add_mapel">Tambah</button>
    </form>

    <br>

    <table border="1">
        <tr>
            <th>No.</th>
            <th>Nama Mata Pelajaran</th>
            <th>Aksi</th>
        </tr>
        <?php
        if ($result->num_rows > 0) {
            $no = 1;
            while ($row = $result->fetch_assoc()) {
                echo "<tr>
                        <td>{$no}</td>
                        <td>{$row['name']}</td>
                        <td><a href='index.php?mata_pelajaran_id={$row['id']}'>Lihat Presensi</a></td>
                      </tr>";
                $no++;
            }
        } else {
            echo "<tr><td colspan='3'>Belum ada mata pelajaran.</td></tr>";
        }
        ?>
    </table>

    <h2>Rekapitulasi Presensi</h2>
    <table border="1">
        <tr>
            <th>No.</th>
            <th>Nama Siswa</th>
            <th>Mata Pelajaran</th>
            <th>Status</th>
        </tr>
        <?php
        $sql_rekap = "SELECT presensi.siswa, mata_pelajaran.name as mata_pelajaran, presensi.status 
                      FROM presensi 
                      JOIN mata_pelajaran ON presensi.mata_pelajaran_id = mata_pelajaran.id";
        $rekap_result = $conn->query($sql_rekap);
        
        if ($rekap_result->num_rows > 0) {
            $no = 1;
            while ($row = $rekap_result->fetch_assoc()) {
                echo "<tr>
                        <td>{$no}</td>
                        <td>{$row['siswa']}</td>
                        <td>{$row['mata_pelajaran']}</td>
                        <td>{$row['status']}</td>
                      </tr>";
                $no++;
            }
        } else {
            echo "<tr><td colspan='4'>Belum ada data presensi.</td></tr>";
        }
        ?>
    </table>
</body>
</html>

<?php
// Tutup koneksi database
$conn->close();
?>
