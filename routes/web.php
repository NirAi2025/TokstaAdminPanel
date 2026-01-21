<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return redirect(route('admin.login'));
});
Route::get('/login', function () {
    return redirect(route('admin.login'));
});
Route::get('/admin', function () {
    return redirect(route('admin.login'));
});

Route::get('/terms-and-conditions', [App\Http\Controllers\TermsController::class, 'index'])->name('terms.conditions');
Route::get('/privacy-policy', [App\Http\Controllers\TermsController::class, 'privacyPolicy'])->name('privacy.policy');
Route::get('/payment-policy', [App\Http\Controllers\TermsController::class, 'paymentPolicy'])->name('payment.policy');
