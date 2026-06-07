@extends('layouts.admin')

@section('title', 'Team Members')

@section('content')

<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden mb-8">
    <div class="px-6 py-4 border-b border-gray-100 bg-gray-50/50 flex justify-between items-center">
        <h3 class="font-bold text-gray-800">Add Team Member</h3>
    </div>
    <div class="p-6">
        <form action="{{ route('admin.team.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Basic Info -->
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Name *</label>
                        <input type="text" name="name" required class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-600">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Position / Role *</label>
                        <input type="text" name="position" required placeholder="e.g. CEO, Lead Developer" class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-600">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Short Bio</label>
                        <textarea name="bio" rows="2" class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-600"></textarea>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Photo</label>
                        <input type="file" name="photo" accept="image/*" class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                    </div>
                </div>
                
                <!-- Social Links -->
                <div>
                    <h4 class="text-sm font-bold text-gray-700 mb-3 border-b pb-2">Social Media Links</h4>
                    <div class="space-y-3">
                        <div class="flex items-center">
                            <span class="w-10 text-center text-gray-400"><i class="fab fa-linkedin"></i></span>
                            <input type="text" name="social_links[linkedin]" placeholder="LinkedIn URL" class="w-full px-3 py-1.5 text-sm rounded border border-gray-300 focus:ring-1 focus:ring-blue-600">
                        </div>
                        <div class="flex items-center">
                            <span class="w-10 text-center text-gray-400"><i class="fab fa-twitter"></i></span>
                            <input type="text" name="social_links[twitter]" placeholder="Twitter / X URL" class="w-full px-3 py-1.5 text-sm rounded border border-gray-300 focus:ring-1 focus:ring-blue-600">
                        </div>
                        <div class="flex items-center">
                            <span class="w-10 text-center text-gray-400"><i class="fab fa-instagram"></i></span>
                            <input type="text" name="social_links[instagram]" placeholder="Instagram URL" class="w-full px-3 py-1.5 text-sm rounded border border-gray-300 focus:ring-1 focus:ring-blue-600">
                        </div>
                        <div class="flex items-center">
                            <span class="w-10 text-center text-gray-400"><i class="fab fa-facebook"></i></span>
                            <input type="text" name="social_links[facebook]" placeholder="Facebook URL" class="w-full px-3 py-1.5 text-sm rounded border border-gray-300 focus:ring-1 focus:ring-blue-600">
                        </div>
                        <div class="flex items-center">
                            <span class="w-10 text-center text-gray-400"><i class="fas fa-envelope"></i></span>
                            <input type="text" name="social_links[email]" placeholder="Email (mailto:...)" class="w-full px-3 py-1.5 text-sm rounded border border-gray-300 focus:ring-1 focus:ring-blue-600">
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="flex items-center justify-between pt-4 mt-4 border-t border-gray-100">
                <label class="flex items-center">
                    <input type="checkbox" name="is_active" value="1" checked class="rounded text-blue-600 focus:ring-blue-600 w-4 h-4 border-gray-300 mr-2">
                    <span class="text-sm text-gray-700">Active</span>
                </label>
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded-lg transition-colors">
                    Add Team Member
                </button>
            </div>
        </form>
    </div>
</div>

<!-- List is similar to portfolio, omitted here for brevity, let's keep it simple -->
<div class="grid grid-cols-1 md:grid-cols-4 gap-6">
    @foreach($members as $member)
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden relative text-center">
            
            <div class="absolute top-2 right-2 flex space-x-1 z-10">
                <form action="{{ route('admin.team.destroy', $member) }}" method="POST" onsubmit="return confirm('Delete this team member?');" class="inline">
                    @csrf @method('DELETE')
                    <button type="submit" class="bg-red-500 text-white p-1.5 rounded hover:bg-red-600 shadow-sm text-xs">
                        <i class="fas fa-trash-alt"></i>
                    </button>
                </form>
            </div>
            
            <div class="h-40 relative bg-gray-100 flex items-center justify-center overflow-hidden">
                @if($member->photo)
                    <img src="{{ $member->photo }}" alt="{{ $member->name }}" class="w-full h-full object-cover">
                @else
                    <i class="fas fa-user text-4xl text-gray-300"></i>
                @endif
            </div>
            
            <div class="p-4">
                <h4 class="font-bold text-gray-900">{{ $member->name }}</h4>
                <p class="text-xs font-semibold text-blue-600 mb-2">{{ $member->position }}</p>
                
                @if(!$member->is_active)
                    <span class="px-2 py-0.5 bg-red-100 text-red-700 text-[10px] font-bold rounded uppercase">Inactive</span>
                @endif
            </div>
        </div>
    @endforeach
</div>

@endsection
