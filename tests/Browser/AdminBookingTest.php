<?php

namespace Tests\Browser;

use App\Models\Student;
use App\Models\Boarding;
use App\Models\Booking;
use Laravel\Dusk\Browser;
use Tests\DuskTestCase;

class AdminBookingTest extends DuskTestCase
{
    // ========================================
    // PREPARE BOOKING TEST DATA
    // ========================================

    private function prepareBookingData(): Booking
    {
        // RESTORE TEST STUDENT
        $student = Student::where('id', 1)->firstOrFail();

        $student->update([
            'full_name' => 'Dusk Test Student',
            'email' => 'duskstudent@test.com',
            'phone' => '0771234567',
            'university' => 'ATI Anuradhapura',
            'course' => 'HNDIT'
        ]);


        // ENSURE APPROVED BOARDING EXISTS
        $boarding = Boarding::updateOrCreate(
            [
                'boarding_name' => 'Dusk Booking Residence'
            ],
            [
                'owner_id' => 1,
                'owner_name' => 'Dusk Test Owner',
                'email' => 'duskowner@test.com',
                'phone' => '0777654321',
                'location' => 'Anuradhapura',
                'price' => 17500,
                'available_rooms' => 4,
                'description' => 'Boarding used for Dusk booking tests',
                'facilities' => 'Parking, Fan, Electricity',
                'image' => null,
                'status' => 'approved'
            ]
        );


        // ENSURE TEST BOOKING EXISTS
        $booking = Booking::updateOrCreate(
            [
                'student_id' => $student->id,
                'boarding_id' => $boarding->id
            ],
            [
                'booking_date' => '2026-07-10',
                'status' => 'pending'
            ]
        );

        return $booking;
    }


    // ========================================
    // TEST 01 - VIEW BOOKINGS LIST
    // ========================================

    public function test_admin_can_view_bookings_list(): void
    {
        $this->prepareBookingData();

        $this->browse(function (Browser $browser) {

            // ADMIN LOGIN
            $browser->visit('/admin/login')
                    ->type('username', 'duskadmin')
                    ->type('password', 'Test1234')
                    ->press('Access Admin Dashboard')
                    ->waitForLocation('/admin/dashboard');

            // OPEN BOOKINGS PAGE
            $browser->visit('/admin/bookings')
                    ->waitForText('Bookings', 10)
                    ->assertSee('Bookings')
                    ->assertSee('Student')
                    ->assertSee('Boarding')
                    ->assertSee('Booking Date')
                    ->assertSee('Status')
                    ->assertSee('Action')
                    ->assertSee('Dusk Test Student')
                    ->assertSee('Dusk Booking Residence')
                    ->assertSee('View');
        });
    }


    // ========================================
    // TEST 02 - VIEW BOOKING DETAILS
    // ========================================

    public function test_admin_can_view_booking_details(): void
    {
        $booking = $this->prepareBookingData();

        $this->browse(function (Browser $browser) use ($booking) {

            // ADMIN LOGIN
            $browser->visit('/admin/login')
                    ->type('username', 'duskadmin')
                    ->type('password', 'Test1234')
                    ->press('Access Admin Dashboard')
                    ->waitForLocation('/admin/dashboard');

            // OPEN EXACT BOOKING DETAILS PAGE
            $browser->visit('/admin/bookings/' . $booking->id)
                    ->waitForText('Booking Details', 10)
                    ->assertSee('Booking Details')
                    ->assertSee('Student Information')
                    ->assertSee('Boarding Information')
                    ->assertSee('Student Name')
                    ->assertSee('Dusk Test Student')
                    ->assertSee('Email')
                    ->assertSee('Phone')
                    ->assertSee('University')
                    ->assertSee('Boarding Name')
                    ->assertSee('Dusk Booking Residence')
                    ->assertSee('Owner Name')
                    ->assertSee('Location')
                    ->assertSee('Price')
                    ->assertSee('Booking Date')
                    ->assertSee('Back to Bookings');
        });
    }
}