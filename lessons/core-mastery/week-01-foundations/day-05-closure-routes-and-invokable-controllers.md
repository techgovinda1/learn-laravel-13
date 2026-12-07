# Day 5 — Closure Routes and Invokable Controllers

**Time** — 60–90 minutes  
**Practice app** — `workspace-manager`  
**Milestone** — Serve the same `GET /hello-workspace` response with a closure and then an invokable controller.

## 1. Learning objectives

- Register and name a GET route.
- Move a single HTTP action into a controller with `__invoke()`.
- Verify that the URL, name, status, and response body stay consistent after moving the handler.

## 2. Register the closure route

When you implement the exercise, open `routes/web.php`. Use its existing `Route` import and add this route below the starter welcome route.

```php
Route::get('/hello-workspace', function (): string {
    return 'Hello, Workspace';
})->name('workspace.hello');
```

From `workspace-manager/`, run:

```powershell
php artisan route:list --name=workspace.hello -v
php artisan serve
```

In another terminal, request the route using the port printed by Artisan. With the default port:

```powershell
curl.exe -i http://127.0.0.1:8000/hello-workspace
```

Record the `GET|HEAD` method, route name, and `web` middleware in the route list. The HTTP request should return `200 OK` with `Hello, Workspace` in the body.

## 3. Move the handler into an invokable controller

Generate one controller dedicated to the greeting.

```powershell
php artisan make:controller HelloWorkspaceController --invokable
```

Use this code in `app/Http/Controllers/HelloWorkspaceController.php`.

```php
<?php

namespace App\Http\Controllers;

class HelloWorkspaceController extends Controller
{
    public function __invoke(): string
    {
        return 'Hello, Workspace';
    }
}
```

Add `use App\Http\Controllers\HelloWorkspaceController;` to the imports in `routes/web.php`. Replace the closure route with:

```php
Route::get('/hello-workspace', HelloWorkspaceController::class)
    ->name('workspace.hello');
```

Laravel calls `__invoke()` when a route points directly to an invokable controller class. Composer maps the `App\Http\Controllers` namespace to `app/Http/Controllers/`, as in Day 2’s PSR-4 exercise.

## 4. Verify both versions

Run the same route list and HTTP commands after replacing the closure.

| Check | Closure version | Controller version |
| --- | --- | --- |
| Registered route | `GET\|HEAD /hello-workspace` | `GET\|HEAD /hello-workspace` |
| Route name | `workspace.hello` | `workspace.hello` |
| Response | `200 OK`, body `Hello, Workspace` | `200 OK`, body `Hello, Workspace` |
| Handler shown by Artisan | Closure in `routes/web.php` | `HelloWorkspaceController` |

Check that the route list shows one match for `workspace.hello`. A short response fits in a closure. A dedicated controller makes the action easier to locate and gives it a place to receive dependencies as it grows.

## 5. Recall

1. Which part of the request lifecycle changed when you moved the handler?
2. Why did the route registration need only a class name?
3. How could another Blade view link to this route without storing the URL string?

[Laravel routing](https://laravel.com/docs/13.x/routing) · [Laravel single-action controllers](https://laravel.com/docs/13.x/controllers#single-action-controllers)

**Next** — Day 6, Week 1 Review and Milestone.
