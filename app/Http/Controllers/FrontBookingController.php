<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Booking;
use App\Models\TourGuide;
use Carbon\Carbon;

class FrontBookingController extends Controller
{
    public function store(Request $request, $id)
    {
        
        $request->validate([
            'customer_name'  => 'required|string|max:255',
            'customer_phone' => 'required|string|max:20',
            'customer_email' => 'required|email|max:255',
            'start_date'     => 'required|date|after_or_equal:today',
            'end_date'       => 'required|date|after_or_equal:start_date',
        ]);

        $tourGuide = TourGuide::findOrFail($id);
        $startDate = Carbon::parse($request->start_date);
        $endDate = Carbon::parse($request->end_date);
        $totalDays = $startDate->diffInDays($endDate) + 1; 
        $totalPrice = $totalDays * $tourGuide->price; 

        Booking::create([
            'tour_guide_id'  => $tourGuide->id,
            'customer_name'  => $request->customer_name,
            'customer_phone' => $request->customer_phone,
            'customer_email' => $request->customer_email,
            'start_date'     => $request->start_date,
            'end_date'       => $request->end_date,
            'total_days'     => $totalDays,
            'total_price'    => $totalPrice,
            'status'         => 'Pending', 
        ]);

       
        return redirect()->back()->with('success', 'Booking berhasil diajukan! Admin akan segera memproses pesanan Anda.');
    }
}