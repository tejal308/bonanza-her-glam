<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\OwnerController;
use App\Http\Controllers\OwnerRegisterController;
use App\Http\Controllers\OwnerLoginController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\OfferController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\UserServiceController;
use App\Http\Controllers\UserProductController;
use App\Http\Controllers\UserOfferController;
use App\Http\Controllers\UserNotificationController;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\OwnerdynamicController;
use App\Http\Controllers\UserHomeController;

// Home page
Route::get('/', function () {
    return view('common/home');
})->name('home');

//login
Route::get('/login', [LoginController::class, 'create'])->name('login');
Route::post('/login', [LoginController::class, 'store'])->name('login.store');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

//Register
Route::get('/register', [RegisterController::class, 'create'])->name('register');
Route::post('/register', [RegisterController::class, 'store'])->name('register.store');

// About Us
Route::get('/about', function () {
    return view('common/about');
})->name('about');

// Contact Us
Route::get('/contact_us', function () {
    return view('common/contact_us');
})->name('contact_us');

// Terms & Conditions
Route::get('/terms', function () {
    return view('common/terms');
})->name('terms');

// Privacy Policy
Route::get('/privacy_policy', function () {
    return view('common/privacy_policy');
})->name('privacy_policy');


//-----------
//users Routes
//-----------

// About Us
Route::get('user/about', function () {
    return view('user/about');
})->name('user.about');

// Contact Us
Route::get('user/contact_us', function () {
    return view('user/contact_us');
})->name('user.contact_us');
Route::post('/contact/store', [ContactController::class,'store'])->name('contact.store');

// Terms & Conditions
Route::get('user/terms', function () {
    return view('user/terms');
})->name('user.terms');

// Privacy Policy
Route::get('user/privacy_policy', function () {
    return view('user/privacy_policy');
})->name('user.privacy_policy');

//home
Route::get('user/home', [UserHomeController::class, 'home'])->name('user.home');

//profile
Route::get('user/profile', [RegisterController::class, 'profile'])
    ->name('user.profile');

//services
Route::get('user/services', [UserServiceController::class, 'index'])->name('user.services');

//products
Route::get('user/products', [UserProductController::class, 'index'])
        ->name('user.products');

//offers
Route::get('user/offers', [UserOfferController::class, 'index'])->name('user.offers');
Route::get('user/book-appointment/{service_id}', [AppointmentController::class, 'create'])
     ->name('user.book-appointment');

//notofication
Route::get('user/notifications', [UserNotificationController::class, 'index'])
    ->name('user.notifications');
Route::get('user/notifications/read/{id}', [UserNotificationController::class, 'markAsRead'])
    ->name('user.notifications.read');

//appointments
// Book Appointment – Service List Page
Route::get('/book-appointment',
    [AppointmentController::class,'servicesPage'])
    ->name('appointment.services');

// Open Appointment Form
Route::get('/book-appointment/{id}',
    [AppointmentController::class,'create'])
    ->name('appointment.create');

// Store Appointment
Route::post('/book-appointment/store',
    [AppointmentController::class,'store'])
    ->name('appointment.store');

// My Appointments Page
Route::get('/my-appointments',
    [AppointmentController::class,'myAppointments'])
    ->name('appointment.my');
//------------
//Admin Routes
//------------

//home
Route::get('/owner/home', [OwnerdynamicController::class, 'home'])->name('owner.home');

//Register
Route::get('/owner/register', [OwnerRegisterController::class, 'create'])->name('owner.register');
Route::post('/owner/register', [OwnerRegisterController::class, 'store'])->name('owner.register.store');

//login
Route::get('/owner/login', [OwnerLoginController::class, 'create'])->name('owner.login');
Route::post('/owner/login', [OwnerLoginController::class, 'store'])->name('owner.login.store');
Route::get('/owner/logout', [OwnerLoginController::class, 'logout'])->name('owner.logout');

//profile
Route::get('owner/profile', [OwnerController::class, 'profile'])
    ->name('owner.profile');

//users_details
Route::get('/owner/users', [OwnerController::class, 'users'])->name('owner.users');
Route::get('/owner/approve/{id}', [OwnerController::class, 'approve'])->name('owner.approve');
Route::get('/owner/reject/{id}', [OwnerController::class, 'reject'])->name('owner.reject');
Route::get('/owner/block/{id}', [OwnerController::class, 'block'])->name('owner.block');

//service
Route::resource('services', ServiceController::class);

//offers
Route::resource('offers', OfferController::class);

//notification
Route::resource('notifications', NotificationController::class);

//products
Route::resource('products', ProductController::class);

//appointments
// Owner Appointment List
Route::get('/owner/appointments',
    [AppointmentController::class,'index'])
    ->name('owner.appointments');

// Owner Approve / Reject
Route::post('/owner/appointments/status/{id}',
    [AppointmentController::class,'updateStatus'])
    ->name('owner.appointments.status');

//reviews
Route::get('/owner/contact-messages', [ContactController::class,'index'])
    ->name('owner.contact.messages');