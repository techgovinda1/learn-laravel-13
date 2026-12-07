# Day 1 — Versioned Project and Task API Routes

**Time** — 60–90 minutes  
**Practice app** — `workspace-manager`  
**Outcome** — Define four versioned read routes and verify their route names, middleware, and guest response.

## 1. Enable API routing

When implementing this exercise, run the following from `workspace-manager/` if API routing and Sanctum are not already configured.

```powershell
php artisan install:api --no-interaction
```

Check `routes/api.php` and confirm `bootstrap/app.php` registers that route file. Laravel applies the `/api` prefix automatically. Add `v1` inside the file so the app can evolve its API while keeping the original URL contract.

## 2. Register the read routes

Generate two controllers in the `Api/V1` namespace, then import them into `routes/api.php` as `ProjectController` and `TaskController`.

```powershell
php artisan make:controller Api/V1/ProjectController
php artisan make:controller Api/V1/TaskController
```

Use the membership middleware alias from Week 4. Register the routes in this group:

```php
Route::prefix('v1/workspaces/{workspace}')
    ->name('api.v1.')
    ->middleware(['auth:sanctum', 'workspace.member'])
    ->scopeBindings()
    ->group(function (): void {
        Route::get('/projects', [ProjectController::class, 'index'])->name('projects.index');
        Route::get('/projects/{project}', [ProjectController::class, 'show'])->name('projects.show');
        Route::get('/projects/{project}/tasks', [TaskController::class, 'index'])->name('tasks.index');
        Route::get('/projects/{project}/tasks/{task}', [TaskController::class, 'show'])->name('tasks.show');
    });
```

| Action | Bound models, in order |
| --- | --- |
| Project index | `Workspace $workspace` |
| Project detail | `Workspace $workspace, Project $project` |
| Task index | `Workspace $workspace, Project $project` |
| Task detail | `Workspace $workspace, Project $project, Task $task` |

Type-hint each model and keep its argument name aligned with the route parameter so implicit binding can resolve it. Scoped binding uses `Workspace::projects()` and `Project::tasks()` to check the parent-child relationships.

For today’s route exercise, have each action return `response()->json(['message' => 'Planned for Day 2'], 501)` with an `Illuminate\Http\JsonResponse` return type. Day 2 will replace these placeholders with authorized API Resources.

## 3. Verify the routes

```powershell
php artisan route:list --path=api/v1 -v
```

Confirm that all four routes start with `api/v1/workspaces/`, use `GET|HEAD`, and show both authentication and workspace membership middleware.

With the app running, try a guest request. Use the actual base address printed by Artisan and an existing workspace ID in place of `1`.

```powershell
curl.exe -i "http://127.0.0.1:8000/api/v1/workspaces/1/projects" -H "Accept: application/json"
```

Expect a JSON `401` response. Day 2 adds a real bearer token and verifies the member, non-member, and mismatched project or task cases.

## 4. Recall

1. Which configuration adds `/api`, and where did you add `/v1`?
2. Why does the task detail action type-hint all three models?
3. What does scoped binding check that authentication alone cannot tell you?

[Laravel API routes](https://laravel.com/docs/13.x/routing#api-routes) · [Laravel scoped route binding](https://laravel.com/docs/13.x/routing#implicit-model-binding-scoping)

**Next** — Day 2, API Resources and Sanctum.
