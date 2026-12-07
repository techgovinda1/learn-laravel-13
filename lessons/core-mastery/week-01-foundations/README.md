# Week 1 — PHP Foundations and Laravel Architecture

By the end of the week, you should be able to trace a Laravel request, explain how Composer finds a class, and identify where middleware, configuration, and controllers participate.

| Day | Topic | Practice outcome |
| --- | --- | --- |
| [1](day-01-php-oop.md) | Interfaces, abstract classes, and traits | Swap notification implementations without modifying the service that uses them |
| [2](day-02-closures-static-calls-and-psr-4.md) | Closures, static calls, and Composer PSR-4 | Predict closure output and load a namespaced class through Composer |
| [3](day-03-laravel-request-lifecycle.md) | Laravel's request lifecycle | Trace a request through `public/index.php`, application bootstrap, the HTTP kernel, middleware, routing, and the response |
| [4](day-04-project-folders-config-and-artisan.md) | Project folders, config, and Artisan | Scaffold `workspace-manager`, inspect its folders, and use Artisan to locate its routes |
| [5](day-05-closure-routes-and-invokable-controllers.md) | Closure routes and invokable controllers | Return the same Hello Workspace response using both route styles |
| [6](day-06-review-and-milestone.md) | Review and milestone | Demonstrate the route and explain its lifecycle without reading your notes |

## Milestone checklist

- [ ] Run the workspace app locally and verify the Hello Workspace route.
- [ ] Find the route using `php artisan route:list`.
- [ ] Explain where the application boots and where global and route middleware fit.
- [ ] Explain how Composer resolves the controller's namespace to its file.
- [ ] Identify where a local environment setting becomes an application configuration value.

## Checkpoint

1. Where would you look if a request reaches Laravel but matches no route?
2. How would you find a namespace mismatch before adding a manual `require`?
3. In a WordPress theme you might start by finding a template or hook. Which files would you inspect first to trace the equivalent Laravel request?

Keep environment-specific values in `.env` and read them through Laravel's configuration in application code. Use `bootstrap/app.php` when tracing how middleware is configured in a fresh Laravel 13 app.

## Reading

- [Laravel request lifecycle](https://laravel.com/docs/13.x/lifecycle)
- [Laravel directory structure](https://laravel.com/docs/13.x/structure)
- [Artisan console](https://laravel.com/docs/13.x/artisan)
