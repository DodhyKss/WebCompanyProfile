<section id="team" class="py-24 bg-gray-50 dark:bg-gray-800/50 transition-colors duration-300">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <div class="text-center max-w-3xl mx-auto mb-16">
            <h2 class="text-primary font-semibold tracking-wide uppercase text-sm mb-3">Our Team</h2>
            <h3 class="text-3xl md:text-4xl font-bold text-gray-900 dark:text-white">Meet The Experts</h3>
            <p class="mt-4 text-xl text-gray-600 dark:text-gray-300">Behind every great project is a team of dedicated
                professionals.</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
            @foreach($members as $member)
                <div class="bg-card text-card-text rounded-2xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300 border border-gray-100 dark:border-gray-800 group text-center"
                    data-aos="fade-up" data-aos-delay="{{ $loop->iteration * 100 }}">

                    <div class="relative overflow-hidden aspect-square mb-6 rounded-full mx-auto w-32">
                        @if($member->photo)
                            <img src="{{ $member->photo }}" alt="{{ $member->name }}"
                                class="w-full h-full object-cover transform group-hover:scale-105 transition duration-500">
                        @else
                            <div
                                class="w-full h-full min-h-[300px] bg-gray-200 dark:bg-gray-700 flex items-center justify-center">
                                <i class="fas fa-user text-6xl text-gray-400"></i>
                            </div>
                        @endif

                        <!-- Social Links Overlay on Hover -->
                        @if($member->social_links)
                            <div
                                class="absolute inset-0 bg-primary/80 flex items-center justify-center gap-4 opacity-0 group-hover:opacity-100 transition-opacity duration-300 backdrop-blur-sm">
                                @foreach($member->social_links as $platform => $url)
                                    @if($url)
                                        @php
                                            $icon = match (strtolower($platform)) {
                                                'facebook' => 'fab fa-facebook-f',
                                                'twitter', 'x' => 'fab fa-twitter',
                                                'linkedin' => 'fab fa-linkedin-in',
                                                'instagram' => 'fab fa-instagram',
                                                'github' => 'fab fa-github',
                                                default => 'fas fa-link'
                                            };
                                        @endphp
                                        <a href="{{ $url }}" target="_blank"
                                            class="w-10 h-10 rounded-full bg-white text-primary flex items-center justify-center hover:bg-gray-100 transition-colors transform translate-y-4 group-hover:translate-y-0"
                                            style="transition-delay: {{ $loop->index * 50 }}ms;">
                                            <i class="{{ $icon }}"></i>
                                        </a>
                                    @endif
                                @endforeach
                            </div>
                        @endif
                    </div>

                    <div class="p-6">
                        <h4 class="text-xl font-bold text-gray-900 dark:text-white mb-1">{{ $member->name }}</h4>
                        <p class="text-primary font-medium text-sm mb-3">{{ $member->position }}</p>
                        @if($member->bio)
                            <p class="text-gray-600 dark:text-gray-400 text-sm line-clamp-3">{{ $member->bio }}</p>
                        @endif
                    </div>

                </div>
            @endforeach
        </div>

    </div>
</section>