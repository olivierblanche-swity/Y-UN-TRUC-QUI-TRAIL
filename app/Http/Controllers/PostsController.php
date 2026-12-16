<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;
use \App\Models\Post;
use \Illuminate\Support\Str;

class PostsController extends Controller
{
    public function index()
    {
        $posts = Post::orderBy('created_at', 'desc')
                ->paginate(6);
        return view('posts.index', compact('posts'));
    }

    /**
     * Affiche le détail : Laravel retrouve le modèle grâce à son identifiant dans la route.
     * Le slug reçu est comparé au texte attendu avant de charger les suggestions.
     */
    public function show(Post $post, string $slug) 
    {

        // Un slug différent est redirigé vers celui issu de title (301 : redirection permanente).
        if ($slug != Str::slug($post->title)) {
            return redirect()->route('posts.show', ['post' => $post->id, 'slug' => Str::slug($post->title)], 301);
        }

        // Exclut cet élément, mélange les résultats et récupère au maximum trois suggestions.
        // Cette requête est exécutée uniquement lorsque show() est appelée.
        $otherPosts = Post::where('id', '!=', $post->id)
        ->inRandomOrder()
        ->limit(3)
        ->get();
            
        // Transmet à la vue le modèle affiché et la collection des suggestions.
        return view('posts.show', compact('post', 'otherPosts'));
    }
}
