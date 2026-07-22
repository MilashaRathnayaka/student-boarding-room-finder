<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Models\Booking;
use App\Models\Student;
use App\Models\Boarding;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BookingModelTest extends TestCase
{
    public function test_booking_has_correct_fillable_fields()
    {
        $booking = new Booking();

        $this->assertEquals([
            'student_id',
            'boarding_id',
            'booking_date',
            'status',
        ], $booking->getFillable());
    }

    public function test_booking_belongs_to_student()
    {
        $booking = new Booking();

        $this->assertInstanceOf(
            BelongsTo::class,
            $booking->student()
        );

        $this->assertEquals(
            Student::class,
            $booking->student()->getRelated()::class
        );
    }

    public function test_booking_belongs_to_boarding()
    {
        $booking = new Booking();

        $this->assertInstanceOf(
            BelongsTo::class,
            $booking->boarding()
        );

        $this->assertEquals(
            Boarding::class,
            $booking->boarding()->getRelated()::class
        );
    }
}