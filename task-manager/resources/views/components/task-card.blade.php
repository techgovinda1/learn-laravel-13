@props(['title', 'status', 'priority', 'url', 'tags' => ''])

<article {{ $attributes->class(['task-card']) }}>
    <h3>{{ $title }}</h3>

    @if ($status === 'Completed')
        <p class="status status-completed">{{ $status }}</p>
    @elseif ($status === 'In Progress')
        <p class="status status-in-progress">{{ $status }}</p>
    @else
        <p class="status">{{ $status }}</p>
    @endif

    <p>Priority: {{ $priority }}</p>
    @if ($tags !== '')
        <p>Tags: {{ $tags }}</p>
    @endif
    <a href="{{ $url }}" aria-label="View task: {{ $title }}">View Task</a>
</article>
