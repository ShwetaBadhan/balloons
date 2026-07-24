<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    /**
     * Display a listing of the resource (Admin View).
     */
    public function index()
    {
        // Eager load 'category' to prevent N+1 queries
        $bookings = Booking::with('category')
                           ->orderBy('created_at', 'desc')
                           ->paginate(15);

        return view('backend.pages.bookings.index', compact('bookings'));
    }

    /**
     * Store a newly created resource in storage (Public Form Submission).
     */
   public function store(Request $request)
{
    $validated = $request->validate([
        'category_id'  => 'nullable|exists:categories,id',
        'name'         => 'required|string|max:255',
        'phone'        => 'required|string|regex:/^[0-9]{10}$/',
        'event_date'   => 'required|date|after_or_equal:today',
        'address'      => 'required|string|max:500',
        'package'      => 'required|in:Starter Setup,Premium Setup,Luxury Experience',
    ]);

    Booking::create([
        'name'         => $validated['name'],
        'phone'        => $validated['phone'],
        'event_date'   => $validated['event_date'],
        'address'      => $validated['address'],
        'package'      => $validated['package'],
        'category_id'  => $validated['category_id'],
        'status'       => 'pending',
    ]);

    // Agar request AJAX hai, toh JSON response bhejo (Page reload nahi hoga)
    if ($request->ajax() || $request->wantsJson()) {
        return response()->json([
            'success' => true,
            'message' => 'Your booking has been confirmed successfully! We will contact you shortly.'
        ]);
    }

    // Fallback: Agar JS disabled hai, toh normal redirect
    return redirect()->back()->with('success', 'Your booking has been confirmed successfully! We will contact you shortly.');
}

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Booking $booking)
    {
        // Return your edit view here
        return view('backend.pages.bookings.edit', compact('booking'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Booking $booking)
    {
        $booking->delete();
        return redirect()->route('bookings.index')->with('success', 'Booking lead deleted successfully.');
    }
}