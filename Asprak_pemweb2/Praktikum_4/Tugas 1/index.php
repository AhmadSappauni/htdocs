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

// Ambil mata pelajaran yang dipilih dari URL
$mata_pelajaran_id = isset($_GET['mata_pelajaran_id']) ? (int) $_GET['mata_pelajaran_id'] : 0;

// Cek apakah mata pelajaran ada
$mapel_result = $conn->query("SELECT name FROM mata_pelajaran WHERE id = $mata_pelajaran_id");
$mapel = $mapel_result->fetch_assoc();

if (!$mapel) {
    die("Mata pelajaran tidak ditemukan.");
}

// Jika ada perubahan status presensi
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update_status'])) {
    $id = $_POST['id'];
    $status = $_POST['status'];
    
    $update_sql = "UPDATE presensi SET status = '$status' WHERE id = $id";
    $conn->query($update_sql);
    
    header("Location: " . $_SERVER['PHP_SELF'] . "?mata_pelajaran_id=" . $mata_pelajaran_id); // Refresh halaman setelah update
    exit();
}

// Jika ada penambahan siswa
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_siswa'])) {
    $siswa = $_POST['siswa'];
    if (!empty($siswa)) {
        $insert_sql = "INSERT INTO presensi (mata_pelajaran_id, siswa, status) VALUES ($mata_pelajaran_id, '$siswa', 'Hadir')";
        $conn->query($insert_sql);
    }
    header("Location: " . $_SERVER['PHP_SELF'] . "?mata_pelajaran_id=" . $mata_pelajaran_id);
    exit();
}

// Query untuk mengambil data presensi berdasarkan mata pelajaran
$sql = "SELECT presensi.id, presensi.siswa, presensi.status 
        FROM presensi 
        WHERE presensi.mata_pelajaran_id = $mata_pelajaran_id";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Presensi - <?php echo htmlspecialchars($mapel['name']); ?></title>
</head>
<body>
    <h2>Presensi Mata Pelajaran: <?php echo htmlspecialchars($mapel['name']); ?></h2>
    <a href="mapel.php">← Kembali ke Daftar Mata Pelajaran</a>
    <br><br>

    <!-- Form Tambah Siswa -->
    <h3>Tambah Siswa</h3>
    <form method="POST" action="">
        <input type="text" name="siswa" placeholder="Nama Siswa" required>
        <button type="submit" name="add_siswa">Tambah</button>
    </form>

    <br>

    <table border="1">
        <tr>
            <th>No.</th>
            <th>Nama Siswa</th>
            <th>Keterangan</th>
            <th>Aksi</th>
        </tr>
        <?php
        if ($result->num_rows > 0) {
            $no = 1;
            while ($row = $result->fetch_assoc()) {
                echo "<tr>
                        <td>" . $no++ . "</td>
                        <td>" . htmlspecialchars($row['siswa']) . "</td>
                        <td>
                            <form method='POST' action=''>
                                <input type='hidden' name='id' value='{$row['id']}'>
                                <select name='status' onchange='this.form.submit()'>
                                    <option value='Hadir' " . ($row['status'] == 'Hadir' ? 'selected' : '') . ">Hadir</option>
                                    <option value='Absen' " . ($row['status'] == 'Absen' ? 'selected' : '') . ">Absen</option>
                                    <option value='Izin' " . ($row['status'] == 'Izin' ? 'selected' : '') . ">Izin</option>
                                    <option value='Sakit' " . ($row['status'] == 'Sakit' ? 'selected' : '') . ">Sakit</option>
                                </select>
                                <input type='hidden' name='update_status' value='1'>
                            </form>
                        </td>
                        <td>
                            <a href='delete.php?id=" . $row['id'] . "&mata_pelajaran_id=" . $mata_pelajaran_id . "' onclick='return confirm(\"Yakin ingin menghapus?\")'>Hapus</a>
                        </td>
                      </tr>";
            }
        } else {
            echo "<tr><td colspan='4'>Belum ada data presensi untuk mata pelajaran ini.</td></tr>";
        }
        ?>
    </table>
</body>
</html>

<?php
// Tutup koneksi database
$conn->close();
?>
