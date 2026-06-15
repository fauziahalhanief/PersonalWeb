<?php

use Illuminate\Support\Facades\Routes;
use App\Http\Controllers\ContactController;

Route::resource('contact', ContactController::class);

Route::get('/', function () {
    return view('home');
});

Route::get('/about', function () {
    return view('about');
});

Route::get('/cv', function () {
    return view('cv');
});

Route::get('/likes-dislikes', function () {
    return view('likes-dislikes');
});

Route::get('/pics', function () {
    return view('pics');
});


