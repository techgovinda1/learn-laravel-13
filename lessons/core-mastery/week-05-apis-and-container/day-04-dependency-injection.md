# Day 4 — Dependency Injection

**Time** — 60–90 minutes  
**Practice app** — `workspace-manager`  
**Outcome** — Inject a task notification service into a controller and replace it with a fake in a focused feature test.

## 1. Build a service with a single job

When you implement the exercise, add `app/Services/TaskNotifier.php`. Its preview method returns text without sending a notification.

```php
<?php

namespace App\Services;

use App\Models\Task;

class TaskNotifier
{
    public function preview(Task $task): string
    {
        return 'Task assigned: '.$task->title;
    }
}
```

The service can now be called from a controller or a listener. Day 5 will register it in a service provider, and Week 6 will add delivery.

## 2. Inject the service in the controller constructor

Generate `Api/V1/TaskAssignmentPreviewController` with `php artisan make:controller Api/V1/TaskAssignmentPreviewController --invokable`. Add these methods and import the referenced models, service, `JsonResponse`, and `Gate`.

```php
public function __construct(private readonly TaskNotifier $notifier) {}

public function __invoke(Workspace $workspace, Project $project, Task $task): JsonResponse
{
    Gate::authorize('view', $project);

    return response()->json([
        'data' => ['message' => $this->notifier->preview($task)],
    ]);
}
```

Inside the existing API group from Day 1, register a GET route for `/projects/{project}/tasks/{task}/assignment-preview` pointing to the invokable controller. Name it `tasks.assignment-preview` within that group. It inherits authentication, membership checks, and scoped model binding. Laravel resolves the concrete `TaskNotifier` automatically and resolves the three model arguments from the URL.

## 3. Compare method injection

Temporarily remove the constructor and move the service into the action’s parameter list:

```php
public function __invoke(
    TaskNotifier $notifier,
    Workspace $workspace,
    Project $project,
    Task $task,
): JsonResponse {
    Gate::authorize('view', $project);

    return response()->json([
        'data' => ['message' => $notifier->preview($task)],
    ]);
}
```

Compare the response with the constructor version. Method injection works well for a dependency used by one action. Constructor injection keeps dependencies available across actions and makes them visible when the class is created. Restore the constructor version for Day 5.

## 4. Substitute a fake in a feature test

In an isolated test app, prepare a member, workspace, project, and task. Register the fake before calling the API with `Sanctum::actingAs($member)`.

```php
$fake = new class extends TaskNotifier {
    public function preview(Task $task): string
    {
        return 'Preview for task '.$task->id;
    }
};

$this->instance(TaskNotifier::class, $fake);
```

Call `api.v1.tasks.assignment-preview` with the workspace, project, and task route parameters. Assert `200` and check that `data.message` contains exactly `Preview for task ` followed by the fixture’s ID. This proves the route consumed the injected service and passed it the expected task. The normal response still uses the task title.

## 5. Recall

1. Which action arguments come from the URL and which dependency comes from the container?
2. Why must the fake be registered before the controller is resolved?
3. Which change would make the controller harder to test, and why?

[Laravel controller dependency injection](https://laravel.com/docs/13.x/controllers#dependency-injection-and-controllers) · [Laravel mocking](https://laravel.com/docs/13.x/mocking)

**Next** — Day 5, Service Providers and TaskNotifier.
