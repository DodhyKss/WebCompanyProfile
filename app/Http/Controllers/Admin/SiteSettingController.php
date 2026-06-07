<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use Illuminate\Http\Request;

class SiteSettingController extends Controller
{
    public function index()
    {
        $settings = SiteSetting::all()->groupBy('group');
        return view('admin.settings', compact('settings'));
    }

    public function update(Request $request)
    {
        foreach ($request->except(['_token', '_method']) as $key => $value) {
            if ($request->hasFile($key)) {
                $path = $request->file($key)->store('uploads/settings', 'public');
                SiteSetting::set($key, '/storage/' . $path);
            } else {
                SiteSetting::set($key, $value);
            }
        }

        return back()->with('success', 'Settings updated successfully!');
    }
}
