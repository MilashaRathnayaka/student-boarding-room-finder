<?php

namespace Tests\Browser;

use App\Models\Owner;
use Illuminate\Support\Facades\Hash;
use Laravel\Dusk\Browser;
use Tests\DuskTestCase;

class OwnerLoginTest extends DuskTestCase
{
    // ========================================
    // RESET OWNER TEST DATA
    // ========================================

    private function resetOwnerPassword(): void
    {
        Owner::where('email', 'duskowner@test.com')
            ->update([
                'password' => Hash::make('Test1234'),
                'status' => 'approved'
            ]);
    }


    // ========================================
    // TEST 01 - VALID OWNER LOGIN
    // ========================================

    public function test_owner_can_login_with_valid_email_and_password(): void
    {
        $this->resetOwnerPassword();

        $this->browse(function (Browser $browser) {

            $browser->visit('/owner/login')
                    ->type('email', 'duskowner@test.com')
                    ->type('password', 'Test1234')
                    ->press('Login as Owner')
                    ->waitForLocation('/owner/dashboard', 10)
                    ->assertPathIs('/owner/dashboard');
        });
    }


    // ========================================
    // TEST 02 - WRONG PASSWORD
    // ========================================

    public function test_owner_cannot_login_with_wrong_password(): void
    {
        $this->resetOwnerPassword();

        $this->browse(function (Browser $browser) {

            $browser->visit('/owner/login')
                    ->type('email', 'duskowner@test.com')
                    ->type('password', 'WrongPassword123')
                    ->press('Login as Owner')
                    ->pause(1000)
                    ->assertPathIs('/owner/login');
        });
    }


    // ========================================
    // TEST 03 - INVALID EMAIL FORMAT
    // ========================================

    public function test_owner_login_rejects_invalid_email_format(): void
    {
        $this->browse(function (Browser $browser) {

            $browser->visit('/owner/login')
                    ->type('email', 'invalid-email')
                    ->type('password', 'Test1234')
                    ->press('Login as Owner')
                    ->pause(1000)
                    ->assertPathIs('/owner/login');
        });
    }


    // ========================================
    // TEST 04 - EMPTY EMAIL
    // ========================================

    public function test_owner_login_rejects_empty_email(): void
    {
        $this->browse(function (Browser $browser) {

            $browser->visit('/owner/login')
                    ->type('password', 'Test1234')
                    ->press('Login as Owner')
                    ->pause(1000)
                    ->assertPathIs('/owner/login');
        });
    }


    // ========================================
    // TEST 05 - EMPTY PASSWORD
    // ========================================

    public function test_owner_login_rejects_empty_password(): void
    {
        $this->browse(function (Browser $browser) {

            $browser->visit('/owner/login')
                    ->type('email', 'duskowner@test.com')
                    ->press('Login as Owner')
                    ->pause(1000)
                    ->assertPathIs('/owner/login');
        });
    }


    // ========================================
    // TEST 06 - INVALID ACCOUNT DETAILS
    // ========================================

    public function test_owner_password_reset_rejects_invalid_account_details(): void
    {
        $this->browse(function (Browser $browser) {

            $browser->visit('/owner/forgot-password')
                    ->waitForText('Forgot Password', 10)
                    ->type('email', 'wrongowner@test.com')
                    ->type('password', 'NewTest1234!')
                    ->type('password_confirmation', 'NewTest1234!')
                    ->press('Reset Password')
                    ->pause(1000)
                    ->assertPathIs('/owner/forgot-password');
        });
    }


    // ========================================
    // TEST 07 - PASSWORD CONFIRMATION MISMATCH
    // ========================================

    public function test_owner_password_reset_rejects_confirmation_mismatch(): void
    {
        $this->resetOwnerPassword();

        $this->browse(function (Browser $browser) {

            $browser->visit('/owner/forgot-password')
                    ->waitForText('Forgot Password', 10)
                    ->type('email', 'duskowner@test.com')
                    ->type('password', 'NewTest1234!')
                    ->type(
                        'password_confirmation',
                        'DifferentPassword123!'
                    )
                    ->press('Reset Password')
                    ->pause(1000)
                    ->assertPathIs('/owner/forgot-password');
        });
    }


    // ========================================
    // TEST 08 - SUCCESSFUL PASSWORD RESET
    // ========================================

    public function test_owner_can_reset_password_successfully(): void
    {
        // ORIGINAL PASSWORD BEFORE TEST
        $this->resetOwnerPassword();

        $this->browse(function (Browser $browser) {

            $browser->visit('/owner/forgot-password')
                    ->waitForText('Forgot Password', 10)
                    ->type('email', 'duskowner@test.com')
                    ->type('password', 'NewTest1234!')
                    ->type(
                        'password_confirmation',
                        'NewTest1234!'
                    )
                    ->press('Reset Password')
                    ->pause(1500);

            // LOGIN WITH NEW PASSWORD
            $browser->visit('/owner/login')
                    ->type('email', 'duskowner@test.com')
                    ->type('password', 'NewTest1234!')
                    ->press('Login as Owner')
                    ->waitForLocation('/owner/dashboard', 10)
                    ->assertPathIs('/owner/dashboard');
        });

        // RESTORE ORIGINAL PASSWORD AFTER TEST
        $this->resetOwnerPassword();
    }
}