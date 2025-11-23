<?php
include("connect.php");

$sql_join = "SELECT mahasiswa.nim, mahasiswa.nama, dosen.nip ,dosen.nama
            as nama_dospem,bimbingan.nip_dospem_1, bimbingan.nip_dospem_2, bimbingan.judul FROM mahasiswa
            INNER JOIN bimbingan ON mahasiswa.nim = bimbingan.nim
            INNER JOIN dosen ON dosen.nip = bimbingan.nip_dospem_1;";
$result = mysqli_query($conn, $sql_join);

if (mysqli_num_rows($result) > 0) {
    echo "<style>
            table {
                border-collapse: collapse;
                width: 100%;
            }
            th, td {
                border: 1px solid black;
                padding: 8px;
                text-align: left;
            }
            th {
                background-color: #f2f2f2;
            }
            .judul {
                max-width: 200px;
            }
        </style>";
    echo "<a href='AhmadSappauni_2210131210010_No4_2.php'>Tambah Data</a><form action='AhmadSappauni_2210131210010_No4_3.php' method='GET'><input type='text' name='nama'><button type='submit'>Cari</button>
</form>";
    echo "<table border='1'>
            <tr>
                <th>No</th>
                <th>Nim</th>
                <th>Nama</th>
                <th>Dospem 1</th>
                <th>Dospem 2</th>
                <th>Judul</th>
                <th>Action</th>
            </tr>";
    $no = 1;
    while ($row = mysqli_fetch_assoc($result)) {
        $dospem1 = $row["nama_dospem"];
        
        $sql_dospem2 = "SELECT nama FROM dosen WHERE nip = '{$row['nip_dospem_2']}'";
        $result_dospem2 = mysqli_query($conn, $sql_dospem2);
        if (mysqli_num_rows($result_dospem2) > 0) {
            $row_dospem2 = mysqli_fetch_assoc($result_dospem2);
            $dospem2 = $row_dospem2['nama'];
        } else {
            $dospem2 = "Belum Ada";
        }
        echo "<tr>
            <td>" . $no . "</td>
            <td>" . $row["nim"] . "</td>
            <td>" . $row["nama"] . "</td>
            <td>" . $dospem1 . "</td>
            <td>" . $dospem2 . "</td>
            <td>" . $row["judul"] . "</td>
            <td><a name='edit' href='AhmadSappauni_2210131210010_No4_4.php?nim=$row[nim]'>Edit</a> <br> <a href='AhmadSappauni_2210131210010_No4_5.php?nim=$row[nim]'>Hapus</a></td>
        </tr>";
        $no++;
    }
    echo "</table>";
} else {
    echo "Tidak ada data yang ditemukan.";
}

// if (!$conn) {
//     die ("Koneksi gagal : ".mysqli_connect_error());
// } echo "Berhasil terhubung <br>";
// $sql = "CREATE DATABASE db_bimbingan";
// if (mysqli_query($conn,$sql)) {
//     echo "Database berhasil dibuat";
// } else { echo "gagal membuat Database : ". mysqli_connect_error(); }

// $sql_mahasiswa = "CREATE TABLE mahasiswa (
//     nim VARCHAR(20) PRIMARY KEY,
//     nama VARCHAR(80) NOT NULL)";

// $sql_dosen = "CREATE TABLE dosen (
//     nip VARCHAR(20) PRIMARY KEY,
//     nama VARCHAR(80) NOT NULL)";

// $sql_bimbingan = "CREATE TABLE bimbingan (
//     nim VARCHAR(20) PRIMARY KEY,
//     nip_dospem_1 VARCHAR(20) NOT NULL,
//     nip_dospem_2 VARCHAR(20) NOT NULL,
//     judul VARCHAR(45) NOT NULL,
//     FOREIGN KEY (nim) REFERENCES mahasiswa(nim),
//     FOREIGN KEY (nip_dospem_1) REFERENCES dosen(nip),
//     FOREIGN KEY (nip_dospem_2) REFERENCES dosen(nip)
// )";

// if (mysqli_query($conn, $sql_mahasiswa)) {
//     echo "Table mahasiswa berhasil dibuat<br>";
// }else{
//     echo "gagal membuat Table mahasiswa : ". mysqli_connect_error();
// }

// if (mysqli_query($conn, $sql_dosen)) {
//     echo "Table dosen berhasil dibuat<br>";
// }else{
//     echo "gagal membuat Table dosen : ". mysqli_connect_error();
// }

// if (mysqli_query($conn, $sql_bimbingan)) {
//     echo "Table bimbingan berhasil dibuat<br>";
// }else{
//     echo "gagal membuat Table bimbingan : ". mysqli_connect_error();
// }

// $sql_add = "ALTER TABLE mahasiswa ADD angkatan INT(10)";
// if (mysqli_query($conn, $sql_add)) {
//     echo "kolom angkatan berhasil ditambahkan ke table mahasiswa";
// }else {
//     echo "gagal membuat kolom angkatan : ". mysqli_connect_error();
// }

// $sql_insert = "INSERT INTO mahasiswa (nim, nama, angkatan) VALUES
//     ('2010131310007', 'Yulian', 2020),
//     ('2010131310009', 'Yogie Prayoga', 2020),
//     ('20101313110009', 'Hermanto', 2020),
//     ('2110131210014', 'Budiman', 2021)";

// if (mysqli_query($conn, $sql_insert)) {
//     echo "Data berhasil ditambahkan ke table mahasiswa";
// }else {
//     echo "gagal membuat data : ". mysqli_connect_error();
// }

// $sql_insert = "INSERT INTO dosen VALUES
//     ('196307051989031002', 'Dr. Harja Santana Purba, M.Kom.'),
//     ('196601281993032002', 'Dr. R. Ati Sukmawati, M.Kom.'),
//     ('198503312012121002', 'Dr. Andi Ichsan Mahardika, M.Pd.'),
//     ('19900315201608101001', 'Nuruddin Wiranda, S.Kom., M.Cs.'),
//     ('19920329201608201001', 'Mitra Pramita, M.Pd.'),
//     ('199311102020121008', 'Novan Alkaf Bahraini Saputra, S.Kom., M.T')";

// if (mysqli_query($conn, $sql_insert)){
//     echo "Data berhasil ditambahkan ke table dosen";
// }else {
//     echo "gagal membuat data : ". mysqli_connect_error();
// }

// $sql_insert = "INSERT INTO bimbingan VALUES (
//     '2010131310007', '196307051989031002', '196601281993032002', 'EFEKTIVITAS PENGGUNAAN MULTIMEDIA INTERAKTIF BERBASIS PETA KONSEP UNTUK MENINGKATKAN HASIL BELAJAR SISWA KELAS VII DALAM PEMBELAJARAN TIK')";

// if (mysqli_query($conn, $sql_insert)){
//     echo "Data berhasil ditambahkan ke table bimbingan";
// }else {
//     echo "gagal membuat data : ". mysqli_connect_error();
// }
mysqli_close($conn);
?>