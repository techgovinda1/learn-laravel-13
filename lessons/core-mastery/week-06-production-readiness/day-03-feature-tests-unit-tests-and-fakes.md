# Day 3 — Feature Tests, Unit Tests, and Fakes

**Time** — 60–90 minutes  
**Practice app** — `workspace-manager`  
**Outcome** — Plan automated checks for authentication, workspace isolation, API responses, and the assignment queue.

## 1. Isolate the database

When implementing, configure `phpunit.xml` to use `APP_ENV=testing`, `DB_CONNECTION=sqlite`, and `DB_DATABASE=:memory:`. Clear any cached application configuration and confirm the test connection is in-memory before running tests with `RefreshDatabase`. Use the array cache for these tests so cache state does not survive between runs.

Use the Week 3 factories to create only the records each test needs. Attach users to workspaces with the intended pivot role. For tests that cross the authentication boundary, send a real login request or a Sanctum bearer token. For tests focused on permissions, `actingAs()` can supply the authenticated account.

## 2. Pick the right boundary

| Test | What to exercise | What to assert |
| --- | --- | --- |
| Registration and login | Send the real form requests. | The account is created, the password passes a hash check, and valid credentials authenticate the user. |
| Workspace isolation | Sign in as a non-member and request a valid project URL. Also try a project under the wrong workspace. | `403` for the non-member and `404` for the mismatched URL. |
| API contract | Send a real Sanctum token for a workspace member to a detail route. Send a separate request without credentials. | Member gets `200` with the declared resource fields, and guest gets `401`. |
| Assignment queue | Submit a valid assignment, then repeat it using the same assignee. | The database reflects the assignee and exactly one assignment listener job was queued. |
| Notification recipient | Invoke the assignment listener with a current assignment and use `Notification::fake()`. | The expected assignee is selected and the notification payload refers to the intended task. |
| Unit test | Pass an unsaved task with a title to `TaskNotifier::preview()`. | The returned preview text contains that title. Run this test without HTTP or a database. |

## 3. Fake the queue and keep the event real

Laravel queues a listener through the `Illuminate\Events\CallQueuedListener` wrapper. In the assignment feature test, fake the queue, submit the request as an admin of the workspace, and inspect the wrapper:

```php
use App\Listeners\SendTaskAssignedNotification;
use Illuminate\Events\CallQueuedListener;
use Illuminate\Support\Facades\Queue;

Queue::fake();

// Submit the assignment and assert the redirect and database change.

Queue::assertPushed(CallQueuedListener::class, function (CallQueuedListener $job): bool {
    return $job->class === SendTaskAssignedNotification::class;
});
```

After submitting the same assignee a second time, count pushed wrappers for that listener and expect one. In a separate invalid-assignment case, expect validation errors, the original assignee in the database, and zero matching wrappers. Keep `TaskAssigned` real here so the dispatcher can reach the queued listener. If the event is held until commit, verify the transaction boundary before treating a missing job as a listener discovery issue.

Keep the Day 1 database-worker walkthrough as a separate check. The queue fake proves the app requested a job. The worker walkthrough proves the job actually delivered the notification.

## 4. Run the tests

Use the focused class first, then run the full suite from `workspace-manager/`.

```powershell
php artisan test --filter=TaskAssignmentTest
php artisan test
```

## 5. Recall

1. What can a database assertion detect that a redirect assertion cannot?
2. Why does faking `TaskAssigned` defeat the purpose of asserting that its listener was queued?
3. What does the unit test prove without starting Laravel’s HTTP stack?

[Laravel HTTP tests](https://laravel.com/docs/13.x/http-tests) · [Laravel database testing](https://laravel.com/docs/13.x/database-testing) · [Laravel queue testing](https://laravel.com/docs/13.x/queues#testing)

**Next** — Day 4, Application Security Review.
