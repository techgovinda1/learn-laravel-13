# Lesson 14 — Feature Testing with PHPUnit

**Practice project:** The Task Management System from Lessons 8–13.  
**Time:** 60–90 minutes.

## 1. Learning objectives

- Send an HTTP request through Laravel’s test application and assert the response.
- Use factories to create users and tasks in an isolated database.
- Verify redirects, validation errors, database writes, and task ownership.

A feature test can exercise several layers at once. In this lesson, an update request goes through routing, authentication, model binding, and the task policy before any database change can occur.

## 2. Prepare the testing database

From the root of your **Task Management System**, check `phpunit.xml`. Set these entries inside its existing `<php>` section. Update the entries if they already exist.

```xml
<env name="APP_ENV" value="testing" force="true"/>
<env name="DB_CONNECTION" value="sqlite" force="true"/>
<env name="DB_DATABASE" value=":memory:" force="true"/>
```

Use PHP’s `pdo_sqlite` extension. If your migrations depend on MySQL-specific features, configure a dedicated MySQL test database instead. Verify the test connection before running the suite because `RefreshDatabase` can run fresh migrations. If app configuration was cached, run `php artisan config:clear`.

## 3. Create a task factory

```bash
php artisan make:factory TaskFactory --model=Task
php artisan make:test TaskFeatureTest --phpunit
```

In `app/Models/Task.php`, import `Illuminate\Database\Eloquent\Factories\HasFactory` and add `use HasFactory;` inside the class if the trait is missing. Use the starter app’s existing `UserFactory`.

In `database/factories/TaskFactory.php`, add `use App\Models\User;` to the imports and replace the generated definition:

```php
public function definition(): array
{
    return [
        'user_id' => User::factory(),
        'title' => fake()->sentence(4),
        'description' => null,
        'status' => 'Pending',
    ];
}
```

By default, each factory task gets an owner. Use `Task::factory()->for($owner, 'user')->create()` when the test needs a specific owner.

## 4. Write the feature tests

Replace the contents of `tests/Feature/TaskFeatureTest.php` with the following. The route names match the task resource routes from earlier lessons.

```php
<?php

namespace Tests\Feature;

use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TaskFeatureTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get(route('tasks.index'))
            ->assertRedirect(route('login'));
    }

    public function test_member_can_create_a_task(): void
    {
        $member = User::factory()->create();

        $this->actingAs($member)
            ->post(route('tasks.store'), [
                'title' => 'Prepare the weekly report',
                'status' => 'Pending',
            ])
            ->assertRedirect(route('tasks.index'));

        $this->assertDatabaseHas('tasks', [
            'title' => 'Prepare the weekly report',
            'user_id' => $member->id,
            'status' => 'Pending',
        ]);
    }

    public function test_task_creation_requires_a_title(): void
    {
        $member = User::factory()->create();

        $this->actingAs($member)
            ->from(route('tasks.create'))
            ->post(route('tasks.store'), ['status' => 'Pending'])
            ->assertRedirect(route('tasks.create'))
            ->assertSessionHasErrors('title');

        $this->assertDatabaseCount('tasks', 0);
    }

    public function test_member_cannot_update_another_members_task(): void
    {
        $owner = User::factory()->create();
        $member = User::factory()->create();
        $task = Task::factory()->for($owner, 'user')->create([
            'title' => 'Original title',
        ]);

        $this->actingAs($member)
            ->put(route('tasks.update', $task), [
                'title' => 'Changed title',
                'status' => 'Completed',
            ])
            ->assertForbidden();

        $this->assertDatabaseHas('tasks', [
            'id' => $task->id,
            'title' => 'Original title',
            'status' => 'Pending',
        ]);
    }
}
```

Each test follows **Arrange → Act → Assert**. Create the records, send one request, then check the result. The ownership example checks both the response and the persisted task. The database assertion catches an update that accidentally happens before authorization.

## 5. Run and diagnose

```bash
php artisan test --filter=TaskFeatureTest
```

| Failure | What to check |
| --- | --- |
| SQLite driver missing | Check that the PHP CLI loads `pdo_sqlite`. |
| Factory method missing | Check that the model uses `HasFactory`. |
| Route name missing | Inspect the task and login names with `php artisan route:list`. |
| Unexpected 302 in the ownership test | Check which route the response redirects to and confirm the selected test user is authenticated. |

## 6. Practical assignment

1. Add a test showing that the owner **can** update the task. Check the redirect and the new database values. This positive case proves the authorization allows the intended user.
2. Use two users and two differently titled tasks to confirm the task list shows only the signed-in user’s task.
3. Test the dashboard gate with separate tests for a member and an admin. Check for 403 and 200 respectively.

## 7. Knowledge check

- What can a database assertion prove that an HTTP response assertion cannot?
- Why does the ownership test create two users?
- What is the difference between `actingAs()` and testing the login form itself?

## Next lesson

**Lesson 15 — Many-to-Many Relationships.** Give tasks tags and practice adding and removing links through a pivot table.

[Laravel 13 HTTP testing](https://laravel.com/docs/13.x/http-tests) · [Laravel 13 database testing](https://laravel.com/docs/13.x/database-testing)
