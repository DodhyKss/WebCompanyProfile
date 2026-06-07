<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - {{ $settings['company_name'] ?? 'Company Profile' }}</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700&display=swap" rel="stylesheet" />
    
    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Tailwind / Vite -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <style>
        body { font-family: 'Instrument Sans', sans-serif; }
    </style>
</head>
<body class="bg-gray-100 text-gray-800">

    <div class="flex h-screen overflow-hidden">
        
        <!-- Sidebar -->
        <aside class="w-64 bg-gray-900 text-white flex flex-col h-full shrink-0 transition-all duration-300 overflow-y-auto hidden md:flex">
            <div class="p-6 border-b border-gray-800 flex items-center justify-center">
                <span class="text-xl font-bold tracking-wider">ADMIN PANEL</span>
            </div>
            
            <nav class="flex-1 px-4 py-6 space-y-1">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center px-4 py-3 rounded-lg hover:bg-gray-800 {{ request()->routeIs('admin.dashboard') ? 'bg-blue-600 hover:bg-blue-700' : '' }}">
                    <i class="fas fa-tachometer-alt w-6"></i>
                    <span>Dashboard</span>
                </a>
                
                <div class="pt-4 pb-2">
                    <p class="px-4 text-xs font-semibold text-gray-400 uppercase tracking-wider">Content</p>
                </div>
                
                <a href="{{ route('admin.packages.index') }}" class="flex items-center px-4 py-2.5 rounded-lg hover:bg-gray-800 {{ request()->routeIs('admin.packages.*') ? 'bg-gray-800 text-blue-400' : '' }}">
                    <i class="fas fa-box w-6"></i> <span>Packages</span>
                </a>
                
                <a href="{{ route('admin.hero.index') }}" class="flex items-center px-4 py-2.5 rounded-lg hover:bg-gray-800 {{ request()->routeIs('admin.hero.*') ? 'bg-gray-800 text-blue-400' : '' }}">
                    <i class="fas fa-images w-6"></i> <span>Hero Slider</span>
                </a>
                <a href="{{ route('admin.about.index') }}" class="flex items-center px-4 py-2.5 rounded-lg hover:bg-gray-800 {{ request()->routeIs('admin.about.*') ? 'bg-gray-800 text-blue-400' : '' }}">
                    <i class="fas fa-info-circle w-6"></i> <span>About Section</span>
                </a>
                <a href="{{ route('admin.services.index') }}" class="flex items-center px-4 py-2.5 rounded-lg hover:bg-gray-800 {{ request()->routeIs('admin.services.*') ? 'bg-gray-800 text-blue-400' : '' }}">
                    <i class="fas fa-cog w-6"></i> <span>Services</span>
                </a>
                <a href="{{ route('admin.portfolio.index') }}" class="flex items-center px-4 py-2.5 rounded-lg hover:bg-gray-800 {{ request()->routeIs('admin.portfolio.*') ? 'bg-gray-800 text-blue-400' : '' }}">
                    <i class="fas fa-briefcase w-6"></i> <span>Portfolio</span>
                </a>
                <a href="{{ route('admin.team.index') }}" class="flex items-center px-4 py-2.5 rounded-lg hover:bg-gray-800 {{ request()->routeIs('admin.team.*') ? 'bg-gray-800 text-blue-400' : '' }}">
                    <i class="fas fa-users w-6"></i> <span>Team</span>
                </a>
                <a href="{{ route('admin.gallery.index') }}" class="flex items-center px-4 py-2.5 rounded-lg hover:bg-gray-800 {{ request()->routeIs('admin.gallery.*') ? 'bg-gray-800 text-blue-400' : '' }}">
                    <i class="fas fa-image w-6"></i> <span>Gallery</span>
                </a>
                <a href="{{ route('admin.videos.index') }}" class="flex items-center px-4 py-2.5 rounded-lg hover:bg-gray-800 {{ request()->routeIs('admin.videos.*') ? 'bg-gray-800 text-blue-400' : '' }}">
                    <i class="fab fa-youtube w-6"></i> <span>Videos</span>
                </a>
                <a href="{{ route('admin.testimonials.index') }}" class="flex items-center px-4 py-2.5 rounded-lg hover:bg-gray-800 {{ request()->routeIs('admin.testimonials.*') ? 'bg-gray-800 text-blue-400' : '' }}">
                    <i class="fas fa-comment-dots w-6"></i> <span>Testimonials</span>
                </a>
                <a href="{{ route('admin.articles.index') }}" class="flex items-center px-4 py-2.5 rounded-lg hover:bg-gray-800 {{ request()->routeIs('admin.articles.*') ? 'bg-gray-800 text-blue-400' : '' }}">
                    <i class="fas fa-newspaper w-6"></i> <span>Articles</span>
                </a>
                <a href="{{ route('admin.partners.index') }}" class="flex items-center px-4 py-2.5 rounded-lg hover:bg-gray-800 {{ request()->routeIs('admin.partners.*') ? 'bg-gray-800 text-blue-400' : '' }}">
                    <i class="fas fa-handshake w-6"></i> <span>Partners (Mitra)</span>
                </a>
                
                <div class="pt-4 pb-2">
                    <p class="px-4 text-xs font-semibold text-gray-400 uppercase tracking-wider">Site Structure</p>
                </div>
                
                <a href="{{ route('admin.navbar.index') }}" class="flex items-center px-4 py-2.5 rounded-lg hover:bg-gray-800 {{ request()->routeIs('admin.navbar.*') ? 'bg-gray-800 text-blue-400' : '' }}">
                    <i class="fas fa-bars w-6"></i> <span>Navigation</span>
                </a>
                <a href="{{ route('admin.footer.index') }}" class="flex items-center px-4 py-2.5 rounded-lg hover:bg-gray-800 {{ request()->routeIs('admin.footer.*') ? 'bg-gray-800 text-blue-400' : '' }}">
                    <i class="fas fa-shoe-prints w-6"></i> <span>Footer</span>
                </a>
                <a href="{{ route('admin.contact-info.index') }}" class="flex items-center px-4 py-2.5 rounded-lg hover:bg-gray-800 {{ request()->routeIs('admin.contact-info.*') ? 'bg-gray-800 text-blue-400' : '' }}">
                    <i class="fas fa-address-book w-6"></i> <span>Contact Info</span>
                </a>
                <a href="{{ route('admin.social-links.index') }}" class="flex items-center px-4 py-2.5 rounded-lg hover:bg-gray-800 {{ request()->routeIs('admin.social-links.*') ? 'bg-gray-800 text-blue-400' : '' }}">
                    <i class="fas fa-share-alt w-6"></i> <span>Social Links</span>
                </a>
                
                <div class="pt-4 pb-2">
                    <p class="px-4 text-xs font-semibold text-gray-400 uppercase tracking-wider">System</p>
                </div>
                
                <a href="{{ route('admin.submissions.index') }}" class="flex items-center px-4 py-2.5 rounded-lg hover:bg-gray-800 {{ request()->routeIs('admin.submissions.*') ? 'bg-gray-800 text-blue-400' : '' }}">
                    <i class="fas fa-envelope w-6"></i> <span>Submissions</span>
                </a>
                <a href="{{ route('admin.settings.index') }}" class="flex items-center px-4 py-2.5 rounded-lg hover:bg-gray-800 {{ request()->routeIs('admin.settings.*') ? 'bg-gray-800 text-blue-400' : '' }}">
                    <i class="fas fa-cogs w-6"></i> <span>Settings</span>
                </a>
            </nav>
            
            <div class="p-4 border-t border-gray-800">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="w-full flex items-center px-4 py-2.5 text-red-400 rounded-lg hover:bg-gray-800 transition-colors">
                        <i class="fas fa-sign-out-alt w-6"></i> <span>Logout</span>
                    </button>
                </form>
            </div>
        </aside>

        <!-- Main Content -->
        <div class="flex-1 flex flex-col h-screen overflow-hidden">
            <!-- Topbar -->
            <header class="bg-white shadow-sm border-b border-gray-200 z-10 flex-shrink-0">
                <div class="flex items-center justify-between px-6 py-4">
                    <div class="flex items-center">
                        <button class="md:hidden text-gray-500 hover:text-gray-700 focus:outline-none">
                            <i class="fas fa-bars text-xl"></i>
                        </button>
                        <h1 class="text-xl font-semibold text-gray-800 ml-4 md:ml-0">
                            @yield('title', 'Dashboard')
                        </h1>
                    </div>
                    <div class="flex items-center space-x-4">
                        <a href="{{ route('home') }}" target="_blank" class="text-sm text-blue-600 hover:text-blue-800 flex items-center bg-blue-50 px-3 py-1.5 rounded-full transition-colors">
                            <i class="fas fa-external-link-alt mr-2"></i> View Site
                        </a>
                        <div class="flex items-center space-x-2">
                            <div class="w-8 h-8 rounded-full bg-gray-200 flex items-center justify-center text-gray-600 font-bold">
                                {{ substr(auth()->user()->name, 0, 1) }}
                            </div>
                            <span class="text-sm font-medium hidden sm:block">{{ auth()->user()->name }}</span>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Main Scrollable Area -->
            <main class="flex-1 overflow-x-hidden overflow-y-auto bg-gray-50 p-6">
                @if(session('success'))
                    <div class="mb-6 p-4 bg-green-100 border-l-4 border-green-500 text-green-700 shadow-sm rounded-r-lg">
                        <div class="flex items-center">
                            <i class="fas fa-check-circle mr-3"></i>
                            <p>{{ session('success') }}</p>
                        </div>
                    </div>
                @endif

                @if($errors->any())
                    <div class="mb-6 p-4 bg-red-100 border-l-4 border-red-500 text-red-700 shadow-sm rounded-r-lg">
                        <div class="flex items-center mb-2">
                            <i class="fas fa-exclamation-circle mr-3"></i>
                            <p class="font-bold">Please fix the following errors:</p>
                        </div>
                        <ul class="list-disc list-inside ml-6">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    @yield('scripts')
</body>
</html>
