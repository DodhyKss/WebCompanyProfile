<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TeamMember;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Throwable;

class TeamController extends Controller
{
    public function index()
    {
        $members = TeamMember::orderBy('order')->get();

        return view('admin.team.index', compact('members'));
    }

    public function store(Request $request)
    {
        $validated = $this->validateMember($request);
        $photo = $this->storePhoto($request);
        $validated['photo'] = $photo;
        $validated['order'] = $validated['order'] ?? (TeamMember::max('order') ?? 0) + 1;
        $validated['is_active'] = $request->boolean('is_active', true);

        try {
            TeamMember::create($validated);
        } catch (Throwable $exception) {
            $this->deleteManagedPhoto($photo);

            throw $exception;
        }

        return back()->with('success', 'Anggota organisasi berhasil ditambahkan.');
    }

    public function update(Request $request, TeamMember $team)
    {
        $validated = $this->validateMember($request);
        $previousPhoto = $team->photo;
        $photo = $this->storePhoto($request);

        if ($photo !== null) {
            $validated['photo'] = $photo;
        } elseif ($request->boolean('remove_photo')) {
            $validated['photo'] = null;
        }

        $validated['is_active'] = $request->boolean('is_active', $team->is_active);

        try {
            $team->update($validated);
        } catch (Throwable $exception) {
            $this->deleteManagedPhoto($photo);

            throw $exception;
        }

        if ($photo !== null || $request->boolean('remove_photo')) {
            $this->deleteManagedPhoto($previousPhoto);
        }

        return back()->with('success', 'Profil anggota organisasi berhasil diperbarui.');
    }

    public function destroy(TeamMember $team)
    {
        $photo = $team->photo;
        $team->delete();
        $this->deleteManagedPhoto($photo);

        return back()->with('success', 'Anggota organisasi berhasil dihapus.');
    }

    private function validateMember(Request $request): array
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'position' => 'required|string|max:255',
            'bio' => 'nullable|string',
            'order' => 'nullable|integer|min:0|max:9999',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            'remove_photo' => 'nullable|boolean',
            'social_links' => 'nullable|array',
            'is_active' => 'boolean',
        ], [
            'photo.uploaded' => 'Foto gagal diunggah. Gunakan JPEG, PNG, atau WebP maksimal 5 MB.',
            'photo.image' => 'File yang dipilih harus berupa gambar.',
            'photo.mimes' => 'Gunakan foto berformat JPEG, PNG, atau WebP.',
            'photo.max' => 'Ukuran foto maksimal 5 MB.',
        ]);

        // A missing upload must leave the current photo unchanged on updates.
        unset($validated['photo'], $validated['remove_photo']);
        if (($validated['order'] ?? null) === null) unset($validated['order']);

        return $validated;
    }

    private function storePhoto(Request $request): ?string
    {
        if (! $request->hasFile('photo')) {
            return null;
        }

        $path = $request->file('photo')->store('team', 'public');

        if ($path === false) {
            throw ValidationException::withMessages([
                'photo' => 'Foto belum dapat disimpan. Silakan coba kembali.',
            ]);
        }

        // Relative URLs work on localhost:8000 and when hosted under another domain.
        return '/storage/'.$path;
    }

    private function deleteManagedPhoto(?string $photo): void
    {
        // Never remove external images, bundled avatars, or files outside this upload folder.
        if ($photo !== null && preg_match('~^/storage/(team/[A-Za-z0-9_-]+\.(?:jpe?g|png|webp))$~D', $photo, $matches)) {
            Storage::disk('public')->delete($matches[1]);
        }
    }
}
