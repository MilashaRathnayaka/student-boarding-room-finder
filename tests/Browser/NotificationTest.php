<?php

namespace Tests\Browser;

use Laravel\Dusk\Browser;
use Tests\DuskTestCase;

class NotificationTest extends DuskTestCase
{
    public function test_student_can_view_booking_approved_notification(): void
    {
        $this->browse(function (Browser $browser) {

            // Student Login
            $browser->visit('/student/login')
                    ->type('email', 'duskstudent@test.com')
                    ->type('password', 'Test1234')
                    ->press('Login as Student')
                    ->waitForLocation('/student/dashboard');

            // Open Notifications Page
            $browser->visit('/student/notifications')
                    ->waitForText('Booking Approved')
                    ->assertSee('Booking Approved')
                    ->assertSee('Dusk Green Residence')
                    ->assertSee(
                        'Your booking request for Dusk Green Residence has been approved.'
                    );
        });
    }

    public function test_student_can_view_booking_rejected_notification(): void
{
    $this->browse(function (Browser $browser) {

        $browser->visit('/student/login')
                ->type('email', 'duskstudent@test.com')
                ->type('password', 'Test1234')
                ->press('Login as Student')
                ->waitForLocation('/student/dashboard');

        $browser->visit('/student/notifications')
                ->waitForText('Booking Rejected')
                ->assertSee('Booking Rejected')
                ->assertSee('Dusk Green Residence')
                ->assertSee(
                    'Your booking request for Dusk Green Residence has been rejected.'
                );
    });
}
}