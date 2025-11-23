<?php
include("connect.php");

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

if (isset($_GET['nama'])) {
    $nama = $_GET['nama'];
    $sql_mahasiswa = "SELECT * FROM mahasiswa WHERE nama = '$nama'";
    
    $result_mahasiswa = mysqli_query($conn, $sql_mahasiswa);
    
    if ($result_mahasiswa) {
        if (mysqli_num_rows($result_mahasiswa) > 0) {
            echo "<h2>Data Mahasiswa</h2>";
            echo "<h3>Judul: Data Mahasiswa dengan Nama '$nama'</h3>";
            echo "<table border='1'>
                    <tr>
                        <th>Nim</th>
                        <th>Nama</th>
                        <th>Angkatan</th>
                        <th>Judul Skripsi</th>
                    </tr>";
            while ($row_mahasiswa = mysqli_fetch_assoc($result_mahasiswa)) {
                $nim = $row_mahasiswa["nim"];
                $sql_bimbingan = "SELECT judul FROM bimbingan WHERE nim = '$nim'";
                $result_bimbingan = mysqli_query($conn, $sql_bimbingan);
                if ($result_bimbingan && mysqli_num_rows($result_bimbingan) > 0) {
                    $row_bimbingan = mysqli_fetch_assoc($result_bimbingan);
                    $judul_skripsi = $row_bimbingan["judul"];
                }

                echo "<tr>
                        <td>" . $row_mahasiswa["nim"] . "</td>
                        <td>" . $row_mahasiswa["nama"] . "</td>
                        <td>" . $row_mahasiswa["angkatan"] . "</td>
                        <td>" . $judul_skripsi . "</td>
                    </tr>";
            }
            echo "</table>";
        } else {
            echo "<h3>Data mahasiswa dengan nama '$nama' tidak ditemukan.</h3><a href= 'bimbingan.php'>Kembali</a>";
        }
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}

mysqli_close($conn);
?>
