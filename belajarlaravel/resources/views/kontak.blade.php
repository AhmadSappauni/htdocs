@extends('layouts.layout')
@section('title', 'Kontak')

@section('content')
    <h1>Kontak</h1>
    <p>Hai, nama saya <strong>...</strong>.</p>
    <p>Kamu bisa menghubungi saya melalui informasi di bawah ini:</p>

    <ul>
        <li><strong>Email:</strong> nama@email.com</li>
        <li><strong>Telepon:</strong> 0812-3456-7890</li>
        <li><strong>Alamat:</strong> Jl. Mawar No. 123, Jakarta</li>
    </ul>
    <nav style="margin-top: 20px;">
        <a href="{{ route('home') }}">Home</a>
        <a href="{{ route('tentang') }}">Tentang</a>
    </nav>
@endsection

