<?php

namespace Tests\Browser;

use App\Models\Owner;
use Laravel\Dusk\Browser;
use Tests\DuskTestCase;

class OwnerProfileTest extends DuskTestCase
{
    /**
     * Restore Dusk owner test data
     */
    private function resetOwnerProfile(): void
    {
        Owner::where('email', 'duskowner@test.com')
            ->update([
                'full_name' => 'Dusk Test Owner',
                'phone' => '0777654321',
                'address' => 'Test Owner Address',
                'status' => 'approved',
            ]);
    }


    // ========================================
    // TEST 01 - OWNER CAN VIEW PROFILE
    // ========================================

    public function test_owner_can_view_profile(): void
    {
        // Reset test data before test
        $this->resetOwnerProfile();

        $this->browse(function (Browser $browser) {

            // OWNER LOGIN
            $browser->visit('/owner/login')
                    ->type('email', 'duskowner@test.com')
                    ->type('password', 'Test1234')
                    ->press('Login as Owner')
                    ->waitForLocation('/owner/dashboard');


            // OPEN PROFILE
            $browser->visit('/owner/profile')
                    ->waitForText('My Profile', 10)

                    ->assertSee('My Profile')
                    ->assertSee('Dusk Test Owner')
                    ->assertSee('duskowner@test.com')
                    ->assertSee('0777654321')
                    ->assertSee('Boarding Owner')
                    ->assertSee('Approved Owner')
                    ->assertSee('Edit Profile');
        });
    }


    // ========================================
    // TEST 02 - OWNER CAN UPDATE PROFILE
    // ========================================

    public function test_owner_can_update_profile(): void
    {
        // Reset before update test
        $this->resetOwnerProfile();

        $this->browse(function (Browser $browser) {

            // OWNER LOGIN
            $browser->visit('/owner/login')
                    ->type('email', 'duskowner@test.com')
                    ->type('password', 'Test1234')
                    ->press('Login as Owner')
                    ->waitForLocation('/owner/dashboard');


            // OPEN EDIT PROFILE
            $browser->visit('/owner/profile/edit')
                    ->waitForText('Edit Profile', 10);


            // UPDATE PROFILE
            $browser->clear('full_name')
                    ->type(
                        'full_name',
                        'Dusk Owner Updated'
                    )

                    ->clear('phone')
                    ->type(
                        'phone',
                        '0711111111'
                    )

                    ->clear('address')
                    ->type(
                        'address',
                        'Updated Owner Test Address'
                    )

                    ->press('Update Profile')

                    ->waitForText(
                        'Profile updated successfully.',
                        10
                    )

                    ->assertSee(
                        'Profile updated successfully.'
                    )

                    ->assertSee('Dusk Owner Updated')
                    ->assertSee('0711111111')
                    ->assertSee(
                        'Updated Owner Test Address'
                    );
        });


        // Restore original data after update test
        $this->resetOwnerProfile();
    }
}