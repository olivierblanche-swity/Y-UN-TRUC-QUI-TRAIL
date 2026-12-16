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

    public function show(Post $post, string $slug) 
    {

        if ($slug != Str::slug($post->title)) {
            return redirect()->route('posts.show', ['post' => $post->id, 'slug' => Str::slug($post->title)], 301);
        }

        $otherPosts = Post::where('id', '!=', $post->id)
        ->inRandomOrder()
        ->limit(3)
        ->get();
            
        return view('posts.show', compact('post', 'otherPosts'));
    }
}
