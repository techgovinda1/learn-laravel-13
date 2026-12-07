# Day 6 — Week 2 Review and Project CRUD Milestone

**Time** — 60 minutes  
**Practice app** — `workspace-manager`  
**Prerequisite** — Implement the exercises from Days 1–5 before running this walkthrough.

## 1. Verify the routes

From `workspace-manager/`, run the following and compare the output with Day 2’s resource route table.

```powershell
php artisan route:list --name=workspace.projects -v
php artisan serve
```

Confirm there are seven project routes and that the update route accepts PUT and PATCH. Use a private browser window for a fresh practice session, then open `/workspace/projects` on the address shown by Artisan.

## 2. Walk through one project

Use the same browser session so the practice data is available from one request to the next. Open the Network panel if you want to inspect the redirect statuses and response headers.

| Step | Action | Expected result |
| --- | --- | --- |
| 1 | Open the project list. | The starter project, **Website Refresh**, appears in a card with a **View Project** link. |
| 2 | Use **New Project** to create **Quarterly Report**. Record the detail URL. | The form redirects to the new project’s detail page. The shared layout shows the success message. |
| 3 | Edit the project. Leave the name blank and add a draft description. Temporarily remove the name input’s `required` attribute in DevTools to submit it. | The form shows the name error and keeps the draft description. The saved project still has its original name and description. |
| 4 | Correct the name to **Quarterly Report Revised** and save. | The app returns to the same detail URL with the revised name and an update message. Refresh the page and confirm the message disappears. |
| 5 | Request the current detail URL with `Accept: application/json` using the DevTools exercise from Day 5. | The JSON includes the project ID and revised name under `data`, plus the macro’s `message`. |
| 6 | Delete **Quarterly Report Revised** from its detail page. | The form redirects to the list. **Website Refresh** remains available. |
| 7 | Reopen the deleted project’s URL. | Laravel responds with `404` because the binding can no longer find that project. |

## 3. Explain the update without notes

Trace one successful edit. Include the Blade form’s CSRF token and method override, the named resource route, the session-backed project binding, Form Request validation, the update to the session collection, and the redirect back to the detail page.

Then trace the invalid edit. Identify where validation stops the request and explain how the next Blade render gets its error messages and old input. Finally, explain why the JSON request uses the same project lookup as the Blade detail page.

## 4. Record the milestone

- [ ] Verified the seven resource routes and their names.
- [ ] Created, viewed, updated, and deleted a practice project in one browser session.
- [ ] Verified that invalid input preserves the draft and leaves the saved project intact.
- [ ] Compared the Blade and JSON responses for the same project.
- [ ] Explained why the deleted project returns `404`.
- [ ] Recorded any failed checks and the first place to investigate each one.

Use Day 7 to revisit unfinished checks. Week 3 starts by modeling the same projects as database records, then adds workspaces, tasks, and comments.

**Next** — Week 3, Database, Migrations, Eloquent, and Relationships.
