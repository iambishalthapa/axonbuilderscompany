<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\File;

use Illuminate\Support\Facades\Route;
use App\Models\Review;

use Illuminate\Http\Request;
use App\Models\Service;
use App\Models\Project;
use App\Models\ProjectFeatureImage;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use App\Models\SiteContent;


class ProjectController extends Controller
{
    /**
     * Show the form to create a new project.
     */
    public function create()
    {
        return view('admin.project.addproject');
    }

    /**
     * Store a new project in the database.
     */
    public function store(Request $request)
    {
        $request->validate([
            'project_image' => 'required|image|mimes:jpeg,png,webp,avif|max:2048',
            'feature_project_title' => ['required', 'regex:/^[A-Za-z\s\_\-\+\|\/]+$/'],
            'feature_project_description' => 'required|string|max:100',
            'written_description' => 'required|string|max:1000',
            'feature_images.*' => 'nullable|image|mimes:jpeg,png,webp,avif|max:2048',
            'card_position' => 'required|in:first,second,third,fourth',
            'project_date' =>  'required|date|before_or_equal:today',
            'address' => 'required|string|max:255',
        ]);

        $projectImagePath = $request->file('project_image')->store('projects/main', 'public');

        $project = Project::create([
            'project_image' => $projectImagePath,
            'feature_project_title' => $request->feature_project_title,
            'feature_project_description' => $request->feature_project_description,
            'written_description' => $request->written_description,
            'card_position' => $request->card_position,
            'project_date' => $request->project_date,
            'address' => $request->address,
        ]);

        if ($request->hasFile('feature_images')) {
            $folderName = Str::slug($request->feature_project_title);
            foreach ($request->file('feature_images') as $image) {
                $featureImagePath = $image->store("projects/features/{$folderName}", 'public');

                ProjectFeatureImage::create([
                    'project_id' => $project->id,
                    'image_path' => $featureImagePath,
                ]);
            }
        }

        return redirect()->back()->with('success', 'Project added successfully.');
    }

    /**
     * Show all projects grouped by card position on the frontend.
     */
public function index()
{
    $projects = Project::all();
    $services = Service::all();
    $reviews = Review::where('is_approved', true)->get();
    $content = SiteContent::first();

    $groupedProjects = $projects->groupBy('card_position');
    $cardKeys = ['first', 'second', 'third', 'fourth'];

    // Detect current route or URL
    $currentRouteName = Route::currentRouteName();
    $currentUrl = url()->current();

    // Set canonical based on route or URL
    if ($currentRouteName === 'home') {
        $canonicalUrl = route('home');  // https://www.axonbuilders.com.np/
    } elseif ($currentRouteName === 'projects.index') {
        $canonicalUrl = route('projects.index');  // https://www.axonbuilders.com.np/projects
    } else {
        // fallback to current URL if you want
        $canonicalUrl = $currentUrl;
    }

    return view('welcome', [
        'services' => $services,
        'cardKeys' => $cardKeys,
        'groupedProjects' => $groupedProjects,
        'reviews' => $reviews,
        'content' => $content,
        'canonical' => $canonicalUrl,
    ]);
}
    /**
     * Show a single project with its feature images.
     */
    public function show($id)
    {
        $project = Project::with('featureImages')->findOrFail($id);
        return view('projects.showproject', compact('project'));
    }

    /**
     * Show the admin manage projects view.
     */
   public function manage(Request $request)
{
    $search = $request->input('search');

    $projects = Project::with('featureImages')
        ->when($search, function ($query, $search) {
            return $query->where('feature_project_title', 'like', '%' . $search . '%');
        })
        ->orderBy('id', 'desc')
        ->paginate(5); // You can change 5 to whatever number per page

    return view('admin.project.manageproject', compact('projects', 'search'));
}

    /**
     * Delete a project with image cleanup and card_position constraint.
     */
    public function destroy($id)
    {
        $project = Project::with('featureImages')->findOrFail($id);

        $count = Project::where('card_position', $project->card_position)->count();

        if ($count <= 1) {
            return redirect()->back()->with('error', 'Cannot delete this project because it is the only project left in the "' . $project->card_position . '" section. Each section must have at least one project.');
        }

        // Delete main project image
        if ($project->project_image) {
            Storage::disk('public')->delete($project->project_image);
        }

        // Delete feature images
        foreach ($project->featureImages as $image) {
            Storage::disk('public')->delete($image->image_path);
            $image->delete();
        }

        $folderName = Str::slug($project->feature_project_title);
        // Delete the feature images folder (even if empty)
        Storage::disk('public')->deleteDirectory("projects/features/{$folderName}");


        // Delete the project record
        $project->delete();

        return redirect()->back()->with('success', 'Project deleted successfully.');
    }

    public function edit($id)
{
    $project = Project::with('featureImages')->findOrFail($id);
    return view('admin.project.editproject', compact('project'));
}
public function update(Request $request, $id)
{
    // Find the project along with its feature images
    $project = Project::with('featureImages')->findOrFail($id);

    // Validate incoming request data
    $validated = $request->validate([
        'feature_project_title' => 'required|string|max:255',
        'feature_project_description' => 'required|string|max:100',
        'written_description' => 'required|string|max:1000',
        'card_position' => 'required|in:first,second,third,fourth',
        'project_date' =>  'required|date|before_or_equal:today',
        'address' => 'required|string|max:255',
        'project_image' => 'nullable|image|max:2048',
        'feature_images.*' => 'nullable|image|max:2048',
        'deleted_feature_images' => 'nullable|string',
    ]);

    // Store the old folder name
    $oldFolderName = Str::slug($project->feature_project_title);
    $newFolderName = Str::slug($validated['feature_project_title']);

    // Update project fields
    $project->feature_project_title = $validated['feature_project_title'];
    $project->feature_project_description = $validated['feature_project_description'];
    $project->written_description = $validated['written_description'];
    $project->card_position = $validated['card_position'];
    $project->project_date = $validated['project_date'];
    $project->address = $validated['address'];

    // Handle main project image update
    if ($request->hasFile('project_image')) {
        if ($project->project_image && Storage::disk('public')->exists($project->project_image)) {
            Storage::disk('public')->delete($project->project_image);
        }

        $path = $request->file('project_image')->store('projects/main', 'public');
        $project->project_image = $path;
    }

    // Save the updated project
    $project->save();

    // Delete selected feature images
    if ($request->filled('deleted_feature_images')) {
        $deletedImageIds = explode(',', $request->input('deleted_feature_images'));
        foreach ($deletedImageIds as $imageId) {
            $featureImage = ProjectFeatureImage::find($imageId);
            if ($featureImage) {
                if (Storage::disk('public')->exists($featureImage->image_path)) {
                    Storage::disk('public')->delete($featureImage->image_path);
                }
                $featureImage->delete();
            }
        }
    }

    // Upload new images directly into the correct folder
    if ($request->hasFile('feature_images')) {
        foreach ($request->file('feature_images') as $file) {
            $path = $file->store("projects/features/{$newFolderName}", 'public');

            ProjectFeatureImage::create([
                'project_id' => $project->id,
                'image_path' => $path,
            ]);
        }
    }

    // Move existing images only if title changed
    if ($oldFolderName !== $newFolderName) {
        $oldFolderPath = "projects/features/{$oldFolderName}";
        $newFolderPath = "projects/features/{$newFolderName}";

        // Create new directory if it doesn't exist
        if (!Storage::disk('public')->exists($newFolderPath)) {
            Storage::disk('public')->makeDirectory($newFolderPath);
        }

        // Move remaining images from old folder (if any)
        foreach ($project->featureImages as $featureImage) {
            $oldPath = $featureImage->image_path;

            if (Str::contains($oldPath, $oldFolderPath) && Storage::disk('public')->exists($oldPath)) {
                $filename = basename($oldPath);
                $newPath = "{$newFolderPath}/{$filename}";

                // Move file and update DB path
                Storage::disk('public')->move($oldPath, $newPath);
                $featureImage->image_path = $newPath;
                $featureImage->save();
            }
        }

        // Delete old folder if empty
        if (Storage::disk('public')->exists($oldFolderPath)) {
            // Check for any files in the old folder
            $files = Storage::disk('public')->allFiles($oldFolderPath);
            // Check for any hidden files (e.g., .gitkeep)
            $hiddenFiles = Storage::disk('public')->files($oldFolderPath, true);

            if (empty($files) && empty($hiddenFiles)) {
                Storage::disk('public')->deleteDirectory($oldFolderPath);
            }
        }
    }

    return redirect()->route('admin.project.projects.edit', $project->id)
                     ->with('success', 'Project updated successfully.');
}


}
