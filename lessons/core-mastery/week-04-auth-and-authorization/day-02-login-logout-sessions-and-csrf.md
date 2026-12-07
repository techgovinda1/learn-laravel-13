# Day 2 — Login, Logout, Sessions, and CSRF

**Time** — 60–90 minutes  
**Practice app** — `workspace-manager`  
**Outcome** — Sign in with the account from Day 1, preserve the intended destination, and verify that signing out ends access to the project routes.

## 1. Plan the routes

When you implement the exercise, keep these routes in `routes/web.php` so they use the web session middleware.

| Method and path | Route name | Middleware |
| --- | --- | --- |
| GET `/login` | `login` | `guest` |
| POST `/login` | `login.store` | `guest`, with a login rate limit |
| POST `/logout` | `logout` | `auth` |
| Existing `/workspace` route group | Keep the existing names | Add `auth` to the group |

Change Day 1’s registration success redirect to `route('login')`. Set the destination for signed-in users visiting guest-only routes to an existing page, for example by adding `$middleware->redirectUsersTo(fn () => route('workspace.projects.index'));` inside the middleware configuration callback in `bootstrap/app.php`.

## 2. Sign in and renew the session

Build a login form with an email field, a password field, and `@csrf`. Show the email error and restore the email with `old('email')`. In the login controller, import the `Auth` facade and `Illuminate\Validation\ValidationException`, then use this flow:

```php
$credentials = $request->validate([
    'email' => ['required', 'email'],
    'password' => ['required', 'string'],
]);

if (! Auth::attempt($credentials)) {
    throw ValidationException::withMessages([
        'email' => 'The email or password is incorrect.',
    ]);
}

$request->session()->regenerate();

return redirect()->intended(route('workspace.projects.index'));
```

The guard uses its provider to look up the account and verify the submitted password against the stored hash. The controller renews the session ID after login. The intended URL brings a guest back to the protected page they originally requested.

## 3. End the session on logout

Add a logout form inside `@auth` in the shared navigation. Submit it to `route('logout')` with `method="POST"` and include `@csrf`. Use this flow in the logout action:

```php
Auth::logout();
$request->session()->invalidate();
$request->session()->regenerateToken();

return redirect()->route('login');
```

Use `@csrf` in the login, logout, registration, and existing state-changing project forms. The browser uses the session cookie to identify the session. The CSRF form field supplies a token Laravel can check when verifying the request.

## 4. Walk through the session

| Try this | Expected result |
| --- | --- |
| Open an existing project detail URL in a fresh browser session | Redirect to `/login`. |
| Submit the wrong password | Generic login error. The visitor remains signed out. |
| Sign in with the correct password | Return to the project detail URL you originally requested. |
| Navigate to another project page | The session keeps you signed in across requests. |
| Submit the logout form, then reopen the project URL | The app redirects to `/login` again. |

Use disposable credentials. In DevTools, inspect which responses set the session cookie and which forms have the hidden `_token` field. Keep cookie and token values out of your notes.

## 5. Recall

1. Why does the session ID change when the guest becomes a signed-in user?
2. Which response does `redirect()->intended()` produce if there is no original destination?
3. What does invalidating the session clear when you sign out?
4. Why can a signed-in user reach the project routes today even if they have no workspace membership?

[Laravel authentication](https://laravel.com/docs/13.x/authentication) · [Laravel CSRF protection](https://laravel.com/docs/13.x/csrf)

**Next** — Day 3, Workspace Membership Middleware.
