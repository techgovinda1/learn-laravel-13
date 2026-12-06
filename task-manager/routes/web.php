<?php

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

Route::prefix('tasks')->name('tasks.')->group(function (): void {
    Route::get('/', function (): string {
        return 'All Tasks';
    })->name('index');

    Route::get('/create', function (): string {
        return 'Create New Task';
    })->name('create');

    Route::get('/{id}', function (string $id): string {
        return "Viewing Task ID: $id";
    })->whereNumber('id')->name('show');

    Route::post('/', function (): string {
        return 'Task submitted successfully';
    })->name('store');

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
