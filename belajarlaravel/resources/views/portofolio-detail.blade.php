@extends('layouts.layout')

@section('title', 'Proyek')

@section('content')
    <h1>{{ $proyek['judul'] }}</h1>
    <h2>{{ $proyek['tahun'] }}</h2>
    <p><strong>Deskripsi:</strong> {{ $proyek['deskripsi'] }}</p>

    <h3>Teknologi/Tools yang digunakan:</h3>
    <ul>
        @foreach ($proyek['tools'] as $tool)
            <li>{{ $tool }}</li>
        @endforeach
    </ul>

    <!-- Cek apakah proyek ini adalah proyek ke-4 -->
    @if ($proyek['judul'] == 'Toko kelontong sederhana')
        <a href="{{ route('product') }}" class="btn btn-primary">Lihat Proyek</a>
    @endif

    <nav>
        <a href="{{ route('portofolio') }}">Kembali ke daftar proyek</a>
    </nav>
@endsection
