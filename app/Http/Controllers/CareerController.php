<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Career;
use Illuminate\Support\Carbon;
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Career;
use Carbon\Carbon;

class CareerController extends Controller
{
    // List all careers (manage page)
    public function index(Request $request)
{
    $search = $request->input('search');

    $careers = Career::when($search, function ($query, $search) {
        return $query->where('title', 'like', '%' . $search . '%');
    })->orderBy('created_at', 'desc')->paginate(5); // Adjust per-page count as needed

    return view('admin.career.managecareer', compact('careers', 'search'));
}

    // Show form to create new career
    public function create()
    {
        return view('admin.career.addcareer');
    }

    // Store new career
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'type' => 'required|in:full-time,part-time,intern',
            'location' => 'required|string|max:255',
            'expiry_date' => 'required|date|after_or_equal:today',
            'minimum_qualifications' => 'required|string',
            'description' => 'required|string',
            'responsibilities' => 'required|string',
            'others' => 'nullable|string',
        ]);

        Career::create($validated);

        return redirect()->route('career.index')->with('success', 'Career added successfully.');
    }

    // Show edit form
    public function edit($id)
    {
        $career = Career::findOrFail($id);
        return view('admin.career.editcareer', compact('career'));
    }

    // Update career
    public function update(Request $request, $id)
    {
        $career = Career::findOrFail($id);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'type' => 'required|in:full-time,part-time,intern',
            'location' => 'required|string|max:255',
            'expiry_date' => 'required|date',
            'minimum_qualifications' => 'required|string',
            'description' => 'required|string',
            'responsibilities' => 'required|string',
            'others' => 'nullable|string',
        ]);

        $career->update($validated);

        return redirect()->route('career.index')->with('success', 'Career updated successfully.');
    }

    // Delete one or multiple careers
    public function destroy(Request $request)
    {
        $ids = $request->input('ids');

        if (!$ids) {
            return redirect()->route('career.index')->with('error', 'No careers selected.');
        }

        Career::whereIn('id', $ids)->delete();

        return redirect()->route('career.index')->with('success', 'Selected careers deleted successfully.');
    }

public function showCareers()
{
    $careers = Career::where('expiry_date', '>=', Carbon::today())
                    ->orderBy('created_at', 'desc')
                    ->get();

   return view('career', compact('careers')); // ✅ Correct
 // Should match the blade file name
}

public function show($id)
{
    $career = Career::findOrFail($id);
    return view('career.showcareer', compact('career'));
}

}
