<p class="mb-6 text-sm text-gray-600">{{ $description }}</p>
<section class="mb-6 rounded-xl border border-gray-200 bg-white p-6">
    <h2 class="mb-5 text-lg font-semibold">Tambah {{ $label }}</h2>
    <form action="{{ route('admin.'.$kind.'.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <x-admin-content-fields :fields="$fields" :kind="$kind" />
        <button type="submit" class="mt-5 rounded-lg bg-blue-600 px-5 py-2 text-sm font-semibold text-white hover:bg-blue-700">Tambah {{ $label }}</button>
    </form>
</section>
<div class="grid grid-cols-1 gap-5 lg:grid-cols-2">
    @forelse($records as $record)
        <article class="self-start rounded-xl border border-gray-200 bg-white p-6">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <h2 class="text-lg font-semibold">{{ $record->title ?? $record->name }}</h2>
                    @if($record->position)<p class="mt-1 text-sm text-gray-500">{{ $record->position }}</p>@endif
                    <p class="mt-1 text-xs text-gray-500">Urutan {{ $record->order }} · {{ $record->is_active ? 'Tampil di website' : 'Disembunyikan' }}</p>
                </div>
                <form action="{{ route('admin.'.$kind.'.destroy', $record) }}" method="POST" onsubmit="return confirm('Hapus entri ini?');">
                    @csrf @method('DELETE')
                    <button type="submit" class="rounded px-3 py-2 text-sm text-red-600 hover:bg-red-50">Hapus</button>
                </form>
            </div>
            <details class="mt-5 border-t border-gray-100 pt-4" @if(old('_editing_record') === $kind.':'.$record->id) open @endif>
                <summary class="cursor-pointer text-sm font-semibold text-blue-700">Ubah {{ $label }}</summary>
                <form action="{{ route('admin.'.$kind.'.update', $record) }}" method="POST" enctype="multipart/form-data" class="mt-5">
                    @csrf @method('PUT')
                    <x-admin-content-fields :fields="$fields" :record="$record" :kind="$kind" />
                    <button type="submit" class="mt-5 rounded-lg bg-blue-600 px-5 py-2 text-sm font-semibold text-white hover:bg-blue-700">Simpan perubahan</button>
                </form>
            </details>
        </article>
    @empty
        <p class="text-sm text-gray-500">Belum ada {{ strtolower($label) }}.</p>
    @endforelse
</div>
