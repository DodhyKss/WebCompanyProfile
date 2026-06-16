<section id="articles" class="py-24 bg-gray-50 dark:bg-gray-800/50 transition-colors duration-300">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <div class="flex flex-col md:flex-row md:items-end justify-between mb-16 gap-8">
            <div class="max-w-2xl">
                <h2 class="text-primary font-semibold tracking-wide uppercase text-sm mb-3">Our Blog</h2>
                <h3 class="text-3xl md:text-4xl font-bold text-gray-900 dark:text-white">Latest Articles & Insights</h3>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($articles as $article)
                <article
                    class="bg-card text-card-text rounded-2xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300 border border-gray-100 dark:border-gray-800 group flex flex-col h-full transform hover:-translate-y-1">
                    <a href="{{ route('article.detail', $article->slug) }}"
                        class="block relative overflow-hidden aspect-video">
                        @if($article->image)
                            <img src="{{ $article->image }}" alt="{{ $article->title }}"
                                class="w-full h-full object-cover transform group-hover:scale-105 transition duration-500">
                        @else
                            <div
                                class="w-full h-full min-h-[240px] bg-gray-200 dark:bg-gray-800 flex items-center justify-center">
                                <i class="fas fa-newspaper text-4xl text-gray-400"></i>
                            </div>
                        @endif

                        @if($article->category)
                            <div
                                class="absolute top-4 left-4 bg-white/90 dark:bg-gray-900/90 backdrop-blur-sm px-3 py-1 rounded-full text-xs font-semibold text-primary shadow-sm">
                                {{ $article->category }}
                            </div>
                        @endif
                    </a>

                    <div class="p-6 flex flex-col flex-grow">
                        <div class="flex items-center text-xs text-gray-500 dark:text-gray-400 mb-4 space-x-4">
                            <span class="flex items-center">
                                <i class="far fa-calendar-alt mr-2"></i>
                                {{ $article->published_at ? $article->published_at->format('M d, Y') : $article->created_at->format('M d, Y') }}
                            </span>
                            @if($article->author)
                                <span class="flex items-center">
                                    <i class="far fa-user mr-2"></i>
                                    {{ $article->author }}
                                </span>
                            @endif
                        </div>

                        <a href="{{ route('article.detail', $article->slug) }}"
                            class="group-hover:text-primary transition-colors">
                            <h4 class="text-xl font-bold text-gray-900 dark:text-white mb-3 line-clamp-2">
                                {{ $article->title }}
                            </h4>
                        </a>

                        <p class="text-gray-600 dark:text-gray-400 mb-6 line-clamp-3 text-sm flex-grow">
                            {{ $article->excerpt ?? Str::limit(strip_tags($article->content), 120) }}
                        </p>

                        <a href="{{ route('article.detail', $article->slug) }}"
                            class="inline-flex items-center text-primary font-medium hover:text-primary-dark transition-colors mt-auto w-fit">
                            Read Article <i
                                class="fas fa-arrow-right ml-2 text-xs transform group-hover:translate-x-1 transition-transform"></i>
                        </a>
                    </div>
                </article>
            @endforeach
        </div>

    </div>
</section>