<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    public function index(Request $request)
    {
        $query = Post::active()->with('media')->latest('published_at');

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        return view('pages.blog.index', [
            'posts' => $query->paginate(9),
        ]);
    }

    public function show(string $locale, string $slug)
    {
        $post = Post::active()
            ->where('slug', $slug)
            ->with('media')
            ->firstOrFail();

        $related = Post::active()
            ->where('id', '!=', $post->id)
            ->where('category', $post->category)
            ->latest('published_at')
            ->take(3)
            ->get();

        return view('pages.blog.show', compact('post', 'related'));
    }
}
