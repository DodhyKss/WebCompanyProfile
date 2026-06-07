<section id="videos" class="py-24 bg-white dark:bg-gray-900 transition-colors duration-300">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="text-center max-w-3xl mx-auto mb-16" data-aos="fade-up">
            <h2 class="text-primary font-semibold tracking-wide uppercase text-sm mb-3">Video Tours</h2>
            <h3 class="text-3xl md:text-4xl font-bold text-gray-900 dark:text-white">Experience The Journey</h3>
            <p class="mt-4 text-gray-600 dark:text-gray-300">Watch our cinematic travel guides and get inspired for your next adventure.</p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 lg:gap-12">
            @foreach($videos as $video)
                @php
                    preg_match('%(?:youtube(?:-nocookie)?\.com/(?:[^/]+/.+/|(?:v|e(?:mbed)?)/|.*[?&]v=)|youtu\.be/)([^"&?/\s]{11})%i', $video->youtube_url, $match);
                    $yt_id = $match[1] ?? null;
                @endphp
                
                @if($yt_id)
                <div class="bg-card text-card-text rounded-3xl overflow-hidden shadow-xl border border-gray-100 dark:border-gray-800 transform hover:-translate-y-2 transition-all duration-300" data-aos="fade-up" data-aos-delay="{{ $loop->iteration * 150 }}">
                    <div class="aspect-video relative group">
                        <!-- We use an iframe but wrap it cleanly so it looks like a card -->
                        <iframe 
                            src="https://www.youtube.com/embed/{{ $yt_id }}?rel=0" 
                            title="{{ $video->title }}" 
                            frameborder="0" 
                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" 
                            allowfullscreen
                            class="w-full h-full"
                        ></iframe>
                    </div>
                    <div class="p-6">
                        <h4 class="text-xl font-bold mb-2">{{ $video->title }}</h4>
                        <a href="{{ $video->youtube_url }}" target="_blank" class="text-sm text-primary hover:text-primary-dark transition-colors inline-flex items-center">
                            Watch on YouTube <i class="fas fa-external-link-alt ml-2 text-xs"></i>
                        </a>
                    </div>
                </div>
                @endif
            @endforeach
        </div>
        
    </div>
</section>
