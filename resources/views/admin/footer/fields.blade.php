@php
    $editingKey = 'footer:'.($section?->id ?? 'new');
    $isEditing = old('_editing_record') === $editingKey;
    $type = $isEditing ? old('type', 'links') : ($section?->type ?? 'links');
    $content = $isEditing ? old('content', []) : ($section?->content ?? []);
    $links = array_values(array_filter($content, fn ($link) => is_array($link)));
    $links[] = ['label' => '', 'url' => ''];
@endphp
<input type="hidden" name="_editing_record" value="{{ $editingKey }}">
<x-admin-content-fields kind="footer" :record="$section" :fields="[
    'title' => ['label' => 'Judul kolom', 'required' => true],
    'type' => ['label' => 'Isi kolom', 'type' => 'select', 'default' => 'links', 'options' => ['links' => 'Daftar tautan', 'text' => 'Teks', 'contact' => 'Informasi kontak']],
    'order' => ['label' => 'Urutan tampilan', 'type' => 'number'],
    'is_active' => ['label' => 'Tampilkan di website', 'type' => 'checkbox', 'default' => true],
]" />
<fieldset data-footer-content="links" @disabled($type !== 'links') @if($type !== 'links') hidden @endif class="mt-5">
    <div data-footer-links data-next-index="{{ count($links) }}" class="space-y-3">
        @foreach($links as $index => $link)
            <div class="flex flex-wrap gap-2" data-footer-link>
                <input name="content[{{ $index }}][label]" value="{{ $link['label'] ?? '' }}" aria-label="Nama tautan" placeholder="Nama tautan" class="min-w-0 flex-1 rounded-lg border border-gray-300 px-3 py-2">
                <input name="content[{{ $index }}][url]" value="{{ $link['url'] ?? '' }}" aria-label="Tujuan tautan" placeholder="/#about atau https://" class="min-w-0 flex-1 rounded-lg border border-gray-300 px-3 py-2">
                <button type="button" data-footer-remove class="px-2 text-sm text-red-600">Hapus tautan</button>
            </div>
        @endforeach
    </div>
    <template data-footer-link-template><div class="flex flex-wrap gap-2" data-footer-link><input data-link-name="label" aria-label="Nama tautan" placeholder="Nama tautan" class="min-w-0 flex-1 rounded-lg border border-gray-300 px-3 py-2"><input data-link-name="url" aria-label="Tujuan tautan" placeholder="/#about atau https://" class="min-w-0 flex-1 rounded-lg border border-gray-300 px-3 py-2"><button type="button" data-footer-remove class="px-2 text-sm text-red-600">Hapus tautan</button></div></template>
    <button type="button" data-footer-add class="mt-3 text-sm font-semibold text-blue-700">+ Tambah tautan</button>
</fieldset>
<fieldset data-footer-content="text" @disabled($type !== 'text') @if($type !== 'text') hidden @endif class="mt-5">
    <label class="mb-1 block text-sm font-medium">Teks footer</label>
    <textarea name="content[text]" rows="3" class="w-full rounded-lg border border-gray-300 px-3 py-2">{{ $content['text'] ?? '' }}</textarea>
</fieldset>
<fieldset data-footer-content="contact" @disabled($type !== 'contact') @if($type !== 'contact') hidden @endif class="mt-5 text-sm text-gray-600"><input type="hidden" name="content[auto]" value="1">Email, telepon, dan alamat mengikuti menu Informasi Kontak.</fieldset>
