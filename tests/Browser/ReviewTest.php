<?php

namespace Tests\Browser;

use App\Models\Review;
use App\Models\Student;
use Laravel\Dusk\Browser;
use Tests\DuskTestCase;

class ReviewTest extends DuskTestCase
{
    // ========================================
    // GET TEST STUDENT ID
    // ========================================

    private function getStudent(): Student
    {
        return Student::where(
            'email',
            'duskstudent@test.com'
        )->firstOrFail();
    }


    // ========================================
    // DELETE OLD TEST REVIEW
    // ========================================

    private function deleteTestReview(): void
    {
        $student = $this->getStudent();

        Review::where('student_id', $student->id)
              ->where('boarding_id', 1)
              ->delete();
    }


    // ========================================
    // TEST 01 - SUBMIT REVIEW
    // ========================================

    public function test_student_can_submit_review(): void
    {
        // REMOVE OLD REVIEW BEFORE TEST
        $this->deleteTestReview();

        $this->browse(function (Browser $browser) {

            $browser->visit('/student/login')
                    ->type('email', 'duskstudent@test.com')
                    ->type('password', 'Test1234')
                    ->press('Login as Student')
                    ->waitForLocation('/student/dashboard');

            $browser->visit('/boardings/1')
                    ->waitForText('Leave Your Review', 10)
                    ->select('rating', '5')
                    ->type(
                        'comment',
                        'Excellent boarding place for students.'
                    )
                    ->press('Submit Review')
                    ->waitForText(
                        'Review submitted successfully!',
                        10
                    )
                    ->assertSee(
                        'Review submitted successfully!'
                    )
                    ->assertSee(
                        'Excellent boarding place for students.'
                    );
        });
    }


    // ========================================
    // TEST 02 - DUPLICATE REVIEW
    // ========================================

    public function test_student_cannot_submit_duplicate_review(): void
    {
        $student = $this->getStudent();

        // MAKE SURE FIRST REVIEW EXISTS
        Review::updateOrCreate(
            [
                'student_id' => $student->id,
                'boarding_id' => 1
            ],
            [
                'rating' => 5,
                'comment' => 'Original Dusk Test Review'
            ]
        );

        $this->browse(function (Browser $browser) {

            $browser->visit('/student/login')
                    ->type('email', 'duskstudent@test.com')
                    ->type('password', 'Test1234')
                    ->press('Login as Student')
                    ->waitForLocation('/student/dashboard');

            $browser->visit('/boardings/1')
                    ->waitForText('Leave Your Review', 10)
                    ->select('rating', '4')
                    ->type(
                        'comment',
                        'This is a second review attempt.'
                    )
                    ->press('Submit Review')
                    ->waitForText(
                        'You have already submitted a review for this boarding.',
                        10
                    )
                    ->assertSee(
                        'You have already submitted a review for this boarding.'
                    );
        });
    }


    // ========================================
    // TEST 03 - EMPTY RATING
    // ========================================

    public function test_review_rejects_empty_rating(): void
    {
        // REMOVE EXISTING REVIEW
        $this->deleteTestReview();

        $this->browse(function (Browser $browser) {

            $browser->visit('/student/login')
                    ->type('email', 'duskstudent@test.com')
                    ->type('password', 'Test1234')
                    ->press('Login as Student')
                    ->waitForLocation('/student/dashboard');

            $browser->visit('/boardings/1')
                    ->waitForText('Leave Your Review', 10)
                    ->type(
                        'comment',
                        'Testing review without rating.'
                    )
                    ->press('Submit Review')
                    ->pause(1000)
                    ->assertPathIs('/boardings/1');
        });
    }


    // ========================================
    // TEST 04 - EMPTY COMMENT
    // ========================================

    public function test_review_rejects_empty_comment(): void
    {
        // REMOVE EXISTING REVIEW
        $this->deleteTestReview();

        $this->browse(function (Browser $browser) {

            $browser->visit('/student/login')
                    ->type('email', 'duskstudent@test.com')
                    ->type('password', 'Test1234')
                    ->press('Login as Student')
                    ->waitForLocation('/student/dashboard');

            $browser->visit('/boardings/1')
                    ->waitForText('Leave Your Review', 10)
                    ->select('rating', '5')
                    ->press('Submit Review')
                    ->pause(1000)
                    ->assertPathIs('/boardings/1');
        });
    }
}