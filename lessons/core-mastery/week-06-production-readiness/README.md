# Week 6 — Production Readiness

Connect task assignment to a queued notification, cache workspace stats, and finish with tests and a deployment rehearsal for `workspace-manager`.

| Day | Topic | Practice outcome |
| --- | --- | --- |
| [1](day-01-task-assignment-events-and-queues.md) | Task assignment events, queued listeners, and notifications | Assign a task to a workspace member and verify the worker delivers a database notification |
| [2](day-02-caching-and-invalidation.md) | Caching and invalidation | Cache dashboard stats per workspace and verify the cache refreshes after relevant writes |
| [3](day-03-feature-tests-unit-tests-and-fakes.md) | Feature tests, unit tests, and fakes | Cover authentication, authorization, API responses, and the assignment queue |
| [4](day-04-application-security-review.md) | Application security review | Verify workspace isolation, allowed fields, CSRF protection, output escaping, and rate limits |
| [5](day-05-deployment-fundamentals.md) | Deployment fundamentals | Write a deploy checklist and rehearse migrations, config caching, and worker commands locally |
| [6](day-06-production-readiness-capstone.md) | Capstone review | Demonstrate notification delivery, cache refresh, and a passing test suite |

## Milestone checklist

- [ ] Verify a valid assignment queues a job and the worker writes the notification for the intended member.
- [ ] Verify a repeated assignment and a rejected assignment create no extra job.
- [ ] Observe a cache hit, then verify the affected workspace’s stats refresh after a task change.
- [ ] Run the test suite on an isolated database.
- [ ] Record the security review and rehearse the deployment commands.

## Reading

- [Laravel events](https://laravel.com/docs/13.x/events)
- [Laravel queues](https://laravel.com/docs/13.x/queues)
- [Laravel notifications](https://laravel.com/docs/13.x/notifications)
- [Laravel cache](https://laravel.com/docs/13.x/cache)
- [Laravel HTTP tests](https://laravel.com/docs/13.x/http-tests)
- [Laravel deployment](https://laravel.com/docs/13.x/deployment)
