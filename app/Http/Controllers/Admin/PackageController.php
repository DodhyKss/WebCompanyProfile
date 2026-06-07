<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Package;
use Illuminate\Support\Facades\Storage;

class PackageController extends Controller
{
    public function index()
    {
        $packages = Package::orderBy('order')->get();
        return view('admin.packages.index', compact('packages'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'required|in:Wisata,Pesawat,Hotels,Sewa Mobil',
            'price' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|image|max:2048',
        ]);

        $data = $request->except('image');
        $data['is_active'] = $request->has('is_active');

        if ($request->hasFile('image')) {
            $data['image'] = '/storage/' . $request->file('image')->store('uploads/packages', 'public');
        }

        Package::create($data);
        return redirect()->route('admin.packages.index')->with('success', 'Package item created successfully.');
    }

    public function update(Request $request, Package $package)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'required|in:Wisata,Pesawat,Hotels,Sewa Mobil',
            'price' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|image|max:2048',
        ]);

        $data = $request->except('image');
        $data['is_active'] = $request->has('is_active');

        if ($request->hasFile('image')) {
            if ($package->image) {
                Storage::disk('public')->delete(str_replace('/storage/', '', $package->image));
            }
            $data['image'] = '/storage/' . $request->file('image')->store('uploads/packages', 'public');
        }

        $package->update($data);
        return redirect()->route('admin.packages.index')->with('success', 'Package item updated successfully.');
    }

    public function destroy(Package $package)
    {
        if ($package->image) {
            Storage::disk('public')->delete(str_replace('/storage/', '', $package->image));
        }
        $package->delete();
        return redirect()->route('admin.packages.index')->with('success', 'Package item deleted successfully.');
    }
}
