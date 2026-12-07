# Day 5 — JSON Responses, Redirects, and Response Macros

**Time** — 60–90 minutes  
**Practice app** — `workspace-manager`  
**Outcome** — Return a Blade page or JSON from a project detail request, then redirect and flash a message after a form submission.

## 1. Request JSON from the detail route

When you implement the exercise, import `Illuminate\Http\Request`, `Illuminate\Http\JsonResponse`, and `Illuminate\Contracts\View\View` in `ProjectController`. Update the existing detail action.

```php
public function show(Request $request, array $project): View|JsonResponse
{
    if ($request->expectsJson()) {
        return response()->json([
            'data' => [
                'id' => $project['id'],
                'name' => $project['name'],
            ],
            'message' => 'Project retrieved.',
        ]);
    }

    return view('projects.show', compact('project'));
}
```

The detail route uses Day 2’s session binding. A request with `Accept: application/json` asks for JSON. The array in `data` explicitly selects the fields the client receives. The usual browser navigation renders the Blade view from Day 4.

## 2. Extract a response macro

In `AppServiceProvider`, import `Illuminate\Support\Facades\Response` and `Illuminate\Http\JsonResponse`. Add this inside `boot()` alongside the existing project binding.

```php
Response::macro('successJson', function (array $data, string $message): JsonResponse {
    return response()->json([
        'data' => $data,
        'message' => $message,
    ]);
});
```

Replace the JSON branch in `show()` with:

```php
return response()->successJson([
    'id' => $project['id'],
    'name' => $project['name'],
], 'Project retrieved.');
```

The macro gives controllers one way to build a response envelope. Each action still decides which fields belong in its payload.

## 3. Redirect after saving

After saving an edit in the existing `update()` action, return:

```php
return redirect()
    ->route('workspace.projects.show', ['project' => $project['id']])
    ->with('success', 'Project updated.');
```

Apply the same pattern after creation with the new project’s ID and a `Project created.` message. The browser follows the redirect with a GET, so refreshing the details page does not resubmit the form. Day 4’s layout displays the flashed message on that next request.

## 4. Verify the responses

Open a project detail page in the browser. On that page, run the following in DevTools to use the same browser session for the JSON request:

```javascript
const response = await fetch(window.location.pathname, {
    headers: { Accept: 'application/json' },
});
console.log(response.status, response.headers.get('content-type'), await response.json());
```

| Check | Expected result |
| --- | --- |
| Open the details in the browser | `200` with the Blade project page |
| Request JSON before and after extracting the macro | Both return `200` with the same `data` and `message` |
| Request a missing project ID with the JSON header | `404`; the project binding stops the request before the detail action |
| Submit a valid edit and refresh the details page | The form redirects to the details. The flash message appears after saving and disappears on the following refresh |

## 5. Recall

1. What does the `Accept` header tell Laravel?
2. Which parts of the response does the macro own, and which parts does the controller choose?
3. Why does the browser refresh the detail page without resubmitting the edit?

[Laravel HTTP responses](https://laravel.com/docs/13.x/responses)

**Next** — Day 6, Week 2 Review and Project CRUD Milestone.
