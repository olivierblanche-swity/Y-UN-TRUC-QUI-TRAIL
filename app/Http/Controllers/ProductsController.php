<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Contracts\View\View;
use \App\Models\Product;
use \Illuminate\Support\Str;
class ProductsController extends Controller
{
    public function index()
    {
        $products = Product::orderBy('created_at', 'desc')
                ->paginate(6);
        return view('products.index', compact('products'));
    }

    public function show(Product $product, string $slug) 
    {
        if ($slug != Str::slug($product->name)) {
            return redirect()->route('products.show', ['product' => $product->id,
            'slug' => Str::slug($product->name)], 301);
        }

        $otherProducts = Product::where('id', '!=', $product->id)
        ->inRandomOrder()
        ->limit(3)
        ->get();
            
        return view('products.show', compact('product', 'otherProducts'));
    }
}
