<?php
$server = "localhost:3308";
$username = "root";
$password = "";
$database = "db_magang";

$conn = mysqli_connect($server, $username, "", $database);

if (!$conn) {
    die ("Koneksi gagal : " . mysqli_connect_error());
}

// $sql = "CREATE DATABASE db_magang";
// if (mysqli_query($conn, $sql)) {
//     echo "Database berhasil dibuat";
// }else{
//     echo "gagal membuat Database : ". mysqli_connect_error();
// }

// $sql = "CREATE TABLE siswa (
//     id INT(11) PRIMARY KEY NOT NULL,
//     nisn VARCHAR(20) NOT NULL,
//     nama VARCHAR(80) NOT NULL,
//     tanggal_lahir DATE NOT NULL)";

// if(mysqli_query($conn, $sql)) {
//     echo "Table siswa berhasil dibuat";
// }

// $sqli = "CREATE TABLE sertifikat_siswa (
//     id INT(11) PRIMARY KEY NOT NULL,
//     id_siswa INT(11) NOT NULL,
//     nama_sertifikat VARCHAR(80) NOT NULL,
//     tingkat VARCHAR(80) NOT NULL)";

// if(mysqli_query($conn, $sqli)) {
//     echo "Table sertifikat_siswa berhasil dibuat";
// }

// $sql = "INSERT INTO siswa VALUES 
// (1, 123098120, 'ADIT', '1990-11-12'),
// (2, 120398123, 'ADITYA', '1991-10-12'),
// (3, 10398304, 'DEWI', '1990-02-17'),
// (4, 120398293, 'HENDRA', '1992-05-18'),
// (5, 120398348, 'FEBRI', '1991-12-20'),
// (6, 120398273, 'DHEVI', '1992-12-12'),
// (7, 120398838, 'BAMBANG', '1992-05-09')";

// if(mysqli_query($conn, $sql)) {
//     echo "Data berhasil ditambahkan ke table siswa";
// }

// $sql = "INSERT INTO sertifikat_siswa VALUES
// (1, 2, 'Juara 3 Lomba Cerdas Cermat', 'Provinsi'),
// (2, 2, 'Juara 1 Lomba Basket', 'Kota'),
// (3, 3, 'Juara 2 OSK Fisika', 'Kota'),
// (4, 4, 'Juara 1 Sepak Bola', 'Provinsi'),
// (5, 5, 'Juara 1 Olimpiade Matematika', 'Provinsi'),
// (6, 7, 'Juara 3 Lomba Cerdas Cermat', 'Provinsi')";

// if (mysqli_query($conn, $sql)) {
//     echo "Data berhasil ditambahkan ke table sertifikat_siswa";
// }
?>