# Day 4 — Query Builder and Advanced Relationships

**Time** — 60–90 minutes  
**Practice app** — `workspace-manager`  
**Outcome** — Retrieve the same workspace tasks through Eloquent and Query Builder, then sketch when a polymorphic relationship would fit.

## 1. Reach tasks through projects

When you implement this exercise, import `Illuminate\Database\Eloquent\Relations\HasManyThrough` in `Workspace.php` and add:

```php
public function tasks(): HasManyThrough
{
    return $this->hasManyThrough(Task::class, Project::class);
}
```

Eloquent connects the workspace to projects using `projects.workspace_id`, then projects to tasks using `tasks.project_id`. Those conventional key names let you omit the optional key arguments. Use `$workspace->tasks()` when you need a query for tasks across all of that workspace’s projects.

## 2. Compare equivalent queries

After completing Day 3, use Tinker with the same practice database. Compare a relationship query with a Query Builder join.

```php
use App\Models\Workspace;
use Illuminate\Support\Facades\DB;

$workspace = Workspace::where('name', 'Course Workspace')->sole();

$eloquentTasks = $workspace->tasks()
    ->where('tasks.status', 'Pending')
    ->orderBy('tasks.id')
    ->get(['tasks.*']);

$queryRows = DB::table('tasks')
    ->join('projects', 'projects.id', '=', 'tasks.project_id')
    ->where('projects.workspace_id', $workspace->id)
    ->where('tasks.status', 'Pending')
    ->orderBy('tasks.id')
    ->get(['tasks.*']);

$eloquentTasks->pluck('id')->all() === $queryRows->pluck('id')->all();
```

Expect `true`. Also confirm the practice task is present so the comparison exercises actual rows. Eloquent returns `Task` models, including Day 2’s `is_overdue` accessor. Query Builder returns row objects, which are useful when you need a selected set of columns or aggregates for a report. Both examples bind the filter values separately from the SQL.

For an extra check, create a Pending task under a project in a second workspace. Rerun both queries and verify that its ID is absent.

## 3. Explore when a polymorphic relationship fits

The current schema links each comment to one task through `comments.task_id`. Suppose a future requirement lets users comment on projects as well as tasks. Sketch this alternative:

| Part | Possible design |
| --- | --- |
| Parent reference | `commentable_id` plus `commentable_type` distinguish a task from a project, even when they share the same numeric ID |
| `Comment::commentable()` | `morphTo()` |
| `Task::comments()` and `Project::comments()` | `morphMany(Comment::class, 'commentable')` |
| Stable type values | A morph map can store aliases such as `task` and `project` |

With two possible parent tables, a single ordinary foreign key cannot enforce that pair against both tables. If the requirement appears later, plan to migrate existing task comments and verify cleanup when either parent is deleted. Use the current task-only schema for this week’s milestone.

## 4. Recall

1. Which two foreign keys does `hasManyThrough` follow to retrieve workspace tasks?
2. Why does `is_overdue` exist on the Eloquent result but not on a Query Builder row?
3. Why does a polymorphic comment need a type in addition to the parent ID?

[Laravel Eloquent relationships](https://laravel.com/docs/13.x/eloquent-relationships) · [Laravel Query Builder](https://laravel.com/docs/13.x/queries)

**Next** — Day 5, Factories, Seed Data, and Eager Loading.
