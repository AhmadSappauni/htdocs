<?php
// function familyname($fname, $year){
//     echo "$fname Refsnes. Born in $year <br>";
// };
// familyname("Ahmad", "2004");

// function Lpersegi($s){
//     return $s ** 2;
// };

// function LpermukanKubus($s){
//     return 6*Lpersegi($s);
// };

// echo LpermukanKubus(5);

function factorial($angka){
    $hasil = 1;
    for ($x = 1; $x <= $angka; $x++){
        $hasil = $hasil*$x;
    };
    return $hasil;
};
echo factorial(5);

?>