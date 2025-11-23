<?php
// $a = array(
//     "a" => array(
//         "b" => 0,
//         "c" => 1
//     ),
//     "b" => array(
//         "e" => 2,
//         "o" => array(
//             "b" => 3
//         )
//     )
// );

// echo $a["b"]["o"]["b"];
// $keys = array (
//     "fild1"=> "first",
//     "fild2"=> "second",
//     "fild3"=> "third",
// );
// $values = array (
//     "fildv1" => "Dinosaurs",
//     "fildv2" => "pig",
//     "fildv3" => "platypus",
// );
// foreach ($keys as $key) {

// }

$transaksi = array(
    array(
        "debit" => 2,
        "credit" =>3
    ),
    array(
        "debit" => 15,
        "credit" =>14
        )
);
echo $transaksi[1]["debit"];

?>