<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SecureFormController;

Route::get('/secure-form', function () {
    return view('secure-form');
});

Route::post('/secure-submit', [SecureFormController::class, 'submit'])->name('secure.submit');
