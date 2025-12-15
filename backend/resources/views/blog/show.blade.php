@extends('layouts.app')

@section('title', $post->title . ' - My CMS')
@section('description', $post->meta_description ?? Str::limit(strip_tags($post->content), 160))

@section('content')
<!-- Hero Section -->
<div class="relative w-full h-[50vh] min-h-[400px] bg-gray-900 overflow-hidden">
    @if($post->image)
        <img src="{{ $post->image }}" class="absolute inset-0 w-full h-full object-cover opacity-40">
        <div class="absolute inset-0 bg-gradient-to-t from-gray-900 via-transparent to-transparent"></div>
    @else
        <div class="absolute inset-0 bg-gradient-to-r from-blue-900 to-purple-900 opacity-90"></div>
    @endif
    
    <div class="absolute inset-0 flex items-center justify-center">
        <div class="container mx-auto px-6 text-center max-w-4xl">
            <span class="inline-block py-1 px-3 rounded-full bg-blue-600/20 border border-blue-400/30 text-blue-100 text-sm font-semibold mb-6 backdrop-blur-sm">
                Blog Post
            </span>
            <h1 class="text-4xl md:text-6xl font-bold text-white mb-6 leading-tight tracking-tight drop-shadow-sm">{{ $post->title }}</h1>
            <div class="flex items-center justify-center gap-4 text-gray-300">
                <div class="flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                    <span>{{ $post->created_at->format('F d, Y') }}</span>
                </div>
                <span>&bull;</span>
                <div class="flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <span>{{ $post->reading_time }}</span>
                </div>
                <span>&bull;</span>
                <div class="flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                    <span>{{ $post->user ? $post->user->name : 'Author' }}</span>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Content -->
<article class="bg-white min-h-screen">
    <div class="container mx-auto px-6 py-16">
        <div class="max-w-3xl mx-auto">
            <div class="prose prose-lg prose-blue max-w-none hover:prose-a:text-blue-600 prose-headings:font-bold prose-headings:text-gray-900 prose-p:text-gray-700 prose-p:leading-relaxed prose-img:rounded-2xl prose-img:shadow-lg">
                {!! $post->content !!}
            </div>
            
            <div class="mt-16 pt-8 border-t border-gray-100 flex justify-between items-center">
                <a href="{{ route('blog.index') }}" class="text-gray-500 hover:text-gray-900 font-medium flex items-center gap-2 transition-colors">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                    Back to Blog
                </a>
                <div class="flex gap-4">
                    <!-- Social Share placeholders could go here -->
                </div>
            </div>
        </div>
    </div>
</article>
@endsection
