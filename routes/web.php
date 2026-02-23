<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\MainController;
use App\Http\Controllers\VendorController;
use Illuminate\Support\Facades\Route;


// GUEST ROUTES ======================================================================



// unauthenticated users
Route::middleware(['guest'])->group(function(){

    // authentication - login
    Route::get('/login', [AuthController::class, 'login'])->name('login');
    Route::post('/login', [AuthController::class, 'loginSubmit'])->name('login.submit');

    // conclude new vendor
    Route::get('/conclude-registration/{code}', [AuthController::class, 'concludeRegistration'])->name('conclude.registration');
    Route::get('/define-password', [AuthController::class, 'definePassword'])->name('define.password');
    Route::post('/define-password', [AuthController::class, 'definePasswordSubmit'])->name('define.password.submit');
    Route::get('/define-password-success', [AuthController::class, 'definePasswordSucess'])->name('define.password.success');

    // password reset
    Route::get('/password-reset/{code}', [AuthController::class, 'passwordReset'])->name('password.reset');

    // recover password
    Route::get('/recover-password', [AuthController::class, 'recoverPassword'])->name('recover.password');
    Route::post('/recover-password', [AuthController::class, 'recoverPasswordSubmit'])->name('recover.password.submit');

    // define new password
    Route::get('/recover-password-define-new/{code}', [AuthController::class, 'recoverPasswordDefineNew'])->name('recover.password.define.new');
    Route::post('/recover-password-define-new', [AuthController::class, 'recoverPasswordDefineNewSubmit'])->name('recover.password.define.new.submit');

});


// AUTH ROUTES ======================================================================


// for all authenticated
Route::middleware(['auth'])->group(function(){

    // home
    Route::get('/', [VendorController::class, 'index'])->name('vendor.home');



    // change password
    Route::get('/change-password', [AuthController::class, 'changePassword'])->name('change.password');
    Route::post('/change-password', [AuthController::class, 'changePasswordSubmit'])->name('change.password.submit');

    // logout
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

});





// just for admin
Route::middleware(['auth', 'can:admin'])->group(function(){

    // form admin
    Route::get('/admin', [AdminController::class, 'index'])->name('admin.home');
});


// for vendor and user
Route::middleware(['auth', 'can:admin_and_vendor'])->group(function(){
    // form vendor and user
});


// for vendor
Route::middleware(['auth', 'can:vendor'])->group(function(){
    // form vendor
});


// for user
Route::middleware(['auth', 'can:vendor'])->group(function(){
    // form vendor
});

