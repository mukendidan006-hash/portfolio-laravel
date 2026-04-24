PHP
<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
});


use App\Http\Controllers\MessageController;

Route::get('/contact', function () {
    return view('contact');
});

Route::post('/contact', [MessageController::class, 'store']);

Route::get('/message',[MessageController::class, 'index']);