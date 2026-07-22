<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Boarding extends Model
{
    protected $fillable = [

        'owner_id',
        'boarding_name',
        'owner_name',
        'email',
        'phone',
        'location',
        'price',
        'available_rooms',
        'description',
        'facilities',
        'image',
        'status',

    ];

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

    public function owner()
    {
        return $this->belongsTo(Owner::class);
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }
}