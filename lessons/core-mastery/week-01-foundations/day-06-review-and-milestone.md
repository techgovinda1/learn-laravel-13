# Day 6 — Week 1 Review and Milestone

**Time** — 60 minutes  
**Practice app** — `workspace-manager`  
**Prerequisite** — Complete the Day 4 setup and Day 5 route exercise before running this walkthrough.

## 1. Recall the week without notes

Spend 10 minutes answering these in your own words. Revisit the corresponding lesson when you find a gap.

| Topic | Recall prompt |
| --- | --- |
| Interfaces and dependency injection | How did you swap the assignment message implementation without changing the notifier? |
| Closures | What changes when a closure captures a variable by reference? |
| Composer PSR-4 | Which file should contain `App\Http\Controllers\HelloWorkspaceController`? |
| Middleware | Where can a request return a response before its controller runs? |
| Configuration | Why might changing `APP_NAME` in `.env` have no immediate effect? |

## 2. Demonstrate the Hello Workspace route

From `workspace-manager/`, inspect the route and start the app.

```powershell
php artisan route:list --name=workspace.hello -v
php artisan config:show app.name
php artisan serve
```

On the address printed by Artisan, open `/hello-workspace`. Confirm that the route list shows one `workspace.hello` entry with the `web` middleware and `HelloWorkspaceController` as the handler. The request should return HTTP `200` with the body `Hello, Workspace`.

Then open `/hello-workspac` and confirm a `404`. Explain how you would use the route list to distinguish a mistyped path from a missing route definition.

## 3. Explain one request from start to finish

Close your notes and record a short explanation or draw a diagram. Start with the browser sending `GET /hello-workspace` and finish with its response. Include where:

1. `public/index.php` loads Composer and passes the captured request to Laravel.
2. `bootstrap/app.php` tells Laravel where to load web routes and configure middleware.
3. The HTTP kernel passes the request through global middleware to the router.
4. The router matches the method and path, and the matched route’s middleware runs.
5. The framework resolves the controller, calls `__invoke()`, and sends the response back through the middleware.

Finish by naming the HTTP details that stayed the same when the route switched from a closure to a controller.

## 4. Record the milestone

- [ ] Verified the named route, handler, and middleware with Artisan.
- [ ] Verified the successful response and the missing-path response.
- [ ] Traced the request without notes and explained how Composer located the controller.
- [ ] Identified where `.env` feeds `config('app.name')` and when to run `php artisan config:clear`.
- [ ] Wrote down one mistaken assumption and how you verified the correct behavior.

Use Day 7 for any unfinished checks. Keep your explanation with your learning notes so you can reuse it when tracing form requests in Week 2.

**Next** — Week 2, Day 1, Named Routes and Route Groups.
