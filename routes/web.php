<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController; // We will assume you'll create this

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// 1. The Main Landing Page (Arcayna Project)
Route::get('/', function () {
    return view('welcome');
})->name('home');

// 2. The Second Page (Using the shorter Route::view syntax)
Route::view('/second', 'second')->name('second.page');

// 3. Example of a Route using your new Controller logic
// This is where you would actually use the notify() function
Route::get('/test-notify', function () {
    session()->flash('notification', [
        'message' => 'The Arcayna Project backend is communicating with the frontend!',
        'type' => 'success'
    ]);
    return redirect('/');
});