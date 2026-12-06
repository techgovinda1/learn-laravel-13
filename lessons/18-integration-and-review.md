# Lesson 18 — Integration and Review

**Practice project:** The Task Management System from Lessons 8–17.  
**Time:** 60–90 minutes.

## 1. Goal

Follow one task from creation to completion. At the end, you should be able to explain where the application checks access, how tags and filters shape the results, and when the completion notification is written.

## 2. Prepare the walkthrough

Use your local development database for the browser walkthrough and the isolated PHPUnit database from Lesson 14 for automated tests.

1. Sign in as a regular member in one browser and as an admin in a private window. Use your local practice accounts.
2. Make sure the shared **Urgent** and **Office** tags exist.
3. Confirm that the local app is using the database queue and that the jobs and notifications migrations have run. Start with the local worker stopped so you can observe the queued job.

## 3. Verify the application end to end

| Step | Action | Expected result |
| --- | --- | --- |
| 1 | As the member, create **Quarterly Report** with status Pending. | The member owns the task and sees it in the task list. |
| 2 | Edit the task and add Urgent and Office. | Both tags show after reloading the page. |
| 3 | As the admin, create **Quarterly Report — Admin**, set it to Pending, and add Urgent. | The two accounts now have tasks that match the same filters. |
| 4 | As the member, search for Quarterly Report and filter by Pending and Urgent. | Only the member’s task appears. Clear the filters and verify that the admin’s task remains absent. |
| 5 | As the admin, open the member’s task details using its local URL. Then open the admin dashboard. | The task request returns 403. The dashboard opens because the admin gate allows it. |
| 6 | Sign out and open the task list. | The browser redirects to login. |
| 7 | Sign back in as the member, change the task to Completed, and leave both tags selected. | The task and tags save, and a completion job appears in the local queue. |
| 8 | Run the worker command below. | A database notification for the member contains the correct task ID and title. |
| 9 | Edit the completed task’s title without changing its status. | The title updates without another completion job. |

```bash
php artisan queue:work database --stop-when-empty
```

Compare the jobs and notifications tables before and after the completion step. Use the task ID to distinguish this exercise from earlier practice runs.

## 4. Trace the update in your own words

1. The task update route receives the request. Authentication identifies the user and route model binding loads the task.
2. The controller asks the task policy whether the user may update that record.
3. Validation checks the submitted fields. The transaction saves the task and synchronizes its pivot rows.
4. A transition into Completed dispatches the event. The listener is queued after the transaction commits.
5. The queue worker runs the listener, which writes a notification for the owner.

The list uses a different entry point. It starts with the signed-in user’s task relationship, applies the filters, and loads tags for the current page. The admin gate governs dashboard access.

## 5. Run the regression suite

From the Task Management System root:

```bash
php artisan test
```

Review the Lesson 14 tests and the assignments from later lessons. Add the missing checks below as the capstone exercise:

| Check | What to assert |
| --- | --- |
| Ownership and update | The owner can save. A different user receives 403 and the record stays unchanged. |
| Tags and search | An owner update adds and removes the expected pivot rows. A filtered list excludes a different user’s matching task. |
| Completion | A Pending-to-Completed update dispatches the completion event. Editing an already-completed task leaves it undispatched. |
| Notification recipient | Call the listener with a known task owner and verify the recipient with the notification fake. |

Keep the browser-and-worker walkthrough as a separate verification step. A test using event or notification fakes checks what was dispatched or requested, while the walkthrough confirms the database queue and notification channel work together.

## 6. Final checkpoint

- Explain how the stored task owner controls both list visibility and individual actions.
- Show what changed in the pivot table when you removed a tag.
- Identify which steps take place during the update request and which take place in the worker.
- Record the automated test results and any failed walkthrough step you still need to diagnose.
