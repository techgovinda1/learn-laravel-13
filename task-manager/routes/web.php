<?php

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

Route::get('/search', [TaskController::class, 'search'])->name('tasks.search');

Route::prefix('tasks')->name('tasks.')->group(function (): void {
    Route::get('/', [TaskController::class, 'index'])->name('index');
    Route::get('/create', [TaskController::class, 'create'])->name('create');
    Route::get('/{id}', [TaskController::class, 'show'])->whereNumber('id')->name('show');
    Route::post('/', [TaskController::class, 'store'])->name('store');

    Route::put('/{id}', function (string $id): string {
        return "Updating task ID: $id";
    })->whereNumber('id')->name('replace');

    Route::patch('/{id}', function (string $id): string {
        return "Updating task status: $id";
    })->whereNumber('id')->name('update');

    Route::delete('/{id}', function (string $id): string {
        return "Deleting task ID: $id";
    })->whereNumber('id')->name('destroy');
});
