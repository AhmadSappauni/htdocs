<?php
include 'db/db.php';
$submateri_id = intval($_GET['id']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Konten Sub Materi</title>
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
            margin-bottom: 15px;
        }

        p {
            font-size: 16px;
            line-height: 1.8;
            margin-bottom: 20px;
        }

        .submateri-content {
            background-color: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        .submateri-image {
            max-width: 100%;
            height: auto;
            margin-bottom: 20px;
            border-radius: 8px;
        }

        .quiz-btn {
            display: inline-block;
            padding: 10px 20px;
            background-color: #007bff;
            color: #fff;
            text-decoration: none;
            border: none;
            cursor: pointer;
            border-radius: 4px;
            transition: background-color 0.3s;
            margin-right: 10px; /* Margin-right untuk memberi jarak dengan link kembali */
        }

        .quiz-btn:hover {
            background-color: #0056b3;
        }

        .back-link {
            display: inline-block;
            color: #007bff;
            text-decoration: none;
            margin-top: 10px;
           
            
        }

        .back-link:hover {
            color: #0056b3;
        }

    </style>
</head>
<body>
    <div class="submateri-content">
        <?php
        $stmt = $conn->prepare("SELECT * FROM submateri WHERE id = ?");
        $stmt->bind_param("i", $submateri_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        
        echo "<h1>".$row['title']."</h1>";
        echo "<p>".$row['content']."</p>";
        
        // Menampilkan gambar jika ada
        if (!empty($row['image'])) {
            echo "<img src='uploads/".$row['image']."' class='submateri-image' alt='Submateri Image'>";
        }
        
        $stmt->close();
        ?>
    </div>

    <!-- Tombol atau link untuk menuju halaman kuis -->
    <a href="quiz.php?id=<?php echo $submateri_id; ?>" class="quiz-btn">Quiz</a>

    <a href="materi.php?id=<?php echo $row['materi_id']; ?>" class="back-link">Kembali ke Sub Materi</a>
</body>
</html>
