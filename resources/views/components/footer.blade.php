<footer class="pt-20 pb-10" style="background-color: var(--color-footer); color: var(--color-footer-text);">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-12 mb-16">
            
            <!-- Company Info Column -->
            <div class="col-span-1 lg:col-span-1">
                <a href="{{ route('home') }}" class="flex items-center gap-3 mb-6">
                    @if(isset($settings['logo']))
                        <img class="h-10 w-auto brightness-0 invert" src="{{ $settings['logo'] }}" alt="{{ $settings['company_name'] ?? 'Logo' }}">
                    @endif
                    <span class="font-bold text-2xl tracking-tight">
                        {{ $settings['company_name'] ?? 'Company' }}
                    </span>
                </a>
                
                <p class="opacity-80 mb-6 line-clamp-4">
                    {{ $settings['footer_description'] ?? 'We are dedicated to providing the best services for our clients and building long-lasting relationships.' }}
                </p>
                
                <!-- Social Links -->
                @if(isset($socialLinks) && $socialLinks->count() > 0)
                    <div class="flex items-center gap-4">
                        @foreach($socialLinks as $link)
                            <a href="{{ $link->url }}" target="_blank" class="w-10 h-10 rounded-full bg-black/20 flex items-center justify-center opacity-80 hover:bg-primary hover:text-white transition-all duration-300 transform hover:-translate-y-1">
                                <i class="{{ $link->icon }}"></i>
                            </a>
                        @endforeach
                    </div>
                @endif
            </div>
            
            <!-- Dynamic Footer Sections -->
            @if(isset($footerSections))
                @foreach($footerSections as $section)
                    <div>
                        <h4 class="text-lg font-bold mb-6 relative inline-block">
                            {{ $section->title }}
                            <span class="absolute bottom-0 left-0 w-1/2 h-0.5 bg-primary -mb-2"></span>
                        </h4>
                        
                        @if($section->type === 'links' && is_array($section->content))
                            <ul class="space-y-3">
                                @foreach($section->content as $link)
                                    @if(isset($link['label']) && isset($link['url']))
                                        <li>
                                            <a href="{{ $link['url'] }}" class="opacity-80 hover:text-primary transition-colors flex items-center group">
                                                <i class="fas fa-chevron-right text-xs mr-2 opacity-0 group-hover:opacity-100 transform -translate-x-2 group-hover:translate-x-0 transition-all"></i>
                                                {{ $link['label'] }}
                                            </a>
                                        </li>
                                    @endif
                                @endforeach
                            </ul>
                        @elseif($section->type === 'text')
                            <div class="opacity-80 prose prose-sm text-inherit max-w-none">
                                {!! nl2br(e($section->content['text'] ?? '')) !!}
                            </div>
                        @elseif($section->type === 'contact')
                            <ul class="space-y-4 opacity-80">
                                @if(isset($contactInfo['address']))
                                    <li class="flex items-start">
                                        <i class="fas fa-map-marker-alt mt-1.5 mr-3 text-primary w-4 text-center"></i>
                                        <span>{{ $contactInfo['address'] }}</span>
                                    </li>
                                @endif
                                @if(isset($contactInfo['phone']))
                                    <li class="flex items-center">
                                        <i class="fas fa-phone-alt mr-3 text-primary w-4 text-center"></i>
                                        <a href="tel:{{ $contactInfo['phone'] }}" class="hover:text-primary transition-colors">{{ $contactInfo['phone'] }}</a>
                                    </li>
                                @endif
                                @if(isset($contactInfo['email']))
                                    <li class="flex items-center">
                                        <i class="fas fa-envelope mr-3 text-primary w-4 text-center"></i>
                                        <a href="mailto:{{ $contactInfo['email'] }}" class="hover:text-primary transition-colors">{{ $contactInfo['email'] }}</a>
                                    </li>
                                @endif
                            </ul>
                        @endif
                    </div>
                @endforeach
            @endif
            
        </div>
        
        <!-- Copyright Banner -->
        <div class="border-t border-black/10 pt-8 flex flex-col md:flex-row items-center justify-between text-sm opacity-60">
            <p>&copy; {{ date('Y') }} {{ $settings['company_name'] ?? 'Company Name' }}. All rights reserved.</p>
            <div class="mt-4 md:mt-0 space-x-4">
                <a href="#" class="hover:text-primary transition-colors">Privacy Policy</a>
                <a href="#" class="hover:text-primary transition-colors">Terms of Service</a>
                @if(!auth()->check() || !auth()->user()->is_admin)
                    <a href="{{ route('login') }}" class="hover:text-primary transition-colors">Admin Login</a>
                @endif
            </div>
        </div>
        
    </div>
</footer>
