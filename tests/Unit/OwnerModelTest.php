<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Models\Owner;

class OwnerModelTest extends TestCase
{
    public function test_owner_has_correct_fillable_fields()
    {
        $owner = new Owner();

        $this->assertEquals([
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
        ], $owner->getFillable());
    }
}