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
            'category' => 'required|in:Open Source,Implementasi,SaaS,AI & Analitik,Enterprise',
            'price' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|image|max:2048',
        ]);

        $data = $request->except('image');
        $data['is_active'] = $request->has('is_active');

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/packages'), $filename);
            $data['image'] = '/uploads/packages/' . $filename;
        }

        Package::create($data);
        return redirect()->route('admin.packages.index')->with('success', 'Package item created successfully.');
    }

    public function update(Request $request, Package $package)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'required|in:Open Source,Implementasi,SaaS,AI & Analitik,Enterprise',
            'price' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|image|max:2048',
        ]);

        $data = $request->except('image');
        $data['is_active'] = $request->has('is_active');

        if ($request->hasFile('image')) {
            if ($package->image && file_exists(public_path($package->image))) {
                @unlink(public_path($package->image));
            }
            $file = $request->file('image');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/packages'), $filename);
            $data['image'] = '/uploads/packages/' . $filename;
        }

        $package->update($data);
        return redirect()->route('admin.packages.index')->with('success', 'Package item updated successfully.');
    }

    public function destroy(Package $package)
    {
        if ($package->image && file_exists(public_path($package->image))) {
            @unlink(public_path($package->image));
        }
        $package->delete();
        return redirect()->route('admin.packages.index')->with('success', 'Package item deleted successfully.');
    }
}
