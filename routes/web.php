<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Hash;
use App\Models\Admin;
use Inertia\Inertia;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\BoardingController;
use App\Http\Controllers\OwnerController;
use App\Http\Controllers\OwnerRegistrationController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\SavedBoardingController;
use App\Http\Controllers\ContactController;


/*
|--------------------------------------------------------------------------
| Home
|--------------------------------------------------------------------------
*/

/*
|--------------------------------------------------------------------------
| Home
|--------------------------------------------------------------------------
*/

Route::get('/', function () {

    $approvedBoardingsCount = \App\Models\Boarding::where(
        'status',
        'approved'
    )->count();


    $latestBoardings = \App\Models\Boarding::where(
        'status',
        'approved'
    )
    ->latest()
    ->take(3)
    ->get();


    return view('welcome', compact(
        'approvedBoardingsCount',
        'latestBoardings'
    ));

});
/*
|--------------------------------------------------------------------------
| Common Login & Logout
|--------------------------------------------------------------------------
*/

Route::get('/login', [AuthController::class, 'login'])
    ->name('login');

Route::post('/login', [AuthController::class, 'authenticate'])
    ->name('login.authenticate');

Route::get('/student/login', [AuthController::class, 'studentLogin'])
    ->name('student.login');

Route::post('/student/login', [AuthController::class, 'studentAuthenticate'])
    ->name('student.authenticate');

Route::get('/owner/login', [AuthController::class, 'ownerLogin'])
    ->name('owner.login');

Route::post('/owner/login', [AuthController::class, 'ownerAuthenticate'])
    ->name('owner.authenticate');

Route::get('/admin/login', function () {
    return Inertia::render('Admin/Auth/Login');
})->name('admin.login');

Route::post('/admin/login', [AuthController::class, 'adminAuthenticate'])
    ->name('admin.authenticate');

Route::get('/logout', [AuthController::class, 'logout'])
    ->name('logout');


/*
|--------------------------------------------------------------------------
| Registration Selection
|--------------------------------------------------------------------------
*/

Route::get('/register', function () {
    return view('auth.register-selection');
})->name('register.selection');


/*
|--------------------------------------------------------------------------
| Student Registration
|--------------------------------------------------------------------------
*/

Route::get('/student/register', [StudentController::class, 'create'])
    ->name('student.register');

Route::post('/student/register', [StudentController::class, 'store'])
    ->name('student.store');


/*
|--------------------------------------------------------------------------
| Student Dashboard
|--------------------------------------------------------------------------
*/

Route::get('/student/dashboard', [StudentController::class, 'dashboard'])
    ->name('student.dashboard');


/*
|--------------------------------------------------------------------------
| Student Profile
|--------------------------------------------------------------------------
*/

Route::get('/student/profile', [StudentController::class, 'profile'])
    ->name('student.profile');

Route::put('/student/profile/update', [StudentController::class, 'update'])
    ->name('student.profile.update');

Route::delete('/student/profile/photo', [StudentController::class, 'deletePhoto'])
    ->name('student.delete.photo');


/*
|--------------------------------------------------------------------------
| Student Change Password
|--------------------------------------------------------------------------
*/

Route::get('/student/change-password', [StudentController::class, 'changePassword'])
    ->name('student.change.password');

Route::post('/student/change-password', [StudentController::class, 'updatePassword'])
    ->name('student.update.password');


/*
|--------------------------------------------------------------------------
| Student Forgot Password
|--------------------------------------------------------------------------
*/

Route::get('/student/forgot-password', [StudentController::class, 'forgotPassword'])
    ->name('student.forgot.password');

Route::post('/student/forgot-password', [StudentController::class, 'resetPassword'])
    ->name('student.reset.password');


/*
|--------------------------------------------------------------------------
| Boarding
|--------------------------------------------------------------------------
*/

Route::get('/boardings', [BoardingController::class, 'index'])
    ->name('boardings.index');

Route::get('/boardings/{id}', [BoardingController::class, 'show'])
    ->name('boardings.show');

Route::get('/student/boarding-details', [BoardingController::class, 'details'])
    ->name('student.boarding.details');


/*
|--------------------------------------------------------------------------
| Student Bookings
|--------------------------------------------------------------------------
*/

Route::post('/bookings/{id}', [BookingController::class, 'store'])
    ->name('bookings.store');

Route::get('/student/bookings', [BookingController::class, 'index'])
    ->name('student.bookings');


/*
|--------------------------------------------------------------------------
| Reviews
|--------------------------------------------------------------------------
*/

Route::get('/student/bookings/reviews', [ReviewController::class, 'index'])
    ->name('student.bookings.reviews');

Route::post('/student/bookings/reviews', [ReviewController::class, 'store'])
    ->name('student.bookings.reviews.store');


/*
|--------------------------------------------------------------------------
| Single Booking Details
|--------------------------------------------------------------------------
*/

Route::get('/student/bookings/{id}', [BookingController::class, 'show'])
    ->name('student.bookings.show');

/*
|--------------------------------------------------------------------------

/*
|--------------------------------------------------------------------------
| Owner Registration
|--------------------------------------------------------------------------
*/

Route::get('/owner/register', [
    OwnerRegistrationController::class,
    'create'
])->name('owner.register');

Route::post('/owner/register', [
    OwnerRegistrationController::class,
    'store'
])->name('owner.store');

/*
|--------------------------------------------------------------------------
| Owner Dashboard
|--------------------------------------------------------------------------
*/

Route::get('/owner/dashboard', [OwnerController::class, 'dashboard'])
    ->name('owner.dashboard');


/*
|--------------------------------------------------------------------------
| Owner Forgot Password
|--------------------------------------------------------------------------
*/

Route::get('/owner/forgot-password', [OwnerController::class, 'forgotPassword'])
    ->name('owner.forgot.password');

Route::post('/owner/forgot-password', [OwnerController::class, 'resetPassword'])
    ->name('owner.reset.password');


/*
|--------------------------------------------------------------------------
| Owner Boarding Management
|--------------------------------------------------------------------------
*/

// My Boardings
Route::get('/owner/boardings', [OwnerController::class, 'boardings'])
    ->name('owner.boardings');


// Add Boarding Page
Route::get('/owner/boardings/create', [OwnerController::class, 'createBoarding'])
    ->name('owner.boarding.create');


// Store New Boarding
Route::post('/owner/boardings/store', [OwnerController::class, 'storeBoarding'])
    ->name('owner.boarding.store');


// View Boarding
Route::get('/owner/boardings/{id}/view', [OwnerController::class, 'showBoarding'])
    ->name('owner.boarding.show');

Route::get('/owner/boardings/{id}/manage',[OwnerController::class,'manageBoarding'])
    ->name('owner.boarding.manage');

// Manage Boarding Page
Route::get('/owner/boardings/{id}/manage', [OwnerController::class, 'manageBoarding'])
    ->name('owner.boarding.manage');


// Edit Boarding Page
Route::get('/owner/boardings/{id}/edit', [OwnerController::class, 'editBoarding'])
    ->name('owner.boarding.edit');



// Update Boarding
Route::put('/owner/boardings/{id}', [OwnerController::class, 'updateBoarding'])
    ->name('owner.boarding.update');


// Delete Boarding
Route::delete('/owner/boardings/{id}', [OwnerController::class, 'deleteBoarding'])
    ->name('owner.boarding.delete');
/*
|--------------------------------------------------------------------------
| Owner Booking Requests
|--------------------------------------------------------------------------
*/

Route::get('/owner/bookings', [BookingController::class, 'ownerBookings'])
    ->name('owner.bookings');

Route::get('/owner/booking/{id}/approve', [BookingController::class, 'approve'])
    ->name('owner.booking.approve');

Route::get('/owner/booking/{id}/reject', [BookingController::class, 'reject'])
    ->name('owner.booking.reject');


/*
|--------------------------------------------------------------------------
| Admin Dashboard
|--------------------------------------------------------------------------
*/

Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])
    ->name('admin.dashboard');


/*
|--------------------------------------------------------------------------
| Pending Boardings - Admin
|--------------------------------------------------------------------------
*/

Route::get('/admin/pending-boardings', [AdminController::class, 'pendingBoardings'])
    ->name('admin.pending.boardings');

Route::get('/admin/approve-boarding/{id}', [AdminController::class, 'approveBoarding'])
    ->name('admin.approve.boarding');

Route::get('/admin/reject-boarding/{id}', [AdminController::class, 'rejectBoarding'])
    ->name('admin.reject.boarding');


/*
|--------------------------------------------------------------------------
| Pending Owners - Admin
|--------------------------------------------------------------------------
*/

Route::get('/admin/pending-owners', [AdminController::class, 'pendingOwners'])
    ->name('admin.pending.owners');

Route::get('/admin/approve-owner/{id}', [AdminController::class, 'approveOwner'])
    ->name('admin.approve.owner');

Route::get('/admin/reject-owner/{id}', [AdminController::class, 'rejectOwner'])
    ->name('admin.reject.owner');


/*
|--------------------------------------------------------------------------
| Create Default Admin - Temporary
|--------------------------------------------------------------------------
*/

Route::get('/create-admin', function () {

    Admin::create([
        'username' => 'admin',
        'password' => Hash::make('admin123')
    ]);

    return 'Admin Created Successfully';
});

Route::get('/admin/contact-messages',
    [ContactController::class, 'index']
)->name('admin.contacts');

/*
|--------------------------------------------------------------------------
| Student Notifications
|--------------------------------------------------------------------------
*/

Route::get('/student/notifications', [NotificationController::class, 'index'])
    ->name('student.notifications');

Route::get('/student/profile/edit', [StudentController::class, 'editProfile'])
    ->name('student.profile.edit');


/*
|--------------------------------------------------------------------------
| Student Saved Boardings
|--------------------------------------------------------------------------
*/

Route::get('/student/saved-boardings', [SavedBoardingController::class, 'index'])
    ->name('student.saved.boardings');

Route::post('/student/saved-boardings/{id}', [SavedBoardingController::class, 'store'])
    ->name('student.saved.boardings.store');

Route::delete('/student/saved-boardings/{id}', [SavedBoardingController::class, 'destroy'])
    ->name('student.saved.boardings.destroy');

// ========================================
// OWNER PROFILE
// ========================================

// View Profile
Route::get('/owner/profile', [OwnerController::class, 'profile'])
    ->name('owner.profile');

// Edit Profile Page
Route::get('/owner/profile/edit', [OwnerController::class, 'editProfile'])
    ->name('owner.profile.edit');

// Update Profile
Route::put('/owner/profile/update', [OwnerController::class, 'updateProfile'])
    ->name('owner.profile.update');

// Delete Profile Photo
Route::delete('/owner/profile/photo', [OwnerController::class, 'deleteProfilePhoto'])
    ->name('owner.profile.photo.delete');

Route::get('/admin/pending-boardings', [AdminController::class, 'pendingBoardings'])
    ->name('admin.pending.boardings');

Route::get('/admin/boardings/{id}/view', [AdminController::class, 'showBoarding'])
    ->name('admin.boarding.show');

/*
|--------------------------------------------------------------------------
| Approved Boardings - Admin
|--------------------------------------------------------------------------
*/

Route::get('/admin/approved-boardings', [AdminController::class, 'approvedBoardings'])
    ->name('admin.approved.boardings');

/*
|--------------------------------------------------------------------------
| Students Management - Admin
|--------------------------------------------------------------------------
*/

Route::get('/admin/students', [AdminController::class, 'students'])
    ->name('admin.students');

Route::get('/admin/students/{id}', [AdminController::class, 'showStudent'])
    ->name('admin.students.show');

Route::get('/admin/students/{id}/edit', [AdminController::class, 'editStudent'])
    ->name('admin.students.edit');

Route::put('/admin/students/{id}', [AdminController::class, 'updateStudent'])
    ->name('admin.students.update');

Route::delete('/admin/students/{id}', [AdminController::class, 'deleteStudent'])
    ->name('admin.students.delete');

/*
|--------------------------------------------------------------------------
| Owners Management - Admin
|--------------------------------------------------------------------------
*/

Route::get('/admin/owners', [AdminController::class, 'owners'])
    ->name('admin.owners');

Route::get('/admin/owners/{id}', [AdminController::class, 'showOwner'])
    ->name('admin.owners.show');

Route::get('/admin/owners/{id}/edit', [AdminController::class, 'editOwner'])
    ->name('admin.owners.edit');

Route::put('/admin/owners/{id}', [AdminController::class, 'updateOwner'])
    ->name('admin.owners.update');

/*
|--------------------------------------------------------------------------
| Bookings Management - Admin
|--------------------------------------------------------------------------
*/

Route::get('/admin/bookings', [AdminController::class, 'bookings'])
    ->name('admin.bookings');

Route::get('/admin/bookings/{id}', [AdminController::class, 'showBooking'])
    ->name('admin.bookings.show');

/*
|--------------------------------------------------------------------------
| About Page
|--------------------------------------------------------------------------
*/

Route::get('/about', function () {
    return view('about');
})->name('about');

/*
|--------------------------------------------------------------------------
| Services Page
|--------------------------------------------------------------------------
*/

Route::get('/services', function () {
    return view('services');
})->name('services');

/*
|--------------------------------------------------------------------------
| Contact Page
|--------------------------------------------------------------------------
*/

Route::get('/contact', function () {
    return view('contact');
})->name('contact');


/*
|--------------------------------------------------------------------------
| Contact Page
|--------------------------------------------------------------------------
*/

Route::get('/contact', function () {
    return view('contact');
})->name('contact');

Route::post('/contact', [ContactController::class, 'store'])
    ->name('contact.store');

// React Home Page Test
Route::get('/react-test', function () {
    return Inertia::render('Home');
})->name('react.home');


Route::get('/locations', function () {
    return Inertia::render('Locations');
})->name('locations.index');


Route::get('/accommodations/{city}', function ($city) {
    return Inertia::render('AccommodationListings', [
        'city' => $city,
    ]);
})->name('accommodations.city');


Route::get('/about', function () {
    return Inertia::render('About');
})->name('about');