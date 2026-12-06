# Lesson 15 — Many-to-Many Relationships

**Practice project:** The Task Management System from Lessons 8–14.  
**Time:** 60–90 minutes.

## 1. Learning objectives

- Model tasks and tags with two `belongsToMany` relationships.
- Use a pivot table to store links and prevent duplicate pairs.
- Save tag selections from the task edit form and verify that clearing the form removes the links.

A task can have several tags, and one tag can label several tasks. For this exercise, tags are a **shared, predefined list**. Task owners can change the tags on their own tasks. Managing the shared list is outside the edit form.

## 2. Create the tables

```bash
php artisan make:model Tag -m
php artisan make:migration create_tag_task_table
```

Make sure the tags migration runs before the pivot migration. If both files have the same timestamp prefix, give the pivot migration a later timestamp before running either.

In the generated tags migration, use the following table definition in `up()`. In `down()`, drop `tags`.

```php
Schema::create('tags', function (Blueprint $table): void {
    $table->id();
    $table->string('name')->unique();
    $table->timestamps();
});
```

In the pivot migration, create the following table in `up()`. In `down()`, call `Schema::dropIfExists('tag_task');`.

```php
Schema::create('tag_task', function (Blueprint $table): void {
    $table->foreignId('tag_id')->constrained()->cascadeOnDelete();
    $table->foreignId('task_id')->constrained()->cascadeOnDelete();
    $table->primary(['tag_id', 'task_id']);
});
```

Each row is one task–tag link. The two-column primary key makes each pair unique. Deleting a task or tag removes its links through the foreign key constraints.

```bash
php artisan migrate
```

## 3. Define the relationships

Import `Illuminate\Database\Eloquent\Relations\BelongsToMany` in both models. Add this method to `App\Models\Task`:

```php
public function tags(): BelongsToMany
{
    return $this->belongsToMany(Tag::class);
}
```

Add the inverse to `App\Models\Tag`:

```php
public function tasks(): BelongsToMany
{
    return $this->belongsToMany(Task::class);
}
```

Laravel infers `tag_task` from the model names in alphabetical order. Use `$task->tags()` for operations on the relationship and `$task->tags` to read the related models as a collection.

## 4. Practice in Tinker

Have at least one local practice task before running these commands.

```php
$task = App\Models\Task::firstOrFail();
$urgent = App\Models\Tag::firstOrNew(['name' => 'Urgent']);
$urgent->save();
$office = App\Models\Tag::firstOrNew(['name' => 'Office']);
$office->save();

$task->tags()->attach($urgent->id);
$task->tags()->syncWithoutDetaching([$office->id]);
$task->tags()->detach($urgent->id);
$task->tags()->sync([$urgent->id, $office->id]);

$task->tags()->pluck('tags.name');
$urgent->tasks()->pluck('tasks.title');
```

Run the `attach` line on an unlinked pair. `syncWithoutDetaching` adds missing links and keeps existing ones. `sync` makes the links match the supplied IDs. `sync([])` clears every link for that task.

## 5. Add tags to the task edit form

In `TaskController::edit()`, keep the existing policy check. Pass the available tags and the task’s selected IDs to the view:

```php
$tags = Tag::query()->orderBy('name')->get();
$selectedTagIds = $task->tags()->pluck('tags.id')->all();

return view('tasks.edit', compact('task', 'tags', 'selectedTagIds'));
```

Import `App\Models\Tag` in the controller. Add this inside the existing edit form:

```blade
<label for="tag_ids">Tags</label>
<select id="tag_ids" name="tag_ids[]" multiple>
    @foreach ($tags as $tag)
        <option value="{{ $tag->id }}"
            @selected(in_array($tag->id, (array) old('tag_ids', $errors->any() ? [] : $selectedTagIds)))>
            {{ $tag->name }}
        </option>
    @endforeach
</select>
@error('tag_ids')
    <p>{{ $message }}</p>
@enderror
@foreach ($errors->get('tag_ids.*') as $messages)
    @foreach ($messages as $message)
        <p>{{ $message }}</p>
    @endforeach
@endforeach
```

On a normal edit page, the saved tags appear selected. After validation fails, the form uses the submitted selection. Browsers omit the field when every option is deselected, so an omitted selection on a failed submission appears empty.

## 6. Save the task and its tags

In `TaskController::update()`, keep the policy check before validation and writes. Add these rules to the existing validation:

```php
'tag_ids' => ['sometimes', 'array'],
'tag_ids.*' => ['required', 'integer', 'distinct', 'exists:tags,id'],
```

Import `Illuminate\Support\Arr` and `Illuminate\Support\Facades\DB`. Replace the existing task update with:

```php
DB::transaction(function () use ($task, $validated): void {
    $task->update(Arr::except($validated, ['tag_ids']));
    $task->tags()->sync($validated['tag_ids'] ?? []);
});
```

Keep the existing success redirect. The tag IDs go to the pivot table, while the other validated fields go on the task. The transaction keeps both writes together. In this full edit form, submitting no selected tags means clearing all links.

## 7. Practical assignment

1. Assign two tags to one task and reuse one of those tags on a second task.
2. Edit the first task and remove one tag. Confirm the second task still has its own link.
3. Clear every selection and save. Confirm the tags remain available for other tasks.
4. Extend the Lesson 14 feature tests with an owner update that asserts one new pivot row and one removed pivot row.

## 8. Knowledge check

- What does a single row in `tag_task` represent?
- What happens if you call `sync([$urgent->id])` when both Urgent and Office are linked?
- Why does the task policy still run before changing any pivot rows?

## Next lesson

**Lesson 16 — Search, Filters, and Pagination.** Use the tag relationship to filter the task list and retain the selected filters across pages.

[Laravel 13 Eloquent relationships](https://laravel.com/docs/13.x/eloquent-relationships)
