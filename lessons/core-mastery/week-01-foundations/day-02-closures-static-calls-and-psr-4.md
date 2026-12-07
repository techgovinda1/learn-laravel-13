# Day 2 — Closures, Static Calls, and Composer PSR-4

**Time** — 60–90 minutes  
**Practice** — Build task links with closures, then load a namespaced class with Composer in a scratch folder.

## 1. Learning objectives

- Predict what an anonymous function captures with `use` and what an arrow function captures automatically.
- Choose between calling a static method and calling a method on a configured object.
- Map a namespace to a directory and diagnose a class that Composer cannot find.

## 2. Capture values in a closure

Save this as `closures.php` in a scratch folder and run `php closures.php`.

```php
<?php

$prefix = '/tasks';

$detailUrl = function (int $id) use ($prefix): string {
    return $prefix . '/' . $id;
};

$editUrl = fn (int $id): string => $prefix . '/' . $id . '/edit';

$prefix = '/projects';

echo $detailUrl(7), PHP_EOL;
echo $editUrl(7), PHP_EOL;
```

Both functions capture the original value of `$prefix`. The first lists it explicitly with `use`. The arrow function captures variables it references from the surrounding scope.

```text
/tasks/7
/tasks/7/edit
```

Change the first closure to `use (&$prefix)` and rerun it. Its output changes to `/projects/7` because it reads the variable by reference. The arrow function still prints `/tasks/7/edit`. Laravel route handlers and query callbacks use these same closure rules.

## 3. Load a class with Composer

In an empty scratch folder, create `composer.json` with this content. The prefix `Workshop\\` maps to `src/`.

```json
{
    "autoload": {
        "psr-4": {
            "Workshop\\": "src/"
        }
    }
}
```

Create `src/Support/TaskUrl.php`.

```php
<?php

namespace Workshop\Support;

final class TaskUrl
{
    public function __construct(private readonly string $prefix) {}

    public static function validId(int $id): bool
    {
        return $id > 0;
    }

    public function detail(int $id): string
    {
        return $this->prefix . '/' . $id;
    }
}
```

Create `autoload-demo.php` beside `composer.json`.

```php
<?php

use Workshop\Support\TaskUrl;

require __DIR__ . '/vendor/autoload.php';

echo TaskUrl::validId(7) ? 'Valid task ID' : 'Invalid task ID', PHP_EOL;
echo (new TaskUrl('/tasks'))->detail(7), PHP_EOL;
echo (new TaskUrl('/workspace/tasks'))->detail(7), PHP_EOL;
```

Run these commands from the scratch folder.

```powershell
composer dump-autoload
php autoload-demo.php
```

```text
Valid task ID
/tasks/7
/workspace/tasks/7
```

`validId()` can run without an object. `detail()` reads the prefix stored on a particular instance. Laravel facades such as `Route::get()` use static-looking syntax to forward calls to an object resolved from the container. We'll trace that mechanism in Week 5.

Composer matches `Workshop\Support\TaskUrl` by removing the `Workshop\` prefix, converting `Support\TaskUrl` into a file path, and looking for `src/Support/TaskUrl.php`. In a Laravel app, check the analogous `App\\` to `app/` mapping in `composer.json`.

## 4. Diagnose a missing class

Rename the file to `TaskLink.php` while leaving the class name and import as `TaskUrl`. Run the demo and identify why Composer still looks for `TaskUrl.php`. Restore the filename and rerun the demo. Match directory and filename capitalization as well, since a project developed on Windows may later run on a case-sensitive filesystem.

Use `composer dump-autoload` after changing the namespace mapping. With standard PSR-4 autoloading, a new class under an existing mapping is discovered by its path.

## 5. Recall

1. Why does changing `$prefix` after defining the arrow function leave its output unchanged?
2. Which method uses object state, and where is that state set?
3. Which file should Composer look for when it sees `Workshop\Support\TaskUrl`?
4. What would you inspect before adding a manual include for a missing Laravel controller?

[PHP anonymous functions](https://www.php.net/manual/en/functions.anonymous.php) · [Composer PSR-4](https://getcomposer.org/doc/04-schema.md#psr-4) · [Laravel facades](https://laravel.com/docs/13.x/facades)

**Next** — Day 3, Laravel’s Request Lifecycle.
