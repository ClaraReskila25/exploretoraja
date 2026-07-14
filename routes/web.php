<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\CategoryController; 
use App\Http\Controllers\Admin\DestinationController;
use App\Http\Controllers\Admin\ArticleController;
use App\Http\Controllers\Admin\TourGuideController; 
use App\Http\Controllers\Admin\BookingController;
use App\Http\Controllers\Admin\PageController;
use App\Http\Controllers\HomeController;  
use Illuminate\Support\Facades\Route;

/*  
|--------------------------------------------------------------------------
| 1. Public Routes 
|--------------------------------------------------------------------------
*/

// PAGES
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/about', [HomeController::class, 'about'])->name('about');
Route::get('/contact', [HomeController::class, 'contact'])->name('contact');
Route::get('/faq', [HomeController::class, 'faq'])->name('faq');

// DESTINATIONS 
Route::get('/destinations', [HomeController::class, 'destinationsIndex'])->name('destinations.index');
Route::get('/destinations/category/{slug}', [DestinationController::class, 'category'])->name('destinations.category');
Route::get('/destinations/{id}', [HomeController::class, 'destinationsShow'])->name('destinations.show');

// ARTICLES
Route::get('/articles', [HomeController::class, 'articlesIndex'])->name('articles.index');
Route::get('/articles/category/{slug}', [HomeController::class, 'articlesCategory'])->name('articles.category');
Route::get('/articles/{slug}', [HomeController::class, 'articlesShow'])->name('articles.show');

// TOUR GUIDES 
Route::get('/tourGuides', [HomeController::class, 'tourGuidesIndex'])->name('tourGuides.index');
Route::get('/tourGuides/{id}', [HomeController::class, 'tourGuidesShow'])->name('tourGuides.show');

// FORM & PROSES BOOKING TOUR GUIDE 
Route::get('/tourGuides/{id}/book', [HomeController::class, 'tourGuidesBook'])->name('tourGuides.book');
Route::post('/tourGuides/{id}/book/store', [HomeController::class, 'tourGuidesBookStore'])->name('tourGuides.book.store');
Route::get('/booking/status', [HomeController::class, 'bookingStatus'])->name('booking.status');

/*
|--------------------------------------------------------------------------
| 2. Authenticated Routes 
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {

    // === USER PROFILE ROUTES ===
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::prefix('admin')->name('admin.')->group(function () {
        
        // DASHBOARD
        Route::get('/dashboard', [App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('dashboard');

        // CATEGORIES
        Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');
        Route::get('/categories/create', [CategoryController::class, 'create'])->name('categories.create');
        Route::post('/categories/store', [CategoryController::class, 'store'])->name('categories.store');
        Route::get('/categories/{id}/edit', [CategoryController::class, 'edit'])->name('categories.edit');
        Route::put('/categories/{id}/update', [CategoryController::class, 'update'])->name('categories.update');
        Route::delete('/categories/{id}/delete', [CategoryController::class, 'destroy'])->name('categories.destroy');

        // DESTINATIONS
        Route::get('/destinations', [DestinationController::class, 'index'])->name('destinations.index');
        Route::get('/destinations/create', [DestinationController::class, 'create'])->name('destinations.create');
        Route::post('/destinations/store', [DestinationController::class, 'store'])->name('destinations.store');
        Route::get('/destinations/{id}/edit', [DestinationController::class, 'edit'])->name('destinations.edit');
        Route::put('/destinations/{id}/update', [DestinationController::class, 'update'])->name('destinations.update');
        Route::delete('/destinations/{id}/delete', [DestinationController::class, 'destroy'])->name('destinations.destroy');

        // ARTICLES
        Route::get('/articles', [ArticleController::class, 'index'])->name('articles.index');
        Route::get('/articles/create', [ArticleController::class, 'create'])->name('articles.create');
        Route::post('/articles/store', [ArticleController::class, 'store'])->name('articles.store');
        Route::get('/articles/{id}/edit', [ArticleController::class, 'edit'])->name('articles.edit');
        Route::put('/articles/{id}/update', [ArticleController::class, 'update'])->name('articles.update');
        Route::delete('/articles/{id}/delete', [ArticleController::class, 'destroy'])->name('articles.destroy');

        // TOUR GUIDES
        Route::get('/tourGuides', [TourGuideController::class, 'index'])->name('tourGuides.index');
        Route::get('/tourGuides/create', [TourGuideController::class, 'create'])->name('tourGuides.create');
        Route::post('/tourGuides/store', [TourGuideController::class, 'store'])->name('tourGuides.store');
        Route::get('/tourGuides/{id}/edit', [TourGuideController::class, 'edit'])->name('tourGuides.edit');
        Route::put('/tourGuides/{id}/update', [TourGuideController::class, 'update'])->name('tourGuides.update');
        Route::delete('/tourGuides/{id}/delete', [TourGuideController::class, 'destroy'])->name('tourGuides.destroy');

        // BOOKING 
        Route::get('/bookings', [BookingController::class, 'index'])->name('bookings.index');
        Route::get('/bookings/{id}/edit', [BookingController::class, 'edit'])->name('bookings.edit');
        Route::put('/bookings/{id}', [BookingController::class, 'update'])->name('bookings.update');

        // PAGES MANAGEMENT
        Route::get('/pages', [PageController::class, 'index'])->name('pages.index');
        Route::get('/pages/create', [PageController::class, 'create'])->name('pages.create');
        Route::post('/pages/store', [PageController::class, 'store'])->name('pages.store');
        Route::get('/pages/{id}/edit', [PageController::class, 'edit'])->name('pages.edit');
        Route::put('/pages/{id}/update', [PageController::class, 'update'])->name('pages.update');
        Route::delete('/pages/{id}/delete', [PageController::class, 'destroy'])->name('pages.destroy');

    });

});

require __DIR__.'/auth.php';


