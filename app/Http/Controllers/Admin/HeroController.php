<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HeroSlide;
use App\Rules\ProfileLink;
use Illuminate\Http\Request;

class HeroController extends Controller
{
    public function index()
    {
        $slides = HeroSlide::orderBy('order')->get();
        return view('admin.hero.index', compact('slides'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'subtitle' => 'nullable|string',
            'button_text' => 'nullable|string|max:255',
            'button_url' => ['nullable', 'string', 'max:255', new ProfileLink],
            'order' => 'nullable|integer|min:0|max:9999',
            'background_image' => 'nullable|image|max:5120',
            'overlay_opacity' => 'nullable|integer|min:0|max:100',
            'is_active' => 'boolean',
        ]);

        if ($request->hasFile('background_image')) {
            $file = $request->file('background_image');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/hero'), $filename);
            $validated['background_image'] = '/uploads/hero/' . $filename;
        }

        $validated['order'] = $validated['order'] ?? HeroSlide::max('order') + 1;
        $validated['is_active'] = $request->boolean('is_active', true);
        HeroSlide::create($validated);

        return back()->with('success', 'Beranda berhasil ditambahkan.');
    }

    public function update(Request $request, HeroSlide $hero)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'subtitle' => 'nullable|string',
            'button_text' => 'nullable|string|max:255',
            'button_url' => ['nullable', 'string', 'max:255', new ProfileLink],
            'order' => 'nullable|integer|min:0|max:9999',
            'background_image' => 'nullable|image|max:5120',
            'overlay_opacity' => 'nullable|integer|min:0|max:100',
            'is_active' => 'boolean',
        ]);

        if ($request->hasFile('background_image')) {
            if ($hero->background_image && file_exists(public_path($hero->background_image))) {
                @unlink(public_path($hero->background_image));
            }
            $file = $request->file('background_image');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/hero'), $filename);
            $validated['background_image'] = '/uploads/hero/' . $filename;
        }

        $validated['is_active'] = $request->boolean('is_active', $hero->is_active);
        if (($validated['order'] ?? null) === null) unset($validated['order']);
        $hero->update($validated);

        return back()->with('success', 'Beranda berhasil diperbarui.');
    }

    public function destroy(HeroSlide $hero)
    {
        if ($hero->background_image && file_exists(public_path($hero->background_image))) {
            @unlink(public_path($hero->background_image));
        }
        $hero->delete();
        return back()->with('success', 'Hero slide deleted!');
    }
}
