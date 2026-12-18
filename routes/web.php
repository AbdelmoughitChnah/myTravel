<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\adminContoller;
use App\Http\Controllers\auth;
use App\Http\Controllers\indexController;
use App\Http\Controllers\ManagementController;
use App\Http\Controllers\reservationController;
use App\Http\Controllers\TravelController;
use App\Http\Middleware\isAdmin;
use App\Http\Middleware\islogged;
use Illuminate\Support\Facades\Route;

//auth
Route::get('/register', [auth::class, 'register'])->name('register');
Route::post('/register/user', [auth::class, 'registerUser'])->middleware('throttle:6,1')->name('registerUser');
Route::get('/login', [auth::class, 'login'])->name('login');
Route::post('/login', [auth::class, 'loginUser'])->middleware('throttle:6,1')->name('loginUser');
Route::post('/logout', [auth::class, 'logout'])->name('logout');

//users pages
Route::get('/', [indexController::class, 'index'])->name('dashboardUser');
Route::get('/user/profile', [indexController::class, 'userprofile'])->name('userprofile')->middleware(islogged::class);
Route::get('/aboutUs', [indexController::class, 'aboutus'])->name('aboutUsUser');
//user services
Route::get('/services', [TravelController::class, 'catalog'])->name('servicesUser');
Route::get('/services/safaris', [TravelController::class, 'catalog'])->defaults('category', 'safaris')->name('servicesUsersafaris');
Route::get('/services/trekking', [TravelController::class, 'catalog'])->defaults('category', 'trekking')->name('servicesUsertrekking');
Route::get('/services/beach', [TravelController::class, 'catalog'])->defaults('category', 'beach')->name('servicesUserbeach');
Route::get('/search', [TravelController::class, 'catalog'])->name('search');
Route::get('/trips/{trip:slug}', [TravelController::class, 'show'])->name('trip.show');
//////////////////////////////////////////////reservation/////////////////////////////////////////
Route::get('/reservation', [reservationController::class, 'index'])->name('reservationUser')->middleware(islogged::class);
Route::post('/reservation/store', [reservationController::class, 'reservationStore'])->name('storereservationUser')->middleware(islogged::class);
Route::get('/reservation/{id}', [reservationController::class,  'reservationShow'])->name('ShowreservationUser')->middleware(islogged::class);
Route::get('/reservation/{id}/edit', [reservationController::class, 'editreservation'])->name('editreservationUser')->middleware(islogged::class);
Route::put('/reservation/{id}/update', [reservationController::class, 'updatereservation'])->name('updatereservationUser')->middleware(islogged::class);
Route::delete('/reservation/{id}/delete', [reservationController::class, 'destroyreservation'])->name('deletereservationUser')->middleware(isAdmin::class);
//////////////////////////////////////////
Route::get('/contactUs', [indexController::class, 'contactUs'])->name('contactUsUser');
Route::post('/contactUs', [TravelController::class, 'contact'])->middleware('throttle:5,1')->name('contact.store');
//reviews
Route::get('/reviews', [TravelController::class, 'reviews'])->name('reviewsUser');
Route::post('/reviews/add', [TravelController::class, 'addReview'])->middleware([islogged::class, 'throttle:10,1'])->name('addreviewsUser');
Route::put('/reviews/modify', [TravelController::class, 'updateReview'])->middleware(islogged::class)->name('reviews.update');
Route::delete('/reviews/{review}', [TravelController::class, 'deleteReview'])->middleware(islogged::class)->name('reviews.destroy');
Route::put('/user/profile', [AccountController::class, 'update'])->middleware(islogged::class)->name('profile.update');
Route::post('/reservation/{id}/cancel', [reservationController::class, 'cancel'])->middleware(islogged::class)->name('reservation.cancel');
Route::get('/forgot-password', [AccountController::class, 'forgot'])->name('password.request');
Route::post('/forgot-password', [AccountController::class, 'sendResetLink'])->middleware('throttle:5,1')->name('password.email');
Route::get('/reset-password/{token}', [AccountController::class, 'resetForm'])->name('password.reset');
Route::post('/reset-password', [AccountController::class, 'reset'])->middleware('throttle:5,1')->name('password.update');

//admin pages
Route::get('/admin/dashboard', [ManagementController::class, 'dashboard'])->name('dashboardAdmin')->middleware(isAdmin::class);
Route::get('/admin/users', [ManagementController::class, 'users'])->name('usersAdmin')->middleware(isAdmin::class);
Route::get('/admin/trips', [ManagementController::class, 'trips'])->name('tripsAdmin')->middleware(isAdmin::class);
Route::get('/admin/account/add', [adminContoller::class, 'accountAdminUsers'])->name('accountAdminUsers')->middleware(isAdmin::class);
Route::post('/admin/account/add', [adminContoller::class, 'addaccountAdmin'])->name('addaccountAdminUsers')->middleware(isAdmin::class);
Route::get('/admin/account', [adminContoller::class, 'accountAdmin'])->name('accountAdmin')->middleware(isAdmin::class);
Route::put('/admin/account', [adminContoller::class, 'modifyaccountAdmin'])->name('modifyaccountAdmin')->middleware(isAdmin::class);

Route::middleware(isAdmin::class)->prefix('admin')->name('admin.')->group(function () {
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
