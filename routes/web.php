<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;

Route::get('/', function () {
    return redirect()->route('homes.main');
});

Route::get('/login', function () {
    return view('login');
});

Route::get('just',function (){
    return view('just');
});
Route::resource('homes', HomeController::class);
