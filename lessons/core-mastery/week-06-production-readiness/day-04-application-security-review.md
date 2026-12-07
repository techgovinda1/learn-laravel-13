# Day 4 — Application Security Review

**Time** — 60–90 minutes  
**Practice app** — `workspace-manager`  
**Outcome** — Review one browser write and one API read, then record the controls and test evidence for each.

## 1. Start with two request paths

Review the project update form and the versioned task detail endpoint after implementing the earlier lessons. Use an isolated test database with an admin and a regular member in Workspace A and a separate account in Workspace B.

For each path, identify the route, middleware, model binding, authorization check, data passed to the write or response, and any database change. Trace the request from entry to response before deciding what to test.

## 2. Review the controls

| Control | What to inspect | Evidence to record |
| --- | --- | --- |
| Workspace isolation | Nested routes, `scopeBindings()`, membership middleware, and workspace-scoped list queries | A member can read their own workspace. A non-member receives `403` for a valid matching URL. A mismatched parent-child URL returns `404`. |
| Action permissions | Project policies, Form Request authorization, and controller checks | A member’s denied delete leaves the record in the database. Admin access comes from the role in the current workspace. |
| Mass assignment | Validated fields in write actions, model fillable lists, and ownership set through relationships | A project write can change approved fields. Its workspace comes from the authorized route context. |
| CSRF | State-changing browser forms, method overrides, and middleware configuration | The forms include `@csrf`, the browser routes use the web middleware, and no sensitive write route has an unintended exception. |
| Output escaping | Blade output for project names and descriptions, and API Resource fields | A title such as `R&D <Planning>` displays as text. API responses contain only declared fields. |
| Query safety | Query Builder conditions, any raw SQL expressions, and user-selectable sort settings | User values go through parameter binding. Sort columns and directions come from an allowlist when a screen lets users choose them. |
| Login and API rate limits | Login throttling and middleware attached to API routes | In the isolated environment, the configured limit produces `429` when exceeded. Record any uncovered route for review. |
| Environment and secrets | Example environment file, ignored local environment files, and application logging | Example config contains placeholders. Deployment has debug mode disabled. Credentials and bearer tokens stay out of logs and commits. |

## 3. Verify a denial leaves data intact

Choose a project that the member can read but cannot delete. Run the denial test from the Week 4 plan and check the persisted project afterward. Repeat the same review on workspace isolation using the API tests from Day 3.

For any gap, record the route, the expected behavior, and the observed result. When implementation starts, add or update a focused regression test before making the change, then rerun it alongside the relevant feature tests.

## 4. Record the review

| Check | Result | Evidence or follow-up |
| --- | --- | --- |
| Project update | Pending | Route, policy, and validated fields |
| Project deletion | Pending | Denied response and database assertion |
| Task API details | Pending | Token, workspace access, and resource contract tests |
| Login and deployment settings | Pending | Throttle and configuration checks |

## Recall

1. Which control verifies workspace membership, and which determines whether the member can delete a project?
2. Why should a denied-write test check the database?
3. How do validation and output escaping protect different parts of the request flow?

[Laravel authorization](https://laravel.com/docs/13.x/authorization) · [Laravel CSRF protection](https://laravel.com/docs/13.x/csrf) · [Laravel Query Builder](https://laravel.com/docs/13.x/queries)

**Next** — Day 5, Deployment Fundamentals.
