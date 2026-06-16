@extends('layouts.admin')

@section('title', 'Navigation Menu')

@section('content')

<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden mb-8">
    <div class="px-6 py-4 border-b border-gray-100 bg-gray-50/50 flex justify-between items-center">
        <h3 class="font-bold text-gray-800">Add New Menu Item</h3>
    </div>
    <div class="p-6">
        <form action="{{ route('admin.navbar.store') }}" method="POST" class="grid grid-cols-1 md:grid-cols-4 gap-4 items-end">
            @csrf
            
            <div class="md:col-span-1">
                <label for="label" class="block text-sm font-medium text-gray-700 mb-1">Label *</label>
                <input type="text" name="label" id="label" required placeholder="e.g. Home, About Us" class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-600">
            </div>
            
            <div class="md:col-span-1">
                <label for="url" class="block text-sm font-medium text-gray-700 mb-1">URL *</label>
                <input type="text" name="url" id="url" required placeholder="e.g. /, #about, /page" class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-600">
            </div>
            
            <div class="md:col-span-1">
                <label for="parent_id" class="block text-sm font-medium text-gray-700 mb-1">Parent (For Dropdown)</label>
                <select name="parent_id" id="parent_id" class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-600">
                    <option value="">-- None (Top Level) --</option>
                    @foreach($items as $parent)
                        <option value="{{ $parent->id }}">{{ $parent->label }}</option>
                    @endforeach
                </select>
            </div>
            
            <div class="md:col-span-1 flex items-center space-x-3">
                <div class="flex items-center h-10">
                    <input type="checkbox" name="is_active" id="is_active" value="1" checked class="rounded text-blue-600 focus:ring-blue-600 w-4 h-4 border-gray-300 mr-2">
                    <label for="is_active" class="text-sm text-gray-700">Active</label>
                </div>
                <button type="submit" class="flex-1 bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-lg transition-colors">
                    Add Item
                </button>
            </div>
        </form>
    </div>
</div>

<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="px-6 py-4 border-b border-gray-100 bg-gray-50/50">
        <h3 class="font-bold text-gray-800">Menu Structure</h3>
        <p class="text-xs text-gray-500 mt-1">Drag and drop to reorder. Changes are saved automatically.</p>
    </div>
    
    <div class="p-6">
        @if($items->count() > 0)
            <div id="sortable-menu" class="space-y-3">
                @foreach($items as $item)
                    <div class="border border-gray-200 rounded-lg bg-gray-50" data-id="{{ $item->id }}">
                        <!-- Top Level Item -->
                        <div class="flex items-center justify-between p-4 cursor-move bg-white rounded-lg">
                            <div class="flex items-center">
                                <i class="fas fa-grip-vertical text-gray-400 mr-4"></i>
                                <div>
                                    <span class="font-bold text-gray-800">{{ $item->label }}</span>
                                    <span class="text-gray-500 text-sm ml-2">{{ $item->url }}</span>
                                    @if(!$item->is_active)
                                        <span class="ml-2 px-2 py-0.5 text-xs bg-red-100 text-red-700 rounded-full">Hidden</span>
                                    @endif
                                </div>
                            </div>
                            
                            <div class="flex space-x-2">
                                <button onclick="openEditModal({{ $item->id }}, '{{ addslashes($item->label) }}', '{{ addslashes($item->url) }}', '', {{ $item->is_active ? 'true' : 'false' }})" class="text-blue-500 hover:text-blue-700 p-2">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <form action="{{ route('admin.navbar.destroy', $item) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this menu item?');">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-red-500 hover:text-red-700 p-2">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                        
                        <!-- Child Items -->
                        @if($item->children->count() > 0)
                            <div class="pl-12 pr-4 pb-4 space-y-2 mt-2">
                                @foreach($item->children as $child)
                                    <div class="flex items-center justify-between p-3 border border-gray-200 bg-white rounded-lg">
                                        <div class="flex items-center">
                                            <i class="fas fa-level-up-alt fa-rotate-90 text-gray-300 mr-3"></i>
                                            <div>
                                                <span class="font-semibold text-gray-700">{{ $child->label }}</span>
                                                <span class="text-gray-400 text-sm ml-2">{{ $child->url }}</span>
                                            </div>
                                        </div>
                                        
                                        <div class="flex space-x-2">
                                            <button onclick="openEditModal({{ $child->id }}, '{{ addslashes($child->label) }}', '{{ addslashes($child->url) }}', {{ $item->id }}, {{ $child->is_active ? 'true' : 'false' }})" class="text-blue-500 hover:text-blue-700 p-1">
                                                <i class="fas fa-edit text-sm"></i>
                                            </button>
                                            <form action="{{ route('admin.navbar.destroy', $child) }}" method="POST" class="inline" onsubmit="return confirm('Delete this sub-menu?');">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="text-red-500 hover:text-red-700 p-1">
                                                    <i class="fas fa-trash-alt text-sm"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>
        @else
            <div class="text-center py-8 text-gray-500">
                <i class="fas fa-bars text-4xl mb-3 text-gray-300"></i>
                <p>No menu items created yet.</p>
            </div>
        @endif
    </div>
</div>

<!-- Edit Modal -->
<div id="editModal" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
    <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
        <div class="fixed inset-0 transition-opacity" style="background-color: rgba(0, 0, 0, 0.5);" aria-hidden="true" onclick="closeEditModal()"></div>

        <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

        <div class="relative z-10 inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
            <form id="editForm" method="POST">
                @csrf
                @method('PUT')
                
                <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                    <h3 class="text-lg leading-6 font-medium text-gray-900 mb-4" id="modal-title">Edit Menu Item</h3>
                    
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Label *</label>
                            <input type="text" name="label" id="edit_label" required class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-600">
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">URL *</label>
                            <input type="text" name="url" id="edit_url" required class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-600">
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Parent</label>
                            <select name="parent_id" id="edit_parent_id" class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-600">
                                <option value="">-- None (Top Level) --</option>
                                @foreach($items as $parent)
                                    <option value="{{ $parent->id }}">{{ $parent->label }}</option>
                                @endforeach
                            </select>
                        </div>
                        
                        <div class="flex items-center">
                            <input type="checkbox" name="is_active" id="edit_is_active" value="1" class="rounded text-blue-600 focus:ring-blue-600 w-4 h-4 border-gray-300 mr-2">
                            <label for="edit_is_active" class="text-sm text-gray-700">Active (Visible)</label>
                        </div>
                    </div>
                </div>
                <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                    <button type="submit" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-blue-600 text-base font-medium text-white hover:bg-blue-700 focus:outline-none sm:ml-3 sm:w-auto sm:text-sm">
                        Save Changes
                    </button>
                    <button type="button" onclick="closeEditModal()" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm">
                        Cancel
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@section('scripts')
<!-- Include SortableJS for drag and drop -->
<script src="https://cdn.jsdelivr.net/npm/sortablejs@latest/Sortable.min.js"></script>
<script>
    // Drag and drop reordering
    const sortableList = document.getElementById('sortable-menu');
    if (sortableList) {
        new Sortable(sortableList, {
            animation: 150,
            ghostClass: 'bg-blue-50',
            handle: '.cursor-move',
            onEnd: function (evt) {
                const itemEls = sortableList.querySelectorAll('[data-id]');
                const order = Array.from(itemEls).map(el => el.getAttribute('data-id'));
                
                // Send new order to server
                fetch('{{ route('admin.navbar.reorder') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({ order: order })
                }).then(response => {
                    if(!response.ok) alert('Failed to save order');
                });
            },
        });
    }

    // Modal Logic
    function openEditModal(id, label, url, parentId, isActive) {
        const form = document.getElementById('editForm');
        form.action = `/admin/navbar/${id}`;
        
        document.getElementById('edit_label').value = label;
        document.getElementById('edit_url').value = url;
        
        const parentSelect = document.getElementById('edit_parent_id');
        parentSelect.value = parentId;
        // Disable selecting itself as parent
        Array.from(parentSelect.options).forEach(opt => {
            opt.disabled = opt.value == id;
        });
        
        document.getElementById('edit_is_active').checked = isActive;
        
        document.getElementById('editModal').classList.remove('hidden');
    }

    function closeEditModal() {
        document.getElementById('editModal').classList.add('hidden');
    }
</script>
@endsection
