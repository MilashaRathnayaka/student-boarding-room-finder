<?php

namespace Tests\Browser;

use App\Models\Boarding;
use Laravel\Dusk\Browser;
use Tests\DuskTestCase;

class AdminBoardingTest extends DuskTestCase
{
    // ========================================
    // TEST 01 - VIEW PENDING BOARDING
    // ========================================

    public function test_admin_can_view_pending_boarding(): void
    {
        // ENSURE TEST DATA EXISTS
        Boarding::updateOrCreate(
            [
                'boarding_name' => 'Dusk Pending Residence'
            ],
            [
                'owner_id' => 1,
                'owner_name' => 'Dusk Test Owner',
                'email' => 'duskowner@test.com',
                'phone' => '0777654321',
                'location' => 'Anuradhapura',
                'price' => 17500,
                'available_rooms' => 4,
                'description' => 'Pending boarding for admin Dusk testing',
                'facilities' => 'Parking, Fan, Electricity',
                'image' => null,
                'status' => 'pending'
            ]
        );

        $this->browse(function (Browser $browser) {

            // ADMIN LOGIN
            $browser->visit('/admin/login')
                    ->type('username', 'duskadmin')
                    ->type('password', 'Test1234')
                    ->press('Access Admin Dashboard')
                    ->waitForLocation('/admin/dashboard');

            // OPEN PENDING BOARDINGS
            $browser->visit('/admin/pending-boardings')
                    ->waitForText('Pending Boardings', 10)
                    ->assertSee('Pending Boardings')
                    ->assertSee('Dusk Pending Residence')
                    ->assertSee('Dusk Test Owner')
                    ->assertSee('Anuradhapura')
                    ->assertSee('17,500.00')
                    ->assertSee('View')
                    ->assertSee('Approve')
                    ->assertSee('Reject');
        });
    }


    // ========================================
    // TEST 02 - APPROVE PENDING BOARDING
    // ========================================

    public function test_admin_can_approve_pending_boarding(): void
    {
        // RESET BOARDING TO PENDING BEFORE TEST
        Boarding::updateOrCreate(
            [
                'boarding_name' => 'Dusk Pending Residence'
            ],
            [
                'owner_id' => 1,
                'owner_name' => 'Dusk Test Owner',
                'email' => 'duskowner@test.com',
                'phone' => '0777654321',
                'location' => 'Anuradhapura',
                'price' => 17500,
                'available_rooms' => 4,
                'description' => 'Pending boarding for admin Dusk testing',
                'facilities' => 'Parking, Fan, Electricity',
                'image' => null,
                'status' => 'pending'
            ]
        );

        $this->browse(function (Browser $browser) {

            // ADMIN LOGIN
            $browser->visit('/admin/login')
                    ->type('username', 'duskadmin')
                    ->type('password', 'Test1234')
                    ->press('Access Admin Dashboard')
                    ->waitForLocation('/admin/dashboard');

            // APPROVE BOARDING
            $browser->visit('/admin/pending-boardings')
                    ->waitForText('Dusk Pending Residence', 10)
                    ->assertSee('Dusk Pending Residence')
                    ->clickLink('Approve')
                    ->pause(1000)
                    ->assertDontSee('Dusk Pending Residence');
        });
    }


    // ========================================
    // TEST 03 - REJECT PENDING BOARDING
    // ========================================

    public function test_admin_can_reject_pending_boarding(): void
    {
        // CREATE OR RESET REJECT TEST BOARDING
        Boarding::updateOrCreate(
            [
                'boarding_name' => 'Dusk Reject Residence'
            ],
            [
                'owner_id' => 1,
                'owner_name' => 'Dusk Test Owner',
                'email' => 'duskowner@test.com',
                'phone' => '0777654321',
                'location' => 'Kurunegala',
                'price' => 16000,
                'available_rooms' => 2,
                'description' => 'Pending boarding for admin reject testing',
                'facilities' => 'Fan, Water Supply, Electricity',
                'image' => null,
                'status' => 'pending'
            ]
        );

        $this->browse(function (Browser $browser) {

            // ADMIN LOGIN
            $browser->visit('/admin/login')
                    ->type('username', 'duskadmin')
                    ->type('password', 'Test1234')
                    ->press('Access Admin Dashboard')
                    ->waitForLocation('/admin/dashboard');

            // REJECT BOARDING
            $browser->visit('/admin/pending-boardings')
                    ->waitForText('Dusk Reject Residence', 10)
                    ->assertSee('Dusk Reject Residence')
                    ->clickLink('Reject')
                    ->pause(1000)
                    ->assertDontSee('Dusk Reject Residence');
        });
    }


    // ========================================
    // TEST 04 - VIEW APPROVED BOARDINGS
    // ========================================

    public function test_admin_can_view_approved_boardings(): void
    {
        // ENSURE APPROVED BOARDING EXISTS
        Boarding::updateOrCreate(
            [
                'boarding_name' => 'Dusk Pending Residence'
            ],
            [
                'owner_id' => 1,
                'owner_name' => 'Dusk Test Owner',
                'email' => 'duskowner@test.com',
                'phone' => '0777654321',
                'location' => 'Anuradhapura',
                'price' => 17500,
                'available_rooms' => 4,
                'description' => 'Approved boarding for admin Dusk testing',
                'facilities' => 'Parking, Fan, Electricity',
                'image' => null,
                'status' => 'approved'
            ]
        );

        $this->browse(function (Browser $browser) {

            // ADMIN LOGIN
            $browser->visit('/admin/login')
                    ->type('username', 'duskadmin')
                    ->type('password', 'Test1234')
                    ->press('Access Admin Dashboard')
                    ->waitForLocation('/admin/dashboard');

            // OPEN APPROVED BOARDINGS
            $browser->visit('/admin/approved-boardings')
                    ->waitForText('Approved Boardings', 10)
                    ->assertSee('Approved Boardings')
                    ->assertSee('Boarding Name')
                    ->assertSee('Owner')
                    ->assertSee('Location')
                    ->assertSee('Price')
                    ->assertSee('Status')
                    ->assertSee('Approved')
                    ->assertSee('View Details');
        });
    }


    // ========================================
    // TEST 05 - VIEW BOARDING DETAILS
    // ========================================

    public function test_admin_can_view_boarding_details(): void
{
    // ENSURE APPROVED BOARDING EXISTS
    Boarding::updateOrCreate(
        [
            'boarding_name' => 'Dusk Pending Residence'
        ],
        [
            'owner_id' => 1,
            'owner_name' => 'Dusk Test Owner',
            'email' => 'duskowner@test.com',
            'phone' => '0777654321',
            'location' => 'Anuradhapura',
            'price' => 17500,
            'available_rooms' => 4,
            'description' => 'Approved boarding for admin Dusk testing',
            'facilities' => 'Parking, Fan, Electricity',
            'image' => null,
            'status' => 'approved'
        ]
    );

    $this->browse(function (Browser $browser) {

        // ADMIN LOGIN
        $browser->visit('/admin/login')
                ->type('username', 'duskadmin')
                ->type('password', 'Test1234')
                ->press('Access Admin Dashboard')
                ->waitForLocation('/admin/dashboard');

        // OPEN APPROVED BOARDINGS PAGE
        $browser->visit('/admin/approved-boardings')
                ->waitForText('Approved Boardings', 10)
                ->assertSee('Approved Boardings')

                // OPEN DETAILS PAGE
                ->clickLink('View Details')
                ->waitForText('Boarding Details', 10)

                // CHECK DETAILS
                ->assertSee('Boarding Details')
                ->assertSee('Location')
                ->assertSee('Monthly Price')
                ->assertSee('Available Rooms')
                ->assertSee('Current Status')
                ->assertSee('Description')
                ->assertSee('Facilities')
                ->assertSee('Owner Details')
                ->assertSee('Full Name')
                ->assertSee('Email')
                ->assertSee('Phone')
                ->assertSee('NIC')
                ->assertSee('Address');
    });
}
}