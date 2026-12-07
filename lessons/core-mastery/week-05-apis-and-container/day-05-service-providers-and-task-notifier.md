# Day 5 — Service Providers and TaskNotifier

**Time** — 60–90 minutes  
**Practice app** — `workspace-manager`  
**Outcome** — Register the notification service at application startup and verify that Laravel reuses it within a container.

## 1. Decide what belongs in a provider

On Day 4, Laravel resolved the concrete `TaskNotifier` automatically. Today’s exercise gives it an explicit lifetime. Use the provider’s `register()` method to define service bindings. Use `boot()` for setup that runs after providers have registered their bindings, such as the gate registration in Week 4.

| Method | Example from this track |
| --- | --- |
| `register()` | Bind `TaskNotifier` as a singleton |
| `boot()` | Register the workspace settings gate or the Week 2 response macro |

## 2. Register the service

When you implement the lesson, run `php artisan make:provider TaskNotificationServiceProvider` from the practice app. Check that Artisan added the new provider to `bootstrap/providers.php`.

In the generated provider, import `App\Services\TaskNotifier` and use:

```php
public function register(): void
{
    $this->app->singleton(TaskNotifier::class);
}
```

Keep Day 4’s constructor injection in `TaskAssignmentPreviewController`. When Laravel constructs the controller, the container reads its `TaskNotifier` type declaration and uses the registered binding.

Keep the service free of per-request state. Pass the task and recipient as method arguments so the same instance can safely handle different calls.

## 3. Prepare the assignment method

In `TaskNotifier`, keep `preview()` and add this method. Import `App\Models\User` and `Illuminate\Support\Facades\Log`.

```php
public function notifyAssigned(Task $task, User $assignee): void
{
    Log::info('Task assignment notification requested.', [
        'task_id' => $task->getKey(),
        'assignee_id' => $assignee->getKey(),
    ]);
}
```

The log line makes the call observable during practice. In Week 6, a queued listener will call this service after a task’s assignee changes. The GET preview route should continue returning text without triggering delivery.

## 4. Verify container resolution

In a fresh Tinker session, run:

```php
use App\Services\TaskNotifier;

app()->bound(TaskNotifier::class);

$first = app(TaskNotifier::class);
$second = app()->make(TaskNotifier::class);

$first === $second;
```

Both checks should return `true`. The first confirms the class has an explicit binding. The second confirms both calls returned the same object in this application instance. Use the Day 4 preview endpoint to confirm the controller still returns the expected message, and rerun the fake-based feature test to verify you can still substitute the service within a test.

## 5. Recall

1. Why should service bindings go in `register()`?
2. Which file tells Laravel to load this provider?
3. What does `===` tell you about two service resolutions?
4. Why should a task or assignee be a method argument on this singleton?

[Laravel service providers](https://laravel.com/php/docs/13.x/providers) · [Laravel service container](https://laravel.com/docs/13.x/container)

**Next** — Day 6, Week 5 Review and API Milestone.
