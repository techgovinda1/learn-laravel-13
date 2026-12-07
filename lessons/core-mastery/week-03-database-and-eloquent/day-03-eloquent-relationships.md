# Day 3 — Eloquent Relationships

**Time** — 60–90 minutes  
**Practice app** — `workspace-manager`  
**Outcome** — Create a workspace membership, project, task, and comment, then navigate the relationships in both directions.

## 1. Map the relationships to the schema

Use the foreign keys from Day 1 to decide which model owns each link. A model with a foreign key typically defines the `belongsTo` side. The parent uses `hasMany` to retrieve its children.

| Model method | Eloquent relationship | Link |
| --- | --- | --- |
| `Workspace::members()` | `belongsToMany(User::class)->withPivot('role')` | `workspace_user` |
| `User::workspaces()` | `belongsToMany(Workspace::class)->withPivot('role')` | `workspace_user` |
| `Workspace::projects()` / `Project::workspace()` | `hasMany` / `belongsTo` | `projects.workspace_id` |
| `Project::tasks()` / `Task::project()` | `hasMany` / `belongsTo` | `tasks.project_id` |
| `Task::comments()` / `Comment::task()` | `hasMany` / `belongsTo` | `comments.task_id` |
| `Task::assignee()` / `User::assignedTasks()` | `belongsTo` / `hasMany` with explicit `assignee_id` | `tasks.assignee_id` |
| `Comment::author()` / `User::comments()` | `belongsTo` / `hasMany` with explicit `user_id` | `comments.user_id` |

When implementing, generate `Comment` with `php artisan make:model Comment`. Import the relationship return types in each model from `Illuminate\Database\Eloquent\Relations`. The pivot migration has no timestamps, so leave `withTimestamps()` off both membership relationships.

## 2. Define the relationships

Start with these two methods in `Workspace`:

```php
public function members(): BelongsToMany
{
    return $this->belongsToMany(User::class)->withPivot('role');
}

public function projects(): HasMany
{
    return $this->hasMany(Project::class);
}
```

In `Task`, use the explicit key for the assignee so the relation’s meaning is clear:

```php
public function assignee(): BelongsTo
{
    return $this->belongsTo(User::class, 'assignee_id');
}
```

Complete the remaining methods using the table. For the exercise below, allow `title`, `status`, and `due_date` on `Task`, and `body` on `Comment`, using `$fillable`. Keep the parent IDs out of these lists and set those links through relationships.

## 3. Follow a linked record

Use your local practice database. Open `php artisan tinker` and run the following once per practice run. The sample user factory creates a fresh account, so a duplicate membership is avoided.

```php
use App\Models\User;
use App\Models\Workspace;

$workspace = Workspace::where('name', 'Course Workspace')->sole();
$member = User::factory()->create();
$workspace->members()->attach($member->id, ['role' => 'member']);

$project = $workspace->projects()->create(['name' => 'Relationship Practice']);
$task = $project->tasks()->create(['title' => 'Review project access', 'status' => 'Pending']);
$task->assignee()->associate($member);
$task->save();

$comment = $task->comments()->make(['body' => 'Review scheduled for Friday.']);
$comment->author()->associate($member);
$comment->save();
```

`create()` on a parent relationship fills the foreign key and saves the record. `make()` builds the related model in memory so you can assign its author before saving. `associate()` sets the foreign key on the model. It takes `save()` to persist that change.

## 4. Retrieve the relations

| Expression | Expected result |
| --- | --- |
| `$member->workspaces()->firstOrFail()->pivot->role` | `member` |
| `$task->project->workspace->name` | `Course Workspace` |
| `$task->assignee->id === $member->id` | `true` |
| `$task->comments()->whereKey($comment->id)->sole()->author->id` | The sample member’s ID |

Use a relationship method such as `comments()` when you want to add query conditions or create a related record. Use the property `comments` when you want the related models. The property can trigger a lazy-load query if the relation has not been loaded.

## 5. Recall

1. Why does a task use `belongsTo` for its project?
2. Which table stores the membership role, and why does the relationship include `withPivot('role')`?
3. Why does assigning a task to a user still require a workspace membership check in Week 4?

[Laravel Eloquent relationships](https://laravel.com/docs/13.x/eloquent-relationships)

**Next** — Day 4, Query Builder and Advanced Relationships.
