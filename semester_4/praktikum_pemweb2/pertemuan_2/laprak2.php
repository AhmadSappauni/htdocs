<?php
// $Daftar_barang = [
//     "Nama" => ["Kemeja putih", "Celana jeans", "Jaket Hitam"],
//     "Harga" => [200000,150000,250000],
//     "Stok" => [10,8,5]
// ];

// for ($x=0; $x < count($Daftar_barang); $x++){
//     echo "nama : ".$Daftar_barang["Nama"][$x]."<br>";
//     echo "harga : ".$Daftar_barang["Harga"][$x]."<br>";
//     echo "stok : ".$Daftar_barang["Stok"][$x]."<br><br>";
// };

// function daftar($mtk, $bhs, $ipa){
//     $array = [
//         "Matematika" => $mtk,
//         "Bahasa Indonesia" => $bhs,
//         "IPA" => $ipa
//     ];
//     echo $array["Matematika"];
//     echo $array["Bahasa Indonesia"];
//     echo $array["IPA"];


// };
// daftar(70, 90, 80);

// $Nilai = [
//     "Nama" => ["Nindi", "Udin"],
//     "Matematika" => [70, 66],
//     "Bahasa" => [60, 77],
//     "Ipa" => [90, 66]
// ];

// for ($x=0; $x < count($Nilai["Nama"]); $x++){
//     echo "nama :".$Nilai["Nama"][$x]."<br>";
//     echo "Matematika :".$Nilai["Matematika"][$x]."<br>";
//     echo "Bahasa Indonesia :".$Nilai["Bahasa"][$x]."<br>";
//     echo "IPA :".$Nilai["Ipa"][$x]."<br><br>";
// };

// function aritmatika($angka1, $angka2){
//     echo "Hasil Dari ". $angka1. "+". $angka2. "=". ($angka1+$angka2)."<br>";
//     echo "Hasil Dari ". $angka1. "-". $angka2. "=". ($angka1-$angka2)."<br>";
//     echo "Hasil Dari ". $angka1. "x". $angka2. "=". ($angka1*$angka2)."<br>";
//     echo "Hasil Dari ". $angka1. ":". $angka2. "=". ($angka1/$angka2)."<br>";
// };

// aritmatika(10,5);

function penjumlahan($angka1, $angka2){
    return $angka1+$angka2;
};

function pengurangan($angka1, $angka2){
    return $angka1-$angka2;
};

function perkalian($angka1, $angka2){
    return $angka1*$angka2;
};

function pembagian($angka1, $angka2){
    if ($angka2 != 0){
        return $angka1 / $angka2;
    };
    else{
        echo "Tidak Terdefinisi";
    };
}
$angka1 = 10;
$angka2 = 5;
echo "Hasil dari $angka1 + $angka2 = ".penjumlahan($angka1, $angka2);

?>