# Day 3 — Workspace Membership Middleware

**Time** — 60–90 minutes  
**Practice app** — `workspace-manager`  
**Outcome** — Let members open their workspace’s project routes and reject a project URL that pairs a project with the wrong workspace.

## 1. Identify the two checks

| Check | What it asks | Expected failure |
| --- | --- | --- |
| Workspace membership | Does the signed-in account belong to this workspace? | `403` for a signed-in non-member |
| Scoped route binding | Does this project belong to the workspace in the URL? | `404` for a mismatched project |

The Day 2 `auth` middleware still handles guests. Day 4 will add action-specific permissions for members.

## 2. Plan the nested routes

When you implement the exercise, replace the old project route group with a group scoped to a workspace. Keep the existing `workspace.projects.*` names so references remain recognizable.

```php
Route::middleware(['auth', 'workspace.member'])
    ->prefix('workspaces/{workspace}')
    ->name('workspace.')
    ->scopeBindings()
    ->group(function (): void {
        Route::resource('projects', ProjectController::class);
    });
```

The detail URL becomes `/workspaces/{workspace}/projects/{project}`. Scoped binding uses `Workspace::projects()` to resolve the child project under the bound workspace.

- Type-hint `Workspace $workspace` on **every** project action, including index, create, and store. On actions that receive a project, declare `Workspace $workspace` before `Project $project`. Keep existing request arguments.
- Query the index through `$workspace->projects()` and create projects through the same relationship using validated fields. The URL’s workspace supplies the parent for the write.
- Update redirects and Blade links to pass the workspace. For a detail link, use `route('workspace.projects.show', ['workspace' => $workspace, 'project' => $project])`.
- Add an authenticated `GET /workspaces` landing page named `workspaces.index` that lists `$request->user()->workspaces()->get()`. Use this as the fallback after login and as the redirect for signed-in users opening guest-only routes. A new account can see an empty list until a practice membership is assigned.

## 3. Add the membership middleware

Generate `EnsureWorkspaceMember` with `php artisan make:middleware EnsureWorkspaceMember`. In its `handle()` method, use the workspace already resolved by Laravel. Import `App\Models\Workspace` in the generated class.

```php
$workspace = $request->route('workspace');

abort_unless($workspace instanceof Workspace, 404);
abort_unless($request->user()?->workspaces()->whereKey($workspace->getKey())->exists(), 403);

return $next($request);
```

Inside the existing `withMiddleware()` callback in `bootstrap/app.php`, register the alias:

```php
$middleware->alias([
    'workspace.member' => \App\Http\Middleware\EnsureWorkspaceMember::class,
]);
```

Keep these routes in the web route file so Laravel runs its binding middleware. Run `php artisan route:list --name=workspace.projects -v` and check that the nested routes have both `auth` and the membership middleware.

## 4. Verify with two workspaces

In the practice database, attach Account A to Workspace A and Account B to Workspace B using the membership relationship from Week 3. Create one project per workspace. Test with separate browser sessions.

| Scenario | Expected result |
| --- | --- |
| A guest opens Workspace A’s project details | Redirect to login |
| Account A opens Workspace A’s project index and details | `200` and only Workspace A’s projects in the index |
| Account B opens Workspace A’s matching project URL | `403` |
| Account A puts Workspace B’s project ID under Workspace A’s URL | `404` |
| Account A submits a new project under Workspace A’s URL | The database row belongs to Workspace A |

## 5. Recall

1. Why do project actions need the workspace parameter even when they already receive a project?
2. What does the middleware check that scoped binding cannot determine?
3. Which future rule should decide whether a member may delete an individual project?

[Laravel scoped route binding](https://laravel.com/docs/13.x/routing#implicit-model-binding-scoping) · [Laravel middleware](https://laravel.com/docs/13.x/middleware)

**Next** — Day 4, Gates and Policies.
