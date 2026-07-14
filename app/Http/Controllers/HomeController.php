<?php

namespace App\Http\Controllers;
use App\Models\Page;
use App\Models\Destination;
use App\Models\TourGuide;
use App\Models\Article;
use App\Models\Booking; 
use App\Models\Category;
use Illuminate\Support\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB; 

class HomeController extends Controller
{
   
    public function index()
    {
        $page = Page::where('slug', 'home')->firstOrFail();
        $destinations = Destination::latest()->take(3)->get();
        $tourGuides = TourGuide::latest()->take(3)->get();
        $articles = Article::with('category')->latest()->take(3)->get();
        
        return view('frontend.pages.home', compact('destinations', 'tourGuides', 'articles', 'page'));
    }

    
    public function about()
    {
        $page = Page::where('slug', 'about')->firstOrFail();
        return view('frontend.pages.about', compact('page'));
    }

    
    public function contact()
    {
        $page = Page::where('slug', 'contact')->firstOrFail();
        return view('frontend.pages.contact', compact('page'));
    }

   
    public function faq()
    {
        $page = Page::where('slug', 'faq')->firstOrFail();
        return view('frontend.pages.faq', compact('page'));
    }

  
    public function destinationsIndex()
    {
        $destinations = Destination::with('category')->latest()->get();
        return view('frontend.destinations.index', compact('destinations'));
    }

    public function destinationsShow($id)
    {
        $destination = Destination::with('category')->findOrFail($id);
        return view('frontend.destinations.show', compact('destination'));
    }

    
    public function articlesIndex()
    {
        $page = Page::where('slug', 'articles')->first(); 
        $articles = Article::with('category')->latest()->paginate(9); 
        return view('frontend.articles.index', compact('page', 'articles'));
    }

    public function articlesCategory($slug)
    {
       
        $category = Category::where('slug', $slug)->firstOrFail();

        $articles = Article::where('category_id', $category->id)
            ->with('category')
            ->latest()
            ->paginate(9);

        return view('frontend.articles.category', compact('category', 'articles'));
    }

    public function articlesShow($slugOrId)
    {
        $query = Article::with('category');

        if (is_numeric($slugOrId)) {
            $article = $query->where('id', $slugOrId)->firstOrFail();
        } else {
            $article = $query->where('slug', $slugOrId)->firstOrFail();
        }

        $article->increment('views');

        return view('frontend.articles.show', compact('article'));
    }

    
    public function tourGuidesIndex()
    {
        $tourGuides = TourGuide::latest()->get();
        return view('frontend.tour-guides.index', compact('tourGuides'));
    }

    public function tourGuidesShow($id)
    {
        $tourGuide = TourGuide::findOrFail($id);
        $destinations = Destination::latest()->get();
        return view('frontend.tour-guides.show', compact('tourGuide', 'destinations'));
    }

    public function tourGuidesBook($id)
    {
        $tourGuide = TourGuide::findOrFail($id);
        $destinations = Destination::latest()->get(); 
        return view('frontend.tour-guides.book', compact('tourGuide', 'destinations'));
    }

    public function tourGuidesBookStore(Request $request, $id)
    {
        $request->validate([
            'customer_name'    => 'required|string|max:255',
            'customer_phone'   => 'required|string|max:20',
            'customer_email'   => 'required|email|max:255',
            'destination_name' => 'required|string', 
            'start_date'       => 'required|date|after_or_equal:today',
            'end_date'         => 'required|date|after_or_equal:start_date',
            'participants'     => 'required|numeric|min:1', 
            'pickup_location'  => 'required|string|max:255', 
            'payment_method'   => 'required|string', 
        ]);

        $tourGuide = TourGuide::findOrFail($id);

        $startDate = new \DateTime($request->start_date);
        $endDate = new \DateTime($request->end_date);
        $interval = $startDate->diff($endDate);
        $totalDays = $interval->days + 1;

        $totalPrice = $totalDays * $tourGuide->price_per_day;

        DB::statement("ALTER SESSION SET NLS_DATE_FORMAT = 'YYYY-MM-DD HH24:MI:SS'");
        DB::statement("ALTER SESSION SET NLS_TIMESTAMP_FORMAT = 'YYYY-MM-DD HH24:MI:SS'");

        
        $booking = Booking::create([
            'customer_name'      => $request->customer_name,
            'customer_phone'     => $request->customer_phone,
            'customer_email'     => $request->customer_email,
            'destination_name'   => $request->destination_name, 
            'tour_guide_id'      => $tourGuide->id, 
            'start_date'         => Carbon::parse($request->start_date)->format('Y-m-d H:i:s'),
            'end_date'           => Carbon::parse($request->end_date)->format('Y-m-d H:i:s'),
            'total_days'         => $totalDays,
            'total_price'        => $totalPrice,
            'total_participants' => $request->participants, 
            'pickup_location'    => $request->pickup_location, 
            'payment_method'     => $request->payment_method, 
            'status'             => 'Pending', 
        ]);

        
        session(['booking_id' => $booking->id]);

        return redirect()->route('booking.status');
    }

   
    public function bookingStatus()
    {
        
        $bookingId = session('booking_id');

        
        if (!$bookingId) {
            return redirect()->route('home')->with('error', 'Tidak ada data reservasi yang ditemukan. Silakan lakukan pemesanan terlebih dahulu.');
        }

        
        $booking = Booking::with('tourGuide')->findOrFail($bookingId);

        return view('frontend.bookings.status', compact('booking'));
    }
}