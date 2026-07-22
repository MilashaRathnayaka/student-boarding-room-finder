<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
   protected $fillable = [

    'student_id',
    'full_name',
    'email',
    'phone',
    'nic',
    'gender',
    'university',
    'course',
    'address',
    'username',
    'password',

];
        public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

}