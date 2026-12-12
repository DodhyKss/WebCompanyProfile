<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use App\Rules\ProfileLink;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Throwable;

class SiteSettingController extends Controller
{
    private const GROUPS = [
        'general' => ['company_name', 'whatsapp_number', 'footer_description', 'site_logo', 'logo', 'favicon'],
        'appearance' => ['primary_color', 'secondary_color', 'navbar_color', 'navbar_text_color', 'card_color', 'card_text_color', 'footer_color', 'footer_text_color', 'nav_cta_text', 'nav_cta_url'],
        'seo' => ['meta_title', 'meta_description'],
    ];

    public function index()
    {
        return view('admin.settings', ['settingsValues' => SiteSetting::all()->pluck('value', 'key')]);
    }

    public function update(Request $request)
    {
        $rules = [
            'company_name' => 'sometimes|required|string|max:255',
            'whatsapp_number' => ['nullable', 'string', 'regex:/^[0-9]{7,20}$/'],
            'footer_description' => 'nullable|string|max:2000',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:2000',
            'nav_cta_text' => 'nullable|string|max:255',
            'nav_cta_url' => ['nullable', 'string', 'max:255', new ProfileLink],
        ];
        foreach (self::GROUPS['appearance'] as $key) {
            if (str_ends_with($key, '_color')) $rules[$key] = ['nullable', 'string', 'regex:/^#[a-fA-F0-9]{6}$/'];
        }
        foreach (['site_logo', 'logo', 'favicon'] as $key) {
            $rules[$key] = 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120';
            $rules['delete_'.$key] = 'nullable|boolean';
        }
        $validated = $request->validate($rules);
        $newImages = [];
        $oldImages = [];
        $values = [];

        try {
            foreach (self::GROUPS as $group => $keys) {
                foreach ($keys as $key) {
                    if (in_array($key, ['site_logo', 'logo', 'favicon'])) {
                        if ($request->hasFile($key)) {
                            $path = $request->file($key)->store('settings', 'public');
                            if ($path === false) throw ValidationException::withMessages([$key => 'Gambar belum dapat disimpan.']);
                            $value = '/storage/'.$path;
                            $newImages[] = $value;
                        } elseif ($request->boolean('delete_'.$key)) {
                            $value = null;
                        } else {
                            continue;
                        }
                        $oldImages[] = SiteSetting::get($key);
                    } elseif (array_key_exists($key, $validated)) {
                        $value = $validated[$key];
                    } else {
                        continue;
                    }
                    $values[$key] = ['group' => $group, 'value' => $value];
                }
            }
            DB::transaction(function () use ($values): void {
                foreach ($values as $key => $value) SiteSetting::updateOrCreate(['key' => $key], $value);
            });
        } catch (Throwable $exception) {
            foreach ($newImages as $image) $this->deleteImage($image);
            throw $exception;
        }
        foreach ($oldImages as $image) $this->deleteImage($image);

        return back()->with('success', 'Pengaturan website berhasil diperbarui.');
    }

    private function deleteImage(?string $image): void
    {
        if ($image !== null && preg_match('~^/storage/(settings/[A-Za-z0-9_-]+\.(?:jpe?g|png|webp))$~D', $image, $matches)) {
            Storage::disk('public')->delete($matches[1]);
        }
    }
}
