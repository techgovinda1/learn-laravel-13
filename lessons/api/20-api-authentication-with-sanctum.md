# Lesson 20 - API Authentication with Sanctum

**Practice project** — The Task Management System from Lesson 19  
**Time** — 60 minutes

Create a personal access token for a local practice account, use it to read tasks from Postman or curl, and revoke it when the exercise is complete.

## 1. Prepare the app

Run the commands from the Task Management System directory containing `artisan`. Lesson 19 installed Sanctum and added `auth:sanctum` to the task routes. Apply pending migrations to your local practice database so Sanctum can use the `personal_access_tokens` table.

```bash
php artisan migrate
php artisan route:list --path=api/tasks -v
```

In `app/Models/User.php`, add this import and use the trait inside the existing `User` class. Keep the traits already present.

```php
use Laravel\Sanctum\HasApiTokens;
```

```php
use HasApiTokens;
```

## 2. Issue a token in Tinker

Create a task in the browser as your local practice user and record its ID. For the ownership check, sign in as a second practice user, create another task, and record that ID too.

```bash
php artisan tinker
```

Replace the example email with the first practice user's email.

```php
$user = \App\Models\User::where('email', 'member@example.test')->firstOrFail();
$issuedToken = $user->createToken('lesson-20', ['*'], now()->addHour());
$issuedToken->accessToken->id;
$issuedToken->plainTextToken;
```

Record the token ID for revocation. Copy the full plaintext token, including the portion before the pipe character. Sanctum stores a hash of the secret. The plaintext is available when the token is issued, so keep it out of source files and shared screenshots. The token expires after one hour.

## 3. Send authenticated requests

Start the app with `php artisan serve` if you aren't already serving it locally. In Postman, choose **Bearer Token** under **Authorization**, paste the token, and add the `Accept: application/json` header. Use the URLs below with your local base URL and task IDs.

In PowerShell, use `curl.exe`. Replace the placeholder with the practice token and replace `42` with your own task ID.

```powershell
curl.exe -i "http://127.0.0.1:8000/api/tasks" -H "Accept: application/json" -H "Authorization: Bearer YOUR_TOKEN"
curl.exe -i "http://127.0.0.1:8000/api/tasks/42" -H "Accept: application/json" -H "Authorization: Bearer YOUR_TOKEN"
```

| Request | Expected result |
| --- | --- |
| Task list with a valid token | `200`, with only that user's tasks in `data` |
| Own task detail with a valid token | `200`, with one task object in `data` |
| Other user's existing task with a valid token | `403`, because the task policy denies access |
| Missing task ID with a valid token | `404`, because model binding cannot find the task |
| Task list with no token or an invalid token | `401`, because Sanctum cannot authenticate the request |

For the last check in Postman, select **No Auth** and clear any session cookies for the local app so the request tests the token flow alone.

## 4. Revoke the practice token

In the same Tinker session, delete the exact token issued for this exercise.

```php
$user->tokens()->whereKey($issuedToken->accessToken->id)->delete();
```

If you closed Tinker, look up the same user again and pass the token ID you recorded to `whereKey()`. Expect one deleted row. Retry the task list using the revoked token and confirm that it now returns `401`.

## Recall

- What connects a bearer token to the user returned by `$request->user()`?
- Which check produces `401`, and which check produces `403`?
- Why can the same request return `200` before revocation and `401` afterward?

[Laravel Sanctum documentation](https://laravel.com/docs/13.x/sanctum)
