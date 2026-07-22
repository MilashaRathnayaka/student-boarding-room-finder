<?php

namespace Tests\Browser;

use Laravel\Dusk\Browser;
use Tests\DuskTestCase;

class OwnerBoardingTest extends DuskTestCase
{
    public function test_owner_can_view_own_boardings(): void
    {
        $this->browse(function (Browser $browser) {

            $browser->visit('/owner/login')
                    ->type('email', 'duskowner@test.com')
                    ->type('password', 'Test1234')
                    ->press('Login as Owner')
                    ->waitForLocation('/owner/dashboard');

            $browser->visit('/owner/boardings')
                    ->waitForText('Dusk Green Residence')
                    ->assertSee('Dusk Green Residence')
                    ->assertSee('Anuradhapura');
        });
    }

    public function test_owner_can_add_new_boarding(): void
{
    $this->browse(function (Browser $browser) {

        $browser->visit('/owner/login')
                ->type('email', 'duskowner@test.com')
                ->type('password', 'Test1234')
                ->press('Login as Owner')
                ->waitForLocation('/owner/dashboard');

        $browser->visit('/owner/boardings/create')
                ->waitForText('Add New Boarding')
                ->type('boarding_name', 'Dusk Test Boarding Two')
                ->type('owner_name', 'Dusk Test Owner')
                ->type('email', 'duskowner@test.com')
                ->type('phone', '0777654321')
                ->type('location', 'Kurunegala')
                ->type('price', '18000')
                ->type('available_rooms', '3')
                ->type(
                    'description',
                    'Automated Dusk test boarding for owner management testing.'
                );

        // Hidden checkboxes click using JavaScript
        $browser->script("
            document.querySelector('input[value=\"Parking\"]').click();
            document.querySelector('input[value=\"Fan\"]').click();
            document.querySelector('input[value=\"Electricity\"]').click();
        ");

        $browser->press('Submit Boarding')
                ->waitForText(
                    'Boarding submitted successfully. Waiting for Admin Approval.'
                )
                ->assertSee(
                    'Boarding submitted successfully. Waiting for Admin Approval.'
                )
                ->assertSee('Dusk Test Boarding Two')
                ->assertSee('Kurunegala')
                ->assertSee('Pending');
    });
}

public function test_owner_can_update_boarding(): void
{
    $this->browse(function (Browser $browser) {

        // Get the test boarding
        $boarding = \App\Models\Boarding::where(
            'boarding_name',
            'Dusk Test Boarding Two'
        )->firstOrFail();


        // Owner Login
        $browser->visit('/owner/login')
                ->type('email', 'duskowner@test.com')
                ->type('password', 'Test1234')
                ->press('Login as Owner')
                ->waitForLocation('/owner/dashboard');


        // Open Edit Boarding Page
        $browser->visit('/owner/boardings/' . $boarding->id . '/edit')
                ->waitForText('Edit Boarding');


        // Update Fields
        $browser->clear('boarding_name')
                ->type(
                    'boarding_name',
                    'Dusk Test Boarding Updated'
                )

                ->clear('location')
                ->type(
                    'location',
                    'Kandy'
                )

                ->clear('price')
                ->type(
                    'price',
                    '20000'
                )

                ->clear('available_rooms')
                ->type(
                    'available_rooms',
                    '4'
                )

                ->clear('description')
                ->type(
                    'description',
                    'Updated automated Dusk boarding test.'
                )

                ->press('Update Boarding')


                // Check Success Message
                ->waitForText(
                    'Boarding updated successfully. It is now waiting for Admin Approval.'
                )

                ->assertSee(
                    'Boarding updated successfully. It is now waiting for Admin Approval.'
                )

                // Check Updated Details
                ->assertSee('Dusk Test Boarding Updated')
                ->assertSee('Kandy')
                ->assertSee('Pending');
    });
}
public function test_owner_can_delete_boarding(): void
{
    $this->browse(function (Browser $browser) {

        $browser->visit('/owner/login')
                ->type('email', 'duskowner@test.com')
                ->type('password', 'Test1234')
                ->press('Login as Owner')
                ->waitForLocation('/owner/dashboard');

        $browser->visit('/owner/boardings')
                ->waitForText('Dusk Test Boarding Updated')
                ->assertSee('Dusk Test Boarding Updated');

        // Click Delete button
        $browser->press('Delete');

        // Accept JavaScript confirmation
        $browser->acceptDialog();

        // Check delete success
        $browser->waitForText('Boarding deleted successfully.')
                ->assertSee('Boarding deleted successfully.')
                ->assertDontSee('Dusk Test Boarding Updated');
    });
}



}