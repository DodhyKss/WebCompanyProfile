<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PortfolioItem;
use App\Rules\ProfileLink;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Throwable;

class PortfolioController extends Controller
{
    public function index()
    {
        return view('admin.portfolio.index', ['items' => PortfolioItem::orderBy('order')->get()]);
    }

    public function store(Request $request)
    {
        $validated = $this->validateProduct($request);
        $image = $this->storeImage($request);
        $validated['image'] = $image;
        $validated['order'] = $validated['order'] ?? (PortfolioItem::max('order') ?? 0) + 1;
        $validated['is_active'] = $request->boolean('is_active', true);

        try {
            PortfolioItem::create($validated);
        } catch (Throwable $exception) {
            $this->deleteImage($image);
            throw $exception;
        }

        return back()->with('success', 'Produk berhasil ditambahkan.');
    }

    public function update(Request $request, PortfolioItem $portfolio)
    {
        $validated = $this->validateProduct($request);
        $image = $this->storeImage($request);
        $previousImage = $portfolio->image;
        if ($image !== null || $request->boolean('remove_image')) $validated['image'] = $image;
        $validated['is_active'] = $request->boolean('is_active', $portfolio->is_active);

        try {
            $portfolio->update($validated);
        } catch (Throwable $exception) {
            $this->deleteImage($image);
            throw $exception;
        }
        if ($image !== null || $request->boolean('remove_image')) $this->deleteImage($previousImage);

        return back()->with('success', 'Produk berhasil diperbarui.');
    }

    public function destroy(PortfolioItem $portfolio)
    {
        $image = $portfolio->image;
        $portfolio->delete();
        $this->deleteImage($image);

        return back()->with('success', 'Produk berhasil dihapus.');
    }

    private function validateProduct(Request $request): array
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'nullable|string|max:255',
            'description' => 'nullable|string|max:20000',
            'url' => ['nullable', 'string', 'max:255', new ProfileLink],
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            'remove_image' => 'nullable|boolean',
            'order' => 'nullable|integer|min:0|max:9999',
            'is_active' => 'boolean',
        ]);
        unset($validated['image'], $validated['remove_image']);
        if (($validated['order'] ?? null) === null) unset($validated['order']);

        return $validated;
    }

    private function storeImage(Request $request): ?string
    {
        if (!$request->hasFile('image')) return null;
        $path = $request->file('image')->store('portfolio', 'public');
        if ($path === false) throw ValidationException::withMessages(['image' => 'Gambar belum dapat disimpan. Silakan coba kembali.']);

        return '/storage/'.$path;
    }

    private function deleteImage(?string $image): void
    {
        if ($image !== null && preg_match('~^/storage/(portfolio/[A-Za-z0-9_-]+\.(?:jpe?g|png|webp))$~D', $image, $matches)) {
            Storage::disk('public')->delete($matches[1]);
        }
    }
}
