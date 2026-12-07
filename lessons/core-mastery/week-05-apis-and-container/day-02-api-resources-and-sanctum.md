# Day 2 — API Resources and Sanctum

**Time** — 60–90 minutes  
**Practice app** — `workspace-manager`  
**Outcome** — Use a bearer token to read workspace data and verify the fields and access rules of each response.

## 1. Prepare a practice token

When implementing this exercise, finish Day 1’s Sanctum setup, then run pending migrations on the local practice database. Verify that `personal_access_tokens` exists. In `App\Models\User`, import `Laravel\Sanctum\HasApiTokens` and add it alongside the existing traits.

In Tinker, replace the example email with a user who belongs to the workspace you will request.

```php
$user = App\Models\User::where('email', 'member@example.test')->firstOrFail();
$issued = $user->createToken('core-mastery-day-02', ['*'], now()->addHour());
$issued->accessToken->id;
$issued->plainTextToken;
```

Record the token ID and copy the complete plaintext token for the local exercise. Keep it out of lesson notes and screenshots. Issue a second token for a user who belongs to a different workspace.

## 2. Define the response fields

Generate `ProjectResource` and `TaskResource` with Artisan’s `make:resource` command. In their `toArray(Request $request): array` methods, return the following fields.

| Resource | Fields to return |
| --- | --- |
| `ProjectResource` | `id`, `name`, `description` |
| `TaskResource` | `id`, `title`, `status`, `due_date` |

Read the values from the resource’s model. For `due_date`, use `$this->due_date?->toDateString()` so the date cast from Week 3 yields a date string or `null`. This contract excludes ownership keys and membership data. For example, a project detail response can look like this:

```json
{
    "data": {
        "id": 7,
        "name": "Website Refresh",
        "description": null
    }
}
```

## 3. Replace the placeholder responses

Keep the route signatures and middleware from Day 1. Import the resource classes and the `Gate` facade where needed.

| Action | What to return |
| --- | --- |
| Project index | `ProjectResource::collection($workspace->projects()->orderBy('id')->get())` |
| Project detail | Call `Gate::authorize('view', $project)`, then return `new ProjectResource($project)`. |
| Task index | Call `Gate::authorize('view', $project)`, then return `TaskResource::collection($project->tasks()->orderBy('id')->get())`. |
| Task detail | Call `Gate::authorize('view', $project)`, then return `new TaskResource($task)`. |

The workspace membership middleware protects the project list. On project and task details, scoped binding verifies the URL relationships before resource serialization. Task reads follow the parent project’s view permission in this exercise.

## 4. Verify access and payloads

In Postman, send `Accept: application/json` and select **Bearer Token** under **Authorization**. Use the actual workspace, project, and task IDs from your practice data. Clear local session cookies for the unauthenticated request.

| Try this | Expected result |
| --- | --- |
| Member token, workspace’s project list | `200`, with an array under `data` and only projects in that workspace |
| Member token, project detail and nested task detail | `200`, with a single object under `data` and only the declared fields |
| No token, valid workspace URL | `401` |
| Token from an account outside the workspace, valid matching URL | `403` |
| Member token, project or task ID under the wrong parent | `404` from scoped binding |

At the end, revoke each practice token from its owning account using `$user->tokens()->whereKey($issued->accessToken->id)->delete()` or the ID you recorded. Retry the list request with a revoked token and expect `401`.

## 5. Recall

1. Which layer identifies the account from the bearer token?
2. Which layer decides whether the account can access the workspace or project?
3. What must you change if an API client needs an additional response field?

[Laravel Sanctum](https://laravel.com/docs/13.x/sanctum) · [Laravel API Resources](https://laravel.com/docs/13.x/eloquent-resources)

**Next** — Day 3, Service Container and Bindings.
