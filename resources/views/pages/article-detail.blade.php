@extends('layouts.app')

@section('title', $article->title)
@section('description', $article->excerpt ?? Str::limit(strip_tags($article->content), 160))

@section('content')
<div class="pt-24 pb-16 bg-white dark:bg-gray-900 transition-colors duration-300">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Breadcrumb -->
        <nav class="flex text-sm text-gray-500 dark:text-gray-400 mb-8" aria-label="Breadcrumb">
            <ol class="inline-flex items-center space-x-1 md:space-x-3">
                <li class="inline-flex items-center">
                    <a href="{{ route('home') }}" class="hover:text-primary transition-colors">Home</a>
                </li>
                <li>
                    <div class="flex items-center">
                        <i class="fas fa-chevron-right text-xs mx-2"></i>
                        <a href="{{ route('home') }}#articles" class="hover:text-primary transition-colors">Articles</a>
                    </div>
                </li>
                <li aria-current="page">
                    <div class="flex items-center">
                        <i class="fas fa-chevron-right text-xs mx-2"></i>
                        <span class="text-gray-800 dark:text-gray-200 truncate max-w-[200px] sm:max-w-xs">{{ $article->title }}</span>
                    </div>
                </li>
            </ol>
        </nav>

        <!-- Article Header -->
        <header class="mb-12">
            @if($article->category)
                <span class="inline-block px-3 py-1 bg-primary/10 text-primary font-semibold text-sm rounded-full mb-4">
                    {{ $article->category }}
                </span>
            @endif
            
            <h1 class="text-3xl sm:text-4xl md:text-5xl font-extrabold text-gray-900 dark:text-white leading-tight mb-6">
                {{ $article->title }}
            </h1>
            
            <div class="flex flex-wrap items-center text-gray-500 dark:text-gray-400 gap-4 sm:gap-6 pb-8 border-b border-gray-100 dark:border-gray-800">
                @if($article->author)
                    <div class="flex items-center">
                        <div class="w-10 h-10 rounded-full bg-gray-200 dark:bg-gray-700 flex items-center justify-center text-gray-600 dark:text-gray-300 mr-3">
                            <i class="fas fa-user"></i>
                        </div>
                        <span class="font-medium">{{ $article->author }}</span>
                    </div>
                @endif
                
                <div class="flex items-center">
                    <i class="far fa-calendar-alt mr-2 text-primary"></i>
                    <span>{{ $article->published_at ? $article->published_at->format('F d, Y') : $article->created_at->format('F d, Y') }}</span>
                </div>
                
                <div class="flex items-center">
                    <i class="far fa-clock mr-2 text-primary"></i>
                    <span>{{ max(1, ceil(str_word_count(strip_tags($article->content)) / 200)) }} min read</span>
                </div>
            </div>
        </header>

        <!-- Featured Image -->
        @if($article->image)
            <figure class="mb-12 rounded-2xl overflow-hidden shadow-lg">
                <img src="{{ $article->image }}" alt="{{ $article->title }}" class="w-full h-auto max-h-[500px] object-cover">
            </figure>
        @endif

        <!-- Article Content -->
        <div class="prose prose-lg dark:prose-invert prose-primary max-w-none mb-16 prose-img:rounded-xl prose-img:shadow-md">
            {!! $article->content !!}
        </div>
        
        <!-- Share Buttons -->
        <div class="flex items-center justify-between py-6 border-t border-b border-gray-100 dark:border-gray-800 mb-16">
            <span class="font-bold text-gray-900 dark:text-white">Share this article:</span>
            <div class="flex gap-3">
                <a href="https://twitter.com/intent/tweet?url={{ urlencode(request()->url()) }}&text={{ urlencode($article->title) }}" target="_blank" class="w-10 h-10 rounded-full bg-gray-100 dark:bg-gray-800 text-gray-600 dark:text-gray-400 hover:bg-[#1DA1F2] hover:text-white flex items-center justify-center transition-colors">
                    <i class="fab fa-twitter"></i>
                </a>
                <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(request()->url()) }}" target="_blank" class="w-10 h-10 rounded-full bg-gray-100 dark:bg-gray-800 text-gray-600 dark:text-gray-400 hover:bg-[#4267B2] hover:text-white flex items-center justify-center transition-colors">
                    <i class="fab fa-facebook-f"></i>
                </a>
                <a href="https://www.linkedin.com/shareArticle?mini=true&url={{ urlencode(request()->url()) }}&title={{ urlencode($article->title) }}" target="_blank" class="w-10 h-10 rounded-full bg-gray-100 dark:bg-gray-800 text-gray-600 dark:text-gray-400 hover:bg-[#0077B5] hover:text-white flex items-center justify-center transition-colors">
                    <i class="fab fa-linkedin-in"></i>
                </a>
            </div>
        </div>

        <!-- Related Articles -->
        @if($relatedArticles->count() > 0)
            <div>
                <h3 class="text-2xl font-bold text-gray-900 dark:text-white mb-8">Related Articles</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    @foreach($relatedArticles as $related)
                        <a href="{{ route('article.detail', $related->slug) }}" class="group flex bg-gray-50 dark:bg-gray-800 rounded-xl overflow-hidden border border-gray-100 dark:border-gray-700 hover:shadow-md transition-all">
                            @if($related->image)
                                <div class="w-1/3 flex-shrink-0">
                                    <img src="{{ $related->image }}" alt="{{ $related->title }}" class="w-full h-full object-cover">
                                </div>
                            @endif
                            <div class="p-4 flex flex-col justify-center {{ $related->image ? 'w-2/3' : 'w-full' }}">
                                <h4 class="font-bold text-gray-900 dark:text-white group-hover:text-primary transition-colors line-clamp-2 mb-2">{{ $related->title }}</h4>
                                <span class="text-xs text-gray-500">{{ $related->published_at ? $related->published_at->format('M d, Y') : $related->created_at->format('M d, Y') }}</span>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        @endif

    </div>
</div>
@endsection
