<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TeamMember;
use Illuminate\Http\Request;

class TeamController extends Controller
{
    public function index()
    {
        $members = TeamMember::orderBy('order')->get();
        return view('admin.team.index', compact('members'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'position' => 'required|string|max:255',
            'bio' => 'nullable|string',
            'photo' => 'nullable|image|max:5120',
            'social_links' => 'nullable|array',
            'is_active' => 'boolean',
        ]);

        if ($request->hasFile('photo')) {
            $file = $request->file('photo');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/team'), $filename);
            $validated['photo'] = '/uploads/team/' . $filename;
        }

        $validated['order'] = TeamMember::max('order') + 1;
        $validated['is_active'] = $request->boolean('is_active', true);
        TeamMember::create($validated);

        return back()->with('success', 'Team member added!');
    }

    public function update(Request $request, TeamMember $team)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'position' => 'required|string|max:255',
            'bio' => 'nullable|string',
            'photo' => 'nullable|image|max:5120',
            'social_links' => 'nullable|array',
            'is_active' => 'boolean',
        ]);

        if ($request->hasFile('photo')) {
            if ($team->photo && file_exists(public_path($team->photo))) {
                @unlink(public_path($team->photo));
            }
            $file = $request->file('photo');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/team'), $filename);
            $validated['photo'] = '/uploads/team/' . $filename;
        }

        $validated['is_active'] = $request->boolean('is_active', true);
        $team->update($validated);

        return back()->with('success', 'Team member updated!');
    }

    public function destroy(TeamMember $team)
    {
        if ($team->photo && file_exists(public_path($team->photo))) {
            @unlink(public_path($team->photo));
        }
        $team->delete();
        return back()->with('success', 'Team member deleted!');
    }
}
