<?php
// Mendapatkan jawaban yang dikirimkan dari form
$q1 = $_POST['q1'];
$q2 = $_POST['q2'];

// Jawaban yang benar
$correctAnswers = [
    'q1' => 'Gambut',
    'q2' => 'Pengapuran'
];

// Menghitung skor
$score = 0;
if ($q1 == $correctAnswers['q1']) {
    $score++;
}
if ($q2 == $correctAnswers['q2']) {
    $score++;
}

// Menampilkan skor
echo "Skor Anda: $score dari 2";
?>
