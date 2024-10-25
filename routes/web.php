<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\BookingForm\Tab2Controller;
use App\Http\Controllers\BookingForm\Tab3Controller;
use App\Http\Controllers\BookingForm\Tab4Controller;
use App\Http\Controllers\BookingForm\Tab5Controller;
use App\Http\Controllers\BookingForm\Tab6Controller;
use App\Http\Controllers\FrontendController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\DemoController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Artisan;

Route::get('/clear', function () {
    Artisan::call('config:cache');
    Artisan::call('cache:clear');
    Artisan::call('route:clear');
    Artisan::call('view:clear');

    Artisan::call('migrate:fresh --seed');
    return "Cleared";
});

Route::controller(FrontendController::class)->group(function () {
    Route::get('', 'index')->name('welcome');
    Route::get('about', 'about')->name('about');
    Route::get('contact', 'contact')->name('contact');
    Route::get('book-demo', 'bookdemo')->name('bookdemo');

    Route::get('booking/{tab}/{company_id}/{job_no?}', 'create_booking')->name('create_booking');
    Route::post('booking/success', 'success')->name('booking.success');
});


Route::prefix('bookings')->as('bookings.')->controller(BookingController::class)->group(function () {
    Route::post('store/{company_id}/{tab}', 'store')->name('store');
});
// Tab2 routes
Route::prefix('tab2s')->as('tab2s.')->controller(Tab2Controller::class)->group(function () {
    Route::post('store/{company_id}/{tab}', 'store')->name('store');
});
// Tab3 routes
Route::prefix('tab3s')->as('tab3s.')->controller(Tab3Controller::class)->group(function () {
    Route::post('store/{company_id}/{tab}', 'store')->name('store');
});
// Tab4 routes
Route::prefix('tab4s')->as('tab4s.')->controller(Tab4Controller::class)->group(function () {
    Route::post('store/{company_id}/{tab}', 'store')->name('store');
});
// Tab5 routes
Route::prefix('tab5s')->as('tab5s.')->controller(Tab5Controller::class)->group(function () {
    Route::post('store/{company_id}/{tab}', 'store')->name('store');
});
// Tab6 routes
Route::prefix('tab6s')->as('tab6s.')->controller(Tab6Controller::class)->group(function () {
    Route::post('store/{company_id}/{tab}', 'store')->name('store');
});


Route::post('/bookdemo', [DemoController::class, 'bookdemo'])->name('savedemorequest');
Route::post('/contact', [ContactController::class, 'contact'])->name('savecontactrequest');

Route::prefix('/account/')->group(function () {
    Route::controller(LoginController::class)->group(function () {
        Route::get('signin', 'showLoginForm')->name('login');
        Route::post('signin', 'login');
    });

    Route::controller(RegisterController::class)->group(function () {
        Route::get('signup', 'showRegistrationForm')->name('register');
        Route::post('signup', 'register');
    });

    Route::get('verify', function () {
        return view('auth.verify');
    })->name('verify_email')->middleware('CheckVerifiedAccount');
});
