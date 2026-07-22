<?php

namespace Tests\Browser;

use App\Models\Owner;
use Illuminate\Support\Facades\Hash;
use Laravel\Dusk\Browser;
use Tests\DuskTestCase;

class AdminOwnerTest extends DuskTestCase
{
    // ========================================
    // TEST 01 - VIEW PENDING OWNER
    // ========================================

    public function test_admin_can_view_pending_owner(): void
    {
        Owner::updateOrCreate(
            ['username' => 'duskpendingowner'],
            [
                'full_name' => 'Dusk Pending Owner',
                'email' => 'pendingowner@test.com',
                'phone' => '0712345678',
                'nic' => '200012345678',
                'address' => 'Anuradhapura Test Address',
                'password' => Hash::make('Test1234'),
                'gn_certificate' => null,
                'residence_certificate' => null,
                'police_report' => null,
                'status' => 'pending'
            ]
        );

        $this->browse(function (Browser $browser) {

            $browser->visit('/admin/login')
                    ->type('username', 'duskadmin')
                    ->type('password', 'Test1234')
                    ->press('Access Admin Dashboard')
                    ->waitForLocation('/admin/dashboard');

            $browser->visit('/admin/pending-owners')
                    ->waitForText('Pending Boarding Owners', 10)
                    ->assertSee('Pending Boarding Owners')
                    ->assertSee('Dusk Pending Owner')
                    ->assertSee('duskpendingowner')
                    ->assertSee('pendingowner@test.com')
                    ->assertSee('0712345678')
                    ->assertSee('200012345678')
                    ->assertSee('Anuradhapura Test Address')
                    ->assertSee('Approve')
                    ->assertSee('Reject');
        });
    }


    // ========================================
    // TEST 02 - APPROVE PENDING OWNER
    // ========================================

    public function test_admin_can_approve_pending_owner(): void
    {
        Owner::updateOrCreate(
            ['username' => 'duskpendingowner'],
            [
                'full_name' => 'Dusk Pending Owner',
                'email' => 'pendingowner@test.com',
                'phone' => '0712345678',
                'nic' => '200012345678',
                'address' => 'Anuradhapura Test Address',
                'password' => Hash::make('Test1234'),
                'gn_certificate' => null,
                'residence_certificate' => null,
                'police_report' => null,
                'status' => 'pending'
            ]
        );

        $this->browse(function (Browser $browser) {

            $browser->visit('/admin/login')
                    ->type('username', 'duskadmin')
                    ->type('password', 'Test1234')
                    ->press('Access Admin Dashboard')
                    ->waitForLocation('/admin/dashboard');

            $browser->visit('/admin/pending-owners')
                    ->waitForText('Dusk Pending Owner', 10)
                    ->assertSee('Dusk Pending Owner')
                    ->clickLink('Approve')
                    ->pause(1000)
                    ->assertDontSee('Dusk Pending Owner');
        });
    }


    // ========================================
    // TEST 03 - REJECT PENDING OWNER
    // ========================================

    public function test_admin_can_reject_pending_owner(): void
    {
        Owner::updateOrCreate(
            ['username' => 'duskrejectowner'],
            [
                'full_name' => 'Dusk Reject Owner',
                'email' => 'rejectowner@test.com',
                'phone' => '0723456789',
                'nic' => '200112345678',
                'address' => 'Kurunegala Test Address',
                'password' => Hash::make('Test1234'),
                'gn_certificate' => null,
                'residence_certificate' => null,
                'police_report' => null,
                'status' => 'pending'
            ]
        );

        $this->browse(function (Browser $browser) {

            $browser->visit('/admin/login')
                    ->type('username', 'duskadmin')
                    ->type('password', 'Test1234')
                    ->press('Access Admin Dashboard')
                    ->waitForLocation('/admin/dashboard');

            $browser->visit('/admin/pending-owners')
                    ->waitForText('Dusk Reject Owner', 10)
                    ->assertSee('Dusk Reject Owner')
                    ->clickLink('Reject')
                    ->pause(1000)
                    ->assertDontSee('Dusk Reject Owner');
        });
    }


    // ========================================
    // TEST 04 - VIEW OWNERS LIST
    // ========================================

    public function test_admin_can_view_owners_list(): void
    {
        Owner::where('id', 1)->update([
            'full_name' => 'Dusk Test Owner',
            'email' => 'duskowner@test.com',
            'phone' => '0777654321',
            'address' => 'Test Owner Address',
            'status' => 'approved'
        ]);

        $this->browse(function (Browser $browser) {

            $browser->visit('/admin/login')
                    ->type('username', 'duskadmin')
                    ->type('password', 'Test1234')
                    ->press('Access Admin Dashboard')
                    ->waitForLocation('/admin/dashboard');

            $browser->visit('/admin/owners')
                    ->waitForText('Owners', 10)
                    ->assertSee('Owners')
                    ->assertSee('Owner Name')
                    ->assertSee('Email')
                    ->assertSee('Phone')
                    ->assertSee('NIC')
                    ->assertSee('Address')
                    ->assertSee('Dusk Test Owner')
                    ->assertSee('duskowner@test.com')
                    ->assertSee('View');
        });
    }


    // ========================================
    // TEST 05 - VIEW OWNER DETAILS
    // ========================================

    public function test_admin_can_view_owner_details(): void
    {
        Owner::where('id', 1)->update([
            'full_name' => 'Dusk Test Owner',
            'email' => 'duskowner@test.com',
            'phone' => '0777654321',
            'address' => 'Test Owner Address',
            'status' => 'approved'
        ]);

        $this->browse(function (Browser $browser) {

            $browser->visit('/admin/login')
                    ->type('username', 'duskadmin')
                    ->type('password', 'Test1234')
                    ->press('Access Admin Dashboard')
                    ->waitForLocation('/admin/dashboard');

            $browser->visit('/admin/owners/1')
                    ->waitForText('Owner Details', 10)
                    ->assertSee('Owner Details')
                    ->assertSee('Dusk Test Owner')
                    ->assertSee('duskowner@test.com')
                    ->assertSee('Boarding Owner')
                    ->assertSee('Personal Information')
                    ->assertSee('Full Name')
                    ->assertSee('Email Address')
                    ->assertSee('Phone Number')
                    ->assertSee('NIC Number')
                    ->assertSee('Username')
                    ->assertSee('Address')
                    ->assertSee('Verification Documents')
                    ->assertSee('GN Certificate')
                    ->assertSee('Residence Certificate')
                    ->assertSee('Police Report')
                    ->assertSee('Edit Owner')
                    ->assertSee('Back to Owners');
        });
    }


    // ========================================
    // TEST 06 - UPDATE OWNER
    // ========================================

    public function test_admin_can_update_owner(): void
    {
        Owner::where('id', 1)->update([
            'full_name' => 'Dusk Test Owner',
            'phone' => '0777654321',
            'address' => 'Test Owner Address',
            'status' => 'approved'
        ]);

        $this->browse(function (Browser $browser) {

            $browser->visit('/admin/login')
                    ->type('username', 'duskadmin')
                    ->type('password', 'Test1234')
                    ->press('Access Admin Dashboard')
                    ->waitForLocation('/admin/dashboard');

            $browser->visit('/admin/owners/1/edit')
                    ->waitForText('Edit Owner', 10)
                    ->assertSee('Edit Owner');

            $browser->clear('full_name')
                    ->type('full_name', 'Dusk Updated Owner')
                    ->clear('phone')
                    ->type('phone', '0779998877')
                    ->clear('address')
                    ->type('address', 'Updated Dusk Owner Address')
                    ->press('Update Owner')
                    ->pause(1500)
                    ->assertSee('Dusk Updated Owner')
                    ->assertSee('0779998877')
                    ->assertSee('Updated Dusk Owner Address');
        });

        // RESTORE ORIGINAL OWNER DATA
        Owner::where('id', 1)->update([
            'full_name' => 'Dusk Test Owner',
            'phone' => '0777654321',
            'address' => 'Test Owner Address'
        ]);
    }
}