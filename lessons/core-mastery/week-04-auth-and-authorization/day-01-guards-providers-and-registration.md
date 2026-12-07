# Day 1 — Guards, Providers, and Manual Registration

**Time** — 60–90 minutes  
**Practice app** — `workspace-manager`  
**Outcome** — Register a user with validated input and a hashed password, then verify the stored record.

## 1. Inspect how Laravel identifies a user

Open `config/auth.php` and trace the default guard to its provider and model.

| Part | What to find in the starter app |
| --- | --- |
| Guard | The `web` guard uses the `session` driver to identify the signed-in user across requests. |
| Provider | The `users` provider uses Eloquent to retrieve the matching account. |
| User model | `App\Models\User` describes the stored account and casts the password as `hashed`. |
| Membership | The `workspace_user` pivot from Week 3 stores which workspaces a user belongs to. |

Registration writes an account to the database. The login exercise on Day 2 uses the guard and provider to authenticate it.

## 2. Plan the registration routes and form

When implementing, add a GET and POST route at `/register`. Give the GET route the name `register` and the POST route `register.store`. Attach `guest` middleware and throttle the POST route. If you try the page after signing in later in the week, configure the guest middleware to send signed-in users to an existing project or dashboard route.

Use the shared Blade layout and build a form with `name`, `email`, `password`, and `password_confirmation`. Include `@csrf` and show field errors. Restore the old name and email after invalid input and leave the password inputs empty.

## 3. Validate and save

Generate a `RegisterUserRequest` using Artisan and allow the request in `authorize()`. Give `rules()` the following entries, importing `Illuminate\Validation\Rules\Password`:

```php
return [
    'name' => ['required', 'string', 'max:255'],
    'email' => ['required', 'email', 'max:255', 'unique:users,email'],
    'password' => ['required', 'string', 'confirmed', Password::min(8)],
];
```

In the registration controller, take only the validated account fields:

```php
User::create($request->safe()->only(['name', 'email', 'password']));

return redirect()->route('workspace.projects.index')
    ->with('success', 'Account created.');
```

The starter `User` model hashes the password through its cast on assignment. Confirm its fillable fields and the unique index on the users email column. Once Day 2 adds the login route, redirect new accounts to `login`. Leave membership assignment for the workspace exercise.

## 4. Verify registration

| Try this | Expected result |
| --- | --- |
| Submit valid details | A user row is created and the success message appears after the redirect. |
| Submit the same email again | The form shows the email validation error, and only one account has that email. |
| Submit a password with different confirmation | The form shows a password error and saves no user. |
| Inspect the stored account | `Hash::check()` returns `true` for the supplied password and the stored hash. The user has no workspace memberships. |

Use disposable credentials for the exercise. Verify the hash with a boolean check so the password and hash stay out of your notes.

## 5. Recall

1. Which component retrieves the user record and which maintains authentication across requests?
2. How do Laravel’s unique validation and the database’s unique index work together?
3. Why does successfully registering an account grant no workspace access?

[Laravel authentication](https://laravel.com/docs/13.x/authentication) · [Laravel validation](https://laravel.com/docs/13.x/validation)

**Next** — Day 2, Login, Logout, Sessions, and CSRF.
