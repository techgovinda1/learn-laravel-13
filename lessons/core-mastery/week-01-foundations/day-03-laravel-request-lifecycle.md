# Day 3 — Laravel’s Request Lifecycle

**Time** — 60–90 minutes  
**Practice app** — `task-manager`, using its existing `/hello` and `/tasks` routes.

## 1. Learning objectives

- Trace an HTTP request from Laravel’s entry point to the response.
- Identify when global and route middleware run.
- Explain why a public route returns text while a protected route redirects a guest.

## 2. Follow a request through Laravel

Open the files below and trace a browser request for `GET /hello`.

| Stop | Where to look | What happens |
| --- | --- | --- |
| Entry point | `public/index.php` | Laravel loads Composer’s autoloader, creates the application, and calls `handleRequest(Request::capture())`. |
| Application setup | `bootstrap/app.php` | The app configures routing, middleware, and exception handling. `withRouting()` points to the web routes file. |
| HTTP kernel | Laravel framework | The kernel bootstraps the app, including service providers, then passes the request through global middleware toward the router. |
| Route match | `routes/web.php` | The router matches the method and path, then runs the matched route’s middleware. |
| Handler | The `/hello` closure | The closure returns a string, which Laravel turns into an HTTP response. |
| Return path | Middleware and application | Middleware that forwarded the request can act on the response as it comes back through the stack. Laravel sends the status, headers, and body. |

In this Laravel 13 app, the HTTP kernel comes from the framework. Open `bootstrap/app.php` to find the app’s middleware configuration.

## 3. Compare public and protected routes

With the app set up, run these commands from `task-manager/`.

```powershell
php artisan route:list --path=hello -v
php artisan route:list --name=tasks.index -v
php artisan serve
```

In a second terminal, use the address printed by Artisan. These examples assume port 8000.

```powershell
curl.exe -i http://127.0.0.1:8000/hello
curl.exe -i http://127.0.0.1:8000/tasks
```

| Request | Expected response | Where the decision happens |
| --- | --- | --- |
| `GET /hello` | `200` and `Hello from Laravel!` | The public route’s closure |
| `GET /tasks` without a session cookie | `302` with a `Location` header pointing to `/login` | The task route’s `auth` middleware |
| `GET /tasks` after signing in through the browser | `200` with the task list | `TaskController::index()` queries the signed-in user’s tasks and returns a Blade view |

Use `curl.exe -i` without `-L` to inspect the redirect itself. For a guest, the middleware returns the redirect before the controller runs. Sign in through the browser and revisit `/tasks` to see the controller path. Open the browser’s Network panel to compare the status and response headers.

## 4. Practice and recall

Sketch the `/hello` flow from browser to response. Then draw the branch at `auth` for `/tasks`, with the guest redirect on one path and the controller response on the other.

1. Which file loads the Composer autoloader from Day 2?
2. Why does `route:list` show the task controller even when a guest receives a redirect?
3. Where would you configure middleware that should run for every request?
4. Which layer turns the task list into HTML after the controller passes it a collection?

[Laravel request lifecycle](https://laravel.com/docs/13.x/lifecycle) · [Laravel middleware](https://laravel.com/docs/13.x/middleware)

**Next** — Day 4, Project Folders, Configuration, and Artisan.
