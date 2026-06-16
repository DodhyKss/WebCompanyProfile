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
        $exclude = ['_token', '_method', 'delete_logo', 'delete_site_logo', 'delete_favicon'];

        // Process image deletions
        foreach (['logo', 'site_logo', 'favicon'] as $fileKey) {
            if ($request->boolean("delete_{$fileKey}") && !$request->hasFile($fileKey)) {
                $oldValue = SiteSetting::get($fileKey);
                if ($oldValue && file_exists(public_path($oldValue))) {
                    @unlink(public_path($oldValue));
                }
                SiteSetting::set($fileKey, null);
            }
        }

        foreach ($request->except($exclude) as $key => $value) {
            if ($request->hasFile($key)) {
                $oldValue = SiteSetting::get($key);
                if ($oldValue && file_exists(public_path($oldValue))) {
                    @unlink(public_path($oldValue));
                }
                $file = $request->file($key);
                $filename = time() . '_' . $file->getClientOriginalName();
                $file->move(public_path('uploads/settings'), $filename);
                SiteSetting::set($key, '/uploads/settings/' . $filename);
            } else {
                SiteSetting::set($key, $value);
            }
        }

        return back()->with('success', 'Settings updated successfully!');
    }
}
