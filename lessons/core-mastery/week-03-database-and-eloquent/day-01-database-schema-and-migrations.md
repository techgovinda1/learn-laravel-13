# Day 1 — Database Schema and Migrations

**Time** — 60–90 minutes  
**Practice app** — `workspace-manager`  
**Outcome** — Define the workspace schema and rehearse applying, rolling back, and reapplying migrations on a disposable SQLite database.

## 1. Decide what each table owns

Reuse Laravel’s starter `users` migration. Each application table has an `id` and timestamps, except the membership pivot, which uses a composite primary key.

| Table | Columns to add | Relationship and delete behavior |
| --- | --- | --- |
| `workspaces` | `name` (string) | Parent of projects and memberships |
| `workspace_user` | `workspace_id`, `user_id`, `role` (string, default `member`) | References two parents with cascading deletes. A composite primary key prevents duplicate membership. |
| `projects` | `workspace_id`, `name` (string, 100), `description` (nullable text) | Each project belongs to a workspace. Deleting the workspace removes its projects. |
| `tasks` | `project_id`, `assignee_id` (nullable), `title` (string), `status` (string, default `Pending`), `due_date` (nullable date) | Deleting a project removes its tasks. Deleting the assigned user clears the task’s assignee. |
| `comments` | `task_id`, `user_id` (nullable), `body` (text) | Deleting a task removes its comments. Deleting a user clears the comment’s author while preserving the comment. |

An assignee foreign key confirms that the user exists. Checking that the user is a member of the same workspace is an application rule for Week 4.

## 2. Generate migrations in dependency order

When you implement this exercise, run these commands from `workspace-manager/`:

```powershell
php artisan make:migration create_workspaces_table
php artisan make:migration create_workspace_user_table
php artisan make:migration create_projects_table
php artisan make:migration create_tasks_table
php artisan make:migration create_comments_table
```

Confirm the generated timestamp prefixes sort in the order above before running the migrations. If any share a timestamp, adjust the pending filenames so referenced tables exist first.

Use the schema table to complete each `up()` method. For instance, the membership pivot illustrates how to enforce a unique pair:

```php
Schema::create('workspace_user', function (Blueprint $table): void {
    $table->foreignId('workspace_id')->constrained()->cascadeOnDelete();
    $table->foreignId('user_id')->constrained()->cascadeOnDelete();
    $table->string('role')->default('member');
    $table->primary(['workspace_id', 'user_id']);
});
```

The optional assignee uses an explicit reference to `users`, because the column name is `assignee_id`:

```php
$table->foreignId('assignee_id')->nullable()->constrained('users')->nullOnDelete();
```

Each `down()` method should drop the table created by its own `up()`. Rollback removes data from the dropped table, so rehearse it only on the disposable database below.

## 3. Verify the schema on disposable SQLite

Run from `workspace-manager/` in a fresh PowerShell session. Clear any cached configuration, then point this terminal at a new SQLite file in your temp directory.

```powershell
php artisan config:clear
$schemaPracticeDb = New-TemporaryFile
$env:DB_CONNECTION = 'sqlite'
$env:DB_DATABASE = $schemaPracticeDb.FullName
$env:DB_URL = ''
php artisan migrate
php artisan migrate:status
php artisan db:table workspace_user
php artisan db:table tasks
```

Check that all five migrations ran and inspect the pivot keys and assignee constraint. Confirm that the comments migration is the last migration listed before rolling back one step. Run `php artisan migrate:rollback --step=1`, confirm comments is pending and tasks is still migrated, then run `php artisan migrate` again. Close the terminal when finished so the temporary database settings do not carry into your next exercise.

## 4. Recall

1. Why does the workspace membership pivot use two columns as its primary key?
2. Why do tasks disappear when their project is deleted but survive when an assignee is deleted?
3. Which data rule still needs application-level checks even after the foreign keys exist?

[Laravel migrations and foreign keys](https://laravel.com/docs/13.x/migrations#foreign-key-constraints)

**Next** — Day 2, Eloquent Models, Casts, and Accessors.
