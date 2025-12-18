<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AnjingController;

Route::get('/anjing', [AnjingController::class, 'index']);
Route::post('/anjing', [AnjingController::class, 'store']);

Route::get('/', function () {
    return view('index');
});

Route::get('/anjing', function () {
    return view('Halaman_anjing');
});

Route::get('/Filter_anjing', function () {
    return view('Filter_anjing');
});

Route::get('/Login', function () {
    return view('Login');
});

Route::get('/Shelter', function () {
    return view('Shelter');
});

Route::get('/Chat', function () {
    return view('Chat');
});
