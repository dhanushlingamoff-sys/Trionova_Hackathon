<?php

use App\Http\Controllers\PaymentController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RegistrationController;
use App\Http\Controllers\CoursePaymentController;

Route::get('/', function () {
    return view('index');
});

Route::get('/form', function() {
    return view('form');
});

Route::get('/thankyou', function() {
    return view('thankyou');
});

Route::get('/terms-conditions', function() {
    return view('terms');
});

Route::get('/privacy-policy', function() {
    return view('privacy');
});

Route::get('/copy-rights', function() {
    return view('copy_rights');
});

Route::post('/create-payment', [PaymentController::class, 'create']);

Route::get('/payment-success', [PaymentController::class, 'success'])->name('payment-success');

Route::post('/register', [RegistrationController::class, 'store'])->name('register.submit');

Route::get('/agentic-ai', function () {
    return view('agentic-ai');
});

Route::post('/course-payment', [CoursePaymentController::class, 'create']);
Route::get('/course-success', [CoursePaymentController::class, 'success'])->name('course.success');


