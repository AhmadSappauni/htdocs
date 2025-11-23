<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Media Pembelajaran Lahan Pasang Surut</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<!-- Progress Bar Scroll -->
<div id="progress-container">
    <div id="progress-bar"></div>
</div>

<header>
    <h1>Lahan Rawa Pasang Surut</h1>
    <nav>
        <a href="#materi">Materi</a>
    </nav>
</header>

<main>
<section id="tujuan-pembelajaran">
    <h3>Tujuan Pembelajaran</h3>
        <h4>Tujuan Umum:</h4>
        <p>Memahami konsep dasar lahan rawa pasang surut, proses pembentukannya, dan pentingnya dalam kehidupan ekosistem.</p>
        <h4>Indikator Pencapaian:</h4>
        <ul>
            <li>Siswa dapat menjelaskan karakteristik lahan rawa pasang surut.</li>
            <li>Siswa dapat mengidentifikasi manfaat dan tantangan yang dihadapi dalam pengelolaannya.</li>
            <li>Siswa dapat menggambarkan proses terjadinya pasang surut air.</li>
        </ul>
</section>
    <!-- Materi -->
    <section id="materi">
    <h2>Mengenal Lahan Rawa Pasang Surut</h2>
    <div style="overflow: auto;">
        <img src="image.png" alt="Gambar Lahan Pasang Surut" style="float: left; margin-right: 20px; width: 40%;">
        <p>Lahan rawa pasang surut merupakan lahan yang dipengaruhi oleh pergerakan air di permukaan sungai akibat pergerakan bulan, terdiri dari lahan sulfat masam dan lahan gambut.</p>
    </div>
</section>


    <section id="tombol-kuis">
        <button id="lanjut-quiz-btn" disabled onclick="showQuiz()">Lanjut Kuis</button>
    </section>
</main>

<!-- Kuis (Tersembunyi awalnya) -->
<section id="kuis" style="display:none;">
    <h2>Kuis Interaktif</h2>
    <form id="quiz-form" onsubmit="return calculateScore(event)">
        <label>1. Apa jenis tanah dominan di lahan pasang surut?</label><br>
        <input type="radio" name="q1" value="Gambut" required> Gambut<br>
        <input type="radio" name="q1" value="Latosol"> Latosol<br>
        <input type="radio" name="q1" value="Podsolik"> Podsolik<br><br>

        <label>2. Teknik apa yang digunakan untuk meningkatkan pH tanah?</label><br>
        <input type="radio" name="q2" value="Pengapuran" required> Pengapuran<br>
        <input type="radio" name="q2" value="Penyiraman"> Penyiraman<br>
        <input type="radio" name="q2" value="Pemupukan Kimia"> Pemupukan Kimia<br><br>

        <button id="submit-btn" type="submit">Kirim Jawaban</button>
    </form>

    <div id="result" style="display: none;">
        <h3>Skor Anda: <span id="score"></span></h3>
    </div>
</section>

<footer>
    <p>&copy; 2024 Media Pembelajaran Lahan Rawa Pasang Surut by 2210131210010</p>
</footer>

<script src="script.js"></script>
</body>
</html>
