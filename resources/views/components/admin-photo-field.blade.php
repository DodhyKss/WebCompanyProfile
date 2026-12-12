@props(['member' => null])
@php $photoFieldId = 'team-photo-'.($member?->id ?? 'new'); @endphp
<div data-photo-field>
    <label for="{{ $photoFieldId }}" class="block text-sm font-medium text-gray-700 mb-2">{{ $member ? 'Ganti foto' : 'Foto' }}</label>
    <input id="{{ $photoFieldId }}" type="file" name="photo" accept="image/jpeg,image/png,image/webp" data-photo-input aria-describedby="{{ $photoFieldId }}-help" class="w-full text-sm text-gray-600 file:mr-3 file:py-2 file:px-3 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
    <p id="{{ $photoFieldId }}-help" class="mt-2 text-xs text-gray-500">JPG, PNG, atau WebP. Maksimal 5 MB. Gunakan foto wajah dengan posisi di tengah.</p>
    <img src="{{ $member?->photo ?: asset('images/team/avatar.svg') }}" data-photo-preview data-photo-original="{{ $member?->photo ?: asset('images/team/avatar.svg') }}" alt="Pratinjau foto yang dipilih" width="320" height="240" class="mt-3 w-full max-w-xs aspect-[4/3] object-cover rounded-md border border-gray-200" hidden>
    @if($member?->photo)
        <label class="mt-3 flex items-center gap-2 text-sm text-gray-600">
            <input type="checkbox" name="remove_photo" value="1" data-photo-remove @checked((string) old('_editing_member') === (string) $member->id && old('remove_photo'))>
            Hapus foto dan gunakan avatar bawaan
        </label>
    @endif
</div>
