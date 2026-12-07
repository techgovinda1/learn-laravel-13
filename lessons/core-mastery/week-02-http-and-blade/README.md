# Week 2 — Routing, Controllers, Requests, and Blade

Build the project screens for `workspace-manager`. This week follows the path from a route through a controller and validation to a Blade or JSON response.

**Milestone** — Create, list, view, edit, and delete practice projects with resource routes, Form Requests, and a shared Blade layout. Use session-backed practice data so the exercise works across requests. Week 3 moves projects into the database.

| Day | Topic | Practice outcome |
| --- | --- | --- |
| [1](day-01-named-routes-and-route-groups.md) | Named routes and route groups | Organize workspace URLs and generate links and redirects from route names |
| [2](day-02-resource-controllers-and-route-model-binding.md) | Resource controllers and route model binding | Register the seven project actions and explore how a route parameter becomes a record |
| [3](day-03-form-requests-and-validation-errors.md) | Form Requests and validation errors | Validate create and update, show field errors, and restore old form input |
| [4](day-04-blade-layouts-components-and-named-slots.md) | Blade layouts, components, and named slots | Build shared navigation and a reusable project card with an actions slot |
| [5](day-05-json-redirects-and-response-macros.md) | JSON, redirects, and response macros | Return predictable JSON and redirect after a successful form submission |
| [6](day-06-review-and-project-crud-milestone.md) | Review and milestone | Walk through project CRUD, including an invalid submission and a missing project |

## Milestone checklist

- [ ] Inspect the project route names and HTTP methods with Artisan.
- [ ] Create and edit a project through Blade forms and verify validation messages.
- [ ] Reuse the layout and project card across pages.
- [ ] Explain which code reads input, which handles the requested operation, and which renders the response.

## Reading

- [Laravel routing](https://laravel.com/docs/13.x/routing)
- [Laravel controllers](https://laravel.com/docs/13.x/controllers)
- [Laravel validation](https://laravel.com/docs/13.x/validation)
- [Laravel Blade templates](https://laravel.com/docs/13.x/blade)
- [Laravel responses](https://laravel.com/docs/13.x/responses)
