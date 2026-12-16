<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Contracts\View\View;
use \App\Models\Product;
class ProductsController extends Controller
{
    public function index()
    {
        $products = Product::orderBy('created_at', 'desc')
                ->paginate(6);
        return view('products.index', compact('products'));
    }

    public function show(Product $product) 
    {
        //$product = product::find($id);
            
        return view('products.show', compact('product'));
    }
}
