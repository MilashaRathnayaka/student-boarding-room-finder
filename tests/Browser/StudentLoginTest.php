<?php

namespace Tests\Browser;

use Laravel\Dusk\Browser;
use Tests\DuskTestCase;

class StudentLoginTest extends DuskTestCase
{
    // ========================================
    // TEST 01 - VALID STUDENT LOGIN
    // ========================================

    public function test_student_can_login_with_valid_email_and_password(): void
    {
        $this->browse(function (Browser $browser) {

            $browser->visit('/student/login')
                    ->type('email', 'duskstudent@test.com')
                    ->type('password', 'Test1234')
                    ->press('Login as Student')
                    ->waitForLocation('/student/dashboard')
                    ->assertPathIs('/student/dashboard');
        });
    }


    // ========================================
    // TEST 02 - WRONG PASSWORD
    // ========================================

    public function test_student_cannot_login_with_wrong_password(): void
    {
        $this->browse(function (Browser $browser) {

            $browser->visit('/student/login')
                    ->type('email', 'duskstudent@test.com')
                    ->type('password', 'WrongPassword123')
                    ->press('Login as Student')
                    ->pause(1000)
                    ->assertPathIs('/student/login');
        });
    }


    // ========================================
    // TEST 03 - INVALID EMAIL FORMAT
    // ========================================

    public function test_student_login_rejects_invalid_email_format(): void
    {
        $this->browse(function (Browser $browser) {

            $browser->visit('/student/login')
                    ->type('email', 'invalid-email')
                    ->type('password', 'Test1234')
                    ->press('Login as Student')
                    ->pause(1000)
                    ->assertPathIs('/student/login');
        });
    }
        // ========================================
    // TEST 04 - EMPTY EMAIL
    // ========================================

    public function test_student_login_rejects_empty_email(): void
    {
        $this->browse(function (Browser $browser) {

            $browser->visit('/student/login')
                    ->type('password', 'Test1234')
                    ->press('Login as Student')
                    ->pause(1000)
                    ->assertPathIs('/student/login');
        });
    }
        // ========================================
    // TEST 05 - EMPTY PASSWORD
    // ========================================

    public function test_student_login_rejects_empty_password(): void
    {
        $this->browse(function (Browser $browser) {

            $browser->visit('/student/login')
                    ->type('email', 'duskstudent@test.com')
                    ->press('Login as Student')
                    ->pause(1000)
                    ->assertPathIs('/student/login');
        });
    }
}