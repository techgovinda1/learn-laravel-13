# Lesson 24 - Deployment and Queue Workers

**Practice project** — The Task Management System from Lessons 19–23  
**Time** — 60–90 minutes with staging already available

Deploy the web app and API to a Linux staging server, then verify that completing a task through the API produces a database notification. This exercise assumes an HTTPS staging hostname, SSH access, PHP and Composer, a database, and permission to configure Supervisor. Use a dedicated staging database with practice data.

## 1. Prepare staging

- Run the Lesson 23 tests against the isolated test database before deploying the tested revision.
- Check out that revision on staging. The examples use `/var/www/task-manager` for the app directory.
- Point the web server's document root to `/var/www/task-manager/public` and configure it to send Laravel routes to `public/index.php`.
- Give the web process and queue worker access to the app and write access to `storage/` and `bootstrap/cache/`. Build Vite assets with `npm ci` and `npm run build` if the app uses Vite and has a committed npm lockfile. If you build elsewhere, deploy the generated assets with the release.

## 2. Configure the application and migrate

On the first deployment, create the staging `.env` from `.env.example` and fill in the staging database settings. Keep the file and its secrets outside Git. Set these values, using your own hostname.

```dotenv
APP_ENV=staging
APP_DEBUG=false
APP_URL=https://tasks-staging.example.com
QUEUE_CONNECTION=database
```

From the app directory, install dependencies and check the PHP requirements.

```bash
composer install --no-dev --prefer-dist --optimize-autoloader
composer check-platform-reqs --no-dev
php artisan config:clear
```

Run `php artisan key:generate` only if this is a new staging app with no `APP_KEY`. Keep the existing key on subsequent releases. Confirm the configured database is staging and back it up before applying migrations to an existing database. The migrations should include the task tables, jobs, failed jobs, notifications, and Sanctum's personal access tokens.

```bash
php artisan migrate --force
php artisan optimize
php artisan route:list --path=api/tasks
php artisan event:list
```

Look for the task routes and the `TaskCompleted` listener. Open the staging login page over HTTPS to check the web server and frontend assets.

## 3. Prove the worker can deliver a notification

On a fresh staging setup, create a Pending task as a practice user and issue that user a temporary staging token using Lesson 20. In Postman, PATCH the task over HTTPS with the bearer token, `Accept: application/json`, and the JSON body `{"status":"Completed"}`.

1. Confirm the API returns `200` and the task status is Completed.
2. Before starting a background worker, check that the database queue contains a job.
3. From the staging app directory, run `php artisan queue:work database --once` as the app's worker account. This processes one available job. On an empty practice queue, that should be your completion listener.
4. Confirm that the `notifications` table contains a record for the practice user with the task ID. If the job failed, inspect `php artisan queue:failed` and the application logs.

This walkthrough checks both parts of the flow. A successful HTTP response confirms the task saved. The notification record confirms the worker ran the queued listener.

## 4. Keep the worker running with Supervisor

Save a Supervisor program named `task-manager-worker` in the server's Supervisor configuration directory. Replace the example path and `taskapp` with the staging app path and a non-root worker account. Verify the PHP CLI path with `command -v php` before using it.

```ini
[program:task-manager-worker]
directory=/var/www/task-manager
command=/usr/bin/php /var/www/task-manager/artisan queue:work database --sleep=3 --tries=3 --timeout=60
user=taskapp
autostart=true
autorestart=true
stopasgroup=true
killasgroup=true
stopwaitsecs=90
redirect_stderr=true
stdout_logfile=/var/www/task-manager/storage/logs/queue-worker.log
```

Check that the database connection's `retry_after` in `config/queue.php` is greater than the worker's 60-second timeout. That ordering gives a timed-out worker time to exit before the job becomes available to another worker. Run these commands on the staging server after saving the program.

```bash
sudo supervisorctl reread
sudo supervisorctl update
sudo supervisorctl status task-manager-worker
```

Confirm the worker reports `RUNNING`. Complete a second practice task through the API and verify the notification arrives without running a one-off command. Revoke the staging token after the exercise.

## 5. Restart the worker on later deployments

Queue workers stay in memory, so deploy the new code, run any migrations, rebuild Laravel's caches, then run `php artisan queue:restart` from the deployed app. The worker finishes its current job and exits. Supervisor starts its replacement. The restart signal uses the app cache, so the deploy command and worker need access to the same cache store. Verify the worker reports `RUNNING` and repeat the completion check.

## Recall

- Why does the web server's document root end in `public/`?
- Which check tells you that the worker delivered the notification?
- Why does every deployment need to refresh the running worker process?

[Laravel deployment](https://laravel.com/docs/13.x/deployment) · [Running Laravel queue workers](https://laravel.com/docs/13.x/queues#running-the-queue-worker)
