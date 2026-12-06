# Lesson 17 — Events, Listeners, and Queues

**Practice project:** The Task Management System from Lessons 8–16.  
**Time:** 60–90 minutes.

## 1. Learning objectives

- Dispatch an event when a task moves into Completed.
- Process a listener on Laravel’s database queue after the task update commits.
- Save a database notification and verify it independently of the HTTP response.

| Part | What it does in this exercise |
| --- | --- |
| Event | Records that a task became Completed |
| Listener | Creates a notification for the task owner |
| Queue | Stores the listener’s work until a worker takes it |
| Worker | Runs the queued listener |

## 2. Set up the local queue and notifications

In the Task Management System’s local `.env`, set `QUEUE_CONNECTION=database`. Check your migrations for the jobs and notifications tables. Run each generator only if its table migration is missing.

```bash
php artisan make:queue-table
php artisan make:notifications-table
php artisan config:clear
php artisan migrate
```

This exercise uses Laravel’s database notification channel. You can inspect the result locally without configuring an email service.

## 3. Create the completion event

```bash
php artisan make:event TaskCompleted
```

Use this class in `app/Events/TaskCompleted.php`:

```php
<?php

namespace App\Events;

class TaskCompleted
{
    public function __construct(
        public readonly int $taskId,
        public readonly int $ownerId,
        public readonly string $title,
    ) {}
}
```

The event carries the IDs and title at the time of completion. If the title changes before the worker runs, the notification still describes the original completion.

## 4. Create a database notification

```bash
php artisan make:notification TaskCompletedNotification
```

In `app/Notifications/TaskCompletedNotification.php`, replace the generated class with:

```php
<?php

namespace App\Notifications;

use Illuminate\Notifications\Notification;

class TaskCompletedNotification extends Notification
{
    public function __construct(
        public readonly int $taskId,
        public readonly string $title,
    ) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'task_id' => $this->taskId,
            'title' => $this->title,
            'message' => 'Your task was marked as completed.',
        ];
    }
}
```

Make sure your `User` model uses the `Illuminate\Notifications\Notifiable` trait. The listener will handle queueing, so this notification can write its database record directly when the listener runs.

## 5. Create a queued listener

```bash
php artisan make:listener SendTaskCompletedNotification --event=TaskCompleted
```

In `app/Listeners/SendTaskCompletedNotification.php`:

```php
<?php

namespace App\Listeners;

use App\Events\TaskCompleted;
use App\Models\User;
use App\Notifications\TaskCompletedNotification;
use Illuminate\Contracts\Queue\ShouldQueueAfterCommit;

class SendTaskCompletedNotification implements ShouldQueueAfterCommit
{
    public function handle(TaskCompleted $event): void
    {
        $owner = User::find($event->ownerId);

        $owner?->notify(new TaskCompletedNotification(
            $event->taskId,
            $event->title,
        ));
    }
}
```

Laravel discovers the listener through the event type on `handle()`. Run `php artisan event:list` and look for the event and listener. The after-commit interface delays queueing until the database transaction commits, so a rolled-back update creates no completion job.

## 6. Dispatch only when the status changes to Completed

In `TaskController::update()`, keep the existing authorization and validation. Add `use App\Events\TaskCompleted;` and replace the transaction from Lesson 15 with:

```php
DB::transaction(function () use ($task, $validated): void {
    $lockedTask = Task::query()->lockForUpdate()->findOrFail($task->getKey());
    $wasCompleted = $lockedTask->status === 'Completed';

    $lockedTask->update(Arr::except($validated, ['tag_ids']));
    $lockedTask->tags()->sync($validated['tag_ids'] ?? []);

    if (! $wasCompleted && $lockedTask->status === 'Completed') {
        event(new TaskCompleted(
            $lockedTask->id,
            $lockedTask->user_id,
            $lockedTask->title,
        ));
    }
});
```

Keep the success redirect after the transaction. On MySQL, the row lock makes simultaneous updates wait for each other before reading the previous status. Saving an already-completed task again does not dispatch another event. Reopening and later completing that task counts as a new transition. Queue retries can still run a listener more than once, so a production feature that requires unique delivery would need a separate deduplication rule.

## 7. Observe the flow

1. With the local worker stopped, mark a Pending task as Completed in the browser. The update should finish and a job should appear in the `jobs` table.
2. In another terminal, process the waiting jobs:

   ```bash
   php artisan queue:work database --stop-when-empty
   ```

3. Look for the notification row in the `notifications` table. Check that `notifiable_id` matches the task owner and the JSON data includes the expected task ID.
4. Edit the title while leaving the task Completed. Confirm there is no new completion job.
5. If a job fails, check the worker output and run `php artisan queue:failed`.

## 8. Practical assignment

With PHPUnit, fake only `TaskCompleted::class` using `Event::fake([TaskCompleted::class])`. Verify that a Pending-to-Completed update dispatches it and a Completed-to-Completed update leaves it undispatched. Then test the listener separately with `Notification::fake()` and verify it sends the notification to the task owner.

## 9. Knowledge check

- Which part runs during the request, and which part runs in the worker?
- What would happen to the event’s queued listener if the task transaction rolled back?
- Why does editing the title of a Completed task skip the event?

## Next lesson

**Lesson 18 — Integration and Review.** Verify the full task flow from authorization and tagging to filtering, completion, and notification.

[Laravel 13 events](https://laravel.com/docs/13.x/events) · [Queues](https://laravel.com/docs/13.x/queues) · [Notifications](https://laravel.com/docs/13.x/notifications)
