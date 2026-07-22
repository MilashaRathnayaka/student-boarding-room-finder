<?php

namespace Tests\Browser;

use App\Models\Boarding;
use Laravel\Dusk\Browser;
use Tests\DuskTestCase;

class BoardingDetailsTest extends DuskTestCase
{
    public function test_student_can_view_boarding_details(): void
    {
        // GET EXACT TEST BOARDING
        $boarding = Boarding::where(
            'boarding_name',
            'Dusk Green Residence'
        )->firstOrFail();


        $this->browse(function (Browser $browser) use ($boarding) {

            // STUDENT LOGIN
            $browser->visit('/student/login')
                    ->type('email', 'duskstudent@test.com')
                    ->type('password', 'Test1234')
                    ->press('Login as Student')
                    ->waitForLocation('/student/dashboard');


            // OPEN BOARDING LIST
            $browser->visit('/boardings')
                    ->waitForText('Dusk Green Residence', 10)
                    ->assertSee('Dusk Green Residence');


            // OPEN EXACT BOARDING DETAILS PAGE
            $browser->visit('/boardings/' . $boarding->id)
                    ->waitForText('Dusk Green Residence', 10)
                    ->assertSee('Dusk Green Residence')
                    ->assertSee('Anuradhapura')
                    ->assertSee('15,000')
                    ->assertSee('Dusk Test Owner');
        });
    }
}