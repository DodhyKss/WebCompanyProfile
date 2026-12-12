<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use App\Support\ProfileContent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProfileController extends Controller
{
    public function index()
    {
        return view('admin.profile', [
            'sections' => config('profile.sections'),
            'profileSettings' => SiteSetting::all()->pluck('value', 'key'),
        ]);
    }

    public function update(Request $request)
    {
        $fields = ProfileContent::fields();
        $rules = ['content' => 'required|array:'.implode(',', array_keys($fields))];

        foreach ($fields as $key => $field) {
            $rules['content.'.$key] = 'sometimes|nullable|string|max:2000';
        }

        $validated = $request->validate($rules);

        DB::transaction(function () use ($validated): void {
            foreach ($validated['content'] as $key => $value) {
                SiteSetting::updateOrCreate(['key' => 'profile_'.$key], [
                    'group' => 'profile',
                    'value' => $value ?? '',
                ]);
            }
        });

        return back()->with('success', 'Teks halaman profil berhasil diperbarui.');
    }
}
