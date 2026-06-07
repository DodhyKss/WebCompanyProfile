<section id="testimonials" class="py-24 bg-white dark:bg-gray-900 transition-colors duration-300 relative overflow-hidden">
    <!-- Decorative background elements -->
    <div class="absolute top-0 right-0 -mr-20 -mt-20 w-64 h-64 rounded-full bg-primary/5 blur-3xl"></div>
    <div class="absolute bottom-0 left-0 -ml-20 -mb-20 w-80 h-80 rounded-full bg-secondary/5 blur-3xl"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="text-center max-w-3xl mx-auto mb-16">
            <h2 class="text-primary font-semibold tracking-wide uppercase text-sm mb-3">Testimonials</h2>
            <h3 class="text-3xl md:text-4xl font-bold text-gray-900 dark:text-white">What Our Clients Say</h3>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($testimonials as $testimonial)
                <div class="bg-card text-card-text rounded-2xl p-8 relative border border-gray-100 dark:border-gray-700 shadow-sm hover:shadow-lg transition-shadow duration-300">
                    <!-- Quote Icon -->
                    <div class="absolute top-6 right-8 text-6xl text-primary/10 font-serif leading-none">"</div>
                    
                    <!-- Rating -->
                    <div class="flex text-yellow-400 mb-6">
                        @for($i = 0; $i < ($testimonial->rating ?? 5); $i++)
                            <i class="fas fa-star text-sm"></i>
                        @endfor
                    </div>
                    
                    <p class="text-gray-700 dark:text-gray-300 italic mb-8 relative z-10">
                        "{{ $testimonial->content }}"
                    </p>
                    
                    <div class="flex items-center gap-4 border-t border-gray-200 dark:border-gray-700 pt-6">
                        @if($testimonial->avatar)
                            <img src="{{ $testimonial->avatar }}" alt="{{ $testimonial->name }}" class="w-12 h-12 rounded-full object-cover border-2 border-primary/20">
                        @else
                            <div class="w-12 h-12 rounded-full bg-primary/10 flex items-center justify-center text-primary font-bold">
                                {{ substr($testimonial->name, 0, 1) }}
                            </div>
                        @endif
                        
                        <div>
                            <h4 class="font-bold text-gray-900 dark:text-white text-sm">{{ $testimonial->name }}</h4>
                            <p class="text-xs text-gray-500 dark:text-gray-400">
                                {{ $testimonial->position }} 
                                @if($testimonial->company)
                                    @if($testimonial->position) at @endif {{ $testimonial->company }}
                                @endif
                            </p>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
        
    </div>
</section>
