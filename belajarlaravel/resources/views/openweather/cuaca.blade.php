@extends('layouts.layout') 
@section('content')
<div>
    <h1>Cuaca di {{ $cuaca['name'] }}</h1>
    <p>Suhu: {{ $cuaca['main']['temp'] }}°C</p>
    <p>Cuaca: {{ $cuaca['weather'][0]['description'] }}</p>
    <p>Kecepatan Angin: {{ $cuaca['wind']['speed'] }} m/s</p>
</div>
@endsection

