<?php

namespace Tests\Browser;

use App\Models\Student;
use Illuminate\Support\Facades\Hash;
use Laravel\Dusk\Browser;
use Tests\DuskTestCase;

class AdminStudentTest extends DuskTestCase
{
    // ========================================
    // TEST 01 - VIEW STUDENTS LIST
    // ========================================

    public function test_admin_can_view_students_list(): void
    {
        Student::where('id', 1)->update([
            'full_name' => 'Dusk Test Student',
            'email' => 'duskstudent@test.com',
            'phone' => '0771234567',
            'university' => 'ATI Anuradhapura',
            'course' => 'HNDIT'
        ]);

        $this->browse(function (Browser $browser) {

            $browser->visit('/admin/login')
                    ->type('username', 'duskadmin')
                    ->type('password', 'Test1234')
                    ->press('Access Admin Dashboard')
                    ->waitForLocation('/admin/dashboard');

            $browser->visit('/admin/students')
                    ->waitForText('Students', 10)
                    ->assertSee('Students')
                    ->assertSee('Student Name')
                    ->assertSee('Email')
                    ->assertSee('Phone')
                    ->assertSee('Gender')
                    ->assertSee('University')
                    ->assertSee('Course')
                    ->assertSee('Dusk Test Student')
                    ->assertSee('duskstudent@test.com')
                    ->assertSee('View');
        });
    }


    // ========================================
    // TEST 02 - VIEW STUDENT DETAILS
    // ========================================

    public function test_admin_can_view_student_details(): void
    {
        Student::where('id', 1)->update([
            'full_name' => 'Dusk Test Student',
            'email' => 'duskstudent@test.com',
            'phone' => '0771234567',
            'university' => 'ATI Anuradhapura',
            'course' => 'HNDIT'
        ]);

        $this->browse(function (Browser $browser) {

            $browser->visit('/admin/login')
                    ->type('username', 'duskadmin')
                    ->type('password', 'Test1234')
                    ->press('Access Admin Dashboard')
                    ->waitForLocation('/admin/dashboard');

            // OPEN EXACT STUDENT DETAILS PAGE
            $browser->visit('/admin/students/1')
                    ->waitForText('Student Details', 10)
                    ->assertSee('Student Details')
                    ->assertSee('Personal Information')
                    ->assertSee('Dusk Test Student')
                    ->assertSee('duskstudent@test.com')
                    ->assertSee('Full Name')
                    ->assertSee('Email Address')
                    ->assertSee('Phone Number')
                    ->assertSee('Gender')
                    ->assertSee('University')
                    ->assertSee('Course')
                    ->assertSee('Username')
                    ->assertSee('Address')
                    ->assertSee('Edit Student')
                    ->assertSee('Delete Student');
        });
    }


    // ========================================
    // TEST 03 - UPDATE STUDENT
    // ========================================

    public function test_admin_can_update_student(): void
    {
        Student::where('id', 1)->update([
            'full_name' => 'Dusk Test Student',
            'email' => 'duskstudent@test.com',
            'phone' => '0771234567',
            'university' => 'ATI Anuradhapura',
            'course' => 'HNDIT'
        ]);

        $this->browse(function (Browser $browser) {

            $browser->visit('/admin/login')
                    ->type('username', 'duskadmin')
                    ->type('password', 'Test1234')
                    ->press('Access Admin Dashboard')
                    ->waitForLocation('/admin/dashboard');

            $browser->visit('/admin/students/1/edit')
                    ->waitForText('Edit Student', 10)
                    ->assertSee('Edit Student');

            $browser->clear('full_name')
                    ->type('full_name', 'Dusk Updated Student')
                    ->clear('phone')
                    ->type('phone', '0771112233')
                    ->clear('university')
                    ->type('university', 'ATI Anuradhapura')
                    ->clear('course')
                    ->type('course', 'HNDIT')
                    ->press('Update Student')
                    ->pause(1000)
                    ->assertSee('Dusk Updated Student')
                    ->assertSee('0771112233')
                    ->assertSee('ATI Anuradhapura')
                    ->assertSee('HNDIT');
        });

        // RESTORE ORIGINAL STUDENT DATA
        Student::where('id', 1)->update([
            'full_name' => 'Dusk Test Student',
            'phone' => '0771234567',
            'university' => 'ATI Anuradhapura',
            'course' => 'HNDIT'
        ]);
    }


    // ========================================
    // TEST 04 - DELETE STUDENT
    // ========================================

    public function test_admin_can_delete_student(): void
    {
        // CREATE OR RESET DELETE TEST STUDENT
        $student = Student::updateOrCreate(
            [
                'student_id' => 'DUSK002'
            ],
            [
                'full_name' => 'Dusk Delete Student',
                'email' => 'deletestudent@test.com',
                'phone' => '0751234567',
                'nic' => '200212345678',
                'gender' => 'Male',
                'university' => 'ATI Anuradhapura',
                'course' => 'HNDIT',
                'address' => 'Test Student Address',
                'username' => 'duskdeletestudent',
                'password' => Hash::make('Test1234')
            ]
        );

        $this->browse(function (Browser $browser) use ($student) {

            $browser->visit('/admin/login')
                    ->type('username', 'duskadmin')
                    ->type('password', 'Test1234')
                    ->press('Access Admin Dashboard')
                    ->waitForLocation('/admin/dashboard');

            // CHECK STUDENT EXISTS
            $browser->visit('/admin/students')
                    ->waitForText('Dusk Delete Student', 10)
                    ->assertSee('Dusk Delete Student');

            // OPEN EXACT STUDENT DETAILS PAGE
            $browser->visit('/admin/students/' . $student->id)
                    ->waitForText('Student Details', 10)
                    ->assertSee('Dusk Delete Student')
                    ->press('Delete Student')
                    ->waitForText('Are you sure?', 10)
                    ->assertSee('Dusk Delete Student')
                    ->press('Yes, Delete')
                    ->pause(1500);

            // CHECK STUDENT REMOVED
            $browser->visit('/admin/students')
                    ->waitForText('Students', 10)
                    ->assertDontSee('Dusk Delete Student');
        });
    }
}