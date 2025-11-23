<?php

namespace App\Http\Controllers\product;

use App\Models\Product;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::query();

        if ($request->sort == 'stok_terbanyak') {
            $query->orderBy('stock', 'desc');
        } elseif ($request->sort == 'stok_terkecil') {
            $query->orderBy('stock', 'asc');
        }

        $products = $query->get();

        return view('products.index', compact('products'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'price' => 'required|integer',
            'stock' => 'required|integer',
        ]);

        Product::create($request->only('name', 'price','stock'));

        return redirect()->route('products.index')->with('success', 'Produk berhasil ditambahkan!');
    }

    public function destroy(Product $product)
    {
        $product->delete();

        return redirect()->route('products.index')->with('success', 'Produk berhasil dihapus!');
    }

    public function edit(Product $product){
        return view('products.edit',compact('product'));
    }

    public function update(Request $request, Product $product){
        $request->validate([
            'name' => 'required',
            'price' => 'required|integer',
            'stock' => 'required|integer',
        ]);
        $product->update($request->all());
        return redirect()->route('products.index')->with('success','Produk berhasil diperbaharui!');
    }
}
