<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AboutSection;
use Illuminate\Http\Request;

class AboutController extends Controller
{
    public function index()
    {
        $about = AboutSection::first();
        return view('admin.about.index', compact('about'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'subtitle' => 'nullable|string|max:255',
            'description' => 'required|string',
            'image' => 'nullable|image|max:5120',
            'stats' => 'nullable|array',
            'stats.*.label' => 'required|string',
            'stats.*.value' => 'required|string',
        ]);

        if ($request->hasFile('image')) {
            $about = AboutSection::first();
            if ($about && $about->image && file_exists(public_path($about->image))) {
                @unlink(public_path($about->image));
            }
            $file = $request->file('image');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/about'), $filename);
            $validated['image'] = '/uploads/about/' . $filename;
        }

        $about = AboutSection::first();
        if ($about) {
            $about->update($validated);
        } else {
            AboutSection::create($validated);
        }

        return back()->with('success', 'About section updated!');
    }
}
