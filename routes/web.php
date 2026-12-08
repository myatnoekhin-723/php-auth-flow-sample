<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

// Public: anyone can open it, logged in or not.
Route::view('/', 'welcome');

// GUEST ONLY: if you are already logged in, the 'guest' middleware
// redirects you away (to /home, configured in bootstrap/app.php).
Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);

    // The name 'login' matters: the 'auth' middleware redirects guests to route('login').
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

// LOGGED-IN ONLY: if you are not logged in, the 'auth' middleware
// redirects you to /login (and remembers where you wanted to go).
Route::middleware('auth')->group(function () {
    Route::view('/home', 'home')->name('home');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // ADMIN ONLY: 'auth' (from the outer group) runs first, then 'admin' (EnsureUserIsAdmin).
    // A logged-in non-admin gets the custom 403 page, for the page AND the role-change form.
    Route::middleware('admin')->group(function () {
        Route::get('/admin', [AdminController::class, 'index'])->name('admin');
        Route::patch('/admin/users/{user}/role', [AdminController::class, 'updateRole'])->name('admin.users.role');
    });

    // Same protection using the Gate instead of the middleware (pick one, not both):
    // Route::middleware('can:access-admin')->group(function () { ... });
});
