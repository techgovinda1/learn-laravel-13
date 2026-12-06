# Lesson 13 — Gates and Policies

**Practice project:** The Task Management System from Lessons 11 and 12.  
**Time:** 60–90 minutes.

## 1. Learning objectives

- Define a gate for access to an application section.
- Create a policy for actions on individual tasks.
- Enforce policies in controllers and use the same abilities in Blade.
- Verify access with a guest, a member, and an admin.

## 2. Choose where the rule belongs

| Question | Where to enforce it |
| --- | --- |
| Is the visitor signed in? | The existing auth middleware |
| Can this user open the admin area? | A named gate enforced by route middleware |
| Can this user update this task? | The update ability on TaskPolicy |
| Which tasks should appear in the list? | The existing user-scoped Eloquent query |

## 3. Define a gate for the admin area

Add these imports to app/Providers/AppServiceProvider.php:

```php
use App\Models\User;
use Illuminate\Support\Facades\Gate;
```

Add the gate inside the existing boot() method:

```php
Gate::define('access-admin', function (User $user): bool {
    return $user->role === 'admin';
});
```

In routes/web.php, change the middleware list on the existing admin route group:

```php
Route::middleware(['auth', 'can:access-admin'])
```

Keep the rest of the group chain, including its prefix, names, and routes. This moves the admin role decision from the custom middleware exercise in Lesson 12 into one named ability. Use the same ability for the dashboard link in Blade:

```blade
@can('access-admin')
    <a href="{{ route('admin.dashboard') }}">Admin dashboard</a>
@endcan
```

The route enforces access whenever someone requests the page. Blade uses the ability to decide whether to render the link.

## 4. Create a policy for task ownership

```bash
php artisan make:policy TaskPolicy --model=Task
```

In app/Policies/TaskPolicy.php, implement the following three methods. Keep the generated Task and User imports. The conventional App\Models\Task and App\Policies\TaskPolicy names allow Laravel to discover the policy.

```php
public function view(User $user, Task $task): bool
{
    return $this->ownsTask($user, $task);
}

public function update(User $user, Task $task): bool
{
    return $this->ownsTask($user, $task);
}

public function delete(User $user, Task $task): bool
{
    return $this->ownsTask($user, $task);
}

private function ownsTask(User $user, Task $task): bool
{
    return $task->user_id === $user->id;
}
```

These rules preserve Lesson 11’s ownership behavior, including for admins and tasks whose owner is null. The admin gate grants access to the admin section only.

## 5. Enforce the policy in TaskController

Import the Gate facade in TaskController. Replace each existing ownership check with the corresponding call below. Put it before rendering the view or changing the record.

| Controller method | Authorization call |
| --- | --- |
| show | `Gate::authorize('view', $task);` |
| edit | `Gate::authorize('update', $task);` |
| update | `Gate::authorize('update', $task);` |
| destroy | `Gate::authorize('delete', $task);` |

Route model binding loads the task. The policy decides whether the current user may act on it. If authorization fails, Laravel returns a 403. Keep the user-scoped query in index() so the list continues to show only the signed-in user’s tasks.

## 6. Verify the behavior

Create a task under each of the two local practice accounts. Check these cases:

| Session | Action | Expected |
| --- | --- | --- |
| Guest | Open the dashboard or a task page | Login redirect |
| Member | Open the dashboard | 403 |
| Admin | Open the dashboard | Dashboard loads |
| Task owner | View, edit, update, or delete their task | Action succeeds |
| Other user, including an admin | Open the task details or edit page | 403 |
| Either signed-in user | Open the task list | Only their own tasks appear |

## 7. Practical assignment

Wrap the existing task edit link in `@can('update', $task)` and the delete form in `@can('delete', $task)`. Explain which check stops access when a signed-in user opens an edit URL directly.

## 8. Knowledge check

1. Why does the dashboard use a gate and an individual task use a policy?
2. Why do edit and update use the same ability?
3. How do route model binding, the policy, and the index query each contribute to the task flow?

## Next lesson

**Lesson 14 — Feature Testing with PHPUnit.** Use two users and task factories to turn the access checks above into repeatable tests.

[Laravel 13 authorization documentation](https://laravel.com/docs/13.x/authorization)
