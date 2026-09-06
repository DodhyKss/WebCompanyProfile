<section id="gallery" class="py-24 bg-gray-50 dark:bg-gray-900 transition-colors duration-300 relative overflow-hidden">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        
        <div class="text-center max-w-3xl mx-auto mb-16" data-aos="fade-up">
            <h2 class="text-primary font-semibold tracking-wide uppercase text-sm mb-3">Galeri Kesehatan</h2>
            <h3 class="text-3xl md:text-4xl font-bold text-gray-900 dark:text-white">Momen di Balik Layanan</h3>
            <p class="mt-4 text-gray-600 dark:text-gray-300">Sekilas tentang inovasi, tim, dan teknologi yang kami kembangkan untuk masa depan kesehatan.</p>
        </div>
        
        <div class="columns-1 sm:columns-2 md:columns-3 lg:columns-4 gap-4 space-y-4">
            @foreach($galleries as $gallery)
                <div class="break-inside-avoid relative group rounded-2xl overflow-hidden cursor-pointer" data-aos="fade-up" data-aos-delay="{{ $loop->iteration * 100 }}">
                    <img src="{{ $gallery->image }}" alt="{{ $gallery->title }}" class="w-full h-auto object-cover transform group-hover:scale-110 transition duration-700">
                    
                    <div class="absolute inset-0 bg-gradient-to-t from-gray-900/80 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-end">
                        @if($gallery->title)
                            <div class="p-6">
                                <h4 class="text-white font-bold transform translate-y-4 group-hover:translate-y-0 transition duration-300">{{ $gallery->title }}</h4>
                            </div>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
        
    </div>
</section>
