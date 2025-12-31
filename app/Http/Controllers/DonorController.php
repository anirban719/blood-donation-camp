<?php

namespace App\Http\Controllers;

use App\Models\Donor;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DonorController extends Controller
{
    /**
     * Display a listing of all donors
     */
    public function index(): View
    {
        $donors = Donor::paginate(15);
        return view('donors.index', compact('donors'));
    }

    /**
     * Show the form for creating a new donor
     */
    public function create(): View
    {
        return view('donors.create');
    }

    /**
     * Store a newly created donor
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|unique:donors,email|max:255',
            'phone' => 'required|string|unique:donors,phone|max:20',
            'date_of_birth' => 'required|date|before:today',
            'gender' => 'required|in:male,female,other',
            'blood_group' => 'required|in:O+,O-,A+,A-,B+,B-,AB+,AB-',
            'address' => 'required|string',
            'city' => 'required|string|max:255',
            'state' => 'required|string|max:255',
            'postal_code' => 'required|string|max:10',
            'weight' => 'required|numeric|min:45',
            'medical_history' => 'nullable|string',
            'consent_given' => 'required|boolean',
        ]);

        Donor::create($validated);

        return redirect()->route('donors.index')->with('success', 'Donor registered successfully!');
    }

    /**
     * Display the specified donor
     */
    public function show(Donor $donor): View
    {
        $donor->load('donations.camp');
        $totalDonations = $donor->getTotalDonationsCount();
        $isEligible = $donor->isEligibleToDonate();

        return view('donors.show', compact('donor', 'totalDonations', 'isEligible'));
    }

    /**
     * Show the form for editing the specified donor
     */
    public function edit(Donor $donor): View
    {
        return view('donors.edit', compact('donor'));
    }

    /**
     * Update the specified donor
     */
    public function update(Request $request, Donor $donor)
    {
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:donors,email,' . $donor->id,
            'phone' => 'required|string|max:20|unique:donors,phone,' . $donor->id,
            'date_of_birth' => 'required|date|before:today',
            'gender' => 'required|in:male,female,other',
            'blood_group' => 'required|in:O+,O-,A+,A-,B+,B-,AB+,AB-',
            'address' => 'required|string',
            'city' => 'required|string|max:255',
            'state' => 'required|string|max:255',
            'postal_code' => 'required|string|max:10',
            'weight' => 'required|numeric|min:45',
            'is_active' => 'boolean',
            'medical_history' => 'nullable|string',
            'consent_given' => 'required|boolean',
        ]);

        $donor->update($validated);

        return redirect()->route('donors.show', $donor)->with('success', 'Donor updated successfully!');
    }

    /**
     * Remove the specified donor
     */
    public function destroy(Donor $donor)
    {
        $donor->delete();
        return redirect()->route('donors.index')->with('success', 'Donor deleted successfully!');
    }
}
