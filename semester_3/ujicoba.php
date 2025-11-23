<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="" method="POST">
        Masukan Harga Barang/item = <input type="number" name="barang" id="barang"><br>
        Masukan Banyak beli = <input type="number" name="jumlah" id="jumlah"><br>
        <button type="submit" name="submit">Proses</button><br>
    </form>

    <!-- <form action="" method="POST">
    jam mulai <input type="number" name="mulai" id="mulai"><br><br>
    jam habis <input type="number" name="habis" id="habis"><br><br>
    <input type="submit" name="submit">
    </form> -->
    <?php
    if(isset($_POST["submit"])){
        $barang = $_POST["barang"];
        $jumlah = $_POST["jumlah"];
        $harga = $barang*$jumlah;
        if($harga > 200000){
            $harga = $harga-($harga*20/100);
            echo "Anda Mendapat diskon 20%, Anda hanya membayar ".$harga;
        }elseif ($harga > 100000){
            $harga = $harga-($harga*10/100);
            echo "Anda mendapat diskon 10%, Anda hanya membayar ".$harga;
        }elseif ($harga > 75000){
            $harga = $harga-($harga*5/100);
            echo "Anda Dapat diskon 5%, anda membayar ".$harga;
        }else{
            echo "Anda membayar ".$harga;
        }
    }
    // if(isset($_POST["submit"])){
    //     $mulai = $_POST["mulai"];
    //     $habis = $_POST["habis"];
    //     $waktu = ($habis-$mulai)*60;
    //     echo "Anda menelpon selama : ".$waktu." menit<br>";
    //     if ($mulai > 18 && $mulai < 24){
    //         $harga = 75;
    //         $jumlah_harga = $harga * $waktu;
    //         $pajak = ($jumlah_harga)*10/100;
    //         echo "Biaya asli : Rp.".$jumlah_harga."<br>kena pajak sebesar ".$pajak."<br>Anda harus membayar Rp.".$jumlah_harga+$pajak;
    //     }else{
    //         $harga = 60;
    //         $jumlah_harga = $harga * $waktu;
    //         $pajak = ($jumlah_harga)*10/100;
    //         echo "Biaya asli : Rp.".$jumlah_harga."<br>kena pajak sebesar ".$pajak."<br>Anda harus membayar Rp.".$jumlah_harga+$pajak;
    //     }

    // }

    ?>
</body>
</html>