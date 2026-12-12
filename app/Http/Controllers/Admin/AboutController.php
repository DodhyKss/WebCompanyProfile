<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AboutSection;
use Illuminate\Http\Request;

class AboutController extends Controller
{
    private function profileSection(): ?AboutSection
    {
        return AboutSection::active()->first()
            ?? AboutSection::where('title', config('company.about.title'))->first();
    }

    public function index()
    {
        return view('admin.about.index', ['about' => $this->profileSection()]);
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string|max:20000',
        ]);

        $about = $this->profileSection();
        if ($about) {
            $about->update($validated);
        } else {
            AboutSection::create($validated + ['is_active' => true]);
        }

        return back()->with('success', 'Profil perusahaan berhasil diperbarui.');
    }
}
