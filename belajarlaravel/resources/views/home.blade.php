@extends('layouts.layout')

@section('title', 'Beranda - Portofolio ...')

@section('content')
<h1>Selamat datang di Profil ...</h1>
<p>Hai, nama saya ..., Ini adalah portofolio saya</p>
<img src="{{ asset('images/profil.jpg') }}" alt="Foto Profil" width="200">

<nav>
    <a href="{{ route('cuaca') }}">Cuaca</a>
    <a href="{{ route('tentang') }}">Tentang</a>
    <a href="{{ route('kontak') }}">Kontak</a>
    <a href="{{ route('portofolio') }}">Proyek</a>
    <a href="{{ route('todo') }}">To-Do list</a>
</nav>
@endsection
