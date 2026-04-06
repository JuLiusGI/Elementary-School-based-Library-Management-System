<?php

namespace App\Http\Controllers;

use App\Models\Donation;
use App\Models\Donor;
use App\Models\Setting;
use Illuminate\Http\Request;

class DonationController extends Controller
{
    public function index(Request $request)
    {
        $query = Donation::with(['donor', 'receivedByUser'])
            ->withCount('bookCopies');

        if ($search = $request->input('search')) {
            $query->whereHas('donor', fn ($q) => $q->where('name', 'like', "%{$search}%"));
        }

        if ($donorId = $request->input('donor_id')) {
            $query->where('donor_id', $donorId);
        }

        $donations = $query->orderByDesc('donation_date')
            ->paginate(15)
            ->withQueryString();

        $totalDonations = Donation::count();
        $totalBooksReceived = Donation::sum('total_books');
        $donors = Donor::orderBy('name')->get(['id', 'name']);

        return view('donations.index', compact('donations', 'totalDonations', 'totalBooksReceived', 'donors'));
    }

    public function create()
    {
        $donors = Donor::orderBy('name')->get();

        return view('donations.create', compact('donors'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'donor_id' => ['required', 'exists:donors,id'],
            'donation_date' => ['required', 'date'],
            'total_books' => ['required', 'integer', 'min:0'],
            'description' => ['nullable', 'string'],
        ]);

        $validated['received_by'] = auth()->id();

        $donation = Donation::create($validated);
        $donorName = $donation->donor->name;

        return redirect()->route('donations.show', $donation)
            ->with('success', "Donation from '{$donorName}' has been recorded.");
    }

    public function show(Donation $donation)
    {
        $donation->load(['donor', 'receivedByUser', 'bookCopies.book']);
        $schoolName = Setting::get('school_name', 'My Elementary School');

        return view('donations.show', compact('donation', 'schoolName'));
    }

    public function acknowledgment(Donation $donation)
    {
        $donation->load(['donor', 'receivedByUser', 'bookCopies.book']);
        $schoolName = Setting::get('school_name', 'My Elementary School');
        $schoolId = Setting::get('school_id', '');
        $schoolAddress = Setting::get('school_address', '');

        return view('print.acknowledgment-letter', compact('donation', 'schoolName', 'schoolId', 'schoolAddress'));
    }

    public function markAcknowledged(Donation $donation)
    {
        $donation->update([
            'acknowledgment_sent' => true,
            'acknowledgment_date' => now()->toDateString(),
        ]);

        return back()->with('success', 'Donation marked as acknowledged.');
    }
}
