<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Masukan String untuk dibalikan</h1>
    <form action="" method="post">
        <input type="text" name="nama" value="<?php if(isset($_POST['nama'])) { echo $_POST['nama']; } ?>">
        <button>Reverse</button></input>
        <input type="text" value="<?php if(isset($_POST['nama'])) { echo balik("nama"); } ?>" readonly>
    </form>

    <?php
    function balik($name){
        $nama = $_POST[$name];
        $reverse = '';
        for ($x = strlen($nama)-1; $x >= 0; $x--) {
            $reverse .= $nama[$x];
        }
        return $reverse;
    }
    ?>
</body>
</html>
