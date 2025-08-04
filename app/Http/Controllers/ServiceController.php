<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Models\Service;

class ServiceController extends Controller
{
    // Show the form to insert a service
    public function create()
    {
        return view('admin.services.create');
    }

    // Store the submitted service data
    public function store(Request $request)
    {
        $request->validate([
            'services_image' => 'required|image|mimes:jpeg,png,jpg,avif,webp|max:2048',
            'service_title' => ['required', 'regex:/^[a-zA-Z\s#\$%@&]+$/'], // alphabets + spaces only
            'short_description' => 'required|string|max:100',
            'written_description' => 'required|string|max:600',
        ], [
            'service_title.regex' => 'The service title may only contain letters and spaces.',
        ]);

        if ($request->hasFile('services_image')) {
            $image = $request->file('services_image');
            $filename = time() . '_' . Str::random(10) . '.' . $image->getClientOriginalExtension();

            $image->move(public_path('databaseimages/services'), $filename);
        } else {
            $filename = null;
        }

        $service = new Service();
        $service->services_image = $filename;
        $service->services_title = $request->input('service_title');
        $service->short_description = $request->input('short_description');
        $service->written_description = $request->input('written_description');
        $service->save();

        return redirect()->back()->with('success', 'Service added successfully!');
    }

       // Manage Services - list all
  public function manageServices(Request $request)
{
    $search = $request->input('search');

    $services = Service::when($search, function ($query, $search) {
        return $query->where('services_title', 'like', '%' . $search . '%');
    })->orderBy('id', 'desc')->paginate(5); // adjust per-page count as needed

    return view('admin.services.manage', compact('services', 'search'));
}
    // Delete service
 public function destroy($id)
{
    $totalServices = Service::count();

    if ($totalServices <= 3) {
        return redirect()->back()->with('error', 'Cannot delete. Minimum 3 services must remain.');
    }

    $service = Service::findOrFail($id);

    // Delete image file if exists
    $imagePath = public_path('databaseimages/services/' . $service->services_image);
    if (file_exists($imagePath)) {
        unlink($imagePath);
    }

    $service->delete();

    return redirect()->back()->with('success', 'Service deleted successfully.');
}


    public function update(Request $request, $id)
    {
        $service = Service::findOrFail($id);

        $request->validate([
            'services_image' => 'nullable|image|mimes:jpeg,png,jpg,avif,webp|max:2048',
           'service_title' => ['required', 'regex:/^[a-zA-Z\s#\$%@&]+$/'],
 // alphabets + spaces only
            'short_description' => 'required|string|max:100',
            'written_description' => 'required|string|max:600',
        ], [
            'service_title.regex' => 'The service title may only contain letters and spaces.',
        ]);

        // Handle image upload if a new image is provided
        if ($request->hasFile('services_image')) {
            // Delete old image file if exists
            $oldImagePath = public_path('databaseimages/services/' . $service->services_image);
            if ($service->services_image && file_exists($oldImagePath)) {
                unlink($oldImagePath);
            }

            $image = $request->file('services_image');
            $filename = time() . '_' . Str::random(10) . '.' . $image->getClientOriginalExtension();

            $image->move(public_path('databaseimages/services'), $filename);
            $service->services_image = $filename;
        }

        $service->services_title = $request->input('service_title');
        $service->short_description = $request->input('short_description');
        $service->written_description = $request->input('written_description');

        try {
            $service->save();
            return redirect()->route('services.manage')->with('success', 'Service updated successfully!');
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->withErrors(['error' => 'Failed to update service. Please try again.']);
        }
    }
  public function edit($id)
{
    $service = Service::findOrFail($id);
    return view('admin.services.edit', compact('service'));
}
public function servicesPage() {
    $services = Service::all(); // Or paginate if needed
    return view('services', compact('services'));
}

public function show($id)
{
    $service = Service::findOrFail($id);
    return view('services.show', compact('service'));
}



}
