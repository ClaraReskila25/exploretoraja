<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TourGuide extends Model
{
    use HasFactory;

    
    protected $table = 'TOUR_GUIDE';

    protected $fillable = [
        'name',
        'age',
        'gender',
        'origin',
        'languages',
        'phone',
        'email',
        'price_per_day',
        'image',
        'bio',
    ];
    
    public function bookings()
    {
        return $this->hasMany(Booking::class, 'tour_guide_id');
    }
}