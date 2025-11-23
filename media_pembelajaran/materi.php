<?php
include 'db/db.php';
$materi_id = intval($_GET['id']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Sub Materi</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        /* Reset CSS */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            background-color: #f0f0f0;
            padding: 20px;
        }

        h1 {
            font-size: 28px;
            margin-bottom: 20px;
            text-align: center;
        }

        ul {
            list-style-type: none;
            padding: 0;
        }

        li {
            margin-bottom: 10px;
        }
        .backk {
            background-color:#007bff ;
            color: #f0f0f0;
            padding-left: 10px;
            padding-right: 10px;
            border-radius: 10px;
        }

        a {
            text-decoration: none;
            color: #007bff;
            font-size: 18px;
        }
    

        a:hover {
            color: #0056b3;
        }

        .container {
            max-width: 600px;
            margin: 0 auto;
            background-color: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Sub Materi</h1>
        <ul>
            <?php
            $stmt = $conn->prepare("SELECT * FROM submateri WHERE materi_id = ?");
            $stmt->bind_param("i", $materi_id);
            $stmt->execute();
            $result = $stmt->get_result();
            while($row = $result->fetch_assoc()) {
                echo "<li><a href='submateri.php?id=".$row['id']."'>".$row['title']."</a></li>";
            }
            $stmt->close();
            ?>
        </ul>
        <a class="backk" href="index.php">Kembali ke Materi</a>
    </div>
</body>
</html>
