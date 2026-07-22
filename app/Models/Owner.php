<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Owner extends Model
{
    protected $fillable = [

        'full_name',
        'email',
        'phone',
        'nic',
        'address',

        'username',
        'password',

        'gn_certificate',
        'residence_certificate',
        'police_report',

        'status',

    ];
}