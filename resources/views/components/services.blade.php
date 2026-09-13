<section id="apps" class="py-24 bg-gray-50 dark:bg-gray-800/50 transition-colors duration-300">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <div class="text-center max-w-3xl mx-auto mb-16">
            <h2 class="text-primary font-semibold tracking-wide uppercase text-sm mb-3">Aplikasi Kesehatan Open Source</h2>
            <h3 class="text-3xl md:text-4xl font-bold text-gray-900 dark:text-white">Yang Kami Kembangkan</h3>
            <p class="mt-4 text-xl text-gray-600 dark:text-gray-300">Aplikasi kesehatan open source dengan dokumentasi lengkap untuk mendukung digitalisasi fasilitas kesehatan Indonesia.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($services as $service)
                <div class="bg-card text-card-text rounded-2xl p-8 shadow-lg hover:shadow-xl transition-all duration-300 border border-gray-100 dark:border-gray-800 transform hover:-translate-y-2 group"
                    data-aos="fade-up" data-aos-delay="{{ $loop->iteration * 100 }}">
                    <div
                        class="w-16 h-16 bg-blue-50 text-primary rounded-2xl flex items-center justify-center text-2xl mb-6 group-hover:scale-110 group-hover:bg-primary group-hover:text-white transition-all duration-300 shadow-sm">
                        <i class="{{ $service->icon }}"></i>
                    </div>

                    <h4
                        class="text-xl font-bold text-gray-900 dark:text-white mb-4 group-hover:text-primary transition-colors">
                        {{ $service->title }}
                    </h4>

                    <p class="text-gray-600 dark:text-gray-400 leading-relaxed">
                        {{ $service->description }}
                    </p>

                    <div
                        class="mt-6 flex items-center text-primary font-medium opacity-0 group-hover:opacity-100 transition-opacity duration-300 transform -translate-x-4 group-hover:translate-x-0">
                        <span>Learn more</span>
                        <i class="fas fa-arrow-right ml-2 text-sm"></i>
                    </div>
                </div>
            @endforeach
        </div>

    </div>
</section>