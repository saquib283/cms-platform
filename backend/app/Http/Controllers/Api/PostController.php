<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
    public function index()
    {
        return response()->json(Post::latest()->get());
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'required|string|unique:posts,slug',
            'content' => 'nullable|string',
            'image' => 'nullable|string',
            'meta_description' => 'nullable|string',
            'meta_description' => 'nullable|string',
            'is_published' => 'boolean',
            'category_id' => 'nullable|exists:categories,id'
        ]);


        if (isset($validated['content'])) {
            $allowed_tags = '<p><b><strong><i><em><u><h1><h2><h3><h4><h5><h6><ul><ol><li><a><img><blockquote><pre><code><br><div><span>';
            $validated['content'] = strip_tags($validated['content'], $allowed_tags);
        }


        $slug = $validated['slug'];
        $count = 1;
        while (Post::where('slug', $slug)->exists()) {
            $slug = $validated['slug'] . '-' . $count++;
        }
        $validated['slug'] = $slug;


        $validated['user_id'] = $request->user() ? $request->user()->id : 1;
        
        if ($request->boolean('is_published')) {
            $validated['published_at'] = now();
        }

        $post = Post::create($validated);
        return response()->json($post, 201);
    }

    public function show($id)
    {
        return Post::findOrFail($id);
    }

    public function update(Request $request, $id)
    {
        $post = Post::findOrFail($id);
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'required|string|unique:posts,slug,' . $post->id,
            'content' => 'nullable|string',
            'image' => 'nullable|string',
            'meta_description' => 'nullable|string',
            'meta_description' => 'nullable|string',
            'is_published' => 'boolean',
            'category_id' => 'nullable|exists:categories,id'
        ]);


        if (isset($validated['content'])) {
            $allowed_tags = '<p><b><strong><i><em><u><h1><h2><h3><h4><h5><h6><ul><ol><li><a><img><blockquote><pre><code><br><div><span>';
            $validated['content'] = strip_tags($validated['content'], $allowed_tags);
        }


        if ($validated['slug'] !== $post->slug) {
            $slug = $validated['slug'];
            $count = 1;
            while (Post::where('slug', $slug)->where('id', '!=', $id)->exists()) {
                $slug = $validated['slug'] . '-' . $count++;
            }
            $validated['slug'] = $slug;
        }

        if ($request->boolean('is_published') && !$post->is_published) {
             $validated['published_at'] = now();
        } elseif (!$request->boolean('is_published')) {
             $validated['published_at'] = null;
        }

        $post->update($validated);
        return response()->json($post);
    }

    public function destroy($id)
    {
        $post = Post::findOrFail($id);
        

        if ($post->image) {

            $imagePath = str_replace('/storage/', '', $post->image);
            if (\Illuminate\Support\Facades\Storage::disk('public')->exists($imagePath)) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($imagePath);
            }
        }

        $post->delete();
        return response()->json(['message' => 'Deleted']);
    }

    public function publish(Request $request, $id)
    {
        $post = Post::findOrFail($id);
        $isPublished = $request->boolean('is_published');
        $post->update([
            'is_published' => $isPublished,
            'published_at' => $isPublished ? now() : null
        ]);
        return response()->json($post);
    }
}
