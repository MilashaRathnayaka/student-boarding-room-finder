<?php

namespace Tests\Browser;

use Laravel\Dusk\Browser;
use Tests\DuskTestCase;

class BookingTest extends DuskTestCase
{
    public function test_student_can_send_booking_request(): void
    {
        $this->browse(function (Browser $browser) {

            $browser->visit('/student/login')
                    ->type('email', 'duskstudent@test.com')
                    ->type('password', 'Test1234')
                    ->press('Login as Student')
                    ->waitForLocation('/student/dashboard');

            $browser->visit('/boardings/1')
                    ->waitForText('Dusk Green Residence')
                    ->assertSee('Dusk Green Residence');

            $browser->press('Book Now')
                    ->pause(1500);
        });
    }


    public function test_student_cannot_send_duplicate_booking_request(): void
    {
        $this->browse(function (Browser $browser) {

            $browser->visit('/student/login')
                    ->type('email', 'duskstudent@test.com')
                    ->type('password', 'Test1234')
                    ->press('Login as Student')
                    ->waitForLocation('/student/dashboard');

            $browser->visit('/boardings/1')
                    ->waitForText('Dusk Green Residence')
                    ->assertSee('Dusk Green Residence');

            $browser->press('Book Now')
                    ->waitForText('You have already requested this boarding.')
                    ->assertSee('You have already requested this boarding.');
        });
    }
}