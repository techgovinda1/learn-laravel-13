@extends('layouts.app')

@section('title', 'Edit Task')

@section('content')
    <h2>Edit Task</h2>

    <form class="task-form" action="{{ route('tasks.update', $task) }}" method="POST">
        @csrf
        @method('PUT')
        @include('tasks.form', ['task' => $task])

        <label for="tag_ids">Tags</label>
        <select id="tag_ids" name="tag_ids[]" multiple>
            @foreach ($tags as $tag)
                <option value="{{ $tag->id }}" @selected(in_array($tag->id, (array) old('tag_ids', $errors->any() ? [] : $selectedTagIds)))>
                    {{ $tag->name }}
                </option>
            @endforeach
        </select>
        @error('tag_ids')
            <span class="field-error">{{ $message }}</span>
        @enderror
        @foreach ($errors->get('tag_ids.*') as $messages)
            @foreach ($messages as $message)
                <span class="field-error">{{ $message }}</span>
            @endforeach
        @endforeach

        <button type="submit">Save Changes</button>
    </form>

    <a href="{{ route('tasks.show', $task) }}">Back to Task</a>
@endsection
