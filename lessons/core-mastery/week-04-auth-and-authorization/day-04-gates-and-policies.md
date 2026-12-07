# Day 4 — Gates and Policies

**Time** — 60–90 minutes  
**Practice app** — `workspace-manager`  
**Outcome** — Give workspace admins additional permissions while enforcing project access for everyone.

## 1. Define the permission rules

Day 3 checks workspace membership and scopes the project lookup. Add action permissions using the `role` stored on each workspace membership.

| Ability | Workspace member | Workspace admin |
| --- | --- | --- |
| View, create, and update projects | Allowed | Allowed |
| Delete a project | Denied | Allowed |
| Open workspace settings | Denied | Allowed |

An account can be an admin in one workspace and a member in another. In `Workspace`, use a method that reads the role for this workspace:

```php
public function roleFor(User $user): ?string
{
    return $this->members()->whereKey($user->getKey())->first()?->pivot->role;
}
```

## 2. Define a gate for workspace settings

When implementing, add the gate to `AppServiceProvider::boot()`. Import `App\Models\User`, `App\Models\Workspace`, and `Illuminate\Support\Facades\Gate`.

```php
Gate::define('manage-workspace-settings', function (User $user, Workspace $workspace): bool {
    return $workspace->roleFor($user) === 'admin';
});
```

In Day 3’s nested workspace route group, add a GET `/settings` route. Type-hint `Workspace $workspace` in the handler, name the route `settings` within the group, and call `Gate::authorize('manage-workspace-settings', $workspace)` before returning the placeholder response. The full route name is `workspace.settings`.

## 3. Define and enforce the project policy

Generate `ProjectPolicy` with `php artisan make:policy ProjectPolicy --model=Project`. Keep the conventional model and policy names so Laravel can discover the policy. Implement the following checks.

| Policy method | Condition |
| --- | --- |
| `view(User $user, Project $project)` | The user has a membership in `$project->workspace`. |
| `create(User $user, Workspace $workspace)` | The user has a membership in the selected workspace. |
| `update(User $user, Project $project)` | The user has a membership in `$project->workspace`. |
| `delete(User $user, Project $project)` | The user’s role in `$project->workspace` is `admin`. |

Use `Gate::authorize('view', $project)` for details, `Gate::authorize('update', $project)` for the edit page, and `Gate::authorize('delete', $project)` before deletion. For the create page, use `Gate::authorize('create', [Project::class, $workspace])`. The class selects the policy and the workspace supplies the context.

In `SaveProjectRequest::authorize()`, call the same ability used to open the corresponding form. If the route contains a bound project, return `$this->user()->can('update', $project)`. For a create request, return `$this->user()->can('create', [Project::class, $workspace])` using the bound workspace. Protected routes already require login. This lets Laravel check permission before validating or saving the submitted fields.

## 4. Show the available actions in Blade

Wrap the delete form in `@can('delete', $project)`. On a page with a bound workspace, show its settings link inside `@can('manage-workspace-settings', $workspace)`. Keep the controller and Form Request checks so direct requests are subject to the same rules as the visible controls.

## 5. Verify the permissions

Set up an admin and a member in one workspace. Give that admin a regular membership in a second workspace.

| Try this | Expected result |
| --- | --- |
| The member creates or edits a project in their workspace | The action succeeds. |
| The member opens settings or submits a DELETE request directly | `403`. The project still exists. |
| The admin opens settings or deletes a disposable project in the first workspace | The action succeeds. |
| The same admin tries to delete a project in the second workspace where they are a member | `403`. The project still exists. |
| A member opens a project ID under the wrong workspace | `404` from scoped binding. |

## 6. Recall

1. Why does the policy use the role on the membership pivot?
2. Why does project creation pass a workspace to the policy?
3. Which check still protects the action if the user bypasses the Blade page?

[Laravel gates and policies](https://laravel.com/docs/13.x/authorization)

**Next** — Day 5, Comparing Manual Authentication with a Starter Kit or Fortify.
