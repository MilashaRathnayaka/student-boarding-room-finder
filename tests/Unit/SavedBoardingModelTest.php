<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Models\SavedBoarding;
use App\Models\Student;
use App\Models\Boarding;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SavedBoardingModelTest extends TestCase
{
    public function test_saved_boarding_has_correct_fillable_fields()
    {
        $saved = new SavedBoarding();

        $this->assertEquals([
            'student_id',
            'boarding_id',
        ], $saved->getFillable());
    }

    public function test_saved_boarding_belongs_to_student()
    {
        $saved = new SavedBoarding();

        $this->assertInstanceOf(
            BelongsTo::class,
            $saved->student()
        );

        $this->assertEquals(
            Student::class,
            $saved->student()->getRelated()::class
        );
    }

    public function test_saved_boarding_belongs_to_boarding()
    {
        $saved = new SavedBoarding();

        $this->assertInstanceOf(
            BelongsTo::class,
            $saved->boarding()
        );

        $this->assertEquals(
            Boarding::class,
            $saved->boarding()->getRelated()::class
        );
    }
}