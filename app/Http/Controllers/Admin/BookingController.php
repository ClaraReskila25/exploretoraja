<?php

namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Booking; 
use App\Models\TourGuide; 
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function index()
    {
        
        $bookings = Booking::with(['tourGuide'])->orderBy('id', 'desc')->get();
        
        return view('admin.bookings.index', compact('bookings'));
    }

    public function edit($id)
    {
        $booking = Booking::with(['tourGuide'])->findOrFail($id);
        return view('admin.bookings.edit', compact('booking'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:Pending,Confirmed,Cancelled'
        ]);

        $booking = Booking::findOrFail($id);
        
        $booking->update([
            'status' => ucfirst(strtolower($request->status)) 
        ]);

        return redirect()->route('admin.bookings.index')->with('success', 'Status pesanan berhasil diperbarui!');
    }
}