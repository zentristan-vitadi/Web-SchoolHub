<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use Illuminate\Support\Facades\Storage;

use Illuminate\Http\Request;

class ActivityController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.activities.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'image' => 'required|image|max:2048',
            'activity_date' => 'required|date',
            'location' => 'required|string|max:255',
        ]);

        $validated['image'] = $request->file('image')->store('activities', 'public');

        Activity::create($validated);

        return redirect()->route('admin.dashboard')->with('success', 'Activity added successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $activity = Activity::findOrFail($id);

        // If this activity has an image, delete the file too
        if ($activity->image) {
            Storage::disk('public')->delete($activity->image);
        }

        $activity->destroy($id);

        return redirect()->route('admin.dashboard')->with('success', 'Activity deleted successfully.');
    }
}
