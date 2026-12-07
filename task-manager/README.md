# Task Manager

A Laravel 13 learning project for managing personal tasks. The web app covers Lessons 3–18 of this repository. The REST API starts in Lesson 19.

## Features

- Register, sign in, and manage your own tasks.
- Set a task's status, priority, and optional due date.
- Assign shared tags, search by title, and filter by status or tag. The task list shows 10 results per page.
- Restrict admin dashboard and reports access with a gate. Task policies allow only the owner to view, edit, or delete a task.
- Queue a database notification when a task moves to Completed.

## Local setup

Requires PHP 8.3 or later with `pdo_sqlite` enabled and Composer. The task pages use Blade and a stylesheet in `public/css`.

Run these PowerShell commands from the repository root for a fresh local setup:

```powershell
cd task-manager
composer install
Copy-Item .env.example .env
php artisan key:generate
if (-not (Test-Path database/database.sqlite)) {
    New-Item -ItemType File database/database.sqlite | Out-Null
}
php artisan migrate
php artisan db:seed --class=TagSeeder
php artisan serve
```

For an existing setup, keep your current `.env` and application key. Run the migrations and tag seeder to bring the database up to date.

Open `/register` on the address printed by Artisan, create an account, then go to `/tasks`. The tag seeder adds **Office** and **Urgent**. New accounts start as members.

## Process completion notifications

The example environment uses `QUEUE_CONNECTION=database`. Mark a task as **Completed**, then process the queued jobs from the app directory:

```powershell
php artisan queue:work database --stop-when-empty
```

The worker writes a record to the `notifications` table for the task owner. Editing a task that stays Completed does not queue another completion notification.

## Tests

```powershell
php artisan config:clear
php artisan test
```

The suite uses in-memory SQLite and covers task CRUD, validation, ownership, admin access, tag changes, filtering, pagination, and the completion event and listener.

## Lessons

- [Lessons 3–18](../lessons)
- [Lesson 18 — Integration and Review](../lessons/18-integration-and-review.md)
- [Lesson 19 — REST API Routes and JSON Responses](../lessons/api/19-rest-api-routes-and-json-responses.md)
