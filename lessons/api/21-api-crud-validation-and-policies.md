# Lesson 21 - API CRUD, Validation, and Policies

**Practice project** — The Task Management System from Lessons 19–20  
**Time** — 60–90 minutes

Extend the existing read API with three write endpoints. This exercise accepts title, description, and status. Manage tags through the existing web form.

| Request | Success |
| --- | --- |
| `POST /api/tasks` | `201 Created` with the new task |
| `PATCH /api/tasks/{task}` | `200 OK` with the updated task |
| `DELETE /api/tasks/{task}` | `204 No Content` |

## 1. Validate before writing

Generate two Form Requests from the app directory.

```bash
php artisan make:request Api/StoreTaskRequest
php artisan make:request Api/UpdateTaskRequest
```

In both generated classes, add `use Illuminate\Validation\Rule;` alongside the imports. Use these methods in `StoreTaskRequest`. The route requires authentication, and the controller will create each task through the authenticated user's relationship.

```php
public function authorize(): bool
{
    return true;
}

public function rules(): array
{
    return [
        'title' => ['required', 'string', 'max:255'],
        'description' => ['nullable', 'string'],
        'status' => ['required', Rule::in(['Pending', 'In Progress', 'Completed'])],
    ];
}
```

Use these methods in `UpdateTaskRequest`. Laravel binds `{task}` before the Form Request checks the policy. The `sometimes` rules let a PATCH request send just the fields it wants to change.

```php
public function authorize(): bool
{
    return $this->user()->can('update', $this->route('task'));
}

public function rules(): array
{
    return [
        'title' => ['sometimes', 'required', 'string', 'max:255'],
        'description' => ['sometimes', 'nullable', 'string'],
        'status' => ['sometimes', 'required', Rule::in(['Pending', 'In Progress', 'Completed'])],
    ];
}
```

A missing description in PATCH preserves its value. Sending `"description": null` clears it. Use `Accept: application/json` to receive field errors in the JSON `errors` object with status `422`.

## 2. Share the completion logic

Move the update transaction from Lesson 17 into `app/Actions/UpdateTask.php` so the web and API controllers handle completion the same way.

```php
<?php

namespace App\Actions;

use App\Events\TaskCompleted;
use App\Models\Task;
use Illuminate\Support\Facades\DB;

class UpdateTask
{
    public function handle(Task $task, array $attributes, ?array $tagIds = null): Task
    {
        return DB::transaction(function () use ($task, $attributes, $tagIds): Task {
            $lockedTask = Task::query()->lockForUpdate()->findOrFail($task->getKey());
            $wasCompleted = $lockedTask->status === 'Completed';

            $lockedTask->update($attributes);

            if ($tagIds !== null) {
                $lockedTask->tags()->sync($tagIds);
            }

            if (! $wasCompleted && $lockedTask->status === 'Completed') {
                event(new TaskCompleted(
                    $lockedTask->id,
                    $lockedTask->user_id,
                    $lockedTask->title,
                ));
            }

            return $lockedTask;
        });
    }
}
```

In the **web** controller, import `App\Actions\UpdateTask` and add `UpdateTask $updateTask` to the existing update method parameters. Replace the old update transaction with this call. Keep the existing policy check, validation, and redirect.

```php
$updateTask->handle(
    $task,
    Arr::except($validated, ['tag_ids']),
    $validated['tag_ids'] ?? [],
);
```

The web form passes an empty array when the user deselects all tags. The API omits the tag argument so an update leaves existing links in place. As in Lesson 17, the listener queues after the update transaction commits.

## 3. Add the API controller methods

In `app/Http/Controllers/Api/TaskController.php`, add these imports. Keep the read methods and their imports from Lesson 19.

```php
use App\Actions\UpdateTask;
use App\Http\Requests\Api\StoreTaskRequest;
use App\Http\Requests\Api\UpdateTaskRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;
```

Add these methods inside the controller.

```php
public function store(StoreTaskRequest $request): JsonResponse
{
    $task = $request->user()->tasks()->create($request->validated());

    return (new TaskResource($task))->response()->setStatusCode(201);
}

public function update(
    UpdateTaskRequest $request,
    Task $task,
    UpdateTask $updateTask,
): TaskResource {
    $updatedTask = $updateTask->handle($task, $request->validated());

    return new TaskResource($updatedTask);
}

public function destroy(Task $task): Response
{
    Gate::authorize('delete', $task);

    $task->delete();

    return response()->noContent();
}
```

The authenticated user's relationship sets the owner on create. A client-supplied `user_id` never reaches the write because it is outside the validation rules. Update and delete reuse the existing owner policies.

## 4. Register and exercise the endpoints

Add these lines inside the existing `auth:sanctum` group in `routes/api.php`.

```php
Route::post('/tasks', [TaskController::class, 'store']);
Route::patch('/tasks/{task}', [TaskController::class, 'update']);
Route::delete('/tasks/{task}', [TaskController::class, 'destroy']);
```

Run `php artisan route:list --path=api/tasks`. In Postman, issue a fresh practice token as in Lesson 20. Send `Accept: application/json` and use a JSON body for POST and PATCH.

| Action | Expected result |
| --- | --- |
| POST with `{"title":"Quarterly report","status":"Pending"}` | `201`. Save the returned `data.id`. |
| POST with `{"status":"Pending"}` | `422` with a title error. |
| PATCH your new task with `{"status":"Completed"}` | `200`. The title stays the same and one completion listener is queued when using the database queue. |
| PATCH the completed task with `{"title":"Quarterly report draft"}` | `200`. The title changes and no additional completion listener is queued. |
| PATCH or DELETE an existing task owned by a second user | `403`. Verify the second user's task is unchanged. |
| DELETE your task, then GET the same ID | `204` followed by `404`. |

For the queue checks, stop your local worker first so you can compare the jobs table before and after each update. Run the worker after inspecting the queue and confirm the owner receives the notification before deleting the practice task.

## Recall

- How does a PATCH request distinguish an omitted field from an explicit null?
- Which checks prevent a user from assigning a task to someone else or editing someone else's task?
- Why does updating a completed task's title leave the completion queue unchanged?

[Laravel Form Request validation](https://laravel.com/docs/13.x/validation#form-request-validation)
