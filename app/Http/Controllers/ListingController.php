<?php

namespace App\Http\Controllers;

use App\Models\Listing;
use Illuminate\Http\Request;
use Inertia\Inertia;

class ListingController extends Controller
{
    public function index()
    {
        $listings = Listing::with('user')->latest()->get();
        return Inertia::render('Dashboard', [
            'listings' => $listings
        ]);
    }

    public function create()
    {
        return Inertia::render('Listings/Create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'location' => 'required|string|max:255',
            'rooms' => 'required|integer|min:1',
        ]);

        $request->user()->listings()->create($validated);

        return redirect()->route('dashboard')->with('success', 'Listing created successfully!');
    }

    public function destroy(Listing $listing)
    {

        $listing->delete();

        return redirect()->route('dashboard')->with('success', 'Listing deleted successfully!');
    }
}