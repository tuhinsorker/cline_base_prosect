<?php

use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Broadcast;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

// Login, logout and password reset. Public sign-up is off: admins create accounts in User Management.
Auth::routes(['register' => false]);
Broadcast::routes(['middleware' => ['web', 'auth']]);

Route::group(['middleware' => ['auth', 'isAdmin']], function () {
    Route::get('/dashboard', [HomeController::class, 'index'])->name('home');
    Route::get('/registrationchart', [HomeController::class, 'userregistrationcount'])->name('registrationchart');
});

Route::group(['middleware' => ['auth']], function () {
    Route::get('/dashboard/home', [HomeController::class, 'staffHome'])->name('staffHome');
    Route::get('/profile', [HomeController::class, 'myProfile'])->name('myProfile');
    Route::get('/dashboard/profile/edit', [HomeController::class, 'editMyProfile'])->name('editMyProfile');
});

// Runs artisan cache commands, so admins only.
Route::get('/all-clear', [HomeController::class, 'allClear'])->name('all_clear')
    ->middleware(['auth', 'permission:update_setting']);

Route::get('/refresh-csrf', function () {
    return response()->json(['token' => csrf_token()]);
});
