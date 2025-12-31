<?php

namespace App\Http\Controllers;

use App\Models\Donation;
use App\Models\Camp;
use App\Models\Donor;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DonationController extends Controller
{
    /**
     * Display a listing of all donations
     */
    public function index(): View
    {
        $donations = Donation::with('donor', 'camp')->latest()->paginate(20);
        return view('donations.index', compact('donations'));
    }

    /**
     * Show the form for creating a new donation
     */
    public function create(): View
    {
        $camps = Camp::where('status', '!=', 'completed')->get();
        $donors = Donor::where('is_active', true)->get();
        
        return view('donations.create', compact('camps', 'donors'));
    }

    /**
     * Store a newly created donation
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'donor_id' => 'required|exists:donors,id',
            'camp_id' => 'required|exists:camps,id',
            'donation_date' => 'required|datetime',
            'blood_group' => 'required|in:O+,O-,A+,A-,B+,B-,AB+,AB-',
            'units_donated' => 'required|integer|min:1|max:500',
            'status' => 'required|in:scheduled,completed,cancelled,rejected',
            'notes' => 'nullable|string',
            'collection_staff' => 'nullable|string|max:255',
        ]);

        $donor = Donor::findOrFail($validated['donor_id']);

        if (!$donor->isEligibleToDonate()) {
            return back()->with('error', 'This donor is not eligible to donate at this time.');
        }

        $donation = Donation::create($validated);

        // Update donor's last donation date if status is completed
        if ($validated['status'] === 'completed') {
            $donor->update(['last_donation_date' => now()]);
        }

        return redirect()->route('donations.show', $donation)->with('success', 'Donation recorded successfully!');
    }

    /**
     * Display the specified donation
     */
    public function show(Donation $donation): View
    {
        $donation->load('donor', 'camp');
        return view('donations.show', compact('donation'));
    }

    /**
     * Show the form for editing the specified donation
     */
    public function edit(Donation $donation): View
    {
        $camps = Camp::all();
        $donors = Donor::all();
        
        return view('donations.edit', compact('donation', 'camps', 'donors'));
    }

    /**
     * Update the specified donation
     */
    public function update(Request $request, Donation $donation)
    {
        $validated = $request->validate([
            'donor_id' => 'required|exists:donors,id',
            'camp_id' => 'required|exists:camps,id',
            'donation_date' => 'required|datetime',
            'blood_group' => 'required|in:O+,O-,A+,A-,B+,B-,AB+,AB-',
            'units_donated' => 'required|integer|min:1|max:500',
            'status' => 'required|in:scheduled,completed,cancelled,rejected',
            'notes' => 'nullable|string',
            'collection_staff' => 'nullable|string|max:255',
        ]);

        $donation->update($validated);

        return redirect()->route('donations.show', $donation)->with('success', 'Donation updated successfully!');
    }

    /**
     * Remove the specified donation
     */
    public function destroy(Donation $donation)
    {
        $donation->delete();
        return redirect()->route('donations.index')->with('success', 'Donation deleted successfully!');
    }
}
