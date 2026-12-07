# Week 5 — APIs, the Service Container, and Dependency Injection

Expose the workspace app’s project and task data through a versioned API. Then follow how Laravel resolves controller dependencies and register a task notification service for Week 6.

| Day | Topic | Practice outcome |
| --- | --- | --- |
| [1](day-01-versioned-project-and-task-api-routes.md) | Versioned API routes | Register four read routes with scoped bindings and token authentication middleware |
| [2](day-02-api-resources-and-sanctum.md) | API Resources and Sanctum | Issue a practice token, return explicit JSON fields, and verify workspace access |
| [3](day-03-service-container-and-bindings.md) | Service container and bindings | Compare automatic resolution, transient bindings, singletons, and contextual bindings |
| [4](day-04-dependency-injection.md) | Dependency injection | Inject a service into a controller and replace it with a fake in a focused test |
| [5](day-05-service-providers-and-task-notifier.md) | Service providers and `TaskNotifier` | Register a task notification service and demonstrate where Laravel resolves it |
| [6](day-06-review-and-api-milestone.md) | Review and milestone | Demonstrate an authorized API response and trace a dependency from registration to use |

## Milestone checklist

- [ ] Verify a workspace member can read projects and tasks with a bearer token.
- [ ] Verify a guest receives `401`, a non-member receives `403`, and a mismatched parent-child URL receives `404`.
- [ ] Explain how the Resource controls response fields.
- [ ] Explain how the provider binds the notification service and how constructor injection resolves it.

## Reading

- [Laravel routing](https://laravel.com/docs/13.x/routing)
- [Laravel Sanctum](https://laravel.com/docs/13.x/sanctum)
- [Laravel API Resources](https://laravel.com/docs/13.x/eloquent-resources)
- [Laravel service container](https://laravel.com/docs/13.x/container)
- [Laravel service providers](https://laravel.com/docs/13.x/providers)
