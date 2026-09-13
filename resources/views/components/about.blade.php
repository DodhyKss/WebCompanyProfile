<section id="about" class="py-24 bg-white dark:bg-gray-900 transition-colors duration-300">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
            
            <!-- Image Column -->
            <div class="relative group" data-aos="fade-right">
                <div class="absolute -inset-4 bg-gradient-to-r from-primary to-secondary opacity-30 blur-lg rounded-3xl group-hover:opacity-50 transition duration-1000 group-hover:duration-200"></div>
                <div class="relative rounded-2xl overflow-hidden shadow-2xl">
                    @if($about->image)
                        <img src="{{ $about->image }}" alt="About Us" class="w-full h-auto object-cover transform group-hover:scale-105 transition duration-700">
                    @else
                        <div class="w-full h-96 bg-gray-200 dark:bg-gray-800 flex items-center justify-center">
                            <i class="fas fa-image text-6xl text-gray-400"></i>
                        </div>
                    @endif
                </div>
                
                <!-- Floating Badge -->
                <div class="absolute -bottom-6 -right-6 glass p-6 rounded-2xl shadow-xl animate-bounce" style="animation-duration: 3s;">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 bg-primary text-white rounded-full flex items-center justify-center text-xl shadow-inner">
                            <i class="fas fa-heart"></i>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500 dark:text-gray-400 font-medium">Didukung Oleh</p>
                            <p class="text-xl font-bold text-gray-900 dark:text-white">Komunitas Open Source</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Content Column -->
            <div>
                <div class="inline-block px-4 py-1.5 rounded-full bg-primary/10 text-primary font-semibold text-sm mb-6 border border-primary/20">
                    {{ $about->subtitle ?? 'About Us' }}
                </div>
                
                <h2 class="text-3xl md:text-4xl lg:text-5xl font-bold text-gray-900 dark:text-white leading-tight mb-6">
                    {{ $about->title }}
                </h2>
                
                <div class="prose prose-lg text-gray-600 dark:text-gray-300 mb-10 max-w-none">
                    {!! nl2br(e($about->description)) !!}
                </div>
                
                @if($about->stats && count($about->stats) > 0)
                    <div class="grid grid-cols-2 md:grid-cols-3 gap-6 pt-8 border-t border-gray-100 dark:border-gray-800">
                        @foreach($about->stats as $stat)
                            <div class="text-center md:text-left">
                                <p class="text-4xl font-extrabold text-primary mb-2">{{ $stat['value'] ?? '' }}</p>
                                <p class="text-sm font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wide">{{ $stat['label'] ?? '' }}</p>
                            </div>
                        @endforeach
                    </div>
                @endif
                
            </div>
        </div>
    </div>
</section>
