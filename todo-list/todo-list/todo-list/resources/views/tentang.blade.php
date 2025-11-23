<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Tentang - Portofolio</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <h1>Selamat datang di Profil</h1>
    <p>Hai, nama saya <strong>Siti Aisyah</strong>. Saya adalah seorang pengembang web.</p>

    <h2>Tentang Saya</h2>
    <ul>
        <li><strong>Asal:</strong> Banjarmasin</li>
        <li><strong>Keahlian:</strong> Laravel, JavaScript, HTML/CSS</li>
        <li><strong>Hobi:</strong> Ngoding, main game, baca buku teknologi</li>
    </ul>

    <blockquote>
        "Teknologi bukan sekadar alat, tapi jembatan untuk membantu sesama."
    </blockquote>

    <nav>
        <a href="{{ route('home') }}">Home</a>
        <a href="{{ route('kontak') }}">Kontak</a>
    </nav>
</body>
</html>
