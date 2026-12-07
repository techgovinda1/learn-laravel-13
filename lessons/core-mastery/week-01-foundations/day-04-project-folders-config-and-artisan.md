# Day 4 — Project Folders, Configuration, and Artisan

**Time** — 60–90 minutes  
**Practice app** — `workspace-manager`

Create the Laravel app that will carry the rest of the course. Use Artisan to inspect the starter app and observe how environment settings reach Laravel configuration.

## 1. Set up the practice app

From the repository root, use the first command only if the `workspace-manager` folder does not exist. The `--no-scripts` flag leaves project initialization under your control so today's exercise can run before configuring a database.

```powershell
composer create-project laravel/laravel workspace-manager "^13.0" --no-scripts
cd workspace-manager
if (-not (Test-Path vendor/autoload.php)) { composer install }
if (-not (Test-Path .env)) { Copy-Item .env.example .env }
```

Set these values in the local `.env`. File-backed sessions and cache let the starter web routes run before database setup.

```dotenv
APP_NAME="Workspace Manager"
SESSION_DRIVER=file
CACHE_STORE=file
QUEUE_CONNECTION=sync
```

Run `php artisan key:generate` if `APP_KEY` is empty. Keep the existing key on subsequent runs. Then run `php artisan serve` and open the address shown by Artisan to see the welcome page.

## 2. Locate the pieces

| Path | Responsibility | What to find today |
| --- | --- | --- |
| `public/index.php` | HTTP entry point | The call that hands the request to Laravel |
| `bootstrap/app.php` | Application setup | The web routes filename |
| `routes/web.php` | Web route definitions | The welcome route |
| `app/Http/Controllers/` | HTTP request handlers | Where Day 5’s invokable controller will live |
| `app/Models/` | Eloquent models | The starter `User` model |
| `app/Providers/` and `bootstrap/providers.php` | App service providers and their registration | The default `AppServiceProvider` |
| `config/app.php` and `.env` | Application settings and local environment values | The config entry that reads `APP_NAME` |
| `resources/views/` and `storage/` | Blade source and runtime files | The welcome template and the logs directory |

## 3. Inspect the app with Artisan

Open another terminal in `workspace-manager` if the server is running.

```powershell
php artisan --version
php artisan list make
php artisan help make:controller
php artisan route:list --except-vendor -v
php artisan config:show app.name
```

Confirm the route list contains `GET|HEAD /` and that the config command prints `Workspace Manager`. In the controller help output, find the option for an invokable controller.

## 4. Observe config caching

Stop the local server while you run this exercise. Build the configuration cache and confirm the current name.

```powershell
php artisan config:cache
php artisan config:show app.name
```

Change `APP_NAME` in `.env` to `"Workspace Manager Lab"`. Run `php artisan config:show app.name` again. It still reports `Workspace Manager` because Laravel is reading the cached configuration.

```powershell
php artisan config:clear
php artisan config:show app.name
```

Confirm the name now includes `Lab`, then restore `APP_NAME="Workspace Manager"` in `.env`. In app code, read this setting with `config('app.name')`. The config file is where Laravel reads the environment value. Keep local secrets in `.env` and use `.env.example` to show teammates which settings they need.

## 5. Recall

1. Where does the welcome route connect to its Blade template?
2. What does `config('app.name')` read when the configuration cache exists?
3. When you see an Artisan command in a tutorial, how can you discover its options?

[Laravel directory structure](https://laravel.com/docs/13.x/structure) · [Laravel configuration](https://laravel.com/docs/13.x/configuration) · [Artisan console](https://laravel.com/docs/13.x/artisan)

**Next** — Day 5, Closure Routes and Invokable Controllers.
