<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\ProjectController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;

// LANDING PAGE (TIDAK DIBUAT OLEH LOGINCONTROLLER)
Route::get('/', function () {
    return view('landing');
})->name('landing');


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Root -> tampilkan halaman login custom
//Route::get('/', [LoginController::class, 'showLoginForm'])->name('home');

// AUTH (login / register / logout)
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login')->middleware('guest');
Route::post('/login', [LoginController::class, 'login'])->middleware('guest');

Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register')->middleware('guest');
Route::post('/register', [RegisterController::class, 'register'])->middleware('guest');

Route::post('/logout', [LoginController::class, 'logout'])->name('logout')->middleware('auth');

// USER AREA
Route::middleware(['auth'])->prefix('user')->name('user.')->group(function () {
    Route::get('/dashboard', function () {
        return view('user.dashboard');
    })->name('dashboard');

    Route::get('/profile', function () {
        return view('user.profile');
    })->name('profile');

    Route::get('/projects', function () {
        return view('user.projects');
    })->name('projects');
});

// ADMIN AREA
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', function () {
        // prevent non-admin accessing admin dashboard
        if (auth()->user()->role !== 'admin') {
            abort(403);
        }
        return view('admin.dashboard');
    })->name('dashboard');

    Route::resource('projects', ProjectController::class);
});

// PROFILE (controller-based)
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});


// Tambahan agar route('home') mengarah ke landing page
Route::get('/home', function () {
    return redirect()->route('landing');
})->name('home');


Route::middleware(['auth'])->prefix('user')->name('user.')->group(function () {
    Route::get('/profile', function() {
        return view('user.profile');
    })->name('profile');
});
