<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SavedBoarding extends Model
{
    protected $fillable = [
        'student_id',
        'boarding_id',
    ];

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function boarding()
    {
        return $this->belongsTo(Boarding::class);
    }
}