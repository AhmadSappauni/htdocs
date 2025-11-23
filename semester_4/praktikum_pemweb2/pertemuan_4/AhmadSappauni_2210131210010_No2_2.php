<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
        }
        table {
            width: 50%;
            border-collapse: collapse;
            margin: 20px auto;
        }
        th, td {
            border: 1px solid #dddddd;
            text-align: left;
            padding: 8px;
        }
        th {
            background-color: #f2f2f2;
        }
        h1 {
            display: block;
            text-align: center;
            font-size: 20px;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
<?php
$playstation = array(
            'ps2' => array(50000, 100000, 120000),
            'ps4' => array(75000, 125000, 150000),
            'ps4' => array(150000, 200000, 300000),
            'ps5' => array(200000, 230000, 320000),
        );

function total_harga($playstation, $PS, $hour){
    return $playstation[$PS][($hour/6)-1];
}

function promo($harga, $hour, $plus){
        if ($hour > 6 && $plus == "TV dan Stick"){
            $total_harga = $harga + 60000;
            echo "Harga setelah diskon 15%: Rp.".($total_harga-($total_harga*15/100))."<br>";

        }elseif ($hour > 6 && $plus == "TV"){
            $total_harga = $harga + 50000;
            echo "Harga setelah diskon 10%: Rp.". ($total_harga-($total_harga*10/100))."<br>";

        }elseif ($hour > 6  && $plus == "Stick"){
            $total_harga = $harga + 10000;
            echo "Harga setelah diskon 5%: Rp.". ($total_harga-($total_harga*5/100))."<br>";

        }elseif ($plus == "TV dan Stick") {
            echo "Tidak mendapat diskon, Total harga : Rp.". ($harga + 60000)."<br>";
        }elseif ($plus == "TV"){
            echo "Tidak mendapat diskon, Total harga : Rp.". ($harga + 50000)."<br>";
        }elseif ($plus == "Stick"){
            echo "Tidak mendapat diskon, Total harga : Rp.". ($harga + 10000)."<br>";
        } else {
            echo "Tidak mendapat diskon, Total harga : Rp.". $harga."<br>";
        }
}

function harga_awal($cost, $plus){
    if ($plus == "TV dan Stick"){
        echo "Harga Sebelum Diskon : Rp.". ($cost + 60000)."<br>";
    }elseif ($plus == "TV"){
        echo "Harga Sebelum Diskon : Rp.". ($cost + 50000)."<br>";
    }elseif ($plus == "Stick"){
        echo "Harga Sebelum Diskon : Rp.". ($cost + 10000)."<br>";
    }else {
        echo "Harga Sebelum Diskon : Rp.". $cost."<br>";
    }
}


if (isset($_POST['submit'])){
    $tgl = $_POST['tgl'];
    $nama = $_POST['nama'];
    $alamat = $_POST['alamat'];
    $hp = $_POST['hp'];
    $PS = $_POST['PS'];
    $hour = $_POST['hour'];
    $plus = $_POST['plus'];

    $cost = total_harga($playstation, $PS, $hour);
?>
<h1>Struk Transaksi</h1>
<table>
    <tr><th>Tanggal Transaksi : </th></tr>
    <tr><td><?php echo $tgl ?></td></tr>

    <tr><th>Nama Peminjam :</th></tr>
    <tr><td><?php echo $nama?></td></tr>

    <tr><th>Alamat : </th></tr>
    <tr><td><?php echo $alamat ?></td></tr>

    <tr><th>No.Telp : </th></tr>
    <tr><td><?php echo $hp?></td></tr>

    <tr><th>Jenis PS : </th></tr>
    <tr><td><?php echo $PS?></td></tr>

    <tr><th>Lama Peminjaman : </th></tr>
    <tr><td><?php echo $hour?> Jam</td></tr>

    <tr><th>Tambahan : </th></tr>
    <tr><td><?php echo $plus?></td></tr>

    <tr><th>Total Harga : </td></tr>
    <tr><td><?php  harga_awal($cost, $plus) . promo($cost, $hour, $plus)?></td></tr>
</table>
<?php }?>
</body>
</html>
