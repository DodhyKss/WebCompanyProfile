@extends('layouts.admin')

@section('title', 'Social Media Links')

@section('content')

<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden mb-8">
    <div class="px-6 py-4 border-b border-gray-100 bg-gray-50/50 flex justify-between items-center">
        <h3 class="font-bold text-gray-800">Add Social Link</h3>
    </div>
    <div class="p-6">
        <form action="{{ route('admin.social-links.store') }}" method="POST" class="grid grid-cols-1 md:grid-cols-4 gap-4 items-end">
            @csrf
            
            <div class="md:col-span-1">
                <label class="block text-sm font-medium text-gray-700 mb-1">Platform Name *</label>
                <input type="text" name="platform" required placeholder="e.g. Facebook, Instagram" class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-600">
            </div>
            
            <div class="md:col-span-1">
                <label class="block text-sm font-medium text-gray-700 mb-1">Profile URL *</label>
                <input type="url" name="url" required placeholder="https://..." class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-600">
            </div>
            
            <div class="md:col-span-1">
                <label class="block text-sm font-medium text-gray-700 mb-1">Icon Class</label>
                <div class="flex">
                    <span class="inline-flex items-center px-3 rounded-l-lg border border-r-0 border-gray-300 bg-gray-50">
                        <i id="icon-preview" class="fab fa-facebook"></i>
                    </span>
                    <input type="text" name="icon" id="icon-input" value="fab fa-facebook" class="flex-1 min-w-0 block w-full px-4 py-2 rounded-none rounded-r-lg border border-gray-300 focus:ring-2 focus:ring-blue-600">
                </div>
            </div>
            
            <div class="md:col-span-1 flex items-center space-x-3">
                <div class="flex items-center h-10">
                    <input type="checkbox" name="is_active" value="1" checked class="rounded text-blue-600 focus:ring-blue-600 w-4 h-4 border-gray-300 mr-2">
                    <label class="text-sm text-gray-700">Active</label>
                </div>
                <button type="submit" class="flex-1 bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-lg transition-colors">
                    Add
                </button>
            </div>
        </form>
    </div>
</div>

<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
    <table class="min-w-full divide-y divide-gray-200">
        <thead class="bg-gray-50">
            <tr>
                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Platform</th>
                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">URL</th>
                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
            </tr>
        </thead>
        <tbody class="bg-white divide-y divide-gray-200">
            @foreach($links as $link)
                <tr>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="flex items-center">
                            <div class="flex-shrink-0 h-10 w-10 flex items-center justify-center rounded-full bg-gray-100 text-gray-600 text-xl">
                                <i class="{{ $link->icon }}"></i>
                            </div>
                            <div class="ml-4">
                                <div class="text-sm font-medium text-gray-900">{{ $link->platform }}</div>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4">
                        <a href="{{ $link->url }}" target="_blank" class="text-sm text-blue-600 hover:underline">{{ $link->url }}</a>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        @if($link->is_active)
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">Active</span>
                        @else
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">Inactive</span>
                        @endif
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                        <button onclick="openEditModal({{ json_encode($link) }})" class="text-blue-600 hover:text-blue-900 mr-3">Edit</button>
                        <form action="{{ route('admin.social-links.destroy', $link) }}" method="POST" class="inline" onsubmit="return confirm('Delete this link?');">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-red-600 hover:text-red-900">Delete</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>

<!-- Edit Modal -->
<div id="editModal" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
    <!-- Similar to other edit modals, omitted full markup for brevity, focusing on core functionality -->
    <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
        <div class="fixed inset-0 transition-opacity" style="background-color: rgba(0, 0, 0, 0.5);" aria-hidden="true" onclick="closeEditModal()"></div>
        <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
        <div class="relative z-10 inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full p-6">
            <h3 class="text-lg font-medium text-gray-900 mb-4">Edit Social Link</h3>
            <form id="editForm" method="POST">
                @csrf @method('PUT')
                <div class="space-y-4">
                    <input type="text" name="platform" id="edit_platform" class="w-full px-4 py-2 border rounded" required>
                    <input type="url" name="url" id="edit_url" class="w-full px-4 py-2 border rounded" required>
                    <input type="text" name="icon" id="edit_icon" class="w-full px-4 py-2 border rounded">
                    <label class="flex items-center"><input type="checkbox" name="is_active" id="edit_is_active" value="1" class="mr-2"> Active</label>
                </div>
                <div class="mt-4 flex justify-end space-x-2">
                    <button type="button" onclick="closeEditModal()" class="px-4 py-2 bg-gray-200 rounded">Cancel</button>
                    <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded">Save</button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@section('scripts')
<script>
    document.getElementById('icon-input').addEventListener('input', function() {
        document.getElementById('icon-preview').className = this.value;
    });

    function openEditModal(link) {
        document.getElementById('editForm').action = `/admin/social-links/${link.id}`;
        document.getElementById('edit_platform').value = link.platform;
        document.getElementById('edit_url').value = link.url;
        document.getElementById('edit_icon').value = link.icon;
        document.getElementById('edit_is_active').checked = link.is_active;
        document.getElementById('editModal').classList.remove('hidden');
    }

    function closeEditModal() {
        document.getElementById('editModal').classList.add('hidden');
    }
</script>
@endsection
