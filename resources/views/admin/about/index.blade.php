@extends('layouts.admin')

@section('title', 'About Section')

@section('content')

<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="px-6 py-4 border-b border-gray-100 bg-gray-50/50">
        <h3 class="font-bold text-gray-800">Edit About Section</h3>
    </div>
    
    <div class="p-6">
        <form action="{{ route('admin.about.update') }}" method="POST" enctype="multipart/form-data">
            @csrf
            
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                <!-- Text Content -->
                <div class="space-y-5">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Subtitle / Badge Text</label>
                        <input type="text" name="subtitle" value="{{ $about->subtitle ?? '' }}" class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-600" placeholder="e.g. About Us, Who We Are">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Main Title *</label>
                        <input type="text" name="title" value="{{ $about->title ?? '' }}" required class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-600">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Description *</label>
                        <textarea name="description" rows="8" required class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-600">{{ $about->description ?? '' }}</textarea>
                    </div>
                </div>
                
                <!-- Image and Stats -->
                <div class="space-y-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Featured Image</label>
                        @if(isset($about) && $about->image)
                            <div class="mb-3 rounded-lg overflow-hidden border border-gray-200">
                                <img src="{{ $about->image }}" alt="About" class="w-full h-48 object-cover">
                            </div>
                        @endif
                        <input type="file" name="image" accept="image/*" class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                    </div>
                    
                    <div class="border border-gray-200 rounded-lg p-4 bg-gray-50/50">
                        <div class="flex justify-between items-center mb-4">
                            <h4 class="font-bold text-gray-700">Company Stats</h4>
                            <button type="button" onclick="addStatRow()" class="text-sm bg-blue-100 text-blue-700 hover:bg-blue-200 px-3 py-1 rounded-md transition-colors">
                                <i class="fas fa-plus mr-1"></i> Add Stat
                            </button>
                        </div>
                        
                        <div id="stats_container" class="space-y-3">
                            @if(isset($about) && is_array($about->stats) && count($about->stats) > 0)
                                @foreach($about->stats as $index => $stat)
                                    <div class="flex items-center space-x-2 stat-row">
                                        <input type="text" name="stats[{{ $index }}][value]" value="{{ $stat['value'] ?? '' }}" placeholder="Value (e.g. 500+)" class="w-1/3 px-3 py-2 text-sm rounded border border-gray-300" required>
                                        <input type="text" name="stats[{{ $index }}][label]" value="{{ $stat['label'] ?? '' }}" placeholder="Label (e.g. Happy Clients)" class="w-2/3 px-3 py-2 text-sm rounded border border-gray-300" required>
                                        <button type="button" onclick="this.parentElement.remove()" class="text-red-500 hover:text-red-700 p-2"><i class="fas fa-times"></i></button>
                                    </div>
                                @endforeach
                            @else
                                <!-- Default empty row -->
                                <div class="flex items-center space-x-2 stat-row">
                                    <input type="text" name="stats[0][value]" placeholder="Value (e.g. 500+)" class="w-1/3 px-3 py-2 text-sm rounded border border-gray-300" required>
                                    <input type="text" name="stats[0][label]" placeholder="Label (e.g. Happy Clients)" class="w-2/3 px-3 py-2 text-sm rounded border border-gray-300" required>
                                    <button type="button" onclick="this.parentElement.remove()" class="text-red-500 hover:text-red-700 p-2"><i class="fas fa-times"></i></button>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="mt-8 pt-6 border-t border-gray-100 flex justify-end">
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-8 rounded-lg shadow transition-colors flex items-center">
                    <i class="fas fa-save mr-2"></i> Save About Section
                </button>
            </div>
        </form>
    </div>
</div>

@endsection

@section('scripts')
<script>
    let statIndex = {{ isset($about) && is_array($about->stats) ? count($about->stats) : 1 }};
    
    function addStatRow() {
        const container = document.getElementById('stats_container');
        const row = document.createElement('div');
        row.className = 'flex items-center space-x-2 stat-row';
        row.innerHTML = `
            <input type="text" name="stats[${statIndex}][value]" placeholder="Value (e.g. 500+)" class="w-1/3 px-3 py-2 text-sm rounded border border-gray-300" required>
            <input type="text" name="stats[${statIndex}][label]" placeholder="Label (e.g. Happy Clients)" class="w-2/3 px-3 py-2 text-sm rounded border border-gray-300" required>
            <button type="button" onclick="this.parentElement.remove()" class="text-red-500 hover:text-red-700 p-2"><i class="fas fa-times"></i></button>
        `;
        container.appendChild(row);
        statIndex++;
    }
</script>
@endsection
