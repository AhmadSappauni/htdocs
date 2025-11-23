<?php

$host = "localhost:3308";
$user = "root";
$password = "";
$db = "sertifikasi";

$koneksi = mysqli_connect($host, $user, $password, $db);

if (!$koneksi) {
    die("Koneksi gagal :" . mysqli_connect_error());
}
