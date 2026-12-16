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

    /**
     * Affiche le détail : Laravel retrouve le modèle grâce à son identifiant dans la route.
     * Le slug reçu est comparé au texte attendu avant de charger les suggestions.
     */
    public function show(Product $product, string $slug) 
    {
        // Un slug différent est redirigé vers celui issu de name (301 : redirection permanente).
        if ($slug != Str::slug($product->name)) {
            return redirect()->route('products.show', ['product' => $product->id,
            'slug' => Str::slug($product->name)], 301);
        }

        // Exclut cet élément, mélange les résultats et récupère au maximum trois suggestions.
        // Cette requête est exécutée uniquement lorsque show() est appelée.
        $otherProducts = Product::where('id', '!=', $product->id)
        ->inRandomOrder()
        ->limit(3)
        ->get();
            
        // Transmet à la vue le modèle affiché et la collection des suggestions.
        return view('products.show', compact('product', 'otherProducts'));
    }
}
