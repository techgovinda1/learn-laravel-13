# Day 6 — Production Readiness Capstone

**Time** — 60–90 minutes  
**Practice app** — `workspace-manager`  
**Prerequisite** — Implement the core mastery exercises through Week 6, Day 5 before running this walkthrough.

## 1. Prepare the demonstration

Use a local practice environment with an isolated database, a persistent cache store, and the database queue. Run the regression suite on its separate test database with `php artisan test`.

Create two workspaces with different task counts. Use one admin of Workspace A, one regular member of Workspace A, and an account that belongs only to Workspace B. Create a Pending task with no assignee in Workspace A and record its ID. Issue temporary tokens for the two members you’ll use in the API checks.

## 2. Verify the app end to end

Use the browser or your local API client for each step as appropriate. Keep the local queue worker stopped until the worker step.

| Step | Action | Expected result |
| --- | --- | --- |
| 1 | Sign in as Workspace A’s admin and open its dashboard twice. | The first request computes task counts. The second reuses the cached aggregate. |
| 2 | Assign the task to Workspace A’s member and repeat the same assignment. | The first update saves the assignee and queues one listener. The second adds no job. |
| 3 | Run `php artisan queue:work database --stop-when-empty`. | One notification for the task appears for Workspace A’s member. |
| 4 | Change the assigned task from Pending to Completed. | Workspace A’s dashboard refreshes its counts. Workspace B’s cached counts are unaffected. |
| 5 | Request the task with Workspace A’s member token. | `200`. The Resource returns the expected fields, including `Completed`. |
| 6 | Try the same URL with Workspace B’s token, then try again without credentials. | The non-member receives `403` and the unauthenticated request receives `401`. |
| 7 | Confirm a denied workspace write leaves the task unchanged. | The saved task has the same status and assignee after the request. |

Revoke both practice tokens. Use the task ID to distinguish the notification generated in this walkthrough from earlier practice records.

## 3. Explain the two paths

Trace the assignment from the route through scoped binding, membership middleware, the task policy, validated input, and the database transaction. Explain when `TaskAssigned` dispatches, how the worker runs the queued listener, and where the notification is stored.

Then trace the dashboard read and task status write. Identify the workspace-specific cache key, the query that runs on a cache miss, and when the status update invalidates the cached counts.

## 4. Record completion evidence

| Deliverable | Evidence to capture |
| --- | --- |
| Automated tests | Test command and pass/fail totals from the isolated suite |
| Queue delivery | Task ID, intended recipient ID, and one matching database notification |
| Cache behavior | Aggregate query on the first read, cache hit on the second, and refreshed counts after the status change |
| Access review | Expected responses for a member, non-member, and unauthenticated request |
| Deployment readiness | Completed Day 5 local rehearsal and a checklist for a later staging deploy |

Finish by demonstrating the workflow from a fresh practice session without referencing your daily notes. Mark any incomplete check with the observed result and the next place to inspect.
