# Laravel Core Mastery

Build a workspace management app over six weeks while learning how Laravel handles requests, resolves dependencies, and connects application features. The practice app will live in `workspace-manager/`. The existing `task-manager` app provides examples of Blade, CRUD, authorization, testing, and queued notifications.

## Study rhythm

Each week has five build days and one review day. Allow 60–90 minutes per session, with Day 7 available for catch-up. Start with the weekly milestone, work through the daily lessons in order, and finish by demonstrating the milestone from memory.

## Roadmap

| Week | Focus | Milestone |
| --- | --- | --- |
| [1](week-01-foundations/README.md) | PHP OOP, Composer, and Laravel architecture | Trace a Hello Workspace request from the entry point to the response |
| [2](week-02-http-and-blade/README.md) | Routing, controllers, Form Requests, responses, and Blade | Build project CRUD with validation and reusable Blade components |
| [3](week-03-database-and-eloquent/README.md) | Migrations, Eloquent, and relationships | Model workspaces, projects, tasks, and comments, then measure an eager-loading improvement |
| [4](week-04-auth-and-authorization/README.md) | Authentication, sessions, middleware, and authorization | Verify workspace access as a guest, a member, and a signed-in non-member |
| [5](week-05-apis-and-container/README.md) | Versioned APIs, Sanctum, service container, and providers | Serve authorized project and task resources and inject a task notification service |
| [6](week-06-production-readiness/README.md) | Events, queues, cache, testing, security, and deployment | Deliver an assignment notification through a queue worker and verify cached stats and access rules |

Start with [Week 1, Day 1 — PHP OOP for Laravel](week-01-foundations/day-01-php-oop.md).

Finish with the [Production Readiness Capstone](week-06-production-readiness/day-06-production-readiness-capstone.md).
