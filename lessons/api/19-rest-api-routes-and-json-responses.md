# Lesson 19 - REST API Routes and JSON Responses

**Practice project** — The Task Management System from Lessons 8–18  
**Time** — 60–90 minutes

Build two read endpoints and use an API Resource to control the JSON fields clients receive.

| Request | Result |
| --- | --- |
| `GET /api/tasks` | Returns the signed-in user's task list |
| `GET /api/tasks/{task}` | Returns one task if the task policy allows access |

## 1. Enable API routing

From the Task Management System directory containing `artisan`, run the first command if API routing is missing. It sets up `routes/api.php` and installs Sanctum. Then generate the controller and resource.

```bash
php artisan install:api
php artisan make:controller Api/TaskController
php artisan make:resource TaskResource
```

## 2. Define the response fields

Replace the generated `app/Http/Resources/TaskResource.php` with this class.

```php
<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TaskResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'description' => $this->description,
            'status' => $this->status,
        ];
    }
}
```

Each key in this array becomes part of the API contract. With Laravel's default resource wrapping, the detail response contains one object under `data`, and the list response contains an array under `data`.

## 3. Read tasks in the API controller

Use this code in `app/Http/Controllers/Api/TaskController.php`.

```php
<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\TaskResource;
use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\Gate;

class TaskController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $tasks = $request->user()->tasks()->latest()->orderByDesc('id')->get();

        return TaskResource::collection($tasks);
    }

    public function show(Task $task): TaskResource
    {
        Gate::authorize('view', $task);

        return new TaskResource($task);
    }
}
```

The list starts with the user's `tasks()` relationship. The detail route uses route model binding to find the task and checks the `view` policy from Lesson 13 before returning it.

## 4. Register the routes

Add these routes to `routes/api.php`. Add the controller import alongside the existing imports, and reuse the existing `Route` import if present. Laravel adds the `/api` prefix.

```php
use App\Http\Controllers\Api\TaskController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/tasks', [TaskController::class, 'index']);
    Route::get('/tasks/{task}', [TaskController::class, 'show']);
});
```

```bash
php artisan route:list --path=api/tasks
```

## 5. Verify the JSON responses

Use the isolated PHPUnit database and the factories from Lesson 14. Create `tests/Feature/TaskReadApiTest.php` with the following exercise. `Sanctum::actingAs()` supplies a test user so you can check the response today. Lesson 20 covers creating and sending a real bearer token.

```php
<?php

namespace Tests\Feature;

use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class TaskReadApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_receives_a_json_unauthorized_response(): void
    {
        $this->getJson('/api/tasks')->assertUnauthorized();
    }

    public function test_member_can_read_only_their_own_tasks(): void
    {
        $owner = User::factory()->create();
        $task = Task::factory()->for($owner, 'user')->create();
        $otherTask = Task::factory()->create();

        Sanctum::actingAs($owner);

        $this->getJson('/api/tasks')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.id', $task->id);

        $this->getJson("/api/tasks/{$task->id}")
            ->assertOk()
            ->assertJsonPath('data.title', $task->title)
            ->assertJsonMissingPath('data.user_id');

        $this->getJson("/api/tasks/{$otherTask->id}")->assertForbidden();
    }
}
```

```bash
php artisan test --filter=TaskReadApiTest
```

## Recall

- Where does the `/api` prefix come from?
- Which line scopes the list to the current user?
- What is the difference between an existing task you cannot view (`403`) and a missing task (`404`)?
- Which class decides whether a field appears in the response?

[Laravel routing](https://laravel.com/docs/13.x/routing) · [Eloquent API resources](https://laravel.com/docs/13.x/eloquent-resources)
