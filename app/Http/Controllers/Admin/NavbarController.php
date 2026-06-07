<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\NavbarItem;
use Illuminate\Http\Request;

class NavbarController extends Controller
{
    public function index()
    {
        $items = NavbarItem::topLevel()->orderBy('order')->with('children')->get();
        return view('admin.navbar.index', compact('items'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'label' => 'required|string|max:255',
            'url' => 'required|string|max:255',
            'parent_id' => 'nullable|exists:navbar_items,id',
            'is_active' => 'boolean',
        ]);

        $validated['order'] = NavbarItem::max('order') + 1;
        $validated['is_active'] = $request->boolean('is_active', true);
        NavbarItem::create($validated);

        return back()->with('success', 'Navbar item created!');
    }

    public function update(Request $request, NavbarItem $navbarItem)
    {
        $validated = $request->validate([
            'label' => 'required|string|max:255',
            'url' => 'required|string|max:255',
            'parent_id' => 'nullable|exists:navbar_items,id',
            'is_active' => 'boolean',
        ]);

        $validated['is_active'] = $request->boolean('is_active', true);
        $navbarItem->update($validated);

        return back()->with('success', 'Navbar item updated!');
    }

    public function destroy(NavbarItem $navbarItem)
    {
        $navbarItem->delete();
        return back()->with('success', 'Navbar item deleted!');
    }

    public function reorder(Request $request)
    {
        $order = $request->input('order', []);
        foreach ($order as $index => $id) {
            NavbarItem::where('id', $id)->update(['order' => $index]);
        }
        return response()->json(['success' => true]);
    }
}
