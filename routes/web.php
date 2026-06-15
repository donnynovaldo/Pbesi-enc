<?php

use Illuminate\Support\Facades\Route;

// ==========================================
// RUTE PENANGKAP REACT (PINTU MASUK BROWSER)
// ==========================================
Route::get('/{any}', function () {
    return view('app'); // Sesuaikan dengan nama file blade kamu (app atau welcome)
})->where('any', '.*');
