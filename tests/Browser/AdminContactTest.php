<?php

namespace Tests\Browser;

use Laravel\Dusk\Browser;
use Tests\DuskTestCase;

class AdminContactTest extends DuskTestCase
{
    // ========================================
    // TEST 01 - VIEW CONTACT MESSAGES
    // ========================================

    public function test_admin_can_view_contact_messages(): void
    {
        $this->browse(function (Browser $browser) {

            // ADMIN LOGIN
            $browser->visit('/admin/login')
                    ->type('username', 'duskadmin')
                    ->type('password', 'Test1234')
                    ->press('Access Admin Dashboard')
                    ->waitForLocation('/admin/dashboard');

            // OPEN CONTACT MESSAGES PAGE
            $browser->visit('/admin/contact-messages')
                    ->waitForText('Contact Messages', 10)
                    ->assertSee('Contact Messages')
                    ->assertSee('Inbox')
                    ->assertSee('Dusk Test Student')
                    ->assertSee('duskstudent@test.com')
                    ->assertSee('student')
                    ->assertSee('Dusk Test Contact Message')
                    ->assertSee('View');
        });
    }


    public function test_admin_can_open_contact_message_details(): void
{
    $this->browse(function (Browser $browser) {

        $browser->visit('/admin/login')
                ->type('username', 'duskadmin')
                ->type('password', 'Test1234')
                ->press('Access Admin Dashboard')
                ->waitForLocation('/admin/dashboard');

        $browser->visit('/admin/contact-messages')
                ->waitForText('Contact Messages', 10)
                ->assertSee('Dusk Test Contact Message');

        $browser->click('.btn-view-message')
                ->pause(1000)
                ->waitForText('Message Details', 10)
                ->assertSee('Message Details')
                ->assertSee('Dusk Test Student')
                ->assertSee('duskstudent@test.com')
                ->assertSee('Dusk Test Contact Message')
                ->assertSee(
                    'This is a test contact message for Laravel Dusk testing.'
                );
    });
}
}