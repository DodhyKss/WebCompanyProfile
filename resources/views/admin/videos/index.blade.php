@extends('layouts.admin')

@section('title', 'Videos')

@section('content')

<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden mb-8">
    <div class="px-6 py-4 border-b border-gray-100 bg-gray-50/50 flex justify-between items-center">
        <h3 class="font-bold text-gray-800">Add New Video</h3>
    </div>
    <div class="p-6">
        <form action="{{ route('admin.videos.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Video Title *</label>
                    <input type="text" name="title" required class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-600">
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">YouTube URL *</label>
                    <input type="url" name="youtube_url" required placeholder="https://youtube.com/watch?v=..." class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-600">
                    <p class="text-xs text-gray-500 mt-1">Full YouTube watch URL.</p>
                </div>
                
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Custom Thumbnail (Optional)</label>
                    <input type="file" name="thumbnail" accept="image/*" class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                    <p class="text-xs text-gray-500 mt-1">If not provided, the default YouTube thumbnail will be used on the frontend if possible, or a placeholder.</p>
                </div>
            </div>
            
            <div class="flex items-center justify-between pt-4 mt-4 border-t border-gray-100">
                <label class="flex items-center">
                    <input type="checkbox" name="is_active" value="1" checked class="rounded text-blue-600 focus:ring-blue-600 w-4 h-4 border-gray-300 mr-2">
                    <span class="text-sm text-gray-700">Active</span>
                </label>
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded-lg transition-colors">
                    Add Video
                </button>
            </div>
        </form>
    </div>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
    @foreach($videos as $item)
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden relative group">
            
            <div class="aspect-video relative overflow-hidden bg-gray-900">
                @if($item->thumbnail)
                    <img src="{{ $item->thumbnail }}" alt="{{ $item->title }}" class="w-full h-full object-cover opacity-80">
                @else
                    @php
                        // Try to extract Youtube ID
                        preg_match('%(?:youtube(?:-nocookie)?\.com/(?:[^/]+/.+/|(?:v|e(?:mbed)?)/|.*[?&]v=)|youtu\.be/)([^"&?/\s]{11})%i', $item->youtube_url, $match);
                        $yt_id = $match[1] ?? null;
                    @endphp
                    @if($yt_id)
                        <img src="https://img.youtube.com/vi/{{ $yt_id }}/maxresdefault.jpg" onerror="this.src='https://img.youtube.com/vi/{{ $yt_id }}/hqdefault.jpg'" class="w-full h-full object-cover opacity-80">
                    @else
                        <div class="w-full h-full flex items-center justify-center text-gray-400 bg-gray-200">
                            <i class="fab fa-youtube text-4xl"></i>
                        </div>
                    @endif
                @endif
                
                <div class="absolute inset-0 flex items-center justify-center pointer-events-none">
                    <div class="w-12 h-12 rounded-full bg-red-600 text-white flex items-center justify-center shadow-lg">
                        <i class="fas fa-play ml-1"></i>
                    </div>
                </div>
            </div>
            
            <div class="p-4">
                <h4 class="font-bold text-gray-900 mb-1 truncate">{{ $item->title }}</h4>
                <a href="{{ $item->youtube_url }}" target="_blank" class="text-xs text-blue-500 hover:underline truncate block mb-3"><i class="fas fa-external-link-alt mr-1"></i> {{ $item->youtube_url }}</a>
                
                <div class="flex justify-between items-center border-t border-gray-100 pt-3">
                    <div>
                        @if(!$item->is_active)
                            <span class="px-2 py-0.5 bg-red-100 text-red-700 text-xs font-bold rounded">Inactive</span>
                        @endif
                    </div>
                    <div class="flex space-x-2">
                        <button onclick="openEditModal({{ json_encode($item) }})" class="text-blue-500 hover:text-blue-700 p-1">
                            <i class="fas fa-edit"></i>
                        </button>
                        <form action="{{ route('admin.videos.destroy', $item) }}" method="POST" onsubmit="return confirm('Delete this video?');" class="inline">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-red-500 hover:text-red-700 p-1">
                                <i class="fas fa-trash-alt"></i>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @endforeach
</div>

<!-- Edit Modal -->
<div id="editModal" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
    <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
        <div class="fixed inset-0 transition-opacity" style="background-color: rgba(0, 0, 0, 0.5);" aria-hidden="true" onclick="closeEditModal()"></div>
        <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
        <div class="relative z-10 inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
            <form id="editForm" method="POST" enctype="multipart/form-data">
                @csrf @method('PUT')
                <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                    <h3 class="text-lg leading-6 font-medium text-gray-900 mb-4">Edit Video</h3>
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Video Title *</label>
                            <input type="text" name="title" id="edit_title" required class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-600">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">YouTube URL *</label>
                            <input type="url" name="youtube_url" id="edit_youtube_url" required class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-600">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Replace Thumbnail (Optional)</label>
                            <input type="file" name="thumbnail" accept="image/*" class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                        </div>
                        <div class="flex items-center">
                            <input type="checkbox" name="is_active" id="edit_is_active" value="1" class="rounded text-blue-600 focus:ring-blue-600 w-4 h-4 border-gray-300 mr-2">
                            <label class="text-sm text-gray-700">Active</label>
                        </div>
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
    function openEditModal(item) {
        document.getElementById('editForm').action = `/admin/videos/${item.id}`;
        document.getElementById('edit_title').value = item.title;
        document.getElementById('edit_youtube_url').value = item.youtube_url;
        document.getElementById('edit_is_active').checked = item.is_active;
        document.getElementById('editModal').classList.remove('hidden');
    }

    function closeEditModal() {
        document.getElementById('editModal').classList.add('hidden');
    }
</script>
@endsection
