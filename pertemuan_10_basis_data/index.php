<?php
    // echo "Hello, World!";
    // $nama = "Azmi";
    // echo "<br>Nama saya adalah " , $nama,"<br>";

    // // Menggunakan var_dump untuk debugging
    // $angka = 2024;

    // var_dump($angka);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
   <ul>
    <?php for ($i = 1; $i<=10; $i++) :?>
        <li>
            list ke-<?= $i; ?>
        </li>
        <?php endfor;?>
   </ul>
</body>
</html>