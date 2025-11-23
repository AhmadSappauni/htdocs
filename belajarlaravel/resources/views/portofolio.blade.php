@extends('layouts.layout')
@section('title','Portofolio')

@section('content')
    <h1>Proyek</h1>
    <p>Berikut adalah beberapa proyek yang pernah saya kerjakan:</p>

    <ul>
        @foreach ($portofolio as $slug => $proyek)
            <li>
                <a href="{{ route('portofolio.detail', $slug) }}">
                    {{ $proyek['judul'] }}
                </a>
            </li>
        @endforeach
    </ul>

    <nav>
        <a href="{{ route('home') }}">Home</a>
    </nav>
@endsection
