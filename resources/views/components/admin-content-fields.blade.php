@props(['fields', 'record' => null, 'kind'])
@php
    $editingKey = $kind.':'.($record?->id ?? 'new');
    $isEditing = old('_editing_record') === $editingKey;
@endphp
<input type="hidden" name="_editing_record" value="{{ $editingKey }}">
<div class="grid grid-cols-1 gap-4 md:grid-cols-2">
    @foreach($fields as $name => $field)
        @php
            $type = $field['type'] ?? 'text';
            $value = $record?->{$name} ?? $field['default'] ?? '';
            if ($name === 'icon' && $record) $value = $record->profileIcon();
            if ($isEditing) $value = old($name, $value);
            $id = $kind.'-'.($record?->id ?? 'new').'-'.$name;
        @endphp
        <div @class(['md:col-span-2' => in_array($type, ['textarea', 'file', 'checkbox'])])>
            @if($type === 'checkbox')
                <input type="hidden" name="{{ $name }}" value="0">
                <label for="{{ $id }}" class="flex items-center gap-2 text-sm">
                    <input id="{{ $id }}" type="checkbox" name="{{ $name }}" value="1" @checked($value)>
                    {{ $field['label'] }}
                </label>
            @else
                <label for="{{ $id }}" class="mb-1 block text-sm font-medium">{{ $field['label'] }}{{ ($field['required'] ?? false) ? ' *' : '' }}</label>
                @if($type === 'textarea')
                    <textarea id="{{ $id }}" name="{{ $name }}" rows="3" @required($field['required'] ?? false) class="w-full rounded-lg border border-gray-300 px-3 py-2">{{ $value }}</textarea>
                @elseif($type === 'select')
                    <select id="{{ $id }}" name="{{ $name }}" class="w-full rounded-lg border border-gray-300 px-3 py-2" @required($field['required'] ?? false)>
                        @if($value !== '' && !array_key_exists($value, $field['options']))<option value="{{ $value }}" selected>{{ $value }}</option>@endif
                        @foreach($field['options'] as $option => $label)<option value="{{ $option }}" @selected($value === $option)>{{ $label }}</option>@endforeach
                    </select>
                @elseif($type === 'file')
                    @if($value)
                        <img src="{{ $value }}" alt="Gambar produk saat ini" class="mb-3 h-32 rounded-lg object-contain">
                        <label class="mb-3 flex items-center gap-2 text-sm"><input type="checkbox" name="remove_image" value="1">Hapus gambar</label>
                    @endif
                    <input id="{{ $id }}" type="file" name="{{ $name }}" accept="image/jpeg,image/png,image/webp" class="w-full text-sm">
                @else
                    <input id="{{ $id }}" type="{{ $type }}" name="{{ $name }}" value="{{ $value }}" @required($field['required'] ?? false) @if($type === 'number') min="0" max="9999" @else maxlength="255" @endif class="w-full rounded-lg border border-gray-300 px-3 py-2">
                @endif
            @endif
            @if(isset($field['help']))<p class="mt-1 text-xs text-gray-500">{{ $field['help'] }}</p>@endif
            @if($isEditing) @error($name)<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror @endif
        </div>
    @endforeach
</div>
