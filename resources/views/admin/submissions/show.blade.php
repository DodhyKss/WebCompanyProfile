@extends('layouts.admin')

@section('title', 'View Submission')

@section('content')

<div class="mb-6">
    <a href="{{ route('admin.submissions.index') }}" class="text-blue-600 hover:text-blue-800 flex items-center font-medium">
        <i class="fas fa-arrow-left mr-2"></i> Back to Submissions
    </a>
</div>

<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden max-w-4xl">
    <div class="px-8 py-6 border-b border-gray-100 flex justify-between items-start bg-gray-50">
        <div>
            <h3 class="font-bold text-2xl text-gray-900 mb-2">{{ $submission->subject ?? 'No Subject' }}</h3>
            <p class="text-sm text-gray-500">
                Received on {{ $submission->created_at->format('l, F j, Y \a\t h:i A') }} 
                ({{ $submission->created_at->diffForHumans() }})
            </p>
        </div>
        <form action="{{ route('admin.submissions.destroy', $submission) }}" method="POST" onsubmit="return confirm('Delete this message?');">
            @csrf @method('DELETE')
            <button type="submit" class="text-red-600 hover:bg-red-50 p-2 rounded transition-colors text-sm font-medium">
                <i class="fas fa-trash-alt mr-1"></i> Delete
            </button>
        </form>
    </div>
    
    <div class="px-8 py-6 border-b border-gray-100">
        <div class="flex items-center">
            <div class="w-12 h-12 rounded-full bg-blue-100 text-blue-700 flex items-center justify-center text-xl font-bold mr-4">
                {{ substr($submission->name, 0, 1) }}
            </div>
            <div>
                <h4 class="font-bold text-gray-900 text-lg">{{ $submission->name }}</h4>
                <div class="flex items-center text-gray-600 text-sm mt-1">
                    <a href="mailto:{{ $submission->email }}" class="text-blue-600 hover:underline mr-4 flex items-center">
                        <i class="fas fa-envelope mr-1 text-gray-400"></i> {{ $submission->email }}
                    </a>
                    @if($submission->phone)
                        <a href="tel:{{ $submission->phone }}" class="text-blue-600 hover:underline flex items-center">
                            <i class="fas fa-phone-alt mr-1 text-gray-400"></i> {{ $submission->phone }}
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </div>
    
    <div class="p-8">
        <div class="prose max-w-none text-gray-700 whitespace-pre-wrap font-sans text-base leading-relaxed p-6 bg-gray-50 rounded-xl border border-gray-100">{{ $submission->message }}</div>
    </div>
    
    <div class="px-8 py-5 bg-gray-50 border-t border-gray-100 text-right">
        <a href="mailto:{{ $submission->email }}" class="inline-block bg-blue-600 hover:bg-blue-700 text-white font-bold py-2.5 px-6 rounded-lg transition-colors">
            <i class="fas fa-reply mr-2"></i> Reply via Email
        </a>
    </div>
</div>

@endsection
