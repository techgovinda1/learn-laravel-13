# Day 1 — PHP OOP for Laravel

**Time** — 60–90 minutes  
**Practice** — Build a small task assignment notifier with plain PHP. The exercise prepares you for binding a notification service in Laravel later in the track.

## 1. Learning objectives

- Define what an interface guarantees to the code that uses it.
- Use an abstract class to share behavior across related implementations.
- Use a trait to reuse a method across classes.
- Inject an implementation through a constructor and swap it at the point where the service is created.

| PHP feature | Use in this exercise |
| --- | --- |
| Interface | Defines how the service asks for an assignment message |
| Abstract class | Provides a shared prefix for message implementations |
| Trait | Reuses workspace label formatting in a message and a heading |
| Constructor injection | Gives the assignment service its message implementation |

## 2. Run the example

Save this example as `oop-practice.php` in a scratch folder. Run `php oop-practice.php` from that folder.

```php
<?php

declare(strict_types=1);

interface AssignmentMessage
{
    public function build(string $workspace, string $task): string;
}

trait FormatsWorkspaceLabel
{
    protected function workspaceLabel(string $workspace): string
    {
        return '[' . trim($workspace) . ']';
    }
}

abstract class PrefixedAssignmentMessage implements AssignmentMessage
{
    use FormatsWorkspaceLabel;

    abstract protected function channel(): string;

    public function build(string $workspace, string $task): string
    {
        return $this->channel() . ': ' . $this->workspaceLabel($workspace) . ' ' . $task;
    }
}

final class ConsoleAssignmentMessage extends PrefixedAssignmentMessage
{
    protected function channel(): string
    {
        return 'Console';
    }
}

final class EmailAssignmentMessage extends PrefixedAssignmentMessage
{
    protected function channel(): string
    {
        return 'Email';
    }
}

final class WorkspaceHeading
{
    use FormatsWorkspaceLabel;

    public function build(string $workspace): string
    {
        return 'Workspace ' . $this->workspaceLabel($workspace);
    }
}

final class TaskAssignmentNotifier
{
    public function __construct(private readonly AssignmentMessage $message)
    {
    }

    public function notify(string $workspace, string $task): string
    {
        return $this->message->build($workspace, $task);
    }
}

echo (new WorkspaceHeading())->build('IT'), PHP_EOL;

$notifier = new TaskAssignmentNotifier(new ConsoleAssignmentMessage());
echo $notifier->notify('IT', 'Review access rules'), PHP_EOL;

$notifier = new TaskAssignmentNotifier(new EmailAssignmentMessage());
echo $notifier->notify('IT', 'Review access rules'), PHP_EOL;
```

Expected output

```text
Workspace [IT]
Console: [IT] Review access rules
Email: [IT] Review access rules
```

Both implementations format text locally. The email example makes no network request.

## 3. Change the implementation

Create a `CompactAssignmentMessage` that implements `AssignmentMessage` directly and returns only the task title. Inject it into `TaskAssignmentNotifier` and confirm the output is `Review access rules`. The notifier should require no edits.

Next, pass `' IT '` to both `WorkspaceHeading` and the console notifier. Verify both return the same trimmed workspace label, `[IT]`. Locate the single method responsible for that formatting.

In Laravel, a controller constructor can receive a dependency in the same way. When the constructor declares an interface, a container binding tells Laravel which implementation to supply. Here, you make that choice yourself with `new`. Week 5 moves that choice into a service provider.

## 4. Recall

1. Which class decides what the console message looks like?
2. Why can the compact implementation work without extending the abstract class?
3. What would you change to format workspace labels as `(IT)` everywhere?
4. If a WordPress callback constructs its mailer internally, how could constructor injection make it easier to test?

[PHP interfaces](https://www.php.net/manual/en/language.oop5.interfaces.php) · [PHP abstract classes](https://www.php.net/manual/en/language.oop5.abstract.php) · [PHP traits](https://www.php.net/manual/en/language.oop5.traits.php)

**Next** — Day 2, Closures, Static Calls, and Composer PSR-4.
