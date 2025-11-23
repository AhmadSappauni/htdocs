<?php
include 'db/db.php';
$submateri_id = intval($_GET['id']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Quiz</title>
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
        }

        form {
            margin-bottom: 20px;
            background-color: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        ul {
            list-style-type: none;
            padding: 0;
        }

        ul li {
            margin-bottom: 15px;
        }

        h3 {
            font-size: 20px;
            margin-bottom: 10px;
        }

        input[type="radio"] {
            margin-right: 10px;
        }

        input[type="submit"] {
            padding: 10px 20px;
            background-color: #007bff;
            color: #fff;
            border: none;
            cursor: pointer;
            border-radius: 4px;
            transition: background-color 0.3s;
        }

        input[type="submit"]:hover {
            background-color: #0056b3;
        }

        a {
            color: #007bff;
            text-decoration: none;
            margin-top: 10px;
            display: inline-block;
        }

        a:hover {
            color: #0056b3;
        }
    </style>
</head>
<body>
    <h1>Quiz</h1>

    <form action="check_quiz.php" method="post" onsubmit="return validateForm()">
        <input type="hidden" name="submateri_id" value="<?php echo $submateri_id; ?>">
        <ul>
            <?php
            $stmt = $conn->prepare("SELECT * FROM quiz WHERE submateri_id = ?");
            $stmt->bind_param("i", $submateri_id);
            $stmt->execute();
            $result = $stmt->get_result();
            while($row = $result->fetch_assoc()) {
                echo "<li>";
                echo "<h3>".$row['question']."</h3>";
                echo "<input type='hidden' name='quiz_ids[]' value='".$row['id']."'>";
                echo "<input type='radio' name='answers[".$row['id']."]' value='".$row['option1']."'> ".$row['option1']."<br>";
                echo "<input type='radio' name='answers[".$row['id']."]' value='".$row['option2']."'> ".$row['option2']."<br>";
                echo "<input type='radio' name='answers[".$row['id']."]' value='".$row['option3']."'> ".$row['option3']."<br>";
                echo "<input type='radio' name='answers[".$row['id']."]' value='".$row['option4']."'> ".$row['option4']."<br>";
                echo "</li>";
            }
            $stmt->close();
            ?>
        </ul>
        <input type="submit" value="Submit">
    </form>

    <script>
    function validateForm() {
        let formValid = true;
        document.querySelectorAll('ul > li').forEach(li => {
            let radios = li.querySelectorAll('input[type="radio"]');
            let answered = Array.from(radios).some(radio => radio.checked);
            if (!answered) {
                formValid = false;
                alert("Silakan pilih jawaban untuk semua pertanyaan.");
                return false;
            }
        });
        return formValid;
    }
    </script>

    <a href="submateri.php?id=<?php echo $submateri_id; ?>">Kembali ke Sub Materi</a>
</body>
</html>
