# Day 5 — Comparing Manual Authentication with Fortify

**Time** — 60 minutes  
**Practice app** — `workspace-manager`  
**Reference** — Laravel 13’s Livewire starter kit, which uses Fortify for authentication.

## 1. Follow the same sign-in flow in two implementations

Begin with the manual registration and login from Days 1–2. Then use the official starter kit and Fortify guides to trace how the reference handles the same requests. For hands-on inspection later, use a separate scratch starter-kit app with its own database.

| Concern | Manual flow to inspect | What to find in the reference |
| --- | --- | --- |
| Registration | `RegisterUserRequest` and the controller that creates the user | The Fortify registration action and how the starter kit validates and creates the account |
| Login | Credential validation, `Auth::attempt()`, and session renewal | Fortify’s login pipeline, including authentication, throttling, and session preparation |
| Logout | Guard logout, session invalidation, and CSRF token renewal | The POST logout route and the handler it invokes |
| Frontend | The Blade register and login forms | The starter kit’s screens and how they submit to Fortify’s routes |
| Recovery and verification | Check which flows exist in your practice app | Feature settings for password reset, email verification, and two-factor authentication |

Fortify supplies the authentication routes and backend behavior. The starter kit supplies the frontend screens and project wiring. In an installed reference project, inspect `config/fortify.php` to see which optional features the project enables.

## 2. Trace one request

If you created the scratch reference app, run these from its app directory:

```powershell
php artisan route:list --path=login -v
php artisan route:list --path=register -v
php artisan route:list --path=logout -v
```

Choose one POST route and identify the frontend form, the registered handler, the credential or account operation, and the response. Compare those four pieces with your manual flow. If you are working from the documentation alone, use Fortify’s login pipeline and registration action sections to trace the same pieces.

## 3. Record your comparison

Write three short notes:

1. Name a responsibility both versions share, such as renewing the session after login.
2. Pick one account feature the reference handles beyond the practice flow. Identify its configuration setting and what you would verify before enabling it.
3. Explain where workspace membership middleware and project policies would still run if Fortify handled sign-in.

For a practical check, trace what happens after an incorrect password. Record the displayed error, the role of throttling, and how you can tell the user is still a guest.

## Recall

- Which part supplies the login form and which part authenticates the submitted credentials?
- Where can you check which Fortify features are enabled?
- After login succeeds, which app code still decides whether the account can delete a project?

[Laravel starter kits](https://laravel.com/docs/13.x/starter-kits) · [Laravel Fortify](https://laravel.com/docs/13.x/fortify)

**Next** — Day 6, Week 4 Review and Authorization Milestone.
