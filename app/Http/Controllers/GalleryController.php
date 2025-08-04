<?php


namespace App\Http\Controllers;

use App\Models\GalleryCategory;
use App\Models\GalleryImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class GalleryController extends Controller
{
    public function addGallery()
    {
        $categories = GalleryCategory::all();
        return view('admin.gallery.addgallery', compact('categories'));
    }

    public function storeGallery(Request $request)
    {
        $request->validate([
            'category_option' => 'required',
            'new_category' => 'nullable|string|max:255',
            'images.*' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:4096',
        ]);

        $category_id = $request->category_option;

        if ($category_id === 'new') {
            $request->validate(['new_category' => 'required|string|max:255']);
            $category = GalleryCategory::create(['name' => $request->new_category]);
            $category_id = $category->id;
        } else {
            $category = GalleryCategory::findOrFail($category_id);
        }

        $categoryFolder = 'gallery/' . Str::slug($category->name);

        foreach ($request->file('images') as $image) {
            $path = $image->store($categoryFolder, 'public');

            GalleryImage::create([
                'category_id' => $category_id,
                'image_path' => $path,
            ]);
        }

        return redirect()->back()->with('success', 'Images uploaded successfully.');
    }

    public function storeCategory(Request $request)
    {
        $request->validate([
            'category_name' => 'required|string|max:255|unique:gallery_categories,name',
        ]);

        GalleryCategory::create([
            'name' => $request->category_name,
        ]);

        return redirect()->back()->with('category_success', 'Category created successfully.');
    }

  public function manageGallery(Request $request)
{
    // Load categories with image counts
    $categories = GalleryCategory::withCount('images')->get();

    // Build query for images
    $imagesQuery = GalleryImage::query();

    if ($request->has('category_id') && $request->category_id) {
        $imagesQuery->where('category_id', $request->category_id);
    }

    // Apply pagination (e.g. 12 images per page)
    $images = $imagesQuery->paginate(5); 
    $images->appends($request->only('category_id'));

    return view('admin.gallery.managegallery', compact('categories', 'images'));
}


    public function deleteImages(Request $request)
    {
        $imageIds = $request->input('image_ids');

        if ($imageIds) {
            $images = GalleryImage::whereIn('id', $imageIds)->get();

            foreach ($images as $image) {
                if (Storage::disk('public')->exists($image->image_path)) {
                    Storage::disk('public')->delete($image->image_path);
                }
                $image->delete();
            }
        }

        return redirect()->back()->with('success', 'Selected images deleted successfully.');
    }

    public function deleteCategories(Request $request)
    {
        $categoryIds = $request->input('category_ids');

        if ($categoryIds) {
            $categories = GalleryCategory::whereIn('id', $categoryIds)->with('images')->get();

            foreach ($categories as $category) {
                $folder = 'gallery/' . Str::slug($category->name);

                // Delete all images
                foreach ($category->images as $image) {
                    if (Storage::disk('public')->exists($image->image_path)) {
                        Storage::disk('public')->delete($image->image_path);
                    }
                    $image->delete();
                }

                // Delete entire folder
                if (Storage::disk('public')->exists($folder)) {
                    Storage::disk('public')->deleteDirectory($folder);
                }

                $category->delete();
            }
        }

        return redirect()->back()->with('category_success', 'Selected categories and their images deleted successfully.');
    }

public function showGallery(Request $request)
{
    $query = GalleryImage::query();

    if ($request->has('category')) {
        $query->where('category_id', $request->category);
    }

    $images = $query->orderBy('created_at', 'desc')->get();

    $categories = GalleryCategory::all();

    return view('gallery', compact('images', 'categories'));
}

}
