<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Beranda - Portofolio</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <h1>Selamat datang di Profil Siti Aisyah</h1>
    <p>Hai, nama saya Siti Aisyah, Ini adalah portofolio saya</p>
    <img src="{{ asset('images/image.png') }}" alt="Foto Profil" width="200">

    <nav>
        <a href="{{ route('tentang') }}">Tentang</a>
        <a href="{{ route('kontak') }}">Kontak</a>
        <a href="{{ route('portofolio') }}">Portofolio</a>
        <a href="{{ route('todo') }}">To-Do List</a>
    </nav>
</body>
</html>
