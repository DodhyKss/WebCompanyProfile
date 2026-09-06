<section id="portfolio" class="py-24 bg-white dark:bg-gray-900 transition-colors duration-300">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="flex flex-col md:flex-row md:items-end justify-between mb-16 gap-8">
            <div class="max-w-2xl">
                <h2 class="text-primary font-semibold tracking-wide uppercase text-sm mb-3">Produk Kami</h2>
                <h3 class="text-3xl md:text-4xl font-bold text-gray-900 dark:text-white">Solusi Teknologi Pilihan</h3>
                <p class="mt-4 text-xl text-gray-600 dark:text-gray-300">Jelajahi produk dan proyek teknologi kesehatan yang telah membantu menjangkau lebih banyak pasien dan fasilitas kesehatan.</p>
            </div>
            
            <!-- Future enhancement: Category filter buttons could go here -->
            <div class="flex gap-2 flex-wrap">
                <button class="px-5 py-2 rounded-full bg-primary text-white text-sm font-medium transition-colors">All</button>
                <!-- Categories from items -->
                @php $categories = $items->pluck('category')->filter()->unique(); @endphp
                @foreach($categories as $category)
                    <button class="px-5 py-2 rounded-full bg-gray-100 dark:bg-gray-800 text-gray-700 dark:text-gray-300 hover:bg-gray-200 dark:hover:bg-gray-700 text-sm font-medium transition-colors">
                        {{ $category }}
                    </button>
                @endforeach
            </div>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($items as $item)
                <div class="group relative rounded-2xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-500 bg-card text-card-text border border-gray-100 dark:border-gray-800" data-aos="fade-up" data-aos-delay="{{ $loop->iteration * 100 }}">
                    <!-- Image -->
                    <div class="aspect-[4/3] overflow-hidden">
                        @if($item->image)
                            <img src="{{ $item->image }}" alt="{{ $item->title }}" class="w-full h-full object-cover transform group-hover:scale-110 transition duration-700">
                        @else
                            <div class="w-full h-full min-h-[250px] bg-gray-200 dark:bg-gray-700 flex items-center justify-center">
                                <i class="fas fa-image text-4xl text-gray-400"></i>
                            </div>
                        @endif
                    </div>
                    
                    <!-- Overlay Content -->
                    <div class="absolute inset-0 bg-gradient-to-t from-gray-900 via-gray-900/60 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex flex-col justify-end p-8">
                        @if($item->category)
                            <span class="text-primary font-medium text-sm mb-2 transform translate-y-4 group-hover:translate-y-0 transition duration-300">{{ $item->category }}</span>
                        @endif
                        
                        <h4 class="text-2xl font-bold text-white mb-2 transform translate-y-4 group-hover:translate-y-0 transition duration-300 delay-75">{{ $item->title }}</h4>
                        
                        @if($item->description)
                            <p class="text-gray-300 line-clamp-2 text-sm transform translate-y-4 group-hover:translate-y-0 transition duration-300 delay-100 mb-4">{{ $item->description }}</p>
                        @endif
                        
                        @if($item->url)
                            <a href="{{ $item->url }}" target="_blank" class="inline-flex items-center text-white bg-primary hover:bg-primary-dark w-fit px-4 py-2 rounded-lg text-sm font-medium transition-colors transform translate-y-4 group-hover:translate-y-0 delay-150">
                                Lihat Detail <i class="fas fa-external-link-alt ml-2 text-xs"></i>
                            </a>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
        
    </div>
</section>
