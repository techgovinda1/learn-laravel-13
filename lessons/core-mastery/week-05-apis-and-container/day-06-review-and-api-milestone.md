# Day 6 — Week 5 Review and API Milestone

**Time** — 60–90 minutes  
**Practice app** — `workspace-manager`  
**Prerequisite** — Complete Week 5’s API, Sanctum, and notifier exercises before running this walkthrough.

## 1. Prepare the API walkthrough

Use two local practice accounts. Give each account membership in a different workspace, and make sure each workspace has a project with at least one task. Issue a temporary Sanctum token for each account as in Day 2, and record the fixture IDs and token IDs.

Run `php artisan route:list --path=api/v1 -v` and locate the four read routes and the assignment preview route. Use Postman or curl with `Accept: application/json`. Keep your test requests free of browser session cookies when checking bearer-token behavior.

## 2. Verify the API contract

| Check | Action | Expected result |
| --- | --- | --- |
| Project list | Use the first member’s token for `GET /api/v1/workspaces/{workspace}/projects`. | `200`. The `data` array contains only projects from that workspace. |
| Details | Request an existing project and nested task under the same workspace. | `200`. Each response contains one object under `data`, with the fields declared by its Resource. |
| Missing credentials | Repeat the project list request without a token or session cookie. | `401`. |
| Workspace access | Use the second member’s token with the first member’s workspace and a valid project URL. | `403`. |
| Scoped binding | With the first token, use a task ID from a different project under the first project’s URL. | `404`. |
| Assignment preview | Request the first member’s valid task URL with `/assignment-preview` appended. | `200`. The response contains the preview message for that task. |
| Revocation | Revoke the practice tokens from their owning accounts, then retry one previously successful request. | `401`. |

## 3. Trace a dependency

Explain how Laravel constructs `TaskAssignmentPreviewController`: the provider registers `TaskNotifier` during startup, the container reads the constructor type, and the action calls the injected service. Explain separately how the URL supplies the workspace, project, and task models.

Repeat Day 5’s identity check in one Tinker session. Confirm `app()->bound(TaskNotifier::class)` returns `true` and resolving the service twice gives the same object. Then run the Day 4 feature test to confirm that a fake can supply a distinct preview message without changing the controller.

## 4. Record the milestone

- [ ] Verified the `200`, `401`, `403`, and `404` cases and noted why each occurs.
- [ ] Checked the fields in both Resources and revoked both practice tokens.
- [ ] Located the notifier provider in `bootstrap/providers.php`.
- [ ] Verified singleton identity and ran the fake-based feature test.
- [ ] Recorded any failures and which layer to inspect first on Day 7.

**Next** — Week 6, Events, Queues, Caching, Testing, Security, and Deployment.
