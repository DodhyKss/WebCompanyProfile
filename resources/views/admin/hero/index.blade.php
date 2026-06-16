@extends('layouts.admin')

@section('title', 'Hero Slides')

@section('content')

<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden mb-8">
    <div class="px-6 py-4 border-b border-gray-100 bg-gray-50/50 flex justify-between items-center">
        <h3 class="font-bold text-gray-800">Add New Slide</h3>
    </div>
    <div class="p-6">
        <form action="{{ route('admin.hero.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Title *</label>
                    <input type="text" name="title" required class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-600">
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Subtitle</label>
                    <input type="text" name="subtitle" class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-600">
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Button Text</label>
                    <input type="text" name="button_text" class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-600">
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Button URL</label>
                    <input type="text" name="button_url" class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-600">
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Background Image</label>
                    <input type="file" name="background_image" accept="image/*" class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                </div>
                
                <div class="flex flex-col justify-end">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Overlay Opacity (%)</label>
                    <div class="flex items-center space-x-4">
                        <input type="range" name="overlay_opacity" min="0" max="100" value="50" class="w-full" oninput="this.nextElementSibling.innerText = this.value + '%'">
                        <span class="text-sm font-bold text-gray-700 min-w-[3rem]">50%</span>
                    </div>
                </div>
            </div>
            
            <div class="flex items-center justify-between pt-4 border-t border-gray-100 mt-4">
                <div class="flex items-center">
                    <input type="checkbox" name="is_active" id="is_active" value="1" checked class="rounded text-blue-600 focus:ring-blue-600 w-4 h-4 border-gray-300 mr-2">
                    <label for="is_active" class="text-sm text-gray-700">Active Slide</label>
                </div>
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded-lg transition-colors">
                    Add Slide
                </button>
            </div>
        </form>
    </div>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    @foreach($slides as $slide)
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden relative group">
            
            <!-- Image Preview with Overlay -->
            <div class="h-48 relative overflow-hidden bg-gray-900">
                @if($slide->background_image)
                    <img src="{{ $slide->background_image }}" alt="Slide" class="w-full h-full object-cover">
                @endif
                <div class="absolute inset-0 bg-black" style="opacity: {{ ($slide->overlay_opacity ?? 50) / 100 }}"></div>
                
                <!-- Content Preview -->
                <div class="absolute inset-0 p-6 flex flex-col justify-center items-center text-center">
                    <h4 class="text-xl font-bold text-white mb-2">{{ $slide->title }}</h4>
                    @if($slide->subtitle)
                        <p class="text-sm text-gray-300 line-clamp-1 mb-3">{{ $slide->subtitle }}</p>
                    @endif
                    @if($slide->button_text)
                        <span class="px-4 py-1.5 bg-blue-600 text-white text-xs font-bold rounded-full">{{ $slide->button_text }}</span>
                    @endif
                </div>
                
                <!-- Status Badge -->
                <div class="absolute top-4 left-4">
                    @if($slide->is_active)
                        <span class="px-2.5 py-1 bg-green-500 text-white text-xs font-bold rounded-full">Active</span>
                    @else
                        <span class="px-2.5 py-1 bg-gray-500 text-white text-xs font-bold rounded-full">Inactive</span>
                    @endif
                </div>
            </div>
            
            <div class="p-4 border-t border-gray-100 flex justify-end space-x-2 bg-gray-50/50">
                <button onclick="openEditModal({{ json_encode($slide) }})" class="px-3 py-1.5 bg-white border border-gray-300 text-gray-700 rounded hover:bg-gray-50 transition-colors text-sm font-medium shadow-sm">
                    <i class="fas fa-edit mr-1"></i> Edit
                </button>
                <form action="{{ route('admin.hero.destroy', $slide) }}" method="POST" onsubmit="return confirm('Delete this slide?');">
                    @csrf @method('DELETE')
                    <button type="submit" class="px-3 py-1.5 bg-red-50 border border-red-200 text-red-600 rounded hover:bg-red-100 transition-colors text-sm font-medium shadow-sm">
                        <i class="fas fa-trash-alt mr-1"></i> Delete
                    </button>
                </form>
            </div>
        </div>
    @endforeach
</div>

<!-- Edit Modal -->
<div id="editModal" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
    <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
        <div class="fixed inset-0 transition-opacity" style="background-color: rgba(0, 0, 0, 0.5);" aria-hidden="true" onclick="closeEditModal()"></div>
        <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
        <div class="relative z-10 inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-2xl sm:w-full">
            <form id="editForm" method="POST" enctype="multipart/form-data">
                @csrf @method('PUT')
                <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                    <h3 class="text-lg leading-6 font-medium text-gray-900 mb-4">Edit Slide</h3>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Title *</label>
                            <input type="text" name="title" id="edit_title" required class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-600">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Subtitle</label>
                            <input type="text" name="subtitle" id="edit_subtitle" class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-600">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Button Text</label>
                            <input type="text" name="button_text" id="edit_button_text" class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-600">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Button URL</label>
                            <input type="text" name="button_url" id="edit_button_url" class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-600">
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-1">New Background Image (Leave empty to keep current)</label>
                            <input type="file" name="background_image" accept="image/*" class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Overlay Opacity (%)</label>
                            <div class="flex items-center space-x-4">
                                <input type="range" name="overlay_opacity" id="edit_overlay_opacity" min="0" max="100" class="w-full" oninput="this.nextElementSibling.innerText = this.value + '%'">
                                <span class="text-sm font-bold text-gray-700 min-w-[3rem]" id="edit_opacity_val">50%</span>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mt-4 pt-4 border-t border-gray-100">
                        <label class="flex items-center">
                            <input type="checkbox" name="is_active" id="edit_is_active" value="1" class="rounded text-blue-600 focus:ring-blue-600 w-4 h-4 border-gray-300 mr-2">
                            <span class="text-sm text-gray-700">Active Slide</span>
                        </label>
                    </div>
                </div>
                <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                    <button type="submit" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-blue-600 text-base font-medium text-white hover:bg-blue-700 sm:ml-3 sm:w-auto sm:text-sm">Save Changes</button>
                    <button type="button" onclick="closeEditModal()" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm">Cancel</button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@section('scripts')
<script>
    function openEditModal(slide) {
        document.getElementById('editForm').action = `/admin/hero/${slide.id}`;
        document.getElementById('edit_title').value = slide.title || '';
        document.getElementById('edit_subtitle').value = slide.subtitle || '';
        document.getElementById('edit_button_text').value = slide.button_text || '';
        document.getElementById('edit_button_url').value = slide.button_url || '';
        
        const opacity = slide.overlay_opacity ?? 50;
        document.getElementById('edit_overlay_opacity').value = opacity;
        document.getElementById('edit_opacity_val').innerText = opacity + '%';
        
        document.getElementById('edit_is_active').checked = slide.is_active;
        
        document.getElementById('editModal').classList.remove('hidden');
    }

    function closeEditModal() {
        document.getElementById('editModal').classList.add('hidden');
    }
</script>
@endsection
