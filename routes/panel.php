<?php

use App\Http\Controllers\Auth\ResetPasswordController;
use App\Http\Controllers\BillController;
use App\Http\Controllers\DiscountDateController;
use App\Http\Controllers\MoneyReceiptController;
use App\Http\Controllers\BiltyController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\CarConditionController;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\CompanyPolicyController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\QuotationController;
use App\Http\Controllers\ReminderController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ReviewsController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Auth::routes(
    [
        'verify' => true,
        'login' => false,
        'register' => false,
        'logout' => false
    ]
);

Route::get('/logout', [HomeController::class, 'logout'])->name('logout');

Route::group(
    ['middleware' => 'checkMail'],
    function () {
        Route::get('/', [HomeController::class, 'index'])->name('auth');

        Route::controller(UserController::class)->group(function () {
            Route::get('profile', 'editprofile')->name('myprofile');
            Route::put('edit-my-profile', 'updatemyprofile')->name('updatemyprofile');
            Route::get('discount', 'discount_setting')->name('discount_setting');
            Route::get('discount-date', 'date_discount_setting')->name('date_discount_setting');
            Route::post('startvalue', 'start_value')->name('start_value');
            Route::get('schedule/{date?}', 'schedule')->name('schedule');
        });

        Route::prefix('discountdates')->as('discountdates.')->controller(DiscountDateController::class)->group(function () {
            Route::get('create', 'create')->name('create');
            Route::post('store', 'store')->name('store');
        });

        Route::prefix('reminder')->as('reminder.')->controller(ReminderController::class)->group(function () {
            Route::get('', 'index')->name('index');
            Route::get('create/{id?}', 'create')->name('create');
            Route::post('store', 'store')->name('store');
            Route::get('{id}/edit', 'edit')->name('edit');
            Route::put('{id}/update', 'update')->name('update');
            Route::get('confirm/{date}/reminder', 'confirm_reminder_date')->name('confirm_date');

        });

        Route::get('password-change', [ResetPasswordController::class, 'changePassword'])->name('change_password');
        Route::post('change-password/update', [ResetPasswordController::class, 'updatePassword'])->name('update_password');

        Route::prefix('companies')->as('companies.')->controller(CompanyController::class)->middleware(['isAdmin'])->group(function () {
            Route::get('', 'index')->name('index')->middleware('can:all_companies');
            Route::get('create', 'create')->name('create')->middleware('can:add_company');
            Route::get('show/{company}', 'show')->name('show')->middleware('can:view_company');
            Route::post('store', 'store')->name('store')->middleware('can:add_company');
            Route::get('{company}/edit', 'edit')->name('edit')->middleware('can:edit_company');
            Route::put('update/{company}', 'update')->name('update')->middleware('can:edit_company');
            Route::delete('delete/{company}', 'delete')->name('destroy')->middleware('can:delete_company');
        });

        Route::prefix('employees')->as('employee.')->controller(EmployeeController::class)->middleware(['isAdmin'])->group(function () {
            Route::get('', 'index')->name('index')->middleware('can:all_employees');
            Route::get('create', 'create')->name('create')->middleware('can:add_employee');
            Route::get('show/{employee}', 'show')->name('show')->middleware('can:view_employee');
            Route::post('store', 'store')->name('store')->middleware('can:add_employee');
            Route::get('{employee}/edit', 'edit')->name('edit')->middleware('can:edit_employee');
            Route::put('update/{employee}', 'update')->name('update')->middleware('can:edit_employee');
            Route::delete('delete/{employee}', 'destroy')->name('destroy')->middleware('can:delete_employee');
        });

        Route::controller(BookingController::class)->as('bookings.')->group(function () {
            // dd('dfg');
            Route::get('onsite-bookings', 'onsite_bookings')->name('onsite')->middleware('can:all_bookings');
            Route::get('confirm/{date}/bookings', 'confirm_bookings_date')->name('confirm_date')->middleware('can:all_bookings');
            Route::get('confirm-bookings', 'confirm_bookings')->name('confirm')->middleware('can:all_bookings');
            Route::post('change-confirm', 'change_confirm')->name('change_confirm')->middleware('can:all_bookings');
            Route::post('cancel-booking', 'cancel_booking')->name('cancel')->middleware('can:all_bookings');
            Route::post('complete-booking', 'complete_booking')->name('complete')->middleware('can:all_bookings');
            Route::post('add-crew', 'add_crew')->name('add_crew')->middleware('can:all_bookings');
            Route::post('add-vehicle-number', 'add_vehicle_number')->name('add_vehicle_number')->middleware('can:all_bookings');
            Route::post('add-dispatch', 'add_dispatch_note')->name('add_dispatch')->middleware('can:all_bookings');

            Route::get('create/onsite', 'onsite_create')->name('onsite_create')->middleware('can:onsite_create');
            Route::post('create/onsite/store', 'onsite_store')->name('onsite_store')->middleware('can:onsite_create');
            Route::get('edit/onsite/edit/{id}', 'onsite_edit')->name('onsite_edit');
            Route::Delete('destroy/{id}', 'destroy')->name('destroy');
            Route::post('update/onsite/update/{id}', 'onsite_update')->name('onsite_update')->middleware('can:onsite_create');
            Route::post('change/status/booking', 'change_status')->name('change_status');
            Route::post('change/moving-date', 'change_date')->name('change_date');
            Route::post('change/visit-date', 'change_visit_date')->name('change_visit_date');
            Route::get('booking/history/{id}', 'BookingHistory')->name('booking_history');

            Route::prefix('bookings')->group(function () {
                Route::get('detail/{booking_id}', 'show')->name('show')->middleware('can:view_booking');
                Route::get('booking-detail/{booking_id}', 'booking_show')->name('booking_show')->middleware('can:view_booking');
                Route::get('create/onsite', 'onsite_create')->name('onsite_create')->middleware('can:onsite_create');
                Route::post('create/onsite/store', 'onsite_store')->name('onsite_store')->middleware('can:onsite_create');
                Route::post('change/status/booking', 'change_status')->name('change_status');
                Route::post('discount/booking', 'discount')->name('discount');
                Route::post('share', 'shareWithCustomer')->name('share_with_customer');
                Route::post('share/{id}', 'shareDetailOnEmail')->name('share_pdf_detail_on_email');
                Route::post('set-permission', 'storePermissions')->name('store_permissions');
                Route::Delete('destroy/{id}', 'destroy')->name('destroy');


                Route::middleware(['booking_status'])->group(function () {
                    Route::get('{booking}', 'index')->name('index')->middleware('can:all_bookings');
                });
            });
        });

        Route::prefix('reviews')->as('reviews.')->controller(ReviewsController::class)->group(function () {
            Route::get('', 'index')->name('index');
        });

        Route::prefix('moneyreceipts')->as('moneyreceipts.')->controller(MoneyReceiptController::class)->group(function () {
            Route::get('', 'index')->name('index');
            // Route::post('store', 'store')->name('store');
            Route::get('create', 'create')->name('create');
            Route::get('edit/{id}', 'edit')->name('edit');
            Route::post('update/{id}', 'update')->name('update');
            Route::get('destroy/{id}', 'destroy')->name('destroy');
            Route::get('show/{id}', 'show')->name('show');
            // Route::post('{bilty}/upload-signature', 'uploadSignature')->name('uploadSignature');
            Route::get('{id}/view-pdf', 'viewPdf')->name('viewPdf');
            Route::get('{id}/download-pdf', 'downloadPdf')->name('downloadPdf');
        });
        Route::prefix('moneyreceipts')->as('moneyreceipts.')->controller(MoneyReceiptController::class)->group(function () {
            Route::get('', 'index')->name('index');
            Route::post('store', 'store')->name('store');
            Route::get('create', 'create')->name('create');
            Route::get('receipt/{id}', 'receipt')->name('receipt');
            Route::post('{bilty}/upload-signature', 'uploadSignature')->name('uploadSignature');
            Route::get('{id}/view-pdf', 'viewPdf')->name('viewPdf');
            Route::get('{id}/download-pdf', 'downloadPdf')->name('downloadPdf');
        });
        Route::prefix('bills')->as('bills.')->controller(BillController::class)->group(function () {
            Route::get('/export-to-ca/{type}',  'exportToCA')->name('shareToCA');
            Route::get('{type}', 'index')->name('index');
            Route::post('store', 'store')->name('store');
            Route::get('create/{type}', 'create')->name('create');
            Route::get('receipt/{id}/{type}', 'receipt')->name('receipt');
            Route::get('edit/{id}/{type}', 'edit')->name('edit');
            Route::post('update/{id}/{type}', 'update')->name('update');
            Route::get('destroy/{id}/{type}', 'destroy')->name('destroy');
            Route::get('show/{id}/{type}', 'show')->name('show');
            Route::post('{bilty}/upload-signature', 'uploadSignature')->name('uploadSignature');
            Route::get('{id}/view-pdf/{type}', 'viewPdf')->name('viewPdf');
            Route::get('{id}/download-pdf/{type}', 'downloadPdf')->name('downloadPdf');


        });


        Route::prefix('billty')->as('bilties.')->controller(BiltyController::class)->group(function () {
            Route::get('', 'index')->name('index');
            Route::post('store', 'store')->name('store');
            Route::get('create', 'create')->name('create');
            Route::get('receipt/{id}/{billty}', 'receipt')->name('receipt');
            Route::get('edit/{id}', 'edit')->name('edit');
            Route::post('update/{id}', 'update')->name('update');
            Route::get('destroy/{id}', 'destroy')->name('destroy');
            Route::get('show/{id}', 'show')->name('show');
            Route::get('bilty/details/{bilty_id}', 'bilty_details')->name('bilty_details');
            Route::post('share/{id}', 'share_bilty')->name('share');


            Route::post('{bilty}/upload-signature', 'uploadSignature')->name('uploadSignature');
            Route::get('view-receipt-pdf/{id}/{type}', 'viewPdf')->name('viewPdf');
            Route::get('download-receipt-pdf/{id}/{type}', 'downloadPdf')->name('downloadPdf');
        });

        Route::prefix('car-condition')->as('carconditions.')->controller(CarConditionController::class)->group(function () {
            Route::get('', 'index')->name('index');
            Route::post('store', 'store')->name('store');
            Route::get('create/{id?}', 'create')->name('create');
            Route::get('edit/{id}', 'edit')->name('edit');
            Route::post('update/{id}', 'update')->name('update');
            Route::get('destroy/{id}', 'destroy')->name('destroy');
            Route::get('show/{id}', 'show')->name('show');
            Route::get('{id}/view-pdf', 'viewPdf')->name('viewPdf');
            Route::get('{id}/download-pdf', 'downloadPdf')->name('downloadPdf');
        });
        Route::prefix('quotation')->as('quotations.')->controller(QuotationController::class)->group(function () {
            Route::middleware(['booking_status'])->group(function () {
                Route::get('{booking}', 'index')->name('index')->middleware('can:all_bookings');
            });
            // Route::get('', 'index')->name('index');
            Route::get('{id}/view-pdf', 'viewPdf')->name('viewPdf');
            Route::get('{id}/download-pdf', 'downloadPdf')->name('downloadPdf');
        });

        Route::prefix('roles')->as('roles.')->controller(RoleController::class)->group(function () {
            Route::get('', 'index')->name('index')->middleware('can:roles');
            Route::post('store', 'store')->name('store')->middleware('can:add_role');
            Route::put('update/{role}', 'update')->name('update')->middleware('can:edit_role');
            Route::delete('delete/{role}', 'destroy')->name('destroy')->middleware('can:delete_role');

            Route::post('assign/permission', 'assign_permission')->name('assign_permission')->middleware('can:assgin_permission');
        });

        Route::prefix('s')->as('settings.')->middleware('can:site_setting')->controller(SettingController::class)->group(function () {

            Route::get('{blade}', 'index')->name('index');

            Route::put('basic_info/update', 'basic_info')->name('basic_info');
            Route::put('smtp/update', 'smtp_update')->name('smtp_update');
            Route::post('clear-cache', 'clear_cache')->name('clear_cache');
        });
        Route::prefix('company-policies')->as('companypolicies.')->middleware(['auth', 'role:company'])->controller(CompanyPolicyController::class)->group(function () {
            Route::get('terms-conditions', 'edit_terms')->name('edit_terms');
            Route::put('update_terms', 'update_terms')->name('update_terms');
            Route::get('privacy-policy', 'edit_privacy')->name('edit_privacy');
            Route::put('update_privacy', 'update_privacy')->name('update_privacy');
            Route::put('{id}/status/{status}', 'updateStatus')->name('update_status');
            Route::post('term/{id}', 'term')->name('term');
            Route::post('term/{id}', 'term')->name('term');
            Route::get('reverse_term/{id}', 'reverseterm')->name('reverse_term');
        });
    }
);

Route::get('/test', function(){
    dd('test');
    return true;
})->name('test');
