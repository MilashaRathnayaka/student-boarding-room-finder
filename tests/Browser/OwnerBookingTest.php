<?php

namespace Tests\Browser;

use App\Models\Booking;
use Laravel\Dusk\Browser;
use Tests\DuskTestCase;

class OwnerBookingTest extends DuskTestCase
{
    private function resetBookingStatus(): void
    {
        Booking::where('student_id', 1)
            ->where('boarding_id', 1)
            ->update([
                'status' => 'pending'
            ]);
    }


    // ========================================
    // TEST 01 - VIEW PENDING BOOKING REQUEST
    // ========================================

    public function test_owner_can_view_pending_booking_request(): void
    {
        $this->resetBookingStatus();

        $this->browse(function (Browser $browser) {

            $browser->visit('/owner/login')
                    ->type('email', 'duskowner@test.com')
                    ->type('password', 'Test1234')
                    ->press('Login as Owner')
                    ->waitForLocation('/owner/dashboard');

            $browser->visit('/owner/bookings')
                    ->waitForText('Dusk Green Residence', 10)
                    ->assertSee('Dusk Green Residence')
                    ->assertSee('Dusk Test Student')
                    ->assertSee('Pending');
        });
    }


    // ========================================
    // TEST 02 - APPROVE BOOKING REQUEST
    // ========================================

    public function test_owner_can_approve_booking_request(): void
    {
        $this->resetBookingStatus();

        $this->browse(function (Browser $browser) {

            $browser->visit('/owner/login')
                    ->type('email', 'duskowner@test.com')
                    ->type('password', 'Test1234')
                    ->press('Login as Owner')
                    ->waitForLocation('/owner/dashboard');

            $browser->visit('/owner/bookings')
                    ->waitForText('Dusk Green Residence', 10)
                    ->assertSee('Pending');

            $browser->clickLink('Approve')
                    ->waitForText(
                        'Booking Approved Successfully.',
                        10
                    )
                    ->assertSee(
                        'Booking Approved Successfully.'
                    )
                    ->assertSee('Approved')
                    ->assertSee('Completed');
        });

        // Restore for next test
        $this->resetBookingStatus();
    }


    // ========================================
    // TEST 03 - REJECT BOOKING REQUEST
    // ========================================

    public function test_owner_can_reject_booking_request(): void
    {
        $this->resetBookingStatus();

        $this->browse(function (Browser $browser) {

            $browser->visit('/owner/login')
                    ->type('email', 'duskowner@test.com')
                    ->type('password', 'Test1234')
                    ->press('Login as Owner')
                    ->waitForLocation('/owner/dashboard');

            $browser->visit('/owner/bookings')
                    ->waitForText('Dusk Green Residence', 10)
                    ->assertSee('Pending');

            $browser->clickLink('Reject')
                    ->waitForText(
                        'Booking Rejected Successfully.',
                        10
                    )
                    ->assertSee(
                        'Booking Rejected Successfully.'
                    )
                    ->assertSee('Rejected')
                    ->assertSee('Completed');
        });

        // Restore original test state
        $this->resetBookingStatus();
    }
}