@extends('layouts.layout')

@section('title', 'Edit Produk')

@section('custom_css')
    <link rel="stylesheet" href="{{ asset('css/product.css') }}">
@endsection

@section('content')
<h1>Edit Produk</h1>

@if ($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('products.update', $product) }}" method="POST" class="product-form">
    @csrf
    @method('PUT')

    <input type="text" name="name" value="{{ $product->name }}" required placeholder="Nama produk">
    <input type="number" name="price" value="{{ $product->price }}" required placeholder="Harga">
    <input type="number" name="stock" value="{{ $product->stock }}" required placeholder="Stok">
    <button type="submit">Simpan Perubahan</button>
</form>
@endsection
