# Day 4 — Blade Layouts, Components, and Named Slots

**Time** — 60–90 minutes  
**Practice app** — `workspace-manager`  
**Outcome** — Render project pages in one layout and reuse a project card with page-specific actions.

## 1. Create the shared layout

When you implement the exercise, create `resources/views/layouts/app.blade.php`.

```blade
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Workspace Manager')</title>
</head>
<body>
    <header>
        <nav aria-label="Main navigation">
            <a href="{{ route('workspace.projects.index') }}">Projects</a>
            <a href="{{ route('workspace.projects.create') }}">New Project</a>
        </nav>
    </header>

    <main>
        @if (session('success'))
            <p role="status">{{ session('success') }}</p>
        @endif
        @yield('content')
    </main>
</body>
</html>
```

Update the create and edit pages to extend `layouts.app` and define `title` and `content` sections. Keep Day 3’s shared fields include and the form directives. Blade fills the layout’s `@yield` sections with content from each page.

## 2. Create an anonymous project card

Save this component as `resources/views/components/project-card.blade.php`.

```blade
@props(['project'])

<article {{ $attributes->class(['project-card']) }}>
    <h2>{{ $project['name'] }}</h2>

    @if (! empty($project['description']))
        <p>{{ $project['description'] }}</p>
    @endif

    @isset($actions)
        <footer>{{ $actions }}</footer>
    @endisset
</article>
```

The card receives project data through a prop. The calling page puts links or forms into the optional `actions` slot. Blade’s escaped output displays the project name and description as text.

## 3. Render the project list and detail pages

Change `ProjectController::index()` to return `projects.index` with the session-backed collection from Day 3, and `show(array $project)` to return `projects.show` with the bound project. Keep the starter project fallback for a new session and show an empty list when the stored collection is empty.

Use this template for `resources/views/projects/index.blade.php`.

```blade
@extends('layouts.app')

@section('title', 'Projects')

@section('content')
    <h1>Projects</h1>

    @forelse ($projects as $project)
        <x-project-card :project="$project">
            <x-slot:actions>
                <a href="{{ route('workspace.projects.show', ['project' => $project['id']]) }}">
                    View Project
                </a>
            </x-slot:actions>
        </x-project-card>
    @empty
        <p>No projects yet.</p>
    @endforelse
@endsection
```

On the detail page, reuse the card with actions specific to that project. Add the edit link and a delete form in the slot.

```blade
<x-project-card :project="$project">
    <x-slot:actions>
        <a href="{{ route('workspace.projects.edit', ['project' => $project['id']]) }}">
            Edit Project
        </a>
        <form method="POST" action="{{ route('workspace.projects.destroy', ['project' => $project['id']]) }}">
            @csrf
            @method('DELETE')
            <button type="submit">Delete Project</button>
        </form>
    </x-slot:actions>
</x-project-card>
```

Wire `destroy(array $project)` to load the same session collection, remove the entry keyed by `$project['id']`, and write the collection back, including when it is empty. Redirect to `workspace.projects.index` with a success message. Keep Day 3’s next-ID counter so an old URL cannot later refer to a different project.

## 4. Verify the result

- Open the list, create, detail, and edit pages. They should share the same navigation.
- Compare the list and detail card. The list should show **View Project**, while the detail should show **Edit Project** and **Delete Project**.
- Submit an invalid edit and confirm the field error and submitted input remain visible in the shared layout.
- Delete the last project. Expect **No projects yet** after the redirect and a `404` when you revisit the deleted project.

## 5. Recall

1. When would you use a layout section, a component prop, or a named slot?
2. Why does a delete form use both `@csrf` and `@method('DELETE')`?
3. What would happen if the controller restored the starter project whenever the session collection was empty?

[Blade templates and components](https://laravel.com/docs/13.x/blade)

**Next** — Day 5, JSON Responses, Redirects, and Response Macros.
