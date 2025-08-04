<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TeamMember;
use App\Models\SiteContent;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class TeamMemberController extends Controller
{
    public function store(Request $request)
    {
        $content = SiteContent::firstOrCreate([]);

        $request->validate([
            'name' => 'required|string|max:255',
            'role' => 'nullable|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $imagePath = null;

        if ($request->hasFile('image')) {
            $safeName = Str::slug($request->name) ?: 'member_' . uniqid();
            $folder = "team/{$safeName}";

            if (!Storage::disk('public')->exists($folder)) {
                Storage::disk('public')->makeDirectory($folder);
            }

            $imagePath = $request->file('image')->store($folder, 'public');
        }

        $content->teamMembers()->create([
            'name' => $request->name,
            'role' => $request->role,
            'image' => $imagePath,
        ]);

        return redirect()->back()->with('success', 'Team member added successfully.');
    }

    public function update(Request $request, $id)
    {
        $member = TeamMember::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'role' => 'nullable|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $data = $request->only(['name', 'role']);

        if ($request->hasFile('image')) {
            if ($member->image && Storage::disk('public')->exists($member->image)) {
                Storage::disk('public')->delete($member->image);
            }

            $safeName = Str::slug($request->name) ?: 'member_' . $member->id;
            $folder = "team/{$safeName}";

            $data['image'] = $request->file('image')->store($folder, 'public');
        }

        $member->update($data);

        return redirect()->back()->with('success', 'Team member updated successfully.');
    }

    public function destroy($id)
    {
        $member = TeamMember::findOrFail($id);

        if ($member->image && Storage::disk('public')->exists($member->image)) {
            Storage::disk('public')->delete($member->image);
        }

        $member->delete();

        return redirect()->back()->with('success', 'Team member deleted successfully.');
    }
}

