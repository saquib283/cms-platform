@extends('layouts.app')

@section('title', 'Blog - My CMS')
@section('description', 'Read our latest stories and articles on My CMS blog.')

@section('content')
<div class="bg-gray-50 py-16">
    <div class="container mx-auto px-6">
        <div class="text-center mb-16">
            <h1 class="text-4xl font-bold text-gray-900 mb-4">Latest Insights</h1>
            <p class="text-gray-600 max-w-xl mx-auto mb-8">Discover our latest articles, tutorials, and updates.</p>
            
            <form action="{{ route('blog.index') }}" method="GET" class="max-w-md mx-auto relative">
                <input 
                    type="text" 
                    name="search" 
                    value="{{ request('search') }}"
                    placeholder="Search articles..." 
                    class="w-full pl-12 pr-4 py-3 rounded-full border border-gray-200 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 outline-none transition-all shadow-sm"
                >
                <div class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-400">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                </div>
            </form>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @forelse($posts as $post)
            <article class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden flex flex-col h-full hover:shadow-xl transition-all duration-300 hover:-translate-y-1">
                <a href="{{ route('blog.show', $post->slug) }}" class="block overflow-hidden relative">
                    @if($post->image)
                        <img src="{{ $post->image }}" alt="{{ $post->title }}" class="w-full h-52 object-cover transition-transform duration-500 hover:scale-105">
                    @else
                        <div class="w-full h-52 bg-gradient-to-br from-gray-100 to-gray-200 flex items-center justify-center text-gray-400 font-medium">No Image</div>
                    @endif
                </a>
                <div class="p-8 flex-1 flex flex-col">
                    <div class="flex items-center gap-2 mb-4">
                         <span class="text-xs font-semibold text-purple-600 bg-purple-50 px-2 py-1 rounded-full">{{ $post->category ? $post->category->name : 'Blog' }}</span>
                         <span class="text-xs text-gray-500">&bull; {{ $post->created_at->format('F d, Y') }}</span>
                    </div>
                    <h2 class="text-2xl font-bold text-gray-900 mb-3 leading-tight">
                        <a href="{{ route('blog.show', $post->slug) }}" class="hover:text-blue-600 transition-colors">{{ $post->title }}</a>
                    </h2>
                    <p class="text-gray-600 text-base mb-6 flex-1 line-clamp-3 leading-relaxed">
                        {{ Str::limit(strip_tags($post->content), 150) }}
                    </p>
                    <a href="{{ route('blog.show', $post->slug) }}" class="text-blue-600 font-semibold hover:text-blue-800 text-sm mt-auto inline-flex items-center group">
                        Read Article 
                        <svg class="w-4 h-4 ml-1 group-hover:translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                    </a>
                </div>
            </article>
            @empty
            <div class="col-span-3 text-center py-24">
                <p class="text-xl text-gray-400">No content found.</p>
            </div>
            @endforelse
        </div>

        <div class="mt-16 flex justify-center">
            {{ $posts->links() }} 
        </div>
    </div>
</div>
@endsection
