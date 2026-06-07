<nav class="fixed w-full z-50 transition-all duration-300" id="navbar">
    <div class="shadow-sm" style="background-color: var(--color-navbar);">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-20">
                <div class="flex items-center">
                    <a href="{{ route('home') }}" class="flex-shrink-0 flex items-center gap-3">
                        @if(isset($settings['site_logo']) && $settings['site_logo'])
                            <img src="{{ $settings['site_logo'] }}" alt="{{ $settings['company_name'] ?? 'Logo' }}" class="h-10 w-auto object-contain">
                        @else
                            <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-primary to-secondary flex items-center justify-center text-white font-bold text-xl shadow-lg">
                                {{ substr($settings['company_name'] ?? 'C', 0, 1) }}
                            </div>
                            <span class="font-bold text-xl tracking-tight transition-colors" style="color: var(--color-navbar-text);">
                                {{ $settings['company_name'] ?? 'Company' }}
                            </span>
                        @endif
                    </a>
                </div>
                
                <div class="hidden md:flex items-center space-x-8">
                    @foreach($navbarItems as $item)
                        @if($item->children->count() > 0)
                            <div class="relative group">
                                <button class="flex items-center font-medium transition-colors hover:text-primary dark:hover:text-primary" style="color: var(--color-navbar-text);">
                                    {{ $item->label }}
                                    <i class="fas fa-chevron-down ml-1 text-xs"></i>
                                </button>
                                <div class="absolute left-0 mt-2 w-48 rounded-md shadow-lg py-1 bg-white dark:bg-gray-800 ring-1 ring-black ring-opacity-5 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 z-50">
                                    @foreach($item->children as $child)
                                        <a href="{{ $child->url }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 dark:text-gray-300 dark:hover:bg-gray-700">
                                            {{ $child->label }}
                                        </a>
                                    @endforeach
                                </div>
                            </div>
                        @else
                            <a href="{{ $item->url }}" class="font-medium transition-colors hover:text-primary dark:hover:text-primary" style="color: var(--color-navbar-text);">
                                {{ $item->label }}
                            </a>
                        @endif
                    @endforeach
                    
                    @if(isset($settings['nav_cta_text']) && isset($settings['nav_cta_url']))
                        <a href="{{ $settings['nav_cta_url'] }}" class="bg-primary hover:bg-primary-dark text-white px-5 py-2.5 rounded-full font-medium transition-colors shadow-md hover:shadow-lg">
                            {{ $settings['nav_cta_text'] }}
                        </a>
                    @endif
                </div>

                <div class="flex items-center md:hidden">
                    <button type="button" id="mobile-menu-btn" class="p-2 transition-colors hover:text-primary" style="color: var(--color-navbar-text);">
                        <i class="fas fa-bars text-2xl"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Mobile menu -->
    <div class="md:hidden hidden bg-white dark:bg-gray-900 shadow-xl absolute w-full" id="mobile-menu">
        <div class="px-4 pt-2 pb-6 space-y-1 sm:px-3">
            @foreach($navbarItems as $item)
                <a href="{{ $item->url }}" class="block px-3 py-3 text-base font-medium text-gray-700 hover:text-primary hover:bg-gray-50 dark:text-gray-300 dark:hover:bg-gray-800 rounded-md">
                    {{ $item->label }}
                </a>
            @endforeach
            
            @if(isset($settings['nav_cta_text']) && isset($settings['nav_cta_url']))
                <div class="mt-4 px-3">
                    <a href="{{ $settings['nav_cta_url'] }}" class="block w-full text-center bg-primary text-white px-5 py-3 rounded-md font-medium">
                        {{ $settings['nav_cta_text'] }}
                    </a>
                </div>
            @endif
        </div>
    </div>
</nav>

<script>
    // Navbar scroll effect
    window.addEventListener('scroll', () => {
        const nav = document.getElementById('navbar');
        if (window.scrollY > 20) {
            nav.classList.add('shadow-md');
        } else {
            nav.classList.remove('shadow-md');
        }
    });

    // Mobile menu toggle
    const btn = document.getElementById('mobile-menu-btn');
    const menu = document.getElementById('mobile-menu');
    const icon = btn.querySelector('i');

    btn.addEventListener('click', () => {
        menu.classList.toggle('hidden');
        if(menu.classList.contains('hidden')) {
            icon.classList.remove('fa-times');
            icon.classList.add('fa-bars');
        } else {
            icon.classList.remove('fa-bars');
            icon.classList.add('fa-times');
        }
    });
</script>
