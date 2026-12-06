# Lesson 22 - API Search, Filters, and Pagination

**Practice project** — The Task Management System from Lessons 19–21  
**Time** — 60–90 minutes

Extend `GET /api/tasks` using the same filtering approach as Lesson 16. A client can combine filters, then follow the next-page URL without rebuilding the query.

| Parameter | Example | Behavior |
| --- | --- | --- |
| `q` | `report` | Searches for a partial match in the task title |
| `status` | `Pending` | Filters by one of Pending, In Progress, or Completed |
| `tag` | `2` | Filters by an attached tag ID |
| `page` | `2` | Selects a page of up to 10 tasks |

## 1. Validate the query parameters

From the app directory, run `php artisan make:request Api/IndexTaskRequest`. In the generated `app/Http/Requests/Api/IndexTaskRequest.php`, add `use Illuminate\Validation\Rule;` alongside the imports and use these methods.

```php
public function authorize(): bool
{
    return true;
}

public function rules(): array
{
    return [
        'q' => ['nullable', 'string', 'max:100'],
        'status' => ['nullable', Rule::in(['Pending', 'In Progress', 'Completed'])],
        'tag' => ['nullable', 'integer', 'min:1'],
        'page' => ['sometimes', 'required', 'integer', 'min:1'],
    ];
}
```

The existing `auth:sanctum` middleware authenticates the caller. A valid tag ID with no matching links returns an empty result. A malformed tag such as `tag=abc` returns `422` for a request accepting JSON.

## 2. Filter the authenticated user's tasks

In `app/Http/Controllers/Api/TaskController.php`, replace the `Illuminate\Http\Request` import used by the old index method with `use App\Http\Requests\Api\IndexTaskRequest;`. Replace only the `index()` method.

```php
public function index(IndexTaskRequest $request): AnonymousResourceCollection
{
    $filters = $request->validated();
    $search = trim($filters['q'] ?? '');
    $status = $filters['status'] ?? null;
    $tagId = $filters['tag'] ?? null;

    $query = $request->user()->tasks();

    if ($search !== '') {
        $query->where('title', 'like', '%' . $search . '%');
    }

    if ($status !== null) {
        $query->where('status', $status);
    }

    if ($tagId !== null) {
        $query->whereHas('tags', function ($tags) use ($tagId): void {
            $tags->whereKey($tagId);
        });
    }

    $tasks = $query->latest()
        ->orderByDesc('id')
        ->paginate(10)
        ->appends($request->safe()->only(['q', 'status', 'tag']));

    return TaskResource::collection($tasks);
}
```

Every filter narrows the current user's task query. The tag filter checks for a matching relationship without adding tag data to the response. As in Lesson 16, SQL `LIKE` treats `%` and `_` in the search text as wildcards. Sorting by ID after the creation timestamp breaks ties between tasks created at the same time.

## 3. Read the paginated response

Laravel wraps the current page in `data` and adds pagination information under `links` and `meta`. The existing `TaskResource` still controls each task's fields.

| Response field | What to check |
| --- | --- |
| `data` | Up to 10 matching tasks for the current page |
| `links.next` | URL for the next page, including the active filters, or `null` on the last page |
| `meta.current_page` | The page number returned |
| `meta.total` | The number of tasks matching the filters across all pages |

## 4. Try it in Postman

Use a fresh practice bearer token from Lesson 20 and send `Accept: application/json`. In the web app, add the same tag to 11 Pending tasks whose titles contain **report** for the first user. Add a matching task with the same tag for a second user. Replace `2` below with the actual tag ID.

| Request | Expected result |
| --- | --- |
| `GET /api/tasks?q=report&status=Pending&tag=2` | `200`, 10 results on page 1, and `meta.total` of 11 |
| Follow the returned `links.next` with the same bearer token | `200`, one result on page 2, the same total, and no next link |
| `GET /api/tasks?q=title-that-does-not-exist` | `200`, empty `data`, and `meta.total` of 0 |
| `GET /api/tasks?tag=abc&page=0` | `422`, with errors for `tag` and `page` |
| Send the first request without credentials or session cookies | `401` |

## Recall

- Which query line keeps the second user's matching task out of the response?
- Why do `data` and `meta.total` report different counts on page 1?
- Which method carries the validated filters into the next-page URL?

[Laravel pagination](https://laravel.com/docs/13.x/pagination) · [Paginated API resources](https://laravel.com/docs/13.x/eloquent-resources#pagination)
