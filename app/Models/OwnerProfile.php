<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OwnerProfile extends Model
{
    protected $fillable = [
        'user_id',
        'full_name',
        'phone',
        'nic_number',
        'profile_image',
        'address',
        'district_id',
        'verification_status',
    ];

    // Owner profile belongs to a user
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Owner profile belongs to a district
    public function district(): BelongsTo
    {
        return $this->belongsTo(District::class);
    }
}
