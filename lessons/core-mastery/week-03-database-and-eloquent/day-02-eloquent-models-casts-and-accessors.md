# Day 2 — Eloquent Models, Casts, and Accessors

**Time** — 60–90 minutes  
**Practice app** — `workspace-manager`  
**Outcome** — Save projects to SQLite through Eloquent and use a date cast to calculate whether a task is overdue.

## 1. Prepare the models and a practice workspace

When you implement this exercise, point the local app at your practice SQLite file and apply the Day 1 migrations. Keep the file-backed session setup so the existing browser forms can use flash messages and old input.

```powershell
php artisan make:model Workspace
php artisan make:model Project
php artisan make:model Task
```

Add `name` to the workspace model’s `$fillable`. In Tinker, create a workspace named **Course Workspace** using `App\Models\Workspace::firstOrCreate(['name' => 'Course Workspace'])`. This gives new projects a parent until later lessons add workspace selection and membership.

In the `Project` model, allow the validated form fields:

```php
protected $fillable = ['name', 'description'];
```

Eloquent maps `Project` to `projects` and manages creation and update timestamps. Assign the workspace ID explicitly from the server-selected practice workspace.

## 2. Replace the session-backed project data

Remove the explicit `project` session binding from `AppServiceProvider`. Keep the existing resource routes and response macro. Update the controller to accept `Project $project` in methods that receive `{project}`, and keep the existing `SaveProjectRequest` on create and update writes.

| Action | Eloquent operation |
| --- | --- |
| `index` | Query projects in a consistent order and pass them to `projects.index`. |
| `store` | Find **Course Workspace** with `Workspace::where('name', 'Course Workspace')->sole()`. Create a `Project` from validated data, set its `workspace_id` to the workspace key, and call `save()`. |
| `show` and `edit` | Use the bound model. Keep the selected JSON fields in the detail action. |
| `update` | Call `$project->update($request->validated())`. |
| `destroy` | Call `$project->delete()` and redirect to the list. |

Update the Blade templates and JSON response to use model properties, such as `$project->name`. Generate URLs with `route('workspace.projects.show', $project)`. Keep the existing redirects, flash messages, form errors, and empty state. The Week 2 session records were throwaway practice data, so start with the new database collection.

## 3. Cast a date and compute a display value

In `Task.php`, import `Illuminate\Database\Eloquent\Casts\Attribute` and add these methods:

```php
protected function casts(): array
{
    return [
        'due_date' => 'date',
    ];
}

protected function isOverdue(): Attribute
{
    return Attribute::make(
        get: fn (): bool => $this->status !== 'Completed'
            && $this->due_date !== null
            && $this->due_date->lt(today()),
    );
}
```

The cast gives PHP a date object when a due date is present. The accessor computes `$task->is_overdue` when you read it. It needs no database column. A task due today is due through the end of today, so only an earlier date counts as overdue.

## 4. Verify the change

- Create a project through the form, verify its row with `php artisan db:table projects` and an Eloquent lookup in Tinker, then confirm it appears in a separate browser session. `db:table` shows the schema, while the Eloquent lookup confirms the saved values.
- Edit the project and verify its ID and workspace ID stay the same. Request its detail page with `Accept: application/json` and check the existing response fields.
- Delete a disposable project and revisit its detail URL. Implicit model binding should return `404`.
- In Tinker, make unsaved `Task` instances by assigning individual attributes. Check `is_overdue` for a pending task due yesterday, a pending task due today, a task with no due date, and a completed task due yesterday. Expect `true`, `false`, `false`, and `false`.

## 5. Recall

1. What does `$fillable` control, and why is `workspace_id` assigned separately?
2. Which method converts the saved due date into a PHP date object?
3. Why can you read `is_overdue` from a model even though the table has no such column?

[Eloquent models](https://laravel.com/docs/13.x/eloquent) · [Eloquent casts and accessors](https://laravel.com/docs/13.x/eloquent-mutators)

**Next** — Day 3, Eloquent Relationships.
