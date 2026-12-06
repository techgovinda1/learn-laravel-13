# Lesson 16 — Search, Filters, and Pagination

**Practice project:** The Task Management System from Lessons 8–15.  
**Time:** 60–90 minutes.

## 1. Learning objectives

- Build a task query from optional URL parameters while preserving ownership.
- Filter by title, status, or a related tag.
- Paginate results and keep the active filters when navigating.
- Eager-load tags for the task list.

The task list will accept URLs such as `/tasks?q=report&status=Pending&tag=2`. Because the filters use a GET form, you can bookmark the URL and use the browser’s back button to return to it.

## 2. Update the task list controller

In `TaskController`, add the following imports if they are missing. Replace the existing `index()` method, keeping the task routes behind the authentication middleware.

```php
use App\Models\Tag;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
```

```php
public function index(Request $request)
{
    $statuses = ['Pending', 'In Progress', 'Completed'];

    $filters = $request->validate([
        'q' => ['nullable', 'string', 'max:100'],
        'status' => ['nullable', Rule::in($statuses)],
        'tag' => ['nullable', 'integer', 'min:1'],
    ]);

    $search = trim($filters['q'] ?? '');
    $status = $filters['status'] ?? null;
    $tagId = $filters['tag'] ?? null;

    $query = $request->user()->tasks()->with('tags');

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

    $tasks = $query->latest()->orderByDesc('id')->paginate(10)
        ->withQueryString();

    $tags = Tag::query()->orderBy('name')->get();

    return view('tasks.index', compact(
        'tasks', 'tags', 'statuses', 'search', 'status', 'tagId',
    ));
}
```

Each filter narrows the authenticated user’s task query. `whereHas()` keeps tasks linked to the selected tag. A positive tag ID with no matching links yields an empty result. `with('tags')` loads tags for the current page in advance, so rendering the tag names avoids a separate tag query per task. The ID sort gives a consistent order when tasks share the same creation time.

This exercise uses SQL `LIKE` for title search. The surrounding `%` characters enable partial matching. If the user types `%` or `_`, those characters also act as SQL wildcards.

## 3. Add a GET filter form in Blade

Place this above the existing task list in `resources/views/tasks/index.blade.php`:

```blade
<form method="GET" action="{{ route('tasks.index') }}">
    <label for="q">Search titles</label>
    <input id="q" name="q" value="{{ $search }}" maxlength="100">

    <label for="status">Status</label>
    <select id="status" name="status">
        <option value="">All statuses</option>
        @foreach ($statuses as $option)
            <option value="{{ $option }}" @selected($status === $option)>
                {{ $option }}
            </option>
        @endforeach
    </select>

    <label for="tag">Tag</label>
    <select id="tag" name="tag">
        <option value="">All tags</option>
        @foreach ($tags as $tag)
            <option value="{{ $tag->id }}" @selected((string) $tagId === (string) $tag->id)>
                {{ $tag->name }}
            </option>
        @endforeach
    </select>

    <button type="submit">Apply filters</button>
    <a href="{{ route('tasks.index') }}">Clear filters</a>
</form>
```

Inside your existing task loop, display the tags and keep the existing task actions. If your view uses a table, put the tag names inside a table cell.

```blade
{{ $task->tags->pluck('name')->join(', ') }}
```

Place the pagination links after the task list and outside the table, if there is one:

```blade
{{ $tasks->links() }}
```

Submitting the form starts at page 1 because the fields omit the page number. The paginator adds active query parameters to its links through `withQueryString()`.

## 4. Verify the results

| Try this | Expected result |
| --- | --- |
| Search for part of a title | Only your tasks with matching titles appear |
| Combine a title search, a status, and a tag | Each result matches all three conditions |
| Use another account with a matching task | That task stays out of your results |
| Open page 2 with more than ten matching tasks | The active filters stay in the URL and form |
| Use a search that matches nothing | The existing empty-state message appears |
| Click Clear filters | The first page of your full task list appears |

## 5. Practical assignment

Add a PHPUnit feature test using two users. Give both users a task that matches the same title and tag. Sign in as one of them, request the filtered index, and assert that the paginator contains only that user’s task ID. Then create eleven matching tasks for one user and manually verify that the page 2 link keeps the filters.

## 6. Knowledge check

1. Where does the ownership restriction enter the query?
2. How does `whereHas('tags', ...)` differ from `with('tags')`?
3. Why does applying the form start at page 1 while clicking a page link keeps the current filters?

## Next lesson

**Lesson 17 — Events, Listeners, and Queues.** Trigger a completion notification when a task changes to Completed.

[Laravel 13 pagination documentation](https://laravel.com/docs/13.x/pagination)
