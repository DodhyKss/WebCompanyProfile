<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FooterSection;
use App\Rules\ProfileLink;
use Illuminate\Http\Request;

class FooterController extends Controller
{
    public function index()
    {
        return view('admin.footer.index', ['sections' => FooterSection::where('title', '!=', 'Produk')->orderBy('order')->get()]);
    }

    public function store(Request $request)
    {
        $validated = $this->validateSection($request);
        $validated['order'] = $validated['order'] ?? (FooterSection::max('order') ?? 0) + 1;
        $validated['is_active'] = $request->boolean('is_active', true);
        FooterSection::create($validated);

        return back()->with('success', 'Bagian footer berhasil ditambahkan.');
    }

    public function update(Request $request, FooterSection $footer)
    {
        $validated = $this->validateSection($request);
        $validated['is_active'] = $request->boolean('is_active', $footer->is_active);
        $footer->update($validated);

        return back()->with('success', 'Bagian footer berhasil diperbarui.');
    }

    public function destroy(FooterSection $footer)
    {
        $footer->delete();

        return back()->with('success', 'Bagian footer berhasil dihapus.');
    }

    private function validateSection(Request $request): array
    {
        $rules = [
            'title' => 'required|string|max:255|not_in:Produk',
            'type' => 'required|in:links,text,contact',
            'content' => 'required|array',
            'order' => 'nullable|integer|min:0|max:9999',
            'is_active' => 'boolean',
        ];
        if ($request->input('type') === 'links') {
            $rules['content.*'] = 'array:label,url';
            $rules['content.*.label'] = 'nullable|required_with:content.*.url|string|max:255';
            $rules['content.*.url'] = ['nullable', 'required_with:content.*.label', 'string', 'max:255', new ProfileLink];
        } elseif ($request->input('type') === 'text') {
            $rules['content.text'] = 'required|string|max:5000';
        }
        $validated = $request->validate($rules);
        if ($validated['type'] === 'links') $validated['content'] = array_values(array_filter($validated['content'], fn ($link) => !empty($link['label']) && !empty($link['url'])));
        if ($validated['type'] === 'text') $validated['content'] = ['text' => $validated['content']['text']];
        if ($validated['type'] === 'contact') $validated['content'] = ['auto' => true];
        if (($validated['order'] ?? null) === null) unset($validated['order']);

        return $validated;
    }
}
