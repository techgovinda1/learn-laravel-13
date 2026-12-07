# Day 3 — Form Requests and Validation Errors

**Time** — 60–90 minutes  
**Practice app** — `workspace-manager`  
**Outcome** — Validate project creation and edits, show errors beside the fields, and keep the submitted values after a failed request.

## 1. Define the validation rules

When you implement the exercise, generate a request class from the app directory.

```powershell
php artisan make:request SaveProjectRequest
```

In `app/Http/Requests/SaveProjectRequest.php`, use these methods. Both forms accept the same fields, so they share the request class. This local exercise permits the form request. Week 4 adds workspace authorization.

```php
public function authorize(): bool
{
    return true;
}

public function rules(): array
{
    return [
        'name' => ['required', 'string', 'max:100'],
        'description' => ['nullable', 'string', 'max:1000'],
    ];
}

public function messages(): array
{
    return [
        'name.required' => 'Enter a project name.',
        'name.max' => 'Keep the project name to 100 characters or fewer.',
    ];
}
```

Laravel resolves and validates the Form Request before the controller action runs. In a browser form submission, a validation failure redirects back with errors and old input in the session.

## 2. Connect the forms and writes

In `ProjectController`, plan these four actions. Import and type-hint `App\Http\Requests\SaveProjectRequest` in both write methods.

| Action | What to implement |
| --- | --- |
| `create()` | Return `projects.create` with no existing project. |
| `edit(array $project)` | Return `projects.edit` with the project resolved by Day 2’s binding. |
| `store(SaveProjectRequest $request)` | Read `$request->validated()`, assign the next project ID, and save the record in the `practice_projects` session collection keyed by ID. Redirect to the new project’s detail route. |
| `update(SaveProjectRequest $request, array $project)` | Merge validated fields into the existing record, preserving its ID. Save it under the same key and redirect to its detail route. |

When loading the collection for the first write, use the same starter record as the Day 2 binding so the first save preserves project `7`. Start the next-ID counter at `8` and store it separately in the session. Advance it only after a successful create so later deletes do not cause old IDs to be reused. Use `$project['id']` when generating the detail URL, because this week’s project is an array.

## 3. Share the Blade form fields

Create `resources/views/projects/fields.blade.php`. Include it with `project` set to `null` on the create page and to the bound record on the edit page.

```blade
@php
    $name = old('name', $project['name'] ?? '');
    $description = old('description', $project['description'] ?? '');
@endphp

<label for="name">Project name</label>
<input id="name" name="name" maxlength="100" required
    value="{{ is_string($name) ? $name : '' }}">
@error('name')
    <p>{{ $message }}</p>
@enderror

<label for="description">Description</label>
<textarea id="description" name="description" maxlength="1000">{{ is_string($description) ? $description : '' }}</textarea>
@error('description')
    <p>{{ $message }}</p>
@enderror
```

Use `method="POST"` and `@csrf` in both forms. The create form submits to `route('workspace.projects.store')`. The edit form submits to `route('workspace.projects.update', ['project' => $project['id']])` and includes `@method('PUT')`.

## 4. Verify the behavior

| Try this | Expected result |
| --- | --- |
| Create a project with a name and a blank description | Redirect to the new project detail page. The starter project remains available. |
| Submit a blank name with a description | The server redirects back, shows “Enter a project name,” and keeps the description. |
| Submit an edit with a draft name and an overlong description | The form keeps the draft name, shows the description error, and leaves the saved record unchanged. |
| Correct the edit and submit again | The same project ID opens with the updated name. |

To exercise server-side rejection in a browser, temporarily remove the relevant `required` or `maxlength` attribute in DevTools before submitting.

## 5. Recall

1. Why does the session collection stay unchanged after a failed validation?
2. Which value wins when an input has both submitted text and a saved value?
3. Why pass `validated()` into the write operation?

[Laravel Form Request validation](https://laravel.com/docs/13.x/validation#form-request-validation) · [Laravel Blade validation errors](https://laravel.com/docs/13.x/blade#validation-errors)

**Next** — Day 4, Blade Layouts, Components, and Named Slots.
