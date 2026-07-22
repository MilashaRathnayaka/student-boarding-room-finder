<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Models\Student;
use App\Models\Booking;
use App\Models\Review;

class StudentModelTest extends TestCase
{
    /** @test */
    public function student_has_correct_fillable_fields()
    {
        $student = new Student();

        $this->assertEquals([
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
        ], $student->getFillable());
    }

    /** @test */
    public function student_has_many_bookings()
    {
        $student = new Student();

        $this->assertInstanceOf(
            \Illuminate\Database\Eloquent\Relations\HasMany::class,
            $student->bookings()
        );

        $this->assertEquals(
            Booking::class,
            $student->bookings()->getRelated()::class
        );
    }

    /** @test */
    public function student_has_many_reviews()
    {
        $student = new Student();

        $this->assertInstanceOf(
            \Illuminate\Database\Eloquent\Relations\HasMany::class,
            $student->reviews()
        );

        $this->assertEquals(
            Review::class,
            $student->reviews()->getRelated()::class
        );
    }
}