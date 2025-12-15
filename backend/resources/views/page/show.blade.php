@extends('layouts.app')

@section('title', $page->title . ' - My CMS')
@section('description', $page->meta_description ?? Str::limit(strip_tags($page->content), 160))

@section('content')
<div class="bg-white">
    <div class="container mx-auto px-6 py-16 max-w-4xl">
        <header class="mb-12 text-center">
            <h1 class="text-4xl md:text-5xl font-bold text-gray-900 mb-6">{{ $page->title }}</h1>
            <div class="w-24 h-1 bg-blue-600 mx-auto rounded-full"></div>
        </header>
        
        <div class="prose prose-lg prose-blue max-w-none">
            {!! $page->content !!}
        </div>
    </div>
</div>
@endsection
