@extends('layouts.admin')

@section('title', 'Site Settings')

@section('content')

    <form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data">
        @csrf
        
        <div class="bg-white rounded-xl shadow-sm overflow-hidden mb-6">
            <div class="px-6 py-4 border-b border-gray-100 bg-gray-50/50">
                <h3 class="font-bold text-gray-800 flex items-center">
                    <i class="fas fa-building text-blue-500 mr-2"></i> General Information
                </h3>
            </div>
            <div class="p-6">
                <h4 class="text-lg font-semibold text-gray-800 mb-4 border-b border-gray-100 pb-2">General Info</h4>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="company_name" class="block text-sm font-medium text-gray-700 mb-2">Company Name</label>
                        <input type="text" name="company_name" id="company_name" value="{{ $settings['general']->where('key', 'company_name')->first()->value ?? '' }}" class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-600 focus:border-blue-600">
                    </div>
                    <div>
                        <label for="whatsapp_number" class="block text-sm font-medium text-gray-700 mb-2">WhatsApp Number</label>
                        <input type="text" name="whatsapp_number" id="whatsapp_number" placeholder="e.g. 628123456789" value="{{ $settings['general']->where('key', 'whatsapp_number')->first()->value ?? '' }}" class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-600 focus:border-blue-600">
                        <p class="text-xs text-gray-500 mt-1">Include country code without '+' (e.g., 62 for Indonesia).</p>
                    </div>
                    <div>
                        <label for="site_logo" class="block text-sm font-medium text-gray-700 mb-2">Site Logo (Optional)</label>
                        <div class="flex items-center space-x-4">
                            @if($logo = ($settings['general']->where('key', 'site_logo')->first()->value ?? null))
                                <div class="flex flex-col items-center">
                                    <img src="{{ $logo }}" alt="Logo" class="h-10 object-contain bg-gray-100 p-1 rounded">
                                    <label class="mt-1 text-xs text-red-600 cursor-pointer whitespace-nowrap"><input type="checkbox" name="delete_site_logo" value="1" class="mr-1 rounded border-gray-300 text-red-600 focus:ring-red-500"> Delete</label>
                                </div>
                            @endif
                            <input type="file" name="site_logo" id="site_logo" accept="image/*" class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                        </div>
                    </div>
                    <div class="md:col-span-2">
                    <label for="footer_description" class="block text-sm font-medium text-gray-700 mb-2">Footer Description</label>
                    <textarea name="footer_description" id="footer_description" rows="3" class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-600 focus:border-blue-600">{{ $settings['general']->where('key', 'footer_description')->first()->value ?? '' }}</textarea>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Logo</label>
                    @if($logo = $settings['general']->where('key', 'logo')->first()->value ?? null)
                        <div class="mb-3 p-4 bg-gray-100 rounded-lg inline-block">
                            <img src="{{ $logo }}" alt="Logo" class="h-12 object-contain">
                            <label class="mt-2 flex items-center text-sm text-red-600 cursor-pointer"><input type="checkbox" name="delete_logo" value="1" class="mr-1.5 rounded border-gray-300 text-red-600 focus:ring-red-500"> Delete Logo</label>
                        </div>
                    @endif
                    <input type="file" name="logo" accept="image/*" class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Favicon</label>
                    @if($favicon = $settings['general']->where('key', 'favicon')->first()->value ?? null)
                        <div class="mb-3 p-4 bg-gray-100 rounded-lg inline-block">
                            <img src="{{ $favicon }}" alt="Favicon" class="h-8 w-8 object-contain">
                            <label class="mt-2 flex items-center text-sm text-red-600 cursor-pointer"><input type="checkbox" name="delete_favicon" value="1" class="mr-1.5 rounded border-gray-300 text-red-600 focus:ring-red-500"> Delete Favicon</label>
                        </div>
                    @endif
                    <input type="file" name="favicon" accept="image/*" class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                </div>
            </div>
        </div>
        
        <div class="bg-white rounded-xl shadow-sm overflow-hidden mb-6">
            <div class="px-6 py-4 border-b border-gray-100 bg-gray-50/50">
                <h3 class="font-bold text-gray-800 flex items-center">
                    <i class="fas fa-palette text-blue-500 mr-2"></i> Appearance & Colors
                </h3>
            </div>
            <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="primary_color" class="block text-sm font-medium text-gray-700 mb-2">Primary Color</label>
                    <div class="flex items-center space-x-3">
                        <input type="color" name="primary_color" id="primary_color" value="{{ $settings['appearance']->where('key', 'primary_color')->first()->value ?? '#2563eb' }}" class="h-10 w-10 border-0 rounded cursor-pointer">
                        <input type="text" value="{{ $settings['appearance']->where('key', 'primary_color')->first()->value ?? '#2563eb' }}" class="px-4 py-2 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-600 focus:border-blue-600" onchange="document.getElementById('primary_color').value = this.value">
                    </div>
                    <p class="text-xs text-gray-500 mt-2">Main theme color used for buttons, links, and accents.</p>
                </div>
                
                <div>
                    <label for="secondary_color" class="block text-sm font-medium text-gray-700 mb-2">Secondary Color</label>
                    <div class="flex items-center space-x-3">
                        <input type="color" name="secondary_color" id="secondary_color" value="{{ $settings['appearance']->where('key', 'secondary_color')->first()->value ?? '#1e40af' }}" class="h-10 w-10 border-0 rounded cursor-pointer">
                        <input type="text" value="{{ $settings['appearance']->where('key', 'secondary_color')->first()->value ?? '#1e40af' }}" class="px-4 py-2 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-600 focus:border-blue-600" onchange="document.getElementById('secondary_color').value = this.value">
                    </div>
                    <p class="text-xs text-gray-500 mt-2">Used for hover states and gradients.</p>
                </div>
                
                <div>
                    <label for="navbar_color" class="block text-sm font-medium text-gray-700 mb-2">Navbar Background Color</label>
                    <div class="flex items-center space-x-3">
                        <input type="color" name="navbar_color" id="navbar_color" value="{{ $settings['appearance']->where('key', 'navbar_color')->first()->value ?? '#ffffff' }}" class="h-10 w-10 border-0 rounded cursor-pointer">
                        <input type="text" value="{{ $settings['appearance']->where('key', 'navbar_color')->first()->value ?? '#ffffff' }}" class="px-4 py-2 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-600 focus:border-blue-600" onchange="document.getElementById('navbar_color').value = this.value">
                    </div>
                    <p class="text-xs text-gray-500 mt-2">Background color of the top navigation bar.</p>
                </div>

                <div>
                    <label for="navbar_text_color" class="block text-sm font-medium text-gray-700 mb-2">Navbar Text Color</label>
                    <div class="flex items-center space-x-3">
                        <input type="color" name="navbar_text_color" id="navbar_text_color" value="{{ $settings['appearance']->where('key', 'navbar_text_color')->first()->value ?? '#111827' }}" class="h-10 w-10 border-0 rounded cursor-pointer">
                        <input type="text" value="{{ $settings['appearance']->where('key', 'navbar_text_color')->first()->value ?? '#111827' }}" class="px-4 py-2 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-600 focus:border-blue-600" onchange="document.getElementById('navbar_text_color').value = this.value">
                    </div>
                    <p class="text-xs text-gray-500 mt-2">Color of the text and links in the navigation bar.</p>
                </div>
                
                <div>
                    <label for="card_color" class="block text-sm font-medium text-gray-700 mb-2">Card Background Color</label>
                    <div class="flex items-center space-x-3">
                        <input type="color" name="card_color" id="card_color" value="{{ $settings['appearance']->where('key', 'card_color')->first()->value ?? '#ffffff' }}" class="h-10 w-10 border-0 rounded cursor-pointer">
                        <input type="text" value="{{ $settings['appearance']->where('key', 'card_color')->first()->value ?? '#ffffff' }}" class="px-4 py-2 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-600 focus:border-blue-600" onchange="document.getElementById('card_color').value = this.value">
                    </div>
                    <p class="text-xs text-gray-500 mt-2">Background color for cards (Services, Portfolio, Team, etc).</p>
                </div>

                <div>
                    <label for="card_text_color" class="block text-sm font-medium text-gray-700 mb-2">Card Text Color</label>
                    <div class="flex items-center space-x-3">
                        <input type="color" name="card_text_color" id="card_text_color" value="{{ $settings['appearance']->where('key', 'card_text_color')->first()->value ?? '#111827' }}" class="h-10 w-10 border-0 rounded cursor-pointer">
                        <input type="text" value="{{ $settings['appearance']->where('key', 'card_text_color')->first()->value ?? '#111827' }}" class="px-4 py-2 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-600 focus:border-blue-600" onchange="document.getElementById('card_text_color').value = this.value">
                    </div>
                    <p class="text-xs text-gray-500 mt-2">Main text color inside the cards.</p>
                </div>
                
                <div>
                    <label for="footer_color" class="block text-sm font-medium text-gray-700 mb-2">Footer Background Color</label>
                    <div class="flex items-center space-x-3">
                        <input type="color" name="footer_color" id="footer_color" value="{{ $settings['appearance']->where('key', 'footer_color')->first()->value ?? '#111827' }}" class="h-10 w-10 border-0 rounded cursor-pointer">
                        <input type="text" value="{{ $settings['appearance']->where('key', 'footer_color')->first()->value ?? '#111827' }}" class="px-4 py-2 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-600 focus:border-blue-600" onchange="document.getElementById('footer_color').value = this.value">
                    </div>
                    <p class="text-xs text-gray-500 mt-2">Background color of the website footer.</p>
                </div>

                <div>
                    <label for="footer_text_color" class="block text-sm font-medium text-gray-700 mb-2">Footer Text Color</label>
                    <div class="flex items-center space-x-3">
                        <input type="color" name="footer_text_color" id="footer_text_color" value="{{ $settings['appearance']->where('key', 'footer_text_color')->first()->value ?? '#ffffff' }}" class="h-10 w-10 border-0 rounded cursor-pointer">
                        <input type="text" value="{{ $settings['appearance']->where('key', 'footer_text_color')->first()->value ?? '#ffffff' }}" class="px-4 py-2 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-600 focus:border-blue-600" onchange="document.getElementById('footer_text_color').value = this.value">
                    </div>
                    <p class="text-xs text-gray-500 mt-2">Text color of the website footer.</p>
                </div>
                
                <div class="md:col-span-2">
                    <label for="font_family" class="block text-sm font-medium text-gray-700 mb-2">Font Family (Google Fonts)</label>
                    <select name="font_family" id="font_family" class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-600 focus:border-blue-600">
                        @php $currentFont = $settings['appearance']->where('key', 'font_family')->first()->value ?? 'Instrument Sans'; @endphp
                        <option value="Instrument Sans" {{ $currentFont == 'Instrument Sans' ? 'selected' : '' }}>Instrument Sans</option>
                        <option value="Inter" {{ $currentFont == 'Inter' ? 'selected' : '' }}>Inter</option>
                        <option value="Roboto" {{ $currentFont == 'Roboto' ? 'selected' : '' }}>Roboto</option>
                        <option value="Outfit" {{ $currentFont == 'Outfit' ? 'selected' : '' }}>Outfit</option>
                        <option value="Poppins" {{ $currentFont == 'Poppins' ? 'selected' : '' }}>Poppins</option>
                        <option value="Montserrat" {{ $currentFont == 'Montserrat' ? 'selected' : '' }}>Montserrat</option>
                    </select>
                </div>
            </div>
        </div>
        
        <div class="bg-white rounded-xl shadow-sm overflow-hidden mb-6">
            <div class="px-6 py-4 border-b border-gray-100 bg-gray-50/50">
                <h3 class="font-bold text-gray-800 flex items-center">
                    <i class="fas fa-search text-blue-500 mr-2"></i> SEO & Meta
                </h3>
            </div>
            <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="meta_title" class="block text-sm font-medium text-gray-700 mb-2">Meta Title</label>
                    <input type="text" name="meta_title" id="meta_title" value="{{ $settings['seo']->where('key', 'meta_title')->first()->value ?? '' }}" class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-600 focus:border-blue-600">
                </div>
                
                <div>
                    <label for="meta_description" class="block text-sm font-medium text-gray-700 mb-2">Meta Description</label>
                    <textarea name="meta_description" id="meta_description" rows="3" class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-600 focus:border-blue-600">{{ $settings['seo']->where('key', 'meta_description')->first()->value ?? '' }}</textarea>
                </div>
            </div>
        </div>
        
        <div class="bg-white rounded-xl shadow-sm overflow-hidden mb-8">
            <div class="px-6 py-4 border-b border-gray-100 bg-gray-50/50">
                <h3 class="font-bold text-gray-800 flex items-center">
                    <i class="fas fa-bars text-blue-500 mr-2"></i> Navigation Call-to-Action
                </h3>
            </div>
            <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="nav_cta_text" class="block text-sm font-medium text-gray-700 mb-2">Button Text</label>
                    <input type="text" name="nav_cta_text" id="nav_cta_text" value="{{ $settings['appearance']->where('key', 'nav_cta_text')->first()->value ?? 'Get Started' }}" class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-600 focus:border-blue-600">
                </div>
                
                <div>
                    <label for="nav_cta_url" class="block text-sm font-medium text-gray-700 mb-2">Button URL</label>
                    <input type="text" name="nav_cta_url" id="nav_cta_url" value="{{ $settings['appearance']->where('key', 'nav_cta_url')->first()->value ?? '#contact' }}" class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-600 focus:border-blue-600">
                </div>
            </div>
        </div>
        
        <div class="flex justify-end mb-10">
            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-8 rounded-lg shadow-lg hover:shadow-xl transition-all flex items-center">
                <i class="fas fa-save mr-2"></i> Save All Settings
            </button>
        </div>
        
    </form>

    <!-- Hidden inputs for types/groups during save (could be optimized, but works for simple setup) -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.querySelector('form');
            const inputs = form.querySelectorAll('input:not([type="hidden"]), select, textarea');
            
            inputs.forEach(input => {
                if(input.name && input.name !== '_token' && input.type !== 'file') {
                    // Just to ensure they exist in POST
                }
            });
        });
    </script>
@endsection
