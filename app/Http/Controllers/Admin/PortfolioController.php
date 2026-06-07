<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PortfolioItem;
use Illuminate\Http\Request;

class PortfolioController extends Controller
{
    public function index()
    {
        $items = PortfolioItem::orderBy('order')->get();
        return view('admin.portfolio.index', compact('items'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'url' => 'nullable|string|max:255',
            'image' => 'nullable|image|max:5120',
            'is_active' => 'boolean',
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = '/storage/' . $request->file('image')->store('uploads/portfolio', 'public');
        }

        $validated['order'] = PortfolioItem::max('order') + 1;
        $validated['is_active'] = $request->boolean('is_active', true);
        PortfolioItem::create($validated);

        return back()->with('success', 'Portfolio item created!');
    }

    public function update(Request $request, PortfolioItem $portfolio)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'url' => 'nullable|string|max:255',
            'image' => 'nullable|image|max:5120',
            'is_active' => 'boolean',
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = '/storage/' . $request->file('image')->store('uploads/portfolio', 'public');
        }

        $validated['is_active'] = $request->boolean('is_active', true);
        $portfolio->update($validated);

        return back()->with('success', 'Portfolio item updated!');
    }

    public function destroy(PortfolioItem $portfolio)
    {
        $portfolio->delete();
        return back()->with('success', 'Portfolio item deleted!');
    }
}
