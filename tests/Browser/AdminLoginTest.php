<?php

namespace Tests\Browser;

use Laravel\Dusk\Browser;
use Tests\DuskTestCase;

class AdminLoginTest extends DuskTestCase
{
    // ========================================
    // TEST 01 - VALID ADMIN LOGIN
    // ========================================

    public function test_admin_can_login_with_valid_username_and_password(): void
    {
        $this->browse(function (Browser $browser) {

            $browser->visit('/admin/login')
                    ->type('username', 'duskadmin')
                    ->type('password', 'Test1234')
                    ->press('Access Admin Dashboard')
                    ->waitForLocation('/admin/dashboard')
                    ->assertPathIs('/admin/dashboard');
        });
    }

    public function test_admin_cannot_login_with_wrong_password(): void
{
    $this->browse(function (Browser $browser) {

        $browser->visit('/admin/login')
                ->type('username', 'duskadmin')
                ->type('password', 'WrongPassword123')
                ->press('Access Admin Dashboard')
                ->pause(1000)
                ->assertPathIs('/admin/login');
    });
}

public function test_admin_cannot_login_with_invalid_username(): void
{
    $this->browse(function (Browser $browser) {

        $browser->visit('/admin/login')
                ->type('username', 'invalidadmin')
                ->type('password', 'Test1234')
                ->press('Access Admin Dashboard')
                ->pause(1000)
                ->assertPathIs('/admin/login');
    });
}

public function test_admin_login_rejects_empty_username(): void
{
    $this->browse(function (Browser $browser) {

        $browser->visit('/admin/login')
                ->type('password', 'Test1234')
                ->press('Access Admin Dashboard')
                ->pause(1000)
                ->assertPathIs('/admin/login');
    });
}
public function test_admin_login_rejects_empty_password(): void
{
    $this->browse(function (Browser $browser) {

        $browser->visit('/admin/login')
                ->type('username', 'duskadmin')
                ->press('Access Admin Dashboard')
                ->pause(1000)
                ->assertPathIs('/admin/login');
    });
}
public function test_admin_can_logout_successfully(): void
{
    $this->browse(function (Browser $browser) {

        // ADMIN LOGIN
        $browser->visit('/admin/login')
                ->type('username', 'duskadmin')
                ->type('password', 'Test1234')
                ->press('Access Admin Dashboard')
                ->waitForLocation('/admin/dashboard')
                ->assertPathIs('/admin/dashboard');

        // LOGOUT
        $browser->clickLink('Logout')
                ->pause(1000);

        // CHECK ADMIN SESSION IS CLOSED
        $browser->visit('/admin/dashboard')
                ->pause(1000)
                ->assertPathIs('/admin/login');
    });
}
}