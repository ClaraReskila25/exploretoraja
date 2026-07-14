<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    use HasFactory;

   
    protected $table = 'BOOKINGS';

protected $fillable = [
    'tour_guide_id',
    'destination_name',
    'customer_name',
    'customer_email',
    'customer_phone',
    'start_date',
    'end_date',
    'total_days',
    'participants',
    'pickup_location',
    'total_price',
    'payment_method',
    'status'
];

    public function tourGuide()
    {
        return $this->belongsTo(TourGuide::class, 'tour_guide_id');
    }
}