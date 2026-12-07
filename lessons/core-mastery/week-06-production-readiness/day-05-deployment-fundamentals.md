# Day 5 — Deployment Fundamentals

**Time** — 60–90 minutes  
**Practice app** — `workspace-manager`  
**Outcome** — Rehearse a deployment locally and write a checklist for publishing the app later.

## 1. Identify what the server runs

| Component | Responsibility |
| --- | --- |
| HTTPS web server and PHP runtime | Serve `public/` as the document root and pass Laravel requests to `public/index.php`. |
| Database | Store workspaces, users, tasks, API tokens, notifications, and database queue jobs. |
| Queue worker | Run the assignment listener outside the HTTP request. A process manager keeps it running. |
| Cache store | Store dashboard stats and carry the queue restart signal. The deploy command and workers need to use the same restart-signal cache. |

Use PHP and extensions compatible with the release’s Composer lockfile. Ensure the web and worker users can write to `storage/` and `bootstrap/cache/`.

## 2. Rehearse locally

Use the practice app and a disposable database. Complete the Week 6 implementation before running the exercise. Set the local queue to `database`, and use a cache configuration isolated from other apps.

```powershell
php artisan config:clear
php artisan migrate
php artisan migrate:status
php artisan config:cache
php artisan route:list --path=api/v1
php artisan event:list
```

Check that the migrations, API routes, and assignment listener appear. Create an assignment using a practice account, then run `php artisan queue:work database --stop-when-empty`. Verify that the worker processes the job and the intended assignee gets a notification. Run `php artisan config:clear` at the end so later local environment edits take effect.

## 3. Write the server deployment checklist

| When | What to record |
| --- | --- |
| Before deploying | Identify the tested Git revision, staging URL, required PHP extensions, database backup location, and a rollback plan that accounts for schema compatibility. |
| Prepare the release | Install locked PHP dependencies with `composer install --no-dev --prefer-dist --optimize-autoloader`. Build frontend assets if the app uses Vite. |
| Configure the environment | Keep credentials outside Git. Set `APP_ENV=production` for production, `APP_DEBUG=false`, the HTTPS URL, and the intended database, queue, and cache stores. Generate `APP_KEY` once during initial setup and preserve it on later releases. |
| Apply the release | Verify the target database and backup, run `php artisan migrate --force`, then build the caches with `php artisan optimize`. |
| Start or refresh workers | Configure Supervisor or another process manager to run `php artisan queue:work database` from the app directory. On later releases, run `php artisan queue:restart` and check that the process manager starts the replacement worker. |
| Smoke test | Check the health route, sign in, call a protected API route with a practice token, and verify one notification arrives after an assignment. Revoke the token afterward. |

A running worker keeps application code in memory. `queue:restart` signals it to finish the current job and exit gracefully. On a first deploy the process manager starts the worker. On later releases it restarts the process after Laravel tells it to exit.

## 4. Recall

1. Why does the web server point to `public/`?
2. What happens to the notification flow if requests succeed but the worker is stopped?
3. Why should a rollback plan account for both application code and the database schema?

[Laravel deployment](https://laravel.com/php/docs/13.x/deployment) · [Laravel queue workers](https://laravel.com/docs/13.x/queues#running-the-queue-worker)

**Next** — Day 6, Production Readiness Capstone.
