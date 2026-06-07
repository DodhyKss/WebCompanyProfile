@extends('layouts.admin')

@section('title', 'Testimonials')

@section('content')

<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden mb-8">
    <div class="px-6 py-4 border-b border-gray-100 bg-gray-50/50 flex justify-between items-center">
        <h3 class="font-bold text-gray-800">Add Testimonial</h3>
    </div>
    <div class="p-6">
        <form action="{{ route('admin.testimonials.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Name *</label>
                    <input type="text" name="name" required class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-600">
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Position / Role</label>
                    <input type="text" name="position" class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-600">
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Company</label>
                    <input type="text" name="company" class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-600">
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Rating (1-5)</label>
                    <select name="rating" class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-600">
                        <option value="5">5 Stars - Excellent</option>
                        <option value="4">4 Stars - Good</option>
                        <option value="3">3 Stars - Average</option>
                        <option value="2">2 Stars - Poor</option>
                        <option value="1">1 Star - Terrible</option>
                    </select>
                </div>
                
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Review Content *</label>
                    <textarea name="content" rows="3" required class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-600"></textarea>
                </div>
                
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Avatar / Photo</label>
                    <input type="file" name="avatar" accept="image/*" class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                </div>
            </div>
            
            <div class="flex items-center justify-between pt-4 mt-4 border-t border-gray-100">
                <label class="flex items-center">
                    <input type="checkbox" name="is_active" value="1" checked class="rounded text-blue-600 focus:ring-blue-600 w-4 h-4 border-gray-300 mr-2">
                    <span class="text-sm text-gray-700">Active</span>
                </label>
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded-lg transition-colors">
                    Add Testimonial
                </button>
            </div>
        </form>
    </div>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
    @foreach($testimonials as $testimonial)
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 relative">
            <div class="absolute top-4 right-4 flex space-x-1 z-10">
                <form action="{{ route('admin.testimonials.destroy', $testimonial) }}" method="POST" onsubmit="return confirm('Delete this testimonial?');" class="inline">
                    @csrf @method('DELETE')
                    <button type="submit" class="bg-red-50 text-red-500 hover:bg-red-100 p-1.5 rounded shadow-sm text-xs transition-colors">
                        <i class="fas fa-trash-alt"></i>
                    </button>
                </form>
            </div>
            
            <div class="flex text-yellow-400 text-xs mb-3">
                @for($i=0; $i<($testimonial->rating ?? 5); $i++) <i class="fas fa-star"></i> @endfor
            </div>
            
            <p class="text-sm text-gray-600 italic mb-4">"{{ Str::limit($testimonial->content, 100) }}"</p>
            
            <div class="flex items-center pt-4 border-t border-gray-50">
                @if($testimonial->avatar)
                    <img src="{{ $testimonial->avatar }}" alt="" class="w-10 h-10 rounded-full object-cover mr-3">
                @else
                    <div class="w-10 h-10 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center font-bold mr-3">
                        {{ substr($testimonial->name, 0, 1) }}
                    </div>
                @endif
                <div>
                    <h5 class="font-bold text-sm text-gray-900">{{ $testimonial->name }}</h5>
                    <p class="text-xs text-gray-500">{{ $testimonial->position }} @if($testimonial->company) at {{ $testimonial->company }} @endif</p>
                </div>
            </div>
        </div>
    @endforeach
</div>

@endsection
