<?php

namespace Tests\Browser;

use Laravel\Dusk\Browser;
use Tests\DuskTestCase;

class BoardingSearchTest extends DuskTestCase
{
    // ========================================
    // TEST 01 - SEARCH BY NAME
    // ========================================

    public function test_student_can_search_boarding_by_name(): void
    {
        $this->browse(function (Browser $browser) {

            $browser->visit('/student/login')
                    ->type('email', 'duskstudent@test.com')
                    ->type('password', 'Test1234')
                    ->press('Login as Student')
                    ->waitForLocation('/student/dashboard')
                    ->assertPathIs('/student/dashboard');

            $browser->visit('/boardings')
                    ->waitFor('input[name="search"]', 10)
                    ->type('search', 'Dusk Green Residence')
                    ->press('Search')
                    ->waitForText('Dusk Green Residence', 10)
                    ->assertSee('Dusk Green Residence');
        });
    }


    // ========================================
    // TEST 02 - SEARCH BY LOCATION
    // ========================================

    public function test_student_can_search_boarding_by_location(): void
    {
        $this->browse(function (Browser $browser) {

            $browser->visit('/student/login')
                    ->type('email', 'duskstudent@test.com')
                    ->type('password', 'Test1234')
                    ->press('Login as Student')
                    ->waitForLocation('/student/dashboard');

            $browser->visit('/boardings')
                    ->waitFor('input[name="location"]', 10)
                    ->type('location', 'Anuradhapura')
                    ->press('Search')
                    ->waitForText('Dusk Green Residence', 10)
                    ->assertSee('Dusk Green Residence')
                    ->assertSee('Anuradhapura');
        });
    }


    // ========================================
    // TEST 03 - MINIMUM PRICE FILTER
    // ========================================

    public function test_student_can_filter_boarding_by_minimum_price(): void
    {
        $this->browse(function (Browser $browser) {

            $browser->visit('/student/login')
                    ->type('email', 'duskstudent@test.com')
                    ->type('password', 'Test1234')
                    ->press('Login as Student')
                    ->waitForLocation('/student/dashboard');

            $browser->visit('/boardings')
                    ->waitFor('input[name="min_price"]', 10)
                    ->type('min_price', '10000')
                    ->press('Search')
                    ->waitForText('Dusk Green Residence', 10)
                    ->assertSee('Dusk Green Residence')
                    ->assertSee('Rs. 15,000.00');
        });
    }


    // ========================================
    // TEST 04 - MAXIMUM PRICE FILTER
    // ========================================

    public function test_student_can_filter_boarding_by_maximum_price(): void
    {
        $this->browse(function (Browser $browser) {

            $browser->visit('/student/login')
                    ->type('email', 'duskstudent@test.com')
                    ->type('password', 'Test1234')
                    ->press('Login as Student')
                    ->waitForLocation('/student/dashboard');

            $browser->visit('/boardings')
                    ->waitFor('input[name="price"]', 10)
                    ->type('price', '20000')
                    ->press('Search')
                    ->waitForText('Dusk Green Residence', 10)
                    ->assertSee('Dusk Green Residence')
                    ->assertSee('Rs. 15,000.00');
        });
    }


    // ========================================
    // TEST 05 - FACILITY FILTER
    // ========================================

    public function test_student_can_filter_boarding_by_facility(): void
    {
        $this->browse(function (Browser $browser) {

            $browser->visit('/student/login')
                    ->type('email', 'duskstudent@test.com')
                    ->type('password', 'Test1234')
                    ->press('Login as Student')
                    ->waitForLocation('/student/dashboard');

            $browser->visit('/boardings')
                    ->waitForText('Select Facilities', 10);

            $browser->script("
                document.querySelector(
                    'input[name=\"facilities[]\"][value=\"Parking\"]'
                ).click();
            ");

            $browser->press('Apply Filters')
                    ->waitForText('Dusk Green Residence', 10)
                    ->assertSee('Dusk Green Residence')
                    ->assertSee('Parking');
        });
    }


    // ========================================
    // TEST 06 - COMBINED FILTERS
    // ========================================

    public function test_student_can_use_combined_boarding_filters(): void
    {
        $this->browse(function (Browser $browser) {

            $browser->visit('/student/login')
                    ->type('email', 'duskstudent@test.com')
                    ->type('password', 'Test1234')
                    ->press('Login as Student')
                    ->waitForLocation('/student/dashboard');

            $browser->visit('/boardings')
                    ->waitFor('input[name="location"]', 10)
                    ->type('location', 'Anuradhapura')
                    ->type('min_price', '10000')
                    ->type('price', '20000');

            $browser->script("
                document.querySelector(
                    'input[name=\"facilities[]\"][value=\"Parking\"]'
                ).click();
            ");

            $browser->press('Apply Filters')
                    ->waitForText('Dusk Green Residence', 10)
                    ->assertSee('Dusk Green Residence')
                    ->assertSee('Anuradhapura')
                    ->assertSee('Rs. 15,000.00')
                    ->assertSee('Parking');
        });
    }


    // ========================================
    // TEST 07 - NO RESULTS
    // ========================================

    public function test_boarding_search_shows_no_results_message(): void
    {
        $this->browse(function (Browser $browser) {

            $browser->visit('/student/login')
                    ->type('email', 'duskstudent@test.com')
                    ->type('password', 'Test1234')
                    ->press('Login as Student')
                    ->waitForLocation('/student/dashboard');

            $browser->visit('/boardings')
                    ->waitFor('input[name="search"]', 10)
                    ->type('search', 'BoardingThatDoesNotExist12345')
                    ->press('Search')
                    ->waitForText('No Boarding Places Found', 10)
                    ->assertSee('No Boarding Places Found')
                    ->assertSee('0 Results');
        });
    }
}