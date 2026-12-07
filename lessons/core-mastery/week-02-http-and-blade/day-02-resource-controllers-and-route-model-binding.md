# Day 2 — Resource Controllers and Route Model Binding

**Time** — 60–90 minutes  
**Practice app** — `workspace-manager`  
**Outcome** — Register the seven project routes and resolve a project ID to practice data before the controller runs.

## 1. Register a resource controller

When you implement the exercise, generate the controller from the app directory.

```powershell
php artisan make:controller ProjectController --resource
```

In `routes/web.php`, import `App\Http\Controllers\ProjectController`. Register the numeric parameter pattern before the group. Keep the workspace home redirect and replace both placeholder project routes from Day 1.

```php
Route::pattern('project', '[0-9]+');

Route::prefix('workspace')->name('workspace.')->group(function (): void {
    Route::get('/', fn () => redirect()->route('workspace.projects.index'))
        ->name('home');

    Route::resource('projects', ProjectController::class);
});
```

| HTTP method | Path under `/workspace` | Action | Route name |
| --- | --- | --- | --- |
| GET | `/projects` | `index` | `workspace.projects.index` |
| GET | `/projects/create` | `create` | `workspace.projects.create` |
| POST | `/projects` | `store` | `workspace.projects.store` |
| GET | `/projects/{project}` | `show` | `workspace.projects.show` |
| GET | `/projects/{project}/edit` | `edit` | `workspace.projects.edit` |
| PUT or PATCH | `/projects/{project}` | `update` | `workspace.projects.update` |
| DELETE | `/projects/{project}` | `destroy` | `workspace.projects.destroy` |

Today’s exercise focuses on `index` and `show`. Use the generated action names as the outline for the remaining form and write exercises.

## 2. Resolve a project before the controller runs

Week 2 uses a session-backed practice collection. Add this explicit binding inside `AppServiceProvider::boot()` and import `Illuminate\Support\Facades\Route`.

```php
Route::bind('project', function (string $id): array {
    $projects = session('practice_projects', [
        7 => ['id' => 7, 'name' => 'Website Refresh'],
    ]);

    return $projects[$id] ?? abort(404);
});
```

The `web` middleware starts the session before route bindings run. The binding receives the original ID and passes the matching record array to the action. The default collection gives the browser one example before any projects are saved. An explicitly saved empty collection stays empty.

In `ProjectController`, use these two methods for this exercise.

```php
public function index(): string
{
    return 'Workspace projects';
}

public function show(array $project): string
{
    return $project['name'];
}
```

In Week 3, remove this explicit session binding when you switch to implicit Eloquent binding. A `show(Project $project)` parameter that matches `{project}` lets Laravel retrieve the model or return `404` if it cannot find a record.

## 3. Verify the route and lookup separately

Run `php artisan route:list --name=workspace.projects -v` from the practice app and confirm seven resource routes. Then try these URLs in a fresh browser session.

| URL | Expected result |
| --- | --- |
| `/workspace` | Redirects to the project list |
| `/workspace/projects/7` | `200` with `Website Refresh` |
| `/workspace/projects/999` | `404` because the binding found no record |
| `/workspace/projects/abc` | `404` because the numeric route constraint failed |

## 4. Recall

1. Which action displays the create form, and which action handles its submission?
2. Why do a missing numeric ID and a non-numeric ID both return `404`?
3. What replaces the session binding when projects move into Eloquent?

[Laravel resource controllers](https://laravel.com/docs/13.x/controllers#resource-controllers) · [Laravel route model binding](https://laravel.com/docs/13.x/routing#route-model-binding)

**Next** — Day 3, Form Requests and Validation Errors.
