<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Kontak - Portofolio</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <h1>Kontak</h1>
    <p>Hai, nama saya <strong>Siti Aisyah</strong>.</p>
    <p>Kamu bisa menghubungi saya melalui informasi di bawah ini:</p>

    <ul>
        <li><strong>Email:</strong> sitiaisyah@email.com</li>
        <li><strong>Telepon:</strong> 0812-3456-7890</li>
        <li><strong>Alamat:</strong> Jl. Martapura Lama, Sungai Tabuk</li>
    </ul>

    <nav style="margin-top: 20px;">
        <a href="{{ route('home') }}">Home</a>
        <a href="{{ route('tentang') }}">Tentang</a>
    </nav>
</body>
</html>
