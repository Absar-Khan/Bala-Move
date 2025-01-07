<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\BiltyController;
use App\Http\Controllers\MoneyReceiptController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\BookingForm\Tab10Controller;
use App\Http\Controllers\BookingForm\Tab2Controller;
use App\Http\Controllers\BookingForm\Tab3Controller;
use App\Http\Controllers\BookingForm\Tab4Controller;
use App\Http\Controllers\BookingForm\Tab5Controller;
use App\Http\Controllers\BookingForm\Tab6Controller;
use App\Http\Controllers\BookingForm\Tab7Controller;
use App\Http\Controllers\BookingForm\Tab8Controller;
use App\Http\Controllers\BookingForm\Tab9Controller;
use App\Http\Controllers\FrontendController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\DemoController;

use App\Http\Controllers\RepresentativeController;
use App\Http\Controllers\ReviewsController;
use App\Http\Controllers\SharePdfController;
use App\Models\Booking;
use App\Models\MoneyReceipt;
use GuzzleHttp\Psr7\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Artisan;
use Barryvdh\DomPDF\Facade as PDF;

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
    Route::get('booking/details/{booking_id}', 'details')->name('details');
    Route::get('{type}/details/{id}/{booking_type}', 'bill_details')->name('bill_details');
    Route::get('car-condition/details/{id}', 'car_condition_details')->name('bill_details');
    Route::get('booking/team/details/{booking_id}', 'team_details')->name('team_details');
    Route::get('booking/{tab}/{company_id}/{booking_id?}', 'create_booking')->middleware('check_booking_tab')->name('create_booking');
    Route::post('booking/preview/{booking_id}', 'preview')->name('booking.success');
    Route::any('booking/success/{booking_id?}', 'success')->name('booking.submit');
    Route::post('booking-search/{search}', 'booking_search')->name('booking_search');
});

Route::prefix('bookings')->as('bookings.')->controller(BookingController::class)->group(function () {

    Route::post('store/{company_id}', 'store')->name('store');
    Route::get('edit/{id}/{company_id}/{booking_id}', 'edit')->name('edit');
    Route::post('update/{id}/{company_id}', 'update')->name('update');
    Route::get('booking-preview/{booking_id}', 'preview_booking')->name('booking.preview');
    Route::get('preview/{company_id}/{booking_id}', 'preview')->name('preview');
});

Route::prefix('tab2s')->as('tab2s.')->controller(Tab2Controller::class)->group(function () {
    Route::post('store', 'store')->name('store');
    Route::get('edit/{id}/{company_id}/{booking_id}', 'edit')->name('edit');
    Route::post('update/{id}/{company_id}', 'update')->name('update');
    Route::post('update-moiving-date', 'UpdateMovingDate')->name('update-moving-date');
    Route::post('delete-moiving-date', 'DeleteMovingDate')->name('delete-moving-date');
});

Route::prefix('tab3s')->as('tab3s.')->controller(Tab3Controller::class)->group(function () {
    Route::post('store', 'store')->name('store');
    Route::get('edit/{company_id}/{booking_id}', 'edit')->name('edit');
    Route::post('update/{company_id}', 'update')->name('update');
});

Route::prefix('tab4s')->as('tab4s.')->controller(Tab4Controller::class)->group(function () {
    Route::post('store', 'store')->name('store');
    Route::get('edit/{id}/{company_id}/{booking_id}', 'edit')->name('edit');
    Route::post('update/{id}/{company_id}', 'update')->name('update');
});

Route::prefix('tab5s')->as('tab5s.')->controller(Tab5Controller::class)->group(function () {
    Route::post('store', 'store')->name('store');
    Route::get('edit/{id}/{company_id}/{booking_id}', 'edit')->name('edit');
    Route::post('update/{id}/{company_id}', 'update')->name('update');
});

Route::prefix('tab6s')->as('tab6s.')->controller(Tab6Controller::class)->group(function () {
    Route::post('store', 'store')->name('store');
    Route::get('edit/{id}/{company_id}/{booking_id}', 'edit')->name('edit');
    Route::post('update/{id}/{company_id}', 'update')->name('update');
});


Route::prefix('tab7s')->as('tab7s.')->controller(Tab7Controller::class)->group(function () {
    Route::post('store', 'store')->name('store');
    Route::get('edit/{id}/{company_id}/{booking_id}', 'edit')->name('edit');
    Route::post('update/{id}/{company_id}', 'update')->name('update');
});
Route::prefix('tab8s')->as('tab8s.')->controller(Tab8Controller::class)->group(function () {
    Route::post('store', 'store')->name('store');
    Route::get('edit/{id}/{company_id}/{booking_id}', 'edit')->name('edit');
    Route::post('update/{id}/{company_id}', 'update')->name('update');
});
Route::prefix('tab9s')->as('tab9s.')->controller(Tab9Controller::class)->group(function () {
    Route::post('store', 'store')->name('store');
    Route::get('edit/{id}/{company_id}/{booking_id}', 'edit')->name('edit');
    Route::post('update/{id}/{company_id}', 'update')->name('update');
});
Route::prefix('tab10s')->as('tab10s.')->controller(Tab10Controller::class)->group(function () {
    Route::post('store', 'store')->name('store');
    Route::get('edit/{id}/{company_id}/{booking_id}', 'edit')->name('edit');
    Route::post('update/{id}/{company_id}', 'update')->name('update');
});

Route::prefix('reviews')->as('reviews.')->controller(ReviewsController::class)->group(function () {
    Route::post('store', 'store')->name('store');
    Route::get('create/{company_id}', 'create')->name('create');
});
Route::prefix('representatives')->as('representatives.')->controller(RepresentativeController::class)->group(function () {
    Route::post('store', 'store')->name('store');
    Route::delete('representative/{id}', 'destroy')->name('destroy');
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
// Route::get('bills/signature/{receiptId}', function ($receiptId) {
//     return view('auth.pages.signature.form', compact('receiptId'));
// })->name('send.receipt');



Route::prefix('moneyreceipts')->as('moneyreceipts.')->controller(MoneyReceiptController::class)->group(
    function () {
        Route::post('upload-signature/{id}', [MoneyReceiptController::class, 'uploadSignatureBill'])->name('uploadSignature');
        Route::get('/signature/{receiptId}', [MoneyReceiptController::class, 'getRecipt'])->name('send.receipt');
    }
);
Route::prefix('billty')->as('bilties.')->controller(BiltyController::class)->group(function () {
    Route::get('bilty/share/{id}/{type?}', 'shareBiltyViaWhatsApp')->name('bilty.share_whatsapp');
});


Route::any('quotation/{id}/view-pdf', [SharePdfController::class, 'quotation'])->name('quotation');
Route::any('{type}/{id}/view-pdf/{selectedValue?}', [SharePdfController::class, 'share_data_on_whatsapp'])->name('share.whatsapp');

