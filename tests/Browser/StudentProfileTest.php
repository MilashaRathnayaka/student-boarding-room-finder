<?php

namespace Tests\Browser;

use App\Models\Student;
use Illuminate\Support\Facades\Hash;
use Laravel\Dusk\Browser;
use Tests\DuskTestCase;

class StudentProfileTest extends DuskTestCase
{
    // ========================================
    // RESET DUSK STUDENT DATA
    // ========================================

    private function resetStudentData(): void
    {
        Student::where('email', 'duskstudent@test.com')->update([
            'full_name' => 'Dusk Test Student',
            'phone' => '0771234567',
            'university' => 'Test Institute',
            'course' => 'IT',
            'address' => 'Test Address',
            'password' => Hash::make('Test1234')
        ]);
    }


    // ========================================
    // TEST 01 - VIEW PROFILE
    // ========================================

    public function test_student_can_view_profile(): void
    {
        $this->resetStudentData();

        $this->browse(function (Browser $browser) {

            $browser->visit('/student/login')
                    ->type('email', 'duskstudent@test.com')
                    ->type('password', 'Test1234')
                    ->press('Login as Student')
                    ->waitForLocation('/student/dashboard');

            $browser->visit('/student/profile')
                    ->waitForText('My Profile', 10)
                    ->assertSee('My Profile')
                    ->assertSee('Dusk Test Student')
                    ->assertSee('duskstudent@test.com')
                    ->assertSee('0771234567')
                    ->assertSee('Test Institute')
                    ->assertSee('IT')
                    ->assertSee('Test Address');
        });
    }


    // ========================================
    // TEST 02 - UPDATE PROFILE
    // ========================================

    public function test_student_can_update_profile(): void
    {
        $this->resetStudentData();

        $this->browse(function (Browser $browser) {

            $browser->visit('/student/login')
                    ->type('email', 'duskstudent@test.com')
                    ->type('password', 'Test1234')
                    ->press('Login as Student')
                    ->waitForLocation('/student/dashboard');

            $browser->visit('/student/profile')
                    ->waitForText('My Profile', 10)
                    ->clickLink('Edit Profile')
                    ->waitForText('Edit Profile', 10);

            $browser->clear('full_name')
                    ->type('full_name', 'Dusk Test Student Updated')
                    ->clear('phone')
                    ->type('phone', '0712345678')
                    ->clear('university')
                    ->type('university', 'Updated Test Institute')
                    ->clear('course')
                    ->type('course', 'Software Engineering')
                    ->clear('address')
                    ->type('address', 'Updated Test Address')
                    ->press('Save Changes')
                    ->waitForText('Profile updated successfully!', 10)
                    ->assertSee('Profile updated successfully!')
                    ->assertSee('Dusk Test Student Updated')
                    ->assertSee('0712345678')
                    ->assertSee('Updated Test Institute')
                    ->assertSee('Software Engineering')
                    ->assertSee('Updated Test Address');
        });

        // RESTORE ORIGINAL DATA
        $this->resetStudentData();
    }


    // ========================================
    // TEST 03 - EMPTY FULL NAME
    // ========================================

    public function test_profile_update_rejects_empty_full_name(): void
    {
        $this->resetStudentData();

        $this->browse(function (Browser $browser) {

            $browser->visit('/student/login')
                    ->type('email', 'duskstudent@test.com')
                    ->type('password', 'Test1234')
                    ->press('Login as Student')
                    ->waitForLocation('/student/dashboard');

            $browser->visit('/student/profile/edit')
                    ->waitForText('Edit Profile', 10)
                    ->clear('full_name')
                    ->press('Save Changes')
                    ->pause(1000)
                    ->assertPathIs('/student/profile/edit');
        });
    }


    // ========================================
    // TEST 04 - EMPTY PHONE
    // ========================================

    public function test_profile_update_rejects_empty_phone(): void
    {
        $this->resetStudentData();

        $this->browse(function (Browser $browser) {

            $browser->visit('/student/login')
                    ->type('email', 'duskstudent@test.com')
                    ->type('password', 'Test1234')
                    ->press('Login as Student')
                    ->waitForLocation('/student/dashboard');

            $browser->visit('/student/profile/edit')
                    ->waitForText('Edit Profile', 10)
                    ->clear('phone')
                    ->press('Save Changes')
                    ->pause(1000)
                    ->assertPathIs('/student/profile/edit');
        });
    }


    // ========================================
    // TEST 05 - WRONG CURRENT PASSWORD
    // ========================================

    public function test_change_password_rejects_wrong_current_password(): void
    {
        $this->resetStudentData();

        $this->browse(function (Browser $browser) {

            $browser->visit('/student/login')
                    ->type('email', 'duskstudent@test.com')
                    ->type('password', 'Test1234')
                    ->press('Login as Student')
                    ->waitForLocation('/student/dashboard');

            $browser->visit('/student/change-password')
                    ->waitForText('Change Password', 10)
                    ->type('current_password', 'WrongPassword123')
                    ->type('new_password', 'NewTest1234!')
                    ->type('new_password_confirmation', 'NewTest1234!')
                    ->press('Update Password')
                    ->waitForText('Current password is incorrect.', 10)
                    ->assertSee('Current password is incorrect.');
        });
    }


    // ========================================
    // TEST 06 - PASSWORD CONFIRMATION MISMATCH
    // ========================================

    public function test_change_password_rejects_confirmation_mismatch(): void
    {
        $this->resetStudentData();

        $this->browse(function (Browser $browser) {

            $browser->visit('/student/login')
                    ->type('email', 'duskstudent@test.com')
                    ->type('password', 'Test1234')
                    ->press('Login as Student')
                    ->waitForLocation('/student/dashboard');

            $browser->visit('/student/change-password')
                    ->waitForText('Change Password', 10)
                    ->type('current_password', 'Test1234')
                    ->type('new_password', 'NewTest1234!')
                    ->type(
                        'new_password_confirmation',
                        'DifferentPassword123!'
                    )
                    ->press('Update Password')
                    ->pause(1000)
                    ->assertPathIs('/student/change-password');
        });
    }


    // ========================================
    // TEST 07 - CHANGE PASSWORD SUCCESSFULLY
    // ========================================

    public function test_student_can_change_password_successfully(): void
    {
        $this->resetStudentData();

        $this->browse(function (Browser $browser) {

            $browser->visit('/student/login')
                    ->type('email', 'duskstudent@test.com')
                    ->type('password', 'Test1234')
                    ->press('Login as Student')
                    ->waitForLocation('/student/dashboard');

            $browser->visit('/student/change-password')
                    ->waitForText('Change Password', 10)
                    ->type('current_password', 'Test1234')
                    ->type('new_password', 'NewTest1234!')
                    ->type(
                        'new_password_confirmation',
                        'NewTest1234!'
                    )
                    ->press('Update Password')
                    ->waitForText(
                        'Password changed successfully.',
                        10
                    )
                    ->assertSee(
                        'Password changed successfully.'
                    );
        });

        // IMPORTANT: RESTORE PASSWORD FOR OTHER DUSK TESTS
        $this->resetStudentData();
    }
}