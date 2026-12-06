# Lesson 25 - Final Walkthrough and Review

**Practice project** — The Task Management System from Lessons 8–24  
**Time** — 60–90 minutes

Follow a task from the browser to the API and through the queue. By the end, you should be able to reproduce the demo and explain where Laravel authenticates the request, checks ownership, saves the update, and delivers the notification.

## 1. Prepare the walkthrough

Run `php artisan test` from the project directory using the isolated PHPUnit database from Lesson 14. Run the manual walkthrough against the staging app from Lesson 24. If staging is unavailable, use your local app and record that staging remains unverified.

Sign in to two practice accounts in separate browser sessions. Use **Member A** as the task owner and **Member B** to verify ownership restrictions. Issue each member a temporary bearer token as in Lesson 20 and use `Accept: application/json` on API requests. Use separate Postman requests for each token and clear session cookies when testing unauthenticated calls. Check that the database queue worker is running.

## 2. Follow a task from creation to notification

Choose a unique title such as **Demo quarterly report 25-A** so you can find the task and notification among previous practice data.

| Step | What to do | Expected result |
| --- | --- | --- |
| 1 | As Member A, use the browser to create a Pending task and attach the **Urgent** tag. Record its task ID and the tag ID. | The task appears in Member A's list with the tag. |
| 2 | With Member A's token, call `GET /api/tasks?q=25-A&status=Pending&tag=TAG_ID`. | `200`. The matching task appears under `data`. |
| 3 | With Member B's token, repeat the filtered list request. Then call `GET /api/tasks/TASK_ID` for Member A's task. | The list returns `200` without Member A's task, and the detail request returns `403`. |
| 4 | Without a token or session cookies, request `GET /api/tasks`. | `401`. |
| 5 | As Member A, PATCH the task with `{"status":"Done"}`. | `422` with an error for `status`. The task stays Pending. |
| 6 | As Member A, PATCH the task with `{"status":"Completed"}`. | `200`. The browser shows Completed and the Urgent tag remains attached. |
| 7 | Let the worker process the completion. Check the database notifications for Member A using the task ID. | One new completion notification contains that task ID and the title from step 6. |
| 8 | PATCH the completed task with `{"title":"Demo quarterly report 25-A revised"}` and check the notifications again after the queue drains. | `200`. The title changes and the same task has no new completion notification. |

For a final CRUD check, use Member A's token to POST a separate disposable Pending task. Save its returned `data.id`, DELETE that task, and GET the deleted ID. Expect `201`, `204`, and `404` in that order. Revoke both practice tokens when done.

## 3. Trace the PATCH request aloud

1. The request reaches `routes/api.php`. Sanctum reads the bearer token and authenticates the caller.
2. Route model binding resolves the task ID. `UpdateTaskRequest` checks the task's update policy and validates the supplied fields.
3. The API controller calls the shared `UpdateTask` action. The action checks the previous status inside the transaction, saves the update, and dispatches `TaskCompleted` when the task moves into Completed.
4. `TaskResource` shapes the updated task into JSON. The completion listener is queued after the transaction commits.
5. The worker handles the queued listener, which creates the database notification for the owner.

## 4. Record how to reproduce the demo

Add a short section to the practice project's README covering the setup and test commands, how to issue a practice token, the five task endpoints, and how to start the worker. Keep actual bearer tokens and database credentials out of the README.

Use this checklist to record what you verified.

- [ ] PHPUnit suite passed against an isolated test database.
- [ ] Member A could read and complete their task through the API.
- [ ] Member B could neither find the task in their list nor open its detail endpoint.
- [ ] The worker delivered one completion notification, and a title-only edit added none.
- [ ] The disposable task passed the create, delete, and missing-record checks.
- [ ] The demo environment and any pending checks are documented.

## Recall

- Where do authentication, authorization, and validation each happen?
- Why can the PATCH request succeed before a notification appears?
- What would you check first if the task shows Completed but its notification is missing?
