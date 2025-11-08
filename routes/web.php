<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\ProjectController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\User\ProjectUserController;

/* ------------------- Landing ------------------- */
Route::get('/', fn () => view('landing'))->name('landing');

/* ------------------- Auth ------------------- */
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login')->middleware('guest');
Route::post('/login', [LoginController::class, 'login'])->middleware('guest');
Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register')->middleware('guest');
Route::post('/register', [RegisterController::class, 'register'])->middleware('guest');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout')->middleware('auth');

/* ------------------- USER Area ------------------- */
Route::middleware(['auth'])->prefix('user')->name('user.')->group(function () {
    Route::get('/dashboard', fn () => view('user.dashboard'))->name('dashboard');
    Route::get('/profile', fn () => view('user.profile'))->name('profile');

    // HAPUS route lama yang memanggil view('user.projects')
    // Route::get('/projects', fn () => view('user.projects'))->name('projects');

    // Jika tetap ingin /user/projects, cukup redirect ke daftar Mitra PKL:
    Route::get('/projects', fn () => redirect()->route('user.project.index'))->name('projects');
});

/* ------------------- ADMIN Area ------------------- */
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', function () {
        if (auth()->user()->role !== 'admin') abort(403);
        return view('admin.dashboard');
    })->name('dashboard');

    // Resource admin berada di prefix /admin, bukan /user
    Route::resource('projects', ProjectController::class);
});

/* ------------------- Profile (controller-based) ------------------- */
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

/* ------------------- Home alias ------------------- */
Route::get('/home', fn () => redirect()->route('landing'))->name('home');

/* ------------------- Mitra PKL (USER) ------------------- */
Route::middleware(['auth'])->group(function () {
    Route::get('/user/project', [ProjectUserController::class, 'index'])->name('user.project.index');
    Route::get('/user/project/{partner}', [ProjectUserController::class, 'show'])->name('user.project.show');
    Route::post('/user/project/{partner}/apply', [ProjectUserController::class, 'apply'])->name('user.project.apply');
});
