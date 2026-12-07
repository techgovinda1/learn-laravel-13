# Day 1 — Task Assignment Events and Queues

**Time** — 60–90 minutes  
**Practice app** — `workspace-manager`  
**Outcome** — Change a task’s assignee and observe its notification appear after a database queue worker runs.

## 1. Plan the assignment entry point

Add a PATCH route for `/workspaces/{workspace}/projects/{project}/tasks/{task}/assignee` in the authenticated web routes when implementing this exercise. Use workspace membership middleware and scoped bindings. The action should receive `Workspace $workspace`, `Project $project`, and `Task $task` in that order.

Add a task assignment ability in `TaskPolicy` that permits a workspace admin to assign tasks. In the assignment Form Request, authorize against the bound task before validating the payload. Validate `assignee_id` as present and either `null` (clear the assignment) or an existing user ID from the workspace’s membership pivot. A user from a different workspace must fail validation.

## 2. Save the assignment and dispatch the event

Generate `TaskAssigned` with `php artisan make:event TaskAssigned`. Give it the task ID and assignee ID, and implement `Illuminate\Contracts\Events\ShouldDispatchAfterCommit`. The event carries scalar IDs so the queued listener can load current records independently.

In the update transaction, lock and reload the bound task before comparing the new and previous assignee IDs. For the write, use only the validated value. Once the save succeeds, dispatch `new TaskAssigned($taskId, $assigneeId)` only if the new assignee differs and is present. An unchanged assignment and clearing an assignment produce no assignment notification.

## 3. Queue the listener and deliver through TaskNotifier

Generate `SendTaskAssignedNotification` with `php artisan make:listener SendTaskAssignedNotification --event=TaskAssigned`. Implement `ShouldQueue` and inject the Week 5 `TaskNotifier` in the listener’s constructor. In `handle(TaskAssigned $event)`, reload the task and recipient. Skip delivery if the task is gone, the assignment has changed again, or the recipient is no longer a member of the task’s workspace.

Generate `TaskAssignedNotification`. Use the database notification channel and include the task ID and title in the stored payload. Replace the log-only implementation of `TaskNotifier::notifyAssigned()` with a call to `$assignee->notify(new TaskAssignedNotification(...))`. The listener supplies the queue boundary, so this notification can write synchronously when the worker invokes it.

## 4. Verify the queue on the practice database

Set `QUEUE_CONNECTION=database` in the local environment when running this exercise. Clear cached configuration and check that the jobs and notifications migrations exist. Use `php artisan make:notifications-table` if the notifications migration is missing, then migrate the practice database. Use `php artisan event:list` to confirm Laravel discovers the listener.

| Action | Expected result |
| --- | --- |
| Assign a task to a workspace member while the worker is stopped | The assignee changes and a listener job appears. The notification has yet to be written. |
| Run `php artisan queue:work database --stop-when-empty` | The worker handles the job and writes a notification for the assignee. |
| Submit the same assignee again | No new assignment job appears. |
| Submit a user outside the workspace | Validation rejects the request and the assignment stays as it was. |

Record the task and recipient IDs and use them to distinguish this exercise from earlier jobs. A repeated HTTP update and a retried queue job are different cases. The transition check prevents a fresh job for an unchanged assignment. Handling duplicate delivery after a worker retry would require an idempotency strategy.

## 5. Recall

1. Why dispatch the event after the database transaction commits?
2. Why does the listener check that the assignment is still current?
3. Which class decides when to notify, and which class defines the stored message?

[Laravel events](https://laravel.com/docs/13.x/events) · [Laravel queues](https://laravel.com/docs/13.x/queues) · [Database notifications](https://laravel.com/docs/13.x/notifications#database-notifications)

**Next** — Day 2, Caching and Invalidation.
