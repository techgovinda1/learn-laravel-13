# Day 5 — Factories, Seed Data, and Eager Loading

**Time** — 60–90 minutes  
**Practice app** — `workspace-manager`  
**Outcome** — Load the same tasks twice and measure how eager loading fixes an N+1 query.

## 1. Prepare a repeatable dataset

When you implement the exercise, generate factories for `Workspace`, `Project`, and `Task`, plus a `WorkspaceDemoSeeder`. Add `HasFactory` to each model. Give workspaces and projects a name and tasks a title. Set the task factory’s status to `Pending`. For independent factory calls, default `workspace_id` in the project factory to `Workspace::factory()` and `project_id` in the task factory to `Project::factory()`.

Use the Day 3 relationships in the seeder. The nested factory calls assign the parent IDs for this dataset.

```php
Workspace::factory()->count(5)
    ->has(
        Project::factory()->count(5)
            ->has(Task::factory()->count(5), 'tasks'),
        'projects',
    )
    ->create();
```

On a fresh disposable SQLite database configured as in Day 1, run:

```powershell
php artisan migrate
php artisan db:seed --class=WorkspaceDemoSeeder
php artisan tinker
```

One run creates 5 workspaces, 25 projects, and 125 tasks. Another run appends a second dataset.

## 2. Measure the same work twice

Run this in Tinker. Select the workspace before enabling query logging so its lookup is outside both measurements.

```php
use App\Models\Task;
use App\Models\Workspace;
use Illuminate\Support\Facades\DB;

$workspace = Workspace::orderBy('id')->firstOrFail();

$measure = function (bool $eagerLoad) use ($workspace): array {
    DB::enableQueryLog();
    DB::flushQueryLog();

    try {
        $query = $workspace->tasks()->orderBy('tasks.id')->limit(10);

        if ($eagerLoad) {
            $query->with('project');
        }

        $tasks = $query->get();
        $projectNames = $tasks->map(fn (Task $task): string => $task->project->name)->all();

        return [$tasks->modelKeys(), $projectNames, count(DB::getQueryLog())];
    } finally {
        DB::disableQueryLog();
        DB::flushQueryLog();
    }
};

[$lazyIds, $lazyNames, $lazyCount] = $measure(false);
[$eagerIds, $eagerNames, $eagerCount] = $measure(true);

[$lazyCount, $eagerCount];
$lazyIds === $eagerIds && $lazyNames === $eagerNames;
```

With ten tasks and default lazy-loading behavior, expect **11 queries** with lazy loading and **2 queries** with eager loading. The task IDs and project names should match. The task query uses a join to filter by workspace. Accessing `$task->project` still loads the related model separately unless you eager load it. `with('project')` batches those lookups into one query.

## 3. Choose a loading method

| Method | When to use it |
| --- | --- |
| `with('project')` | You know before fetching tasks that you’ll display their project names. |
| `$tasks->load('project')` | You already have a task collection and decide to display project names afterward. |
| `withCount('tasks')` | The screen needs a task count per project without loading the task models. |

Try `$workspace->projects()->withCount('tasks')->get()` and confirm each project’s `tasks_count` is five. Record your actual query counts and the change that produced them for Day 6.

## 4. Recall

1. Which line triggers the extra queries when you run the lazy-loading version?
2. Why does the join in `hasManyThrough` still leave `project` available for lazy loading?
3. What would you use if a dashboard needed only a task count?

[Laravel Eloquent factories](https://laravel.com/docs/13.x/eloquent-factories) · [Laravel eager loading](https://laravel.com/docs/13.x/eloquent-relationships#eager-loading)

**Next** — Day 6, Week 3 Review and Eloquent Milestone.
