<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index() {
        $products = Product::orderBy('name')->get();
        return view('products.index', compact('products'));
    }

    public function create() {
        return view('products.create');
    }

    public function store(Request $r) {
        Product::create($r->validate([
            'name'  => 'required|string|max:255',
            'unit'  => 'nullable|string|max:50',
            'stock' => 'required|integer|min:0',
            'price' => 'required|integer|min:0',
            'active'=> 'boolean'
        ]));
        return back()->with('success','Produk ditambahkan.');
    }

    public function edit(Product $product) {
        return view('products.edit', compact('product'));
    }

    public function update(Request $r, Product $product) {
        $product->update($r->validate([
            'name'  => 'required|string|max:255',
            'unit'  => 'nullable|string|max:50',
            'stock' => 'required|integer|min:0',
            'price' => 'required|integer|min:0',
            'active'=> 'boolean'
        ]));
        return back()->with('success','Produk diperbarui.');
    }

    public function destroy(Product $product) {
        $product->delete();
        return back()->with('success','Produk dihapus.');
    }
}
