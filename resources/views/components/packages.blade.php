@if(isset($packages) && count($packages) > 0)
    <section id="packages" class="py-24 bg-gray-50 dark:bg-gray-900 transition-colors duration-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="text-center max-w-3xl mx-auto mb-16" data-aos="fade-up">
                <span class="text-primary font-bold tracking-wider uppercase text-sm mb-2 block">Solusi & Paket</span>
                <h2 class="text-3xl md:text-5xl font-bold text-gray-900 dark:text-white mb-6">Open Source Gratis, Layanan
                    & SaaS Sesuai Kebutuhan
                </h2>
                <p class="text-lg text-gray-600 dark:text-gray-400">
                    NusaMedika sepenuhnya open source dan gratis. Layanan implementasi, pengadaan server, AI, dan modul SaaS
                    berlangganan tersedia untuk mendampingi rumah sakit di seluruh tahapan.
                </p>
            </div>

            @php
                $categories = ['Open Source', 'Implementasi', 'SaaS', 'AI & Analitik', 'Enterprise'];
                $activeCategory = request('category', $categories[0]);
                if (!$packages->where('category', $activeCategory)->count()) {
                    $firstCat = $packages->pluck('category')->unique()->first();
                    $activeCategory = $firstCat ?? $categories[0];
                }
            @endphp

            <!-- Category Tabs -->
            <div class="flex flex-wrap justify-center gap-2 md:gap-4 mb-12" data-aos="fade-up" data-aos-delay="100">
                @foreach($categories as $category)
                    @php $count = $packages->where('category', $category)->count(); @endphp
                    @if($count > 0)
                        <button onclick="switchPackageTab('{{ Str::slug($category) }}')" id="tab-btn-{{ Str::slug($category) }}"
                            class="package-tab-btn px-6 py-3 rounded-full font-semibold transition-all duration-300 shadow-sm border {{ $activeCategory === $category ? 'bg-primary text-white border-primary' : 'bg-white dark:bg-gray-800 text-gray-600 dark:text-gray-300 border-gray-200 dark:border-gray-700 hover:border-primary hover:text-primary' }}">
                            {{ $category }} <span class="ml-2 text-xs opacity-70">({{ $count }})</span>
                        </button>
                    @endif
                @endforeach
            </div>

            <!-- Package Grids -->
            @foreach($categories as $category)
                @if($packages->where('category', $category)->count() > 0)
                    <div id="tab-content-{{ Str::slug($category) }}"
                        class="package-tab-content grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 {{ $activeCategory === $category ? 'block' : 'hidden' }}">
                        @foreach($packages->where('category', $category) as $package)
                            <div class="bg-card text-card-text rounded-2xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-500 border border-gray-100 dark:border-gray-800 group transform hover:-translate-y-2 flex flex-col h-full"
                                data-aos="fade-up" data-aos-delay="{{ 100 + ($loop->iteration * 50) }}">

                                <!-- Image -->
                                <div class="aspect-[4/3] relative overflow-hidden">
                                    @if($package->image)
                                        <img src="{{ $package->image }}" alt="{{ $package->title }}"
                                            class="w-full h-full object-cover transform group-hover:scale-110 transition duration-700">
                                    @else
                                        <div class="w-full h-full bg-gray-200 dark:bg-gray-700 flex items-center justify-center">
                                            <i class="fas fa-box text-4xl text-gray-400"></i>
                                        </div>
                                    @endif

                                    <div
                                        class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                                    </div>
                                </div>

                                <!-- Content -->
                                <div class="p-6 flex flex-col flex-grow relative">
                                    <!-- Price Badge (Floating) -->
                                    @if($package->price)
                                        <div
                                            class="absolute -top-6 right-6 bg-primary text-white font-bold px-4 py-2 rounded-lg shadow-lg transform group-hover:-translate-y-1 transition-transform">
                                            {{ $package->price }}
                                        </div>
                                    @endif

                                    <h3 class="text-xl font-bold mb-3 mt-2 group-hover:text-primary transition-colors">
                                        {{ $package->title }}</h3>

                                    <p class="text-sm opacity-80 mb-6 flex-grow">
                                        {{ $package->description }}
                                    </p>

                                    <a href="{{ route('home') }}#contact"
                                        class="inline-flex items-center justify-center w-full px-6 py-3 border-2 border-primary text-primary font-semibold rounded-xl hover:bg-primary hover:text-white transition-colors duration-300">
                                        Dapatkan Sekarang
                                        <i class="fas fa-arrow-right ml-2 transform group-hover:translate-x-1 transition-transform"></i>
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            @endforeach

        </div>
    </section>

    <script>
        function switchPackageTab(tabId) {
            // Hide all contents
            document.querySelectorAll('.package-tab-content').forEach(el => {
                el.classList.add('hidden');
                el.classList.remove('block');
            });

            // Show target content
            const targetContent = document.getElementById('tab-content-' + tabId);
            if (targetContent) {
                targetContent.classList.remove('hidden');
                targetContent.classList.add('block');

                // Optional: re-trigger AOS animations for inner elements
                if (typeof AOS !== 'undefined') {
                    setTimeout(() => AOS.refreshHard(), 100);
                }
            }

            // Update buttons styling
            document.querySelectorAll('.package-tab-btn').forEach(btn => {
                btn.classList.remove('bg-primary', 'text-white', 'border-primary');
                btn.classList.add('bg-white', 'dark:bg-gray-800', 'text-gray-600', 'dark:text-gray-300', 'border-gray-200', 'dark:border-gray-700');
            });

            const targetBtn = document.getElementById('tab-btn-' + tabId);
            if (targetBtn) {
                targetBtn.classList.remove('bg-white', 'dark:bg-gray-800', 'text-gray-600', 'dark:text-gray-300', 'border-gray-200', 'dark:border-gray-700');
                targetBtn.classList.add('bg-primary', 'text-white', 'border-primary');
            }
        }
    </script>
@endif