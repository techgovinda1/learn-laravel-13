# Day 6 — Week 3 Review and Eloquent Milestone

**Time** — 60–90 minutes  
**Practice app** — `workspace-manager`  
**Prerequisite** — Complete the Day 1–5 exercises before running this walkthrough.

## 1. Verify database-backed project CRUD

Use the local practice SQLite database from Day 2, with the **Course Workspace** record present. Run `php artisan migrate:status` to confirm the schema is current. Start the app and open the project list.

| Step | Action | Expected result |
| --- | --- | --- |
| 1 | Create a project named **Eloquent Milestone** through the browser form. | The details page opens and the corresponding row belongs to **Course Workspace**. |
| 2 | Open the project in a separate browser session. | The same record is available because it was saved to SQLite. |
| 3 | Rename the project and save it. | The title changes while the project ID and workspace ID stay the same. |
| 4 | Delete the disposable project and revisit its detail URL. | Implicit model binding returns `404`. |

Use Eloquent in Tinker to verify the row after creation and after editing. Use `php artisan db:table projects` to inspect the schema if the stored columns differ from what you expected.

## 2. Walk through the relationships

Use the records created in Day 3. Starting with the sample member, find **Course Workspace** and read the role from the membership pivot. From the workspace, find a project and one of its tasks. Verify that the task points back to the same project, and that its assignee and the comment’s author are the expected account.

Sketch where each foreign key lives. Include the direct `Project → Task` link and the `Workspace → Project → Task` link used by `hasManyThrough`. Explain what happens to an assigned task if the assignee is deleted, and what happens if the project is deleted.

## 3. Repeat the N+1 measurement

Use the separate disposable SQLite dataset from Day 5. Rerun the query comparison for ten tasks in the same workspace, then record the results.

| Metric | Expected with lazy loading | Expected with eager loading |
| --- | --- | --- |
| Tasks returned | 10 | 10 |
| Database queries | 11 | 2 |
| Project names | Same ordered list | Same ordered list |

If the counts differ, confirm that both runs created fresh task collections and that the workspace lookup happened outside the measurement. Compare the task IDs and project names before comparing the query counts.

## 4. Record the milestone

- [ ] Confirmed the migrations are applied and rehearsed rollback on a disposable database.
- [ ] Verified project data persists across browser sessions.
- [ ] Followed a workspace membership, project, task, and comment through Eloquent.
- [ ] Explained how a cast and accessor work together for `Task::is_overdue`.
- [ ] Recorded the measured query counts and explained where the extra queries came from.
- [ ] Noted any failed checks to revisit on Day 7.

**Next** — Week 4, Authentication, Middleware, Authorization, and Sessions.
