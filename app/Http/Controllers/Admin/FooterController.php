<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FooterSection;
use Illuminate\Http\Request;

class FooterController extends Controller
{
    public function index()
    {
        $sections = FooterSection::orderBy('order')->get();
        return view('admin.footer.index', compact('sections'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'type' => 'required|string|in:links,text,contact',
            'content' => 'required|array', // JSON content based on type
            'is_active' => 'boolean',
        ]);

        $validated['order'] = FooterSection::max('order') + 1;
        $validated['is_active'] = $request->boolean('is_active', true);
        FooterSection::create($validated);

        return back()->with('success', 'Footer section added!');
    }

    public function update(Request $request, FooterSection $footerSection)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'type' => 'required|string|in:links,text,contact',
            'content' => 'required|array',
            'is_active' => 'boolean',
        ]);

        $validated['is_active'] = $request->boolean('is_active', true);
        $footerSection->update($validated);

        return back()->with('success', 'Footer section updated!');
    }

    public function destroy(FooterSection $footerSection)
    {
        $footerSection->delete();
        return back()->with('success', 'Footer section deleted!');
    }
}
