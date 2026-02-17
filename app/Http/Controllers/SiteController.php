<?php

namespace App\Http\Controllers;

use App\Models\Inquiry;
use App\Models\Vehicle;

class SiteController extends Controller
{
    public function home()
    {
        $featured = Vehicle::where('is_featured', true)->where('status', 'available')->orderBy('sort_order')->take(3)->get();
        $stats = [
            'vehicles' => Vehicle::where('status', 'available')->count(),
            'sold' => Vehicle::where('status', 'sold')->count(),
            'makes' => Vehicle::distinct('make')->count('make'),
        ];
        return view('home', compact('featured', 'stats'));
    }

    public function inventory()
    {
        $vehicles = Vehicle::where('status', 'available')->orderBy('sort_order')->get();
        $makes = Vehicle::where('status', 'available')->distinct()->pluck('make')->sort()->values();
        $bodyStyles = Vehicle::where('status', 'available')->distinct()->pluck('body_style')->sort()->values();
        return view('inventory', compact('vehicles', 'makes', 'bodyStyles'));
    }

    public function vehicle(Vehicle $vehicle)
    {
        $related = Vehicle::where('id', '!=', $vehicle->id)
            ->where('status', 'available')
            ->where(function ($q) use ($vehicle) {
                $q->where('body_style', $vehicle->body_style)
                  ->orWhere('make', $vehicle->make);
            })
            ->take(3)
            ->get();
        return view('vehicle', compact('vehicle', 'related'));
    }

    public function contact()
    {
        return view('contact');
    }

    public function storeInquiry()
    {
        $validated = request()->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:50',
            'vehicle_id' => 'nullable|exists:vehicles,id',
            'type' => 'required|string',
            'message' => 'nullable|string|max:2000',
        ]);

        Inquiry::create($validated);

        return back()->with('success', 'Thank you for your inquiry. We\'ll be in touch shortly.');
    }

    public function about()
    {
        return view('about');
    }
}
