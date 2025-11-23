<?php
//<===========================<nomor 1>==========================>
// function luastabung($r,$t){
//     return (2*3.14*$r*($r+$t));
// }
// function volumetabung($r,$t) {
//     return (3.14*($r**2)*$t);
// }
// $r = 10;
// $t = 20;

// echo "<h1>Luas Tabung</h1>";
// echo "Luas tabung dengan jari-jari $r dan tinggi $t adalah ".luastabung($r,$t);

// echo "<h1>Volume Tabung</h1>";
// echo "Volume tabung dengan jari-jari $r dan tinggi $t adalah ".volumetabung($r,$t);

================================================================================================================================
//<===========================<nomor 2>==========================>
// $Nama = [
//     "Nopal",
//     "Zaki",
//     "Salman"
// ];
// $Nim = [
//     "2210131310030",
//     "2210131310027",
//     "2210131210010"
// ];
// $Prodi = [
//     "Pendidikan Matematika",
//     "Pendidikan Komputer",
//     "Pendidikan Ipa"
// ];
// $Alamat = [
//     "Jl. doang jadian kagak Rt 2. Rw 2",
//     "Jl. yang lurus Rt 4 Rw 4",
//     "Jl. bahagia Rt 1 Rw arrr"
// ];

// echo "<div style= 'border: 4px solid black; padding: 30px; width:300px '><h1>Daftar mahasiswa</h1>";
for ($x = 0; $x <count($Prodi); $x++){
    echo "<ul>";
    echo "<li>Nama : $Nama[$x]<br></li>";
    echo "<li>NIM : $Nim[$x]<br></li>";
    echo "<li>Prodi : $Prodi[$x]<br></li>";
    echo "<li>NIM : $Alamat[$x]<br></li>";
    echo "<br>";
    echo "</ul>";
}
// echo "</div>";
=====================================================================================================================
//<========================================= <nomor 3>===================================>
function keranjang_belanja($keranjang){
    foreach ($keranjang as $x => $y) {
        echo " $x : $y buah <br>";
    };
};

function Harga($produk, $keranjang){
    foreach ($produk as $x => $y){
        foreach ($keranjang as $p => $q){
            if ($x == $p){
                echo "$x : Rp. $y x $q buah = Rp. ".($y*$q). "<br>";
            };
        };
    };
};

function total($produk, $keranjang) {
    $total = 0;
    foreach ($produk as $x => $y){
        foreach ($keranjang as $p => $q){
            if ($x == $p){
                $total += ($y*$q);
            };
        };
    };
    return $total;
};

$produk = [
    "Buku" => 50000,
    "Pensil" => 2000,
    "Penggaris" => 3000,
    "Bolpoin" => 5000
];

$keranjang = [
    "Buku" => 2,
    "Pensil" => 3,
    "Penggaris" => 1,
    "Bolpoin" => 2
];

echo "<h1>Keranjang Belanja</h1>";
keranjang_belanja($keranjang);

echo "<h1>Harga</h1>";
Harga($produk, $keranjang);

echo "<h1>Total Harga</h1>";
echo " Total harga keranjang belanja adalah Rp. ".total($produk, $keranjang);
?>