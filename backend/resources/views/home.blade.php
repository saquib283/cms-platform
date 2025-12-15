@extends('layouts.app')

@section('title', 'Home - My CMS')
@section('description', 'Welcome to the future of digital content. Discover the latest stories and insights.')

@section('content')
<!-- Hero Section -->
<div class="relative w-full h-[80vh] min-h-[600px] flex items-center justify-center overflow-hidden bg-gray-900">
    <div class="absolute inset-0 bg-gradient-to-br from-blue-900 via-gray-900 to-purple-900 opacity-90 z-10"></div>
    <div class="absolute inset-0 bg-[url('https://images.unsplash.com/photo-1451187580459-43490279c0fa?q=80&w=2072&auto=format&fit=crop')] bg-cover bg-center opacity-40 animate-pulse-slow"></div>
    
    <div class="relative z-20 text-center px-6 max-w-5xl mx-auto mt-16">
        <span class="inline-block py-1 px-3 rounded-full bg-white/10 border border-white/20 text-blue-300 text-sm font-semibold mb-6 backdrop-blur-md">
            v2.0 Now Available
        </span>
        <h1 class="text-5xl md:text-7xl font-extrabold text-white mb-8 tracking-tight leading-tight drop-shadow-lg">
            Crafting Digital <br>
            <span class="text-transparent bg-clip-text bg-gradient-to-r from-blue-400 to-purple-400">Masterpieces</span>
        </h1>
        <p class="text-xl md:text-2xl text-gray-300 mb-10 max-w-2xl mx-auto leading-relaxed">
            A powerful, flexible content management system designed for the modern web.
        </p>
        <div class="flex flex-col md:flex-row gap-4 justify-center">
            <a href="{{ route('blog.index') }}" class="px-8 py-4 bg-blue-600 text-white rounded-full font-semibold text-lg hover:bg-blue-500 transition-all shadow-lg hover:shadow-blue-500/40 hover:-translate-y-1 ring-2 ring-blue-600 ring-offset-2 ring-offset-transparent">
                Start Reading
            </a>
            <a href="http://localhost:5173" class="px-8 py-4 bg-white/10 text-white border border-white/20 rounded-full font-semibold text-lg hover:bg-white/20 transition-all backdrop-blur-md hover:-translate-y-1">
                Admin Dashboard
            </a>
        </div>
    </div>
    
    <!-- Scroll Indicator -->
    <div class="absolute bottom-10 left-1/2 transform -translate-x-1/2 z-20 animate-bounce text-white/50">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"></path></svg>
    </div>
</div>

<!-- Latest Posts Section -->
<div class="bg-gray-50 py-24">
    <div class="container mx-auto px-6">
        <div class="flex items-center justify-between mb-16">
            <div>
                <h2 class="text-3xl font-bold text-gray-900 mb-2">Latest Stories</h2>
                <div class="h-1 w-20 bg-blue-600 rounded-full"></div>
            </div>
            <a href="{{ route('blog.index') }}" class="group flex items-center gap-2 text-gray-600 hover:text-blue-600 font-medium transition-colors">
                View All Posts
                <svg class="w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-10">
            @forelse($latestPosts as $post)
            <article class="group bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden flex flex-col h-full hover:shadow-2xl hover:shadow-blue-900/5 transition-all duration-300 hover:-translate-y-2">
                <a href="{{ route('blog.show', $post->slug) }}" class="block overflow-hidden relative aspect-video">
                    @if($post->image)
                    <img src="{{ $post->image }}" alt="{{ $post->title }}" class="w-full h-full object-cover transform group-hover:scale-105 transition duration-700 ease-out">
                    @else
                    <div class="w-full h-full bg-gradient-to-br from-blue-50 to-indigo-50 flex items-center justify-center group-hover:from-blue-100 group-hover:to-indigo-100 transition-colors">
                        <svg class="w-12 h-12 text-blue-200" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                    </div>
                    @endif
                    <div class="absolute inset-0 bg-gradient-to-t from-black/50 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                </a>
                
                <div class="p-8 flex-1 flex flex-col">
                    <div class="flex items-center gap-3 mb-4 text-xs font-semibold tracking-wide uppercase">
                        <span class="text-blue-600 bg-blue-50 px-3 py-1 rounded-full">Article</span>
                        <span class="text-gray-400">&bull;</span>
                        <span class="text-gray-500">{{ $post->created_at->format('M d, Y') }}</span>
                    </div>
                    
                    <h3 class="text-xl font-bold text-gray-900 mb-3 leading-tight group-hover:text-blue-600 transition-colors">
                        <a href="{{ route('blog.show', $post->slug) }}">
                            {{ $post->title }}
                        </a>
                    </h3>
                    
                    <p class="text-gray-600 mb-6 line-clamp-3 leading-relaxed text-sm flex-1">
                        {{ Str::limit(strip_tags($post->description), 120) }}
                    </p>
                    
                    <div class="pt-6 border-t border-gray-50 flex items-center justify-between mt-auto">
                        <div class="flex items-center gap-2">
                             <div class="w-8 h-8 rounded-full bg-gradient-to-br from-gray-200 to-gray-300 flex items-center justify-center text-xs font-bold text-gray-600">
                                 {{ substr($post->user->name ?? 'A', 0, 1) }}
                             </div>
                             <span className="text-sm font-medium text-gray-700">{{ $post->user->name ?? 'Admin' }}</span>
                        </div>
                        <a href="{{ route('blog.show', $post->slug) }}" class="text-blue-600 font-semibold text-sm hover:underline">Read Now</a>
                    </div>
                </div>
            </article>
            @empty
            <div class="col-span-3">
                <div class="bg-white rounded-3xl border border-dashed border-gray-300 p-12 text-center">
                    <div class="w-20 h-20 bg-gray-50 rounded-full flex items-center justify-center mx-auto mb-6">
                        <svg class="w-10 h-10 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-2">No Stories Yet</h3>
                    <p class="text-gray-500 max-w-sm mx-auto">It looks like we haven't published any stories yet. Check back soon!</p>
                </div>
            </div>
            @endforelse
        </div>
    </div>
</div>
@endsection
