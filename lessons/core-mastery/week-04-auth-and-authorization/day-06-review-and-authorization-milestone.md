# Day 6 — Week 4 Review and Authorization Milestone

**Time** — 60–90 minutes  
**Practice app** — `workspace-manager`  
**Prerequisite** — Complete the registration, login, workspace routing, and permission exercises from Days 1–4. Use the Day 5 reference comparison for review.

## 1. Prepare the practice accounts

Create two workspaces, **Operations** and **Reporting**, in the practice database. Give Account A the `admin` role in Operations and the `member` role in Reporting. Give Account B the `member` role in Operations only. Add one disposable project to each workspace and record the workspace and project IDs.

Use separate browser sessions for both accounts and the guest. Keep each case in the same session from login through verification.

## 2. Verify authentication and authorization

| Session | Try this | Expected result |
| --- | --- | --- |
| Guest | Open the Operations project URL. | Redirects to login. |
| Account B | Sign in after the guest redirect. | Returns to the original Operations project. |
| Account B | Edit the Operations project. | The new value persists when the page reloads. |
| Account B | Open Reporting’s project URL using its actual workspace and project IDs. | `403` from the membership check. |
| Account B | Put the Reporting project ID under the Operations workspace URL. | `404` because the project is outside the scoped route. |
| Account B | Open Operations settings or send an Operations project DELETE request directly. | `403` from the gate or policy. The project still exists. |
| Account A | Open Operations settings and delete the disposable Operations project. | The settings page opens and the delete succeeds. |
| Account A | Try the same actions in Reporting, where this account is a member. | `403`. The Reporting project remains available. |
| Account A | Log out, then reopen the Reporting project URL. | Redirects to login. |

Run the denied DELETE before the admin deletes the Operations fixture. For direct browser-session requests, use a valid CSRF token so the request reaches the authorization check. A CSRF rejection does not exercise the project policy.

## 3. Explain which layer made the decision

Trace the denied Reporting delete for Account A. The session identifies the account. Scoped binding resolves the project under Reporting. Membership middleware allows Account A into Reporting. The project policy checks the role on that workspace’s membership and denies deletion. Then explain how the result changes if the URL pairs Reporting’s project ID with Operations.

Compare that request with a successful project edit. Identify where the Form Request checks authorization, validates the input, and hands the controller data to save.

## 4. Record the milestone

- [ ] Verified registration and sign-in with a practice account.
- [ ] Verified the intended redirect and confirmed logout ends access.
- [ ] Distinguished guest redirects, membership denials, and mismatched project URLs.
- [ ] Confirmed admin permissions depend on the workspace role.
- [ ] Verified a denied delete leaves the project saved.
- [ ] Recorded a short comparison of manual auth and Fortify, with any open checks for Day 7.

**Next** — Week 5, APIs, the Service Container, Dependency Injection, and Service Providers.
