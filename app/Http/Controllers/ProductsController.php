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
                ->limit(3);
        return view('products.index', compact('product'));
    }

    public function show(Product $roduct) 
    {
        //$product = product::find($id);
            
        return view('products.show', compact('product'));
    }
}
