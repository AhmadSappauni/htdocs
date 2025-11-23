<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Sederhana</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="sidebar">
        <h2>Dashboard</h2>
        <a href="?page=home">Home</a>
        <a href="?page=data_siswa">Data Siswa</a>
        <a href="?page=tentang"> Tentang</a>
    </div>

    <div class="content">
        <?php
        // Routing sederhana
        if (isset($_GET['page'])) {
            $page = $_GET['page'];
            if (file_exists($page . '.php')) {
                include $page . '.php';
            } else {
                echo "<h3>Halaman tidak ditemukan!</h3>";
            }
        } else {
            include 'home.php'; // Default: halaman Home
        }
        ?>
    </div>
</body>
</html>
