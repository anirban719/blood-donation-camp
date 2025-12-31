<?php

namespace App\Http\Controllers;

use App\Models\Camp;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CampController extends Controller
{
    /**
     * Display a listing of all camps
     */
    public function index(): View
    {
        $camps = Camp::latest()->paginate(10);
        return view('camps.index', compact('camps'));
    }

    /**
     * Show the form for creating a new camp
     */
    public function create(): View
    {
        return view('camps.create');
    }

    /**
     * Store a newly created camp
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'location' => 'required|string|max:255',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i|after:start_time',
            'contact_person' => 'required|string|max:255',
            'contact_email' => 'required|email|max:255',
            'contact_phone' => 'required|string|max:20',
            'target_donors' => 'required|integer|min:1',
            'status' => 'nullable|in:upcoming,ongoing,completed,cancelled',
            'image_url' => 'nullable|url',
        ]);

        Camp::create($validated);

        return redirect()->route('camps.index')->with('success', 'Camp created successfully!');
    }

    /**
     * Display the specified camp
     */
    public function show(Camp $camp): View
    {
        $camp->load(['donations.donor']);
        $completedDonations = $camp->getCompletedDonationsCount();
        $totalUnits = $camp->getTotalUnitsCollected();

        return view('camps.show', compact('camp', 'completedDonations', 'totalUnits'));
    }

    /**
     * Show the form for editing the specified camp
     */
    public function edit(Camp $camp): View
    {
        return view('camps.edit', compact('camp'));
    }

    /**
     * Update the specified camp
     */
    public function update(Request $request, Camp $camp)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'location' => 'required|string|max:255',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i|after:start_time',
            'contact_person' => 'required|string|max:255',
            'contact_email' => 'required|email|max:255',
            'contact_phone' => 'required|string|max:20',
            'target_donors' => 'required|integer|min:1',
            'status' => 'nullable|in:upcoming,ongoing,completed,cancelled',
            'image_url' => 'nullable|url',
        ]);

        $camp->update($validated);

        return redirect()->route('camps.show', $camp)->with('success', 'Camp updated successfully!');
    }

    /**
     * Remove the specified camp
     */
    public function destroy(Camp $camp)
    {
        $camp->delete();
        return redirect()->route('camps.index')->with('success', 'Camp deleted successfully!');
    }
}
