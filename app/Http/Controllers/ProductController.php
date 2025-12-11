<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Toko;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::with('toko','stok')->get();
        return view('products.index', compact('products'));
    }

    public function create()
    {
        $tokos = Toko::all();
        return view('products.create', compact('tokos'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'=>'required',
            'price'=>'required|numeric',
            'description'=>'required',
            'toko_id'=>'required|exists:tokos,id',
            'stok'=>'required|numeric|min:0'
        ]);

        $product = Product::create($request->only('name','price','description','toko_id'));
        $product->stok()->create(['jumlah'=>$request->stok]);

        return redirect('/products');
    }

    public function edit(Product $product)
    {
        $tokos = Toko::all();
        return view('products.edit', compact('product','tokos'));
    }

    public function update(Request $request, Product $product)
    {
        $request->validate([
            'name'=>'required',
            'price'=>'required|numeric',
            'description'=>'required',
            'toko_id'=>'required|exists:tokos,id',
            'stok'=>'required|numeric|min:0'
        ]);

        $product->update($request->only('name','price','description','toko_id'));
        $product->stok()->updateOrCreate([], ['jumlah'=>$request->stok]);

        return redirect('/products');
    }

    public function destroy(Product $product)
    {
        $product->stok()->delete();
        $product->delete();
        return redirect('/products');
    }
}