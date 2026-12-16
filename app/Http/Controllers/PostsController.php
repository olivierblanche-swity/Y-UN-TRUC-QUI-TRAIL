<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;
use \App\Models\Post;

class PostsController extends Controller
{
    public function index()
    {
        $posts = Post::orderBy('created_at', 'desc')
                ->paginate(6);
        return view('posts.index', compact('posts'));
    }

    public function show(Post $post) 
    {
        $otherPosts = Post::where('id', '!=', $post->id)
        ->inRandomOrder()
        ->limit(3)
        ->get();
            
        return view('posts.show', compact('post', 'otherPosts'));
    }
}
