<?php

use Illuminate\Support\Facades\Route;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

Route::view('/', 'welcome')->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::view('dashboard', 'dashboard')->name('dashboard');
});

if (app()->environment('local')) {
    Route::get('/dev-login', function () {
        Auth::login(User::first());   // the coach account you seeded
        return redirect('/dashboard');
    });
}

Route::view('/analytics', 'analytics')->name('analytics');
Route::view('/mainpage', 'mainpage')->name('mainpage');
Route::view('/syllabus', 'syllabus')->name('syllabus');


require __DIR__.'/settings.php';
