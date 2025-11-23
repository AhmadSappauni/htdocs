<?php
include 'db/db.php';

// Validasi dan sanitasi input
if (!isset($_POST['submateri_id']) || !isset($_POST['quiz_ids']) || !isset($_POST['answers'])) {
    echo "<h1>Terjadi kesalahan. Data yang diperlukan tidak lengkap.</h1>";
    echo "<a href='index.php'>Kembali ke Halaman Utama</a>";
    exit();
}

$submateri_id = intval($_POST['submateri_id']);
$quiz_ids = array_map('intval', $_POST['quiz_ids']);
$answers = $_POST['answers'];

$total_score = 0;
$max_score = 0;

foreach ($quiz_ids as $quiz_id) {
    // Menggunakan prepared statement untuk menghindari SQL Injection
    $stmt = $conn->prepare("SELECT * FROM quiz WHERE id = ?");
    $stmt->bind_param("i", $quiz_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $max_score += $row['score'];

        if (isset($answers[$quiz_id])) {
            // Konversi jawaban pengguna dan jawaban benar ke lowercase untuk memastikan case insensitive
            $user_answer = strtolower($answers[$quiz_id]);
            $correct_answer = strtolower($row['answer']);

            if ($user_answer == $correct_answer) {
                $total_score += $row['score'];
            }
        }
    } else {
        echo "<h1>Terjadi kesalahan. Tidak dapat menemukan pertanyaan ujian.</h1>";
        echo "<a href='submateri.php?id=$submateri_id'>Kembali ke Sub Materi</a>";
        exit();
    }

    $stmt->close();
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Hasil Quiz</title>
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

        .quiz-result {
            background-color: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            margin-bottom: 20px;
        }

        .quiz-result h2 {
            font-size: 24px;
            margin-bottom: 10px;
            text-align: center;
        }

        .quiz-result p {
            font-size: 18px;
            margin-bottom: 15px;
            text-align: center;
        }

        .quiz-result a {
            display: block;
            text-align: center;
            margin-top: 20px;
            text-decoration: none;
            color: #007bff;
            font-size: 16px;
        }

        .quiz-result a:hover {
            color: #0056b3;
        }
    </style>
</head>
<body>
    <h1>Hasil Quiz</h1>

    <div class="quiz-result">
        <?php
        echo "<h2>Nilai Anda: $total_score / $max_score</h2>";
        echo "<p>Terima kasih telah menyelesaikan quiz.</p>";
        echo "<a href='submateri.php?id=$submateri_id'>Kembali ke Sub Materi</a>";
        ?>
    </div>

</body>
</html>
