@extends('layouts.admin')

@section('title', 'Footer Sections')

@section('content')

<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden mb-8">
    <div class="px-6 py-4 border-b border-gray-100 bg-gray-50/50 flex justify-between items-center">
        <h3 class="font-bold text-gray-800">Add Footer Section</h3>
    </div>
    <div class="p-6">
        <form action="{{ route('admin.footer.store') }}" method="POST" class="space-y-4">
            @csrf
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Section Title *</label>
                    <input type="text" name="title" required class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-600">
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Type *</label>
                    <select name="type" id="sectionType" required class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-600" onchange="toggleContentInputs()">
                        <option value="links">Links List</option>
                        <option value="text">Custom Text</option>
                        <option value="contact">Contact Information (Auto-filled)</option>
                    </select>
                </div>
            </div>
            
            <!-- Dynamic Content Area -->
            <div id="contentArea" class="bg-gray-50 p-4 rounded-lg border border-gray-200">
                
                <!-- Links Type Content -->
                <div id="type-links" class="space-y-2">
                    <p class="text-sm font-medium text-gray-700 mb-2">Manage Links <button type="button" onclick="addLinkRow()" class="text-xs text-blue-600 ml-2">(+ Add Link)</button></p>
                    <div id="links-container">
                        <div class="flex space-x-2 mb-2 link-row">
                            <input type="text" name="content[0][label]" placeholder="Link Label (e.g. About Us)" class="w-1/2 px-3 py-1.5 text-sm rounded border border-gray-300">
                            <input type="text" name="content[0][url]" placeholder="URL" class="w-1/2 px-3 py-1.5 text-sm rounded border border-gray-300">
                        </div>
                    </div>
                </div>
                
                <!-- Text Type Content -->
                <div id="type-text" class="hidden">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Text Content</label>
                    <textarea name="content[text]" rows="4" class="w-full px-4 py-2 rounded-lg border border-gray-300"></textarea>
                </div>
                
                <!-- Contact Type Content -->
                <div id="type-contact" class="hidden">
                    <p class="text-sm text-gray-600 italic">This section will automatically pull data from your Contact Info settings (Address, Phone, Email).</p>
                    <input type="hidden" name="content[auto]" value="true">
                </div>
                
            </div>
            
            <div class="flex items-center justify-between pt-2 border-t border-gray-100">
                <label class="flex items-center">
                    <input type="checkbox" name="is_active" value="1" checked class="rounded text-blue-600 focus:ring-blue-600 w-4 h-4 border-gray-300 mr-2">
                    <span class="text-sm text-gray-700">Active</span>
                </label>
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded-lg transition-colors">
                    Add Section
                </button>
            </div>
        </form>
    </div>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
    @foreach($sections as $section)
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 relative">
            <div class="absolute top-4 right-4 flex space-x-1">
                <form action="{{ route('admin.footer.destroy', $section) }}" method="POST" onsubmit="return confirm('Delete this section?');">
                    @csrf @method('DELETE')
                    <button type="submit" class="text-red-500 hover:text-red-700 p-1">
                        <i class="fas fa-trash-alt"></i>
                    </button>
                </form>
            </div>
            
            <span class="px-2 py-0.5 bg-gray-100 text-gray-600 text-xs font-bold rounded uppercase mb-2 inline-block">{{ $section->type }}</span>
            <h4 class="font-bold text-lg text-gray-900 mb-4 pb-2 border-b">{{ $section->title }}</h4>
            
            <div class="text-sm text-gray-600 h-32 overflow-hidden">
                @if($section->type === 'links' && is_array($section->content))
                    <ul class="list-disc pl-4 space-y-1">
                        @foreach($section->content as $link)
                            @if(isset($link['label'])) <li>{{ $link['label'] }}</li> @endif
                        @endforeach
                    </ul>
                @elseif($section->type === 'text')
                    <p class="line-clamp-4">{{ $section->content['text'] ?? '' }}</p>
                @elseif($section->type === 'contact')
                    <p class="italic">Displays Address, Phone, Email.</p>
                @endif
            </div>
            
            @if(!$section->is_active)
                <div class="mt-4"><span class="px-2 py-1 bg-red-100 text-red-700 text-xs font-bold rounded">Inactive</span></div>
            @endif
        </div>
    @endforeach
</div>

@endsection

@section('scripts')
<script>
    let linkIndex = 1;
    function addLinkRow() {
        const container = document.getElementById('links-container');
        const div = document.createElement('div');
        div.className = 'flex space-x-2 mb-2 link-row';
        div.innerHTML = `
            <input type="text" name="content[${linkIndex}][label]" placeholder="Link Label" class="w-1/2 px-3 py-1.5 text-sm rounded border border-gray-300">
            <input type="text" name="content[${linkIndex}][url]" placeholder="URL" class="w-1/2 px-3 py-1.5 text-sm rounded border border-gray-300">
            <button type="button" onclick="this.parentElement.remove()" class="text-red-500 px-2"><i class="fas fa-times"></i></button>
        `;
        container.appendChild(div);
        linkIndex++;
    }

    function toggleContentInputs() {
        const type = document.getElementById('sectionType').value;
        document.getElementById('type-links').classList.add('hidden');
        document.getElementById('type-text').classList.add('hidden');
        document.getElementById('type-contact').classList.add('hidden');
        
        document.getElementById(`type-${type}`).classList.remove('hidden');
        
        // Disable inputs in hidden sections so they don't overwrite JSON
        document.querySelectorAll('#contentArea input, #contentArea textarea').forEach(el => {
            el.disabled = true;
        });
        document.querySelectorAll(`#type-${type} input, #type-${type} textarea`).forEach(el => {
            el.disabled = false;
        });
    }

    // Initialize
    toggleContentInputs();
</script>
@endsection
