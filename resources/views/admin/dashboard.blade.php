@extends('layouts.admin')

@section('title', 'Dashboard Overview')

@section('content')

    <!-- Stats Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-6 mb-8">
        
        <!-- Stat Card 1 -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 flex items-center hover:shadow-md transition-shadow">
            <div class="w-14 h-14 rounded-full bg-blue-50 text-blue-600 flex items-center justify-center text-2xl mr-4 shrink-0">
                <i class="fas fa-newspaper"></i>
            </div>
            <div>
                <p class="text-sm font-medium text-gray-500 mb-1">Total Articles</p>
                <h4 class="text-3xl font-bold text-gray-900">{{ $stats['articles'] }}</h4>
            </div>
        </div>
        
        <!-- Stat Card 2 -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 flex items-center hover:shadow-md transition-shadow">
            <div class="w-14 h-14 rounded-full bg-emerald-50 text-emerald-600 flex items-center justify-center text-2xl mr-4 shrink-0">
                <i class="fas fa-briefcase"></i>
            </div>
            <div>
                <p class="text-sm font-medium text-gray-500 mb-1">Portfolio Items</p>
                <h4 class="text-3xl font-bold text-gray-900">{{ $stats['portfolio'] }}</h4>
            </div>
        </div>
        
        <!-- Stat Card 3 -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 flex items-center hover:shadow-md transition-shadow">
            <div class="w-14 h-14 rounded-full bg-purple-50 text-purple-600 flex items-center justify-center text-2xl mr-4 shrink-0">
                <i class="fas fa-users"></i>
            </div>
            <div>
                <p class="text-sm font-medium text-gray-500 mb-1">Team Members</p>
                <h4 class="text-3xl font-bold text-gray-900">{{ $stats['team'] }}</h4>
            </div>
        </div>
        
        <!-- Stat Card 4 -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 flex items-center hover:shadow-md transition-shadow relative overflow-hidden">
            <div class="w-14 h-14 rounded-full bg-amber-50 text-amber-600 flex items-center justify-center text-2xl mr-4 shrink-0 relative z-10">
                <i class="fas fa-envelope"></i>
            </div>
            <div class="relative z-10">
                <p class="text-sm font-medium text-gray-500 mb-1">Unread Messages</p>
                <h4 class="text-3xl font-bold text-gray-900">{{ $stats['unread_messages'] }}</h4>
            </div>
            @if($stats['unread_messages'] > 0)
                <div class="absolute top-0 right-0 w-32 h-32 bg-amber-100 rounded-full -mr-16 -mt-16 opacity-50 z-0"></div>
            @endif
        </div>
        
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        
        <!-- Recent Submissions -->
        <div class="lg:col-span-2 bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="px-6 py-5 border-b border-gray-100 flex justify-between items-center bg-gray-50/50">
                <h3 class="font-bold text-gray-800">Recent Messages</h3>
                <a href="{{ route('admin.submissions.index') }}" class="text-sm text-blue-600 hover:text-blue-800 font-medium">View All</a>
            </div>
            
            <div class="divide-y divide-gray-100">
                @forelse($recentSubmissions as $msg)
                    <a href="{{ route('admin.submissions.show', $msg) }}" class="block p-6 hover:bg-gray-50 transition-colors {{ !$msg->is_read ? 'bg-blue-50/30' : '' }}">
                        <div class="flex items-start">
                            <div class="flex-shrink-0 w-10 h-10 rounded-full flex items-center justify-center font-bold text-sm mr-4 {{ !$msg->is_read ? 'bg-blue-600 text-white' : 'bg-gray-200 text-gray-600' }}">
                                {{ substr($msg->name, 0, 1) }}
                            </div>
                            <div class="flex-1 min-w-0">
                                <div class="flex items-center justify-between mb-1">
                                    <h4 class="text-sm font-bold text-gray-900 truncate {{ !$msg->is_read ? 'text-gray-900' : 'text-gray-600' }}">{{ $msg->name }}</h4>
                                    <span class="text-xs text-gray-500 whitespace-nowrap ml-2">{{ $msg->created_at->diffForHumans() }}</span>
                                </div>
                                <p class="text-xs text-gray-500 mb-2 font-medium">{{ $msg->email }}</p>
                                <p class="text-sm text-gray-600 line-clamp-1 {{ !$msg->is_read ? 'font-medium' : '' }}">{{ $msg->subject ?? Str::limit($msg->message, 50) }}</p>
                            </div>
                            @if(!$msg->is_read)
                                <div class="ml-4 flex-shrink-0">
                                    <span class="inline-flex h-3 w-3 rounded-full bg-blue-600"></span>
                                </div>
                            @endif
                        </div>
                    </a>
                @empty
                    <div class="p-8 text-center text-gray-500">
                        <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4 text-2xl text-gray-400">
                            <i class="far fa-envelope-open"></i>
                        </div>
                        <p>No messages received yet.</p>
                    </div>
                @endforelse
            </div>
        </div>
        
        <!-- Quick Actions -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden h-fit">
            <div class="px-6 py-5 border-b border-gray-100 bg-gray-50/50">
                <h3 class="font-bold text-gray-800">Quick Actions</h3>
            </div>
            <div class="p-4 grid grid-cols-2 gap-4">
                <a href="{{ route('admin.articles.create') }}" class="flex flex-col items-center justify-center p-4 rounded-lg bg-gray-50 hover:bg-blue-50 hover:text-blue-600 transition-colors border border-gray-100 text-gray-700 text-center group">
                    <i class="fas fa-edit text-2xl mb-2 text-gray-400 group-hover:text-blue-500 transition-colors"></i>
                    <span class="text-sm font-medium">Write Article</span>
                </a>
                
                <a href="{{ route('admin.hero.index') }}" class="flex flex-col items-center justify-center p-4 rounded-lg bg-gray-50 hover:bg-blue-50 hover:text-blue-600 transition-colors border border-gray-100 text-gray-700 text-center group">
                    <i class="fas fa-image text-2xl mb-2 text-gray-400 group-hover:text-blue-500 transition-colors"></i>
                    <span class="text-sm font-medium">Update Hero</span>
                </a>
                
                <a href="{{ route('admin.settings.index') }}" class="flex flex-col items-center justify-center p-4 rounded-lg bg-gray-50 hover:bg-blue-50 hover:text-blue-600 transition-colors border border-gray-100 text-gray-700 text-center group">
                    <i class="fas fa-palette text-2xl mb-2 text-gray-400 group-hover:text-blue-500 transition-colors"></i>
                    <span class="text-sm font-medium">Change Theme</span>
                </a>
                
                <a href="{{ route('admin.navbar.index') }}" class="flex flex-col items-center justify-center p-4 rounded-lg bg-gray-50 hover:bg-blue-50 hover:text-blue-600 transition-colors border border-gray-100 text-gray-700 text-center group">
                    <i class="fas fa-list text-2xl mb-2 text-gray-400 group-hover:text-blue-500 transition-colors"></i>
                    <span class="text-sm font-medium">Edit Menu</span>
                </a>
            </div>
        </div>
        
    </div>

@endsection
