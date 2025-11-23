<?php


// Menampilkan Index, data type, Lenght, value pada array
// var_dump($student);
// echo"<br><br>";

// // Menampilkan value index ke-0 dan ke-2
// echo "$student[0] <br> $student[2] <br><br>";

// // Mengganti value pada index ke-1
// $student[1] = "Iip";
// var_dump($student);
// echo"<br><br>";

// // Menghapus value pada index ke-2
// unset($student[2]);
// var_dump($student);
// echo"<br><br>";

// echo "$student[3] is Real not fake!";

// $student = ["Rifqi", "Siti Aisyah", "Lee Min Hoo", "PauGans"];
// foreach($student as $i){
//     echo "$i <br>";
// }

// $student = [
//     "Nama" => "axstgcsuay",
//     "Prodi" => "Pilkom",
//     "Semester" => 14
// ];

// var_dump($student);
// echo "<br><br>";

// echo "Halo nama saya ". $student['Nama']. " Prodi ". $student['Prodi']." Semester ". $student['Semester'];

// $matriks = [
//     [1, 2, 3],
//     [4, 5, 6],
//     [7, 8, 9]
// ];

// $student =[
//     [
//         "Nama" => "Sappauni",
//         "Prodi" => "Pilkom",
//         "Semester" => 5
//     ],
//     [
//         "Nama" => "Ronaldo",
//         "Prodi" => "PBSI",
//         "Semester" => 7
//     ]
// ];
// echo "Nama : ". $student[0]["Nama"]. "<br>";
// echo "Prodi : ". $student[0]["Prodi"]. "<br><br>";

// echo "Nama :" . $student[1]["Nama"]. "<br>";
// echo "Prodi : ". $student[1]["Prodi"]. "<br>";

// $conn = mysqli_connect("localhost:3308","root", "", "db_prak11");

// $sql = "SELECT * FROM mahasiswa";
// $result = mysqli_query($conn, $sql);

// $row = mysqli_fetch_assoc($result);
// while ($row){
//     echo "Nama : ". $row["nama"]. "<br>";
//     echo "Nim : ". $row["nim"]. "<br>";
//     echo "Prodi : ". $row["prodi"]. "<br><br>";

//     $row = mysqli_fetch_assoc($result);
// }

$people = [
    [
        "nama" => "Rifqi",
        "tanggal_lahir" => "1999-04-15",
        "alamat" => "Jl. Merdeka No. 12, Jakarta"
    ],
    [
        "nama" => "Siti Aisyah",
        "tanggal_lahir" => "1998-06-22",
        "alamat" => "Jl. Kemerdekaan No. 5, Bandung"
    ],
    [
        "nama" => "Lee Min Hoo",
        "tanggal_lahir" => "1997-11-30",
        "alamat" => "Jl. Pahlawan No. 8, Surabaya"
    ]
];

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <table border="1">
        <tr>
            <td>No.</td>
            <td>Nama</td>
            <td>TTL</td>
            <td>Alamat</td>
        </tr>
        <?php $no= 1;
        foreach($people as $i) :?>
        <tr>
            <td><?= $no?></td>
            <td><?= $i['nama']?></td>
            <td><?= $i['tanggal_lahir']?></td>
            <td><?= $i['alamat']?></td>
        </tr>
        <?php $no++;
    endforeach;?>
    </table>
</body>
</html>

