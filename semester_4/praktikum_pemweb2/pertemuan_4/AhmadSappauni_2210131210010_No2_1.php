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
        h1 {
            text-align: center;
        }
        form {
            max-width: 400px;
            margin: 0 auto;
            padding: 20px;
            border: 1px solid #ccc;
            border-radius: 5px;
            background-color: #f9f9f9;
        }
        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }
        input[type="text"],
        input[type="number"],
        input[type="date"],
        select {
            width: 100%;
            padding: 8px;
            margin-bottom: 10px;
            border: 1px solid #ccc;
            border-radius: 4px;
            box-sizing: border-box;
        }
        input[type="submit"] {
            width: 100%;
            background-color: #4CAF50;
            color: white;
            padding: 10px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
        }
        input[type="submit"]:hover {
            background-color: #45a049;
        }
    </style>
</head>
<body>
    <h1>Formulir Transaksi</h1>
    <form action="struk.php" method="POST">
        <label id="tgl" >Tanggal Transaksi :</label>
        <input type="date" id="tgl" name="tgl"><br><br>

        <label id="nama">Nama Penyewa :</label><br>
        <input type="text" id="nama" name="nama"><br>

        <label id="alamat">Alamat :</label><br>
        <input type="text" id="alamat" name="alamat"><br>

        <label id="nomor">No.HP :</label><br>
        <input type="number" id="nomor" name="hp"><br>

        <label id="PS">Pilihan Playstation :</label><br>
        <select id="PS" name="PS">
            <option value="ps2">Playstation 2</option>
            <option value="ps3">Playstation 3</option>
            <option value="ps4">Playstation 4</option>
            <option value="ps5">Playstation 5</option>
        </select><br>

        <label id="hour">Lama Sewa :</label><br>
        <select id="hour" name="hour">
            <option value=6> 6 Jam</option>
            <option value=12> 12 Jam</option>
            <option value=24> 24 Jam</option>
        </select><br>

        <label id="plus">Tambahan :</label><br>
        <select id="plus" name="plus">
            <option value="-">-</option>
            <option value="TV">TV</option>
            <option value="Stick">Stick</option>
            <option value="TV dan Stick">TV dan Stick</option>
        </select><br>
        <input type="submit" name=submit value="Submit">
    </form>

</body>
</html>