# Week 4 — Authentication, Middleware, Authorization, and Sessions

Add sign-in and workspace access rules to `workspace-manager`. By the end of the week, a workspace member can reach the projects they are permitted to use, and a signed-in account outside that workspace cannot.

| Day | Topic | Practice outcome |
| --- | --- | --- |
| [1](day-01-guards-providers-and-registration.md) | Guards, providers, and manual registration | Create a user with validated input and a hashed password |
| [2](day-02-login-logout-sessions-and-csrf.md) | Login, logout, sessions, and CSRF | Sign in, renew the session ID, sign out, and verify guest redirects |
| [3](day-03-workspace-membership-middleware.md) | Workspace membership middleware | Scope project routes to a workspace and check membership |
| [4](day-04-gates-and-policies.md) | Gates and policies | Enforce role-based workspace abilities and project permissions |
| [5](day-05-manual-authentication-and-fortify.md) | Review a starter kit or Fortify reference | Compare the manual flow with a maintained authentication implementation |
| [6](day-06-review-and-authorization-milestone.md) | Review and milestone | Test access as a guest, a workspace member, and a signed-in non-member |

## Milestone checklist

- [ ] Register and sign in with a practice account, then sign out and verify the protected route redirects.
- [ ] Give two practice accounts membership in different workspaces and verify the expected access in both directions.
- [ ] Confirm a user cannot open a project through another workspace's URL.
- [ ] Explain what the guard, provider, session, middleware, and policy each do.

## Reading

- [Laravel authentication](https://laravel.com/docs/13.x/authentication)
- [Laravel sessions](https://laravel.com/docs/13.x/session)
- [Laravel middleware](https://laravel.com/docs/13.x/middleware)
- [Laravel authorization](https://laravel.com/docs/13.x/authorization)
