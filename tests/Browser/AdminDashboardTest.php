<?php

namespace Tests\Browser;

use Laravel\Dusk\Browser;
use Tests\DuskTestCase;

class AdminDashboardTest extends DuskTestCase
{
    public function test_admin_can_view_dashboard_statistics(): void
    {
        $this->browse(function (Browser $browser) {

            // ADMIN LOGIN
            $browser->visit('/admin/login')
                    ->type('username', 'duskadmin')
                    ->type('password', 'Test1234')
                    ->press('Access Admin Dashboard')
                    ->waitForLocation('/admin/dashboard')
                    ->assertPathIs('/admin/dashboard');

            // CHECK DASHBOARD STATISTICS
            $browser->waitForText('Admin Dashboard')
                    ->assertSee('Admin Dashboard')
                    ->assertSee('Total Students')
                    ->assertSee('Total Owners')
                    ->assertSee('Total Boardings')
                    ->assertSee('Pending Boardings')
                    ->assertSee('Total Bookings');
        });
    }
}