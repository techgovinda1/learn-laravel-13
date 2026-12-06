# Lesson 23 - API Feature Testing with PHPUnit

**Practice project** — The Task Management System from Lessons 19–22  
**Time** — 60–90 minutes

Turn the Postman checks into repeatable tests. Keep `TaskReadApiTest` from Lesson 19 for anonymous requests and read permissions. Add a separate test class for writing tasks.

| Test | What it protects |
| --- | --- |
| Create with a real bearer token | Sanctum accepts the token and assigns ownership to the authenticated user |
| Create with invalid input | The API returns `422` and saves no task |
| Update or delete someone else's task | The API returns `403` and preserves the task |
| Update a task to Completed, then edit its title | Only the status transition dispatches the completion event |
| Delete your own task | The API returns `204` and removes the row |

## 1. Prepare the test database

Use the isolated testing database configured in Lesson 14. Confirm the test environment points to it before running a class that uses `RefreshDatabase`. This exercise uses the existing `UserFactory`, `TaskFactory`, and Sanctum migration.

```bash
php artisan make:test TaskWriteApiTest
```

Replace `tests/Feature/TaskWriteApiTest.php` with the following class.

```php
<?php

namespace Tests\Feature;

use App\Events\TaskCompleted;
use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class TaskWriteApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_member_can_create_a_task_with_a_bearer_token(): void
    {
        $member = User::factory()->create();
        $otherUser = User::factory()->create();
        $token = $member->createToken('phpunit')->plainTextToken;

        $response = $this->withToken($token)->postJson('/api/tasks', [
            'title' => 'Quarterly report',
            'status' => 'Pending',
            'user_id' => $otherUser->id,
        ]);

        $response->assertCreated()
            ->assertJsonPath('data.title', 'Quarterly report')
            ->assertJsonPath('data.status', 'Pending');

        $this->assertDatabaseHas('tasks', [
            'id' => $response->json('data.id'),
            'user_id' => $member->id,
            'title' => 'Quarterly report',
        ]);
    }

    public function test_invalid_input_does_not_create_a_task(): void
    {
        Sanctum::actingAs(User::factory()->create());

        $this->postJson('/api/tasks', ['status' => 'Unknown'])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['title', 'status']);

        $this->assertDatabaseCount('tasks', 0);
    }

    public function test_member_cannot_update_or_delete_another_users_task(): void
    {
        $task = Task::factory()->create();

        Sanctum::actingAs(User::factory()->create());

        $this->patchJson("/api/tasks/{$task->id}", ['title' => 'Changed'])
            ->assertForbidden();

        $this->deleteJson("/api/tasks/{$task->id}")
            ->assertForbidden();

        $this->assertDatabaseHas('tasks', [
            'id' => $task->id,
            'title' => $task->title,
            'status' => $task->status,
        ]);
    }

    public function test_editing_a_completed_task_does_not_dispatch_completion_again(): void
    {
        $member = User::factory()->create();
        $task = Task::factory()->for($member, 'user')->create([
            'title' => 'Quarterly report',
            'status' => 'Pending',
        ]);

        Sanctum::actingAs($member);
        Event::fake([TaskCompleted::class]);

        $this->patchJson("/api/tasks/{$task->id}", ['status' => 'Completed'])
            ->assertOk()
            ->assertJsonPath('data.status', 'Completed')
            ->assertJsonPath('data.title', 'Quarterly report');

        Event::assertDispatched(TaskCompleted::class, function (TaskCompleted $event) use ($task, $member): bool {
            return $event->taskId === $task->id && $event->ownerId === $member->id;
        });

        $this->patchJson("/api/tasks/{$task->id}", ['title' => 'Revised report'])
            ->assertOk()
            ->assertJsonPath('data.status', 'Completed')
            ->assertJsonPath('data.title', 'Revised report');

        Event::assertDispatchedTimes(TaskCompleted::class, 1);

        $this->assertDatabaseHas('tasks', [
            'id' => $task->id,
            'status' => 'Completed',
            'title' => 'Revised report',
        ]);
    }

    public function test_owner_can_delete_a_task(): void
    {
        $member = User::factory()->create();
        $task = Task::factory()->for($member, 'user')->create();

        Sanctum::actingAs($member);

        $this->deleteJson("/api/tasks/{$task->id}")->assertNoContent();

        $this->assertDatabaseMissing('tasks', ['id' => $task->id]);
    }
}
```

## 2. Run and interpret the tests

```bash
php artisan test --filter=TaskReadApiTest
php artisan test --filter=TaskWriteApiTest
php artisan test
```

The create test sends a real bearer token through the authentication middleware. The remaining write tests use `Sanctum::actingAs()` to focus on validation, authorization, and database changes. The completion test fakes only `TaskCompleted` and verifies event dispatch. Use the worker walkthrough from Lesson 18 to verify delivery of the database notification.

## Practice

Add a test for the filter behavior from Lesson 22. Create a matching task for each of two users, sign in as the first, and call `GET /api/tasks?q=report&status=Pending`. Assert that `data` contains one task and `meta.total` is `1`.

## Recall

- What does sending a real token verify that `Sanctum::actingAs()` skips?
- Why does the ownership test check the database after receiving `403`?
- What failure would the event count catch after the second PATCH?

[Laravel HTTP tests](https://laravel.com/docs/13.x/http-tests) · [Testing events](https://laravel.com/docs/13.x/events#testing)
