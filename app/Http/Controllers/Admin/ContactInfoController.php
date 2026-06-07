<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactInfo;
use Illuminate\Http\Request;

class ContactInfoController extends Controller
{
    public function index()
    {
        $contactInfo = ContactInfo::all();
        return view('admin.contact-info.index', compact('contactInfo'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'info' => 'required|array',
            'info.*' => 'nullable|string',
        ]);

        foreach ($validated['info'] as $key => $value) {
            ContactInfo::set($key, $value);
        }

        return back()->with('success', 'Contact info updated!');
    }
}
