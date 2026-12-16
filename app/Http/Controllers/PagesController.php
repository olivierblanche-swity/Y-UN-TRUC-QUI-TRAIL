<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;
use Illuminate\Http\Response;
use App\Models\Post;
use App\Models\Product;

class PagesController extends Controller
{
    public function home(): View
    {
        $posts = Post::orderBy('created_at', 'desc')
                ->limit(3)
                ->get();

        $products = Product::orderBy('created_at', 'desc')
                    ->limit(3)
                    ->get();
        return view('pages.home', compact('posts', 'products'));
    }

    public function contact(): View
    {
        return view('pages.contact');
    }

    public function about(): View
    {
        return view('pages.about');
    }

    public function notFound(): Response
    {
        return response()->view('pages.not_found', [], 404);
    }
}
