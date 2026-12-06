@php
    $title = old('title', $task?->title);
    $description = old('description', $task?->description);
    $dueDate = old('due_date', $task?->due_date);
@endphp

@if ($errors->any())
    <div class="error-summary" role="alert">
        <p>Please correct the following errors:</p>
        <ul>
            @foreach ($errors->all() as $message)
                <li>{{ $message }}</li>
            @endforeach
        </ul>
    </div>
@endif

<label for="title">Task Title</label>
<input type="text" id="title" name="title" value="{{ is_string($title) ? $title : '' }}" required maxlength="255">
@error('title')
    <span class="field-error">{{ $message }}</span>
@enderror

<label for="description">Description</label>
<textarea id="description" name="description" rows="4">{{ is_string($description) ? $description : '' }}</textarea>
@error('description')
    <span class="field-error">{{ $message }}</span>
@enderror

<label for="status">Status</label>
<select id="status" name="status" required>
    @foreach (['Pending', 'In Progress', 'Completed'] as $status)
        <option value="{{ $status }}" @selected(old('status', $task?->status ?? 'Pending') === $status)>{{ $status }}</option>
    @endforeach
</select>
@error('status')
    <span class="field-error">{{ $message }}</span>
@enderror

<label for="priority">Priority</label>
<select id="priority" name="priority" required>
    @foreach (['Low', 'Normal', 'High'] as $priority)
        <option value="{{ $priority }}" @selected(old('priority', $task?->priority ?? 'Normal') === $priority)>{{ $priority }}</option>
    @endforeach
</select>
@error('priority')
    <span class="field-error">{{ $message }}</span>
@enderror

<label for="due_date">Due Date</label>
<input type="date" id="due_date" name="due_date" value="{{ is_string($dueDate) ? $dueDate : '' }}">
@error('due_date')
    <span class="field-error">{{ $message }}</span>
@enderror
