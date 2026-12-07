<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\TaskController;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Route;

Route::get('/', function (): string {
    return 'Task Management System';
})->name('home');

Route::get('/hello', function (): string {
    return 'Hello from Laravel!';
});

Route::get('/about', function (): string {
    return 'About Our Application';
})->name('about');

Route::view('/about1', 'about');

Route::get('/contact', function (): string {
    return 'Contact Us';
})->name('contact');

Route::get('/users/{id}/posts/{postId}', function (string $id, string $postId): string {
    return "User ID: $id, Post ID: $postId";
})->whereNumber(['id', 'postId']);

Route::get('/welcome/{name?}', function (string $name = 'Guest'): Response {
    return response("Welcome, $name!")->header('Content-Type', 'text/plain; charset=UTF-8');
});

Route::get('/task/{id}', function (string $id): string {
    return "Task ID: $id";
})->whereNumber('id');

Route::view('/task-links', 'task-links');

Route::middleware('guest')->group(function (): void {
    Route::view('/register', 'auth.register')->name('register');
    Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:10,1')->name('register.store');
    Route::view('/login', 'auth.login')->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1')->name('login.store');
});

Route::pattern('task', '[0-9]+');

Route::middleware('auth')->group(function (): void {
    Route::view('/dashboard', 'dashboard')->name('dashboard');
    Route::get('/profile', [AuthController::class, 'profile'])->name('profile');
    Route::redirect('/my-tasks', '/tasks')->name('my-tasks');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/search', [TaskController::class, 'search'])->name('tasks.search');
    Route::resource('tasks', TaskController::class);
});

Route::middleware(['auth', 'can:access-admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function (): void {
        Route::view('/dashboard', 'admin.dashboard')->name('dashboard');
        Route::get('/reports', fn (): string => 'Admin reports')->name('reports');
    });
