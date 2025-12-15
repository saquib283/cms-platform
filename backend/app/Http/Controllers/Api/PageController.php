<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Page;
use Illuminate\Http\Request;

class PageController extends Controller
{
    public function index()
    {
        return response()->json(Page::latest()->get());
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'required|string|unique:pages,slug',
            'content' => 'nullable|string',
            'meta_description' => 'nullable|string',
            'is_published' => 'boolean'
        ]);

        if ($request->boolean('is_published')) {
            $validated['published_at'] = now();
        }

        $page = Page::create($validated);
        return response()->json($page, 201);
    }

    public function show($id)
    {
        return Page::findOrFail($id);
    }

    public function update(Request $request, $id)
    {
        $page = Page::findOrFail($id);
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'required|string|unique:pages,slug,' . $page->id,
            'content' => 'nullable|string',
            'is_published' => 'boolean'
        ]);

        if ($request->boolean('is_published') && !$page->is_published) {
             $validated['published_at'] = now();
        } elseif (!$request->boolean('is_published')) {
             $validated['published_at'] = null;
        }

        $page->update($validated);
        return response()->json($page);
    }

    public function destroy($id)
    {
        Page::findOrFail($id)->delete();
        return response()->json(['message' => 'Deleted']);
    }

    public function publish(Request $request, $id)
    {
        $page = Page::findOrFail($id);
        $isPublished = $request->boolean('is_published');
        $page->update([
            'is_published' => $isPublished,
            'published_at' => $isPublished ? now() : null
        ]);
        return response()->json($page);
    }
}
