<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Video;
use Illuminate\Http\Request;

class VideoController extends Controller
{
    public function index()
    {
        $videos = Video::orderBy('order')->get();
        return view('admin.videos.index', compact('videos'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'youtube_url' => 'required|url',
            'thumbnail' => 'nullable|image|max:5120',
            'is_active' => 'boolean',
        ]);

        if ($request->hasFile('thumbnail')) {
            $file = $request->file('thumbnail');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/videos'), $filename);
            $validated['thumbnail'] = '/uploads/videos/' . $filename;
        }

        $validated['order'] = Video::max('order') + 1;
        $validated['is_active'] = $request->boolean('is_active', true);
        Video::create($validated);

        return back()->with('success', 'Video added!');
    }

    public function update(Request $request, Video $video)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'youtube_url' => 'required|url',
            'thumbnail' => 'nullable|image|max:5120',
            'is_active' => 'boolean',
        ]);

        if ($request->hasFile('thumbnail')) {
            if ($video->thumbnail && file_exists(public_path($video->thumbnail))) {
                @unlink(public_path($video->thumbnail));
            }
            $file = $request->file('thumbnail');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/videos'), $filename);
            $validated['thumbnail'] = '/uploads/videos/' . $filename;
        }

        $validated['is_active'] = $request->boolean('is_active', true);
        $video->update($validated);

        return back()->with('success', 'Video updated!');
    }

    public function destroy(Video $video)
    {
        if ($video->thumbnail && file_exists(public_path($video->thumbnail))) {
            @unlink(public_path($video->thumbnail));
        }
        $video->delete();
        return back()->with('success', 'Video deleted!');
    }
}
