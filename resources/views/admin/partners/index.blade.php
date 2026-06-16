@extends('layouts.admin')

@section('title', 'Partners (Mitra)')

@section('content')

<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden mb-8">
    <div class="px-6 py-4 border-b border-gray-100 bg-gray-50/50 flex justify-between items-center">
        <h3 class="font-bold text-gray-800">Add New Partner Logo</h3>
    </div>
    <div class="p-6">
        <form action="{{ route('admin.partners.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Partner Name *</label>
                    <input type="text" name="name" required class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-600">
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Partner URL</label>
                    <input type="text" name="url" placeholder="https://" class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-600">
                </div>
                
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Logo Image *</label>
                    <input type="file" name="logo" required accept="image/*" class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                    <p class="text-xs text-gray-500 mt-1">For best results, use PNGs with transparent backgrounds.</p>
                </div>
            </div>
            
            <div class="flex items-center justify-between pt-4 mt-4 border-t border-gray-100">
                <label class="flex items-center">
                    <input type="checkbox" name="is_active" value="1" checked class="rounded text-blue-600 focus:ring-blue-600 w-4 h-4 border-gray-300 mr-2">
                    <span class="text-sm text-gray-700">Active</span>
                </label>
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded-lg transition-colors">
                    Add Partner
                </button>
            </div>
        </form>
    </div>
</div>

<div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-6">
    @foreach($partners as $item)
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 relative group flex flex-col items-center justify-center h-32">
            
            @if($item->logo)
                <img src="{{ $item->logo }}" alt="{{ $item->name }}" class="max-h-16 max-w-full object-contain">
            @else
                <div class="text-gray-400 font-bold">{{ $item->name }}</div>
            @endif
            
            <div class="absolute inset-0 bg-white/90 opacity-0 group-hover:opacity-100 transition-opacity flex flex-col items-center justify-center rounded-xl space-y-2">
                <div class="text-xs font-bold text-gray-800 mb-1">{{ $item->name }}</div>
                <div class="flex space-x-2">
                    <button onclick="openEditModal({{ json_encode($item) }})" class="text-blue-500 hover:text-blue-700 p-1 bg-white rounded-full shadow">
                        <i class="fas fa-edit w-5 h-5 flex items-center justify-center"></i>
                    </button>
                    <form action="{{ route('admin.partners.destroy', $item) }}" method="POST" onsubmit="return confirm('Delete this partner?');" class="inline">
                        @csrf @method('DELETE')
                        <button type="submit" class="text-red-500 hover:text-red-700 p-1 bg-white rounded-full shadow">
                            <i class="fas fa-trash-alt w-5 h-5 flex items-center justify-center"></i>
                        </button>
                    </form>
                </div>
            </div>
            
            @if(!$item->is_active)
                <div class="absolute top-2 right-2 w-3 h-3 bg-red-500 rounded-full border-2 border-white shadow-sm" title="Inactive"></div>
            @endif
        </div>
    @endforeach
</div>

<!-- Edit Modal -->
<div id="editModal" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
    <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
        <div class="fixed inset-0 transition-opacity" style="background-color: rgba(0, 0, 0, 0.5);" aria-hidden="true" onclick="closeEditModal()"></div>
        <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
        <div class="relative z-10 inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-xl sm:w-full">
            <form id="editForm" method="POST" enctype="multipart/form-data">
                @csrf @method('PUT')
                <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                    <h3 class="text-lg leading-6 font-medium text-gray-900 mb-4">Edit Partner</h3>
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Partner Name *</label>
                            <input type="text" name="name" id="edit_name" required class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-600">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Partner URL</label>
                            <input type="text" name="url" id="edit_url" class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-600">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">New Logo</label>
                            <input type="file" name="logo" accept="image/*" class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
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
        document.getElementById('editForm').action = `/admin/partners/${item.id}`;
        document.getElementById('edit_name').value = item.name;
        document.getElementById('edit_url').value = item.url || '';
        document.getElementById('edit_is_active').checked = item.is_active;
        document.getElementById('editModal').classList.remove('hidden');
    }

    function closeEditModal() {
        document.getElementById('editModal').classList.add('hidden');
    }
</script>
@endsection
