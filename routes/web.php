<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\AdminAccountController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ManagementController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ReservationController;
use App\Http\Controllers\TravelController;
use App\Http\Middleware\isAdmin;
use Illuminate\Support\Facades\Route;

Route::get('/', [PageController::class, 'index'])->name('dashboardUser');
Route::get('/aboutUs', [PageController::class, 'aboutus'])->name('aboutUsUser');
Route::get('/contactUs', [PageController::class, 'contactUs'])->name('contactUsUser');
Route::post('/contactUs', [TravelController::class, 'contact'])->middleware('throttle:5,1')->name('contact.store');

Route::get('/services', [TravelController::class, 'catalog'])->name('servicesUser');
Route::get('/services/safaris', [TravelController::class, 'catalog'])->defaults('category', 'safaris')->name('servicesUsersafaris');
Route::get('/services/trekking', [TravelController::class, 'catalog'])->defaults('category', 'trekking')->name('servicesUsertrekking');
Route::get('/services/beach', [TravelController::class, 'catalog'])->defaults('category', 'beach')->name('servicesUserbeach');
Route::get('/search', [TravelController::class, 'catalog'])->name('search');
Route::get('/trips/{trip:slug}', [TravelController::class, 'show'])->name('trip.show');
Route::get('/reviews', [TravelController::class, 'reviews'])->name('reviewsUser');

Route::get('/register', [AuthController::class, 'register'])->name('register');
Route::post('/register/user', [AuthController::class, 'registerUser'])->middleware('throttle:6,1')->name('registerUser');
Route::get('/login', [AuthController::class, 'login'])->name('login');
Route::post('/login', [AuthController::class, 'loginUser'])->middleware('throttle:6,1')->name('loginUser');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::get('/forgot-password', [AccountController::class, 'forgot'])->name('password.request');
Route::post('/forgot-password', [AccountController::class, 'sendResetLink'])->middleware('throttle:5,1')->name('password.email');
Route::get('/reset-password/{token}', [AccountController::class, 'resetForm'])->name('password.reset');
Route::post('/reset-password', [AccountController::class, 'reset'])->middleware('throttle:5,1')->name('password.update');

Route::middleware('auth')->group(function () {
    Route::get('/user/profile', [PageController::class, 'userprofile'])->name('userprofile');
    Route::put('/user/profile', [AccountController::class, 'update'])->name('profile.update');
    Route::get('/reservation', [ReservationController::class, 'index'])->name('reservationUser');
    Route::post('/reservation/store', [ReservationController::class, 'reservationStore'])->name('storereservationUser');
    Route::get('/reservation/{id}', [ReservationController::class, 'reservationShow'])->name('ShowreservationUser');
    Route::get('/reservation/{id}/edit', [ReservationController::class, 'editreservation'])->name('editreservationUser');
    Route::put('/reservation/{id}/update', [ReservationController::class, 'updatereservation'])->name('updatereservationUser');
    Route::post('/reservation/{id}/cancel', [ReservationController::class, 'cancel'])->name('reservation.cancel');
    Route::delete('/reservation/{id}/delete', [ReservationController::class, 'destroyreservation'])->middleware(isAdmin::class)->name('deletereservationUser');
    Route::post('/reviews/add', [TravelController::class, 'addReview'])->middleware('throttle:10,1')->name('addreviewsUser');
    Route::put('/reviews/modify', [TravelController::class, 'updateReview'])->name('reviews.update');
    Route::delete('/reviews/{review}', [TravelController::class, 'deleteReview'])->name('reviews.destroy');
});

Route::middleware(['auth', isAdmin::class])->prefix('admin')->group(function () {
    Route::get('/dashboard', [ManagementController::class, 'dashboard'])->name('dashboardAdmin');
    Route::get('/users', [ManagementController::class, 'users'])->name('usersAdmin');
    Route::get('/trips', [ManagementController::class, 'trips'])->name('tripsAdmin');
    Route::get('/account/add', [AdminAccountController::class, 'accountAdminUsers'])->name('accountAdminUsers');
    Route::post('/account/add', [AdminAccountController::class, 'addaccountAdmin'])->name('addaccountAdminUsers');
    Route::get('/account', [AdminAccountController::class, 'accountAdmin'])->name('accountAdmin');
    Route::put('/account', [AdminAccountController::class, 'modifyaccountAdmin'])->name('modifyaccountAdmin');

    Route::name('admin.')->group(function () {
        Route::get('/trips/create', [ManagementController::class, 'tripForm'])->name('trips.create');
        Route::post('/trips', [ManagementController::class, 'saveTrip'])->name('trips.store');
        Route::get('/trips/{trip}/edit', [ManagementController::class, 'tripForm'])->name('trips.edit');
        Route::put('/trips/{trip}', [ManagementController::class, 'saveTrip'])->name('trips.update');
        Route::delete('/trips/{trip}', [ManagementController::class, 'archiveTrip'])->name('trips.destroy');
        Route::post('/trips/{trip}/restore', [ManagementController::class, 'restoreTrip'])->withTrashed()->name('trips.restore');
        Route::get('/reservations', [ManagementController::class, 'reservations'])->name('reservations');
        Route::put('/reservations/{reservation}/status', [ManagementController::class, 'status'])->name('reservations.status');
        Route::get('/users/{user}/edit', [ManagementController::class, 'userForm'])->name('users.edit');
        Route::put('/users/{user}', [ManagementController::class, 'updateUser'])->name('users.update');
        Route::delete('/users/{user}', [ManagementController::class, 'deleteUser'])->name('users.destroy');
        Route::get('/messages', [ManagementController::class, 'messages'])->name('messages');
        Route::get('/messages/{message}', [ManagementController::class, 'message'])->name('messages.show');
        Route::put('/messages/{message}', [ManagementController::class, 'resolveMessage'])->name('messages.update');
        Route::get('/reviews', [ManagementController::class, 'reviews'])->name('reviews');
    });
});
