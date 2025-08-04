<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SiteContent;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class SiteContentController extends Controller
{
    public function edit()
    {
        $content = SiteContent::firstOrCreate([]);
        return view('admin.site-settings', compact('content'));
    }

    public function update(Request $request)
    {
        $content = SiteContent::firstOrCreate([]);

        $request->validate([
            'impact_stats.clients_served' => 'nullable|integer|min:0',
            'impact_stats.years_experience' => 'nullable|integer|min:0',
            'impact_stats.satisfaction' => 'nullable|integer|min:0|max:100',

            'team.*.id' => 'nullable|string', // id is optional string
            'team.*.name' => 'nullable|string|max:255',
            'team.*.role' => 'nullable|string|max:255',
            'team.*.image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',

            'contact.address' => 'nullable|string|max:500',
            'contact.phone' => 'nullable|string|max:50',
            'contact.email' => 'nullable|email|max:255',

            'social_links.facebook' => 'nullable|url|max:255',
            'social_links.instagram' => 'nullable|url|max:255',
            'social_links.viber' => 'nullable|string|max:255',
        ]);

        $oldTeam = $content->team ?? [];
        $oldImages = collect($oldTeam)->pluck('image')->filter()->toArray();

        // Map old team members by id for quick lookup
        $oldTeamById = [];
        foreach ($oldTeam as $oldMember) {
            if (!empty($oldMember['id'])) {
                $oldTeamById[$oldMember['id']] = $oldMember;
            }
        }

        $newImages = [];
        $updatedTeam = [];

        if ($request->has('team') && is_array($request->team)) {
            foreach ($request->team as $member) {
                $name = $member['name'] ?? '';
                $role = $member['role'] ?? '';

                if (empty($name) && empty($role)) {
                    // Skip empty member entries
                    continue;
                }

                $id = $member['id'] ?? Str::uuid()->toString(); // Use existing id or generate new UUID

                $imagePath = null;
                if (isset($oldTeamById[$id])) {
                    $imagePath = $oldTeamById[$id]['image'] ?? null;
                }

                // Handle image upload
                if (isset($member['image']) && $member['image'] instanceof \Illuminate\Http\UploadedFile) {
                    $safeName = Str::slug($name) ?: 'member_' . uniqid();
                    $folder = "team/{$safeName}";

                    if (!Storage::disk('public')->exists($folder)) {
                        Storage::disk('public')->makeDirectory($folder);
                    }

                    $newImagePath = $member['image']->store($folder, 'public');

                    // Delete old image if exists
                    if (!empty($imagePath) && Storage::disk('public')->exists($imagePath)) {
                        Storage::disk('public')->delete($imagePath);
                    }

                    $imagePath = $newImagePath;
                }

                $updatedTeam[] = [
                    'id' => $id,
                    'name' => $name,
                    'role' => $role,
                    'image' => $imagePath,
                ];

                if (!empty($imagePath)) {
                    $newImages[] = $imagePath;
                }
            }
        }

        // Clean up unused images
        foreach ($oldImages as $oldImage) {
            if (!in_array($oldImage, $newImages) && Storage::disk('public')->exists($oldImage)) {
                Storage::disk('public')->delete($oldImage);
            }
        }


        
        // Save everything
        $content->impact_stats = $request->impact_stats ?? $content->impact_stats;
        $content->contact = $request->contact ?? $content->contact;
        $content->social_links = $request->social_links ?? $content->social_links;
        $content->team = array_values($updatedTeam);
        $content->save();

        return redirect()->back()->with('success', 'Site content updated successfully.');
    }

    public function removeTeamMember(Request $request, $id)
    {
        $content = SiteContent::firstOrCreate([]);
        $team = $content->team ?? [];

        $updatedTeam = [];
        foreach ($team as $member) {
            if (($member['id'] ?? '') === $id) {
                // Delete image if exists
                if (!empty($member['image']) && Storage::disk('public')->exists($member['image'])) {
                    Storage::disk('public')->delete($member['image']);
                }
                continue; // skip this member to remove
            }
            $updatedTeam[] = $member;
        }

        $content->team = array_values($updatedTeam);
        $content->save();

        return redirect()->back()->with('success', 'Team member removed successfully.');
    }
}
