<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;
use App\Models\Page;

class PublicController extends Controller
{
    public function home()
    {
        $latestPosts = Post::with('category')->where('is_published', true)->latest()->take(5)->get();
        return view('home', compact('latestPosts'));
    }

    public function blog(Request $request)
    {
        $query = Post::with('category')->where('is_published', true);

        if ($request->has('search')) {
            $search = $request->get('search');
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('content', 'like', "%{$search}%");
            });
        }

        $posts = $query->latest()->paginate(10);
        return view('blog.index', compact('posts'));
    }

    public function post($slug)
    {
        $post = Post::with('category')->where('slug', $slug)->where('is_published', true)->firstOrFail();
        return view('blog.show', compact('post'));
    }

    public function page($slug)
    {
        $page = Page::where('slug', $slug)->where('is_published', true)->firstOrFail();
        return view('page.show', compact('page'));
    }
}
