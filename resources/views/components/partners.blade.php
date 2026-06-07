@if(isset($partners) && count($partners) > 0)
<style>
    /* Marquee Animation */
    @keyframes marquee {
        0% { transform: translateX(0); }
        100% { transform: translateX(calc(-250px * {{ count($partners) }})); }
    }
    .animate-marquee {
        animation: marquee 20s linear infinite;
        display: flex;
        width: calc(250px * {{ count($partners) * 2 }});
    }
    .animate-marquee:hover {
        animation-play-state: paused;
    }
    .partner-slide {
        width: 250px;
        flex-shrink: 0;
        display: flex;
        justify-content: center;
        align-items: center;
        padding: 0 2rem;
    }
    .partner-logo {
        max-width: 150px;
        max-height: 80px;
        object-fit: contain;
        filter: grayscale(100%) opacity(60%);
        transition: all 0.3s ease;
    }
    .partner-slide:hover .partner-logo {
        filter: grayscale(0%) opacity(100%);
        transform: scale(1.1);
    }
</style>

<section id="partners" class="py-16 bg-white dark:bg-gray-900 border-t border-b border-gray-100 dark:border-gray-800 overflow-hidden">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mb-8 text-center" data-aos="fade-up">
        <h3 class="text-sm font-bold text-gray-400 uppercase tracking-widest">Our Trusted Partners</h3>
    </div>
    
    <div class="relative w-full flex overflow-x-hidden">
        <!-- We duplicate the partner items to create an infinite loop effect -->
        <div class="animate-marquee">
            @foreach($partners as $partner)
                <div class="partner-slide">
                    @if($partner->url)
                        <a href="{{ $partner->url }}" target="_blank" class="block" title="{{ $partner->name }}">
                    @endif
                    
                    @if($partner->logo)
                        <img src="{{ $partner->logo }}" alt="{{ $partner->name }}" class="partner-logo">
                    @else
                        <span class="text-xl font-bold text-gray-400 grayscale">{{ $partner->name }}</span>
                    @endif
                    
                    @if($partner->url)
                        </a>
                    @endif
                </div>
            @endforeach
            
            <!-- Duplicated Set for infinite scrolling -->
            @foreach($partners as $partner)
                <div class="partner-slide">
                    @if($partner->url)
                        <a href="{{ $partner->url }}" target="_blank" class="block" title="{{ $partner->name }}">
                    @endif
                    
                    @if($partner->logo)
                        <img src="{{ $partner->logo }}" alt="{{ $partner->name }}" class="partner-logo">
                    @else
                        <span class="text-xl font-bold text-gray-400 grayscale">{{ $partner->name }}</span>
                    @endif
                    
                    @if($partner->url)
                        </a>
                    @endif
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif
