<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Models\Boarding;
use App\Models\Owner;
use App\Models\Booking;
use App\Models\Review;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class BoardingModelTest extends TestCase
{
    public function test_boarding_has_correct_fillable_fields()
    {
        $boarding = new Boarding();

        $this->assertEquals([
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
        ], $boarding->getFillable());
    }

    public function test_boarding_belongs_to_owner()
    {
        $boarding = new Boarding();

        $this->assertInstanceOf(
            BelongsTo::class,
            $boarding->owner()
        );

        $this->assertEquals(
            Owner::class,
            $boarding->owner()->getRelated()::class
        );
    }

    public function test_boarding_has_many_bookings()
    {
        $boarding = new Boarding();

        $this->assertInstanceOf(
            HasMany::class,
            $boarding->bookings()
        );

        $this->assertEquals(
            Booking::class,
            $boarding->bookings()->getRelated()::class
        );
    }

    public function test_boarding_has_many_reviews()
    {
        $boarding = new Boarding();

        $this->assertInstanceOf(
            HasMany::class,
            $boarding->reviews()
        );

        $this->assertEquals(
            Review::class,
            $boarding->reviews()->getRelated()::class
        );
    }
}