# Day 1 — Named Routes and Route Groups

**Time** — 60–90 minutes  
**Practice app** — `workspace-manager`  
**Outcome** — Group workspace URLs and make redirects follow route names when a URL changes.

## 1. Name and group the routes

When you implement this exercise, add the following to `routes/web.php` using the existing `Route` import. The project routes are placeholders for Day 2’s controller.

```php
Route::prefix('workspace')->name('workspace.')->group(function (): void {
    Route::get('/', fn () => redirect()->route('workspace.projects.index'))
        ->name('home');

    Route::get('/projects', fn (): string => 'Workspace projects')
        ->name('projects.index');

    Route::get('/projects/{project}', fn (string $project): string => "Project {$project}")
        ->whereNumber('project')
        ->name('projects.show');
});
```

| Route name | URL | Expected response |
| --- | --- | --- |
| `workspace.home` | `/workspace` | `302` redirect to `/workspace/projects` |
| `workspace.projects.index` | `/workspace/projects` | `200` with `Workspace projects` |
| `workspace.projects.show` | `/workspace/projects/7` | `200` with `Project 7` |

The group’s `prefix()` adds a segment to each URL. Its `name()` prepends text to each route name, including the trailing dot you supply. The numeric constraint checks the shape of the parameter. Looking up a real project comes in later lessons.

## 2. Generate a link from a route name

Use this expression when generating a project URL from PHP or Blade:

```php
route('workspace.projects.show', ['project' => 7])
```

The parameter key matches `{project}` in the route. In a WordPress or CodeIgniter project you may be accustomed to building paths with string concatenation. Here the route name gives Laravel the URL pattern and the parameter array supplies its values.

## 3. Try a URL change

1. Run `php artisan route:list --name=workspace -v` from `workspace-manager/`. Check the names and paths against the table above.
2. With the app running, open `/workspace` and confirm it redirects to the projects list. Open `/workspace/projects/7` and `/workspace/projects/abc`. Expect `200` for the numeric ID and `404` for the invalid one.
3. Change the group’s URL prefix from `workspace` to `workspace-demo`. Keep the name prefix `workspace.`. Run the route list again and open `/workspace-demo`. Confirm the redirect points to `/workspace-demo/projects` without editing its handler.
4. Restore the original URL prefix after the exercise.

## 4. Recall

1. Which group setting changes the URL, and which changes what you pass to `route()`?
2. Why does the redirect follow the new prefix without changes to its code?
3. What information would you check in the route list if Laravel says a route name is missing?

[Laravel route groups and named routes](https://laravel.com/docs/13.x/routing#route-groups)

**Next** — Day 2, Resource Controllers and Route Model Binding.
