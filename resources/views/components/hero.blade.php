@if($slides && $slides->count() > 0)
<section id="home" class="relative h-screen flex items-center justify-center overflow-hidden bg-gray-900">
    
    <!-- Slides Container -->
    <div id="hero-slider" class="absolute inset-0 z-0">
        @foreach($slides as $index => $slide)
            <div class="hero-slide absolute inset-0 transition-opacity duration-1000 ease-in-out {{ $index === 0 ? 'opacity-100 z-10' : 'opacity-0 z-0' }}" data-index="{{ $index }}">
                @if($slide->background_image)
                    <img src="{{ $slide->background_image }}" alt="Hero Background" class="w-full h-full object-cover">
                @else
                    <div class="w-full h-full bg-gray-900"></div>
                @endif
                <div class="absolute inset-0 bg-black" style="opacity: {{ ($slide->overlay_opacity ?? 50) / 100 }}"></div>
                
                <!-- Content for this slide -->
                <div class="absolute inset-0 flex items-center justify-center">
                    <div class="text-center px-4 sm:px-6 lg:px-8 max-w-5xl mx-auto mt-16 slide-content transform transition-all duration-1000 translate-y-8 opacity-0">
                        @if($slide->title)
                            <h1 class="text-4xl sm:text-5xl md:text-6xl lg:text-7xl font-extrabold text-white tracking-tight mb-6 drop-shadow-lg">
                                {{ $slide->title }}
                            </h1>
                        @endif
                        
                        @if($slide->subtitle)
                            <p class="mt-4 text-xl sm:text-2xl text-gray-200 mb-10 max-w-3xl mx-auto drop-shadow-md">
                                {{ $slide->subtitle }}
                            </p>
                        @endif
                        
                        @if($slide->button_text && $slide->button_url)
                            <div class="mt-8 flex justify-center">
                                <a href="{{ $slide->button_url }}" class="inline-flex items-center justify-center px-8 py-4 text-base font-bold rounded-full text-white bg-primary hover:bg-primary-dark transition-all duration-300 shadow-xl hover:shadow-2xl">
                                    {{ $slide->button_text }}
                                    <i class="fas fa-arrow-right ml-3"></i>
                                </a>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <!-- Scroll indicator -->
    <div class="absolute bottom-10 left-1/2 transform -translate-x-1/2 z-20 animate-bounce">
        <a href="#about" class="text-white opacity-70 hover:opacity-100 transition-opacity">
            <i class="fas fa-chevron-down text-3xl drop-shadow-md"></i>
        </a>
    </div>
</section>

@if($slides->count() > 1)
<script>
    let currentSlide = 0;
    const slides = document.querySelectorAll('.hero-slide');
    const totalSlides = slides.length;
    let slideInterval;

    function initSlider() {
        // Show first slide content
        setTimeout(() => animateContent(0), 100);
        startInterval();
    }

    function animateContent(index) {
        // Reset all contents
        document.querySelectorAll('.slide-content').forEach(content => {
            content.classList.remove('translate-y-0', 'opacity-100');
            content.classList.add('translate-y-8', 'opacity-0');
        });
        
        // Animate active content
        const activeContent = slides[index].querySelector('.slide-content');
        if(activeContent) {
            setTimeout(() => {
                activeContent.classList.remove('translate-y-8', 'opacity-0');
                activeContent.classList.add('translate-y-0', 'opacity-100');
            }, 50);
        }
    }

    function goToSlide(index) {
        if(index === currentSlide) return;
        
        // Hide current
        slides[currentSlide].classList.remove('opacity-100', 'z-10');
        slides[currentSlide].classList.add('opacity-0', 'z-0');
        
        // Update current index
        currentSlide = index;
        if(currentSlide >= totalSlides) currentSlide = 0;
        if(currentSlide < 0) currentSlide = totalSlides - 1;
        
        // Show new
        slides[currentSlide].classList.remove('opacity-0', 'z-0');
        slides[currentSlide].classList.add('opacity-100', 'z-10');
        
        animateContent(currentSlide);
        
        // Reset interval
        resetInterval();
    }

    function nextSlide() {
        goToSlide(currentSlide + 1);
    }

    function prevSlide() {
        goToSlide(currentSlide - 1);
    }

    function startInterval() {
        slideInterval = setInterval(nextSlide, 5000); // 5 seconds per slide
    }

    function resetInterval() {
        clearInterval(slideInterval);
        startInterval();
    }

    // Initialize when DOM is ready
    document.addEventListener('DOMContentLoaded', initSlider);
</script>
@else
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const activeContent = document.querySelector('.slide-content');
        if(activeContent) {
            setTimeout(() => {
                activeContent.classList.remove('translate-y-8', 'opacity-0');
                activeContent.classList.add('translate-y-0', 'opacity-100');
            }, 100);
        }
    });
</script>
@endif
@endif
