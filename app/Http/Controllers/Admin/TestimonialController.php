<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Testimonial;
use Illuminate\Http\Request;

class TestimonialController extends Controller
{
    public function index()
    {
        $testimonials = Testimonial::orderBy('order')->get();
        return view('admin.testimonials.index', compact('testimonials'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'position' => 'nullable|string|max:255',
            'company' => 'nullable|string|max:255',
            'content' => 'required|string',
            'avatar' => 'nullable|image|max:5120',
            'rating' => 'nullable|integer|min:1|max:5',
            'is_active' => 'boolean',
        ]);

        if ($request->hasFile('avatar')) {
            $file = $request->file('avatar');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/testimonials'), $filename);
            $validated['avatar'] = '/uploads/testimonials/' . $filename;
        }

        $validated['order'] = Testimonial::max('order') + 1;
        $validated['is_active'] = $request->boolean('is_active', true);
        $validated['rating'] = $validated['rating'] ?? 5;
        Testimonial::create($validated);

        return back()->with('success', 'Testimonial added!');
    }

    public function update(Request $request, Testimonial $testimonial)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'position' => 'nullable|string|max:255',
            'company' => 'nullable|string|max:255',
            'content' => 'required|string',
            'avatar' => 'nullable|image|max:5120',
            'rating' => 'nullable|integer|min:1|max:5',
            'is_active' => 'boolean',
        ]);

        if ($request->hasFile('avatar')) {
            if ($testimonial->avatar && file_exists(public_path($testimonial->avatar))) {
                @unlink(public_path($testimonial->avatar));
            }
            $file = $request->file('avatar');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/testimonials'), $filename);
            $validated['avatar'] = '/uploads/testimonials/' . $filename;
        }

        $validated['is_active'] = $request->boolean('is_active', true);
        $testimonial->update($validated);

        return back()->with('success', 'Testimonial updated!');
    }

    public function destroy(Testimonial $testimonial)
    {
        if ($testimonial->avatar && file_exists(public_path($testimonial->avatar))) {
            @unlink(public_path($testimonial->avatar));
        }
        $testimonial->delete();
        return back()->with('success', 'Testimonial deleted!');
    }
}
