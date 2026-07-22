<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Models\Review;
use App\Models\Student;
use App\Models\Boarding;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ReviewModelTest extends TestCase
{
    public function test_review_has_correct_fillable_fields()
    {
        $review = new Review();

        $this->assertEquals([
            'student_id',
            'boarding_id',
            'rating',
            'comment',
        ], $review->getFillable());
    }

    public function test_review_belongs_to_student()
    {
        $review = new Review();

        $this->assertInstanceOf(
            BelongsTo::class,
            $review->student()
        );

        $this->assertEquals(
            Student::class,
            $review->student()->getRelated()::class
        );
    }

    public function test_review_belongs_to_boarding()
    {
        $review = new Review();

        $this->assertInstanceOf(
            BelongsTo::class,
            $review->boarding()
        );

        $this->assertEquals(
            Boarding::class,
            $review->boarding()->getRelated()::class
        );
    }
}