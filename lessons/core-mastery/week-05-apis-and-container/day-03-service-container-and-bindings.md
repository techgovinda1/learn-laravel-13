# Day 3 — Service Container and Bindings

**Time** — 60–90 minutes  
**Practice app** — `workspace-manager`  
**Outcome** — Resolve a concrete class automatically, bind an interface, and observe when Laravel creates or reuses an instance.

## 1. Start with constructor dependencies

Recall Week 1’s notifier exercise. You passed an implementation into the constructor yourself. The container makes that choice using the type declaration and any bindings you register.

When you do this exercise, open Tinker from `workspace-manager/` and enter the following declarations. Use a standalone container so the experiment does not affect the running application’s bindings.

```php
use Illuminate\Container\Container;

interface AssignmentChannel
{
    public function label(): string;
}

final class LogChannel implements AssignmentChannel
{
    public function label(): string
    {
        return 'log';
    }
}

final class PreviewChannel implements AssignmentChannel
{
    public function label(): string
    {
        return 'preview';
    }
}

final class AssignmentNotifier
{
    public function __construct(public readonly AssignmentChannel $channel) {}
}

final class AssignmentPreview
{
    public function __construct(public readonly AssignmentChannel $channel) {}
}

$container = new Container();
```

Try `$container->make(LogChannel::class)`. It succeeds because the class is concrete and has no unresolved constructor dependencies. Next, try `$container->make(AssignmentNotifier::class)` before registering any binding. Laravel can read the constructor but cannot choose which concrete class should satisfy `AssignmentChannel`.

## 2. Register a binding and compare object identity

```php
$container->bind(AssignmentChannel::class, LogChannel::class);

$first = $container->make(AssignmentChannel::class);
$second = $container->make(AssignmentChannel::class);
$first === $second; // false

$container->make(AssignmentNotifier::class)->channel->label(); // log
```

Repeat with a fresh container and register a singleton:

```php
$container = new Container();
$container->singleton(AssignmentChannel::class, LogChannel::class);

$first = $container->make(AssignmentChannel::class);
$second = $container->make(AssignmentChannel::class);
$first === $second; // true
```

`bind()` creates a fresh instance on each resolution in this exercise. `singleton()` reuses an instance within the container. A singleton can outlive a single request in a long-running process, so avoid storing request-specific user or workspace state in it.

## 3. Override the binding for one consumer

```php
$container->when(AssignmentPreview::class)
    ->needs(AssignmentChannel::class)
    ->give(PreviewChannel::class);

$container->make(AssignmentPreview::class)->channel->label(); // preview
$container->make(AssignmentNotifier::class)->channel->label(); // log
```

Contextual binding gives one consumer a different implementation without changing the default. Both consumers still depend on the same interface.

## 4. Record the experiment

| Check | Expected result |
| --- | --- |
| Resolve the concrete channel directly | Laravel builds it automatically |
| Resolve the notifier before binding its interface | Resolution fails |
| Resolve the channel twice after `bind()` | Two different instances |
| Resolve the channel twice after `singleton()` | The same instance |
| Resolve both consumers after adding the contextual binding | Preview uses `preview` and notifier uses `log` |

In the application, `app()->make()` resolves services from Laravel’s actual container. On Day 5, a service provider will register the practice app’s notification binding at startup.

## 5. Recall

1. Why can the container resolve `LogChannel` before any binding exists?
2. What does the object identity check prove that two identical labels cannot?
3. Why use a contextual binding for a preview instead of changing the default?

[Laravel service container](https://laravel.com/docs/13.x/container)

**Next** — Day 4, Dependency Injection.
