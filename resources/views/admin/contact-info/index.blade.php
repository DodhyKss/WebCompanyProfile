@extends('layouts.admin')

@section('title', 'Contact Information')

@section('content')

<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden mb-8">
    <div class="px-6 py-4 border-b border-gray-100 bg-gray-50/50">
        <h3 class="font-bold text-gray-800">Public Contact Info</h3>
        <p class="text-xs text-gray-500 mt-1">This information will be displayed on the contact page and footer.</p>
    </div>
    
    <div class="p-6">
        <form action="{{ route('admin.contact-info.update') }}" method="POST">
            @csrf
            
            @php $info = $contactInfo->pluck('value', 'key'); @endphp
            
            <div class="space-y-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Official Address</label>
                    <textarea name="info[address]" rows="2" class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-600" placeholder="123 Business Avenue, City, Country">{{ $info['address'] ?? '' }}</textarea>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Primary Email</label>
                        <input type="email" name="info[email]" value="{{ $info['email'] ?? '' }}" class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-600" placeholder="hello@company.com">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Phone Number</label>
                        <input type="text" name="info[phone]" value="{{ $info['phone'] ?? '' }}" class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-600" placeholder="+1 (555) 123-4567">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">WhatsApp Number</label>
                        <input type="text" name="info[whatsapp]" value="{{ $info['whatsapp'] ?? '' }}" class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-600" placeholder="1234567890 (Numbers only for API)">
                    </div>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Google Maps Embed Code</label>
                    <textarea name="info[google_maps_embed]" rows="4" class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-600 font-mono text-sm" placeholder='<iframe src="..."></iframe>'>{{ $info['google_maps_embed'] ?? '' }}</textarea>
                    <p class="text-xs text-gray-500 mt-1">Go to Google Maps -> Share -> Embed a map -> Copy HTML. Make sure to set width="100%" and height="100%" in the iframe code.</p>
                </div>
            </div>
            
            <div class="mt-8 pt-6 border-t border-gray-100 flex justify-end">
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-8 rounded-lg shadow transition-colors flex items-center">
                    <i class="fas fa-save mr-2"></i> Save Contact Info
                </button>
            </div>
        </form>
    </div>
</div>

@endsection
