<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;

Route::get('/', function () {
    return redirect()->route('homes.index');
});

Route::get('/login', function () {
    return view('login');
});

Route::resource('homes', HomeController::class);
