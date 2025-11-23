<?php
// $ipk = 2;

// if ($ipk >= 3.75){
//     $predikat = "Cumlaude";
// }elseif ($ipk >= 3 & $ipk < 3.75){
//     $predikat = "Sangat memuaskan";
// }else{
//    $predikat = "memuaskan";
// }

// echo "ipk saya adalah ". $ipk ." dengan predikat ".$predikat;

// function volumeKubus($panjangrusuk){
//     $volumeKubus = $panjangrusuk * $panjangrusuk * $panjangrusuk;
//     return $volumeKubus;
//     // echo("Volume kubus dengan panjang rusuk $panjangrusuk adalah $volumeKubus.<br>");
// }

// // volumeKubus(10);
// // volumeKubus(7);
// // volumeKubus(13);

// function volumebalok($panjang, $lebar, $tinggi) {
//     $volumebalok = $panjang*$lebar*$tinggi;
//     return $volumebalok;
//     //  ("Volume blaok dengan Panjang $panjang, lebar $lebar, tinggi $tinggi adalah $volumebalok");
// }
// $hasil = volumeKubus(5)+volumebalok(2,5,10);
// echo "volume balok ".volumebalok(2,5,10)." + volume kubus". volumeKubus(5). " maka volume keduanya ". $hasil;

$student = [
    "Adi",
    "Budi",
    "Caca",
    "Eko"
];
var_dump($student);
echo "<br><br>";

echo "$student[1] <br> $student[2] <br><br>";

$student[1] = "Badang";
echo "<br><br>";

$student[] = "Fadri";
var_dump($student);
?>