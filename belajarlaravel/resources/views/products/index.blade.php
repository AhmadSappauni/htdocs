@extends('layouts.layout')

@section('custom_css')
    <link rel="stylesheet" href="{{ asset('css/product.css') }}">
@endsection

@section('title', 'Daftar Produk')

@section('content')

<div class="container">
    @if(session('success'))
        <div class="alert-success">
            {{ session('success') }}
        </div>
    @endif

    <form action="{{ route('products.store') }}" method="POST" class="product-form">
        @csrf
        <h3>Tambah Produk</h3>
        <input type="text" name="name" placeholder="Nama produk" required>
        <input type="number" name="price" placeholder="Harga" required>
        <input type="number" name="stock" placeholder="Stok" required>
        <button type="submit">Tambah Produk</button>
    </form>
    <h2 class="title">Daftar Produk</h2>
    <form method="GET" action="{{ route('products.index') }}" style="margin-bottom:20px;" >
        <label for="filter">Urutkan Stok:</label>
        <select name="sort" onchange="this.form.submit()">
            <option value="">Pilih</option>
            <option value="stok_terbanyak" {{ request('sort') == 'stok_terbanyak'?'selected':'' }}>Stok terbanyak</option>
            <option value="stok_terkecil" {{ request('sort') == 'stok_terkecil'?'selected':'' }}>Stok terkecil</option>
        </select>
    </form>
    <table class="product-table">
        <thead>
            <tr>
                <th>Nama Barang</th>
                <th>Harga</th>
                <th>Stock</th>
                <th rowspan="1" style="text-align:center">Aksi</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @forelse($products as $product)
            <tr>
                <td>{{ $product->name }}</td>
                <td>Rp {{ number_format($product->price) }}</td>
                <td>
                    @if ($product->stock < 10)
                        {{ $product->stock }}
                        <p style="color:red">Restock segera</p>
                    @else
                        {{ $product->stock }}
                    @endif
                </td>
                <td>
                    <a href="{{ route('products.edit', $product) }}" class="btn-ed">Edit</a>
                </td>
                <td>
                    <form action="{{ route('products.destroy', $product) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn-sm" onclick="return confirm('Yakin mau hapus produk ini?')">Hapus</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="3" style="text-align: center;">Belum ada produk.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

@endsection
