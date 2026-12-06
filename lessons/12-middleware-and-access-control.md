# Lesson 12 — Middleware and Access Control

**Practice project:** The Task Management System from Lesson 11.  
**Time:** 60–90 minutes.

## 1. Learning objectives

- Trace a request through middleware and identify where it can stop.
- Create a middleware class, register an alias, and apply it to a route group.
- Explain why a guest is redirected to login and a signed-in user without permission receives a 403.
- Explain how access to an admin section and ownership of an individual task are enforced.

## 2. Follow a request through middleware

When someone opens `/admin/dashboard`, the request passes through the `auth` middleware first. If the user is signed in, the custom `admin` middleware checks their role. When both checks pass, the route handler returns the dashboard response.

In a middleware class, `$next($request)` passes control to the next middleware or the route handler. Returning a redirect or aborting with an HTTP error ends that request before it reaches the handler.

## 3. Add a role to your practice users

Register two accounts in your local Task Management System. Give one the admin role and leave the other as a regular user. If your app already has a role column, use its existing conventions and skip the migration.

```bash
php artisan make:migration add_role_to_users_table --table=users
```

In the generated migration, add these statements to the corresponding methods:

```php
// In up()
Schema::table('users', function (Blueprint $table): void {
    $table->string('role')->default('member');
});

// In down()
Schema::table('users', function (Blueprint $table): void {
    $table->dropColumn('role');
});
```

```bash
php artisan migrate
php artisan tinker
```

In Tinker, replace the example email with the email of your designated local practice account:

```php
$user = App\Models\User::where('email', 'admin@example.test')->firstOrFail();
$user->role = 'admin';
$user->save();
```

Keep `role` out of public registration input and assign it through a trusted path. Confirm the second account still has the `member` role.

## 4. Create the admin middleware

```bash
php artisan make:middleware EnsureUserIsAdmin
```

In `app/Http/Middleware/EnsureUserIsAdmin.php`:

```php
<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        abort_unless($request->user()?->role === 'admin', 403);

        return $next($request);
    }
}
```

The role check passes only when the current user has the `admin` role. The `?->` operator safely handles a missing user. The route group will also use `auth` so guests follow the app’s normal login flow.

## 5. Register an alias and protect the admin routes

Inside the existing `withMiddleware` callback in `bootstrap/app.php`, add this alias. If the callback already has an alias array, add the new entry to that array.

```php
$middleware->alias([
    'admin' => \App\Http\Middleware\EnsureUserIsAdmin::class,
]);
```

In `routes/web.php`, add a group outside your existing task routes:

```php
Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function (): void {
        Route::get('/dashboard', function () {
            return response('Admin dashboard');
        })->name('dashboard');
    });
```

`prefix('admin')` sets the URL prefix and `name('admin.')` sets the route name prefix. The resulting URL is `/admin/dashboard` and the route name is `admin.dashboard`.

```bash
php artisan route:list --path=admin -v
```

Look for the dashboard route and its middleware. If Laravel reports that the `admin` class cannot be resolved, check the alias and the middleware class namespace.

## 6. Test the request flow

| Browser session | Open `/admin/dashboard` | Expected result |
| --- | --- | --- |
| Signed out | Open the URL directly | Redirect to login |
| Signed in as a member | Open the same URL | HTTP 403 |
| Signed in as an admin | Open the same URL | HTTP 200 with “Admin dashboard” |

Use a private browser window or log out between checks. Then open the regular task list as both accounts and confirm each still sees only their own tasks. Lesson 11’s ownership checks still apply when users open individual tasks.

## 7. Practical assignment

1. Add an `/admin/reports` route inside the same group. Return a placeholder response.
2. Verify that the route inherits both middleware checks.
3. Add an admin navigation link with a Blade condition. Check that the server still rejects a member who opens the URL directly.

## 8. Knowledge check

1. Which middleware handles the guest before the role check?
2. What happens when the custom middleware stops a request before calling `$next`?
3. Why does the Blade navigation condition still need server-side access control?
4. Where would you enforce whether a particular user may edit a particular task?

## Next lesson

**Lesson 13 — Gates and Policies.** Move the per-task ownership rules into a `TaskPolicy` and practice using a gate for a section-level permission.

[Laravel 13 middleware documentation](https://laravel.com/docs/13.x/middleware)
