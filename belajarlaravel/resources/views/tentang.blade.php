@extends('layouts.layout')
@section('title','Tentang')

@section('content')
    <h1>Selamat datang di Profil</h1>
    <p>Hai, nama saya <strong>...</strong>. Saya adalah seorang pengembang web.</p>

    <h2>Tentang Saya</h2>
    <ul>
        <li><strong>Asal:</strong> Bandung</li>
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
@endsection


