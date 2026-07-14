<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Destination;
use App\Models\TourGuide;
use App\Models\Booking;
use App\Models\Article; 

class DashboardController extends Controller
{
    public function index()
    {
        
        $totalDestinations = Destination::count();
        $totalTourGuides = TourGuide::count();
        
        
        $totalArticles = class_exists('App\Models\Article') ? Article::count() : 0;

        
        $totalRevenue = Booking::where('status', 'Confirmed')->sum('total_price');

        
        $statusCounts = [
            'Pending'   => Booking::where('status', 'Pending')->count(),
            'Confirmed' => Booking::where('status', 'Confirmed')->count(),
            'Cancelled' => Booking::where('status', 'Cancelled')->count(),
        ];

        
        $recentBookings = Booking::with('tourGuide')->latest()->take(5)->get();

        return view('admin.dashboard', compact(
            'totalDestinations',
            'totalTourGuides',
            'totalArticles',
            'totalRevenue',
            'statusCounts',
            'recentBookings'
        ));
    }
}