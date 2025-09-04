<?php

use App\Http\Controllers\MainController;
use App\Http\Middleware\AdminMiddleware;
use App\Http\Middleware\BookingMiddleware;
use App\Http\Middleware\PersistLocale;
use App\Http\Middleware\UserMiddleware;
use App\Livewire\Admin\AdminBookings;
use App\Livewire\Admin\Guests;
use App\Livewire\AdminAddOns;
use App\Livewire\AdminCalendar;
use App\Livewire\AdminOffers;
use App\Livewire\AdminPromoCodes;
use App\Livewire\Auth\SignIn;
use App\Livewire\Auth\SignUp;
use App\Livewire\Booking\BookingDetails;
use App\Livewire\Booking\BookingForm;
use App\Livewire\FeaturedArea;
use App\Livewire\Homepage;
use App\Livewire\MockPayment;
use App\Livewire\PaymentStatus;
use App\Livewire\ProcessEmailVerification;
use App\Livewire\UserDashboard;
use App\Livewire\StaffManager;
use App\Livewire\StaffDashboard;
use App\Http\Controllers\StaffInvitationController;
use Illuminate\Support\Facades\Route;

function routeGroup()
{
    return function () {

        Route::get('/', Homepage::class)->name('homePage');
        Route::get('/destinations/{slug}', FeaturedArea::class)->name('featuredArea');
        Route::get('/signup', SignUp::class)->name('signUp');
        Route::get('/signin', SignIn::class)->name('signIn');
        Route::get('/signout', [MainController::class, 'sign_out']);

        Route::get('/mock-payment/{order_reference_id}', MockPayment::class)->name('mockPayment');
        Route::get('/payment/{order_reference_id}', PaymentStatus::class)->name('paymentStatus');

        Route::get('/verification/email/{token}', ProcessEmailVerification::class)->name('processEmailVerification');

        Route::group(['middleware' => AdminMiddleware::class, 'prefix' => 'admin'], function () {
            Route::get('/offers', AdminOffers::class)->name('adminOffers');
            Route::get('/guests', AdminBookings::class)->name('adminBookings');
            Route::get('/calendar', AdminCalendar::class)->name('adminCalendar');
            Route::get('/promo-codes', AdminPromoCodes::class)->name('adminPromoCodes');
            Route::get('/add-ons', AdminAddOns::class)->name('adminAddOns');
            Route::get('/staff', StaffManager::class)->name('admin.staff');
            Route::get('/staff/dashboard', StaffDashboard::class)->name('staff.dashboard');

        });

        Route::group(['middleware' => UserMiddleware::class, 'prefix' => 'user'], function () {
            Route::get('/dashboard/{tab}', UserDashboard::class)->name('userDashboard');
        });

        Route::group(['middleware' => BookingMiddleware::class, 'prefix' => 'booking'], function () {
            Route::get('/offer/{slug}', BookingForm::class)->name('bookingForm');
            Route::get('/details/{order_reference}', BookingDetails::class)->name('bookingDetails');
        });
    };
}

Route::group(['middleware' => PersistLocale::class], routeGroup());
Route::group(['middleware' => PersistLocale::class, 'prefix' => '{locale}'], routeGroup());

// Staff invitation routes - OUTSIDE routeGroup to avoid duplication
Route::get('/staff/invitation/accept/{staff}', [StaffInvitationController::class, 'acceptInvitation'])
    ->name('staff.invitation.accept');

Route::get('/staff/invitation/status/{staff}', [StaffInvitationController::class, 'showInvitationStatus'])
    ->name('staff.invitation.status');

    
