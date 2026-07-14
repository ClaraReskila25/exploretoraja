<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Page extends Model
{
    use HasFactory;

    protected $fillable = ['slug', 'title', 'banner', 'content', 'extras'];


    protected $casts = [
        'content' => 'array', 
        'extras'  => 'array',
    ];
}