@extends('layouts.admin')

@section('title', isset($article) ? 'Edit Article' : 'Write New Article')

@section('content')

<div class="mb-6">
    <a href="{{ route('admin.articles.index') }}" class="text-blue-600 hover:text-blue-800 flex items-center font-medium">
        <i class="fas fa-arrow-left mr-2"></i> Back to Articles
    </a>
</div>

<form action="{{ isset($article) ? route('admin.articles.update', $article) : route('admin.articles.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    @if(isset($article)) @method('PUT') @endif
    
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        
        <!-- Main Content Column -->
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden p-6">
                <div class="mb-6">
                    <label class="block text-sm font-bold text-gray-700 mb-2">Article Title *</label>
                    <input type="text" name="title" value="{{ old('title', $article->title ?? '') }}" required class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-600 text-lg font-medium" placeholder="Enter title here...">
                </div>
                
                <div class="mb-6">
                    <label class="block text-sm font-bold text-gray-700 mb-2">Content *</label>
                    <!-- For simplicity, using a basic textarea, but usually you'd integrate TinyMCE or CKEditor here -->
                    <textarea name="content" id="content" rows="15" required class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-600 font-sans leading-relaxed">{{ old('content', $article->content ?? '') }}</textarea>
                    <p class="text-xs text-gray-500 mt-2">HTML is supported.</p>
                </div>
                
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Excerpt (Optional)</label>
                    <textarea name="excerpt" rows="3" class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-600 text-sm" placeholder="Short summary for the article cards...">{{ old('excerpt', $article->excerpt ?? '') }}</textarea>
                </div>
            </div>
        </div>
        
        <!-- Sidebar Column -->
        <div class="space-y-6">
            
            <!-- Publish Settings -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-100 bg-gray-50">
                    <h3 class="font-bold text-gray-800">Publish Settings</h3>
                </div>
                <div class="p-6 space-y-4">
                    <div class="flex items-center justify-between">
                        <span class="text-sm font-medium text-gray-700">Status</span>
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input type="checkbox" name="is_published" value="1" class="sr-only peer" {{ old('is_published', $article->is_published ?? true) ? 'checked' : '' }}>
                            <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div>
                            <span class="ml-3 text-sm font-medium text-gray-700" id="status-text">Published</span>
                        </label>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Publish Date</label>
                        <input type="datetime-local" name="published_at" value="{{ old('published_at', isset($article) && $article->published_at ? $article->published_at->format('Y-m-d\TH:i') : '') }}" class="w-full px-4 py-2 rounded-lg border border-gray-300 text-sm">
                    </div>
                    
                    <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-4 rounded-lg shadow transition-colors flex justify-center items-center">
                        <i class="fas fa-save mr-2"></i> {{ isset($article) ? 'Update Article' : 'Save & Publish' }}
                    </button>
                </div>
            </div>
            
            <!-- Metadata -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-100 bg-gray-50">
                    <h3 class="font-bold text-gray-800">Metadata</h3>
                </div>
                <div class="p-6 space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Category</label>
                        <input type="text" name="category" value="{{ old('category', $article->category ?? '') }}" class="w-full px-4 py-2 rounded-lg border border-gray-300" placeholder="e.g. News, Tips">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Author</label>
                        <input type="text" name="author" value="{{ old('author', $article->author ?? auth()->user()->name) }}" class="w-full px-4 py-2 rounded-lg border border-gray-300">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Featured Image</label>
                        @if(isset($article) && $article->image)
                            <div class="mb-3 rounded-lg overflow-hidden border border-gray-200 relative group">
                                <img src="{{ $article->image }}" alt="Preview" class="w-full h-32 object-cover">
                            </div>
                        @endif
                        <input type="file" name="image" accept="image/*" class="w-full text-xs text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                    </div>
                </div>
            </div>
            
        </div>
    </div>
</form>

@endsection

@section('scripts')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.js"></script>

<style>
    .note-editor.note-frame {
        border-radius: 0.5rem;
        border-color: #d1d5db;
    }
    .note-editor .note-toolbar {
        background-color: #f9fafb;
        border-bottom: 1px solid #d1d5db;
        border-radius: 0.5rem 0.5rem 0 0;
    }
</style>

<script>
    const checkbox = document.querySelector('input[name="is_published"]');
    const text = document.getElementById('status-text');
    
    function updateStatusText() {
        if(text && checkbox) {
            text.textContent = checkbox.checked ? 'Published' : 'Draft';
        }
    }
    
    if(checkbox) {
        checkbox.addEventListener('change', updateStatusText);
        updateStatusText();
    }

    // Initialize Summernote
    $(document).ready(function() {
        $('#content').summernote({
            placeholder: 'Tulis isi artikel di sini...',
            tabsize: 2,
            height: 400,
            toolbar: [
                ['style', ['style']],
                ['font', ['bold', 'italic', 'underline', 'strikethrough', 'superscript', 'subscript', 'clear']],
                ['fontname', ['fontname']],
                ['fontsize', ['fontsize']],
                ['color', ['color']],
                ['para', ['ul', 'ol', 'paragraph', 'height']], // paragraph includes align
                ['table', ['table']],
                ['insert', ['link', 'picture', 'video', 'hr']],
                ['view', ['fullscreen', 'codeview', 'help']]
            ]
        });
    });
</script>
@endsection
