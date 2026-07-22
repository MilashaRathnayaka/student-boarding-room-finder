<?php

namespace Tests\Browser;

use Laravel\Dusk\Browser;
use Tests\DuskTestCase;

class SavedBoardingTest extends DuskTestCase
{
    public function test_student_can_save_boarding(): void
    {
        $this->browse(function (Browser $browser) {

            $browser->visit('/student/login')
                    ->type('email', 'duskstudent@test.com')
                    ->type('password', 'Test1234')
                    ->press('Login as Student')
                    ->waitForLocation('/student/dashboard');

            $browser->visit('/boardings/1')
                    ->waitForText('Dusk Green Residence')
                    ->press('Save Boarding')
                    ->waitForText('Boarding saved successfully!')
                    ->assertSee('Boarding saved successfully!');
        });
    }

    public function test_student_cannot_save_same_boarding_twice(): void
{
    $this->browse(function (Browser $browser) {

        $browser->visit('/student/login')
                ->type('email', 'duskstudent@test.com')
                ->type('password', 'Test1234')
                ->press('Login as Student')
                ->waitForLocation('/student/dashboard');

        $browser->visit('/boardings/1')
                ->waitForText('Dusk Green Residence')
                ->press('Save Boarding')
                ->waitForText('This boarding is already saved.')
                ->assertSee('This boarding is already saved.');
    });
}
public function test_student_can_view_saved_boarding_list(): void
{
    $this->browse(function (Browser $browser) {

        $browser->visit('/student/login')
                ->type('email', 'duskstudent@test.com')
                ->type('password', 'Test1234')
                ->press('Login as Student')
                ->waitForLocation('/student/dashboard');

        $browser->visit('/student/saved-boardings')
                ->waitForText('Dusk Green Residence')
                ->assertSee('Dusk Green Residence')
                ->assertSee('Anuradhapura')
                ->assertSee('15,000');
    });
}

public function test_student_can_remove_saved_boarding(): void
{
    $this->browse(function (Browser $browser) {

        $browser->visit('/student/login')
                ->type('email', 'duskstudent@test.com')
                ->type('password', 'Test1234')
                ->press('Login as Student')
                ->waitForLocation('/student/dashboard');

        $browser->visit('/student/saved-boardings')
                ->waitForText('Dusk Green Residence')
                ->assertSee('Dusk Green Residence');

        $browser->press('Remove')
                ->acceptDialog()
                ->waitForText('Boarding removed from saved places.')
                ->assertSee('Boarding removed from saved places.')
                ->assertSee('No Saved Places Yet');
    });
}
}